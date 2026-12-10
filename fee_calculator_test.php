<?php

require_once 'fee_calculator.php';

$test_cases = [
    [10.00, 2.00],
    [50.00, 2.00],
    [66.67, 2.00],
    [100.00, 3.00],
    [1000.00, 30.00]
];

foreach ($test_cases as $test) {
    $amount = $test[0];
    $expected = $test[1];

    $actual = calculate_fee($amount);

    if ($actual === $expected) {
        echo "PASS: Amount $$amount, Fee $$actual\n";
    } else {
        echo "FAIL: Amount $$amount, Expected $$expected, Got $$actual\n";
    }
}

?>