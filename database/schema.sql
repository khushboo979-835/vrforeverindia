-- VR Forever India Pvt. Ltd. — Database Schema
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'editor') NOT NULL DEFAULT 'editor',
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `must_change_password` TINYINT(1) NOT NULL DEFAULT 0,
  `reset_token` VARCHAR(100) NULL,
  `reset_expires` DATETIME NULL,
  `last_login` DATETIME NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Login Attempts (Brute-force protection)
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `email` VARCHAR(150) NULL,
  `attempts` INT NOT NULL DEFAULT 1,
  `locked_until` DATETIME NULL,
  `last_attempt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_login_ip` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Activity Logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED NULL,
  `admin_name` VARCHAR(120) NULL,
  `action` VARCHAR(100) NOT NULL,
  `module` VARCHAR(80) NOT NULL,
  `details` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_activity_admin` (`admin_id`),
  INDEX `idx_activity_created` (`created_at`),
  CONSTRAINT `fk_activity_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Site Settings (key-value)
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Home Slides
CREATE TABLE IF NOT EXISTS `home_slides` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title_en` VARCHAR(255) NOT NULL,
  `title_hi` VARCHAR(255) NULL,
  `title_bn` VARCHAR(255) NULL,
  `title_or` VARCHAR(255) NULL,
  `subtitle_en` TEXT NULL,
  `subtitle_hi` TEXT NULL,
  `subtitle_bn` TEXT NULL,
  `subtitle_or` TEXT NULL,
  `cta_text_en` VARCHAR(100) NULL,
  `cta_text_hi` VARCHAR(100) NULL,
  `cta_text_bn` VARCHAR(100) NULL,
  `cta_text_or` VARCHAR(100) NULL,
  `cta_link` VARCHAR(255) NULL,
  `image` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Home Sections (Vision/Mission cards, Counters, Why Choose Us)
CREATE TABLE IF NOT EXISTS `home_sections` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `section_type` ENUM('vision_mission', 'counter', 'why_choose_us') NOT NULL,
  `icon` VARCHAR(100) NULL,
  `stat_value` VARCHAR(50) NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `title_hi` VARCHAR(255) NULL,
  `title_bn` VARCHAR(255) NULL,
  `title_or` VARCHAR(255) NULL,
  `description_en` TEXT NULL,
  `description_hi` TEXT NULL,
  `description_bn` TEXT NULL,
  `description_or` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  INDEX `idx_home_section_type` (`section_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Static / CMS Pages (About, Privacy, Terms)
CREATE TABLE IF NOT EXISTS `pages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `title_en` VARCHAR(255) NOT NULL,
  `title_hi` VARCHAR(255) NULL,
  `title_bn` VARCHAR(255) NULL,
  `title_or` VARCHAR(255) NULL,
  `content_en` LONGTEXT NULL,
  `content_hi` LONGTEXT NULL,
  `content_bn` LONGTEXT NULL,
  `content_or` LONGTEXT NULL,
  `extra_json` LONGTEXT NULL,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Leadership
CREATE TABLE IF NOT EXISTS `leadership` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `designation_en` VARCHAR(150) NOT NULL,
  `designation_hi` VARCHAR(150) NULL,
  `designation_bn` VARCHAR(150) NULL,
  `designation_or` VARCHAR(150) NULL,
  `bio_en` TEXT NULL,
  `bio_hi` TEXT NULL,
  `bio_bn` TEXT NULL,
  `bio_or` TEXT NULL,
  `photo` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `name_en` VARCHAR(150) NOT NULL,
  `name_hi` VARCHAR(150) NULL,
  `name_bn` VARCHAR(150) NULL,
  `name_or` VARCHAR(150) NULL,
  `description_en` TEXT NULL,
  `description_hi` TEXT NULL,
  `description_bn` TEXT NULL,
  `description_or` TEXT NULL,
  `image` VARCHAR(255) NULL,
  `is_adult` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_cat_status` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Products
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `slug` VARCHAR(180) NOT NULL UNIQUE,
  `name_en` VARCHAR(255) NOT NULL,
  `name_hi` VARCHAR(255) NULL,
  `name_bn` VARCHAR(255) NULL,
  `name_or` VARCHAR(255) NULL,
  `short_desc_en` TEXT NULL,
  `short_desc_hi` TEXT NULL,
  `short_desc_bn` TEXT NULL,
  `short_desc_or` TEXT NULL,
  `description_en` LONGTEXT NULL,
  `description_hi` LONGTEXT NULL,
  `description_bn` LONGTEXT NULL,
  `description_or` LONGTEXT NULL,
  `benefits_en` TEXT NULL,
  `benefits_hi` TEXT NULL,
  `benefits_bn` TEXT NULL,
  `benefits_or` TEXT NULL,
  `usage_en` TEXT NULL,
  `usage_hi` TEXT NULL,
  `usage_bn` TEXT NULL,
  `usage_or` TEXT NULL,
  `main_image` VARCHAR(255) NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `meta_title` VARCHAR(255) NULL,
  `meta_description` VARCHAR(500) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_prod_cat` (`category_id`),
  INDEX `idx_prod_featured` (`is_featured`, `status`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Product Gallery Images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `idx_pimg_product` (`product_id`),
  CONSTRAINT `fk_pimg_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Product Specifications
CREATE TABLE IF NOT EXISTS `product_specs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `spec_key_en` VARCHAR(150) NOT NULL,
  `spec_key_hi` VARCHAR(150) NULL,
  `spec_key_bn` VARCHAR(150) NULL,
  `spec_key_or` VARCHAR(150) NULL,
  `spec_val_en` VARCHAR(255) NOT NULL,
  `spec_val_hi` VARCHAR(255) NULL,
  `spec_val_bn` VARCHAR(255) NULL,
  `spec_val_or` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `idx_pspec_product` (`product_id`),
  CONSTRAINT `fk_pspec_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Distributor Inquiries
CREATE TABLE IF NOT EXISTS `distributor_inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `firm_name` VARCHAR(200) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `state` VARCHAR(100) NOT NULL,
  `district` VARCHAR(100) NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `address` TEXT NOT NULL,
  `gst_no` VARCHAR(30) NULL,
  `existing_business` VARCHAR(255) NULL,
  `message` TEXT NULL,
  `status` ENUM('New', 'Read', 'Contacted', 'Closed') NOT NULL DEFAULT 'New',
  `notes` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_dist_status` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 14. Contact / Product Inquiries
CREATE TABLE IF NOT EXISTS `contact_inquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `subject` VARCHAR(200) NULL,
  `product_interest` VARCHAR(200) NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('New', 'Read', 'Contacted', 'Closed') NOT NULL DEFAULT 'New',
  `notes` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_contact_status` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 15. Jobs / Careers
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(180) NOT NULL UNIQUE,
  `title_en` VARCHAR(200) NOT NULL,
  `title_hi` VARCHAR(200) NULL,
  `title_bn` VARCHAR(200) NULL,
  `title_or` VARCHAR(200) NULL,
  `department` VARCHAR(120) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `job_type` ENUM('Full-Time', 'Part-Time', 'Contract', 'Internship') NOT NULL DEFAULT 'Full-Time',
  `experience` VARCHAR(100) NOT NULL,
  `qualification` VARCHAR(200) NOT NULL,
  `description_en` LONGTEXT NULL,
  `description_hi` LONGTEXT NULL,
  `description_bn` LONGTEXT NULL,
  `description_or` LONGTEXT NULL,
  `last_date` DATE NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_jobs_status` (`status`, `last_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 16. Job Applications
CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `qualification` VARCHAR(200) NOT NULL,
  `experience` VARCHAR(100) NOT NULL,
  `current_location` VARCHAR(150) NOT NULL,
  `cover_note` TEXT NULL,
  `resume_path` VARCHAR(255) NOT NULL,
  `status` ENUM('New', 'Shortlisted', 'Rejected') NOT NULL DEFAULT 'New',
  `notes` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_app_job` (`job_id`, `status`),
  CONSTRAINT `fk_app_job` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 17. Distributor Page Content (Benefits, Eligibility, Steps, FAQ)
CREATE TABLE IF NOT EXISTS `distributor_content` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_type` ENUM('benefit', 'eligibility', 'step', 'faq') NOT NULL,
  `title_en` VARCHAR(255) NOT NULL,
  `title_hi` VARCHAR(255) NULL,
  `title_bn` VARCHAR(255) NULL,
  `title_or` VARCHAR(255) NULL,
  `description_en` TEXT NULL,
  `description_hi` TEXT NULL,
  `description_bn` TEXT NULL,
  `description_or` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  INDEX `idx_dist_content_type` (`content_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
