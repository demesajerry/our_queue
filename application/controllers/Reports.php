<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		//$this->output->enable_profiler(TRUE);
	}

	public function index()
	{

	}

	public function ratings()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/ratings/index';
		$where = new stdClass();
		$where->unit_parent = 0;
		if( !in_array(1,$this->session->userdata('logged_in')->access)) {
			if($this->session->userdata('logged_in')->unit_id != 43){
				$where->unit_parent = $this->session->userdata('logged_in')->div_id;
			}
		}
		$this->data['division'] = $this->General_model->list_dynamic(ERDBDTRS.'.divunit',$where);
		$where_users = new stdClass();
		$where_users->is_disabled = 0;
		if( !in_array(1,$this->session->userdata('logged_in')->access)) {
			if($this->session->userdata('logged_in')->unit_id != 43){
				$where_users->unit = $this->session->userdata('logged_in')->unit_id;
			}
		}
		$this->data['users'] = $this->General_model->list_dynamic(ERDBDTRS.'.users',$where_users);
		$this->data['display_division'] = 'hide';
		if( in_array(1,$this->session->userdata('logged_in')->access) || in_array(1, $this->session->userdata('logged_in')->access) ) {
			$this->data['display_division'] = '';
		}

		$this->load->view('template/admin', $this->data);
	}	

	public function travel_order()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/travel_order/index';
		$where = new stdClass();
		$where->unit_parent = 0;
		if( !in_array(1,$this->session->userdata('logged_in')->access)) {
			if($this->session->userdata('logged_in')->unit_id != 43){
				$where->unit_parent = $this->session->userdata('logged_in')->div_id;
			}
		}
		$this->data['division'] = $this->General_model->list_dynamic(ERDBDTRS.'.divunit',$where);
		$where_users = new stdClass();
		$where_users->is_disabled = 0;
		if( !in_array(1,$this->session->userdata('logged_in')->access)) {
			if($this->session->userdata('logged_in')->unit_id != 43){
				$where_users->unit = $this->session->userdata('logged_in')->unit_id;
			}
		}
		$this->data['users'] = $this->General_model->list_dynamic(ERDBDTRS.'.users',$where_users);
		$this->data['display_division'] = 'hide';
		if( in_array(1,$this->session->userdata('logged_in')->access) || in_array(1, $this->session->userdata('logged_in')->access) ) {
			$this->data['display_division'] = '';
		}

		$this->load->view('template/admin', $this->data);
	}	

	public function document_counter()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/document_counter/index';
		$where = new stdClass();
		$where->unit_parent = 0;
		$this->data['division'] = $this->General_model->list_dynamic(ERDBDTRS.'.divunit',$where);
		$this->data['doc_type'] = $this->General_model->list('doc_type');
		$this->load->view('template/admin', $this->data);
	}

	public function travel_order_list()
	{
		// dnumber_of_working_hours();
		$requestData = $this->input->post();
		$userdata = $this->session->userdata('ses_data');
		$columns = array( 'first_track.date_created','first_track.dtsno', 'doc_type.doc_t', 'first_track.doc_details', 'details_audit_trail.new_detail', 'details_audit_trail.date_updated','details_audit_trail.updated_by' );

		$searchValue = $requestData['search']['value'];
		$order_column =  $columns[$requestData['order'][0]['column']];
		$order = $requestData['order'][0]['dir'];
		$uid = $requestData['uid'];
		$status = $requestData['status'];
		$daterange = $requestData['daterange'];
		if( in_array(1,$this->session->userdata('logged_in')->access) || in_array(1, $this->session->userdata('logged_in')->access) ) {
			$div_id = $requestData['div_id'];
		} else {
			$div_id = $this->session->userdata('logged_in')->div_id;
		}
		$_recordsTotal = $this->travel_order_query($div_id,$uid,$status,$daterange);
		$recordsTotal = $_recordsTotal->count_all_results();

		$_recordsFiltered = $this->travel_order_query($div_id,$uid,$status,$daterange);

		if (trim($searchValue) != '') {
			$_recordsFiltered->group_start();
			$_recordsFiltered->like('first_track.dtsno', $searchValue );
			$_recordsFiltered->or_like('first_track.doc_details', $searchValue );
			$_recordsFiltered->group_end();
		}

		$recordsFiltered = $_recordsFiltered;

		// $query = $this->cancelled_travel_order_query($div_id);
		$query = $_recordsFiltered;
		$query->order_by($order_column, $order);
		if($requestData['length'] != '-1') {
			$query->limit($requestData['length'], $requestData['start']);
		}

		$result['data'] = $query->get()->result_object();
		$result['draw'] = $requestData['draw'];
		$result['recordsFiltered'] = $this->travel_order_query($div_id,$uid,$status,$daterange)->count_all_results();
		$result['recordsTotal'] = $recordsTotal;
		$this->outputJSON($result);	
	}

	protected function travel_order_query($div_id,$uid,$status,$daterange) {
		$query = $this->db->select('first_track.doc_details, first_track.date_created, first_track.dtsno, doc_type.doc_t, concat(fname," ",lname) as fullname, concat(DATE_FORMAT(to_details.date_from, "%b %d, %Y")," To ",DATE_FORMAT(to_details.date_to, "%b %d, %y")) travel_date, first_track.status, first_track.is_approved, adn.approved_number, concat(div.divunit_abv, " - ", unit.divunit_abv) as divunit')
			->from('first_track')
			->join('doc_type','doc_type.id = first_track.type')
			->join('to_details','to_details.dtsno = first_track.dtsno')
			->join(ERDBDTRS.'.users','users.uid = to_details.uid')
			->join(ERDBDTRS.'.divunit div','users.division = div.divunit_id')
			->join(ERDBDTRS.'.divunit unit','users.unit = unit.divunit_id')
			->join('approved_document_number adn','adn.dtsno = first_track.dtsno','LEFT')
			->where('Type ', 5);	
			if($div_id != "") {
				$query->where('first_track.division', $div_id);
			}
			if($uid != "") {
				$query->where('to_details.uid', $uid);
			}
			if($status != "") {
				if($status == 0){
					$query->where('first_track.status', 0);
					$query->where('first_track.is_approved', 0);
				}
				if($status == 1){
					$query->where('first_track.status', 1);
				}
				if($status == 2){
					$query->where('first_track.status', 0);
					$query->where('first_track.is_approved', 1);
				}
			}
			if($daterange != "") {
				$date = explode(" - ",$daterange);
				$date_from = $date[0];
				$date_to = $date[1];
				$query->where('to_details.date_from >=', $date_from);
				$query->where('to_details.date_from <=', $date_to);
			}
		return $query;
				
	}

	public function stream_lining_for_tev()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/slt/index';

		$where = new stdClass();
		$where->parent_id = 0;
		$this->data['doc_type'] =  $this->General_model->list_dynamic("doc_type",$where);
		$this->load->view('template/admin', $this->data);
	}

	public function stream_lining_for_tev_list() {
		$requestData = $this->input->post();
		$userdata = $this->session->userdata('ses_data');
		$columns = array( 'first_track.date_created','first_track.dtsno', 'doc_type.doc_t');
		
		$searchValue = $requestData['search']['value'];
		$order_column =  $columns[$requestData['order'][0]['column']];
		$order = $requestData['order'][0]['dir'];	

		$_recordsTotal = $this->stream_lining_for_tev_query();
		$recordsTotal = $_recordsTotal->count_all_results();
		$where = '';
		if (trim($requestData['dtsno']) != '') {
			$where = "first_track.dtsno like '%" . $requestData['dtsno'] . "%' AND ";
		}

		if (trim($requestData['doc_type_id']) != '' && $requestData['doc_type_id'] != 0) {
			$where = "first_track.type = '" . $requestData['doc_type_id'] . "' AND ";
		}

		if (trim($requestData['sub_type']) != '' && $requestData['sub_type'] != 0) {
			$where = "first_track.sub_type = '" . $requestData['sub_type'] . "' ";
		}

		$where  = rtrim($where, 'AND ');

		$_recordsFiltered = $this->stream_lining_for_tev_query($where);
		$recordsFiltered = $_recordsFiltered->count_all_results();

		$query = $this->stream_lining_for_tev_query($where);
		$query->order_by($order_column, $order);
		if($requestData['length'] != '-1') {
			$query->limit($requestData['length'], $requestData['start']);
		}

		$result_object = array();
		foreach($query->get()->result_object() as $obj) {

			$this->db->select(' * ')->from('tracker');
			$this->db->where('dtsno', $obj->dtsno);
			$this->db->where_in('to_unit', [19,21]);
			$this->db->group_by('tracker_id');	

			$prev_obj = null;
			$obj->application_date_approved = '';
			foreach ( $this->db->get()->result_object() as $tracker ) {
				if( $prev_obj != null ){
					if( $tracker->to_unit == 19 && $prev_obj->to_unit == 21 ) {
						$obj->application_date_approved = $prev_obj->received_time;
	
						if( !$prev_obj->received_time ){
							var_dump($prev_obj);
						}
						break;
					}
	
				}
				
				$prev_obj = $tracker;
			}

			$date1=date_create( $obj->application_date_approved);
			$date2=date_create( $obj->action_time);

			$r_date_diff =  date_diff($date1,  $date2);

			$r_days = $this->number_of_working_days($obj->application_date_approved,  $obj->action_time);

			$_result_object = $obj;
			$_result_object->number_of_days = $r_days->days ;
			$_result_object->remarks = $r_days->remarks ;
			$number_of_hm = $r_date_diff->format('%h');
			if($number_of_hm > 15) {
				$number_of_hm = $number_of_hm - 15;
			}
			$_result_object->number_of_hm = $number_of_hm;
			$result_object[] = $_result_object;
		}

		$result['data'] = $result_object;
		$result['draw'] = $requestData['draw'];
		$result['recordsFiltered'] = $recordsFiltered;
		$result['recordsTotal'] = $recordsTotal;
		$result['query'] = $this->db->last_query();
		$this->outputJSON($result);	
	} 

	protected function stream_lining_for_tev_query($where = '') {
		$this->db->select(' "ERDB" as name_of_office, 
			CONCAT(users.lname, ", ",  users.fname, " ",  users.middle_initial) as client_name, 
			approved_document_number.approved_number as application_no, 
			ada.ada_no, ada.date_added , 
			first_track.doc_details, first_track.date_created, first_track.dtsno, c.action_time, 
			if(divunit.is_region != 0, divunit.divunit_abv,"ERDB MAIN" ) as center
			')
		   ->from('first_track')
		   ->join('doc_detail','doc_detail.dtsno = first_track.dtsno AND doc_detail.fieldname_id = 9 ')

		   ->join(ERDBDTRS.'.users users','users.uid = doc_detail.value')
		   ->join(ERDBDTRS.'.divunit divunit','divunit.divunit_id = users.division','LEFT')

		   ->join('approved_document_number','approved_document_number.dtsno = first_track.dtsno')
		   ->join('linked_documents','linked_documents.linked_dtsno = first_track.dtsno')
		   ->join('ada','ada.dtsno = linked_documents.linked_to')
		   ->join('tracker c','c.dtsno = linked_documents.linked_to AND c.archive = 1');


		   if( $where != '') {
			   $this->db->where($where);
		   }
		return $this->db->group_by('first_track.dtsno');		
   }


   

	public function time_analysis()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/time_analysis/index';

		$where = new stdClass();
		$where->parent_id = 0;
		$this->data['doc_type'] =  $this->General_model->list_dynamic("doc_type",$where);
		$this->load->view('template/admin', $this->data);
	}

	public function time_analysis_list() {
		// dnumber_of_working_hours();
		$requestData = $this->input->post();
		$userdata = $this->session->userdata('ses_data');
		$columns = array( 'first_track.date_created','first_track.dtsno', 'doc_type.doc_t');
		
		$searchValue = $requestData['search']['value'];
		$order_column =  $columns[$requestData['order'][0]['column']];
		$order = $requestData['order'][0]['dir'];
		// $query = $this->db->select('first_track.doc_details, first_track.date_created, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t');
		// $this->db->from('first_track');
		// $this->db->join('tracker','first_track.dtsno = tracker.dtsno');
		// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
		// $this->db->join('divunit to_unit','to_unit.divunit_id = tracker.to_unit');
		// $this->db->join('divunit from_unit','from_unit.divunit_id = tracker.from_unit');
		// $this->db->join('doc_type','doc_type.id = first_track.type');
		// $this->db->where('first_track.dts_creatorid',$this->session->userdata('logged_in')->userid);
		// $this->db->group_by('first_track.dtsno,tracker.copy_no');		

		$_recordsTotal = $this->time_analysis_query();
		$recordsTotal = $_recordsTotal->count_all_results();
		$where = '';
		if (trim($requestData['dtsno']) != '') {
			$where = "first_track.dtsno like '%" . $requestData['dtsno'] . "%' AND ";
		}

		if (trim($requestData['doc_type_id']) != '' && $requestData['doc_type_id'] != 0) {
			$where = "first_track.type = '" . $requestData['doc_type_id'] . "' AND ";
		}

		if (trim($requestData['sub_type']) != '' && $requestData['sub_type'] != 0) {
			$where = "first_track.sub_type = '" . $requestData['sub_type'] . "' ";
		}

		$where  = rtrim($where, 'AND ');

		$_recordsFiltered = $this->time_analysis_query($where);
		$recordsFiltered = $_recordsFiltered->count_all_results();

		$query = $this->time_analysis_query($where);
		$query->order_by($order_column, $order);
		if($requestData['length'] != '-1') {
			$query->limit($requestData['length'], $requestData['start']);
		}
			
		// $result['data'] = $query->get()->result_object();
		$result_object = array();
		foreach($query->get()->result_object() as $obj) {
			$_result_object = $obj;
			$_result_object->time_analysis = $this->process_time_analysis_data($obj->dtsno);
			$result_object[] = $_result_object;
		}

		$result['data'] = $result_object;
		$result['draw'] = $requestData['draw'];
		$result['recordsFiltered'] = $recordsFiltered;
		$result['recordsTotal'] = $recordsTotal;
		$result['query'] = $this->db->last_query();
		$this->outputJSON($result);

		// $this->db->select('first_track.doc_details, first_track.date_created, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t');
		// $this->db->from('first_track');
		// $this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
		// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
		// $this->db->join('divunit to_unit','to_unit.divunit_id = tracker.to_unit');
		// $this->db->join('divunit from_unit','from_unit.divunit_id = tracker.from_unit');
		// $this->db->join('doc_type','doc_type.id = first_track.type');
		// $this->db->where('first_track.dts_creatorid',$this->session->userdata('logged_in')->userid);
		// $this->db->order_by('first_track.first_trackid','DESC');			
		// $this->db->group_by('first_track.dtsno,tracker.copy_no');			
	}

	public function process_time_analysis_data($dtsno) {
		// $dtsno = $this->input->post('dtsno');

		$this->db->distinct();
		$_data =  $this->db->select(' tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, tracker.archive, tracker.action_time')
			->from('tracker')
			->join('doc_detail','doc_detail.dtsno = tracker.dtsno')
			->join('divunit to_unit','to_unit.divunit_id = tracker.to_unit')
			->where('tracker.dtsno', $dtsno)
			->order_by('tracker.tracker_id', 'asc')
			->get()
			->result_object();

		$data = array();
		foreach($_data as $index => $dt) {
			$_dt = $dt;

			$_dt->recieve_calculated_time = '';
			$_dt->processed_calculated_time = '';
			$today = date('Y-m-d H:i:s');

			//for recieve
			if ($dt->archive == 1 && $index == (count($_data) - 1) && (!$dt->received_time || $dt->received_time == "0000-00-00 00:00:00" )  ) {
				$_dt->recieve_calculated_time = 'Archived';
			} else {
				$red_text = false;

				if ( (!$dt->received_time || $dt->received_time == "0000-00-00 00:00:00" ) ) {
					$red_text = true;
					$received_time = $today;
				} else {
					$received_time = $dt->received_time;
				}

				$date1=date_create($dt->date_forwarded);
				$date2=date_create($received_time);

				$r_date_diff =  date_diff($date1,  $date2);

				
				$r_days = $this->number_of_working_days($dt->date_forwarded, $received_time);
				$recieve_calculated_time_string = $this->process_time_to_string($r_days, $r_date_diff);

				if($red_text) {
					$recieve_calculated_time_string = '<span class="badge bg-red">'.$recieve_calculated_time_string .'</span>';
				} else {
					$recieve_calculated_time_string = '<span class="badge bg-green">'.$recieve_calculated_time_string .'</span>';
				}

				$_dt->recieve_calculated_time = $recieve_calculated_time_string;
			}

			//for process
			if ($dt->archive == 1 && $index == (count($_data) - 1)  ) {
				$_dt->processed_calculated_time = 'Archived';
			} else if ( (!$dt->received_time || $dt->received_time == "0000-00-00 00:00:00" ) &&  (!$dt->action_time || $dt->action_time == "0000-00-00 00:00:00" ) ) {
				$_dt->processed_calculated_time = '<span class="badge bg-yellow">Not yet received</span>';
			} else {
				
				$red_text = false;
				if ( (!$dt->action_time || $dt->action_time == "0000-00-00 00:00:00" ) ) {
					$red_text = true;
					$processed_calculated_time = $today;
				} else {
					$processed_calculated_time = $dt->action_time;
				}

				$date1 = date_create($dt->received_time);
				$date2 = date_create($processed_calculated_time);
				$d_date_diff = date_diff($date1,  $date2);
				$d_days = $this->number_of_working_days($dt->received_time, $processed_calculated_time);

				
				$processed_calculated_time_string = $this->process_time_to_string($d_days, $d_date_diff);

				if($red_text) {
					$processed_calculated_time_string = '<span class="badge bg-red">'.$processed_calculated_time_string .'</span>';
				} else {
					$processed_calculated_time_string = '<span class="badge bg-light-blue">'.$processed_calculated_time_string .'</span>';
				}

				$_dt->processed_calculated_time = $processed_calculated_time_string; 
			}

			$data[] = $_dt;
		}
		return $data;
		
	}

	protected function process_time_to_string($days, $date_diff) {

		
		$r_hours = $date_diff->format('%h:%i:%s');
		$r_days = 0;
		// $r_hours = '00:00:00';

		// $r_days . ' days and ' . $r_hours ;

		$time = array();

		
		if($days > 0) {
			$time[] = $this->time_string($days, 'day');
		}

		$num = $date_diff->format('%h');
		if($num > 0) {
			$number = $date_diff->format('%h');


			if($date_diff->format('%h') > 15) {
				$number = $date_diff->format('%h') - 15;
			}

			$time[] = $this->time_string($number, 'hour');
		}
		$num = $date_diff->format('%i');
		if($num > 0) {
			$time[] = $this->time_string($num, 'minute');
		}
		$num = $date_diff->format('%s');
		if($num > 0) {
			$time[] = $this->time_string($num, 'second');
		}

		$days_string = '';
		foreach ($time as $index => $b) {
			if($index == (count($time) - 1) && $index != 0 ) {
				$days_string .= ' and ';
			}

			if($index != (count($time) - 1) && $index != 0 ) {
				$days_string .= ', ';
			}

			$days_string  .=  $b;
		}

		return $days_string;
	}

	protected function time_string($num, $string) {
		$days_string = '';
		if($num > 0) {
			$days_string .= $num . ' ' . $string ;
			if($num > 1) {
				$days_string .=  's' ;
			} 
		}

		return $days_string;
	}

	protected function time_analysis_query($where = '') {
		 $this->db->select('first_track.doc_details, first_track.date_created, first_track.dtsno, doc_type.doc_t, c.doc_t as sub_type_name')
			->from('first_track')
			->join('doc_detail','doc_detail.dtsno = first_track.dtsno')
			->join('doc_type','doc_type.id = first_track.type')
			->join('doc_type c','c.id = first_track.sub_type','LEFT');
			if( $where != '') {
				$this->db->where($where);
			}
			return $this->db->group_by('first_track.dtsno');		

	}


	protected function number_of_working_days($dated, $today) {
		$this->load->model('Reports_model', '', TRUE);
		$workingDays = [1, 2, 3, 4, 5]; # date format = N (1 = Monday, ...)
		// $holidayDays = ['*-01-01', '*-02-05', '*-02-25', '*-04-09', '*-04-18', '*-04-19', '*-05-01', '*-06-12', '*-06-19', '*-08-26', '*-08-21', '*-11-01', '*-11-30', '*-12-08', '*-12-25', '*-12-30', '*-12-31']; # variable and fixed holidays
		$regular_holiday = ['*-01-01', '*-02-25', '*-05-01', '*-06-12', '*-11-01', '*-11-30', '*-12-08', '*-12-25', '*-12-30', '*-12-31']; # variable and fixed holidays
		$other_holidays = $this->Reports_model->holidays();//non fixed holidays user input
		$dated = new DateTime($dated);
		$today = new DateTime($today);
		$today->modify('-1 day');
		$interval = new DateInterval('P1D');
		$periods = new DatePeriod($dated, $interval, $today);

		$days = 0;
		$w = 0;//no of weekends
		$h = 0;//no of holiays
		$data = new stdClass();
		foreach ($periods as $period) {
			if (!in_array($period->format('N'), $workingDays)){
				$w++;
			 	continue;
			}else if (in_array($period->format('*-m-d'), $regular_holiday)){
				$h++;
			  	continue;
			}else if (in_array($period->format('Y-m-d'), $other_holidays)){
				$h++;
			  	continue;
			}else{
				$days++;
			}
		}
		$weekends = "<label>Weekend/s: $w</label>;";
		$holidays = "<label>Holiday/s: $h</label>;";
		$data->days = $days;
		if($w>0 && $h>0)$data->remarks = $weekends.$holidays;
		if($w>0 && $h==0)$data->remarks = $weekends;
		if($w==0 && $h>0)$data->remarks = $holidays;
		if($w==0 && $h==0)$data->remarks = "";

		return $data;
	}

	public function document_counter_json(){
		$this->load->model('Reports_model', '', TRUE);
		$where = new stdClass();
		$where->report_level = $this->input->post("report_level");
		$where->doc_type_id = $this->input->post("doc_type_id");
		$where->date_created = $this->input->post("date_created");
		$todo = $this->input->post("todo");
		$result = new stdClass();
		foreach($todo as $val){
			if($val == 1){
				$result->created = $this->Reports_model->count_created($where);
			}
			if($val == 2){
				$result->received = $this->Reports_model->count_received($where);
			}
			if($val == 3){
				$result->forwarded = $this->Reports_model->count_forwarded($where);
			}
			if($val == 4){
				$result->acted = $this->Reports_model->count_acted($where);
			}
		}

		$this->outputJSON($result);	
	}

	public function document_counter_list(){
		$this->load->model('Reports_model', '', TRUE);
		$where = new stdClass();
		$where->report_level = $this->input->post("report_level");
		$where->doc_type_id = $this->input->post("doc_type_id");
		$where->date_created = $this->input->post("date_created");
		$todo = $this->input->post("todo");
		$result = new stdClass();
		if($todo == 1){
			$result->created = $this->Reports_model->created_list($where);
		}
		if($todo == 2){
			$result->received = $this->Reports_model->received_list($where);
		}
		if($todo == 3){
			$result->forwarded = $this->Reports_model->forwarded_list($where);
		}
		if($todo == 4){
			$result->acted = $this->Reports_model->acted_list($where);
		}

		$this->outputJSON($result);	
	}

	public function ratings_ajax(){
		$this->load->model('Reports_model', '', TRUE);
		$where = new stdClass();
		if($this->input->post("date_created")){
		$date_created = explode(" - ",$this->input->post("date_created"));
		$where->from = $date_created[0];
		$where->to = $date_created[1];
		}

		$result = $this->Reports_model->ratings($where);
		$data = new stdClass();
		foreach($result as $key=>$val){
			$start = new DateTime($val->received_time);
			$end = new DateTime($val->action_time);
			// otherwise the  end date is excluded (bug?)
			$end->modify('+1 day');

			$interval = $end->diff($start);

			// total days
			$days = $interval->days-1;
			$hours = $interval->h;
			$minutes = $interval->i;

			// create an iterateable period of date (P1D equates to 1 day)
			$period = new DatePeriod($start, new DateInterval('P1D'), $end);

			// best stored as array, so you can add more than one
			$holidays = $this->Reports_model->holidays();
			$regular_holiday = ['*-01-01', '*-02-25', '*-05-01', '*-06-12', '*-11-01', '*-11-30', '*-12-08', '*-12-25', '*-12-30', '*-12-31']; # variable and fixed holidays
			foreach($period as $dt) {
			    $curr = $dt->format('D');

			    // substract if Saturday or Sunday
			    if ($curr == 'Sat' || $curr == 'Sun') {
			        $days--;
			    }
			    // (optional) for the updated question
			    elseif (in_array($dt->format('Y-m-d'), $holidays)) {
			        $days--;
			    }
			    elseif (in_array($dt->format('*-m-d'), $regular_holiday)) {
			        $days--;
			    }
			}
			$result[$key]->date_diff = $days."Day/s<br>".$hours."Hour/s<br>".$minutes."Minute/s";
		}
		$data->result = $result;
		$this->outputJSON($data);	
	}

}
