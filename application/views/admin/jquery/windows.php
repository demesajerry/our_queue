<script src="<?php echo base_url(); ?>assets/js/colorpicker/jquery.kolorpicker.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/colorpicker/style/kolorpicker.css">

<script>
$(document).ready(function() {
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
    document.getElementById('form1').action =  '<?php echo base_url(); ?>admin/add_windows';
    $("#modal_title").text('Add');
    $("#submit_add").text('Add');
    $('#modal').modal('show');
  });

  $(".edit_modal").click(function() {
      var id = this.getAttribute("id");
      var description = this.getAttribute("description");
      var service_id = this.getAttribute("service_id");
      var status = this.getAttribute("status");
      var hex_color = this.getAttribute("hex_color");
      $("#modal_title").text('Edit');
      $("#submit_add").text('Edit');
      document.getElementById('form1').action =  '<?php echo base_url(); ?>admin/add_windows';
      //set selected value for select2
      $('#status').val(status);
      //trigger change for select2
      $('#status').select2().trigger('status');
      //set selected value for select2
      $('#service_id').val(service_id);
      //trigger change for select2
      $('#service_id').select2().trigger('service_id');
      $("#hex_color").val(hex_color);
      $("#id").val(id);
      $("#description").val(description);
      $('#modal').modal('show');
  });

  $(".delete_modal").click(function() {
      var id = this.getAttribute("id");
      var description = this.getAttribute("description");
      var defaultnumber = this.getAttribute("defaultnumber");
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
      $("#defaultnumber").val(defaultnumber);
      $("#ticketprefix").val(ticketprefix);

      $('#modal').modal('show');
  });

    $('#viewresult').DataTable({
            responsive: true,
    "aLengthMenu": [[5, 10, 20, -1], [5, 10, 20, "All"]],
    "iDisplayLength": 10
    });



});

</script>