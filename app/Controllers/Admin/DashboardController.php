<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\Product;
use App\Models\ContactLead;
use App\Models\ResellerLead;
use Src\Middleware\AdminAuthMiddleware;

class DashboardController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $products = Product::getAllActive();
        
        $contactCount = 0;
        $productInquiryCount = 0;
        $resellerCount = 0;
        $recentContacts = [];
        $recentResellers = [];

        try {
            $db = Product::getDb();
            $contactCount = (int)$db->query("SELECT COUNT(*) FROM contact_leads")->fetchColumn();
            $productInquiryCount = (int)$db->query("SELECT COUNT(*) FROM contact_leads WHERE source_page LIKE '/products%' OR message LIKE '[Product Inquiry:%'")->fetchColumn();
            $resellerCount = (int)$db->query("SELECT COUNT(*) FROM reseller_leads")->fetchColumn();

            $stmt = $db->query("SELECT * FROM contact_leads ORDER BY id DESC LIMIT 5");
            $recentContacts = $stmt->fetchAll();

            $stmt2 = $db->query("SELECT * FROM reseller_leads ORDER BY id DESC LIMIT 5");
            $recentResellers = $stmt2->fetchAll();
        } catch (\Throwable $e) {}

        // Breakdown by brand
        $brandCounts = [];
        foreach ($products as $p) {
            $b = strtoupper($p['brand_slug'] ?? 'OTHER');
            $brandCounts[$b] = ($brandCounts[$b] ?? 0) + 1;
        }

        return view('admin/dashboard/index', [
            'totalProducts' => count($products),
            'brandCounts' => $brandCounts,
            'contactCount' => $contactCount,
            'productInquiryCount' => $productInquiryCount,
            'resellerCount' => $resellerCount,
            'recentContacts' => $recentContacts,
            'recentResellers' => $recentResellers,
            'pageHeading' => 'Dashboard',
            'pageSubtitle' => 'Real-time overview of products, inquiries and system activity'
        ]);
    }
}
