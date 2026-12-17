<?php  
	class Clients_list_model extends CI_Model{		
		var $column_order = array('a.id','a.ticket_number','a.called','a.status','a.priority'); //set column field database for datatable orderable
		var $column_search = array('a.id','a.ticket_number','a.called','a.status','a.priority'); //set column field database for datatable searchable just firstname , lastname , address are searchable
		var $order = array('a.status' => 'ASC','a.ticket_number'=>'ASC','a.priority'=>"DESC"); // default order   

		public function __construct(){
			parent::__construct();
			$this->load->database();
		}
		 
		public function _get_datatables_query(){ 			
			$this->db->from('queues a'); 
			$this->db->select('a.id, a.ticket_number, a.called, a.status, a.priority, a.time_created, ANY_VALUE(c.id) as window_id, a.time_called, b.description as service, ANY_VALUE(IF(qd.olname!="",CONCAT(qd.olname,", ",qd.ofname," ",qd.omname),"")) as owner_fullname, ss.sub_services as sub_service', FALSE); 
			$this->db->join('sub_services ss','ss.id = a.sub_service_id'); 
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->join('queue_details qd','qd.queue_id = a.id'); 
			$i = 0;
			$this->db->where('a.date_created',date("Y-m-d"));
			// $this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			foreach ($this->column_search as $item) { // loop column 
				if($_POST['search']['value']) // if datatable send POST for search
				{
					if($i===0) // first loop
					{
						$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
						$this->db->like($item, $_POST['search']['value']);
					}
					else
					{
						$this->db->or_like($item, $_POST['search']['value']);
					}

					if(count($this->column_search) - 1 == $i) //last loop
						$this->db->group_end(); //close bracket
				}
				$i++;
			}
			$this->db->group_by("a.id");
			$this->db->order_by("a.called", "ASC");
			if(isset($_POST['order'])){ // here order processing
				$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
			} 
			else if(isset($this->order)){
				$order = $this->order;
				foreach($order as $key=>$val){
					$this->db->order_by($key, $val);
				}
			} 
		}  

		function get_datatables(){
			$this->_get_datatables_query(); 
			if($_POST['length'] != -1)
			$this->db->limit($_POST['length'], $_POST['start']); 
			$query = $this->db->get();
			return $query->result();
		}

		function count_filtered(){
			$this->_get_datatables_query();
			$query = $this->db->get();
			return $query->num_rows();
		}

		public function count_all(){
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			$query = $this->db->get();
			return $query->num_rows();
		}  

		public function _get_windows_query(){ 	
			$this->db->select('concat(u.first_name," ",u.last_name) as fullname, a.time as login_time , w.description as window, s.description as service, a.is_logout, a.logout_time'); 
			$this->db->from('log_details a'); 
			$this->db->join('users u','u.uid = a.uid'); 
			$this->db->join('windows w','w.id = u.window_id'); 
			$this->db->join('services s','s.id = w.service_id'); 
			$this->db->where('a.date',date("Y-m-d"));
			$this->db->order_by("is_logout","ASC"); 
		}  

		function get_windows_list(){
			$this->_get_windows_query(); 
			if($_POST['length'] != -1)
			$this->db->limit($_POST['length'], $_POST['start']); 
			$query = $this->db->get();
			return $query->result();
		}

		function count_filtered_windows(){
			$this->_get_windows_query();
			$query = $this->db->get();
			return $query->num_rows();
		}

		public function count_all_windows(){
			$this->db->from('log_details a'); 
			$this->db->select(''); 
			$this->db->join('users u','u.uid = a.uid'); 
			$this->db->join('windows w','w.id = u.window_id'); 
			$this->db->join('services s','s.id = w.service_id'); 
			$this->db->where('a.date',date("Y-m-d"));
			$this->db->where('a.date',date("Y-m-d"));
			// $this->db->order_by("is_logout","ASC"); 
			$query = $this->db->get();
			return $query->num_rows();
		} 
		public function get_clients_today(){
			$this->db->select('a.id, a.priority, a.status, a.called');
			$this->db->from('queues a');
			$i = 0;
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->group_by('a.id');
			return $this->db->get()->result_object();    
		}

		public function get_logs_today(){
			$this->db->select('is_logout');
			$this->db->from('log_details');
			$this->db->where('date',date("Y-m-d"));
			return $this->db->get()->result_object();    
		}

		public function get_last_call(){
			$this->db->select('IF(priority =1,CONCAT("P",ticket_number),ticket_number) as ticket_number');
			$this->db->from('queues');
			$this->db->where('called', 1); 
			// $this->db->where('user_id', $this->session->userdata(SESSION_DATA)->uid); 
			$this->db->where('date_created', date("Y-m-d")); 
			$this->db->order_by('time_called', 'DESC'); 
			$this->db->limit('1'); 
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result[0]; 
			}else{
				return false;
			}
		}

		public function get_uncalled_queue(){
			$this->db->select('*');
			$this->db->from('queues b');
			$this->db->where('status',0);
			$this->db->where('date_created',date("Y-m-d"));
			$this->db->ORDER_BY('id','DESC');
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result; 
			}else{
				return false;
			}
		}

		public function transfer_client(){
			$sub_service_id = $this->input->post("sub_service_id");
			$this->db->where('id', (int) $this->input->post("queue_id")); 
			$this->db->update('queues', ['service_id'=>(int) ($this->input->post("service_id") ?? 0), 
										"sub_service_id"=>($sub_service_id === '' || $sub_service_id === null) ? null : (int) $sub_service_id,
										"window_id"=>0,"user_id"=>0,"called"=>0,"status"=>0
										]); 
			return ($this->db->affected_rows() > 0) ? TRUE : FALSE; 
		}
	}

