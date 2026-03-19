<?php
session_start();

require_once __DIR__ . '/../app/helpers/bootstrap.php';
require_once __DIR__ . '/../app/core/Auth.php';

define('BASE_URL', '/gym-system');

Auth::requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled</title>
</head>
<body>

<h2>Payment Cancelled</h2>
<p>No payment was made.</p>

<a href="<?= BASE_URL ?>/member/payment.php">Try Again</a>

</body>
</html>



