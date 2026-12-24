=== ProjectMakers Uptime and Server Monitor ===
Contributors: projectmakers
Tags: health check, uptime, monitoring, diagnostics, cron
Requires at least: 5.3
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.3.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Lightweight public health endpoint and optional internal server monitoring for WordPress.

== Description ==

ProjectMakers Uptime and Server Monitor exposes a small public endpoint for uptime monitors and confirms that WordPress and the database are responding. The public payload is intentionally minimal and only returns status, database state, and time.

The plugin can also run internal server checks for database connectivity, disk usage, CPU load, and RAM usage. It can send email alerts when configured thresholds are breached.

Key features:

* Public health endpoint for uptime monitors.
* Pretty URL, query-string fallback, and REST endpoint.
* Optional plain-text OK/ERROR response.
* Optional token-protected diagnostics payload.
* Internal database, disk, CPU, and RAM monitoring.
* Configurable internal check interval.
* Email alerts with cooldown and optional recovery notifications.
* Admin page for live status, endpoint URLs, monitoring settings, and token generation.

The public endpoint does not expose sensitive diagnostics. Extended diagnostics require a configured token.

= Privacy and external services =

The plugin does not connect to any external service and sends no data to third parties. It only answers requests that your uptime monitor sends to your own site. Alert emails are sent through `wp_mail()` to the addresses you enter on the settings page, or to the site admin address if none is set.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/projectmakers-uptime-server-monitor/` directory, or install the plugin ZIP through the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Open **Health** in the WordPress admin menu.
4. Copy one of the listed endpoint URLs into your uptime monitor.
5. Optionally enable internal monitoring and configure alert recipients and thresholds.

== Frequently Asked Questions ==

= Which endpoint should I monitor? =

For most sites, use `https://example.com/?projectmakers_health=1` or `https://example.com/wp-json/projectmakers-health-endpoint/v1/check`. These variants are less likely to be affected by full-page caching than the pretty `/health` URL.

= Does the public endpoint expose sensitive data? =

No. The public endpoint only exposes `status`, `db`, and `time`. Detailed diagnostics require a valid token.

= Can I generate a diagnostics token in the admin? =

Yes. The settings page includes a **Generate token** button unless the `PROJECTMAKERS_HEALTH_ENDPOINT_TOKEN` constant is defined in `wp-config.php`.

= How often does internal monitoring run? =

The interval is configurable. Available intervals are 1, 2, 5, 10, 15, 30, and 60 minutes. WP-Cron depends on site traffic, so low-traffic sites should use a real server cron.

= What does the included db-error.php file do? =

When the database is down while WordPress boots, no plugin can run. WordPress then loads `wp-content/db-error.php` if it exists. The plugin ships an optional `db-error.php` that answers health requests with the same 503 JSON. It is never installed automatically. Copy it to `wp-content/` yourself if you want it.

= Does this replace an external uptime monitor? =

No. The internal monitor is useful for local alerts, but an external uptime monitor is still recommended to detect complete outages.

== Upgrade Notice ==

= 2.3.0 =
New plugin name and folder. Deactivate the old plugin first, then activate this one. Do not use Delete on the old plugin, it removes the shared settings.

= 2.2.0 =
Settings move to prefixed option names automatically. If a monitor uses /wp-json/health/v1/check, switch it to /wp-json/projectmakers-health-endpoint/v1/check.

== Changelog ==

= 2.3.0 =

* Renamed the plugin to ProjectMakers Uptime and Server Monitor, with the new slug, folder and text domain projectmakers-uptime-server-monitor.
* Endpoint URLs, settings, constants and filters are unchanged.

= 2.2.0 =

* Prefixed all options, hooks, constants, the cron event, the query variable and the REST namespace, with an automatic upgrade of existing settings.
* New query fallback `?projectmakers_health=1` (the old `?health_check=1` still works) and new REST route `/wp-json/projectmakers-health-endpoint/v1/check`.
* Removed the `shell_exec()` fallback for the CPU core count.
* Marked the plugin as tested up to WordPress 7.2.

= 2.1.6 =

* Marked the plugin as tested up to WordPress 7.1.
* Replaced the license notice with the full GPL-3.0 text and set the license fields to GPLv3 or later.

= 2.1.5 =

* Replaced PHP namespaces with explicitly prefixed global classes and functions to satisfy WordPress.org prefix checks.

= 2.1.4 =

* Changed the text domain to projectmakers-health-endpoint for WordPress.org Plugin Check compatibility.
* Updated release packaging to use the projectmakers-health-endpoint plugin directory.

= 2.1.3 =

* Renamed the WordPress-facing plugin name to ProjectMakers Health Endpoint for Plugin Directory naming compliance.
* Added a WordPress.org readme.txt.
* Added a GitHub Actions workflow for WordPress Plugin Check.
* Removed the custom GitHub self-updater for WordPress.org plugin compliance.

= 2.1.2 =

* Removed GitHub token settings.
* Added configurable internal monitoring interval.
* Added last-check duration reporting.
* Added diagnostics token generation.
* Updated the admin footer.

= 2.1.1 =

* Prepared the repository for public open-source release.
* Rewrote public documentation in English with generic examples.
* Added WordPress translation metadata and a POT template.
* Cleaned public-facing descriptions and security guidance.

= 2.1.0 =

* Added admin page with live status, endpoint list, and settings.
* Added internal cron monitoring for database, disk, CPU, and RAM.
* Added configurable thresholds, sustained checks, cooldown, and optional recovery emails.
* Added manual check and test email actions.
* Added plain-text OK/ERROR monitor responses.
* Added GitHub release ZIP build workflow.

= 2.0.0 =

* Added REST route, query-string fallback, and token-protected diagnostics.
* Added fail-fast database checks, HEAD support, and optional `db-error.php` drop-in.
