<script>
$(document).ready(function() {  
    //remove initial value of date range
    $('.daterange').val('');

    function groupByDate(data) {
        var groupedData = {};

        data.hourly_data.forEach(function(item) {
            var date = item.date_created;
            if (!groupedData[date]) {
                groupedData[date] = {};
            }
            groupedData[date][item.hour_created] = parseInt(item.count);
        });

        data.total_hourly_data.forEach(function(item) {
            var label = "Total";
            if (!groupedData[label]) {
                groupedData[label] = {};
            }

            if (!groupedData["Average"]) {
                groupedData["Average"] = {};
            }

            groupedData[label][item.hour_time] = parseInt(item.total);
            var average = item.total/(Object.keys(groupedData).length-2);
            groupedData["Average"][item.hour_time] = parseFloat(average);
        });

        update_line_chart(groupedData);
    }

    const queue_status = document.getElementById('queue_status');
    const data_pie = {
     datasets: [{
       hoverOffset: 4
     }]
    };
    const config_pie = {
     type: 'pie',
     data: data_pie,
    responsice: true,
    maintainAspectRatio: false,
    };
    const pie_chart = new Chart(queue_status, config_pie);

  function update_line_chart(data) {
    var borderColor;
    // Clear existing labels and datasets
    line_chart.data.labels = [];
    line_chart.data.datasets = [];

    // Define hours as labels
    // x_axis = ['7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17'];
    line_chart.data.labels = ['7AM', '8AM', '9AM', '10AM', '11AM', '12PM', '1PM', '2PM', '3PM', '4PM', '5PM'];
    // Function to generate a random color
    // function randomColor() {
    //     return '#' + Math.floor(Math.random()*16777215).toString(16);
    // }
    // Iterate through data
    $.each(data, function(key, val) {
        switch(key){
            case "Total":
                borderColor = "#8A1538";
                var dataset = {
                    label: key,
                    data: [],
                    borderColor: borderColor, // Assign color
                    backgroundColor: "white", // Assign color
                    fill: false, // Set to false for a line chart
                    borderWidth: 6, // Adjust thickness as desired
                    pointRadius: 6, // Adjust the size of the points
                    pointStyle: 'rectRot' // Use square-shaped points 
                };
                break;
            case "Average":
                borderColor = "#00573F";
                var dataset = {
                    label: key,
                    data: [],
                    borderColor: borderColor, // Assign color
                    backgroundColor: "white", // Assign color
                    fill: false, // Set to false for a line chart
                    borderWidth: 6, // Adjust thickness as desired
                    pointRadius: 6, // Adjust the size of the points
                    pointStyle: 'rectRot' // Use square-shaped points 
                };
                break;
            default:
                borderColor = "#FFB81C";
                var dataset = {
                    label: key,
                    data: [],
                    borderColor: borderColor, // Assign color
                    backgroundColor: "white", // Assign color
                    fill: false // Set to false for a line chart
                };
            break;
        }

        // Populate dataset data with values, fill missing hours with 0
        $.each(line_chart.data.labels, function(index, hour) {
            if (val[hour]) {
                dataset.data.push(val[hour]);
            } else {
                dataset.data.push(0);
            }
        });

        // Add dataset to chart
        line_chart.data.datasets.push(dataset);
    });


    // Update the chart
    line_chart.update();
}  


  const daily_graph = document.getElementById('hourly_chart');
    // Create a new chart instance
  let line_chart = new Chart(daily_graph, {
    type: 'line',
    data: {},
    options: {
      responsive: true,
      scales: {
        x: {
          display: true
        },
        y: {
          display: true
        }
      },
    }
  });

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
        "aLengthMenu": [[5, 10, 20, -1], [5, 10, 20, "All"]],
        "iDisplayLength": 5
    });

    function get_data(){
        var service_id = $("#service_id").val();
        var sub_service_id = $("#sub_service_id").val();
        var uid = $("#uid").val();
        var queue_date = $("#queue_date").val();
        table.clear().draw();
        $.ajax({
            type: "POST",
            dataType: "JSON",
            data: {service_id:service_id, sub_service_id:sub_service_id, uid:uid, queue_date:queue_date},
            url: baseurl+'Reports/time_analysis_list',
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
                                        val[8],
                                        val[9],
                                      ]);
                    });
                    table.draw( false );
                    $("#min_waiting_time").html(response.waiting_time.min);
                    $("#max_waiting_time").html(response.waiting_time.max);
                    $("#avg_waiting_time").html(response.waiting_time.avg);
                    $("#min_service_time").html(response.service_time.min);
                    $("#max_service_time").html(response.service_time.max);
                    $("#avg_service_time").html(response.service_time.avg);

                    const pie_labels = [], pie_data = [], pie_colors = [];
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
                    // Update the chart with the fetched data
                    pie_chart.data.labels = pie_labels;
                    pie_chart.data.datasets[0].backgroundColor = pie_colors;
                    pie_chart.data.datasets[0].data = pie_data;
                    pie_chart.update();

                    groupByDate(response);


                }
            },
            complete: function() {
                // Remove loading indicator if there's an error
                $("#loader").hide();                
                // Optionally, show an error message here
            }
        });
    }

})
</script>
