<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition ako-auth-body">
<div class="ako-auth-wrap" style="max-width: 520px;">
  <div class="ako-auth-main" style="width: 100%;">
    <h1 class="ako-auth-title">Reset your password</h1>
    <p class="ako-auth-sub">Enter the email address associated with your <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?> account.</p>

    <?php
      if(isset($_SESSION['error'])){
        echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
      }
    ?>

    <form action="reset.php" method="POST">
      <div class="form-group">
        <label for="forgot-email">Email address</label>
        <input id="forgot-email" type="email" class="form-control" name="email" placeholder="you@example.com" required>
      </div>
      <button type="submit" class="btn btn-lg btn-block fk-btn-primary" name="reset"><i class="fa fa-paper-plane"></i> Send Reset Link</button>
    </form>

    <div class="ako-auth-links">
      <a href="login.php">Back to Sign In</a>
      <a href="index.php"><i class="fa fa-home"></i> Home</a>
    </div>
  </div>
</div>

<?php include 'includes/scripts.php' ?>
<?php include 'includes/feedback_modal.php'; ?>
</body>
</html>