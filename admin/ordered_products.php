<?php include 'includes/session.php'; ?>
<?php
  $statusFilter = $_GET['status'] ?? 'all';
  $whereSql = '';
  if ($statusFilter === 'pending') {
    $whereSql = " WHERE LOWER(COALESCE(sales.status,'Pending')) IN ('pending','processing','shipped')";
  } elseif ($statusFilter === 'completed') {
    $whereSql = " WHERE LOWER(COALESCE(sales.status,'Pending')) = 'delivered'";
  }
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Ordered Products</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Ordered Products</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
              <div class="btn-group btn-group-sm">
                <a href="ordered_products.php" class="btn <?php echo $statusFilter === 'all' ? 'btn-primary' : 'btn-default'; ?>">All Ordered Items</a>
                <a href="ordered_products.php?status=pending" class="btn <?php echo $statusFilter === 'pending' ? 'btn-warning' : 'btn-default'; ?>">Pending &amp; Active</a>
                <a href="ordered_products.php?status=completed" class="btn <?php echo $statusFilter === 'completed' ? 'btn-success' : 'btn-default'; ?>">Completed</a>
              </div>
              <a href="sales.php" class="btn btn-default btn-sm btn-flat"><i class="fa fa-money"></i> Manage Orders</a>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Order Ref</th>
                  <th>Date</th>
                  <th>Customer</th>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Line Total</th>
                  <th>Order Status</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();
                    try {
                      $stmt = $conn->query("SELECT details.quantity, sales.pay_id, sales.sales_date, sales.status, products.name AS prod_name, products.price, products.photo, users.firstname, users.lastname FROM details LEFT JOIN sales ON sales.id = details.sales_id LEFT JOIN products ON products.id = details.product_id LEFT JOIN users ON users.id = sales.user_id $whereSql ORDER BY sales.id DESC, details.id DESC");
                      foreach ($stmt as $row) {
                        $lineTotal = (float)$row['price'] * (int)$row['quantity'];
                        $img = !empty($row['photo']) ? '../images/'.$row['photo'] : '../images/noimage.jpg';
                        echo "
                          <tr>
                            <td><b>".htmlspecialchars($row['pay_id'])."</b></td>
                            <td>".date('M d, Y', strtotime($row['sales_date']))."</td>
                            <td>".htmlspecialchars(trim(($row['firstname'] ?? '').' '.($row['lastname'] ?? '')))."</td>
                            <td><img src='".htmlspecialchars($img)."' height='28' style='margin-right:8px; border-radius:4px;'>".htmlspecialchars($row['prod_name'])."</td>
                            <td>".(int)$row['quantity']."</td>
                            <td>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format((float)$row['price'], 2)."</td>
                            <td><b>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format($lineTotal, 2)."</b></td>
                            <td>".akoimart_status_badge($row['status'] ?? 'Pending')."</td>
                          </tr>
                        ";
                      }
                    } catch (PDOException $e) {
                      echo "<tr><td colspan='8'>".$e->getMessage()."</td></tr>";
                    }
                    $pdo->close();
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <?php include 'includes/footer.php'; ?>
</div>
<?php include 'includes/scripts.php'; ?>
</body>
</html>
