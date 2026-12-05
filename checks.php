<?php
namespace Portfolio\Diagnostics;

/** Classify observations without changing configuration or contacting services. */
function evaluate(array $s): array {
    $updates = $s['pending_updates'] ?? null;
    return [
        ['HTTPS home URL', !empty($s['https']) ? 'PASS' : 'REVIEW', 'Check the configured public URL and TLS/redirect behavior separately.'],
        ['Debug display', !empty($s['debug_display']) ? 'REVIEW' : 'PASS', 'Avoid displaying errors to visitors; review runtime settings and logs separately.'],
        ['Dashboard file editor', !empty($s['file_edit_disabled']) ? 'PASS' : 'REVIEW', 'Consider disabling dashboard file editing after confirming deployment workflow.'],
        ['WP-Cron configuration', 'INFO', !empty($s['cron_disabled']) ? 'WP-Cron spawning disabled: verify the external scheduler.' : 'WP-Cron spawning enabled: verify scheduled events execute.'],
        ['Cached plugin updates', !is_int($updates) || $updates < 0 ? 'UNKNOWN' : ($updates > 0 ? 'REVIEW' : 'PASS'), !is_int($updates) || $updates < 0 ? 'No usable cached update response; check updates manually.' : "$updates pending in cached response; verify freshness and test updates on staging."],
    ];
}
