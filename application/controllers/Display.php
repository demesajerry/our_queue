<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Display extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Display_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
	}

	public function index()
	{
		$this->load->model('Users_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata('voucher_logged_in');
		$this->data['content'] = 'display/index';
		$this->load->view('template/public', $this->data);
	}  

	public function queue()
	{
		$this->data['userdata'] = $this->session->userdata('voucher_logged_in');
		$this->data['content'] = 'display/queue';
		$this->data['windows'] = $this->General_model->list('windows');
		$this->data['media_list'] =  $this->General_model->list_dynamic("media",["status"=>0]);
		$this->load->view('template/public', $this->data);
	}  

	public function serving_now($deptid = null){
		header("Content-Type: text/event-stream");
		header("Cache-Control: no-cache");
		header("X-Accel-Buffering: no");
		session_write_close();

		$data = $this->Display_model->serving_now($deptid);
		echo "retry: 2000\n";
		if($data->status){
			foreach($data->result as $key=>$val){
				$data_update = new stdClass();
				$data_update->called = "2"; 

				$where_update = new stdClass();
				$where_update->queueid = $val->queueid;

				$this->General_model->update($data_update,$where_update,'queues');
			}
			echo 'data:'.json_encode($data->result)."\n\n";
		} else {
			echo ": heartbeat\n\n";
		}

		while(ob_get_level() > 0) {
			ob_end_flush();
		}
		flush();
	}

	public function get_txt($filename){
		$safe_name = basename((string) $filename);
		$file_path = FCPATH . 'assets/new_queue/' . $safe_name;
		if (!is_file($file_path)) {
			return '';
		}
		return (string) file_get_contents($file_path);
	}

	private function _get_windows_notepad_state(){
		$windows_list = $this->General_model->list('windows');
		$path = FCPATH . "assets/new_queue/";
		if (!is_dir($path)) {
			@mkdir($path, 0775, true);
		}
		$state = [];
		if ($windows_list) {
			foreach ($windows_list as $val) {
				$filename = $val->id . ".txt";
				$full_path = $path . $filename;
				if (!is_file($full_path)) {
					@file_put_contents($full_path, "0");
				}
				$raw_call = $this->get_txt($filename);
				$state[] = array(
					"window_id" => $val->id,
					"ticket_number" => trim($raw_call),
					"raw_ticket" => $raw_call,
					"window" => $val->description,
				);
			}
		}
		return $state;
	}

	public function poll_serving_now(){
		session_write_close();
		$payload = array(
			"windows" => $this->_get_windows_notepad_state(),
		);
		header('Content-Type: application/json');
		header('Cache-Control: no-store, no-cache, must-revalidate');
		echo json_encode($payload);
	}

	public function serving_now_notepad(){
		header("Content-Type: text/event-stream");
		header("Cache-Control: no-cache");
		header("X-Accel-Buffering: no");

		$windows_state = $this->_get_windows_notepad_state();
		$data = [];
		foreach ($windows_state as $item) {
			$session_name = "prev_call" . $item['window_id'];
			$current_call = $item['raw_ticket'];
			if (!isset($_SESSION[$session_name])) {
				$_SESSION[$session_name] = $current_call;
			} elseif ($_SESSION[$session_name] !== $current_call) {
				$data[] = array(
					"window_id" => $item['window_id'],
					"ticket_number" => $item['ticket_number'],
					"window" => $item['window'],
				);
				$_SESSION[$session_name] = $current_call;
			}
		}
		session_write_close();

		echo "retry: 2000\n";
		if (!empty($data)) {
			echo 'data:' . json_encode($data) . "\n\n";
		} else {
			echo "event: ping\n" . 'data: {"time": "' . date("Y-m-d H:i:s") . '"}' . "\n\n";
		}

		while(ob_get_level() > 0) {
			ob_end_flush();
		}
		flush();
	}

	public function checkInternetAccess() {
	    // Use a reliable external server to check internet connectivity
	    $url = 'http://www.google.com';
	    $ch = curl_init($url);

	    // Set options
	    curl_setopt($ch, CURLOPT_NOBODY, true); // No body content is needed
	    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Set timeout to 5 seconds
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response

	    // Execute request
	    $response = curl_exec($ch);
	    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

	    // Check if the request was successful
	    if ($httpCode == 200) {
	        return true;
	    } else {
	        return false;
	    }
	}						


	public function get_media(){
		session_write_close();
		$this->load->model('General_model', '', TRUE);
		$jsondata = $this->General_model->list_dynamic("media",["status"=>0]);
		header('Content-Type: application/json');
		echo json_encode($jsondata);
	}

	public function get_messages(){
		session_write_close();
		$this->load->model('General_model', '', TRUE);
		$jsondata = $this->General_model->list_dynamic("display_messages",["status"=>0]);
		header('Content-Type: application/json');
		echo json_encode($jsondata);
	}

	public function get_last_queue(){
		session_write_close();
		$this->load->model('General_model', '', TRUE);
		$jsondata = $this->Display_model->get_last_queue();
		header('Content-Type: application/json');
		echo json_encode($jsondata);
	}
}
