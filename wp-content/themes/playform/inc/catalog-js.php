<?php
/**
 * Filtre i browseren (9. dec. 2026, efter angrebet på Techtime: ca. 100 kald i sekundet på /lyd/?maerke=… fra
 * tusindvis af IP-adresser med en browser, der klarede JS-tjekket – 436.000 CPU-sekunder på ét døgn).
 *
 * Filtre, sortering og sideskift med filtre sker nu i browseren ud fra en statisk JSON-fil pr. kategori
 * (uploads/playform/cat/<nøgle>.json, bygges én gang efter hver import). Adresserne bruger #-delen
 * (#maerke=sony&pris=…), som aldrig sendes til serveren. Gamle adresser med ?maerke=, ?pris= … sendes af
 * .htaccess videre til samme side med #, før PHP starter – så de koster næsten ingen CPU, uanset hvor mange der kommer.
 */
defined( 'ABSPATH' ) || exit;

/** Filternøgler (playform_filter_groups()) + sortering/tilbud, som .htaccess flytter til #-delen. */
function playform_hash_params(): array {
	return array_values( array_unique( array_merge( array_keys( playform_filter_groups() ), [ 'sortering', 'tilbud' ] ) ) );
}

/** Byg (eller find) JSON-filen for den aktuelle, ufiltrerede katalogside. Tom streng ved søgning eller fejl. */
function playform_catalog_json_url(): string {
	$raw = $GLOBALS['playform_cat_raw'] ?? null;
	if ( ! is_array( $raw ) || empty( $raw['key'] ) ) {
		return '';
	}
	$up   = wp_upload_dir();
	$dir  = trailingslashit( $up['basedir'] ) . 'playform/cat';
	$file = "$dir/{$raw['catkey']}.json";
	$ver  = substr( md5( $raw['key'] . '|' . filemtime( __FILE__ ) ), 0, 10 );
	$url  = trailingslashit( $up['baseurl'] ) . "playform/cat/{$raw['catkey']}.json?v=$ver";
	if ( is_file( $file ) && @file_get_contents( "$file.v" ) === $ver ) { // phpcs:ignore
		return $url;
	}
	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}
	$json = wp_json_encode( playform_catalog_json_data( $raw ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	if ( ! $json || false === file_put_contents( "$file.tmp", $json ) || ! rename( "$file.tmp", $file ) ) { // phpcs:ignore
		return '';
	}
	file_put_contents( "$file.v", $ver ); // phpcs:ignore
	return $url;
}

function playform_catalog_json_data( array $raw ): array {
	global $wpdb;
	$meta   = $raw['meta'];
	$groups = $raw['groups'];
	$ids    = array_map( 'intval', array_keys( $meta ) );
	$home   = untrailingslashit( home_url() );
	// Kun de felter, kortet bruger – i få samlede forespørgsler (ikke alle metafelter pr. produkt).
	$posts = [];
	$pm    = [];
	foreach ( array_chunk( $ids, 2000 ) as $chunk ) {
		$in = implode( ',', $chunk );
		foreach ( $wpdb->get_results( "SELECT ID, post_title, post_name FROM {$wpdb->posts} WHERE ID IN ($in)" ) as $r ) { // phpcs:ignore
			$posts[ (int) $r->ID ] = $r;
		}
		foreach ( $wpdb->get_results( "SELECT post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id IN ($in) AND meta_key IN ('_pf_best_shop','_pf_shop_count','_pf_attributes','_pf_image','_pf_low_since')" ) as $r ) { // phpcs:ignore
			$pm[ (int) $r->post_id ][ $r->meta_key ] = $r->meta_value;
		}
	}
	// Produktadresse: samme mønster for alle (/produkt/<navn>/) – bygges ud fra ét rigtigt link.
	$pattern = '';
	if ( $ids && isset( $posts[ $ids[0] ] ) ) {
		$first   = str_replace( $home, '', (string) get_permalink( $ids[0] ) );
		$pattern = str_replace( $posts[ $ids[0] ]->post_name, '%s', $first );
	}
	$local = class_exists( '\\Playform\\Feeds\\ImageCache' );
	$out   = [];
	foreach ( $ids as $id ) {
		if ( ! isset( $posts[ $id ] ) ) {
			continue;
		}
		$m     = $meta[ $id ];
		$x     = $pm[ $id ] ?? [];
		$price = (float) ( $m['_price'] ?? 0 );
		$stock = ! empty( $m['_pf_in_stock'] );
		$sale  = $stock && ! empty( $m['_pf_shop_sale'] );
		$was   = 0.0;
		$src   = 0;
		if ( $sale ) {
			$was = (float) ( $m['_pf_sale_ref'] ?? 0 );
			$src = 1;
			if ( ! $was ) {
				$was = (float) ( $m['_pf_sale_list'] ?? 0 );
				$src = 2;
			}
		}
		$f = [];
		foreach ( $raw['facets'] as $g ) {
			if ( isset( $groups[ $g ]['bucket'] ) ) {
				$keys = array_values( array_filter( array_map( 'strval', (array) $groups[ $g ]['bucket']( $m ) ) ) );
			} else {
				$keys = [];
				foreach ( $groups[ $g ]['options'] as $k => $o ) {
					if ( $o[1]( $m ) ) {
						$keys[] = (string) $k;
					}
				}
			}
			if ( $keys ) {
				$f[ $g ] = $keys;
			}
		}
		$attrs  = maybe_unserialize( $x['_pf_attributes'] ?? '' );
		$remote = (string) ( $x['_pf_image'] ?? '' );
		$img    = $local ? ( \Playform\Feeds\ImageCache::local_url( $remote ) ?: $remote ) : $remote;
		$out[]  = [
			$id,
			$pattern ? sprintf( $pattern, $posts[ $id ]->post_name ) : str_replace( $home, '', (string) get_permalink( $id ) ),
			html_entity_decode( $posts[ $id ]->post_title, ENT_QUOTES ),
			(string) ( $m['_pf_brand'] ?? '' ),
			str_replace( $home, '', $img ),
			$price,
			playform_kr( $price ),
			$was > $price ? playform_kr( $was ) : '',
			$was > $price ? $src : 0,
			$sale ? 1 : 0,
			is_array( $attrs ) && ! empty( $attrs['foldable'] ) ? 1 : 0,
			$stock ? 1 : 0,
			playform_shop_name( (string) ( $x['_pf_best_shop'] ?? '' ) ),
			(int) ( $x['_pf_shop_count'] ?? 0 ),
			(int) ( $m['_pct'] ?? 0 ),
			(int) round( (float) ( $m['_save'] ?? 0 ) ),
			max( 0, substr_count( (string) ( $m['_pf_shop_list'] ?? '' ), '|' ) - 2 ),
			$f,
			$was > $price ? playform_save_pct( $price, $was ) : 0,
			$stock && ! $sale ? playform_low_days( (string) ( $x['_pf_low_since'] ?? '' ) ) : 0,
		];
	}
	$g_out = [];
	foreach ( $raw['facets'] as $g ) {
		$opts = [];
		foreach ( $groups[ $g ]['options'] as $k => $o ) {
			$opts[] = [ (string) $k, (string) $o[0] ];
		}
		$g_out[] = [
			'g'        => $g,
			'label'    => (string) $groups[ $g ]['label'],
			'all'      => ! empty( $groups[ $g ]['all'] ),
			'single'   => ! empty( $groups[ $g ]['single'] ),
			'collapse' => (int) ( $groups[ $g ]['collapse'] ?? 0 ),
			'options'  => $opts,
		];
	}
	return [ 'v' => 1, 'groups' => $g_out, 'items' => $out ];
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( ! function_exists( 'playform_is_catalog' ) || ! playform_is_catalog() || is_search() || empty( $GLOBALS['playform_cat_raw'] ) ) {
			return;
		}
		$f = get_template_directory() . '/assets/js/catalog.js';
		wp_enqueue_script( 'playform-catalog', get_template_directory_uri() . '/assets/js/catalog.js', [], PLAYFORM_THEME_VERSION . '.' . filemtime( $f ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
		wp_add_inline_script( 'playform-catalog', 'window.PF_CAT=' . playform_catalog_js_config() . ';', 'before' );
	},
	30
);

/** Tekster og ikoner til catalog.js (samme som på serveren, så kortene ser ens ud). */
function playform_catalog_js_config(): string {
	$sv = str_starts_with( (string) ( playform_site()['locale'] ?? get_locale() ), 'sv' );
	$t  = $sv ? [
		'sale' => 'Erbjudande', 'saleAt' => 'Erbjudande hos %s', 'cheapest' => 'Billigast hos %s · %d butiker', 'at' => 'Hos %s',
		'low' => 'Lägsta pris på %d dagar', 'out' => 'Ej i lager', 'fold' => 'Hopfällbar', 'shopWas' => 'Butikens tidigare pris', 'refWas' => 'Lägsta pris 30 dagar före erbjudandet',
		'more' => 'Visa fler (%d)', 'less' => 'Visa färre', 'products' => 'produkter', 'page' => 'Sida %d av %d · %d produkter per sida',
		'none' => 'Inga produkter matchar dina filter', 'noneSub' => 'Stäng av några filter och försök igen.', 'reset' => 'Nollställ filter', 'resetShort' => 'Nollställ',
		'remove' => 'Ta bort filter %s', 'prev' => 'Föregående sida', 'next' => 'Nästa sida', 'allPrices' => 'Alla priser',
	] : [
		'sale' => 'Tilbud', 'saleAt' => 'Tilbud hos %s', 'cheapest' => 'Billigst hos %s · %d butikker', 'at' => 'Hos %s',
		'low' => 'Laveste pris i %d dage', 'out' => 'Ikke på lager', 'fold' => 'Foldbar', 'shopWas' => 'Butikkens førpris', 'refWas' => 'Laveste pris de 30 dage før tilbuddet',
		'more' => 'Vis flere (%d)', 'less' => 'Vis færre', 'products' => 'produkter', 'page' => 'Side %d af %d · %d produkter pr. side',
		'none' => 'Ingen produkter matcher dine filtre', 'noneSub' => 'Slå et par filtre fra, og prøv igen.', 'reset' => 'Nulstil filtre', 'resetShort' => 'Nulstil',
		'remove' => 'Fjern filter %s', 'prev' => 'Forrige side', 'next' => 'Næste side', 'allPrices' => 'Alle priser',
	];
	return wp_json_encode(
		[
			'src'   => playform_catalog_json_url(),
			'home'  => untrailingslashit( home_url() ),
			'per'   => (int) PLAYFORM_PER_PAGE,
			'sort'  => playform_is_tilbud_page() ? 'besparelse' : 'populaer',
			'offer' => playform_is_tilbud_page(),
			'keys'  => playform_hash_params(),
			't'     => $t,
			'icons' => [
				'check' => playform_icon( 'check', 14, 2.2 ),
				'close' => playform_icon( 'close', 12, 2 ),
				'left'  => playform_icon( 'arrow-left', 16 ),
				'right' => playform_icon( 'arrow-right', 16 ),
				'ph'    => playform_icon( 'product', 72, 1.2 ),
			],
		],
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	);
}

/**
 * .htaccess: adresser med filterparametre sendes videre til samme side med parametrene efter # (302), før PHP starter.
 * Søgning (s=) røres ikke. Blokken står øverst, så WordPress' egne regler ikke kommer først. Skrives igen, når
 * filternøglerne ændres.
 */
add_action(
	'init',
	static function () {
		$keys = playform_hash_params();
		$ver  = md5( implode( ',', $keys ) . '|2' );
		if ( get_option( 'playform_htaccess_block_v' ) === $ver ) {
			return;
		}
		$file = ABSPATH . '.htaccess';
		if ( ! is_file( $file ) || ! is_writable( $file ) ) {
			return;
		}
		$old   = (string) file_get_contents( $file ); // phpcs:ignore
		$old   = preg_replace( '~# BEGIN Playform-blok.*?# END Playform-blok\s*~s', '', $old );
		$alt   = implode( '|', array_map( static fn( $k ) => preg_quote( $k, '~' ), $keys ) );
		$block = "# BEGIN Playform-blok\n<IfModule mod_rewrite.c>\nRewriteEngine On\n"
			. "RewriteCond %{REQUEST_URI} !^/(wp-|go/)\n"
			. "RewriteCond %{QUERY_STRING} !(^|&)(s|q|pf_dbsize|pf_deploy)= [NC]\n"
			. "RewriteCond %{QUERY_STRING} (^|&)($alt)= [NC]\n"
			. "RewriteRule ^ %{REQUEST_URI}#%{QUERY_STRING} [R=302,NE,QSD,L]\n"
			. "</IfModule>\n# END Playform-blok\n\n";
		if ( false !== file_put_contents( $file, $block . $old ) ) { // phpcs:ignore
			update_option( 'playform_htaccess_block_v', $ver, false );
		}
	},
	1
);
