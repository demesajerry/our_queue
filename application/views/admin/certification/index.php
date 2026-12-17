<style>
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0"><?= $labels; ?></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active"><?= $labels; ?></li>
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
        <div class="card">
          <div class="card-header">
            <div class="card-tools">
              <button id="add" class="swalDefaultSuccess btn btn-primary right">Add</button>
            </div>
          </div>
          <div class="card-body">
            <table class="table table-striped table-bordered table-hover" id="viewresult">
              <thead>
                  <tr >
                    <th width="5%">ID</th>
                    <th width="30%">Certification</th>
                    <th width="30%">Service</th>
                    <th width="10%">Sub-Service</th>
                    <th width="10%">Status</th>
                    <th width="5%">action</th>
                  </tr>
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
<?php  $this->load->view('admin/certification/index_js.php'); ?>
<?php  $this->load->view('admin/certification/modal'); ?>
