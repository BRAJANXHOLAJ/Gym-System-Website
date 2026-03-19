<?php
session_start();

require_once __DIR__ . '/../../app/helpers/bootstrap.php';

// Admin-only access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$message = "";

// Fetch members
$users = $conn->query("SELECT id, name, email FROM users WHERE role = 'member'");

// Fetch workout plans
$plans = $conn->query("SELECT id, name, level, gender FROM workout_plans");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = (int) ($_POST['user_id'] ?? 0);
    $plan_id = (int) ($_POST['plan_id'] ?? 0);

    if ($user_id && $plan_id) {

        // One plan per user → remove old assignment
        $stmt = $conn->prepare("DELETE FROM user_workouts WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        // Assign new plan
        $stmt = $conn->prepare(
            "INSERT INTO user_workouts (user_id, plan_id) VALUES (?, ?)"
        );
        $stmt->bind_param("ii", $user_id, $plan_id);
        $stmt->execute();

        $message = "Workout plan assigned successfully.";
    } else {
        $message = "Please select both a member and a plan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Assign Workout Plan</title>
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

    <h4 class="mb-4">Assign Workout Plan to Member</h4>

    <?php if ($message): ?>
        <div class="alert alert-success py-2">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- Select Member --</option>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <option value="<?= $user['id'] ?>">
                        <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Workout Plan</label>
            <select name="plan_id" class="form-select" required>
                <option value="">-- Select Plan --</option>
                <?php while ($plan = $plans->fetch_assoc()): ?>
                    <option value="<?= $plan['id'] ?>">
                        <?= htmlspecialchars($plan['name']) ?>
                        (<?= htmlspecialchars($plan['level']) ?> / <?= htmlspecialchars($plan['gender']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <button class="btn btn-warning w-100">
            Assign Plan
        </button>
    </form>

    <hr class="my-4">

    <div class="text-center">
        <a href="../dashboard.php">← Back to Admin Dashboard</a>
    </div>

</div>

</body>
</html>
