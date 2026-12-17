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
                  <option value="0">All</option>
                  <?php
                  // Generate options for the select element
                  foreach ($services as $key=>$val) {
                      echo "<option value='$val->id'>$val->description</option>";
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
            <div class="col-lg-3">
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
                  <th width="10%">Section</th>
                  <th width="15%">Service</th>
                  <th width="18%">Sub-Service</th>
                  <th width="8%">Served by</th>
                  <th width="10%">Queue Date</th>
                  <th width="8%">Queue Time</th>
                  <th width="10%">Called Time</th>
                  <th width="8%">Served Time</th>
                  <th width="13%">Time Analysis</th>
                  <th width="5%">Status</th>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card card-primary card-outline">
          <div class="card-body box-profile">
            <h3 class="profile-username text-center">Waiting Time Statistics</h3>
            <ul class="list-group list-group-unbordered mb-3">
            <li class="list-group-item">
            <b>Minimum Waiting Time</b> <a class="float-right" id="min_waiting_time"></a>
            </li>
            <li class="list-group-item">
            <b>Maximum Waiting Time</b> <a class="float-right" id="max_waiting_time"></a>
            </li>
            <li class="list-group-item">
            <b>Average Waiting Time</b> <a class="float-right" id="avg_waiting_time"></a>
            </li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card card-primary card-outline">
          <div class="card-body box-profile">
            <h3 class="profile-username text-center">Service Time Statistics</h3>
            <ul class="list-group list-group-unbordered mb-3">
            <li class="list-group-item">
            <b>Minimum Service Time</b> <a class="float-right" id="min_service_time"></a>
            </li>
            <li class="list-group-item">
            <b>Maximum Service Time</b> <a class="float-right" id="max_service_time"></a>
            </li>
            <li class="list-group-item">
            <b>Average Service Time</b> <a class="float-right" id="avg_service_time"></a>
            </li>
            </ul>
          </div>
        </div>
      </div>
  
      <div class="col-md-4">
        <div class="card card-primary card-outline">
          <div class="card-body box-profile">
             <canvas id="queue_status" style="max-height: 200px"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="card card-primary card-outline">
          <div class="card-body box-profile">
             <canvas id="hourly_chart" style="max-height: 400px"></canvas>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
</div>
<script src="<?= base_url(); ?>assets/js/chart.js"></script>
<?php  $this->load->view('reports/time_analysis/index_js'); ?>
<?php  $this->load->view('reports/time_analysis/index_modal'); ?>
