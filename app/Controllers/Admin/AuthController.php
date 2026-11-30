<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\AdminUser;

class AuthController {
    public function showLogin(Request $req): Response {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['admin_user_id'])) {
            $res = new Response();
            return $res->redirect(url('/admin'));
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        return view('admin/auth/login', [
            'error' => $error
        ]);
    }

    public function login(Request $req): Response {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $username = trim((string)$req->post('username', ''));
        $password = (string)$req->post('password', '');

        $user = AdminUser::findByUsername($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'] ?? 'super_admin';

            AdminUser::updateLastLogin((int)$user['id']);

            $res = new Response();
            return $res->redirect(url('/admin'));
        }

        $_SESSION['login_error'] = 'Invalid username or password.';
        $res = new Response();
        return $res->redirect(url('/admin/login'));
    }

    public function logout(Request $req): Response {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset(
            $_SESSION['admin_user_id'],
            $_SESSION['admin_username'],
            $_SESSION['admin_name'],
            $_SESSION['admin_role']
        );
        session_destroy();

        $res = new Response();
        return $res->redirect(url('/admin/login'));
    }
}
