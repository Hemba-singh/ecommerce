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
      <p><?php echo htmlspecialchars($cms['site_tagline'] ?? 'Live Easy'); ?> — your trusted marketplace for tech and everyday essentials.</p>
      <ul class="ako-auth-perks">
        <li><i class="fa fa-shield"></i> 100% genuine products</li>
        <li><i class="fa fa-truck"></i> Fast doorstep delivery</li>
        <li><i class="fa fa-history"></i> Live order tracking</li>
      </ul>
    </div>
    <div style="margin-top:24px; font-size:12px; color:rgba(255,255,255,0.75);">
      <a href="index.php" style="color:#fff; font-weight:600;"><i class="fa fa-arrow-left"></i> Back to Store</a>
    </div>
  </div>
  <div class="ako-auth-main">
    <h1 class="ako-auth-title">Welcome back</h1>
    <p class="ako-auth-sub">Sign in to manage your cart and orders.</p>

    <?php
      if(isset($_SESSION['error'])){
        echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
      }
    ?>

    <form action="verify.php" method="POST">
      <div class="form-group">
        <label for="login-email">Email address</label>
        <input id="login-email" type="email" class="form-control" name="email" placeholder="you@example.com" required>
      </div>
      <div class="form-group">
        <label for="login-password">Password</label>
        <div class="input-group">
          <input id="login-password" type="password" class="form-control" name="password" placeholder="Enter your password" required>
          <span class="input-group-btn">
            <button type="button" class="btn btn-default toggle-pw" data-target="#login-password" style="height:40px;" title="Show or hide password"><i class="fa fa-eye"></i></button>
          </span>
        </div>
      </div>
      <button type="submit" class="btn btn-lg btn-block fk-btn-primary" name="login"><i class="fa fa-sign-in"></i> Sign In</button>
    </form>

    <div class="ako-auth-links">
      <a href="password_forgot.php">Forgot password?</a>
      <a href="signup.php">Create an account</a>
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