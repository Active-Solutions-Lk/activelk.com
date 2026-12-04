<?php
$title = 'Edit Career Post';
$isEdit = true;
$formAction = url('/admin/careers/' . (int) ($post['id'] ?? 0) . '/update');

ob_start();
require __DIR__ . '/_form.php';
$content = ob_get_clean();

require dirname(__DIR__) . '/layout/base.php';
