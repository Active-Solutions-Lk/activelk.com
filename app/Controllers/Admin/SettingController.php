<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\Setting;
use Src\Middleware\AdminAuthMiddleware;

class SettingController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $settings = [
            'contact_email' => Setting::get('contact_email', 'sales@activelk.com'),
            'contact_phone' => Setting::get('contact_phone', '011 2 818 691'),
            'head_office_address' => Setting::get('head_office_address', '32/2-2/1, Nandimithra Place, Colombo 06, Sri Lanka'),
            'site_title' => Setting::get('site_title', 'Active Solutions | Value Added Distributor'),
            'site_description' => Setting::get('site_description', 'Storage, networking and security solutions from the brands businesses trust.')
        ];

        return view('admin/settings/index', [
            'settings' => $settings,
            'pageHeading' => 'General Site Settings',
            'pageSubtitle' => 'Update contact information, business address and global site configuration'
        ]);
    }

    public function update(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $keys = ['contact_email', 'contact_phone', 'head_office_address', 'site_title', 'site_description'];
        foreach ($keys as $k) {
            $val = trim((string)$req->post($k, ''));
            if ($val !== '') {
                Setting::set($k, $val);
            }
        }

        $_SESSION['flash_success'] = 'Site settings updated successfully.';
        $res = new Response();
        return $res->redirect(url('/admin/settings'));
    }
}
