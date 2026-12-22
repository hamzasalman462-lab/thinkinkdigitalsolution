-- ============================================================================
-- FORETHINK AGENCY / THINKINK DIGITAL SOLUTION
-- Complete MySQL Database Import File for XAMPP (phpMyAdmin)
-- Includes: Admin Auth, Customizer Settings, Services, FAQs, Pricing,
--           Portfolio Categories/Projects/Gallery, Blog Categories/Posts,
--           Leads, Appointments, and Sample Content
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `forethink`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `forethink`;

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. Admins Table
-- Default login:
--   Username: admin
--   Password: password
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL DEFAULT 'Site Administrator',
  `role` VARCHAR(50) NOT NULL DEFAULT 'admin',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_username` (`username`),
  UNIQUE KEY `uk_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `is_active`, `last_login_at`) VALUES
(1, 'admin', 'admin@forethink.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'THINKINK Admin', 'admin', 1, NULL);

-- ----------------------------------------------------------------------------
-- 2. Customizer & Site Settings Tables (`settings` and `site_settings`)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(120) NOT NULL,
  `setting_value` LONGTEXT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(120) NOT NULL,
  `setting_value` LONGTEXT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_site_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'THINKINK Digital Solution'),
('site_tagline', 'Performance Marketing, SEO & Web Engineering'),
('custom_active_preset', 'electric-violet'),
('custom_logo_type', 'text'),
('custom_logo_text', 'FORETHINK AGENCY'),
('custom_logo_size', '48'),
('custom_logo_image', ''),
('custom_favicon', ''),
('custom_og_image', 'assets/uploads/bg-service-detail-20261118-171518-dbef4e.jpg'),
('custom_font_heading', 'Space Grotesk'),
('custom_font_body', 'DM Sans'),
('custom_font_base_size', '16'),
('custom_font_heading_weight', '700'),
('custom_font_google_url', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap'),
('custom_bg_hero', 'assets/uploads/bg-service-detail-20261118-171518-dbef4e.jpg'),
('custom_bg_hero_overlay', '0.65'),
('custom_bg_cta', 'assets/uploads/bg-contact-20261118-171610-ae2ba1.jpg'),
('custom_bg_cta_overlay', '0.70'),
('custom_bg_footer', 'assets/uploads/bg-book-call-20261118-171610-ba0509.jpg'),
('custom_bg_footer_overlay', '0.75'),
('custom_bg_page_about', 'assets/uploads/bg-about-20261118-171437-14920c.jpg'),
('custom_bg_page_services', 'assets/uploads/bg-services-20261118-171518-9c5642.jpg'),
('custom_bg_page_service_detail', 'assets/uploads/bg-service-detail-20261118-171518-dbef4e.jpg'),
('custom_bg_page_portfolio', 'assets/uploads/bg-portfolio-20261118-171610-7f032f.jpg'),
('custom_bg_page_project', 'assets/uploads/bg-project-20261120-172251-5a48ee.png'),
('custom_bg_page_blog', 'assets/uploads/bg-blog-20261017-215849-e6cd16.jpg'),
('custom_bg_page_blog_post', 'assets/uploads/bg-blog-post-20261118-180421-5a7522.jpg'),
('custom_bg_page_pricing', 'assets/uploads/bg-services-20261118-171518-9c5642.jpg'),
('custom_bg_page_contact', 'assets/uploads/bg-contact-20261118-171610-ae2ba1.jpg'),
('custom_bg_page_book_call', 'assets/uploads/bg-book-call-20261118-171610-ba0509.jpg'),
('custom_bg_page_terms', 'assets/uploads/bg-terms-20261118-171610-cebab4.jpg'),
('custom_bg_page_privacy_policy', 'assets/uploads/bg-privacy-policy-20261118-171610-a6731d.jpg'),
('custom_bg_admin_sidebar', ''),
('custom_bg_admin_topbar', ''),
('custom_anim_enabled', '1'),
('custom_anim_speed', '1.0'),
('custom_anim_letter_reveal', '1'),
('custom_anim_reveal', '1'),
('custom_anim_typing', '0'),
('custom_anim_float', '1'),
('custom_anim_hover_lift', '1'),
('custom_anim_hero_3d', '1'),
('custom_anim_magnetic', '1'),
('custom_anim_liquid_glass', '1'),
('custom_css', ''),
('custom_js', ''),
('custom_head_html', ''),
('hero_title', 'Scale Smarter. Grow Faster.'),
('hero_subtitle', 'High-converting websites, paid media, SEO, and content systems built for ambitious businesses.'),
('hero_cta_text', 'Book a Strategy Call'),
('hero_cta_url', 'book-a-call.php'),
('contact_email', 'Stillwalkingtall462@gmail.com'),
('contact_phone', '+92 321-2933831'),
('whatsapp_number', '923212933831'),
('office_address', 'Karachi, Pakistan (Serving USA, UK & Worldwide)'),
('office_hours', 'Mon-Sat, 10:00 AM - 7:00 PM PKT');

INSERT INTO `site_settings` (`setting_key`, `setting_value`)
SELECT `setting_key`, `setting_value` FROM `settings`;

-- ----------------------------------------------------------------------------
-- 3. Services Table
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(160) NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `short_description` TEXT NULL,
  `long_description` LONGTEXT NULL,
  `icon` VARCHAR(100) NULL DEFAULT 'bi-layers',
  `starting_price_pkr` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `meta_title` VARCHAR(200) NULL,
  `meta_description` TEXT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_services_slug` (`slug`),
  KEY `idx_services_published_order` (`is_published`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`id`, `slug`, `title`, `short_description`, `long_description`, `icon`, `starting_price_pkr`, `meta_title`, `meta_description`, `display_order`, `is_published`) VALUES
(1, 'social-media-marketing', 'Social Media Marketing', 'Consistent short-form content, feed design, and audience growth systems that turn attention into leads.', '<p>We build structured monthly social media systems combining editorial visuals, short-form video hooks, community engagement, and clear conversion paths.</p><p>Every campaign aligns with your brand positioning and is tracked against reach, engagement, and inquiry metrics.</p>', 'bi-share', 50000.00, 'Social Media Marketing | THINKINK Digital Solution', 'Grow brand reach, content consistency, and inbound leads with structured social media marketing.', 1, 1),
(2, 'seo-optimization', 'SEO Optimization', 'Technical SEO, search intent mapping, and authority building for compounding organic rankings.', '<p>We audit site architecture, resolve technical bottlenecks, optimize high-intent landing pages, and build authority around topics your buyers actively search for.</p>', 'bi-search', 60000.00, 'SEO Optimization Services | THINKINK Digital Solution', 'Rank higher on search engines and capture qualified organic traffic over time.', 2, 1),
(3, 'paid-ads-management', 'Paid Ads Management', 'Full-funnel Meta and Google Ads management focused on creative testing, CPA control, and ROAS.', '<p>From campaign architecture and audience segmentation to ad creative iteration and conversion tracking, we manage paid acquisition with clear accountability.</p>', 'bi-graph-up-arrow', 75000.00, 'Paid Ads Management | THINKINK Digital Solution', 'Scale Meta and Google Ads profitably with structured creative testing and conversion optimization.', 3, 1),
(4, 'web-development', 'Web Development', 'Responsive websites, landing funnels, and custom PHP/MySQL web apps engineered for speed and UX.', '<p>We design and build clean, responsive websites and custom web applications tailored to your business workflow, mobile performance, and conversion goals.</p>', 'bi-code-slash', 120000.00, 'Web Development Services | THINKINK Digital Solution', 'Fast, responsive websites and custom web solutions built to convert visitors into customers.', 4, 1),
(5, 'email-lifecycle-marketing', 'Email & Lifecycle Marketing', 'Automated flows, newsletters, and retention campaigns that lift customer lifetime value.', '<p>We craft welcome sequences, abandoned-funnel follow-ups, and regular campaigns that keep your audience engaged and drive repeat revenue.</p>', 'bi-envelope-check', 45000.00, 'Email & Lifecycle Marketing | THINKINK Digital Solution', 'Turn subscribers and past buyers into repeat revenue with targeted email campaigns.', 5, 1);

-- ----------------------------------------------------------------------------
-- 4. Service FAQs Table
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `service_faqs`;
CREATE TABLE `service_faqs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` INT UNSIGNED NOT NULL,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_service_faqs_service_order` (`service_id`, `display_order`),
  CONSTRAINT `fk_service_faqs_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `service_faqs` (`id`, `service_id`, `question`, `answer`, `display_order`) VALUES
(1, 1, 'How quickly do we see traction on social channels?', 'Consistent publishing and hook testing typically show measurable reach and engagement lift within the first 30 to 60 days.', 1),
(2, 1, 'Do you handle both content planning and visual assets?', 'Yes. We plan the monthly content calendar, write captions and scripts, and produce branded visuals and short-form creatives.', 2),
(3, 2, 'How long does SEO take to show ranking improvements?', 'Technical fixes and focused landing pages can show early movement in weeks, while competitive terms compound over 3 to 6 months.', 1),
(4, 2, 'Do you run a technical site audit first?', 'Yes. Every SEO engagement starts with indexing, speed, metadata, and site-structure checks so content builds on a clean foundation.', 2),
(5, 3, 'Which ad platforms do you manage?', 'We specialize in Meta (Facebook and Instagram) Ads and Google Search / Performance Max campaigns.', 1),
(6, 3, 'How do you keep ad spend efficient?', 'We separate testing from scaling, refine audiences and search terms continuously, and tie optimization directly to leads and conversions.', 2),
(7, 4, 'Are websites built to be responsive and fast?', 'Yes. Every page and interactive section is designed and tested across desktop, tablet, and mobile screens.', 1),
(8, 4, 'Can we manage content and settings from the admin panel?', 'Yes. Dynamic sections and site customizer controls allow you to update branding, content, and settings smoothly.', 2);

-- ----------------------------------------------------------------------------
-- 5. Pricing Packages Table
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pricing_packages`;
CREATE TABLE `pricing_packages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_id` INT UNSIGNED NULL DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `price_pkr` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `billing_period` VARCHAR(40) NOT NULL DEFAULT 'monthly',
  `features` TEXT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pricing_service` (`service_id`),
  KEY `idx_pricing_published` (`is_published`, `is_featured`),
  CONSTRAINT `fk_pricing_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pricing_packages` (`id`, `service_id`, `name`, `description`, `price_pkr`, `billing_period`, `features`, `is_featured`, `is_published`) VALUES
(1, 1, 'Social Starter', 'Steady monthly social presence and branded post/reel production.', 50000.00, 'monthly', "Monthly content calendar
12-16 branded posts & short-form creatives
Caption & hook copywriting
Monthly performance summary", 0, 1),
(2, 2, 'SEO Foundation', 'Technical cleanup, search intent roadmap, and core on-page optimization.', 60000.00, 'monthly', "Technical SEO audit & fixes
Keyword & search intent mapping
On-page title, meta & heading optimization
Monthly ranking & traffic report", 0, 1),
(3, 2, 'SEO Growth', 'Ongoing content optimization and authority building for competitive niches.', 105000.00, 'monthly', "Everything in SEO Foundation
Monthly content briefs & landing pages
Internal linking & authority growth
Bi-weekly strategy & progress review", 1, 1),
(4, 3, 'Ads Launch', 'Structured Meta & Google campaign setup and creative/audience testing.', 75000.00, 'monthly', "Meta & Google campaign setup
Audience & keyword segmentation
Ad copy & creative angle variations
Weekly conversion & CPA tracking", 0, 1),
(5, 3, 'Ads Scale', 'Continuous creative testing, funnel alignment, and scaling winners.', 130000.00, 'monthly', "Everything in Ads Launch
Ongoing hook & creative iteration
Landing page & lead-flow optimization
ROAS & pipeline scaling report", 1, 1),
(6, 4, 'Business Website', 'Responsive multi-page website built for clarity and inquiry capture.', 120000.00, 'one_time', "Custom responsive UI layout
Core pages + contact & booking workflows
Mobile speed & clean technical setup
Launch support & basic SEO structure", 1, 1);

-- ----------------------------------------------------------------------------
-- 6. Portfolio Categories, Projects & Gallery Images
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `portfolio_categories`;
CREATE TABLE `portfolio_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_portfolio_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `portfolio_categories` (`id`, `name`, `slug`, `display_order`) VALUES
(1, 'Social Media Marketing', 'social-media-marketing', 1),
(2, 'SEO Optimization', 'seo-optimization', 2),
(3, 'Paid Ads Management', 'paid-ads-management', 3),
(4, 'Web Development', 'web-development', 4),
(5, 'Email & Lifecycle Marketing', 'email-lifecycle-marketing', 5);

DROP TABLE IF EXISTS `portfolio_projects`;
CREATE TABLE `portfolio_projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL DEFAULT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `short_description` TEXT NULL,
  `full_description` LONGTEXT NULL,
  `client_name` VARCHAR(150) NULL,
  `project_date` DATE NULL,
  `services_used` VARCHAR(255) NULL,
  `project_url` VARCHAR(255) NULL,
  `featured_image` VARCHAR(255) NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_portfolio_projects_slug` (`slug`),
  KEY `idx_portfolio_category` (`category_id`),
  KEY `idx_portfolio_published_order` (`is_published`, `display_order`),
  CONSTRAINT `fk_portfolio_category` FOREIGN KEY (`category_id`) REFERENCES `portfolio_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `portfolio_projects` (`id`, `category_id`, `slug`, `title`, `short_description`, `full_description`, `client_name`, `project_date`, `services_used`, `project_url`, `featured_image`, `display_order`, `is_published`) VALUES
(1, 3, 'roas-creative-audit-campaign', 'Creative Audit & Paid Acquisition System', 'Structured ad creative auditing, hook testing, and funnel optimization for stronger ROAS.', '<p>We audited ad creative hooks, visual clarity, offer alignment, and call-to-action flow across paid social campaigns.</p><p>By isolating high-performing angles and tightening landing page handoffs, campaign efficiency improved consistently.</p>', 'Virexo Growth Campaign', '2026-10-15', 'Paid Ads Management, Creative Strategy', '', 'assets/uploads/blog-20261118-165623-d9197963.jpg', 1, 1),
(2, 4, 'responsive-web-ui-architecture', 'Multi-Device Web & UI Design System', 'Cohesive responsive interface across desktop, tablet, and mobile with modern motion and layout structure.', '<p>Designed and built a multi-device web experience pairing dark-mode visual hierarchy with clean card layouts, typography, and responsive breakpoints.</p>', 'Digital Product Showcase', '2026-10-22', 'Web Development, UI/UX Design', '', 'assets/uploads/blog-20261118-165755-c238d593.jpg', 2, 1),
(3, 4, 'conversion-storefront-checkout-ux', 'Dark-Mode Storefront & Streamlined Checkout', 'Product discovery filters, high-contrast cards, and a simplified 4-step checkout flow.', '<p>Focused on reducing friction between product browsing and checkout completion with clear category filtering, scannable product cards, and a step-by-step flow.</p>', 'Aesthetix Commerce Concept', '2026-11-05', 'Web Development, E-Commerce UX', '', 'assets/uploads/blog-20261120-173436-2d612d8e.jpg', 3, 1);

DROP TABLE IF EXISTS `portfolio_images`;
CREATE TABLE `portfolio_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_portfolio_images_project_order` (`project_id`, `display_order`),
  CONSTRAINT `fk_portfolio_images_project` FOREIGN KEY (`project_id`) REFERENCES `portfolio_projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `portfolio_images` (`id`, `project_id`, `image_path`, `caption`, `display_order`) VALUES
(1, 1, 'assets/uploads/featured-20261120-174402-d261c599.jpg', 'Creative performance breakdown & campaign visuals', 1),
(2, 1, 'assets/uploads/blog-20261118-165532-a7114549.jpg', 'Content calendar & optimization workflow', 2);

-- ----------------------------------------------------------------------------
-- 7. Blog Categories & Posts
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `blog_categories`;
CREATE TABLE `blog_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(160) NOT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_blog_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `display_order`) VALUES
(1, 'Social Media Marketing', 'social-media-marketing', 1),
(2, 'SEO Optimization', 'seo-optimization', 2),
(3, 'Paid Ads Management', 'paid-ads-management', 3),
(4, 'Web Development', 'web-development', 4),
(5, 'Email & Lifecycle Marketing', 'email-lifecycle-marketing', 5);

DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NULL DEFAULT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `title` VARCHAR(220) NOT NULL,
  `excerpt` TEXT NULL,
  `content` LONGTEXT NULL,
  `featured_image` VARCHAR(255) NULL,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` VARCHAR(30) NOT NULL DEFAULT 'published',
  `published_at` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_blog_posts_slug` (`slug`),
  KEY `idx_blog_category` (`category_id`),
  KEY `idx_blog_status_published` (`status`, `published_at`),
  CONSTRAINT `fk_blog_category` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog_posts` (`id`, `category_id`, `slug`, `title`, `excerpt`, `content`, `featured_image`, `views`, `status`, `published_at`) VALUES
(1, 3, 'creative-testing-framework-for-paid-ads', 'A Practical Creative Testing Framework for Paid Ads', 'How to diagnose ad fatigue early and test hooks, visuals, and offers without resetting learning.', '<p>Ad performance rarely drops overnight for one single reason. Creative fatigue, audience overlap, and weak landing page alignment usually compound together.</p><p>Test one core variable at a time—hook, visual angle, or call to action—and keep winning creatives running alongside fresh challengers.</p>', 'assets/uploads/blog-20261118-165623-d9197963.jpg', 0, 'published', '2026-11-10 10:00:00'),
(2, 1, 'short-form-video-and-content-workflows', 'Streamlining Short-Form Video & Content Workflows', 'Turning raw ideas and scripts into repeatable vertical video and social assets on a weekly schedule.', '<p>Consistency on short-form channels comes from batching ideation, scripting, editing, and scheduling rather than improvising daily.</p><p>Pair strong opening hooks with clear takeaways so viewers watch through and take action.</p>', 'assets/uploads/blog-20261120-173415-5d7ee4f9.jpg', 0, 'published', '2026-11-15 10:00:00'),
(3, 4, 'designing-high-converting-landing-pages', 'Designing Landing Pages That Turn Traffic Into Inquiries', 'Key layout, speed, and trust elements that help visitors understand your value and book or inquire.', '<p>A strong landing page answers three questions immediately: what you do, who it is for, and what to do next.</p><p>Keep above-the-fold messaging focused, use clear visual hierarchy, and place friction-free calls to action where intent is highest.</p>', 'assets/uploads/blog-20261118-165755-c238d593.jpg', 0, 'published', '2026-11-20 10:00:00'),
(4, 5, 'email-flows-that-nurture-and-convert', 'Essential Email Flows Every Growing Brand Should Run', 'Welcome series, follow-ups, and broadcast updates that stay helpful without overwhelming subscribers.', '<p>Email remains one of the highest-leverage channels because you own the list and can segment messages around real behavior and interests.</p><p>Start with a focused welcome sequence and steady value-driven campaigns.</p>', 'assets/uploads/blog-20261120-180559-ee96c7fd.jpg', 0, 'published', '2026-11-25 10:00:00');

-- ----------------------------------------------------------------------------
-- 8. Leads & Appointments Tables
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(60) NULL,
  `company` VARCHAR(150) NULL,
  `service_interest` VARCHAR(150) NULL,
  `budget` VARCHAR(100) NULL,
  `message` TEXT NULL,
  `status` VARCHAR(40) NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leads_status_created` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE `appointments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `phone` VARCHAR(60) NULL,
  `appointment_date` DATE NULL,
  `appointment_time` VARCHAR(50) NULL,
  `topic` VARCHAR(200) NULL,
  `notes` TEXT NULL,
  `status` VARCHAR(40) NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_appointments_status_date` (`status`, `appointment_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;