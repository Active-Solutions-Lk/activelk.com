<?php
declare(strict_types=1);

namespace Src\Middleware;

use Src\Request;
use Src\Response;

class AdminAuthMiddleware {
    public function handle(Request $req): ?Response {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['admin_user_id'])) {
            $res = new Response();
            return $res->redirect(url('/admin/login'));
        }

        return null;
    }
}
