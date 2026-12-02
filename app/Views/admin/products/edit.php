<?php
$title = "Edit Product";
$isEdit = true;
$formAction = url('/admin/products/' . (int)($product['id'] ?? 0) . '/update');

ob_start();
require __DIR__ . '/_form.php';
$content = ob_get_clean();

require dirname(__DIR__) . '/layout/base.php';
