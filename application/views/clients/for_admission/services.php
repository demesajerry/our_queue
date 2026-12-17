  <style>
    .bg-uplb-red{
      background-color: #8A1538;
    }
    .fa{
      color: white;
    }
    .info-box{
      margin-bottom: 5px !important;
      min-height: 30px !Important;
      text-align: left !important;
      border-bottom: 10px !Important;
    }

    .info-box:hover {
      box-shadow: 0 0 2px rgba(0,0,0,.125), 0 5px 3px #8A1538;
      color:#8A1538;
    }
    .info-box:hover .info-box-icon{
      background-color: #FFB81C !important;
    }

    .info-box:hover .fa{
      color: #8A1538 !important;
    }
    .main-btn{
      font-size: 18pt;
    }
    .info-box .info-box-icon {
      font-size: 18pt;
      width: 15%;
    }
    .main_div, .card{
      height: 100% !important;
    }
    #authorized_div{
      display: none;
    }
    #sais_div{
      display: none;
    }
    .red{
      color: red !important;
    }
    .info-box-text.full {
      white-space: normal;
      overflow: visible;
    }
  #ticket_number_display{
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
    font-size: 40px;
    text-align: center;
    padding: 0px !important;
  }
  body, html {
    height: 100%;
    margin: 0;
    overflow: auto;
  }
  .modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgb(0 0 0 / 0.7);
    z-index: 10;
  }
  .line_only{
    margin-top: 5px !important;
    margin-bottom: 5px !important;
  }
  .modal-body-1st_layer {
      min-height: 685px !important; /* Adjust the value according to your needs */
  }
  .table{
    width: 100% !important;
  }
  .modal-body{
    max-height: 600px; 
    overflow-y: auto;
    overflow-x: none;
  }
.image-container {
    width: 100%; /* Make the container take up the full width of its parent */
    height: 100%; /* Make the container take up the full height of its parent */
    overflow: hidden; /* Hide any overflow content */
}

.image-container img {
    width: 100%; /* Make the image take up the full width of the container */
    height: 100%; /* Make the image take up the full height of the container */
    object-fit: cover; /* Cover the entire container, cropping if necessary */
    max-width: 100%; /* Ensure image doesn't exceed container width */
    max-height: 100%; /* Ensure image doesn't exceed container height */
}  </style>
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-3">
          </div><!-- /.col -->
          <div class="col-sm-6">
            <div class="input-group"  style="height: 4rem;">
              <div class="input-group-prepend">
                <span class="input-group-text" style="font-size: 1.5rem;">
                  <strong>
                    Filter Services
                  </strong>
                </span>
              </div>
              <input type="text" class="form-control" id="filter" style="height: 100%; font-size: 2.5rem;">
              <div class="input-group-append">
                <div class="btn input-group-text" id="filter_btn" style="font-size: 2.5rem;">
                    <i class="fas fa-magnifying-glass"></i>
                </div>
              </div>
            </div>
          </div><!-- /.col -->
          <div class="col-sm-3">
            <button class="btn uplb-bg-green btn-success btn-block" id="reprint_btn" style="font-size: 2rem;"><i class="fa fa-print"></i> Re-print Last Queue</button>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <?php
          foreach($services as $key=>$val){
          ?>
          <div class="col-md-3 "> 
            <div class="card">
              <div class="card-header uplb-bg-yellow">
                <h3><center>
                <b><?= $val->description ?> <a class="btn uplb-bg-green btn-success btn-block info_btn" service="<?= $val->description ?>" service_id="<?= $val->id ?>">Services <i class="fa fa-info"></i>nfo</a> </b></center>
                </h3>
              </div>
              <div class="card-body main_div">
                <?php 
                if($sub_services[$key]){
                  foreach($sub_services[$key] as $sub_val){ ?>
                    <div class="col-12 col-sm-12 col-md-12 get_service" 
                    service_id="<?= $sub_val->service_id ?>" 
                    sub_services="<?= $sub_val->sub_services ?>" 
                    sub_service_id="<?= $sub_val->id ?>" 
                    default_number="<?= $sub_val->default_number ?>"
                    with_sub_selection="<?= $sub_val->with_sub_selection ?>"
                    max_selection="<?= $sub_val->max_selection ?>"
                    remarks="<?= $sub_val->remarks ?>">
                      <div class="info-box mb-12 btn-container">
                        <div class="info-box-content">
                          <span class="info-box-text"><span class="main-btn"><?= $sub_val->sub_services ?></span></span>
                        </div>
                        <span class="info-box-icon bg-uplb-red elevation-1"><i class="fa fa-solid fa-chevron-right"></i></span>
                        <!-- /.info-box-content -->
                      </div>
                      <!-- /.info-box -->
                    </div>
                <?php 
                  }
                } ?>
              </div>
            </div>
          </div>
          <?php
          }
          ?>
        </div>
      <!-- END Section -->
    </section>
  </div>
<?php  $this->load->view('clients/for_admission/services_js'); ?>
<?php  $this->load->view('clients/for_admission/services_modal'); ?>
