<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	protected $data = array();
	protected $login_user_data = array();
	public function __construct()
	{
		parent::__construct();

		// $this->data['bread_crumbs'] = array();
	}
	
	public function admin_loader()
	{
		// $this->data["login_admin_data"] = $this->session->userdata('login_admin_data');
	}
	
	protected function redirect_to_default_page() 
	{				
 		//redirect(site_url("admin/home"));
	}
	
	protected function isLogin()
	{
		$this->load->model('General_model', '', TRUE);
		if(!$this->session->userdata(SESSION_DATA))
		{
			if ($this->input->cookie('our_queue_token')) {
				$cookie = base64_decode((string) $this->input->cookie('our_queue_token'));
				if (strpos((string) $cookie, ':') !== FALSE) {
		        list($session_id, $token) = explode(':', $cookie, 2);
				$this->load->model('User_login_model', '', TRUE);
				// if($captcha==$this->session->userdata('captcha')){
				$user_information = $this->User_login_model->verify_token($session_id);
				if($user_information != false) 
				{
					if(password_verify($token, $user_information->token)){
						$this->create_session($user_information);
						$new_session_id = session_id();
						$data = new stdClass();
						$data->session_id = $new_session_id;
						$where = new stdClass();
						$where->session_id = $session_id;
						$this->General_model->update_where($data,$where,"user_token");
		                // setcookie('our_queue_token', base64_encode($new_session_id . ':' . $token), $cookie_expiration, '/', $_SERVER['HTTP_HOST'], true, true);
						// redirect(base_url($user_information->home_page));
					}
				}
				}
			}	
			redirect(site_url("Authentication/login_page"));
		}else{
			$this->load->model('User_login_model', '', TRUE);
			//get user data (is_restricted and window_id)
			$userdata = $this->User_login_model->get_user_data();
			$is_restricted = $userdata->is_restricted;

			//function for queueing system only to easily update window_id of user
			// Retrieve the session data
			$sessiondata = $this->session->userdata(SESSION_DATA);
			// Update the window_id property
			$sessiondata->window_id = $userdata->window_id;
			// Set the session data again
			$this->session->set_userdata(SESSION_DATA, $sessiondata);
			//end for queueing system only

			//if is_restricted is = 1, redirect to restricted page
			if($is_restricted){
				redirect(site_url("Authentication/restricted"));
			}
		}
	}

	protected function linkGenerator()
	{
		$this->load->model('General_model', '', TRUE);
		//check if method name is index, if index return blank if not return method name
		$method_name = ($this->router->fetch_method() == 'index')?'':$this->router->fetch_method();
		//set active links url (class/method)
		$active_link = $this->router->fetch_class().'/'.$method_name;
		//get active link_id and parent_id in link tbl using link field
		$active_link_id = $this->General_model->get_active_link($active_link);
		$links_label = $this->session->userdata(SESSION_DATA)->links_label;
		$tree_data = $this->General_model->link_tree();
		$active_link_id = ($active_link_id==null)?[0,0]:$active_link_id;
		$link_generated = $this->_buildLinkTree($tree_data, 0);
		return $this->_printLinkTree($link_generated, $links_label, $active_link_id);
	}

	private function _buildLinkTree($data, $parentId)
	{
		$branch = array();

		foreach ($data as $element) 
		{
			if ($element->parent_id == $parentId) 
			{
				$children = $this->_buildLinkTree($data, $element->link_id);
				if ($children) 
				{
					$element->children = $children;
				}
				$branch[] = $element;
			}
		}
		return $branch;
	}

	private function _printLinkTree($array, $links_label, $active_link_id)
	{
		$output = '';
		foreach ($array as $a) {
			if (!empty(array_intersect(array($a->label), $links_label))) {
				//if parent and multiple is false add direct link
				if ($a->multiple == 0) {
					$active = (in_array($a->link_id, $active_link_id)) ? "active" : "";
					$output .= "<li class='nav-item '>";
					$output .= "<a class='nav-link " . $active . "' href='" . base_url() . $a->link . "'>";
					$output .= "<i class='" . $a->icon . "'></i> ";
					$output .= "<p>" . $a->label . "</p></a>";
					$output .= "</li>";
				//if multiple is true start tree view
				} else {
					$active = (in_array($a->link_id, $active_link_id)) ? "active" : "";
					$open = (in_array($a->link_id, $active_link_id)) ? "menu-is-opening menu-open" : "";
					$output .= "<li class='nav-item $open'>";
					$output .= "<a class='nav-link " . $active . "' href='#'>";
					$output .= "<i class='" . $a->icon . "'></i> ";
					$output .= "<p>" . $a->label;
					$output .= "<i class='right fa fa-angle-left pull-right'></i>";
					$output .= "</p>";
					$output .= "</a>";
					$output .= "<ul class='treeviewnav nav-treeview'>";
				}
				if (isset($a->children)) {
					$output .= $this->_printLinkTree($a->children, $links_label, $active_link_id);
				}
				//if multiple is true end tree view
				if ($a->multiple == 1) {
					$output .= "</ul>";
				}
			}
			$output .= "</li>";
		}
		return $output;
	}

	protected function isAllowed()
	{
		$allowed_links = $this->session->userdata(SESSION_DATA)->links;
		$link_loc = [];
		if($this->router->fetch_method() == 'index'){
			$link_loc[] = $this->router->fetch_class().'/'.$this->router->fetch_method();
			$link_loc[] = $this->router->fetch_class().'/';
			$link_loc[] = $this->router->fetch_class();
		}else{
			$link_loc[] = $this->router->fetch_class().'/'.$this->router->fetch_method();
		}
		// echo '<pre>' . var_export($allowed_links, true) . '</pre>';
		// echo '<pre>' . var_export($link_loc, true) . '</pre>';
    	if(empty(array_intersect($link_loc, $allowed_links)))
		{
			redirect(site_url("Admin/forbidden"));
		}
	}

	protected function array_dump($array, $name = 'var') {
	    highlight_string("<?php\n\$$name =\n" . var_export($array, true) . ";\n?>");
	    exit();
	}

	protected function resizeImage($filename,$path){
      $source_path = $path . $filename;
      $target_path = $path;
      $config_manip = array(
          'image_library' => 'gd2',
          'source_image' => $source_path,
          'new_image' => $target_path,
          'maintain_ratio' => TRUE,
          'width' => 600,
      );
   
      $this->load->library('image_lib', $config_manip);
      if (!$this->image_lib->resize()) {
          echo $this->image_lib->display_errors();
      }
   
      $this->image_lib->clear();
   }

	protected function get_img($path){
	    $url = $path;
 
		// Initialize a CURL session.
		$ch = curl_init();

		// Return Page contents.
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		// Grab URL and pass it to the variable
		curl_setopt($ch, CURLOPT_URL, $url);

		$result = curl_exec($ch);

		return $result;
  	}

	  protected function outputJSON($data)
	  {
		  header("Content-Type: application/json");
		  
		  echo json_encode($data);
		  
		  exit();
	  }

    protected function send_email($data){
	    $this->load->config('email');
        $this->load->library('email');
        
        $from = $this->config->item('smtp_user');
        $to = $data->to;
        $subject = $data->subject;
        $message = $data->message;

        $this->email->set_newline("\r\n");
        $this->email->from($from);
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($message);

        if ($this->email->send()) {
            return 1;
        } else {
            return 0;
        }
    }

	protected function handleCors() {
        $allowed_raw = (string) env('CORS_ALLOWED_ORIGINS', '');
        $allowed_origins = array_filter(array_map('trim', explode(',', $allowed_raw)));

        if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowed_origins, TRUE)) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Max-Age: 86400');
            header('Vary: Origin');
        }

        // Access-Control headers are received during OPTIONS requests
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'])) {
                header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
            }

            if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS'])) {
                header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
            }
            exit(0);
        }
    }

	protected function generate_fields($fields,$options = false){
			$doc_detail_fields = "";
		  foreach($fields as $val){
		  	if($val->is_required == 1){
		  		$red ="red";
		  		$required ="required";
		  	}else{
		  		$red ="";
		  		$required ="";
		  	}

		  	$value =(isset($val->value))?$val->value:""; 
		  	
		    switch($val->fieldtype){
		      case '1'://textbox
		      $doc_detail_fields .="<span class='text_span $red'><label>{$val->fieldname}:</label>
		      <input type='text' class='form-control fieldname_id{$val->id} text' name='{$val->id}' required='required' value='$value'></span>
		                    ";
		      break;
		      case '2'://textarea
		      $doc_detail_fields .="<span class='textarea_span $red'><label>{$val->fieldname}:</label><textarea class='form-control fieldname_id{$val->id} textarea' rows='3' name='{$val->id}' required='required'>$value</textarea></span>
		                    ";
		      break;
		      case '3'://datepicker

		      $doc_detail_fields .="<label class='$red'>{$val->fieldname}:</label>";
		      $doc_detail_fields .="<input type='text' class='form-control datepicker fieldname_id{$val->id}' name='{$val->id}' required='required' value='$value'>
		                    ";
		       break;
		      case '4'://daterange picker

		      $doc_detail_fields .="<label class='$red'>{$val->fieldname}:</label>";
		      $doc_detail_fields .="<input type='text' class='form-control  fieldname_id{$val->id} daterange' name='{$val->id}' required='required' value='$value'>
		                    ";
		       break;
					case "5"://yes or no
					$doc_detail_fields .="<label class='$red'>$val->fieldname:</label>
					      <select class='form-control select2_yn fieldname_id $val->id.' name='$val->id' id='select2'>";
					      if($value=="NO"){
					      	$doc_detail_fields .= "<option value='NO' selected>NO</option>";
					      	$doc_detail_fields .= "<option value='YES'>YES</option>";
					      }else{
					      	$doc_detail_fields .= "<option value='NO'>NO</option>";
					      	$doc_detail_fields .= "<option value='YES' selected>YES</option>";
					      }
					$doc_detail_fields .="</select>";
					break;
		      case '6'://text box num_only
		      $doc_detail_fields .="<span class='text_span $red'><label>{$val->fieldname}:</label>
		      <input type='text' class='form-control num_only fieldname_id{$val->id} text' name='{$val->id}' required='required' value='$value'></span>
		                    ";
		      break;
		      case '7'://select2

		      $doc_detail_fields .="<label class='$red'>{$val->fieldname}:</label>
		                    <select class='form-control select2 fieldname_id{$val->id}' name='{$val->id}' id='purpose' readonly='readonly'>";
		                     $doc_detail_fields .= "<option value='For Board/Licensure Examinations'>For Board/Licensure Examinations</option>"; 
		                     $doc_detail_fields .= "<option value='For Employment'>For Employment</option>";
		                     $doc_detail_fields .= "<option value='Others'>Others</option>";
		                    //});
		     $doc_detail_fields .='</select>';
		       break;
		   case "8"://for upload file
		    $doc_detail_fields .="<input type='hidden' name='upload_id[]' value='{$val->id}'>";
		    $doc_detail_fields .="
                      <div class='input-group'>
                        <div class='custom-file'>
                          <input type='file' name='upload_file{$val->id}' id='userfile' size='20' accept='application/pdf' {$required}/>
                          <label class='custom-file-label {$red}' for='userfile' id='file_label'>{$val->fieldname}</label>
                        </div>
                      </div>
		                ";
		     break;	
		     case "9"://radio button
		     	$doc_detail_fields .="<div class='form-group'>
						<div class='custom-control custom-radio'>
						<input class='custom-control-input' type='radio' id='customRadio1' name='customRadio'>
						<label for='customRadio1' class='custom-control-label'>Custom Radio</label>
						</div>
						<div class='custom-control custom-radio'>
						<input class='custom-control-input' type='radio' id='customRadio2' name='customRadio' checked=''>
						<label for='customRadio2' class='custom-control-label'>Custom Radio checked</label>
						</div>
					</div>";
					break;	
		  }
		}
	return $doc_detail_fields;
	}

	protected function callApi($data,$method) {
	    $url = TRANSCRIPT_API.$method; // Replace with your actual API URL
	    $api_data = array();
	    $api_data['apiKey'] = (string) env('OUR_IS_API_KEY', '');
	    foreach($data as $key=>$val){
	    	$api_data[$key] = $val;
	    }
	    $data_string = http_build_query($api_data);

	    // Initialize cURL session
	    $ch = curl_init();
	    // Set the URL and other options
	    curl_setopt($ch, CURLOPT_URL, $url);
	    curl_setopt($ch, CURLOPT_POST, true);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
	    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

	    // Execute the cURL session and fetch response
	    $response = curl_exec($ch);

	    // Check for cURL errors
	    if (curl_errno($ch)) {
	        $error_msg = 'cURL error: ' . curl_error($ch);
	        return array('error' => '1', 'status' => 'error', 'message' => $error_msg);
	    } 

	    // Decode the JSON response
	    $result = json_decode($response, true);

	    // Check for JSON decoding errors
	    if ($result === null && json_last_error() !== JSON_ERROR_NONE) {
	        return array('error' => '1', 'message' => 'JSON decode error: ' . json_last_error_msg());
	    }else{
	        return array('error' => '0', 'result' => $result);
	    }

	}

  	protected function test() {
		echo "end";
		exit();
	}
}
