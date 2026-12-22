<!DOCTYPE html>
<html>
<head><title>Payment Successful</title></head>
<body>
    <h1>Payment Successful 🎉</h1>
    <p>Your fee payment has been verified and processed successfully.</p>
    <p>Transaction ID: <?= htmlspecialchars($_SESSION['transaction_id'] ?? 'N/A') ?></p>
    <p>Amount: <?= number_format($_SESSION['fee_amount'] ?? 0, 2) ?> BDT</p>
    <a href="/">Go to Dashboard</a>
</body>
</html>