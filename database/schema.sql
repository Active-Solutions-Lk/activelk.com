-- ─────────────────────────────────────────────
--  ACTIVE SOLUTIONS  |  schema.sql  |  MySQL 8
-- ─────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS solutions (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug        VARCHAR(120) NOT NULL UNIQUE,
  badge       VARCHAR(80),
  title       VARCHAR(200) NOT NULL,
  body        TEXT,
  icon        VARCHAR(40),
  side        ENUM('left','right') DEFAULT 'left',
  tone        ENUM('light','dark')  DEFAULT 'light',
  obj_x       TINYINT UNSIGNED DEFAULT 50,
  video_t     JSON,
  scroll_vh   JSON,
  cta_label   VARCHAR(80),
  cta_href    VARCHAR(255),
  sort_order  SMALLINT DEFAULT 0,
  is_active   TINYINT(1) DEFAULT 1,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_leads (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  company     VARCHAR(120),
  phone       VARCHAR(30),
  interest    VARCHAR(80),
  reason      VARCHAR(40),
  message     TEXT,
  source_page VARCHAR(255),
  ip_address  VARCHAR(45),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_settings (
  `key`       VARCHAR(80) NOT NULL PRIMARY KEY,
  `value`     TEXT,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reseller_leads (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_name  VARCHAR(150) NOT NULL,
  contact_name  VARCHAR(120) NOT NULL,
  email         VARCHAR(255) NOT NULL,
  phone         VARCHAR(30)  NOT NULL,
  website       VARCHAR(255),
  message       TEXT,
  status        ENUM('new','reviewing','approved','rejected') DEFAULT 'new',
  ip_address    VARCHAR(45),
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS brands (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  slug        VARCHAR(100) NOT NULL UNIQUE,
  logo        VARCHAR(255) NULL,
  sort_order  INT DEFAULT 0,
  is_active   TINYINT(1) DEFAULT 1,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  brand_slug  VARCHAR(100) NOT NULL,
  model_name  VARCHAR(150) NOT NULL,
  slug        VARCHAR(150) NOT NULL UNIQUE,
  category    VARCHAR(100) NULL,
  subtitle    VARCHAR(255) NULL,
  description TEXT NULL,
  image       VARCHAR(255) NULL,
  features    JSON NULL,
  specifications JSON NULL,
  datasheet_url VARCHAR(255) NULL,
  website_url   VARCHAR(255) NULL,
  website_label VARCHAR(80) NULL,
  filter_tags JSON NULL,
  is_featured TINYINT(1) DEFAULT 0,
  is_active   TINYINT(1) DEFAULT 1,
  sort_order  INT DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(60) NOT NULL UNIQUE,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(100) NOT NULL,
  role          ENUM('super_admin', 'editor') DEFAULT 'super_admin',
  is_active     TINYINT(1) DEFAULT 1,
  last_login    DATETIME NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS career_posts (
  id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title                VARCHAR(180) NOT NULL,
  slug                 VARCHAR(180) NOT NULL UNIQUE,
  department           VARCHAR(100) NOT NULL,
  employment_type      ENUM('full_time','part_time','contract','internship') DEFAULT 'full_time',
  work_mode            ENUM('onsite','hybrid','remote') DEFAULT 'onsite',
  location             VARCHAR(120) DEFAULT 'Colombo, Sri Lanka',
  experience_level     VARCHAR(80) NULL,
  salary_range         VARCHAR(100) NULL,
  image                VARCHAR(255) NULL,
  summary              VARCHAR(300) NULL,
  description          TEXT NULL,
  responsibilities     JSON NULL,
  requirements         JSON NULL,
  benefits             JSON NULL,
  apply_email          VARCHAR(255) NULL,
  application_deadline DATE NULL,
  is_featured          TINYINT(1) DEFAULT 0,
  is_active            TINYINT(1) DEFAULT 1,
  sort_order           INT DEFAULT 0,
  published_at         DATETIME NULL,
  created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
