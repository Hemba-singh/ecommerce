<?php include 'includes/session.php'; ?>
<?php
	if(!isset($_SESSION['user'])){
		header('location: index.php');
	}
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
	        				echo "
	        					<div class='callout callout-danger'>
	        						".$_SESSION['error']."
	        					</div>
	        				";
	        				unset($_SESSION['error']);
	        			}
	        		?>
	        		<div class="fk-section" style="padding: 20px;">
	        			<div class="row">
	        				<div class="col-sm-3">
	        					<img src="<?php echo (!empty($user['photo'])) ? 'images/'.$user['photo'] : 'images/profile.jpg'; ?>" width="100%" style="border-radius: 6px; border: 1px solid var(--ako-border);">
	        				</div>
	        				<div class="col-sm-9">
	        					<div class="row">
	        						<div class="col-sm-3">
	        							<h4>Name:</h4>
	        							<h4>Email:</h4>
	        							<h4>Contact Info:</h4>
	        							<h4>Address:</h4>
	        							<h4>Member Since:</h4>
	        						</div>
	        						<div class="col-sm-9">
	        							<h4><?php echo $user['firstname'].' '.$user['lastname']; ?>
	        								<span class="pull-right">
	        									<a href="#edit" class="btn fk-btn-primary btn-sm" data-toggle="modal"><i class="fa fa-edit"></i> Edit</a>
	        								</span>
	        							</h4>
	        							<h4><?php echo $user['email']; ?></h4>
	        							<h4><?php echo (!empty($user['contact_info'])) ? $user['contact_info'] : 'N/a'; ?></h4>
	        							<h4><?php echo (!empty($user['address'])) ? $user['address'] : 'N/a'; ?></h4>
	        							<h4><?php echo date('M d, Y', strtotime($user['created_on'])); ?></h4>
	        						</div>
	        					</div>
	        				</div>
	        			</div>
	        		</div>
	        		<div class="fk-section">
	        			<div class="fk-section-header" style="flex-wrap:wrap; gap:10px;">
	        				<h2 class="fk-section-title"><i class="fa fa-calendar" style="color:var(--ako-primary);"></i> My Orders &amp; Transaction History</h2>
	        				<?php
	        					$orderFilter = $_GET['order_tab'] ?? 'all';
	        				?>
	        				<div class="btn-group btn-group-sm" role="group">
	        					<a href="profile.php?order_tab=all" class="btn <?php echo $orderFilter === 'all' ? 'fk-btn-primary' : 'btn-default'; ?>">All</a>
	        					<a href="profile.php?order_tab=pending" class="btn <?php echo $orderFilter === 'pending' ? 'fk-btn-primary' : 'btn-default'; ?>">Pending &amp; Active</a>
	        					<a href="profile.php?order_tab=completed" class="btn <?php echo $orderFilter === 'completed' ? 'fk-btn-primary' : 'btn-default'; ?>">Completed</a>
	        				</div>
	        			</div>
	        			<div style="padding: 15px 20px; overflow-x: auto;">
	        				<table class="table table-bordered" id="example1">
	        					<thead>
	        						<th class="hidden"></th>
	        						<th>Date</th>
	        						<th>Transaction#</th>
	        						<th>Amount</th>
	        						<th>Status</th>
	        						<th>Full Details</th>
	        					</thead>
	        					<tbody>
	        					<?php
	        						$conn = $pdo->open();

	        						try{
	        							$filterSql = '';
	        							if ($orderFilter === 'pending') {
	        								$filterSql = " AND LOWER(COALESCE(status, 'Pending')) IN ('pending','processing','shipped')";
	        							} elseif ($orderFilter === 'completed') {
	        								$filterSql = " AND LOWER(COALESCE(status, 'Pending')) = 'delivered'";
	        							}
	        							$stmt = $conn->prepare("SELECT * FROM sales WHERE user_id=:user_id $filterSql ORDER BY sales_date DESC, id DESC");
	        							$stmt->execute(['user_id'=>$user['id']]);
	        							foreach($stmt as $row){
	        								$stmt2 = $conn->prepare("SELECT * FROM details LEFT JOIN products ON products.id=details.product_id WHERE sales_id=:id");
	        								$stmt2->execute(['id'=>$row['id']]);
	        								$total = 0;
	        								foreach($stmt2 as $row2){
	        									$subtotal = $row2['price']*$row2['quantity'];
	        									$total += $subtotal;
	        								}
	        								echo "
	        									<tr>
	        										<td class='hidden'></td>
	        										<td>".date('M d, Y', strtotime($row['sales_date']))."</td>
	        										<td>".$row['pay_id']."</td>
	        										<td>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format($total, 2)."</td>
	        										<td>".akoimart_status_badge($row['status'] ?? 'Pending')."</td>
	        										<td>
	        											<button class='btn btn-sm btn-flat btn-info transact' data-id='".$row['id']."'><i class='fa fa-search'></i> View</button>
	        											<a href='track_order.php?order=".urlencode($row['pay_id'])."' class='btn btn-sm fk-btn-primary'><i class='fa fa-truck'></i> Track</a>
	        										</td>
	        									</tr>
	        								";
	        							}

	        						}
        							catch(PDOException $e){
										echo "There is some problem in connection: " . $e->getMessage();
									}

	        						$pdo->close();
	        					?>
	        					</tbody>
	        				</table>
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
  	<?php include 'includes/profile_modal.php'; ?>
</div>

<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
	$(document).on('click', '.transact', function(e){
		e.preventDefault();
		$('#transaction').modal('show');
		var id = $(this).data('id');
		$.ajax({
			type: 'POST',
			url: 'transaction.php',
			data: {id:id},
			dataType: 'json',
			success:function(response){
				$('#date').html(response.date);
				$('#transid').html(response.transaction);
				$('#detail').prepend(response.list);
				$('#total').html(response.total);
			}
		});
	});

	$("#transaction").on("hidden.bs.modal", function () {
	    $('.prepend_items').remove();
	});
});
</script>
</body>
</html>