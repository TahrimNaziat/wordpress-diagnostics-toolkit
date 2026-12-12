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

## Hosting maintenance readiness example

[Offline policy evaluator](examples/hosting-readiness/readiness.php) and [reproducible tests](examples/hosting-readiness/test.php) demonstrate inventory triage for a small hosting operation. This is a standalone PHP 8.1+ example, not part of the WordPress plugin runtime.

It accepts synthetic site IDs and date-only evidence of backups, restore tests and renewals. The example policy flags backups older than one calendar day, restore tests older than 30 calendar days, and renewals due within 14 calendar days or overdue. Missing, malformed or future backup/restore dates require review; invalid or duplicate site IDs are rejected. All dates are evaluated in UTC against an explicit review date.

```php
require 'examples/hosting-readiness/readiness.php';
$report = review_hosting([
    ['id' => 'site-1', 'backup_date' => '2026-12-11',
     'restore_test_date' => '2026-11-12', 'renewal_date' => '2026-12-27'],
    ['id' => 'site-2', 'backup_date' => '2026-12-09',
     'renewal_date' => '2026-12-15']
], '2026-12-12');
print_r($report);
```

The first record is within the example policy; the second requires review because its backup is stale, restore evidence is missing, and renewal is approaching.

```sh
php -l examples/hosting-readiness/readiness.php
php -l examples/hosting-readiness/test.php
php examples/hosting-readiness/test.php
```

Verification on 2026-12-12: PHP 8.4.24 CLI, both syntax checks passed, 12/12 isolated checks passed. The two published Git blob hashes match the tested files. No live hosting system, credentials, customer data, external request or infrastructure change was used.

Operational handoff: review flagged records, verify evidence with the responsible operator, prioritize overdue renewals and backup gaps, agree a remediation window, and record the result after an approved restore test. This evaluator is not an SLA monitor or proof of backup integrity. Calendar-day thresholds are illustrative, not elapsed-hour guarantees; production policies must reflect contracts, criticality, data retention and recovery objectives. Real provider adapters, authenticated inventory, access control, notification delivery, and acceptance testing are not included. Use synthetic records only in this public example.


## Limitations

Not a vulnerability scanner, malware detector, uptime monitor or performance profiler. A configured HTTPS URL is not proof of TLS health; cached update counts are not authoritative vulnerability data. Debug findings do not inspect PHP runtime settings. No automated remediation; verify backups, staging and impact before making changes. This is a newly built portfolio sample, not a previous commercial engagement.

License: GPL-2.0-or-later.
