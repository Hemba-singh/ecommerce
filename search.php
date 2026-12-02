<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<?php
	$keyword = trim($_POST['keyword'] ?? ($_GET['keyword'] ?? ''));
	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');
?>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>
	 
	  <div class="content-wrapper">
	    <div class="container" style="padding-top: 15px;">

	        <div class="row">
	        	<div class="col-sm-3">
	        		<?php include 'includes/sidebar.php'; ?>
	        	</div>
	        	<div class="col-sm-9">
	        		<div class="fk-section">
	            <?php
	       			$conn = $pdo->open();

	       			$stmt = $conn->prepare("SELECT COUNT(*) AS numrows FROM products WHERE name LIKE :keyword");
	       			$stmt->execute(['keyword' => '%'.$keyword.'%']);
	       			$row = $stmt->fetch();
	       			if($row['numrows'] < 1){
	       				echo '<div class="fk-section-header"><h2 class="fk-section-title">No results found for <i>'.htmlspecialchars($keyword).'</i></h2></div><div style="padding:20px;"><p class="text-muted">Try searching with different keywords.</p></div>';
	       			}
	       			else{
	       				echo '<div class="fk-section-header"><h2 class="fk-section-title">Showing results for "'.htmlspecialchars($keyword).'"</h2></div>';
	       				echo '<div class="row" style="padding: 15px 15px 0;">';
		       			try{
						    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE :keyword");
						    $stmt->execute(['keyword' => '%'.$keyword.'%']);
					 
						    foreach ($stmt as $row) {
						    	$highlighted = $keyword !== '' ? preg_filter('/' . preg_quote($keyword, '/') . '/i', '<b>$0</b>', $row['name']) : $row['name'];
						    	$image = (!empty($row['photo'])) ? 'images/'.$row['photo'] : 'images/noimage.jpg';
	       						echo "
	       							<div class='col-md-4 col-sm-6 col-xs-6'>
	       								<div class='fk-card'>
	       									<div class='fk-card-img'>
	       										<a href='product.php?product=".$row['slug']."'><img src='".$image."' alt='".htmlspecialchars($row['name'])."' loading='lazy'></a>
	       									</div>
	       									<div>
	       										<a href='product.php?product=".$row['slug']."' class='fk-card-title'>".$highlighted."</a>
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
						echo '</div>';
					}

					$pdo->close();
	       		?>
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
