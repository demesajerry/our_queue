<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct() {
		parent::__construct();
		// $this->isLogin();
		$this->load->model('Dashboard_model', '', TRUE);
	}

  	public function index(){
 		// $this->load->model('Dashboard_model');
 		
		// $this->isAllowed();	
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'dashboard/index';
		$this->load->view('template/admin', $this->data);
  	}
}
