<?php

namespace App\Core;

use App\Models\User;

/**
 * nuPHP Starter Auth Helper (Easy to Customize)
 *
 * Contoh penggunaan di Controller / View:
 *   Auth::check()              -> cek apakah user sudah login
 *   Auth::user()               -> ambil object User aktif (atau null)
 *   Auth::requireLogin()       -> wajib login, redirect ke /login jika belum
 *   Auth::attempt($id, $pass)  -> proses login (email atau username)
 *   Auth::register(...)        -> daftar user baru
 *   Auth::logout()             -> keluar & hapus session/cookie
 */
class Auth
{
    public static function check(): bool
    {
        if (isset($_SESSION['auth_user_id'])) {
            return true;
        }
        // Auto-login via remember cookie
        if (!empty($_COOKIE['nuphp_remember'])) {
            $user = User::where('token', $_COOKIE['nuphp_remember'])->first();
            if ($user) {
                self::startSession($user, false);
                return true;
            }
        }
        return false;
    }

    public static function user(): ?User
    {
        if (!self::check()) {
            return null;
        }
        return User::find($_SESSION['auth_user_id']);
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['auth_user_id'] : null;
    }

    public static function requireLogin(string $redirectTo = '/login'): void
    {
        if (!self::check()) {
            $_SESSION['auth_intended'] = $_SERVER['REQUEST_URI'] ?? '/dashboard';
            header('Location: ' . $redirectTo);
            exit;
        }
    }

    public static function requireGuest(string $redirectTo = '/dashboard'): void
    {
        if (self::check()) {
            header('Location: ' . $redirectTo);
            exit;
        }
    }

    public static function attempt(string $identity, string $password, bool $remember = false): bool
    {
        $identity = trim($identity);
        if ($identity === '' || $password === '') {
            return false;
        }

        $user = User::where('email', $identity)
            ->orWhere('username', $identity)
            ->first();

        if (!$user || !password_verify($password, (string) $user->password_hash)) {
            return false;
        }

        self::startSession($user, $remember);
        return true;
    }

    public static function register(string $name, string $username, string $email, string $password, string $role = 'user'): array
    {
        $name = trim($name);
        $username = strtolower(trim($username));
        $email = strtolower(trim($email));

        if ($name === '' || $username === '' || $email === '' || strlen($password) < 6) {
            return ['ok' => false, 'error' => 'Lengkapi semua data (password minimal 6 karakter).'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Format email tidak valid.'];
        }
        if (User::where('email', $email)->orWhere('username', $username)->exists()) {
            return ['ok' => false, 'error' => 'Email atau username sudah terdaftar.'];
        }

        $user = new User();
        $user->name = $name;
        $user->username = $username;
        $user->email = $email;
        $user->password_hash = password_hash($password, PASSWORD_BCRYPT);
        $user->role = $role;
        $user->save();

        self::startSession($user, false);
        return ['ok' => true, 'user' => $user];
    }

    public static function logout(): void
    {
        if (isset($_SESSION['auth_user_id'])) {
            $user = User::find($_SESSION['auth_user_id']);
            if ($user) {
                $user->token = null;
                $user->save();
            }
        }
        unset($_SESSION['auth_user_id'], $_SESSION['auth_user_role'], $_SESSION['auth_intended']);
        setcookie('nuphp_remember', '', time() - 3600, '/');
    }

    private static function startSession(User $user, bool $remember): void
    {
        $_SESSION['auth_user_id'] = $user->id;
        $_SESSION['auth_user_role'] = $user->role ?? 'user';

        if ($remember) {
            $token = bin2hex(random_bytes(24));
            $user->token = $token;
            $user->save();
            setcookie('nuphp_remember', $token, time() + (86400 * 30), '/');
        }
    }
}
