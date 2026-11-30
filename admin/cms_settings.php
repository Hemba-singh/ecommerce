<?php include 'includes/session.php'; ?>
<?php
  if(isset($_POST['save_settings'])){
    $keys = [
      'site_name', 'site_tagline', 'announcement_bar',
      'support_email', 'support_phone', 'store_address',
      'currency_symbol', 'footer_text',
      'facebook_url', 'twitter_url', 'instagram_url', 'linkedin_url',
      'home_deals_title', 'home_deals_cta',
      'home_categories_title', 'home_categories_cta',
      'home_latest_title', 'home_latest_cta',
      'home_top_sellers_title',
      'home_bottom_flyers_title', 'home_bottom_flyers_cta',
      'home_newsletter_title', 'home_newsletter_subtitle'
    ];
    $conn = $pdo->open();
    try{
      $stmt = $conn->prepare("INSERT INTO cms_settings (setting_key, setting_value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
      foreach($keys as $k){
        $val = trim($_POST[$k] ?? '');
        $stmt->execute(['k' => $k, 'v' => $val]);
      }
      $_SESSION['success'] = 'CMS site settings updated successfully.';
    }
    catch(PDOException $e){
      $_SESSION['error'] = $e->getMessage();
    }
    $pdo->close();
    header('location: cms_settings.php');
    exit();
  }
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>CMS Site Settings</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>CMS</li>
        <li class="active">Site Settings</li>
      </ol>
    </section>

    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "<div class='alert alert-danger alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['error']."</div>";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "<div class='alert alert-success alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['success']."</div>";
          unset($_SESSION['success']);
        }
      ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Storefront Branding, Contact &amp; Social Links</h3>
            </div>
            <form method="POST" action="cms_settings.php">
              <div class="box-body">
                <div class="row">
                  <div class="col-sm-4 form-group">
                    <label>Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?>" required>
                  </div>
                  <div class="col-sm-4 form-group">
                    <label>Tagline</label>
                    <input type="text" name="site_tagline" class="form-control" value="<?php echo htmlspecialchars($cms['site_tagline'] ?? 'Live Easy'); ?>">
                  </div>
                  <div class="col-sm-4 form-group">
                    <label>Currency Symbol</label>
                    <input type="text" name="currency_symbol" class="form-control" value="<?php echo htmlspecialchars($cms['currency_symbol'] ?? '$'); ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label>Top Announcement Bar (leave blank to hide)</label>
                  <input type="text" name="announcement_bar" class="form-control" value="<?php echo htmlspecialchars($cms['announcement_bar'] ?? ''); ?>">
                </div>
                <div class="row">
                  <div class="col-sm-6 form-group">
                    <label>Support Email</label>
                    <input type="email" name="support_email" class="form-control" value="<?php echo htmlspecialchars($cms['support_email'] ?? ''); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Support Phone</label>
                    <input type="text" name="support_phone" class="form-control" value="<?php echo htmlspecialchars($cms['support_phone'] ?? ''); ?>">
                  </div>
                </div>
                <div class="form-group">
                  <label>Store Address</label>
                  <textarea name="store_address" rows="2" class="form-control"><?php echo htmlspecialchars($cms['store_address'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                  <label>Footer Text</label>
                  <input type="text" name="footer_text" class="form-control" value="<?php echo htmlspecialchars($cms['footer_text'] ?? ''); ?>">
                </div>
                <hr>
                <h4><b>Social Media Links</b></h4>
                <div class="row">
                  <div class="col-sm-6 form-group">
                    <label>Facebook URL</label>
                    <input type="text" name="facebook_url" class="form-control" value="<?php echo htmlspecialchars($cms['facebook_url'] ?? '#'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Twitter / X URL</label>
                    <input type="text" name="twitter_url" class="form-control" value="<?php echo htmlspecialchars($cms['twitter_url'] ?? '#'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Instagram URL</label>
                    <input type="text" name="instagram_url" class="form-control" value="<?php echo htmlspecialchars($cms['instagram_url'] ?? '#'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>LinkedIn URL</label>
                    <input type="text" name="linkedin_url" class="form-control" value="<?php echo htmlspecialchars($cms['linkedin_url'] ?? '#'); ?>">
                  </div>
                </div>
                <hr>
                <h4><b>Homepage Section Names &amp; Button Labels</b></h4>
                <div class="row">
                  <div class="col-sm-6 form-group">
                    <label>Deals Section Title</label>
                    <input type="text" name="home_deals_title" class="form-control" value="<?php echo htmlspecialchars($cms['home_deals_title'] ?? 'Best Deals & Discount Offers'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Deals Button Text</label>
                    <input type="text" name="home_deals_cta" class="form-control" value="<?php echo htmlspecialchars($cms['home_deals_cta'] ?? 'View All Deals'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Categories Section Title</label>
                    <input type="text" name="home_categories_title" class="form-control" value="<?php echo htmlspecialchars($cms['home_categories_title'] ?? 'Shop by Category'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Categories Button Text</label>
                    <input type="text" name="home_categories_cta" class="form-control" value="<?php echo htmlspecialchars($cms['home_categories_cta'] ?? 'All Offers'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Latest Arrivals Title</label>
                    <input type="text" name="home_latest_title" class="form-control" value="<?php echo htmlspecialchars($cms['home_latest_title'] ?? 'Latest Arrivals'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Latest Arrivals Button Text</label>
                    <input type="text" name="home_latest_cta" class="form-control" value="<?php echo htmlspecialchars($cms['home_latest_cta'] ?? 'Explore'); ?>">
                  </div>
                  <div class="col-sm-4 form-group">
                    <label>Top Sellers Title</label>
                    <input type="text" name="home_top_sellers_title" class="form-control" value="<?php echo htmlspecialchars($cms['home_top_sellers_title'] ?? 'Top Selling Products'); ?>">
                  </div>
                  <div class="col-sm-4 form-group">
                    <label>Bottom Posters Title</label>
                    <input type="text" name="home_bottom_flyers_title" class="form-control" value="<?php echo htmlspecialchars($cms['home_bottom_flyers_title'] ?? 'Featured Promotions & Posters'); ?>">
                  </div>
                  <div class="col-sm-4 form-group">
                    <label>Bottom Posters Button Text</label>
                    <input type="text" name="home_bottom_flyers_cta" class="form-control" value="<?php echo htmlspecialchars($cms['home_bottom_flyers_cta'] ?? 'All Promotions'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Newsletter Heading</label>
                    <input type="text" name="home_newsletter_title" class="form-control" value="<?php echo htmlspecialchars($cms['home_newsletter_title'] ?? 'Get Exclusive akoimart Deals'); ?>">
                  </div>
                  <div class="col-sm-6 form-group">
                    <label>Newsletter Subheading</label>
                    <input type="text" name="home_newsletter_subtitle" class="form-control" value="<?php echo htmlspecialchars($cms['home_newsletter_subtitle'] ?? 'Subscribe for flash sales, price drops, and new arrivals.'); ?>">
                  </div>
                </div>
              </div>
              <div class="box-footer">
                <button type="submit" name="save_settings" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Save Settings</button>
              </div>
            </form>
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
