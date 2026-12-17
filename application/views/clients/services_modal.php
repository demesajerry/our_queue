<div class="modal fade" id="modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title modal_title" id="modal_title"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="form1" class="form-horizontal" role="form">
        <input type="hidden" name="service_id" class="service_id">
        <input type="hidden" name="sub_service_id" class="sub_service_id">
        <input type="hidden" name="default_number" class="default_number">
        <div class="modal-body modal-body-1st_layer">

          <div><strong> Fields with <span class="red">*</span> are required. </strong></div>
          <hr class="line_only">

          <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="step1-tab"  href="#step1" role="tab" aria-controls="step1" aria-selected="true">Service</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="step2-tab"  href="#step2" role="tab" aria-controls="step2" aria-selected="false">Details</a>
            </li>
          </ul>
          <div class="tab-content" id="pills-tabContent">
            <!-- STEP 1 -->
            <div class="tab-pane fade show active" id="step1" role="tabpanel" aria-labelledby="step1-tab">
              <div class="form-group row sub_selection_grp">
                <div class="col-sm-8">
                  <b>
                    <span class="red">*</span>
                    <span class="sub_selection"></span> 
                  </b>
                </div>
                <div class="col-sm-3">
                  <b>
                    <span class="red">*</span>
                    <span class="">Quantity</span> 
                  </b>
                </div>
                <div class="col-sm-1">
                </div>
                <div id="list">
                </div>
              </div>
            </div>
            <!-- STEP 2 -->
            <div class="tab-pane fade" id="step2" role="tabpanel" aria-labelledby="step2-tab">

              <div class="form-group row">
                <label for="request_type">
                  <span class="red">*</span>
                  Request Type: 
                </label>
                <div class="col-sm-12">
                  <select class="select2" name="request_type" id="request_type" required>
                    <option value="" selected disabled>Select Request Type</option>
                    <option value="1">New Request</option>
                    <option value="0">For Pick Up</option>
                  </select>
                </div>
              </div>

              <div class="form-group row" id="trans_code_div">
                <label for="olname" class="col-sm-3 col-form-label">
                  <span class="red">*</span>
                  Transaction Code: 
                </label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" name="trans_code" id="trans_code" placeholder="Transaction Code" required>
                </div>
              </div>

              <div id="doc_owner_div">

                <div class="form-group row">
                  <h3>Document Owner Details </h3>
                </div>

                <div class="form-group row">
                  <label for="ofname" class="col-sm-3 col-form-label">
                    <span class="red">*</span>
                    First Name: 
                  </label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="ofname" id="ofname" placeholder="Owner's First Name" required>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="omname" class="col-sm-3 col-form-label">Middle Name: </label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="omname" id="omname" placeholder="Owner's Middle Name">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="olname" class="col-sm-3 col-form-label">
                    <span class="red">*</span>
                    Last Name: 
                  </label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="olname" id="olname" placeholder="Owner's Last Name" required>
                  </div>
                </div>

                <div class="form-group row">
                  <label for="ostudent_no" class="col-sm-3 col-form-label">
                    <span class="red">*</span>
                    Student Number: 
                  </label>
                  <div class="col-sm-9">
                  <input type="text" class="form-control" name="student_no" id="ostudent_no" placeholder="Student Number (Ex. 2025-12345)" pattern="\d{4}-\d{5}" title='Ex. 2025-12345'>
                  </div>
                </div>

              </div>
<!--              END Doc owner div -->              
              <div class="form-group row">
                <label for="is_owner" class="col-sm-7 col-form-label">
                  <span class="red">*</span>
                  Are you the document owner<br>(Valid ID Required) 
                </label>
                <div class="col-sm-5">
                  <select class="select2 is_owner" name="is_owner" id="is_owner" required>
                    <option value="0">NO</option>
                    <option value="1">YES</option>
                  </select>
                </div>
              </div>
              <!-- authorized_div -->
              <div class="authorized_div">
                <div class="form-group row">
                  <h3>Authorized Person Details</h3>
                </div>
                <div class="form-group row">
                  <label for="afname" class="col-sm-3 col-form-label">
                    <span class="red">*</span>
                    First Name: 
                  </label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control authorized_fields" name="afname" id="afname" placeholder="Authorized Person First Name">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="amname" class="col-sm-3 col-form-label">Middle Name: </label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="amname" id="amname" placeholder="Authorized Person Middle Name">
                  </div>
                </div>
                <div class="form-group row">
                  <label for="alname" class="col-sm-3 col-form-label ">
                    <span class="red">*</span>
                    Last Name: 
                  </label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control authorized_fields" name="alname" id="alname" placeholder="Authorized Person Last Name">
                  </div>
                </div>
              </div>
              <!-- END authorized_div -->
              <div class="form-group row">
                <label for="client_type" class="col-sm-3 col-form-label">
                  <span class="red">*</span>
                  Client Type: 
                </label>
                <div class="col-sm-9">
                  <select class="select2 client_type" name="client_type" id="client_type" required>
                    <option value="" selected disabled>Select Client Type</option>
                    <?php foreach($client_type as $val){ ?>
                      <option value="<?= $val->id ?>"><?= "$val->client_type" ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <!-- END Client Type -->
              <div class="form-group row">
                <label for="sex_at_birth" class="col-sm-3 col-form-label">
                  <span class="red">*</span>
                  Sex at Birth: 
                </label>
                <div class="col-sm-9">
                  <select class="select2 sex_at_birth" name="sex_at_birth" id="sex_at_birth" required>
                    <option value="" selected disabled>Select Sex at Birth</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                </div>
              </div>
              <!-- END Sec at Birth -->
              <div class="custom-control custom-checkbox">
                <input class="custom-control-input custom-control-input-danger priority" type="checkbox" id="priority" name="priority" value="1">
                <label for="priority" class="custom-control-label">Senior/PWD/Pregnant</label>
              </div>
            </div>
          </div>

          <div class="remarks">
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">
             Close
          </button>
          <div class="btn btn-group">
            <button class="btn btn-secondary" id="prevBtn"><i class="fa fa-angle-double-left"></i>Previous</button>
            <button class="btn btn-primary" id="nextBtn">Next <i class="fa fa-angle-double-right"></i></button>
            <button class="btn uplb-bg-green btnSubmit" id="confirm">Confirm <i class="fa fa-print"></i></button>
          </div>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<div class="modal fade" id="dps_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title modal_title" id="sais_modal_title"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="sais_form" class="form-horizontal" role="form">
        <input type="hidden" name="service_id" class="service_id">
        <input type="hidden" name="sub_service_id" class="sub_service_id">
        <input type="hidden" name="default_number" class="default_number">
        <div class="modal-body modal-body-1st_layer">
          <!-- initial_question -->
          <div><strong> Fields with <span class="red">*</span> are required. </strong></div>
          <div id="sais_initial_question">
            <div class="form-group row">
              <label for="sais_student_no" class="col-sm-3 col-form-label">
                <span class="red" id="span_1">*</span> 
                Student Number: 
              </label>
              <div class="col-sm-9">
                <div class="input-group mb-3">
                  <input type="text" class="form-control" name="student_no" id="sais_student_no" placeholder="Student Number" required>
                  <div class="input-group-append">
                    <button class="btn btn-success" id="focus_input">
                      SCAN ID
                    </button>
                  </div>
                </div>
              </div>
              <div class="col-sm-3">
              </div>
              <div class="col-sm-9">
                <div id="scan_message">Scan Your ID</div>
              </div>
            </div>
            <div class="sub_selection_grp">
              <div class="form-group row">
                <b class="col-sm-4 col-form-label">
                  <span class="red">*</span>
                  Select Services: 
                </b>
                <div class="col-sm-4">
                  <button class="btn btn-block uplb-btn-red" id="sais_btn">SAIS</button>
                </div>
                <div class="col-sm-4">
                  <button class="btn btn-block uplb-btn-red" id="amis_btn">AMIS</button>
                </div>
                <div class="col-sm-12">
                </div>
              </div>
              <div class="form-group row">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="selected_services_table">
                    <thead>
                      <tr>
                        <td width="75%">Selected Service</td>
                        <td width="15%">Type</td>
                        <td width="10%">Action</td>
                      </tr>
                    </thead>
                    <tbody id="ss_tbody">
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="form-group row">
              <label for="sais_id" class="col-sm-3 col-form-label">
                  SAIS ID: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control dps_non_req" name="sais_id" id="sais_id" placeholder="SAIS ID">
              </div>
            </div>
            <div class="form-group row">
              <label for="upmail" class="col-sm-3 col-form-label">  
                <span class="span" id="span_3"></span> 
                UP Mail:
              </label>
              <div class="col-sm-9">
                <input type="email" class="form-control dps_non_req" name="upmail" id="upmail" placeholder="UP Mail">
              </div>
            </div>
            <div class="form-group row">
              <label for="sais_ap_id" class="col-sm-3 col-form-label">Academic Program: </label>
              <div class="col-sm-9">
                <select class="select2 dps_non_req" name="ap_id" id="sais_ap_id">
                  <option value="" selected disabled>Select Academic Program</option>
                  <?php foreach($academic_program as $val){ ?>
                    <option value="<?= $val->id ?>"><?= "$val->academic_program ($val->code)" ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <label for="sais_afname" class="col-sm-3 col-form-label">
                <span class=" sais_error_label span" id="span_5"></span>
                First Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control sais_error dps_non_req" name="ofname" id="sais_afname" placeholder="First Name">
              </div>
            </div>
            <div class="form-group row">
              <label for="sais_amname" class="col-sm-3 col-form-label">
                Middle Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="omname" id="sais_amname" placeholder="Middle Name">
              </div>
            </div>
            <div class="form-group row">
              <label for="sais_alname" class="col-sm-3 col-form-label">
                <span class=" sais_error_label span"  id="span_7"></span>
                Last Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control sais_error dps_non_req" name="olname" id="sais_alname" placeholder="Last Name">
              </div>
            </div>
          </div>
          <!-- END initial_question -->
          <div class="form-group row">
            <label for="sais_client_type" class="col-sm-3 col-form-label">
              <span class="red">*</span>
              Client Type: 
            </label>
            <div class="col-sm-9">
              <select class="select2 client_type" name="client_type" id="sais_client_type" required>
                <option value="" selected disabled>Select Client Type</option>
                <?php foreach($client_type as $val){ ?>
                  <option value="<?= $val->id ?>"><?= "$val->client_type" ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
            <!-- END Client Type -->
            <div class="form-group row">
              <label for="sais_sex_at_birth" class="col-sm-3 col-form-label">
                <span class="red">*</span>
                Sex at Birth: 
              </label>
              <div class="col-sm-9">
                <select class="select2 sex_at_birth" name="sex_at_birth" id="sais_sex_at_birth" required>
                  <option value="" selected disabled>Select Sex at Birth</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                </select>
              </div>
            </div>
            <!-- END Sec at Birth -->
          <div class="custom-control custom-checkbox">
            <input class="custom-control-input custom-control-input-danger priority" type="checkbox" id="sais_priority" name="priority" value="1">
            <label for="sais_priority" class="custom-control-label">Senior/PWD/Pregnant</label>
          </div>
        <div class="remarks">
        </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">
             Close
          </button>
          <button class="btn uplb-bg-green btnSubmit" id="sais_confirm">CONFIRM</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<!-- DPS MODAL -->
<div class="modal fade" id="adm_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title modal_title" class="adm_modal_title"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" id="adm_form" class="form-horizontal" role="form">
        <input type="hidden" name="service_id" class="service_id">
        <input type="hidden" name="sub_service_id" class="sub_service_id">
        <input type="hidden" name="default_number" class="default_number">
        <div class="modal-body modal-body-1st_layer">
          <!-- initial_question -->
          <div id="initial_question">
            <div><strong> Fields with <span class="red">*</span> are required. </strong></div>
            <div class="form-group row hide_in_adm_inq">
              <h3>Student Details </h3>
            </div>
            <div class="form-group row">
              <label for="adm_ofname" class="col-sm-3 col-form-label">
                <span class="red">*</span>
                First Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="ofname" id="adm_ofname" placeholder="Student's First Name" required>
              </div>
            </div>
            <div class="form-group row">
              <label for="adm_omname" class="col-sm-3 col-form-label">Middle Name: </label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="omname" id="adm_omname" placeholder="Student's Middle Name">
              </div>
            </div>
            <div class="form-group row">
              <label for="adm_olname" class="col-sm-3 col-form-label">
                <span class="red">*</span>
                Last Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="olname" id="adm_olname" placeholder="Student's Last Name" required>
              </div>
            </div>
            <!-- hide_in_adm_inq -->
            <div class="hide_in_adm_inq">
              <div class="form-group row">
                <label for="adm_student_no" class="col-sm-3 col-form-label">
                  Student Number: 
                </label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" name="student_no" id="adm_student_no" placeholder="Student Number (Ex. 2025-12345)" pattern="\d{4}-\d{5}" title='Ex. 2025-12345'>
                </div>
              </div>
              <div class="form-group row">
                <label for="ap_id" class="col-sm-3 col-form-label">Academic Program: </label>
                <div class="col-sm-9">
                  <select class="select2" name="ap_id" id="ap_id">
                    <option value="" selected disabled>Select Academic Program</option>
                    <?php foreach($academic_program as $val){ ?>
                      <option value="<?= $val->id ?>"><?= "$val->academic_program ($val->code)" ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="classification" class="col-sm-4 col-form-label"><span class="red">*</span> Classification upon admission: </label>
                <div class="col-sm-8">
                  <select class="select2" name="classification" id="classification" required="required">
                    <option value="" selected disabled>Select Classification</option>
                    <?php foreach($classification as $val){ ?>
                      <option value="<?= $val->id ?>"><?= "$val->classification" ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="form-group row" id="credential_div">
                <label for="classification" class="col-sm-4 col-form-label"><span class="red">*</span> Credential Type: </label>
                <div class="col-sm-8">
                  <select class="select2" name="credential_type" id="credential_type" required="required">
                    <option value="" selected disabled>Select Credential Type</option>
                    <?php foreach($credential_type as $val){ ?>
                      <option value="<?= $val->id ?>"><?= "$val->credential_type" ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="form-group row" id="adm_is_owner_div">
                <label for="adm_is_owner" class="col-sm-7 col-form-label">
                <span class="red">*</span>
                  Are you the document owner?<br> (Valid ID Required) 
                </label>
                <div class="col-sm-5">
                  <select class="select2 is_owner" name="is_owner" id="adm_is_owner" required>
                    <option value="0">NO</option>
                    <option value="1">YES</option>
                  </select>
                </div>
              </div>
            </div>
            <!-- END hide_in_adm_inq -->
          </div>
          <!-- END initial_question -->
          <!-- authorized_div -->
          <div class="authorized_div">
            <div class="form-group row">
              <h3>Authorized Person Details</h3>
            </div>
            <div class="form-group row">
              <label for="adm_afname" class="col-sm-3 col-form-label">
                <span class="red">*</span>
                First Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control authorized_fields" name="afname" id="adm_afname" placeholder="Authorized Person First Name">
              </div>
            </div>
            <div class="form-group row">
              <label for="adm_amname" class="col-sm-3 col-form-label">Middle Name: </label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="amname" id="adm_amname" placeholder="Authorized Person Middle Name">
              </div>
            </div>
            <div class="form-group row">
              <label for="adm_alname" class="col-sm-3 col-form-label">
                <span class="red">*</span>
                Last Name: 
              </label>
              <div class="col-sm-9">
                <input type="text" class="form-control authorized_fields" name="alname" id="adm_alname" placeholder="Authorized Person Last Name">
              </div>
            </div>
          </div>
          <!-- END authorized_div -->
          <div class="form-group row">
            <label for="adm_client_type" class="col-sm-3 col-form-label">
            <span class="red">*</span>
            Client Type: 
            </label>
            <div class="col-sm-9">
              <select class="select2 client_type" name="client_type" id="adm_client_type" required>
                <option value="" selected disabled>Select Client Type</option>
                <?php foreach($client_type as $val){ ?>
                  <option value="<?= $val->id ?>"><?= "$val->client_type" ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
          <!-- END Client Type -->
          <div class="form-group row">
            <label for="adm_sex_at_birth" class="col-sm-3 col-form-label">
              <span class="red">*</span>
              Sex at Birth: 
            </label>
            <div class="col-sm-9">
              <select class="select2 sex_at_birth" name="sex_at_birth" id="adm_sex_at_birth" required>
                <option value="" selected disabled>Select Sex at Birth</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
              </select>
            </div>
          </div>
          <!-- END Sec at Birth -->
          <div class="custom-control custom-checkbox">
            <input class="custom-control-input custom-control-input-danger priority" type="checkbox" id="adm_priority" name="priority" value="1">
            <label for="adm_priority" class="custom-control-label">Senior/PWD/Pregnant</label>
          </div>
        <div id="remarks">
        </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">
             Close
          </button>
          <button class="btn uplb-bg-green btnSubmit" id="adm_confirm">CONFIRM</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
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
<!-- /.modal -->
<!-- info MODAL -->
<div class="modal fade" id="info_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title" id="info_modal_title"></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="info_modal_body">
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">
           Close
        </button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<!-- info MODAL -->
<div class="modal fade" id="reprint_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title" id="reprint_modal_title">Reprint Queue Number</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="reprint_modal_body">
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">
           Close
        </button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<!-- info MODAL -->
<div class="modal fade" id="instruction_modal" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content"  style="width: 85% !important;">
      <div class="modal-header uplb-bg-green">
        <h4 class="modal-title" id="reprint_modal_title">Your Queue / Ticket Number <span id="ticket_number_display">ticket_number_display</span></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="instruction_modal_body" style="max-height: 1000px !important; padding: 0rem !important;">
        <div class="image-container">
          <img src="<?= base_url() ?>assets/media/how_to.gif">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">
           Close
        </button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->