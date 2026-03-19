<?php
session_start();

require_once __DIR__ . '/../../app/helpers/bootstrap.php';

// Admin-only access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if ($name && $level && $gender) {
        $stmt = $conn->prepare(
            "INSERT INTO workout_plans (name, description, level, gender)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $description, $level, $gender);
        $stmt->execute();

        $message = "Workout plan created successfully.";
    } else {
        $message = "Please fill all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Workout Plan</title>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #ffffff;
            font-family: system-ui, sans-serif;
        }

        .box {
            max-width: 600px;
            margin: 60px auto;
            padding: 24px;
            background: #111827;
            border: 1px solid #334155;
            border-radius: 14px;
        }

        label {
            color: #e5e7eb;
        }

        input, textarea, select {
            background: #020617 !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }

        textarea {
            resize: vertical;
        }

        a {
            color: #f97316;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="box">

    <h4 class="mb-4">Create Workout Plan</h4>

    <?php if ($message): ?>
        <div class="alert alert-info py-2">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Plan Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Level</label>
            <select name="level" class="form-select" required>
                <option value="">-- Select Level --</option>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">-- Select Gender --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="unisex">Unisex</option>
            </select>
        </div>

        <button class="btn btn-warning w-100">
            Create Plan
        </button>
    </form>

    <hr class="my-4">

    <div class="text-center">
        <a href="../dashboard.php">← Back to Admin Dashboard</a>
    </div>

</div>

</body>
</html>
