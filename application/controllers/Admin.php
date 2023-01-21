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
		$data[$table] = $this->input->post('dbval');
		$data["status"] = $this->input->post('status');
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

	public function add_link()
	{
		$this->load->model('Admin_model', '', TRUE);
		$table = $this->input->post('table');
		$id_name = $this->input->post('id_name');
		$data = array();
		$data[$table] = $this->input->post('dbval');
		$data["status"] = $this->input->post('status');
		$data["icon"] = $this->input->post('icon');
		$data["label"] = $this->input->post('label');
		$data["multiple"] = $this->input->post('multiple');
		$data["parent_id"] = $this->input->post('parent_id');
		$data["arrangement"] = $this->input->post('arrangement');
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
		$this->data['userdata'] = $this->session->userdata('ses_data');
		$this->data['content'] = 'admin/access_type';
		$this->data['list'] = $this->Admin_model->list('access_type');
		$this->data['links'] = $this->linkGenerator();
		$this->load->view('template/admin', $this->data);
	}

	public function link(){
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('ses_data');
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
}