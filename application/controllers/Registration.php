<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registration extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');		
	}
	
	public function index()
	{
		$this->load->model('Admin_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['links'] = false;
		$this->data['content'] = 'registration/index';
		$this->data['at_list'] = $this->Admin_model->at_list('access_type');
		$this->data['link_list'] = $this->Admin_model->list('link');
		$this->data['positions'] = $this->Admin_model->list(ERDBDTRS.'.positions');
		$this->data['province'] = $this->Admin_model->list(ERDBDTRS.'.refprovince');
		$this->data['official_station'] = $this->Admin_model->list(ERDBDTRS.'.official_station');
		$where = new stdClass();
		$where->unit_parent = 0;
		$this->data['division'] = $this->General_model->list_dynamic(ERDBDTRS.'.divunit',$where);
		$this->data['divunit'] = $this->Admin_model->division();
		$this->load->view('template/public', $this->data);
	}
	
	public function new(){
		$this->load->model('Users_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
		$where = new stdClass();
		$where->fname = $this->input->post('fname');
		$where->lname = $this->input->post('lname');
		$where->mname = $this->input->post('mname');
		$user = $this->General_model->list_dynamic(ERDBDTRS.".users",$where);
		$json = new stdClass();
		if($user == false){
			$userdata = $this->session->userdata('ses_data');
			$data1 = array();
			$data1["fname"] = $this->input->post('fname');
			$data1["lname"] = $this->input->post('lname');
			$data1["mname"] = $this->input->post('mname');
			$data1["middle_initial"] = $this->input->post('middle_initial');
			$data1["suffix"] = $this->input->post('suffix');
			$data1["position"] = $this->input->post('position');
			$data1["division"] = $this->input->post('division');
			$data1["unit"] = $this->input->post('unit');
			$data1["employmentStatus"] = $this->input->post('employmentStatus');
			$data1["bday"] = date( 'Y-m-d', strtotime($this->input->post('bday')) );
			$data1["idnum"] = $this->input->post('idnum');
			$data1["email"] = $this->input->post('email');
			$data1["username"] = $this->input->post('username');
			$data1["is_included"] = $this->input->post('is_included');
			if($this->input->post('password')!=''){
				$data1["password"] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
			}
			$data1["provCode"] = $this->input->post('provCode');
			$data1["citymunCode"] = $this->input->post('citymunCode');
			$data1["brgyCode"] = $this->input->post('brgyCode');
			$data1["province"] = $this->input->post('province');
			$data1["citymun"] = $this->input->post('citymun');
			$data1["brgy"] = $this->input->post('brgy');
			$data1["official_station"] = $this->input->post('official_station');
			
			$data1["access"] = 3;//user
			$data1["privilege"] = 3;//user
			$data1["home_page"] = 17;//dashboard
			$data1["is_disabled"] = 1;//dashboard

			$upload_dir = "assets/images/signature/";
			$file_name = "";
			if (!file_exists($upload_dir)) {
	    		mkdir($upload_dir, 0777, true);  //create directory if not exist
			}
			if ( $this->input->post('action_signature') ) {

					$signed_img = $this->input->post('input_signature_img');
					if ( !strpos($signed_img,"image/png") ) {
						$signed_img = str_replace('data:image/svg+xml;base64,', '', $signed_img);
						$signed_img = str_replace(' ', '+', $signed_img);
						$data1["img_type"] = 'svg+xml';
					} else {
						$signed_img = str_replace('data:image/png;base64,', '', $signed_img);
						$data1["img_type"] = 'image/png';
					}
					
					$data = base64_decode($signed_img);
					$data1["signature"] = $data;
			}

			if ( $this->input->post('action_initial_signature') ) {

					$signed_img = $this->input->post('input_initial_signature_img');
					if ( !strpos($signed_img,"image/png") ) {
						$signed_img = str_replace('data:image/svg+xml;base64,', '', $signed_img);
						$signed_img = str_replace(' ', '+', $signed_img);
						$data1["sign_initial_img_type"] = 'svg+xml';
					} else {
						$signed_img = str_replace('data:image/png;base64,', '', $signed_img);
						$data1["sign_initial_img_type"] = 'image/png';
					}
					
					$data = base64_decode($signed_img);
					$data1["sign_initial"] = $data;
			}

			$uid = $this->General_model->add_data(ERDBDTRS.".users",$data1);

			if(trim($this->input->post('display_pic')) != '') {
				$imagedata = $_POST["display_pic"];
				//add file name
				$imageName = 'user'.$uid.'.jpg';
				//upload image
				if($imagedata != 'data:,'){
					$image_array_1 = explode(";", $imagedata);
					$image_array_2 = explode(",", $image_array_1[1]);
					$imagedata = base64_decode($image_array_2[1]);
					file_put_contents("assets/images/user_photo/".$imageName, $imagedata);
					$this->resizeImage($imageName,"assets/images/user_photo/");
				}
			} 
			$json->error = 0;
			$json->msg = "User details has been submitted for verification.";
		}else{
			$json->msg = "This user is already registered!";
			$json->error = 1;
		}
		echo json_encode($json);
	}
}
