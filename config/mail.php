<?php
declare(strict_types=1);

use App\Models\Setting;

$dbGet = static function (string $key, $default = null) {
    try {
        $val = Setting::get($key, null);
        if ($val !== null && $val !== '') {
            return $val;
        }
    } catch (\Throwable $e) {
        // Fallback to .env if DB is unavailable
    }
    return $default;
};

$defaultTo = (string) $dbGet('mail_to_address', env('MAIL_TO_ADDRESS', ''));
if (trim($defaultTo) === '') {
    $defaultTo = (string) $dbGet('contact_email', 'sales@activelk.com');
}
$defaultTo = trim($defaultTo) !== '' ? trim($defaultTo) : 'sales@activelk.com';

$autoReplyRaw = $dbGet('mail_auto_reply', null);
$autoReply = $autoReplyRaw !== null
    ? filter_var($autoReplyRaw, FILTER_VALIDATE_BOOLEAN)
    : (bool) env('MAIL_AUTO_REPLY', true);

return [
    'driver'     => env('MAIL_DRIVER', 'smtp'),
    'host'       => (string) $dbGet('mail_host', env('MAIL_HOST', 'mail.activelk.com')),
    'port'       => (int) $dbGet('mail_port', env('MAIL_PORT', 465)),
    'encryption' => strtolower((string) $dbGet('mail_encryption', env('MAIL_ENCRYPTION', 'ssl'))),
    'username'   => (string) $dbGet('mail_username', env('MAIL_USERNAME', '')),
    'password'   => (string) $dbGet('mail_password', env('MAIL_PASSWORD', '')),
    'timeout'    => (int) env('MAIL_TIMEOUT', 15),

    'from' => [
        'address' => (string) $dbGet('mail_from_address', env('MAIL_FROM_ADDRESS', 'noreply@activelk.com')),
        'name'    => (string) $dbGet('mail_from_name', env('MAIL_FROM_NAME', 'Active Solutions')),
    ],

    // All contact, product inquiry, and reseller emails route here by default
    'to' => [
        'default'  => $defaultTo,
        'contact'  => env('MAIL_CONTACT_TO', '') ?: $defaultTo,
        'inquiry'  => env('MAIL_INQUIRY_TO', '') ?: $defaultTo,
        'reseller' => env('MAIL_RESELLER_TO', '') ?: $defaultTo,
    ],

    'auto_reply' => $autoReply,
    'debug'      => (int) env('MAIL_DEBUG', 0),
];
