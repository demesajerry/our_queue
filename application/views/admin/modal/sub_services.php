<div class="modal fade" id="modal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="form1" class="form-horizontal" role="form">
        <div class="modal-body">
            <input type="hidden" name="id" id="id">
            <input type="hidden" name="table" id="table" value="<?= $table; ?>">
            <input type="hidden" name="id_name" id="id_name" value="<?= $id_name; ?>">
             <table class="table table-bordered table-hover">
              <tr>
                <td>
                  Status
                </td>
                <td>
                  <select name="status" class="form-control select2" id="status" style="width: 100%">
                    <option value="0">ENABLED</option>
                    <option value="1">DISABLED</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td>
                  Parent Service
                </td>
                <td>
                  <select name="service_id" class="form-control select2" id="service_id" style="width: 100%">
                    <?php foreach($services as $val){ ?>
                      <option value="<?= $val->id?>"><?= $val->description ?></option>
                    <?php } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <td>
                  Description
                </td>
                <td>
                  <textarea class="form-control" name="dbval" id="dbval"></textarea>
                </td>
              </tr>
              <tr>
                <td>
                  Remarks / Notes
                </td>
                <td>
                  <textarea class="form-control" name="remarks" id="remarks"></textarea>
                </td>
              </tr>
              <tr>
                <td>Default Number</td>
                <td>
                  <input type="text" name="default_number" id="default_number" class="form-control" required="required"/>
                </td>
              </tr>
              <tr>
                <td>Color hex</td>
                <td>
                  <input type="text" name="hex_color" id="hex_color" value="" class="kolorPicker form-control" style="padding:0px !important;">
                </td>
              </tr>
            </table>
          </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">
             Close
          </button>
          <button type="submit" class="btn btn-success btnSubmit" id="submit_add">SAVE</button>
        </div>
      </div>
    </form>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->