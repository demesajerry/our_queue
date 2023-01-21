<?php
	class Alert_model extends CI_Model
	{
		public function __construct()
		{
			parent::__construct();
		}

		public function view_alert(){
			$this->db->select('*');
			$this->db->from('concerned_signatories');
			$this->db->where('is_for_signature','1');
			$this->db->where('is_signed','0');
			$this->db->where('uid',$this->session->userdata('logged_in')->uid);
			$this->db->group_by('dtsno');
			//$this->db->where('notif','1');
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function view_alert_signed(){
			$this->db->select('a.*');
			$this->db->from('concerned_signatories a');
			$this->db->join('(select * from tracker order by tracker_id DESC) b',"a.dtsno = b.dtsno");
			$this->db->where('a.is_signed','1');
			$this->db->where('a.signatory_unit_id',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('b.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('b.actioner',"");
			$this->db->group_by('dtsno');
			// $this->db->where('notif','2');
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}


	}
?>

