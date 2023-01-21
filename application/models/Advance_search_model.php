<?php
	class Advance_search_model extends CI_Model
	{

		var $column_search = array('a.dtsno','a.doc_details', 'concat(u.fname," ",u.lname)', ' d.doc_t', ' dd.doc_t'); //set column field database for datatable searchable 

		public function __construct()
		{
			parent::__construct();
		}

		public function add_users($data,$table){		
			$this->db->insert($table, $data); 
			$insert_id = $this->db->insert_id();
		   return  $insert_id;		
		}

		public function _get_datatables_query(){
			$this->db->join('tracker tracker','a.dtsno = tracker.dtsno');
			$this->db->join(ERDBDTRS.'.users u','u.uid = a.dts_creatorid');
			$this->db->join(ERDBDTRS.'.divunit b','b.divunit_id = a.division');
			$this->db->join(ERDBDTRS.'.divunit bb','bb.divunit_id = a.unit');
			$this->db->join('doc_type d','d.id = a.type');
			$this->db->join('doc_type dd','dd.id = a.sub_type',"LEFT");
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = a.type',"LEFT");
	        if($_POST['uid']){
	        	if($_POST['doc_type_id'] == 5){
					$this->db->join('to_details','to_details.dtsno = tracker.dtsno',"INNER");
		        	$this->db->where("to_details.uid",$_POST['uid']);
	        	}
	        	if($_POST['doc_type_id'] == 2){
					$this->db->join('doc_detail','doc_detail.dtsno = tracker.dtsno',"INNER");
					$this->db->join('(select * from fieldname where unique_case_no = "14") fieldname','fieldname.id = doc_detail.fieldname_id',"INNER");
		        	$this->db->where("doc_detail.value",$_POST['uid']);
	        	}
			}

			$this->db->where('tracker.tracker_id = (select MAX(tracker_id) from tracker where dtsno = a.dtsno)',"",false);
	        $i=0;
	        if($_POST['div_id']){
	        	$this->db->where("a.division",$_POST['div_id']);
	        }

	        if($_POST['unit_id']){
	        	$this->db->where("a.unit",$_POST['unit_id']);
	        }

	        if($_POST['doc_type_id']){
	        	$this->db->where("a.type",$_POST['doc_type_id']);
	        }

	        if($_POST['sub_type']){
	        	$this->db->where("a.sub_type",$_POST['sub_type']);
	        }
	        if($_POST['status']!=""){
	        	if($_POST['status'] == 0){
	        		$this->db->where("a.status",0);
	        	}
	        	if($_POST['status'] == 1){
	        		$this->db->where("a.status",1);
	        	}
	        	if($_POST['status'] == 3){
	        		$this->db->where("a.status",0);
	        		$this->db->where("a.is_approved",1);
	        	}
		    }

	        if($_POST['doc_details']){
	        	$this->db->LIKE("a.doc_details",$_POST['doc_details']);
	        }
	        
	        foreach ($this->column_search as $item) // loop column 
	        {
	        	$search = explode(' ', $_POST['search']['value']);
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
		}

		public function get_list(){
			$this->db->select('a.doc_details, a.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, a.status, a.is_approved, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, concat(u.lname," ",u.fname) as creator, b.divunit_abv as division, bb.divunit_abv as unit, d.doc_t as type, dd.doc_t as subtype, a.date_created');
			$this->db->from('first_track a');
	        $this->_get_datatables_query();
	        $this->db->order_by("a.date_created, a.dtsno","DESC");
	        if($_POST['length'] != -1)
	        $this->db->limit($_POST['length'], $_POST['start']);
	    	// $this->db->get();
	    	// echo $this->db->last_query();
			return $this->db->get()->result_object(); 
		}

		public function count_filtered(){
			$this->db->select('a.* ');
			$this->db->from('first_track a');
	        $this->_get_datatables_query();
	        $query = $this->db->get();
			return $query->num_rows();
		}

		public function count_all(){
			$this->db->select('count(*)');
			$this->db->from('first_track a');
	        $this->_get_datatables_query();
			return $this->db->count_all_results();
		}

		public function edit_users($data,$uid){
			$this->db->where('uid', $uid); 
			$this->db->update(ERDBDTRS.'.users', $data); 
			//echo $this->db->last_query();exit();
		}

		public function get_details($id){
			$this->db->select('*');
			$this->db->from('signatory_matrix');
			$this->db->where('id',$id);
			$query =$this->db->get();
			return $query->row();
		}

		public function get_ad_signatory($ad_id, $is_region){
			$this->db->select('a.*');
			$this->db->from('ad_signatory a');
			// $this->db->join('(select * from signatory_matrix WHERE is_region = '.$is_region.') b','b.ads_id = a.id',"LEFT");
			$this->db->where('a.ad_id',$ad_id);
			// // $this->db->where('b.is_region',$is_region);
			// $this->db->where('b.ads_id',NULL);
			// $this->db->get();
			// echo $this->db->last_query();exit();

			return $this->db->get()->result_object(); 
		}
	}
?>

