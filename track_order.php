<?php include 'includes/session.php'; ?>
<?php
	$orderRef = trim($_GET['order'] ?? ($_POST['order'] ?? ''));
	$verifyEmail = trim($_GET['email'] ?? ($_POST['email'] ?? ''));
	$currency = htmlspecialchars($cms['currency_symbol'] ?? '$');

	$order = null;
	$orderItems = [];
	$lookupError = '';
	$recentOrders = [];

	$conn = $pdo->open();

	try {
		if (isset($_SESSION['user'])) {
			$stmtRecent = $conn->prepare("SELECT id, pay_id, sales_date, status FROM sales WHERE user_id = :uid ORDER BY id DESC LIMIT 5");
			$stmtRecent->execute(['uid' => $user['id']]);
			$recentOrders = $stmtRecent->fetchAll();
		}

		if ($orderRef !== '') {
			$stmt = $conn->prepare("SELECT sales.*, users.email AS customer_email, users.firstname, users.lastname FROM sales LEFT JOIN users ON users.id = sales.user_id WHERE sales.pay_id = :ref OR sales.id = :id_ref LIMIT 1");
			$stmt->execute([
				'ref' => $orderRef,
				'id_ref' => ctype_digit($orderRef) ? (int)$orderRef : -1
			]);
			$found = $stmt->fetch();

			if (!$found) {
				$lookupError = 'No order found with reference "' . htmlspecialchars($orderRef) . '".';
			} else {
				$isOwner = isset($_SESSION['user']) && (int)$found['user_id'] === (int)$user['id'];
				$isAdmin = isset($_SESSION['admin']);
				$emailMatches = $verifyEmail !== '' && strcasecmp($verifyEmail, $found['customer_email'] ?? '') === 0;

				if ($isOwner || $isAdmin || $emailMatches) {
					$order = $found;
					$stmtItems = $conn->prepare("SELECT details.quantity, products.name, products.slug, products.price, products.photo FROM details LEFT JOIN products ON products.id = details.product_id WHERE details.sales_id = :sid");
					$stmtItems->execute(['sid' => $order['id']]);
					$orderItems = $stmtItems->fetchAll();
				} else {
					$lookupError = 'Please enter the email address used for this order to view tracking details.';
				}
			}
		}
	} catch (PDOException $e) {
		$lookupError = 'Unable to load order details: ' . $e->getMessage();
	}

	$pdo->close();

	$steps = ['Pending', 'Processing', 'Shipped', 'Delivered'];
	$currentStatus = $order['status'] ?? 'Pending';
	$currentStepIdx = array_search($currentStatus, $steps, true);
	if ($currentStepIdx === false) $currentStepIdx = 0;
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue layout-top-nav">
<div class="wrapper">

	<?php include 'includes/navbar.php'; ?>

	<div class="content-wrapper">
		<div class="container" style="padding-top: 15px;">

			<?php
				if (isset($_SESSION['error'])) {
					echo "<div class='alert alert-danger alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>" . $_SESSION['error'] . "</div>";
					unset($_SESSION['error']);
				}
			?>

			<div class="row">
				<div class="col-sm-9">
					<div class="fk-section">
						<div class="fk-section-header">
							<h2 class="fk-section-title"><i class="fa fa-map-marker" style="color:var(--ako-primary);"></i> Track Your Order</h2>
						</div>
						<div style="padding: 20px;">
							<form method="GET" action="track_order.php">
								<div class="row">
									<div class="col-sm-5 form-group">
										<label for="track-order-id">Order / Transaction Reference</label>
										<input id="track-order-id" type="text" name="order" class="form-control" placeholder="e.g. AKO-1A2B3C4D5E" value="<?php echo htmlspecialchars($orderRef); ?>" required>
									</div>
									<?php if (!isset($_SESSION['user'])): ?>
									<div class="col-sm-5 form-group">
										<label for="track-email">Account Email</label>
										<input id="track-email" type="email" name="email" class="form-control" placeholder="you@example.com" value="<?php echo htmlspecialchars($verifyEmail); ?>" required>
									</div>
									<?php endif; ?>
									<div class="col-sm-2 form-group">
										<label class="hidden-xs">&nbsp;</label>
										<button type="submit" class="btn btn-block fk-btn-primary"><i class="fa fa-search"></i> Track</button>
									</div>
								</div>
							</form>

							<?php if (!empty($recentOrders)): ?>
							<div style="margin-top: 6px;">
								<span style="font-size:12.5px; color:var(--ako-muted); margin-right:8px;">Recent orders:</span>
								<?php foreach ($recentOrders as $ro): ?>
									<a href="track_order.php?order=<?php echo urlencode($ro['pay_id']); ?>" class="btn btn-xs btn-default" style="margin: 2px 4px 2px 0;">
										<?php echo htmlspecialchars($ro['pay_id']); ?> (<?php echo htmlspecialchars($ro['status'] ?? 'Pending'); ?>)
									</a>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>

							<?php if ($lookupError !== ''): ?>
							<div class="alert alert-warning" style="margin-top: 16px; margin-bottom: 0;">
								<i class="fa fa-info-circle"></i> <?php echo $lookupError; ?>
							</div>
							<?php endif; ?>
						</div>
					</div>

					<?php if ($order): ?>
					<div class="fk-section">
						<div class="fk-section-header">
							<div>
								<h2 class="fk-section-title">Order #<?php echo htmlspecialchars($order['pay_id']); ?></h2>
								<small style="color:var(--ako-muted);">Placed on <?php echo date('M d, Y', strtotime($order['sales_date'])); ?> &middot; <?php echo htmlspecialchars($order['payment_method'] ?? 'PayPal'); ?></small>
							</div>
							<div>
								<?php echo akoimart_status_badge($currentStatus); ?>
							</div>
						</div>
						<div style="padding: 20px;">
							<?php if (strcasecmp($currentStatus, 'Cancelled') === 0): ?>
								<div class="alert alert-danger">
									<i class="fa fa-times-circle"></i> This order has been cancelled. Contact <a href="contact.php" class="alert-link">Customer Support</a> if you need assistance.
								</div>
							<?php else: ?>
								<ul class="ako-track-steps">
									<?php
										$stepIcons = ['fa-clock-o', 'fa-cogs', 'fa-truck', 'fa-check'];
										foreach ($steps as $idx => $stepLabel):
											$cls = '';
											if ($idx < $currentStepIdx || ($idx === $currentStepIdx && $currentStatus === 'Delivered')) {
												$cls = 'is-done';
											} elseif ($idx === $currentStepIdx) {
												$cls = 'is-active';
											}
									?>
									<li class="ako-track-step <?php echo $cls; ?>">
										<span class="ako-track-dot"><i class="fa <?php echo $stepIcons[$idx]; ?>"></i></span>
										<span class="ako-track-label"><?php echo $stepLabel; ?></span>
									</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div class="row" style="margin-bottom: 20px;">
								<div class="col-sm-6">
									<div class="ako-checkout-summary" style="margin-bottom: 10px;">
										<h5 style="margin-top:0; font-weight:700;">Delivery Details</h5>
										<p style="margin:0 0 6px; font-size:13.5px;"><b>Recipient:</b> <?php echo htmlspecialchars(trim(($order['firstname'] ?? '') . ' ' . ($order['lastname'] ?? ''))); ?></p>
										<p style="margin:0 0 6px; font-size:13.5px;"><b>Phone:</b> <?php echo !empty($order['phone']) ? htmlspecialchars($order['phone']) : 'Not provided'; ?></p>
										<p style="margin:0; font-size:13.5px;"><b>Address:</b> <?php echo !empty($order['shipping_address']) ? nl2br(htmlspecialchars($order['shipping_address'])) : 'Not provided'; ?></p>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="ako-checkout-summary" style="margin-bottom: 10px;">
										<h5 style="margin-top:0; font-weight:700;">Order Notes &amp; Payment</h5>
										<p style="margin:0 0 6px; font-size:13.5px;"><b>Payment Method:</b> <?php echo htmlspecialchars($order['payment_method'] ?? 'PayPal'); ?></p>
										<p style="margin:0; font-size:13.5px;"><b>Notes:</b> <?php echo !empty($order['notes']) ? htmlspecialchars($order['notes']) : 'None'; ?></p>
									</div>
								</div>
							</div>

							<h4 style="font-weight:700; margin-bottom:12px;">Items in this Order</h4>
							<div style="overflow-x: auto;">
								<table class="table ako-cart-table" style="margin-bottom: 0;">
									<thead>
										<tr>
											<th>Photo</th>
											<th>Product</th>
											<th>Price</th>
											<th>Qty</th>
											<th>Subtotal</th>
										</tr>
									</thead>
									<tbody>
									<?php
										$grandTotal = 0;
										foreach ($orderItems as $item):
											$img = !empty($item['photo']) ? 'images/' . $item['photo'] : 'images/noimage.jpg';
											$sub = (float)$item['price'] * (int)$item['quantity'];
											$grandTotal += $sub;
									?>
										<tr>
											<td><img src="<?php echo htmlspecialchars($img); ?>" class="ako-cart-thumb" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
											<td><a href="product.php?product=<?php echo urlencode($item['slug']); ?>" style="color:var(--ako-ink); font-weight:600;"><?php echo htmlspecialchars($item['name']); ?></a></td>
											<td style="font-variant-numeric:tabular-nums;"><?php echo $currency . ' ' . number_format($item['price'], 2); ?></td>
											<td><?php echo (int)$item['quantity']; ?></td>
											<td style="font-weight:700; font-variant-numeric:tabular-nums;"><?php echo $currency . ' ' . number_format($sub, 2); ?></td>
										</tr>
									<?php endforeach; ?>
										<tr class="ako-cart-total-row">
											<td colspan="4" align="right"><b>Total</b></td>
											<td style="font-variant-numeric:tabular-nums;"><b><?php echo $currency . ' ' . number_format($grandTotal, 2); ?></b></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<?php endif; ?>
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
