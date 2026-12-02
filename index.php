<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>
	 
	  <div class="content-wrapper">
	    <div class="container" style="padding-top: 15px;">

	        <?php
	        	if(isset($_SESSION['error'])){
	        		echo "
	        			<div class='alert alert-danger alert-dismissible'>
	        				<button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
	        				".$_SESSION['error']."
	        			</div>
	        		";
	        		unset($_SESSION['error']);
	        	}

	        	$conn = $pdo->open();
	        	$banners = akoimart_get_banners($conn);
	        	if(empty($banners)){
	        		$banners = [[
	        			'title' => htmlspecialchars($cms['site_name'] ?? 'akoimart'),
	        			'subtitle' => htmlspecialchars($cms['site_tagline'] ?? 'Live Easy'),
	        			'image' => 'banner1.png',
	        			'link_url' => '#featured-products',
	        			'button_text' => 'Shop Now'
	        		]];
	        	}
	        	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');
	        ?>

	        <!-- Full-Width Hero Carousel -->
	        <div class="fk-section" style="overflow:hidden;">
	        	<div id="carousel-example-generic" class="carousel slide" data-ride="carousel" data-interval="4000">
	                <ol class="carousel-indicators">
	                  <?php foreach($banners as $idx => $b): ?>
	                  <li data-target="#carousel-example-generic" data-slide-to="<?php echo $idx; ?>" class="<?php echo $idx === 0 ? 'active' : ''; ?>"></li>
	                  <?php endforeach; ?>
	                </ol>
	                <div class="carousel-inner">
	                  <?php foreach($banners as $idx => $b): ?>
	                  <div class="item <?php echo $idx === 0 ? 'active' : ''; ?>">
	                    <a href="<?php echo htmlspecialchars($b['link_url'] ?: '#featured-products'); ?>" aria-label="<?php echo htmlspecialchars($b['title'] ?? 'Banner'); ?>" style="display:block;">
	                      <picture>
	                        <?php if(!empty($b['mobile_image'])): ?>
	                        <source media="(max-width: 767px)" srcset="images/<?php echo htmlspecialchars($b['mobile_image']); ?>">
	                        <?php endif; ?>
	                        <img src="images/<?php echo htmlspecialchars($b['image']); ?>" alt="<?php echo htmlspecialchars($b['title']); ?>" style="width:100%; max-height:420px; object-fit:cover;">
	                      </picture>
	                    </a>
	                  </div>
	                  <?php endforeach; ?>
	                </div>
	                <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
	                  <span class="fa fa-angle-left"></span>
	                </a>
	                <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
	                  <span class="fa fa-angle-right"></span>
	                </a>
	            </div>
	        </div>

	        <?php
	        	function render_ako_poster($conn, $fl, $wide = false) {
	        		$allowedThemes = ['green', 'orange', 'slate', 'amber'];
	        		$theme = in_array($fl['theme'], $allowedThemes, true) ? $fl['theme'] : 'green';
	        		$cls = 'ako-flyer ako-flyer--' . $theme . ($wide ? ' ako-flyer--wide' : '');
	        		$imgSrc = '';
	        		$isContain = false;

	        		if (!empty($fl['image'])) {
	        			$imgSrc = 'images/' . $fl['image'];
	        		} else {
	        			$link = $fl['link_url'] ?? '';
	        			if (preg_match('/category=([^&]+)/', $link, $m)) {
	        				$stmtP = $conn->prepare("SELECT products.photo FROM products LEFT JOIN category ON category.id = products.category_id WHERE category.cat_slug = :slug AND products.photo != '' ORDER BY products.id DESC LIMIT 1");
	        				$stmtP->execute(['slug' => urldecode($m[1])]);
	        				$ph = $stmtP->fetchColumn();
	        				if ($ph) { $imgSrc = 'images/' . $ph; $isContain = true; }
	        			} elseif (preg_match('/product=([^&]+)/', $link, $m)) {
	        				$stmtP = $conn->prepare("SELECT photo FROM products WHERE slug = :slug AND photo != '' LIMIT 1");
	        				$stmtP->execute(['slug' => urldecode($m[1])]);
	        				$ph = $stmtP->fetchColumn();
	        				if ($ph) { $imgSrc = 'images/' . $ph; $isContain = true; }
	        			}
	        			if ($imgSrc === '') {
	        				$stmtP = $conn->query("SELECT photo FROM products WHERE photo != '' ORDER BY id DESC LIMIT 1");
	        				$ph = $stmtP ? $stmtP->fetchColumn() : '';
	        				if ($ph) { $imgSrc = 'images/' . $ph; $isContain = true; }
	        			}
	        		}
	        		$imgClass = $isContain ? 'ako-flyer-img--contain' : 'ako-flyer-img';
	        		echo "<a href='".htmlspecialchars($fl['link_url'])."' class='{$cls}' aria-label='".htmlspecialchars($fl['title'])."'>";
	        		if ($imgSrc !== '') {
	        			echo "<picture style='width:100%; height:100%; display:block;'>";
	        			if (!empty($fl['mobile_image'])) {
	        				echo "<source media='(max-width: 767px)' srcset='images/".htmlspecialchars($fl['mobile_image'])."'>";
	        			}
	        			echo "<img src='".htmlspecialchars($imgSrc)."' alt='".htmlspecialchars($fl['title'])."' class='{$imgClass}'>";
	        			echo "</picture>";
	        		}
	        		echo "</a>";
	        	}
	        ?>

	        <!-- Promotional Category & Offer Posters (CMS-Managed Horizontal Auto-Slideshow) -->
	        <?php $topFlyers = akoimart_get_flyers($conn, 'top_grid'); ?>
	        <?php if (!empty($topFlyers)): ?>
	        <div class="ako-slider-wrap">
	        	<button type="button" class="ako-slider-nav ako-slider-nav--prev" data-slider-prev="topFlyerTrack" aria-label="Previous flyers"><i class="fa fa-chevron-left"></i></button>
	        	<div class="ako-slider-track" id="topFlyerTrack" data-autoscroll="4200">
		        	<?php foreach ($topFlyers as $fl) { render_ako_poster($conn, $fl, false); } ?>
	        	</div>
	        	<button type="button" class="ako-slider-nav ako-slider-nav--next" data-slider-next="topFlyerTrack" aria-label="Next flyers"><i class="fa fa-chevron-right"></i></button>
	        </div>
	        <?php endif; ?>

	        <?php
	        	function render_fk_grid($rows, $currency) {
	        		echo "<div class='row' style='padding: 15px 15px 0;'>";
	        		foreach ($rows as $row) {
					    $image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
					    $badgeHtml = '';
					    if (!empty($row['badge'])) {
					    	$bClass = (strtolower($row['badge']) === 'sale') ? 'label-danger' : ((strtolower($row['badge']) === 'new') ? 'label-success' : 'label-warning');
					    	$badgeHtml = "<span class='label {$bClass} akoimart-badge'>".htmlspecialchars($row['badge'])."</span>";
					    }
					    $stock = isset($row['stock']) ? (int)$row['stock'] : 25;
					    $stockHtml = ($stock > 0) ? "<span class='text-success' style='font-size:12px;'>In Stock</span>" : "<span class='text-danger' style='font-size:12px;'>Out of Stock</span>";
       					echo "
       						<div class='col-md-3 col-sm-6 col-xs-6'>
       							<div class='fk-card'>
       								".$badgeHtml."
       								<div class='fk-card-img'>
       									<a href='product.php?product=".$row['slug']."'><img src='".$image."' alt='".htmlspecialchars($row['name'])."'></a>
       								</div>
       								<div>
       									<a href='product.php?product=".$row['slug']."' class='fk-card-title'>".$row['name']."</a>
       									<div>
       										<span class='fk-price'>".$currency." ".number_format($row['price'], 2)."</span>
       										<span class='fk-assured'><i class='fa fa-shield'></i> Assured</span>
       									</div>
       									<div style='margin-top:4px;'>".$stockHtml."</div>
       								</div>
       							</div>
       						</div>
       					";
					}
					echo "</div>";
	        	}
	        ?>

	        <!-- Best Deals & Discount Offers -->
	        <div class="fk-section" id="featured-products">
	        	<div class="fk-section-header">
	        		<h2 class="fk-section-title"><i class="fa fa-bolt" style="color:var(--ako-cta-buy);"></i> <?php echo htmlspecialchars($cms['home_deals_title'] ?? 'Best Deals & Discount Offers'); ?></h2>
	        		<a href="deals.php" class="btn fk-view-all"><?php echo htmlspecialchars($cms['home_deals_cta'] ?? 'View All Deals'); ?></a>
	        	</div>
	        	<?php
	        		try{
					    $stmt = $conn->prepare("SELECT * FROM products WHERE is_featured = 1 OR badge IN ('Sale','Hot') ORDER BY id DESC LIMIT 8");
					    $stmt->execute();
					    $featured = $stmt->fetchAll();
					    if (!empty($featured)) {
					    	render_fk_grid($featured, $currency);
					    } else {
					    	echo "<div style='padding:20px;'><p class='text-muted'>No featured deals yet.</p></div>";
					    }
					}
					catch(PDOException $e){
						echo "<div style='padding:20px;'>".$e->getMessage()."</div>";
					}
	        	?>
	        </div>

	        <?php
	        	// Spotlight Banner Poster (CMS-Managed, above Shop by Category)
	        	$spotFlyers = akoimart_get_flyers($conn, 'spotlight');
	        	foreach ($spotFlyers as $sp):
	        		$spTheme = in_array($sp['theme'], ['green', 'orange', 'slate', 'amber'], true) ? $sp['theme'] : 'green';
	        		$spImg = '';
	        		$spContain = false;
	        		if (!empty($sp['image'])) {
	        			$spImg = 'images/' . $sp['image'];
	        		} else {
	        			$spLink = $sp['link_url'] ?? '';
	        			if (preg_match('/product=([^&]+)/', $spLink, $m)) {
	        				$stmtSpP = $conn->prepare("SELECT photo FROM products WHERE slug = :slug AND photo != '' LIMIT 1");
	        				$stmtSpP->execute(['slug' => urldecode($m[1])]);
	        				$ph = $stmtSpP->fetchColumn();
	        				if ($ph) { $spImg = 'images/' . $ph; $spContain = true; }
	        			} elseif (preg_match('/category=([^&]+)/', $spLink, $m)) {
	        				$stmtSpP = $conn->prepare("SELECT products.photo FROM products LEFT JOIN category ON category.id = products.category_id WHERE category.cat_slug = :slug AND products.photo != '' ORDER BY products.id DESC LIMIT 1");
	        				$stmtSpP->execute(['slug' => urldecode($m[1])]);
	        				$ph = $stmtSpP->fetchColumn();
	        				if ($ph) { $spImg = 'images/' . $ph; $spContain = true; }
	        			}
	        			if ($spImg === '') {
	        				$ph = $conn->query("SELECT photo FROM products WHERE photo != '' ORDER BY id ASC LIMIT 1")->fetchColumn();
	        				if ($ph) { $spImg = 'images/' . $ph; $spContain = true; }
	        			}
	        		}
	        ?>
	        <a href="<?php echo htmlspecialchars($sp['link_url']); ?>" class="ako-flyer ako-spotlight-poster ako-flyer--<?php echo $spTheme; ?>" aria-label="<?php echo htmlspecialchars($sp['title']); ?>">
	        	<?php if ($spImg !== ''): ?>
	        	<picture style="width:100%; height:100%; display:block;">
	        		<?php if (!empty($sp['mobile_image'])): ?>
	        		<source media="(max-width: 767px)" srcset="images/<?php echo htmlspecialchars($sp['mobile_image']); ?>">
	        		<?php endif; ?>
	        		<img src="<?php echo htmlspecialchars($spImg); ?>" alt="<?php echo htmlspecialchars($sp['title']); ?>" class="<?php echo $spContain ? 'ako-flyer-img--contain' : 'ako-flyer-img'; ?>">
	        	</picture>
	        	<?php endif; ?>
	        </a>
	        <?php endforeach; ?>

	        <!-- Middle Scrollable Product Categories -->
	        <?php
	        	$midCats = [];
	        	try {
	        		$stmtMidCat = $conn->query("SELECT category.id, category.name, category.cat_slug, category.icon, COUNT(products.id) AS prod_count, (SELECT p.photo FROM products p WHERE p.category_id = category.id AND p.photo != '' ORDER BY p.id DESC LIMIT 1) AS sample_photo FROM category LEFT JOIN products ON products.category_id = category.id GROUP BY category.id ORDER BY category.id ASC");
	        		$midCats = $stmtMidCat->fetchAll();
	        	} catch (PDOException $e) {
	        		$midCats = [];
	        	}
	        	if (!empty($midCats)):
	        		$catIcons = [
	        			'laptops' => 'fa-laptop',
	        			'desktop-pc' => 'fa-desktop',
	        			'tablets' => 'fa-tablet',
	        			'smart-phones' => 'fa-mobile',
	        		];
	        ?>
	        <div class="fk-section">
	        	<div class="fk-section-header">
	        		<h2 class="fk-section-title"><i class="fa fa-th-large" style="color:var(--ako-primary);"></i> <?php echo htmlspecialchars($cms['home_categories_title'] ?? 'Shop by Category'); ?></h2>
	        		<a href="deals.php" class="btn fk-view-all"><?php echo htmlspecialchars($cms['home_categories_cta'] ?? 'All Offers'); ?></a>
	        	</div>
	        	<div style="padding: 16px 20px;">
	        		<div class="ako-slider-wrap" style="margin-bottom:0;">
	        			<button type="button" class="ako-slider-nav ako-slider-nav--prev" data-slider-prev="midCatTrack" aria-label="Scroll categories left"><i class="fa fa-chevron-left"></i></button>
	        			<div class="ako-slider-track" id="midCatTrack" data-autoscroll="5000">
	        				<?php foreach ($midCats as $mc):
	        					$mcIcon = $catIcons[$mc['cat_slug']] ?? 'fa-tags';
	        					$hasCustomIcon = !empty($mc['icon']);
	        					$hasSamplePhoto = !empty($mc['sample_photo']);
	        				?>
	        				<a href="category.php?category=<?php echo urlencode($mc['cat_slug']); ?>" class="ako-cat-tile">
	        					<div class="ako-cat-tile-stage">
	        						<?php if($hasCustomIcon): ?>
	        							<img src="images/<?php echo htmlspecialchars($mc['icon']); ?>" alt="<?php echo htmlspecialchars($mc['name']); ?>" loading="lazy">
	        						<?php elseif($hasSamplePhoto): ?>
	        							<img src="images/<?php echo htmlspecialchars($mc['sample_photo']); ?>" alt="<?php echo htmlspecialchars($mc['name']); ?>" loading="lazy">
	        							<span class="ako-cat-tile-badge"><i class="fa <?php echo $mcIcon; ?>"></i></span>
	        						<?php else: ?>
	        							<span class="ako-cat-tile-icon"><i class="fa <?php echo $mcIcon; ?>"></i></span>
	        						<?php endif; ?>
	        					</div>
	        					<div class="ako-cat-tile-body">
	        						<div>
	        							<h4><?php echo htmlspecialchars($mc['name']); ?></h4>
	        							<span class="ako-cat-tile-count"><?php echo (int)$mc['prod_count']; ?> Products</span>
	        						</div>
	        						<span class="ako-cat-tile-arrow"><i class="fa fa-angle-right"></i></span>
	        					</div>
	        				</a>
	        				<?php endforeach; ?>
	        			</div>
	        			<button type="button" class="ako-slider-nav ako-slider-nav--next" data-slider-next="midCatTrack" aria-label="Scroll categories right"><i class="fa fa-chevron-right"></i></button>
	        		</div>
	        	</div>
	        </div>
	        <?php endif; ?>

	        <!-- Two-Column Category Redirect Posters (CMS-Managed Horizontal Auto-Slideshow) -->
	        <?php $midFlyers = akoimart_get_flyers($conn, 'mid_grid'); ?>
	        <?php if (!empty($midFlyers)): ?>
	        <div class="ako-slider-wrap">
	        	<button type="button" class="ako-slider-nav ako-slider-nav--prev" data-slider-prev="midFlyerTrack" aria-label="Previous posters"><i class="fa fa-chevron-left"></i></button>
	        	<div class="ako-slider-track" id="midFlyerTrack" data-autoscroll="4600">
		        	<?php foreach ($midFlyers as $fl) { render_ako_poster($conn, $fl, true); } ?>
	        	</div>
	        	<button type="button" class="ako-slider-nav ako-slider-nav--next" data-slider-next="midFlyerTrack" aria-label="Next posters"><i class="fa fa-chevron-right"></i></button>
	        </div>
	        <?php endif; ?>

	        <!-- Latest Arrivals -->
	        <div class="fk-section">
	        	<div class="fk-section-header">
	        		<h2 class="fk-section-title"><?php echo htmlspecialchars($cms['home_latest_title'] ?? 'Latest Arrivals'); ?></h2>
	        		<a href="category.php?category=smart-phones" class="btn fk-view-all"><?php echo htmlspecialchars($cms['home_latest_cta'] ?? 'Explore'); ?></a>
	        	</div>
	        	<?php
	        		try{
					    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 8");
					    $stmt->execute();
					    $latest = $stmt->fetchAll();
					    if (!empty($latest)) {
					    	render_fk_grid($latest, $currency);
					    }
					}
					catch(PDOException $e){
						echo "<div style='padding:20px;'>".$e->getMessage()."</div>";
					}
	        	?>
	        </div>

	        <?php
	        	$month = date('m');
	        	try{
				    $stmt = $conn->prepare("SELECT *, SUM(quantity) AS total_qty FROM details LEFT JOIN sales ON sales.id=details.sales_id LEFT JOIN products ON products.id=details.product_id WHERE MONTH(sales_date) = '$month' GROUP BY details.product_id ORDER BY total_qty DESC LIMIT 4");
				    $stmt->execute();
				    $topSellers = $stmt->fetchAll();
				    if (!empty($topSellers)) {
				    	echo "<div class='fk-section'><div class='fk-section-header'><h2 class='fk-section-title'>".htmlspecialchars($cms['home_top_sellers_title'] ?? 'Top Selling Products')."</h2></div>";
				    	render_fk_grid($topSellers, $currency);
				    	echo "</div>";
				    }
				}
				catch(PDOException $e){
					// ignore
				}
	        ?>

	        <!-- Bottom Promotional Posters & Mega Offers (After Top Selling Products, CMS-Managed) -->
	        <?php $bottomFlyers = akoimart_get_flyers($conn, 'bottom_grid'); ?>
	        <?php if (!empty($bottomFlyers)): ?>
	        <div class="fk-section" style="padding: 18px 20px 14px;">
	        	<div class="fk-section-header" style="padding: 0 0 14px; margin-bottom: 16px;">
	        		<h2 class="fk-section-title"><i class="fa fa-bullhorn" style="color:var(--ako-cta-buy);"></i> <?php echo htmlspecialchars($cms['home_bottom_flyers_title'] ?? 'Featured Promotions & Posters'); ?></h2>
	        		<a href="deals.php" class="btn fk-view-all"><?php echo htmlspecialchars($cms['home_bottom_flyers_cta'] ?? 'All Promotions'); ?></a>
	        	</div>
	        	<div class="ako-slider-wrap" style="margin-bottom:0;">
	        		<button type="button" class="ako-slider-nav ako-slider-nav--prev" data-slider-prev="bottomFlyerTrack" aria-label="Previous promotions"><i class="fa fa-chevron-left"></i></button>
	        		<div class="ako-slider-track" id="bottomFlyerTrack" data-autoscroll="4800">
		        		<?php foreach ($bottomFlyers as $fl) { render_ako_poster($conn, $fl, false); } ?>
	        		</div>
	        		<button type="button" class="ako-slider-nav ako-slider-nav--next" data-slider-next="bottomFlyerTrack" aria-label="Next promotions"><i class="fa fa-chevron-right"></i></button>
	        	</div>
	        </div>
	        <?php endif; ?>
	        <?php $pdo->close(); ?>

	        <!-- Newsletter & Trust Strip -->
	        <div class="fk-section" style="padding: 24px;">
	        	<div class="row">
	        		<div class="col-md-6">
	        			<h4 style="margin-top:0; font-weight:700; color:var(--ako-ink);"><i class="fa fa-envelope-o" style="color:var(--ako-primary);"></i> <?php echo htmlspecialchars($cms['home_newsletter_title'] ?? 'Get Exclusive akoimart Deals'); ?></h4>
	        			<p style="color:var(--ako-muted); margin-bottom:12px;"><?php echo htmlspecialchars($cms['home_newsletter_subtitle'] ?? 'Subscribe for flash sales, price drops, and new arrivals.'); ?></p>
	        			<form method="POST" action="subscribe.php" class="form-inline">
	        				<div class="input-group" style="width:100%; max-width:400px;">
	        					<input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
	        					<span class="input-group-btn">
	        						<button type="submit" name="subscribe" class="btn fk-btn-primary">Subscribe</button>
	        					</span>
	        				</div>
	        			</form>
	        		</div>
	        		<div class="col-md-6" style="padding-top:10px;">
	        			<div class="row text-center">
	        				<div class="col-xs-4">
	        					<span class="fk-trust-icon"><i class="fa fa-shield"></i></span><br>
	        					<small><b>100% Genuine</b></small>
	        				</div>
	        				<div class="col-xs-4">
	        					<span class="fk-trust-icon"><i class="fa fa-truck"></i></span><br>
	        					<small><b>Fast Delivery</b></small>
	        				</div>
	        				<div class="col-xs-4">
	        					<span class="fk-trust-icon"><i class="fa fa-headphones"></i></span><br>
	        					<small><b>24x7 Support</b></small>
	        				</div>
	        			</div>
	        		</div>
	        	</div>
	        </div>

	    </div>
	  </div>
  
  	<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/scripts.php'; ?>
<script>
(function(){
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function stepTrack(track, dir) {
    if (!track) return;
    var step = Math.max(260, Math.round(track.clientWidth * 0.65));
    if (dir > 0 && track.scrollLeft + track.clientWidth >= track.scrollWidth - 8) {
      track.scrollTo({ left: 0, behavior: 'smooth' });
    } else if (dir < 0 && track.scrollLeft <= 4) {
      track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
    } else {
      track.scrollBy({ left: dir * step, behavior: 'smooth' });
    }
  }
  document.querySelectorAll('[data-slider-prev]').forEach(function(btn){
    btn.addEventListener('click', function(){
      stepTrack(document.getElementById(btn.getAttribute('data-slider-prev')), -1);
    });
  });
  document.querySelectorAll('[data-slider-next]').forEach(function(btn){
    btn.addEventListener('click', function(){
      stepTrack(document.getElementById(btn.getAttribute('data-slider-next')), 1);
    });
  });
  if (!reduceMotion) {
    document.querySelectorAll('.ako-slider-track[data-autoscroll]').forEach(function(track){
      var ms = parseInt(track.getAttribute('data-autoscroll'), 10) || 4500;
      var paused = false;
      track.addEventListener('mouseenter', function(){ paused = true; });
      track.addEventListener('mouseleave', function(){ paused = false; });
      track.addEventListener('touchstart', function(){ paused = true; }, { passive: true });
      track.addEventListener('touchend', function(){ paused = false; }, { passive: true });
      setInterval(function(){
        if (!paused && track.scrollWidth > track.clientWidth + 10) {
          stepTrack(track, 1);
        }
      }, ms);
    });
  }
})();
</script>
</body>
</html>
