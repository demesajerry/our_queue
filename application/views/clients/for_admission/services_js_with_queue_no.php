<script>
localStorage.setItem('AdminLTE:IFrame:Options',JSON.stringify({autoIframeMode:false,autoItemActive:false}))
var selectedValues = []; // Get selected values
var selectedVal = [];
var iframe = document.createElement("iframe");
iframe.style.display = "none";//change to block for troubleshooting purpose
// Append the iframe to the document
document.body.appendChild(iframe);

function print_receipt(data){
  // Create a form element
  var form = document.createElement("form");
  form.action = baseurl+'Clients/print_ticket';
  form.method = "post";

  // Convert the data object into a JSON string
  var jsonData = data;

  // Create a hidden input field to hold the JSON data
  var input = document.createElement("input");
  input.type = "hidden";
  input.name = "jsonData";
  input.value = jsonData;

  // Append the input field to the form
  form.appendChild(input);

  // Append the form to the iframe
  iframe.contentDocument.body.appendChild(form);
  form.submit();
  var data = JSON.parse(data);
  console.log(data.priority);
  var ticket_number_display = data.priority==0?data.ticket_number:`P${data.ticket_number}`;
  $("#ticket_number_display").html(ticket_number_display);
  // $("#instruction_modal").modal("show");
  setTimeout(function(){   
    // $("#instruction_modal").modal("hide");
  },15000);
}

$(document).ready(function() { 
  function show_admission_of_credential(){
    selectedVal = [];//set selected text array to empty for sais amis selections
    $("#filter").val("").change();
    let service_id = 2;
    let sub_service_id = 3;
    let sub_services = "Submission of Credentials";
    let default_number = "2000";
    let with_sub_selection = 1;
    let max_selection = 0;
    let remarks = '';
    $(".client_type").val("").change();
    if(with_sub_selection == 0){
      $('#prevBtn').hide();
      $('#confirm').show();
      $('#nextBtn').hide();
      $("#pills-tab").hide();
      currentStep = 2;
      $('.nav-pills li:nth-child(' + currentStep + ') a').tab('show');
      $(".sub_selection_grp").hide();
      $("#sub_selection").prop("required",false);
    }else{
      $("#ss_tbody").html("");
      $("#pills-tab").show();
      $('#prevBtn').hide();
      $('#confirm').hide();
      $('#nextBtn').show();
      currentStep = 1;      
      resetModal();
      $('.select2_sub_selection').val('').change();
      $(".sub_selection_grp").show();
      $(".sub_selection").html(sub_services);

      $.ajax({
        type: "POST",
        url: baseurl+'Clients/get_selection_list',
        dataType: "JSON",
        data:{id: sub_service_id },
        success: function(data){
          var list_html = '';
          list_html +=`asd`;
          $.each(data, function(key,val){
            list_html +=`
                        <div class="form-group row" style="margin-bottom:1px !important">
                          <label for="quantity${key}" class="col-sm-8 col-form-label" style="width:100% !important">
                            ${val.certification}
                          </label>
                          <div class="col-sm-2" style='max-width:13% !important'>
                            <input type="hidden" name="sub_selection[]" value="${val.id}">
                            <input type="text" class="form-control quantity" name="quantity[]" id="quantity${key}" placeholder="Q" required value="0" pattern="[0-9]">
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
          $("#list").html(list_html);
        }
      })

    }
        $("#adm_form")[0].reset();
        $('.priority').prop('checked', false);
        $(".service_id").val(service_id);
        $(".sub_service_id").val(sub_service_id);
        $(".default_number").val(default_number);
        $(".remarks").html(`<span class="uplb-red"><strong> ${remarks}</strong></span>`);
        $(".modal_title").html(`<span class="uplb-yellow"><strong> ${sub_services}</strong></span>`);
        $(".is_owner").val(1).change();
        $("#classification").val("").change();
        $("#ap_id").val("").change();
        $("#classification").prop("required",true);
        $(".hide_in_adm_inq").show();


        $("#adm_ofname").prop("required",false);
        $("#adm_olname").prop("required",false);
        $("#classification").val("1").change();
        $("#credential_type").val("2").change();
        $("#adm_client_type").val("4").change();

        $("#adm_is_owner").val("1").change();
        $("#adm_is_owner_div").hide();
        $(".authorized_div").hide();
        $(".authorized_fields").prop('required',false);

        $('#adm_modal').modal('show');
        $('#adm_modal').on('shown.bs.modal', function () {
          // $('#adm_student_no').trigger('focus');
          $('#adm_queue_no').trigger('focus');
        });

    }
  show_admission_of_credential(); 
  // $('#adm_modal').on('shown.bs.modal', function () {
  //   const $input = $('#adm_student_no');

  //   // Initial focus
  //   $input.trigger('focus');

  //   // Keep refocusing if focus is lost and modal is still visible
  //   $input.on('blur', function () {
  //       setTimeout(function () {
  //           if ($('#adm_modal').hasClass('show') && !$input.is(':focus')) {
  //               $input.trigger('focus');
  //           }
  //       }, 100); // Slight delay to allow natural focus shift if needed
  //   });
  // });
  var currentStep = 1;
  $("#scan_message").hide();
   // Function to compute required screen size and set zoom level
  // function fitWebpageWithinViewport() {
  //   var contentWidth = $(document).width();
  //   var contentHeight = $(document).height();
  //   var viewportWidth = $(window).width();
  //   var viewportHeight = $(window).height();
    
  //   // Calculate required zoom levels for width and height
  //   var zoomWidth = viewportWidth / contentWidth;
  //   var zoomHeight = viewportHeight / contentHeight;
    
  //   // Use the smaller of the two zoom levels to fit entire content within viewport
  //   var zoomLevel = Math.min(zoomWidth, zoomHeight);
    
  //   // Set the zoom level
  //   $('body').css('zoom', zoomLevel);
  // }
  
  // // Call the function to fit the webpage within viewport
  // fitWebpageWithinViewport();
  // var idleTime = 0;
  // var idleInterval = setInterval(timerIncrement, 10000); // Check every minute

  // // Increment idle time
  // function timerIncrement() {
  //   idleTime++;
  //   if (idleTime >= 3 && $("#filter").val() != "") {
  //     $("#filter").val("").change();
  //   }
  // }
  // Reset idle time on user activity
  $(this).mousemove(function (e) {
    idleTime = 0;
  });
  $(this).keypress(function (e) {
    idleTime = 0;
  });

  $('.btn-container').hover(function() {
    $(this).find('.info-box-text').toggleClass('full');
  });

  function filter() {
    var searchText = $("#filter").val().toLowerCase();
    $('.main-btn').each(function() {
      var btnText = $(this).text().toLowerCase();
      var container = $(this).closest('.btn-container');
      if (btnText.includes(searchText) || (searchText.includes("tor") && btnText.includes("otr"))) {
        container.show();
      } else {
        container.hide();
      }
    });
  }

  $('#filter').on('keyup change', function(){
    filter();
  });

  $('#filter_btn').on('click', function(){
    filter();
  });

  $(".is_owner").change(function(){
    if($(this).val() == 1){
      $(".authorized_div").hide();
      $(".authorized_fields").prop('required',false);
    }else{
      $(".authorized_div").show();
      $(".authorized_fields").prop("required",true);
    }
  })

  $(".get_service").click(function(){
    selectedValues = []; //set selected values array to empty for sais amis selections
    selectedVal = [];//set selected text array to empty for sais amis selections
    $("#filter").val("").change();
    let service_id = this.getAttribute('service_id');
    let sub_service_id = this.getAttribute('sub_service_id');
    let sub_services = this.getAttribute('sub_services');
    let default_number = this.getAttribute('default_number');
    let with_sub_selection = this.getAttribute('with_sub_selection');
    let max_selection = this.getAttribute('max_selection');
    let remarks = this.getAttribute('remarks')!=''?`REMARKS: ${this.getAttribute('remarks')}`:'';
    console.log(service_id);
    console.log(sub_service_id);
    console.log(sub_services);
    console.log(default_number);
    console.log(with_sub_selection);
    console.log(max_selection);
    $(".client_type").val("").change();
    if(with_sub_selection == 0){
      $('#prevBtn').hide();
      $('#confirm').show();
      $('#nextBtn').hide();
      $("#pills-tab").hide();
      currentStep = 2;
      $('.nav-pills li:nth-child(' + currentStep + ') a').tab('show');
      $(".sub_selection_grp").hide();
      $("#sub_selection").prop("required",false);
    }else{
      $("#ss_tbody").html("");
      $("#pills-tab").show();
      $('#prevBtn').hide();
      $('#confirm').hide();
      $('#nextBtn').show();
      currentStep = 1;      
      resetModal();
      $('.select2_sub_selection').val('').change();
      $(".sub_selection_grp").show();
      $(".sub_selection").html(sub_services);

      $.ajax({
        type: "POST",
        url: baseurl+'Clients/get_selection_list',
        dataType: "JSON",
        data:{id: sub_service_id },
        success: function(data){
          var list_html = '';
          list_html +=`asd`;
          $.each(data, function(key,val){
            list_html +=`
                        <div class="form-group row" style="margin-bottom:1px !important">
                          <label for="quantity${key}" class="col-sm-8 col-form-label" style="width:100% !important">
                            ${val.certification}
                          </label>
                          <div class="col-sm-2" style='max-width:13% !important'>
                            <input type="hidden" name="sub_selection[]" value="${val.id}">
                            <input type="text" class="form-control quantity" name="quantity[]" id="quantity${key}" placeholder="Q" required value="0" pattern="[0-9]">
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
          $("#list").html(list_html);
        }
      })

    }
    switch(service_id){
      case "1":
        $("#sais_form")[0].reset();
        $('.priority').prop('checked', false);
        $(".service_id").val(service_id);
        $(".sub_service_id").val(sub_service_id);
        $(".default_number").val(default_number);
        $(".dps_non_req").prop("required",false);
        $(".span").html("").removeClass("red");
        if(sub_service_id == 6){
          $(".sais_error").prop("required",true);
          $(".sais_error_label").html("*").addClass("red");
          $("#ss_tbody").html("");
        }
        $(".remarks").html(`<span class="uplb-red"><strong> ${remarks}</strong></span>`);
        $(".modal_title").html(`<span class="uplb-yellow"><strong> ${sub_services}</strong></span>`);
        $('#dps_modal').modal('show');
      break;
      case "2":
        $("#adm_form")[0].reset();
        $('.priority').prop('checked', false);
        $(".service_id").val(service_id);
        $(".sub_service_id").val(sub_service_id);
        $(".default_number").val(default_number);
        $(".remarks").html(`<span class="uplb-red"><strong> ${remarks}</strong></span>`);
        $(".modal_title").html(`<span class="uplb-yellow"><strong> ${sub_services}</strong></span>`);
        $(".is_owner").val(1).change();
        $("#classification").val("").change();
        $("#ap_id").val("").change();
        if(sub_service_id == 5){
          $("#classification").prop("required",false);
          $(".hide_in_adm_inq").hide();
        }else{
          $("#classification").prop("required",true);
          $(".hide_in_adm_inq").show();
        }

        if(with_sub_selection == 1){
          $("#credential_div").show();
          $("#credential_type").val("").change();
          $("#credential_type").prop("required",true);
        }else{
          $("#credential_div").hide();
          $("#credential_type").prop("required",false);
        }

        //to remove after admission from here
        if(sub_service_id == 3 || sub_service_id == 34 || sub_service_id == 35){
          $("#adm_ofname").prop("required",false);
          $("#adm_olname").prop("required",false);
          $("#classification").val("1").change();
          $("#credential_type").val("2").change();
          $("#adm_client_type").val("4").change();
        }else{
          $("#classification").val("").change();
          $("#credential_type").val("").change();
          $("#adm_ofname").prop("required",true);
          $("#adm_olname").prop("required",true);
        }
        //to remove after admission to here
        if(sub_service_id == 3  || sub_service_id == 34 || sub_service_id == 35){
          $("#adm_is_owner").val("1").change();
          $("#adm_is_owner_div").hide();
        }else{
          $("#adm_is_owner_div").show();
        }
        $('#adm_modal').modal('show');
      break;
      default:
        $("#form1")[0].reset();
        $('.priority').prop('checked', false);
        $(".service_id").val(service_id);
        $(".sub_service_id").val(sub_service_id);
        $(".default_number").val(default_number);
        $(".remarks").html(`<span class="uplb-red"><strong> ${remarks}</strong></span>`);
        $(".modal_title").html(`<span class="uplb-yellow"><strong> ${sub_services}</strong></span>`);
        $(".is_owner").val(1).change();        
        switch(sub_service_id){
          case "33":
            $("#request_type").val("0").change();
            $("#trans_code_div").show();
            $("#doc_owner_div").hide();
            $("#ofname").prop("required",false);
            $("#olname").prop("required",false);
            $("#trans_code").prop("required",false);
          break;
          default:
            $("#request_type").val("").change();
            $("#trans_code_div").hide();
            $("#doc_owner_div").show();
            $("#ofname").prop("required",true);
            $("#olname").prop("required",true);
            $("#trans_code").prop("required",false);
            if(sub_service_id == 29){
              $("#list").html("");
            }
          break;
        }
        $('#modal').modal('show');
      break;
    }
  })

  $("#list").on("click",".quantity_btn",function(e){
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

  // Button click event to go to the next step
  $('#nextBtn').click(function (e) {
    if(checkQuantity()){
      // Validate required fields in the current step
      if (!validateStep()) {
          return;
      }
      e.preventDefault();
      currentStep++;
      $('.nav-pills li:nth-child(' + currentStep + ') a').tab('show');

      // Show previous button if not on the first step
      if (currentStep > 1) {
        $('#prevBtn').show();
      }

      // Hide next button if on the last step
      if (currentStep == 2) {
        $('#nextBtn').hide();
        $('#confirm').show();
      }
    }else{
      toastr.warning('Please input quantity to any of the the following services');
    }
  });

  // Function to validate required fields in the current step
  function validateStep() {
      var isValid = true;
      $('.tab-pane.active :input[required]').each(function () {
          if ($(this).val().trim() === '') {
              isValid = false;
              return false; // Break out of the loop if any required field is empty
          }
      });
      return isValid;
  }

  function resetModal() {
      $('.nav-pills li:nth-child(' + currentStep + ') a').tab('show');
      $('#prevBtn').hide();
      $('#nextBtn').show();
  }

  // Button click event to go to the previous step
  $('#prevBtn').click(function (e) {
    e.preventDefault();
    currentStep--;
    $('.nav-pills li:nth-child(' + currentStep + ') a').tab('show');

    // Hide previous button if on the first step
    if (currentStep == 1) {
      $('#prevBtn').hide();
    }

    // Show next button if not on the last step
    if (currentStep < 3) {
      $('#confirm').hide();
      $('#nextBtn').show();
    }
  });

  // Function to check if any quantity input field has value more than 0
  function checkQuantity() {
    if ($('.quantity').length === 0) {
        // If there are no elements with the class .quantity, return true
        return true;
    }
    var anyQuantityMoreThanZero = false;
    $('.quantity').each(function() {
        var quantityValue = parseInt($(this).val());
        if (!isNaN(quantityValue) && quantityValue > 0) {
            anyQuantityMoreThanZero = true;
            return false; // Break the loop if any quantity is found more than 0
        }
    });
    return anyQuantityMoreThanZero;
  }

  $("#confirm").click(function(e){
    if (!$('#form1')[0].checkValidity()) {
      $('#form1').find('input[type="submit"]').click();
      $("#form1")[0].reportValidity();
      return false;
    }else{
      e.preventDefault();
      $("#modal-loader").show();
      var form_data = new FormData($("#form1")[0]);

      $.ajax({
        type: "POST",
        url: baseurl+'Clients/add_queue',
        dataType: "JSON",
        data:form_data,
        contentType: false, 
        processData: false, 
        success: function(data){
          //window.open('print_ticket?queue_id='+data.queue_id, '_blank',"height=200,width=200");
          print_receipt(JSON.stringify(data));//convert data to json
          toastr.success(`Your queue number is <strong>${data.ticket_number}</strong>. Please get your ticket number.`);
          $('#modal').modal('hide');
          $("#modal-loader").hide();
        },
        error: function(xhr, status, error) {
          // Handle error
          toastr.danger(`Something went wrong. Please call for assistance.`);
          $('#modal-overlay').hide();
        }
      })
    }
  })

  $("#sais_confirm").click(function(e){
    if (!$('#sais_form')[0].checkValidity()) {
      $('#sais_form').find('input[type="submit"]').click();
      $("#sais_form")[0].reportValidity();
      return false;
    }else{
      var sub_service_id = $(".sub_service_id").val();
      if(selectedValues.length  !== 0 || sub_service_id == 6){
        e.preventDefault();
        $('#modal-overlay').show();
        var form_data = new FormData($("#sais_form")[0]);
        // Trim all form field values
        $('#sais_form input[type="text"]').each(function() {
            form_data.set($(this).attr('name'), $(this).val().trim());
        });
        $.ajax({
          type: "POST",
          url: baseurl+'Clients/add_queue',
          dataType: "JSON",
          data:form_data,
          contentType: false, 
          processData: false, 
          success: function(data){
            //window.open('print_ticket?queue_id='+data.queue_id, '_blank',"height=200,width=200");
            console.log(data);
            print_receipt(JSON.stringify(data));//convert data to json
            toastr.success(`Your queue number is <strong>${data.ticket_number}</strong>. Please get your ticket number.`);
            $('#dps_modal').modal('hide');
            $('#modal-overlay').hide();
          },
          error: function(xhr, status, error) {
            // Handle error
            toastr.danger(`Something went wrong. Please call for assistance.`);
            $('#modal-overlay').hide();
          }
        })
      }else{
        e.preventDefault();
        toastr.info('Please select AMIS or SAIS Service.');
      }
    }
  })

  $('#adm_student_no').on('keydown', function(e) {
      if (e.key === 'Enter' || e.keyCode === 13) {
          $('#adm_confirm').click();
      }
  });

  $("#adm_confirm").click(function(e){
    if (!$('#adm_form')[0].checkValidity()) {
      $('#adm_form').find('input[type="submit"]').click();
      $("#adm_form")[0].reportValidity();
      return false;
    }else{
      e.preventDefault();
      // $('#modal-overlay').show();
      var form_data = new FormData($("#adm_form")[0]);
      // Trim all form field values
      $('#adm_form input[type="text"]').each(function() {
          form_data.set($(this).attr('name'), $(this).val().trim());
      });
      $.ajax({
        type: "POST",
        url: baseurl+'Clients/add_queue_adm',
        dataType: "JSON",
        data:form_data,
        contentType: false, 
        processData: false, 
        success: function(data){
          if(data.error){
            toastr.warning(data.message);
          }else{
            //window.open('print_ticket?queue_id='+data.queue_id, '_blank',"height=200,width=200");
            $("#adm_student_no").val("");
            $("#adm_student_no").focus();
            print_receipt(JSON.stringify(data));//convert data to json
            toastr.success(`Your queue number is <strong>${data.ticket_number}</strong>. Please get your ticket number.`);
            // $('#adm_modal').modal('hide');
            // $('#modal-overlay').hide();
          }
        },

        },
        error: function(xhr, status, error) {
          // Handle error
          toastr.danger(`Something went wrong. Please call for assistance.`);
          // $('#modal-overlay').hide();
        }
      })
    }
  })

  $("#focus_input").click(function(e){

    $("#sais_student_no").focus().select();
    document.getElementById("sais_student_no").setCustomValidity('Please scan your ID.');
    document.getElementById("sais_student_no").reportValidity();
  })

  //remove validity message
  $("#sais_student_no").on('keyup',function(){
    document.getElementById("sais_student_no").setCustomValidity('');
  })
  //disable enter key on input inside text field
  $("input[type='text']").keypress(function(event) {
    if (event.keyCode === 13) {
      event.preventDefault();
      
      // Find the index of the current input field
      var currentIndex = $("input[type='text']").index(this);
      
      // Focus on the next input field
      $("input[type='text']").eq(currentIndex + 1).focus();    }
  });

  $("#sais_btn").click(function(e){
    e.preventDefault();
    $('#dps_service_id').val('').change();
    $("#amis_sais").val("SAIS");
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/get_dps_services',
      dataType: "JSON",
      data:{service_type: "SAIS" },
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

  $("#amis_btn").click(function(e){
    e.preventDefault();
    $('#dps_service_id').val('').change();
    $("#amis_sais").val("AMIS");
    $.ajax({
      type: "POST",
      url: baseurl+'Clients/get_dps_services',
      dataType: "JSON",
      data:{service_type: "AMIS" },
      success: function(data){
        var options = '';
        $.each(data, function(key,val){
          if ($.inArray(val.id, selectedValues) === -1) {
            options +=`<option value="${val.id}">${val.service}</option>`;
          }
        })
        $("#dps_service_id").html(options);
      }
    })
    $("#modal_title_sais_amis").html("AMIS Services");
    $("#sais_amis_modal").modal("show");
  })

  function dps_services_view_controller(){
    $(".dps_non_req").prop("required",false);
    $(".span").html("").removeClass("red");

    var tbody = ``;
    $.each(selectedValues, function(key,val){
      var input_text = `<input type="hidden" name="dps_services[]" class="dps_services" value="${val.val}">${val.text}`;
      var action = `<center><button class="btn btn-warning btn-sm remove_ss" title="Remove" key="${key}"><i class="fa fa-times"></i></button></center>`;
      tbody += `<tr>
                  <td width="80%">${input_text}</td>
                  <td width="10%">${val.type}</td>
                  <td width="10%">${action}</td>
                </tr>`;
      switch(val.val){
        case "3":
        case "12":
        case "19":
          $("#span_3").html("*").addClass("red");
          $("#span_5").html("*").addClass("red");
          $("#span_7").html("*").addClass("red");
          $("#upmail").prop("required",true);
          $("#sais_afname").prop("required",true);
          $("#sais_alname").prop("required",true);
        break;
        case "11":
        case "14":
        case "15":
        case "16":
        case "17":
          $("#span_5").html("*").addClass("red");
          $("#span_7").html("*").addClass("red");
          $("#sais_afname").prop("required",true);
          $("#sais_alname").prop("required",true);
        break;
        default:
        break;
      }
    })
    $("#ss_tbody").html(tbody);
    $("#sais_amis_modal").modal("hide");
  }

  $("#add_services_btn").click(function(){
   // Iterate over selected options and push their values into the array
    $('#dps_service_id option:selected').each(function() {
        selectedValues.push({"val":$(this).val(), "text": $(this).text(), "type": $("#amis_sais").val()});
        selectedVal.push($(this).val());
    });
    dps_services_view_controller();
  })

  $("#ss_tbody").on("click",".remove_ss", function(e){
    e.preventDefault();
    if(confirm("Are you sure you want to remove this service from the list?")){
      var key = this.getAttribute("key");
      if (selectedValues.length === 1) {
          selectedValues = []; // Set the array to an empty array directly
          selectedVal = []; // Set the array to an empty array directly
      } else {
        selectedValues.splice(key, 1);
        selectedVal.splice(key, 1);
      }
      dps_services_view_controller();
    }
  })

  $(".info_btn").click(function(){
    var service = this.getAttribute("service");
    var service_id = this.getAttribute("service_id");
    $("#info_modal_title").html(service);
    $.ajax({
      type: "POST",
      dataType: "JSON",
      data: {id:service_id,table:"services"},
      url: baseurl+'Admin/get_details',
      success: function(data){
        $("#info_modal_body").html(data[0].info);
      }
    })
    $("#info_modal").modal("show");
  })

  $("#reprint_btn").click(function(){
    $.ajax({
      type: "POST",
      dataType: "JSON",
      url: baseurl+'Clients/get_uncalled_queue',
      success: function(data){
        if(data){
          data = {ticket_no:data[0].ticket_number,
                  queue_id:data[0].id,
                  priority:data[0].priority 
                  };
          print_receipt(JSON.stringify(data));//convert data to json
          // var html = '';
          // $.each(data,function(key,val){
          //   var ticket_no = val.priority==1?`P${val.ticket_number}`:val.ticket_number;
          //   html += `<button class="btn uplb-bg-green btn-success btn-block reprint_queue_no" 
          //             ticket_no="${val.ticket_number}"
          //             queue_id="${val.id}"
          //             priority="${val.priority}"
          //             style="font-size: 1.5rem;">
          //             ${ticket_no}
          //           </button>
          //           `;
          // })
          // $("#reprint_modal_body").html(html);
          // $("#reprint_modal").modal("show");
        }else{
          toastr.info("No queue number to reprint!");
        }
      }
    })
  })

  // $("#reprint_modal").on("click",".reprint_queue_no", function(){
  //   data = {ticket_no:this.getAttribute("ticket_no"),
  //           queue_id:this.getAttribute("queue_id"),
  //           priority:this.getAttribute("priority") 
  //           };
  //   print_receipt(JSON.stringify(data));//convert data to json
  // })
})
</script>