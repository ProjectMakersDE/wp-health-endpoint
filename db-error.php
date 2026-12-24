<?php
/**
 * OPTIONAL drop-in - copy to wp-content/db-error.php
 *
 * Why: when WordPress cannot reach the database at bootstrap, core calls dead_db()
 * and renders this file (if present) INSTEAD of dying with a generic HTTP 500 page -
 * and this happens BEFORE any plugin loads. Without it, the ProjectMakers Uptime and Server Monitor plugin
 * never runs during a full DB outage, so the health URL would return WordPress's
 * own 500 error page rather than the plugin's 503 JSON.
 *
 * What this does: for health-check requests it returns the same 503 JSON the plugin
 * emits, so a DB outage is reported consistently to your monitor. Every other visitor
 * gets a minimal, friendly "service unavailable" page.
 *
 * This file is NOT loaded automatically from the plugin folder - copy it to
 * wp-content/db-error.php to activate it. It is plain PHP with no dependencies.
 *
 * @package ProjectMakersHealthEndpoint
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// dead_db() has already sent a 500 status. status_header() replaces it.
if ( ! headers_sent() ) {
	status_header( 503 );
	header( 'Retry-After: 30' );
	header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
}

// filter_input( INPUT_SERVER ) returns null under some FastCGI setups, so read
// $_SERVER. No WordPress sanitizer here: they read options from the dead database.
$projectmakers_health_endpoint_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) filter_var( wp_unslash( $_SERVER['REQUEST_URI'] ), FILTER_SANITIZE_URL ) : '';

// health_check is the query fallback of releases before 2.2.0.
$projectmakers_health_endpoint_is_health = (
	isset( $_GET['projectmakers_health'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks which response to send.
	|| isset( $_GET['health_check'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks which response to send.
	|| preg_match( '#/health/?(\?|$)#', $projectmakers_health_endpoint_uri )
	|| false !== strpos( $projectmakers_health_endpoint_uri, '/projectmakers-health-endpoint/v1/' )
);

if ( $projectmakers_health_endpoint_is_health ) {
	header( 'Content-Type: application/json; charset=utf-8' );
	echo wp_json_encode(
		array(
			'status' => 'error',
			'db'     => 'down',
			'time'   => gmdate( 'c' ),
		)
	);
	die();
}

header( 'Content-Type: text/html; charset=utf-8' );
?><!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="robots" content="noindex">
	<title>Service temporarily unavailable</title>
</head>
<body>
	<h1>Service temporarily unavailable</h1>
	<p>The site is undergoing brief maintenance. Please try again in a few minutes.</p>
</body>
</html>
<?php
die();
