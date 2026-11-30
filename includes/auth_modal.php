<?php if(!isset($_SESSION['user'])): ?>
<?php
  $currentUri = $_SERVER['REQUEST_URI'] ?? 'index.php';
?>
<div class="modal fade" id="authModal" tabindex="-1" role="dialog" aria-labelledby="authModalLabel">
  <div class="modal-dialog" role="document" style="max-width: 460px;">
    <div class="modal-content" style="border-radius: 10px; overflow: hidden; border: none;">
      <div class="modal-header" style="background: var(--ako-primary); color: #fff; border-bottom: none; padding: 18px 22px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="authModalLabel" style="font-weight: 800; margin: 0;">
          <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?>
        </h4>
        <small style="color: rgba(255,255,255,0.85);">Sign in or create an account to continue</small>
      </div>
      <div class="modal-body" style="padding: 20px 24px 24px;">
        <ul class="nav nav-pills nav-justified" style="margin-bottom: 18px; background: #f4f6f4; padding: 4px; border-radius: 8px;">
          <li class="active"><a href="#auth-login-tab" data-toggle="pill" id="authTabLogin">Sign In</a></li>
          <li><a href="#auth-signup-tab" data-toggle="pill" id="authTabSignup">Create Account</a></li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane fade in active" id="auth-login-tab">
            <form action="verify.php" method="POST">
              <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($currentUri); ?>">
              <div class="form-group">
                <label for="modal-login-email">Email address</label>
                <input id="modal-login-email" type="email" name="email" class="form-control" placeholder="you@example.com" required>
              </div>
              <div class="form-group">
                <label for="modal-login-pass">Password</label>
                <input id="modal-login-pass" type="password" name="password" class="form-control" placeholder="Enter your password" required>
              </div>
              <button type="submit" name="login" class="btn btn-lg btn-block fk-btn-primary"><i class="fa fa-sign-in"></i> Sign In</button>
              <div style="margin-top: 12px; text-align: center; font-size: 13px;">
                <a href="password_forgot.php" style="color: var(--ako-primary); font-weight: 600;">Forgot password?</a>
              </div>
            </form>
          </div>

          <div class="tab-pane fade" id="auth-signup-tab">
            <form action="register.php" method="POST">
              <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($currentUri); ?>">
              <div class="row">
                <div class="col-xs-6 form-group">
                  <label for="modal-first">First name</label>
                  <input id="modal-first" type="text" name="firstname" class="form-control" placeholder="First name" required>
                </div>
                <div class="col-xs-6 form-group">
                  <label for="modal-last">Last name</label>
                  <input id="modal-last" type="text" name="lastname" class="form-control" placeholder="Last name" required>
                </div>
              </div>
              <div class="form-group">
                <label for="modal-signup-email">Email address</label>
                <input id="modal-signup-email" type="email" name="email" class="form-control" placeholder="you@example.com" required>
              </div>
              <div class="row">
                <div class="col-xs-6 form-group">
                  <label for="modal-signup-pass">Password</label>
                  <input id="modal-signup-pass" type="password" name="password" class="form-control" placeholder="Min 6 chars" minlength="6" required>
                </div>
                <div class="col-xs-6 form-group">
                  <label for="modal-signup-repass">Confirm</label>
                  <input id="modal-signup-repass" type="password" name="repassword" class="form-control" placeholder="Repeat" minlength="6" required>
                </div>
              </div>
              <button type="submit" name="signup" class="btn btn-lg btn-block fk-btn-primary"><i class="fa fa-user-plus"></i> Create Account</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
window.akoOpenAuthModal = function(tab) {
  if (typeof jQuery === 'undefined') return;
  if (tab === 'signup') {
    jQuery('#authTabSignup').tab('show');
  } else {
    jQuery('#authTabLogin').tab('show');
  }
  jQuery('#authModal').modal('show');
};
</script>
<?php endif; ?>
