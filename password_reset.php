<?php include 'includes/session.php'; ?>
<?php
  if(!isset($_GET['code']) OR !isset($_GET['user'])){
    header('location: index.php');
    exit(); 
  }
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition ako-auth-body">
<div class="ako-auth-wrap" style="max-width: 520px;">
  <div class="ako-auth-main" style="width: 100%;">
    <h1 class="ako-auth-title">Set a new password</h1>
    <p class="ako-auth-sub">Choose a strong password for your <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?> account.</p>

    <?php
      if(isset($_SESSION['error'])){
        echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
        unset($_SESSION['error']);
      }
    ?>

    <form action="password_new.php?code=<?php echo urlencode($_GET['code']); ?>&user=<?php echo urlencode($_GET['user']); ?>" method="POST">
      <div class="form-group">
        <label for="reset-pass">New password</label>
        <input id="reset-pass" type="password" class="form-control" name="password" placeholder="Enter new password" required>
      </div>
      <div class="form-group">
        <label for="reset-repass">Confirm new password</label>
        <input id="reset-repass" type="password" class="form-control" name="repassword" placeholder="Repeat new password" required>
      </div>
      <button type="submit" class="btn btn-lg btn-block fk-btn-primary" name="reset"><i class="fa fa-check-square-o"></i> Update Password</button>
    </form>

    <div class="ako-auth-links">
      <a href="login.php">Back to Sign In</a>
      <a href="index.php"><i class="fa fa-home"></i> Home</a>
    </div>
  </div>
</div>

<?php include 'includes/scripts.php' ?>
</body>
</html>