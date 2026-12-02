<?php include 'includes/session.php'; ?>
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
        Sales History
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sales</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "<div class='alert alert-danger alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button><h4><i class='icon fa fa-warning'></i> Error!</h4>".$_SESSION['error']."</div>";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "<div class='alert alert-success alert-dismissible'><button type='button' class='close' data-dismiss='alert'>&times;</button><h4><i class='icon fa fa-check'></i> Success!</h4>".$_SESSION['success']."</div>";
          unset($_SESSION['success']);
        }
      ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <?php
              $statusFilter = $_GET['status'] ?? 'all';
              $connCnt = $pdo->open();
              $cntAll = (int)$connCnt->query("SELECT COUNT(*) FROM sales")->fetchColumn();
              $cntPending = (int)$connCnt->query("SELECT COUNT(*) FROM sales WHERE LOWER(COALESCE(status,'Pending')) IN ('pending','processing','shipped')")->fetchColumn();
              $cntCompleted = (int)$connCnt->query("SELECT COUNT(*) FROM sales WHERE LOWER(COALESCE(status,'Pending')) = 'delivered'")->fetchColumn();
              $cntCancelled = (int)$connCnt->query("SELECT COUNT(*) FROM sales WHERE LOWER(COALESCE(status,'Pending')) = 'cancelled'")->fetchColumn();
              $pdo->close();
            ?>
            <div class="box-header with-border" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
              <div class="btn-group btn-group-sm">
                <a href="sales.php" class="btn <?php echo $statusFilter === 'all' ? 'btn-primary' : 'btn-default'; ?>">All Orders (<?php echo $cntAll; ?>)</a>
                <a href="sales.php?status=pending" class="btn <?php echo $statusFilter === 'pending' ? 'btn-warning' : 'btn-default'; ?>">Pending &amp; Active (<?php echo $cntPending; ?>)</a>
                <a href="sales.php?status=completed" class="btn <?php echo $statusFilter === 'completed' ? 'btn-success' : 'btn-default'; ?>">Completed (<?php echo $cntCompleted; ?>)</a>
                <a href="sales.php?status=cancelled" class="btn <?php echo $statusFilter === 'cancelled' ? 'btn-danger' : 'btn-default'; ?>">Cancelled (<?php echo $cntCancelled; ?>)</a>
              </div>
              <div class="pull-right">
                <form method="POST" class="form-inline" action="sales_print.php">
                  <div class="input-group">
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="text" class="form-control pull-right col-sm-8" id="reservation" name="date_range">
                  </div>
                  <button type="submit" class="btn btn-success btn-sm btn-flat" name="print"><span class="glyphicon glyphicon-print"></span> Print</button>
                </form>
              </div>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th class="hidden"></th>
                  <th>Date</th>
                  <th>Buyer Name</th>
                  <th>Transaction#</th>
                  <th>Payment</th>
                  <th>Status</th>
                  <th>Amount</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();

                    try{
                      $whereSql = '';
                      if ($statusFilter === 'pending') {
                        $whereSql = " WHERE LOWER(COALESCE(sales.status,'Pending')) IN ('pending','processing','shipped')";
                      } elseif ($statusFilter === 'completed') {
                        $whereSql = " WHERE LOWER(COALESCE(sales.status,'Pending')) = 'delivered'";
                      } elseif ($statusFilter === 'cancelled') {
                        $whereSql = " WHERE LOWER(COALESCE(sales.status,'Pending')) = 'cancelled'";
                      }
                      $stmt = $conn->prepare("SELECT *, sales.id AS salesid FROM sales LEFT JOIN users ON users.id=sales.user_id $whereSql ORDER BY sales_date DESC, sales.id DESC");
                      $stmt->execute();
                      foreach($stmt as $row){
                        $stmt = $conn->prepare("SELECT * FROM details LEFT JOIN products ON products.id=details.product_id WHERE details.sales_id=:id");
                        $stmt->execute(['id'=>$row['salesid']]);
                        $total = 0;
                        foreach($stmt as $details){
                          $subtotal = $details['price']*$details['quantity'];
                          $total += $subtotal;
                        }
                        $orderStatus = $row['status'] ?? 'Pending';
                        $payMethod = $row['payment_method'] ?? 'PayPal';
                        echo "
                          <tr>
                            <td class='hidden'></td>
                            <td>".date('M d, Y', strtotime($row['sales_date']))."</td>
                            <td>".$row['firstname'].' '.$row['lastname']."</td>
                            <td>".$row['pay_id']."</td>
                            <td>".htmlspecialchars($payMethod)."</td>
                            <td>".akoimart_status_badge($orderStatus)."</td>
                            <td>".htmlspecialchars($cms['currency_symbol'] ?? '₹')." ".number_format($total, 2)."</td>
                            <td>
                              <button type='button' class='btn btn-info btn-sm btn-flat transact' data-id='".$row['salesid']."'><i class='fa fa-search'></i> View</button>
                              <button type='button' class='btn btn-warning btn-sm btn-flat edit-status' data-id='".$row['salesid']."' data-status='".htmlspecialchars($orderStatus)."' data-payid='".htmlspecialchars($row['pay_id'])."'><i class='fa fa-edit'></i> Status</button>
                              <button type='button' class='btn btn-danger btn-sm btn-flat delete-sale' data-id='".$row['salesid']."' data-payid='".htmlspecialchars($row['pay_id'])."'><i class='fa fa-trash'></i></button>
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
    <?php include '../includes/profile_modal.php'; ?>

    <!-- Update Order Status Modal -->
    <div class="modal fade" id="statusModal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Update Order Status: <span id="status_payid"></span></b></h4>
          </div>
          <form method="POST" action="sales_status.php">
            <div class="modal-body">
              <input type="hidden" name="id" id="status_sale_id">
              <div class="form-group">
                <label>Order Status</label>
                <select name="status" id="status_select" class="form-control">
                  <option value="Pending">Pending</option>
                  <option value="Processing">Processing</option>
                  <option value="Shipped">Shipped</option>
                  <option value="Delivered">Delivered</option>
                  <option value="Cancelled">Cancelled</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
              <button type="submit" name="update_status" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Delete Order Modal -->
    <div class="modal fade" id="deleteSaleModal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Delete Order</b></h4>
          </div>
          <form method="POST" action="sales_delete.php">
            <div class="modal-body text-center">
              <input type="hidden" name="id" id="delete_sale_id">
              <p>Are you sure you want to delete order:</p>
              <h3 id="delete_payid" class="bold"></h3>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
              <button type="submit" name="delete" class="btn btn-danger btn-flat"><i class="fa fa-trash"></i> Delete</button>
            </div>
          </form>
        </div>
      </div>
    </div>

</div>
<!-- ./wrapper -->

<?php include 'includes/scripts.php'; ?>
<!-- Date Picker -->
<script>
$(function(){
  //Date picker
  $('#datepicker_add').datepicker({
    autoclose: true,
    format: 'yyyy-mm-dd'
  })
  $('#datepicker_edit').datepicker({
    autoclose: true,
    format: 'yyyy-mm-dd'
  })

  //Timepicker
  $('.timepicker').timepicker({
    showInputs: false
  })

  //Date range picker
  $('#reservation').daterangepicker()
  //Date range picker with time picker
  $('#reservationtime').daterangepicker({ timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A' })
  //Date range as a button
  $('#daterange-btn').daterangepicker(
    {
      ranges   : {
        'Today'       : [moment(), moment()],
        'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month'  : [moment().startOf('month'), moment().endOf('month')],
        'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      startDate: moment().subtract(29, 'days'),
      endDate  : moment()
    },
    function (start, end) {
      $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
    }
  )
  
});
</script>
<script>
$(function(){
  $(document).on('click', '.transact', function(e){
    e.preventDefault();
    $('#transaction').modal('show');
    var id = $(this).data('id');
    $.ajax({
      type: 'POST',
      url: 'transact.php',
      data: {id:id},
      dataType: 'json',
      success:function(response){
        $('#date').html(response.date);
        $('#transid').html(response.transaction);
        $('#detail').prepend(response.list);
        $('#total').html(response.total);
      }
    });
  });

  $("#transaction").on("hidden.bs.modal", function () {
      $('.prepend_items').remove();
  });

  $(document).on('click', '.edit-status', function(e){
    e.preventDefault();
    $('#status_sale_id').val($(this).data('id'));
    $('#status_select').val($(this).data('status'));
    $('#status_payid').text($(this).data('payid'));
    $('#statusModal').modal('show');
  });

  $(document).on('click', '.delete-sale', function(e){
    e.preventDefault();
    $('#delete_sale_id').val($(this).data('id'));
    $('#delete_payid').text($(this).data('payid'));
    $('#deleteSaleModal').modal('show');
  });
});
</script>
</body>
</html>
