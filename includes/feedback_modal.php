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
<?php else: ?>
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
  if ($pushAlert):
    $pushKey = (int)$pushAlert['id'] . '_' . $pushAlert['created_at'];
?>
<div class="ako-push-toast" id="akoPushToast" data-push-key="<?php echo htmlspecialchars($pushKey); ?>" role="status" aria-live="polite">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
    <div>
      <span class="label label-warning" style="font-size:10px; margin-bottom:4px; display:inline-block;"><?php echo htmlspecialchars($pushAlert['type']); ?></span>
      <h5 style="margin:2px 0 4px; font-weight:800; font-size:14px; color:var(--ako-ink);"><?php echo htmlspecialchars($pushAlert['title']); ?></h5>
    </div>
    <button type="button" id="akoDismissPush" aria-label="Close notification" style="background:none; border:none; color:var(--ako-muted); font-size:16px; line-height:1; padding:0;">&times;</button>
  </div>
  <p style="margin:0 0 10px; font-size:12.5px; color:var(--ako-muted); line-height:1.45;"><?php echo htmlspecialchars($pushAlert['message']); ?></p>
  <a href="<?php echo htmlspecialchars($pushAlert['link_url'] ?: 'deals.php'); ?>" id="akoOpenPushLink" class="btn btn-xs fk-btn-primary">View Details</a>
</div>
<script>
(function(){
  var toast = document.getElementById('akoPushToast');
  var dismissBtn = document.getElementById('akoDismissPush');
  var openLink = document.getElementById('akoOpenPushLink');
  if (!toast) return;
  var key = toast.getAttribute('data-push-key');
  function getDismissed() {
    try { return JSON.parse(localStorage.getItem('akoimart_dismissed_push') || '[]'); } catch(e) { return []; }
  }
  function dismiss() {
    var list = getDismissed();
    if (list.indexOf(key) === -1) list.push(key);
    try { localStorage.setItem('akoimart_dismissed_push', JSON.stringify(list)); } catch(e){}
    toast.style.display = 'none';
  }
  if (getDismissed().indexOf(key) === -1) {
    setTimeout(function(){ toast.style.display = 'block'; }, 700);
  }
  if (dismissBtn) dismissBtn.addEventListener('click', dismiss);
  if (openLink) openLink.addEventListener('click', dismiss);
})();
</script>
<?php endif; ?>
<?php endif; ?>
