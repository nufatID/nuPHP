<?php

namespace App\Controllers;

use App\Models\User;

class HomeController
{
    public function index()
    {
        View('welcome', [
            'title' => 'Selamat Datang di nuPHP Framework v3.1',
        ]);
    }

    public function users()
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $users = User::all();
            echo json_encode([
                'ok' => true,
                'driver' => defined('DB_DRIVER') ? DB_DRIVER : 'sqlite',
                'count' => count($users),
                'data' => $users,
            ], JSON_PRETTY_PRINT);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'ok' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
