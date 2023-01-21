<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Cache-Control" content="no-store" />
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>ERDB - DTS</title>
  <link rel="icon" href="<?php echo base_url('assets/images/erdb_logo.png'); ?>">
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/Ionicons/css/ionicons.min.css">
  <!--CSS FOR DATATABLE-->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/datatables/datatables.min.css'); ?>" />
  <link rel="stylesheet" href="<?=base_url();?>assets/bower_components/select2/dist/css/select2.min.css">
  <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/fav5/css/all.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/main.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css">
  <script src="<?php echo base_url(); ?>assets/js/jquery-alert.js"></script>

  <!-- Google Font   
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/googleFont.css">
-->
  <!-- ./wrapper -->

  <!-- jQuery 3 -->
  <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/webcam.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/bootstrap-checkbox/dist/js/bootstrap-checkbox.js" defer></script>
  <script>
  </script>
</head>
<body class="hold-transition skin-blue sidebar-mini" id="dts_body">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><img src="<?php echo base_url('assets/images/erdb_logo_white_bg.png'); ?>" height="45" width="45"/>
</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><img src="<?php echo base_url('assets/images/erdb_logo_white_bg.png'); ?>" height="45" width="45"/> ERDB - DTS</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>

    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" style="height:auto;">
      <!-- Sidebar user panel -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
        <li>
          <a href="<?= base_url()."Authentication" ?>"><i class="fa fa-sign-in"></i> <span>Login</span></a>
        </li>
      </ul>
    </section>    <!-- /.sidebar -->
  </aside>
<div id="loader">
  <div class="cv-spinner">
    <span class="spinner"></span>
  </div>
</div>

    <?php  $this->load->view($content); ?>

  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>ERDB - DTS</b> v3.0
    </div>
    <strong>Copyright &copy; 2022 </strong>Developed by <b> Jerry V. de Mesa </b>
  </footer>
</div>

<!-- page script -->
</body>
<!-- toastr -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/toastr/toastr.min.css">
<script src="<?php echo base_url(); ?>assets/js/toastr/toastr.min.js"></script>

  <!--DatePicker-->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/jquery-ui.css">
<script src="<?php echo base_url(); ?>assets/js/jquery-1.12.4.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js"></script>
<!--DATERANGE PICKER -->
<script src="<?php echo base_url(); ?>assets/js/daterange/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/daterange/daterangepicker.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/daterange/daterangepicker.css">
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
  <!--call datatable print, pdf, excel button and select row required to be put after the datatable table -->
  <script type="text/javascript" src="<?php echo base_url('assets/datatables/datatables.min.js'); ?>"></script>
<!-- SlimScroll -->
<script src="<?php echo base_url(); ?>assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="<?php echo base_url(); ?>assets/bower_components/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js"></script>

<!--Crop Image and upload-->
<!-- <script src="<?php echo base_url('assets/croppie/croppie.js'); ?>"></script>
<link rel="stylesheet" href="<?php echo base_url('assets/croppie/croppie.css'); ?>" />
 -->
<!--FONT AWESOME-->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.7.0/css/font-awesome.min.css">
<script type="text/javascript" >


$(document).ready(function () {
  $('.checkbox').checkboxpicker();

  $('.daterange').daterangepicker({
  autoUpdateInput: false,
  autoApply: true,
  locale: {
      format: 'Y-MM-D'
    }
  });
 
 $('.daterange').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('Y-MM-D') + ' - ' + picker.endDate.format('Y-MM-D'));
  });

  $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
  });

    $('body').on('focus',".date2", function(){
        $(this).datepicker({
                changeYear:true,
                changeMonth: true,
                yearRange: "1920:2040",
                dateFormat: 'MM dd, yy'
                });
    });

    $( ".date" ).datepicker({
    changeYear:true,
    changeMonth: true,
    minDate: new Date(),
    yearRange: new Date('Y')+":+1",
    dateFormat: 'MM dd, yy',
    //disallow end date to be lessthan start date
    onSelect: function(date){
        var selectedDate = new Date(date);
        var msecsInADay = 86400000;
        var endDate = new Date(selectedDate.getTime() + msecsInADay);
       //Set Minimum Date of EndDatePicker After Selected Date of StartDatePicker
        $(".endDatePicker").datepicker( "option", "minDate", endDate );
        $(".endDatePicker").datepicker('enable');
    },
    });

    $(".endDatePicker").datepicker({
    yearRange: new Date('Y')+":+1",
    dateFormat: 'MM dd, yy',
    changeMonth: true,
    changeYear:true,
    });

    $( ".datepicker" ).datepicker({
    changeYear:true,
    changeMonth: true,
    yearRange: "2019:2030",
    dateFormat: 'yy-mm-dd'
    });

    $( ".birthday" ).datepicker({
    changeYear:true,
    changeMonth: true,
    yearRange: "-100:+0",
    dateFormat: 'yy-mm-dd',
    maxDate: '0'
    });




 $('.select2').select2({ 
  width: 'element',
  minimumResultsForSearch: Infinity,
});
});
    $(".btnSubmit").one('click', function (event) {  
           event.preventDefault();
           $(this).prop('disabled', true);
     });
  function webcam() {
      Webcam.set({
        width: 220,
        height: 155,
        dest_width: 630,
        dest_height: 420,
        image_format: 'jpeg',
        jpeg_quality: 100
    });
    Webcam.attach( '#my_camera' );
  }   

    function webcam_disposal() {
      Webcam.set({
        width: 220,
        height: 125,
        dest_width: 630,
        dest_height: 420,
        image_format: 'jpeg',
        jpeg_quality: 100
    });
    Webcam.attach( '#my_camera' );
  }   

    function take_snapshot() {
        Webcam.snap( function(data_uri) {
            $(".image-tag").val(data_uri);
            document.getElementById('results').innerHTML = '<img src="'+data_uri+'" width="220" height="155"/>';
            $('#pic_trigger').val('1');
            if($("#med_trigger").val()== "1"){
            $("#submit").removeAttr("disabled");
            }
        } );
    }
</script>
<style>
  .page-header {
    border-bottom: 3px solid #479b60;
    }
  .ui-datepicker { position: relative; z-index: 10000 !important; }
  body{
    font-size: 12px;
  }
  .sidebar-mini:not(.sidebar-mini-expand-feature).sidebar-collapse .sidebar-menu > li:hover > .treeview-menu {
    top: 40px !important;
  }
.modal-header-success {
    color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #5cb85c;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-warning {
  color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #f0ad4e;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-danger {
  color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #d9534f;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-info {
    color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #5bc0de;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.modal-header-primary {
  color:#fff;
    padding:9px 15px;
    border-bottom:1px solid #eee;
    background-color: #428bca;
    -webkit-border-top-left-radius: 5px;
    -webkit-border-top-right-radius: 5px;
    -moz-border-radius-topleft: 5px;
    -moz-border-radius-topright: 5px;
     border-top-left-radius: 5px;
     border-top-right-radius: 5px;
}
.uppercase {
  text-transform: uppercase;
  }
.hideme {
  display:none;
}
.user-panel {
height: 62px !important;
padding: 2px;
  }
.user-panel > .image > img {
  width: 100%;
  max-width: 45px;
  height: 45px;
}
.user-panel > .info {
  padding: 2px 2px 5px 5px;
}
table.dataTable {
  border-collapse: collapse;
}
table.dataTable thead th, table.dataTable thead td {
    padding: 10px 18px;
    border-bottom: 1px solid #111;
}
table.dataTable tbody td {
  vertical-align: top;
}
.dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody>table>tbody>tr>td {
    vertical-align: top;
}
.checkbox{
  display: none;
}
div .dt-buttons{
   position: relative;
    display: inline-block;
    vertical-align: middle;
}
 
.dataTables_length{
    float : left;
}
.dataTables_length label{
font-weight: bold !important;    
}
.dataTables_filter label{
font-weight: bold !important;    
}
.dataTables_wrapper .dataTables_filter {
    float: right;
    text-align: right;
    font-weight: bold !important;
}
.numberCircle {
    border-radius: 50%;
    width: 36px;
    height: 36px;
    padding: 8px;

    background: #fff;
    border: 2px solid #666;
    color: #666;
    text-align: center;

    font: 32px Arial, sans-serif;
}
.disable_page{
  pointer-events: none;
  opacity: 0.4;
}
/*Select2 ReadOnly Start*/
    select[readonly].select2-hidden-accessible + .select2-container {
        pointer-events: none;
        touch-action: none;
    }

    select[readonly].select2-hidden-accessible + .select2-container .select2-selection {
        background: #eee;
        box-shadow: none;
    }

    select[readonly].select2-hidden-accessible + .select2-container .select2-selection__arrow, select[readonly].select2-hidden-accessible + .select2-container .select2-selection__clear {
        display: none;
    }

/*Select2 ReadOnly End*/
#loader{ 
  position: fixed;
  top: 0;
  z-index: 100;
  width: 100%;
  height:100%;
  display: none;
  background: rgba(0,0,0,0.6);
}
.cv-spinner {
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;  
}
.spinner {
  width: 60px;
  height: 60px;
  border: 4px #ddd solid;
  border-top: 4px #2e93e6 solid;
  border-radius: 50%;
  animation: sp-anime 0.8s infinite linear;
}
@keyframes sp-anime {
  100% { 
    transform: rotate(360deg); 
  }
}
.is-hide{
  display:none;
}
</style>
<script>

$(document).ready(function () {
  $('.select2').select2({ width: '100%' });
});
</script>

</html>
