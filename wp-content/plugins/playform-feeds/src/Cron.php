<?php
namespace Playform\Feeds;

/**
 * Importen kører kl. 05:30 dansk tid.
 * På hostingen bør et rigtigt cronjob kalde: wp playform import (se README).
 */
final class Cron {

	public const HOOK = 'playform_feeds_import';
	public const STEP = 'playform_feeds_import_step';
	public const AFTER = 'playform_feeds_after_step';
	public const STATE_OPTION = 'playform_cron_import_state';

	public static function register(): void {
		add_action( self::HOOK, [ self::class, 'run' ] );
		add_action( self::STEP, [ self::class, 'step' ] );
		add_action( self::AFTER, [ self::class, 'after' ] );
		ImageCache::register();
		if ( get_option( 'playform_cron_v' ) !== '2' ) { // nulstil den første baggrundsimport, hvor alle feeds fejlede
			delete_option( self::STATE_OPTION );
			update_option( 'playform_cron_v', '2', false );
		}
	}

	public static function schedule(): void {
		if ( wp_next_scheduled( self::HOOK ) ) {
			return;
		}
		$tz   = new \DateTimeZone( 'Europe/Copenhagen' );
		$next = new \DateTime( 'today 05:30', $tz );
		$now  = new \DateTime( 'now', $tz );
		while ( $next <= $now ) {
			$next->modify( '+12 hours' );
		}
		wp_schedule_event( $next->getTimestamp(), 'twicedaily', self::HOOK );
	}

	public static function unschedule(): void {
		wp_clear_scheduled_hook( self::HOOK );
	}

	/**
	 * WP-cron kl. 05:30/17:30 starter importen (16. dec. 2026, efter flytningen til egen server).
	 * WP-cron kaldes over HTTP, hvor en hel import ville blive afbrudt af tidsgrænsen. Derfor kører den
	 * i bidder som "Kør import nu": højst ca. 3 min. pr. kald, tilstanden gemmes efter hver bid, og
	 * næste bid planlægges, til importen er færdig. Kun én fuld import pr. 20 timer (kl. 17:30 springes over).
	 */
	public static function run(): void {
		if ( (int) get_option( 'playform_last_full_import', 0 ) > time() - 20 * HOUR_IN_SECONDS ) {
			return;
		}
		$state = get_option( self::STATE_OPTION );
		if ( ! is_array( $state ) || strtotime( ( $state['started'] ?? '' ) . ' UTC' ) < time() - 12 * HOUR_IN_SECONDS ) {
			update_option( self::STATE_OPTION, Admin::fresh_state(), false );
		}
		self::step();
	}

	/** Én eller flere bidder af importen (højst ca. 3 min.), derefter planlægges næste bid. */
	public static function step(): void {
		update_option( 'playform_cron_seen', time(), false );
		if ( ! function_exists( 'download_url' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php'; // ikke indlæst i WP-cron – uden den fejlede alle feeds
		}
		$state = get_option( self::STATE_OPTION );
		if ( ! is_array( $state ) ) {
			return;
		}
		if ( get_transient( 'playform_feeds_running' ) ) {
			// En anden bid kører (eller døde). Prøv igen senere, så importen aldrig går i stå.
			if ( ! wp_next_scheduled( self::STEP ) ) {
				wp_schedule_single_event( time() + 5 * MINUTE_IN_SECONDS, self::STEP );
			}
			return;
		}
		$limit = PHP_SAPI === 'cli' ? 540 : 180; // systemets cronjob (php-cli) har ingen tidsgrænse
		set_transient( 'playform_feeds_running', 1, $limit + 120 );
		@ignore_user_abort( true ); // phpcs:ignore
		@set_time_limit( $limit + 120 ); // phpcs:ignore
		// Vagthund: dør processen midt i en bid (tidsgrænse, afbrudt forbindelse), fortsætter importen alligevel.
		wp_clear_scheduled_hook( self::STEP );
		wp_schedule_single_event( time() + $limit + 180, self::STEP );
		$t0   = time();
		$done = false;
		try {
			while ( time() - $t0 < $limit ) {
				$res = Admin::run_one_unit( $state, self::STATE_OPTION );
				if ( ! empty( $res['done'] ) ) {
					$done = true;
					break;
				}
				update_option( self::STATE_OPTION, $state, false );
			}
		} catch ( \Throwable $e ) {
			error_log( 'Baggrundsimport: ' . $e->getMessage() ); // phpcs:ignore
			update_option( self::STATE_OPTION, $state, false );
		} finally {
			delete_transient( 'playform_feeds_running' );
		}
		wp_clear_scheduled_hook( self::STEP );
		if ( $done ) {
			// Kun en import, der rent faktisk læste varer, spærrer de næste 20 timer.
			if ( array_sum( array_column( (array) ( $state['shops_stats'] ?? [] ), 'read' ) ) > 0 ) {
				update_option( 'playform_last_full_import', time(), false );
			}
			wp_schedule_single_event( time() + 30, self::AFTER );
		} else {
			wp_schedule_single_event( time() + 30, self::STEP );
		}
	}

	/** AI, linktjek og oprydning efter en færdig baggrundsimport. */
	public static function after(): void {
		@set_time_limit( 600 ); // phpcs:ignore
		self::after_import();
	}

	/** AI-sortering og nye produkttekster. Kører efter hver fuld import (både WP-cron og `wp playform import`). */
	public static function after_import(): int {
		do_action( 'playform_feeds_after_import' ); // fx temaets ugentlige tjek af købsguides
		try {
			LinkCheck::run(); // døde produktsider hos butikkerne
		} catch ( \Throwable $e ) {
			error_log( Config::site()['name'] . ' linktjek: ' . $e->getMessage() ); // phpcs:ignore
		}
		try {
			ProductSync::daily_cleanup(); // udsolgt > 60 dage skjules, prishistorik > 12 mdr. slettes
		} catch ( \Throwable $e ) {
			error_log( 'Oprydning: ' . $e->getMessage() ); // phpcs:ignore
		}
		try {
			ProductSync::heal_stock(); // lagerstatus, der ikke passer til tilbuddene
		} catch ( \Throwable $e ) {
			error_log( 'Lagertjek: ' . $e->getMessage() ); // phpcs:ignore
		}
		if ( ! Ai::enabled() ) {
			update_option( 'playform_ai_status', [ 'time' => current_time( 'mysql' ), 'done' => 0, 'error' => 'Der er ingen API-nøgle.' ], false );
			return 0;
		}
		$error = '';
		try {
			AiClassifier::run( 400 );
		} catch ( \Throwable $e ) {
			$error = 'Sortering: ' . $e->getMessage(); // stop ikke teksterne, fordi sorteringen fejler
		}
		if ( ! get_option( 'playform_ai_per_run_v3' ) ) {
			update_option( 'playform_ai_texts_per_run', 100 ); // 6. nov. 2026: tilbage til 100 pr. import (200 i døgnet)
			update_option( 'playform_ai_per_run_v3', 1, false );
		}
		$n    = (int) get_option( 'playform_ai_texts_per_run', 100 ); // 2 importer i døgnet × 100 = dagens loft på 200
		$done = self::write_texts( $n, $error );
		return $done;
	}

	/** Skriver op til $n nye tekster og gemmer status (vises under Værktøjer → Playform Feeds). */
	public static function write_texts( int $n, string $error = '' ): int {
		$done  = 0;
		$queue = $n > 0 ? AiWriter::queue( $n ) : [];
		foreach ( $queue as $id ) {
			try {
				AiWriter::generate( (int) $id );
				++$done;
			} catch ( \Throwable $e ) {
				$error = $e->getMessage(); // fx manglende kredit eller dagens loft – prøv igen næste gang
				break;
			}
		}
		update_option( 'playform_ai_status', [ 'time' => current_time( 'mysql' ), 'done' => $done, 'queued' => count( $queue ), 'error' => $error ], false );
		// Besked til ejeren, når der ikke er flere produkter at skrive til (første gang) – og hvis jobbet er stoppet af en fejl.
		$site = Config::site();
		$to   = (string) get_option( 'admin_email' );
		if ( $n > 0 && ! $queue && $to && ! get_option( 'playform_ai_done_mailed' ) ) {
			update_option( 'playform_ai_done_mailed', current_time( 'mysql' ), false );
			wp_mail( $to, $site['name'] . ': alle produkter har nu en tekst', "Hej\n\nAI-jobbet på " . $site['name'] . " har ikke flere produkter uden tekst. Nye produkter fra kommende importer får tekst automatisk.\n\nTekster, der ikke bestod faktatjekket, venter under Produkter → Tekster til godkendelse.\n" );
		} elseif ( $error && ! str_contains( $error, 'loft' ) && $to && get_option( 'playform_ai_error_mailed' ) !== substr( $error, 0, 80 ) ) {
			update_option( 'playform_ai_error_mailed', substr( $error, 0, 80 ), false );
			wp_mail( $to, $site['name'] . ': AI-teksterne er stoppet', "Hej\n\nAI-jobbet på " . $site['name'] . " stoppede med fejlen:\n\n" . $error . "\n\nTjek API-nøglen og kreditten hos Anthropic. Jobbet prøver igen efter næste import.\n" );
		}
		if ( ! $queue ) {
			// Køen er tom nu, men nye produkter kan komme: tillad en ny "alle har tekst"-mail, hvis køen senere fyldes og tømmes igen.
			update_option( 'playform_ai_queue_was_empty', 1, false );
		} elseif ( get_option( 'playform_ai_queue_was_empty' ) ) {
			delete_option( 'playform_ai_queue_was_empty' );
			delete_option( 'playform_ai_done_mailed' );
		}
		return $done;
	}
}
