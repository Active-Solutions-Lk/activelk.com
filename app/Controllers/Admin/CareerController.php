<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\CareerPost;
use Src\Middleware\AdminAuthMiddleware;

class CareerController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $status     = strtolower(trim((string) $req->get('status', 'all')));
        $department = trim((string) $req->get('department', 'all'));
        $search     = trim((string) $req->get('q', ''));

        $posts       = CareerPost::getAllForAdmin($status, $department, $search);
        $departments = CareerPost::getAllDepartments();

        return view('admin/careers/index', [
            'posts'          => $posts,
            'departments'    => $departments,
            'selectedStatus' => $status,
            'selectedDept'   => $department,
            'searchQuery'    => $search,
            'pageHeading'    => 'Careers Management',
            'pageSubtitle'   => 'Create, edit, publish, reorder, and remove job openings',
        ]);
    }

    public function create(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        return view('admin/careers/create', [
            'pageHeading'  => 'Post New Career Opening',
            'pageSubtitle' => 'Define role details, responsibilities, requirements, and hiring email',
        ]);
    }

    public function store(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $payload = $this->extractPayload($req);
        if ($payload['title'] === '' || $payload['department'] === '') {
            $_SESSION['flash_error'] = 'Job title and department are required.';
            return (new Response())->redirect(url('/admin/careers/create'));
        }

        $rawSlug = trim((string) $req->post('slug', ''));
        $payload['slug'] = CareerPost::generateUniqueSlug($rawSlug !== '' ? $rawSlug : $payload['title']);
        $payload['published_at'] = $payload['is_active'] ? date('Y-m-d H:i:s') : null;

        if ($uploadedImg = $this->handleImageUpload($_FILES['image'] ?? null)) {
            $payload['image'] = $uploadedImg;
        }

        try {
            CareerPost::createPost($payload);
            $_SESSION['flash_success'] = "Career post '{$payload['title']}' created successfully.";
            return (new Response())->redirect(url('/admin/careers'));
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Failed to create career post: ' . $e->getMessage();
            return (new Response())->redirect(url('/admin/careers/create'));
        }
    }

    public function edit(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $id   = (int) ($params['id'] ?? 0);
        $post = CareerPost::findById($id);

        if (!$post) {
            $_SESSION['flash_error'] = 'Career post not found.';
            return (new Response())->redirect(url('/admin/careers'));
        }

        return view('admin/careers/edit', [
            'post'         => $post,
            'pageHeading'  => 'Edit Career Post',
            'pageSubtitle' => $post['title'] ?? '',
        ]);
    }

    public function update(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $id   = (int) ($params['id'] ?? 0);
        $post = CareerPost::findById($id);
        if (!$post) {
            $_SESSION['flash_error'] = 'Career post not found.';
            return (new Response())->redirect(url('/admin/careers'));
        }

        $payload = $this->extractPayload($req);
        if ($payload['title'] === '' || $payload['department'] === '') {
            $_SESSION['flash_error'] = 'Job title and department are required.';
            return (new Response())->redirect(url('/admin/careers/' . $id . '/edit'));
        }

        $rawSlug = trim((string) $req->post('slug', ''));
        $payload['slug'] = CareerPost::generateUniqueSlug($rawSlug !== '' ? $rawSlug : $payload['title'], $id);

        if ($payload['is_active'] && empty($post['published_at'])) {
            $payload['published_at'] = date('Y-m-d H:i:s');
        }

        if ($req->post('remove_image')) {
            $payload['image'] = null;
        }
        if ($uploadedImg = $this->handleImageUpload($_FILES['image'] ?? null)) {
            $payload['image'] = $uploadedImg;
        }

        try {
            CareerPost::updatePost($id, $payload);
            $_SESSION['flash_success'] = "Career post '{$payload['title']}' updated successfully.";
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Failed to update career post: ' . $e->getMessage();
        }

        return (new Response())->redirect(url('/admin/careers'));
    }

    public function toggle(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $id = (int) ($params['id'] ?? 0);
        try {
            CareerPost::toggleActive($id);
            $_SESSION['flash_success'] = 'Career post status updated.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Could not update status.';
        }

        return (new Response())->redirect(url('/admin/careers'));
    }

    public function reorder(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $orders = (array) $req->post('orders', []);
        if (!empty($orders)) {
            CareerPost::reorder($orders);
            $_SESSION['flash_success'] = 'Display order saved.';
        }

        return (new Response())->redirect(url('/admin/careers'));
    }

    public function delete(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $id = (int) ($params['id'] ?? 0);
        try {
            CareerPost::deletePost($id);
            $_SESSION['flash_success'] = 'Career post deleted.';
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = 'Failed to delete career post.';
        }

        return (new Response())->redirect(url('/admin/careers'));
    }

    private function extractPayload(Request $req): array {
        $empType = (string) $req->post('employment_type', 'full_time');
        if (!array_key_exists($empType, CareerPost::EMPLOYMENT_TYPES)) {
            $empType = 'full_time';
        }

        $workMode = (string) $req->post('work_mode', 'onsite');
        if (!array_key_exists($workMode, CareerPost::WORK_MODES)) {
            $workMode = 'onsite';
        }

        $deadline = trim((string) $req->post('application_deadline', ''));
        $splitLines = static function (string $raw): array {
            return array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $raw) ?: []),
                static fn(string $line): bool => $line !== ''
            ));
        };

        $applyEmail = trim((string) $req->post('apply_email', ''));

        return [
            'title'                => trim((string) $req->post('title', '')),
            'department'           => trim((string) $req->post('department', '')),
            'employment_type'      => $empType,
            'work_mode'            => $workMode,
            'location'             => trim((string) $req->post('location', 'Colombo, Sri Lanka')) ?: 'Colombo, Sri Lanka',
            'experience_level'     => trim((string) $req->post('experience_level', '')) ?: null,
            'salary_range'         => trim((string) $req->post('salary_range', '')) ?: null,
            'summary'              => trim((string) $req->post('summary', '')) ?: null,
            'description'          => trim((string) $req->post('description', '')) ?: null,
            'responsibilities'     => $splitLines((string) $req->post('responsibilities_text', '')),
            'requirements'         => $splitLines((string) $req->post('requirements_text', '')),
            'benefits'             => $splitLines((string) $req->post('benefits_text', '')),
            'apply_email'          => $applyEmail !== '' ? $applyEmail : null,
            'application_deadline' => $deadline !== '' ? $deadline : null,
            'is_featured'          => $req->post('is_featured') ? 1 : 0,
            'is_active'            => $req->post('is_active') ? 1 : 0,
            'sort_order'           => max(0, (int) $req->post('sort_order', 0)),
        ];
    }

    private function handleImageUpload(?array $file): ?string {
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }
        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
            return null;
        }

        $rootDir = dirname(__DIR__, 3);
        $pubDir  = $rootDir . '/public/assets/img/careers';
        $altDir  = $rootDir . '/assets/img/careers';
        if (!is_dir($pubDir)) @mkdir($pubDir, 0775, true);
        if (!is_dir($altDir)) @mkdir($altDir, 0775, true);

        $filename = 'career_' . time() . '_' . rand(100, 999) . '.' . $ext;
        $destPub  = $pubDir . '/' . $filename;
        $destAlt  = $altDir . '/' . $filename;

        if (@move_uploaded_file($file['tmp_name'], $destPub)) {
            @copy($destPub, $destAlt);
            return 'assets/img/careers/' . $filename;
        }

        return null;
    }
}
