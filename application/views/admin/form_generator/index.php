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
  .select2-container--default .select2-selection--single {
    width: 100% !important;
  }
  .red{
    color: red !important;
  }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Form Generator</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Admin</a></li>
          <li class="breadcrumb-item active">Form Generator</li>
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
        <!-- Filters -->
        <form id="form_filter">
          <div class="row">
            <div class="col-lg-3">
              <div class="form-group">
                <label>Services</label>
                <select id="services" name="services" class="select2">
                  <option value="" selected disabled>Select Service</option>
                  <?php
                  foreach($services as $val){
                    echo "<option value='$val->id'>$val->description</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>Sub-Services</label>
                <select class="select2" name="sub_service_id" id="sub_service_id">
                  <option selected disabled value="">Select Sub-service</option>
                </select>
              </div>
            </div>
            <div class="col-lg-6">
            </div>
          </div>
        </form>
      </div>
      <div class="col-lg-6">
        <div class="card">
          <div class="card-header">
            Fields
          </div>
          <div class="card-body">
            <div class="form-group row">
              <label for="field_type" class="col-sm-3 control-label">Field Type:</label>
              <div class="col-sm-9">
                <select class="select2" id="fieldtype_id">
                  <?php
                  foreach($fieldtype as $val){
                    echo "<option value='$val->id' >$val->field</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <div class="form-group row">
              <label for="field_name" class="col-sm-3 control-label">Field Name:</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="field_name" id="field_name">
              </div>
            </div>

            <div class="form-group row">
              <label for="is_required" class="col-sm-3 control-label">Is Required?</label>
              <div class="col-sm-9">
                <select class="form-control" id="is_required">
                  <option value="1" >Yes</option>
                  <option value="0" >No</option>
                </select>
              </div>
            </div>
            <div class="box-footer">
              <button type="submit" id="add_field" class="btn btn-info pull-right btn-sm"><i class="fa fa-plus"></i> ADD</button>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <form class="form-horizontal" id="form_creator">
          <div class="card">
            <div class="card-header">
              Form Preview<span id="service_name"></span>
            </div>
            <div class="card-body">
              <div id="doc_type_form_fields">
                <input type='hidden' id="ss_id" value='' /> 
                <table id="form_preview" class="table table-striped">
                    <thead></thead>
                    <tbody></tbody>
                </table>
              </div>
            <div class="box-footer">
              <button type="button" class="btn btn-sm btn-warning pull-left" onclick="reset_fields();"><i class="fa fa-recycle"></i> Reset</button> 
              <button type="button" class="btn btn-sm btn-success pull-right" onclick="save_generated_fields();"><i class="fa fa-save"></i> Save</button>
            </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</div>
<?php  $this->load->view('admin/form_generator/index_js.php'); ?>
<?php  $this->load->view('admin/form_generator/modal'); ?>
