<?php
declare(strict_types=1);
require __DIR__ . '/readiness.php';

$count = 0;
function check(bool $ok, string $label): void {
    global $count;
    if (!$ok) throw new RuntimeException($label);
    ++$count;
    echo "PASS: $label\n";
}
$base = ['id'=>'site-1', 'backup_date'=>'2026-12-11', 'restore_test_date'=>'2026-11-12', 'renewal_date'=>'2026-12-27'];
$run = fn(array $record) => review_hosting([$record], '2026-12-12')[0];
check($run($base)['status'] === 'within_policy', 'inclusive backup and restore boundaries');
check($run(array_replace($base, ['backup_date'=>'2026-12-10']))['checks']['backup_date'] === 'stale', 'stale backup');
check($run(array_replace($base, ['restore_test_date'=>'2026-11-11']))['checks']['restore_test_date'] === 'stale', 'stale restore test');
check($run(array_replace($base, ['renewal_date'=>'2026-12-26']))['checks']['renewal_date'] === 'due_soon', 'renewal boundary');
check($run(array_replace($base, ['renewal_date'=>'2026-12-11']))['checks']['renewal_date'] === 'overdue', 'overdue renewal');
check($run(array_replace($base, ['backup_date'=>'2026-12-13']))['checks']['backup_date'] === 'unknown', 'future backup evidence');
check($run(array_replace($base, ['backup_date'=>'2026-02-30']))['status'] === 'review_required', 'invalid calendar date');
check($run(['id'=>'site-1'])['status'] === 'review_required', 'missing evidence fails to review');
foreach ([[$base,$base], [['id'=>'example.com']]] as $invalid) {
    try { review_hosting($invalid, '2026-12-12'); $rejected = false; }
    catch (InvalidArgumentException) { $rejected = true; }
    check($rejected, 'invalid or duplicate ID rejected');
}
check(count(review_hosting([], '2026-12-12')) === 0, 'empty inventory');
check(!array_key_exists('secret', $run($base + ['secret'=>'synthetic'])), 'unrecognized fields not copied');
echo "$count checks passed\n";
