<?php

declare(strict_types=1);

namespace school_app\modules\payments;

/**
 * Base Payment model - holds fee payment data.
 */
class Payment
{
    public int $id = 0;
    public int $feeId = 0;
    public string $gateway = '';
    public string $transactionId = '';
    public float $amount = 0.00;
    public string $status = 'pending';
    public string $paidAt = '';
}