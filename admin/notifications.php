<?php include 'includes/session.php'; ?>
<?php
  $conn = $pdo->open();
  $allCats = $conn->query("SELECT name, cat_slug FROM category ORDER BY name ASC")->fetchAll();
  $allProds = $conn->query("SELECT name, slug FROM products ORDER BY name ASC")->fetchAll();
  $allUsers = $conn->query("SELECT id, firstname, lastname, email FROM users WHERE type = 0 ORDER BY firstname ASC")->fetchAll();
  $allNotifs = $conn->query("SELECT cms_notifications.*, users.firstname, users.lastname, users.email FROM cms_notifications LEFT JOIN users ON users.id = cms_notifications.target_user_id ORDER BY cms_notifications.created_at DESC, cms_notifications.id DESC")->fetchAll();
  $pdo->close();
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Customer Notifications &amp; Push Alerts</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>Engagement</li>
        <li class="active">Notifications</li>
      </ol>
    </section>

    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "<div class='alert alert-danger alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['error']."</div>";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "<div class='alert alert-success alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button>".$_SESSION['success']."</div>";
          unset($_SESSION['success']);
        }
      ?>

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
              <a href="#addNotif" data-toggle="modal" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-bell"></i> Push New Notification</a>
              <span class="text-muted" style="font-size:13px;">Broadcast offers, discounts, restock alerts, or reminders to website &amp; device notifications.</span>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Type</th>
                  <th>Title &amp; Message</th>
                  <th>Target</th>
                  <th>Link</th>
                  <th>Push Alert</th>
                  <th>Status</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    foreach($allNotifs as $row){
                      $typeColors = [
                        'Offer' => 'label-primary',
                        'Discount' => 'label-danger',
                        'Restock' => 'label-success',
                        'Reminder' => 'label-warning',
                        'Order' => 'label-info',
                      ];
                      $tCls = $typeColors[$row['type']] ?? 'label-default';
                      $targetLabel = ((int)$row['target_user_id'] === 0)
                        ? "<span class='label label-default'>All Customers</span>"
                        : htmlspecialchars(trim(($row['firstname'] ?? '').' '.($row['lastname'] ?? '')).' ('.($row['email'] ?? '').')');
                      $pushLabel = $row['is_push'] ? "<span class='label label-warning'><i class='fa fa-bolt'></i> Push On</span>" : "<span class='text-muted'>Bell Only</span>";
                      $isActive = (int)$row['is_active'] === 1;
                      $statusBtn = "<form method='POST' action='notifications_action.php' style='display:inline;'>
                        <input type='hidden' name='id' value='".$row['id']."'>
                        <input type='hidden' name='next_active' value='".($isActive ? 0 : 1)."'>
                        <button type='submit' name='toggle' class='btn btn-xs ".($isActive ? 'btn-success' : 'btn-default')."'>".($isActive ? 'Active' : 'Hidden')."</button>
                      </form>";
                      echo "
                        <tr>
                          <td><span class='label {$tCls}'>".htmlspecialchars($row['type'])."</span></td>
                          <td>
                            <b>".htmlspecialchars($row['title'])."</b><br>
                            <small class='text-muted'>".htmlspecialchars($row['message'])."</small>
                          </td>
                          <td>".$targetLabel."</td>
                          <td><code>".htmlspecialchars($row['link_url'])."</code></td>
                          <td>".$pushLabel."</td>
                          <td>".$statusBtn."</td>
                          <td style='white-space:nowrap;'>
                            <form method='POST' action='notifications_action.php' style='display:inline;'>
                              <input type='hidden' name='id' value='".$row['id']."'>
                              <button type='submit' name='repush' class='btn btn-info btn-sm btn-flat' title='Re-push notification to customers'><i class='fa fa-paper-plane'></i> Push</button>
                            </form>
                            <button class='btn btn-success btn-sm btn-flat edit-notif'
                              data-id='".$row['id']."'
                              data-type='".htmlspecialchars($row['type'], ENT_QUOTES)."'
                              data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'
                              data-message='".htmlspecialchars($row['message'], ENT_QUOTES)."'
                              data-link='".htmlspecialchars($row['link_url'], ENT_QUOTES)."'
                              data-target='".(int)$row['target_user_id']."'
                              data-push='".(int)$row['is_push']."'
                              data-active='".(int)$row['is_active']."'><i class='fa fa-edit'></i> Edit</button>
                            <button class='btn btn-danger btn-sm btn-flat delete-notif' data-id='".$row['id']."' data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'><i class='fa fa-trash'></i> Delete</button>
                          </td>
                        </tr>
                      ";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Add Notification Modal -->
  <div class="modal fade" id="addNotif">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="notifications_action.php">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Push New Customer Notification</b></h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Notification Type</label>
                <select name="type" class="form-control">
                  <option value="Offer">Offer</option>
                  <option value="Discount">Discount</option>
                  <option value="Restock">Product Restock</option>
                  <option value="Reminder">Reminder</option>
                  <option value="Order">Order Update</option>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Target Audience</label>
                <select name="target_user_id" class="form-control">
                  <option value="0">All Customers (Broadcast)</option>
                  <?php foreach($allUsers as $u): ?>
                    <option value="<?php echo (int)$u['id']; ?>"><?php echo htmlspecialchars($u['firstname'].' '.$u['lastname'].' ('.$u['email'].')'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Title</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. Weekend Flash Discount — 25% Off!" required>
            </div>
            <div class="form-group">
              <label>Message</label>
              <textarea name="message" rows="3" class="form-control" placeholder="Write a clear message for customers..." required></textarea>
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Quick Link: Category</label>
                <select class="form-control notif-link-picker" data-target="#add_notif_link">
                  <option value="">-- Select Category --</option>
                  <?php foreach($allCats as $c): ?>
                    <option value="category.php?category=<?php echo urlencode($c['cat_slug']); ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Quick Link: Product</label>
                <select class="form-control notif-link-picker" data-target="#add_notif_link">
                  <option value="">-- Select Product --</option>
                  <?php foreach($allProds as $p): ?>
                    <option value="product.php?product=<?php echo urlencode($p['slug']); ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Redirect URL</label>
              <input type="text" id="add_notif_link" name="link_url" class="form-control" value="deals.php" required>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <label><input type="checkbox" name="is_push" value="1" checked> Show Live Push Alert Popup</label>
              </div>
              <div class="col-sm-6">
                <label><input type="checkbox" name="is_active" value="1" checked> Active Immediately</label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="add" class="btn btn-primary btn-flat"><i class="fa fa-paper-plane"></i> Save &amp; Push</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Notification Modal -->
  <div class="modal fade" id="editNotif">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="notifications_action.php">
          <input type="hidden" name="id" id="en_id">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Edit Notification</b></h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Notification Type</label>
                <select name="type" id="en_type" class="form-control">
                  <option value="Offer">Offer</option>
                  <option value="Discount">Discount</option>
                  <option value="Restock">Restock</option>
                  <option value="Reminder">Reminder</option>
                  <option value="Order">Order Update</option>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Target Audience</label>
                <select name="target_user_id" id="en_target" class="form-control">
                  <option value="0">All Customers (Broadcast)</option>
                  <?php foreach($allUsers as $u): ?>
                    <option value="<?php echo (int)$u['id']; ?>"><?php echo htmlspecialchars($u['firstname'].' '.$u['lastname'].' ('.$u['email'].')'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Title</label>
              <input type="text" name="title" id="en_title" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Message</label>
              <textarea name="message" id="en_message" rows="3" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Redirect URL</label>
              <input type="text" name="link_url" id="en_link" class="form-control" required>
            </div>
            <div class="row">
              <div class="col-sm-6">
                <label><input type="checkbox" name="is_push" id="en_push" value="1"> Show Live Push Alert Popup</label>
              </div>
              <div class="col-sm-6">
                <label><input type="checkbox" name="is_active" id="en_active" value="1"> Active</label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="edit" class="btn btn-success btn-flat"><i class="fa fa-check-square-o"></i> Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Notification Modal -->
  <div class="modal fade" id="deleteNotif">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="notifications_action.php">
          <input type="hidden" name="id" id="dn_id">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Delete Notification</b></h4>
          </div>
          <div class="modal-body text-center">
            <p>Delete notification <b id="dn_title"></b>?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Cancel</button>
            <button type="submit" name="delete" class="btn btn-danger btn-flat"><i class="fa fa-trash"></i> Delete</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>
</div>
<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
  $(document).on('change', '.notif-link-picker', function(){
    var v = $(this).val();
    if (v) $($(this).data('target')).val(v);
  });
  $(document).on('click', '.edit-notif', function(){
    $('#en_id').val($(this).data('id'));
    $('#en_type').val($(this).data('type'));
    $('#en_target').val($(this).data('target'));
    $('#en_title').val($(this).data('title'));
    $('#en_message').val($(this).data('message'));
    $('#en_link').val($(this).data('link'));
    $('#en_push').prop('checked', $(this).data('push') == 1);
    $('#en_active').prop('checked', $(this).data('active') == 1);
    $('#editNotif').modal('show');
  });
  $(document).on('click', '.delete-notif', function(){
    $('#dn_id').val($(this).data('id'));
    $('#dn_title').text($(this).data('title'));
    $('#deleteNotif').modal('show');
  });
});
</script>
</body>
</html>
