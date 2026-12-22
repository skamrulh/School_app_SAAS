<?php

declare(strict_types=1);

namespace school_app\modules\payments\interfaces;

/**
 * Payment Gateway Interface - all payment gateways implement this.
 * Zero changes to controllers/views when adding a new gateway.
 */
interface PaymentGatewayInterface
{
    public function createPayment(array $data): array;          // Build request payload
    public function initiate(array $payload): array;            // Redirect URL / API response
    public function verify(array $requestData): array;          // Verify IPN/POST from gateway
    public function successUrl(): string;                       // Where to redirect on success
    public function failUrl(): string;                          // Where to redirect on failure
    public function cancelUrl(): string;                        // Where to redirect on cancel
}