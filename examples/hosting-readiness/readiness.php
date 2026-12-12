<?php
declare(strict_types=1);

// Offline, date-based review of synthetic hosting maintenance records.
function review_date(mixed $value): ?DateTimeImmutable {
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) return null;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, new DateTimeZone('UTC'));
    return $date !== false && $date->format('Y-m-d') === $value ? $date : null;
}

function review_hosting(array $sites, string $asOf): array {
    $today = review_date($asOf);
    if ($today === null || !array_is_list($sites)) throw new InvalidArgumentException('Invalid review input');
    $results = [];
    $seen = [];
    foreach ($sites as $site) {
        if (!is_array($site) || !is_string($site['id'] ?? null) ||
            !preg_match('/^site-[0-9]{1,6}$/D', $site['id']) || isset($seen[$site['id']])) {
            throw new InvalidArgumentException('Invalid or duplicate synthetic site ID');
        }
        $seen[$site['id']] = true;
        $checks = [];
        foreach (['backup_date' => 1, 'restore_test_date' => 30, 'renewal_date' => 14] as $field => $limit) {
            $date = review_date($site[$field] ?? null);
            if ($date === null) { $checks[$field] = 'unknown'; continue; }
            $days = (int) $today->diff($date)->format('%r%a');
            if ($field === 'renewal_date') {
                $checks[$field] = $days < 0 ? 'overdue' : ($days <= $limit ? 'due_soon' : 'within_policy');
            } else {
                $checks[$field] = $days > 0 ? 'unknown' : (-$days > $limit ? 'stale' : 'within_policy');
            }
        }
        $results[] = ['id' => $site['id'], 'checks' => $checks,
            'status' => count(array_filter($checks, fn($v) => $v !== 'within_policy')) ? 'review_required' : 'within_policy'];
    }
    return $results;
}
