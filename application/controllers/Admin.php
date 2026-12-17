<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
	}

	public function add()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$data = array();
		$data[$table] = (string) ($this->input->post('dbval') ?? '');
		$data["status"] = (int) ($this->input->post('status') ?? 0);
		$id = $this->input->post('id');
		if($id == ""){
			$check = $this->Admin_model->checker($data[$table],$table);
			if($check == 0){
				$this->Admin_model->add($data,$table);
				$this->session->set_flashdata('message', "Data has been added to the list!");
				$this->session->set_flashdata('todo', "success");
			}
			else{
				$this->session->set_flashdata('message', "Duplicate Entry! Cannot add Data!");
				$this->session->set_flashdata('todo', "warning");
			}			
			
		}
		else{
			$this->Admin_model->edit($data,$id,$table,$id_name);
			$this->session->set_flashdata('message', 'Data has been updated!');
			$this->session->set_flashdata('todo', "info");
		}
		redirect(site_url("Admin/".$table));
	}

	public function add_all()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$data = array();
		$data[$table] = (string) ($this->input->post('dbval') ?? '');
		$id = $this->input->post('id');
		$int_cols = ['service_id', 'status', 'with_sub_selection', 'max_selection', 'is_api', 'parent_id', 'multiple', 'arrangement', 'college_id', 'is_active', 'is_external'];
		foreach($this->input->post() as $key=>$val){
			if(!in_array($key,["table","id_name",'dbval',$id_name])){
				if(in_array($key,$int_cols)){
					$data["$key"] = ($val === '' || $val === null) ? 0 : (int) $val;
				}else{
					$data["$key"] = ($val === null) ? '' : $val;
				}
			}
		}
		if($id == ""){
			$check = $this->Admin_model->checker($data[$table],$table);
			if($check == 0){
				$this->Admin_model->add($data,$table);
				$this->session->set_flashdata('message', "Data has been added to the list!");
				$this->session->set_flashdata('todo', "success");
			}
			else{
				$this->session->set_flashdata('message', "Duplicate Entry! Cannot add Data!");
				$this->session->set_flashdata('todo', "warning");
			}			
			
		}
		else{
			$this->Admin_model->edit($data,$id,$table,$id_name);
			$this->session->set_flashdata('message', 'Data has been updated!');
			$this->session->set_flashdata('todo', "info");
		}
		redirect(site_url("Admin/".$table));
	}

	public function add_link()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$data = array();
		$data[$table] = (string) ($this->input->post('dbval') ?? '');
		$data["status"] = (int) ($this->input->post('status') ?? 0);
		$data["icon"] = (string) ($this->input->post('icon') ?? '');
		$data["label"] = (string) ($this->input->post('label') ?? '');
		$data["multiple"] = (int) ($this->input->post('multiple') ?? 0);
		$data["parent_id"] = (int) ($this->input->post('parent_id') ?? 0);
		$data["arrangement"] = (int) ($this->input->post('arrangement') ?? 0);
		$id = $this->input->post('id');
		if($id == ""){
			$check = $this->Admin_model->checker($data[$table],$table);
			if($check == 0){
				$this->Admin_model->add($data,$table);
				$this->session->set_flashdata('message', "Data has been added to the list!");
				$this->session->set_flashdata('todo', "success");
			}
			else{
				$this->session->set_flashdata('message', "Duplicate Entry! Cannot add Data!");
				$this->session->set_flashdata('todo', "warning");
			}			
			
		}
		else{
			$this->Admin_model->edit($data,$id,$table,$id_name);
				$this->session->set_flashdata('message', 'Data has been updated!');
				$this->session->set_flashdata('todo', "info");
		}

		redirect(site_url("Admin/".$table));
	}

	public function delete()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$id = $this->input->post('id');
		$val = $this->input->post('dbval');
		$this->Admin_model->delete($id,$id_name,$table);
		$this->session->set_flashdata('message', "Data has been deleted!");
		$this->session->set_flashdata('todo', "error");
		redirect(site_url("Admin/".$table));
	}

	public function delete_json()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$id = $this->input->post('id');
		$val = $this->input->post('dbval');
		$this->Admin_model->delete($id,$id_name,$table);
		$this->session->set_flashdata('success_message', $val . '  has been deleted</div>');
		echo json_encode(1);
	}

	public function add_access(){
		$link_id = $this->input->post('link_id');
		$at_id = $this->input->post('at_id');
		$data = new stdClass();
		$data->link_id = $link_id;
		$data->at_id = $at_id;

 		$this->load->model('Admin_model');
		$this->Admin_model->add($data, 'access');

		//$data = $this->Admin_model->exempted_list($est_id);
		echo json_encode($data->at_id);
	}

	public function delete_link(){
		$a_id = $this->input->post('a_id');

 		$this->load->model('Admin_model');
		$this->Admin_model->delete($a_id, 'a_id','access');

		//$data = $this->Admin_model->exempted_list($est_id);
		echo json_encode('deleted');
	}

	public function delete_any(){
		$id = $this->input->post('id');

 		$this->load->model('Admin_model');
		$this->Admin_model->delete($id, 'id','ad_signatory');

		//$data = $this->Admin_model->exempted_list($est_id);
		echo json_encode('deleted');
	}

	public function get_access(){
		$at_id = $this->input->post('at_id');

 		$this->load->model('Admin_model');

		$data = $this->Admin_model->access_list($at_id);
		echo json_encode($data);
	}

	public function access_type(){
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/access_type';
		$this->data['list'] = $this->Admin_model->list('access_type');
		$this->data['links'] = $this->linkGenerator();
		$this->load->view('template/admin', $this->data);
	}

	public function services(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/services';
		$this->data['list'] = $this->Admin_model->list_admin('services');
		$this->data['links'] = $this->linkGenerator();
		$this->load->view('template/admin', $this->data);
	}

	public function sub_services(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/sub_services';
		$this->data['list'] = $this->Admin_model->sub_services();
		$this->data['services'] = $this->Admin_model->list_admin('services');
		$this->data['links'] = $this->linkGenerator();
		$this->data['id_name'] = "id";
		$this->data['table'] = "sub_services";
		$this->data['labels'] = "Sub-Services";
		$this->load->view('template/admin', $this->data);
	}

	public function display_messages(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/messages';
		$this->data['list'] = $this->Admin_model->list('display_messages');
		$this->data['links'] = $this->linkGenerator();
		$this->data['id_name'] = "id";
		$this->data['table'] = "display_messages";
		$this->data['labels'] = "Display Messages";
		$this->load->view('template/admin', $this->data);
	}

	public function media(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/media';
		$this->data['list'] = $this->Admin_model->list('media');
		$this->data['links'] = $this->linkGenerator();
		$this->data['id_name'] = "id";
		$this->data['table'] = "media";
		$this->data['labels'] = "Media";
		$this->load->view('template/admin', $this->data);
	}

	public function add_services()
	{
		$this->load->model('Admin_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
		$table = 'services';
		$id_name = "id";
		$data = array();
		$data['description'] = (string) ($this->input->post('description') ?? '');
		$data["status"] = (int) ($this->input->post('status') ?? 1);
		$data["default_number"] = (int) ($this->input->post('default_number') ?? 0);
		$data["ticketprefix"] = (string) ($this->input->post('ticketprefix') ?? '');
		$data["hex_color"] = (string) ($this->input->post('hex_color') ?? '');
		$data["info"] = $this->input->post('info');
		$id = $this->input->post('id');
		if($id == ""){
			$check = $this->General_model->list_dynamic($table,['description'=>$data['description']]);
			if(!$check){
				$data["filepath"] = '';
				$data["file_name"] = '';
				$upload_dir = "assets/media/services";
				$file_name = uniqid() . '_' . uniqid();
				if (!file_exists($upload_dir)) {
		    		mkdir($upload_dir, 0777, true);  //create directory if not exist
				}

		        if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] == 0) {
		            $config['upload_path']   = $upload_dir;
		            $config['allowed_types'] = 'mp3';
		            $this->load->library('upload', $config);

					$config['file_name'] = $file_name; // Set the file name in the upload configuration
					$this->upload->initialize($config);
		            if ($this->upload->do_upload('userfile')) {
		                $fileData = $this->upload->data();
		                $data["filepath"] = base_url().$upload_dir;
		                $data["file_name"] = $fileData['file_name'];
		            }
		        }

				$this->Admin_model->add($data,$table);
				$this->session->set_flashdata('message', "Data has been added to the list!");
				$this->session->set_flashdata('todo', "success");
			}
			else{
				$this->session->set_flashdata('message', "Duplicate Entry! Cannot add Data!");
				$this->session->set_flashdata('todo', "warning");
			}			
			
		}
		else{
			$upload_dir = "assets/media/services";
			$file_name = uniqid() . '_' . uniqid();
			if (!file_exists($upload_dir)) {
	    		mkdir($upload_dir, 0777, true);  //create directory if not exist
			}

	        if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] == 0) {
	        	$selected_data = $this->General_model->list_dynamic("services",["id"=>$id]);
	            $config['upload_path']   = $upload_dir;
	            $config['allowed_types'] = 'mp3';
	            $this->load->library('upload', $config);

				$config['file_name'] = $file_name; // Set the file name in the upload configuration
				$this->upload->initialize($config);
	            if ($this->upload->do_upload('userfile')) {
	            	if ($selected_data && !empty($selected_data[0]->file_name) && is_file((FCPATH).$upload_dir."/".$selected_data[0]->file_name)) {
	            		unlink((FCPATH).$upload_dir."/".$selected_data[0]->file_name);
	            	}
	                $fileData = $this->upload->data();
	                $data["filepath"] = base_url().$upload_dir;
	                $data["file_name"] = $fileData['file_name'];
	            }
	        }

			$this->Admin_model->edit($data,$id,$table,$id_name);
				$this->session->set_flashdata('message', 'Data has been updated!');
				$this->session->set_flashdata('todo', "info");
		}

		redirect(site_url("Admin/".$table));
	}

	public function windows(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/windows';
		$this->data['list'] = $this->Admin_model->windows_list();
		$this->data['services'] = $this->Admin_model->list('services');
		$this->data['links'] = $this->linkGenerator();
		$this->load->view('template/admin', $this->data);
	}

	public function add_windows()
	{
		$this->load->model('Admin_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
		$table = 'windows';
		$id_name = "id";
		$data = array();
		$data['description'] = (string) ($this->input->post('description') ?? '');
		$data["status"] = (int) ($this->input->post('status') ?? 1);
		$data["service_id"] = (int) ($this->input->post('service_id') ?? 0);
		$data["hex_color"] = (string) ($this->input->post('hex_color') ?? '');
		$id = $this->input->post('id');
		if($id == ""){
			$check = $this->General_model->list_dynamic($table,['description'=>$data['description']]);
			if(!$check){
				$this->Admin_model->add($data,$table);
				$this->session->set_flashdata('message', "Data has been added to the list!");
				$this->session->set_flashdata('todo', "success");
			}
			else{
				$this->session->set_flashdata('message', "Duplicate Entry! Cannot add Data!");
				$this->session->set_flashdata('todo', "warning");
			}			
			
		}
		else{
			$this->Admin_model->edit($data,$id,$table,$id_name);
				$this->session->set_flashdata('message', 'Data has been updated!');
				$this->session->set_flashdata('todo', "info");
		}

		redirect(site_url("Admin/".$table));
	}

	public function link(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/link';
		$this->data['list'] = $this->Admin_model->list('link');
		$this->data['links'] = $this->linkGenerator();
		$this->load->view('template/admin', $this->data);
	}

    public function get_links()
	{
		$search = $this->input->POST('search');
		$at_id = $this->input->POST('at_id');
		$this->load->model('Admin_model');
		$data = $this->Admin_model->links_list($search,$at_id);
		echo json_encode($data);
	} 

    public function forbidden()
	{
		$this->load->view('errors/index.html');
	} 

	public function check_pass(){
		$curr_pass = $this->input->post('curr_pass');

 		$this->load->model('Admin_model');
		$userdata = $this->Admin_model->search_list("users",$this->session->userdata(SESSION_DATA)->uid,"uid");
		$data = (password_verify($curr_pass, $userdata[0]->password));


		//$data = $this->Admin_model->exempted_list($est_id);
		echo json_encode($data);
	}

	public function change_password(){
		$this->load->model('Users_model', '', TRUE);
		$uid = $this->session->userdata(SESSION_DATA)->uid;
		$data = array();

		$new_password = $this->input->post("new_pass");
		$data["password"] = password_hash($new_password, PASSWORD_BCRYPT);
		$this->Users_model->edit_users($data,$uid);
		echo json_encode(1);
	}

	public function upload_media(){
		$this->load->model('Admin_model', '', TRUE);
		$response = array();
		$upload_dir = "assets/video";
		$file_name = uniqid() . '_' . uniqid();
		if (!file_exists($upload_dir)) {
    		mkdir($upload_dir, 0777, true);  //create directory if not exist
		}

        if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] != 0) {
            $response['status'] = 'error';
            $response['message'] = 'File upload error.';
        } else {
            $config['upload_path']   = $upload_dir;
            $config['allowed_types'] = 'mp4';
            $this->load->library('upload', $config);

			$config['file_name'] = $file_name; // Set the file name in the upload configuration
			$this->upload->initialize($config);
            if (!$this->upload->do_upload('userfile')) {
                $response['status'] = 'error';
                $response['message'] = $this->upload->display_errors();
            } else {
                 // File uploaded successfully
                $response['status'] = 'success';
                $response['message'] = 'File uploaded successfully.';
                // Process CSV file if needed
                $fileData = $this->upload->data();
                $data = array();
                $data["filepath"] = $fileData['file_path'];
                $data["file_name"] = $fileData['file_name'];
                $data["file_ext"] = $fileData['file_ext'];
				$data["status"] = (int) ($this->input->post('status') ?? 0);
                $id = $this->input->post("id");
                $table = $this->input->post("table");
				$check = $this->General_model->list_dynamic($table,["file_name"=>$file_name]);
				if(!$check){
					$this->Admin_model->add($data,$table);
					$this->session->set_flashdata('message', "Media has been added to the list!");
					$this->session->set_flashdata('todo', "success");
				}
				else{
					$this->session->set_flashdata('message', "Duplicate Entry! Cannot add media!");
					$this->session->set_flashdata('todo', "warning");
				}			
				redirect(site_url("Admin/".$table));
            }
        }
	}

	public function delete_media(){
		$this->load->model('Admin_model', '', TRUE);
		$id = $this->input->post("id");
		$id_name = $this->input->post("id_name");
		$table = $this->input->post("table");
		$filepath = $this->input->post("filepath");
		$file_name = $this->input->post("file_name");
		$file=$filepath.$file_name;
		$jsondata = array();
		if (file_exists($file)) {
		    if (unlink($file)) {
    			$this->Admin_model->delete($id,$id_name,$table);
		        $jsondata['message']= 'File deleted successfully.';
		    } else {
		        $jsondata['message']=  'Error deleting the file.';
		    }
		} else {
		    $jsondata['message']=  'File does not exist.';
		}
		echo json_encode($jsondata);
	}

	public function toggle_media(){
		$this->load->model('General_model', '', TRUE);
		$id = $this->input->post("id");
		$id_name = $this->input->post("id_name");
		$table = $this->input->post("table");
		$status = $this->input->post("status")==0?1:0;
		$data = ["status"=>$status];
		$jsondata = array();
		if($this->General_model->update($data,$id,$table,$id_name)){
			$label = ($status == 1) ? "DISABLED" : "ENABLED";
			$jsondata["message"] = "Media has been ".$label.".";
		}else{
			$jsondata["message"] = "Media not found";
		}
		echo json_encode($jsondata);
	}

	public function get_details(){
		$this->load->model('General_model', '', TRUE);
		$id = $this->input->post("id");
		$table = $this->input->post("table");
		$jsondata = $this->General_model->list_dynamic($table,["id"=>$id]);
		echo json_encode($jsondata);
	}
}