<?php
declare(strict_types=1);

namespace App\Controllers;

use Src\Request;
use Src\Response;
use App\Models\Product;

class ProductController {
    public function index(Request $req): Response {
        $products = Product::getAllActive();
        $allowedBrands = ['synology', 'bdcom', 'draytek', 'acronis', 'synalyze', 'vaultnx'];
        $selectedBrand = strtolower((string)$req->get('brand', 'synology'));
        if (!in_array($selectedBrand, $allowedBrands, true)) {
            $selectedBrand = 'synology';
        }
        
        return view('products/index', [
            'products' => $products,
            'selectedBrand' => $selectedBrand,
        ]);
    }

    public function show(Request $req, array $params): Response {
        $slug = $params['slug'] ?? '';
        $product = Product::findBySlug($slug);

        if (!$product) {
            return view('errors/404', [], 404);
        }

        return view('products/show', [
            'product' => $product,
            'related' => Product::getRelated((string)($product['brand_slug'] ?? ''), $slug, 4),
        ]);
    }
}
