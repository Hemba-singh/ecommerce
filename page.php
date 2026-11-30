<?php include 'includes/session.php'; ?>
<?php
	$slug = trim($_GET['slug'] ?? '');
	$conn = $pdo->open();
	$page = $slug ? akoimart_get_page($conn, $slug) : false;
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
	        			<?php if($page): ?>
	        			<div class="fk-section-header">
	        				<h2 class="fk-section-title"><?php echo htmlspecialchars($page['title']); ?></h2>
	        			</div>
	        			<div style="padding: 20px; line-height: 1.65;">
	        				<?php echo $page['content']; ?>
	        			</div>
	        			<?php else: ?>
	        			<div style="padding: 40px 20px;" class="text-center">
	        				<h3 style="margin-top:0;">Page Not Found</h3>
	        				<p style="color:var(--ako-muted);">The page you requested does not exist or is not published.</p>
	        				<a href="index.php" class="btn fk-btn-primary">Return Home</a>
	        			</div>
	        			<?php endif; ?>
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
