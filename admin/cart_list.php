<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Customer Cart List</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Customer Carts</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Active Items in Customer Shopping Carts</h3>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Customer</th>
                  <th>Email</th>
                  <th>Product</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Subtotal</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();
                    try {
                      $stmt = $conn->query("SELECT cart.quantity, users.firstname, users.lastname, users.email, products.name AS prod_name, products.price, products.photo FROM cart LEFT JOIN users ON users.id = cart.user_id LEFT JOIN products ON products.id = cart.product_id ORDER BY cart.id DESC");
                      foreach ($stmt as $row) {
                        $sub = (float)$row['price'] * (int)$row['quantity'];
                        $img = !empty($row['photo']) ? '../images/'.$row['photo'] : '../images/noimage.jpg';
                        echo "
                          <tr>
                            <td>".htmlspecialchars(trim(($row['firstname'] ?? '').' '.($row['lastname'] ?? '')))."</td>
                            <td>".htmlspecialchars($row['email'] ?? '')."</td>
                            <td><img src='".htmlspecialchars($img)."' height='28' style='margin-right:8px; border-radius:4px;'>".htmlspecialchars($row['prod_name'])."</td>
                            <td>".(int)$row['quantity']."</td>
                            <td>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format((float)$row['price'], 2)."</td>
                            <td><b>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format($sub, 2)."</b></td>
                          </tr>
                        ";
                      }
                    } catch (PDOException $e) {
                      echo "<tr><td colspan='6'>".$e->getMessage()."</td></tr>";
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
