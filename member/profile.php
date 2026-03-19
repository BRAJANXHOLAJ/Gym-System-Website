<?php
require_once __DIR__ . '/../app/helpers/bootstrap.php';

/*MEMBER-ONLY ACCESS*/

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../auth/login.php");
    exit;
}

$message = null;

/* HANDLE PROFILE IMAGE UPLOAD*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {

    $file = $_FILES['profile_image'];

    if ($file['error'] === 0) {

        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $message = "Only JPG and PNG images are allowed.";
        } else {

            $uploadDir = dirname(__DIR__) . '/assets/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newName = uniqid('profile_', true) . '.' . $ext;
            $destination = $uploadDir . $newName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {

                $stmt = $conn->prepare(
                    "UPDATE users SET profile_image = ? WHERE id = ?"
                );
                $stmt->bind_param("si", $newName, $_SESSION['user_id']);
                $stmt->execute();

                $message = "Profile picture updated successfully.";
            } else {
                $message = "Failed to move uploaded file.";
            }
        }
    } else {
        $message = "Upload failed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #0f172a;
            color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, sans-serif;
        }

        .profile-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 16px;
            padding: 35px;
            width: 100%;
            max-width: 420px;
        }

        h2 {
            color: #e5e7eb;
            text-align: center;
            margin-bottom: 20px;
        }

        .form-control {
            background: #020617;
            border: 1px solid #1f2937;
            color: #e5e7eb;
        }

        .form-control:focus {
            background: #020617;
            border-color: #f97316;
            box-shadow: none;
            color: #e5e7eb;
        }

        .btn-primary {
            background: #f97316;
            border: none;
        }

        .btn-primary:hover {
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

<div class="profile-card">

    <h2>My Profile</h2>

    <?php if ($message): ?>
        <div class="alert alert-info py-2">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" id="uploadForm">

        <div class="mb-3">
            <label class="form-label">Profile picture</label>
            <input
                type="file"
                name="profile_image"
                class="form-control"
                accept=".jpg,.jpeg,.png"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Upload Picture
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="<?= BASE_URL ?>/public/dashboard.php">Back to dashboard</a>
    </div>

</div>

<script>
/* Simple UX feedback */
document.getElementById('uploadForm').addEventListener('submit', () => {
    const btn = document.querySelector('button[type="submit"]');
    setTimeout(() => {
        btn.disabled = true;
        btn.innerText = 'Uploading...';
    }, 50);
});
</script>

</body>
</html>
