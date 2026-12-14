<?php
namespace Playform\Feeds;

/**
 * Opretter og opdaterer WooCommerce-produkter (type "eksternt produkt") ud fra deres tilbud.
 * Felter, som redaktøren selv har rettet, overskrives ikke (se Locks).
 */
final class ProductSync {

	public const META_EAN        = '_pf_ean';
	public const META_BRAND      = '_pf_brand';
	public const META_IMAGE      = '_pf_image';
	public const META_FEED_DESC  = '_pf_feed_description';
	public const META_ATTR       = '_pf_attributes';
	public const META_SHOP       = '_pf_best_shop';
	public const META_SHOPS      = '_pf_shop_count';
	public const META_DELIVERY   = '_pf_delivery';
	public const META_RESTOCK    = '_pf_restock_date';
	public const META_DROP       = '_pf_drop_percent';
	public const META_REF_PRICE  = '_pf_reference_price';
	public const META_LOCKS      = '_pf_locks';
	public const META_CATEGORY   = '_pf_category';
	/** Eksterne produkter kan ikke have lagerstatus i WooCommerce, så vi gemmer den selv. */
	public const META_IN_STOCK   = '_pf_in_stock';
	public const META_OOS        = '_pf_oos_since'; // dato, hvor varen blev udsolgt hos alle butikker

	public static function create( array $offer, string $category ): int {
		$product = new \WC_Product_External();
		$product->set_name( $offer['name'] );
		$product->set_status( self::status_for( $category ) );
		$product->set_regular_price( (string) $offer['price'] );
		$product->set_product_url( $offer['url'] );
		$product->set_button_text( 'Gå til butik' );
		$product->set_category_ids( array_filter( [ Install::category_id( $category ) ] ) );
		$product->set_short_description( '' );
		$id = $product->save();

		update_post_meta( $id, self::META_EAN, $offer['ean'] );
		update_post_meta( $id, self::META_BRAND, $offer['brand'] );
		update_post_meta( $id, self::META_CATEGORY, $category );
		return $id;
	}

	/**
	 * Genberegner produktet ud fra dets aktive tilbud: pris, link, lager, billede, antal butikker og rabat.
	 */
	public static function refresh( int $product_id, string $today ): void {
		$product = wc_get_product( $product_id );
		if ( ! $product instanceof \WC_Product_External ) {
			return;
		}
		$offers = Offers::for_product( $product_id );
		$locks  = (array) get_post_meta( $product_id, self::META_LOCKS, true );

		if ( ! $offers ) {
			// Ingen butik sælger det længere: siden bliver liggende som "ikke på lager".
			update_post_meta( $product_id, self::META_IN_STOCK, 0 );
			update_post_meta( $product_id, self::META_SHOPS, 0 );
			// Uden tilbud og uden billede er der intet at vise: skjul produktet (siden bliver ikke slettet).
			if ( '' === (string) get_post_meta( $product_id, self::META_IMAGE, true ) && 'publish' === $product->get_status() ) {
				$product->set_status( 'draft' );
				$product->save();
			}
			delete_post_meta( $product_id, self::META_DROP );
			return;
		}

		$best  = $offers[0];
		$price = (float) $best['price'];
		$product->set_regular_price( (string) $price );
		$product->set_sale_price( '' );
		$product->set_product_url( $best['url'] );

		$category = $best['category'];
		if ( empty( $locks['category'] ) && $category ) {
			$subs = Subcategories::match( $category, $best['name'], (array) get_post_meta( $product_id, self::META_ATTR, true ), (string) get_post_meta( $product_id, self::META_FEED_DESC, true ) );
			$product->set_category_ids( Subcategories::term_ids( $category, $subs ) );
			update_post_meta( $product_id, self::META_CATEGORY, $category );
			if ( $product->get_status() !== 'publish' || $category === Config::uncategorized_slug() ) {
				$product->set_status( self::status_for( $category ) );
			}
		}
		if ( empty( $locks['name'] ) ) {
			$product->set_name( $best['name'] );
		}
		$image = '';
		foreach ( $offers as $o ) {
			if ( $o['image'] ) {
				$image = $o['image'];
				break;
			}
		}
		// Uden billede er det typisk en udgået vare eller en reservedel – den vises ikke, før der kommer et billede.
		if ( '' === $image || self::long_sold_out( $product_id, (int) $best['in_stock'] ) ) {
			$product->set_status( 'draft' );
		} elseif ( 'draft' === $product->get_status() && ( $product->get_meta( self::META_CATEGORY ) ?: $category ) !== Config::uncategorized_slug() ) {
			$product->set_status( 'publish' );
		}
		$product->save();

		update_post_meta( $product_id, self::META_IMAGE, $image );
		update_post_meta( $product_id, self::META_IN_STOCK, (int) $best['in_stock'] );
		self::write_flat_attributes( $product_id, (array) get_post_meta( $product_id, self::META_ATTR, true ) );
		update_post_meta( $product_id, self::META_SHOP, $best['shop'] );
		$shop_keys = array_values( array_unique( array_column( $offers, 'shop' ) ) );
		update_post_meta( $product_id, self::META_SHOPS, count( $shop_keys ) );
		update_post_meta( $product_id, '_pf_shop_list', '|' . implode( '|', $shop_keys ) . '|' );
		update_post_meta( $product_id, self::META_DELIVERY, $best['delivery'] );
		update_post_meta( $product_id, self::META_RESTOCK, $best['restock_date'] ?: '' );
		if ( $best['brand'] ) {
			update_post_meta( $product_id, self::META_BRAND, $best['brand'] );
		}

		$drop = (int) $best['in_stock'] ? PriceHistory::drop( $product_id, $price, $today ) : null;
		if ( $drop ) {
			update_post_meta( $product_id, self::META_DROP, $drop['percent'] );
			update_post_meta( $product_id, self::META_REF_PRICE, $drop['reference'] );
		} else {
			delete_post_meta( $product_id, self::META_DROP );
			delete_post_meta( $product_id, self::META_REF_PRICE );
		}
		$low = (int) $best['in_stock'] ? PriceHistory::low_since( $product_id, $price ) : '';
		if ( $low ) {
			update_post_meta( $product_id, '_pf_low_since', $low );
		} else {
			delete_post_meta( $product_id, '_pf_low_since' );
		}
	}

	/**
	 * Retter produkter, hvor lagerstatus/pris/butik (metafelterne) ikke længere passer til tilbuddene –
	 * fx "Hos Pro Outdoor" på lager, men butikkens tilbud er udsolgt eller dets side er væk. Køres efter hver import.
	 * @return int antal rettede produkter
	 */
	/**
	 * Spar CPU (21. nov. 2026, ejerens valg): udsolgt hos alle butikker i over 60 dage → skjult (kladde). Kommer varen
	 * på lager igen, vises den igen ved næste import. Prishistorik over 12 måneder slettes.
	 */
	public static function long_sold_out( int $product_id, int $in_stock ): bool {
		if ( $in_stock ) {
			delete_post_meta( $product_id, self::META_OOS );
			return false;
		}
		$since = (string) get_post_meta( $product_id, self::META_OOS, true );
		if ( '' === $since ) {
			update_post_meta( $product_id, self::META_OOS, current_time( 'Y-m-d' ) );
			return false;
		}
		return $since < gmdate( 'Y-m-d', current_time( 'timestamp' ) - 60 * DAY_IN_SECONDS );
	}

	/** Dagligt: markér udsolgte varer, skjul dem efter 60 dage, ryd gammel prishistorik. */
	public static function daily_cleanup(): int {
		global $wpdb;
		$pm    = $wpdb->postmeta;
		$today = current_time( 'Y-m-d' );
		$limit = gmdate( 'Y-m-d', current_time( 'timestamp' ) - 60 * DAY_IN_SECONDS );
		$wpdb->query( "DELETE o FROM $pm o JOIN $pm s ON s.post_id = o.post_id AND s.meta_key = '" . self::META_IN_STOCK . "' AND s.meta_value = '1' WHERE o.meta_key = '" . self::META_OOS . "'" );
		$wpdb->query( $wpdb->prepare( "INSERT INTO $pm (post_id, meta_key, meta_value) SELECT s.post_id, %s, %s FROM $pm s LEFT JOIN $pm o ON o.post_id = s.post_id AND o.meta_key = %s WHERE s.meta_key = %s AND s.meta_value = '0' AND o.meta_id IS NULL", self::META_OOS, $today, self::META_OOS, self::META_IN_STOCK ) );
		$hidden = (int) $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} p JOIN $pm o ON o.post_id = p.ID AND o.meta_key = %s SET p.post_status = 'draft' WHERE p.post_type = 'product' AND p.post_status = 'publish' AND o.meta_value < %s", self::META_OOS, $limit ) );
		$h = PriceHistory::table();
		$wpdb->query( $wpdb->prepare( "DELETE FROM $h WHERE recorded_on < %s", gmdate( 'Y-m-d', current_time( 'timestamp' ) - 365 * DAY_IN_SECONDS ) ) );
		// 22. nov. 2026 (databasen over 1 GB): historik for skjulte/slettede produkter, gamle inaktive tilbud,
		// færdige baggrundsjob – og komprimering af uændrede dage. OPTIMIZE frigiver pladsen om søndagen.
		$gone  = (int) $wpdb->query( "DELETE h FROM $h h LEFT JOIN {$wpdb->posts} p ON p.ID = h.product_id AND p.post_status = 'publish' WHERE p.ID IS NULL" );
		$gone += PriceHistory::compact( 240 );
		$o     = Offers::table();
		$gone += (int) $wpdb->query( $wpdb->prepare( "DELETE FROM $o WHERE active = 0 AND last_seen < %s", gmdate( 'Y-m-d H:i:s', time() - 60 * DAY_IN_SECONDS ) ) );
		foreach ( [ 'actionscheduler_logs', 'actionscheduler_actions' ] as $as ) {
			if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->prefix . $as ) ) ) {
				$gone += (int) $wpdb->query( 'actionscheduler_logs' === $as ? "DELETE FROM {$wpdb->prefix}actionscheduler_logs WHERE log_date_gmt < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 7 DAY)" : "DELETE FROM {$wpdb->prefix}actionscheduler_actions WHERE status IN ('complete','failed','canceled') AND scheduled_date_gmt < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 7 DAY)" );
			}
		}
		// Forældede transients: først værdierne (før blev kun timeout-rækkerne slettet, og værdierne blev liggende), så timeouts.
		$gone += (int) $wpdb->query( "DELETE a FROM {$wpdb->options} a JOIN {$wpdb->options} t ON t.option_name = CONCAT('_transient_timeout_', SUBSTRING(a.option_name, 12)) WHERE a.option_name LIKE '\\_transient\\_%' AND a.option_name NOT LIKE '\\_transient\\_timeout\\_%' AND t.option_value < UNIX_TIMESTAMP()" );
		$gone += (int) $wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_timeout\\_%' AND option_value < UNIX_TIMESTAMP()" );
		update_option( 'playform_image_purge_last', [ 'time' => current_time( 'mysql' ), 'deleted' => ImageCache::purge_inactive() ], false );
		if ( $gone > 50000 || '7' === current_time( 'N' ) ) {
			foreach ( [ $h, $o, $wpdb->postmeta, $wpdb->options ] as $tbl ) {
				$wpdb->query( "OPTIMIZE TABLE $tbl" );
			}
		}
		if ( $hidden ) {
			wp_cache_flush();
		}
		return $hidden;
	}

	public static function heal_stock(): int {
		global $wpdb;
		$t    = Offers::table();
		$live = "o.product_id = m.post_id AND o.active = 1 AND o.in_stock = 1 AND ( o.link_dead_url IS NULL OR o.link_dead_url <> o.url )";
		$ids  = array_map( 'intval', (array) $wpdb->get_col(
			"SELECT m.post_id FROM {$wpdb->postmeta} m WHERE m.meta_key = '" . self::META_IN_STOCK . "' AND (
				( m.meta_value = '1' AND NOT EXISTS ( SELECT 1 FROM $t o WHERE $live ) )
				OR ( m.meta_value <> '1' AND EXISTS ( SELECT 1 FROM $t o WHERE $live ) ) )"
		) );
		$today = current_time( 'Y-m-d' );
		foreach ( $ids as $id ) {
			self::refresh( $id, $today );
		}
		return count( $ids );
	}

	public static function save_texts_and_attributes( int $product_id, array $offer, string $category ): void {
		$current = get_post_meta( $product_id, self::META_FEED_DESC, true );
		if ( strlen( $offer['description'] ) > strlen( (string) $current ) ) {
			update_post_meta( $product_id, self::META_FEED_DESC, $offer['description'] );
		}
		$attr = Attributes::extract( $offer, $category );
		$old  = (array) get_post_meta( $product_id, self::META_ATTR, true );
		$all  = array_merge( $attr, $old );
		update_post_meta( $product_id, self::META_ATTR, $all );
		self::write_flat_attributes( $product_id, $all );
	}

	/** Hver egenskab også som eget felt, så kategorisiden kan filtrere på dem. */
	private static function write_flat_attributes( int $product_id, array $all ): void {
		foreach ( [ 'foldable', 'incline', 'max_speed', 'max_weight', 'weight_kg' ] as $key ) {
			if ( array_key_exists( $key, $all ) ) {
				update_post_meta( $product_id, '_pf_' . $key, is_bool( $all[ $key ] ) ? (int) $all[ $key ] : $all[ $key ] );
			}
		}
	}

	private static function status_for( string $category ): string {
		// Ukategoriserede produkter holdes skjult, indtil de er sorteret.
		return $category === Config::uncategorized_slug() ? 'draft' : 'publish';
	}
}
