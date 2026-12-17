<?php  
	class Clients_model extends CI_Model{		
		var $column_order = array('a.id','a.ticket_number','a.called','a.status','a.priority'); //set column field database for datatable orderable
		var $column_search = array('a.id','a.ticket_number','a.called','a.status','a.priority'); //set column field database for datatable searchable just firstname , lastname , address are searchable
		var $order = array('a.status' => 'ASC','a.id'=>'ASC','a.priority'=>"DESC"); // default order   

		public function __construct(){
			parent::__construct();
			$this->load->database();
		}
		 
public function _get_datatables_query()
{
    $session    = $this->session->userdata(SESSION_DATA);
    $service_id = (int) $session->service_id;
    $window_id  = (int) $session->window_id;
    $today      = date('Y-m-d');

    $this->db->from('queues a');

    if ($service_id === 1) {

        $this->db->select('
            a.id,
            a.ticket_number,
            a.called,
            a.status,
            a.priority,
            a.time_created,
            ANY_VALUE(c.id) AS window_id,
            a.time_called,
            b.description AS service,
            ANY_VALUE(IF(
                qd.olname != "",
                CONCAT(qd.olname, ", ", qd.ofname, " ", qd.omname),
                ""
            )) AS owner_fullname,
            GROUP_CONCAT(
                DISTINCT ds.service
                ORDER BY ds.service
                SEPARATOR "<hr>"
            ) AS sub_service
        ', FALSE);

    } else {

        $this->db->select('
            a.id,
            a.ticket_number,
            a.called,
            a.status,
            a.priority,
            a.time_created,
            ANY_VALUE(c.id) AS window_id,
            a.time_called,
            b.description AS service,
            ANY_VALUE(IF(
                qd.olname != "",
                CONCAT(qd.olname, ", ", qd.ofname, " ", qd.omname),
                ""
            )) AS owner_fullname,
            ss.sub_services AS sub_service
        ', FALSE);
    }

    $this->db->join(
        'sub_services ss',
        'ss.id = a.sub_service_id',
        'left'
    );

    $this->db->join(
        'services b',
        'b.id = a.service_id'
    );

    $this->db->join(
        'windows c',
        'c.service_id = a.service_id'
    );

    $this->db->join(
        'queue_details qd',
        'qd.queue_id = a.id'
    );

    if ($service_id === 1) {

        $this->db->join(
            'queue_details_dps qdd',
            'qdd.queue_id = a.id',
            'left'
        );

        $this->db->join(
            'dps_services ds',
            'ds.id = qdd.ds_id',
            'left'
        );
    }

    $this->db->where('a.date_created', $today);
    $this->db->where('c.id', $window_id);

    /*
     * DataTables search
     */
    $search = isset($_POST['search']['value'])
        ? trim($_POST['search']['value'])
        : '';

    if ($search !== '') {

        $this->db->group_start();

        foreach ($this->column_search as $i => $item) {

            if ($i === 0) {
                $this->db->like($item, $search);
            } else {
                $this->db->or_like($item, $search);
            }
        }

        $this->db->group_end();
    }

    /*
     * Ordering
     */
    if (isset($_POST['order'][0]['column'])) {

        $column_index = (int) $_POST['order'][0]['column'];

        if (isset($this->column_order[$column_index])) {

            $direction = strtolower($_POST['order'][0]['dir'] ?? 'asc');

            $direction = ($direction === 'desc')
                ? 'DESC'
                : 'ASC';

            $this->db->order_by(
                $this->column_order[$column_index],
                $direction
            );
        }

    } elseif (!empty($this->order)) {

        foreach ($this->order as $key => $val) {
            $this->db->order_by($key, $val);
        }
    }

    if ($service_id === 1) {
        $this->db->group_by('a.id');
    }
}

		function get_datatables(){
			$this->_get_datatables_query(); 
			if($_POST['length'] != -1)
			$this->db->limit($_POST['length'], $_POST['start']); 
			// removed leftover debug query dump
			// removed leftover debug echo
			// removed leftover debug exit

			$query = $this->db->get();
			return $query->result();
		}

		function count_filtered(){
			$this->_get_datatables_query();
			$query = $this->db->get();
			return $query->num_rows();
		}

		public function count_all(){
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			$query = $this->db->get();
			return $query->num_rows();
		}  

		public function _get_other_datatables_query(){ 			
			$this->db->from('queues a'); 
			$this->db->select('a.id, a.ticket_number, a.called, a.status, a.priority, a.time_created, ANY_VALUE(c.id) as window_id, a.window_id as window_served_id, a.time_called, b.description as service, ANY_VALUE(IF(qd.olname!="",CONCAT(qd.olname,", ",qd.ofname," ",qd.omname),"")) as owner_fullname, ss.sub_services as sub_service', FALSE); 
			$this->db->join('sub_services ss','ss.id = a.sub_service_id','LEFT'); 
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->join('queue_details qd','qd.queue_id = a.id'); 
			$this->db->join('(select * from log_details WHERE date = "'.date('Y-m-d').'" AND is_logout="0") ld','ld.service_id = a.service_id','LEFT'); 
			$i = 0;
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('ld.id is null',"",false);
			// $this->db->where_in('a.status',[0,1]);
			$this->db->where('c.id !=',$this->session->userdata(SESSION_DATA)->window_id);
			foreach ($this->column_search as $item) { // loop column 
				if($_POST['search']['value']) // if datatable send POST for search
				{
					if($i===0) // first loop
					{
						$this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
						$this->db->like($item, $_POST['search']['value']);
					}
					else
					{
						$this->db->or_like($item, $_POST['search']['value']);
					}

					if(count($this->column_search) - 1 == $i) //last loop
						$this->db->group_end(); //close bracket
				}
				$i++;
			}
			$this->db->group_by("a.id");
			if(isset($_POST['order'])){ // here order processing
				$this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
			}else if(isset($this->order)){
				$order = $this->order;
				foreach($order as $key=>$val){
					$this->db->order_by($key, $val);
				}
			} 
		}  

		function get_other_datatables(){
			$this->_get_other_datatables_query(); 
			if($_POST['length'] != -1)
			$this->db->limit($_POST['length'], $_POST['start']); 
			$query = $this->db->get();
			return $query->result();
		}

		function count_other_filtered(){
			$this->_get_other_datatables_query();
			$query = $this->db->get();
			return $query->num_rows();
		}

		public function count_other_all(){
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('c.id !=',$this->session->userdata(SESSION_DATA)->window_id);
			$query = $this->db->get();
			return $query->num_rows();
		}
		public function get_lastclient(){  
			$this->db->select('qclientid'); 
			$this->db->from('queues');   
			$this->db->order_by('queueid', 'DESC'); 
			$this->db->LIMIT(1); 
			$query= $this->db->get();
			$result = $query->result();   
			return $result[0]->qclientid; 
		}

		public function get_lastnumber($today,$serviceid){  
			$this->db->select('last_queue'); 
			$this->db->from('last_queue');
			$this->db->where('service_id',$serviceid);
			$this->db->where('date',$today);   
			$query= $this->db->get();
			$result = $query->result(); 
			if($result){
				return $result[0]->last_queue; 
			}else{
				return false;
			}
		}

		public function get_counterid($serviceid){  
			$this->db->select('counterid'); 
			$this->db->from('counters');
			$this->db->where('counters.assignedservice',$serviceid);   
			$query= $this->db->get();
			$result = $query->result();   
			return $result[0]->counterid; 
		}

		public function get_countername($serviceid){  
			$this->db->select('countername'); 
			$this->db->from('counters');
			$this->db->where('counters.assignedservice',$serviceid);   
			return $this->db->get()->result_object();    
		}

		public function get_clients_today(){
			$this->db->select('a.id, a.priority, a.status, a.called');
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$i = 0;
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			return $this->db->get()->result_object();    
		}

		public function count_clients_today(){
			$this->db->select('a.id, a.priority, a.status, a.called');
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$i = 0;
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			$this->db->where('a.status',0);
			return $this->db->get()->result_object();    
		}

		public function get_other_clients_today(){
			$this->db->select('a.id, a.priority, a.status, a.called');
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->join('(select * from log_details WHERE date = "'.date('Y-m-d').'" AND is_logout="0") ld','ld.service_id = a.service_id','LEFT'); 
			$i = 0;
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where_in('a.status',[0,1]);
			$this->db->where('ld.id is null',"",false);
			$this->db->where('c.id !=',$this->session->userdata(SESSION_DATA)->window_id);
			$this->db->group_by("a.id");
			// $this->db->get();
			// echo $this->db->last_query();
			// exit();
			return $this->db->get()->result_object();    
		}

		public function get_queue($queue_id){
			$this->db->select('a.*,qd.*, c.description as window, a.window_id as window_owner, c.id as window_id, b.sub_services as service, a.id as id, CONCAT(ap.academic_program," (",ap.code,")") as academic_program, col.code as college_code, b.with_sub_selection, b.max_selection, IF(cl.classification is not null,cl.classification,"") as classification, qd.classification as classification_id, ap.id as ap_id, qd.id_type, qd.f5_quantity, b.is_api');
			$this->db->from('queues a');
			$this->db->join('queue_details qd','qd.queue_id = a.id'); 
			$this->db->join('sub_services b','b.id = a.sub_service_id','LEFT'); 
			$this->db->join('windows c','c.id = a.window_id','LEFT'); 
			$this->db->join('academic_program ap','ap.id = qd.ap_id','LEFT'); 
			$this->db->join('colleges col','col.id = ap.college_id','LEFT'); 
			$this->db->join('classification cl','cl.id = qd.classification','LEFT'); 
			$i = 0;
			$this->db->where('a.id',$queue_id);
			$query= $this->db->get();
			$result = $query->result();   
			return $result[0]; 
		}

		public function call_client($priority){
			$this->db->select('a.*, c.description as window, a.window_id as window_owner, c.id as window_id, b.description as service, ss.is_api, qd.trans_code');
			$this->db->from('queues a');
			$this->db->join('services b','b.id = a.service_id'); 
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->join('sub_services ss','ss.id = a.sub_service_id','LEFT'); 
			$this->db->join('queue_details qd','qd.queue_id = a.id'); 
			$i = 0;
			if($priority != 0){
				$this->db->where('a.priority',$priority);
			}
			$this->db->group_start();
			$this->db->where('a.called','0');
			//if client is in await statetirich star gravel
				$this->db->or_group_start();
					$this->db->where('a.called','1');//if already called
					$this->db->where('a.status','3');//and status is 3
				$this->db->group_end();
			$this->db->group_end();
			$this->db->where('a.date_created',date("Y-m-d"));
			$this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			//remove if statement after the admission season retain only the else query 
			// if($this->session->userdata(SESSION_DATA)->service_id== 2){
			// 	//order by ticket number ASC if the same then order by priority DESC
			// 	$this->db->order_by('a.ticket_number ASC, priority DESC','',false);
			// }else{
				//order by id ASC if the same then order by priority DESC
				$this->db->order_by('a.id ASC, priority DESC','',false);
			// }
			$this->db->limit(1);
			$query= $this->db->get();
			// echo $this->db->last_query();
			// exit();
			$result = $query->result();  
			if($result){
				return $result[0]; 
			}else{
				return false;
			}
		}

		public function update_time_finished(){
			$this->db->where('called', 1); 
			$this->db->where('status', 0); 
			$this->db->where('user_id', $this->session->userdata(SESSION_DATA)->uid); 
			$this->db->where('date_created', date("Y-m-d")); 
			$this->db->where('time_finished is null', '',false); 
			$this->db->order_by('id', 'DESC'); 
			$this->db->limit('1'); 
			$this->db->update('queues', ['time_finished'=>date("H:i:s"), "status"=>2]); 
			return ($this->db->affected_rows() > 0) ? TRUE : FALSE; 
		}

		public function update_missed_call(){
			$this->db->where('called', 1); 
			$this->db->where('status', 0); 
			$this->db->where('user_id', $this->session->userdata(SESSION_DATA)->uid); 
			$this->db->where('date_created', date("Y-m-d")); 
			$this->db->where('time_finished is null', '',false); 
			$this->db->order_by('id', 'DESC'); 
			$this->db->limit('1'); 
			$this->db->update('queues', ["status"=>1]); 
			return ($this->db->affected_rows() > 0) ? TRUE : FALSE; 
		}

		public function undo_call(){
			$this->db->where('called', 1); 
			$this->db->where('status', 0); 
			$this->db->where('user_id', $this->session->userdata(SESSION_DATA)->uid); 
			$this->db->where('date_created', date("Y-m-d")); 
			$this->db->where('time_finished is null', '',false); 
			$this->db->order_by('id', 'DESC'); 
			$this->db->limit('1'); 
			$this->db->update('queues', ["called"=>0,"priority"=>0]); 
			return ($this->db->affected_rows() > 0) ? TRUE : FALSE; 
		}

		public function get_last_call(){
			$this->db->select('IF(priority =1,CONCAT("P",ticket_number),ticket_number) as ticket_number');
			$this->db->from('queues');
			$this->db->where('called', 1); 
			$this->db->where('user_id', $this->session->userdata(SESSION_DATA)->uid); 
			$this->db->where('date_created', date("Y-m-d")); 
			$this->db->order_by('time_called', 'DESC'); 
			$this->db->limit('1'); 
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result[0]; 
			}else{
				return false;
			}
		}

		public function call_latest(){
			$this->db->select('IF(priority =1,CONCAT("P",ticket_number),ticket_number) as ticket_number, call_count, id');
			$this->db->from('queues');
			$this->db->where('called', 1); 
			$this->db->where('status', 0); 
			$this->db->where('user_id', $this->session->userdata(SESSION_DATA)->uid); 
			$this->db->where('date_created', date("Y-m-d")); 
			$this->db->where('time_finished is null', '',false); 
			$this->db->order_by('id', 'DESC'); 
			$this->db->limit('1'); 
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result[0]; 
			}else{
				return false;
			}
		}

		public function get_sub_services($id){
			$this->db->select('*');
			$this->db->from('sub_services');
			$this->db->WHERE("service_id",$id);
			$this->db->WHERE("status","0");
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result; 
			}else{
				return false;
			}
		}

		public function get_selections($queue_id,$ss_id){
			$this->db->select('a.*, b.queue_id, b.request_type, IF(b.quantity is NULL,0,b.quantity) as quantity, IF(b.id is null,0, b.id)as qdc_id');
			$this->db->from('certifications a');
			$this->db->JOIN('(select * from queue_details_cert WHERE queue_id = '.((int) $queue_id).') b','a.id = b.c_id','LEFT');
			$this->db->WHERE("a.ss_id", $ss_id);
			$this->db->order_by("b.id, a.order", "DESC");
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result; 
			}else{
				return false;
			}
		}

		public function get_dps_queue_services($queue_id){
			$this->db->select('a.*, b.service, b.service_type');
			$this->db->from('queue_details_dps a');
			$this->db->JOIN('dps_services b','a.ds_id = b.id','LEFT');
			$this->db->WHERE('a.queue_id',$queue_id);
			$this->db->order_by("a.id");
			$query= $this->db->get();
			$result = $query->result();  
			// echo $this->db->last_query();
			if($result){
				return $result; 
			}else{
				return false;
			}
		}

		public function get_notification_sound(){
			$this->db->select('concat("assets/media/services/",b.file_name) as sound_file');
			$this->db->from('services b');
			$this->db->join('windows c','c.service_id = b.id'); 
			$this->db->where('c.id',$this->session->userdata(SESSION_DATA)->window_id);
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result[0]; 
			}else{
				return false;
			}
		}

		public function get_uncalled_queue(){
			$this->db->select('*');
			$this->db->from('queues b');
			$this->db->where('status',0);
			$this->db->where('date_created',date("Y-m-d"));
			$this->db->ORDER_BY('id','DESC');
			$query= $this->db->get();
			$result = $query->result();  
			if($result){
				return $result; 
			}else{
				return false;
			}
		}

		public function transfer_client(){
			$sub_service_id = $this->input->post("sub_service_id");
			$this->db->where('id', (int) $this->input->post("queue_id")); 
			$this->db->update('queues', ['service_id'=>(int) ($this->input->post("service_id") ?? 0), 
										"sub_service_id"=>($sub_service_id === '' || $sub_service_id === null) ? null : (int) $sub_service_id,
										"window_id"=>0,"user_id"=>0,"called"=>0,"status"=>0
										]); 
			return ($this->db->affected_rows() > 0) ? TRUE : FALSE; 
		}
	
		public function get_lastnumber_for_update($today, $serviceid){
			$sql = "SELECT last_queue FROM last_queue WHERE service_id = ? AND date = ? FOR UPDATE";
			$query = $this->db->query($sql, array((int) $serviceid, (string) $today));
			$result = $query->result();
			if ($result) {
				return $result[0]->last_queue;
			}
			// Lock service row even if date has not rolled over yet
			$this->db->query("SELECT id FROM last_queue WHERE service_id = ? FOR UPDATE", array((int) $serviceid));
			return false;
		}

		public function claim_next_client($priority, $window_id, $user_id){
			$today = date("Y-m-d");
			$time_called = date("H:i:s");
			$this->db->trans_begin();

			$params = array();
			$priority_sql = "";
			if ($priority != 0) {
				$priority_sql = " AND a.priority = ? ";
				$params[] = (int) $priority;
			}
			$params[] = $today;
			$params[] = (int) $window_id;

			$sql = "SELECT a.*, c.description AS `window`, a.window_id AS window_owner, c.id AS window_id,
			               b.description AS service, ss.is_api, qd.trans_code
			        FROM queues a
			        INNER JOIN services b ON b.id = a.service_id
			        INNER JOIN windows c ON c.service_id = b.id
			        LEFT JOIN sub_services ss ON ss.id = a.sub_service_id
			        INNER JOIN queue_details qd ON qd.queue_id = a.id
			        WHERE (a.called = 0 OR (a.called = 1 AND a.status = 3))
			          {$priority_sql}
			          AND a.date_created = ?
			          AND c.id = ?
			        ORDER BY a.id ASC, a.priority DESC
			        LIMIT 1
			        FOR UPDATE";

			$query = $this->db->query($sql, $params);
			$row = $query->row();

			if (!$row) {
				$this->db->trans_commit();
				return false;
			}

			$update_data = array(
				'called'           => 1,
				'user_id'          => (int) $user_id,
				'window_id'        => (int) $window_id,
				'time_called'      => $time_called,
				'time_last_called' => $time_called,
				'call_count'       => 1
			);
			$this->db->where('id', $row->id);
			$this->db->update('queues', $update_data);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return false;
			}

			$this->db->trans_commit();
			return $row;
		}
	}
