<style>
    .badge {
        white-space: normal;
    }
</style>

<div class="content-wrapper" style="min-height: 414px;">

    <section class="content-header">
        <h1 class="page-header">
        <i class="fa fa-address-card-o"></i> Time Analysis
        <small></small>
        </h1>
        <ol class="breadcrumb">
        <li class="active">Reports</li>
        </ol>
    </section>

    <section class="content">


        <div class="row">
        <br>   
            <div class="box-body">
              <div class="col-lg-12 col-md-12">

              <div class="box box-default">
                    <div class="box-body">
                        <div class="col-md-3">
                            <input type='select_dtsno' placeholder='DTS Number' class='form-control' name='select_dtsno' id='select_dtsno'/>
                        </div>
                        <div class="col-md-4">
                            <select class="form-control select2 " name="doc_type_id" id="doc_type_id" >
                                <option disabled selected>SELECT DOC TYPE</option>
                                <option value="0">ALL</option>
                                <?php
                                    foreach($doc_type as $val){
                                        echo "<option value='$val->id'>$val->doc_t</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-control select2" name="sub_type" id="sub_type"  >
                                <option disabled selected>SELECT DOC SUB TYPE</option>
                            </select>
                        </div>

                        <div class="col-md-1">
                            <button class="btn btn-primary" id="filter">Filter</button>
                        </div>
                    </div>
                </div>

                <div class="box box-success" id="details_box">
                  <div class="box-header  with-border">
                      <h3 class="box-title" id="document_list-title">Documents</h3>
                  </div>
                  <div class="box-body" id="document_list" style="overflow-x:auto;">
                    <table class="table table-responsive table-bordered table-striped table-hover"   id="document_list_table">
                      <thead>
                        <tr>
                          <td style='width=150px;' id="first_row">Date Created</td>
                          <td style='width=150px;'>DTSNO</td>
                          <td style='width=150px;'>Type</td>
                          <td style='width=500px;'>Processed time</td>
                        </tr>
                      </thead>
                      <tbody id="tbody">
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              
            </div>
      </div>
    </section>
</div>
<?php  $this->load->view('reports/time_analysis/index_js'); ?>
<?php  $this->load->view('reports/time_analysis/index_modal'); ?>
