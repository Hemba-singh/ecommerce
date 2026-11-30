<?php include 'includes/session.php'; ?>
<?php
  if(isset($_POST['delete'])){
    $conn = $pdo->open();
    $stmt = $conn->prepare("DELETE FROM newsletter_subscribers WHERE id=:id");
    $stmt->execute(['id' => (int)$_POST['id']]);
    $pdo->close();
    $_SESSION['success'] = 'Subscriber removed.';
    header('location: subscribers.php');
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
      <h1>Newsletter Subscribers</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Subscribers</li>
      </ol>
    </section>

    <section class="content">
      <?php
        if(isset($_SESSION['success'])){
          echo "<div class='alert alert-success alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['success']."</div>";
          unset($_SESSION['success']);
        }
      ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Email</th>
                  <th>Subscribed On</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();
                    $stmt = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC");
                    foreach($stmt as $row){
                      echo "
                        <tr>
                          <td>".htmlspecialchars($row['email'])."</td>
                          <td>".date('M d, Y H:i', strtotime($row['created_at']))."</td>
                          <td>
                            <form method='POST' style='display:inline;'>
                              <input type='hidden' name='id' value='".$row['id']."'>
                              <button type='submit' name='delete' class='btn btn-danger btn-xs btn-flat' onclick=\"return confirm('Remove subscriber?');\"><i class='fa fa-trash'></i> Remove</button>
                            </form>
                          </td>
                        </tr>
                      ";
                    }
                    $pdo->close();
                  ?>
                </tbody>
              </table>
            </div>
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
