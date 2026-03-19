<?php

require_once __DIR__ . '/../app/helpers/bootstrap.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/models/Membership.php';
require_once __DIR__ . '/../app/models/BMI.php';

define('BASE_URL', '/gym-system');

/* Protect page */
Auth::requireLogin();

/* Redirect admin users */
if (Auth::role() === 'admin') {
    header("Location: " . BASE_URL . "/admin/dashboard.php");
    exit;
}

$user_id = Auth::userId();

/* Check membership */
if (!Membership::isActive($conn, $user_id)) {
    echo "<h3>No active membership</h3>";
    echo "<a href='" . BASE_URL . "/member/payment.php'>Buy Membership</a>";
    exit;
}

/* Save height */
if (isset($_POST['save_height'])) {
    $height = (int) ($_POST['height_cm'] ?? 0);

    if ($height >= 50 && $height <= 300) {
        $stmt = $conn->prepare("UPDATE users SET height_cm = ? WHERE id = ?");
        $stmt->bind_param("ii", $height, $user_id);
        $stmt->execute();
    }
}

/* Fetch user info */
$stmt = $conn->prepare("SELECT height_cm, profile_image FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* Save weight and BMI */
if (isset($_POST['save_weight'])) {
    $weight = (float) ($_POST['weight_kg'] ?? 0);

    $stmt = $conn->prepare("SELECT height_cm FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $heightRow = $stmt->get_result()->fetch_assoc();

    if ($weight >= 20 && $weight <= 500 && $heightRow['height_cm']) {
        BMI::store($conn, $user_id, $heightRow['height_cm'], $weight);
    }
}

/* BMI data */
$bmiRecord  = BMI::latest($conn, $user_id);
$bmiHistory = BMI::history($conn, $user_id, 10);

/* Chart data */
$labels = [];
$values = [];
foreach (array_reverse($bmiHistory) as $r) {
    $labels[] = date('d M', strtotime($r['recorded_at']));
    $values[] = $r['bmi'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Member Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #0f172a;
            color: #e5e7eb;
            font-family: system-ui, sans-serif;
        }

        h2, h5 {
            color: #e5e7eb;
        }

        .card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 14px;
        }

        /* BMI highlight */
        .bmi-card {
            background: linear-gradient(135deg, #111827, #020617);
            border: 1px solid #334155;
        }

        .bmi-value {
            font-size: 32px;
            font-weight: 700;
            color: #f97316;
        }

        .bmi-category {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
            background: #ffffff;
        }

        .bmi-date {
            font-size: 12px;
            color: #9ca3af;
        }

        .form-control {
            background: #020617;
            border: 1px solid #1f2937;
            color: #e5e7eb;
        }

        .form-control:focus {
            border-color: #f97316;
            box-shadow: none;
        }

        .btn-primary {
            background: #f97316;
            border: none;
        }

        .btn-primary:hover {
            background: #ea580c;
        }

        .table tbody tr:hover {
            background-color: #1f2937;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <h2 class="mb-4">My Fitness Profile</h2>

    <!-- Profile -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <img
                src="<?= BASE_URL ?>/assets/uploads/<?= htmlspecialchars($user['profile_image'] ?? 'default.png') ?>"
                class="rounded-circle mb-2"
                width="120"
                height="120"
                style="object-fit:cover"
            >
            <div>
                <a href="<?= BASE_URL ?>/member/profile.php">Edit profile picture</a>
            </div>
        </div>
    </div>

    <!-- Height -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Height</h5>
            <form method="POST" class="d-flex gap-2">
                <input type="number" name="height_cm" class="form-control"
                       min="50" max="300"
                       value="<?= htmlspecialchars($user['height_cm'] ?? '') ?>" required>
                <button class="btn btn-primary" name="save_height">Save</button>
            </form>
        </div>
    </div>

    <!-- Weight -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>Weight</h5>
            <form method="POST" class="d-flex gap-2">
                <input type="number" step="0.1" name="weight_kg"
                       class="form-control" min="20" max="500" required>
                <button class="btn btn-primary" name="save_weight">Add</button>
            </form>
        </div>
    </div>

    <!-- BMI Result -->
    <div class="card bmi-card mb-4">
        <div class="card-body">
            <h5 class="mb-2">BMI Result</h5>

            <?php if ($bmiRecord): ?>
                <div class="bmi-value"><?= htmlspecialchars($bmiRecord['bmi']) ?></div>
                <div class="bmi-category mt-2"><?= htmlspecialchars($bmiRecord['category']) ?></div>
                <div class="bmi-date mt-2">
                    Measured on <?= htmlspecialchars($bmiRecord['recorded_at']) ?>
                </div>
            <?php else: ?>
                <p>No BMI data yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- BMI History -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>BMI History</h5>
            <?php if ($bmiHistory): ?>
            <table class="table table-sm table-dark table-striped">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Weight</th>
                    <th>BMI</th>
                    <th>Category</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($bmiHistory as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['recorded_at']) ?></td>
                        <td><?= htmlspecialchars($r['weight_kg']) ?></td>
                        <td><?= htmlspecialchars($r['bmi']) ?></td>
                        <td><?= htmlspecialchars($r['category']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>No history available.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Chart -->
    <div class="card mb-4">
        <div class="card-body">
            <h5>BMI Trend</h5>
            <canvas id="bmiChart"></canvas>
        </div>
    </div>

    <!-- Links -->
    <div class="d-flex gap-3">
        <a href="<?= BASE_URL ?>/member/my_workout.php" class="btn btn-outline-primary">My Workout</a>
        <a href="<?= BASE_URL ?>/public/logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

</div>

<script>
/* Chart */
const labels = <?= json_encode($labels) ?>;
const values = <?= json_encode($values) ?>;

if (labels.length) {
    new Chart(document.getElementById('bmiChart'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'BMI',
                data: values,
                borderWidth: 2,
                tension: 0.3
            }]
        }
    });
}

/* Safe UX feedback (does NOT break POST) */
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        const btn = form.querySelector('button');
        if (btn) {
            setTimeout(() => {
                btn.disabled = true;
                btn.innerText = 'Saving...';
            }, 50);
        }
    });
});

/* Client-side validation */
const weightInput = document.querySelector('input[name="weight_kg"]');
if (weightInput) {
    weightInput.addEventListener('input', () => {
        if (weightInput.value < 20 || weightInput.value > 500) {
            weightInput.setCustomValidity('Enter a valid weight');
        } else {
            weightInput.setCustomValidity('');
        }
    });
}
</script>

</body>
</html>
