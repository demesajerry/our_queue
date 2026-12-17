<style>
  .ticket_number_display{
     color: #FFB81C !important;
    text-shadow:
    0 0 3px #fff,
    0 0 3px #fff,
    0 0 3px #fff,
    0 0 42px #0fa,
    0 0 82px #00573F,
    0 0 92px #00573F,
    0 0 102px #00573F,
    0 0 151px #00573F;
    font-size: 80px;
    text-align: center;
    padding: 0px !important;
  }
  .text-prio{
   text-decoration: underline;
   font-weight: bold;
  }
  #call-btns hr{
   margin-top: 0px !important;
   margin-bottom: 0px !important;
  }
  .modal-body{
    max-height: 600px; 
    overflow-y: auto;
    overflow-x: none;
  }
    /* Define blinking animation */
    @keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }
    .blink {
        animation: blink 1s infinite;
    }
    .info-box .info-box-icon {
      font-size: 3rem;
      font-weight: 750;
    }
  </style>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Clients Today <?= date("M d, Y") ?></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Client Call</li>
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
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1" id="new_priority_count">0</span>
              <div class="info-box-content">
                <span class="info-box-text">Uncalled Priority Client</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-warning elevation-1" id="new_client_count">0</span>
              <div class="info-box-content">
                <span class="info-box-text">Uncalled Regular Client</span>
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
              <span class="info-box-icon bg-success elevation-1" id="total_regular"></span>

              <div class="info-box-content">
                <span class="info-box-text">Total Regular Client</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1" id="total_priority"></span>

              <div class="info-box-content">
                <span class="info-box-text">Total Priority Client</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
      </div>

      <div class="content" id="main_tables">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-8">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Clients</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body"> 
                  <table class="table table-striped table-bordered table-hover" id="viewresult">
                  	<thead>
                  		<th>Ticket #</th>
                  		<th>Owner's fullname</th>
                      <th>Queue Time</th>
                      <th>Called</th>
                      <th>Status</th>
                      <th>Section</th>
                  	</thead>
                  	<tbody>
                  	</tbody>
                  </table> 
                </div>
              </div>
            </div> 
						<!-- END List -->
           <div class="col-lg-4">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Online Window</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body">  
                  <table class="table table-bordered table-striped" id="windows">
                    <thead>
                      <th>Name</th>
                      <th>Window</th>
                      <th>Section</th>
                      <th>Login time</th>
                      <th>Logout time</th>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          <!-- END Call -->
          </div>  
        </div> 
      </div>
	<!-- END Section -->
    </section>
  </div>
<?php  $this->load->view('clients_list/index_js'); ?>
<?php  $this->load->view('clients_list/index_modal'); ?>