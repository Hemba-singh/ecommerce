<?php include 'includes/session.php'; ?>
<?php
  $sectionFilter = $_GET['section'] ?? 'all';
  $conn = $pdo->open();
  $allCats = $conn->query("SELECT name, cat_slug FROM category ORDER BY name ASC")->fetchAll();
  $allProds = $conn->query("SELECT name, slug FROM products ORDER BY name ASC")->fetchAll();
  if (in_array($sectionFilter, ['top_grid', 'spotlight', 'mid_grid', 'bottom_grid'], true)) {
    $stmtF = $conn->prepare("SELECT * FROM cms_flyers WHERE section = :sec ORDER BY sort_order ASC, id ASC");
    $stmtF->execute(['sec' => $sectionFilter]);
    $allFlyers = $stmtF->fetchAll();
  } else {
    $allFlyers = $conn->query("SELECT * FROM cms_flyers ORDER BY section ASC, sort_order ASC, id ASC")->fetchAll();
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
      <h1>Homepage Flyers &amp; Promotional Posters</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>CMS</li>
        <li class="active">Homepage Flyers</li>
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

      <div class="callout callout-info" style="border-radius:8px; margin-bottom:16px;">
        <h4 style="margin-top:0;"><i class="fa fa-th-large"></i> Homepage Layout &amp; Poster Size Guide</h4>
        <p style="margin-bottom:8px;">Use these recommended pixel dimensions so posters fill their homepage containers cleanly without cropping:</p>
        <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
          <span class="label label-primary" style="font-size:12px; padding:5px 9px;">Top Flyers: 840 &times; 520 px</span>
          <span class="label label-danger" style="font-size:12px; padding:5px 9px;">Spotlight Banner: 1200 &times; 300 px</span>
          <span class="label label-warning" style="font-size:12px; padding:5px 9px;">Mid Posters: 1200 &times; 580 px</span>
          <span class="label label-success" style="font-size:12px; padding:5px 9px;">Bottom Posters: 840 &times; 520 px</span>
          <a href="cms_banners.php" class="btn btn-xs btn-default"><i class="fa fa-image"></i> Hero Banners (1200&times;420)</a>
          <a href="cms_settings.php" class="btn btn-xs btn-default"><i class="fa fa-sliders"></i> Edit Section Titles</a>
        </div>
      </div>

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
              <a href="#addFlyer" data-toggle="modal" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> New Poster / Flyer</a>
              <div class="btn-group btn-group-sm">
                <a href="cms_flyers.php" class="btn <?php echo $sectionFilter === 'all' ? 'btn-primary' : 'btn-default'; ?>">All</a>
                <a href="cms_flyers.php?section=top_grid" class="btn <?php echo $sectionFilter === 'top_grid' ? 'btn-primary' : 'btn-default'; ?>">Top Flyers</a>
                <a href="cms_flyers.php?section=spotlight" class="btn <?php echo $sectionFilter === 'spotlight' ? 'btn-primary' : 'btn-default'; ?>">Spotlight Banner</a>
                <a href="cms_flyers.php?section=mid_grid" class="btn <?php echo $sectionFilter === 'mid_grid' ? 'btn-primary' : 'btn-default'; ?>">Mid Posters</a>
                <a href="cms_flyers.php?section=bottom_grid" class="btn <?php echo $sectionFilter === 'bottom_grid' ? 'btn-primary' : 'btn-default'; ?>">Bottom Posters</a>
              </div>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Section</th>
                  <th>Layout Size</th>
                  <th>Order</th>
                  <th>Poster Image</th>
                  <th>Title (Alt)</th>
                  <th>Target Link</th>
                  <th>Status</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    foreach($allFlyers as $row){
                      $isActive = (int)$row['is_active'] === 1;
                      $nextActive = $isActive ? 0 : 1;
                      $statusBtn = "<form method='POST' action='cms_flyers_action.php' style='display:inline;'>
                        <input type='hidden' name='id' value='".$row['id']."'>
                        <input type='hidden' name='next_active' value='".$nextActive."'>
                        <button type='submit' name='toggle' class='btn btn-xs ".($isActive ? 'btn-success' : 'btn-default')."' title='Click to toggle visibility'>".($isActive ? 'Active' : 'Hidden')."</button>
                      </form>";
                      $secLabel = ($row['section'] === 'mid_grid') ? 'Mid Posters' : (($row['section'] === 'bottom_grid') ? 'Bottom Posters' : (($row['section'] === 'spotlight') ? 'Spotlight Banner' : 'Top Flyers'));
                      $recSize = ($row['section'] === 'mid_grid') ? '1200 &times; 580 px' : (($row['section'] === 'spotlight') ? '1200 &times; 300 px' : '840 &times; 520 px');
                      $mobImgThumb = !empty($row['mobile_image']) ? " <img src='../images/".htmlspecialchars($row['mobile_image'])."' height='48' style='border-radius:4px; border:1px solid #ddd;' title='Mobile'>" : "";
                      $imgThumb = !empty($row['image']) ? "<img src='../images/".htmlspecialchars($row['image'])."' height='48' style='border-radius:4px; border:1px solid #ddd;' title='Desktop'>".$mobImgThumb : "<span class='text-muted'>Auto (Linked Photo)</span>";
                      echo "
                        <tr>
                          <td>".$secLabel."</td>
                          <td><small>".$recSize."</small></td>
                          <td>".(int)$row['sort_order']."</td>
                          <td>".$imgThumb."</td>
                          <td>".htmlspecialchars($row['title'])."</td>
                          <td><code>".htmlspecialchars($row['link_url'])."</code></td>
                          <td>".$statusBtn."</td>
                          <td>
                            <button class='btn btn-success btn-sm btn-flat edit-flyer'
                              data-id='".$row['id']."'
                              data-section='".htmlspecialchars($row['section'], ENT_QUOTES)."'
                              data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'
                              data-link='".htmlspecialchars($row['link_url'], ENT_QUOTES)."'
                              data-theme='".htmlspecialchars($row['theme'], ENT_QUOTES)."'
                              data-order='".(int)$row['sort_order']."'
                              data-active='".(int)$row['is_active']."'><i class='fa fa-edit'></i> Edit</button>
                            <button class='btn btn-danger btn-sm btn-flat delete-flyer' data-id='".$row['id']."' data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'><i class='fa fa-trash'></i> Delete</button>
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

  <!-- Add Flyer Modal -->
  <div class="modal fade" id="addFlyer">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="cms_flyers_action.php" enctype="multipart/form-data">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Add Homepage Poster / Flyer</b></h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Section</label>
                <select name="section" class="form-control flyer-section-select" data-size-target="#add_flyer_size_hint" data-mob-target="#add_flyer_mob_hint">
                  <option value="top_grid">Top Flyers (840 &times; 520 px)</option>
                  <option value="spotlight">Spotlight Banner (1200 &times; 300 px)</option>
                  <option value="mid_grid">Mid Posters (1200 &times; 580 px)</option>
                  <option value="bottom_grid">Bottom Posters (840 &times; 520 px)</option>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Fallback Background Theme</label>
                <select name="theme" class="form-control">
                  <option value="green">Forest Green</option>
                  <option value="orange">Vibrant Orange</option>
                  <option value="amber">Warm Amber</option>
                  <option value="slate">Dark Slate</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Poster Title (used as alt text / admin label)</label>
              <input type="text" name="title" class="form-control" required>
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Desktop Image <span id="add_flyer_size_hint" class="label label-info" style="margin-left:4px; display:inline-block; white-space:normal;">840 &times; 520 px</span></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="image" accept="image/*" class="form-control ako-flyer-img-check" data-preview="#addFlyerPreview" data-dim="#addFlyerDim">
                  <small id="addFlyerDim" class="help-block" style="margin:6px 0 0;">Desktop poster image.</small>
                  <img id="addFlyerPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
              <div class="col-sm-6 form-group">
                <label>Mobile Image <span id="add_flyer_mob_hint" class="label label-warning" style="margin-left:4px; display:inline-block; white-space:normal;">640 &times; 400 px</span></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="mobile_image" accept="image/*" class="form-control ako-flyer-img-check" data-preview="#addFlyerMobPreview" data-dim="#addFlyerMobDim">
                  <small id="addFlyerMobDim" class="help-block" style="margin:6px 0 0;">Optional mobile poster (falls back to Desktop).</small>
                  <img id="addFlyerMobPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Quick Link: Category</label>
                <select class="form-control quick-link-select" data-target="#add_link_url">
                  <option value="">-- Select Category --</option>
                  <?php foreach($allCats as $c): ?>
                    <option value="category.php?category=<?php echo urlencode($c['cat_slug']); ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Quick Link: Product</label>
                <select class="form-control quick-link-select" data-target="#add_link_url">
                  <option value="">-- Select Product --</option>
                  <?php foreach($allProds as $p): ?>
                    <option value="product.php?product=<?php echo urlencode($p['slug']); ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Target Redirect URL</label>
              <input type="text" id="add_link_url" name="link_url" class="form-control" placeholder="category.php?category=laptops or product.php?product=..." required>
            </div>
            <div class="row">
              <div class="col-sm-4 form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="1">
              </div>
              <div class="col-sm-8 form-group" style="padding-top:25px;">
                <label><input type="checkbox" name="is_active" value="1" checked> Active on Homepage</label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="add" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Save Poster</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Flyer Modal -->
  <div class="modal fade" id="editFlyer">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="cms_flyers_action.php" enctype="multipart/form-data">
          <input type="hidden" name="id" id="edit_flyer_id">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Edit Homepage Poster</b></h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Section</label>
                <select name="section" id="edit_flyer_section" class="form-control flyer-section-select" data-size-target="#edit_flyer_size_hint" data-mob-target="#edit_flyer_mob_hint">
                  <option value="top_grid">Top Flyers (840 &times; 520 px)</option>
                  <option value="spotlight">Spotlight Banner (1200 &times; 300 px)</option>
                  <option value="mid_grid">Mid Posters (1200 &times; 580 px)</option>
                  <option value="bottom_grid">Bottom Posters (840 &times; 520 px)</option>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Fallback Background Theme</label>
                <select name="theme" id="edit_flyer_theme" class="form-control">
                  <option value="green">Forest Green</option>
                  <option value="orange">Vibrant Orange</option>
                  <option value="amber">Warm Amber</option>
                  <option value="slate">Dark Slate</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Poster Title (alt text / admin label)</label>
              <input type="text" name="title" id="edit_flyer_title" class="form-control" required>
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Replace Desktop Image <span id="edit_flyer_size_hint" class="label label-info" style="margin-left:4px; display:inline-block; white-space:normal;">840 &times; 520 px</span></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="image" accept="image/*" class="form-control ako-flyer-img-check" data-preview="#editFlyerPreview" data-dim="#editFlyerDim">
                  <small id="editFlyerDim" class="help-block" style="margin:6px 0 0;">Leave blank to keep current desktop image.</small>
                  <img id="editFlyerPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
              <div class="col-sm-6 form-group">
                <label>Replace Mobile Image <span id="edit_flyer_mob_hint" class="label label-warning" style="margin-left:4px; display:inline-block; white-space:normal;">640 &times; 400 px</span></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="mobile_image" accept="image/*" class="form-control ako-flyer-img-check" data-preview="#editFlyerMobPreview" data-dim="#editFlyerMobDim">
                  <small id="editFlyerMobDim" class="help-block" style="margin:6px 0 0;">Optional mobile image (leave blank to keep).</small>
                  <img id="editFlyerMobPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Quick Link: Category</label>
                <select class="form-control quick-link-select" data-target="#edit_flyer_link">
                  <option value="">-- Select Category --</option>
                  <?php foreach($allCats as $c): ?>
                    <option value="category.php?category=<?php echo urlencode($c['cat_slug']); ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-6 form-group">
                <label>Quick Link: Product</label>
                <select class="form-control quick-link-select" data-target="#edit_flyer_link">
                  <option value="">-- Select Product --</option>
                  <?php foreach($allProds as $p): ?>
                    <option value="product.php?product=<?php echo urlencode($p['slug']); ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label>Target Redirect URL</label>
              <input type="text" name="link_url" id="edit_flyer_link" class="form-control" required>
            </div>
            <div class="row">
              <div class="col-sm-4 form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" id="edit_flyer_order" class="form-control">
              </div>
              <div class="col-sm-8 form-group" style="padding-top:25px;">
                <label><input type="checkbox" name="is_active" id="edit_flyer_active" value="1"> Active on Homepage</label>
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

  <!-- Delete Flyer Modal -->
  <div class="modal fade" id="deleteFlyer">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="cms_flyers_action.php">
          <input type="hidden" name="id" id="del_flyer_id">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><b>Delete Poster</b></h4>
          </div>
          <div class="modal-body text-center">
            <p>Delete poster <b id="del_flyer_title"></b>?</p>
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
  function updateSizeHint(secVal, targetSel, mobSel) {
    var txt = '840 \u00d7 520 px';
    var mtxt = '640 \u00d7 400 px';
    if (secVal === 'mid_grid') { txt = '1200 \u00d7 580 px'; mtxt = '750 \u00d7 360 px'; }
    else if (secVal === 'spotlight') { txt = '1200 \u00d7 300 px'; mtxt = '750 \u00d7 280 px'; }
    $(targetSel).text(txt);
    if (mobSel) $(mobSel).text(mtxt);
  }
  $(document).on('change', '.flyer-section-select', function(){
    updateSizeHint($(this).val(), $(this).data('size-target'), $(this).data('mob-target'));
  });
  $(document).on('change', '.quick-link-select', function(){
    var val = $(this).val();
    if (val) {
      $($(this).data('target')).val(val);
    }
  });
  $(document).on('change', '.ako-flyer-img-check', function(){
    var input = this;
    var preview = $($(this).data('preview'));
    var dim = $($(this).data('dim'));
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e){
        var img = new Image();
        img.onload = function(){
          dim.html('Detected image size: <b>' + img.naturalWidth + ' &times; ' + img.naturalHeight + ' px</b>');
        };
        img.src = e.target.result;
        preview.attr('src', e.target.result).show();
      };
      reader.readAsDataURL(input.files[0]);
    }
  });
  $(document).on('click', '.edit-flyer', function(){
    var sec = $(this).data('section');
    $('#edit_flyer_id').val($(this).data('id'));
    $('#edit_flyer_section').val(sec);
    updateSizeHint(sec, '#edit_flyer_size_hint', '#edit_flyer_mob_hint');
    $('#edit_flyer_theme').val($(this).data('theme'));
    $('#edit_flyer_title').val($(this).data('title'));
    $('#edit_flyer_link').val($(this).data('link'));
    $('#edit_flyer_order').val($(this).data('order'));
    $('#edit_flyer_active').prop('checked', $(this).data('active') == 1);
    $('#editFlyerPreview').hide();
    $('#editFlyerDim').text('Leave blank to keep current poster image.');
    $('#editFlyer').modal('show');
  });
  $(document).on('click', '.delete-flyer', function(){
    $('#del_flyer_id').val($(this).data('id'));
    $('#del_flyer_title').text($(this).data('title'));
    $('#deleteFlyer').modal('show');
  });
});
</script>
</body>
</html>
