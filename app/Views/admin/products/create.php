<?php
$title = "Add Product";
$isEdit = false;
$formAction = url('/admin/products/store');
$product = [];

ob_start();
require __DIR__ . '/_form.php';
$content = ob_get_clean();

require dirname(__DIR__) . '/layout/base.php';
