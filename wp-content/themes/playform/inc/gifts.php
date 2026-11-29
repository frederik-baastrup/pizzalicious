<?php
/**
 * Gaveidé-sider (jul, mors dag, fars dag, konfirmation …) – 29. nov. 2026.
 *
 * Én fil pr. side i content/gifts/<slug>.php. Siden ligger på roden (/julegaveideer/, /julegave-til-ham/)
 * som en WordPress-side med shortcoden [playform_gaver]; alt indhold læses fra filen ved visning,
 * så rettelser i filen slår igennem med det samme. Produkterne vælges automatisk fra feedsne
 * (kategori + prisinterval + på lager + billede, evt. faste EAN'er) og caches 12 timer.
 *
 * Filens felter:
 *   'title'       H1, fx 'Julegaver til kaffeelskeren'
 *   'seo_title'   sidetitel; {year} = årstal, {n} = antal gaveidéer
 *   'description' metabeskrivelse
 *   'occasion'    'jul' | 'morsdag' | 'farsdag' | 'konfirmation' | 'valentin' | 'foedselsdag' | 'bryllup'
 *   'hub'         true = oversigtsside for højtiden (viser kort til de andre sider med samme occasion)
 *   'intro'       1–2 afsnit (HTML) øverst
 *   'sections'    [ [ 'h' => overskrift, 'text' => HTML, 'kategori' => 'a,b', 'min' => 0, 'max' => 500,
 *                     'antal' => 4, 'eans' => [ ... ] ], ... ]
 *   'seo'         lang tekst (HTML, h2/h3) nederst
 *   'faq'         [ [ spørgsmål, svar ], ... ]
 *   'related'     [ slug, ... ] ekstra sider at linke til
 *   'order'       sortering i oversigten (lavt først)
 */

defined( 'ABSPATH' ) || exit;

/** Alle gaveidé-sider, slug => definition. */
function playform_gifts(): array {
	static $all = null;
	if ( null === $all ) {
		$all = [];
		foreach ( glob( get_template_directory() . '/content/gifts/*.php' ) ?: [] as $file ) {
			$def = require $file;
			if ( is_array( $def ) && ! empty( $def['title'] ) ) {
				$all[ basename( $file, '.php' ) ] = $def + [ 'occasion' => 'jul', 'order' => 50, 'sections' => [], 'faq' => [], 'related' => [] ];
			}
		}
		uasort( $all, static fn( $a, $b ) => [ empty( $a['hub'] ), $a['order'] ] <=> [ empty( $b['hub'] ), $b['order'] ] );
	}
	return $all;
}

/** Definitionen for den side, der vises nu (eller null). */
function playform_gift_current(): ?array {
	if ( ! is_page() ) {
		return null;
	}
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	$all  = playform_gifts();
	return isset( $all[ $slug ] ) ? $all[ $slug ] + [ 'slug' => $slug ] : null;
}

function playform_gift_url( string $slug ): string {
	return home_url( user_trailingslashit( $slug ) );
}

/** Opretter siderne, der mangler (kaldes ved udrulning). Eksisterende sider får kun shortcoden, hvis den mangler. */
function playform_seed_gifts(): void {
	foreach ( playform_gifts() as $slug => $g ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page ) {
			wp_insert_post(
				[
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $g['title'],
					'post_excerpt' => (string) ( $g['description'] ?? '' ),
					'post_content' => '[playform_gaver]',
				]
			);
			continue;
		}
		$upd = [];
		if ( false === strpos( $page->post_content, '[playform_gaver' ) ) {
			$upd['post_content'] = '[playform_gaver]';
		}
		if ( ! empty( $g['description'] ) && $page->post_excerpt !== $g['description'] ) {
			$upd['post_excerpt'] = $g['description'];
		}
		if ( $upd ) {
			wp_update_post( [ 'ID' => $page->ID ] + $upd );
		}
	}
}
add_action(
	'init',
	static function () {
		$ver = md5( implode( ',', array_keys( playform_gifts() ) ) . filemtime( __FILE__ ) );
		if ( get_option( 'playform_gifts_seeded' ) !== $ver ) {
			playform_seed_gifts();
			update_option( 'playform_gifts_seeded', $ver, false );
		}
	},
	30
);

/** Produkt-id'er til et afsnit: faste EAN'er først, derefter kategori + prisinterval. Caches 12 timer. */
function playform_gift_products( array $s ): array {
	$n    = max( 1, min( 24, (int) ( $s['antal'] ?? 20 ) ) );
	$ckey = 'pf_gift_' . md5( wp_json_encode( $s ) );
	$ids  = get_transient( $ckey );
	if ( is_array( $ids ) ) {
		return $ids;
	}
	$base = [
		[ 'key' => '_pf_in_stock', 'value' => 1, 'type' => 'NUMERIC' ],
		[ 'key' => '_pf_image', 'value' => '', 'compare' => '!=' ],
	];
	$ids = [];
	if ( ! empty( $s['eans'] ) ) {
		$ids = get_posts(
			[
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'fields'         => 'ids',
				'posts_per_page' => $n,
				'meta_query'     => array_merge( $base, [ [ 'key' => '_pf_ean', 'value' => array_map( 'strval', (array) $s['eans'] ), 'compare' => 'IN' ] ] ),
			]
		);
	}
	if ( count( $ids ) < $n && ! empty( $s['kategori'] ) ) {
		$mq = $base;
		if ( isset( $s['min'] ) || isset( $s['max'] ) ) {
			$mq[] = [ 'key' => '_price', 'value' => [ (float) ( $s['min'] ?? 0 ), (float) ( $s['max'] ?? 1e7 ) ], 'type' => 'DECIMAL', 'compare' => 'BETWEEN' ];
		}
		$brands = array_map( 'mb_strtolower', (array) ( $s['brands'] ?? [] ) );
		if ( $brands && ( $s['only_brands'] ?? true ) ) {
			$mq[] = [ 'key' => '_pf_brand', 'value' => (array) $s['brands'], 'compare' => 'IN' ];
		}
		$pool = get_posts(
			[
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'fields'         => 'ids',
				'posts_per_page' => 300,
				'post__not_in'   => $ids ?: [ 0 ],
				'tax_query'      => [ [ 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array_map( 'trim', explode( ',', $s['kategori'] ) ), 'include_children' => true ] ],
				'meta_query'     => $mq,
				'orderby'        => 'rand',
			]
		);
		// Ikke gaver: reservedele, filtre, rengøring, småting og opbevaring (+ afsnittets egen 'not').
		$not = '~\b(reservedel\w*|erstatning\w*|refill|pakning\w*|afkalk\w*|rens\w*|filter|filtre|kaffefilter|ophæng|holder|stativ|krog\w*|pose[nr]?|poser|engangs\w*|pakke med|\d+\s?stk|tilbehørssæt|adapter|ledning|dæksel|låg til|pære)\b~iu';
		$own = ! empty( $s['not'] ) ? '~' . $s['not'] . '~iu' : '';
		$pop    = playform_gift_popularity();
		$scored = [];
		foreach ( $pool as $pid ) {
			$name = get_the_title( $pid );
			if ( preg_match( $not, $name ) || ( $own && preg_match( $own, $name ) ) ) {
				continue;
			}
			$brand = mb_strtolower( (string) get_post_meta( $pid, '_pf_brand', true ) );
			$bi    = $brands ? array_search( $brand, $brands, true ) : false;
			$score = ( false !== $bi ? 100 - $bi : 0 )                                   // ønskede mærker først (i listens rækkefølge)
				+ min( 20, 4 * (int) get_post_meta( $pid, '_pf_shop_count', true ) ) // sælges af flere butikker
				+ ( get_post_meta( $pid, '_pf_shop_sale', true ) ? 8 : 0 )                // butikkens eget tilbud
				+ min( 60, (int) round( 15 * log( 1 + ( $pop[ get_post_field( 'post_name', $pid ) ] ?? 0 ) ) ) ); // populær: rigtige klik til butikken (90 dage)
			$scored[ $pid ] = [ $score, $brand ];
		}
		uasort( $scored, static fn( $x, $y ) => $y[0] <=> $x[0] );
		$per = [];
		foreach ( $scored as $pid => [ , $brand ] ) {
			if ( count( $ids ) >= $n ) {
				break;
			}
			if ( ( $per[ $brand ] ?? 0 ) >= 5 ) { // højst 5 af samme mærke pr. afsnit
				continue;
			}
			$per[ $brand ] = ( $per[ $brand ] ?? 0 ) + 1;
			$ids[]         = $pid;
		}
	}
	set_transient( $ckey, $ids, 12 * HOUR_IN_SECONDS );
	return $ids;
}

/** Antal gaveidéer på siden (til titlen). */
function playform_gift_count( array $g ): int {
	$n = 0;
	foreach ( $g['sections'] as $s ) {
		$n += count( playform_gift_products( $s ) );
	}
	return $n;
}

// Sidetitel og -layout.
add_filter(
	'document_title_parts',
	static function ( array $parts ): array {
		$g = playform_gift_current();
		if ( $g && ! empty( $g['seo_title'] ) ) {
			$parts['title'] = strtr( $g['seo_title'], [ '{year}' => wp_date( 'Y' ), '{n}' => (string) playform_gift_count( $g ) ] );
		}
		return $parts;
	},
	20
);
/** Højtiderne: navn i heroen og overlinjen. */
function playform_gift_occasions(): array {
	return [
		'jul'          => [ 'name' => 'Julegaver', 'eyebrow' => 'Julegaveidéer' ],
		'morsdag'      => [ 'name' => 'Mors dag', 'eyebrow' => 'Gaveidéer til mors dag' ],
		'farsdag'      => [ 'name' => 'Fars dag', 'eyebrow' => 'Gaveidéer til fars dag' ],
		'valentin'     => [ 'name' => 'Valentinsdag', 'eyebrow' => 'Gaveidéer til valentinsdag' ],
		'konfirmation' => [ 'name' => 'Konfirmation', 'eyebrow' => 'Konfirmationsgaver' ],
		'foedselsdag'  => [ 'name' => 'Fødselsdag', 'eyebrow' => 'Fødselsdagsgaver' ],
		'bryllup'      => [ 'name' => 'Bryllup', 'eyebrow' => 'Bryllupsgaver' ],
	];
}

add_filter(
	'template_include',
	static fn( string $t ): string => playform_gift_current() ? get_template_directory() . '/template-parts/gift-page.php' : $t,
	20
);

add_filter(
	'body_class',
	static fn( array $c ): array => playform_gift_current() ? array_merge( $c, [ 'page-gift' ] ) : $c
);

add_shortcode(
	'playform_gaver',
	static function (): string {
		$g = playform_gift_current();
		if ( ! $g ) {
			return '';
		}
		ob_start();
		$top   = [];
		$items = [];
		echo '<p class="gift__meta"><span>Opdateret ' . esc_html( wp_date( 'j. F Y' ) ) . '</span> · <span>Priser og lager hver dag fra de butikker, vi samarbejder med</span> · <span class="gift__ad">Reklamelinks</span></p>';
		echo '<div class="gift__intro">' . wp_kses_post( $g['intro'] ?? '' ) . '</div>';
		$nav = '';
		foreach ( $g['sections'] as $i => $s ) {
			$nav .= '<a href="#gave-' . ( $i + 1 ) . '">' . esc_html( $s['h'] ) . '</a>';
		}
		echo '<div class="gift__bar"><nav class="gift__nav" aria-label="Spring til">' . $nav . '</nav>' // phpcs:ignore
			. '<div class="gift__budget" role="group" aria-label="Budget"><span>Budget:</span>'
			. '<button type="button" data-max="0" aria-pressed="true">Alle</button>'
			. '<button type="button" data-max="200">Under 200 kr</button>'
			. '<button type="button" data-max="500">Under 500 kr</button>'
			. '<button type="button" data-max="1000">Under 1.000 kr</button>'
			. '</div></div>';

		// Afsnittene renderes først i en buffer, så "Kort fortalt" kan stå øverst.
		$body = '';
		foreach ( $g['sections'] as $i => $s ) {
			$ids = playform_gift_products( $s );
			if ( ! $ids ) {
				continue;
			}
			$id_attr = 'gave-' . ( $i + 1 );
			ob_start();
			echo '<section class="gift__section" id="' . esc_attr( $id_attr ) . '"><h2>' . esc_html( $s['h'] ) . '</h2>';
			echo wp_kses_post( $s['text'] ?? '' );
			echo '<div class="grid grid--4 guide-products gift__grid">';
			foreach ( $ids as $id ) {
				$p = wc_get_product( $id );
				if ( ! $p ) {
					continue;
				}
				playform_gift_card( $p, $g['slug'] );
				$items[] = [ '@type' => 'ListItem', 'position' => count( $items ) + 1, 'url' => get_permalink( $id ), 'name' => $p->get_name() ];
			}
			echo '</div>';
			if ( ! empty( $s['kategori'] ) ) {
				$term = get_term_by( 'slug', trim( explode( ',', $s['kategori'] )[0] ), 'product_cat' );
				if ( $term ) {
					echo '<p class="guide-products__more"><a href="' . esc_url( get_term_link( $term ) ) . '">Se alle ' . esc_html( mb_strtolower( $term->name ) ) . ' →</a></p>';
				}
			}
			echo '</section>';
			$body .= (string) ob_get_clean();
			$first = wc_get_product( $ids[0] );
			if ( $first ) {
				$top[] = [ $s['h'], $id_attr, $first ];
			}
		}

		// Kort fortalt: ét forslag pr. afsnit med pris – det korte svar, Google og AI-assistenter kan citere.
		if ( $top ) {
			echo '<div class="gift__short"><h2>Kort fortalt</h2><ul>';
			foreach ( $top as [ $h, $anchor, $p ] ) {
				echo '<li><a href="#' . esc_attr( $anchor ) . '"><strong>' . esc_html( $h ) . ':</strong></a> <a href="' . esc_url( get_permalink( $p->get_id() ) ) . '">' . esc_html( function_exists( 'playform_clean_name' ) ? playform_clean_name( $p->get_name() ) : $p->get_name() ) . '</a> – ' . wp_kses_post( wc_price( (float) $p->get_price() ) ) . '</li>';
			}
			echo '</ul></div>';
		}
		echo $body; // phpcs:ignore

		// Oversigt: kort til de andre sider for samme højtid.
		$others = array_filter(
			playform_gifts(),
			static fn( $o, $slug ) => $slug !== $g['slug'] && ( $o['occasion'] === $g['occasion'] || in_array( $slug, $g['related'], true ) ),
			ARRAY_FILTER_USE_BOTH
		);
		if ( $others ) {
			echo '<section class="gift__more"><h2>' . ( empty( $g['hub'] ) ? 'Flere gaveidéer' : 'Find gaven efter modtager og budget' ) . '</h2><ul class="gift__cards">';
			foreach ( $others as $slug => $o ) {
				echo '<li><a href="' . esc_url( playform_gift_url( $slug ) ) . '"><strong>' . esc_html( $o['title'] ) . '</strong>';
				if ( ! empty( $o['description'] ) ) {
					echo '<span>' . esc_html( wp_trim_words( $o['description'], 16 ) ) . '</span>';
				}
				echo '</a></li>';
			}
			echo '</ul></section>';
		}

		if ( ! empty( $g['seo'] ) ) {
			echo '<div class="gift__seo">' . wp_kses_post( $g['seo'] ) . '</div>';
		}
		if ( $g['faq'] ) {
			echo '<section class="gift__faq"><h2>Spørgsmål og svar</h2>';
			// Åbne spørgsmål og svar (ikke foldet sammen): svaret står i første sætning, så Google og AI-assistenter kan citere det.
			foreach ( $g['faq'] as [ $q, $a ] ) {
				echo '<div class="gift__qa"><h3>' . esc_html( $q ) . '</h3><p>' . esc_html( $a ) . '</p></div>';
			}
			echo '</section>';
			playform_faq_schema( $g['faq'] );
		}
		echo '<p class="gift__empty" hidden>Ingen gaveidéer i det budget i dette afsnit – vælg et andet budget.</p>';
		echo '<script>(function(){var b=document.querySelectorAll(".gift__budget button,.gift-hero__budget button");b.forEach(function(x){x.addEventListener("click",function(){var m=+x.dataset.max;b.forEach(function(y){y.setAttribute("aria-pressed",+y.dataset.max===m)});if(x.closest(".gift-hero")){document.getElementById("gaver").scrollIntoView({behavior:"smooth"})}document.querySelectorAll(".gift__section").forEach(function(sec){var v=0;sec.querySelectorAll(".gcard").forEach(function(c){var ok=!m||+c.dataset.price<=m;c.hidden=!ok;if(ok)v++});sec.hidden=!v});});});})();</script>';
		echo '<p class="gift__note">Vi har ikke selv afprøvet produkterne. Forslagene er valgt ud fra kategori, pris og lager hos de butikker, vi samarbejder med, og prisen kan ændre sig. Køber du via et link, får vi en lille provision – det koster ikke dig noget.</p>';
		if ( $items && function_exists( 'playform_json_ld' ) ) {
			playform_json_ld( [ '@type' => 'ItemList', 'name' => $g['title'], 'itemListElement' => $items ] );
		}
		return (string) ob_get_clean();
	}
);

// I WordPress' sitemap via siderne selv; i sæsonen kan kampagnebaren/forsiden linke til oversigten:
/** Oversigtssiden for en højtid (fx 'jul') eller ''. */
function playform_gift_hub( string $occasion = 'jul' ): string {
	foreach ( playform_gifts() as $slug => $g ) {
		if ( ! empty( $g['hub'] ) && $g['occasion'] === $occasion ) {
			return $slug;
		}
	}
	return '';
}

/** Produktkort med direkte knap til butikken (ét klik færre end via produktsiden). */
function playform_gift_card( WC_Product $p, string $page ): void {
	$offers = class_exists( '\Playform\Feeds\Frontend' ) ? \Playform\Feeds\Frontend::offers( $p->get_id() ) : [];
	$best   = $offers[0] ?? null;
	echo '<div class="gcard" data-price="' . esc_attr( (string) (float) $p->get_price() ) . '">';
	playform_product_card( $p );
	if ( $best && ! empty( $best['url'] ) ) {
		echo '<a class="gcard__cta" href="' . esc_url( playform_aff_url( $best['url'], get_post_field( 'post_name', $p->get_id() ), 'gave-' . $page ) ) . '" rel="sponsored nofollow noopener" referrerpolicy="strict-origin-when-cross-origin" target="_blank">Se pris hos ' . esc_html( $best['shop'] ) . ' →</a>';
	}
	echo '</div>';
}

/** Populære varer: rigtige klik til butikkerne de sidste 90 dage pr. produkt-slug (wp_pf_clicks, inc/go.php). */
function playform_gift_popularity(): array {
	static $pop = null;
	if ( null !== $pop ) {
		return $pop;
	}
	$pop = get_transient( 'pf_gift_pop' );
	if ( ! is_array( $pop ) ) {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT item, SUM(n) AS n FROM {$wpdb->prefix}pf_clicks WHERE day >= %s GROUP BY item", wp_date( 'Y-m-d', time() - 90 * DAY_IN_SECONDS ) ) ); // phpcs:ignore
		$pop  = [];
		foreach ( (array) $rows as $r ) {
			$pop[ $r->item ] = (int) $r->n;
		}
		set_transient( 'pf_gift_pop', $pop, 12 * HOUR_IN_SECONDS );
	}
	return $pop;
}

// Gamle adresser på gavesider ('aliases' => [ 'gammel-slug' ] i filen) sendes videre med 301.
add_action(
	'template_redirect',
	static function () {
		$path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ); // phpcs:ignore
		foreach ( playform_gifts() as $slug => $g ) {
			if ( $path !== '' && in_array( $path, (array) ( $g['aliases'] ?? [] ), true ) ) {
				wp_safe_redirect( playform_gift_url( $slug ), 301 );
				exit;
			}
		}
	},
	1
);
