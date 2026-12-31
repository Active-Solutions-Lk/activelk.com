<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\LegalContent;
use Src\Middleware\AdminAuthMiddleware;

class LegalController {
    public function edit(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $activeTab = (string)$req->get('tab', LegalContent::PAGE_PRIVACY);
        if (!in_array($activeTab, [LegalContent::PAGE_PRIVACY, LegalContent::PAGE_TERMS], true)) {
            $activeTab = LegalContent::PAGE_PRIVACY;
        }

        return view('admin/legal/edit', [
            'legalPages'   => LegalContent::getAll(),
            'activeTab'    => $activeTab,
            'pageHeading'  => 'Legal Pages Manager',
            'pageSubtitle' => 'Manage all content, sections, and SEO metadata for Privacy Policy and Terms of Use',
        ]);
    }

    public function update(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $pageKey = (string)$req->post('page_key', LegalContent::PAGE_PRIVACY);
        if (!in_array($pageKey, [LegalContent::PAGE_PRIVACY, LegalContent::PAGE_TERMS], true)) {
            $pageKey = LegalContent::PAGE_PRIVACY;
        }

        $pageLabel = $pageKey === LegalContent::PAGE_TERMS ? 'Terms of Use' : 'Privacy Policy';
        $redirectUrl = url('/admin/legal') . '?tab=' . urlencode($pageKey);

        if ($req->post('action') === 'reset_defaults') {
            LegalContent::resetPage($pageKey);
            $_SESSION['flash_success'] = $pageLabel . ' restored to default content.';
            return (new Response())->redirect($redirectUrl);
        }

        $sections = [];
        foreach ((array)$req->post('sections', []) as $row) {
            if (!is_array($row)) continue;
            $secTitle = trim((string)($row['title'] ?? ''));
            $secBody  = trim((string)($row['body'] ?? ''));
            if ($secTitle === '' && $secBody === '') continue;
            $sections[] = [
                'title' => $secTitle,
                'body'  => $secBody,
            ];
        }

        $payload = [
            'meta_title'       => trim((string)$req->post('meta_title', '')),
            'meta_description' => trim((string)$req->post('meta_description', '')),
            'badge'            => trim((string)$req->post('badge', '')),
            'title'            => trim((string)$req->post('title', '')),
            'subtitle'         => trim((string)$req->post('subtitle', '')),
            'last_updated'     => trim((string)$req->post('last_updated', '')),
            'contact_heading'  => trim((string)$req->post('contact_heading', '')),
            'contact_note'     => trim((string)$req->post('contact_note', '')),
            'contact_email'    => trim((string)$req->post('contact_email', '')),
            'sections'         => $sections,
        ];

        LegalContent::savePage($pageKey, $payload);

        $_SESSION['flash_success'] = $pageLabel . ' updated successfully.';
        return (new Response())->redirect($redirectUrl);
    }
}
