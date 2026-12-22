<?php

declare(strict_types=1);

namespace school_app\modules\payments;

use school_app\core\Request;
use school_app\modules\payments\interfaces\PaymentGatewayInterface;

class PaymentsController
{
    public function __construct(protected PaymentGatewayInterface $gateway)
    {
    }

    public function create(array $config): void
    {
        $feeId = $_GET['fee_id'] ?? null;
        if (!$feeId) {
            Request::redirect('/');
        }

        // Render payment form with gateway redirect URL
        $paymentData = $this->gateway->createPayment([
            'fee_id'       => $feeId,
            'amount'       => $_SESSION['fee_amount'] ?? 0,
            'description'  => $_SESSION['fee_description'] ?? 'Fee payment',
            'callback_url' => $config['payment']['gateways'][$config['payment']['default_gateway']]['callback_url'],
        ]);

        // Store minimal data in session for later verification
        $_SESSION['current_fee_id'] = $feeId;
        $_SESSION['current_gateway'] = $config['payment']['default_gateway'];

        echo json_encode($paymentData);
    }

    public function callback(): void
    {
        $gateway = $this->gateway;
        $verify = $gateway->verify($_POST ?? []);
        
        if (isset($verify['status']) && $verify['status'] === 'success') {
            // Mark fee as paid in database
            echo json_encode(['status' => 'success', 'message' => 'Payment verified']);
        } else {
            echo json_encode(['status' => 'failed', 'message' => 'Payment verification failed']);
        }
    }

    public function success(): void
    {
        echo "<h1>Payment Successful</h1>";
        echo "<p>Your fee has been paid successfully. A receipt has been generated.</p>";
    }

    public function fail(): void
    {
        echo "<h1>Payment Failed</h1>";
        echo "<p>Your payment could not be completed. Please try again.</p>";
    }

    public function cancel(): void
    {
        echo "<h1>Payment Cancelled</h1>";
        echo "<p>Your payment was cancelled.</p>";
    }
}