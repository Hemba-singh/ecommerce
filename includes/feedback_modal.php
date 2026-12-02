<?php if(isset($_SESSION['success'])): ?>
<?php
  $akoSuccessMsg = $_SESSION['success'];
  unset($_SESSION['success']);
?>
<div class="modal fade" id="akoSuccessModal" tabindex="-1" role="dialog" aria-labelledby="akoSuccessTitle">
  <div class="modal-dialog modal-sm" role="document" style="margin-top: 12vh; max-width: 400px; width: 92%; margin-left: auto; margin-right: auto;">
    <div class="modal-content" style="border-radius: 14px; border: 1px solid var(--ako-border); box-shadow: 0 20px 45px rgba(18, 28, 21, 0.2); overflow: hidden;">
      <div class="modal-body text-center" style="padding: 32px 26px 26px;">
        <div class="ako-success-icon-wrap" aria-hidden="true">
          <span class="ako-success-pulse"></span>
          <svg class="ako-success-svg" viewBox="0 0 56 56">
            <circle class="ako-success-circle" cx="28" cy="28" r="24"/>
            <path class="ako-success-check" d="M17 29 L25 37 L39 20"/>
          </svg>
        </div>
        <h3 id="akoSuccessTitle" style="margin: 0 0 8px; font-size: 20px; font-weight: 800; color: var(--ako-ink);">Success</h3>
        <p style="margin: 0 0 22px; font-size: 14px; line-height: 1.55; color: var(--ako-muted);">
          <?php echo $akoSuccessMsg; ?>
        </p>
        <button type="button" class="btn btn-lg btn-block fk-btn-primary" data-dismiss="modal">Continue</button>
      </div>
    </div>
  </div>
</div>
<script>
window.addEventListener('load', function(){
  if (typeof jQuery !== 'undefined') {
    jQuery('#akoSuccessModal').modal('show');
  }
});
</script>
<?php endif; ?>

<?php
  $pushAlert = null;
  if (isset($pdo) && function_exists('akoimart_get_notifications')) {
    $connPush = $pdo->open();
    $pushList = akoimart_get_notifications($connPush, isset($_SESSION['user']) ? (int)($user['id'] ?? 0) : 0, 5);
    $pdo->close();
    foreach ($pushList as $pl) {
      if ((int)$pl['is_push'] === 1) {
        $pushAlert = $pl;
        break;
      }
    }
  }
?>
<div class="ako-push-toast" id="akoPushToast" data-push-key="<?php echo $pushAlert ? htmlspecialchars((int)$pushAlert['id'] . '_' . $pushAlert['created_at']) : ''; ?>" role="status" aria-live="polite">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
    <div>
      <span class="label label-warning" id="akoPushType" style="font-size:10px; margin-bottom:4px; display:inline-block;"><?php echo $pushAlert ? htmlspecialchars($pushAlert['type']) : 'Offer'; ?></span>
      <h5 id="akoPushTitle" style="margin:2px 0 4px; font-weight:800; font-size:14px; color:var(--ako-ink);"><?php echo $pushAlert ? htmlspecialchars($pushAlert['title']) : ''; ?></h5>
    </div>
    <button type="button" id="akoDismissPush" aria-label="Close notification" style="background:none; border:none; color:var(--ako-muted); font-size:16px; line-height:1; padding:0;">&times;</button>
  </div>
  <p id="akoPushMsg" style="margin:0 0 10px; font-size:12.5px; color:var(--ako-muted); line-height:1.45;"><?php echo $pushAlert ? htmlspecialchars($pushAlert['message']) : ''; ?></p>
  <a href="<?php echo $pushAlert ? htmlspecialchars($pushAlert['link_url'] ?: 'deals.php') : 'deals.php'; ?>" id="akoOpenPushLink" class="btn btn-xs fk-btn-primary">View Details</a>
</div>

<!-- Mandatory Entry Permission Prompt (Device Notifications & Location) -->
<div class="modal fade" id="akoPermissionGate" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="akoPermTitle">
  <div class="modal-dialog modal-sm" role="document" style="margin-top: 14vh; max-width: 410px; width: 92%; margin-left: auto; margin-right: auto;">
    <div class="modal-content" style="border-radius: 14px; border: 1px solid var(--ako-border); box-shadow: 0 20px 45px rgba(18, 28, 21, 0.24); overflow: hidden;">
      <div class="modal-body text-center" style="padding: 28px 24px 24px;">
        <div style="width:60px; height:60px; border-radius:16px; background:var(--ako-primary-soft); color:var(--ako-primary); display:inline-flex; align-items:center; justify-content:center; font-size:26px; margin-bottom:14px;">
          <i class="fa fa-bell"></i>
        </div>
        <h3 id="akoPermTitle" style="margin: 0 0 8px; font-size: 19px; font-weight: 800; color: var(--ako-ink);">Allow Notifications &amp; Location</h3>
        <p style="margin: 0 0 18px; font-size: 13.5px; line-height: 1.5; color: var(--ako-muted);">
          Enable device notifications for instant deal alerts and location access for accurate delivery charges.
        </p>
        <button type="button" id="akoAllowAllBtn" class="btn btn-lg btn-block fk-btn-primary"><i class="fa fa-check-circle"></i> Allow &amp; Continue</button>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  var toast = document.getElementById('akoPushToast');
  var dismissBtn = document.getElementById('akoDismissPush');
  var openLink = document.getElementById('akoOpenPushLink');
  var allowAllBtn = document.getElementById('akoAllowAllBtn');
  var swReg = null;

  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('sw.js').then(function(reg){
      swReg = reg;
    }).catch(function(){});
  }

  function getList(storageKey) {
    try { return JSON.parse(localStorage.getItem(storageKey) || '[]'); } catch(e) { return []; }
  }
  function addToList(storageKey, val) {
    var list = getList(storageKey);
    if (list.indexOf(val) === -1) list.push(val);
    try { localStorage.setItem(storageKey, JSON.stringify(list)); } catch(e){}
  }

  function showDeviceNotification(item) {
    if (!('Notification' in window) || Notification.permission !== 'granted') return;
    if (!item || !item.key) return;
    if (getList('akoimart_device_pushed').indexOf(item.key) !== -1) return;
    addToList('akoimart_device_pushed', item.key);

    var opts = {
      body: item.message || '',
      icon: 'images/banner1.png',
      tag: 'akoimart-' + item.key,
      data: { url: item.link_url || 'deals.php' }
    };
    if (swReg && typeof swReg.showNotification === 'function') {
      swReg.showNotification(item.title, opts);
    } else {
      try {
        var n = new Notification(item.title, opts);
        n.onclick = function(){ window.focus(); window.location.href = item.link_url || 'deals.php'; };
      } catch(e){}
    }
  }

  function detectLocationAuto() {
    if (!navigator.geolocation) return;
    try {
      if (localStorage.getItem('akoimart_location')) return;
    } catch(e){}
    navigator.geolocation.getCurrentPosition(function(pos){
      fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(pos.coords.latitude) + '&lon=' + encodeURIComponent(pos.coords.longitude))
        .then(function(r){ return r.json(); })
        .then(function(data){
          var city = (data && data.address && (data.address.city || data.address.town || data.address.village || data.address.state)) || 'Detected';
          try { localStorage.setItem('akoimart_location', city); } catch(e){}
          if (typeof window.akoUpdateNavLocation === 'function') window.akoUpdateNavLocation(city);
        })
        .catch(function(){});
    }, function(){}, { timeout: 8000 });
  }

  function displayWebsiteToast(item) {
    if (!toast || !item || !item.key) return;
    if (getList('akoimart_dismissed_push').indexOf(item.key) !== -1) return;
    toast.setAttribute('data-push-key', item.key);
    document.getElementById('akoPushType').textContent = item.type || 'Offer';
    document.getElementById('akoPushTitle').textContent = item.title || '';
    document.getElementById('akoPushMsg').textContent = item.message || '';
    if (openLink) openLink.setAttribute('href', item.link_url || 'deals.php');
    toast.style.display = 'block';
  }

  function dismissToast() {
    if (!toast) return;
    var key = toast.getAttribute('data-push-key');
    if (key) addToList('akoimart_dismissed_push', key);
    toast.style.display = 'none';
  }
  if (dismissBtn) dismissBtn.addEventListener('click', dismissToast);
  if (openLink) openLink.addEventListener('click', dismissToast);

  function pollNotifications(forceDeviceOnly) {
    fetch('notifications_feed.php')
      .then(function(r){ return r.json(); })
      .then(function(res){
        if (res && res.notifications && res.notifications.length > 0) {
          var latest = res.notifications[0];
          showDeviceNotification(latest);
          if (!forceDeviceOnly) {
            displayWebsiteToast(latest);
          }
        }
      })
      .catch(function(){});
  }

  window.addEventListener('load', function(){
    detectLocationAuto();
    var hasSuccessModal = !!document.getElementById('akoSuccessModal');
    if (!hasSuccessModal && 'Notification' in window && Notification.permission === 'default') {
      if (typeof jQuery !== 'undefined') {
        jQuery('#akoPermissionGate').modal('show');
      }
    }
  });

  if (allowAllBtn) {
    allowAllBtn.addEventListener('click', function(){
      detectLocationAuto();
      var done = function(){
        if (typeof jQuery !== 'undefined') {
          jQuery('#akoPermissionGate').modal('hide');
        }
        pollNotifications(true);
      };
      if ('Notification' in window) {
        Notification.requestPermission().then(done).catch(done);
      } else {
        done();
      }
    });
  }

  <?php if($pushAlert && !isset($_SESSION['success'])): ?>
  var initialPush = <?php echo json_encode([
    'key' => (int)$pushAlert['id'] . '_' . $pushAlert['created_at'],
    'title' => $pushAlert['title'],
    'message' => $pushAlert['message'],
    'type' => $pushAlert['type'],
    'link_url' => $pushAlert['link_url'] ?: 'deals.php',
  ]); ?>;
  setTimeout(function(){
    displayWebsiteToast(initialPush);
    showDeviceNotification(initialPush);
  }, 700);
  <?php endif; ?>

  setInterval(function(){ pollNotifications(false); }, 45000);
})();
</script>
