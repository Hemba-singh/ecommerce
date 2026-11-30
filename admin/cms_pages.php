<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>CMS Pages</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li>CMS</li>
        <li class="active">Pages</li>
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
            <div class="box-header with-border">
              <a href="#addPage" data-toggle="modal" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-plus"></i> New Page</a>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                  <th>Title</th>
                  <th>Slug</th>
                  <th>Status</th>
                  <th>Updated</th>
                  <th>Tools</th>
                </thead>
                <tbody>
                  <?php
                    $conn = $pdo->open();
                    $stmt = $conn->query("SELECT * FROM cms_pages ORDER BY id ASC");
                    foreach($stmt as $row){
                      $status = $row['is_published'] ? "<span class='label label-success'>Published</span>" : "<span class='label label-default'>Draft</span>";
                      $url = ($row['slug'] === 'about-us') ? '../about.php' : (($row['slug'] === 'contact-us') ? '../contact.php' : '../page.php?slug='.urlencode($row['slug']));
                      echo "
                        <tr>
                          <td>".htmlspecialchars($row['title'])."</td>
                          <td><code>".htmlspecialchars($row['slug'])."</code></td>
                          <td>".$status."</td>
                          <td>".date('M d, Y H:i', strtotime($row['updated_at']))."</td>
                          <td>
                            <a href='".$url."' target='_blank' class='btn btn-info btn-sm btn-flat'><i class='fa fa-external-link'></i> View</a>
                            <button class='btn btn-success btn-sm btn-flat edit-page'
                              data-id='".$row['id']."'
                              data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'
                              data-slug='".htmlspecialchars($row['slug'], ENT_QUOTES)."'
                              data-content='".htmlspecialchars($row['content'], ENT_QUOTES)."'
                              data-published='".(int)$row['is_published']."'><i class='fa fa-edit'></i> Edit</button>
                            <button class='btn btn-danger btn-sm btn-flat delete-page' data-id='".$row['id']."' data-title='".htmlspecialchars($row['title'], ENT_QUOTES)."'><i class='fa fa-trash'></i> Delete</button>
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

  <!-- Add Page Modal -->
  <div class="modal fade" id="addPage">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Add CMS Page</b></h4>
        </div>
        <form method="POST" action="cms_pages_action.php">
          <div class="modal-body">
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Page Title</label>
                <input type="text" name="title" class="form-control" required>
              </div>
              <div class="col-sm-6 form-group">
                <label>Slug (optional, auto-generated if blank)</label>
                <input type="text" name="slug" class="form-control" placeholder="e.g. shipping-policy">
              </div>
            </div>
            <div class="form-group">
              <label>Content</label>
              <textarea id="page_editor1" name="content" rows="10" class="form-control"></textarea>
            </div>
            <div class="checkbox">
              <label><input type="checkbox" name="is_published" value="1" checked> Published</label>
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

  <!-- Edit Page Modal -->
  <div class="modal fade" id="editPage">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Edit CMS Page</b></h4>
        </div>
        <form method="POST" action="cms_pages_action.php">
          <div class="modal-body">
            <input type="hidden" name="id" id="ep_id">
            <div class="row">
              <div class="col-sm-6 form-group">
                <label>Page Title</label>
                <input type="text" name="title" id="ep_title" class="form-control" required>
              </div>
              <div class="col-sm-6 form-group">
                <label>Slug</label>
                <input type="text" name="slug" id="ep_slug" class="form-control" required>
              </div>
            </div>
            <div class="form-group">
              <label>Content</label>
              <textarea id="page_editor2" name="content" rows="10" class="form-control"></textarea>
            </div>
            <div class="checkbox">
              <label><input type="checkbox" name="is_published" id="ep_published" value="1"> Published</label>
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

  <!-- Delete Page Modal -->
  <div class="modal fade" id="deletePage">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><b>Delete CMS Page</b></h4>
        </div>
        <form method="POST" action="cms_pages_action.php">
          <div class="modal-body text-center">
            <input type="hidden" name="id" id="dp_id">
            <p>Delete page:</p>
            <h3 id="dp_title" class="bold"></h3>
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
  if(typeof CKEDITOR !== 'undefined'){
    CKEDITOR.replace('page_editor1');
    CKEDITOR.replace('page_editor2');
  }
  $(document).on('click', '.edit-page', function(){
    $('#ep_id').val($(this).data('id'));
    $('#ep_title').val($(this).data('title'));
    $('#ep_slug').val($(this).data('slug'));
    $('#ep_published').prop('checked', $(this).data('published') == 1);
    var content = $(this).data('content');
    if(typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['page_editor2']){
      CKEDITOR.instances['page_editor2'].setData(content);
    } else {
      $('#page_editor2').val(content);
    }
    $('#editPage').modal('show');
  });
  $(document).on('click', '.delete-page', function(){
    $('#dp_id').val($(this).data('id'));
    $('#dp_title').text($(this).data('title'));
    $('#deletePage').modal('show');
  });
});
</script>
</body>
</html>
