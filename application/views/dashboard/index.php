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
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cog"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">New Application</span>
                <span class="info-box-number">
                  10
                  <small>%</small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-thumbs-up"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">For Renewal</span>
                <span class="info-box-number">41,410</span>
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
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">For Payment</span>
                <span class="info-box-number">760</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Delinquent</span>
                <span class="info-box-number">2,000</span>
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
            <div class="col-lg-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Linked Business</h3>
                  <div class="card-tools">
                  </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered table-hover" id="viewresult">
                    <thead>
                        <tr >
                          <th width="10%">Business Application No.</th>
                          <th width="25%">Business Name</th>
                          <th width="15%">Owner Name</th>
                          <th width="20%">Business Address</th>
                          <th width="10%">Progress</th>
                          <th width="10%">Status</th>
                          <th width="10%">Action</th>
                        </tr>
                    </thead>
                    <?php 
                    if($list != false){
                        foreach($list as $value){ 
                    ?>
                    <tr>
                        <td><?php echo $value->link_id; ?></td>
                        <td><?php echo $value->label; ?></td>
                        <td><?php echo ($value->status=='0')?'ENABLED':'DISABLED'; ?></td>
                        <td></td>
                        <td>
                          <div class="progress">
                            <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                              <span class="sr-only">20% Complete (success)</span>
                            </div>
                          </div>  
                        </td>
                        <td><span class="badge badge-success">For Evaluation</span></td>
                        <td>
                          <center>
                            <div class="btn-group">
                              <button type="button" class="btn btn-default">Action</button>
                              <button type="button" class="btn btn-danger dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                                <span class="sr-only">Toggle Dropdown</span>
                              </button>
                              <div class="dropdown-menu" role="menu" style="">
                                <a class="dropdown-item" href="#">View Business detail</a>
                                <a class="dropdown-item" href="#">View Assessment</a>
                                <a class="dropdown-item" href="#">Attach Proof of Payment</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#">View 2022 Business detail</a>
                              </div>
                            </div>
                          </center>
                        </td>
                    </tr>
                    <?php 
                        }
                    }
                    ?>
                </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END Section -->
    </section>
  </div>