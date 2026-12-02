<footer class="main-footer fk-footer">
    <div class="container">
      <div class="row">
        <div class="col-sm-3 col-xs-6">
          <h5>ABOUT</h5>
          <ul>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="index.php#featured-products">Featured Deals</a></li>
          </ul>
        </div>
        <div class="col-sm-3 col-xs-6">
          <h5>HELP</h5>
          <ul>
            <li><a href="track_order.php">Track Order</a></li>
            <li><a href="profile.php">Your Orders</a></li>
            <li><a href="cart_view.php">Shopping Cart</a></li>
            <li><a href="contact.php">24x7 Customer Support</a></li>
          </ul>
        </div>
        <div class="col-sm-3 col-xs-6">
          <h5>CONSUMER POLICY</h5>
          <ul>
            <li><a href="page.php?slug=privacy-policy">Privacy Policy</a></li>
            <li><a href="page.php?slug=terms-and-conditions">Terms &amp; Conditions</a></li>
          </ul>
        </div>
        <div class="col-sm-3 col-xs-6">
          <h5>REGISTERED OFFICE &amp; SOCIAL</h5>
          <p style="font-size:12px; color:#ccc; margin-bottom:10px;">
            <?php echo htmlspecialchars($cms['site_name']); ?><br>
            <?php echo nl2br(htmlspecialchars($cms['store_address'])); ?><br>
            Email: <?php echo htmlspecialchars($cms['support_email']); ?><br>
            Phone: <?php echo htmlspecialchars($cms['support_phone']); ?>
          </p>
          <a href="<?php echo htmlspecialchars($cms['facebook_url'] ?? '#'); ?>" target="_blank" style="color:#fff; margin-right:10px;"><i class="fa fa-facebook fa-lg"></i></a>
          <a href="<?php echo htmlspecialchars($cms['twitter_url'] ?? '#'); ?>" target="_blank" style="color:#fff; margin-right:10px;"><i class="fa fa-twitter fa-lg"></i></a>
          <a href="<?php echo htmlspecialchars($cms['instagram_url'] ?? '#'); ?>" target="_blank" style="color:#fff; margin-right:10px;"><i class="fa fa-instagram fa-lg"></i></a>
          <a href="<?php echo htmlspecialchars($cms['linkedin_url'] ?? '#'); ?>" target="_blank" style="color:#fff;"><i class="fa fa-linkedin fa-lg"></i></a>
        </div>
      </div>
      <div class="fk-footer-bottom">
        <div class="pull-right hidden-xs">
          <i class="fa fa-credit-card"></i> Safe &amp; Secure Payments
        </div>
        &copy; <?php echo date('Y'); ?> <strong><?php echo htmlspecialchars($cms['site_name']); ?></strong>. <?php echo htmlspecialchars($cms['footer_text'] ?? 'All rights reserved.'); ?>
      </div>
    </div>
</footer>
<?php include __DIR__ . '/auth_modal.php'; ?>
<?php include __DIR__ . '/feedback_modal.php'; ?>
<button type="button" id="akoBackToTop" class="ako-back-to-top" aria-label="Back to top" title="Back to top"><i class="fa fa-chevron-up"></i></button>
<script>
(function(){
  var btn = document.getElementById('akoBackToTop');
  if (!btn) return;
  window.addEventListener('scroll', function(){
    btn.style.display = (window.scrollY > 380) ? 'inline-flex' : 'none';
  }, { passive: true });
  btn.addEventListener('click', function(){
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
})();
</script>
