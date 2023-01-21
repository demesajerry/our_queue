<style>
    .badge {
        white-space: normal;
    }
</style>

<div class="content-wrapper" style="min-height: 414px;">

    <section class="content-header">
        <h1 class="page-header">
        <i class="fa fa-calculator"></i> Document Counter
        <small></small>
        </h1>
        <ol class="breadcrumb">
        <li class="">Reports</li>
        <li class="active">Document Counter</li>
        </ol>
    </section>

    <section class="content">
       

        <div class="row">
        <br>   
            <div class="box-body">
              <div class="col-md-12 col-md-12">

                <div class="box box-default">
                    <div class="box-body">
                        <div class="col-md-3">
                            <label>Report Level</label>
                            <select class="form-control select2 " name="report_level" id="report_level">
                                <option value="1">Division (<?= $userdata->division_abv ?>)</option>
                                <option value="2">Unit (<?= $userdata->unit_abv ?>)</option>
                                <option value="3">User (<?= $userdata->fullname ?>)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Document Type</label>
                            <select class="form-control select2 " name="doc_type_id" id="doc_type_id" onchange="filter();">
                                <option value="0">ALL</option>
                                <?php
                                    foreach($doc_type as $val){
                                        echo "<option value='$val->id'>$val->doc_t</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Date Range</label>
                            <input type="text" class="form-control daterange" name="date_created" id="date_created">
                        </div>
                        <div class="col-md-3">
                            <label>Action Done</label>
                            <select class="form-control select2 " name="todo[]" id="todo" multiple="multiple">
                                <option value="1" selected>Created</option>
                                <option value="2" selected>Received</option>
                                <option value="3" selected>Forwarded</option>
                                <option value="4" selected>Acted</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <br>
                            <button class="btn btn-primary" id="submit">Submit</button>
                        </div>
                    </div>
                </div>
                <div class="box box-success" id="details_box">
                  <div class="box-header  with-border">
                      <h3 class="box-title" id="document_list-title">Document Count</h3>
                  </div>
                  <div class="box-body" id="document_list" style="overflow-x:auto;">
                        <div class="col-md-3 col-6">
                            <div class="small-box bg-blue">
                                <div class="inner">
                                    <h3 id="created_docs">0</h3>
                                    <p>Created Documents</p>
                                </div>
                                <div class="icon">
                                    <i class="fa fa-book"></i>
                                </div>
                                <a href="#" class="small-box-footer" id="created_list">More info 
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                      <div class="col-md-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3 id="received_docs">0</h3>
                                <p>Received Documents</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-arrow-circle-left"></i>
                            </div>
                            <a href="#" class="small-box-footer" id="received_list">More info 
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3 id="forwarded_docs">0</h3>
                                <p>Forwarded Documents</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-arrow-circle-right"></i>
                            </div>
                            <a href="#" class="small-box-footer" id="forwarded_list">More info 
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3 col-6">
                        <div class="small-box bg-green">
                            <div class="inner">
                                <h3 id="acted_docs">0</h3>
                                <p>Acted</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-check"></i>
                            </div>
                            <a href="#" class="small-box-footer" id="acted_list">More info 
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>

                    <table class="table table-responsive table-bordered table-striped table-hover"   id="list_table">
                      <thead>
                        <tr>
                          <td style='width=150px;' id="first_row">DTSNO</td>
                          <td style='width=150px;' >Document Type</td>
<!--                           <td style='width=150px;'>Details</td>
 -->                          <td style='width=150px;' id="update_row_name">Name</td>
                          <td style='width=150px;' id="update_row_date">Date</td>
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
<?php  $this->load->view('reports/document_counter/index_js'); ?>
<?php  $this->load->view('reports/document_counter/index_modal'); ?>
