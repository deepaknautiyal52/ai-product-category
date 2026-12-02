<?php

namespace App\Services;

class AdminAuth
{
    public static function attempt(string $password): bool
    {
        if (hash_equals(ADMIN_PASSWORD, $password)) {
            $_SESSION['is_admin'] = true;

            return true;
        }

        return false;
    }

    public static function isLoggedIn(): bool
    {
        return !empty($_SESSION['is_admin']);
    }

    public static function logout(): void
    {
        unset($_SESSION['is_admin']);
    }
}
