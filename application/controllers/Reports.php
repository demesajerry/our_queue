<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->isLogin();
		//$this->output->enable_profiler(TRUE);
	}

	public function index()
	{

	}

	public function document_counter()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/document_counter/index';
		$where = new stdClass();
		$where->unit_parent = 0;
		$this->data['division'] = $this->General_model->list_dynamic(ERDBDTRS.'.divunit',$where);
		$this->data['doc_type'] = $this->General_model->list('doc_type');
		$this->load->view('template/admin', $this->data);
	}

	public function time_analysis()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/time_analysis/index';

		$where = new stdClass();
		$where->status = 0;
		$this->data['services'] =  $this->General_model->list_dynamic("services",$where);
		$this->data['users'] =  $this->General_model->list_dynamic("users",$where);
		$this->load->view('template/admin', $this->data);
	}

	public function clients()
	{
		$this->isAllowed();
		$this->load->model('Admin_model', '', TRUE);
		$this->data['userdata'] = $this->session->userdata(SESSION_DATA);
		$this->data['links'] = $this->linkGenerator();
		$this->data['content'] = 'reports/clients/index';

		$where = new stdClass();
		$where->status = 0;
		$this->data['services'] =  $this->General_model->list_dynamic("services",$where);
		$this->data['users'] =  $this->General_model->list_dynamic("users",$where);
		$this->load->view('template/admin', $this->data);
	}

	public function time_analysis_list(){
    	$this->load->model('Reports_time_analysis_model');
    	$this->load->model('General_model');
        $list = $this->Reports_time_analysis_model->get_list();
        $status = $list?1:0;
        $data = array();
        $uncalled = 0;
        $missed = 0;
        $served = 0;
		$waitingTimesInSeconds = [];
		$minWaitingTime = 0;
		$maxWaitingTime = 0;
		$totalWaitingTimeInSeconds = 0;
		$averageWaitingTimeInSeconds = 0;

		$serviceTimesInSeconds = [];
		$minServiceTime = 0;
		$maxServiceTime = 0;
		$totalServiceTimeInSeconds = 0;
		$averageServiceTimeInSeconds = 0;

        foreach ($list as $val) {
        	if($val->called == 1 && $val->time_called != null){
	        	//waiting time
	        	$waitingTime = (string) ($val->waiting_time_stat ?? '00:00:00');
			  	// Convert hh:mm:ss to seconds
			    list($hours, $minutes, $seconds) = array_pad(explode(':', $waitingTime), 3, 0);
			    $waitingTimeInSeconds = ((int) $hours * 3600) + ((int) $minutes * 60) + (int) $seconds;
			    // Collect waiting times in seconds
			    $waitingTimesInSeconds[] = $waitingTimeInSeconds;

			    // Update min and max waiting times
			    if ($waitingTimeInSeconds < $minWaitingTime || $minWaitingTime == 0) {
			        $minWaitingTime = $waitingTimeInSeconds;
			    }
			    if ($waitingTimeInSeconds > $maxWaitingTime) {
			        $maxWaitingTime = $waitingTimeInSeconds;
			    }
			    // Calculate total waiting time in seconds
			    $totalWaitingTimeInSeconds += $waitingTimeInSeconds;
			}
		    if($val->status == 2 && $val->time_finished != null){
			    //service Time
	        	$serviceTime = (string) ($val->service_time_stat ?? '00:00:00');
			  	// Convert hh:mm:ss to seconds
			    list($hours, $minutes, $seconds) = array_pad(explode(':', $serviceTime), 3, 0);
			    $serviceTimeInSeconds = ((int) $hours * 3600) + ((int) $minutes * 60) + (int) $seconds;
			    // Collect waiting times in seconds
			    $serviceTimesInSeconds[] = $serviceTimeInSeconds;

			    // Update min and max waiting times
			    if ($serviceTimeInSeconds < $minServiceTime || $minServiceTime == 0) {
			        $minServiceTime = $serviceTimeInSeconds;
			    }
			    if ($serviceTimeInSeconds > $maxServiceTime) {
			        $maxServiceTime = $serviceTimeInSeconds;
			    }

			    // Calculate total waiting time in seconds
			    $totalServiceTimeInSeconds += $serviceTimeInSeconds;
			}

        	$time_analysis = "<label>Waiting Time:</label><p class='red'>$val->waiting_time</p>
        						<hr>
							<label>Service_time:</label><p class='red'>$val->service_time</p>";
        	$called_time = "<label>Initial Call:</label><p class='red'>$val->time_called</p>
        						<hr>
							<label>Last Called:</label><p class='red'>$val->time_last_called</p>
        						<hr>
							<label>Number of Calls:$val->call_count</label>
							";
			switch($val->status){
				case 1:
					$missed++;
					$status_label = "MISSED";
				break;
				case 2:
					$served++;
					$status_label = "SERVED";
				break;
				default:
					$uncalled++;
					$status_label = "UNCALLED";
				break;
			}
            $row = array();
            $row[] = $val->service;
            $row[] = $val->sub_service;
            $row[] = $val->s_service;
            $row[] = $val->served_by;
            $row[] = $val->date_created;
            $row[] = $val->time_created;
            $row[] = $called_time;
            $row[] = $val->time_finished;
            $row[] = $time_analysis;
            $row[] = $status_label;
            $data[] = $row;
        }

		function formatTimeComponent($value, $unit) {
		    return $value > 0 ? "$value $unit" . ($value > 1 ? 's' : '') : '';
		}

		// Calculate average waiting time in seconds
		if (count($waitingTimesInSeconds) > 0) {
		    $averageWaitingTimeInSeconds = (int) round($totalWaitingTimeInSeconds / count($waitingTimesInSeconds));
		}
		// Convert average waiting time back to hh:mm:ss format
		$averageWaitingTimeHours = floor($averageWaitingTimeInSeconds / 3600);
		$averageWaitingTimeMinutes = floor(($averageWaitingTimeInSeconds % 3600) / 60);
		$averageWaitingTimeSeconds = $averageWaitingTimeInSeconds % 60;

		$min_waiting_time = formatTimeComponent(floor($minWaitingTime / 3600), 'Hour') . ' ' . formatTimeComponent(floor(($minWaitingTime % 3600) / 60), 'Min') . ' ' . formatTimeComponent($minWaitingTime % 60, 'Sec');
		$max_waiting_time = formatTimeComponent(floor($maxWaitingTime / 3600), 'Hour') . ' ' . formatTimeComponent(floor(($maxWaitingTime % 3600) / 60), 'Min') . ' ' . formatTimeComponent($maxWaitingTime % 60, 'Sec');
		$avg_waiting_time = formatTimeComponent($averageWaitingTimeHours, 'Hour') . ' ' . formatTimeComponent($averageWaitingTimeMinutes, 'Min') . ' ' . formatTimeComponent($averageWaitingTimeSeconds, 'Sec');
		$waiting_time = ["min"=>$min_waiting_time,"max"=>$max_waiting_time,"avg"=>$avg_waiting_time];

		// Calculate average service time in seconds
		if (count($serviceTimesInSeconds) > 0) {
		    $averageServiceTimeInSeconds = (int) round($totalServiceTimeInSeconds / count($serviceTimesInSeconds));
		}
		// Convert average service time back to hh:mm:ss format
		$averageServiceTimeHours = floor($averageServiceTimeInSeconds / 3600);
		$averageServiceTimeMinutes = floor(($averageServiceTimeInSeconds % 3600) / 60);
		$averageServiceTimeSeconds = $averageServiceTimeInSeconds % 60;

		$min_service_time = formatTimeComponent(floor($minServiceTime / 3600), 'Hour') . ' ' . formatTimeComponent(floor(($minServiceTime % 3600) / 60), 'Min') . ' ' . formatTimeComponent($minServiceTime % 60, 'Sec');
		$max_service_time = formatTimeComponent(floor($maxServiceTime / 3600), 'Hour') . ' ' . formatTimeComponent(floor(($maxServiceTime % 3600) / 60), 'Min') . ' ' . formatTimeComponent($maxServiceTime % 60, 'Sec');
		$avg_service_time = formatTimeComponent($averageServiceTimeHours, 'Hour') . ' ' . formatTimeComponent($averageServiceTimeMinutes, 'Min') . ' ' . formatTimeComponent($averageServiceTimeSeconds, 'Sec');

		$service_time = ["min"=>$min_service_time,"max"=>$max_service_time,"avg"=>$avg_service_time];
		$call_status = ["Missed"=>$missed,"Served"=>$served,"Uncalled"=>$uncalled];
        $output = array(
                        "data" => $data,
                        "call_status"=>$call_status,
                        "waiting_time"=>$waiting_time,
                        "service_time"=>$service_time,
                        "status"=>$status,
                        "hourly_data"=>$this->Reports_time_analysis_model->hourly_data(),
                        "total_hourly_data"=>$this->Reports_time_analysis_model->total_hourly_data(),
                );
        //output to json format
        echo json_encode($output);
	}

	public function clients_list(){
    	$this->load->model('Reports_model');
    	$this->load->model('General_model');
        $list = $this->Reports_model->client_list();
        $status = $list?1:0;
        $data = array();
        foreach ($list as $val) {
			switch($val->status){
				case 1:
					$status_label = "MISSED";
				break;
				case 2:
					$status_label = "SERVED";
				break;
				default:
					$status_label = "UNCALLED";
				break;
			}
            $row = array();
            $row[] = $val->client;
            $row[] = $val->authorized;
            $row[] = $val->service;
            $row[] = $val->sub_service;
            $row[] = $val->s_service;
            $row[] = $val->served_by;
            $row[] = $val->datetime_created;
            $row[] = $status_label;
            $data[] = $row;
    	}
        $output = array(
                        "data" => $data,
                        "status"=>$status,
                );
        echo json_encode($output);
    }

	public function document_counter_json(){
		$this->load->model('Reports_model', '', TRUE);
		$where = new stdClass();
		$where->report_level = $this->input->post("report_level");
		$where->doc_type_id = $this->input->post("doc_type_id");
		$where->date_created = $this->input->post("date_created");
		$todo = $this->input->post("todo");
		$result = new stdClass();
		foreach($todo as $val){
			if($val == 1){
				$result->created = $this->Reports_model->count_created($where);
			}
			if($val == 2){
				$result->received = $this->Reports_model->count_received($where);
			}
			if($val == 3){
				$result->forwarded = $this->Reports_model->count_forwarded($where);
			}
			if($val == 4){
				$result->acted = $this->Reports_model->count_acted($where);
			}
		}

		$this->outputJSON($result);	
	}

	public function document_counter_list(){
		$this->load->model('Reports_model', '', TRUE);
		$where = new stdClass();
		$where->report_level = $this->input->post("report_level");
		$where->doc_type_id = $this->input->post("doc_type_id");
		$where->date_created = $this->input->post("date_created");
		$todo = $this->input->post("todo");
		$result = new stdClass();
		if($todo == 1){
			$result->created = $this->Reports_model->created_list($where);
		}
		if($todo == 2){
			$result->received = $this->Reports_model->received_list($where);
		}
		if($todo == 3){
			$result->forwarded = $this->Reports_model->forwarded_list($where);
		}
		if($todo == 4){
			$result->acted = $this->Reports_model->acted_list($where);
		}

		$this->outputJSON($result);	
	}

	public function get_sub_service_list(){
		$service_id = $this->input->post("service_id");
		$data = $this->General_model->list_dynamic("sub_services",["status"=>0,"service_id"=>$service_id]);
		echo json_encode($data);
	}

}
