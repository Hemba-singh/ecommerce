<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Homepage Banners</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>CMS</li>
        <li class="active">Banners</li>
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
              <a href="#addBanner" data-toggle="modal" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> New Banner</a>
              <span class="label label-info" style="font-size:12px; padding:6px 10px;"><i class="fa fa-arrows-alt"></i> Desktop: 1200 &times; 420 px &middot; Mobile: 750 &times; 420 px</span>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Order</th>
                  <th>Preview</th>
                  <th>Title</th>
                  <th>Subtitle</th>
                  <th>Status</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();
                    $stmt = $conn->query("SELECT * FROM cms_banners ORDER BY sort_order ASC, id ASC");
                    foreach($stmt as $row){
                      $status = $row['is_active'] ? "<span class='label label-success'>Active</span>" : "<span class='label label-default'>Hidden</span>";
                      $mobPreview = !empty($row['mobile_image']) ? " <img src='../images/".htmlspecialchars($row['mobile_image'])."' height='45' style='border:1px solid #ddd; border-radius:4px;' title='Mobile'>" : "";
                      echo "
                        <tr>
                          <td>".(int)$row['sort_order']."</td>
                          <td><img src='../images/".htmlspecialchars($row['image'])."' height='45' style='border-radius:4px;' title='Desktop'>".$mobPreview."</td>
                          <td>".htmlspecialchars($row['title'])."</td>
                          <td>".htmlspecialchars($row['subtitle'])."</td>
                          <td>".$status."</td>
                          <td>
                            <button class='btn btn-success btn-sm btn-flat edit-banner'
                              data-id='".$row['id']."'
                              data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'
                              data-subtitle='".htmlspecialchars($row['subtitle'], ENT_QUOTES)."'
                              data-link='".htmlspecialchars($row['link_url'], ENT_QUOTES)."'
                              data-button='".htmlspecialchars($row['button_text'], ENT_QUOTES)."'
                              data-order='".(int)$row['sort_order']."'
                              data-active='".(int)$row['is_active']."'><i class='fa fa-edit'></i> Edit</button>
                            <button class='btn btn-danger btn-sm btn-flat delete-banner' data-id='".$row['id']."' data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'><i class='fa fa-trash'></i> Delete</button>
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

  <!-- Add Banner Modal -->
  <div class="modal fade" id="addBanner">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Add Banner</b></h4>
        </div>
        <form method="POST" action="cms_banners_action.php" enctype="multipart/form-data">
          <div class="modal-body">
            <div class="form-group">
              <label>Title</label>
              <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Subtitle</label>
              <input type="text" name="subtitle" class="form-control">
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Button Text</label>
                <input type="text" name="button_text" class="form-control" value="Shop Now">
              </div>
              <div class="col-sm-6 form-group">
                <label>Link URL</label>
                <input type="text" name="link_url" class="form-control" value="#featured-products">
              </div>
            </div>
            <div class="form-group">
              <label>Sort Order</label>
              <input type="number" name="sort_order" class="form-control" value="1">
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Desktop Image <small class="text-muted">(1200 &times; 420 px)</small></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="image" accept="image/*" class="form-control ako-img-check" data-rec="1200 &times; 420 px" data-preview="#addBannerPreview" data-dim="#addBannerDim" required>
                  <small id="addBannerDim" class="help-block" style="margin:6px 0 0;">Recommended: 1200 &times; 420 px</small>
                  <img id="addBannerPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
              <div class="col-sm-6 form-group">
                <label>Mobile Image <small class="text-muted">(750 &times; 420 px, optional)</small></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="mobile_image" accept="image/*" class="form-control ako-img-check" data-rec="750 &times; 420 px" data-preview="#addBannerMobPreview" data-dim="#addBannerMobDim">
                  <small id="addBannerMobDim" class="help-block" style="margin:6px 0 0;">Optional: 750 &times; 420 px (falls back to Desktop)</small>
                  <img id="addBannerMobPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
            </div>
            <div class="checkbox">
              <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="add" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Banner Modal -->
  <div class="modal fade" id="editBanner">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Edit Banner</b></h4>
        </div>
        <form method="POST" action="cms_banners_action.php" enctype="multipart/form-data">
          <div class="modal-body">
            <input type="hidden" name="id" id="eb_id">
            <div class="form-group">
              <label>Title</label>
              <input type="text" name="title" id="eb_title" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Subtitle</label>
              <input type="text" name="subtitle" id="eb_subtitle" class="form-control">
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Button Text</label>
                <input type="text" name="button_text" id="eb_button" class="form-control">
              </div>
              <div class="col-sm-6 form-group">
                <label>Link URL</label>
                <input type="text" name="link_url" id="eb_link" class="form-control">
              </div>
            </div>
            <div class="form-group">
              <label>Sort Order</label>
              <input type="number" name="sort_order" id="eb_order" class="form-control">
            </div>
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Replace Desktop Image <small class="text-muted">(1200 &times; 420 px)</small></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="image" accept="image/*" class="form-control ako-img-check" data-rec="1200 &times; 420 px" data-preview="#editBannerPreview" data-dim="#editBannerDim">
                  <small id="editBannerDim" class="help-block" style="margin:6px 0 0;">Recommended: 1200 &times; 420 px (leave blank to keep)</small>
                  <img id="editBannerPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
              <div class="col-sm-6 form-group">
                <label>Replace Mobile Image <small class="text-muted">(750 &times; 420 px)</small></label>
                <div class="ako-admin-upload-box">
                  <input type="file" name="mobile_image" accept="image/*" class="form-control ako-img-check" data-rec="750 &times; 420 px" data-preview="#editBannerMobPreview" data-dim="#editBannerMobDim">
                  <small id="editBannerMobDim" class="help-block" style="margin:6px 0 0;">Optional: 750 &times; 420 px (leave blank to keep)</small>
                  <img id="editBannerMobPreview" src="" alt="" class="ako-admin-upload-preview">
                </div>
              </div>
            </div>
            <div class="checkbox">
              <label><input type="checkbox" name="is_active" id="eb_active" value="1"> Active</label>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal">Close</button>
            <button type="submit" name="edit" class="btn btn-success btn-flat"><i class="fa fa-check"></i> Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Banner Modal -->
  <div class="modal fade" id="deleteBanner">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Delete Banner</b></h4>
        </div>
        <form method="POST" action="cms_banners_action.php">
          <div class="modal-body text-center">
            <input type="hidden" name="id" id="db_id">
            <p>Delete banner:</p>
            <h3 id="db_title" class="bold"></h3>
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
<?php include 'includes/scripts.php'; ?>
<script>
$(function(){
  $(document).on('click', '.edit-banner', function(){
    $('#eb_id').val($(this).data('id'));
    $('#eb_title').val($(this).data('title'));
    $('#eb_subtitle').val($(this).data('subtitle'));
    $('#eb_link').val($(this).data('link'));
    $('#eb_button').val($(this).data('button'));
    $('#eb_order').val($(this).data('order'));
    $('#eb_active').prop('checked', $(this).data('active') == 1);
    $('#editBanner').modal('show');
  });
  $(document).on('click', '.delete-banner', function(){
    $('#db_id').val($(this).data('id'));
    $('#db_title').text($(this).data('title'));
    $('#deleteBanner').modal('show');
  });
  $(document).on('change', '.ako-img-check', function(){
    var input = this;
    var preview = $($(this).data('preview'));
    var dim = $($(this).data('dim'));
    if (input.files && input.files[0]) {
      var rec = $(this).data('rec') || '1200 &times; 420 px';
      var reader = new FileReader();
      reader.onload = function(e){
        var img = new Image();
        img.onload = function(){
          dim.html('Detected: <b>' + img.naturalWidth + ' &times; ' + img.naturalHeight + ' px</b> (Recommended: ' + rec + ')');
        };
        img.src = e.target.result;
        preview.attr('src', e.target.result).show();
      };
      reader.readAsDataURL(input.files[0]);
    }
  });
});
</script>
</body>
</html>
