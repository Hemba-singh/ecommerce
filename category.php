<?php include 'includes/session.php'; ?>
<?php
	$slug = $_GET['category'] ?? '';
	$sort = $_GET['sort'] ?? 'newest';
	$orderBy = 'ORDER BY id DESC';
	if($sort === 'price_asc') $orderBy = 'ORDER BY price ASC';
	elseif($sort === 'price_desc') $orderBy = 'ORDER BY price DESC';

	$conn = $pdo->open();

	try{
		$stmt = $conn->prepare("SELECT * FROM category WHERE cat_slug = :slug");
		$stmt->execute(['slug' => $slug]);
		$cat = $stmt->fetch();
		$catid = $cat['id'] ?? 0;
	}
	catch(PDOException $e){
		echo "There is some problem in connection: " . $e->getMessage();
	}

	$pdo->close();
	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>
	 
	  <div class="content-wrapper">
	    <div class="container" style="padding-top: 15px;">

	        <div class="row">
	        	<div class="col-sm-3">
	        		<div class="fk-section" style="padding:15px;">
	        			<h4 style="margin-top:0; font-weight:600; border-bottom:1px solid #f0f0f0; padding-bottom:10px;">Sort By</h4>
	        			<ul class="nav nav-pills nav-stacked">
	        				<li class="<?php echo $sort === 'newest' ? 'active' : ''; ?>"><a href="category.php?category=<?php echo urlencode($slug); ?>&sort=newest">Newest First</a></li>
	        				<li class="<?php echo $sort === 'price_asc' ? 'active' : ''; ?>"><a href="category.php?category=<?php echo urlencode($slug); ?>&sort=price_asc">Price -- Low to High</a></li>
	        				<li class="<?php echo $sort === 'price_desc' ? 'active' : ''; ?>"><a href="category.php?category=<?php echo urlencode($slug); ?>&sort=price_desc">Price -- High to Low</a></li>
	        			</ul>
	        		</div>
	        		<?php include 'includes/sidebar.php'; ?>
	        	</div>

	        	<div class="col-sm-9">
	        		<div class="fk-section">
	        			<div class="fk-section-header">
	        				<h2 class="fk-section-title"><?php echo htmlspecialchars($cat['name'] ?? 'Category'); ?></h2>
	        			</div>
	        			<div class="row" style="padding: 15px 15px 0;">
		       		<?php
		       			$conn = $pdo->open();
		       			try{
						    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = :catid $orderBy");
						    $stmt->execute(['catid' => $catid]);
						    $rows = $stmt->fetchAll();
						    if(empty($rows)){
						    	echo "<div class='col-xs-12' style='padding-bottom:20px;'><p class='text-muted'>No products found in this category.</p></div>";
						    }
						    foreach ($rows as $row) {
						    	$image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
						    	$badgeHtml = '';
						    	if (!empty($row['badge'])) {
						    		$bClass = (strtolower($row['badge']) === 'sale') ? 'label-danger' : ((strtolower($row['badge']) === 'new') ? 'label-success' : 'label-warning');
						    		$badgeHtml = "<span class='label {$bClass} akoimart-badge'>".htmlspecialchars($row['badge'])."</span>";
						    	}
	       						echo "
	       							<div class='col-md-4 col-sm-6 col-xs-6'>
	       								<div class='fk-card'>
	       									".$badgeHtml."
	       									<div class='fk-card-img'>
	       										<a href='product.php?product=".$row['slug']."'><img src='".$image."' alt='".htmlspecialchars($row['name'])."' loading='lazy'></a>
	       									</div>
	       									<div>
	       										<a href='product.php?product=".$row['slug']."' class='fk-card-title'>".$row['name']."</a>
	       										<div>
	       											<span class='fk-price'>".$currency." ".number_format($row['price'], 2)."</span>
	       											<span class='fk-assured'><i class='fa fa-shield'></i> Assured</span>
	       										</div>
	       									</div>
	       								</div>
	       							</div>
	       						";
						    }
						}
						catch(PDOException $e){
							echo "There is some problem in connection: " . $e->getMessage();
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
