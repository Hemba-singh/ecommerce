<?php include 'includes/session.php'; ?>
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
	        				<h2 class="fk-section-title">Your Cart</h2>
	        			</div>
	        			<div style="padding: 15px 20px; overflow-x: auto;">
		        		<table class="table ako-cart-table" style="margin-bottom: 0;">
		        			<thead>
		        				<th></th>
		        				<th>Photo</th>
		        				<th>Product</th>
		        				<th>Price</th>
		        				<th style="min-width:135px; width:20%;">Quantity</th>
		        				<th>Subtotal</th>
		        			</thead>
		        			<tbody id="tbody">
		        			</tbody>
		        		</table>
	        			</div>
	        		</div>
	        		<?php
	        			if(isset($_SESSION['error'])){
	        				echo "<div class='alert alert-danger alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['error']."</div>";
	        				unset($_SESSION['error']);
	        			}
	        			if(isset($_SESSION['user'])){
	        		?>
	        			<div class="fk-section">
	        				<div class="fk-section-header">
	        					<h2 class="fk-section-title">Checkout &amp; Shipping Details</h2>
	        					<span style="font-size:12px; color:var(--ako-muted);"><i class="fa fa-lock" style="color:var(--ako-primary);"></i> Secure Checkout</span>
	        				</div>
	        				<div style="padding: 20px;">
	        					<form method="POST" action="sales.php">
	        						<div class="row">
	        							<div class="col-sm-4 form-group">
	        								<label for="checkout-phone">Phone Number</label>
	        								<input id="checkout-phone" type="text" name="phone" class="form-control" placeholder="e.g. +1 555 123 4567" value="<?php echo htmlspecialchars($user['contact_info'] ?? ''); ?>" required>
	        							</div>
	        							<div class="col-sm-4 form-group">
	        								<label for="checkout-pincode">Delivery Pincode / ZIP</label>
	        								<input id="checkout-pincode" type="text" name="pincode" class="form-control" placeholder="e.g. 400001" required>
	        							</div>
	        							<div class="col-sm-4 form-group">
	        								<label for="checkout-notes">Order Notes (Optional)</label>
	        								<input id="checkout-notes" type="text" name="notes" class="form-control" placeholder="Gate code, delivery time, etc.">
	        							</div>
	        						</div>

	        						<div class="form-group">
	        							<div class="ako-location-bar">
	        								<label for="shipping_address" style="margin:0;">Shipping Address</label>
	        								<button type="button" id="detectLocationBtn" class="ako-loc-btn"><i class="fa fa-crosshairs"></i> Detect My Location</button>
	        							</div>
	        							<textarea id="shipping_address" name="shipping_address" rows="3" class="form-control" placeholder="Street address, city, state, postal code" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
	        							<small id="location-status" style="display:block; margin-top:5px; color:var(--ako-muted);"></small>
	        						</div>

	        						<div class="form-group">
	        							<label>Payment Method</label>
	        							<div class="ako-payment-options">
	        								<label class="ako-payment-card is-selected">
	        									<input type="radio" name="payment_method" value="Cash on Delivery" checked>
	        									<div>
	        										<strong style="display:block; font-size:13.5px;">Cash on Delivery</strong>
	        										<small style="color:var(--ako-muted);">Pay in cash when your order arrives.</small>
	        									</div>
	        								</label>
	        								<label class="ako-payment-card">
	        									<input type="radio" name="payment_method" value="Bank Transfer">
	        									<div>
	        										<strong style="display:block; font-size:13.5px;">Bank Transfer</strong>
	        										<small style="color:var(--ako-muted);">Direct transfer using your order reference.</small>
	        									</div>
	        								</label>
	        							</div>
	        						</div>

	        						<div class="ako-checkout-summary">
	        							<div class="ako-checkout-row">
	        								<span>Items Subtotal</span>
	        								<span id="checkout-subtotal" style="font-variant-numeric:tabular-nums; font-weight:600;">$0.00</span>
	        							</div>
	        							<div class="ako-checkout-row">
	        								<span>Delivery Fee <small id="checkout-ship-zone"></small></span>
	        								<span id="checkout-shipping" style="color:var(--ako-primary); font-weight:600; font-variant-numeric:tabular-nums;">FREE</span>
	        							</div>
	        							<div class="ako-checkout-row is-total">
	        								<span>Order Total</span>
	        								<span id="checkout-total" style="font-variant-numeric:tabular-nums;">$0.00</span>
	        							</div>
	        						</div>

	        						<button type="submit" name="place_order" class="btn btn-lg btn-block fk-btn-buy"><i class="fa fa-check-circle"></i> Place Order</button>
	        					</form>
	        					<hr style="border-color:var(--ako-border);">
	        					<p style="color:var(--ako-muted); margin-bottom:8px;"><small>Or pay instantly with PayPal:</small></p>
	        					<div id='paypal-button'></div>
	        				</div>
	        			</div>
	        		<?php
	        			}
	        			else{
	        		?>
	        			<div class="fk-section">
	        				<div class="fk-section-header">
	        					<h2 class="fk-section-title">Checkout</h2>
	        					<span style="font-size:12px; color:var(--ako-muted);"><i class="fa fa-lock" style="color:var(--ako-primary);"></i> Sign in required</span>
	        				</div>
	        				<div style="padding: 20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;">
	        					<div>
	        						<h4 style="margin:0 0 4px; font-weight:700;">Ready to place your order?</h4>
	        						<p style="margin:0; color:var(--ako-muted); font-size:13.5px;">Sign in or create a free account to enter your shipping details and complete checkout.</p>
	        					</div>
	        					<div style="display:flex; gap:10px;">
	        						<button type="button" class="btn btn-lg fk-btn-buy" onclick="akoOpenAuthModal('login')"><i class="fa fa-lock"></i> Proceed to Checkout</button>
	        						<button type="button" class="btn btn-lg fk-btn-primary" onclick="akoOpenAuthModal('signup')">Create Account</button>
	        					</div>
	        				</div>
	        			</div>
	        			<?php if(isset($_GET['checkout'])): ?>
	        			<script>
	        			window.addEventListener('load', function(){
	        				if (typeof window.akoOpenAuthModal === 'function') {
	        					window.akoOpenAuthModal('login');
	        				}
	        			});
	        			</script>
	        			<?php endif; ?>
	        		<?php
	        			}
	        		?>
	        		<?php if(isset($_SESSION['user'])): ?>
	        		<div class="fk-section">
	        			<div class="fk-section-header">
	        				<h2 class="fk-section-title"><i class="fa fa-clock-o" style="color:var(--ako-primary);"></i> Your Pending &amp; Completed Orders</h2>
	        				<a href="profile.php" class="btn fk-view-all">All Orders</a>
	        			</div>
	        			<div style="padding: 15px 20px; overflow-x: auto;">
	        				<table class="table ako-cart-table" style="margin-bottom:0;">
	        					<thead>
	        						<tr>
	        							<th>Order Ref</th>
	        							<th>Date</th>
	        							<th>Payment</th>
	        							<th>Status</th>
	        							<th>Action</th>
	        						</tr>
	        					</thead>
	        					<tbody>
	        					<?php
	        						$connOrders = $pdo->open();
	        						$stmtOrd = $connOrders->prepare("SELECT id, pay_id, sales_date, payment_method, status FROM sales WHERE user_id = :uid ORDER BY id DESC LIMIT 6");
	        						$stmtOrd->execute(['uid' => $user['id']]);
	        						$ordRows = $stmtOrd->fetchAll();
	        						if (empty($ordRows)) {
	        							echo "<tr><td colspan='5' class='text-center' style='color:var(--ako-muted);'>You have no orders yet.</td></tr>";
	        						} else {
	        							foreach ($ordRows as $orow) {
	        								echo "<tr>
	        									<td><b>".htmlspecialchars($orow['pay_id'])."</b></td>
	        									<td>".date('M d, Y', strtotime($orow['sales_date']))."</td>
	        									<td>".htmlspecialchars($orow['payment_method'] ?? 'PayPal')."</td>
	        									<td>".akoimart_status_badge($orow['status'] ?? 'Pending')."</td>
	        									<td><a href='track_order.php?order=".urlencode($orow['pay_id'])."' class='btn btn-xs fk-btn-primary'><i class='fa fa-truck'></i> Track</a></td>
	        								</tr>";
	        							}
	        						}
	        						$pdo->close();
	        					?>
	        					</tbody>
	        				</table>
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
  	<?php $pdo->close(); ?>
  	<?php include 'includes/footer.php'; ?>
</div>

<?php include 'includes/scripts.php'; ?>
<script>
var total = 0;
$(function(){
	$(document).on('click', '.cart_delete', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		$.ajax({
			type: 'POST',
			url: 'cart_delete.php',
			data: {id:id},
			dataType: 'json',
			success: function(response){
				if(!response.error){
					getDetails();
					getCart();
					getTotal();
				}
			}
		});
	});

	$(document).on('click', '.minus', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var qty = $('#qty_'+id).val();
		if(qty>1){
			qty--;
		}
		$('#qty_'+id).val(qty);
		$.ajax({
			type: 'POST',
			url: 'cart_update.php',
			data: {
				id: id,
				qty: qty,
			},
			dataType: 'json',
			success: function(response){
				if(!response.error){
					getDetails();
					getCart();
					getTotal();
				}
			}
		});
	});

	$(document).on('click', '.add', function(e){
		e.preventDefault();
		var id = $(this).data('id');
		var qty = $('#qty_'+id).val();
		qty++;
		$('#qty_'+id).val(qty);
		$.ajax({
			type: 'POST',
			url: 'cart_update.php',
			data: {
				id: id,
				qty: qty,
			},
			dataType: 'json',
			success: function(response){
				if(!response.error){
					getDetails();
					getCart();
					getTotal();
				}
			}
		});
	});

	getDetails();
	getTotal();

});

function getDetails(){
	$.ajax({
		type: 'POST',
		url: 'cart_details.php',
		dataType: 'json',
		success: function(response){
			$('#tbody').html(response);
			getCart();
		}
	});
}

function updateShipping(){
	var pin = $('#checkout-pincode').length ? $('#checkout-pincode').val().trim() : '';
	$.ajax({
		type: 'POST',
		url: 'shipping_calc.php',
		data: { pincode: pin, subtotal: total },
		dataType: 'json',
		success: function(res){
			if (res) {
				$('#checkout-shipping').text(res.charge_formatted || 'FREE');
				$('#checkout-ship-zone').text(res.location_name ? '(' + res.location_name + ', ' + res.estimated_days + ')' : '');
				$('#checkout-total').text(res.total_formatted || ('<?php echo htmlspecialchars($cms['currency_symbol'] ?? '$'); ?> ' + Number(total || 0).toFixed(2)));
			}
		}
	});
}

function getTotal(){
	$.ajax({
		type: 'POST',
		url: 'cart_total.php',
		dataType: 'json',
		success:function(response){
			total = response;
			var formatted = '<?php echo htmlspecialchars($cms['currency_symbol'] ?? '$'); ?> ' + Number(response || 0).toFixed(2);
			$('#checkout-subtotal').text(formatted);
			$('#checkout-total').text(formatted);
			updateShipping();
		}
	});
}

$(function(){
	$('#checkout-pincode').on('input change', function(){
		updateShipping();
	});
	$('input[name="payment_method"]').on('change', function(){
		$('.ako-payment-card').removeClass('is-selected');
		$(this).closest('.ako-payment-card').addClass('is-selected');
	});

	$('#detectLocationBtn').on('click', function(){
		var $btn = $(this);
		var $status = $('#location-status');
		if (!navigator.geolocation) {
			$status.text('Geolocation is not supported by your browser.');
			return;
		}
		$btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Detecting...');
		$status.text('Requesting location permission...');
		navigator.geolocation.getCurrentPosition(function(pos){
			var lat = pos.coords.latitude;
			var lon = pos.coords.longitude;
			fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lon))
				.then(function(r){ return r.json(); })
				.then(function(data){
					if (data && data.display_name) {
						$('#shipping_address').val(data.display_name);
						if (data.address && data.address.postcode) {
							$('#checkout-pincode').val(data.address.postcode);
							updateShipping();
						}
						var city = (data.address && (data.address.city || data.address.town || data.address.village || data.address.state)) || 'Detected';
						try { localStorage.setItem('akoimart_location', city); } catch(e){}
						if (typeof window.akoUpdateNavLocation === 'function') window.akoUpdateNavLocation(city);
						$status.html('<i class="fa fa-check-circle" style="color:var(--ako-primary);"></i> Location detected: ' + city);
					} else {
						$('#shipping_address').val('Lat: ' + lat.toFixed(5) + ', Lon: ' + lon.toFixed(5));
						$status.text('Coordinates detected. Please add street details if needed.');
					}
				})
				.catch(function(){
					$('#shipping_address').val('Lat: ' + lat.toFixed(5) + ', Lon: ' + lon.toFixed(5));
					$status.text('Coordinates detected. Could not resolve street name.');
				})
				.finally(function(){
					$btn.prop('disabled', false).html('<i class="fa fa-crosshairs"></i> Detect My Location');
				});
		}, function(err){
			$btn.prop('disabled', false).html('<i class="fa fa-crosshairs"></i> Detect My Location');
			$status.text(err.code === 1 ? 'Location permission denied. Please enter your address manually.' : 'Unable to detect location. Please enter your address manually.');
		}, { timeout: 10000 });
	});
});
</script>
<!-- Paypal Express -->
<script>
paypal.Button.render({
    env: 'sandbox', // change for production if app is live,

	client: {
        sandbox:    'ASb1ZbVxG5ZFzCWLdYLi_d1-k5rmSjvBZhxP2etCxBKXaJHxPba13JJD_D3dTNriRbAv3Kp_72cgDvaZ',
        //production: 'AaBHKJFEej4V6yaArjzSx9cuf-UYesQYKqynQVCdBlKuZKawDDzFyuQdidPOBSGEhWaNQnnvfzuFB9SM'
    },

    commit: true, // Show a 'Pay Now' button

    style: {
    	color: 'gold',
    	size: 'small'
    },

    payment: function(data, actions) {
        return actions.payment.create({
            payment: {
                transactions: [
                    {
                    	//total purchase
                        amount: { 
                        	total: total, 
                        	currency: 'USD' 
                        }
                    }
                ]
            }
        });
    },

    onAuthorize: function(data, actions) {
        return actions.payment.execute().then(function(payment) {
			window.location = 'sales.php?pay='+payment.id;
        });
    },

}, '#paypal-button');
</script>
</body>
</html>