<?php include 'includes/session.php'; ?>
<?php
  $conn = $pdo->open();
  if(isset($_POST['mark_read'])){
    $stmt = $conn->prepare("UPDATE contact_messages SET status='read' WHERE id=:id");
    $stmt->execute(['id' => (int)$_POST['id']]);
    $_SESSION['success'] = 'Message marked as read.';
    header('location: messages.php');
    exit();
  }
  if(isset($_POST['delete'])){
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id=:id");
    $stmt->execute(['id' => (int)$_POST['id']]);
    $_SESSION['success'] = 'Message deleted.';
    header('location: messages.php');
    exit();
  }
  $pdo->close();
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Contact Messages</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Messages</li>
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
                  <th>Date</th>
                  <th>Sender</th>
                  <th>Email</th>
                  <th>Subject</th>
                  <th>Message</th>
                  <th>Status</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();
                    $stmt = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
                    foreach($stmt as $row){
                      $badge = ($row['status'] === 'unread') ? "<span class='label label-warning'>Unread</span>" : "<span class='label label-success'>Read</span>";
                      echo "
                        <tr>
                          <td>".date('M d, Y H:i', strtotime($row['created_at']))."</td>
                          <td>".htmlspecialchars($row['name'])."</td>
                          <td>".htmlspecialchars($row['email'])."</td>
                          <td>".htmlspecialchars($row['subject'])."</td>
                          <td>".nl2br(htmlspecialchars($row['message']))."</td>
                          <td>".$badge."</td>
                          <td>
                            <form method='POST' style='display:inline;'>
                              <input type='hidden' name='id' value='".$row['id']."'>
                              ".($row['status'] === 'unread' ? "<button type='submit' name='mark_read' class='btn btn-info btn-xs btn-flat'><i class='fa fa-check'></i> Mark Read</button> " : "")."
                              <button type='submit' name='delete' class='btn btn-danger btn-xs btn-flat' onclick=\"return confirm('Delete this message?');\"><i class='fa fa-trash'></i></button>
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
