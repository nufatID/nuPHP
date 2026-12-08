<?php

namespace App\Controllers;

use App\Core\Auth;

class AuthController
{
    public function showLogin()
    {
        Auth::requireGuest('/dashboard');
        $error = $_SESSION['flash_error'] ?? '';
        $success = $_SESSION['flash_success'] ?? '';
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);

        View('auth/login', [
            'title' => 'Masuk — nuPHP Starter',
            'error' => $error,
            'success' => $success,
        ]);
    }

    public function login()
    {
        $identity = trim($_POST['identity'] ?? $_POST['email'] ?? $_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);

        if (Auth::attempt($identity, $password, $remember)) {
            $dest = $_SESSION['auth_intended'] ?? '/dashboard';
            unset($_SESSION['auth_intended']);
            header('Location: ' . $dest);
            exit;
        }

        $_SESSION['flash_error'] = 'Email/Username atau password salah.';
        header('Location: /login');
        exit;
    }

    public function showRegister()
    {
        Auth::requireGuest('/dashboard');
        $error = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_error']);

        View('auth/register', [
            'title' => 'Daftar Akun — nuPHP Starter',
            'error' => $error,
        ]);
    }

    public function register()
    {
        $res = Auth::register(
            $_POST['name'] ?? '',
            $_POST['username'] ?? '',
            $_POST['email'] ?? '',
            $_POST['password'] ?? ''
        );

        if (!empty($res['ok'])) {
            header('Location: /dashboard');
            exit;
        }

        $_SESSION['flash_error'] = $res['error'] ?? 'Gagal mendaftar.';
        header('Location: /register');
        exit;
    }

    public function dashboard()
    {
        Auth::requireLogin('/login');
        View('dashboard/index', [
            'title' => 'Dashboard — nuPHP Starter',
            'user' => Auth::user(),
        ]);
    }

    public function logout()
    {
        Auth::logout();
        $_SESSION['flash_success'] = 'Berhasil keluar dari akun.';
        header('Location: /login');
        exit;
    }
}
