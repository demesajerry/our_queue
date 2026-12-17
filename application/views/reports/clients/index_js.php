<script>
$(document).ready(function() {  
    //remove initial value of date range
    $('.daterange').val('');

    $("#service_id").change(function(){
        // dataTable.ajax.reload();
        var service_id = $(this).val();
        options = "";
        options +=`<option value='' selected disabled>Select Sub-Service</option>`;
        options +=`<option value='0' >All</option>`;
        if(service_id != 0 && service_id != '') {
            $.ajax({
            type: "POST",
            dataType: "JSON",
            data: {service_id:service_id},
            url: baseurl+'Reports/get_sub_service_list',
                success: function(data) {
                    if(data){
                        $.each(data, function(i, val) {
                        options +="<option value='"+val.id+"' title='"+val.sub_services+"'>"+val.sub_services+"</option>";
                        });
                        $("#sub_service_id").html(options).val("").change();
                    }
                }
            });
        } else {
            $("#sub_service_id").html(options).val("").change();
        }
    }) 

    $("#sub_service_id, #queue_date, #uid ").change(function(e){
        get_data();
    });

    var table = $('#viewresult').DataTable({
        responsive: true,
        ordering: false,
        dom: 'Blfrtip',
        "aLengthMenu": [[5, 10, 20, -1], [5, 10, 20, "All"]],
        "iDisplayLength": 5
    });

    function get_data(){
        var service_id = $("#service_id").val();
        var sub_service_id = $("#sub_service_id").val();
        var uid = $("#uid").val();
        var queue_date = $("#queue_date").val();
        var ofname = $("#ofname").val();
        var olname = $("#olname").val();
        table.clear().draw();
        var loadingRow = '<tr id="loading-row"><td colspan="8"><div class="spinner"></div></td></tr>';    
        $("#viewresult tbody").html(loadingRow);
        $.ajax({
            type: "POST",
            dataType: "JSON",
            data: {service_id:service_id, sub_service_id:sub_service_id, uid:uid, queue_date:queue_date, olname:olname, ofname:ofname},
            url: baseurl+'Reports/clients_list',
            beforeSend: function(){
              $("#loader").show();
            },
            success: function(response) {
                if(response.status){
                    $.each(response.data, function(i, val) {
                        table.row.add([ val[0], 
                                        val[1],
                                        val[2],
                                        val[3],
                                        val[4],
                                        val[5],
                                        val[6],
                                        val[7],
                                      ]);
                    });
                    table.draw( false );
                    $.each(response.call_status,function(key,val){
                        pie_labels.push(key);
                        pie_data.push(val);
                        switch(key){
                            case "Missed":
                                pie_colors.push("#FFB81C");
                            break;
                            case "Served":
                                pie_colors.push("#00573F");
                            break;
                            default:
                                pie_colors.push("#8A1538");
                            break;
                        }
                    })
                }
            },
            complete: function() {
                // Remove loading indicator if there's an error
                $("#loading-row").remove();
                $("#loader").hide();                
                // Optionally, show an error message here
            }
        });
    }

    $("#filter_btn").click(function(e){
        e.preventDefault();
        get_data();
    })

})
</script>
