-- akoimart Ecommerce + CMS Upgrade Migration

CREATE TABLE IF NOT EXISTS `cms_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `cms_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'akoimart'),
('site_tagline', 'Live Easy'),
('announcement_bar', 'Welcome to akoimart! Free shipping on orders over $100.'),
('support_email', 'support@akoimart.com'),
('support_phone', '+1 (000) 000-0000'),
('store_address', 'akoimart Online Store'),
('currency_symbol', '$'),
('footer_text', 'akoimart — Live Easy. All rights reserved.'),
('facebook_url', '#'),
('twitter_url', '#'),
('instagram_url', '#'),
('linkedin_url', '#')
ON DUPLICATE KEY UPDATE `setting_key` = VALUES(`setting_key`);

CREATE TABLE IF NOT EXISTS `cms_banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(255) DEFAULT '',
  `image` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT 'index.php',
  `button_text` varchar(60) DEFAULT 'Shop Now',
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `cms_banners` (`id`, `title`, `subtitle`, `image`, `link_url`, `button_text`, `sort_order`, `is_active`)
SELECT 1, 'akoimart Tech & Essentials', 'Discover top-rated laptops, tablets, smartphones, and accessories.', 'banner1.png', '#featured-products', 'Shop Now', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM `cms_banners`);

CREATE TABLE IF NOT EXISTS `cms_pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(150) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` longtext NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `cms_pages` (`slug`, `title`, `content`, `is_published`) VALUES
('about-us', 'About akoimart', '<p class="lead">Welcome to <strong>akoimart</strong> — your trusted destination for quality tech, electronics, and everyday essentials.</p><p>At akoimart, we are committed to bringing you carefully curated products at competitive prices, backed by reliable customer support and a seamless online shopping experience.</p><h4><strong>Why Shop With akoimart?</strong></h4><ul><li><strong>Curated Selection:</strong> Laptops, desktops, tablets, smartphones, and accessories from trusted brands.</li><li><strong>Secure Checkout:</strong> Safe and convenient ordering with transparent order tracking in your profile.</li><li><strong>Customer-First Support:</strong> Dedicated assistance before and after your purchase.</li></ul>', 1),
('contact-us', 'Contact akoimart', '<p class="lead">Have a question about an order, product availability, or support? Send us a message below or reach out using our contact details.</p>', 1),
('privacy-policy', 'Privacy Policy', '<p>Your privacy is important to <strong>akoimart</strong>. We only collect information necessary to process your orders and improve your shopping experience.</p>', 1),
('terms-and-conditions', 'Terms & Conditions', '<p>By using <strong>akoimart</strong>, you agree to our standard ordering, shipping, and return policies.</p>', 1)
ON DUPLICATE KEY UPDATE `slug` = VALUES(`slug`);

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(200) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
