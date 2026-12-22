<?php

declare(strict_types=1);

namespace school_app\modules\payments\gateways;

use school_app\modules\payments\interfaces\PaymentGatewayInterface;

class SslCommerzGateway implements PaymentGatewayInterface
{
    protected string $storeId;
    protected string $storePass;
    protected bool $sandbox;

    public function __construct(string $storeId, string $storePass, bool $sandbox = true)
    {
        $this->storeId     = $storeId;
        $this->storePass   = $storePass;
        $this->sandbox     = $sandbox;
    }

    public function createPayment(array $data): array
    {
        $amount = $data['amount'] ?? 0;
        $tranId = 'OSG-' . uniqid();
        $cusId  = $_SESSION['user']['email'] ?? 'customer';

        // SSLCommerz v3 API sandbox endpoint
        $endpoint = $this->sandbox
            ? 'https://sandbox.sslcommerz.com/gwprocess/v3/api.php'
            : 'https://securepay.sslcommerz.com/gwprocess/v3/api.php';

        $payload = [
            'store_id'  => $this->storeId,
            'store_pass'=> $this->storePass,
            'total_amount' => $amount,
            'currency'    => 'BDT',
            'tran_id'     => $tranId,
            'product_name'=> 'School Fee Payment',
            'product_category' => 'education',
            'customer_name' => $_SESSION['user']['name'] ?? 'Customer',
            'customer_email'=> $_SESSION['user']['email'] ?? 'customer@test.com',
            'customer_phone'=> '01700000000',
            'emi_option'    => 0,
            'cus_address'   => '',
            'cus_city'      => 'Dhaka',
            'cus_state'     => 'Dhaka',
            'cus_postcode'  => '1207',
            'cus_country'   => 'Bangladesh',
            'shipping_method' => 'NO',
            'product_profile' => 'default',
        ];

        return [
            'endpoint' => $endpoint,
            'payload'  => $payload,
            'tran_id'  => $tranId,
        ];
    }

    public function initiate(array $payload): array
    {
        $curl = curl_init($payload['endpoint']);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $payload['payload']);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($curl);
        curl_close($curl);

        return json_decode($response ?? '{}', true) ?? [];
    }

    public function verify(array $requestData): array
    {
        // Verify SSLCommerz IPN - this receives POST from SSLCommerz callback
        $storeId    = $this->storeId;
        $storePass  = $this->storePass;
        $verifyKey  = ''; // optional: can use provided verify key
        $status     = isset($requestData['status']) ? $requestData['status'] : '';
        $tranId     = isset($requestData['tran_id']) ? $requestData['tran_id'] : '';
        $valId      = isset($requestData['val_id']) ? $requestData['val_id'] : '';
        $signed     = isset($requestData['signed']) ? $requestData['signed'] : '';

        // Signature verification for SSLCommerz
        // Simple check: if signed is present, validate it
        if ($signed && $this->validateSignature($requestData, $signed, $storePass)) {
            return [
                'status' => 'success',
                'transaction_id' => $tranId,
                'val_id' => $valId,
                'amount' => $requestData['amount'] ?? 0,
            ];
        }

        // Basic fallback - check status only
        return [
            'status' => $status ?? 'pending',
            'error' => 'Signature verification failed',
        ];
    }

    private function validateSignature(array $data, string $signed, string $storePass): bool
    {
        // Build signature string from POST data + store_pass
        // SSLCommerz provides exact signature format in docs
        $keys = ['val_id','bank_tran_id','status','currency','amount','cus_email','tran_id'];
        $signatureParts = [];
        foreach ($keys as $k) {
            if (isset($data[$k])) {
                $signatureParts[] = $k . '=' . $data[$k];
            }
        }
        $signatureParts[] = 'pass=' . $storePass;
        $generated = md5(implode('&', $signatureParts));

        return $generated === $signed;
    }

    public function successUrl(): string
    {
        return '{base_url}payments/success';
    }

    public function failUrl(): string
    {
        return '{base_url}payments/fail';
    }

    public function cancelUrl(): string
    {
        return '{base_url}payments/cancel';
    }
}