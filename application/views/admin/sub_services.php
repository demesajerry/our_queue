<style>
  input.kolorPicker {
    width: 100% !important;
    height: calc(2.25rem + 2px) !important;
    border: 1px solid #ced4da !important;
    padding: 0.375rem 0.75rem !important;
    background: #fff url(<?= base_url("assets/js/colorpicker/style/images/color-wheel.jpg")?>) no-repeat 100% 50% !important;
  }
  div.kolorpicker-palette ul li {
        height: 100% !important;
  }
  #palette-table{
    padding-top: 10px !important;
  }
  #kolorPicker{
    width: 300px !important;
    padding-top: 50px !important;
  }
  div.x-close-box {
    height: 100% !important;
  }
  div.kolorpicker-palette ul {
      margin: 0;
      padding-left: 0px !important;
  }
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
          <li class="breadcrumb-item active">Services</li>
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
            <h3 class="card-title"><?= $this->session->flashdata('message') ?></h3>
            <div class="card-tools">
              <button id="add" class="swalDefaultSuccess btn btn-primary right">Add</button>
            </div>
          </div>
          <div class="card-body">
              <table class="table table-striped table-bordered table-hover" id="viewresult">
              <thead>
                  <tr >
                    <th width="10%">ID</th>
                    <th width="15%">Description</th>
                    <th width="10%">Default #</th>
                    <th width="10%">Color</th>
                    <th width="15%">Parent Service</th>
                    <th width="15%">Remarks / Notes</th>
                    <th width="10%">Status</th>
                    <th width="5%">action</th>
                  </tr>
              </thead>
              <?php 
              if($list != false){
                  foreach($list as $value){ 
              ?>
              <tr>
                  <td><?php echo $value->id; ?></td>
                  <td><?php echo $value->{$table}; ?></td>
                  <td><?php echo $value->default_number; ?></td>
                  <td><?php echo $value->hex_color; ?></td>
                  <td><?php echo $value->parent_service; ?></td>
                  <td><?php echo $value->remarks; ?></td>
                  <td><?php echo ($value->status=='0')?'ENABLED':'DISABLED'; ?></td>
                  <td>
                    <center>
                      <div class="btn-group">
                        <button type="button" class="btn btn-primary btn-sm edit_modal"title="edit"
                        id="<?php echo $value->id; ?>" 
                        parent_id="<?php echo $value->parent_id; ?>" 
                        dbval="<?php echo $value->{$table}; ?>" 
                        default_number="<?php echo $value->default_number; ?>" 
                        hex_color="<?php echo $value->hex_color; ?>" 
                        status="<?php echo $value->status; ?>" 
                        remarks="<?php echo $value->remarks; ?>" 
                        >
                          <i class="fa fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm delete_modal" title="delete" 
                        id="<?php echo $value->id; ?>" 
                        parent_id="<?php echo $value->parent_id; ?>" 
                        dbval="<?php echo $value->{$table}; ?>" 
                        default_number="<?php echo $value->default_number; ?>" 
                        hex_color="<?php echo $value->hex_color; ?>" 
                        status="<?php echo $value->status; ?>" 
                        remarks="<?php echo $value->remarks; ?>" 
                        >
                          <i class="fa fa-trash"></i>
                        </button>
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
</div>
<?php  $this->load->view('admin/jquery/sub_services'); ?>
<?php  $this->load->view('admin/modal/sub_services'); ?>