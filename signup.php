<?php include 'includes/session.php'; ?>
<?php
  if(isset($_SESSION['user'])){
    header('location: cart_view.php');
  }
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition ako-auth-body">
<div class="ako-auth-wrap">
  <div class="ako-auth-aside">
    <div>
      <h2><?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?></h2>
      <p><?php echo htmlspecialchars($cms['site_tagline'] ?? 'Live Easy'); ?> — create your account to unlock fast checkout and order tracking.</p>
      <ul class="ako-auth-perks">
        <li><i class="fa fa-bolt"></i> Exclusive member deals</li>
        <li><i class="fa fa-shield"></i> Secure PayPal &amp; COD checkout</li>
        <li><i class="fa fa-headphones"></i> 24x7 customer care</li>
      </ul>
    </div>
    <div style="margin-top:24px; font-size:12px; color:rgba(255,255,255,0.75);">
      <a href="index.php" style="color:#fff; font-weight:600;"><i class="fa fa-arrow-left"></i> Back to Store</a>
    </div>
  </div>
  <div class="ako-auth-main">
    <h1 class="ako-auth-title">Create your account</h1>
    <p class="ako-auth-sub">Join <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?> in under a minute.</p>

    <?php
      if(isset($_SESSION['error'])){
        echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
      }
    ?>

    <form action="register.php" method="POST">
      <div class="row">
        <div class="col-sm-6 form-group">
          <label for="signup-first">First name</label>
          <input id="signup-first" type="text" class="form-control" name="firstname" placeholder="First name" value="<?php echo (isset($_SESSION['firstname'])) ? htmlspecialchars($_SESSION['firstname']) : '' ?>" required>
        </div>
        <div class="col-sm-6 form-group">
          <label for="signup-last">Last name</label>
          <input id="signup-last" type="text" class="form-control" name="lastname" placeholder="Last name" value="<?php echo (isset($_SESSION['lastname'])) ? htmlspecialchars($_SESSION['lastname']) : '' ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label for="signup-email">Email address</label>
        <input id="signup-email" type="email" class="form-control" name="email" placeholder="you@example.com" value="<?php echo (isset($_SESSION['email'])) ? htmlspecialchars($_SESSION['email']) : '' ?>" required>
      </div>
      <div class="row">
        <div class="col-sm-6 form-group">
          <label for="signup-pass">Password (min 6 chars)</label>
          <div class="input-group">
            <input id="signup-pass" type="password" class="form-control" name="password" minlength="6" placeholder="Create password" required>
            <span class="input-group-btn">
              <button type="button" class="btn btn-default toggle-pw" data-target="#signup-pass" style="height:40px;" title="Show or hide password"><i class="fa fa-eye"></i></button>
            </span>
          </div>
        </div>
        <div class="col-sm-6 form-group">
          <label for="signup-repass">Confirm password</label>
          <div class="input-group">
            <input id="signup-repass" type="password" class="form-control" name="repassword" minlength="6" placeholder="Repeat password" required>
            <span class="input-group-btn">
              <button type="button" class="btn btn-default toggle-pw" data-target="#signup-repass" style="height:40px;" title="Show or hide password"><i class="fa fa-eye"></i></button>
            </span>
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-lg btn-block fk-btn-primary" name="signup"><i class="fa fa-user-plus"></i> Create Account</button>
    </form>

    <div class="ako-auth-links">
      <span>Already have an account? <a href="login.php">Sign in</a></span>
      <a href="index.php"><i class="fa fa-home"></i> Home</a>
    </div>
  </div>
</div>

<?php include 'includes/scripts.php' ?>
<?php include 'includes/feedback_modal.php'; ?>
<script>
$(function(){
  $('.toggle-pw').on('click', function(){
    var input = $($(this).data('target'));
    var isPw = input.attr('type') === 'password';
    input.attr('type', isPw ? 'text' : 'password');
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
  });
});
</script>
</body>
</html>