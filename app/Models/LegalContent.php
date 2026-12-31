<?php
declare(strict_types=1);

namespace App\Models;

class LegalContent {
    public const PAGE_PRIVACY = 'privacy_policy';
    public const PAGE_TERMS   = 'terms_of_use';

    private const PAGE_KEYS = [
        self::PAGE_PRIVACY => 'legal_privacy_policy',
        self::PAGE_TERMS   => 'legal_terms_of_use',
    ];

    public static function defaults(): array {
        return [
            self::PAGE_PRIVACY => [
                'meta_title'       => 'Privacy Policy | Active Solutions',
                'meta_description' => 'Read the Privacy Policy of Active Solutions to understand how we collect, use, store, and protect your personal and business information.',
                'badge'            => 'Legal & Compliance',
                'title'            => 'Privacy Policy',
                'subtitle'         => 'How Active Solutions collects, uses, safeguards, and manages your personal and business information across our website and services.',
                'last_updated'     => 'December 2026',
                'contact_heading'  => 'Questions About This Privacy Policy?',
                'contact_note'     => 'If you have questions regarding our privacy practices, data access requests, or how your information is handled, please contact our team.',
                'contact_email'    => 'sales@activelk.com',
                'sections'         => [
                    [
                        'title' => '1. Information We Collect',
                        'body'  => "When you visit our website, submit a product or project inquiry, apply for a career opportunity, or register as an authorized reseller, we may collect personal and business information you voluntarily provide.\n\nThis may include your full name, company name, business email address, phone number, billing or delivery address, and details about your technical or infrastructure requirements.",
                    ],
                    [
                        'title' => '2. How We Use Your Information',
                        'body'  => "We use the information we collect to:\n- Respond to sales, technical, and partnership inquiries promptly.\n- Process and evaluate authorized reseller registrations.\n- Provide pre-sales consultation, product quotations, and after-sales support.\n- Improve our website performance, catalog relevance, and customer experience.\n- Comply with applicable legal and regulatory obligations in Sri Lanka.",
                    ],
                    [
                        'title' => '3. Information Sharing & Disclosure',
                        'body'  => "Active Solutions does not sell, rent, or trade your personal information to third parties.\n\nWe may share relevant business details with trusted technology vendor partners (such as Synology, BDCOM, DrayTek, Acronis, or GajShield) strictly when necessary to fulfill warranty registrations, technical escalations, or project licensing requests, or when required by law.",
                    ],
                    [
                        'title' => '4. Data Security & Retention',
                        'body'  => "We implement appropriate technical and organizational safeguards to protect submitted data against unauthorized access, alteration, or disclosure.\n\nWe retain inquiry and partner records only for as long as necessary to fulfill the purposes outlined in this policy or as required by applicable commercial and tax regulations.",
                    ],
                    [
                        'title' => '5. Cookies & Analytics',
                        'body'  => "Our website may use essential session cookies and standard server logs to ensure reliable navigation, form security, and site performance. You can control or disable cookies through your browser settings at any time.",
                    ],
                    [
                        'title' => '6. Your Rights & Updates',
                        'body'  => "You may request access to, correction of, or deletion of your personal contact details held by us by writing to our team. We may update this Privacy Policy periodically, and any changes will be reflected on this page with an updated revision date.",
                    ],
                ],
            ],
            self::PAGE_TERMS => [
                'meta_title'       => 'Terms of Use | Active Solutions',
                'meta_description' => 'Review the Terms of Use governing access to and use of the Active Solutions website, product catalog, and inquiry services.',
                'badge'            => 'Legal & Compliance',
                'title'            => 'Terms of Use',
                'subtitle'         => 'The terms and conditions governing your access to and use of the Active Solutions website, product information, and partner portals.',
                'last_updated'     => 'December 2026',
                'contact_heading'  => 'Questions About These Terms?',
                'contact_note'     => 'For clarifications regarding commercial terms, authorized distribution, or website usage, please reach out to our team.',
                'contact_email'    => 'sales@activelk.com',
                'sections'         => [
                    [
                        'title' => '1. Acceptance of Terms',
                        'body'  => "By accessing or using the Active Solutions website (activelk.com), you agree to be bound by these Terms of Use and all applicable laws and regulations. If you do not agree with any part of these terms, please discontinue use of this website.",
                    ],
                    [
                        'title' => '2. Use of Website & Content',
                        'body'  => "The product specifications, datasheets, solution briefs, and materials published on this website are provided for general informational and commercial evaluation purposes.\n\nYou agree not to misuse this website, attempt unauthorized access to administrative systems, or submit false or misleading information through our contact or reseller registration forms.",
                    ],
                    [
                        'title' => '3. Product Availability & Quotations',
                        'body'  => "Product listings, configurations, and technical descriptions are subject to change without prior notice based on manufacturer updates.\n\nAll commercial sales, pricing, lead times, and warranty terms are governed by formal quotations and sales agreements issued by Active Solutions.",
                    ],
                    [
                        'title' => '4. Intellectual Property',
                        'body'  => "All website design elements, text, graphics, and original content are the property of Active Solutions or its respective licensors. Third-party brand names, logos, and trademarks (including Synology, BDCOM, DrayTek, Acronis, and GajShield) belong to their respective owners and are used strictly for authorized distribution identification.",
                    ],
                    [
                        'title' => '5. Limitation of Liability',
                        'body'  => "While we strive to keep all information on this website accurate and up to date, Active Solutions makes no warranties regarding uninterrupted availability or completeness of online content. To the fullest extent permitted by law, Active Solutions shall not be liable for any indirect or consequential damages arising from the use of this website.",
                    ],
                    [
                        'title' => '6. Governing Law & Changes',
                        'body'  => "These Terms of Use are governed by and construed in accordance with the laws of Sri Lanka. We reserve the right to revise these terms at any time by updating this page.",
                    ],
                ],
            ],
        ];
    }

    public static function getAll(): array {
        return [
            self::PAGE_PRIVACY => self::getPage(self::PAGE_PRIVACY),
            self::PAGE_TERMS   => self::getPage(self::PAGE_TERMS),
        ];
    }

    public static function getPage(string $pageKey): array {
        $defaults = self::defaults();
        if (!isset($defaults[$pageKey], self::PAGE_KEYS[$pageKey])) {
            return [];
        }

        $pageDefault = $defaults[$pageKey];
        $raw = Setting::get(self::PAGE_KEYS[$pageKey], null);
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $merged = array_merge($pageDefault, $decoded);
                if (isset($decoded['sections']) && is_array($decoded['sections'])) {
                    $merged['sections'] = array_values($decoded['sections']);
                }
                return $merged;
            }
        }

        return $pageDefault;
    }

    public static function savePage(string $pageKey, array $data): void {
        if (!isset(self::PAGE_KEYS[$pageKey])) {
            return;
        }
        Setting::set(
            self::PAGE_KEYS[$pageKey],
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }

    public static function resetPage(string $pageKey): void {
        $defaults = self::defaults();
        if (!isset($defaults[$pageKey])) {
            return;
        }
        self::savePage($pageKey, $defaults[$pageKey]);
    }
}
