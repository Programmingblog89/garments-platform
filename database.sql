-- ============================================================
-- GARMENTS MULTI-TENANT PLATFORM — DATABASE SCHEMA
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ============================================================
-- 1. MASTER ADMIN USERS
--    One super-admin manages all tenants/brands
-- ============================================================
CREATE TABLE IF NOT EXISTS `master_admins` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
    `last_login` DATETIME              DEFAULT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default master admin: admin@garments.com / Admin@123
INSERT INTO `master_admins` (`name`, `email`, `password`) VALUES
('Super Admin', 'admin@garments.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');


-- ============================================================
-- 2. TENANTS (Brands / Websites)
--    Each tenant = one garment brand = one website
-- ============================================================
CREATE TABLE IF NOT EXISTS `tenants` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `brand_name`    VARCHAR(150) NOT NULL,
    `slug`          VARCHAR(100) NOT NULL UNIQUE COMMENT 'used in URL if no custom domain',
    `domain`        VARCHAR(255)          DEFAULT NULL UNIQUE COMMENT 'custom domain e.g. brand.com',
    `subdomain`     VARCHAR(100)          DEFAULT NULL UNIQUE COMMENT 'e.g. brand (→ brand.garments.com)',
    `logo`          VARCHAR(255)          DEFAULT NULL,
    `favicon`       VARCHAR(255)          DEFAULT NULL,
    `tagline`       VARCHAR(255)          DEFAULT NULL,
    `description`   TEXT                  DEFAULT NULL,
    `email`         VARCHAR(150)          DEFAULT NULL COMMENT 'Brand contact email',
    `phone`         VARCHAR(20)           DEFAULT NULL,
    `address`       TEXT                  DEFAULT NULL,
    `currency`      VARCHAR(10)  NOT NULL DEFAULT 'INR',
    `currency_symbol` VARCHAR(5) NOT NULL DEFAULT '₹',
    `timezone`      VARCHAR(50)  NOT NULL DEFAULT 'Asia/Kolkata',
    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
    `plan`          ENUM('basic','pro','enterprise') NOT NULL DEFAULT 'basic',
    `plan_expires`  DATE                  DEFAULT NULL,
    `meta_title`    VARCHAR(255)          DEFAULT NULL,
    `meta_desc`     TEXT                  DEFAULT NULL,
    `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 3. TENANT THEMES
--    Master admin customises colours/fonts per tenant
-- ============================================================
CREATE TABLE IF NOT EXISTS `tenant_themes` (
    `id`                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`            INT UNSIGNED NOT NULL,
    -- Colours
    `primary_color`        VARCHAR(7)   NOT NULL DEFAULT '#212529',
    `secondary_color`      VARCHAR(7)   NOT NULL DEFAULT '#6c757d',
    `accent_color`         VARCHAR(7)   NOT NULL DEFAULT '#dc3545',
    `background_color`     VARCHAR(7)   NOT NULL DEFAULT '#ffffff',
    `surface_color`        VARCHAR(7)   NOT NULL DEFAULT '#f8f9fa',
    `text_color`           VARCHAR(7)   NOT NULL DEFAULT '#212529',
    `text_muted_color`     VARCHAR(7)   NOT NULL DEFAULT '#6c757d',
    `border_color`         VARCHAR(7)   NOT NULL DEFAULT '#dee2e6',
    `navbar_bg`            VARCHAR(7)   NOT NULL DEFAULT '#ffffff',
    `navbar_text`          VARCHAR(7)   NOT NULL DEFAULT '#212529',
    `footer_bg`            VARCHAR(7)   NOT NULL DEFAULT '#212529',
    `footer_text`          VARCHAR(7)   NOT NULL DEFAULT '#ffffff',
    `btn_primary_bg`       VARCHAR(7)   NOT NULL DEFAULT '#212529',
    `btn_primary_text`     VARCHAR(7)   NOT NULL DEFAULT '#ffffff',
    `btn_secondary_bg`     VARCHAR(7)   NOT NULL DEFAULT '#6c757d',
    `btn_secondary_text`   VARCHAR(7)   NOT NULL DEFAULT '#ffffff',
    -- Typography
    `font_heading`         VARCHAR(100) NOT NULL DEFAULT 'Playfair Display',
    `font_body`            VARCHAR(100) NOT NULL DEFAULT 'Inter',
    `font_size_base`       VARCHAR(10)  NOT NULL DEFAULT '16px',
    -- Layout
    `border_radius`        VARCHAR(10)  NOT NULL DEFAULT '4px',
    `navbar_style`         ENUM('light','dark','transparent') NOT NULL DEFAULT 'light',
    `layout_width`         ENUM('boxed','fluid') NOT NULL DEFAULT 'fluid',
    -- Custom CSS override
    `custom_css`           TEXT                  DEFAULT NULL,
    `updated_at`           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_theme_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_theme_tenant` (`tenant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 4. TENANT SETTINGS  (key-value store per tenant)
-- ============================================================
CREATE TABLE IF NOT EXISTS `tenant_settings` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`  INT UNSIGNED NOT NULL,
    `key`        VARCHAR(100) NOT NULL,
    `value`      TEXT                  DEFAULT NULL,
    `updated_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_settings_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_setting` (`tenant_id`, `key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 5. BRAND ADMIN USERS  (per-tenant admin)
-- ============================================================
CREATE TABLE IF NOT EXISTS `brand_admins` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`  INT UNSIGNED NOT NULL,
    `name`       VARCHAR(100) NOT NULL,
    `email`      VARCHAR(150) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `role`       ENUM('admin','manager','staff') NOT NULL DEFAULT 'admin',
    `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
    `last_login` DATETIME              DEFAULT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_badmin_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_email_tenant` (`tenant_id`, `email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 6. CUSTOMERS  (per-tenant shoppers)
-- ============================================================
CREATE TABLE IF NOT EXISTS `customers` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`       INT UNSIGNED NOT NULL,
    `name`            VARCHAR(100) NOT NULL,
    `email`           VARCHAR(150) NOT NULL,
    `phone`           VARCHAR(20)           DEFAULT NULL,
    `password`        VARCHAR(255) NOT NULL,
    `avatar`          VARCHAR(255)          DEFAULT NULL,
    `email_verified`  TINYINT(1)   NOT NULL DEFAULT 0,
    `phone_verified`  TINYINT(1)   NOT NULL DEFAULT 0,
    `is_active`       TINYINT(1)   NOT NULL DEFAULT 1,
    `last_login`      DATETIME              DEFAULT NULL,
    `created_at`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_customer_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_email_customer` (`tenant_id`, `email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 7. CUSTOMER ADDRESSES
-- ============================================================
CREATE TABLE IF NOT EXISTS `customer_addresses` (
    `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`      INT UNSIGNED NOT NULL,
    `customer_id`    INT UNSIGNED NOT NULL,
    `label`          VARCHAR(50)           DEFAULT 'Home',
    `full_name`      VARCHAR(100) NOT NULL,
    `phone`          VARCHAR(20)  NOT NULL,
    `address_line1`  VARCHAR(255) NOT NULL,
    `address_line2`  VARCHAR(255)          DEFAULT NULL,
    `city`           VARCHAR(100) NOT NULL,
    `state`          VARCHAR(100) NOT NULL,
    `pincode`        VARCHAR(10)  NOT NULL,
    `country`        VARCHAR(50)  NOT NULL DEFAULT 'India',
    `is_default`     TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_addr_tenant`   FOREIGN KEY (`tenant_id`)   REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_addr_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 8. CATEGORIES  (per-tenant, supports parent-child)
-- ============================================================
CREATE TABLE IF NOT EXISTS `categories` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`    INT UNSIGNED NOT NULL,
    `parent_id`    INT UNSIGNED          DEFAULT NULL,
    `name`         VARCHAR(150) NOT NULL,
    `slug`         VARCHAR(150) NOT NULL,
    `image`        VARCHAR(255)          DEFAULT NULL,
    `description`  TEXT                  DEFAULT NULL,
    `sort_order`   INT          NOT NULL DEFAULT 0,
    `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_cat_tenant`  FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cat_parent`  FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    UNIQUE KEY `uq_cat_slug` (`tenant_id`, `slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 9. PRODUCTS
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
    `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`      INT UNSIGNED NOT NULL,
    `category_id`    INT UNSIGNED          DEFAULT NULL,
    `name`           VARCHAR(255) NOT NULL,
    `slug`           VARCHAR(255) NOT NULL,
    `sku`            VARCHAR(100)          DEFAULT NULL,
    `description`    TEXT                  DEFAULT NULL,
    `short_desc`     VARCHAR(500)          DEFAULT NULL,
    `price`          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `sale_price`     DECIMAL(10,2)          DEFAULT NULL,
    `cost_price`     DECIMAL(10,2)          DEFAULT NULL,
    `stock`          INT          NOT NULL DEFAULT 0,
    `low_stock_alert` INT         NOT NULL DEFAULT 5,
    `weight`         DECIMAL(8,2)          DEFAULT NULL COMMENT 'in grams',
    `fabric`         VARCHAR(100)          DEFAULT NULL,
    `care`           VARCHAR(255)          DEFAULT NULL,
    `gender`         ENUM('men','women','unisex','kids') DEFAULT 'unisex',
    `is_featured`    TINYINT(1)   NOT NULL DEFAULT 0,
    `is_active`      TINYINT(1)   NOT NULL DEFAULT 1,
    `meta_title`     VARCHAR(255)          DEFAULT NULL,
    `meta_desc`      TEXT                  DEFAULT NULL,
    `created_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_prod_tenant`   FOREIGN KEY (`tenant_id`)   REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_prod_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL,
    UNIQUE KEY `uq_prod_slug` (`tenant_id`, `slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 10. PRODUCT IMAGES
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_images` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`   INT UNSIGNED NOT NULL,
    `product_id`  INT UNSIGNED NOT NULL,
    `image_path`  VARCHAR(255) NOT NULL,
    `alt_text`    VARCHAR(255)          DEFAULT NULL,
    `sort_order`  INT          NOT NULL DEFAULT 0,
    `is_primary`  TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_img_tenant`  FOREIGN KEY (`tenant_id`)  REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_img_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 11. PRODUCT VARIANTS  (size, colour combinations)
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_variants` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`   INT UNSIGNED NOT NULL,
    `product_id`  INT UNSIGNED NOT NULL,
    `size`        VARCHAR(20)           DEFAULT NULL,
    `color`       VARCHAR(50)           DEFAULT NULL,
    `color_hex`   VARCHAR(7)            DEFAULT NULL,
    `sku`         VARCHAR(100)          DEFAULT NULL,
    `price`       DECIMAL(10,2)         DEFAULT NULL COMMENT 'NULL = use product price',
    `stock`       INT          NOT NULL DEFAULT 0,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    CONSTRAINT `fk_var_tenant`  FOREIGN KEY (`tenant_id`)  REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_var_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 12. BANNERS  (per-tenant)
-- ============================================================
CREATE TABLE IF NOT EXISTS `banners` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`     INT UNSIGNED NOT NULL,
    `title`         VARCHAR(255)          DEFAULT NULL,
    `subtitle`      VARCHAR(255)          DEFAULT NULL,
    `image`         VARCHAR(255) NOT NULL,
    `mobile_image`  VARCHAR(255)          DEFAULT NULL,
    `link_url`      VARCHAR(500)          DEFAULT NULL,
    `btn_text`      VARCHAR(100)          DEFAULT NULL,
    `text_position` ENUM('left','center','right') NOT NULL DEFAULT 'center',
    `text_color`    VARCHAR(7)   NOT NULL DEFAULT '#ffffff',
    `sort_order`    INT          NOT NULL DEFAULT 0,
    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_banner_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 13. COUPONS  (per-tenant)
-- ============================================================
CREATE TABLE IF NOT EXISTS `coupons` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`     INT UNSIGNED NOT NULL,
    `code`          VARCHAR(50)  NOT NULL,
    `type`          ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
    `value`         DECIMAL(10,2) NOT NULL,
    `min_order`     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `max_uses`      INT                    DEFAULT NULL COMMENT 'NULL = unlimited',
    `used_count`    INT          NOT NULL DEFAULT 0,
    `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
    `expires_at`    DATETIME               DEFAULT NULL,
    `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_coupon_tenant` FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_coupon` (`tenant_id`, `code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 14. ORDERS
-- ============================================================
CREATE TABLE IF NOT EXISTS `orders` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`        INT UNSIGNED NOT NULL,
    `customer_id`      INT UNSIGNED          DEFAULT NULL,
    `order_number`     VARCHAR(50)  NOT NULL,
    `status`           ENUM('pending','confirmed','processing','shipped','delivered','cancelled','refunded')
                                    NOT NULL DEFAULT 'pending',
    `payment_status`   ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
    `payment_method`   VARCHAR(50)           DEFAULT NULL,
    `payment_ref`      VARCHAR(100)          DEFAULT NULL,
    -- Pricing
    `subtotal`         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `discount_amount`  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `shipping_amount`  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tax_amount`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total`            DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `coupon_code`      VARCHAR(50)           DEFAULT NULL,
    -- Shipping address (snapshot)
    `shipping_name`    VARCHAR(150)          DEFAULT NULL,
    `shipping_phone`   VARCHAR(20)           DEFAULT NULL,
    `shipping_address` TEXT                  DEFAULT NULL,
    `shipping_city`    VARCHAR(100)          DEFAULT NULL,
    `shipping_state`   VARCHAR(100)          DEFAULT NULL,
    `shipping_pincode` VARCHAR(10)           DEFAULT NULL,
    -- Notes
    `customer_note`    TEXT                  DEFAULT NULL,
    `admin_note`       TEXT                  DEFAULT NULL,
    `tracking_number`  VARCHAR(100)          DEFAULT NULL,
    `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_order_tenant`    FOREIGN KEY (`tenant_id`)   REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_order_customer`  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    UNIQUE KEY `uq_order_number` (`tenant_id`, `order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 15. ORDER ITEMS
-- ============================================================
CREATE TABLE IF NOT EXISTS `order_items` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`    INT UNSIGNED NOT NULL,
    `order_id`     INT UNSIGNED NOT NULL,
    `product_id`   INT UNSIGNED          DEFAULT NULL,
    `variant_id`   INT UNSIGNED          DEFAULT NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `variant_info` VARCHAR(100)          DEFAULT NULL COMMENT 'e.g. Size: M | Color: Red',
    `price`        DECIMAL(10,2) NOT NULL,
    `quantity`     INT          NOT NULL DEFAULT 1,
    `total`        DECIMAL(10,2) NOT NULL,
    CONSTRAINT `fk_oi_tenant`  FOREIGN KEY (`tenant_id`) REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_oi_order`   FOREIGN KEY (`order_id`)  REFERENCES `orders`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_oi_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_oi_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- 16. CART (server-side per session/customer)
-- ============================================================
CREATE TABLE IF NOT EXISTS `cart_items` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `tenant_id`    INT UNSIGNED NOT NULL,
    `session_id`   VARCHAR(100)          DEFAULT NULL,
    `customer_id`  INT UNSIGNED          DEFAULT NULL,
    `product_id`   INT UNSIGNED NOT NULL,
    `variant_id`   INT UNSIGNED          DEFAULT NULL,
    `quantity`     INT          NOT NULL DEFAULT 1,
    `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_cart_tenant`   FOREIGN KEY (`tenant_id`)  REFERENCES `tenants`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cart_product`  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cart_variant`  FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_cart_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
