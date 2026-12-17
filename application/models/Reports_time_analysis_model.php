<?php
	class Reports_time_analysis_model extends CI_Model
	{

		var $column_search = array('a.certififcation', 'b.sub_services', 'c.description'); //set column field database for datatable searchable 

		public function __construct()
		{
			parent::__construct();
		}
		public function _get_datatables_query(){
			$this->db->join("services b","a.service_id = b.id","LEFT");
			$this->db->join("sub_services c","a.sub_service_id = c.id","LEFT");
			$this->db->join("queue_details_cert d","a.id = d.queue_id","LEFT");
			$this->db->join("queue_details_dps e","a.id = e.queue_id","LEFT");
			$this->db->join("certifications dd","d.c_id = dd.id","LEFT");
			$this->db->join("dps_services ee","e.ds_id = ee.id","LEFT");
			$this->db->join("users f","a.user_id = f.uid","LEFT");
	        $i=0;
	        if($this->input->post("service_id")){
	        	$this->db->WHERE("a.service_id",$this->input->post("service_id"));
	        }
	        if($this->input->post("sub_service_id")){
	        	$this->db->WHERE("a.sub_service_id",$this->input->post("sub_service_id"));
	        }
	        if($this->input->post("queue_date")){
	        	$date = explode(" - ",$this->input->post("queue_date"));
	        	$date_from_timestamp = strtotime($date[0]);
				$date_from = date("Y-m-d", $date_from_timestamp);
	        	$date_to_timestamp = strtotime($date[1]);
				$date_to = date("Y-m-d", $date_to_timestamp);

	        	$this->db->WHERE('date_created >=', $date_from);
				$this->db->WHERE('date_created <=', $date_to);
	        }
		}

		public function get_list(){
			$this->db->select('
			    a.*, 
			    b.description as service, 
			    c.sub_services as sub_service, 
			    TIME_FORMAT(a.time_created, "%h:%i:%s %p") AS time_created,
			    TIME_FORMAT(a.time_called, "%h:%i:%s %p") AS time_called,
			    TIME_FORMAT(a.time_last_called, "%h:%i:%s %p") AS time_last_called,
			    TIME_FORMAT(a.time_finished, "%h:%i:%s %p") AS time_finished,
			    CASE 
			        WHEN COUNT(d.id) > 0 THEN GROUP_CONCAT("•", dd.certification SEPARATOR "<HR>") 
			        WHEN COUNT(e.id) > 0 THEN GROUP_CONCAT("•", ee.service SEPARATOR "<HR>") 
			        ELSE ""
			    END AS s_service,
			    CONCAT(
			        IF(HOUR(
			            TIMEDIFF(a.time_called, 
			                CASE 
			                    WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			                    ELSE a.time_created
			                END)
			            ) > 0, CONCAT(FLOOR(TIME_TO_SEC(
			                TIMEDIFF(a.time_called, 
			                    CASE 
			                        WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			                        ELSE a.time_created
			                    END)
			                ) / 3600), "H "), ""),
			        IF(MINUTE(
			            TIMEDIFF(a.time_called, 
			                CASE 
			                    WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			                    ELSE a.time_created
			                END)
			            ) > 0, CONCAT(FLOOR(MOD(TIME_TO_SEC(
			                TIMEDIFF(a.time_called, 
			                    CASE 
			                        WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			                        ELSE a.time_created
			                    END)
			                ), 3600) / 60), "M "), ""),
			        IF(SECOND(
			            TIMEDIFF(a.time_called, 
			                CASE 
			                    WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			                    ELSE a.time_created
			                END)
			            ) > 0, CONCAT(ROUND(MOD(TIME_TO_SEC(
			                TIMEDIFF(a.time_called, 
			                    CASE 
			                        WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			                        ELSE a.time_created
			                    END)
			                ), 60)), "Sec"), "")
			    ) AS waiting_time,
			    CONCAT(
			        IF(HOUR(TIMEDIFF(a.time_finished, a.time_last_called)) > 0, CONCAT(FLOOR(TIME_TO_SEC(TIMEDIFF(a.time_finished, a.time_last_called)) / 3600), "H "), ""),
			        IF(MINUTE(TIMEDIFF(a.time_finished, a.time_last_called)) > 0, CONCAT(FLOOR(MOD(TIME_TO_SEC(TIMEDIFF(a.time_finished, a.time_last_called)), 3600) / 60), "M "), ""),
			        IF(SECOND(TIMEDIFF(a.time_finished, a.time_last_called)) > 0, CONCAT(ROUND(MOD(TIME_TO_SEC(TIMEDIFF(a.time_finished, a.time_last_called)), 60)), "Sec"), "")
			    ) AS service_time,
			    TIMEDIFF(a.time_called, 
			        CASE 
			            WHEN TIME(a.time_created) < "08:00:00" THEN "08:00:00"
			            ELSE a.time_created
			        END
			    ) AS waiting_time_stat,
			    TIMEDIFF(a.time_finished, a.time_last_called) AS service_time_stat,
			    CONCAT(f.first_name, " ", f.last_name) as served_by
			');

			$this->db->from('queues a');
			$this->_get_datatables_query();
			$this->db->GROUP_BY("a.id");
			return $this->db->get()->result_object(); 
		}

		public function hourly_data(){
			$this->db->select("ANY_VALUE(DATE_FORMAT(a.time_created, '%l%p')) AS hour_created, 
                   COUNT(*) AS count, DATE_FORMAT(a.date_created, '%M %d, %y') as date_created", FALSE);
			$this->db->from('queues a');
	        $this->_get_datatables_query();
	    	// $this->db->get();
	    	// echo $this->db->last_query();
	    	// exit();
	        $this->db->GROUP_BY("a.date_created, DATE_FORMAT(a.time_created, '%H')");
			return $this->db->get()->result_object(); 
		}

		public function total_hourly_data(){
			$this->db->select("ANY_VALUE(DATE_FORMAT(a.time_created, '%l%p')) AS hour_time, 
                   COUNT(*) AS total", FALSE);
			$this->db->from('queues a');
	        $this->_get_datatables_query();
	    	// $this->db->get();
	    	// echo $this->db->last_query();
	    	// exit();
	        $this->db->GROUP_BY("DATE_FORMAT(a.time_created, '%H')");
			return $this->db->get()->result_object(); 
		}

		public function count_filtered(){
			$this->db->select('COUNT(*)');
			$this->db->from('queues a');
	        $this->_get_datatables_query();
			return $this->db->count_all_results();
		}

		public function count_all(){
			$this->db->select('count(*)');
			$this->db->from('queues');
			return $this->db->count_all_results();
		}
	}

