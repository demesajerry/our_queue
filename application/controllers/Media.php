<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
	}

	public function index(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/media';
		$this->data['links'] = $this->linkGenerator();
		$this->data['id_name'] = "id";
		$this->data['table'] = "media";
		$this->data['labels'] = "Media";
		$this->load->view('template/admin', $this->data);
	}

	public function upload_media(){
		$this->load->model('Admin_model', '', TRUE);
		$response = array();
		$upload_dir = "assets/media";
		$file_name = uniqid() . '_' . uniqid();
		if (!file_exists($upload_dir)) {
    		mkdir($upload_dir, 0777, true);  //create directory if not exist
		}

        if (!isset($_FILES['userfile']) || $_FILES['userfile']['error'] != 0) {
            $response['status'] = 'error';
            $response['message'] = 'File upload error.';
        } else {
            $config['upload_path']   = $upload_dir;
            $config['allowed_types'] = 'jpg|jpeg|png|gif|mp4';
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
                $data["filepath"] = base_url().$upload_dir;
                $data["file_name"] = $fileData['file_name'];
                $data["file_ext"] = $fileData['file_ext'];
				$data["status"] = (int) ($this->input->post('status') ?? 0);
                $id = $this->input->post("id");
                $table = $this->input->post("table");
				$this->Admin_model->add($data,$table);
				echo json_encode($response);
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
		$file=FCPATH."assets/media/".$file_name;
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
			$label = $status==1?"DISABLED":"ENABLED";
			$jsondata["message"] = "Media has been ".$label.".";
		}else{
			$jsondata["message"] = "Media not found";
		}
		echo json_encode($jsondata);
	}

	public function get_media_list() {
    	$this->load->model('Media_model');
    	$this->load->model('General_model');
        $list = $this->Media_model->get_media_list();
        $data = array();
        foreach ($list as $val) {
        	$status_label = ($val->status=='0')?'ENABLE':'DISABLE';
        	$toggle_label = ($val->status=='0')?'DISABLE':'ENABLE';
        	$toggle = ($val->status=='0')?'<i class="fa fa-toggle-on"></i>':'<i class="fa fa-toggle-off"></i>';
            $row = array();
            $row[] = $val->id;
            $row[] = $val->filepath;
            $row[] = $val->file_name;
            $row[] = $val->file_ext;
            $row[] = $status_label;
    		$actions='<center>
	                    <div class="btn-group">
	                        <button type="button" 
	                        class="btn btn-primary btn-sm toggle tooltip_btn" 
	                        title="'.$toggle_label.' MEDIA"
	                        status = "'.$val->status.'"
	                        file_name="'.$val->file_name.'" 
	                        id="'.$val->id.'" 
	                        >
	                        '.$toggle.'
	                        </button>
	                        <button type="button" 
	                        class="btn btn-danger btn-sm delete tooltip_btn" 
	                        title="DELETE" 
	                        id="'.$val->id.'"  
	                        filepath="'.$val->filepath.'"  
	                        file_name="'.$val->file_name.'"  
	                        status="'.$val->status.'" 
	                        >
	                          <i class="fa fa-trash"></i>
	                        </button>
	                      </div> 
	                    </center>
						';
			$row[] = $actions;
            $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->Media_model->count_all(),
                        "recordsFiltered" => $this->Media_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}
}