<?php
session_start();

require_once __DIR__ . '/../app/helpers/bootstrap.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/models/Membership.php';

define('BASE_URL', '/gym-system');

/* Protect admin page */
Auth::requireLogin();

if (Auth::role() !== 'admin') {
    header("Location: " . BASE_URL . "/public/dashboard.php");
    exit;
}

/* Fetch users */
$usersQuery = mysqli_query(
    $conn,
    "SELECT id, email, role, created_at FROM users ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Same dark theme */
        body {
            background: #0f172a;
            color: #e5e7eb;
            font-family: system-ui, sans-serif;
        }

        h2, h3, h4 {
            color: #e5e7eb;
        }

        .card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 14px;
        }

        a {
            color: #f97316;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .status-active {
            color: #22c55e;
            font-weight: 600;
        }

        .status-inactive {
            color: #ef4444;
            font-weight: 600;
        }

        /* Optional hover */
        .table tbody tr:hover {
            background-color: #1f2937;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Panel</h2>
        <a href="<?= BASE_URL ?>/public/logout.php" class="btn btn-outline-danger">
            Logout
        </a>
    </div>

    <!-- Users table -->
    <div class="card mb-4">
        <div class="card-body">
            <h3 class="mb-3">Users</h3>

            <!-- RECOMMENDED FIX APPLIED HERE -->
            <table class="table table-sm table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Membership</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($user = mysqli_fetch_assoc($usersQuery)): ?>

                    <?php
                        /* Check membership */
                        $membership = Membership::current($conn, $user['id']);
                        $isActive = $membership && strtotime($membership['end_date']) >= time();
                    ?>

                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>

                        <td>
                            <?= $membership ? htmlspecialchars($membership['name']) : '—' ?>
                        </td>

                        <td>
                            <?= $membership ? htmlspecialchars($membership['end_date']) : '—' ?>
                        </td>

                        <td>
                            <?php if ($isActive): ?>
                                <span class="status-active">Active</span>
                            <?php else: ?>
                                <span class="status-inactive">Inactive</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

                </tbody>
            </table>
        </div>
    </div>

    <!-- Workout management -->
    <div class="card">
        <div class="card-body">
            <h4>Workout Management</h4>
            <ul>
                <li><a href="workouts/create_plan.php">Create Workout Plan</a></li>
                <li><a href="workouts/add_exercises.php">Add Exercises</a></li>
                <li><a href="workouts/assign_plan.php">Assign Plan to Member</a></li>
            </ul>
        </div>
    </div>

</div>

</body>
</html>
