<header class="main-header">
  <!-- Logo -->
  <a href="home.php" class="logo">
    <!-- mini logo for sidebar mini 50x50 pixels -->
    <span class="logo-mini"><b>A</b>M</span>
    <!-- logo for regular state and mobile devices -->
    <span class="logo-lg"><b>akoi</b>mart</span>
  </a>
  <!-- Header Navbar: style can be found in header.less -->
  <nav class="navbar navbar-static-top">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
      <span class="sr-only">Toggle navigation</span>
    </a>

    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <?php
          $connAlert = $pdo->open();
          $outProducts = [];
          $lowProducts = [];
          try {
            $outProducts = $connAlert->query("SELECT id, name, stock FROM products WHERE stock <= 0 ORDER BY id DESC LIMIT 10")->fetchAll();
            $lowProducts = $connAlert->query("SELECT id, name, stock FROM products WHERE stock > 0 AND stock <= 5 ORDER BY stock ASC, id DESC LIMIT 10")->fetchAll();
          } catch (PDOException $e) {
            // ignore
          }
          $pdo->close();
          $totalStockAlerts = count($outProducts) + count($lowProducts);
        ?>
        <li class="dropdown notifications-menu">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" title="Stock Alerts">
            <i class="fa fa-bell-o"></i>
            <?php if ($totalStockAlerts > 0): ?>
              <span class="label <?php echo !empty($outProducts) ? 'label-danger' : 'label-warning'; ?>"><?php echo $totalStockAlerts; ?></span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu">
            <li class="header">
              <?php if ($totalStockAlerts > 0): ?>
                <?php echo count($outProducts); ?> out of stock, <?php echo count($lowProducts); ?> low stock
              <?php else: ?>
                All products are well stocked
              <?php endif; ?>
            </li>
            <li>
              <ul class="menu">
                <?php foreach ($outProducts as $op): ?>
                  <li>
                    <a href="products.php?stock=out">
                      <i class="fa fa-exclamation-circle text-red"></i> <b>Out of Stock:</b> <?php echo htmlspecialchars($op['name']); ?>
                    </a>
                  </li>
                <?php endforeach; ?>
                <?php foreach ($lowProducts as $lp): ?>
                  <li>
                    <a href="products.php?stock=low">
                      <i class="fa fa-warning text-yellow"></i> <b>Low (<?php echo (int)$lp['stock']; ?>):</b> <?php echo htmlspecialchars($lp['name']); ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
            <li class="footer"><a href="products.php?stock=out">Manage Stock</a></li>
          </ul>
        </li>
        <li>
          <a href="../index.php" target="_blank" title="Open Storefront"><i class="fa fa-external-link"></i> <span class="hidden-xs">View Store</span></a>
        </li>
        <!-- User Account: style can be found in dropdown.less -->
        <li class="dropdown user user-menu">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            <img src="<?php echo (!empty($admin['photo'])) ? '../images/'.$admin['photo'] : '../images/profile.jpg'; ?>" class="user-image" alt="User Image">
            <span class="hidden-xs"><?php echo $admin['firstname'].' '.$admin['lastname']; ?></span>
          </a>
          <ul class="dropdown-menu">
            <!-- User image -->
            <li class="user-header">
              <img src="<?php echo (!empty($admin['photo'])) ? '../images/'.$admin['photo'] : '../images/profile.jpg'; ?>" class="img-circle" alt="User Image">

              <p>
                <?php echo $admin['firstname'].' '.$admin['lastname']; ?>
                <small>Member since <?php echo date('M. Y', strtotime($admin['created_on'])); ?></small>
              </p>
            </li>
            <li class="user-footer">
              <div class="pull-left">
                <a href="#profile" data-toggle="modal" class="btn btn-default btn-flat" id="admin_profile">Update</a>
              </div>
              <div class="pull-right">
                <a href="../logout.php" class="btn btn-default btn-flat">Sign out</a>
              </div>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>
<?php include 'includes/profile_modal.php'; ?>