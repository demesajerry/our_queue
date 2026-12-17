<script>
var isFirstLoad = true;
var isFirstLoad_windows = true;
var selectedVal = [];
$(document).ready(function() {
  var current_total = 0;
  $(".btn-modal").tooltip();
  table = $('#viewresult').DataTable({ 
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "responsive": true,
    "aLengthMenu": [[5, 10, 20, 50], [5, 10, 20, 50]],
    "iDisplayLength": 10,
    // dom: 'Blfrtip',
    select: true,
    "ajax": {
      "url": "<?php echo site_url('Clients_list/get_client_list')?>",
      "type": "POST",
      "data": function ( data ) {
        // data.privilege = $("#privilege_filter").val();
      },
      "dataSrc": function(json){
        return json.data;
      }
    },
    //Set column definition initialisation properties.
   "ordering": false,
    createdRow: function( row, data, dataIndex ) {
      // Set the data-status attribute, and add a class
      if(data[4]=='Served' || data[4]=='Called'){
        $(row).addClass("uplb-bg-green uplb-yellow");
      }
      if(data[4]=='Missed'){
        $(row).addClass("uplb-bg-yellow uplb-red ");
      }
      if(data[6]=='1'){
        $(row).addClass("text-danger text-prio");
      }
  }
  });

  table_windows = $('#windows').DataTable({ 
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "responsive": true,
    "aLengthMenu": [[5, 10, 20, 50], [5, 10, 20, 50]],
    "iDisplayLength": 10,
    // dom: 'Blfrtip',
    select: true,
    "ajax": {
      "url": "<?php echo site_url('Clients_list/get_windows_list')?>",
      "type": "POST",
      "data": function ( data ) {
        // data.privilege = $("#privilege_filter").val();
      },
      "dataSrc": function(json){
        return json.data;
      }
    },
    //Set column definition initialisation properties.
   "ordering": false,
    createdRow: function( row, data, dataIndex ) {
      if(data[5]=='1'){
        $(row).addClass("uplb-bg-red uplb-yellow");
      }
  }
  });

 // Function to start blinking for 10 seconds
  function startBlinking() {
    var new_priority_count = $("#new_priority_count").text();
    var new_client_count = $("#new_client_count").text();
    if(new_priority_count != 0){
      $("#new_priority_count").addClass("blink");
      setTimeout(stopBlinking, 10000); // Stop blinking after 10 seconds
    }else{
      $("#new_priority_count").removeClass("blink");
    }

    if(new_client_count != 0){
      $("#new_client_count").addClass("blink");
      setTimeout(stopBlinking, 10000); // Stop blinking after 10 seconds
    }else{
      $("#new_client_count").removeClass("blink");
    }
  }

  // Function to stop blinking
  function stopBlinking() {
      $("#new_priority_count").removeClass("blink");
      $("#new_client_count").removeClass("blink");
      setTimeout(startBlinking, 30000); // Start blinking again after 10 seconds
  }

  // Call the startBlinking function initially
  startBlinking();

  //SSE call Clients/new_clients
  var evtSource = new EventSource("<?php echo base_url(); ?>"+'Clients_list/new_clients');
  //call message
  //note: SSE cant handle the session since we need to session_write_close() to avoid getting stuck
  evtSource.onmessage = function(e) {
    table.ajax.reload( null, false );
    //convert json data to object
    var data = JSON.parse(e.data);
    //update display
    $("#new_client_count").html(data.new_regular);
    $("#new_priority_count").html(data.new_priority);
    $("#total_regular").html(data.total_regular);
    $("#total_priority").html(data.total_priority);
    startBlinking();
  };

  //SSE call Clients/new_clients
  var evtSource = new EventSource("<?php echo base_url(); ?>"+'Clients_list/new_login');
  //call message
  //note: SSE cant handle the session since we need to session_write_close() to avoid getting stuck
  evtSource.onmessage = function(e) {
    table_windows.ajax.reload( null, false );
  };

  $(".transfer_btn").click(function(){
    $("#tranfer_queue_id").val($("#queue_id").val())
    $("#transfer_modal").modal("show");
  })

  $("#transfer_service_id").change(function(){
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/get_sub_services',
      dataType: "JSON",
      data:{service_id:$(this).val()},
      success: function(data){
        var options = `<option value="" selected disabled>Select Sub-Service</option>`;
        $.each(data,function(key,val){
          options +=`<option value="${val.id}">${val.sub_services}</option>`;
        })
        $("#transfer_sub_service_id").html(options);
      }
    })
  })

  $("#confirm_transfer_btn").click(function(e){
    if (!$('#form_transfer')[0].checkValidity()) {
          console.log("asd");
      $('#form_transfer').find('input[type="submit"]').click();
      $("#form_transfer")[0].reportValidity();
      return false;
    }else{
      e.preventDefault();
      var form_data = new FormData($("#form_transfer")[0]);
      $.ajax({
        type: "POST",
        url: baseurl+'Clients/transfer_client',
        dataType: "JSON",
        data:form_data,
        contentType: false, 
        processData: false, 
        success: function(response){
          if(response){
            toastr.info('Client has been transferred.');
            $("#transfer_modal").modal("hide");
            $("#call_modal").modal("hide");
          }
        }
      })
    }
  })

   $(function() {
      $.ajax({
         type: "POST",
         url: baseurl+'Clients_list/get_last_call',
         dataType: "JSON",
         success: function(data){
           if(data){
             // table_priority.ajax.reload( null, false );
             $("#ticket_number_display_outside").html(`${data.ticket_number}`);
           }else{
              toastr.info('No called client yet.');
           }
         }
      })
   });
 });


</script>
