<!-- Description -->
<div class="modal fade" id="description">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b><span class="name"></span></b></h4>
            </div>
            <div class="modal-body">
                <p id="desc"></p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add -->
<div class="modal fade" id="addnew">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b>Add New Product</b></h4>
            </div>
            <div class="modal-body">
              <form class="form-horizontal" method="POST" action="products_add.php" enctype="multipart/form-data">
                <div class="form-group">
                  <label for="name" class="col-sm-1 control-label">Name</label>

                  <div class="col-sm-5">
                    <input type="text" class="form-control" id="name" name="name" required>
                  </div>

                  <label for="category" class="col-sm-1 control-label">Category</label>

                  <div class="col-sm-5">
                    <select class="form-control" id="category" name="category" required>
                      <option value="" selected>- Select -</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="price" class="col-sm-1 control-label">Price</label>

                  <div class="col-sm-5">
                    <input type="text" class="form-control" id="price" name="price" required>
                  </div>

                  <label for="photo" class="col-sm-1 control-label">Photo</label>

                  <div class="col-sm-5">
                    <input type="file" id="photo" name="photo">
                    <small class="text-muted">Recommended: 800 &times; 800 px (Square 1:1)</small>
                  </div>
                </div>
                <div class="form-group">
                  <label for="stock" class="col-sm-1 control-label">Stock</label>
                  <div class="col-sm-3">
                    <input type="number" class="form-control" id="stock" name="stock" value="25" min="0" required>
                  </div>
                  <label for="badge" class="col-sm-1 control-label">Badge</label>
                  <div class="col-sm-3">
                    <select class="form-control" id="badge" name="badge">
                      <option value="">None</option>
                      <option value="New">New</option>
                      <option value="Hot">Hot</option>
                      <option value="Sale">Sale</option>
                    </select>
                  </div>
                  <div class="col-sm-4">
                    <div class="checkbox">
                      <label><input type="checkbox" name="is_featured" value="1"> <b>Featured Product</b></label>
                    </div>
                  </div>
                </div>
                <p><b>Description</b></p>
                <div class="form-group">
                  <div class="col-sm-12">
                    <textarea id="editor1" name="description" rows="10" cols="80" required></textarea>
                  </div>
                  
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
              <button type="submit" class="btn btn-primary btn-flat" name="add"><i class="fa fa-save"></i> Save</button>
              </form>
            </div>
        </div>
    </div>
</div>

<!-- Update Photo -->
<div class="modal fade" id="edit_photo">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title"><b><span class="name"></span></b></h4>
            </div>
            <div class="modal-body">
              <form class="form-horizontal" method="POST" action="products_photo.php" enctype="multipart/form-data">
                <input type="hidden" class="prodid" name="id">
                <div class="form-group">
                    <label for="photo" class="col-sm-3 control-label">Photo</label>

                    <div class="col-sm-9">
                      <input type="file" id="photo" name="photo" required>
                      <small class="text-muted">Recommended: 800 &times; 800 px (Square 1:1)</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
              <button type="submit" class="btn btn-success btn-flat" name="upload"><i class="fa fa-check-square-o"></i> Update</button>
              </form>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Upload CSV -->
<div class="modal fade" id="bulkUpload">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="products_bulk_upload.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title"><b>Bulk Upload Products (CSV)</b></h4>
                </div>
                <div class="modal-body">
                    <div class="callout callout-info" style="margin-bottom: 15px;">
                        <p style="margin-bottom: 6px;">Upload a <code>.csv</code> file with columns:</p>
                        <p style="margin-bottom: 8px;"><code>name, category, price, stock, badge, is_featured, description, photo</code></p>
                        <a href="products_bulk_template.php" class="btn btn-xs btn-default"><i class="fa fa-download"></i> Download Sample CSV Template</a>
                    </div>
                    <div class="form-group">
                        <label for="csv_file">Select CSV File</label>
                        <input type="file" id="csv_file" name="csv_file" accept=".csv,text/csv" class="form-control" required>
                        <p class="help-block">Categories are matched by name, slug, or ID (new categories are created automatically). <code>photo</code> is an optional filename inside <code>images/</code>.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-flat pull-left" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                    <button type="submit" name="bulk_upload" class="btn btn-success btn-flat"><i class="fa fa-upload"></i> Import Products</button>
                </div>
            </form>
        </div>
    </div>
</div>