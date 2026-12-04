<?php
declare(strict_types=1);

namespace App\Controllers;

use Src\Request;
use Src\Response;
use App\Models\CareerPost;
use App\Models\Setting;

class CareerController {
    public function index(Request $req): Response {
        $department = trim((string) $req->get('department', 'all'));
        $type       = trim((string) $req->get('type', 'all'));
        $search     = trim((string) $req->get('q', ''));

        $posts       = CareerPost::getActive($department, $type, $search);
        $departments = CareerPost::getDepartments();
        $careersEmail = trim((string) Setting::get('careers_email', ''));
        if ($careersEmail === '') {
            $careersEmail = (string) Setting::get('contact_email', 'sales@activelk.com');
        }

        return view('careers/index', [
            'posts'        => $posts,
            'departments'  => $departments,
            'selectedDept' => $department,
            'selectedType' => $type,
            'searchQuery'  => $search,
            'careersEmail' => $careersEmail,
        ]);
    }

    public function show(Request $req, array $params): Response {
        $slug = trim((string) ($params['slug'] ?? ''));
        $post = CareerPost::findBySlugActive($slug);

        if (!$post) {
            return view('errors/404', [], 404);
        }

        $applyEmail = trim((string) ($post['apply_email'] ?? ''));
        if ($applyEmail === '') {
            $applyEmail = trim((string) Setting::get('careers_email', ''));
        }
        if ($applyEmail === '') {
            $applyEmail = (string) Setting::get('contact_email', 'sales@activelk.com');
        }

        return view('careers/show', [
            'post'       => $post,
            'applyEmail' => $applyEmail,
        ]);
    }
}
