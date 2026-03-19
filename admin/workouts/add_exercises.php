<?php
session_start();

require_once __DIR__ . '/../../app/helpers/bootstrap.php';

/* Admin-only access */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

/* Fetch workout plans */
$plans = $conn->query("SELECT id, name FROM workout_plans");

$message = "";
$selected_plan_id = (int) ($_POST['plan_id'] ?? $_GET['plan_id'] ?? 0);

/* REMOVE EXERCISE */
if (isset($_POST['remove_exercise'])) {
    $exercise_id = (int) ($_POST['exercise_id'] ?? 0);

    if ($exercise_id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM workout_exercises WHERE id = ?"
        );
        $stmt->bind_param("i", $exercise_id);
        $stmt->execute();

        $message = "Exercise removed successfully.";
    }
}

/* ADD EXERCISE */
if (isset($_POST['add_exercise'])) {
    $plan_id = (int) ($_POST['plan_id'] ?? 0);
    $exercise = trim($_POST['exercise'] ?? '');
    $sets = (int) ($_POST['sets'] ?? 0);
    $reps = trim($_POST['reps'] ?? '');

    if ($plan_id && $exercise && $sets > 0 && $reps) {
        $stmt = $conn->prepare(
            "INSERT INTO workout_exercises (plan_id, exercise, sets, reps)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("isis", $plan_id, $exercise, $sets, $reps);
        $stmt->execute();

        $message = "Exercise added successfully.";
        $selected_plan_id = $plan_id;
    } else {
        $message = "Please fill all fields correctly.";
    }
}

/* FETCH EXERCISES */
$exerciseResult = null;
if ($selected_plan_id) {
    $stmt = $conn->prepare(
        "SELECT id, exercise, sets, reps
         FROM workout_exercises
         WHERE plan_id = ?"
    );
    $stmt->bind_param("i", $selected_plan_id);
    $stmt->execute();
    $exerciseResult = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Exercises</title>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: #ffffff;
            font-family: system-ui, sans-serif;
        }

        .box {
            max-width: 800px;
            margin: 60px auto;
            padding: 24px;
            background: #111827;
            border: 1px solid #334155;
            border-radius: 14px;
        }

        input, select {
            background: #020617 !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }

        table {
            color: #ffffff;
        }

        a {
            color: #f97316;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="box">

    <h4 class="mb-4">Manage Workout Exercises</h4>

    <?php if ($message): ?>
        <div class="alert alert-info py-2">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- SELECT PLAN -->
    <form method="POST" class="mb-4">
        <label class="form-label">Workout Plan</label>
        <select name="plan_id" class="form-select" required onchange="this.form.submit()">
            <option value="">-- Select Plan --</option>
            <?php while ($plan = $plans->fetch_assoc()): ?>
                <option value="<?= $plan['id'] ?>" <?= $plan['id'] == $selected_plan_id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($plan['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <?php if ($selected_plan_id): ?>

    <!-- ADD EXERCISE -->
    <form method="POST" class="mb-4">
        <input type="hidden" name="plan_id" value="<?= $selected_plan_id ?>">

        <div class="mb-2">
            <input type="text" name="exercise" class="form-control" placeholder="Exercise name" required>
        </div>

        <div class="mb-2">
            <input type="number" name="sets" class="form-control" placeholder="Sets" min="1" required>
        </div>

        <div class="mb-3">
            <input type="text" name="reps" class="form-control" placeholder="Reps (e.g. 12 or 30 sec)" required>
        </div>

        <button class="btn btn-warning w-100" name="add_exercise">
            Add Exercise
        </button>
    </form>

    <!-- EXERCISE LIST -->
    <?php if ($exerciseResult && $exerciseResult->num_rows > 0): ?>
        <table class="table table-dark table-striped">
            <tr>
                <th>Exercise</th>
                <th>Sets</th>
                <th>Reps</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $exerciseResult->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['exercise']) ?></td>
                <td><?= htmlspecialchars($row['sets']) ?></td>
                <td><?= htmlspecialchars($row['reps']) ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="plan_id" value="<?= $selected_plan_id ?>">
                        <input type="hidden" name="exercise_id" value="<?= $row['id'] ?>">
                        <button
                            class="btn btn-sm btn-danger"
                            name="remove_exercise"
                        >
                            Remove
                        </button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="text-muted">No exercises added yet.</p>
    <?php endif; ?>

    <?php endif; ?>

    <hr class="my-4">

    <div class="text-center">
        <a href="../dashboard.php">← Back to Admin Dashboard</a>
    </div>

</div>

</body>
</html>
