<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\ContactLead;
use App\Models\ResellerLead;
use Src\Middleware\AdminAuthMiddleware;

class LeadController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $contacts = [];
        $resellers = [];

        try {
            $db = ContactLead::getDb();
            $contacts = $db->query("SELECT * FROM contact_leads ORDER BY id DESC")->fetchAll();
            $resellers = $db->query("SELECT * FROM reseller_leads ORDER BY id DESC")->fetchAll();
        } catch (\Throwable $e) {}

        return view('admin/leads/index', [
            'contacts' => $contacts,
            'resellers' => $resellers,
            'pageHeading' => 'Customer Inquiries & Partner Leads',
            'pageSubtitle' => 'Review customer contact requests and reseller onboarding applications'
        ]);
    }
}
