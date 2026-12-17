<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		$this->load->model('Dashboard_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
	}

  	public function index(){
 		// $this->load->model('Dashboard_model');
		$this->load->model('Admin_model', '', TRUE);
		// $this->isAllowed();	
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'dashboard/index';
		$this->data['list'] = $this->Admin_model->list('link');
		$this->load->view('template/admin', $this->data);
  	}

	public function push_notif(){
 		$this->load->model('Admin_model');
		$data = $this->Dashboard_model->count_clients();
		echo json_encode($data);
	}

	public function get_chart_data(){
		$data = new stdClass();
		$data->service = $this->Dashboard_model->get_client_per_service();
		$data->window = $this->Dashboard_model->get_client_per_window();
		$data->daily_client_count = $this->Dashboard_model->daily_client_count();
		echo json_encode($data);
	}

}
