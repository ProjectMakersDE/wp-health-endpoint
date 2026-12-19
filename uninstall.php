<?php
/**
 * Uninstall cleanup: remove options and the scheduled monitoring event.
 *
 * @package ProjectMakersHealthEndpoint
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'projectmakers_health_endpoint_settings' );
delete_option( 'projectmakers_health_endpoint_state' );
delete_option( 'projectmakers_health_endpoint_version' );
wp_clear_scheduled_hook( 'projectmakers_health_endpoint_cron' );

// Data of releases before 2.2.0, in case the site never ran the upgrade.
delete_option( 'health_endpoint_settings' );
delete_option( 'health_endpoint_state' );
wp_clear_scheduled_hook( 'health_endpoint_cron' );
