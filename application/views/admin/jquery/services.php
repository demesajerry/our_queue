<script src="<?php echo base_url(); ?>assets/js/colorpicker/jquery.kolorpicker.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/colorpicker/style/kolorpicker.css">

<script>
$(document).ready(function() {
  $('#userfile').change(function(e) {
    var fileName = e.target.files[0].name;
    $('#file_label').html(fileName);
  });

  <?php
    if($this->session->flashdata('message')){
  ?>
       toastr.<?= $this->session->flashdata('todo') ?>('<?= $this->session->flashdata('message') ?>')
  <?php
    }
  ?>


  $("#submit_add").click(function (e) {
    $("#form1").submit();
  });

  $("#submit_edit").click(function (e) {
    $("#edit_form").submit();
  });

  $("#add").click(function() {
    $('#form1')[0].reset();
    $("#id").val('');
    //set selected value for select2
    $('#status').val('0');
    //trigger change for select2
    $('#status').select2().trigger('status');
    document.getElementById('form1').action =  '<?php echo base_url(); ?>admin/add_services';
    $("#modal_title").text('Add');
    $("#submit_add").text('Add');
    $('#modal').modal('show');
  });

  $(".edit_modal").click(function() {
      var id = this.getAttribute("id");
      var description = this.getAttribute("description");
      var default_number = this.getAttribute("default_number");
      var ticketprefix = this.getAttribute("ticketprefix");
      var hex_color = this.getAttribute("hex_color");
      var status = this.getAttribute("status");
        $.ajax({
          type: "POST",
          dataType: "JSON",
          data: {id:id,table:"services"},
          url: baseurl+'Admin/get_details',
          success: function(data){
            $('.summernote').summernote('code', data[0].info);
          }
        })
      $("#modal_title").text('Edit');
      $("#submit_add").text('Edit');
      document.getElementById('form1').action =  '<?php echo base_url(); ?>admin/add_services';
      //set selected value for select2
      $('#status').val(status);
      //trigger change for select2
      $('#status').select2().trigger('status');
      $("#id").val(id);
      $("#description").val(description);
      $("#default_number").val(default_number);
      $("#ticketprefix").val(ticketprefix);
      $("#hex_color").val(hex_color);
      $('#modal').modal('show');
  });

  $(".delete_modal").click(function() {
      var id = this.getAttribute("id");
      var description = this.getAttribute("description");
      var default_number = this.getAttribute("default_number");
      var ticketprefix = this.getAttribute("ticketprefix");
      var status = this.getAttribute("status");
      $("#modal_title").text('Delete');
      $("#submit_add").text('Delete');
      document.getElementById('form1').action =  '<?php echo base_url(); ?>admin/delete';
      //set selected value for select2
      $('#status').val(status);
      //trigger change for select2
      $('#status').select2().trigger('status');
      $("#id").val(id);
      $("#description").val(description);
      $("#default_number").val(default_number);
      $("#ticketprefix").val(ticketprefix);

      $('#modal').modal('show');
  });

  $('#viewresult').DataTable({
          responsive: true,
  "aLengthMenu": [[5, 10, 20, -1], [5, 10, 20, "All"]],
  "iDisplayLength": 10
  });

  $('.summernote').summernote({
    dialogsInBody: true,
    tabsize: 2,
    height: 120,
    toolbar: [
      ['style', ['style']],
      ['font', ['bold', 'underline', 'clear']],
      ['color', ['color']],
      ['para', ['ul', 'ol', 'paragraph']],
      ['table', ['table']],
      ['view', ['fullscreen']]
    ],
    callbacks: {
    onInit: function() {
        //when inside a modal, re-link the dropdown
        var thisNote = $(this);

        if(thisNote.closest('.modal').length>0){
            thisNote.next().find('.dropdown-toggle').dropdown();
        }
      }
    }
  });

});//END document.ready

</script>