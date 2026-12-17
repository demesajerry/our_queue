
<div class="modal fade" id="call_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"  data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header modal-header-success">
          <h4 class="modal-title" id="call_title">
             Queue Details
          </h4>
      </div>
        
        <!-- Modal Body -->
      <form id="queue_form">
        <div class="modal-body">
          <input type="hidden" name="queue_id" id="queue_id">
          <div id="ticket_number_display" class="ticket_number_display uplb-bg-green uplb-yellow"></div>
          <div id="queue_details">
          </div>
        </div>
        <!--SUBMIT BUTTON -->
        <div class="modal-footer" align="right">
          <div class="form-group">
            <div class="col-sm-12" align="right">
              <button type="button" class="btn btn-default" data-dismiss="modal" id="close_btn">
                 Close
              </button>
              <div class="btn btn-group">
                 <button type="button" class="btn bg bg-olive btn-modal modal_btns" id="await_btn" title="Await" style="color:white !important;">
                   <i class="fa fa-hand-paper-o"></i>
                </button>
                 <button type="button" class="btn bg bg-orange btn-modal transfer_btn" title="Transfer Client" style="color:white !important;">
                   <i class="fa fa-forward"></i>
                </button>
                 <button type="button" class="btn uplb-bg-red btn-modal undo_btn modal_btns" title="Undo Call and Cancel Priority" style="color:white !important;">
                   <i class="fa fa-undo"></i>
                </button>
                <button type="button" class="btn btn-primary btn-modal modal_btns" id="call_again_btn" title="Call Again"><i class="fa fa-volume-up"></i></button>
                <button type="button" class="btn btn-warning btn-modal modal_btns" id="missed_call_btn" title="Missed Call"><i class="fa fa-times-circle-o"></i></button>
                <button type="button" class="btn btn-success btn-modal modal_btns" id="served_btn" title="Served"><i class="fa fa-check-circle-o"></i></button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div><!--end Modal content-->
  </div><!--end Modal dialog-->
</div><!--end modal receive-->

<!-- SAIS / AMIS MODAL -->
<div class="modal fade" id="sais_amis_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title" id="modal_title_sais_amis"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="amis_sais" id="amis_sais">
        <label for="dps_service_id">Select Services</label>
        <select class="form-control select2" name="dps_service_id" id="dps_service_id" multiple style="width: 100% !important;">
        </select>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">
           Close
        </button>
        <button class="btn uplb-bg-green btnSubmit" id="add_services_btn">ADD</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>

<!-- Transfer MODAL -->
<div class="modal fade" id="transfer_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title">Transfer Client</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form_transfer">
        <div class="modal-body">
          <input type="hidden" name="queue_id" id="tranfer_queue_id">
          <div class="form-group row">
            <label for="transfer_service_id" class="col-sm-4 col-form-label">Select Services: </label>
            <div class="col-sm-8">
              <select class="form-control select2" name="service_id" id="transfer_service_id" style="width: 100% !important;" required>
                <option value="" selected disabled>Select Service</option>
                <?php foreach ($services as $key => $val) {
                  echo "<option value='$val->id'>$val->description</option>";
                } ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label for="transfer_service_id" class="col-sm-4 col-form-label">Select Sub-Services: </label>
            <div class="col-sm-8">
              <select class="form-control select2" name="sub_service_id" id="transfer_sub_service_id" style="width: 100% !important;" required>
                <option value="" selected disabled>Select Sub-Service</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">
             Close
          </button>
          <button class="btn uplb-bg-green btnSubmit" id="confirm_transfer_btn">Confirm</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>


<div class="modal fade" id="user_interaction_modal" aria-hidden="true"  data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modal_title">User Interaction Required</h4>
      </div>
      <div class="modal-body">
      <h3 class="uplb-red">
        <ul>
          <li>To access the queue window, click Agree.</li>
          <li>By clicking "Agree," the user allows the queueing sound of this browser to play whenever a new client is queued.</li> </h3>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-right uplb-btn-yellow" data-dismiss="modal">
             Agree
          </button>
        </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
</div>