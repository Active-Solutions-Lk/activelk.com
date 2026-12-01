<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\AboutContent;
use Src\Middleware\AdminAuthMiddleware;

class AboutController {
    public function edit(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        return view('admin/about/edit', [
            'about'        => AboutContent::getAll(),
            'pageHeading'  => 'About Page Manager',
            'pageSubtitle' => 'Edit, add, or remove sections displayed on the public About Us page',
        ]);
    }

    public function update(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($req->post('action') === 'reset_defaults') {
            AboutContent::saveAll(AboutContent::defaults());
            $_SESSION['flash_success'] = 'About page content restored to default settings.';
            return (new Response())->redirect(url('/admin/about'));
        }

        $current = AboutContent::getAll();

        // 1. Hero, Vision/Mission & Video
        $heroIn = (array)$req->post('hero', []);
        $videoPoster = trim((string)($heroIn['video_poster'] ?? $current['hero']['video_poster']));
        $videoSrc    = trim((string)($heroIn['video_src'] ?? $current['hero']['video_src']));

        if ($uploadedPoster = $this->handleUpload($_FILES['video_poster_file'] ?? null, 'assets/img/about', ['png', 'jpg', 'jpeg', 'webp'], 'about_poster')) {
            $videoPoster = $uploadedPoster;
        }
        if ($uploadedVideo = $this->handleUpload($_FILES['video_src_file'] ?? null, 'assets/video', ['mp4', 'webm'], 'about_video')) {
            $videoSrc = $uploadedVideo;
        }

        $hero = [
            'meta_title'       => trim((string)($heroIn['meta_title'] ?? '')),
            'meta_description' => trim((string)($heroIn['meta_description'] ?? '')),
            'badge'            => trim((string)($heroIn['badge'] ?? '')),
            'title'            => trim((string)($heroIn['title'] ?? '')),
            'subtitle'         => trim((string)($heroIn['subtitle'] ?? '')),
            'vision_title'     => trim((string)($heroIn['vision_title'] ?? '')),
            'vision_desc'      => trim((string)($heroIn['vision_desc'] ?? '')),
            'mission_title'    => trim((string)($heroIn['mission_title'] ?? '')),
            'mission_desc'     => trim((string)($heroIn['mission_desc'] ?? '')),
            'video_caption'    => trim((string)($heroIn['video_caption'] ?? '')),
            'video_poster'     => $videoPoster,
            'video_src'        => $videoSrc,
        ];

        // 2. Milestones (badge colors remain fixed)
        $milestones = [];
        $defaultTones = ['is-red', 'is-navy', 'is-brand'];
        $currentMilestones = $current['milestones'] ?? [];
        foreach ((array)$req->post('milestones', []) as $idx => $m) {
            $badge = trim((string)($m['badge'] ?? ''));
            $stat  = trim((string)($m['stat'] ?? ''));
            $desc  = trim((string)($m['description'] ?? ''));
            if ($badge === '' && $stat === '' && $desc === '') continue;
            $tone = $currentMilestones[$idx]['badge_tone'] ?? $defaultTones[count($milestones) % count($defaultTones)];
            $milestones[] = [
                'badge'       => $badge,
                'badge_tone'  => $tone,
                'stat'        => $stat,
                'description' => $desc,
            ];
        }

        // 3. Distribution Banner & Brand Logos
        $distIn = (array)$req->post('distribution', []);
        $brands = [];
        $brandFiles = $_FILES['brand_logo_files'] ?? null;
        foreach ((array)($distIn['brands'] ?? []) as $idx => $b) {
            $name = trim((string)($b['name'] ?? ''));
            $logo = trim((string)($b['logo'] ?? ''));

            if ($brandFiles && isset($brandFiles['tmp_name'][$idx]) && is_uploaded_file($brandFiles['tmp_name'][$idx])) {
                $singleFile = [
                    'name'     => $brandFiles['name'][$idx] ?? '',
                    'tmp_name' => $brandFiles['tmp_name'][$idx],
                    'error'    => $brandFiles['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
                ];
                if ($uploadedLogo = $this->handleUpload($singleFile, 'assets/img/brands', ['png', 'jpg', 'jpeg', 'webp', 'svg'], 'brand_' . $idx)) {
                    $logo = $uploadedLogo;
                }
            }

            if ($name === '' && $logo === '') continue;
            $brands[] = ['name' => $name, 'logo' => $logo];
        }

        $distribution = [
            'badge'       => trim((string)($distIn['badge'] ?? '')),
            'title'       => trim((string)($distIn['title'] ?? '')),
            'description' => trim((string)($distIn['description'] ?? '')),
            'brands'      => $brands,
        ];

        // 4. What We Perceive (Donut Chart + Accordion)
        $perceiveIn = (array)$req->post('perceive', []);
        $segments = [];
        foreach ((array)($perceiveIn['segments'] ?? []) as $idx => $seg) {
            $label       = trim((string)($seg['label'] ?? ''));
            $legendLabel = trim((string)($seg['legend_label'] ?? $label));
            $percent     = max(0, min(100, (float)($seg['percent'] ?? 0)));
            $color       = trim((string)($seg['color'] ?? '#3b82f6'));
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
                $color = '#3b82f6';
            }
            if ($label === '' && $percent <= 0) continue;
            $key = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $label ?: ('seg-' . $idx)));
            $segments[] = [
                'key'          => trim($key, '-') ?: ('seg-' . $idx),
                'label'        => $label,
                'legend_label' => $legendLabel !== '' ? $legendLabel : $label,
                'percent'      => $percent,
                'color'        => $color,
            ];
        }

        $accordion = [];
        foreach ((array)($perceiveIn['accordion'] ?? []) as $acc) {
            $accTitle = trim((string)($acc['title'] ?? ''));
            $accBody  = trim((string)($acc['body'] ?? ''));
            if ($accTitle === '' && $accBody === '') continue;
            $accordion[] = ['title' => $accTitle, 'body' => $accBody];
        }

        $perceive = [
            'badge'            => trim((string)($perceiveIn['badge'] ?? '')),
            'title'            => trim((string)($perceiveIn['title'] ?? '')),
            'intro'            => trim((string)($perceiveIn['intro'] ?? '')),
            'chart_center_val' => trim((string)($perceiveIn['chart_center_val'] ?? '100%')),
            'chart_center_lbl' => trim((string)($perceiveIn['chart_center_lbl'] ?? 'Core Focus')),
            'segments'         => $segments,
            'accordion'        => $accordion,
        ];

        // 5. Corporate Values
        $valuesIn = (array)$req->post('values', []);
        $valueItems = [];
        foreach ((array)($valuesIn['items'] ?? []) as $v) {
            $vTitle = trim((string)($v['title'] ?? ''));
            $vDesc  = trim((string)($v['description'] ?? ''));
            if ($vTitle === '' && $vDesc === '') continue;
            $valueItems[] = ['title' => $vTitle, 'description' => $vDesc];
        }

        $values = [
            'banner_quote' => trim((string)($valuesIn['banner_quote'] ?? '')),
            'items'        => $valueItems,
        ];

        // 6. Optional Bottom CTA (button labels & links remain fixed)
        $ctaIn = (array)$req->post('cta', []);
        $cta = [
            'enabled'         => !empty($ctaIn['enabled']),
            'title'           => trim((string)($ctaIn['title'] ?? '')),
            'description'     => trim((string)($ctaIn['description'] ?? '')),
            'primary_label'   => $current['cta']['primary_label'] ?? 'Contact Us',
            'primary_href'    => $current['cta']['primary_href'] ?? '/contact',
            'secondary_label' => $current['cta']['secondary_label'] ?? 'Become a Re-Seller',
            'secondary_href'  => $current['cta']['secondary_href'] ?? '/reseller-register',
        ];

        AboutContent::saveAll([
            'hero'         => $hero,
            'milestones'   => $milestones,
            'distribution' => $distribution,
            'perceive'     => $perceive,
            'values'       => $values,
            'cta'          => $cta,
        ]);

        $_SESSION['flash_success'] = 'About page updated successfully.';
        return (new Response())->redirect(url('/admin/about'));
    }

    private function handleUpload(?array $file, string $relativeDir, array $allowedExts, string $prefix): ?string {
        if (!$file || empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return null;
        }

        $rootDir = dirname(__DIR__, 3);
        $pubDir  = $rootDir . '/public/' . $relativeDir;
        $altDir  = $rootDir . '/' . $relativeDir;

        if (!is_dir($pubDir)) @mkdir($pubDir, 0775, true);
        if (!is_dir($altDir)) @mkdir($altDir, 0775, true);

        $filename = $prefix . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        $pubDest  = $pubDir . '/' . $filename;
        $altDest  = $altDir . '/' . $filename;

        if (@move_uploaded_file($file['tmp_name'], $pubDest)) {
            @copy($pubDest, $altDest);
            return $relativeDir . '/' . $filename;
        }

        return null;
    }
}
