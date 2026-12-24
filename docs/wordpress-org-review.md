# WordPress.org Review: Status And Fixes

The `docs/` folder is excluded from the plugin ZIP.

## Review Of 2026-12-23 And 2.3.0

The Plugins Team answered the 2.2.0 submission with an automated pre-review
(`AUTOPREREVIEW TRM`). The only open point is the name, no code issue was
reported. Deadline: 90 days, about 2027-03-23.

- **Too similar:** "ProjectMakers Health Endpoint" resembles the existing
  plugin `health-endpoint`, which does the same thing.
- **Possible trademark:** "ProjectMakers" is our own company. The reply says so.

Version 2.3.0 takes the name the team suggested: display name "ProjectMakers
Uptime and Server Monitor", slug, folder, main file and text domain
`projectmakers-uptime-server-monitor`. The slug was free on 2026-12-24.

Unchanged on purpose, because these names are already unique and a change
would break monitors and settings: the prefix `projectmakers_health_endpoint`,
the constants, the REST namespace `projectmakers-health-endpoint/v1`, the
admin page slug and `/health`.

Checked on 2026-12-24 on WordPress 7.2 (PHP 8.3, MariaDB 11):

- Plugin Check with `--include-experimental`: no errors, no warnings.
- Switch from 2.2.0: deactivate old, activate new. Settings identical, cron
  event back on the stored interval, all endpoint URLs answer 200, token
  diagnostics and admin page work. Uninstall leaves no options and no cron.
- Activating 2.3.0 while 2.2.0 is active is refused by WordPress ("Cannot
  redeclare"), the site stays up.
- **Delete** on the old plugin would remove the shared settings. Remove its
  folder by SSH instead, see the README.

Uploaded on 2026-12-24 through the account `projectmakers`, confirmed by the
submission page. The assigned slug there is still the old one.

Open: the reply
([wordpress-org-reply-draft.md](wordpress-org-reply-draft.md)) in the review
thread, then the switch on sachsersatzteile.de and saxonette-ersatzteile.de.

## Earlier State: 2.2.0 (2026-12-19)

This part records why the submission was pending before 2.2.0, what 2.2.0
changed, and how each point was checked.

## Where The Review Stands

The plugin is not in the directory yet. The public plugin API returns
`Plugin not found` for the slug `projectmakers-health-endpoint`.

The review emails of the Plugins Team were not found in the maintainer's
mail client, so the exact wording of the last review is not on record here.
The points below are taken from the changes made in reaction to earlier
reviews (changelog 2.1.3 to 2.1.6) and from a fresh check against the rules
the team applies.

| Release | Change made for the review |
|---|---|
| 2.1.3 | Display name changed from "Health Endpoint" to "ProjectMakers Health Endpoint", self-updater removed, `readme.txt` added |
| 2.1.4 | Text domain changed to the slug `projectmakers-health-endpoint` |
| 2.1.5 | PHP namespace replaced with prefixed class and function names |
| 2.1.6 | Full GPL-3.0 text, "GPLv3 or later" in all headers, tested up to 7.1 |

## Why 2.1.6 Still Fails

1. **Generic names.** Classes and functions were prefixed in 2.1.5, but
   everything else still used `health_endpoint` or `health`: the constants
   `HEALTH_ENDPOINT_VERSION`, `_FILE`, `_DIR`, `_URL`, `_BASENAME`, the
   options, the cron hook and schedules, the filters, the admin-post actions
   and nonces, the style handle, the query variable `health_check` and the
   REST namespace `health/v1`. The directory already has a plugin with the
   slug `health-endpoint` (another author, about 3,000 installs). It defines
   `HEALTH_ENDPOINT_VERSION` too and uses the same `health_check` query
   variable, so both plugins on one site collide. The team requires a unique
   prefix on every global name.
2. **Tested up to.** WordPress 7.2 is current. Plugin Check reports
   `outdated_tested_upto_header` as an error for `Tested up to: 7.1`.
3. **`shell_exec()`.** The CPU core count fell back to `shell_exec( 'nproc' )`.
   Running system commands is a frequent review objection.
4. **Changelog of another plugin.** The readme listed a version 1.0.3, the
   version of the other `health-endpoint` plugin. This plugin never had it.

## What 2.2.0 Changes

- Every global name uses `projectmakers_health_endpoint` (PHP, options,
  hooks, cron), `PROJECTMAKERS_HEALTH_ENDPOINT_` (constants) or
  `projectmakers-health-endpoint` (REST namespace, style handle). The query
  variable is `projectmakers_health`.
- Existing sites upgrade automatically: settings, monitoring state and the
  cron event move to the new names on the first request after the update,
  and the rewrite rules are refreshed. `?health_check=1` and the constants
  `HEALTH_ENDPOINT_TOKEN` and `HEALTH_ENDPOINT_SLUG` are still read. The
  plugin never defines or registers them.
- The old REST route `/wp-json/health/v1/check` is gone. Monitors using it
  must switch to `/wp-json/projectmakers-health-endpoint/v1/check`.
- `shell_exec()` removed. Every remaining `phpcs:ignore` names its sniff and
  a reason.
- `readme.txt`: tested up to 7.2, a "Privacy and external services" section
  (the plugin calls no external service), an FAQ entry on `db-error.php`, an
  upgrade notice, the foreign 1.0.3 entry removed.
- `db-error.php`: answers with HTTP 503 instead of the 500 that WordPress
  sends before loading it, detects `/health` again under FastCGI (where
  `filter_input( INPUT_SERVER )` returns null), uses `wp_json_encode()` and
  no inline `<style>`.
- Admin labels translated, POT file regenerated.

## Evidence

Checked locally on WordPress 7.2 with Plugin Check 2.2.0 (MariaDB 11,
PHP 8.3), the plugin staged with the same excludes as the release workflow.

| Check | 2.1.6 | 2.2.0 |
|---|---|---|
| `wp plugin check --include-experimental` | 1 error (`outdated_tested_upto_header`) | no errors, no warnings |
| PHPCS `PrefixAllGlobals` with the prefix `projectmakers_health_endpoint` | 14 errors (5 constants, 4 hooks, 5 globals) | none |
| PHPCS escaping, sanitizing, nonces, alternative functions, i18n, direct DB | clean apart from the prefix errors | none |

Functional checks on 2.2.0:

- Upgrade from 2.1.6 by swapping the files without reactivation: settings,
  token, interval and samples moved, old options and the old cron event
  removed, new cron event on the stored interval, `/health` rewritten to the
  new query variable.
- `/health/`, `?projectmakers_health=1`, `?health_check=1`, the REST route
  and `format=plain` answer 200 with the public payload. `HEAD` works.
- Diagnostics only with a valid token (header or query), from the admin
  option, from `PROJECTMAKERS_HEALTH_ENDPOINT_TOKEN` or the legacy constant.
  The constant locks the stored token.
- Database down with the drop-in installed: every health URL returns 503
  JSON with `Retry-After`, other pages a 503 HTML page.
- Uninstall removes all options and both cron hooks.

Command, for a rerun:

```bash
wp plugin check projectmakers-health-endpoint --include-experimental \
  --slug=projectmakers-health-endpoint \
  --require=./wp-content/plugins/plugin-check/cli.php
```

## Open Before Re-Submission

These need the maintainer. Nothing here was sent or uploaded.

1. **Contributors.** Erledigt 19.12.2026: `projectmakers` (Profil seit 2018, Konto von Daniel).
2. **Slug.** Erledigt 19.12.2026: Die Einreichungsseite zeigt keine offene Einreichung. 2.2.0 wird neu eingereicht, der Slug entsteht aus `ProjectMakers Health Endpoint`.
3. **Upload.** Erledigt 19.12.2026: 2.2.0 über das Konto `projectmakers`
   neu eingereicht. Automatischer Scan „Pass“, Slug
   `projectmakers-health-endpoint`, Status „Awaiting Review“. Eine alte
   offene Einreichung gab es nicht, der Antwortentwurf
   [wordpress-org-reply-draft.md](wordpress-org-reply-draft.md) wird deshalb
   nicht gebraucht. Die Antwort des Review-Teams kommt an
   d.maerz@projectmakers.de mit dem Betreff „[WordPress Plugin Directory]
   Review in Progress: ProjectMakers Health Endpoint“ (Wartezeit laut Seite
   1 bis 10 Tage, 962 Plugins in der Warteschlange).

