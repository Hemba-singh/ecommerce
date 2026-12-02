<?php include 'includes/session.php'; ?>
<?php
	$filter = $_GET['filter'] ?? 'all';
	$sort = $_GET['sort'] ?? 'newest';
	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');

	$where = "(badge IN ('Sale', 'Hot', 'New') OR is_featured = 1)";
	if ($filter === 'sale') {
		$where = "LOWER(badge) = 'sale'";
	} elseif ($filter === 'hot') {
		$where = "LOWER(badge) = 'hot'";
	} elseif ($filter === 'featured') {
		$where = "is_featured = 1";
	}

	$orderBy = 'ORDER BY id DESC';
	if ($sort === 'price_asc') $orderBy = 'ORDER BY price ASC';
	elseif ($sort === 'price_desc') $orderBy = 'ORDER BY price DESC';
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>

	<div class="content-wrapper">
		<div class="container" style="padding-top: 15px;">

			<!-- Deals Hero Flyer -->
			<div class="ako-spotlight-flyer" style="margin-bottom: 18px;">
				<div>
					<span class="ako-flyer-tag"><i class="fa fa-bolt"></i> Limited Time Offers</span>
					<h1 style="margin: 8px 0 6px; font-size: 26px; font-weight: 800; color: #fff;">Best Deals &amp; Discount Offers</h1>
					<p style="margin: 0; color: rgba(255,255,255,0.88); font-size: 14px;">Save on top-rated laptops, desktops, tablets, and smart phones with <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?> Assured quality.</p>
				</div>
				<div>
					<a href="category.php?category=laptops" class="btn fk-btn-buy" style="padding: 10px 20px;">Explore Laptops</a>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-3">
					<div class="fk-section" style="padding:15px;">
						<h4 style="margin-top:0; font-weight:700; border-bottom:1px solid var(--ako-border); padding-bottom:10px;">Offer Type</h4>
						<ul class="nav nav-pills nav-stacked" style="margin-bottom: 18px;">
							<li class="<?php echo $filter === 'all' ? 'active' : ''; ?>"><a href="deals.php?filter=all&sort=<?php echo urlencode($sort); ?>">All Offers</a></li>
							<li class="<?php echo $filter === 'sale' ? 'active' : ''; ?>"><a href="deals.php?filter=sale&sort=<?php echo urlencode($sort); ?>">Discount Sale</a></li>
							<li class="<?php echo $filter === 'hot' ? 'active' : ''; ?>"><a href="deals.php?filter=hot&sort=<?php echo urlencode($sort); ?>">Hot Deals</a></li>
							<li class="<?php echo $filter === 'featured' ? 'active' : ''; ?>"><a href="deals.php?filter=featured&sort=<?php echo urlencode($sort); ?>">Featured Picks</a></li>
						</ul>

						<h4 style="margin-top:0; font-weight:700; border-bottom:1px solid var(--ako-border); padding-bottom:10px;">Sort By</h4>
						<ul class="nav nav-pills nav-stacked">
							<li class="<?php echo $sort === 'newest' ? 'active' : ''; ?>"><a href="deals.php?filter=<?php echo urlencode($filter); ?>&sort=newest">Newest First</a></li>
							<li class="<?php echo $sort === 'price_asc' ? 'active' : ''; ?>"><a href="deals.php?filter=<?php echo urlencode($filter); ?>&sort=price_asc">Price -- Low to High</a></li>
							<li class="<?php echo $sort === 'price_desc' ? 'active' : ''; ?>"><a href="deals.php?filter=<?php echo urlencode($filter); ?>&sort=price_desc">Price -- High to Low</a></li>
						</ul>
					</div>
					<?php include 'includes/sidebar.php'; ?>
				</div>

				<div class="col-sm-9">
					<div class="fk-section">
						<div class="fk-section-header">
							<h2 class="fk-section-title">
								<?php
									if ($filter === 'sale') echo 'Discount Sale Items';
									elseif ($filter === 'hot') echo 'Hot Deals';
									elseif ($filter === 'featured') echo 'Featured Picks';
									else echo 'All Best Deals';
								?>
							</h2>
						</div>
						<div class="row" style="padding: 15px 15px 0;">
						<?php
							$conn = $pdo->open();
							try {
								$stmt = $conn->prepare("SELECT * FROM products WHERE $where $orderBy");
								$stmt->execute();
								$rows = $stmt->fetchAll();
								if (empty($rows)) {
									echo "<div class='col-xs-12' style='padding-bottom:20px;'><p class='text-muted'>No deals match this filter right now.</p></div>";
								}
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
										<div class='col-md-4 col-sm-6 col-xs-6'>
											<div class='fk-card'>
												".$badgeHtml."
												<div class='fk-card-img'>
													<a href='product.php?product=".$row['slug']."'><img src='".$image."' alt='".htmlspecialchars($row['name'])."' loading='lazy'></a>
												</div>
												<div>
													<a href='product.php?product=".$row['slug']."' class='fk-card-title'>".htmlspecialchars($row['name'])."</a>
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
							} catch (PDOException $e) {
								echo "<div class='col-xs-12'><p class='text-danger'>".$e->getMessage()."</p></div>";
							}
							$pdo->close();
						?>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>

	<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/scripts.php'; ?>
</body>
</html>
