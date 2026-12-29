<?php
namespace Playform\Feeds;

/**
 * Udrulning fra GitHub Actions uden FTP-adgang (15. dec. 2026, efter flytningen fra SiteGround til egen server).
 *
 * Actions sender de ændrede filer som små zip-pakker til /wp-json/playform/v1/deploy. Adgangen kræver et
 * OIDC-token fra GitHub (ingen delte hemmeligheder): tokenet er signeret af GitHub, og vi tjekker udsteder,
 * audience, repository, ejer og gren. Kun filer under plugins/playform-feeds/ og themes/playform/ kan skrives.
 * Til sidst skrives wp-content/playform-deploy.txt, så sitets opdateringer kører (inc/setup.php).
 */
final class Deploy {

	private const ISSUER   = 'https://token.actions.githubusercontent.com';
	private const AUDIENCE = 'playform-deploy';
	private const OWNER    = 'frederik-baastrup';
	private const BRANCH   = 'refs/heads/main';
	private const PREFIXES = [ 'plugins/playform-feeds/', 'themes/playform/' ];

	/** Domæne → repository. */
	private const REPOS = [
		'kitzhen.dk'      => 'kitzhen',
		'kitzhen.se'      => 'kitzhen-se',
		'fitbase.dk'      => 'fitbase',
		'koffee.dk'       => 'koffee',
		'myappeal.dk'     => 'myappeal',
		'outdoorland.dk'  => 'outdoorland',
		'pizzalicious.dk' => 'pizzalicious',
		'techtime.dk'     => 'techtime',
	];

	public static function register(): void {
		add_action( 'rest_api_init', [ self::class, 'routes' ] );
	}

	public static function routes(): void {
		$auth = [ self::class, 'authorize' ];
		register_rest_route( 'playform/v1', '/deploy', [
			[ 'methods' => 'GET', 'callback' => [ self::class, 'status' ], 'permission_callback' => $auth ],
			[ 'methods' => 'POST', 'callback' => [ self::class, 'upload' ], 'permission_callback' => $auth ],
		] );
		register_rest_route( 'playform/v1', '/deploy/finish', [
			'methods'             => 'POST',
			'callback'            => [ self::class, 'finish' ],
			'permission_callback' => $auth,
		] );
	}

	public static function status(): array {
		return [ 'sha' => (string) get_option( 'playform_deployed_sha', '' ) ];
	}

	/** Én zip-pakke med filer (stier relative til wp-content). */
	public static function upload( \WP_REST_Request $req ) {
		$body = $req->get_body();
		if ( strlen( $body ) < 22 ) {
			return new \WP_Error( 'pf_empty', 'Tom pakke', [ 'status' => 400 ] );
		}
		$tmp = tempnam( get_temp_dir(), 'pf-deploy' ); // wp_tempnam() findes ikke i REST-kald (wp-admin/includes/file.php er ikke indlæst)
		file_put_contents( $tmp, $body ); // phpcs:ignore
		$files = self::unzip( $tmp );
		@unlink( $tmp );
		if ( $files === null ) {
			return new \WP_Error( 'pf_zip', 'Ugyldig zip', [ 'status' => 400 ] );
		}
		$written = 0;
		foreach ( $files as $name => $data ) {
			$path = self::safe_path( $name );
			if ( ! $path ) {
				return new \WP_Error( 'pf_path', 'Ulovlig sti: ' . $name, [ 'status' => 400 ] );
			}
			wp_mkdir_p( dirname( $path ) );
			if ( false === file_put_contents( "$path.pf-tmp", $data ) || ! rename( "$path.pf-tmp", $path ) ) { // phpcs:ignore
				return new \WP_Error( 'pf_write', 'Kunne ikke skrive ' . $name, [ 'status' => 500 ] );
			}
			if ( function_exists( 'opcache_invalidate' ) && str_ends_with( $path, '.php' ) ) {
				opcache_invalidate( $path, true );
			}
			++$written;
		}
		return [ 'written' => $written ];
	}

	/** Filnavn → indhold. ZipArchive, ellers WordPress' egen PclZip (hvis zip-udvidelsen mangler på serveren). */
	private static function unzip( string $file ): ?array {
		$out = [];
		if ( class_exists( 'ZipArchive' ) ) {
			$zip = new \ZipArchive();
			if ( $zip->open( $file ) !== true ) {
				return null;
			}
			for ( $i = 0; $i < $zip->numFiles; $i++ ) {
				$name = (string) $zip->getNameIndex( $i );
				if ( ! str_ends_with( $name, '/' ) ) {
					$out[ $name ] = (string) $zip->getFromIndex( $i );
				}
			}
			$zip->close();
			return $out;
		}
		require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';
		$list = ( new \PclZip( $file ) )->extract( PCLZIP_OPT_EXTRACT_AS_STRING );
		if ( ! is_array( $list ) ) {
			return null;
		}
		foreach ( $list as $f ) {
			if ( empty( $f['folder'] ) ) {
				$out[ $f['filename'] ] = (string) $f['content'];
			}
		}
		return $out;
	}

	/** Slet fjernede filer, gem commit og marker udrulningen som færdig. */
	public static function finish( \WP_REST_Request $req ) {
		$p       = (array) $req->get_json_params();
		$sha     = preg_replace( '/[^0-9a-f]/', '', (string) ( $p['sha'] ?? '' ) );
		$run     = preg_replace( '/\D/', '', (string) ( $p['run'] ?? '' ) );
		$deleted = 0;
		foreach ( (array) ( $p['delete'] ?? [] ) as $name ) {
			$path = self::safe_path( (string) $name );
			if ( $path && is_file( $path ) && unlink( $path ) ) {
				++$deleted;
			}
		}
		if ( $sha ) {
			update_option( 'playform_deployed_sha', $sha, false );
			file_put_contents( WP_CONTENT_DIR . '/playform-deploy.txt', "$sha-$run\n" ); // phpcs:ignore
		}
		if ( function_exists( 'opcache_reset' ) ) {
			opcache_reset();
		}
		// Egen server: tøm LiteSpeeds sidecache ved hver udrulning (opdateringerne i temaet kan være sprunget over af deres spærre).
		do_action( 'litespeed_purge_all' );
		if ( ! headers_sent() ) {
			header( 'X-LiteSpeed-Purge: *' );
		}
		return [ 'deleted' => $deleted, 'sha' => $sha ];
	}

	/** Absolut sti i wp-content – kun under de tilladte mapper, uden "..". */
	private static function safe_path( string $name ): string {
		$name = ltrim( str_replace( '\\', '/', $name ), '/' );
		if ( $name === '' || str_contains( $name, '..' ) || str_contains( $name, "\0" ) ) {
			return '';
		}
		foreach ( self::PREFIXES as $prefix ) {
			if ( str_starts_with( $name, $prefix ) && strlen( $name ) > strlen( $prefix ) ) {
				return WP_CONTENT_DIR . '/' . $name;
			}
		}
		return '';
	}

	/** Kun et gyldigt GitHub OIDC-token fra sitets eget repository og main-grenen. */
	public static function authorize( \WP_REST_Request $req ): bool {
		$h = (string) $req->get_header( 'authorization' );
		if ( ! preg_match( '/^Bearer\s+([A-Za-z0-9_-]+)\.([A-Za-z0-9_-]+)\.([A-Za-z0-9_-]+)$/', $h, $m ) ) {
			return false;
		}
		$header = json_decode( self::b64( $m[1] ), true );
		$claims = json_decode( self::b64( $m[2] ), true );
		if ( ! is_array( $header ) || ! is_array( $claims ) || ( $header['alg'] ?? '' ) !== 'RS256' ) {
			return false;
		}
		$host = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		$host = preg_replace( '/^www\./', '', $host );
		$repo = self::REPOS[ $host ] ?? '';
		$now  = time();
		$aud  = (array) ( $claims['aud'] ?? [] );
		if ( ! $repo
			|| ( $claims['iss'] ?? '' ) !== self::ISSUER
			|| ! in_array( self::AUDIENCE, $aud, true )
			|| ( $claims['repository'] ?? '' ) !== self::OWNER . '/' . $repo
			|| ( $claims['repository_owner'] ?? '' ) !== self::OWNER
			|| ( $claims['ref'] ?? '' ) !== self::BRANCH
			|| (int) ( $claims['exp'] ?? 0 ) < $now - 30
			|| (int) ( $claims['nbf'] ?? $claims['iat'] ?? 0 ) > $now + 60 ) {
			return false;
		}
		$key = self::key( (string) ( $header['kid'] ?? '' ) );
		if ( ! $key ) {
			return false;
		}
		return openssl_verify( $m[1] . '.' . $m[2], self::b64( $m[3] ), $key, OPENSSL_ALGO_SHA256 ) === 1;
	}

	private static function b64( string $s ): string {
		return (string) base64_decode( strtr( $s, '-_', '+/' ) . str_repeat( '=', ( 4 - strlen( $s ) % 4 ) % 4 ) );
	}

	/** GitHubs offentlige nøgle til $kid (JWKS caches i en time; ukendt kid henter listen igen). */
	private static function key( string $kid ) {
		foreach ( [ false, true ] as $refresh ) {
			$jwks = $refresh ? false : get_transient( 'pf_gh_jwks' );
			if ( ! is_array( $jwks ) ) {
				$r = wp_remote_get( self::ISSUER . '/.well-known/jwks', [ 'timeout' => 15 ] );
				if ( is_wp_error( $r ) || wp_remote_retrieve_response_code( $r ) !== 200 ) {
					return null;
				}
				$jwks = json_decode( wp_remote_retrieve_body( $r ), true );
				if ( ! is_array( $jwks ) ) {
					return null;
				}
				set_transient( 'pf_gh_jwks', $jwks, HOUR_IN_SECONDS );
			}
			foreach ( (array) ( $jwks['keys'] ?? [] ) as $k ) {
				if ( ( $k['kid'] ?? '' ) !== $kid ) {
					continue;
				}
				if ( ! empty( $k['x5c'][0] ) ) {
					$pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split( $k['x5c'][0], 64, "\n" ) . "-----END CERTIFICATE-----\n";
					$key = openssl_pkey_get_public( $pem );
					if ( $key ) {
						return $key;
					}
				}
				if ( ! empty( $k['n'] ) && ! empty( $k['e'] ) ) {
					return openssl_pkey_get_public( self::rsa_pem( self::b64( $k['n'] ), self::b64( $k['e'] ) ) );
				}
			}
		}
		return null;
	}

	/** RSA-nøgle (modulus + eksponent) som PEM (SubjectPublicKeyInfo). */
	private static function rsa_pem( string $n, string $e ): string {
		$int = static function ( string $v ): string {
			if ( ord( $v[0] ) > 0x7f ) {
				$v = "\0" . $v;
			}
			return "\x02" . self::len( strlen( $v ) ) . $v;
		};
		$seq  = static fn( string $v ): string => "\x30" . self::len( strlen( $v ) ) . $v;
		$rsa  = $seq( $int( $n ) . $int( $e ) );
		$bits = "\x03" . self::len( strlen( $rsa ) + 1 ) . "\0" . $rsa;
		$algo = $seq( "\x06\x09\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01\x05\x00" );
		return "-----BEGIN PUBLIC KEY-----\n" . chunk_split( base64_encode( $seq( $algo . $bits ) ), 64, "\n" ) . "-----END PUBLIC KEY-----\n";
	}

	private static function len( int $l ): string {
		if ( $l < 0x80 ) {
			return chr( $l );
		}
		$out = '';
		while ( $l > 0 ) {
			$out = chr( $l & 0xff ) . $out;
			$l >>= 8;
		}
		return chr( 0x80 | strlen( $out ) ) . $out;
	}
}
