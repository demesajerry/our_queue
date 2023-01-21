<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class General extends MY_Controller {

	public function __construct() {
		parent::__construct();
		//$this->isLogin();
	}

	public function add()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$data = new stdClass();
		$data->{$table} = $this->input->post('new_item');
		$jsondata = new stdClass();
		$check = $this->Admin_model->checker($data->{$table},$table);
		if($check == 0){
			$jsondata->id = $this->admin_model->add($data,$table);
		}
		else{
			$jsondata->id = '0';
		}
		$jsondata->new_item = $this->input->post('new_item');
		$jsondata->table = $this->input->post('table');

		header('Content-Type: application/json');
		echo json_encode( $jsondata );
	}

	public function get_citymun_list()
	{
		$this->load->model('General_model', '', TRUE);
		$provCode = $this->input->POST('provCode');
		$where = new stdClass();
		$where->provCode = $provCode;
		$list = $this->General_model->list_dynamic(ERDBDTRS.".refcitymun",$where);
		echo json_encode($list);
	}

	public function get_brgy_list()
	{
		$this->load->model('General_model', '', TRUE);
		$citymunCode = $this->input->POST('citymunCode');
		$where = new stdClass();
		$where->citymunCode = $citymunCode;
		$list = $this->General_model->list_dynamic(ERDBDTRS.".refbrgy",$where);
		echo json_encode($list);
	}

    public function get_clients()
	{
		$search = $this->input->POST('search');
		$group_id = $this->input->POST('group_id');
		$this->load->model('General_model');
		$data = $this->General_model->client_list($search,$group_id);
		echo json_encode($data);
	} 

	public function captcha_generator(){
		$random_alpha = md5(rand());
		$captcha_code = substr($random_alpha, 0, 6);
		$this->session->set_userdata('captcha', $captcha_code);
		$target_layer = imagecreatetruecolor(70,30);
		$captcha_background = imagecolorallocate($target_layer, 255, 160, 119);
		imagefill($target_layer,0,0,$captcha_background);
		$captcha_text_color = imagecolorallocate($target_layer, 0, 0, 0);
		imagestring($target_layer, 5, 5, 5, $captcha_code, $captcha_text_color);
		header("Content-type: image/jpeg");
		imagejpeg($target_layer);
	}

	public function generate_barcode($code)
    {
        //load library
        $this->load->library('zend');
        //load in folder Zend
        $this->zend->load('Zend/Barcode');
        //generate barcode
		$barcodeOptions = array(
		    'text' => $code, 
		    'barHeight'=> 25,
		    'imageType'=>'jpg'
		    //'factor'=>1.3,
		);
        Zend_Barcode::render('code128', 'image', $barcodeOptions, array());
		// $this->print_barcode_pdf($code);
    }

    public function update(){
		$this->load->model('General_model', '', TRUE);
    	$data = $this->input->post();
    	$update_data = new stdClass();
    	foreach($data as $key=>$val){
    		if($key != "table_name" && $key != "id" )
    		$update_data->{$key} = $val;
    	}
    	$where = new stdClass();
    	$where->id = $this->input->post("id");
    	$table = $this->input->post("table_name");
    	$result = $this->General_model->update_where($update_data,$where,$table);
    	echo json_encode($result);
    }

	public function verify_password(){
		$this->load->model('General_model', '', TRUE);
		$password = $this->input->post("password");
		$where = new stdClass();
		$where->uid = $this->session->userdata('logged_in')->uid;
		$user_information = $this->General_model->list_dynamic(ERDBDTRS.".users",$where)[0];
		$result = new stdClass();
		if(password_verify($password, $user_information->password)){
			$result->error = 0;
			$this->session->set_flashdata('success_message', "Linked DV has been deleted!");		
		}else{
			$result->error = 1;
		}

		echo json_encode($result);
	}

	public function update_font_size(){
		$this->load->model('General_model', '', TRUE);
		$font_size = $this->input->post("font_size");
		$this->session->set_userdata('font_size', $font_size);
		$update_data = new stdClass();
		$update_data->font_size = $font_size;
		$where = new stdClass();
		$where->uid = $this->session->userdata("logged_in")->uid;
		$this->General_model->update_where($update_data,$where,ERDBDTRS.".users");
		echo json_encode($this->session->userdata('font_size'));
	}

}
