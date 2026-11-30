<?php include 'includes/session.php'; ?>
<?php
	$conn = $pdo->open();

	$slug = $_GET['product'] ?? '';

	try{
	    $stmt = $conn->prepare("SELECT *, products.name AS prodname, category.name AS catname, products.id AS prodid FROM products LEFT JOIN category ON category.id=products.category_id WHERE slug = :slug");
	    $stmt->execute(['slug' => $slug]);
	    $product = $stmt->fetch();
	}
	catch(PDOException $e){
		echo "There is some problem in connection: " . $e->getMessage();
	}

	if ($product) {
		$now = date('Y-m-d');
		if($product['date_view'] == $now){
			$stmt = $conn->prepare("UPDATE products SET counter=counter+1 WHERE id=:id");
			$stmt->execute(['id'=>$product['prodid']]);
		}
		else{
			$stmt = $conn->prepare("UPDATE products SET counter=1, date_view=:now WHERE id=:id");
			$stmt->execute(['id'=>$product['prodid'], 'now'=>$now]);
		}
	}
	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue layout-top-nav">
<script>
(function(d, s, id) {
	var js, fjs = d.getElementsByTagName(s)[0];
	if (d.getElementById(id)) return;
	js = d.createElement(s); js.id = id;
	js.src = 'https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.12';
	fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));
</script>
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>
	 
	  <div class="content-wrapper">
	    <div class="container" style="padding-top: 15px;">

	        <div class="callout" id="callout" style="display:none">
	        	<button type="button" class="close"><span aria-hidden="true">&times;</span></button>
	        	<span class="message"></span>
	        </div>

	        <?php if($product): ?>
	        <div class="fk-section" style="padding: 25px;">
		        <div class="row">
		        	<div class="col-md-5 text-center">
		        		<div class="ako-product-stage">
		        			<img src="<?php echo (!empty($product['photo'])) ? 'images/'.$product['photo'] : 'images/noimage.jpg'; ?>" style="max-height:360px; max-width:100%; object-fit:contain;" class="zoom" data-magnify-src="images/large-<?php echo $product['photo']; ?>">
		        		</div>
		        		<form id="productForm">
		        			<input type="hidden" value="<?php echo $product['prodid']; ?>" name="id">
		        			<div class="row" style="margin-bottom: 15px;">
		        				<div class="col-xs-8 col-xs-offset-2 col-sm-6 col-sm-offset-3">
		        					<label for="quantity" style="font-size:12px; color:var(--ako-muted); font-weight:600; display:block; margin-bottom:6px;">Quantity</label>
		        					<div class="input-group">
		        						<span class="input-group-btn">
		        							<button type="button" id="minus" class="btn btn-default"><i class="fa fa-minus"></i></button>
		        						</span>
		        						<input type="text" name="quantity" id="quantity" class="form-control text-center" value="1">
		        						<span class="input-group-btn">
		        							<button type="button" id="add" class="btn btn-default"><i class="fa fa-plus"></i></button>
		        						</span>
		        					</div>
		        				</div>
		        			</div>
		        			<div class="row">
		        				<div class="col-xs-6">
		        					<button type="submit" class="btn btn-lg btn-block fk-btn-cart"><i class="fa fa-shopping-cart"></i> Add to Cart</button>
		        				</div>
		        				<div class="col-xs-6">
		        					<button type="button" id="buyNowBtn" class="btn btn-lg btn-block fk-btn-buy"><i class="fa fa-bolt"></i> Buy Now</button>
		        				</div>
		        			</div>
		        		</form>
		        	</div>

		        	<div class="col-md-7 ako-product-info">
		        		<ol class="breadcrumb" style="background:transparent; padding:0; margin-bottom:10px; font-size:13px;">
		        			<li><a href="index.php" style="color:var(--ako-primary);">Home</a></li>
		        			<li><a href="category.php?category=<?php echo urlencode($product['cat_slug']); ?>" style="color:var(--ako-primary);"><?php echo htmlspecialchars($product['catname']); ?></a></li>
		        			<li class="active"><?php echo htmlspecialchars($product['prodname']); ?></li>
		        		</ol>

		        		<h1 class="ako-product-title"><?php echo htmlspecialchars($product['prodname']); ?></h1>

		        		<div style="margin: 10px 0; display:flex; align-items:center; flex-wrap:wrap; gap:8px;">
		        			<?php if(!empty($product['badge'])): ?>
		        				<span class="label label-warning" style="padding:4px 8px;"><?php echo htmlspecialchars($product['badge']); ?></span>
		        			<?php endif; ?>
		        			<span class="fk-assured" style="margin-left:0;"><i class="fa fa-shield"></i> <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?> Assured</span>
		        			<?php if(!empty($product['counter'])): ?>
		        				<span style="font-size:12px; color:var(--ako-muted);"><i class="fa fa-eye"></i> <?php echo (int)$product['counter']; ?> viewed today</span>
		        			<?php endif; ?>
		        		</div>

		        		<div class="ako-product-price">
		        			<?php echo $currency . ' ' . number_format($product['price'], 2); ?>
		        		</div>

		        		<?php $stock = isset($product['stock']) ? (int)$product['stock'] : 25; ?>
		        		<p style="font-size:14px;">
		        			<b>Availability:</b>
		        			<?php if($stock > 0 && $stock <= 10): ?>
		        				<span class="text-warning"><b>Only <?php echo $stock; ?> left in stock</b> — order soon</span>
		        			<?php elseif($stock > 0): ?>
		        				<span class="text-success"><b>In Stock</b> (<?php echo $stock; ?> available)</span>
		        			<?php else: ?>
		        				<span class="text-danger"><b>Out of Stock</b></span>
		        			<?php endif; ?>
		        		</p>

		        		<div class="ako-product-highlights">
		        			<p><i class="fa fa-truck" style="color:var(--ako-primary); width:18px;"></i> Fast doorstep delivery &amp; Cash on Delivery available</p>
		        			<p><i class="fa fa-refresh" style="color:var(--ako-primary); width:18px;"></i> 7-Day replacement guarantee</p>
		        			<p><i class="fa fa-lock" style="color:var(--ako-primary); width:18px;"></i> Safe checkout with PayPal or Bank Transfer</p>
		        			<div style="margin-top:10px; padding-top:10px; border-top:1px solid #d5e6cf;">
		        				<div class="input-group input-group-sm" style="max-width:300px;">
		        					<input type="text" id="prodPincode" class="form-control" placeholder="Enter delivery pincode">
		        					<span class="input-group-btn">
		        						<button type="button" id="checkProdPinBtn" class="btn fk-btn-primary">Check</button>
		        					</span>
		        				</div>
		        				<small id="prodPinResult" style="display:block; margin-top:5px; color:var(--ako-muted);"></small>
		        			</div>
		        		</div>

		        		<hr style="border-color: var(--ako-border);">
		        		<h4 style="font-weight:700; color:var(--ako-ink); margin-bottom:10px;">Product Description</h4>
		        		<div class="ako-product-desc"><?php echo $product['description']; ?></div>

		        		<hr style="border-color: var(--ako-border);">
		        		<div class="fb-comments" data-href="http://localhost/ecommerce/product.php?product=<?php echo urlencode($slug); ?>" data-numposts="10" width="100%"></div>
		        	</div>
		        </div>
	        </div>

	        <?php
	        	// Cross-sell: Related Products in the same category
	        	try {
	        		$stmtRel = $conn->prepare("SELECT * FROM products WHERE category_id = :cid AND id != :pid ORDER BY id DESC LIMIT 4");
	        		$stmtRel->execute(['cid' => $product['category_id'], 'pid' => $product['prodid']]);
	        		$related = $stmtRel->fetchAll();
	        		if (!empty($related)):
	        ?>
	        <div class="fk-section">
	        	<div class="fk-section-header">
	        		<h2 class="fk-section-title">Shop More in <?php echo htmlspecialchars($product['catname']); ?></h2>
	        		<a href="category.php?category=<?php echo urlencode($product['cat_slug']); ?>" class="btn fk-view-all">View All</a>
	        	</div>
	        	<div class="row" style="padding: 15px 15px 0;">
	        		<?php foreach ($related as $rel):
	        			$rImg = (!empty($rel['photo'])) ? 'images/'.$rel['photo'] : 'images/noimage.jpg';
	        			$rBadge = '';
	        			if (!empty($rel['badge'])) {
	        				$rbClass = (strtolower($rel['badge']) === 'sale') ? 'label-danger' : ((strtolower($rel['badge']) === 'new') ? 'label-success' : 'label-warning');
	        				$rBadge = "<span class='label {$rbClass} akoimart-badge'>".htmlspecialchars($rel['badge'])."</span>";
	        			}
	        		?>
	        		<div class="col-md-3 col-sm-6 col-xs-6">
	        			<div class="fk-card">
	        				<?php echo $rBadge; ?>
	        				<div class="fk-card-img">
	        					<a href="product.php?product=<?php echo urlencode($rel['slug']); ?>"><img src="<?php echo htmlspecialchars($rImg); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>"></a>
	        				</div>
	        				<div>
	        					<a href="product.php?product=<?php echo urlencode($rel['slug']); ?>" class="fk-card-title"><?php echo htmlspecialchars($rel['name']); ?></a>
	        					<div>
	        						<span class="fk-price"><?php echo $currency . ' ' . number_format($rel['price'], 2); ?></span>
	        						<span class="fk-assured"><i class="fa fa-shield"></i> Assured</span>
	        					</div>
	        				</div>
	        			</div>
	        		</div>
	        		<?php endforeach; ?>
	        	</div>
	        </div>
	        <?php
	        		endif;
	        	} catch (PDOException $e) {
	        		// ignore
	        	}
	        ?>
	        <?php else: ?>
	        <div class="fk-section text-center" style="padding:40px;">
	        	<h3>Product Not Found</h3>
	        	<a href="index.php" class="btn fk-view-all">Back to Home</a>
	        </div>
	        <?php endif; ?>

	    </div>
	  </div>
  	<?php $pdo->close(); ?>
  	<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
	$('#add').click(function(e){
		e.preventDefault();
		var quantity = $('#quantity').val();
		quantity++;
		$('#quantity').val(quantity);
	});
	$('#minus').click(function(e){
		e.preventDefault();
		var quantity = $('#quantity').val();
		if(quantity > 1){
			quantity--;
		}
		$('#quantity').val(quantity);
	});
	$('#buyNowBtn').click(function(){
		$.ajax({
			type: 'POST',
			url: 'cart_add.php',
			data: $('#productForm').serialize(),
			dataType: 'json',
			success: function(){
				window.location = 'cart_view.php?checkout=1';
			}
		});
	});
	$('#checkProdPinBtn').click(function(){
		var pin = $('#prodPincode').val().trim();
		$.post('shipping_calc.php', { pincode: pin, subtotal: <?php echo json_encode((float)($product['price'] ?? 0)); ?> }, function(res){
			if (res && res.matched) {
				$('#prodPinResult').html('<i class="fa fa-check-circle" style="color:var(--ako-primary);"></i> <b>' + res.location_name + '</b>: Delivery <b>' + res.charge_formatted + '</b> &middot; Est. ' + res.estimated_days);
			} else {
				$('#prodPinResult').text('Standard delivery applies.');
			}
		}, 'json');
	});
});
</script>
</body>
</html>
