<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../checks.php';
use function Portfolio\Diagnostics\evaluate;
function check(bool $ok, string $name): void { if (!$ok) { throw new RuntimeException($name); } echo "PASS: $name\n"; }
$a = evaluate(['https'=>true,'debug_display'=>false,'file_edit_disabled'=>true,'cron_disabled'=>true,'pending_updates'=>0]);
check(array_column($a,1) === ['PASS','PASS','PASS','INFO','PASS'], 'healthy observations');
check(str_contains($a[3][2], 'external scheduler'), 'external cron not falsely failed');
$b = evaluate(['https'=>false,'debug_display'=>true,'file_edit_disabled'=>false,'pending_updates'=>3]);
check(array_column($b,1) === ['REVIEW','REVIEW','REVIEW','INFO','REVIEW'], 'review risky observations');
check(evaluate([])[4][1] === 'UNKNOWN', 'missing update cache is unknown');
check(evaluate(['pending_updates'=>-1])[4][1] === 'UNKNOWN', 'invalid update count');
check(evaluate(['pending_updates'=>'0'])[4][1] === 'UNKNOWN', 'malformed update count');
