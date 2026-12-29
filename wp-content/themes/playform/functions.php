<?php
/**
 * Temaet (Fitbase og Kitzhen deler det; sitets navn kommer fra Config::site()).
 */

defined( 'ABSPATH' ) || exit;

define( 'PLAYFORM_THEME_VERSION', '0.6.0' );

require_once __DIR__ . '/inc/bots.php';
require_once __DIR__ . '/inc/dead-links.php';
require_once __DIR__ . '/inc/site.php';
require_once __DIR__ . '/inc/navigation.php';
require_once __DIR__ . '/inc/permalinks.php';
require_once __DIR__ . '/inc/search.php';
require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/go.php';
require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/catalog-js.php';
require_once __DIR__ . '/inc/security.php';
require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/product-texts.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/legal.php';
require_once __DIR__ . '/inc/how.php';
require_once __DIR__ . '/inc/method.php';
require_once __DIR__ . '/inc/about.php';
require_once __DIR__ . '/inc/guides.php';
require_once __DIR__ . '/inc/authors.php';
require_once __DIR__ . '/inc/best.php';
require_once __DIR__ . '/inc/best-check.php';
require_once __DIR__ . '/inc/links.php';
require_once __DIR__ . '/inc/schema.php';
require_once __DIR__ . '/inc/consent.php';
require_once __DIR__ . '/inc/campaigns.php';
require_once __DIR__ . '/inc/gifts.php';

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );
		add_theme_support( 'woocommerce' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'playform', "$uri/assets/css/main.css", [], PLAYFORM_THEME_VERSION . '.' . filemtime( __DIR__ . '/assets/css/main.css' ) ); // ny version ved hver ændring, så mobil/cache ikke viser gammel CSS
		wp_enqueue_script( 'playform', "$uri/assets/js/main.js", [], PLAYFORM_THEME_VERSION . '.' . filemtime( __DIR__ . '/assets/js/main.js' ), [ 'in_footer' => true, 'strategy' => 'defer' ] );
		// WooCommerce' egen CSS bruges ikke – temaet styler alt selv.
		wp_dequeue_style( 'woocommerce-general' );
		wp_dequeue_style( 'woocommerce-layout' );
		wp_dequeue_style( 'woocommerce-smallscreen' );
		wp_dequeue_style( 'wc-blocks-style' );
	},
	20
);

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Skriften ligger på vores egen server (ingen Google Fonts – det sender besøgendes IP til Google).
 * Kun de vægte, hvor filen findes, bliver indlæst.
 */
add_action(
	'wp_head',
	static function () {
		$dir = get_template_directory() . '/assets/fonts';
		$uri = get_template_directory_uri() . '/assets/fonts';
		$css = '';
		foreach ( [ 300, 400, 500, 600, 700, 800, 900 ] as $w ) {
			if ( is_file( "$dir/bdo-grotesk-$w.woff2" ) ) {
				$css .= "@font-face{font-family:'BDO Grotesk';src:url('$uri/bdo-grotesk-$w.woff2') format('woff2');font-weight:$w;font-style:normal;font-display:swap}";
				if ( $w === 400 || $w === 600 ) { // brødtekst og overskrifter
					echo '<link rel="preload" href="' . esc_url( "$uri/bdo-grotesk-$w.woff2" ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
				}
			}
		}
		if ( $css ) {
			echo '<style id="playform-fonts">' . $css . '</style>' . "\n"; // phpcs:ignore
		}
	},
	1
);

/**
 * Siden har ingen kurv, så WooCommerce' frontend-scripts fjernes.
 * Det gør siden hurtigere og undgår WooCommerce' sporings-cookies.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( [ 'wc-add-to-cart', 'woocommerce', 'wc-cart-fragments', 'js-cookie', 'jquery-blockui', 'sourcebuster-js', 'wc-order-attribution', 'wc-add-to-cart-variation' ] as $h ) {
			wp_dequeue_script( $h );
			wp_deregister_script( $h );
		}
		if ( ! is_admin() && ! is_user_logged_in() ) {
			wp_deregister_script( 'jquery' );
		}
	},
	100
);

// Ingen overskrift på sideinddelingen ("Posts pagination" o.l.) – ejerens ønske 4. nov. 2026, gælder alle sider.
add_filter(
	'navigation_markup_template',
	static fn() => '<nav class="navigation %1$s" aria-label="%4$s"><div class="nav-links">%3$s</div></nav>'
);

/*
 * Ingen kommentarer (ejerens ønske 4. dec. 2026: kun spam). Formularen vises ikke, eksisterende
 * kommentarer skjules, og wp-comments-post.php afviser alt – også robotter, der poster direkte.
 */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );
add_filter( 'xmlrpc_enabled', '__return_false' );
add_action( 'pre_comment_on_post', static function () {
	wp_die( 'Kommentarer er slået fra.', '', [ 'response' => 403 ] );
} );
add_filter( 'wp_headers', static function ( array $h ): array {
	unset( $h['X-Pingback'] );
	return $h;
} );

/*
 * Automatiske opdateringer (ejerens ønske 4. dec. 2026): WordPress (også større versioner), alle plugins,
 * temaer og oversættelser. Kører via WP-cron (cronjobbet "wp cron event run --due-now" hvert 5. minut).
 */
add_filter( 'allow_major_auto_core_updates', '__return_false' );
add_filter( 'allow_minor_auto_core_updates', '__return_true' );
add_filter( 'auto_update_core', '__return_false' );
add_filter( 'auto_update_plugin', '__return_false', 50 );
add_filter( 'auto_update_theme', '__return_false', 50 );
add_filter( 'auto_update_translation', '__return_true' );
add_filter( 'automatic_updater_disabled', '__return_false', 99 );
// Vores eget tema og plugin ligger ikke på wordpress.org: tjek dem aldrig for opdateringer, så et fremmed
// tema/plugin med samme navn aldrig kan overskrive dem (de udrulles kun fra GitHub).
add_filter( 'site_transient_update_themes', static function ( $t ) {
	if ( is_object( $t ) && isset( $t->response['playform'] ) ) {
		unset( $t->response['playform'] );
	}
	return $t;
} );
add_filter( 'site_transient_update_plugins', static function ( $t ) {
	if ( is_object( $t ) && isset( $t->response['playform-feeds/playform-feeds.php'] ) ) {
		unset( $t->response['playform-feeds/playform-feeds.php'] );
	}
	return $t;
} );
add_filter( 'auto_update_theme', static fn( $u, $item ) => ( 'playform' === ( $item->theme ?? '' ) ) ? false : $u, 30, 2 );
add_filter( 'auto_update_plugin', static fn( $u, $item ) => ( 'playform-feeds/playform-feeds.php' === ( $item->plugin ?? '' ) ) ? false : $u, 30, 2 );
// Ingen mails om automatiske opdateringer (ejerens ønske 4. dec. 2026). Mails ved fejl, der gør sitet utilgængeligt (fatal error), kommer stadig.
add_filter( 'auto_core_update_send_email', '__return_false' );
add_filter( 'send_core_update_notification_email', '__return_false' );
add_filter( 'auto_plugin_update_send_email', '__return_false' );
add_filter( 'auto_theme_update_send_email', '__return_false' );
add_filter( 'automatic_updates_send_debug_email', '__return_false' );

/*
 * CPU-kvoten (8. dec. 2026): automatiske opdateringer af plugins/temaer og store WordPress-versioner er slået fra igen
 * (kun små sikkerhedsopdateringer af WordPress kører selv) – plugins opdateres samlet ved hånd. Matomos arkivering køres
 * én gang i døgnet (kl. 03:15, ejerens valg) i stedet for hver time.
 */
add_action(
	'init',
	static function () {
		$next = wp_get_scheduled_event( 'matomo_scheduled_archive' );
		if ( $next && 'daily' !== $next->schedule ) {
			wp_clear_scheduled_hook( 'matomo_scheduled_archive' );
			$t = ( new DateTimeImmutable( 'tomorrow 03:15', wp_timezone() ) )->getTimestamp();
			wp_schedule_event( $t, 'daily', 'matomo_scheduled_archive' );
		}
	},
	99
);
