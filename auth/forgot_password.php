<?php
require_once __DIR__ . '/../app/helpers/bootstrap.php';
require_once __DIR__ . '/../app/helpers/Mailer.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);

    // Always show same message for security reasons 
    $message = "If the email exists, a reset link was sent.";

    // Check user
    $stmt = $conn->prepare(
        "SELECT id FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {

        // Generate token
        $token = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $token);
        $expiry = date('Y-m-d H:i:s', time() + 3600);

        // Store reset request
        $stmt = $conn->prepare(
            "INSERT INTO password_resets (email, token, expires_at)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $email, $hashedToken, $expiry);
        $stmt->execute();

        // Reset link
        $resetLink =
            "http://localhost/gym-system/auth/reset_password.php?token=$token";

        // Send email
        sendPasswordResetEmail($email, $resetLink);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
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

        input {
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

    <h4 class="mb-3">Forgot Password</h4>

    <?php if ($message): ?>
        <div class="alert alert-secondary">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                required
            >
        </div>

        <button type="submit" class="btn btn-warning w-100">
            Send reset link
        </button>
    </form>

    <div class="mt-3 text-center">
        <a href="../public/login.php">Back to login</a>
    </div>

</div>

</body>
</html>
