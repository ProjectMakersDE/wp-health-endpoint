<?php
/**
 * Plugin Name: ProjectMakers Uptime and Server Monitor
 * Plugin URI:  https://github.com/ProjectMakersDE/wp-health-endpoint
 * Description: Lightweight public health/uptime endpoint plus internal server monitoring (DB, disk, CPU, RAM) with email alerts and token-protected diagnostics.
 * Version:     2.3.0
 * Author:      ProjectMakers
 * Author URI:  https://projectmakers.de
 * License:     GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: projectmakers-uptime-server-monitor
 * Domain Path: /languages
 * Requires PHP: 7.2
 * Requires at least: 5.3
 *
 * Public endpoints (all return JSON unless noted):
 *   GET /health                  -> pretty permalink (needs permalinks enabled)
 *   GET /?projectmakers_health=1 -> query fallback (works without permalinks)
 *   GET /wp-json/projectmakers-health-endpoint/v1/check -> REST route
 *   add &format=plain for a bare "OK" / "ERROR" body (ultra-terse monitors)
 *
 * Token-protected diagnostics (optional): define
 * PROJECTMAKERS_HEALTH_ENDPOINT_TOKEN in wp-config.php (or set a token on the
 * admin page), then pass ?token=... or the header X-Health-Token: ...
 *
 * @package ProjectMakersHealthEndpoint
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PROJECTMAKERS_HEALTH_ENDPOINT_VERSION', '2.3.0' );
define( 'PROJECTMAKERS_HEALTH_ENDPOINT_FILE', __FILE__ );
define( 'PROJECTMAKERS_HEALTH_ENDPOINT_DIR', plugin_dir_path( __FILE__ ) );
define( 'PROJECTMAKERS_HEALTH_ENDPOINT_URL', plugin_dir_url( __FILE__ ) );
define( 'PROJECTMAKERS_HEALTH_ENDPOINT_BASENAME', plugin_basename( __FILE__ ) );

require_once PROJECTMAKERS_HEALTH_ENDPOINT_DIR . 'includes/helpers.php';
require_once PROJECTMAKERS_HEALTH_ENDPOINT_DIR . 'includes/class-settings.php';
require_once PROJECTMAKERS_HEALTH_ENDPOINT_DIR . 'includes/class-endpoint.php';
require_once PROJECTMAKERS_HEALTH_ENDPOINT_DIR . 'includes/class-monitor.php';

/**
 * One-time upgrade from releases before 2.2.0, which stored their data under
 * unprefixed names. Moves the settings and the monitoring state to the
 * prefixed option names, removes the old cron event and refreshes the rewrite
 * rules so /health maps to the new query variable. Runs once per version.
 */
function projectmakers_health_endpoint_maybe_upgrade() {
	if ( PROJECTMAKERS_HEALTH_ENDPOINT_VERSION === get_option( 'projectmakers_health_endpoint_version' ) ) {
		return;
	}

	foreach ( array( 'settings', 'state' ) as $key ) {
		$legacy = get_option( 'health_endpoint_' . $key, null );

		if ( null === $legacy ) {
			continue;
		}

		if ( false === get_option( 'projectmakers_health_endpoint_' . $key ) ) {
			update_option( 'projectmakers_health_endpoint_' . $key, $legacy, false );
		}

		delete_option( 'health_endpoint_' . $key );
	}

	wp_clear_scheduled_hook( 'health_endpoint_cron' );

	add_action( 'init', 'projectmakers_health_endpoint_flush_rewrite_rules', 99 );

	update_option( 'projectmakers_health_endpoint_version', PROJECTMAKERS_HEALTH_ENDPOINT_VERSION );
}
add_action( 'plugins_loaded', 'projectmakers_health_endpoint_maybe_upgrade', 5 );

/**
 * Soft-flush the rewrite rules after the endpoint rule has been registered.
 */
function projectmakers_health_endpoint_flush_rewrite_rules() {
	flush_rewrite_rules( false );
}

/**
 * Wire everything up once WordPress is loaded.
 */
function projectmakers_health_endpoint_bootstrap() {
	ProjectMakers_Health_Endpoint_Endpoint::instance();
	ProjectMakers_Health_Endpoint_Monitor::instance();

	if ( is_admin() ) {
		ProjectMakers_Health_Endpoint_Settings::instance();
	}
}
add_action( 'plugins_loaded', 'projectmakers_health_endpoint_bootstrap' );

/**
 * Activation: register rewrite rule, flush, and (re)schedule monitoring cron.
 */
function projectmakers_health_endpoint_activate() {
	ProjectMakers_Health_Endpoint_Endpoint::instance()->register_rewrite_rules();
	flush_rewrite_rules();
	ProjectMakers_Health_Endpoint_Monitor::instance()->maybe_schedule();
}
register_activation_hook( __FILE__, 'projectmakers_health_endpoint_activate' );

/**
 * Deactivation: clean up rewrite rules and the scheduled cron.
 */
function projectmakers_health_endpoint_deactivate() {
	flush_rewrite_rules();
	ProjectMakers_Health_Endpoint_Monitor::unschedule();
}
register_deactivation_hook( __FILE__, 'projectmakers_health_endpoint_deactivate' );
