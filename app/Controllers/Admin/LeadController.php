<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\ContactLead;
use Src\Middleware\AdminAuthMiddleware;

class LeadController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $tab = strtolower(trim((string)$req->get('tab', 'all')));
        if (!in_array($tab, ['all', 'product', 'contact', 'reseller'], true)) {
            $tab = 'all';
        }
        $q = strtolower(trim((string)$req->get('q', '')));
        $statusFilter = strtolower(trim((string)$req->get('status', 'all')));

        $allContacts = [];
        $allResellers = [];

        try {
            $db = ContactLead::getDb();
            $allContacts  = $db->query("SELECT * FROM contact_leads ORDER BY id DESC")->fetchAll();
            $allResellers = $db->query("SELECT * FROM reseller_leads ORDER BY id DESC")->fetchAll();
        } catch (\Throwable $e) {}

        $productInquiries = [];
        $contactMessages  = [];

        foreach ($allContacts as $c) {
            $isProduct = $this->isProductInquiry($c);
            if ($isProduct) {
                $productInquiries[] = $c;
            } else {
                $contactMessages[] = $c;
            }
        }

        $counts = [
            'product'  => count($productInquiries),
            'contact'  => count($contactMessages),
            'reseller' => count($allResellers),
            'new'      => 0,
        ];
        foreach ($allContacts as $c) {
            if (($c['status'] ?? 'new') === 'new') $counts['new']++;
        }
        foreach ($allResellers as $r) {
            if (($r['status'] ?? 'new') === 'new') $counts['new']++;
        }

        $filterContactRow = static function (array $row) use ($q, $statusFilter): bool {
            if ($statusFilter !== 'all' && strtolower((string)($row['status'] ?? 'new')) !== $statusFilter) {
                return false;
            }
            if ($q !== '') {
                $haystack = strtolower(implode(' ', [
                    $row['name'] ?? '',
                    $row['email'] ?? '',
                    $row['company'] ?? '',
                    $row['phone'] ?? '',
                    $row['interest'] ?? '',
                    $row['message'] ?? '',
                    $row['source_page'] ?? '',
                ]));
                return str_contains($haystack, $q);
            }
            return true;
        };

        $filterResellerRow = static function (array $row) use ($q, $statusFilter): bool {
            if ($statusFilter !== 'all' && strtolower((string)($row['status'] ?? 'new')) !== $statusFilter) {
                return false;
            }
            if ($q !== '') {
                $haystack = strtolower(implode(' ', [
                    $row['company_name'] ?? '',
                    $row['contact_name'] ?? '',
                    $row['email'] ?? '',
                    $row['phone'] ?? '',
                    $row['website'] ?? '',
                    $row['message'] ?? '',
                ]));
                return str_contains($haystack, $q);
            }
            return true;
        };

        return view('admin/leads/index', [
            'productInquiries' => array_values(array_filter($productInquiries, $filterContactRow)),
            'contactMessages'  => array_values(array_filter($contactMessages, $filterContactRow)),
            'resellers'        => array_values(array_filter($allResellers, $filterResellerRow)),
            'counts'           => $counts,
            'activeTab'        => $tab,
            'searchQuery'      => (string)$req->get('q', ''),
            'statusFilter'     => $statusFilter,
            'pageHeading'      => 'Inquiries & Partner Leads',
            'pageSubtitle'     => 'Manage product inquiries, contact messages, and reseller applications',
        ]);
    }

    public function updateContactStatus(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = (int)($params['id'] ?? 0);
        $status = strtolower(trim((string)$req->post('status', 'new')));
        if (!in_array($status, ['new', 'contacted', 'resolved'], true)) {
            $status = 'new';
        }

        try {
            $db = ContactLead::getDb();
            $stmt = $db->prepare("UPDATE contact_leads SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $status, 'id' => $id]);
            $_SESSION['flash_success'] = 'Inquiry status updated to ' . ucfirst($status) . '.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to update inquiry status.';
        }

        return $this->redirectBack($req);
    }

    public function deleteContact(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = (int)($params['id'] ?? 0);

        try {
            $db = ContactLead::getDb();
            $stmt = $db->prepare("DELETE FROM contact_leads WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $_SESSION['flash_success'] = 'Inquiry deleted successfully.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to delete inquiry.';
        }

        return $this->redirectBack($req);
    }

    public function updateResellerStatus(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = (int)($params['id'] ?? 0);
        $status = strtolower(trim((string)$req->post('status', 'new')));
        if (!in_array($status, ['new', 'reviewing', 'approved', 'rejected'], true)) {
            $status = 'new';
        }

        try {
            $db = ContactLead::getDb();
            $stmt = $db->prepare("UPDATE reseller_leads SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $status, 'id' => $id]);
            $_SESSION['flash_success'] = 'Re-Seller application status updated to ' . ucfirst($status) . '.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to update reseller status.';
        }

        return $this->redirectBack($req);
    }

    public function deleteReseller(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = (int)($params['id'] ?? 0);

        try {
            $db = ContactLead::getDb();
            $stmt = $db->prepare("DELETE FROM reseller_leads WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $_SESSION['flash_success'] = 'Re-Seller application deleted successfully.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to delete reseller application.';
        }

        return $this->redirectBack($req);
    }

    public function exportCsv(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $type = strtolower(trim((string)$req->get('type', 'all')));
        $db = ContactLead::getDb();

        $out = fopen('php://temp', 'r+');
        if ($type === 'reseller') {
            $rows = $db->query("SELECT id, company_name, contact_name, email, phone, website, status, message, created_at FROM reseller_leads ORDER BY id DESC")->fetchAll();
            fputcsv($out, ['ID', 'Company', 'Contact Person', 'Email', 'Phone', 'Website', 'Status', 'Message', 'Created At']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r['id'], $r['company_name'], $r['contact_name'], $r['email'],
                    $r['phone'], $r['website'], $r['status'], $r['message'], $r['created_at'],
                ]);
            }
            $filename = 'reseller-leads-' . date('Y-m-d') . '.csv';
        } else {
            $rows = $db->query("SELECT id, name, email, company, phone, interest, status, source_page, message, created_at FROM contact_leads ORDER BY id DESC")->fetchAll();
            fputcsv($out, ['ID', 'Type', 'Name', 'Email', 'Company', 'Phone', 'Product / Topic', 'Status', 'Source Page', 'Message', 'Created At']);
            foreach ($rows as $c) {
                $isProd = $this->isProductInquiry($c);
                if ($type === 'product' && !$isProd) continue;
                if ($type === 'contact' && $isProd) continue;
                fputcsv($out, [
                    $c['id'],
                    $isProd ? 'Product Inquiry' : 'Contact Message',
                    $c['name'], $c['email'], $c['company'], $c['phone'],
                    $c['interest'], $c['status'] ?? 'new', $c['source_page'],
                    $c['message'], $c['created_at'],
                ]);
            }
            $filename = ($type === 'product' ? 'product-inquiries-' : ($type === 'contact' ? 'contact-messages-' : 'all-inquiries-')) . date('Y-m-d') . '.csv';
        }

        rewind($out);
        $csv = stream_get_contents($out) ?: '';
        fclose($out);

        return (new Response())
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->body($csv);
    }

    private function isProductInquiry(array $row): bool {
        $src = (string)($row['source_page'] ?? '');
        $msg = (string)($row['message'] ?? '');
        return str_starts_with($src, '/products') || str_starts_with($msg, '[Product Inquiry:');
    }

    private function redirectBack(Request $req): Response {
        $tab = strtolower(trim((string)$req->post('return_tab', 'all')));
        $q = trim((string)$req->post('return_q', ''));
        $query = '?tab=' . urlencode($tab);
        if ($q !== '') {
            $query .= '&q=' . urlencode($q);
        }
        return (new Response())->redirect(url('/admin/leads' . $query));
    }
}
