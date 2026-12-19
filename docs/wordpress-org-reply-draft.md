# Draft: Reply To The WordPress.org Plugins Team

Draft only. The maintainer sends it as a reply in the existing review thread,
after uploading the 2.2.0 ZIP on the submission page. Replace the bracketed
placeholder before sending. Background: [wordpress-org-review.md](wordpress-org-review.md).

---

Hello Plugins Team,

thank you for the review of ProjectMakers Health Endpoint.
We have uploaded version 2.2.0, which addresses the points raised and a few more we found in our own check.

**1. Unique prefixes**
All global names now use the prefix `projectmakers_health_endpoint` (functions, classes, options, hooks, cron event) or `PROJECTMAKERS_HEALTH_ENDPOINT_` (constants).
The REST namespace is now `projectmakers-health-endpoint/v1`, the query variable `projectmakers_health` and the style handle `projectmakers-health-endpoint-admin`.
Existing settings are moved to the new option names automatically on update.
For existing installs the plugin still reads the old `?health_check=1` parameter and the old `HEALTH_ENDPOINT_TOKEN` and `HEALTH_ENDPOINT_SLUG` constants, but it no longer defines or registers any unprefixed name.

**2. Tested up to**
The readme now states `Tested up to: 7.2`.

**3. No system commands**
The `shell_exec()` fallback for the CPU core count has been removed.
The plugin only reads `/proc` and `/sys` files, guarded by `is_readable()`.

**4. External services**
The plugin does not call any external service.
The readme has a new "Privacy and external services" section that says so and explains that alert emails go through `wp_mail()` to addresses the site owner enters.

**5. Sanitizing, escaping and nonces**
All input from `$_GET` and `$_SERVER` is unslashed and sanitized, all output is escaped, and every admin action checks a nonce and `manage_options`.
Each remaining `phpcs:ignore` names the sniff and the reason.

**6. Optional db-error.php drop-in**
The plugin ships an optional `db-error.php` that is never installed automatically.
The readme FAQ explains that site owners copy it to `wp-content/` themselves.

Plugin Check 2.2.0 reports no errors and no warnings for this version on WordPress 7.2.
Please let us know if anything else needs to change.

Best regards,
[Name]
ProjectMakers
