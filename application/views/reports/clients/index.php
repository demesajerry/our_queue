<style>
hr {
    margin-top: 0rem !important;
    margin-bottom: 0rem !important;
    border: 0;
    border-top: 1px solid rgba(0, 0, 0, .1);
}
.red{
  color: red;
  margin-bottom: 0px !important;
  margin-top: 0px !important;
}
#loading-row {
    text-align: center;
}

.spinner {
    border: 4px solid rgba(0, 0, 0, 0.1);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border-left-color: #09f;
    animation: spin 1s ease infinite;
    display: inline-block;
    margin-top: 10px;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Time Analysis</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">Time Analysis</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <form id="form_filter">
          <div class="row">
            <div class="col-lg-3">
              <div class="form-group">
                <label for="service_id">Section:</label>
                <select id="service_id" name="service_id" class="select2">
                  <option value="" selected disabled>Select Section</option>
                  <?php
                  // Generate options for the select element
                  foreach ($services as $key=>$val) {
                    if(in_array(1,$userdata->access)){
                      echo "<option value='$val->id'>$val->description</option>";
                    }else{
                      if($userdata->service_id == $val->id){
                        echo "<option value='$val->id'>$val->description</option>";
                      }
                    }
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="sub_service_id">Services:</label>
                <select id="sub_service_id" name="sub_service_id" class="select2">
                  <option value="" selected disabled>Select Service</option>
                </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="uid">Served By:</label>
                <select id="uid" name="uid" class="select2">
                  <option value="" selected disabled>Select User</option>
                  <option value="0">ALL</option>
                  <?php
                  // Generate options for the select element
                  foreach ($users as $key=>$val) {
                      echo "<option value='$val->uid'>$val->first_name $val->last_name </option>";
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="queue_date">Queue date:</label>
                <input type="text" name="queue_date" id="queue_date" class="form-control daterange" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="olname">Client / Owner Last Name:</label>
                <input type="text" name="olname" id="olname" class="form-control">
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="ofname">Client / Owner First Name:</label>
                <input type="text" name="ofname" id="ofname" class="form-control">
              </div>
            </div>
            <div class="col-lg-1">
              <div class="form-group">
                <label><br></label><br>
                <button class="btn btn-success" id="filter_btn"><i class="fa fa-filter"></i> Filter</button>
              </div>
            </div>
          </div>
        </form>
        <div class="card">
          <div class="card-header">
            List
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover" id="viewresult" style="width:100%">
                <thead>
                  <th width="15%">Client</th>
                  <th width="15%">Authorized</th>
                  <th width="10%">Section</th>
                  <th width="15%">Service</th>
                  <th width="17%">Sub-Service</th>
                  <th width="8%">Served by</th>
                  <th width="10%">Queue Date</th>
                  <th width="5%">Status</th>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php  $this->load->view('reports/clients/index_js'); ?>
<?php  $this->load->view('reports/clients/index_modal'); ?>
