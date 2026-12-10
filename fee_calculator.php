<?php

function calculate_fee($amount)
{
    if (!is_numeric($amount) || $amount < 10 || $amount > 1000) {
        throw new InvalidArgumentException("Amount must be between $10 and $1000.");
    }

    $fee = $amount * 0.03;

    if ($fee < 2) {
        $fee = 2;
    }

    return round($fee, 2);
}

?>