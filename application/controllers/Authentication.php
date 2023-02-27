<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Authentication extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('cookie');		
	}
	
	public function index()
	{
		$this->login_page();
	}
	
	public function login_page()
	{
		if(!isset($this->session->userdata['ses_data']))
		{
			if ($this->input->cookie('remember_me')) {
				$this->login_with_token();
			}	
			$this->data['page_title'] = 'Login';
			$this->data['content'] = 'authentication/login';
			$this->data['validation_message'] = '';
			$this->load->view('authentication/login', $this->data); 

		} else {
			$home_page = $this->session->userdata('ses_data')->home_page;
			redirect(site_url($home_page));
		}
	}
	
	public function validate_email()
	{
		$this->load->model('User_login_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
		$email = $this->input->POST('email');
		$this->load->model('Admin_model');
		$data = $this->User_login_model->validate_email($email);
		$json = new stdClass();
		if($data !=0){
			$ucode = random_int(100000, 999999);
			$code = new stdClass();
			$code->uid = $data;
			$code->code = password_hash(TRIM($ucode), PASSWORD_BCRYPT);
			$code->with_expiration = 1;
			$code->datetime_created = date("Y-m-d H:i:s");

			$code_id = $this->General_model->add_data("verification_code",$code);

			$email_data = new stdClass();
			$email_data->to = $this->input->post('email');
			$email_data->subject = "Los Baños E-Boss Forgot Password";
			$email_data->message = "Good day,<br><br>You have succesfully requested to update / change your account password with this email. Please enter the code below to change your password. This code is valid only for 5 minutes.<br><br><h4 style='color:red;'>$ucode</h4>";
			$this->send_email($email_data);
			$json->code_id = $code_id;
		}
		$json->uid = $data;
		$json->start_time = $code->datetime_created;
		echo json_encode($json);
	}
	
	public function update_password()
	{
		$this->load->model('General_model', '', TRUE);
		$uid = $this->input->POST('uid');
		$password = $this->input->POST('password');
		$code_id = $this->input->POST('code_id');
		$code = $this->input->POST('code');
		$where = new stdClass();
		$where->uid = $uid;
		$where->id = $code_id;
		$verify_code = $this->General_model->list_dynamic("verification_code",$where);
		if($verify_code){
			if(password_verify($code, $verify_code[0]->code)){
				$from_time = $verify_code[0]->datetime_created;
				$to_time = date("Y-m-d H:i:s");
				$diff = abs(strtotime($to_time) - strtotime($from_time));
				$interval_sec = round($diff);
				if($interval_sec <= 300){
					$data = new stdClass();
					$data->password = password_hash(TRIM($password), PASSWORD_BCRYPT);
					$where_uid = new stdClass();
					$where_uid->uid = $uid;
					$this->General_model->update_where($data,$where_uid,"users");
					$this->General_model->delete("verification_code",$where);
					$result = 1;
				}else{
					$result = 2;
					$this->General_model->delete("verification_code",$where);
				}
			}else{
				$result = 0;
			}
		}else{
			$result = 0;
		}
		echo json_encode($result);
	}

	public function login()
	{
		$this->load->model('General_model', '', TRUE);
		$message = "Not Validation";
		
		if((trim($this->input->post('username')) != "" && trim($this->input->post('password')) != ""))
		{
			$data = new stdClass();
			$username = $this->input->post('username');
			$password = $this->input->post('password');	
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
							$this->session->sess_regenerate();
							$session_id = session_id();
						     // If the "remember me" checkbox is checked, set a cookie
				            if ($this->input->post('remember_me')) {
				                $cookie_expiration = time() + (30 * 24 * 60 * 60); // Set the cookie expiration to 30 days
				                $token = bin2hex(random_bytes(32));
					            $data = new stdClass();
					            $data->uid = $user_information->uid;
					            $data->session_id = $session_id;
					            $data->token =  password_hash($token, PASSWORD_BCRYPT);
					            $data->expiration = date('Y-m-d H:i:s', $cookie_expiration);
					            $token_id = $this->General_model->add_data("user_token",$data);	
				                setcookie('remember_me', base64_encode($session_id . ':' . $token), $cookie_expiration, '/', $_SERVER['HTTP_HOST'], true, true);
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

	public function login_with_token()
	{
		$this->load->model('General_model', '', TRUE);
		$cookie = base64_decode($this->input->cookie('remember_me'));
        list($session_id, $token) = explode(':', $cookie);
		$this->load->model('User_login_model', '', TRUE);
		// if($captcha==$this->session->userdata('captcha')){
		$user_information = $this->User_login_model->verify_token($session_id);
		if($user_information != false) 
		{

			if(password_verify($token, $user_information->token)){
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
				$this->session->sess_regenerate();
				$new_session_id = session_id();
				$data = new stdClass();
				$data->session_id = $new_session_id;
				$where = new stdClass();
				$where->session_id = $session_id;
				$this->General_model->update_where($data,$where,"user_token");
                setcookie('remember_me', base64_encode($new_session_id . ':' . $token), $cookie_expiration, '/', $_SERVER['HTTP_HOST'], true, true);
				redirect(base_url($user_information->home_page));
			}
		}
	}

	public function logout()
	{
		$this->load->model('General_model', '', TRUE);
		$cookie = base64_decode($this->input->cookie('remember_me'));
  		list($session_id, $token) = explode(':', $cookie);

		$update_data = new stdClass();
		$update_data->force_expire = 1;
		$where = new stdClass();
		$where->session_id = $session_id;
		$this->General_model->update_where($update_data,$where,"user_token");

		$sess_array = array(
		'username' => ''
		);
		setcookie('remember_me', '', date("Y-m-d H:i:s"), '/', $_SERVER['HTTP_HOST'], true, true);
		$this->session->unset_userdata('ses_data', $sess_array);
		$data['message_display'] = '<strong>Info:</strong> Successfully Logout';
		redirect('Authentication');
	}	
}
