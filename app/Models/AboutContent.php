<?php
declare(strict_types=1);

namespace App\Models;

class AboutContent {
    private const SECTION_KEYS = [
        'hero'         => 'about_hero',
        'milestones'   => 'about_milestones',
        'distribution' => 'about_distribution',
        'perceive'     => 'about_perceive',
        'values'       => 'about_values',
        'cta'          => 'about_cta',
    ];

    public static function defaults(): array {
        return [
            'hero' => [
                'meta_title'       => 'About Us | Active Solutions',
                'meta_description' => 'Learn about Active Solutions — over 14 years as a trusted IT value-added distributor in Sri Lanka for Synology, BDCOM, DrayTek, Acronis, and GajShield.',
                'badge'            => 'About Us',
                'title'            => 'Who We Are & What We Do',
                'subtitle'         => 'We are your trusted IT solution provider assisting you in every technology requirement with industry-leading storage, networking, and security solutions.',
                'vision_title'     => 'Our Vision',
                'vision_desc'      => 'To be the premier IT solutions provider in Sri Lanka by delivering reliable, affordable, and future-ready technology tailored to customer requirements.',
                'mission_title'    => 'Our Mission',
                'mission_desc'     => 'Deliver the best customer experience in every market we serve—acting proactively on customer satisfaction and creating a win-win partnership for our clients and our team.',
                'video_caption'    => 'Watch Active Solutions Overview',
                'video_poster'     => 'assets/video/poster.jpg',
                'video_src'        => 'assets/video/scroll-720.mp4',
            ],
            'milestones' => [
                [
                    'badge'       => 'Long Company History',
                    'badge_tone'  => 'is-red',
                    'stat'        => '10+ Years',
                    'description' => 'More than a decade-long company history as an island-wide recognized corporate partner delivering IT solutions to diverse enterprises.',
                ],
                [
                    'badge'       => 'Unbeatable Success',
                    'badge_tone'  => 'is-navy',
                    'stat'        => '14+ Years',
                    'description' => 'Over 14 years pioneering customized IT solutions across Sri Lanka as sole agents for globally recognized technology brands.',
                ],
                [
                    'badge'       => 'Our Objective',
                    'badge_tone'  => 'is-brand',
                    'stat'        => '100% Focus',
                    'description' => 'Targeted to offer affordable Information Technology products & services engineered to maximize customer productivity.',
                ],
            ],
            'distribution' => [
                'badge'       => 'Value Added Distributor',
                'title'       => 'Value-Added Distributed Products & Services Supported by a World-Class Team',
                'description' => 'As an authorized distributor for globally recognized brands, we provide more than hardware—we deliver a complete support ecosystem. Across every specialization, we maintain local spares, trained technical staff, test environments, and a dedicated knowledge base with rigorous QA testing for every reseller partner.',
                'brands'      => [
                    ['name' => 'BDCOM',     'logo' => 'assets/img/brands/bdcom.png'],
                    ['name' => 'Synology',  'logo' => 'assets/img/brands/synology.png'],
                    ['name' => 'DrayTek',   'logo' => 'assets/img/brands/draytek.png'],
                    ['name' => 'Acronis',   'logo' => 'assets/img/brands/acronis.png'],
                    ['name' => 'GajShield', 'logo' => 'assets/img/brands/gajshield.png'],
                ],
            ],
            'perceive' => [
                'badge'          => 'Our Services',
                'title'          => 'What We Perceive',
                'intro'          => 'Active Solutions has provided data storage and data management solutions to companies throughout Sri Lanka for the past 14 years, specializing in on-premise, cloud, and hybrid-cloud technologies.',
                'chart_center_val' => '100%',
                'chart_center_lbl' => 'Core Focus',
                'segments'       => [
                    ['key' => 'storage',  'label' => 'Storage',           'legend_label' => 'Storage',           'percent' => 30, 'color' => '#f59e0b'],
                    ['key' => 'dr',       'label' => 'Disaster Recovery', 'legend_label' => 'Disaster Recovery', 'percent' => 30, 'color' => '#14b8a6'],
                    ['key' => 'security', 'label' => 'Security',          'legend_label' => 'Security',          'percent' => 25, 'color' => '#3b82f6'],
                    ['key' => 'backup',   'label' => 'Backup Solutions',  'legend_label' => 'Backup',            'percent' => 15, 'color' => '#ef4444'],
                ],
                'accordion'      => [
                    [
                        'title' => 'High-tech branded products',
                        'body'  => 'We are happy to assist all our customer needs since we maintain the sole agentship to many globally recognized branded IT products.',
                    ],
                    [
                        'title' => 'Multiple services',
                        'body'  => 'We offer diverse IT related solutions to our customers. We specialize in developing solutions based on your requirements, and how you run your business.',
                    ],
                    [
                        'title' => 'Total customer satisfaction',
                        'body'  => 'We specialize in providing affordable and effective IT products and Solutions for customers beyond their expectation to maintain total customer satisfaction.',
                    ],
                ],
            ],
            'values' => [
                'banner_quote' => '“Our Corporate Values Enable Us to Power the Island’s Largest Organizations for Over 14 Years”',
                'items'        => [
                    ['title' => 'Reliability',     'description' => 'We put our customers at the heart of our business and deliver what matters to them most.'],
                    ['title' => 'Flexibility',     'description' => 'We understand that every company has different requirements, hence we offer a flexible service.'],
                    ['title' => 'Commitment',      'description' => 'We work hard to understand your business needs and help you in every possible way to achieve your goals.'],
                    ['title' => 'Confidentiality', 'description' => 'We understand that confidentiality in detail is essential to maintain in the IT industry.'],
                    ['title' => 'Efficiency',      'description' => 'We offer an efficient service to deliver quick results for our customers’ needs while saving their time.'],
                    ['title' => 'Accountability',  'description' => 'We acknowledge ownership and accountability of our actions and stand behind every solution we deliver.'],
                ],
            ],
            'cta' => [
                'enabled'         => false,
                'title'           => 'Ready to Partner With Us?',
                'description'     => 'Whether you are looking for enterprise infrastructure or interested in becoming an authorized reseller, our team is ready to help.',
                'primary_label'   => 'Contact Us',
                'primary_href'    => '/contact',
                'secondary_label' => 'Become a Re-Seller',
                'secondary_href'  => '/reseller-register',
            ],
        ];
    }

    public static function getAll(): array {
        $defaults = static::defaults();
        $result = [];

        foreach (self::SECTION_KEYS as $section => $settingKey) {
            $raw = Setting::get($settingKey, null);
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    if ($section === 'milestones') {
                        $result[$section] = $decoded;
                    } elseif (in_array($section, ['hero', 'cta'], true)) {
                        $result[$section] = array_merge($defaults[$section], $decoded);
                    } else {
                        // Associative section with nested repeatable arrays: preserve saved lists even if emptied
                        $merged = array_merge($defaults[$section], $decoded);
                        $result[$section] = $merged;
                    }
                    continue;
                }
            }
            $result[$section] = $defaults[$section];
        }

        return $result;
    }

    public static function saveAll(array $data): void {
        foreach (self::SECTION_KEYS as $section => $settingKey) {
            if (array_key_exists($section, $data)) {
                Setting::set($settingKey, json_encode($data[$section], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            }
        }
    }
}
