<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clients extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		$this->load->model('Clients_model', '', TRUE);
		$this->load->model('General_model', '', TRUE);
	}

	public function get_txt($filename){
		$safe_name = basename((string) $filename);
		$file_path = FCPATH . 'assets/new_queue/' . $safe_name;
		if (!is_file($file_path)) {
			return '';
		}
		return (string) file_get_contents($file_path);
	}

	private function _build_client_counts($clients_today){
		$data = new stdClass();
		$data->total = 0;
		$data->new_regular = 0;
		$data->new_priority = 0;
		$data->total_regular = 0;
		$data->total_priority = 0;
		$data->called = 0;
		if($clients_today){
			foreach($clients_today as $val){
				if($val->status == 0 && $val->priority == 0){$data->new_regular++;}
				if($val->status == 0 && $val->priority == 1){$data->new_priority++;}
				if($val->priority == 0){$data->total_regular++;}
				if($val->priority == 1){$data->total_priority++;}
				if($val->called == 0){$data->called++;}
			}
			$data->total = $data->total_regular + $data->total_priority;
		}
		return $data;
	}

	public function poll_queue_status(){
		session_write_close();
		$payload = new stdClass();
		$payload->clients = $this->_build_client_counts($this->Clients_model->get_clients_today());
		$payload->other_clients = $this->_build_client_counts($this->Clients_model->get_other_clients_today());
		header('Content-Type: application/json');
		header('Cache-Control: no-store, no-cache, must-revalidate');
		echo json_encode($payload);
	}

	public function new_clients(){
		header("Content-Type: text/event-stream");
		header("Cache-Control: no-cache");
		header("X-Accel-Buffering: no");
		session_write_close();
		$data = $this->_build_client_counts($this->Clients_model->get_clients_today());
		echo "retry: 2000\n";
		echo 'data:'.json_encode($data)."\n\n";
		while (ob_get_level() > 0) {
			ob_end_flush();
		}
		flush();
	}

	public function new_other_clients(){
		header("Content-Type: text/event-stream");
		header("Cache-Control: no-cache");
		header("X-Accel-Buffering: no");
		session_write_close();
		$data = $this->_build_client_counts($this->Clients_model->get_other_clients_today());
		echo "retry: 2000\n";
		echo 'data:'.json_encode($data)."\n\n";
		while (ob_get_level() > 0) {
			ob_end_flush();
		}
		flush();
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

	public function services(){
		$this->isAllowed();
		$this->data['collapse'] = true;
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'clients/services.php';
		$this->data['links'] = $this->linkGenerator();
		$services = $this->General_model->list_dynamic('services',["status"=>0]);
		$this->data['academic_program'] = $this->General_model->list_dynamic('academic_program',[]);
		$this->data['services'] = $services;
		$this->data['classification'] = $this->General_model->list_dynamic('classification',["status"=>0]);
		$this->data['credential_type'] = $this->General_model->list_dynamic('credential_type',["status"=>0]);
		$this->data['client_type'] = $this->General_model->list_dynamic('client_type',["is_active"=>1]);
		foreach($services as $key=>$val){
			$this->data['sub_services'][$key]= $this->Clients_model->get_sub_services($val->id);
		}
		$this->load->view('template/admin', $this->data);
	}

	public function add_queue(){
		$service_id = $this->input->post('service_id');
		$sub_service_id = $this->input->post('sub_service_id');
		$default_number = $this->input->post('default_number');
		$sub_selection = $this->input->post('sub_selection');
		$quantity = $this->input->post('quantity');
		$dps_services = $this->input->post('dps_services');
		$client_type = $this->input->post('client_type');
		$sex_at_birth = $this->input->post('sex_at_birth');
		$priority = $this->input->post('priority')==null?0:1;
		$today = date('Y-m-d');
		$time = date('H:i:s');
		$this->db->trans_begin();
		$newticket = $this->Clients_model->get_lastnumber_for_update($today,$service_id); 
		$data = new stdClass();
		$data->service_id = (int) ($service_id ?? 0);
		$data->sub_service_id = ($sub_service_id === null || $sub_service_id === '') ? null : (int) $sub_service_id;
		$data->client_type_id = (int) ($client_type ?? 0);
		$data->sex_at_birth = (string) ($sex_at_birth ?? '');
		$data->priority = $priority==null?0:(int) $priority;
		$data->date_created = $today;
		$data->time_created = $time;

		$last_queue = new stdClass();
		$last_queue->date = $today;

		if($newticket){
			$data->ticket_number = $newticket+1;
			$last_queue->last_queue = $data->ticket_number;
		}else{
			$data->ticket_number = $default_number+1;
			$last_queue->last_queue = $data->ticket_number;
		}
		$this->General_model->update_where($last_queue,["service_id"=>$service_id],"last_queue");

		$queue_id = $this->General_model->add_data('queues',$data);
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
		}
		$is_owner = $this->input->post('is_owner');
		$request_type = $this->input->post('request_type');
		$ap_id = $this->input->post('ap_id');
		$credential_type = $this->input->post('credential_type');
		$classification = $this->input->post('classification');

		$queue_details = new stdClass();
		$queue_details->queue_id = (int) $queue_id;
		$queue_details->ofname = $this->input->post('ofname');
		$queue_details->omname = $this->input->post('omname');
		$queue_details->olname = $this->input->post('olname');
		$queue_details->is_owner = ($is_owner === null || $is_owner === '') ? null : (int) $is_owner;
		$queue_details->afname = $this->input->post('afname');
		$queue_details->amname = $this->input->post('amname');
		$queue_details->alname = $this->input->post('alname');
		$queue_details->request_type = ($request_type === null || $request_type === '') ? null : (int) $request_type;
		$queue_details->student_no = $this->input->post('student_no');
		$queue_details->sais_id = $this->input->post('sais_id');
		$queue_details->upmail = $this->input->post('upmail');
		$queue_details->ap_id = ($ap_id === null || $ap_id === '') ? null : (int) $ap_id;
		$queue_details->credential_type = ($credential_type === null || $credential_type === '') ? null : (int) $credential_type;
		$queue_details->classification = ($classification === null || $classification === '') ? null : (int) $classification;
		$queue_details->trans_code = (string) ($this->input->post('trans_code') ?? '');
		$queue_details_id = $this->General_model->add_data('queue_details',$queue_details);
		if($quantity){
			foreach($quantity as $key=>$val){
				if($val>0){
					$queue_details_cert[] =["c_id"=>$sub_selection[$key],"queue_id"=>$queue_id,"quantity"=>$val];
				}
			}
			if(isset($queue_details_cert)){
				$this->General_model->insert_batch("queue_details_cert",$queue_details_cert);
			}
		}

		if($dps_services){
			foreach($dps_services as $key=>$val){
				if($val>0){
					$queue_details_dps[] =["ds_id"=>$val,"queue_id"=>$queue_id];
				}
			}
			if(isset($queue_details_dps)){
				$this->General_model->insert_batch("queue_details_dps",$queue_details_dps);
			}
		}

		$json_data = new stdClass();
		$json_data->ticket_number = $data->ticket_number;
		$json_data->queue_id = $queue_id;
		$json_data->priority = $priority;
		echo json_encode($json_data);
	}

	public function print_ticket()
	{ 	
		$this->data['content'] = 'clients/print_ticket'; 
		// $json_input = $this->input->raw_input_stream;
		$json_input = $this->input->post("jsonData");

        // Decode the JSON data into a PHP associative array
        $data = json_decode($json_input,true); 	
		$queue_id=$data['queue_id'];
		$this->data['data'] = $this->Clients_model->get_queue($queue_id);  
		$this->load->view('template/print_head', $this->data);
	}  

	public function print_multiple($num)
	{ 	
		$this->data['content'] = 'clients/print_multiple'; 
		$this->data['num'] = $num; 
		// $json_input = $this->input->raw_input_stream;
		// $json_input = $this->input->post("jsonData");

        // Decode the JSON data into a PHP associative array
        // $data = json_decode($json_input,true); 	
		// $queue_id=$data['queue_id'];
		// $this->data['data'] = $this->Clients_model->get_queue($queue_id);  
		$this->load->view('template/print_head', $this->data);
	}  

	public function call(){
		$this->isAllowed();
		$this->data['collapse'] = true;
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'clients/call.php';
		$this->data['links'] = $this->linkGenerator();
		$this->data['services'] = $this->General_model->list_dynamic('services',[]);
		$this->data['sound_file'] = $this->Clients_model->get_notification_sound()->sound_file;
		$this->load->view('template/admin', $this->data);
	}

	public function call_client(){
		$queue_id = $this->input->post('queue_id');
		$window_id = $this->session->userdata(SESSION_DATA)->window_id;
		$user_id = $this->session->userdata(SESSION_DATA)->uid;
		$queue_data = $this->Clients_model->get_queue($queue_id);
		$json_data = new stdCLass();
		$json_data->queue_data = $queue_data;
		$path = (FCPATH)."assets/new_queue/";
		$filename = $this->session->userdata(SESSION_DATA)->window_id.".txt"; 	

		if($queue_data){
		    	$ss_id= $queue_data->sub_service_id;
		    	switch($this->session->userdata(SESSION_DATA)->service_id){
		    		case "1":
				    	$json_data->selections = $this->Clients_model->get_dps_queue_services($queue_id);
				    	$json_data->ap_data = $this->General_model->list_dynamic("academic_program",["status"=>0]);
		    		break;
		    		case "2":
				    	$json_data->classification = $this->General_model->list_dynamic("classification",["status"=>0]);
				    	$json_data->ap_data = $this->General_model->list_dynamic("academic_program",["status"=>0]);
				    	$json_data->credential_type = $this->General_model->list_dynamic("credential_type",["status"=>0]);
		    		break;
		    		case "3":
		    		case "4":
						if($queue_data->is_api){
							$api_data = new stdCLass();
							$api_data->trans_code = $queue_data->trans_code!=""?$queue_data->trans_code:"1";
							$api_data->status = $queue_data->status;
							$api_data->queue_id = $queue_data->queue_id;
							$get_api_data = $this->callApi($api_data,"get_release_details");
							if($get_api_data['error'] == 0){
						    	$json_data->api_data = $get_api_data['result'];
							}else{
						    	$json_data->api_data = false;
							}
					    }else{
					    	$json_data->selections = $this->Clients_model->get_selections($queue_id, $ss_id);
					    }
		    		break;
		    		default:
		    		break;
		    	}

			if(!file_exists($path.$filename)){
				$contents = ($queue_data->priority==1)?"P".$queue_data->ticket_number:$queue_data->ticket_number;
				fopen($path.$filename, 'w');
				sleep(1);
				file_put_contents($path.$filename, $contents); 
			}else{
				$text_file = $this->get_txt($filename);
				$db = ($queue_data->priority==1)?"P".$queue_data->ticket_number:$queue_data->ticket_number;
				if($db == $text_file){
					$contents = $db.' ';
				}else{
					$contents = $db;
				}
				file_put_contents($path.$filename, $contents); 
			}	
			$time_called = date('H:i:s');
			if($queue_data->called == 1){
				if(in_array($queue_data->window_owner,[0,$this->session->userdata(SESSION_DATA)->window_id])){
					$call_count = $queue_data->call_count+1;
					$data = ['call_count'=>$call_count, 'time_last_called'=>$time_called, 'window_id'=>$this->session->userdata(SESSION_DATA)->window_id];
					$json_data->message = "Ticket Number is called again.";
					$json_data->error = 0;
					$json_data->time_called = $queue_data->time_called;
					$update = $this->General_model->update($data,$queue_id,'queues','id');				
				}else{
					$json_data->message = "Ticket Number Already Called by Window ".$queue_data->window;
					$json_data->error = 1;
				}
			}else{
				$json_data->message = "Ticket Number is called";
				$json_data->error = 0;
				$json_data->time_called = $time_called;
				if($queue_data->time_called == null){
					$data = ['called'=>1,'user_id'=>$user_id, 'window_id'=>$window_id, 'time_called'=>$time_called,'time_last_called'=>$time_called,'call_count'=>1];
				}else{
					$data = ['called'=>1,'user_id'=>$user_id, 'window_id'=>$window_id, 'time_last_called'=>$time_called,'call_count'=>1];
				}

				$update = $this->General_model->update($data,$queue_id,'queues','id');
			}
		}

		echo json_encode($json_data);
	}

	public function client_details(){
		$queue_id = $this->input->post('queue_id');
		$json_data = new stdCLass();
		$queue_data = $this->Clients_model->get_queue($queue_id);
		$json_data->queue_data = $queue_data;

    	$ss_id= $json_data->queue_data->sub_service_id;
    	switch($this->session->userdata(SESSION_DATA)->service_id){
    		case "1":
		    	$json_data->selections = $this->Clients_model->get_dps_queue_services($queue_id);
		    	$json_data->ap_data = $this->General_model->list_dynamic("academic_program",["status"=>0]);
    		break;
    		case "2":
		    	$json_data->classification = $this->General_model->list_dynamic("classification",["status"=>0]);
		    	$json_data->credential_type = $this->General_model->list_dynamic("credential_type",["status"=>0]);
		    	$json_data->ap_data = $this->General_model->list_dynamic("academic_program",["status"=>0]);
		    break;
    		case "3":
    		case "4":
				if($queue_data->is_api){
					$api_data = new stdCLass();
					$api_data->trans_code = $queue_data->trans_code!=""?$queue_data->trans_code:"11";
					$api_data->status = $queue_data->status;
					$api_data->queue_id = $queue_data->queue_id;
					$get_api_data = $this->callApi($api_data,"get_release_details");
					if($get_api_data['error'] == 0){
				    	$json_data->api_data = $get_api_data['result'];
					}else{
				    	$json_data->api_data = false;
					}
			    }else{
			    	$json_data->selections = $this->Clients_model->get_selections($queue_id, $ss_id);
			    }
    		break;
    		default:
    		break;
    	}
		echo json_encode($json_data);
	}

	public function call_next(){
		$priority = $this->input->post('priority');
		$window_id = $this->session->userdata(SESSION_DATA)->window_id;
		$user_id = $this->session->userdata(SESSION_DATA)->uid;
		$last_data = $this->Clients_model->update_time_finished();
		$queue_data = $this->Clients_model->claim_next_client($priority, $window_id, $user_id);
		$json_data = new stdCLass();
		$path = (FCPATH)."assets/new_queue/";
		$filename = $this->session->userdata(SESSION_DATA)->window_id.".txt"; 	

		if($queue_data){
    	$ss_id= $queue_data->sub_service_id;
    	switch($this->session->userdata(SESSION_DATA)->service_id){
		    		case "1":
				    	$json_data->selections = $this->Clients_model->get_dps_queue_services($queue_data->id);
				    	$json_data->ap_data = $this->General_model->list_dynamic("academic_program",["status"=>0]);
		    		break;
		    		case "2":
				    	$json_data->classification = $this->General_model->list_dynamic("classification",["status"=>0]);
				    	$json_data->credential_type = $this->General_model->list_dynamic("credential_type",["status"=>0]);
				    	$json_data->ap_data = $this->General_model->list_dynamic("academic_program",["status"=>0]);
				    break;
		    		case "3":
		    		case "4":
						if($queue_data->is_api){
							$api_data = new stdCLass();
							$api_data->trans_code = $queue_data->trans_code!=""?$queue_data->trans_code:"1";
							$api_data->status = $queue_data->status;
							$api_data->queue_id = $queue_data->id;
							$get_api_data = $this->callApi($api_data,"get_release_details");
							if($get_api_data['error'] == 0){
						    	$json_data->api_data = $get_api_data['result'];
							}else{
						    	$json_data->api_data = false;
							}
					    }else{
					    	$json_data->selections = $this->Clients_model->get_selections($queue_data->id, $ss_id);
					    }
		    		break;
		    		default:
		    		break;
		    	}

			$ticket_number = ($queue_data->priority==1)?"P".$queue_data->ticket_number:$queue_data->ticket_number;
			if(!file_exists($path.$filename)){
				$contents = $ticket_number;
				fopen($path.$filename, 'w');
				sleep(1);
				file_put_contents($path.$filename, $contents); 
			}else{
				$text_file = $this->get_txt($filename);
				$db = ($queue_data->priority==1)?"P".$queue_data->ticket_number:$queue_data->ticket_number;
				if($db == $text_file){
					$contents = $db.' ';
				}else{
					$contents = $db;
				}
				file_put_contents($path.$filename, $contents); 
			}	
			$json_data->message = "Ticket Number $ticket_number is called.";
			$json_data->error = 0;
			$json_data->ticket_number = $ticket_number;
			$json_data->queue_data = $this->Clients_model->get_queue($queue_data->id);
		}else{
			$json_data->error = 1;
			$json_data->message = "No more client available.";
		}
		header('Content-Type: application/json');
		echo json_encode($json_data);
	}

	public function call_again(){
		$queue_id = $this->input->post('queue_id');
		$queue_data = $this->Clients_model->get_queue($queue_id);
		$call_count = $queue_data->call_count+1;
		$data = ['time_last_called'=>date("H:i:s"),'call_count'=>$call_count];
		$update = $this->General_model->update($data,$queue_id,'queues','id');

		$path = (FCPATH)."assets/new_queue/";
		$filename = $this->session->userdata(SESSION_DATA)->window_id.".txt";
		if(!file_exists($path.$filename)){
			$contents = "0";
			fopen($path.$filename, 'w');
			sleep(1);
			file_put_contents($path.$filename, $contents); 
		}
		else{
			$contents = $this->get_txt($filename).' ';
			file_put_contents($path.$filename, $contents); 
		}
			
		echo json_encode($update);
	}

	public function call_latest(){
		$queue_data = $this->Clients_model->call_latest();
		$json_data = new stdClass();
		if($queue_data){
			$call_count = $queue_data->call_count+1;
			$data = ['time_last_called'=>date("H:i:s"),'call_count'=>$call_count];
			$update = $this->General_model->update($data,$queue_data->id,'queues','id');

			$path = (FCPATH)."assets/new_queue/";
			$filename = $this->session->userdata(SESSION_DATA)->window_id.".txt";
			if(!file_exists($path.$filename)){
				$contents = "0";
				fopen($path.$filename, 'w');
				sleep(1);
				file_put_contents($path.$filename, $contents); 
			}
			else{
				$contents = $this->get_txt($filename).' ';
				file_put_contents($path.$filename, $contents); 
			}
			$json_data->error = 0;
			$json_data->ticket_number = $queue_data->ticket_number;
			$json_data->queue_data = $this->Clients_model->get_queue($queue_data->id);
		}else{
			$json_data->error = 1;
		}
		echo json_encode($json_data);
	}

	public function missed(){
		$queue_id = $this->input->post('queue_id');
		$data = ['status'=>1];
		if($queue_id == 0){
			$update = $this->Clients_model->update_missed_call();
		}else{
			$update = $this->General_model->update($data,$queue_id,'queues','id');
		}
		echo json_encode($update);
	}

	public function undo(){
		$queue_id = $this->input->post('queue_id');
		$data = ['status'=>1];
		if($queue_id == 0){
			$update = $this->Clients_model->undo_call();
		}else{
			$update = $this->General_model->update($data,$queue_id,'queues','id');
		}
		echo json_encode($update);
	}

	public function break(){
		$last_data = $this->Clients_model->update_time_finished();
		echo json_encode($last_data);
	}

	public function served(){
		$queue_id = $this->input->post('queue_id');
		$data = ['status'=>2, "time_finished"=>date('H:i:s'), 'user_id'=> $this->session->userdata(SESSION_DATA)->uid];
		$update = $this->General_model->update($data,$queue_id,'queues','id');
		if($update){
			$service_id = $this->input->post('service_id');
			//list all queue_details column
			$cols = ["ofname","olname","omname","afname","alname","amname","request_type","student_no","sais_id","upmail","ap_id","classification","id_type","f5_quantity","credential_type"];
			$int_cols = ["request_type","ap_id","classification","id_type","f5_quantity","credential_type"];
			$data = array();
			//iterate all post data
			foreach($this->input->post() as $key=>$val){
				//check if post data key is in cols
				if(in_array($key,$cols)){
					//add post data to data array for update
					if(in_array($key,$int_cols)){
						$data[$key] = ($val === '' || $val === null) ? null : (int) $val;
					}else{
						$data[$key] = $val;
					}
				}
			}
			$where = array();
			//compare using queue_id
			$where["queue_id"] = $this->input->post('queue_id');
			//update queue_details
			if(!empty($data)){
				$this->General_model->update_where($data,$where,"queue_details");
			}

			switch($service_id){
				case "3":
					$this->update_transcript();
				break;
				case "4":
				break;
				default:
				break;
			}
		}
		echo json_encode($update);
	}

	public function await(){
		$queue_id = $this->input->post('queue_id');
		$data = ['status'=>3, 'window_id'=>0, 'user_id'=> $this->session->userdata(SESSION_DATA)->uid];
		$update = $this->General_model->update($data,$queue_id,'queues','id');
		if($update){
			$service_id = $this->input->post('service_id');
			//list all queue_details column
			$cols = ["ofname","olname","omname","afname","alname","amname","request_type","student_no","sais_id","upmail","ap_id","classification","id_type","f5_quantity","credential_type"];
			$int_cols = ["request_type","ap_id","classification","id_type","f5_quantity","credential_type"];
			$data = array();
			//iterate all post data
			foreach($this->input->post() as $key=>$val){
				//check if post data key is in cols
				if(in_array($key,$cols)){
					//add post data to data array for update
					if(in_array($key,$int_cols)){
						$data[$key] = ($val === '' || $val === null) ? null : (int) $val;
					}else{
						$data[$key] = $val;
					}
				}
			}
			$where = array();
			//compare using queue_id
			$where["queue_id"] = $this->input->post('queue_id');
			//update queue_details
			if(!empty($data)){
				$this->General_model->update_where($data,$where,"queue_details");
			}

			switch($service_id){
				case "3":
					$this->update_transcript();
				break;
				case "4":
				break;
				default:
				break;
			}
		}
		echo json_encode($update);
	}

	public function update_transcript(){
		$quantity = $this->input->post('quantity');
		$sub_selection = $this->input->post('sub_selection');
		$qdc_id = $this->input->post('qdc_id');
		if($this->input->post('trans_code')){
			$release_to = $this->input->post('afname')!=""?$this->input->post('afname')." ".$this->input->post('alname'):$this->input->post('ofname')." ".$this->input->post('olname');
			$release_by = $this->session->userdata(SESSION_DATA)->first_name." ".$this->session->userdata(SESSION_DATA)->last_name;
			$api_data = new stdClass();
			$api_data->trans_code = $this->input->post('trans_code');
			$api_data->queue_id = $this->input->post('queue_id');
			$api_data->released_to = $release_to;			
			$api_data->released_by = $release_by;			
			$release = $this->callApi($api_data,'release_docs');
			if($release['error'] == 1){
				$data = ['status'=>0, "time_finished"=>null, 'user_id'=> 0];
				$update = $this->General_model->update($data,$this->input->post('queue_id'),'queues','id');
			}
			return $release;
		}
		if($quantity){
			foreach($quantity as $key=>$val){
				if($val>0 && $qdc_id[$key] == 0){
					$queue_details_cert[] =["c_id"=>$sub_selection[$key],"queue_id"=>$this->input->post('queue_id'),"quantity"=>$val];
				}else{
					$this->General_model->update_where(["quantity"=>$val],["id"=>$qdc_id[$key]],"queue_details_cert");
				}
			}
			if(isset($queue_details_cert)){
				$this->General_model->insert_batch("queue_details_cert",$queue_details_cert);
			}
		}
	}

	public function get_last_call(){
		$data = $this->Clients_model->get_last_call();
			
		echo json_encode($data);
	}


  	public function get_selection_list(){
	    	$this->load->model('General_model');
	    	$ss_id= $this->input->post("id");
	    	$output = $this->General_model->list_dynamic("certifications",["ss_id"=>$ss_id],"order");
	        echo json_encode($output);
  	}

  	public function get_dps_services(){
	    	$this->load->model('General_model');
	    	$service_type= $this->input->post("service_type");
	    	$output = $this->General_model->list_dynamic("dps_services",["service_type"=>$service_type]);
	        echo json_encode($output);
  	}

  	public function get_sub_services(){
	    	$this->load->model('General_model');
	    	$service_id= $this->input->post("service_id");
	    	$output = $this->General_model->list_dynamic("sub_services",["service_id"=>$service_id,"status"=>0]);
	        echo json_encode($output);
  	}

  	public function dps_delete_service(){
  		$id = $this->input->post('id');
  		$queue_id = $this->input->post('queue_id');
  		$this->General_model->delete("queue_details_dps",["id"=>$id]);
		$jsondata = $this->Clients_model->get_dps_queue_services($queue_id);
        echo json_encode($jsondata);
  	}

  	public function add_dps_services(){
  		$service_type = $this->input->post('service_type');
  		$queue_id = $this->input->post('queue_id');
  		$dps_service_id = $this->input->post('dps_service_id');

  		foreach($dps_service_id as $val){
			$queue_details_dps[] =["ds_id"=>$val,"queue_id"=>$queue_id];
  		}
		$this->General_model->insert_batch("queue_details_dps",$queue_details_dps);
		$jsondata = $this->Clients_model->get_dps_queue_services($queue_id);
        echo json_encode($jsondata);
  	}

  	public function get_uncalled_queue(){
    	$output = $this->Clients_model->get_uncalled_queue();
	    echo json_encode($output);
  	}

  	public function transfer_client(){
  		$json_data = new stdClass();
  		$json_data->is_transferred = $this->Clients_model->transfer_client();
  		$clients = $this->Clients_model->count_clients_today();
		$json_data->regular = 0;
		$json_data->priority = 0;
  		if($clients){
  			foreach($clients as $val){
  				if($val->priority==1){
		  			$json_data->priority = 1;
  				}
  				if($val->priority==0){
		  			$json_data->regular = 1;
  				}
  			}
  		}
  		echo json_encode($json_data);
  	}

  	public function get_ap(){
  		echo json_encode($this->General_model->list_dynamic("academic_program",["status"=>0]));
  	}

  	public function update_trans_code(){
  		$trans_code = (string) ($this->input->post("trans_code") ?? '');
  		$queue_id = $this->input->post("queue_id");
		$update_status = $this->General_model->update_where(["trans_code"=>$trans_code],["queue_id"=>$queue_id],"queue_details");
		echo json_encode($update_status);
  	}


	public function get_client_list() {
    	$this->load->model('Users_model');
    	$this->load->model('General_model');
        $list = $this->Clients_model->get_datatables();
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
        	$ticket_number = ($val->priority == 1)?"P".$val->ticket_number:$val->ticket_number;
        $row = array();
        $row[] = $ticket_number;
        $row[] = $val->owner_fullname;
        // $row[] = $val->priority==1?"<span><i class='fa fa-check text-danger'></i></span>":"<span><i class='fa fa-close'></i></span>";
        $call = $val->called==1?"<span><i class='fa fa-check'></i></span>":"<span><i class='fa fa-close'></i></span>";
        $call .= " ".$val->time_called;
        $row[] = $call;
				$row[] = $status;
		        $row[] = $val->sub_service;
				if($val->status != 2){
		    		$actions="<center>
		    					<div class='btn btn-group'>
									<button class='btn btn-primary btn-sm call_btn btn-modal' 
									queue_id='$val->id'
									ticket_number='$val->ticket_number'
									time_created='$val->time_created'
									title='Call Client'
									>
										<span>
											<i class='fa fa-bullhorn'></i>
										</span>
									</button>
									<button class='btn btn-info btn-sm details_btn btn-modal' 
									queue_id='$val->id'
									ticket_number='$val->ticket_number'
									time_created='$val->time_created'
									title='View Details'
									>
										<span>
											<i class='fa fa-eye'></i>
										</span>
									</button>
								</div>
							</center>";
				}else{
					$actions="<center>
		    					<div class='btn btn-group'>
									<button class='btn btn-info btn-sm details_btn btn-modal' 
									queue_id='$val->id'
									ticket_number='$val->ticket_number'
									time_created='$val->time_created'
									title='View Details'
									>
										<span>
											<i class='fa fa-eye'></i>
										</span>
									</button>
								</div>
							</center>";
				}
				$row[] = $actions;
				$row[] = $val->priority;
				$row[] = $val->called;
            $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->Clients_model->count_all(),
                        "recordsFiltered" => $this->Clients_model->count_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}

	public function get_other_client_list() {
    	$this->load->model('Users_model');
    	$this->load->model('General_model');
        $list = $this->Clients_model->get_other_datatables();
        $data = array();
        foreach ($list as $val) {
        	switch($val->status){
        		case '1':
        			$status = 'Missed(Window:'.$val->window_served_id.')';
    			break;
    			case "2":
    				$status = 'Served(Window:'.$val->window_served_id.')';
				break;
    			case "3":
    				$status = 'Await';
				break;
				default:
					$status = 'Queued';
				break;
        	}
        	$ticket_number = ($val->priority == 1)?"P".$val->ticket_number:$val->ticket_number;
        $row = array();
        $row[] = $ticket_number;
        $row[] = $val->owner_fullname;
        // $row[] = $val->priority==1?"<span><i class='fa fa-check text-danger'></i></span>":"<span><i class='fa fa-close'></i></span>";
        $call = $val->called==1?"<span><i class='fa fa-check'></i></span>":"<span><i class='fa fa-close'></i></span>";
        $call .= " ".$val->time_called;
        $row[] = $call;
				$row[] = $status;
		        $row[] = $val->service." <hr> ".$val->sub_service;
				if($val->status != 2 && $val->status != 3){
		    		$actions="<center>
		    					<div class='btn btn-group'>
									<button class='btn btn-primary btn-sm call_btn btn-modal' 
									queue_id='$val->id'
									ticket_number='$val->ticket_number'
									time_created='$val->time_created'
									title='Call Client'
									>
										<span>
											<i class='fa fa-bullhorn'></i>
										</span>
									</button>
									<button class='btn btn-info btn-sm details_btn btn-modal' 
									queue_id='$val->id'
									ticket_number='$val->ticket_number'
									time_created='$val->time_created'
									title='View Details'
									>
										<span>
											<i class='fa fa-eye'></i>
										</span>
									</button>
								</div>
							</center>";
				}else{
					$actions="<center>
		    					<div class='btn btn-group'>
									<button class='btn btn-info btn-sm details_btn btn-modal' 
									queue_id='$val->id'
									ticket_number='$val->ticket_number'
									time_created='$val->time_created'
									title='View Details'
									>
										<span>
											<i class='fa fa-eye'></i>
										</span>
									</button>
								</div>
							</center>";
				}
				$row[] = $actions;
				$row[] = $val->priority;
				$row[] = $val->called;
				$row[] = $val->status;
            $data[] = $row;
        }
 
        $output = array(
                        "draw" => $_POST['draw'],
                        "recordsTotal" => $this->Clients_model->count_other_all(),
                        "recordsFiltered" => $this->Clients_model->count_other_filtered(),
                        "data" => $data,
                );
        //output to json format
        echo json_encode($output);
	}

	public function services_adm(){
		$this->isAllowed();
		$this->data['collapse'] = true;
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['content'] = 'clients/for_admission/services.php';
		$this->data['links'] = $this->linkGenerator();
		$services = $this->General_model->list_dynamic('services',["status"=>0]);
		$this->data['academic_program'] = $this->General_model->list_dynamic('academic_program',[]);
		$this->data['services'] = $services;
		$this->data['classification'] = $this->General_model->list_dynamic('classification',["status"=>0]);
		$this->data['credential_type'] = $this->General_model->list_dynamic('credential_type',["status"=>0]);
		$this->data['client_type'] = $this->General_model->list_dynamic('client_type',["is_active"=>1]);
		foreach($services as $key=>$val){
			$this->data['sub_services'][$key]= $this->Clients_model->get_sub_services($val->id);
		}
		$this->load->view('template/admin', $this->data);
	}

	public function add_queue_adm(){
		$service_id = $this->input->post('service_id');
		$sub_service_id = $this->input->post('sub_service_id');
		$default_number = $this->input->post('default_number');
		$sub_selection = $this->input->post('sub_selection');
		$quantity = $this->input->post('quantity');
		$dps_services = $this->input->post('dps_services');
		$client_type = $this->input->post('client_type');
		$priority = $this->input->post('priority')==null?0:1;
		$today = date('Y-m-d');
		$time = date('H:i:s');
		$newticket = $this->Clients_model->get_lastnumber($today,$service_id); 
		$data = new stdClass();
		$data->service_id = (int) ($service_id ?? 0);
		$data->sub_service_id = ($sub_service_id === null || $sub_service_id === '') ? null : (int) $sub_service_id;
		$data->client_type_id = (int) ($client_type ?? 0);
		$data->sex_at_birth = (string) ($this->input->post('sex_at_birth') ?? '');
		$data->priority = $priority==null?0:(int) $priority;
		$data->date_created = $today;
		$data->time_created = $time;

		$last_queue = new stdClass();
		$last_queue->date = $today;
		if($this->input->post('queue_no')==''){
			if($newticket){
				$data->ticket_number = $newticket+1;
				$last_queue->last_queue = $data->ticket_number;
			}else{
				$data->ticket_number = $default_number+1;
				$last_queue->last_queue = $data->ticket_number;
			}
		}else{
			$is_found = $this->General_model->list_dynamic('queues',["ticket_number"=>$this->input->post('queue_no'), "date_created"=>date("Y-m-d")]);
			if($is_found){
				$json_data = new stdClass();
				$json_data->message = 'Duplicate Queue Number';
				$json_data->error = 1;
				echo json_encode($json_data);
				exit();
			}else{
				$data->ticket_number = $this->input->post('queue_no');
				$last_queue->last_queue = $this->input->post('queue_no');
			}
		}
		
		$this->General_model->update_where($last_queue,["service_id"=>$service_id],"last_queue");
		$queue_details = new stdClass();
		$student_no = $this->input->post('student_no');
		$student_data = $this->General_model->list_dynamic('student_admission_data',["student_no"=>$student_no]);
		if($student_data){
			$queue_details->ofname = $student_data[0]->fname;
			$queue_details->omname = $student_data[0]->mname;
			$queue_details->olname = $student_data[0]->lname;
			$queue_details->ap_id = $student_data[0]->ap_id;
		}else{
			$queue_details->ofname = "";
			$queue_details->omname = "";
			$queue_details->olname = "";
		}
		$is_owner = $this->input->post('is_owner');
		$request_type = $this->input->post('request_type');
		$credential_type = $this->input->post('credential_type');
		$classification = $this->input->post('classification');

		$queue_id = $this->General_model->add_data('queues',$data);
		$queue_details->queue_id = (int) $queue_id;
		$queue_details->is_owner = ($is_owner === null || $is_owner === '') ? null : (int) $is_owner;
		$queue_details->request_type = ($request_type === null || $request_type === '') ? null : (int) $request_type;
		$queue_details->student_no = $this->input->post('student_no');
		$queue_details->afname = $this->input->post('afname');
		$queue_details->amname = $this->input->post('amname');
		$queue_details->alname = $this->input->post('alname');
		$queue_details->credential_type = ($credential_type === null || $credential_type === '') ? null : (int) $credential_type;
		$queue_details->classification = ($classification === null || $classification === '') ? null : (int) $classification;
		$queue_details->trans_code = (string) ($this->input->post('trans_code') ?? '');
		$queue_details_id = $this->General_model->add_data('queue_details',$queue_details);


		$json_data = new stdClass();
		$json_data->ticket_number = $data->ticket_number;
		$json_data->queue_id = $queue_id;
		$json_data->priority = $priority;
		$json_data->error = 0;
		echo json_encode($json_data);
	}

	public function forbidden()
	{
		$this->load->view('errors/index.html');
	} 
}