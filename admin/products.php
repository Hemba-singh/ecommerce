<?php include 'includes/session.php'; ?>
<?php
  $conditions = [];
  $catid = 0;
  if(isset($_GET['category']) && (int)$_GET['category'] > 0){
    $catid = (int)$_GET['category'];
    $conditions[] = 'category_id = ' . $catid;
  }
  $stockFilter = $_GET['stock'] ?? 'all';
  if($stockFilter === 'out'){
    $conditions[] = 'stock <= 0';
  } elseif($stockFilter === 'low'){
    $conditions[] = 'stock > 0 AND stock <= 5';
  } elseif($stockFilter === 'in'){
    $conditions[] = 'stock > 5';
  }
  $where = !empty($conditions) ? ('WHERE ' . implode(' AND ', $conditions)) : '';
?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Product List
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>Products</li>
        <li class="active">Product List</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              ".$_SESSION['error']."
            </div>
          ";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              ".$_SESSION['success']."
            </div>
          ";
          unset($_SESSION['success']);
        }
      ?>
      <?php
        $connCnt = $pdo->open();
        $outCount = (int)$connCnt->query("SELECT COUNT(*) FROM products WHERE stock <= 0")->fetchColumn();
        $lowCount = (int)$connCnt->query("SELECT COUNT(*) FROM products WHERE stock > 0 AND stock <= 5")->fetchColumn();
        $allCount = (int)$connCnt->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $pdo->close();
        if ($outCount > 0 || $lowCount > 0):
      ?>
      <div class="alert <?php echo $outCount > 0 ? 'alert-danger' : 'alert-warning'; ?> alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="icon fa fa-warning"></i> Stock Alert</h4>
        <?php if($outCount > 0): ?><b><?php echo $outCount; ?></b> product(s) are currently <b>Out of Stock</b>. <?php endif; ?>
        <?php if($lowCount > 0): ?><b><?php echo $lowCount; ?></b> product(s) are running <b>Low on Stock (&le;5)</b>.<?php endif; ?>
      </div>
      <?php endif; ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
              <div>
                <a href="#addnew" data-toggle="modal" class="btn btn-primary btn-sm btn-flat" id="addproduct"><i class="fa fa-plus"></i> New</a>
                <a href="#bulkUpload" data-toggle="modal" class="btn btn-success btn-sm btn-flat"><i class="fa fa-upload"></i> Bulk Upload (CSV)</a>
              </div>
              <div class="btn-group btn-group-sm">
                <a href="products.php" class="btn <?php echo $stockFilter === 'all' ? 'btn-primary' : 'btn-default'; ?>">All (<?php echo $allCount; ?>)</a>
                <a href="products.php?stock=out" class="btn <?php echo $stockFilter === 'out' ? 'btn-danger' : 'btn-default'; ?>">Out of Stock (<?php echo $outCount; ?>)</a>
                <a href="products.php?stock=low" class="btn <?php echo $stockFilter === 'low' ? 'btn-warning' : 'btn-default'; ?>">Low Stock (<?php echo $lowCount; ?>)</a>
                <a href="products.php?stock=in" class="btn <?php echo $stockFilter === 'in' ? 'btn-success' : 'btn-default'; ?>">In Stock</a>
              </div>
              <div class="pull-right">
                <form class="form-inline">
                  <div class="form-group">
                    <label>Category: </label>
                    <select class="form-control input-sm" id="select_category">
                      <option value="0">ALL</option>
                      <?php
                        $conn = $pdo->open();

                        $stmt = $conn->prepare("SELECT * FROM category");
                        $stmt->execute();

                        foreach($stmt as $crow){
                          $selected = ($crow['id'] == $catid) ? 'selected' : ''; 
                          echo "
                            <option value='".$crow['id']."' ".$selected.">".$crow['name']."</option>
                          ";
                        }

                        $pdo->close();
                      ?>
                    </select>
                  </div>
                </form>
              </div>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Name</th>
                  <th>Photo</th>
                  <th>Description</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Featured</th>
                  <th>Views Today</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();

                    try{
                      $now = date('Y-m-d');
                      $stmt = $conn->prepare("SELECT * FROM products $where");
                      $stmt->execute();
                      foreach($stmt as $row){
                        $image = (!empty($row['photo'])) ? '../images/'.$row['photo'] : '../images/noimage.jpg';
                        $counter = ($row['date_view'] == $now) ? $row['counter'] : 0;
                        $stockVal = isset($row['stock']) ? (int)$row['stock'] : 25;
                        if ($stockVal <= 0) {
                          $stockLabel = "<span class='label label-danger'>Out of Stock (0)</span>";
                        } elseif ($stockVal <= 5) {
                          $stockLabel = "<span class='label label-warning'>Low (".$stockVal.")</span>";
                        } else {
                          $stockLabel = "<span class='label label-success'>".$stockVal."</span>";
                        }
                        $featuredLabel = !empty($row['is_featured']) ? "<span class='label label-primary'>Featured</span>" : "<span class='text-muted'>-</span>";
                        if(!empty($row['badge'])){
                          $featuredLabel .= " <span class='label label-warning'>".htmlspecialchars($row['badge'])."</span>";
                        }
                        echo "
                          <tr>
                            <td>".$row['name']."</td>
                            <td>
                              <img src='".$image."' height='30px' width='30px'>
                              <span class='pull-right'><a href='#edit_photo' class='photo' data-toggle='modal' data-id='".$row['id']."'><i class='fa fa-edit'></i></a></span>
                            </td>
                            <td><a href='#description' data-toggle='modal' class='btn btn-info btn-sm btn-flat desc' data-id='".$row['id']."'><i class='fa fa-search'></i> View</a></td>
                            <td>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format($row['price'], 2)."</td>
                            <td>".$stockLabel."</td>
                            <td>".$featuredLabel."</td>
                            <td>".$counter."</td>
                            <td style='white-space:nowrap;'>
                              <button class='btn btn-warning btn-sm restock-btn btn-flat' data-id='".$row['id']."' data-name='".htmlspecialchars($row['name'], ENT_QUOTES)."' data-stock='".$stockVal."'><i class='fa fa-refresh'></i> Restock</button>
                              <button class='btn btn-success btn-sm edit btn-flat' data-id='".$row['id']."'><i class='fa fa-edit'></i> Edit</button>
                              <button class='btn btn-danger btn-sm delete btn-flat' data-id='".$row['id']."'><i class='fa fa-trash'></i> Delete</button>
                            </td>
                          </tr>
                        ";
                      }
                    }
                    catch(PDOException $e){
                      echo $e->getMessage();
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
    <?php include 'includes/products_modal.php'; ?>
    <?php include 'includes/products_modal2.php'; ?>

</div>
<!-- ./wrapper -->

<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
  $(document).on('click', '.edit', function(e){
    e.preventDefault();
    $('#edit').modal('show');
    var id = $(this).data('id');
    getRow(id);
  });

  $(document).on('click', '.delete', function(e){
    e.preventDefault();
    $('#delete').modal('show');
    var id = $(this).data('id');
    getRow(id);
  });

  $(document).on('click', '.photo', function(e){
    e.preventDefault();
    var id = $(this).data('id');
    getRow(id);
  });

  $(document).on('click', '.desc', function(e){
    e.preventDefault();
    var id = $(this).data('id');
    getRow(id);
  });

  $('#select_category').change(function(){
    var val = $(this).val();
    if(val == 0){
      window.location = 'products.php';
    }
    else{
      window.location = 'products.php?category='+val;
    }
  });

  $('#addproduct').click(function(e){
    e.preventDefault();
    getCategory();
  });

  $("#addnew").on("hidden.bs.modal", function () {
      $('.append_items').remove();
  });

  $("#edit").on("hidden.bs.modal", function () {
      $('.append_items').remove();
  });

});

function getRow(id){
  $.ajax({
    type: 'POST',
    url: 'products_row.php',
    data: {id:id},
    dataType: 'json',
    success: function(response){
      $('#desc').html(response.description);
      $('.name').html(response.prodname);
      $('.prodid').val(response.prodid);
      $('#edit_name').val(response.prodname);
      $('#catselected').val(response.category_id).html(response.catname);
      $('#edit_price').val(response.price);
      $('#edit_stock').val(response.stock);
      $('#edit_badge').val(response.badge);
      $('#edit_featured').prop('checked', response.is_featured == 1);
      CKEDITOR.instances["editor2"].setData(response.description);
      getCategory();
    }
  });
}
function getCategory(){
  $.ajax({
    type: 'POST',
    url: 'category_fetch.php',
    dataType: 'json',
    success:function(response){
      $('#category').append(response);
      $('#edit_category').append(response);
    }
  });
}
</script>

<!-- Quick Restock Modal -->
<div class="modal fade" id="restockModal">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <form method="POST" action="products_restock.php">
        <input type="hidden" name="id" id="rs_id">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Quick Restock</b></h4>
        </div>
        <div class="modal-body">
          <p id="rs_name" style="font-weight:700;"></p>
          <div class="form-group">
            <label for="rs_stock">New Stock Quantity</label>
            <input type="number" id="rs_stock" name="stock" class="form-control" min="0" required>
          </div>
          <label><input type="checkbox" name="notify_customers" value="1" checked> Push "Back in Stock" alert to customers</label>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
          <button type="submit" name="restock" class="btn btn-warning btn-flat"><i class="fa fa-check"></i> Update Stock</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
$(function(){
  $(document).on('click', '.restock-btn', function(){
    $('#rs_id').val($(this).data('id'));
    $('#rs_name').text($(this).data('name'));
    $('#rs_stock').val($(this).data('stock') > 0 ? $(this).data('stock') : 25);
    $('#restockModal').modal('show');
  });
});
</script>
</body>
</html>
