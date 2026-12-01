<?php
declare(strict_types=1);

namespace App\Models;

class ServiceContent {
    private const SECTION_KEYS = [
        'hero'     => 'services_hero',
        'pillars'  => 'services_pillars',
        'domains'  => 'services_domains',
        'partner'  => 'services_partner',
        'workflow' => 'services_workflow',
        'kwsa'     => 'services_kwsa',
    ];

    public static function defaults(): array {
        return [
            'hero' => [
                'meta_title'       => 'Services & Support | Active Solutions',
                'meta_description' => 'End-to-end IT infrastructure services in Sri Lanka: consulting & solution design, turnkey installation & integration, 24/7 SLA support, and reseller enablement.',
                'badge'            => 'Value-Added Services & Support',
                'title'            => 'End-to-End IT Infrastructure Services',
                'subtitle'         => 'Operating since 2003, Active Solutions goes beyond hardware supply—delivering architecture consulting, certified deployment, local spares, and 24/7 enterprise support across Sri Lanka.',
                'primary_label'    => 'Request a Consultation',
                'primary_href'     => '/contact',
                'secondary_label'  => 'Partner With Us',
                'secondary_href'   => '/reseller-register',
            ],
            'pillars' => [
                'badge'    => 'Core Capabilities',
                'title'    => 'Complete Lifecycle Infrastructure Delivery',
                'subtitle' => 'From initial sizing and PoC validation to mission-critical maintenance and Advanced Warranty Replacements.',
                'items'    => [
                    [
                        'id'       => 'consulting',
                        'icon'     => 'bulb',
                        'tag'      => '01 / Architecture',
                        'title'    => 'Consulting & Solution Design',
                        'summary'  => 'Pre-sales technical advisory and capacity planning tailored for on-premise, cloud, and hybrid-cloud enterprise environments.',
                        'points'   => [
                            'Storage sizing & SAN/NAS workload assessment',
                            'Business continuity & Disaster Recovery (DR) architecture',
                            'Network security, routing & managed Wi-Fi planning',
                            'Bill of Materials (BoM) & multi-brand integration design',
                        ],
                        'ctaLabel' => 'Book a Consultation',
                        'ctaHref'  => '/contact?reason=consulting',
                    ],
                    [
                        'id'       => 'installation',
                        'icon'     => 'shield',
                        'tag'      => '02 / Deployment',
                        'title'    => 'Installation & Integration',
                        'summary'  => 'Seamless turnkey deployment and configuration so hardware and software embed cleanly into your corporate infrastructure.',
                        'points'   => [
                            'Pre-deployment QA testing in local lab environments',
                            'On-site & remote setup, data migration, and cutover',
                            'Multi-site file sync, VPN & firewall policy configuration',
                            'IP surveillance & SYNALYZE log monitoring integration',
                        ],
                        'ctaLabel' => 'Schedule Deployment',
                        'ctaHref'  => '/contact?reason=installation',
                    ],
                    [
                        'id'       => 'support',
                        'icon'     => 'headset',
                        'tag'      => '03 / Lifecycle Care',
                        'title'    => 'Support & Maintenance',
                        'summary'  => 'Localized technical support backed by trained engineers, local spares inventory, and flexible SLA coverage.',
                        'points'   => [
                            'Up to 24/7 support packages for mission-critical workloads',
                            'Advanced Warranty Replacement (AWR) on eligible tiers',
                            'Local spares stock & dedicated RMA warranty handling',
                            'Direct VIP support channel via vipsupport@activelk.com',
                        ],
                        'ctaLabel' => 'Request Support Plan',
                        'ctaHref'  => '/contact?reason=support',
                    ],
                ],
            ],
            'domains' => [
                'badge'    => 'Technology Domains',
                'title'    => 'Specialized Across Every Layer',
                'subtitle' => 'Backed by sole agencies and authorized partnerships with globally trusted enterprise brands.',
                'items'    => [
                    [
                        'badge'    => 'Synology',
                        'title'    => 'Data Storage & Hybrid Cloud',
                        'desc'     => 'High-availability SAN/NAS clusters, immutable snapshots, and hybrid-cloud sync engineered for zero-bottleneck team collaboration.',
                        'href'     => '/products?brand=synology',
                        'external' => false,
                        'linkText' => 'Explore Synology NAS',
                    ],
                    [
                        'badge'    => 'Acronis',
                        'title'    => 'Disaster Recovery & Cyber Protection',
                        'desc'     => 'Unified endpoint, server, and Microsoft 365 backup paired with AI-driven anti-ransomware defense and rapid DR failover.',
                        'href'     => '/products?brand=acronis',
                        'external' => false,
                        'linkText' => 'Explore Acronis',
                    ],
                    [
                        'badge'    => 'BDCOM',
                        'title'    => 'Enterprise Switching & Core Networks',
                        'desc'     => 'High-density managed and PoE enterprise switches engineered for reliable campus, CCTV, and data-center switching.',
                        'href'     => '/products?brand=bdcom',
                        'external' => false,
                        'linkText' => 'Explore BDCOM Switches',
                    ],
                    [
                        'badge'    => 'DrayTek',
                        'title'    => 'Secure Routing, VPN & Managed Wi-Fi',
                        'desc'     => 'Multi-WAN VPN routers, robust firewalls, and centralized AP/switch management for branches and growing teams.',
                        'href'     => '/products?brand=draytek',
                        'external' => false,
                        'linkText' => 'Explore DrayTek Routers',
                    ],
                    [
                        'badge'    => 'SYNALYZE',
                        'title'    => 'Surveillance & Audit Analytics',
                        'desc'     => 'Centralized IP camera management and real-time NAS file-event auditing with instant alerts and compliance-ready reporting.',
                        'href'     => 'https://www.synalyze.net/',
                        'external' => true,
                        'linkText' => 'Visit SYNALYZE',
                    ],
                ],
            ],
            'partner' => [
                'badge'       => 'Channel & Reseller Ecosystem',
                'title'       => 'Built to Empower Sri Lanka’s Reseller Network',
                'description' => 'We equip system integrators and channel partners with pre-sales engineering, hands-on training, test environments, and local warranty infrastructure to win enterprise deployments.',
                'cta_label'   => 'Register as a Re-Seller',
                'cta_href'    => '/reseller-register',
                'perks'       => [
                    ['title' => 'Technical Training',    'description' => 'Partner enablement sessions & product certification guidance.'],
                    ['title' => 'Local Test Labs',       'description' => 'Pre-sales PoC validation and rigorous QA testing before rollout.'],
                    ['title' => 'Local Spares & AWR',    'description' => 'Rapid hardware replacement and local spares to minimize downtime.'],
                    ['title' => 'Knowledge Base & VIP',  'description' => 'Dedicated engineering escalation and VIP partner support desk.'],
                ],
            ],
            'workflow' => [
                'badge' => 'How We Deliver',
                'title' => 'Our 4-Step Service Process',
                'items' => [
                    ['step' => '01', 'title' => 'Discovery & Sizing',  'desc' => 'We map your storage growth, user concurrency, security posture, and recovery objectives.'],
                    ['step' => '02', 'title' => 'Architecture & PoC',  'desc' => 'Our pre-sales engineers design the solution and validate compatibility in local test labs.'],
                    ['step' => '03', 'title' => 'Deployment & QA',     'desc' => 'Certified specialists handle installation, migration, hardening, and team handover.'],
                    ['step' => '04', 'title' => 'Lifecycle & VIP SLA', 'desc' => 'Ongoing maintenance, local spares, AWR swaps, and proactive VIP support keep you online.'],
                ],
            ],
            'kwsa' => [
                'watermark'   => 'WHY CHOOSE US',
                'badge'       => 'Why Choose Us',
                'title'       => 'We Are Experts in the IT Industry',
                'description' => 'Our diverse expertise in IT solutions has helped us and our clients leverage higher efficiencies in their IT infrastructure investments.',
                'cta_label'   => 'Re-Seller Register',
                'cta_href'    => '/reseller-register',
                'items'       => [
                    [
                        'key'   => 'knowledge',
                        'icon'  => 'bulb',
                        'title' => 'Knowledge',
                        'desc'  => 'We have unrivaled knowledge; our expert team of professionals is capable of providing solutions for all your network and infrastructure needs.',
                    ],
                    [
                        'key'   => 'warranty',
                        'icon'  => 'shield',
                        'title' => 'Warranty',
                        'desc'  => 'Being your trusted IT partner for more than a decade, we are committed to delivering one- to five-year warranty coverage across our products, backed by local spares.',
                    ],
                    [
                        'key'   => 'support',
                        'icon'  => 'headset',
                        'title' => 'Support',
                        'desc'  => 'Our in-house team of experts is dedicated to delivering indisputable support service beyond your expectations whenever your business requires it.',
                    ],
                    [
                        'key'   => 'availability',
                        'icon'  => 'sparkle',
                        'title' => 'Availability',
                        'desc'  => 'We never put you in trouble—maintaining ready local stock, spares availability, and dedicated technical resources to ensure continuous operational readiness.',
                    ],
                ],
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
                    $result[$section] = array_merge($defaults[$section], $decoded);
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
