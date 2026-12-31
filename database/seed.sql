-- ─────────────────────────────────────────────
--  ACTIVE SOLUTIONS  |  seed.sql  |  MySQL 8
-- ─────────────────────────────────────────────

-- Seed Solutions
INSERT INTO solutions (slug, badge, title, body, icon, side, tone, obj_x, video_t, scroll_vh, cta_label, cta_href, sort_order, is_active)
VALUES
  ('intro', 'Value Added Distributor', 'Active Solutions', 'Storage, networking and security solutions from the brands businesses trust.', 'shield', 'left', 'dark', 50, '[0, 0, 1.0, 3]', '[0, 100, 200]', 'Explore Solutions', '#contact', 0, 1),
  ('nas', 'Synology NAS', 'Storage that never slows you down', 'Synology NAS for backup, file sharing and secure team collaboration.', 'shield', 'left', 'light', 70, '[3, 5, 8.5, 8.8]', '[80, 200, 30]', 'View NAS Solutions', '/products?brand=synology', 1, 1),
  ('switch', 'BDCOM', 'Switching built for scale', 'Managed enterprise switches for reliable, high-density networks.', 'shield', 'right', 'light', 30, '[8.8, 9.8, 14.4, 14.7]', '[60, 200, 30]', 'View Switches', '/products?brand=bdcom', 2, 1),
  ('router', 'DrayTek', 'Secure connectivity, everywhere', 'VPN-ready routers and firewalls for branches and growing teams.', 'shield', 'right', 'light', 30, '[14.7, 16, 21, 22]', '[70, 200, 50]', 'View Routers', '/products?brand=draytek', 3, 1),
  ('acronis', 'Acronis', 'Complete backup & cyber protection', 'All-in-one cloud backup, disaster recovery, and AI-powered anti-ransomware for endpoints, servers, and NAS.', 'shield', 'right', 'light', 30, '[22, 23.2, 27.0, 27.6]', '[70, 200, 40]', 'View Acronis Solutions', '/products?brand=acronis', 4, 1),
  ('software', 'SYNALYZE', 'See every file event instantly', 'SYNALYZE turns NAS logs into real-time alerts and audit-ready reports.', 'bulb', 'left', 'light', 70, '[27.6, 28.8, 32.6, 33.2]', '[70, 200, 40]', 'View SYNALYZE Solutions', '/products?brand=synalyze', 5, 1),
  ('vaultnx', 'VaultNX', 'Local-first encrypted NAS vault', 'Per-file AES-256 authenticated encryption over SMB with zero cloud subscriptions required.', 'shield', 'left', 'light', 70, '[33.2, 34.5, 38.9, 38.9]', '[80, 200, 0]', 'View VaultNX Solutions', '/products?brand=vaultnx', 6, 1)
ON DUPLICATE KEY UPDATE badge=VALUES(badge), title=VALUES(title), body=VALUES(body), icon=VALUES(icon), side=VALUES(side), tone=VALUES(tone), obj_x=VALUES(obj_x), video_t=VALUES(video_t), scroll_vh=VALUES(scroll_vh), cta_label=VALUES(cta_label), cta_href=VALUES(cta_href), sort_order=VALUES(sort_order), is_active=VALUES(is_active);

-- Seed Site Settings
INSERT INTO site_settings (`key`, `value`)
VALUES
  ('site_title', 'Active Solutions | Value Added Distributor'),
  ('site_description', 'Storage, networking and security solutions from the brands businesses trust.'),
  ('contact_email', 'sales@activelk.com'),
  ('contact_phone', '011 2 818 691'),
  ('head_office_address', '32/2-2/1, Nandimithra Place, Colombo 06, Sri Lanka'),
  ('hero_badge', 'Value Added Distributor'),
  ('hero_tagline', 'Storage, networking and security solutions from the brands businesses trust.')
ON DUPLICATE KEY UPDATE `value`=VALUES(`value`);

-- Seed Default Admin User: admin / Admin@Active2026
-- password_hash for 'Admin@Active2026'
INSERT INTO admin_users (username, email, password_hash, full_name, role, is_active)
VALUES
  ('admin', 'admin@activelk.com', '$2y$10$LGOzQqfZGx2lf.wqTfZ7puHRO/YI7uR/8Ggu48JZVV4xz/vpdouIy', 'System Administrator', 'super_admin', 1)
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name);
