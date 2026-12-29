<?php
/**
 * Om-siden (/om-os/, på svensk /om-oss/). Ejerens ønske 29. dec. 2026: hvem står bag, hvorfor findes siden, og hvordan
 * kontakter man os. Teksten ligger pr. site i content/about.php (forskellig på hvert site – ingen duplicate content).
 * Kun fakta, ejeren selv har oplyst: ingen påståede kvalifikationer, ingen påstand om egne test.
 */

defined( 'ABSPATH' ) || exit;

function playform_about_content(): array {
	static $c = null;
	if ( null === $c ) {
		$file = get_template_directory() . '/content/about.php';
		$c    = is_readable( $file ) ? (array) require $file : [];
	}
	return $c;
}

function playform_about_slug(): string {
	return (string) ( playform_about_content()['slug'] ?? 'om-os' );
}

function playform_about_url(): string {
	return home_url( '/' . playform_about_slug() . '/' );
}

function playform_about_title(): string {
	return 'Om ' . playform_site( 'name' );
}

/** Opretter siden ved udrulning. Teksten kommer fra filen, så siden selv har tomt indhold. */
function playform_ensure_about_page(): void {
	$c = playform_about_content();
	if ( ! $c || get_page_by_path( playform_about_slug() ) ) {
		return;
	}
	wp_insert_post(
		[
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => playform_about_slug(),
			'post_title'   => playform_about_title(),
			'post_excerpt' => (string) ( $c['excerpt'] ?? '' ),
			'post_content' => '',
		]
	);
}

function playform_about_author(): array {
	$u = get_users( [ 'search' => playform_site( 'owner' ) ?: 'Frederik Jensen', 'search_columns' => [ 'display_name' ], 'number' => 1 ] )
		?: get_users( [ 'role' => 'administrator', 'number' => 1 ] );
	return $u ? playform_author( (int) $u[0]->ID ) : [];
}

function playform_about_html(): string {
	$c = playform_about_content();
	if ( ! $c ) {
		return '';
	}
	$a     = playform_about_author();
	$l     = $c['labels'];
	$email = sanitize_email( playform_site( 'email' ) );
	$mail  = '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
	$who   = '';
	if ( $a ) {
		$who = '<div class="about__who">' . playform_author_avatar( $a, 96 )
			. '<div><b>' . esc_html( $a['name'] ) . '</b><span>' . esc_html( $a['role'] ) . ', ' . esc_html( playform_site( 'name' ) ) . '</span>'
			. '<a href="' . esc_url( $a['url'] ) . '">' . esc_html( $l['more'] ) . '</a></div></div>';
	}
	$shops = count( playform_shop_names() );
	$facts = [
		$l['owner']   => esc_html( playform_site( 'company' ) . ' (CVR ' . playform_site( 'cvr' ) . ')' ),
		$l['editor']  => esc_html( $a['name'] ?? playform_site( 'owner' ) ),
		$l['shops']   => '<a href="' . esc_url( home_url( $l['shops_url'] ) ) . '">' . $shops . '</a>',
		$l['contact'] => $mail,
	];
	$dl = '';
	foreach ( $facts as $k => $v ) {
		$dl .= '<div><dt>' . esc_html( $k ) . '</dt><dd>' . $v . '</dd></div>';
	}
	return strtr( $c['html'], [ '{WHO}' => $who, '{MAIL}' => $mail, '{FACTS}' => '<dl class="specs">' . $dl . '</dl>' ] );
}

// Struktureret data: AboutPage med virksomheden og personen bag.
add_action(
	'wp_head',
	static function () {
		if ( ! is_page( playform_about_slug() ) || ! playform_about_content() ) {
			return;
		}
		$home = home_url( '/' );
		$a    = playform_about_author();
		$org  = [
			'@type'     => 'Organization',
			'@id'       => $home . '#organisation',
			'name'      => playform_site( 'name' ),
			'legalName' => playform_site( 'company' ),
			'taxID'     => playform_site( 'cvr' ),
			'url'       => $home,
			'email'     => playform_site( 'email' ),
			'logo'      => playform_asset( 'favicon-192.png' ),
		];
		if ( $a ) {
			$org['founder'] = playform_author_schema( $a );
		}
		playform_json_ld( [ '@type' => 'AboutPage', 'url' => playform_about_url(), 'name' => playform_about_title(), 'mainEntity' => $org ] );
	}
);
