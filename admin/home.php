<?php 
  include 'includes/session.php';
  include 'includes/format.php'; 
?>
<?php 
  $today = date('Y-m-d');
  $year = date('Y');
  if(isset($_GET['year'])){
    $year = $_GET['year'];
  }

  $conn = $pdo->open();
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
        Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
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
      <!-- KPI Stat Cards -->
      <?php
        $curSym = htmlspecialchars($cms['currency_symbol'] ?? '₹');
        $curMonth = date('m');
        $curYear = date('Y');

        $stmtTodayOrders = $conn->prepare("SELECT COUNT(*) FROM sales WHERE sales_date = :sales_date");
        $stmtTodayOrders->execute(['sales_date' => $today]);
        $todayOrderCount = (int)$stmtTodayOrders->fetchColumn();

        $stmtTodaySales = $conn->prepare("SELECT details.quantity, products.price FROM details LEFT JOIN sales ON sales.id = details.sales_id LEFT JOIN products ON products.id = details.product_id WHERE sales.sales_date = :sales_date");
        $stmtTodaySales->execute(['sales_date' => $today]);
        $todaySalesTotal = 0.0;
        foreach($stmtTodaySales as $trow){
          $todaySalesTotal += ((float)$trow['price'] * (int)$trow['quantity']);
        }

        $stmtMonthOrders = $conn->prepare("SELECT COUNT(*) FROM sales WHERE MONTH(sales_date) = :m AND YEAR(sales_date) = :y");
        $stmtMonthOrders->execute(['m' => $curMonth, 'y' => $curYear]);
        $monthOrderCount = (int)$stmtMonthOrders->fetchColumn();

        $userCount = (int)$conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
      ?>
      <div class="row">
        <div class="col-lg-3 col-sm-6 col-xs-12">
          <div class="ako-kpi-card" style="--ako-kpi-accent: #296905;">
            <div class="ako-kpi-top">
              <div>
                <div class="ako-kpi-label">Today Orders</div>
                <h3 class="ako-kpi-value"><?php echo $todayOrderCount; ?></h3>
              </div>
              <div class="ako-kpi-icon" style="background:#eef5ea; color:#296905;">
                <i class="fa fa-shopping-bag"></i>
              </div>
            </div>
            <div class="ako-kpi-footer">
              <span class="text-muted"><?php echo date('M d, Y'); ?></span>
              <a href="sales.php">View Orders <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-xs-12">
          <div class="ako-kpi-card" style="--ako-kpi-accent: #ea580c;">
            <div class="ako-kpi-top">
              <div>
                <div class="ako-kpi-label">Today Sales</div>
                <h3 class="ako-kpi-value"><?php echo $curSym . ' ' . number_format_short($todaySalesTotal, 2); ?></h3>
              </div>
              <div class="ako-kpi-icon" style="background:#fff1e6; color:#ea580c;">
                <i class="fa fa-inr"></i>
              </div>
            </div>
            <div class="ako-kpi-footer">
              <span class="text-muted">Revenue today</span>
              <a href="sales.php">Sales Report <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-xs-12">
          <div class="ako-kpi-card" style="--ako-kpi-accent: #0284c7;">
            <div class="ako-kpi-top">
              <div>
                <div class="ako-kpi-label">Month Total Orders</div>
                <h3 class="ako-kpi-value"><?php echo $monthOrderCount; ?></h3>
              </div>
              <div class="ako-kpi-icon" style="background:#e0f2fe; color:#0284c7;">
                <i class="fa fa-calendar-check-o"></i>
              </div>
            </div>
            <div class="ako-kpi-footer">
              <span class="text-muted"><?php echo date('F Y'); ?></span>
              <a href="ordered_products.php">Ordered Items <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-xs-12">
          <div class="ako-kpi-card" style="--ako-kpi-accent: #b45309;">
            <div class="ako-kpi-top">
              <div>
                <div class="ako-kpi-label">Number of Users</div>
                <h3 class="ako-kpi-value"><?php echo $userCount; ?></h3>
              </div>
              <div class="ako-kpi-icon" style="background:#fef3c7; color:#b45309;">
                <i class="fa fa-users"></i>
              </div>
            </div>
            <div class="ako-kpi-footer">
              <span class="text-muted">Registered accounts</span>
              <a href="users.php">Manage Users <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
      <!-- /.row -->
      <?php
        $alertOut = $conn->query("SELECT id, name, stock FROM products WHERE stock <= 0 ORDER BY id DESC LIMIT 5")->fetchAll();
        $alertLow = $conn->query("SELECT id, name, stock FROM products WHERE stock > 0 AND stock <= 5 ORDER BY stock ASC LIMIT 5")->fetchAll();
        if (!empty($alertOut) || !empty($alertLow)):
      ?>
      <div class="alert <?php echo !empty($alertOut) ? 'alert-danger' : 'alert-warning'; ?> alert-dismissible" style="border-radius:8px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4 style="margin-top:0;"><i class="icon fa fa-exclamation-triangle"></i> Inventory &amp; Stock Alert</h4>
        <?php if (!empty($alertOut)): ?>
          <p style="margin-bottom:6px;"><b>Out of Stock (<?php echo count($alertOut); ?>+):</b>
            <?php
              $names = array_map(function($r){ return htmlspecialchars($r['name']); }, $alertOut);
              echo implode(', ', $names);
            ?>
          </p>
        <?php endif; ?>
        <?php if (!empty($alertLow)): ?>
          <p style="margin-bottom:8px;"><b>Low Stock (&le;5 left):</b>
            <?php
              $lnames = array_map(function($r){ return htmlspecialchars($r['name']).' ('.(int)$r['stock'].')'; }, $alertLow);
              echo implode(', ', $lnames);
            ?>
          </p>
        <?php endif; ?>
        <a href="products.php?stock=out" class="btn btn-xs btn-default"><i class="fa fa-cubes"></i> View &amp; Restock Products</a>
      </div>
      <?php endif; ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
              <div>
                <h3 class="box-title"><i class="fa fa-line-chart" style="color:var(--ako-admin-primary);"></i> Monthly Sales Graph (<?php echo htmlspecialchars($year); ?>)</h3>
                <div id="salesSummaryMeta" style="font-size:12.5px; color:var(--ako-admin-muted); margin-top:2px;"></div>
              </div>
              <div class="box-tools" style="position:static; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <div class="btn-group btn-group-xs" role="group" aria-label="Chart style">
                  <button type="button" class="btn btn-primary chart-mode-btn" data-mode="line"><i class="fa fa-area-chart"></i> Area Graph</button>
                  <button type="button" class="btn btn-default chart-mode-btn" data-mode="bar"><i class="fa fa-bar-chart"></i> Bar Graph</button>
                </div>
                <form class="form-inline" style="margin:0;">
                  <div class="form-group">
                    <label style="font-weight:600; font-size:12.5px;">Year: </label>
                    <select class="form-control input-sm" id="select_year">
                      <?php
                        for($i=2015; $i<=2065; $i++){
                          $selected = ($i==$year)?'selected':'';
                          echo "
                            <option value='".$i."' ".$selected.">".$i."</option>
                          ";
                        }
                      ?>
                    </select>
                  </div>
                </form>
              </div>
            </div>
            <div class="box-body">
              <div class="chart">
                <div id="legend" class="text-center" style="margin-bottom:8px;"></div>
                <canvas id="barChart" style="height:320px"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-8">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Recent Orders</h3>
              <div class="box-tools pull-right">
                <a href="sales.php" class="btn btn-primary btn-xs btn-flat">View All Orders</a>
              </div>
            </div>
            <div class="box-body" style="padding: 0;">
              <table class="table table-striped" style="margin-bottom:0;">
                <thead>
                  <tr>
                    <th>Order Ref</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Payment</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    try {
                      $stmtRec = $conn->query("SELECT sales.*, users.firstname, users.lastname FROM sales LEFT JOIN users ON users.id = sales.user_id ORDER BY sales.id DESC LIMIT 5");
                      $recOrders = $stmtRec->fetchAll();
                      if (empty($recOrders)) {
                        echo "<tr><td colspan='5' class='text-center text-muted'>No orders yet.</td></tr>";
                      } else {
                        foreach ($recOrders as $ro) {
                          echo "<tr>
                            <td><b>".htmlspecialchars($ro['pay_id'])."</b></td>
                            <td>".htmlspecialchars(trim(($ro['firstname'] ?? '').' '.($ro['lastname'] ?? '')))."</td>
                            <td>".date('M d, Y', strtotime($ro['sales_date']))."</td>
                            <td>".htmlspecialchars($ro['payment_method'] ?? 'PayPal')."</td>
                            <td>".akoimart_status_badge($ro['status'] ?? 'Pending')."</td>
                          </tr>";
                        }
                      }
                    } catch (PDOException $e) {
                      echo "<tr><td colspan='5'>Unable to load orders.</td></tr>";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Quick Store Controls</h3>
            </div>
            <div class="box-body">
              <a href="products.php" class="btn btn-default btn-block btn-flat text-left" style="margin-bottom:8px;"><i class="fa fa-plus-circle text-success"></i> Add / Bulk Upload Products</a>
              <a href="cms_flyers.php" class="btn btn-default btn-block btn-flat text-left" style="margin-bottom:8px;"><i class="fa fa-picture-o text-primary"></i> Manage Homepage Posters &amp; Flyers</a>
              <a href="cms_settings.php" class="btn btn-default btn-block btn-flat text-left" style="margin-bottom:8px;"><i class="fa fa-sliders text-info"></i> Edit Homepage Section Titles &amp; Branding</a>
              <a href="messages.php" class="btn btn-default btn-block btn-flat text-left"><i class="fa fa-envelope text-warning"></i> Customer Support Messages</a>
            </div>
          </div>
        </div>
      </div>

      </section>
      <!-- right col -->
    </div>
  	<?php include 'includes/footer.php'; ?>

</div>
<!-- ./wrapper -->

<!-- Chart Data -->
<?php
  $months = array();
  $sales = array();
  for( $m = 1; $m <= 12; $m++ ) {
    try{
      $stmt = $conn->prepare("SELECT * FROM details LEFT JOIN sales ON sales.id=details.sales_id LEFT JOIN products ON products.id=details.product_id WHERE MONTH(sales_date)=:month AND YEAR(sales_date)=:year");
      $stmt->execute(['month'=>$m, 'year'=>$year]);
      $total = 0;
      foreach($stmt as $srow){
        $subtotal = $srow['price']*$srow['quantity'];
        $total += $subtotal;    
      }
      array_push($sales, round($total, 2));
    }
    catch(PDOException $e){
      echo $e->getMessage();
    }

    $num = str_pad( $m, 2, 0, STR_PAD_LEFT );
    $month =  date('M', mktime(0, 0, 0, $m, 1));
    array_push($months, $month);
  }

  $months = json_encode($months);
  $sales = json_encode($sales);

?>
<!-- End Chart Data -->

<?php $pdo->close(); ?>
<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
  var months = <?php echo $months; ?>;
  var salesData = <?php echo $sales; ?>;
  var curSym = <?php echo json_encode($cms['currency_symbol'] ?? '₹'); ?>;

  var yearTotal = salesData.reduce(function(a, b){ return a + b; }, 0);
  var maxVal = Math.max.apply(null, salesData);
  var bestIdx = salesData.indexOf(maxVal);
  var bestLabel = (maxVal > 0 && bestIdx >= 0) ? (months[bestIdx] + ' (' + curSym + ' ' + maxVal.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}) + ')') : 'No sales yet';
  $('#salesSummaryMeta').html('Annual Total: <b>' + curSym + ' ' + yearTotal.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}) + '</b> &middot; Peak Month: <b>' + bestLabel + '</b>');

  var myChart = null;

  function renderSalesChart(mode) {
    var oldCanvas = document.getElementById('barChart');
    var parent = oldCanvas.parentNode;
    var freshCanvas = document.createElement('canvas');
    freshCanvas.id = 'barChart';
    freshCanvas.style.height = '320px';
    parent.replaceChild(freshCanvas, oldCanvas);

    var ctx = freshCanvas.getContext('2d');
    var grad = ctx.createLinearGradient(0, 0, 0, 320);
    grad.addColorStop(0, 'rgba(41, 105, 5, 0.36)');
    grad.addColorStop(1, 'rgba(41, 105, 5, 0.02)');

    var chartData = {
      labels: months,
      datasets: [{
        label: 'Monthly Sales (' + curSym + ')',
        fillColor: mode === 'line' ? grad : 'rgba(41, 105, 5, 0.85)',
        strokeColor: '#296905',
        pointColor: '#296905',
        pointStrokeColor: '#ffffff',
        pointHighlightFill: '#ea580c',
        pointHighlightStroke: '#ffffff',
        data: salesData
      }]
    };

    var commonOpts = {
      animation: true,
      animationSteps: 55,
      animationEasing: 'easeOutQuart',
      scaleBeginAtZero: true,
      scaleShowGridLines: true,
      scaleGridLineColor: 'rgba(24, 34, 27, 0.06)',
      scaleGridLineWidth: 1,
      scaleShowHorizontalLines: true,
      scaleShowVerticalLines: false,
      bezierCurve: true,
      bezierCurveTension: 0.35,
      pointDot: true,
      pointDotRadius: 5,
      pointDotStrokeWidth: 2,
      datasetStroke: true,
      datasetStrokeWidth: 3,
      datasetFill: true,
      barShowStroke: false,
      barValueSpacing: 8,
      tooltipTemplate: '<%=label%>: ' + curSym + ' <%= Number(value).toLocaleString() %>',
      legendTemplate: '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:#296905; border-radius:4px;"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      responsive: true,
      maintainAspectRatio: true
    };

    var chartInstance = new Chart(ctx);
    myChart = (mode === 'bar')
      ? chartInstance.Bar(chartData, commonOpts)
      : chartInstance.Line(chartData, commonOpts);
    document.getElementById('legend').innerHTML = myChart.generateLegend();
  }

  renderSalesChart('line');

  $('.chart-mode-btn').on('click', function(){
    var mode = $(this).data('mode');
    $('.chart-mode-btn').removeClass('btn-primary').addClass('btn-default');
    $(this).removeClass('btn-default').addClass('btn-primary');
    renderSalesChart(mode);
  });
});
</script>
<script>
$(function(){
  $('#select_year').change(function(){
    window.location.href = 'home.php?year='+$(this).val();
  });
});
</script>
</body>
</html>
