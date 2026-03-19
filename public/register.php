<?php
session_start();
require_once __DIR__ . '/../app/helpers/bootstrap.php';

$message = '';

if (isset($_POST['register'])) {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    /* Check if email already exists */
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = "Email already exists. Please use another email.";
    } else {
        /* Insert new user */
        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'member')"
        );
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            $message = "Registration successful. You can now log in.";
        } else {
            $message = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register | FitZone Gym</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Same theme as login */
        body {
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, sans-serif;
        }

        .register-card {
            background: #111827;
            border-radius: 16px;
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
            margin: 0 auto 15px;
        }

        h2 {
            color: #e5e7eb;
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            color: #9ca3af;
            text-align: center;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-control {
            background: #020617;
            border: 1px solid #1f2937;
            color: #e5e7eb;
        }

        .form-control:focus {
            border-color: #f97316;
            box-shadow: none;
            background: #020617;
            color: #e5e7eb;
        }

        .btn-register {
            background: #f97316;
            border: none;
            color: white;
            padding: 12px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #ea580c;
        }

        a {
            color: #f97316;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">

    <div class="logo">
        <i class="bi bi-person-plus-fill"></i>
    </div>

    <h2>FitZone Gym</h2>
    <p>Create your account</p>

    <!-- Message -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-info py-2">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" id="registerForm">

        <div class="mb-3">
            <label class="form-label text-light">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label text-light">Email</label>
            <input type="email" name="email" class="form-control"
                   required
                   pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}">
        </div>

        <div class="mb-3">
            <label class="form-label text-light">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="register" class="btn btn-register w-100">
            Register
        </button>
    </form>

    <p class="mt-3">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

<script>
/* Simple submit feedback */
document.getElementById('registerForm').addEventListener('submit', () => {
    const btn = document.querySelector('button[name="register"]');
    setTimeout(() => {
        btn.disabled = true;
        btn.innerText = 'Creating account...';
    }, 50);
});
</script>

</body>
</html>
