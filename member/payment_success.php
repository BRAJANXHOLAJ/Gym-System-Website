<?php

require_once __DIR__ . '/../app/helpers/bootstrap.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/config/stripe.php';
require_once __DIR__ . '/../vendor/stripe/init.php';

Auth::requireLogin();

if (Auth::role() !== 'member') {
    die("Unauthorized");
}

if (!isset($_GET['session_id'])) {
    die("Invalid payment session");
}

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

// Retrieve Stripe session
$session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);

if (!$session || empty($session->metadata)) {
    die("Invalid Stripe session");
}

// Metadata
$user_id = (int) ($session->metadata->user_id ?? 0);
$plan_id = (int) ($session->metadata->plan_id ?? 0);

if ($user_id <= 0 || $plan_id <= 0) {
    die("Invalid payment metadata");
}

// Fetch plan duration
$stmt = $conn->prepare(
    "SELECT duration_days FROM membership_plans WHERE id = ? LIMIT 1"
);
$stmt->bind_param("i", $plan_id);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();

if (!$plan) {
    die("Invalid membership plan");
}

// Calculate dates
$start = date('Y-m-d');
$end   = date('Y-m-d', strtotime("+{$plan['duration_days']} days"));

// Remove old memberships
$stmt = $conn->prepare(
    "DELETE FROM user_memberships WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

// Activate new membership
$stmt = $conn->prepare(
    "INSERT INTO user_memberships (user_id, plan_id, start_date, end_date, status)
     VALUES (?, ?, ?, ?, 'active')"
);
$stmt->bind_param("iiss", $user_id, $plan_id, $start, $end);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment Successful</title>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #ffffff;
            font-family: system-ui, sans-serif;
        }

        .box {
            max-width: 420px;
            margin: 100px auto;
            padding: 24px;
            background: #111827;
            border: 1px solid #334155;
            border-radius: 12px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="box">
    <h4 class="mb-3">Payment Successful</h4>
    <p>Your membership is now active.</p>

    <a href="../public/dashboard.php" class="btn btn-warning w-100">
        Go to Dashboard
    </a>
</div>

</body>
</html>
