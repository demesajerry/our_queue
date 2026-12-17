<script>
$(document).ready(function() {
  let is_required = [];
  let field_name = [];
  let doc_type = [];
  let type = [];

  $("table#form_preview").find('tbody').sortable();


  $(".tooltip_btn").tooltip();

  $("#services").change(function (e) {
    e.preventDefault();
    var service_id = $(this).val();
    $('#sub_service_id').empty();
    $.ajax({
      type: "POST",
      url: baseurl+'Admin_form_generator/get_sub_services',
      dataType: "JSON",
      data:{service_id:service_id},
      success: function(response){
        $.each(response.data, function(index, item) {
          if(index === 0){
             generate_form(item.id);
          }
          $('#sub_service_id').append('<option value="' + item.id + '">' + item.sub_services + '</option>');
        });
        // Initialize Select2 for the second Select2
        $('#sub_service_id').select2({width: '100%'});
      }
    });
  });

  $("#sub_service_id").change(function(){
    var sub_service_id = $(this).val();
    generate_form(sub_service_id);
  })

  $("#add_field").click(function(e){
    e.preventDefault();
    var data_field = {};
    data_field.is_required = $("#is_required").val();
    data_field.fieldname = $("#field_name").val();
    data_field.fieldtype_id = $("#fieldtype_id").val();
    data_field.id = 0;
    data_field.is_field_used = '0';
    $.ajax({
      type: "POST",
      dataType: "JSON",
      data: {id:data_field.fieldtype_id,fieldname:data_field.fieldname, is_required:data_field.is_required, table_name:data_field.table_name},
      url: baseurl+'Admin_form_generator/get_fields',
      success: function(data){
        data_field.field = data;
        append_form_field(data_field);
      }
    });
    $("#field_name").val('');
  }); 
});



function save_generated_fields() {
  if ($("#sub_service_id").val() == '') {
      toastr.warning("Please select a sub service before saving form.");
      alert("asd");
      return false;
  } 
  var id = $("#sub_service_id").val();
  var newForm = $('<form></form>');
  $(newForm).append($('<input name="sub_service_id" type="hidden" value="' + id + '" />'));
  $.each($("table#form_preview").find("input[type=hidden]"),function(i,v){
      $(newForm).append($(this));
});


  var serializedData = $(newForm ).serializeArray();
  $.post(baseurl+'Admin_form_generator/save_form_fields',  serializedData,
      function (e) {
          generate_form(e.sub_service_id);
          toastr.success("Form has been successfully updated.");
      }, 'json'
  );
}


function generate_form(id) {
  $.ajax({
    type: "POST",
    dataType: "JSON",
    data: {id:id},
    url: baseurl+'Admin_form_generator/form_details',
    success: function(data){
      var form_preview = $("#form_preview").html();
      $("table#form_preview").find('tbody').html('');
      $.each(data, function(i, item) {
          append_form_field(item);
      });
    }
  });
}

function append_form_field(data_field) {
    if ($("#sub_service_id").val() == '') {
        toastr.warning("Please select a doc type before adding a new field.");
        return false;
    } 
    var tr = $("<tr></tr>");
    var label = "";
    var required = data_field.is_required == 1?`style="color: #ff0040;"`:``;
    var fieldname = data_field.fieldname;
    var field_type = data_field.fieldtype_id;
    var field_id = data_field.id;
    var form_preview_tbody = $("table#form_preview").find('tbody');


    var label_hidden_input = "<td>" ;
    label_hidden_input += "<input type='hidden' name='is_required[]' value='" +  data_field.is_required  + "' />" ;
    label_hidden_input += "<input type='hidden' name='fieldname[]' class='fieldname' value='" + fieldname + "' />" ;
    label_hidden_input += "<input type='hidden' name='field_type[]'  value='" + field_type + "' />" ;
    label_hidden_input += "<input type='hidden' name='field_id[]'  value='" + field_id + "' />" ;
    // label_hidden_input += "<label " + required + " class='label_fieldname'> " + fieldname + ":</label></td>";
    $(tr).append(label_hidden_input);

    var disable_delete = data_field.is_field_used != '0' ? true : false;
    var disable_delete_txt = disable_delete ?  'disabled="disabled"' : '';
    var remove_icon = $('<td><center><button type="button" class="btn bg-primary btn-xs" onclick="edit_field(this);" title="Edit field name"><i class="fa fa-pencil"></i></button> <button type="button" onclick="delete_field(this);" class="btn bg-primary btn-xs" title="Delete button" ' + disable_delete_txt + ' ><i class="fa fa-trash"></i></button></center></td>');
    $(tr).append(`<td>${data_field.field}</td>`);
    $(tr).append(remove_icon);
    $(form_preview_tbody).append(tr);
    $(".datepicker").datepicker();
    $(".daterange").daterangepicker({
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
  }

  function append_form_preview_tbody(tr, disable_delete = false, data = false) {

    var disable_delete_txt = disable_delete ?  'disabled="disabled"' : '';
    var remove_icon = $('<td><center><button type="button" class="btn bg-primary btn-xs" onclick="edit_field(this);" title="Edit field name"><i class="fa fa-pencil"></i></button> <button type="button" onclick="delete_field(this);" class="btn bg-primary btn-xs" title="Delete button" ' + disable_delete_txt + ' ><i class="fa fa-trash"></i></button></center></td>');
    var form_preview_tbody = $("table#form_preview").find('tbody');
    $(tr).append(`<td>${data}</td>`);
    $(tr).append(remove_icon);
    $(form_preview_tbody).append(tr);
    $(".datepicker").datepicker();
    $(".daterange").daterangepicker({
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
  }

var edit_tr;
function delete_field(btn) {
    $(btn).closest('tr').remove();
}
function edit_field(btn) {
    edit_tr = $(btn).closest('tr');
    $("#update_field_name").val($(edit_tr).find('input.fieldname').val());
    $("#update_field_modal").modal('show');
}

function save_field_name() {
    var field_name = $("#update_field_name").val();
    console.log(    $(edit_tr).find('label.label_fieldname').html());
    $(edit_tr).find('input.fieldname').val(field_name);
    $(edit_tr).find('label').html(field_name+":");
    $("#update_field_modal").modal('hide');
}

function reset_fields() {

    if ($("#sub_service_id").val() == '') {
        toastr.warning("Please select a doc type before adding a new field.");
        return false;
    } 

    var id = $("#sub_service_id").val();
    generate_form(id);

}
</script>
