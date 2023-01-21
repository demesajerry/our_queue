<?php
	class Users_model extends CI_Model
	{

		var $column_search = array('fname','lname','mname','concat(lname,", ",fname," ",mname)','concat(lname," ",fname," ",mname)','concat(fname,", ",mname," ",lname)'); //set column field database for datatable searchable 

		public function __construct()
		{
			parent::__construct();
		}

		public function add_users($data,$table){		
			$this->db->insert($table, $data); 
			$insert_id = $this->db->insert_id();
		   return  $insert_id;		
		}

		public function _get_datatables_query(){
			$this->db->join(ERDBDTRS.'.divunit b', "b.divunit_id = a.division","LEFT");
			$this->db->join(ERDBDTRS.'.divunit c', "c.divunit_id = a.unit","LEFT");
			if($this->input->post("div_id")){
            	$this->db->where("a.division", $this->input->post("div_id"));
			}
			if($this->input->post("privilege")){
            	$this->db->LIKE("a.privilege", $this->input->post("privilege"));
			}
			if(array_intersect($this->session->userdata('logged_in')->privilege,[3,5,6])){
            	$this->db->where("a.uid",$this->session->userdata('logged_in')->uid);
			}
	        $i=0;
	        foreach ($this->column_search as $item) // loop column 
	        {
	        	$search = explode(' ', $_POST['search']['value']);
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
		}

		public function get_users_list(){
			$this->db->select('a.*, b.divunit_abv as div_abv, c.divunit_abv as unit_abv');
			$this->db->from(ERDBDTRS.'.users a');
	        $this->_get_datatables_query();
	        if($_POST['length'] != -1)
	        $this->db->limit($_POST['length'], $_POST['start']);
	    
			return $this->db->get()->result_object(); 
		}

		public function count_all(){
			$this->db->select('count(*)');
			$this->db->from(ERDBDTRS.'.users a');
	        $this->_get_datatables_query();
			return $this->db->count_all_results();
		}

		public function edit_users($data,$uid){
			$this->db->where('uid', $uid); 
			$this->db->update(ERDBDTRS.'.users', $data); 
			//echo $this->db->last_query();exit();
		}

		public function users_details_json($uid){
		$query = $this->db->select("uid, userid, idnum, fname, lname, mname, middle_initial, suffix, item_code_id, position, division, unit, employmentStatus, bday, address, email, username, userdp, privilege, access, home_page, IF(signature IS NULL OR signature = '', 0, 1) AS has_signed, 
		IF(sign_initial IS NULL OR sign_initial = '', 0, 1) AS has_initial_signed, provCode, citymunCode, brgyCode, province, citymun, brgy,official_station, bank_acc_no, is_included, is_disabled")
		->from(ERDBDTRS . '.users')
		->where('uid',$uid)
		->get();
		return $query->row();
		}
	}
?>

