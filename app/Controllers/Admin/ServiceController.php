<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Src\Request;
use Src\Response;
use App\Models\ServiceContent;
use Src\Middleware\AdminAuthMiddleware;

class ServiceController {
    public function edit(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        return view('admin/services/edit', [
            'services'     => ServiceContent::getAll(),
            'pageHeading'  => 'Services Page Manager',
            'pageSubtitle' => 'Edit, add, or delete sections displayed on the public Services page',
        ]);
    }

    public function update(Request $req): Response {
        $auth = (new AdminAuthMiddleware())->handle($req);
        if ($auth) return $auth;

        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($req->post('action') === 'reset_defaults') {
            ServiceContent::saveAll(ServiceContent::defaults());
            $_SESSION['flash_success'] = 'Services page content restored to default settings.';
            return (new Response())->redirect(url('/admin/services'));
        }

        $current = ServiceContent::getAll();
        $allowedIcons = ['bulb', 'shield', 'headset', 'sparkle', 'arrow'];

        // 1. Hero (button labels & links remain fixed)
        $heroIn = (array)$req->post('hero', []);
        $hero = [
            'meta_title'       => trim((string)($heroIn['meta_title'] ?? '')),
            'meta_description' => trim((string)($heroIn['meta_description'] ?? '')),
            'badge'            => trim((string)($heroIn['badge'] ?? '')),
            'title'            => trim((string)($heroIn['title'] ?? '')),
            'subtitle'         => trim((string)($heroIn['subtitle'] ?? '')),
            'primary_label'    => $current['hero']['primary_label'] ?? 'Request a Consultation',
            'primary_href'     => $current['hero']['primary_href'] ?? '/contact',
            'secondary_label'  => $current['hero']['secondary_label'] ?? 'Partner With Us',
            'secondary_href'   => $current['hero']['secondary_href'] ?? '/reseller-register',
        ];

        // 2. Core Service Pillars (button labels & links remain fixed)
        $pillarsIn = (array)$req->post('pillars', []);
        $currentPillars = $current['pillars']['items'] ?? [];
        $pillarItems = [];
        foreach ((array)($pillarsIn['items'] ?? []) as $idx => $p) {
            $title   = trim((string)($p['title'] ?? ''));
            $summary = trim((string)($p['summary'] ?? ''));
            $rawPts  = trim((string)($p['points_text'] ?? ''));
            $points  = array_values(array_filter(
                array_map('trim', explode("\n", $rawPts)),
                fn($pt) => $pt !== ''
            ));
            if ($title === '' && $summary === '' && empty($points)) continue;

            $rawId = trim((string)($p['id'] ?? ''));
            $id    = strtolower(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $rawId !== '' ? $rawId : ($title ?: 'pillar-' . $idx)));
            $icon  = in_array($p['icon'] ?? '', $allowedIcons, true) ? $p['icon'] : 'shield';
            $existingPillar = $currentPillars[$idx] ?? [];

            $pillarItems[] = [
                'id'       => trim($id, '-') ?: ('pillar-' . $idx),
                'icon'     => $icon,
                'tag'      => trim((string)($p['tag'] ?? '')),
                'title'    => $title,
                'summary'  => $summary,
                'points'   => $points,
                'ctaLabel' => $existingPillar['ctaLabel'] ?? 'Learn More',
                'ctaHref'  => $existingPillar['ctaHref'] ?? '/contact',
            ];
        }
        $pillars = [
            'badge'    => trim((string)($pillarsIn['badge'] ?? '')),
            'title'    => trim((string)($pillarsIn['title'] ?? '')),
            'subtitle' => trim((string)($pillarsIn['subtitle'] ?? '')),
            'items'    => $pillarItems,
        ];

        // 3. Technology Domains
        $domainsIn = (array)$req->post('domains', []);
        $currentDomains = $current['domains']['items'] ?? [];
        $domainItems = [];
        foreach ((array)($domainsIn['items'] ?? []) as $idx => $d) {
            $badge    = trim((string)($d['badge'] ?? ''));
            $title    = trim((string)($d['title'] ?? ''));
            $desc     = trim((string)($d['desc'] ?? ''));
            $href     = trim((string)($d['href'] ?? ''));
            $linkText = trim((string)($d['linkText'] ?? ''));
            if ($badge === '' && $title === '' && $desc === '') continue;

            $existingDomain = $currentDomains[$idx] ?? [];
            $domainItems[] = [
                'badge'    => $badge,
                'title'    => $title,
                'desc'     => $desc,
                'href'     => $href !== '' ? $href : ($existingDomain['href'] ?? '/products'),
                'external' => !empty($d['external']),
                'linkText' => $linkText !== '' ? $linkText : ($existingDomain['linkText'] ?? 'Explore Products'),
            ];
        }
        $domains = [
            'badge'    => trim((string)($domainsIn['badge'] ?? '')),
            'title'    => trim((string)($domainsIn['title'] ?? '')),
            'subtitle' => trim((string)($domainsIn['subtitle'] ?? '')),
            'items'    => $domainItems,
        ];

        // 4. Partner Banner (CTA label & link remain fixed)
        $partnerIn = (array)$req->post('partner', []);
        $perks = [];
        foreach ((array)($partnerIn['perks'] ?? []) as $pk) {
            $pkTitle = trim((string)($pk['title'] ?? ''));
            $pkDesc  = trim((string)($pk['description'] ?? ''));
            if ($pkTitle === '' && $pkDesc === '') continue;
            $perks[] = ['title' => $pkTitle, 'description' => $pkDesc];
        }
        $partner = [
            'badge'       => trim((string)($partnerIn['badge'] ?? '')),
            'title'       => trim((string)($partnerIn['title'] ?? '')),
            'description' => trim((string)($partnerIn['description'] ?? '')),
            'cta_label'   => $current['partner']['cta_label'] ?? 'Register as a Re-Seller',
            'cta_href'    => $current['partner']['cta_href'] ?? '/reseller-register',
            'perks'       => $perks,
        ];

        // 5. Workflow
        $workflowIn = (array)$req->post('workflow', []);
        $workflowItems = [];
        foreach ((array)($workflowIn['items'] ?? []) as $w) {
            $step  = trim((string)($w['step'] ?? ''));
            $title = trim((string)($w['title'] ?? ''));
            $desc  = trim((string)($w['desc'] ?? ''));
            if ($step === '' && $title === '' && $desc === '') continue;
            $workflowItems[] = ['step' => $step, 'title' => $title, 'desc' => $desc];
        }
        $workflow = [
            'badge' => trim((string)($workflowIn['badge'] ?? '')),
            'title' => trim((string)($workflowIn['title'] ?? '')),
            'items' => $workflowItems,
        ];

        // 6. Why Choose Us (KWSA)
        $kwsaIn = (array)$req->post('kwsa', []);
        $kwsaItems = [];
        foreach ((array)($kwsaIn['items'] ?? []) as $idx => $k) {
            $title = trim((string)($k['title'] ?? ''));
            $desc  = trim((string)($k['desc'] ?? ''));
            if ($title === '' && $desc === '') continue;
            $key  = strtolower(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $title ?: ('kwsa-' . $idx)));
            $icon = in_array($k['icon'] ?? '', $allowedIcons, true) ? $k['icon'] : 'bulb';
            $kwsaItems[] = [
                'key'   => trim($key, '-') ?: ('kwsa-' . $idx),
                'icon'  => $icon,
                'title' => $title,
                'desc'  => $desc,
            ];
        }
        $kwsa = [
            'watermark'   => trim((string)($kwsaIn['watermark'] ?? 'WHY CHOOSE US')),
            'badge'       => trim((string)($kwsaIn['badge'] ?? '')),
            'title'       => trim((string)($kwsaIn['title'] ?? '')),
            'description' => trim((string)($kwsaIn['description'] ?? '')),
            'cta_label'   => $current['kwsa']['cta_label'] ?? 'Re-Seller Register',
            'cta_href'    => $current['kwsa']['cta_href'] ?? '/reseller-register',
            'items'       => $kwsaItems,
        ];

        ServiceContent::saveAll([
            'hero'     => $hero,
            'pillars'  => $pillars,
            'domains'  => $domains,
            'partner'  => $partner,
            'workflow' => $workflow,
            'kwsa'     => $kwsa,
        ]);

        $_SESSION['flash_success'] = 'Services page updated successfully.';
        return (new Response())->redirect(url('/admin/services'));
    }
}
