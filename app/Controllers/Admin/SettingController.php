<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use Src\Mailer;
use App\Models\Setting;
use Src\Middleware\AdminAuthMiddleware;

class SettingController {
    public function index(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        $footerDefaults = footer_default_links();
        $decodeFooterList = static function (string $key, array $fallback): array {
            $raw = Setting::get($key, '');
            if (is_string($raw) && trim($raw) !== '') {
                $parsed = json_decode($raw, true);
                if (is_array($parsed)) {
                    return $parsed;
                }
            }
            return $fallback;
        };

        $settings = [
            'contact_email'              => Setting::get('contact_email', 'sales@activelk.com'),
            'contact_phone'              => Setting::get('contact_phone', '011 2 818 691'),
            'head_office_address'        => Setting::get('head_office_address', '32/2-2/1, Nandimithra Place, Colombo 06, Sri Lanka'),
            'site_title'                 => Setting::get('site_title', 'Active Solutions | Value Added Distributor'),
            'site_description'           => Setting::get('site_description', 'Storage, networking and security solutions from the brands businesses trust.'),
            'contact_badge'              => Setting::get('contact_badge', 'Get in Touch'),
            'contact_title'              => Setting::get('contact_title', 'Let’s Build Something Reliable'),
            'contact_subtitle'           => Setting::get('contact_subtitle', 'If you would like further information on us or our products, please write to us. We will get back at the earliest.'),
            'contact_email_hint'         => Setting::get('contact_email_hint', 'Send us an inquiry anytime'),
            'contact_phone_hint'         => Setting::get('contact_phone_hint', 'Talk directly with our team'),
            'contact_location_heading'   => Setting::get('contact_location_heading', 'Our Location'),
            'contact_map_embed_url'      => Setting::get('contact_map_embed_url', 'https://www.google.com/maps/embed?pb=!4v1795601004405!6m8!1m7!1snHSIFx6oE1gTtcdjzksy_g!2m2!1d6.874474966925741!2d79.87511424812617!3f5.25404768750202!4f-4.821043657171302!5f0.7820865974627469'),
            'contact_map_link_url'       => Setting::get('contact_map_link_url', ''),
            'social_linkedin'            => Setting::get('social_linkedin', 'https://lk.linkedin.com/company/active-solutions-sri-lanka'),
            'social_facebook'            => Setting::get('social_facebook', 'https://www.facebook.com/activelk/'),
            'social_instagram'           => Setting::get('social_instagram', 'https://www.instagram.com/activesolutionssl/'),
            'social_youtube'             => Setting::get('social_youtube', ''),
            'social_x'                   => Setting::get('social_x', ''),
            'footer_cta_primary_label'   => Setting::get('footer_cta_primary_label', 'Get In Touch'),
            'footer_cta_primary_href'    => Setting::get('footer_cta_primary_href', '/contact'),
            'footer_cta_secondary_label' => Setting::get('footer_cta_secondary_label', 'Browse Solutions'),
            'footer_cta_secondary_href'  => Setting::get('footer_cta_secondary_href', '/products'),
            'footer_partner_cta_label'   => Setting::get('footer_partner_cta_label', 'Become a Partner'),
            'footer_partner_cta_href'    => Setting::get('footer_partner_cta_href', '/reseller-register'),
            'footer_support_label'       => Setting::get('footer_support_label', 'Support'),
            'footer_support_href'        => Setting::get('footer_support_href', '/contact'),
            'footer_privacy_label'       => Setting::get('footer_privacy_label', 'Privacy Policy'),
            'footer_privacy_href'        => Setting::get('footer_privacy_href', '/privacy-policy'),
            'footer_terms_label'         => Setting::get('footer_terms_label', 'Terms of Use'),
            'footer_terms_href'          => Setting::get('footer_terms_href', '/terms-of-use'),
            'footer_company_links'       => $decodeFooterList('footer_company_links', $footerDefaults['company']),
            'footer_solutions_links'     => $decodeFooterList('footer_solutions_links', $footerDefaults['solutions']),
        ];

        $mailConfig = (array) config('mail', []);
        $mailStatus = [
            'host'         => (string)($mailConfig['host'] ?? 'mail.activelk.com'),
            'port'         => (int)($mailConfig['port'] ?? 465),
            'encryption'   => strtolower((string)($mailConfig['encryption'] ?? 'ssl')),
            'username'     => (string)($mailConfig['username'] ?? ''),
            'password_set' => trim((string)($mailConfig['password'] ?? '')) !== '',
            'from_address' => (string)($mailConfig['from']['address'] ?? 'noreply@activelk.com'),
            'from_name'    => (string)($mailConfig['from']['name'] ?? 'Active Solutions'),
            'to_address'   => (string)($mailConfig['to']['default'] ?? 'sales@activelk.com'),
            'auto_reply'   => !empty($mailConfig['auto_reply']),
        ];

        return view('admin/settings/index', [
            'settings'     => $settings,
            'mailStatus'   => $mailStatus,
            'pageHeading'  => 'General Site Settings',
            'pageSubtitle' => 'Update contact information, business address and global site configuration'
        ]);
    }

    public function update(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        $requiredKeys = [
            'contact_email',
            'contact_phone',
            'head_office_address',
            'site_title',
            'site_description',
            'contact_badge',
            'contact_title',
            'contact_subtitle',
            'contact_email_hint',
            'contact_phone_hint',
            'contact_location_heading',
            'contact_map_embed_url',
        ];
        foreach ($requiredKeys as $k) {
            $val = trim((string)$req->post($k, ''));
            if ($k === 'contact_map_embed_url' && preg_match('/src=["\']([^"\']+)["\']/i', $val, $m)) {
                $val = trim($m[1]);
            }
            if ($val !== '') {
                Setting::set($k, $val);
            }
        }

        // Optional override for Google Maps link (empty falls back to address query)
        Setting::set('contact_map_link_url', trim((string)$req->post('contact_map_link_url', '')));

        // Social media links (empty hides the icon on the frontend)
        $socialKeys = ['social_linkedin', 'social_facebook', 'social_instagram', 'social_youtube', 'social_x'];
        foreach ($socialKeys as $sk) {
            Setting::set($sk, trim((string)$req->post($sk, '')));
        }

        // Footer CTA & button links
        $footerButtonKeys = [
            'footer_cta_primary_label',
            'footer_cta_primary_href',
            'footer_cta_secondary_label',
            'footer_cta_secondary_href',
            'footer_partner_cta_label',
            'footer_partner_cta_href',
            'footer_support_label',
            'footer_support_href',
            'footer_privacy_label',
            'footer_privacy_href',
            'footer_terms_label',
            'footer_terms_href',
        ];
        foreach ($footerButtonKeys as $fk) {
            Setting::set($fk, trim((string)$req->post($fk, '')));
        }

        // Footer link columns (Company & Solutions)
        $parseFooterLinks = static function (array $rows): array {
            $out = [];
            foreach ($rows as $row) {
                $label = trim((string)($row['label'] ?? ''));
                $href  = trim((string)($row['href'] ?? ''));
                if ($label === '' && $href === '') continue;
                $out[] = [
                    'label'    => $label !== '' ? $label : $href,
                    'href'     => $href !== '' ? $href : '#',
                    'external' => !empty($row['external']),
                ];
            }
            return $out;
        };

        $companyLinks   = $parseFooterLinks((array)$req->post('footer_company_links', []));
        $solutionsLinks = $parseFooterLinks((array)$req->post('footer_solutions_links', []));
        Setting::set('footer_company_links', json_encode($companyLinks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        Setting::set('footer_solutions_links', json_encode($solutionsLinks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // SMTP Mail Configuration
        $mailKeys = [
            'mail_host',
            'mail_port',
            'mail_encryption',
            'mail_username',
            'mail_from_address',
            'mail_from_name',
            'mail_to_address',
        ];
        foreach ($mailKeys as $mk) {
            $val = trim((string)$req->post($mk, ''));
            if ($mk === 'mail_encryption') {
                $val = strtolower($val);
                if (!in_array($val, ['ssl', 'tls', 'none'], true)) {
                    $val = 'ssl';
                }
            }
            if ($mk === 'mail_port') {
                $portNum = (int)$val;
                $val = (string)($portNum > 0 && $portNum <= 65535 ? $portNum : 465);
            }
            Setting::set($mk, $val);
        }

        // Only overwrite saved SMTP password if a new one was entered
        $newMailPassword = (string)$req->post('mail_password', '');
        if ($newMailPassword !== '') {
            Setting::set('mail_password', $newMailPassword);
        }

        Setting::set('mail_auto_reply', $req->post('mail_auto_reply') ? '1' : '0');

        $_SESSION['flash_success'] = 'Site settings updated successfully.';
        $res = new Response();
        return $res->redirect(url('/admin/settings'));
    }

    public function testMail(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) {
            return json(['status' => 'error', 'message' => 'Unauthorized.'], 401);
        }

        $payload = $req->json();
        $baseConfig = (array) config('mail', []);

        $host = trim((string)($payload['host'] ?? ''));
        $port = (int)($payload['port'] ?? 0);
        $enc  = strtolower(trim((string)($payload['encryption'] ?? '')));
        $user = trim((string)($payload['username'] ?? ''));
        $pass = (string)($payload['password'] ?? '');
        $fromAddr = trim((string)($payload['from_address'] ?? ''));
        $fromName = trim((string)($payload['from_name'] ?? ''));

        $testConfig = $baseConfig;
        if ($host !== '') $testConfig['host'] = $host;
        if ($port > 0 && $port <= 65535) $testConfig['port'] = $port;
        if (in_array($enc, ['ssl', 'tls', 'none'], true)) $testConfig['encryption'] = $enc;
        if ($user !== '') $testConfig['username'] = $user;
        if ($pass !== '') $testConfig['password'] = $pass;
        if ($fromAddr !== '') $testConfig['from']['address'] = $fromAddr;
        if ($fromName !== '') $testConfig['from']['name'] = $fromName;

        $recipient = trim((string)($payload['recipient'] ?? $req->post('recipient', '')));
        if ($recipient === '') {
            $recipient = (string)($testConfig['to']['default'] ?? 'sales@activelk.com');
        }

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return json(['status' => 'error', 'message' => 'Please enter a valid recipient email address.'], 422);
        }

        $mailer = new Mailer($testConfig);
        $conn = $mailer->testConnection();
        if (!$conn['ok']) {
            return json([
                'status'  => 'error',
                'message' => 'SMTP connection failed: ' . $conn['message'],
            ], 500);
        }

        $rendered = $mailer->renderTemplate('auto-reply', [
            'emailTitle'     => 'SMTP Test Email',
            'emailPreheader' => 'SMTP connection test from Active Solutions Admin.',
            'name'           => 'Admin',
            'summary_title'  => 'your SMTP configuration test',
            'summary_note'   => 'This test confirms that cPanel/hosting webmail SMTP is connected and delivering emails from activelk.com.',
        ]);

        $sent = $mailer->send(
            $recipient,
            '[Test Email] Active Solutions SMTP Working',
            $rendered['html'],
            $rendered['text']
        );

        if (!$sent) {
            return json([
                'status'  => 'error',
                'message' => 'Connected to SMTP, but sending failed: ' . $mailer->getLastError(),
            ], 500);
        }

        return json([
            'status'  => 'success',
            'message' => "Test email sent successfully to {$recipient}.",
        ]);
    }
}
