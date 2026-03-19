<?php

class Auth
{
    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    public static function userId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role()
    {
        return $_SESSION['role'] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . BASE_URL . "/public/login.php");
            exit;
        }
    }
}
