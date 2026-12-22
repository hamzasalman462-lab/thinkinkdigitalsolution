SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+05:00";

-- ============================================
-- ADMIN USERS
-- ============================================
CREATE TABLE `admins` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` ENUM('super_admin','admin','editor') NOT NULL DEFAULT 'admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username_unique` (`username`),
  UNIQUE KEY `email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- WEBSITE SETTINGS
-- ============================================
CREATE TABLE `settings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key_unique` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- SERVICES
-- ============================================
CREATE TABLE `services` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `short_description` VARCHAR(300) DEFAULT NULL,
  `long_description` TEXT DEFAULT NULL,
  `icon` VARCHAR(80) DEFAULT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `starting_price_pkr` DECIMAL(12,2) DEFAULT NULL,
  `meta_title` VARCHAR(200) DEFAULT NULL,
  `meta_description` VARCHAR(300) DEFAULT NULL,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- PORTFOLIO CATEGORIES
-- ============================================
CREATE TABLE `portfolio_categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- PORTFOLIO PROJECTS
-- ============================================
CREATE TABLE `portfolio_projects` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) DEFAULT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `client_name` VARCHAR(150) DEFAULT NULL,
  `short_description` VARCHAR(500) DEFAULT NULL,
  `full_description` LONGTEXT DEFAULT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `project_url` VARCHAR(255) DEFAULT NULL,
  `project_date` DATE DEFAULT NULL,
  `services_used` VARCHAR(255) DEFAULT NULL,
  `meta_title` VARCHAR(200) DEFAULT NULL,
  `meta_description` VARCHAR(300) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_unique` (`slug`),
  KEY `idx_category` (`category_id`),
  CONSTRAINT `fk_portfolio_category`
    FOREIGN KEY (`category_id`) REFERENCES `portfolio_categories`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- PORTFOLIO IMAGES
-- ============================================
CREATE TABLE `portfolio_images` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `project_id` INT(11) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(200) DEFAULT NULL,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project` (`project_id`),
  CONSTRAINT `fk_portfolio_image_project`
    FOREIGN KEY (`project_id`) REFERENCES `portfolio_projects`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- BLOG CATEGORIES
-- ============================================
CREATE TABLE `blog_categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` VARCHAR(300) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- BLOG POSTS
-- ============================================
CREATE TABLE `blog_posts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) DEFAULT NULL,
  `admin_id` INT(11) DEFAULT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `title` VARCHAR(250) NOT NULL,
  `excerpt` VARCHAR(500) DEFAULT NULL,
  `content` LONGTEXT DEFAULT NULL,
  `featured_image` VARCHAR(255) DEFAULT NULL,
  `meta_title` VARCHAR(200) DEFAULT NULL,
  `meta_description` VARCHAR(300) DEFAULT NULL,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` DATETIME DEFAULT NULL,
  `views` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug_unique` (`slug`),
  KEY `idx_status_published` (`status`, `published_at`),
  KEY `idx_category` (`category_id`),
  CONSTRAINT `fk_blog_category`
    FOREIGN KEY (`category_id`) REFERENCES `blog_categories`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_blog_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- PRICING PACKAGES
-- ============================================
CREATE TABLE `pricing_packages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `service_id` INT(11) DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` VARCHAR(500) DEFAULT NULL,
  `price_pkr` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `billing_period` ENUM('monthly','one_time','yearly','custom') NOT NULL DEFAULT 'monthly',
  `features` TEXT DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_service` (`service_id`),
  CONSTRAINT `fk_pricing_service`
    FOREIGN KEY (`service_id`) REFERENCES `services`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- LEADS (inquiries from forms)
-- ============================================
CREATE TABLE `leads` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(200) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `company` VARCHAR(150) DEFAULT NULL,
  `service_interest` VARCHAR(150) DEFAULT NULL,
  `budget_range` VARCHAR(80) DEFAULT NULL,
  `message` TEXT DEFAULT NULL,
  `source` ENUM('contact_form','service_form','appointment','whatsapp','other') NOT NULL DEFAULT 'contact_form',
  `status` ENUM('new','contacted','qualified','converted','lost') NOT NULL DEFAULT 'new',
  `admin_notes` TEXT DEFAULT NULL,
  `follow_up_date` DATE DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- LEAD NOTES (follow-up history)
-- ============================================
CREATE TABLE `lead_notes` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `lead_id` INT(11) NOT NULL,
  `admin_id` INT(11) DEFAULT NULL,
  `note` TEXT NOT NULL,
  `note_type` ENUM('note','call','email','meeting','status_change') NOT NULL DEFAULT 'note',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lead` (`lead_id`),
  CONSTRAINT `fk_lead_note_lead`
    FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_lead_note_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- APPOINTMENTS (book-a-call requests)
-- ============================================
CREATE TABLE `appointments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `lead_id` INT(11) DEFAULT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(200) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `company` VARCHAR(150) DEFAULT NULL,
  `preferred_date` DATE NOT NULL,
  `preferred_time` TIME NOT NULL,
  `timezone` VARCHAR(80) DEFAULT 'Asia/Karachi',
  `service_interest` VARCHAR(150) DEFAULT NULL,
  `budget_range` VARCHAR(80) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `status` ENUM('pending','confirmed','completed','cancelled','rescheduled') NOT NULL DEFAULT 'pending',
  `admin_notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_date` (`preferred_date`),
  CONSTRAINT `fk_appointment_lead`
    FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- CLIENTS (converted leads)
-- ============================================
CREATE TABLE `clients` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `lead_id` INT(11) DEFAULT NULL,
  `company_name` VARCHAR(200) NOT NULL,
  `contact_person` VARCHAR(150) NOT NULL,
  `email` VARCHAR(200) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `address` VARCHAR(300) DEFAULT NULL,
  `service_availed` VARCHAR(150) DEFAULT NULL,
  `contract_start` DATE DEFAULT NULL,
  `contract_end` DATE DEFAULT NULL,
  `monthly_value_pkr` DECIMAL(12,2) DEFAULT NULL,
  `status` ENUM('active','paused','completed','terminated') NOT NULL DEFAULT 'active',
  `notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_client_lead`
    FOREIGN KEY (`lead_id`) REFERENCES `leads`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- LOGIN ATTEMPTS (brute force protection)
-- ============================================
CREATE TABLE `login_attempts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `username` VARCHAR(100) DEFAULT NULL,
  `success` TINYINT(1) NOT NULL DEFAULT 0,
  `attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip_time` (`ip_address`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- CONTACT RATE LIMIT (spam prevention)
-- ============================================
CREATE TABLE `contact_rate_limit` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `form_type` VARCHAR(50) NOT NULL,
  `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip_form_time` (`ip_address`, `form_type`, `submitted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- SAMPLE DATA
-- ============================================

INSERT INTO `admins` (`username`, `email`, `password_hash`, `full_name`, `role`) VALUES
('admin', 'admin@example.com', 'PLACEHOLDER_WILL_BE_SET_LATER', 'Administrator', 'super_admin');

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'FORETHINK AGENCY', 'general'),
('site_tagline', 'Digital Marketing Agency', 'general'),
('contact_email', 'contact@yourdomain.com', 'contact'),
('contact_phone', '+92-XXX-XXXXXXX', 'contact'),
('whatsapp_number', '92XXXXXXXXXX', 'contact'),
('office_address', 'Your Office Address, Pakistan', 'contact'),
('office_hours', 'Mon - Sat: 10:00 AM - 7:00 PM (PKT)', 'contact'),
('facebook_url', 'https://facebook.com/yourpage', 'social'),
('instagram_url', 'https://instagram.com/yourpage', 'social'),
('linkedin_url', 'https://linkedin.com/company/yourpage', 'social'),
('twitter_url', 'https://twitter.com/yourpage', 'social'),
('default_currency', 'PKR', 'general'),
('meta_default_title', 'FORETHINK AGENCY - Digital Marketing Agency in Pakistan', 'seo'),
('meta_default_description', 'FORETHINK AGENCY is a digital marketing agency offering SEO, Meta Ads, Google Ads, web development, graphic design, and video editing services.', 'seo');

INSERT INTO `services` (`slug`, `title`, `short_description`, `icon`, `starting_price_pkr`, `display_order`) VALUES
('social-media-marketing', 'Social Media Marketing', 'Strategic social media management to grow your brand presence.', 'bi-instagram', 25000.00, 1),
('meta-ads', 'Meta Ads (Facebook & Instagram)', 'High-converting Meta advertising campaigns for your business.', 'bi-facebook', 30000.00, 2),
('google-ads', 'Google Ads', 'Target high-intent customers with Google Search and Display Ads.', 'bi-google', 35000.00, 3),
('seo', 'Search Engine Optimization', 'Rank higher on Google with proven SEO strategies.', 'bi-search', 30000.00, 4),
('web-development', 'Web Development', 'Fast, secure, responsive websites built for business growth.', 'bi-code-slash', 50000.00, 5),
('graphic-design', 'Graphic Design', 'Creative branding, logos, and design that stand out.', 'bi-palette', 15000.00, 6),
('video-editing', 'Video Editing', 'Engaging video content for social media and marketing.', 'bi-camera-video', 20000.00, 7),
('real-estate-marketing', 'Real Estate Marketing', 'Specialized marketing for real estate projects and agents.', 'bi-building', 40000.00, 8);

INSERT INTO `blog_categories` (`name`, `slug`, `description`) VALUES
('Digital Marketing', 'digital-marketing', 'Tips, strategies, and trends in digital marketing.'),
('SEO', 'seo', 'Search engine optimization guides and updates.'),
('Social Media', 'social-media', 'Social media marketing strategies and best practices.'),
('Web Design', 'web-design', 'Website design and development insights.');

INSERT INTO `portfolio_categories` (`name`, `slug`) VALUES
('SEO', 'seo'),
('Social Media', 'social-media'),
('Web Development', 'web-development'),
('Google Ads', 'google-ads'),
('Branding', 'branding');