<?php
$title = 'Post Career Opening';
$isEdit = false;
$formAction = url('/admin/careers/store');
$post = [];

ob_start();
require __DIR__ . '/_form.php';
$content = ob_get_clean();

require dirname(__DIR__) . '/layout/base.php';
