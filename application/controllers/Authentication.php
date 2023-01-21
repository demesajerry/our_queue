<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Authentication extends MY_Controller {

	public function __construct() {
		parent::__construct();
			
	}
	
	public function index()
	{
		$this->login_page();
	}
	
	public function login_page()
	{
		if(!isset($this->session->userdata['logged_in']))
		{
			$this->data['page_title'] = 'Login';
			$this->data['validation_message'] = '';
			$this->load->view('authentication/loginv2', $this->data);
		} else {

			$home_page = $this->session->userdata('logged_in')->home_page;
			redirect(site_url($home_page));
		}
	}

	public function login()
	{
		$message = "Not Validation";
		
		if(trim($this->input->post('username')) != "" && trim($this->input->post('password')) != "")
		{
			$data = new stdClass();
			$username = $this->input->post('username');
			$password = $this->input->post('password');	
			$log_type = $this->input->post('log_type');	
			// $captcha = $this->input->post('captcha');	
			// $long = $this->input->post('long');
			// $lat = $this->input->post('lat');	
			$this->load->model('User_login_model', '', TRUE);
			// if($captcha==$this->session->userdata('captcha')){
				$user_information = $this->User_login_model->verify($username);
				
				if($user_information != false) 
				{
					if($user_information->is_disabled == 0){
						if(password_verify($password, $user_information->password)){
							$sessiondata = new stdClass();
							$sessiondata->uid = $user_information->uid;
							$sessiondata->username = $user_information->username;
							$sessiondata->fullname = strtoupper($user_information->first_name." ".$user_information->last_name);
							$sessiondata->first_name = $user_information->first_name;
							$sessiondata->middle_name = $user_information->middle_name;
							$sessiondata->last_name = $user_information->last_name;
							$sessiondata->access = explode(",", $user_information->access);
							$sessiondata->home_page = $user_information->home_page;
							$links = $this->User_login_model->get_links($sessiondata->access);
							//$array[]->link to $Link[] (multidimension to single)
							$sessiondata->links_label = array_column($links, 'label');
							$sessiondata->links = array_column($links, 'link');
							$this->session->set_userdata('ses_data', $sessiondata);
							if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
							    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
							} else {
							    $ip = $_SERVER['REMOTE_ADDR'];
							}
							$data->message = "Completed";
							$data->home_page = $sessiondata->home_page;
						}else{
							$data->message = "Incorrect Password.";
						}
					}else{
						$data->message = "User is disabled or not yet verified by the administrator. For clarification please contact the MIS.";
					}
				}
				else
				{
					$data->message = "Username not found.";
				}	
			// }else{
			// 		$data->message = "Incorrect Captcha!";
			// }				
		} 
		else 
		{
			$data->message = "Please enter correct values";					
		}	
		output_to_json($this, $data);	
	}	


	public function logout()
	{
		$sess_array = array(
		'username' => ''
		);
		$this->session->unset_userdata('logged_in', $sess_array);
		$data['message_display'] = '<strong>Info:</strong> Successfully Logout';
		redirect('Authentication');
	}	
}
