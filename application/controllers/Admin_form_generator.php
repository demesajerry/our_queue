<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Admin_form_generator extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		$this->load->model('General_model', '', TRUE);
	}

	public function index(){
		$this->isAllowed();
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'admin/form_generator/index';
		$this->data['links'] = $this->linkGenerator();
		$this->data['services'] = $this->General_model->list_dynamic("services",["status"=>0]);
		$this->data['fieldtype'] = $this->General_model->list_dynamic("fieldtype",["is_disabled"=>0]);
		$this->load->view('template/admin', $this->data);
	}

	public function get_fields(){
		$fields = new stdClass();
		$fields->fieldtype = $this->input->post("id");
		$fields->fieldname = $this->input->post("fieldname");
		$fields->is_required = $this->input->post("is_required");
		$fields->id = $this->input->post("id");
		$array[] = $fields;
		echo json_encode($this->generate_fields($array,false));
	}

	public function form_details(){
		$this->load->model('Admin_form_generator_model', '', TRUE);
		$sub_service_id = $this->input->post('id');
		$fields = $this->Admin_form_generator_model->get_form_fields($sub_service_id);
		$json_data = array();
		// var_dump($fields);
		foreach($fields as $val){
			$data = new stdClass();
			$data->fieldtype = $val->fieldtype_id;
			$data->fieldname = $val->fieldname;
			$data->is_required = $val->is_required;
			$data->id = $val->id;
			$data->field = $this->generate_fields([$data],false);
			$json_data[] = $data;
		}
		$this->outputJSON($json_data);
	}

	public function save_form_fields() {
		$success = true;

		// var_dump($_POST);
		$is_required = $this->input->post('is_required');
		$fieldname = $this->input->post('fieldname');
		$field_type = $this->input->post('field_type');
		$field_id = $this->input->post('field_id');
		$sub_service_id = $this->input->post('sub_service_id');
		$field_ids = array();
		if (is_array($is_required)) {
			foreach ( $is_required as $index => $data) {
				
				$fieldname_id = (int) ($field_id[$index] ?? 0);

				if($fieldname_id != 0) {
					$field_ids[] = $fieldname_id;
					$this->db->where('id', $fieldname_id);
					$this->db->update('fieldname', ['fieldname' => (string) ($fieldname[$index] ?? ''), 'fieldno' => (int) $index ]);
				} else {
					$data = array(
						'sub_service_id' => (int) $sub_service_id,
						'fieldname' => (string) ($fieldname[$index] ?? ''),
						'fieldno' => (int) $index,
						'fieldtype_id' => (int) ($field_type[$index] ?? 0),
						'is_required' => (int) ($is_required[$index] ?? 0),
					);
				
					$this->db->insert('fieldname', $data);

					$field_ids[] = $this->db->insert_id();

				}
			}
		}
		$this->db->where('sub_service_id', (int) $sub_service_id);
		if (!empty($field_ids)) {
			$this->db->where_not_in('id', $field_ids );
		}
		$this->db->delete('fieldname');
		$this->outputJSON(['success' => $success, 'field_ids' => $field_ids, 'sub_service_id' => $sub_service_id]);
	}

	public function get_sub_services(){
		$where = new stdClass();
		$where->service_id = $this->input->post("service_id");
		$json_data = new stdClass();
		$json_data->data = $this->General_model->list_dynamic("sub_services",$where);
		echo json_encode($json_data);
	}

}