<?php
require_once __DIR__ . '/../app/helpers/bootstrap.php';

$error = null;
$success = null;

$token = $_GET['token'] ?? null;

if (!$token) {
    die("Invalid or expired reset link.");
}

// Hash token from URL
$hashedToken = hash('sha256', $token);

// Find valid reset request
$stmt = $conn->prepare(
    "SELECT email, expires_at
     FROM password_resets
     WHERE token = ? AND expires_at > NOW()
     LIMIT 1"
);
$stmt->bind_param("s", $hashedToken);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Invalid or expired reset link.");
}

$reset = $result->fetch_assoc();
$email = $reset['email'];

// Handle password update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';

    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Update password
        $stmt = $conn->prepare(
            "UPDATE users SET password = ? WHERE email = ?"
        );
        $stmt->bind_param("ss", $hashedPassword, $email);
        $stmt->execute();

        // Invalidate token
        $stmt = $conn->prepare(
            "DELETE FROM password_resets WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $success = "Password reset successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password</title>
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

    <h4 class="mb-3">Reset Password</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success py-2">
            <?= htmlspecialchars($success) ?>
        </div>
        <a href="../public/login.php">Go to login</a>
    <?php else: ?>
        <form method="POST">
            <div class="mb-3">
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="New password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-warning w-100">
                Reset Password
            </button>
        </form>
    <?php endif; ?>

</div>

</body>
</html>
