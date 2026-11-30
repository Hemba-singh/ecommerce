<?php include 'includes/session.php'; ?>
<?php
	$conn = $pdo->open();

	if (isset($_POST['send_message'])) {
		$name = trim($_POST['name'] ?? '');
		$email = trim($_POST['email'] ?? '');
		$subject = trim($_POST['subject'] ?? '');
		$message = trim($_POST['message'] ?? '');

		if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($subject) || empty($message)) {
			$_SESSION['error'] = 'Please fill in all fields with a valid email address.';
		} else {
			try {
				$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
				$stmt->execute([
					'name' => $name,
					'email' => $email,
					'subject' => $subject,
					'message' => $message
				]);
				$_SESSION['success'] = 'Thank you! Your message has been sent to our support team.';
			} catch (PDOException $e) {
				$_SESSION['error'] = 'Could not send message: ' . $e->getMessage();
			}
		}
		header('location: contact.php');
		exit();
	}

	$page = akoimart_get_page($conn, 'contact-us');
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
	        		<?php
	        			if(isset($_SESSION['error'])){
	        				echo "<div class='alert alert-danger alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['error']."</div>";
	        				unset($_SESSION['error']);
	        			}
	        		?>
	        		<div class="fk-section">
	        			<div class="fk-section-header">
	        				<h2 class="fk-section-title"><?php echo htmlspecialchars($page['title'] ?? 'Contact akoimart'); ?></h2>
	        			</div>
	        			<div style="padding: 20px;">
	        				<?php echo !empty($page['content']) ? $page['content'] : '<p class="lead">Have a question? Get in touch with us.</p>'; ?>
	        				<div class="row" style="margin-bottom: 20px;">
	        					<div class="col-sm-6">
	        						<h4><b>Customer Support</b></h4>
	        						<p><i class="fa fa-envelope" style="color:var(--ako-primary);"></i> Email: <?php echo htmlspecialchars($cms['support_email'] ?? 'support@akoimart.com'); ?></p>
	        						<p><i class="fa fa-phone" style="color:var(--ako-primary);"></i> Phone: <?php echo htmlspecialchars($cms['support_phone'] ?? '+1 (000) 000-0000'); ?></p>
	        						<p><i class="fa fa-clock-o" style="color:var(--ako-primary);"></i> Hours: Mon - Sat, 9:00 AM - 6:00 PM</p>
	        					</div>
	        					<div class="col-sm-6">
	        						<h4><b>Store Location</b></h4>
	        						<p><i class="fa fa-map-marker" style="color:var(--ako-primary);"></i> <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?></p>
	        						<p><?php echo nl2br(htmlspecialchars($cms['store_address'] ?? 'akoimart Online Store')); ?></p>
	        					</div>
	        				</div>

	        				<hr>
	        				<h4><b>Send Us a Message</b></h4>
	        				<form method="POST" action="contact.php">
	        					<div class="row">
	        						<div class="col-sm-6 form-group">
	        							<label>Your Name</label>
	        							<input type="text" name="name" class="form-control" value="<?php echo isset($user) ? htmlspecialchars($user['firstname'].' '.$user['lastname']) : ''; ?>" required>
	        						</div>
	        						<div class="col-sm-6 form-group">
	        							<label>Your Email</label>
	        							<input type="email" name="email" class="form-control" value="<?php echo isset($user) ? htmlspecialchars($user['email']) : ''; ?>" required>
	        						</div>
	        					</div>
	        					<div class="form-group">
	        						<label>Subject</label>
	        						<input type="text" name="subject" class="form-control" required>
	        					</div>
	        					<div class="form-group">
	        						<label>Message</label>
	        						<textarea name="message" rows="5" class="form-control" required></textarea>
	        					</div>
	        					<button type="submit" name="send_message" class="btn fk-btn-primary"><i class="fa fa-paper-plane"></i> Send Message</button>
	        				</form>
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
