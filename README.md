# WordPress Diagnostics Toolkit

Original AI-assisted portfolio plugin: a read-only health snapshot in **Tools → Diagnostics Toolkit** for WordPress administrators. It helps prioritize troubleshooting without changing a live site.

## Design

- Observe configured HTTPS home URL, debug display, dashboard file editing, WP-Cron settings and cached plugin update count.
- Separate observation (WordPress APIs) from pure classification (`checks.php`).
- Require `manage_options` both for the menu and the page callback. Escape all dynamic HTML; no AJAX endpoint, writes, external requests, secret collection or telemetry.
- Treat disabled WP-Cron as informational (external scheduling may be intentional). Missing update cache is unknown, not healthy.

## Installation and verification

Target WordPress 6.3+ / PHP 8.0+; target versions are not a tested compatibility matrix. Copy the folder into `wp-content/plugins/wordpress-diagnostics-toolkit`, activate on a disposable WordPress installation, then open Tools → Diagnostics Toolkit.

```sh
php -l diagnostics.php
php -l checks.php
php tests/checks.php
```

The CLI tests cover the pure evaluator. Real WordPress admin rendering, multisite, capability enforcement and browser accessibility still require live testing. On staging: confirm administrators can open the page, subscribers cannot, change safe fixture settings and verify classifications, and check that no settings are changed by viewing the report.

## Limitations

Not a vulnerability scanner, malware detector, uptime monitor or performance profiler. A configured HTTPS URL is not proof of TLS health; cached update counts are not authoritative vulnerability data. Debug findings do not inspect PHP runtime settings. No automated remediation; verify backups, staging and impact before making changes. This is a newly built portfolio sample, not a previous commercial engagement.

License: GPL-2.0-or-later.
