<div class="modal fade" id="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="form1" class="form-horizontal" role="form" enctype="multipart/form-data">
        <div class="modal-body">
            <input type="hidden" name="id" id="id">
            <input type="hidden" name="table" id="table" value="<?= $table; ?>">
            <input type="hidden" name="id_name" id="id_name" value="<?= $id_name; ?>">
            <input type="hidden" name="dbval" id="dbval" value="<?= $dbval; ?>">
            <div class="form-group">
              <label for="status">Status: </label>
                <select name="status" class="form-control select2" id="status" style="width: 100%">
                  <option value="0">ENABLED</option>
                  <option value="1">DISABLED</option>
                </select>
            </div>
            <div class="form-group">
              <label for="certification">Certification: </label>
                  <textarea name="certification" id="certification" class="form-control" placeholder="Enter Certification"></textarea>
            </div>
            <div class="form-group">
              <label for="ss_id">Sub-Service: </label>
              <select name="ss_id" id="ss_id" class="form-control select2" id="status" style="width: 100%">
                <option selected disabled>Select College</option>
                <?php foreach($ss as $val){ ?>
                  <option value="<?= $val->id ?>"><?= $val->sub_services?></option>
                <?php } ?>
              </select>
            </div>
          </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">
             Close
          </button>
          <button type="submit" class="btn btn-success btnSubmit" id="submit_add"><i class="fa fa-floppy-o" aria-hidden="true"></i> Save</button>
        </div>
      </div>
    </form>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->