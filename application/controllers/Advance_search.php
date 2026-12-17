<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Advance_search extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		$this->load->model('Advance_search_model', '', TRUE);
	}

	public function index()
	{
		$this->isAllowed();	
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'Advance_search/index';
		$this->data['division'] = $this->Admin_model->division();
		$where = new stdClass();
		$where->parent_id = 0;
		$this->data['doc_type'] =  $this->General_model->list_dynamic("doc_type",$where);
		$where_users = new stdClass();
		if( !in_array(1,$this->session->userdata('logged_in')->access)) {
			$where_users->division = $this->session->userdata('logged_in')->div_id;
		}
		$where_users->is_disabled = 0;
		$this->data['users'] =  $this->General_model->list_dynamic(ERDBDTRS.".users",$where_users);
		$this->load->view('template/admin', $this->data);
	}

	public function datatable_list() {
        $list = $this->Advance_search_model->get_list();
        $data = array();
        foreach ($list as $val) {
        	if($val->receiver == ""){
        		$curr_loc = $val->from_unit;
        	}else{
        		$curr_loc = $val->to_unit;
        	}
            $row = array();
            $row[] = $val->dtsno;
            $row[] = $val->creator;
            $row[] = $val->division ." - ". $val->unit;
            $row[] = date("M d, Y",strtotime($val->date_created));
            $row[] = $val->type ." / ". $val->subtype;
            $row[] = $val->doc_details;
            $row[] = $curr_loc;
            $action = "<center>
				            <a href='".base_url()."/Document/{$val->dtsno}' target='_blank' >
				            	<span class='label label-primary' style='font-size:100% !important'>
				            	<i class='fa fa-eye'></i>
				            	</span>
			            	</a>
		            	</center>";
            $row[] = $action;
            $row[] = $val->status;
            $row[] = $val->is_approved;
            $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->Advance_search_model->count_all(),
                        "recordsFiltered" => $this->Advance_search_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}

	public function get_details() {
		$this->load->model('Users_model', '', TRUE);
		$id = $this->input->post('id');
		$result = $this->Signatory_matrix_model->get_details($id);

        echo json_encode($result);
	}

	public function get_ad_signatory(){
		$ad_id = $this->input->post("ad_id");
		$is_region = $this->input->post("is_region");
		$result = $this->Signatory_matrix_model->get_ad_signatory($ad_id, $is_region);
        echo json_encode($result);
	}

}
