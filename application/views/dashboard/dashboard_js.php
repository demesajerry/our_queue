<script>
var baseurl = "<?= base_url(); ?>";
var linechart_datasets = [];
function push_notif(){
  $.ajax({
  type: "POST",
  dataType: "JSON",
  url: baseurl+'Dashboard/push_notif',
  success: function(data){
    $.each(data, function(key, val) {
      $("#box"+val.service_id).html(val.num);
    })
  }
  });
}

setInterval(function(){
	push_notif();
}, 100000);
push_notif();

$(document).ready(function() {  
  function update_line_chart(val, num) {
    line_chart.data.labels.push(val.date);
    $.each(val.services, function (key, service) {
        line_chart.data.datasets[key].data.push(service.data);
        line_chart.data.datasets[key].label = service.label;
        line_chart.data.datasets[key].borderColor  = service.hex_color; // Assign color
        line_chart.data.datasets[key].backgroundColor  = service.hex_color; // Assign color
    });
    var total_services = val.services.length;
    line_chart.data.datasets[total_services].data.push(val.total_today);
    line_chart.data.datasets[total_services].label = "Total";
    line_chart.data.datasets[total_services].borderColor  = "#000000"; // Assign color
    line_chart.data.datasets[total_services].backgroundColor  = "#000000"; // Assign color
  }

  const daily_graph = document.getElementById('daily_graph');
  let initialdata_line = {
    labels: [],
    datasets: [{
      label: '',
      data: [],
      fill: false,
      borderColor: '',
      tension: 0.1
    }, {
      label: '',
      data: [],
      fill: false,
      borderColor: '',
      tension: 0.1
    }, {
      label: '',
      data: [],
      fill: false,
      borderColor: '',
      tension: 0.1
    }, {
      label: '',
      data: [],
      fill: false,
      borderColor: '',
      tension: 0.1
    }, {
      label: '',
      data: [],
      fill: false,
      borderColor: '',
      tension: 0.1
    }
    ]
  };

  // Create a new chart instance
  let line_chart = new Chart(daily_graph, {
    type: 'line',
    data: initialdata_line,
    options: {
      responsive: true,
      scales: {
        x: {
          display: true
        },
        y: {
          display: true
        }
      }
    }
  });
 
   const client_per_services = document.getElementById('client_per_services');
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
  const pie_chart = new Chart(client_per_services, config_pie);

   const client_per_window = document.getElementById('client_per_window');
   const data_donut = {
     datasets: [{
       hoverOffset: 4
     }]
   };
   const config_donut = {
     type: 'doughnut',
     data: data_donut,
    responsice: true,
    maintainAspectRatio: false,
   };
  const donut_chart = new Chart(client_per_window, config_donut);

  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    headerToolbar: {
      left: 'prevYear,prev,next,nextYear today',
      center: 'title',
      right: ''
    },
    refetchResourcesOnNavigate: true,
    height:650,
    initialDate: new Date(),
    navLinks: false, // can click day/week names to navigate views
    editable: false,
    selectable: false,
    dayMaxEvents: false, // allow "more" link when too many events
  });
  calendar.render();

  $.ajax({
    url: baseurl+'Dashboard/get_chart_data',
    method: 'POST',
    dataType: "JSON",
    success: function(data) {
      const pie_labels = [], pie_data = [], pie_colors = [];
      $.each(data.service,function(key,val){
        pie_labels.push(val.label);
        pie_data.push(val.data);
        pie_colors.push(val.hex_color);
      })
     // Update the chart with the fetched data
     pie_chart.data.labels = pie_labels;
     pie_chart.data.datasets[0].backgroundColor = pie_colors;
     pie_chart.data.datasets[0].data = pie_data;
     pie_chart.update();

      const donut_labels = [], donut_data = [], donut_colors = [];
      $.each(data.window,function(key,val){
        donut_labels.push(val.label);
        donut_data.push(val.data);
        donut_colors.push(val.hex_color);
      })
      // Update the chart with the fetched data
      donut_chart.data.labels = donut_labels;
      donut_chart.data.datasets[0].backgroundColor = donut_colors;
      donut_chart.data.datasets[0].data = donut_data;
      donut_chart.update();

      var line_data=[];
      var data1 =[];
      $.each(data.daily_client_count,function(key,val){
          update_line_chart(val,key);
      });
      line_chart.update();

        // var datasets = [
        // {
        //   label: "total",
        //   data: [2,3,2], // Slice to remove the label
        //   borderColor:"#fgdf", // Use a color from CHART_COLORS array
        //   backgroundColor: "#000", // Adjust transparency if needed
        // },
        // {
        //   label: "total 2",
        //   data: [3,2,1], // Slice to remove the label
        //   borderColor:"#aaa", // Use a color from CHART_COLORS array
        //   backgroundColor: "#000", // Adjust transparency if needed
        // },
        // ];
        //  datasets.forEach(function(dataset) {
        //       line_chart.data.datasets.push(dataset);
        //   });
      line_chart.update();
   },
    error: function(xhr, status, error) {
     console.error('Error fetching data:', error);
    }
  });

})
</script>