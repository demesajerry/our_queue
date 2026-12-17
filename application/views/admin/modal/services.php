<?php
$id_name = "id";
$table = "services";
$labels = "Services";
?>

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
                  Description
                </td>
                <td>
                  <textarea class="form-control" name="description" id="description"></textarea>
                </td>
              </tr>
              <tr>
                <td>Default Number</td>
                <td>
                  <input type="text" name="default_number" id="default_number" class="form-control" required="required"/>
                </td>
              </tr>
              <tr>
                <td>Ticket Prefix</td>
                <td>
                  <input type="text" name="ticketprefix" id="ticketprefix" class="form-control" required="required"/>
                </td>
              </tr>
              <tr>
                <td>Color hex</td>
                <td>
                  <input type="text" name="hex_color" id="hex_color" value="" class="kolorPicker form-control" style="padding:0px !important;">
                </td>
              </tr>
              <tr>
                <td>
                  Media File
                </td>
                <td>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" name="userfile" id="userfile" size="20" accept="=music/mp3" />
                      <label class="custom-file-label" for="userfile" id="file_label">Choose file</label>
                    </div>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">Info Details</td>
              </tr>
              <tr>
                <td colspan="2">
                  <textarea class="form-control summernote" rows="10" name="info" id="info"></textarea>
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