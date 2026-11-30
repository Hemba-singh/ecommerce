<?php include 'includes/session.php'; ?>
<?php
	$conn = $pdo->open();
	$page = akoimart_get_page($conn, 'about-us');
	$pdo->close();
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>

	  <div class="content-wrapper">
	    <div class="container" style="padding-top: 15px;">

	        <div class="row">
	        	<div class="col-sm-9">
	        		<div class="fk-section">
	        			<div class="fk-section-header">
	        				<h2 class="fk-section-title"><?php echo htmlspecialchars($page['title'] ?? 'About akoimart'); ?></h2>
	        			</div>
	        			<div style="padding: 20px; line-height: 1.65;">
	        				<?php if(!empty($page['content'])): ?>
	        					<?php echo $page['content']; ?>
	        				<?php else: ?>
	        					<p class="lead">Welcome to <b><?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?></b> — <?php echo htmlspecialchars($cms['site_tagline'] ?? 'Live Easy'); ?>.</p>
	        					<p>Your trusted destination for quality tech, electronics, and everyday essentials.</p>
	        				<?php endif; ?>
	        				<p style="margin-top:18px; margin-bottom:0;"><a href="index.php" class="btn fk-btn-primary"><i class="fa fa-shopping-bag"></i> Browse Products</a></p>
	        			</div>
	        		</div>
	        	</div>
	        	<div class="col-sm-3">
	        		<?php include 'includes/sidebar.php'; ?>
	        	</div>
	        </div>

	    </div>
	  </div>

  	<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/scripts.php'; ?>
</body>
</html>
