```php
<?php

require_once __DIR__ . '/../api/fee.php';

$tests = [
    ['amount' => 10.00, 'expected' => 2.00],
    ['amount' => 50.00, 'expected' => 2.00],
    ['amount' => 66.67, 'expected' => 2.00],
    ['amount' => 100.00, 'expected' => 3.00],
    ['amount' => 1000.00, 'expected' => 30.00],
];

$passed = 0;
$failed = 0;

foreach ($tests as $test) {
    $actual = calculateFee($test['amount']);

    if (abs($actual - $test['expected']) < 0.00001) {
        echo "PASS: $" . number_format($test['amount'], 2)
            . " fee = $" . number_format($actual, 2) . PHP_EOL;
        $passed++;
    } else {
        echo "FAIL: $" . number_format($test['amount'], 2)
            . " expected $" . number_format($test['expected'], 2)
            . " but got $" . number_format($actual, 2) . PHP_EOL;
        $failed++;
    }
}

echo PHP_EOL . "Results: $passed passed, $failed failed." . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

?>
```