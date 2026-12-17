<script>
var isFirstLoad = true;
var other_isFirstLoad = true;
var selectedVal = [];
var time;
var last_client_is_called=0;
$(document).ready(function() {
  $("#user_interaction_modal").modal("show");
  var current_total = 0;
  $(".btn-modal").tooltip();
  table = $('#viewresult').DataTable({ 
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "responsive": true,
    "aLengthMenu": [[5, 10, 20, 50], [5, 10, 20, 50]],
    "iDisplayLength": 5,
    // dom: 'Blfrtip',
    select: true,
    "ajax": {
      "url": "<?php echo site_url('Clients/get_client_list')?>",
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
      if(data[3]=='Served'){
        $(row).addClass("uplb-bg-green uplb-yellow");
      }
      if(data[3]=='Missed'){
        $(row).addClass("uplb-bg-yellow uplb-red ");
      }
      if(data[6]=='1'){
        $(row).addClass("text-danger text-prio");
      }
      if (dataIndex === 0) {      
        if(data[7]=="0"){
          last_client_is_called=0;
          schedulePendingClientSound();
        }else{
          last_client_is_called = 1;
        }
      }
  }
  });

  let reloadTimer;

  function scheduleReload() {
      clearTimeout(reloadTimer);

      reloadTimer = setTimeout(function () {
          table.ajax.reload(null, false);
      }, 300);
  }

  other_table = $('#other_table').DataTable({ 
    "processing": true, //Feature control the processing indicator.
    "serverSide": true, //Feature control DataTables' server-side processing mode.
    "responsive": true,
    "aLengthMenu": [[5, 10, 20, 50], [5, 10, 20, 50]],
    "iDisplayLength": 5,
    // dom: 'Blfrtip',
    select: true,
    "ajax": {
      "url": "<?php echo site_url('Clients/get_other_client_list')?>",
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
      if(data[8]=='2'){
        $(row).addClass("uplb-bg-green uplb-yellow");
      }
      if(data[8]=='1'){
        $(row).addClass("uplb-bg-yellow uplb-red ");
      }
      if(data[6]=='1'){
        $(row).addClass("text-danger text-prio");
      }
      // if (dataIndex === 0) {      
      //   if(data[7]=="0"){
      //     last_client_is_called=0;
      //     play_sound();
      //   }else{
      //     last_client_is_called = 1;
      //   }
      // }
  }
  });

 // Function to start blinking for 10 seconds
  function startBlinking() {
    var new_priority_count = $("#new_priority_count").text();
    var new_client_count = $("#new_client_count").text();
    var total_other_client = $("#total_other_client").text();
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

    if(total_other_client != 0){
      $("#total_other_client").addClass("blink");
      setTimeout(stopBlinking, 10000); // Stop blinking after 10 seconds
    }else{
      $("#total_other_client").removeClass("blink");
    }
  }

  // Function to stop blinking
  function stopBlinking() {
      $("#new_priority_count").removeClass("blink");
      $("#new_client_count").removeClass("blink");
      $("#total_other_client").removeClass("blink");
      setTimeout(startBlinking, 30000); // Start blinking again after 10 seconds
  }

  // Call the startBlinking function initially
  startBlinking();

  var sound = document.createElement("audio");
  sound.preload = "auto";
  sound.muted = false;
  sound.src = "<?php echo base_url($sound_file); ?>";
  window.sound = sound;
  var soundUnlocked = false;

  function unlockNotificationSound() {
    if (soundUnlocked) return;
    soundUnlocked = true;
    try {
      sound.muted = true;
      var p = sound.play();
      if (p && typeof p.then === 'function') {
        p.then(function () {
          sound.pause();
          sound.currentTime = 0;
          sound.muted = false;
        }).catch(function () {
          sound.muted = false;
          soundUnlocked = false;
        });
      } else {
        sound.pause();
        sound.currentTime = 0;
        sound.muted = false;
      }
    } catch (err) {
      sound.muted = false;
      soundUnlocked = false;
    }
  }

  document.addEventListener('click', unlockNotificationSound, { once: true, capture: true });
  document.addEventListener('keydown', unlockNotificationSound, { once: true, capture: true });
  document.addEventListener('touchstart', unlockNotificationSound, { once: true, capture: true });

  function safePlaySound() {
    try {
      sound.muted = false;
      sound.currentTime = 0;
      var p = sound.play();
      if (p && typeof p.catch === 'function') {
        p.catch(function () {});
      }
      return p;
    } catch (err) {}
  }

  window.safePlaySound = safePlaySound;
  window.play_sound = safePlaySound;

  // Silent background polling (replaces long-lived SSE which is buffered by Apache mod_fcgid)
  var lastClientSnapshot = null;
  var lastOtherSnapshot = null;
  var pollTimer = null;
  var isPollingStopped = false;

  function buildSnapshotKey(d) {
    return [
      d.new_regular,
      d.new_priority,
      d.total_regular,
      d.total_priority,
      d.called
    ].join('|');
  }

  function handleClientsUpdate(data) {
    if (!data) return;
    var snapshot = buildSnapshotKey(data);
    if (!isFirstLoad && snapshot === lastClientSnapshot) {
      return;
    }
    var prevTotal = current_total;
    var nextTotal = parseInt(data.total, 10) || 0;
    current_total = nextTotal;
    lastClientSnapshot = snapshot;

    if (isFirstLoad === false) {
      table.ajax.reload(null, false);
    }

    var wasFirstLoad = isFirstLoad;
    $.ajax({
      type: "POST",
      url: baseurl + 'Clients/check_total',
      dataType: "JSON",
      global: false,
      suppressOurToast: true,
      data: { total: nextTotal },
      success: function(response) {
        if (wasFirstLoad === false && (response || nextTotal > prevTotal)) {
          var active = (parseInt(data.new_regular, 10) || 0) + (parseInt(data.new_priority, 10) || 0);
          if (active >= 1 && nextTotal >= prevTotal) {
            safePlaySound();
          }
        }
      },
      complete: function() {
        isFirstLoad = false;
      }
    });

    $("#new_client_count").html(data.new_regular);
    $("#new_priority_count").html(data.new_priority);
    $("#total_regular").html(data.total_regular);
    $("#total_priority").html(data.total_priority);
    startBlinking();
  }

  function handleOtherClientsUpdate(data) {
    if (!data) return;
    var snapshot = buildSnapshotKey(data);
    if (!other_isFirstLoad && snapshot === lastOtherSnapshot) {
      return;
    }
    lastOtherSnapshot = snapshot;

    $("#others_total").html(data.total);
    $("#total_other_client").html(data.total);
    if (other_isFirstLoad === false) {
      other_table.ajax.reload(null, false);
      if (data.total >= 1) {
        startBlinking();
        safePlaySound();
      }
    } else {
      other_isFirstLoad = false;
    }
  }

  function pollQueueStatus() {
    if (isPollingStopped) return;
    $.ajax({
      type: "GET",
      url: "<?php echo site_url('Clients/poll_queue_status'); ?>",
      dataType: "JSON",
      cache: false,
      timeout: 10000,
      global: false,
      suppressOurToast: true,
      success: function(res) {
        if (res && res.clients) {
          handleClientsUpdate(res.clients);
        }
        if (res && res.other_clients) {
          handleOtherClientsUpdate(res.other_clients);
        }
      },
      complete: function() {
        if (isPollingStopped) return;
        if (pollTimer) {
          clearTimeout(pollTimer);
        }
        pollTimer = setTimeout(pollQueueStatus, 2000);
      }
    });
  }

  pollQueueStatus();

  $(window).on('beforeunload', function() {
    isPollingStopped = true;
    if (pollTimer) {
      clearTimeout(pollTimer);
      pollTimer = null;
    }
  });

  function schedulePendingClientSound() {
    if($("#new_client_count").html() == "1" && last_client_is_called == 0){
      safePlaySound();
      setTimeout(schedulePendingClientSound, 60000);
    }
  }

  $("#main_tables").on("click",".call_btn",function(){
    var queue_id = this.getAttribute('queue_id');
    var ticket_number = this.getAttribute('ticket_number');
    $("#close_btn").hide();
    $("#queue_id").val(queue_id);
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/call_client',
      dataType: "JSON",
      data:{queue_id:queue_id},
      success: function(response){
        toastr.info(response.message);
        if(response.error == 0){
          table.ajax.reload( null, false );
          // table_priority.ajax.reload( null, false );
          $("#ticket_number_display").html(`${ticket_number}`);
          $("#call_modal").modal("show");
        }
        $(".modal_btns").show();
        generate_queue_details(response)
      }
    })
  })


  $("#main_tables").on("click",".details_btn",function(){
    OurLoader.show('Loading client details...');
    $("#close_btn").show();
    var queue_id = this.getAttribute('queue_id');
    var ticket_number = this.getAttribute('ticket_number');
    $("#queue_id").val(queue_id);
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/client_details',
      dataType: "JSON",
      data:{queue_id:queue_id},
      success: function(response){
        $(".modal_btns").hide();
        $("#ticket_number_display").html(``);
        $("#call_modal").modal("show");
        generate_queue_details(response)
      },
      error: function(){
        toastr.error('Failed to load client details.');
      },
      complete: function(){
        OurLoader.hide();
      }
    })
  })

  $("#call_again_btn").click(function(){
    $("#close_btn").hide();
    var queue_id = $("#queue_id").val();
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/call_again',
      dataType: "JSON",
      data:{queue_id:queue_id},
      success: function(msg){
        toastr.info('Ticket number is called again');
      }
    })
  })

  $("#call_latest_btn").click(function(){
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/call_latest',
      dataType: "JSON",
      success: function(response){
        $(".modal_btns").show();
         if(response.error == 0){
            toastr.info(`Ticket number ${response.ticket_number}  is called again`);
            $("#queue_id").val(response.queue_data.id);
            $("#ticket_number_display").html(`${response.ticket_number}`);
            generate_queue_details(response);
            $("#call_modal").modal("show");
         }else{
            toastr.info('No active ticket number.');
         }
      }
    })
  })

  $("#break_btn").click(function(){
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/break',
      dataType: "JSON",
      success: function(data){
         toastr.info(`You are on break.`);
      }
    })
  })

  $("#missed_btn").click(function(){
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/missed',
      data:{queue_id:0},
      dataType: "JSON",
      success: function(data){
         if(data){
           toastr.info('Ticket number is tagged as MISSED call');
         }else{
           toastr.info('No active ticket number.');
         }
      }
    })
  })

  $(".undo_btn").click(function(){
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/undo',
      data:{queue_id:0},
      dataType: "JSON",
      success: function(data){
         if(data){
          toastr.info('Ticket number untagged as prioriity and returned to queue.');
          $("#call_modal").modal("show");
          table.ajax.reload( null, false );
          $("#call_modal").modal("hide");
         }else{
           toastr.info('No active ticket number.');
         }
      }
    })
  })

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
          if(response.is_transferred){
            if(response.regular == 0){
              $("#new_client_count").html(0);
            }
            if(response.priority == 0){
              $("#new_priority_count").html(0);
            }
            toastr.info('Client has been transferred.');
            $("#transfer_modal").modal("hide");
            $("#call_modal").modal("hide");
            table.ajax.reload( null, false );
          }
        }
      })
    }
  })

  $("#missed_call_btn").click(function(){
    var queue_id = $("#queue_id").val();
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/missed',
      dataType: "JSON",
      data:{queue_id:queue_id},
      success: function(msg){
        setTimeout(schedulePendingClientSound, 60000);
        toastr.info('Ticket number is tagged as MISSED');
        $("#call_modal").modal("hide");
      }
    })
  })

  $("#served_btn").click(function(){
    OurLoader.show('Marking ticket as served...');
    var queue_id = $("#queue_id").val();
    var form_data = new FormData($("#queue_form")[0]);
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/served',
      dataType: "JSON",
      data:form_data,
      contentType: false, 
      processData: false, 
      success: function(msg){
        toastr.info('Ticket number is tagged as SERVED');
        table.ajax.reload( null, false );
        // table_priority.ajax.reload( null, false );
        $("#call_modal").modal("hide");
      },
      error: function(){
        toastr.error('Failed to mark ticket as served.');
      },
      complete: function(){
        OurLoader.hide();
      }
    })
  })

  $("#await_btn").click(function(){
    var queue_id = $("#queue_id").val();
    var form_data = new FormData($("#queue_form")[0]);
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/await',
      dataType: "JSON",
      data:form_data,
      contentType: false, 
      processData: false, 
      success: function(msg){
        toastr.info('Ticket number is tagged as AWAIT');
        table.ajax.reload( null, false );
        // table_priority.ajax.reload( null, false );
        $("#call_modal").modal("hide");
      }
    })
  })

   $(".next_btn").click(function(){
      $("#close_btn").hide();
      var priority = this.getAttribute("priority");
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/call_next',
      dataType: "JSON",
      data:{priority:priority},
      success: function(response){
        toastr.info(response.message);
        $(".modal_btns").show();
        if(response.error == 0){
          scheduleReload();
          // table.ajax.reload( null, false );
          // table_priority.ajax.reload( null, false );
          $("#ticket_number_display_outside").html(`${response.ticket_number}`);
          $("#ticket_number_display").html(`${response.ticket_number}`);
          $("#queue_id").val(response.queue_data.id);
          generate_queue_details(response);
          $("#call_modal").modal("show");
        }
      }
    })
   })

   $(function() {
      $.ajax({
         type: "POST",
         url: baseurl+'Clients/get_last_call',
         dataType: "JSON",
         success: function(data){
           // if(data){
           //   // table_priority.ajax.reload( null, false );
           //   $("#ticket_number_display_outside").html(`${data.ticket_number}`);
           // }else{
           //    toastr.info('No called client yet.');
           // }
         }
      })
   });

   $("#call_modal").on("click",".copy_input",function(e){
    e.preventDefault();
    var val = $(this).closest(".form-group").find(".form-control").val();
     if (window.isSecureContext && navigator.clipboard) {
        navigator.clipboard.writeText(val);
      } else {
        unsecuredCopyToClipboard(val);
      }
      toastr.success("Data ha been copied to clipboard");
   })

  $("#call_modal").on("click",".sais_amis_btn",function(e){
    e.preventDefault();
    var service_type = this.getAttribute("service_type");
    $('#dps_service_id').val('').change();
    $("#amis_sais").val(service_type);
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/get_dps_services',
      dataType: "JSON",
      data:{service_type: service_type },
      success: function(data){
        var options = '';
        $.each(data, function(key,val){
          if ($.inArray(val.id, selectedVal) === -1) {
            options +=`<option value="${val.id}">${val.service}</option>`;
          }
        })
        $("#dps_service_id").html(options);
      }
    })

    $("#modal_title_sais_amis").html("SAIS Services");
    $("#sais_amis_modal").modal("show");
  })

  $("#add_services_btn").click(function(){
    var service_type = $("#amis_sais").val();
    var dps_service_id = $("#dps_service_id").val();
    var queue_id = $("#queue_id").val();
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/add_dps_services',
      dataType: "JSON",
      data:{dps_service_id: dps_service_id, service_type:service_type, queue_id:queue_id },
      success: function(data){
        generate_dps_tbody(data);
        toastr.info(`List of services has been updated.`);
        $("#sais_amis_modal").modal("hide");
      }
    })

  })

  $("#call_modal").on("click",".remove_ss",function(e){
    e.preventDefault();
    var service = this.getAttribute("service");
    var qdd_id = this.getAttribute("qdd_id");
    var queue_id = $("#queue_id").val();
    var $this = $(this); // Store reference to 'this'
     if(confirm(`Remove ${service} from the list? This action is irrevocable.`)){
      $.ajax({
      type: "POST",
      url: baseurl+'Clients/dps_delete_service',
      dataType: "JSON",
      data:{id:qdd_id,queue_id:queue_id },
      success: function(data){
        generate_dps_tbody(data);
        toastr.info(`${service} has been removed from the list.`);
      },
      complete: function (response) {
      }
      });
    }
  })


  $("#call_modal").on("click",".quantity_btn",function(e){
    e.preventDefault();
    var todo = this.getAttribute("todo");
    // Find the corresponding quantity input field
    var quantityInput = $(this).closest('.form-group').find('.quantity');
    
    // Get the current value of the quantity input
    var currentValue = parseInt(quantityInput.val());
    // Check if currentValue is NaN (Not a Number)
    if (isNaN(currentValue)) {
      // If it's not a number, default it to 0
      currentValue = 0;
    }

    if(todo == 'plus'){
      // Increase the value by 1
      currentValue++;
    }else{
      currentValue--;
    }
    if(currentValue <0){
      toastr.info("Minimum value is 0.");
      currentValue = 0;
    }
    // Update the value of the quantity input
    quantityInput.val(currentValue);
  })

  $("#queue_details").on("click","#swap",function(e){
    e.preventDefault();
    var ofname = this.getAttribute('ofname');
    var olname = this.getAttribute('olname');
    var omname = this.getAttribute('omname');
    var afname = this.getAttribute('afname');
    var alname = this.getAttribute('alname');
    var amname = this.getAttribute('amname');
    $("#ofname").val(afname);
    $("#olname").val(alname);
    $("#omname").val(amname);
    $("#afname").val(ofname);
    $("#alname").val(olname);
    $("#amname").val(omname);
    toastr.success("Documents owner's details and Authorized Person's details has been swapped.");
  })

  $("#queue_details").on("click","#unswap",function(e){
    e.preventDefault();
    var ofname = this.getAttribute('ofname');
    var olname = this.getAttribute('olname');
    var omname = this.getAttribute('omname');
    var afname = this.getAttribute('afname');
    var alname = this.getAttribute('alname');
    var amname = this.getAttribute('amname');
    $("#ofname").val(ofname);
    $("#olname").val(olname);
    $("#omname").val(omname);
    $("#afname").val(afname);
    $("#alname").val(alname);
    $("#amname").val(amname);
    toastr.success("Documents owner's details and Authorized Person's details has been returned.");
  })

  $("#queue_details").on("click",".copy_fullname",function(e){
    e.preventDefault();
    var fullname = this.getAttribute('fullname');
   if (window.isSecureContext && navigator.clipboard) {
      navigator.clipboard.writeText(fullname);
    } else {
      unsecuredCopyToClipboard(fullname);
    }
    toastr.success("Fullname has been copied.");
  })

  $("#call_modal").on("click","#update_trans_code",function(){
    var trans_code = $("#trans_code").val();
    var queue_id = $("#queue_id").val();
    $.ajax({
    type: "POST",
    url: baseurl+'Clients/update_trans_code',
    dataType: "JSON",
    data:{trans_code:trans_code,queue_id:queue_id },
    success: function(data){
      if(data){
        $("#call_modal").modal("hide");
        table.ajax.reload();
        toastr.info(`Transaction Code has been updated.`);
      }
    },
    complete: function (response) {
    }
    });
  })

})//end document.ready

function generate_dps_tbody(data){
  var html = '';
  selectedVal = [];
  $.each(data, function(index, item) {
  selectedVal.push(item.ds_id);
  var action = `<center><button class="btn btn-warning btn-sm remove_ss" title="Remove" qdd_id="${item.id}" service="${item.service}"><i class="fa fa-times"></i></button></center>`;
    html +=`<tr>
            <td width="75%">${item.service}</td>
            <td width="15%">${item.service_type}</td>
            <td width="10%">${action}</td>
          </tr>
          `;
  });
  $("#sais_amis_tbody").html(html);
}

function generate_queue_details(data){
  var afullname = (data.queue_data.alname !="")?`${data.queue_data.alname}, ${data.queue_data.afname} ${data.queue_data.amname}`:"";
  var html = `<div class="form-group row">
                <label class="col-sm-4 col-form-label">Service Type: </label>
                <div class="col-sm-8"><input type="text" readonly class="form-control" value="${data.queue_data.service}"></div>
              </div>
              <input type="hidden" name="service_id" value="${data.queue_data.service_id}">
              `;

  var ap_options = '';
  $.each(data.ap_data,function(key,val){
    var selected = val.id==data.queue_data.ap_id?"selected":"";
    ap_options +=`<option value="${val.id}" ${selected}>${val.academic_program}</option>`;
  })

  switch(data.queue_data.service_id){
    case "1":
      var ap = data.queue_data.academic_program!=null?data.queue_data.college_code+" - "+data.queue_data.academic_program:"";
      if(data.selections){  
        html +=`<div class="form-group row">
                <b class="col-sm-4 col-form-label">
                  <span class="red">*</span>
                  Select Services: 
                </b>
                <div class="col-sm-4">
                  <button class="btn btn-block uplb-btn-red sais_amis_btn" service_type="SAIS">SAIS</button>
                </div>
                <div class="col-sm-4">
                  <button class="btn btn-block uplb-btn-red sais_amis_btn" service_type="AMIS">AMIS</button>
                </div>
                <div class="col-sm-12">
                </div>
              </div>
              `;      
        html += `
          <div class="form-group row">
            <table class="table table-bordered table-striped">
              <tr>
                <td width="75%">Selected Service</td>
                <td width="15%">Type</td>
                <td width="10%">Action</td>
              </tr>
              <tbody id="sais_amis_tbody">
                `;
          selectedVal = [];
          $.each(data.selections, function(index, item) {
          selectedVal.push(item.ds_id)
          var action = `<center><button class="btn btn-warning btn-sm remove_ss" title="Remove" qdd_id="${item.id}" service="${item.service}"><i class="fa fa-times"></i></button></center>`;
            html +=`<tr>
                    <td width="75%">${item.service}</td>
                    <td width="15%">${item.service_type}</td>
                    <td width="10%">${action}</td>
                  </tr>
                  `;
          });
          html +=`</tbody>
                </table>
                </div>
                `
      }
      html += `
        <div class="form-group row">
          <label for="student_no" class="col-sm-4 col-form-label">Student Number: </label>
          <div class="col-sm-8">
            <div class="input-group mb-3">
              <input type="text" class="form-control" name="student_no" id="student_no" value="${data.queue_data.student_no}">
              <div class="input-group-append">
                <button class="btn btn-success copy_input">
                  <i class="fas fa-copy"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
              `;
      html += `
        <div class="form-group row">
          <label for="sais_id" class="col-sm-4 col-form-label">SAIS ID: </label>
          <div class="col-sm-8">
            <div class="input-group mb-3">
              <input type="text" name="sais_id" id="sais_id" class="form-control" value="${data.queue_data.sais_id}">
              <div class="input-group-append">
                <button class="btn btn-success copy_input">
                  <i class="fas fa-copy"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
              `;
      html += `
        <div class="form-group row">
          <label for="ap_id" class="col-sm-4 col-form-label">Academic Program:</label>
          <div class="col-sm-8">
            <select class="form-control select2" name="ap_id" id="ap_id" style="width:100%">
            ${ap_options}
            </select>
          </div>
        </div>
              `;

      html += `
        <div class="form-group row">
          <label for="upmail" class="col-sm-4 col-form-label">UP MAIL: </label>
          <div class="col-sm-8">
            <div class="input-group mb-3">
              <input type="text" name="upmail" id="upmail" class="form-control" value="${data.queue_data.upmail}">
              <div class="input-group-append">
                <button class="btn btn-success copy_input">
                  <i class="fas fa-copy"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
              `;
      html += `
        <div class="form-group row">
          <h3>Student's full name</h3>  
          <button class="btn btn-success copy_fullname" 
          title="Copy Student's Fullname(Last, First Middle)"
          fullname="${data.queue_data.olname}, ${data.queue_data.ofname} ${data.queue_data.omname}"
          >
            <i class="fa fa-copy"></i>
          </button>
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="olname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="olname" id="olname" value="${data.queue_data.olname}">
                <div class="input-group-append">
                  <button class="btn btn-success copy_input">
                    <i class="fas fa-copy"></i>
                  </button>
                </div>
              </div>
            </div>
            <div class="col-4">
              <label for="ofname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="ofname" id="ofname" value="${data.queue_data.ofname}">
                <div class="input-group-append">
                  <button class="btn btn-success copy_input">
                    <i class="fas fa-copy"></i>
                  </button>
                </div>
              </div>
            </div>
            <div class="col-4">
              <label for="omname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="omname" id="omname" value="${data.queue_data.omname}">
                <div class="input-group-append">
                  <button class="btn btn-success copy_input">
                    <i class="fas fa-copy"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        `;
    break;
    case "2":
      var options = "";
      $.each(data.classification, function(key,val){
        var selected = val.id == data.queue_data.classification_id?"selected":"";
        options +=`<option value="${val.id}" ${selected}>${val.classification}</option>`;
      })      
      var credential_options = `<option value="" selected disabled>Select Credential Type</option>`;;
      $.each(data.credential_type, function(key,val){
        var selected = val.id == data.queue_data.credential_type?"selected":"";
        credential_options +=`<option value="${val.id}" ${selected}>${val.credential_type}</option>`;
      })
      var ap = data.queue_data.academic_program!=null?data.queue_data.college_code+" - "+data.queue_data.academic_program:"";
      html += `
        <div class="form-group row">
          <label for="student_no" class="col-sm-4 col-form-label">Student Number: </label>
          <div class="col-sm-8">
            <div class="input-group mb-3">
              <input type="text" class="form-control" name="student_no" id="student_no" value="${data.queue_data.student_no}">
              <div class="input-group-append">
                <button class="btn btn-success copy_input">
                  <i class="fas fa-copy"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
              `;
      html += `
        <div class="form-group row">
          <label for="ap_id" class="col-sm-4 col-form-label">Academic Program:</label>
          <div class="col-sm-8">
            <select class="form-control select2" name="ap_id" id="ap_id" style="width:100%">
            ${ap_options}
            </select>
          </div>
        </div>
              `;
      html += `
        <div class="form-group row">
          <label for="ap_id" class="col-sm-4 col-form-label">Classification upon admission:</label>
          <div class="col-sm-8">
            <select class="form-control" name="classification" id="classification">
            ${options}
            </select>
          </div>
        </div>
              `;
      if(data.queue_data.with_sub_selection == 1){
        html +=`<div class="form-group row">
                  <label for="credential_type" class="col-sm-4 col-form-label">Credential Type:</label>
                  <div class="col-sm-8">
                    <select class="form-control" name="credential_type" id="credential_type">
                    ${credential_options}
                    </select>
                  </div>
                </div>
                `;
      }
      html += `
        <div class="form-group row">
          <h5>
            Document Owner's fullname
            <div class="btn-group">
              <button class="btn btn-success btn-sm copy_fullname" 
              title="Copy Owner's Fullname(Last, First Middle)"
              fullname="${data.queue_data.olname}, ${data.queue_data.ofname} ${data.queue_data.omname}"
              >
                <i class="fa fa-copy"></i>
              </button>
              <button class="btn btn-info btn-sm copy_fullname" 
              title="Copy Authorized Persons's Fullname(Last, First Middle)"
              fullname="${data.queue_data.alname}, ${data.queue_data.afname} ${data.queue_data.amname}"
              >
                <i class="fa fa-copy"></i>
              </button>
              <button class="btn btn-warning btn-sm" title="Swap owner and authorized person's details" id="swap"
                ofname="${data.queue_data.ofname}"
                olname="${data.queue_data.olname}"
                omname="${data.queue_data.omname}"
                afname="${data.queue_data.afname}"
                alname="${data.queue_data.alname}"
                amname="${data.queue_data.amname}"
              >
                <i class="fa fa-refresh"></i>
              </button>
              <button class="btn btn-danger btn-sm" title="Undo Swap" id="unswap"
                ofname="${data.queue_data.ofname}"
                olname="${data.queue_data.olname}"
                omname="${data.queue_data.omname}"
                afname="${data.queue_data.afname}"
                alname="${data.queue_data.alname}"
                amname="${data.queue_data.amname}"
              >
                <i class="fa fa-undo"></i>
              </button>
            </div>
          </h5>                
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="olname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="olname" id="olname" value="${data.queue_data.olname}">
              </div>
            </div>
            <div class="col-4">
              <label for="ofname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="ofname" id="ofname" value="${data.queue_data.ofname}">
              </div>
            </div>
            <div class="col-4">
              <label for="omname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="omname" id="omname" value="${data.queue_data.omname}">
              </div>
            </div>
          </div>
        </div>
        `;
      html += `
        <div class="form-group row">
          <h3>Authorized Person's full name
          </h3>                
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="alname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="alname" id="alname" value="${data.queue_data.alname}">
              </div>
            </div>
            <div class="col-4">
              <label for="afname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="afname" id="afname" value="${data.queue_data.afname}">
              </div>
            </div>
            <div class="col-4">
              <label for="amname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="amname" id="amname" value="${data.queue_data.amname}">
              </div>
            </div>
          </div>
        </div>
        `;    
    break;
    case "3":
      var nr = data.queue_data.request_type=="1"?"selected":"";
      var fp = data.queue_data.request_type=="0"?"selected":"";
      html += `
        <div class="form-group row">
          <label class="col-sm-4 col-form-label">Request Type: </label>
          <div class="col-sm-8">
            <select class="form-control" name="request_type" id="request_type" style="width:100%">
              <option value="1" ${nr}>New Request</option>
              <option value="0" ${fp}>For Pickup</option>
            </select>
          </div>
        </div>
              `;
        if(data.api_data){
          if(data.api_data.details){
            var ofname = data.api_data.details.fname;
            var olname = data.api_data.details.lname;
            var omname = data.api_data.details.mname;
            var req_stat = data.api_data.details.status;
            var trans_code = data.api_data.details.trans_code;
          }else{
            var ofname = "";
            var olname = "";
            var omname = "";
            var req_stat = false;
            var trans_code = data.queue_data.trans_code;
          }
          switch(req_stat){
            case "0":
              var cur_stat = "New Request";
            break;
            case "2":
              var cur_stat = "Assessment Sent";
            break;
            case "3":
              var cur_stat = "Payment Received";
            break;
            case "4":
              var cur_stat = "On-process";
            break;
            case "5":
              var cur_stat = "For Release";
            break;
            case "6":
              var cur_stat = "Released";
            break;
            default:
              var cur_stat = "Transaction Code Not Found!";
            break;
          }
          html+=`
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Transaction Code: </label>
                  <div class="col-sm-8">
                    <div class="input-group input-group-sm">
                      <input name="trans_code" id="trans_code" type="text" class="form-control" value="${trans_code}"> 
                    <span class="input-group-append">
                      <button type="button" class="btn btn-info btn-flat" id="update_trans_code"><i class="fa fa-save" title="update transaction code"></i></button>
                    </span>
                    </div>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-4 col-form-label">Request Status: </label>
                  <div class="col-sm-8">
                   <input type="text" class="form-control" value="${cur_stat}" readonly> 
                  </div>
                </div>
                <table class="table table-bordered table-striped">
                  <thead>
                    <th>Request</th>
                    <th>Quantity</th>
                    <th>Pages</th>
                  </thead>`
          $.each(data.api_data.for_release, function(key,val){
            html +=`<tr>
                      <td>${val.request}</td>
                      <td>${val.quantity}</td>
                      <td>${val.pages}</td>
              `;
          })
          html+=`</table>`
        }else{
          var ofname = data.queue_data.ofname;
          var olname = data.queue_data.olname;
          var omname = data.queue_data.omname;
        }
        if(data.selections){
          $.each(data.selections, function(key,val){
            html +=`
              <div class="form-group row" style="margin-bottom:1px !important">
                <label for="quantity${key}" class="col-sm-8 col-form-label" style="width:100% !important">
                  ${val.certification}
                </label>
                <div class="col-sm-2" style='max-width:13% !important'>
                  <input type="hidden" name="sub_selection[]" value="${val.id}">
                  <input type="hidden" name="qdc_id[]" value="${val.qdc_id}">
                  <input type="text" class="form-control quantity" name="quantity[]" id="quantity${key}" placeholder="Q" required value="${val.quantity}" pattern="[0-9]">
                </div>
                <div class="col-sm-2 no">
                <div class="btn btn-group">
                  <button class="btn btn-sm btn-warning quantity_btn" todo="minus"><i class="fa fa-minus"></i></button>
                  <button class="btn btn-sm btn-info quantity_btn" todo="plus"><i class="fa fa-plus"></i></button>
                </div>
                </div>
              </div>
              `;
          })
        }

      html += `
        <div class="form-group row">
          <h3>
            Document Owner's fullname
            <div class="btn-group">
              <button class="btn btn-success btn-sm copy_fullname" 
              title="Copy Owner's Fullname(Last, First Middle)"
              fullname="${olname}, ${ofname} ${omname}"
              >
                <i class="fa fa-copy"></i>
              </button>
              <button class="btn btn-info btn-sm copy_fullname" 
              title="Copy Authorized Persons's Fullname(Last, First Middle)"
              fullname="${data.queue_data.alname}, ${data.queue_data.afname} ${data.queue_data.amname}"
              >
                <i class="fa fa-copy"></i>
              </button>
              <button class="btn btn-warning btn-sm" title="Swap owner and authorized person's details" id="swap"
                ofname="${ofname}"
                olname="${olname}"
                omname="${omname}"
                afname="${data.queue_data.afname}"
                alname="${data.queue_data.alname}"
                amname="${data.queue_data.amname}"
              >
                <i class="fa fa-refresh"></i>
              </button>
              <button class="btn btn-danger btn-sm" title="Undo Swap" id="unswap"
                ofname="${ofname}"
                olname="${olname}"
                omname="${omname}"
                afname="${data.queue_data.afname}"
                alname="${data.queue_data.alname}"
                amname="${data.queue_data.amname}"
              >
                <i class="fa fa-undo"></i>
              </button>
            </div>
          </h3>                
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="olname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="olname" id="olname" value="${olname}">
              </div>
            </div>
            <div class="col-4">
              <label for="ofname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="ofname" id="ofname" value="${ofname}">
              </div>
            </div>
            <div class="col-4">
              <label for="omname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="omname" id="omname" value="${omname}">
              </div>
            </div>
          </div>
        </div>
        `;
      html += `
        <div class="form-group row">
          <h5>Authorized Person's full name
          </h5>                
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="alname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="alname" id="alname" value="${data.queue_data.alname}">
              </div>
            </div>
            <div class="col-4">
              <label for="afname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="afname" id="afname" value="${data.queue_data.afname}">
              </div>
            </div>
            <div class="col-4">
              <label for="amname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="amname" id="amname" value="${data.queue_data.amname}">
              </div>
            </div>
          </div>
        </div>
        `;    
    break;
    case "4":
      var nr = data.queue_data.request_type=="1"?"selected":"";
      var fp = data.queue_data.request_type=="0"?"selected":"";
      if(data.queue_data.sub_service_id =="20"){
        var ns = data.queue_data.id_type=="0"?"selected":"";
        var rep = data.queue_data.id_type=="1"?"selected":"";
        var id_type_null = data.queue_data.id_type==null?"selected":"";
        html += `
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">ID Type: </label>
            <div class="col-sm-8">
              <select class="form-control" name="id_type" id="id_type" style="width:100%">
                <option value="" ${id_type_null} disabled>Select ID Type</option>
                <option value="0" ${ns}>New Student</option>
                <option value="1" ${rep}>Replacement</option>
              </select>
            </div>
          </div>
                `;
      }
      if(data.queue_data.sub_service_id =="21"){
        var q = data.queue_data.f5_quantity==null?1:data.queue_data.f5_quantity;
        html += `
          <div class="form-group row">
            <label class="col-sm-4 col-form-label">Quantity: </label>
            <div class="col-sm-8">
              <input type="text" class="form-control f5_quantity" name="f5_quantity" id="f5_quantity" placeholder="Quantity" required value="${q}" pattern="[0-9]">
            </div>
          </div>
                `;
      }     
       html += `
        <div class="form-group row">
          <label class="col-sm-4 col-form-label">Request Type: </label>
          <div class="col-sm-8">
            <select class="form-control" name="request_type" id="request_type" style="width:100%">
              <option value="1" ${nr}>New Request</option>
              <option value="0" ${fp}>For Pickup</option>
            </select>
          </div>
        </div>
              `;
      html += `
        <div class="form-group row">
          <label for="student_no" class="col-sm-4 col-form-label">Student Number: </label>
          <div class="col-sm-8">
            <div class="input-group mb-3">
              <input type="text" class="form-control" name="student_no" id="student_no" value="${data.queue_data.student_no}">
              <div class="input-group-append">
                <button class="btn btn-success copy_input">
                  <i class="fas fa-copy"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
              `;
        if(data.selections){
          $.each(data.selections, function(key,val){
            html +=`
              <div class="form-group row" style="margin-bottom:1px !important">
                <label for="quantity${key}" class="col-sm-8 col-form-label" style="width:100% !important">
                  ${val.certification}
                </label>
                <div class="col-sm-2" style='max-width:13% !important'>
                  <input type="hidden" name="sub_selection[]" value="${val.id}">
                  <input type="hidden" name="qdc_id[]" value="${val.qdc_id}">
                  <input type="text" class="form-control quantity" name="quantity[]" id="quantity${key}" placeholder="Q" required value="${val.quantity}" pattern="[0-9]">
                </div>
                <div class="col-sm-2 no">
                <div class="btn btn-group">
                  <button class="btn btn-sm btn-warning quantity_btn" todo="minus"><i class="fa fa-minus"></i></button>
                  <button class="btn btn-sm btn-info quantity_btn" todo="plus"><i class="fa fa-plus"></i></button>
                </div>
                </div>
              </div>
              `;
          })
        }

      html += `
        <div class="form-group row">
          <h5>
            Document Owner's full name
            <div class="btn-group">
              <button class="btn btn-success btn-sm copy_fullname" 
              title="Copy Owner's Fullname(Last, First Middle)"
              fullname="${data.queue_data.olname}, ${data.queue_data.ofname} ${data.queue_data.omname}"
              >
                <i class="fa fa-copy"></i>
              </button>
              <button class="btn btn-info btn-sm copy_fullname" 
              title="Copy Authorized Persons's Fullname(Last, First Middle)"
              fullname="${data.queue_data.alname}, ${data.queue_data.afname} ${data.queue_data.amname}"
              >
                <i class="fa fa-copy"></i>
              </button>
              <button class="btn btn-warning btn-sm" title="Swap owner and authorized person's details" id="swap"
                ofname="${data.queue_data.ofname}"
                olname="${data.queue_data.olname}"
                omname="${data.queue_data.omname}"
                afname="${data.queue_data.afname}"
                alname="${data.queue_data.alname}"
                amname="${data.queue_data.amname}"
              >
                <i class="fa fa-refresh"></i>
              </button>
              <button class="btn btn-danger btn-sm" title="Undo Swap" id="unswap"
                ofname="${data.queue_data.ofname}"
                olname="${data.queue_data.olname}"
                omname="${data.queue_data.omname}"
                afname="${data.queue_data.afname}"
                alname="${data.queue_data.alname}"
                amname="${data.queue_data.amname}"
              >
                <i class="fa fa-undo"></i>
              </button>
            </div>
          </h5>                
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="olname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="olname" id="olname" value="${data.queue_data.olname}">
              </div>
            </div>
            <div class="col-4">
              <label for="ofname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="ofname" id="ofname" value="${data.queue_data.ofname}">
              </div>
            </div>
            <div class="col-4">
              <label for="omname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="omname" id="omname" value="${data.queue_data.omname}">
              </div>
            </div>
          </div>
        </div>
        `;
      html += `
        <div class="form-group row">
          <h5>Authorized Person's full name
          </h5>                
        </div>
        <div class="form-group row">
          <div class="row col-sm-12">
            <div class="col-4">
              <label for="alname">Last Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="alname" id="alname" value="${data.queue_data.alname}">
              </div>
            </div>
            <div class="col-4">
              <label for="afname">First Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="afname" id="afname" value="${data.queue_data.afname}">
              </div>
            </div>
            <div class="col-4">
              <label for="amname">Middle Name:</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" name="amname" id="amname" value="${data.queue_data.amname}">
              </div>
            </div>
          </div>
        </div>
        `;    

    break;
    default:
    break;
  }
  $("#queue_details").html(html);
  $(".select2_sub_selection").select2({maximumSelectionLength: data.queue_data.max_selection});
  $(".select2").select2();
}
</script>
