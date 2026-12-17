<?php
	class Display_model extends CI_Model
	{
		public function __construct()
		{
			parent::__construct();
		}

		public function get_counters($deptid){
			$this->db->select('a.*,b.servicedeptid');
			$this->db->from('counters a');
			$this->db->join('services b','b.serviceid = a.assignedservice','INNER');
			$this->db->join('departments c','c.deptid = b.servicedeptid','INNER');
			$this->db->where("c.deptid",$deptid);
			$this->db->where("a.counterstatus","1");
			// $query = $this->db->get('');
			// $result = $query->result();
			// echo $this->db->last_query();
			// exit();
			return $this->db->get()->result_object(); 
		}

		public function serving_now($deptid){
			$this->db->select('a.*, b.countername');
			$this->db->from('queues a');
			$this->db->join('counters b',"b.counterid = a.counterid");
			$this->db->where("a.called","1");
			$this->db->where("a.served","0");
			$this->db->where("a.deptid",$deptid);
			$this->db->order_by("queueid",'desc');
			$query = $this->db->get('');
			$result = $query->result();
			$data = new stdClass();
			if(count($result)!=0){
				$data->result = $result;
				$data->status = true;
				return $data; 
			}
			else{
				$data->status = false;
				return $data;
			}		
		}

		public function get_last_queue(){
			$this->db->select('q.*, IF(q.priority = 1, CONCAT("P", q.ticket_number), q.ticket_number) as ticket_number');
			$this->db->from('queues q');
			$this->db->join('(SELECT MAX(id) as id FROM queues WHERE date_created = "'.date("Y-m-d").'" AND called = 1 GROUP BY window_id) subquery', 'q.id = subquery.id', 'inner');
			$this->db->where("q.date_created", date("Y-m-d"));
			$this->db->where("q.called", "1");
			$query = $this->db->get();
			$result = $query->result();
			return $result;		
		}
	}

