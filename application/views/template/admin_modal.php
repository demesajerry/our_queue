<!---- UPDATE PASSWORD-->
<div class="modal fade" id="pw_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header bg-green">
                <h4 id="status_title">
          Update Password
        </h4>

        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
          <span class="sr-only">Close</span>
        </button>
      </div>
      <!-- Modal Body For Update -->
      <div class="modal-body">
        <div class="form-group row">
          <label for="curr_pass">
            <i class="btn btn-success btn-xs fa fa-eye tool_tip" id="curr_pass_view" title="view"></i>
            Current Password: 
          </label>
            <input type="password" class="form-control" name="curr_pass" id="curr_pass" placeholder="Current Password" required="required">
            <p id="curr_error">
              <i class="far fa-times-circle"></i>
              Incorrect Current Password
            </p>
        </div>
        <div class="form-group row">
          <label for="new_pass">
            <i class="btn btn-success btn-xs fa fa-eye tool_tip" id="new_pass_view" title="view"></i>
            New Password: 
          </label>
            <input type="password" class="form-control" name="new_pass" id="new_pass" placeholder="New Password" required="required">
        </div>
        <div class="form-group row">
          <label for="confirm_pass">
            <i class="btn btn-success btn-xs fa fa-eye tool_tip" id="confirm_pass_view" title="view"></i>
            Confirm Password: 
          </label>
            <input type="password" class="form-control" name="confirm_pass" id="confirm_pass" placeholder="Confirm Password" required="required">
            <p id="confirm_error">
              <i class="far fa-times-circle"></i>
              New password did not match
            </p>
        </div>
        <div class="modal-footer" align="right">
          <div class="form-group">
            <div class="col-sm-12" align="right">
              <button type="button" class="btn btn-success" id="save_pass">
                <i class="fa fa-save fa-lg"></i>&nbsp; Update
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>