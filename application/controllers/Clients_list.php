<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clients_list extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		$this->load->model('Clients_list_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
	}

	public function index(){
		$this->isAllowed();
		$this->data['collapse'] = true;
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'clients_list/index.php';
		$this->data['links'] = $this->linkGenerator();
		$this->data['services'] = $this->General_model->list_dynamic('services',[]);
		// $this->data['sound_file'] = $this->Clients_list_model->get_notification_sound()->sound_file;
		$this->load->view('template/admin', $this->data);
	}

	public function new_clients(){
		header("Content-Type: text/event-stream");
		header("Cache-Control: no-cache");
		header("Connection: keep-alive");
		session_write_close();
		$data = new stdClass();
		$data->total = 0;
		$data->new_regular = 0;
		$data->new_priority = 0;
		$data->total_regular = 0;
		$data->total_priority = 0;
		$count = 0;
		while (1) { // 1 is always true, so repeat the while loop forever
			$clients_today = $this->Clients_list_model->get_clients_today();
			$count_new_regular = 0;
			$count_new_priority = 0;
			$count_total_regular = 0;
			$count_total_priority = 0;
			if($clients_today){
				foreach($clients_today as $val){
					if($val->called == 0 && $val->priority == 0){$count_new_regular++;}
					if($val->called == 0 && $val->priority == 1){$count_new_priority++;}
					if($val->priority == 0){$count_total_regular++;}
					if($val->priority == 1){$count_total_priority++;}
				}
				if($data->new_regular != $count_new_regular || $data->new_priority != $count_new_priority || $data->total_regular!=$count_total_regular || $data->total_priority != $count_total_priority)
				{
					$data->total = $count_total_regular + $count_total_priority;
					$data->new_regular = $count_new_regular;
					$data->new_priority = $count_new_priority;
					$data->total_regular = $count_total_regular;
					$data->total_priority = $count_total_priority;
					echo 'data:'.json_encode($data)."\n\n";
				}
			}else{
				//return data if total is 0 on 1st iteration
				if($count == 0){
				echo 'data:'.json_encode($data)."\n\n";
				}
			}
			if (ob_get_level() > 0) {
				// flush the output buffer and send echoed messages to the browser
				while(ob_get_level() > 0) {
					ob_end_flush();
				}
			}

			flush();
			// break the loop if the client aborted the connection (closed the page)
			if(connection_aborted()) {
				break;
			}
			//increment count
			$count++;
			// sleep for 5 second before running the loop again
			sleep(1);
		}
	}

	public function new_login(){
		header("Content-Type: text/event-stream");
		header("Cache-Control: no-cache");
		header("Connection: keep-alive");
		session_write_close();
		$data = new stdClass();
		$data->login = 0;
		$data->logout = 0;
		$count = 0;
		while (1) { // 1 is always true, so repeat the while loop forever
			$clients_today = $this->Clients_list_model->get_logs_today();
			$login = 0;
			$logout = 0;
			if($clients_today){
				foreach($clients_today as $val){
					if($val->is_logout == 0){$login++;}
					if($val->is_logout == 1){$logout++;}
				}
				if($data->login != $login || $data->logout != $logout)
				{
					$data->total = $login + $logout;
					$data->login = $login;
					$data->logout = $logout;
					echo 'data:'.json_encode($data)."\n\n";
				}
			}else{
				//return data if total is 0 on 1st iteration
				if($count == 0){
				echo 'data:'.json_encode($data)."\n\n";
				}
			}
			if (ob_get_level() > 0) {
				// flush the output buffer and send echoed messages to the browser
				while(ob_get_level() > 0) {
					ob_end_flush();
				}
			}

			flush();
			// break the loop if the client aborted the connection (closed the page)
			if(connection_aborted()) {
				break;
			}
			//increment count
			$count++;
			// sleep for 5 second before running the loop again
			sleep(1);
		}
	}

	public function check_total(){
		$total = $this->input->post('total');
		//if current totla number of client id not equal to the total number of client in session
		if($total != $this->session->userdata('total_client')){
			//update the total number of client in session to the current total number of client
			$this->session->set_userdata('total_client',$total);
			//return true to trigger notification of new client
			echo json_encode(1);
		}else{
			//return false
			echo json_encode(0);
		}
	}

	public function get_last_call(){
		$data = $this->Clients_list_model->get_last_call();
		echo json_encode($data);
	}

	public function get_client_list() {
    	$this->load->model('Users_model');
    	$this->load->model('General_model');
        $list = $this->Clients_list_model->get_datatables();
        $data = array();
        foreach ($list as $val) {
        	switch($val->status){
        		case '1':
        			$status = 'Missed';
    			break;
    			case "2":
    				$status = 'Served';
				break;
				default:
					$status = 'Queued';
				break;
        	}
        	if($status == 'Queued' && $val->called==1){
        		$status = "Called";
        	}
        	$ticket_number = ($val->priority == 1)?"P".$val->ticket_number:$val->ticket_number;
	        $row = array();
	        $row[] = $ticket_number;
	        $row[] = $val->owner_fullname;
	        $row[] = $val->time_created;
	        // $row[] = $val->priority==1?"<span><i class='fa fa-check text-danger'></i></span>":"<span><i class='fa fa-close'></i></span>";
	        $call = $val->called==1?"<span><i class='fa fa-check'></i></span>":"<span><i class='fa fa-close'></i></span>";
	        $call .= " ".$val->time_called;
	        $row[] = $call;
			$row[] = $status;
	        $row[] = $val->service;
	        $row[] = $val->sub_service;
			$row[] = $val->priority;
	        $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->Clients_list_model->count_all(),
                        "recordsFiltered" => $this->Clients_list_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}

	public function get_windows_list() {
    	$this->load->model('Users_model');
    	$this->load->model('General_model');
        $list = $this->Clients_list_model->get_windows_list();
        $data = array();
        foreach ($list as $val) {
	        $row = array();
	        $row[] = $val->fullname;
	        $row[] = $val->window;
	        $row[] = $val->service;
			$row[] = $val->login_time;
			$row[] = $val->logout_time;
			$row[] = $val->is_logout;
	        $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->Clients_list_model->count_all_windows(),
                        "recordsFiltered" => $this->Clients_list_model->count_filtered_windows(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}

  	public function get_uncalled_queue(){
    	$output = $this->Clients_model->get_uncalled_queue();
	    echo json_encode($output);
  	}

	public function forbidden()
	{
		$this->load->view('errors/index.html');
	} 
}