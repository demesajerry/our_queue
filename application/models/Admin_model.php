<?php
	class Admin_model extends CI_Model
	{
		public function __construct()
		{
			parent::__construct();
		}

		public function list($table){
			$this->db->select('*');
			$this->db->from($table);
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function list_admin($table){
			$this->db->select('*');
			$this->db->from($table);
			if(!in_array('1', $this->session->userdata(SESSION_DATA)->access)){
				$this->db->WHERE('id',$this->session->userdata(SESSION_DATA)->service_id);
			}
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function division(){
			$this->db->select('*');
			$this->db->from(ERDBDTRS.'.divunit');
			$this->db->where('unit_parent','0');
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function unit_list(){
			$this->db->select('*');
			$this->db->from(ERDBDTRS.'.divunit');
			$this->db->where('unit_parent !=','0');
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function at_list($table){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where('status',0);
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function search_list($table,$where,$where_clause){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where($where_clause,$where);
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function category_list(){
			$this->db->select('*');
			$this->db->from('category');
			return $this->db->get()->result_object(); 
		}

		public function add($data,$table){
			$this->db->insert($table, $data);
			$insert_id = $this->db->insert_id();
			// echo $this->db->last_query();
			// exit();
   			return  $insert_id;
		}

		public function edit($data,$id,$table,$id_name){
			$this->db->where($id_name, $id); 
			$this->db->update($table, $data); 
			//echo $this->db->last_query();
		}

		public function delete($id,$table_id,$table){
			$this->db->where($table_id,$id);
			$this->db->delete($table); 
		}

		public function access_list($at_id){
			$this->db->select('a.*, b.link ');
			$this->db->from('access a');
			$this->db->join('link b','b.link_id = a.link_id');
			$this->db->where('a.at_id',$at_id);
			$this->db->order_by('a.a_id','DESC');
			$query = $this->db->get('');
			$result = $query->result();
			//echo $this->db->last_query();

			return $result; 
		}

		public function links_list($search,$at_id){
			$this->db->select('a.*');
			$this->db->from('link a');
			if($at_id!=''){
			$this->db->join('(select at_id, link_id from access where at_id = '.$at_id.') b','b.link_id = a.link_id', 'left');
			$this->db->where('b.at_id IS NULL');
			}
			if($search!=''){
				$this->db->like('link',$search);
			}
			$this->db->limit('20');
			$query = $this->db->get('');
			$result = $query->result();
			//echo $this->db->last_query();

			return $result; 
		}


	    public function check($data,$table){
	        $this->db->select("count(*) as num");
	        $this->db->from($table);  
			foreach($data as $key=>$val){
	        	$this->db->where($key,$val);  
			}
			$query = $this->db->get();
			//echo $this->db->last_query();

			return $query->row()->num;
		}

		public function checker($where,$table){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where($table,$where);
			$query = $this->db->get('');
			//echo $this->db->last_query();
			$num = $query->num_rows();
			return $num;
		}

		public function sub_services(){
			$this->db->select('a.*, b.description as parent_service, b.id as parent_id');
			$this->db->from("sub_services a");
			$this->db->join("services b","b.id=a.service_id",'LEFT');
			if(!in_array('1', $this->session->userdata(SESSION_DATA)->access)){
				$this->db->WHERE('b.id',$this->session->userdata(SESSION_DATA)->service_id);
			}
			// $this->db->group_by("a.divunit_id");
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function windows_list(){
			$this->db->select('a.*, b.description as service');
			$this->db->from('windows a');
			$this->db->join('services b','b.id = a.service_id');
			//$query = $this->db->get('');
			//echo $this->db->last_query();
			return $this->db->get()->result_object(); 
		}
		
		public function check_col($where,$table, $col){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where($col,$where);
			$query = $this->db->get('');
			//echo $this->db->last_query();
			$num = $query->num_rows();
			return $num;
		}
	}

