<?php

class AuthController
{
    public static function login($conn)
    {
        if (!isset($_POST['login'])) {
            return;
        }

        

        $email    = trim($_POST['email']);
        $password = $_POST['password'];
        $ip       = $_SERVER['REMOTE_ADDR'];

        /* CHECKS ACCOUNT IS BLOCKED */
        $attempt = mysqli_query(
            $conn,
            "SELECT * FROM login_attempts WHERE email='$email' LIMIT 1"
        );

        if ($attempt && mysqli_num_rows($attempt) === 1) {
            $data = mysqli_fetch_assoc($attempt);
            if ($data['blocked_until'] && strtotime($data['blocked_until']) > time()) {
                return "Too many failed attempts. Try again in 30 minutes.";
            }
        }

        /* FETCH USER */
        $userQuery = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE email='$email' LIMIT 1"
        );

        if (!$userQuery || mysqli_num_rows($userQuery) !== 1) {
            self::failedAttempt($conn, $email, $ip);
            return "Invalid credentials";
        }

        $user = mysqli_fetch_assoc($userQuery);

        /* VERIFY PASSWORD */

        if (!password_verify($password, $user['password'])) {
            self::failedAttempt($conn, $email, $ip);
            return "Invalid credentials";
        }

        /* LOGIN SUCCESS */
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['last_activity'] = time();

        // Reset attempts
        mysqli_query($conn, "DELETE FROM login_attempts WHERE email='$email'");

        // Log success
        self::logAttempt($conn, $email, 'SUCCESS', $ip);

        /*  REMEMBER ME */
        if (isset($_POST['remember'])) {
            $token = bin2hex(random_bytes(32));
            $hash  = password_hash($token, PASSWORD_BCRYPT);

            mysqli_query(
                $conn,
                "INSERT INTO remember_tokens (user_id, token, expires_at)
                 VALUES ({$user['id']}, '$hash', DATE_ADD(NOW(), INTERVAL 30 DAY))"
            );

            setcookie(
                'remember_me',
                $token,
                time() + (30 * 24 * 60 * 60),
                '/',
                '',
                false,
                true
            );
        }

        /* REDIRECT */
        if ($user['role'] === 'admin') {
            header("Location: /gym-system/admin/dashboard.php");
        } else {
            header("Location: /gym-system/public/dashboard.php");
        }
        exit;
    }

    /*  FAILED ATTEMPT HANDLER */
    private static function failedAttempt($conn, $email, $ip)
    {
        mysqli_query(
            $conn,
            "INSERT INTO login_attempts (email, attempts)
             VALUES ('$email', 1)
             ON DUPLICATE KEY UPDATE attempts = attempts + 1"
        );

        mysqli_query(
            $conn,
            "UPDATE login_attempts
             SET blocked_until = IF(attempts >= 7, DATE_ADD(NOW(), INTERVAL 30 MINUTE), blocked_until)
             WHERE email='$email'"
        );

        self::logAttempt($conn, $email, 'FAILED', $ip);
    }

    /* LOGIN LOGS */
    private static function logAttempt($conn, $email, $status, $ip)
    {
        mysqli_query(
            $conn,
            "INSERT INTO login_logs (email, status, ip_address)
             VALUES ('$email', '$status', '$ip')"
        );
    }
}
