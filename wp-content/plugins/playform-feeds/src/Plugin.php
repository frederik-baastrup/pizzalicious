<?php
namespace Playform\Feeds;

final class Plugin {

	public static function boot(): void {
		Deploy::register(); // udrulning fra GitHub Actions (15. dec. 2026)
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		add_action( 'init', [ Install::class, 'maybe_upgrade' ], 20 );
		Cron::register();
		Frontend::register();
		Newsletter::register();
		if ( is_admin() ) {
			Admin::register();
			AdminTexts::register();
		}
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			\WP_CLI::add_command( 'playform', Cli::class );
		}
	}
}
