<?php
session_start();

require_once __DIR__ . '/../app/helpers/bootstrap.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/controllers/PaymentController.php';

define('BASE_URL', '/gym-system');

Auth::requireLogin();

if (Auth::role() !== 'member') {
    header("Location: " . BASE_URL . "/public/login.php");
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['plan_id'])) {
        $error = "Invalid plan selected.";
    } else {

        $checkoutUrl = PaymentController::createCheckoutSession(
            $conn,
            Auth::userId(),
            (int) $_POST['plan_id']
        );

        if ($checkoutUrl) {
            header("Location: $checkoutUrl");
            exit;
        }

        $error = "Failed to start payment. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Choose Membership Plan</title>
    <meta charset="UTF-8">

    <!-- Minimal Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #ffffff;
            font-family: system-ui, sans-serif;
        }

        .box {
            max-width: 420px;
            margin: 80px auto;
            padding: 24px;
            background: #111827;
            border: 1px solid #334155;
            border-radius: 12px;
        }

        select {
            background: #020617 !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }

        a {
            color: #f97316;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="box">

    <h4 class="mb-3">Choose Membership Plan</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label for="plan_id" class="form-label">Membership Plan</label>
            <select name="plan_id" id="plan_id" class="form-select" required>
                <option value="">-- Select a plan --</option>
                <option value="1">Monthly – €20</option>
                <option value="2">Quarterly – €55</option>
                <option value="3">Yearly – €200</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning w-100">
            Pay with Stripe
        </button>
    </form>

    <div class="mt-3 text-center">
        <a href="<?= BASE_URL ?>/member/dashboard.php">← Back to dashboard</a>
    </div>

</div>

</body>
</html>
