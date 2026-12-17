<?php
	class Dashboard_model extends CI_Model
	{
		public function __construct()
		{
			parent::__construct();
		}

		public function count_clients(){
			$this->db->select('COUNT(id) as num, service_id');
			$this->db->from('queues');
			$this->db->group_by('service_id');
			return $this->db->get()->result_object(); 
		}

		public function get_client_per_service(){
			$this->db->select('COUNT(a.id) as data, b.description as label, b.hex_color');
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id','RIGHT');
			$this->db->group_by('b.id');
			return $this->db->get()->result_object(); 
		}

		public function get_client_per_window(){
			$this->db->select('COUNT(a.id) as data,CONCAT("Window ",c.description) as label, c.hex_color');
			$this->db->from('queues a');
			$this->db->join('windows c','c.id = a.window_id','RIGHT');
			$this->db->group_by('c.id');
			return $this->db->get()->result_object(); 
		}

		public function daily_client_count(){
		    $service_id = $this->db->select('id, description, hex_color')->WHERE("status",0)->get('services')->result_object();

			$this->db->select('a.date_created AS date_created, COUNT(a.id) as total_today');
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id','LEFT');
			$this->db->where('a.date_created >=', date('Y-m-01'));
			$this->db->where('a.date_created <=', date('Y-m-t'));

			// Dynamically generate columns for each service_id and compare them
			foreach($service_id as $key=>$val){	
			    $this->db->select("SUM((CASE WHEN a.service_id = $val->id THEN 1 ELSE 0 END)) AS data$val->id", FALSE);
			}

			$this->db->group_by('a.date_created');
			$this->db->order_by('a.date_created');
			$query = $this->db->get();
			$queuesResult = $query->result_array();

			// Get the first day and last day of the current month
			$firstDayOfMonth = date('Y-m-01');
			$lastDayOfMonth = date('Y-m-t');

			// Generate an array of all days in the current month
			$daysOfMonth = [];
			$currentDate = $firstDayOfMonth;
			while ($currentDate <= $lastDayOfMonth) {
			    $daysOfMonth[] = $currentDate;
			    $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
			}

			// Create an associative array with day_of_month as keys
			$queuesPerDay = [];
			foreach ($queuesResult as $row) {
			    $queuesPerDay[$row['date_created']] = $row;
			}

			// initialize data array
			$data = [];
			foreach ($daysOfMonth as $key=>$day) {
				//add date to the array
				$data[$key]["date"] = date(("M d, Y"),strtotime($day));
				if(isset($queuesPerDay[$day])){
					$data[$key]["total_today"] = $queuesPerDay[$day]["total_today"];
				}else{
					$data[$key]["total_today"] = 0;
				}
				foreach($service_id as $skey=>$val){	
					if(isset($queuesPerDay[$day])){
						if(isset($queuesPerDay[$day]["data$val->id"])){
							$data[$key]["services"][] = ["label"=>$val->description, "data"=>$queuesPerDay[$day]["data$val->id"], "service_id"=>$val->id, "hex_color"=>$val->hex_color];
						}else{
							$data[$key]["services"][] = ["label"=>$val->description, "data"=>0, "service_id"=>$val->id, "hex_color"=>$val->hex_color];
						}
					}else{
						$data[$key]["services"][] = ["label"=>$val->description, "data"=>0, "service_id"=>$val->id, "hex_color"=>$val->hex_color];
					}
				}
			}
			return $data; 
		}
	}

