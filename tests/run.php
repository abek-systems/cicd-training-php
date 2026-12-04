<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/Course.php';
function check(bool $passed, string $message): void { if (!$passed) throw new RuntimeException($message); echo "PASS: $message\n"; }
check(courseTotal(2, 5000) === 10000, 'two seats cost 10000');
check(courseTotal(1, 5000) === 5000, 'one seat costs 5000');
check(courseTotal(100, 0) === 0, 'free training costs zero');
foreach ([[0,5000],[101,5000],[-1,5000],[2,-1]] as [$seats,$price]) {
    try { courseTotal($seats,$price); throw new RuntimeException('Expected rejection'); }
    catch (InvalidArgumentException $exception) { echo "PASS: invalid input rejected\n"; }
}
echo "7 checks passed\n";
