<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_certification extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
	}

	public function index(){
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/certification/index';
		$this->data['ss'] = $this->Admin_model->list("sub_services");
		$this->data['links'] = $this->linkGenerator();
		$this->data['id_name'] = "id";
		$this->data['table'] = "certifications";
		$this->data['labels'] = "Certifications";
		$this->data['dbval'] = "certification";
		$this->load->view('template/admin', $this->data);
	}

	public function save()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$data = array();
		$col = $this->input->post('dbval');
		$id = $this->input->post('id');
		$int_cols = ['ss_id', 'status', 'order'];
		foreach($this->input->post() as $key=>$val){
			if(!in_array($key,["table","id_name","dbval",$id_name])){
				if(in_array($key,$int_cols)){
					$data["$key"] = ($val === '' || $val === null) ? null : (int) $val;
				}else{
					$data["$key"] = $val;
				}
			}
		}
		if($id == ""){
			$check = $this->Admin_model->check_col($data[$col],$table, $col);
			if($check == 0){
				$this->Admin_model->add($data,$table);
				$message = "Data has been added to the list!";
			}
			else{
				$message = "Duplicate Entry! Cannot add Data!";
			}			
			
		}
		else{
			$this->Admin_model->edit($data,$id,$table,$id_name);
			$message = 'Data has been updated!';
		}
		echo json_encode($message);
	}

	public function delete(){
		$this->load->model('Admin_model', '', TRUE);
		$id = $this->input->post("id");
		$id_name = $this->input->post("id_name");
		$table = $this->input->post("table");
		$labels = $this->input->post("labels");
		$this->Admin_model->delete($id,$id_name,$table);
        $jsondata['message']=  "$labels has been deleted.";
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

	public function get_list() {
    	$this->load->model('Admin_certification_model');
    	$this->load->model('General_model');
        $list = $this->Admin_certification_model->get_list();
        $data = array();
        foreach ($list as $val) {
        	$status_label = ($val->status=='0')?'ENABLE':'DISABLE';
            $row = array();
            $row[] = $val->id;
            $row[] = $val->certification;
            $row[] = $val->service;
            $row[] = $val->sub_services;
            $row[] = $status_label;
    		$actions='<center>
	                    <div class="btn-group">
	                        <button type="button" 
	                        class="btn btn-info btn-sm edit tooltip_btn" 
	                        title="UPDATE" 
	                        id="'.$val->id.'"  
	                        certification="'.$val->certification.'"  
	                        ss_id="'.$val->ss_id.'"  
	                        status="'.$val->status.'" 
	                        >
	                          <i class="fa fa-edit"></i>
	                        </button>
	                        <button type="button" 
	                        class="btn btn-danger btn-sm delete tooltip_btn" 
	                        title="DELETE" 
	                        id="'.$val->id.'"  
	                        certification="'.$val->certification.'"  
	                        ss_id="'.$val->ss_id.'"  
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
                        "recordsTotal" => $this->Admin_certification_model->count_all(),
                        "recordsFiltered" => $this->Admin_certification_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}
}