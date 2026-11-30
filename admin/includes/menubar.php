<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo (!empty($admin['photo'])) ? '../images/'.$admin['photo'] : '../images/profile.jpg'; ?>" class="img-circle" alt="User Image">
      </div>
      <div class="pull-left info">
        <p><?php echo $admin['firstname'].' '.$admin['lastname']; ?></p>
        <a><i class="fa fa-circle text-success"></i> Online</a>
      </div>
    </div>
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu" data-widget="tree">
      <li class="header">REPORTS</li>
      <li><a href="home.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
      <li><a href="sales.php"><i class="fa fa-money"></i> <span>Orders &amp; Sales</span></a></li>
      <li><a href="ordered_products.php"><i class="fa fa-cubes"></i> <span>Ordered Products</span></a></li>
      <li><a href="cart_list.php"><i class="fa fa-shopping-cart"></i> <span>Customer Carts</span></a></li>
      <li class="header">MANAGE</li>
      <li><a href="users.php"><i class="fa fa-users"></i> <span>Users</span></a></li>
      <li class="treeview">
        <a href="#">
          <i class="fa fa-barcode"></i>
          <span>Products</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <?php
            $connMb = $pdo->open();
            $outStockCnt = 0;
            try { $outStockCnt = (int)$connMb->query("SELECT COUNT(*) FROM products WHERE stock <= 0")->fetchColumn(); } catch (PDOException $e) {}
            $pdo->close();
          ?>
          <li>
            <a href="products.php"><i class="fa fa-circle-o"></i> Product List
              <?php if ($outStockCnt > 0): ?>
                <span class="pull-right-container"><small class="label pull-right bg-red"><?php echo $outStockCnt; ?> Out</small></span>
              <?php endif; ?>
            </a>
          </li>
          <li><a href="category.php"><i class="fa fa-circle-o"></i> Category</a></li>
        </ul>
      </li>
      <li class="header">CMS &amp; CONTENT</li>
      <li class="treeview">
        <a href="#">
          <i class="fa fa-desktop"></i>
          <span>CMS</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li><a href="cms_settings.php"><i class="fa fa-circle-o"></i> Site Settings</a></li>
          <li><a href="cms_banners.php"><i class="fa fa-circle-o"></i> Homepage Banners</a></li>
          <li><a href="cms_flyers.php"><i class="fa fa-circle-o"></i> Homepage Flyers &amp; Offers</a></li>
          <li><a href="cms_pages.php"><i class="fa fa-circle-o"></i> Pages</a></li>
          <li><a href="shipping.php"><i class="fa fa-circle-o"></i> Shipping Charges</a></li>
        </ul>
      </li>
      <li class="header">ENGAGEMENT</li>
      <li><a href="notifications.php"><i class="fa fa-bell"></i> <span>Notifications &amp; Push</span></a></li>
      <li><a href="messages.php"><i class="fa fa-envelope"></i> <span>Messages</span></a></li>
      <li><a href="subscribers.php"><i class="fa fa-newspaper-o"></i> <span>Subscribers</span></a></li>
    </ul>
  </section>
  <!-- /.sidebar -->
</aside>