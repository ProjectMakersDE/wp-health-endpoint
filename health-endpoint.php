<?php
/**
 * Plugin Name: ProjectMakers Health Endpoint
 * Plugin URI:  https://github.com/ProjectMakersDE/wp-health-endpoint
 * Description: Lightweight public health/uptime endpoint plus internal server monitoring (DB, disk, CPU, RAM) with email alerts and token-protected diagnostics.
 * Version:     2.1.6
 * Author:      ProjectMakers
 * Author URI:  https://projectmakers.de
 * License:     GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: projectmakers-health-endpoint
 * Domain Path: /languages
 * Requires PHP: 7.2
 * Requires at least: 5.3
 *
 * Public endpoints (all return JSON unless noted):
 *   GET /health                  -> pretty permalink (needs permalinks enabled)
 *   GET /?health_check=1         -> query fallback (works without permalinks)
 *   GET /wp-json/health/v1/check -> REST route (works with plain permalinks)
 *   add &format=plain for a bare "OK" / "ERROR" body (ultra-terse monitors)
 *
 * Token-protected diagnostics (optional): define( 'HEALTH_ENDPOINT_TOKEN', '...' )
 * in wp-config.php (or set it on the admin page), then pass ?token=... or header
 * X-Health-Token: ...
 *
 * @package HealthEndpoint
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HEALTH_ENDPOINT_VERSION', '2.1.6' );
define( 'HEALTH_ENDPOINT_FILE', __FILE__ );
define( 'HEALTH_ENDPOINT_DIR', plugin_dir_path( __FILE__ ) );
define( 'HEALTH_ENDPOINT_URL', plugin_dir_url( __FILE__ ) );
define( 'HEALTH_ENDPOINT_BASENAME', plugin_basename( __FILE__ ) );

require_once HEALTH_ENDPOINT_DIR . 'includes/helpers.php';
require_once HEALTH_ENDPOINT_DIR . 'includes/class-settings.php';
require_once HEALTH_ENDPOINT_DIR . 'includes/class-endpoint.php';
require_once HEALTH_ENDPOINT_DIR . 'includes/class-monitor.php';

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
