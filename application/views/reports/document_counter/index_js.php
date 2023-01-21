<script>
	function document_counter(){
		var report_level = $("#report_level").val();
		var doc_type_id = $("#doc_type_id").val();
		var date_created = $("#date_created").val();
		var todo = $("#todo").val();
    $("#loader").show();
	    $.ajax({
		    type: "POST",
		    url: "<?php echo base_url(); ?>"+'Reports/document_counter_json',
		    dataType: "JSON",
		    data:{report_level:report_level, doc_type_id:doc_type_id, date_created:date_created, todo:todo},
		    success: function(data){
		    	if(data.created){
		    		$("#created_docs").html(data.created);
					$("#created_docs").effect("highlight", {color: '#ADD8E6'}, 3000);
		    	}
		    	if(data.received){
		    		$("#received_docs").html(data.received);
					$("#received_docs").effect("highlight", {color: '#ADD8E6'}, 3000);
		    	}
		    	if(data.received){
		    		$("#forwarded_docs").html(data.forwarded);
					$("#forwarded_docs").effect("highlight", {color: '#ADD8E6'}, 3000);
		    	}
		    	if(data.acted){
		    		$("#acted_docs").html(data.acted);
					$("#acted_docs").effect("highlight", {color: '#ADD8E6'}, 3000);
		    	}
	  		}
      }).done(function() {
	        $("#loader").hide();
	    });
	}
	document_counter();
$(document).ready(function () {
    var table = $('#list_table').DataTable({ 
      "order": false, //Initial no order.
      responsive: true,
      "aLengthMenu": [[5, 10, 20, 50], [5, 10, 20, 50]],
      "iDisplayLength": 10,
      dom: 'Blfrtip',
    });


	$("#submit").click(function(){
		document_counter();
   	})

   	$("#created_list").click(function(e){
  	e.preventDefault();
	  table.clear().draw();
    $("#loader").show();
		var report_level = $("#report_level").val();
		var doc_type_id = $("#doc_type_id").val();
		var date_created = $("#date_created").val();
	    $.ajax({
		    type: "POST",
		    url: "<?php echo base_url(); ?>"+'Reports/document_counter_list',
		    dataType: "JSON",
		    data:{report_level:report_level, doc_type_id:doc_type_id, date_created:date_created, todo:1},
		    success: function(data){
		    	if(data.created){
		          $('#update_row_date').html("Date Created");
		          $('#update_row_name').html("Created By");
		          $('#document_list-title').html("Documents Created");
		          $('#details_box').removeAttr('class');
		          $("#details_box").attr('class', 'box box-primary');
		          let tbody = "", current_loc;
		          $.each(data.created, function(key, val) {
		            var type = val.sub_type != null?val.doc_t+" ( "+val.sub_type+" )":val.doc_t;
		            table.row.add([ val.dtsno, 
		                            val.doc_type, 
		                            // val.doc_details, 
		                            val.fullname, 
		                            val.date_created
		                          ]).draw( false );
		          });
		    	}
	  		}
        }).done(function() {
		        $("#loader").hide();
		    });
   	})

   	$("#received_list").click(function(e){
  	e.preventDefault();
    table.clear().draw();
    $("#loader").show();

		var report_level = $("#report_level").val();
		var doc_type_id = $("#doc_type_id").val();
		var date_created = $("#date_created").val();
	    $.ajax({
		    type: "POST",
		    url: "<?php echo base_url(); ?>"+'Reports/document_counter_list',
		    dataType: "JSON",
		    data:{report_level:report_level, doc_type_id:doc_type_id, date_created:date_created, todo:2},
		    success: function(data){
		    	if(data.received){
		          $('#update_row_date').html("Date Received");
		          $('#update_row_name').html("Received By");
		          $('#document_list-title').html("Documents Received");
		          $('#details_box').removeAttr('class');
		          $("#details_box").attr('class', 'box box-danger');
		          let tbody = "", current_loc;
		          $.each(data.received, function(key, val) {
		            var type = val.sub_type != null?val.doc_t+" ( "+val.sub_type+" )":val.doc_t;
		            table.row.add([ val.dtsno, 
		                            val.doc_type, 
		                            // val.doc_details, 
		                            val.fullname, 
		                            val.received_time
		                          ]).draw( false );
		          });
		    	}
	  		}
        }).done(function() {
		        $("#loader").hide();
		    });
   	})

   	$("#forwarded_list").click(function(e){
  	e.preventDefault();
    table.clear().draw();
    $("#loader").show();
		var report_level = $("#report_level").val();
		var doc_type_id = $("#doc_type_id").val();
		var date_created = $("#date_created").val();
	    $.ajax({
		    type: "POST",
		    url: "<?php echo base_url(); ?>"+'Reports/document_counter_list',
		    dataType: "JSON",
		    data:{report_level:report_level, doc_type_id:doc_type_id, date_created:date_created, todo:3},
		    success: function(data){
		    	if(data.forwarded){
		          $('#update_row_date').html("Date Forwarded");
		          $('#update_row_name').html("Forwarded By");
		          $('#document_list-title').html("Forwarded Documents");
		          $('#details_box').removeAttr('class');
		          $("#details_box").attr('class', 'box box-danger');
		          let tbody = "", current_loc;
		          $.each(data.forwarded, function(key, val) {
		            var type = val.sub_type != null?val.doc_t+" ( "+val.sub_type+" )":val.doc_t;
		            table.row.add([ val.dtsno, 
		                            val.doc_type, 
		                            // val.doc_details, 
		                            val.fullname, 
		                            val.date_forwarded
		                          ]).draw( false );
		          });
		    	}
	  		}
        }).done(function() {
		        $("#loader").hide();
		    });
   	})

   	$("#acted_list").click(function(e){
	  	e.preventDefault();
			var report_level = $("#report_level").val();
			var doc_type_id = $("#doc_type_id").val();
			var date_created = $("#date_created").val();
	    table.clear().draw();
			$("#loader").show();
	    $.ajax({
		    type: "POST",
		    url: "<?php echo base_url(); ?>"+'Reports/document_counter_list',
		    dataType: "JSON",
		    data:{report_level:report_level, doc_type_id:doc_type_id, date_created:date_created, todo:4},
		    success: function(data){
		        table.clear().draw();
		    	if(data.acted){
		          $('#update_row_date').html("Date Acted");
		          $('#update_row_name').html("Acted By");
		          $('#document_list-title').html("Acted Documents");
		          $('#details_box').removeAttr('class');
		          $("#details_box").attr('class', 'box box-danger');
		          let tbody = "", current_loc;
		          $.each(data.acted, function(key, val) {
		            var type = val.sub_type != null?val.doc_t+" ( "+val.sub_type+" )":val.doc_t;
		            table.row.add([ val.dtsno, 
		                            val.doc_type, 
		                            // val.doc_details, 
		                            val.fullname, 
		                            val.action_time
		                          ]).draw( false );
		          });
		    	}
	  		}
        }).done(function() {
		        $("#loader").hide();
		    });
   	})

    table.on('click', 'tbody tr', function() {
    window.location.href = `<?php echo base_url(); ?>Document/${table.row(this).data()[0]}`;
  });
})
</script>