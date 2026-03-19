<?php


require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/core/Session.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once __DIR__ . '/../config/stripe.php';

/*START SESSION from rememeber me */
Session::start();

/* REMEMBER ME COOKIE LOGIN WITHOUT PASS */
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    $token = $_COOKIE['remember_me'];

    $result = mysqli_query($conn, "SELECT * FROM remember_tokens");

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (
                password_verify($token, $row['token']) &&
                strtotime($row['expires_at']) > time()
            ) {
                // Restore session
                $_SESSION['user_id'] = $row['user_id'];

                // Restore role (VERY IMPORTANT)
                $userQuery = mysqli_query(
                    $conn,
                    "SELECT role FROM users WHERE id = {$row['user_id']} LIMIT 1"
                );

                if ($userQuery && mysqli_num_rows($userQuery) === 1) {
                    $user = mysqli_fetch_assoc($userQuery);
                    $_SESSION['role'] = $user['role'];
                }

                $_SESSION['last_activity'] = time();
                break;
            }
        }
    }
}

/* LEGACY SUPPORT*/
if (file_exists(dirname(__DIR__, 2) . '/includes/functions.php')) {
    require_once dirname(__DIR__, 2) . '/includes/functions.php';
}
