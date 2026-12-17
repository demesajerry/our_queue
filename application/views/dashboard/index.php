<style>

</style>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon uplb-bg-red elevation-1"><i class="fas fa-cog"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">SAIS Concerns</span>
                <span class="info-box-number" id="box1">
                  0
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon uplb-bg-yellow elevation-1"><i class="fas fa-thumbs-up"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Admission</span>
                <span class="info-box-number" id="box2">
                0
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->

          <!-- fix for small devices only -->
          <div class="clearfix hidden-md-up"></div>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon uplb-bg-green elevation-1"><i class="fa fa-book"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Transcript</span>
                <span class="info-box-number" id="box3">
                0
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon uplb-bg-gray elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Records and Appraisal</span>
                <span class="info-box-number" id="box4">
                0
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
      </div>
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <!-- Next Div -->
            <div class="col-lg-6">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Daily Client Count</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body">
                     <canvas id="daily_graph"></canvas>
                </div>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Client per Services</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body">
                     <canvas id="client_per_services"></canvas>
                </div>
              </div>
            </div>
            <!-- Next Div -->
            <div class="col-lg-3">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Client per Window</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body">
                  <canvas id="client_per_window"></canvas>
                </div>
              </div>
            </div>

            <!-- Next Div -->
            <div class="col-lg-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Calendar</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body">
                  <div id='calendar-wrap'>
                     <div id='calendar'></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END Section -->
    </section>
  </div>
<script src="<?= base_url(); ?>assets/js/chart.js"></script>
<script src='<?php echo base_url(); ?>assets/js/fullcalendar.min.js'></script>
<?php  $this->load->view('dashboard/dashboard_js'); ?>
