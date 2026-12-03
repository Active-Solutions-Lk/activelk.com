<?php
declare(strict_types=1);

namespace App\Models;

class Product extends Model {
    protected static string $table = 'products';

    /**
     * Get products with database query or fallback to rich static catalog
     */
    public static function getAllActive(): array {
        try {
            $db = static::getDb();
            $stmt = $db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
            $rows = $stmt->fetchAll();
            if (!empty($rows)) {
                return array_map(function ($row) {
                    if (isset($row['features']) && is_string($row['features'])) {
                        $row['features'] = json_decode($row['features'], true);
                    }
                    if (isset($row['specifications']) && is_string($row['specifications'])) {
                        $row['specifications'] = json_decode($row['specifications'], true);
                    }
                    if (isset($row['filter_tags']) && is_string($row['filter_tags'])) {
                        $row['filter_tags'] = json_decode($row['filter_tags'], true);
                    }
                    return $row;
                }, $rows);
            }
        } catch (\Throwable $e) {
            // fallback to default dataset
        }

        return static::getDefaultProducts();
    }

    public static function findById(int $id): ?array {
        try {
            $db = static::getDb();
            $stmt = $db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();
            if ($row) {
                if (isset($row['features']) && is_string($row['features'])) {
                    $row['features'] = json_decode($row['features'], true);
                }
                if (isset($row['specifications']) && is_string($row['specifications'])) {
                    $row['specifications'] = json_decode($row['specifications'], true);
                }
                if (isset($row['filter_tags']) && is_string($row['filter_tags'])) {
                    $row['filter_tags'] = json_decode($row['filter_tags'], true);
                }
                return $row;
            }
        } catch (\Throwable $e) {}

        $all = static::getDefaultProducts();
        foreach ($all as $item) {
            if ((int)($item['id'] ?? 0) === $id) {
                return $item;
            }
        }
        return null;
    }

    public static function findBySlug(string $slug): ?array {
        $all = static::getAllActive();
        foreach ($all as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function getRelated(string $brandSlug, string $excludeSlug, int $limit = 4): array {
        $all = static::getAllActive();
        $related = [];
        foreach ($all as $item) {
            if (($item['brand_slug'] ?? '') === $brandSlug && ($item['slug'] ?? '') !== $excludeSlug) {
                $related[] = $item;
                if (count($related) >= $limit) break;
            }
        }
        return $related;
    }

    public static function getDefaultProducts(): array {
        return [
            // BDCOM
            [
                'id' => 1,
                'brand_slug' => 'bdcom',
                'brand_name' => 'BDCOM',
                'model_name' => 'S1500-16P2G2S',
                'slug' => 'bdcom-s1500-16p2g2s',
                'category' => 'PoE Switch',
                'subtitle' => 'Highlight Features',
                'image' => 'assets/img/brands/bdcom.png',
                'features' => [
                    'Support CCTV connections',
                    'Lightning Protection upto 6KW',
                    '16 10/100M PoE ports + 2 Gigabit combo ports',
                    'High efficiency enterprise unmanaged switch'
                ],
                'filter_tags' => ['bdcom', '10/100', '1G', 'PoE', 'Switch', 'Un-Manageable']
            ],
            // SYNOLOGY RACKMOUNT
            [
                'id' => 2,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS422+',
                'slug' => 'synology-rs422-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '4 Bay 1U',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    '601/516 MB/s sequential read/write throughput',
                    'Compact depth of just 327.5 mm with handles',
                    'Built-in dual 1GbE ports with easy 10GbE network upgrade option',
                    'ECC memory prevents data corruption'
                ],
                'filter_tags' => ['synology', '4 Bay', 'Rack Mount', '1G', '10G']
            ],
            [
                'id' => 3,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS822RP+',
                'slug' => 'synology-rs822rp-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '4 Bay 1U RPSU',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    '2103/1074 MB/s sequential read/write throughput',
                    'Scale up to 8 drives with Synology Expansion Unit RX418',
                    'Built-in 4 x 1GbE ports with 10/25 GbE expansion option',
                    'Redundant power supply + Up to 32 GB DDR4 ECC'
                ],
                'filter_tags' => ['synology', '4 Bay', '8 Bay', 'Rack Mount', '1G', '10G', '25G']
            ],
            [
                'id' => 4,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS3621RPxs',
                'slug' => 'synology-rs3621rpxs',
                'category' => 'Rackmount NAS',
                'subtitle' => '12 Bay 2U High Capacity',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Intel® Xeon® D-1531 6-core 2.2 GHz processor',
                    '4,718 MB/s seq. read, 189,098 4K random read IOPS',
                    'Dual PCIe slots for 10GbE or NVMe cache',
                    'Up to 36 drive bays with dual RX1217RP expansion'
                ],
                'filter_tags' => ['synology', '12 Bay', '24 Bay', 'Rack Mount', '10G']
            ],
            [
                'id' => 5,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS3621xs+',
                'slug' => 'synology-rs3621xs-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '12 Bay 2U Enterprise Flagship',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Intel® Xeon® D-1541 8-core 2.1 GHz processor',
                    'Built-in dual-port 10GbE SFP+/RJ-45 interfaces',
                    '8 GB ECC DDR4 Up to 64 GB memory capacity',
                    'Scales up to 36 drive bays with RX1217/RX1217RP'
                ],
                'filter_tags' => ['synology', '12 Bay', 'Rack Mount', '10G']
            ],
            [
                'id' => 6,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS3618xs',
                'slug' => 'synology-rs3618xs',
                'category' => 'Rackmount NAS',
                'subtitle' => '12 Bay 2U Storage',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Quad-core up to 2.7GHz processor',
                    '8GB DDR4 ECC UDIMM, expandable up to 64GB',
                    '4 x 1GbE ports with optional 10GbE NIC support',
                    'Scalable up to 36 drives with RX1217/RX1217RP'
                ],
                'filter_tags' => ['synology', '12 Bay', 'Rack Mount', '1G', '10G']
            ],
            [
                'id' => 7,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS2825RP+',
                'slug' => 'synology-rs2825rp-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '16 Bay 3U Storage Server',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Over 3,519/1,790 MB/s seq. read/write, built-in 10GbE',
                    'Up to 560 TB raw storage after expansion',
                    'Add 12 extra drive bays, 10/25GbE ports, and SSD cache',
                    'Back up endpoints, manage up to 90 IP cameras'
                ],
                'filter_tags' => ['synology', '16 Bay', 'Rack Mount', '10G', '25G']
            ],
            [
                'id' => 8,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS2423RP+',
                'slug' => 'synology-rs2423rp-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '12 Bay 2U Redundant Power',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Over 3,500/1,700 MB/s seq. read/write with built-in 10GbE',
                    'Up to 240 TB raw storage before expansion',
                    'Add 12 extra drive bays, 1/10/25GbE ports, SSD cache',
                    'Back up 300 endpoints, manage 75 IP cameras'
                ],
                'filter_tags' => ['synology', '12 Bay', 'Rack Mount', '1G', '10G', '25G']
            ],
            [
                'id' => 9,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS1619xs+',
                'slug' => 'synology-rs1619xs-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '4 Bay 1U High Performance',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Quad-core up to 2.7GHz with 8GB DDR4 (up to 64GB)',
                    '1,523 MB/s seq. reading, 162,097 iSCSI random read IOPS',
                    'Dual built-in M.2 2280 NVMe SSD slots for caching',
                    'Scalable up to 16 drives with RX1217/RX1217RP'
                ],
                'filter_tags' => ['synology', '4 Bay', '16 Bay', 'Rack Mount', '1G', '10G']
            ],
            [
                'id' => 10,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'RS1221RP+',
                'slug' => 'synology-rs1221rp-plus',
                'category' => 'Rackmount NAS',
                'subtitle' => '8 Bay 2U Compact Depth',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'AMD Ryzen™ V1500B quad-core 2.2 GHz processor',
                    '2,300 MB/s seq. read 100K 4K random read IOPS',
                    '4 GB ECC DDR4 Up to 32 GB memory',
                    'Ultra-compact 30cm depth (38cm for RP model)'
                ],
                'filter_tags' => ['synology', '8 Bay', 'Rack Mount', '1G', '10G']
            ],
            // SYNOLOGY DESKTOP (DISKSTATION)
            [
                'id' => 11,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS925+',
                'slug' => 'synology-ds925-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '4 Bay Tower',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Up to 180 TB of raw storage with expansion unit',
                    'Two built-in 2.5GbE ports, over 522/565 MB/s throughput',
                    'M.2 NVMe SSD cache slots for accelerated workloads',
                    'Back up multiple endpoints, manage 40 IP cameras'
                ],
                'filter_tags' => ['synology', '4 Bay', 'Desktop', '2.5G']
            ],
            [
                'id' => 12,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS1825+',
                'slug' => 'synology-ds1825-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '8 Bay Tower',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Up to 360 TB of raw storage with expansion units',
                    'Two built-in 2.5GbE ports with 10/25 GbE upgrade option',
                    'High capacity 8-bay chassis engineered for creative pros & teams',
                    'Back up multiple endpoints, manage 40 IP cameras'
                ],
                'filter_tags' => ['synology', '8 Bay', 'Desktop', '2.5G', '10G', '25G']
            ],
            [
                'id' => 13,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS1525+',
                'slug' => 'synology-ds1525-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '5 Bay Tower',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Up to 300 TB of raw storage with expansion units',
                    'Two built-in 2.5GbE ports with 10GbE network upgrade slot',
                    'Blazing fast sequential read and write speeds',
                    'Safe local file sync and cross-office collaboration'
                ],
                'filter_tags' => ['synology', '5 Bay', 'Desktop', '2.5G', '10G']
            ],
            [
                'id' => 14,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS425+',
                'slug' => 'synology-ds425-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '4 Bay Tower',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Up to 80 TB of raw storage across 4 drive bays',
                    'Built-in 2.5GbE port with over 278/281 MB/s seq. read/write',
                    'Centralized backup for computers, VMs, and SaaS data',
                    'Manage up to 40 IP cameras on Surveillance Station'
                ],
                'filter_tags' => ['synology', '4 Bay', 'Desktop', '2.5G']
            ],
            [
                'id' => 15,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS225+',
                'slug' => 'synology-ds225-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '2 Bay Tower',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Up to 40 TB of raw storage in a sleek 2-bay footprint',
                    'Built-in 2.5GbE port with 282/217 MB/s read/write performance',
                    'Automated multi-device endpoint backup & private cloud sync',
                    'Surveillance recording for up to 25 IP cameras'
                ],
                'filter_tags' => ['synology', '2 Bay', 'Desktop', '2.5G']
            ],
            [
                'id' => 16,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS223j',
                'slug' => 'synology-ds223j',
                'category' => 'Desktop NAS',
                'subtitle' => '2 Bay Compact Cloud',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Anywhere, anytime secure private cloud access',
                    'Safely access, backup and share files from any device',
                    'Hardware and software engineered for effortless data protection',
                    'Energy efficient and whisper quiet for office or home'
                ],
                'filter_tags' => ['synology', '2 Bay', 'Desktop', '1G']
            ],
            [
                'id' => 17,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS1823xs+',
                'slug' => 'synology-ds1823xs-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '8 Bay Desktop Powerhouse',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Over 3,100/2,600 MB/s seq. read/write, built-in 10GbE',
                    'Expandable up to 18 drives (10 extra drive bays)',
                    'PCIe upgrade slot for 25GbE or Fibre Channel',
                    'Manage up to 75 IP cameras and hundreds of endpoints'
                ],
                'filter_tags' => ['synology', '8 Bay', 'Desktop', '10G', '25G']
            ],
            [
                'id' => 18,
                'brand_slug' => 'synology',
                'brand_name' => 'Synology',
                'model_name' => 'DS3622xs+',
                'slug' => 'synology-ds3622xs-plus',
                'category' => 'Desktop NAS',
                'subtitle' => '12 Bay Heavy-Duty Desktop',
                'image' => 'assets/img/brands/synology.png',
                'features' => [
                    'Six-core Intel® Xeon® processor, 16 GB ECC RAM (up to 48 GB)',
                    '4,719 MB/s seq. read, 260,691 4K random read IOPS',
                    'Expandable to 36 drives with dual DX1222 expansion units',
                    'Dual 10GbE ports with failover and Link Aggregation'
                ],
                'filter_tags' => ['synology', '12 Bay', 'Desktop', '10G']
            ],
            // DRAYTEK & ACRONIS
            [
                'id' => 19,
                'brand_slug' => 'draytek',
                'brand_name' => 'DrayTek',
                'model_name' => 'Vigor2962 Series',
                'slug' => 'draytek-vigor2962',
                'category' => 'Security & Routing',
                'subtitle' => '2.5G Multi-WAN Security Router',
                'image' => 'assets/img/brands/draytek.png',
                'features' => [
                    '2.5GbE & SFP WAN/LAN configurable ports',
                    '200 VPN tunnels (including 50 SSL VPN)',
                    'Robust firewall with Content Filtering & Web Protection',
                    'Centralized switch and AP management built-in'
                ],
                'filter_tags' => ['draytek', '1G', '2.5G', 'Router / File wall', 'Manageable']
            ],
            [
                'id' => 20,
                'brand_slug' => 'acronis',
                'brand_name' => 'Acronis',
                'model_name' => 'Acronis Cyber Protect',
                'slug' => 'acronis-cyber-protect',
                'category' => 'Backup & Endpoint Cyber Security',
                'subtitle' => 'All-in-One Cloud Cyber Protection',
                'image' => 'assets/img/brands/acronis.png',
                'features' => [
                    'Integrated backup, disaster recovery, and next-gen anti-malware',
                    'AI-based ransomware protection and exploit prevention',
                    'Zero-day vulnerability remediation & patch management',
                    'Protects endpoints, servers, Microsoft 365, and NAS datasets'
                ],
                'filter_tags' => ['acronis', 'Manageable']
            ],
            // SYNALYZE & VAULTNX
            [
                'id' => 21,
                'brand_slug' => 'synalyze',
                'brand_name' => 'SYNALYZE',
                'model_name' => 'SYNALYZE NAS Log Analytics',
                'slug' => 'synalyze-nas-log-analytics',
                'category' => 'NAS Log Analytics & Security Auditing',
                'subtitle' => 'Real-Time NAS File Event Auditing',
                'description' => 'SYNALYZE is a cloud-based NAS log analysis and security auditing platform that monitors storage trends, tracks user file activity, and detects potential security threats on Synology and QNAP devices.',
                'image' => 'assets/img/brands/synology.png',
                'datasheet_url' => 'https://www.synalyze.net/',
                'features' => [
                    'Real-time SMB/CIFS file access, modification, and deletion auditing',
                    'Automated alerts for bulk file downloads and suspicious activity',
                    'Storage capacity trends and user activity compliance reports',
                    'Purpose-built for Synology and QNAP NAS environments'
                ],
                'specifications' => [
                    ['label' => 'Deployment', 'value' => 'Cloud-Based Log Analytics & Auditing'],
                    ['label' => 'Supported Platforms', 'value' => 'Synology & QNAP NAS'],
                    ['label' => 'Key Capabilities', 'value' => 'User Activity Tracking, Bulk Download Alerts, Compliance Reports'],
                    ['label' => 'Official Website', 'value' => 'https://www.synalyze.net/'],
                ],
                'filter_tags' => ['synalyze', 'Manageable']
            ],
            [
                'id' => 22,
                'brand_slug' => 'vaultnx',
                'brand_name' => 'VaultNX',
                'model_name' => 'VaultNX Encrypted NAS Vault',
                'slug' => 'vaultnx-encrypted-nas-vault',
                'category' => 'Encrypted NAS File Vault',
                'subtitle' => 'Local-First AES-256 NAS Encryption',
                'description' => 'VaultNX is a local-first encrypted NAS file vault solution using per-file AES-256 authenticated encryption over SMB without requiring cloud subscriptions.',
                'image' => 'assets/img/logo.png',
                'datasheet_url' => 'https://www.vaultnx.com/',
                'features' => [
                    'Per-file AES-256 authenticated encryption with unique nonces',
                    'Local-first architecture with zero cloud subscriptions required',
                    'Direct SMB-based NAS connectivity — plaintext never touches the wire',
                    'Drag-and-drop vault browsing with self-contained Windows installer'
                ],
                'specifications' => [
                    ['label' => 'Encryption Standard', 'value' => 'Per-File AES-256 Authenticated Encryption'],
                    ['label' => 'Architecture', 'value' => 'Local-First (No Cloud Subscription Required)'],
                    ['label' => 'Storage Protocol', 'value' => 'SMB-Based NAS Connectivity'],
                    ['label' => 'Official Website', 'value' => 'https://www.vaultnx.com/'],
                ],
                'filter_tags' => ['vaultnx', 'Manageable']
            ]
        ];
    }
}
