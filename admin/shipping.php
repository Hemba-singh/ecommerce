<?php include 'includes/session.php'; ?>
<?php
  $conn = $pdo->open();
  $zones = $conn->query("SELECT * FROM cms_shipping_zones ORDER BY id DESC")->fetchAll();
  $pdo->close();
  $sym = htmlspecialchars($cms['currency_symbol'] ?? '$');
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Shipping Charge Management (Pincode &amp; Location)</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>CMS</li>
        <li class="active">Shipping Charges</li>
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
              <a href="#addShip" data-toggle="modal" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> Add Shipping Zone / Pincode Rule</a>
              <span class="text-muted" style="font-size:13px;">Use exact pincodes (e.g. <code>44600</code>), prefixes (<code>110*,400*</code>), or <code>*</code> for default shipping.</span>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Location Name</th>
                  <th>Pincode / Prefix</th>
                  <th>Shipping Charge</th>
                  <th>Free Above</th>
                  <th>Est. Delivery</th>
                  <th>Status</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    foreach($zones as $row){
                      $freeLabel = ((float)$row['free_above'] > 0) ? ($sym . ' ' . number_format((float)$row['free_above'], 2)) : 'Never';
                      $status = $row['is_active'] ? "<span class='label label-success'>Active</span>" : "<span class='label label-default'>Hidden</span>";
                      echo "
                        <tr>
                          <td><b>".htmlspecialchars($row['location_name'])."</b></td>
                          <td><code>".htmlspecialchars($row['pincode_pattern'])."</code></td>
                          <td><b>".$sym." ".number_format((float)$row['shipping_charge'], 2)."</b></td>
                          <td>".$freeLabel."</td>
                          <td>".htmlspecialchars($row['estimated_days'])."</td>
                          <td>".$status."</td>
                          <td style='white-space:nowrap;'>
                            <button class='btn btn-success btn-sm btn-flat edit-ship'
                              data-id='".$row['id']."'
                              data-location='".htmlspecialchars($row['location_name'], ENT_QUOTES)."'
                              data-pincode='".htmlspecialchars($row['pincode_pattern'], ENT_QUOTES)."'
                              data-charge='".htmlspecialchars($row['shipping_charge'], ENT_QUOTES)."'
                              data-free='".htmlspecialchars($row['free_above'], ENT_QUOTES)."'
                              data-days='".htmlspecialchars($row['estimated_days'], ENT_QUOTES)."'
                              data-active='".(int)$row['is_active']."'><i class='fa fa-edit'></i> Edit</button>
                            <button class='btn btn-danger btn-sm btn-flat delete-ship' data-id='".$row['id']."' data-location='".htmlspecialchars($row['location_name'], ENT_QUOTES)."'><i class='fa fa-trash'></i> Delete</button>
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

  <!-- Add Shipping Rule Modal -->
  <div class="modal fade" id="addShip">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="shipping_action.php">
          <input type="hidden" name="region_id" value="0">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Add Shipping Charge Rule</b></h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Location / Zone Name</label>
              <input type="text" name="location_name" class="form-control" placeholder="e.g. Metro Cities" required>
            </div>
            <div class="form-group">
              <label>Pincode Pattern (comma-separated, e.g. <code>400001,400*</code> or <code>*</code>)</label>
              <input type="text" name="pincode_pattern" class="form-control" value="*" required>
            </div>
            <div class="row">
              <div class="col-sm-4 form-group">
                <label>Shipping Charge</label>
                <input type="number" step="0.01" min="0" name="shipping_charge" class="form-control" value="5.00" required>
              </div>
              <div class="col-sm-4 form-group">
                <label>Free Above (0 = none)</label>
                <input type="number" step="0.01" min="0" name="free_above" class="form-control" value="0.00" required>
              </div>
              <div class="col-sm-4 form-group">
                <label>Est. Delivery</label>
                <input type="text" name="estimated_days" class="form-control" value="2-4 Days" required>
              </div>
            </div>
            <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="add" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Save Rule</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Shipping Rule Modal -->
  <div class="modal fade" id="editShip">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="shipping_action.php">
          <input type="hidden" name="id" id="es_id">
          <input type="hidden" name="region_id" value="0">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Edit Shipping Charge Rule</b></h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Location / Zone Name</label>
              <input type="text" name="location_name" id="es_location" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Pincode Pattern</label>
              <input type="text" name="pincode_pattern" id="es_pincode" class="form-control" required>
            </div>
            <div class="row">
              <div class="col-sm-4 form-group">
                <label>Shipping Charge</label>
                <input type="number" step="0.01" min="0" name="shipping_charge" id="es_charge" class="form-control" required>
              </div>
              <div class="col-sm-4 form-group">
                <label>Free Above (0 = none)</label>
                <input type="number" step="0.01" min="0" name="free_above" id="es_free" class="form-control" required>
              </div>
              <div class="col-sm-4 form-group">
                <label>Est. Delivery</label>
                <input type="text" name="estimated_days" id="es_days" class="form-control" required>
              </div>
            </div>
            <label><input type="checkbox" name="is_active" id="es_active" value="1"> Active</label>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="edit" class="btn btn-success btn-flat"><i class="fa fa-check-square-o"></i> Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Shipping Rule Modal -->
  <div class="modal fade" id="deleteShip">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="shipping_action.php">
          <input type="hidden" name="id" id="ds_id">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Delete Shipping Rule</b></h4>
          </div>
          <div class="modal-body text-center">
            <p>Delete shipping rule for <b id="ds_location"></b>?</p>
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
  $(document).on('click', '.edit-ship', function(){
    $('#es_id').val($(this).data('id'));
    $('#es_location').val($(this).data('location'));
    $('#es_pincode').val($(this).data('pincode'));
    $('#es_charge').val($(this).data('charge'));
    $('#es_free').val($(this).data('free'));
    $('#es_days').val($(this).data('days'));
    $('#es_active').prop('checked', $(this).data('active') == 1);
    $('#editShip').modal('show');
  });
  $(document).on('click', '.delete-ship', function(){
    $('#ds_id').val($(this).data('id'));
    $('#ds_location').text($(this).data('location'));
    $('#deleteShip').modal('show');
  });
});
</script>
</body>
</html>
