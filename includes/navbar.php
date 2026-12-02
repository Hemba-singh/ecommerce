<?php if(!empty($cms['announcement_bar'])): ?>
<div class="akoimart-announcement">
  <i class="fa fa-bolt" style="color:#ffe500;"></i> <?php echo htmlspecialchars($cms['announcement_bar']); ?>
</div>
<?php endif; ?>

<header class="fk-header">
  <nav class="navbar navbar-static-top">
    <div class="container">
      <div class="navbar-header">
        <a href="index.php" class="fk-brand">
          <span class="fk-brand-name"><?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?></span>
          <span class="fk-brand-sub">Explore <span><?php echo htmlspecialchars($cms['site_tagline'] ?? 'Live Easy'); ?> <i class="fa fa-star"></i></span></span>
        </a>
        <button type="button" id="akoNavLocBtn" class="ako-loc-pill hidden-xs" title="Detect delivery location">
          <i class="fa fa-map-marker"></i> <span id="akoNavLocText">Deliver to...</span>
        </button>
        <div class="ako-mobile-actions visible-xs-flex">
          <a href="cart_view.php" class="ako-mobile-cart" aria-label="Shopping Cart">
            <i class="fa fa-shopping-cart"></i>
            <span class="label label-warning cart_count"></span>
          </a>
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-label="Toggle navigation" style="color:#fff; margin:0;">
            <i class="fa fa-bars"></i>
          </button>
        </div>
      </div>

      <div class="collapse navbar-collapse" id="navbar-collapse">
        <form method="POST" class="navbar-form navbar-left fk-search-form" action="search.php">
          <div class="input-group" style="width:100%;">
            <input type="text" class="form-control" name="keyword" placeholder="Search for products, brands and more" required>
            <span class="input-group-btn">
              <button type="submit" class="btn btn-search"><i class="fa fa-search"></i></button>
            </span>
          </div>
        </form>

        <?php
          $conn = $pdo->open();
          $navCategories = [];
          $extraPages = [];
          $navNotifications = [];
          try{
            $stmt = $conn->prepare("SELECT * FROM category ORDER BY id ASC");
            $stmt->execute();
            $navCategories = $stmt->fetchAll();
            $extraPages = akoimart_get_published_pages($conn);
            $navNotifications = akoimart_get_notifications($conn, isset($_SESSION['user']) ? (int)$user['id'] : 0, 10);
          }
          catch(PDOException $e){
            // ignore
          }
          $pdo->close();
        ?>

        <ul class="nav navbar-nav navbar-right">
          <?php
            if(isset($_SESSION['user'])){
              $image = (!empty($user['photo'])) ? 'images/'.$user['photo'] : 'images/profile.jpg';
              echo '
                <li class="dropdown user user-menu">
                  <a href="#" class="dropdown-toggle fk-nav-link" data-toggle="dropdown">
                    <img src="'.$image.'" class="user-image" alt="User Image">
                    <span class="hidden-xs">'.$user['firstname'].'</span> <span class="caret"></span>
                  </a>
                  <ul class="dropdown-menu">
                    <li class="user-header" style="background-color:var(--ako-primary);">
                      <img src="'.$image.'" class="img-circle" alt="User Image">
                      <p>
                        '.$user['firstname'].' '.$user['lastname'].'
                        <small>Member since '.date('M. Y', strtotime($user['created_on'])).'</small>
                      </p>
                    </li>
                    <li class="user-footer">
                      <div class="pull-left">
                        <a href="profile.php" class="btn btn-default btn-flat">My Orders &amp; Profile</a>
                      </div>
                      <div class="pull-right">
                        <a href="logout.php" class="btn btn-default btn-flat">Logout</a>
                      </div>
                    </li>
                  </ul>
                </li>
              ';
            }
            else{
              echo "
                <li><a href='login.php' class='fk-login-btn' onclick=\"if(window.akoOpenAuthModal){akoOpenAuthModal('login'); return false;}\">Login</a></li>
                <li><a href='signup.php' class='fk-nav-link' onclick=\"if(window.akoOpenAuthModal){akoOpenAuthModal('signup'); return false;}\">Sign Up</a></li>
              ";
            }
          ?>

          <li class="dropdown">
            <a href="#" class="dropdown-toggle fk-nav-link" data-toggle="dropdown">More <span class="caret"></span></a>
            <ul class="dropdown-menu" role="menu">
              <li><a href="track_order.php"><i class="fa fa-truck"></i> Track Order</a></li>
              <li><a href="deals.php"><i class="fa fa-bolt"></i> Best Deals</a></li>
              <li><a href="about.php"><i class="fa fa-info-circle"></i> About Us</a></li>
              <li><a href="contact.php"><i class="fa fa-headphones"></i> 24x7 Customer Care</a></li>
              <?php foreach($extraPages as $ep): ?>
                <li><a href="page.php?slug=<?php echo urlencode($ep['slug']); ?>"><i class="fa fa-file-text-o"></i> <?php echo htmlspecialchars($ep['title']); ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <li class="dropdown">
            <a href="#" class="dropdown-toggle fk-nav-link" data-toggle="dropdown" id="akoNotifToggle" aria-label="Notifications">
              <i class="fa fa-bell-o"></i>
              <span class="label label-warning ako-notif-badge" id="akoNotifBadge" style="display:none;"><?php echo count($navNotifications); ?></span>
            </a>
            <ul class="dropdown-menu ako-notif-menu">
              <li class="ako-notif-header">
                <span>Notifications</span>
                <button type="button" id="akoMarkNotifRead" class="btn btn-link btn-xs" style="padding:0; color:var(--ako-primary); font-weight:600;">Mark all read</button>
              </li>
              <li>
                <ul class="ako-notif-list">
                  <?php if(empty($navNotifications)): ?>
                    <li style="padding:18px 14px; text-align:center; color:var(--ako-muted); font-size:13px;">No notifications yet.</li>
                  <?php else: ?>
                    <?php foreach($navNotifications as $nf):
                      $nfType = htmlspecialchars($nf['type']);
                      $nfCls = (strtolower($nf['type']) === 'discount' || strtolower($nf['type']) === 'offer') ? 'label-danger' : ((strtolower($nf['type']) === 'restock') ? 'label-success' : 'label-warning');
                    ?>
                    <li class="ako-notif-item" data-notif-key="<?php echo (int)$nf['id'] . '_' . htmlspecialchars($nf['created_at']); ?>">
                      <a href="<?php echo htmlspecialchars($nf['link_url'] ?: 'deals.php'); ?>">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:3px;">
                          <span class="label <?php echo $nfCls; ?>" style="font-size:10px;"><?php echo $nfType; ?></span>
                          <small style="color:var(--ako-muted); font-size:11px;"><?php echo date('M d', strtotime($nf['created_at'])); ?></small>
                        </div>
                        <div style="font-weight:700; font-size:13px; margin-bottom:2px;"><?php echo htmlspecialchars($nf['title']); ?></div>
                        <div style="font-size:12px; color:var(--ako-muted); line-height:1.35;"><?php echo htmlspecialchars($nf['message']); ?></div>
                      </a>
                    </li>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </ul>
              </li>
            </ul>
          </li>

          <li class="dropdown messages-menu">
            <a href="#" class="dropdown-toggle fk-nav-link" data-toggle="dropdown">
              <i class="fa fa-shopping-cart"></i> Cart
              <span class="label label-warning cart_count"></span>
            </a>
            <ul class="dropdown-menu">
              <li class="header">You have <span class="cart_count"></span> item(s) in cart</li>
              <li>
                <ul class="menu" id="cart_menu">
                </ul>
              </li>
              <li class="footer"><a href="cart_view.php">Go to Cart</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<!-- Flipkart-style Category Strip -->
<div class="fk-cat-strip">
  <div class="container">
    <ul class="fk-cat-list">
      <li>
        <a href="deals.php">
          <span class="fk-cat-icon"><i class="fa fa-bolt"></i></span>
          Top Offers
        </a>
      </li>
      <?php
        $iconMap = [
          'laptops' => 'fa-laptop',
          'desktop-pc' => 'fa-desktop',
          'tablets' => 'fa-tablet',
          'smart-phones' => 'fa-mobile',
        ];
        foreach($navCategories as $cat):
          $slug = $cat['cat_slug'];
          $icon = isset($iconMap[$slug]) ? $iconMap[$slug] : 'fa-tags';
      ?>
      <li>
        <a href="category.php?category=<?php echo urlencode($slug); ?>">
          <span class="fk-cat-icon">
            <?php if(!empty($cat['icon'])): ?>
              <img src="images/<?php echo htmlspecialchars($cat['icon']); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>" class="ako-cat-custom-img">
            <?php else: ?>
              <i class="fa <?php echo $icon; ?>"></i>
            <?php endif; ?>
          </span>
          <?php echo htmlspecialchars($cat['name']); ?>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<script>
(function(){
  var txtEl = document.getElementById('akoNavLocText');
  var btnEl = document.getElementById('akoNavLocBtn');
  if (!txtEl || !btnEl) return;
  window.akoUpdateNavLocation = function(city) {
    if (city) txtEl.textContent = 'Deliver to: ' + city;
  };
  try {
    var saved = localStorage.getItem('akoimart_location');
    if (saved) window.akoUpdateNavLocation(saved);
  } catch(e){}
  btnEl.addEventListener('click', function(){
    if (!navigator.geolocation) return;
    txtEl.textContent = 'Locating...';
    navigator.geolocation.getCurrentPosition(function(pos){
      fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(pos.coords.latitude) + '&lon=' + encodeURIComponent(pos.coords.longitude))
        .then(function(r){ return r.json(); })
        .then(function(data){
          var city = (data && data.address && (data.address.city || data.address.town || data.address.village || data.address.state)) || 'Your Area';
          try { localStorage.setItem('akoimart_location', city); } catch(e){}
          window.akoUpdateNavLocation(city);
        })
        .catch(function(){ txtEl.textContent = 'Deliver to...'; });
    }, function(){
      txtEl.textContent = 'Deliver to...';
    }, { timeout: 8000 });
  });
})();

(function(){
  var badge = document.getElementById('akoNotifBadge');
  var markBtn = document.getElementById('akoMarkNotifRead');
  var toggle = document.getElementById('akoNotifToggle');
  var items = document.querySelectorAll('.ako-notif-item[data-notif-key]');
  if (!badge || !items.length) return;
  function getRead() {
    try { return JSON.parse(localStorage.getItem('akoimart_read_notifs') || '[]'); } catch(e) { return []; }
  }
  function updateBadge() {
    var read = getRead();
    var unread = 0;
    items.forEach(function(el){
      if (read.indexOf(el.getAttribute('data-notif-key')) === -1) unread++;
    });
    if (unread > 0) {
      badge.textContent = unread;
      badge.style.display = 'inline-block';
    } else {
      badge.style.display = 'none';
    }
  }
  function markAll() {
    var keys = [];
    items.forEach(function(el){ keys.push(el.getAttribute('data-notif-key')); });
    try { localStorage.setItem('akoimart_read_notifs', JSON.stringify(keys)); } catch(e){}
    updateBadge();
  }
  updateBadge();
  if (markBtn) markBtn.addEventListener('click', function(e){ e.stopPropagation(); markAll(); });
  if (toggle) toggle.addEventListener('click', function(){ setTimeout(markAll, 400); });
})();
</script>