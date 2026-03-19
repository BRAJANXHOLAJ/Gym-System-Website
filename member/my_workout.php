<?php
session_start();
require_once __DIR__ . '/../app/helpers/bootstrap.php';

/* Safety */
if (!defined('BASE_URL')) {
    define('BASE_URL', '/gym-system');
}

/* Member-only access */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch workout plan */
$stmt = $conn->prepare("
    SELECT wp.id, wp.name, wp.description, wp.level, wp.gender
    FROM user_workouts uw
    JOIN workout_plans wp ON uw.plan_id = wp.id
    WHERE uw.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Workout Plan</title>
    <meta charset="UTF-8">

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #0f172a;
            color: #ffffff;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        h1, h2, h3 {
            color: #ffffff;
        }

        .box {
            background: #111827;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            margin-right: 6px;
        }

        .badge-level {
            background: #f97316;
            color: #000;
        }

        .badge-gender {
            background: #64748b;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            color: #ffffff;
        }

        th, td {
            border: 1px solid #334155;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #020617;
        }

        tr:nth-child(even) {
            background: #1f2937;
        }

        a {
            color: #f97316;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>My Workout Plan</h1>

    <?php if (!$plan): ?>

        <!-- ALWAYS VISIBLE -->
        <div class="box">
            <strong>No workout plan has been assigned to you yet.</strong>
        </div>

    <?php else: ?>

        <!-- PLAN INFO -->
        <div class="box">
            <h2><?= htmlspecialchars($plan['name']) ?></h2>
            <p><?= htmlspecialchars($plan['description']) ?></p>

            <span class="badge badge-level">
                <?= htmlspecialchars($plan['level']) ?>
            </span>

            <span class="badge badge-gender">
                <?= htmlspecialchars($plan['gender']) ?>
            </span>
        </div>

        <?php
        $stmt = $conn->prepare("
            SELECT exercise, sets, reps
            FROM workout_exercises
            WHERE plan_id = ?
        ");
        $stmt->bind_param("i", $plan['id']);
        $stmt->execute();
        $exercises = $stmt->get_result();
        ?>

        <!-- EXERCISES -->
        <div class="box">
            <h3>Exercises</h3>

            <table>
                <tr>
                    <th>Exercise</th>
                    <th>Sets</th>
                    <th>Reps</th>
                </tr>

                <?php while ($row = $exercises->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['exercise']) ?></td>
                    <td><?= htmlspecialchars($row['sets']) ?></td>
                    <td><?= htmlspecialchars($row['reps']) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    <?php endif; ?>

    <a href="<?= BASE_URL ?>/public/dashboard.php">← Back to dashboard</a>

</div>

</body>
</html>
