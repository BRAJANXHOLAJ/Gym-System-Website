<?php
session_start();
require_once __DIR__ . '/../app/helpers/bootstrap.php';
define('BASE_URL', '/gym-system');
require_once __DIR__ . '/../app/controllers/AuthController.php';

$error = AuthController::login($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FitZone Gym</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* STILIZIMI */
        body {
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, sans-serif;
        }

        .login-card {
            background: #111827;
            border-radius: 14px;
            padding: 35px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        .logo {
            width: 60px;
            height: 60px;
            background: #f97316;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            margin: 0 auto 10px;
        }

        h1 {
            color: #e5e7eb;
            font-size: 24px;
            text-align: center;
        }

        p {
            color: #9ca3af;
            text-align: center;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-control {
            background: #020617;
            border: 1px solid #1f2933;
            color: #e5e7eb;
        }

        .form-control:focus {
            border-color: #f97316;
            box-shadow: none;
        }

        .btn-login {
            background: #f97316;
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #ea580c;
        }

        .link {
            color: #f97316;
            text-decoration: none;
            font-size: 14px;
        }

        .link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="logo">
        <i class="bi bi-lightning-fill"></i>
    </div>

    <h1>FitZone Gym</h1>
    <p>Please login to continue</p>

    <!-- Backend error message -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <!-- Email -->
        <div class="mb-3">
            <label class="form-label text-light">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label text-light">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <!-- Remember me -->
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label text-light" for="remember">
                Remember me
            </label>
        </div>

        <!-- Login button -->
        <button type="submit" name="login" class="btn btn-login w-100">
            Sign In
        </button>
    </form>

    <div class="d-flex justify-content-between mt-3">
        <a href="../auth/forgot_password.php" class="link">Forgot password?</a>
        <a href="register.php" class="link">Register</a>
    </div>

</div>

</body>
</html>
