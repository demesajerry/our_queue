<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/croppie/croppie.css">
<script src="<?php echo base_url(); ?>assets/js/croppie/croppie.min.js"></script>

<script>
var unit_id = "", selected_provCode="", selected_citymunCode="", selected_brgyCode="", selected_citymun="",selected_brgy="";
var $image_crop;
var is_signatory = false;
var has_initial_signed = 0;
function getDiv(val) {
  
    var unit_options="";
    $.ajax({
      type: "POST",
      url: "<?php echo base_url(); ?>General/unit_list",
      dataType: "JSON",
      data:'divunit_id='+val,
      success: function(data){
        if(data != false){
            unit_options +=`<option value='' selected disabled>Select Unit</option>`;
            $.each(data, function(i, val) {
            unit_options +="<option value='"+val.divunit_id+"' title='"+val.divunit_name+"'>"+val.divunit_abv+"</option>";
            });
        }
        else{
            unit_options +="<option value=''>Please Select Division First</option>";
        }
        $("#unit").html(unit_options);
        if(unit_id != ""){
          $(".unit").val(unit_id).change();     
        }
      }
    });
  }

  function save_signature() {
    var dataUrl =  document.getElementById('frame_signature_pad').contentWindow.getDataUrl();

    if(dataUrl) {
      $('#signed_image').attr('src', dataUrl);
      $('#input_signature_img').val( dataUrl);
      $('#sign_pad_modal').modal('hide');

      $('html, body').animate({ scrollTop: $('#signed_image').offset().top }, 'slow');
    }
  }

  function save_initial_signature() {
    var dataUrl =  document.getElementById('frame_initial_signature_pad').contentWindow.getDataUrl();

    if(dataUrl) {
      $('#initial_signed_image').attr('src', dataUrl);
      $('#input_initial_signature_img').val( dataUrl);
      $('#initial_sign_pad_modal').modal('hide');

      $('html, body').animate({ scrollTop: $('#initial_signed_image').offset().top }, 'slow');
    }
  }



  function get_brgy_list(citymunCode, citymun){
      $("#citymun").val(citymun);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url(); ?>General/get_brgy_list",
        dataType: "JSON",
        data:{citymunCode:citymunCode},
        success: function(data){
          var options = "<option value='' selected disabled>Select Brgy</option>";
          $.each(data, function(i, val) {
            if(selected_brgyCode == val.brgyCode){
              options +=`<option selected value="${val.brgyCode}" brgy="${val.brgyDesc}">${val.brgyDesc}</option>`;
            }else{
              options +=`<option value="${val.brgyCode}" brgy="${val.brgyDesc}">${val.brgyDesc}</option>`;
            }
          })
          $("#brgyCode").html(options);
          $("#brgyCode").val(selected_brgyCode).change();
        }
      })
  }

  function check(src) {
  return $("<img>").attr('src', src);
}
  $('#croppie_div').hide();
   $image_crop = $('#upload-image').croppie({
    enableExif: true,
    viewport: {
        width: 200,
        height: 200,
        type: 'circle',
    },
    boundary: {
        width: 300,
        height: 300
    },
    showZoomer: true,
    enableOrientation: true
});
$('#images').on('change', function () { 
    $('#croppie_div').show();
    $('#current_dp').hide();
    var reader = new FileReader();
    reader.onload = function (e) {
        $image_crop.croppie('bind', {
            url: e.target.result
        }).then(function(){
            console.log('jQuery bind complete');
        });         
    }
    reader.readAsDataURL(this.files[0]);
});
$(document).ready(function() {
  $('input[name=action_signature]').change( function(e) {
    $('input[name=action_signature]').not(this).prop('checked', false);  
    if($(this).val() == 2) {
      $('#signed_image').show();
      $('#up').hide();
    } else {
      $('#signed_image').hide();
      $('#up').show();
    }
  });

  $('input[name=action_initial_signature]').change( function(e) {
    $('input[name=action_initial_signature]').not(this).prop('checked', false);  
    if($(this).val() == 2) {
      $('#initial_signed_image').show();
      $('#initial_up').hide();
    } else {
      $('#initial_signed_image').hide();
      $('#initial_up').show();
    }
  });

  $( "#draw_signature_btn" ).click(function(e) {
    e.preventDefault();
    $("#check_draw_signature").prop('checked', true).trigger('change');
    $('#sign_pad_modal').modal('show');
    return false;
  });
  
  $( "#draw_initial_signature_btn" ).click(function(e) {
    e.preventDefault();
    $("#check_draw_initial_signature").prop('checked', true).trigger('change');
    $('#initial_sign_pad_modal').modal('show');
    return false;
  });


  $("#filter").click(function(e){
    table.ajax.reload( null, false );
  }) 
  
  $( "#rotateLeft" ).click(function(e) {
    e.preventDefault();
            $image_crop.croppie('rotate', parseInt($(this).data('rotate')));
        });
       
        $( "#rotateRight" ).click(function() {
            $image_crop.croppie('rotate',parseInt($(this).data('rotate')));
        });

    $( "#form1" ).on( "click", "#submit_add", function(e) {
        e.preventDefault();
        var error_message = '';

        if ( $('input[name=action_signature]:checked').val() != undefined ) {
            if ( $('input[name=action_signature]:checked').val() == 1 && $.trim( $('#up').val()) =='' ) {
                error_message = "Please upload a signature.";
            } else if($('input[name=action_signature]:checked').val() == 2 && $.trim( $('#input_signature_img').val())  =='' )  {
                error_message = "Please draw a signature.";
            }
        }

        if ( $('input[name=action_initial_signature]:checked').val() != undefined ) {
            if ( $('input[name=action_initial_signature]:checked').val() == 1 && $.trim( $('#initial_up').val()) =='' ) {
                error_message = "Initial signature is missing.";
            } else if($('input[name=action_initial_signature]:checked').val() == 2 && $.trim( $('#input_initial_signature_img').val())  =='' )  {
                error_message = "Initial signature is missing.";
            }
        } else if (is_signatory && has_initial_signed == 0 )  {
            error_message = "Initial signature is required.";  
        }


        if ( error_message != '' ) {
            toastr.error(error_message);
            return false;
        }

        if (!$('form')[0].checkValidity()) {
            $('form').find('input[type="submit"]').click();
            $("form")[0].reportValidity();
            return false;
        } else {
            var password = $("#password").val();
            var cpassword = $("#cpassword").val();
            if(password != cpassword) {
                toastr.error("Password and Confirm password did not match!");
                return false;
            }

            if( $('#images').val() != '') {
                $image_crop.croppie('result', {
                    type: 'canvas',
                    size: 'viewport'
                }).then(function (response) {
                    //add data to display_pic input
                    $('#display_pic').val(response);
                    submitForm();
                }).then(function(){});
            } else {
                submitForm();
            }
        }
  });
  

  function submitForm() {
    var form_data = new FormData($("form")[0]);
    if($("#div_form_signature :checkbox:checked").length > 0){
        $.ajax({
            type: "POST",
            url: $('#form1').attr('action'),
            dataType: "JSON",
            data:form_data,
            contentType: false, 
            processData: false, 
            success: function(data){
                if(data.error == 0){
                    toastr.success(data.msg);
                    $("form")[0].reset();
                }else{
                    toastr.warning(data.msg);
                }
            }
        });
    }else{
        toastr.warning("You must upload or draw signature!");
    }

  }


    $( "#datepicker" ).datepicker({
    changeYear:true,
    changeMonth: true,
    yearRange: "1980:2015",
    dateFormat: 'yy-mm-dd'
    });
    $( "#bday" ).datepicker({
    changeYear:true,
    changeMonth: true,
    yearRange: "1980:2015",
    dateFormat: 'yy-mm-dd'
    });

    $("#provCode").change(function(){
      var provCode = $(this).val();
      var province = $('option:selected', this).attr('province');
      $("#province").val(province);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url(); ?>General/get_citymun_list",
        dataType: "JSON",
        data:{provCode:provCode},
        success: function(data){
          var options = "<option value='' selected disabled>Select City / Municipality</option>";
          $.each(data, function(i, val) {
            if(selected_citymunCode == val.citymunCode){
              options +=`<option selected value="${val.citymunCode}" citymun="${val.citymunDesc}">${val.citymunDesc}</option>`;
            }else{
              options +=`<option value="${val.citymunCode}" citymun="${val.citymunDesc}">${val.citymunDesc}</option>`;
            }
          })
          $("#citymunCode").html(options);
          $("#citymunCode").val(selected_citymunCode).change();
        }
      })
    })

    $("#citymunCode").change(function(){
      var citymunCode = $("#citymunCode").val();
      var citymun = $('option:selected', this).attr('citymun');
      get_brgy_list(citymunCode,citymun);
    })

    $("#brgyCode").change(function(){
      var brgy = $('option:selected', this).attr('brgy');
      $("#brgy").val(brgy);
    })

    $("#showpassword").click(function(){
      if($('#password').attr('type') == "password"){
         $('#password').prop('type', 'text');
         $('#cpassword').prop('type', 'text');
         $("#showpassword_span").html(`<i class="fa fa-eye-slash"></i>Hide Password`);
         $("#showpassword_span").removeClass("label-danger");
         $("#showpassword_span").addClass("label-primary");
      }else{
         $('#password').prop('type', 'password');
         $('#cpassword').prop('type', 'password');
         $("#showpassword_span").html(`<i class="fa fa-eye"></i>Show Password`);
         $("#showpassword_span").removeClass("label-primary");
         $("#showpassword_span").addClass("label-danger");
      }
    })
});


function on_upload_signature() {

    var allowed_ext = ['svg', 'png'];
    var filename = $('#up').val();
    var ext = filename.substring(filename.lastIndexOf('.')+1, filename.length) || filename;

    if( allowed_ext.indexOf(ext.toLowerCase()) == -1 )  {
        $('#up').val('');
        toastr.error("File format is invalid, Only PNG or SVG are allowed. ");
        return false; 
    }

    var file = document.getElementById('up').files[0],
        img = document.createElement("signed_image"),
        canvas = new Image();  

        canvas.onload = function(e) { 

            var croppedCanvas = document.createElement('canvas'),
            croppedCtx  = croppedCanvas.getContext('2d');
            croppedCanvas.width  = canvas.width;
            croppedCanvas.height = canvas.height;
            croppedCtx.drawImage(canvas, 0, 0);
            trimCanvas(croppedCtx);
            var dtUrl = croppedCanvas.toDataURL('image/svg+xml');
            $('#signed_image').attr('src', dtUrl);
            $('#input_signature_img').val(dtUrl);
            $('#signed_image').show();

        }

    var URL = window.URL;
    var url = URL.createObjectURL(file);
    canvas.src = url;
}

function on_upload_initial_signature() {
    var allowed_ext = ['svg', 'png'];
    var filename = $('#initial_up').val();
    var ext = filename.substring(filename.lastIndexOf('.')+1, filename.length) || filename;

    if( allowed_ext.indexOf(ext.toLowerCase()) == -1 )  {
        $('#up').val('');
        toastr.error("File format is invalid, Only PNG or SVG are allowed. ");
        return false; 
    }

    var file = document.getElementById('initial_up').files[0];
        canvas = new Image();  

        canvas.onload = function(e) { 

            var croppedCanvas = document.createElement('canvas'),
            croppedCtx  = croppedCanvas.getContext('2d');
            croppedCanvas.width  = canvas.width;
            croppedCanvas.height = canvas.height;
            croppedCtx.drawImage(canvas, 0, 0);
            trimCanvas(croppedCtx);
            var dtUrl = croppedCanvas.toDataURL('image/svg+xml');
            $('#initial_signed_image').attr('src', dtUrl);
            $('#input_initial_signature_img').val(dtUrl);
            $('#initial_signed_image').show();

        }

    var URL = window.URL;
    var url = URL.createObjectURL(file);
    canvas.src = url;
}

function trimCanvas(ctx) { // removes transparent edges
    var x, y, w, h, top, left, right, bottom, data, idx1, idx2, found, imgData;
    w = ctx.canvas.width;
    h = ctx.canvas.height;
    if (!w && !h) { return false } 
    imgData = ctx.getImageData(0, 0, w, h);
    data = new Uint32Array(imgData.data.buffer);
    idx1 = 0;
    idx2 = w * h - 1;
    found = false; 
    // search from top and bottom to find first rows containing a non transparent pixel.
    for (y = 0; y < h && !found; y += 1) {
        for (x = 0; x < w; x += 1) {
            if (data[idx1++] && !top) {  
                top = y + 1;
                if (bottom) { // top and bottom found then stop the search
                    found = true; 
                    break; 
                }
            }
            if (data[idx2--] && !bottom) { 
                bottom = h - y - 1; 
                if (top) { // top and bottom found then stop the search
                    found = true; 
                    break;
                }
            }
        }
        if (y > h - y && !top && !bottom) { return false } // image is completely blank so do nothing
    }
    top -= 1; // correct top 
    found = false;
    // search from left and right to find first column containing a non transparent pixel.
    for (x = 0; x < w && !found; x += 1) {
        idx1 = top * w + x;
        idx2 = top * w + (w - x - 1);
        for (y = top; y <= bottom; y += 1) {
            if (data[idx1] && !left) {  
                left = x + 1;
                if (right) { // if left and right found then stop the search
                    found = true; 
                    break;
                }
            }
            if (data[idx2] && !right) { 
                right = w - x - 1; 
                if (left) { // if left and right found then stop the search
                    found = true; 
                    break;
                }
            }
            idx1 += w;
            idx2 += w;
        }
    }
    left -= 1; // correct left
    if(w === right - left + 1 && h === bottom - top + 1) { return true } // no need to crop if no change in size
    w = right - left + 1;
    h = bottom - top + 1;
    ctx.canvas.width = w;
    ctx.canvas.height = h;
    ctx.putImageData(imgData, -left, -top);
    return  true;     
}

</script>
