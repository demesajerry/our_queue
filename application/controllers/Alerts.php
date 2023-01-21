<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alerts extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		//$this->output->enable_profiler(TRUE);
		$this->load->model('Alert_model', '', TRUE);
	}

	public function check()
	{
		$designation = $this->session->userdata('logged_in')->designation;
		$data = new stdClass();
		if($designation == 8){
			$data->for_signature = $this->Alert_model->view_alert_signed();
			$data->designation = $designation;
		}else{
			$data->for_signature = $this->Alert_model->view_alert();
			$data->designation = $designation;
		}
		echo json_encode($data);
	}

	public function view()
	{
		$this->load->model('Admin_model', '', TRUE);
		$notif = $this->input->post('notif');
		$dtsno = $this->input->post('dtsno');
		$data = new stdClass();
		$data->notif = '0';
		$table='concerned_signatories';
		$where = new stdClass();
		$where->dtsno = $dtsno;
		$this->General_model->update_where($data,$where,$table);
		echo json_encode($dtsno);

	}

}
