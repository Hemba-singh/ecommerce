<?php
/**
 * Shared CMS & platform helpers for akoimart.
 */

function akoimart_ensure_columns($conn) {
	static $checked = false;
	if ($checked) {
		return;
	}
	$checked = true;

	try {
		$cols = $conn->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);
		if (!in_array('stock', $cols)) {
			$conn->exec("ALTER TABLE products ADD COLUMN stock INT(11) NOT NULL DEFAULT 25");
		}
		if (!in_array('is_featured', $cols)) {
			$conn->exec("ALTER TABLE products ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0");
		}
		if (!in_array('badge', $cols)) {
			$conn->exec("ALTER TABLE products ADD COLUMN badge VARCHAR(50) NOT NULL DEFAULT ''");
		}

		$salesCols = $conn->query("SHOW COLUMNS FROM sales")->fetchAll(PDO::FETCH_COLUMN);
		if (!in_array('status', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN status VARCHAR(30) NOT NULL DEFAULT 'Pending'");
		}
		if (!in_array('payment_method', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN payment_method VARCHAR(50) NOT NULL DEFAULT 'PayPal'");
		}
		if (!in_array('shipping_address', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN shipping_address TEXT");
		}
		if (!in_array('phone', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN phone VARCHAR(50) DEFAULT ''");
		}
		if (!in_array('notes', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN notes TEXT");
		}
		if (!in_array('pincode', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN pincode VARCHAR(20) NOT NULL DEFAULT ''");
		}
		if (!in_array('shipping_charge', $salesCols)) {
			$conn->exec("ALTER TABLE sales ADD COLUMN shipping_charge DECIMAL(10,2) NOT NULL DEFAULT 0.00");
		}

		$catCols = $conn->query("SHOW COLUMNS FROM category")->fetchAll(PDO::FETCH_COLUMN);
		if (!in_array('icon', $catCols)) {
			$conn->exec("ALTER TABLE category ADD COLUMN icon VARCHAR(255) NOT NULL DEFAULT ''");
		}

		$conn->exec("CREATE TABLE IF NOT EXISTS cms_flyers (
			id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
			section VARCHAR(30) NOT NULL DEFAULT 'top_grid',
			tag_text VARCHAR(80) NOT NULL DEFAULT '',
			tag_icon VARCHAR(50) NOT NULL DEFAULT 'fa-tag',
			title VARCHAR(150) NOT NULL,
			subtitle VARCHAR(255) NOT NULL DEFAULT '',
			cta_text VARCHAR(60) NOT NULL DEFAULT 'Shop Now',
			link_url VARCHAR(255) NOT NULL DEFAULT 'deals.php',
			image VARCHAR(255) NOT NULL DEFAULT '',
			theme VARCHAR(30) NOT NULL DEFAULT 'green',
			sort_order INT(11) NOT NULL DEFAULT 1,
			is_active TINYINT(1) NOT NULL DEFAULT 1
		) ENGINE=InnoDB DEFAULT CHARSET=latin1");

		$flyerCols = $conn->query("SHOW COLUMNS FROM cms_flyers")->fetchAll(PDO::FETCH_COLUMN);
		if (!in_array('image', $flyerCols)) {
			$conn->exec("ALTER TABLE cms_flyers ADD COLUMN image VARCHAR(255) NOT NULL DEFAULT ''");
		}
		if (!in_array('mobile_image', $flyerCols)) {
			$conn->exec("ALTER TABLE cms_flyers ADD COLUMN mobile_image VARCHAR(255) NOT NULL DEFAULT ''");
		}

		$bannerCols = $conn->query("SHOW COLUMNS FROM cms_banners")->fetchAll(PDO::FETCH_COLUMN);
		if (!in_array('mobile_image', $bannerCols)) {
			$conn->exec("ALTER TABLE cms_banners ADD COLUMN mobile_image VARCHAR(255) NOT NULL DEFAULT ''");
		}

		$flyerCount = (int)$conn->query("SELECT COUNT(*) FROM cms_flyers")->fetchColumn();
		if ($flyerCount === 0) {
			$seedFlyers = [
				['top_grid', 'Flash Sale', 'fa-tag', 'Discount Offers', 'Limited-time price drops on top electronics.', 'Shop Deals', 'deals.php?filter=sale', 'orange', 1, 1],
				['top_grid', 'Best Sellers', 'fa-laptop', 'Laptops & Notebooks', 'Work, study, and creator machines ready to ship.', 'Explore Laptops', 'category.php?category=laptops', 'green', 2, 1],
				['top_grid', 'Pro Power', 'fa-desktop', 'Gaming & Desktop PCs', 'High-performance towers built for speed.', 'Explore Desktops', 'category.php?category=desktop-pc', 'slate', 3, 1],
				['top_grid', 'Everyday Tech', 'fa-tablet', 'Tablets & 2-in-1s', 'Lightweight screens for work and entertainment.', 'Explore Tablets', 'category.php?category=tablets', 'amber', 4, 1],
				['mid_grid', 'Mobile Store', 'fa-mobile', 'Smart Phones & Accessories', 'Discover the latest smartphones with akoimart Assured warranty.', 'Shop Smart Phones', 'category.php?category=smart-phones', 'green', 1, 1],
				['mid_grid', 'Trending Now', 'fa-fire', 'Hot Picks & Value Bundles', 'Most wanted laptops, desktops, and tablets at great value.', 'View Hot Deals', 'deals.php?filter=hot', 'amber', 2, 1],
			];
			$ins = $conn->prepare("INSERT INTO cms_flyers (section, tag_text, tag_icon, title, subtitle, cta_text, link_url, theme, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
			foreach ($seedFlyers as $sf) {
				$ins->execute($sf);
			}
		}

		$bottomCount = (int)$conn->query("SELECT COUNT(*) FROM cms_flyers WHERE section = 'bottom_grid'")->fetchColumn();
		if ($bottomCount === 0) {
			$seedBottom = [
				['bottom_grid', 'Mega Clearance', 'fa-percent', 'Up to 35% Off Electronics', 'Limited stock markdowns on laptops, desktops, and tablets.', 'Grab Clearance Deals', 'deals.php?filter=sale', 'orange', 1, 1],
				['bottom_grid', 'Work From Home', 'fa-briefcase', 'Upgrade Your Workspace', 'Reliable laptops & desktop PCs built for productivity.', 'Shop Laptops', 'category.php?category=laptops', 'green', 2, 1],
				['bottom_grid', 'Mobile Upgrade', 'fa-mobile', 'Top Rated Smart Phones', 'Sleek designs, fast processors, and akoimart Assured warranty.', 'Shop Smart Phones', 'category.php?category=smart-phones', 'slate', 3, 1],
				['bottom_grid', 'Featured Picks', 'fa-star', 'Editor’s Choice Bundles', 'Handpicked best sellers with fast doorstep delivery.', 'View Featured', 'deals.php?filter=featured', 'amber', 4, 1],
			];
			$insB = $conn->prepare("INSERT INTO cms_flyers (section, tag_text, tag_icon, title, subtitle, cta_text, link_url, theme, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
			foreach ($seedBottom as $sb) {
				$insB->execute($sb);
			}
		}

		$spotCount = (int)$conn->query("SELECT COUNT(*) FROM cms_flyers WHERE section = 'spotlight'")->fetchColumn();
		if ($spotCount === 0) {
			$firstProdSlug = $conn->query("SELECT slug FROM products WHERE LOWER(badge) = 'sale' OR is_featured = 1 ORDER BY id ASC LIMIT 1")->fetchColumn();
			$spotLink = $firstProdSlug ? ('product.php?product=' . $firstProdSlug) : 'deals.php';
			$insSpot = $conn->prepare("INSERT INTO cms_flyers (section, tag_text, tag_icon, title, subtitle, cta_text, link_url, image, theme, sort_order, is_active) VALUES ('spotlight', '', 'fa-star', 'Spotlight Deal Poster', '', '', ?, '', 'green', 1, 1)");
			$insSpot->execute([$spotLink]);
		}

		$conn->exec("CREATE TABLE IF NOT EXISTS cms_notifications (
			id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
			title VARCHAR(150) NOT NULL,
			message TEXT NOT NULL,
			type VARCHAR(30) NOT NULL DEFAULT 'Offer',
			link_url VARCHAR(255) NOT NULL DEFAULT 'deals.php',
			target_user_id INT(11) NOT NULL DEFAULT 0,
			is_push TINYINT(1) NOT NULL DEFAULT 1,
			is_active TINYINT(1) NOT NULL DEFAULT 1,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
		) ENGINE=InnoDB DEFAULT CHARSET=latin1");

		$notifCount = (int)$conn->query("SELECT COUNT(*) FROM cms_notifications")->fetchColumn();
		if ($notifCount === 0) {
			$insNotif = $conn->prepare("INSERT INTO cms_notifications (title, message, type, link_url, target_user_id, is_push, is_active) VALUES (?, ?, ?, ?, 0, ?, 1)");
			$insNotif->execute(['Flash Discount Alert', 'Save on top-rated laptops, tablets, and smart phones in our Deals section.', 'Discount', 'deals.php?filter=sale', 1]);
			$insNotif->execute(['Fresh Restock', 'Popular electronics and accessories are back in stock and ready to ship.', 'Restock', 'deals.php', 0]);
		}

		$conn->exec("CREATE TABLE IF NOT EXISTS cms_shipping_zones (
			id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
			region_id INT(11) NOT NULL DEFAULT 0,
			location_name VARCHAR(100) NOT NULL,
			pincode_pattern VARCHAR(50) NOT NULL DEFAULT '*',
			shipping_charge DECIMAL(10,2) NOT NULL DEFAULT 0.00,
			free_above DECIMAL(10,2) NOT NULL DEFAULT 0.00,
			estimated_days VARCHAR(50) NOT NULL DEFAULT '3-5 Days',
			is_active TINYINT(1) NOT NULL DEFAULT 1
		) ENGINE=InnoDB DEFAULT CHARSET=latin1");

		$shipCount = (int)$conn->query("SELECT COUNT(*) FROM cms_shipping_zones")->fetchColumn();
		if ($shipCount === 0) {
			$insShip = $conn->prepare("INSERT INTO cms_shipping_zones (region_id, location_name, pincode_pattern, shipping_charge, free_above, estimated_days, is_active) VALUES (0, ?, ?, ?, ?, ?, 1)");
			$insShip->execute(['Metro Cities', '110*,400*,44600', 5.00, 100.00, '2-3 Days']);
			$insShip->execute(['Standard Delivery', '*', 10.00, 150.00, '3-5 Days']);
		}

		$homeDefaults = [
			'home_deals_title' => 'Best Deals & Discount Offers',
			'home_deals_cta' => 'View All Deals',
			'home_categories_title' => 'Shop by Category',
			'home_categories_cta' => 'All Offers',
			'home_latest_title' => 'Latest Arrivals',
			'home_latest_cta' => 'Explore',
			'home_top_sellers_title' => 'Top Selling Products',
			'home_bottom_flyers_title' => 'Featured Promotions & Posters',
			'home_bottom_flyers_cta' => 'All Promotions',
			'home_newsletter_title' => 'Get Exclusive akoimart Deals',
			'home_newsletter_subtitle' => 'Subscribe for flash sales, price drops, and new arrivals.'
		];
		$chkSetting = $conn->prepare("SELECT COUNT(*) FROM cms_settings WHERE setting_key = ?");
		$insSetting = $conn->prepare("INSERT INTO cms_settings (setting_key, setting_value) VALUES (?, ?)");
		foreach ($homeDefaults as $hk => $hv) {
			$chkSetting->execute([$hk]);
			if ((int)$chkSetting->fetchColumn() === 0) {
				$insSetting->execute([$hk, $hv]);
			}
		}
	} catch (PDOException $e) {
		// Ignore if permissions or table state prevent alter
	}
}

function akoimart_get_settings($conn) {
	$defaults = [
		'site_name' => 'akoimart',
		'site_tagline' => 'Live Easy',
		'announcement_bar' => '',
		'support_email' => 'support@akoimart.com',
		'support_phone' => '+1 (000) 000-0000',
		'store_address' => 'akoimart Online Store',
		'currency_symbol' => '₹',
		'footer_text' => 'akoimart — Live Easy. All rights reserved.',
		'facebook_url' => '#',
		'twitter_url' => '#',
		'instagram_url' => '#',
		'linkedin_url' => '#',
		'home_deals_title' => 'Best Deals & Discount Offers',
		'home_deals_cta' => 'View All Deals',
		'home_categories_title' => 'Shop by Category',
		'home_categories_cta' => 'All Offers',
		'home_latest_title' => 'Latest Arrivals',
		'home_latest_cta' => 'Explore',
		'home_top_sellers_title' => 'Top Selling Products',
		'home_bottom_flyers_title' => 'Featured Promotions & Posters',
		'home_bottom_flyers_cta' => 'All Promotions',
		'home_newsletter_title' => 'Get Exclusive akoimart Deals',
		'home_newsletter_subtitle' => 'Subscribe for flash sales, price drops, and new arrivals.',
	];

	try {
		$stmt = $conn->query("SELECT setting_key, setting_value FROM cms_settings");
		foreach ($stmt as $row) {
			$defaults[$row['setting_key']] = $row['setting_value'];
		}
	} catch (PDOException $e) {
		// Fallback to defaults if cms_settings does not exist yet
	}

	return $defaults;
}

function akoimart_get_page($conn, $slug) {
	try {
		$stmt = $conn->prepare("SELECT * FROM cms_pages WHERE slug = :slug AND is_published = 1 LIMIT 1");
		$stmt->execute(['slug' => $slug]);
		return $stmt->fetch();
	} catch (PDOException $e) {
		return false;
	}
}

function akoimart_get_published_pages($conn) {
	try {
		$stmt = $conn->query("SELECT slug, title FROM cms_pages WHERE is_published = 1 AND slug NOT IN ('about-us', 'contact-us') ORDER BY id ASC");
		return $stmt->fetchAll();
	} catch (PDOException $e) {
		return [];
	}
}

function akoimart_get_banners($conn) {
	try {
		$stmt = $conn->query("SELECT * FROM cms_banners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
		return $stmt->fetchAll();
	} catch (PDOException $e) {
		return [];
	}
}

function akoimart_get_flyers($conn, $section = null) {
	try {
		if ($section !== null) {
			$stmt = $conn->prepare("SELECT * FROM cms_flyers WHERE is_active = 1 AND section = :section ORDER BY sort_order ASC, id ASC");
			$stmt->execute(['section' => $section]);
			return $stmt->fetchAll();
		}
		$stmt = $conn->query("SELECT * FROM cms_flyers WHERE is_active = 1 ORDER BY section ASC, sort_order ASC, id ASC");
		return $stmt->fetchAll();
	} catch (PDOException $e) {
		return [];
	}
}

function akoimart_get_notifications($conn, $userId = 0, $limit = 15) {
	try {
		$limit = max(1, (int)$limit);
		$stmt = $conn->prepare("SELECT * FROM cms_notifications WHERE is_active = 1 AND (target_user_id = 0 OR target_user_id = :uid) ORDER BY created_at DESC, id DESC LIMIT {$limit}");
		$stmt->execute(['uid' => (int)$userId]);
		return $stmt->fetchAll();
	} catch (PDOException $e) {
		return [];
	}
}

function akoimart_calculate_shipping($conn, $regionId, $pincode, $subtotal) {
	$pin = trim((string)$pincode);
	$regId = (int)$regionId;
	$sub = (float)$subtotal;

	$result = [
		'matched' => false,
		'location_name' => 'Standard Delivery',
		'charge' => 0.0,
		'is_free' => true,
		'estimated_days' => '3-5 Days',
	];

	try {
		$stmt = $conn->prepare("SELECT * FROM cms_shipping_zones WHERE is_active = 1 AND (region_id = :rid OR region_id = 0) ORDER BY (region_id = :rid2) DESC, id ASC");
		$stmt->execute(['rid' => $regId, 'rid2' => $regId]);
		$zones = $stmt->fetchAll();

		$bestZone = null;
		$bestScore = -1;

		foreach ($zones as $z) {
			$patterns = array_filter(array_map('trim', explode(',', (string)$z['pincode_pattern'])));
			if (empty($patterns)) $patterns = ['*'];

			foreach ($patterns as $pat) {
				$score = -1;
				if ($pat === '*') {
					$score = ((int)$z['region_id'] === $regId) ? 2 : 1;
				} elseif ($pin !== '') {
					if (strcasecmp($pat, $pin) === 0) {
						$score = 100 + ((int)$z['region_id'] === $regId ? 10 : 0);
					} elseif (substr($pat, -1) === '*') {
						$prefix = substr($pat, 0, -1);
						if ($prefix !== '' && stripos($pin, $prefix) === 0) {
							$score = 50 + strlen($prefix) + ((int)$z['region_id'] === $regId ? 10 : 0);
						}
					}
				}
				if ($score > $bestScore) {
					$bestScore = $score;
					$bestZone = $z;
				}
			}
		}

		if ($bestZone) {
			$freeAbove = (float)$bestZone['free_above'];
			$charge = (float)$bestZone['shipping_charge'];
			$isFree = ($charge <= 0) || ($freeAbove > 0 && $sub >= $freeAbove);
			$result = [
				'matched' => true,
				'location_name' => $bestZone['location_name'],
				'charge' => $isFree ? 0.0 : $charge,
				'base_charge' => $charge,
				'free_above' => $freeAbove,
				'is_free' => $isFree,
				'estimated_days' => $bestZone['estimated_days'] ?: '3-5 Days',
			];
		}
	} catch (PDOException $e) {
		// fallback
	}

	return $result;
}

function akoimart_status_badge($status) {
	$s = strtolower(trim((string)$status));
	$map = [
		'pending' => 'label-warning',
		'processing' => 'label-info',
		'shipped' => 'label-primary',
		'delivered' => 'label-success',
		'cancelled' => 'label-danger',
	];
	$cls = isset($map[$s]) ? $map[$s] : 'label-default';
	$label = $status ? htmlspecialchars($status) : 'Pending';
	return "<span class='label {$cls}'>{$label}</span>";
}
?>
