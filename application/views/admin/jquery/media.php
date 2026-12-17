<script src="<?php echo base_url(); ?>assets/js/colorpicker/jquery.kolorpicker.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/colorpicker/style/kolorpicker.css">

<script>
$(document).ready(function() {
    $(".tooltip_btn").tooltip();
  $('#userfile').change(function(e) {
    var fileName = e.target.files[0].name;
    $('#file_label').html(fileName);
  });


  $("#submit_add").click(function (e) {
    $("#form1").submit();
  });

  $("#submit_edit").click(function (e) {
    $("#edit_form").submit();
  });

  $("#add").click(function() {
    $('#uploadForm')[0].reset();
    $("#id").val('');
    //set selected value for select2
    $('#status').val('0');
    //trigger change for select2
    $('#status').select2().trigger('status');
    $("#modal_title").text('Upload Media');
    $("#submit_add").text('Upload');
    $('#file_label').html("");

    $('#modal').modal('show');
  });

   $('#uploadForm').submit(function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      type: "POST",
      url: baseurl+'Media/upload_media',
      dataType: "JSON",
      data:formData,
      processData: false,
      contentType: false,
      success: function(data){
        $("#modal").modal("hide");
        table.ajax.reload( null, false );
        toastr.success(data.message);
      }
   });
  })


  $("#viewresult").on("click",".delete",function() {
      var id = this.getAttribute("id");
      var file_name = this.getAttribute("file_name");
      var filepath = this.getAttribute("filepath");
      var status = this.getAttribute("status");
      if(confirm(`Are you sure you want to delete ${file_name} in the media list?`)){
        $.ajax({
          type: "POST",
          url: baseurl+'Media/delete_media',
          dataType: "JSON",
          data:{id:id,file_name:file_name,filepath:filepath,id:id,id_name:"<?=$id_name?>",table:"<?=$table?>"},
          success: function(data){
            table.ajax.reload( null, false );
            toastr.success(data.message);
          }
       });
      }
  });

  $("#viewresult").on("click",".toggle",function() {
      var id = this.getAttribute("id");
      var status = this.getAttribute("status");
      var status_label = status==0?"DISABLE":"ENABLE";
      var file_name = this.getAttribute("file_name");
      if(confirm(`Are you sure you want to ${status} ${file_name} in the media list?`)){
        $.ajax({
          type: "POST",
          url: baseurl+'Media/toggle_media',
          dataType: "JSON",
          data:{id:id,status:status,id_name:"<?=$id_name?>",table:"<?=$table?>"},
          success: function(data){
            $('.tooltip_btn').tooltip('hide');
            table.ajax.reload( null, false );
            toastr.success(data.message);
          }
       });
      }
  });

    table = $('#viewresult').DataTable({ 
      "processing": true, //Feature control the processing indicator.
      "serverSide": true, //Feature control DataTables' server-side processing mode.
      "order": [], //Initial no order.
      responsive: true,
      "aLengthMenu": [[5, 10, 20, 50], [5, 10, 20, 50]],
      "iDisplayLength": 10,
      // dom: 'Blfrtip',
      select: true,
      "ajax": {
        "url": "<?php echo site_url('Media/get_media_list')?>",
        "type": "POST",
        "data": function ( data ) {
          // data.privilege = $("#privilege_filter").val();
        },
        "dataSrc": function(json){
          return json.data;
        }
      },
      //Set column definition initialisation properties.
      "columnDefs": [
        { 
          "targets": [ 0 ], //first column / numbering column
          "orderable": false, //set not orderable
        },
      ],
       "createdRow": function (row, data, index) {
        // Initialize tooltips on created rows
        $(row).find('.tooltip_btn').tooltip();
        if(data[4]=="DISABLED"){
          $(row).addClass("uplb-red");
        }
    }
    });
});

</script>