<?php
/**
 * All content + timing lives here.
 * t   = video seconds [sectionStart, holdStart, holdEnd, sectionEnd]
 * vh  = scroll length in vh [arrive, hold, transition]  (long hold = video barely moves while people read)
 * side = which side the TEXT goes on (opposite of the product); tone = text colour (light|dark backdrop)
 * objX = object-position X % so the product stays visible on narrow screens
 */
return [
    'site' => [
        'title'       => 'Active Solutions | Value Added Distributor',
        'description' => 'Storage, networking and security solutions from the brands businesses trust.',
        'tail_vh'     => 40,   // empty scroll after the last hold
    ],
    'video' => [
        'desktop' => 'assets/video/Final vid.mp4',
        'mobile'  => 'assets/video/Final vid.mp4',
        'poster'  => 'assets/video/poster.jpg',
    ],
    'hero' => [
        'badge'     => 'Value Added Distributor',
        'title'     => ['Active', 'Solutions'],
        'subtitle'  => ['Your ', 'Trusted', ' Technology Partner'],   // middle word is bold
        'tagline'   => 'Storage, networking and security solutions from the brands businesses trust.',
        'features'  => [['shield', 'Reliable', 'Solutions'], ['headset', 'Dedicated', 'Support'], ['bulb', 'Innovative', 'Technology']],
        'primary'   => ['Explore Solutions', 1],   // [label, section index to scroll to]
        'secondary' => 'Watch Overview',           // auto-scrolls through the whole experience
        'contact'   => 'Re-Seller Register',
    ],
    // goto = section index in the scroll experience; href is used otherwise.
    // About / Services / Projects point to #contact for now: change them to your real pages.
    'nav' => [
        ['label' => 'Home', 'href' => '/', 'goto' => 0, 'icon' => 'home'],
        ['label' => 'About', 'href' => '/about', 'children' => [
            ['label' => 'About Us', 'href' => '/about'],
            ['label' => 'Careers', 'href' => '/careers'],
        ]],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'Products', 'href' => '/products', 'children' => [
            ['label' => 'Storage (Synology NAS)', 'href' => '/products?brand=synology'],
            ['label' => 'Switching (BDCOM)', 'href' => '/products?brand=bdcom'],
            ['label' => 'Routing (DrayTek)', 'href' => '/products?brand=draytek'],
            ['label' => 'Backup & Security (Acronis)', 'href' => '/products?brand=acronis'],
            ['label' => 'NAS Log Analytics (SYNALYZE)', 'href' => '/products?brand=synalyze'],
            ['label' => 'Encrypted NAS Vault (VaultNX)', 'href' => '/products?brand=vaultnx']]],
        ['label' => 'Contact', 'href' => '/contact'],
    ],
    'sections' => [
        ['id' => 'intro', 'label' => 'Welcome', 'side' => 'left', 'tone' => 'dark', 'objX' => 50,
         't' => [0, 0, 1.0, 3], 'vh' => [0, 100, 200],
         'badge' => 'Value added distributor', 'title' => 'Active Solutions',
         'body' => 'Storage, networking and security solutions from the brands businesses trust.',
         'cta' => ['Explore solutions', '#contact']],
        ['id' => 'nas', 'label' => 'Storage', 'side' => 'left', 'tone' => 'light', 'objX' => 70,
         't' => [3, 5, 8.5, 8.8], 'vh' => [80, 200, 30],
         'badge' => 'Synology NAS', 'title' => 'Storage that never slows you down',
         'body' => 'Synology NAS for backup, file sharing and secure team collaboration.',
         'cta' => ['View NAS solutions', '/products?brand=synology']],
        ['id' => 'switch', 'label' => 'Switching', 'side' => 'right', 'tone' => 'light', 'objX' => 30,
         't' => [8.8, 9.8, 14.4, 14.7], 'vh' => [60, 200, 30],
         'badge' => 'BDCOM', 'title' => 'Switching built for scale',
         'body' => 'Managed enterprise switches for reliable, high-density networks.',
         'cta' => ['View switches', '/products?brand=bdcom']],
        ['id' => 'router', 'label' => 'Routing', 'side' => 'right', 'tone' => 'light', 'objX' => 30,
         't' => [14.7, 16, 21, 22], 'vh' => [70, 200, 50],
         'badge' => 'DrayTek', 'title' => 'Secure connectivity, everywhere',
         'body' => 'VPN-ready routers and firewalls for branches and growing teams.',
         'cta' => ['View routers', '/products?brand=draytek']],
        ['id' => 'acronis', 'label' => 'Cyber Protection', 'side' => 'right', 'tone' => 'light', 'objX' => 30,
         't' => [22, 23.2, 27.0, 27.6], 'vh' => [70, 200, 40],
         'badge' => 'Acronis', 'title' => 'Complete backup & cyber protection',
         'body' => 'All-in-one cloud backup, disaster recovery, and AI-powered anti-ransomware for endpoints, servers, and NAS.',
         'cta' => ['View Acronis solutions', '/products?brand=acronis']],
        ['id' => 'software', 'label' => 'SYNALYZE', 'side' => 'left', 'tone' => 'light', 'objX' => 70,
         't' => [27.6, 28.8, 32.6, 33.2], 'vh' => [70, 200, 40],
         'badge' => 'SYNALYZE', 'title' => 'See every file event instantly',
         'body' => 'SYNALYZE turns NAS logs into real-time alerts and audit-ready reports.',
         'cta' => ['View SYNALYZE solutions', '/products?brand=synalyze']],
        ['id' => 'vaultnx', 'label' => 'VaultNX', 'side' => 'left', 'tone' => 'light', 'objX' => 70,
         't' => [33.2, 34.5, 38.9, 38.9], 'vh' => [80, 200, 0],
         'badge' => 'VaultNX', 'title' => 'Local-first encrypted NAS vault',
         'body' => 'Per-file AES-256 authenticated encryption over SMB with zero cloud subscriptions required.',
         'cta' => ['View VaultNX solutions', '/products?brand=vaultnx']],
    ],
];
