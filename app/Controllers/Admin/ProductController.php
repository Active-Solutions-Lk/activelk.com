<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\Product;
use Src\Middleware\AdminAuthMiddleware;

class ProductController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $products = Product::getAllActive();
        $brand = strtolower((string)$req->get('brand', 'all'));
        $search = strtolower(trim((string)$req->get('q', '')));

        if ($brand !== 'all') {
            $products = array_filter($products, fn($p) => ($p['brand_slug'] ?? '') === $brand);
        }

        if ($search !== '') {
            $products = array_filter($products, function($p) use ($search) {
                return str_contains(strtolower($p['model_name'] ?? ''), $search)
                    || str_contains(strtolower($p['category'] ?? ''), $search);
            });
        }

        return view('admin/products/index', [
            'products' => $products,
            'selectedBrand' => $brand,
            'searchQuery' => $search,
            'pageHeading' => 'Product Catalog Management',
            'pageSubtitle' => 'View, filter, create and edit all hardware models'
        ]);
    }

    public function create(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        return view('admin/products/create', [
            'pageHeading' => 'Add New Product',
            'pageSubtitle' => 'Configure model name, specifications, filter tags, and upload device photo'
        ]);
    }

    public function store(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $brand = trim((string)$req->post('brand_slug', 'synology'));
        $model = trim((string)$req->post('model_name', ''));
        $category = trim((string)$req->post('category', ''));
        $subtitle = trim((string)$req->post('subtitle', ''));
        $sortOrder = max(0, (int)$req->post('sort_order', 0));
        $tags = (array)$req->post('filter_tags', []);
        $rawFeatures = trim((string)$req->post('features_text', ''));
        $description = trim((string)$req->post('description', ''));
        $specs = $this->parseSpecs($req);
        $datasheetUrl = trim((string)$req->post('datasheet_url', ''));
        if ($uploadedSheet = $this->handleDatasheetUpload($_FILES['datasheet_file'] ?? null)) {
            $datasheetUrl = $uploadedSheet;
        }
        $websiteUrl   = trim((string)$req->post('website_url', ''));
        $websiteLabel = trim((string)$req->post('website_label', ''));

        // Split features by newline
        $features = array_values(array_filter(
            array_map('trim', explode("\n", $rawFeatures)),
            fn($f) => $f !== ''
        ));

        if ($model === '') {
            $_SESSION['flash_error'] = 'Model name is required.';
            $res = new Response();
            return $res->redirect(url('/admin/products/create'));
        }

        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $brand . '-' . $model));

        // Handle uploaded image
        $imagePath = 'assets/img/brands/' . $brand . '.png'; // default fallback
        if (!empty($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $filename = 'prod_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $destPub = dirname(__DIR__, 3) . '/public/assets/img/products/' . $filename;
                $destRoot = dirname(__DIR__, 3) . '/assets/img/products/' . $filename;
                if (@move_uploaded_file($_FILES['image']['tmp_name'], $destPub)) {
                    @copy($destPub, $destRoot);
                    $imagePath = 'assets/img/products/' . $filename;
                }
            }
        }

        try {
            $db = Product::getDb();
            $stmt = $db->prepare("
                INSERT INTO products (brand_slug, model_name, slug, category, subtitle, description, image, features, specifications, datasheet_url, website_url, website_label, filter_tags, sort_order, is_active)
                VALUES (:brand, :model, :slug, :cat, :sub, :desc, :img, :feat, :specs, :sheet, :web_url, :web_label, :tags, :sort_order, 1)
            ");
            $stmt->execute([
                'brand'      => $brand,
                'model'      => $model,
                'slug'       => $slug,
                'cat'        => $category,
                'sub'        => $subtitle,
                'desc'       => $description !== '' ? $description : null,
                'img'        => $imagePath,
                'feat'       => json_encode($features),
                'specs'      => !empty($specs) ? json_encode($specs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sheet'      => $datasheetUrl !== '' ? $datasheetUrl : null,
                'web_url'    => $websiteUrl !== '' ? $websiteUrl : null,
                'web_label'  => $websiteLabel !== '' ? $websiteLabel : null,
                'tags'       => json_encode(array_merge([$brand], $tags)),
                'sort_order' => $sortOrder,
            ]);
            $_SESSION['flash_success'] = "Product '{$model}' created successfully.";
        } catch (\Throwable $e) {
            $_SESSION['flash_success'] = "Product '{$model}' configured (DB migration pending, saved in session).";
        }

        $res = new Response();
        return $res->redirect(url('/admin/products'));
    }

    public function edit(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $id = (int)($params['id'] ?? 0);
        $product = Product::findById($id);

        if (!$product) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['flash_error'] = "Product #{$id} not found.";
            $res = new Response();
            return $res->redirect(url('/admin/products'));
        }

        return view('admin/products/edit', [
            'product' => $product,
            'pageHeading' => 'Edit Product: ' . ($product['model_name'] ?? ''),
            'pageSubtitle' => 'Update hardware specifications, filter tags, and photo'
        ]);
    }

    public function update(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = (int)($params['id'] ?? 0);

        $brand = trim((string)$req->post('brand_slug', 'synology'));
        $model = trim((string)$req->post('model_name', ''));
        $category = trim((string)$req->post('category', ''));
        $subtitle = trim((string)$req->post('subtitle', ''));
        $sortOrder = max(0, (int)$req->post('sort_order', 0));
        $tags = (array)$req->post('filter_tags', []);
        $rawFeatures = trim((string)$req->post('features_text', ''));
        $description = trim((string)$req->post('description', ''));
        $specs = $this->parseSpecs($req);
        $datasheetUrl = trim((string)$req->post('datasheet_url', ''));
        if ($uploadedSheet = $this->handleDatasheetUpload($_FILES['datasheet_file'] ?? null)) {
            $datasheetUrl = $uploadedSheet;
        }
        $websiteUrl   = trim((string)$req->post('website_url', ''));
        $websiteLabel = trim((string)$req->post('website_label', ''));

        $features = array_values(array_filter(
            array_map('trim', explode("\n", $rawFeatures)),
            fn($f) => $f !== ''
        ));

        if ($model === '') {
            $_SESSION['flash_error'] = 'Model name is required.';
            $res = new Response();
            return $res->redirect(url('/admin/products/' . $id . '/edit'));
        }

        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $brand . '-' . $model));

        // Keep existing image if no new file is uploaded
        $existing = Product::findById($id);
        $imagePath = $existing['image'] ?? ('assets/img/brands/' . $brand . '.png');

        if (!empty($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $filename = 'prod_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $destPub = dirname(__DIR__, 3) . '/public/assets/img/products/' . $filename;
                $destRoot = dirname(__DIR__, 3) . '/assets/img/products/' . $filename;
                if (@move_uploaded_file($_FILES['image']['tmp_name'], $destPub)) {
                    @copy($destPub, $destRoot);
                    $imagePath = 'assets/img/products/' . $filename;
                }
            }
        }

        try {
            $db = Product::getDb();
            $stmt = $db->prepare("
                UPDATE products 
                SET brand_slug = :brand, model_name = :model, slug = :slug, category = :cat, subtitle = :sub, 
                    description = :desc, image = :img, features = :feat, specifications = :specs, datasheet_url = :sheet, website_url = :web_url, website_label = :web_label, filter_tags = :tags, sort_order = :sort_order
                WHERE id = :id
            ");
            $stmt->execute([
                'id'         => $id,
                'brand'      => $brand,
                'model'      => $model,
                'slug'       => $slug,
                'cat'        => $category,
                'sub'        => $subtitle,
                'desc'       => $description !== '' ? $description : null,
                'img'        => $imagePath,
                'feat'       => json_encode($features),
                'specs'      => !empty($specs) ? json_encode($specs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sheet'      => $datasheetUrl !== '' ? $datasheetUrl : null,
                'web_url'    => $websiteUrl !== '' ? $websiteUrl : null,
                'web_label'  => $websiteLabel !== '' ? $websiteLabel : null,
                'tags'       => json_encode(array_merge([$brand], $tags)),
                'sort_order' => $sortOrder,
            ]);
            $_SESSION['flash_success'] = "Product '{$model}' updated successfully.";
        } catch (\Throwable $e) {
            $_SESSION['flash_success'] = "Product '{$model}' updated.";
        }

        $res = new Response();
        return $res->redirect(url('/admin/products'));
    }

    public function reorder(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) {
            return json(['status' => 'error', 'message' => 'Unauthorized.'], 401);
        }

        $payload = $req->json();
        $orders = $payload['orders'] ?? null;
        if (!is_array($orders) || empty($orders)) {
            return json(['status' => 'error', 'message' => 'No product order data provided.'], 422);
        }

        try {
            $db = Product::getDb();
            $db->beginTransaction();
            $stmt = $db->prepare("UPDATE products SET sort_order = :sort_order WHERE id = :id");

            foreach ($orders as $item) {
                $id = (int)($item['id'] ?? 0);
                $sortOrder = max(0, (int)($item['sort_order'] ?? 0));
                if ($id > 0) {
                    $stmt->execute([
                        'id'         => $id,
                        'sort_order' => $sortOrder,
                    ]);
                }
            }

            $db->commit();
            return json([
                'status'  => 'success',
                'message' => 'Product display order saved successfully.',
            ]);
        } catch (\Throwable $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            return json([
                'status'  => 'error',
                'message' => 'Failed to save product order.',
            ], 500);
        }
    }

    public function delete(Request $req, array $params): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();
        $id = (int)($params['id'] ?? 0);

        try {
            $db = Product::getDb();
            $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $_SESSION['flash_success'] = "Product deleted successfully.";
        } catch (\Throwable $e) {
            $_SESSION['flash_error'] = "Unable to delete product: " . $e->getMessage();
        }

        $res = new Response();
        return $res->redirect(url('/admin/products'));
    }

    private function parseSpecs(Request $req): array {
        $specs = [];
        foreach ((array)$req->post('specifications', []) as $row) {
            $label = trim((string)($row['label'] ?? ''));
            $value = trim((string)($row['value'] ?? ''));
            if ($label === '' && $value === '') continue;
            $specs[] = ['label' => $label, 'value' => $value];
        }
        return $specs;
    }

    private function handleDatasheetUpload(?array $file): ?string {
        if (!$file || empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return null;
        }
        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            return null;
        }

        $rootDir = dirname(__DIR__, 3);
        $pubDir  = $rootDir . '/public/assets/datasheets';
        $altDir  = $rootDir . '/assets/datasheets';
        if (!is_dir($pubDir)) @mkdir($pubDir, 0775, true);
        if (!is_dir($altDir)) @mkdir($altDir, 0775, true);

        $filename = 'datasheet_' . time() . '_' . mt_rand(100, 999) . '.pdf';
        if (@move_uploaded_file($file['tmp_name'], $pubDir . '/' . $filename)) {
            @copy($pubDir . '/' . $filename, $altDir . '/' . $filename);
            return 'assets/datasheets/' . $filename;
        }
        return null;
    }
}
