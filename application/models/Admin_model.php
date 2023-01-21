<?php
	class Admin_model extends CI_Model
	{
		public function __construct()
		{
			parent::__construct();
		}

		public function list($table){
			$this->db->select('*');
			$this->db->from($table);
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function division(){
			$this->db->select('*');
			$this->db->from(ERDBDTRS.'.divunit');
			$this->db->where('unit_parent','0');
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function unit_list(){
			$this->db->select('*');
			$this->db->from(ERDBDTRS.'.divunit');
			$this->db->where('unit_parent !=','0');
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function at_list($table){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where('status',0);
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function search_list($table,$where,$where_clause){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where($where_clause,$where);
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function category_list(){
			$this->db->select('*');
			$this->db->from('category');
			return $this->db->get()->result_object(); 
		}

		public function add($data,$table){
			$this->db->insert($table, $data);
			$insert_id = $this->db->insert_id();
   			return  $insert_id;
		}

		public function edit($data,$id,$table,$id_name){
			$this->db->where($id_name, $id); 
			$this->db->update($table, $data); 
			//echo $this->db->last_query();
		}

		public function delete($id,$table_id,$table){
			$this->db->where($table_id,$id);
			$this->db->delete($table); 
		}

		public function access_list($at_id){
			$this->db->select('a.*, b.link ');
			$this->db->from('access a');
			$this->db->join('link b','b.link_id = a.link_id');
			$this->db->where('a.at_id',$at_id);
			$this->db->order_by('a.a_id','DESC');
			$query = $this->db->get('');
			$result = $query->result();
			//echo $this->db->last_query();

			return $result; 
		}

		public function required_ad_to_list($ad_id){
			$this->db->select('a.*, b.id as doc_type_id, b.doc_t ');
			$this->db->from('required_ad_to a');
			$this->db->join('doc_type b','b.id = a.doc_type_id');
			$this->db->where('a.ad_id',$ad_id);
			$this->db->order_by('a.id','DESC');
			$query = $this->db->get('');
			$result = $query->result();
			//echo $this->db->last_query();

			return $result; 
		}

		public function links_list($search,$at_id){
			$this->db->select('a.*');
			$this->db->from('link a');
			if($at_id!=''){
			$this->db->join('(select at_id, link_id from access where at_id = '.$at_id.') b','b.link_id = a.link_id', 'left');
			$this->db->where('b.at_id IS NULL');
			}
			if($search!=''){
				$this->db->like('link',$search);
			}
			$this->db->limit('20');
			$query = $this->db->get('');
			$result = $query->result();
			//echo $this->db->last_query();

			return $result; 
		}

		public function get_required_doc_type($search,$ad_id){
			$this->db->select('a.*');
			$this->db->from('doc_type a');
			if($ad_id!=''){
			$this->db->join('(select * from required_ad_to where ad_id = '.$ad_id.') b','b.doc_type_id = a.id', 'left');
			$this->db->where('b.ad_id IS NULL');
			}
			if($search!=''){
				$this->db->like('a.doc_t',$search);
			}
			$this->db->limit('20');
			$query = $this->db->get('');
			$result = $query->result();
			//echo $this->db->last_query();

			return $result; 
		}

	    public function check($data,$table){
	        $this->db->select("count(*) as num");
	        $this->db->from($table);  
			foreach($data as $key=>$val){
	        	$this->db->where($key,$val);  
			}
			$query = $this->db->get();
			//echo $this->db->last_query();

			return $query->row()->num;
		}

		public function checker($where,$table){
			$this->db->select('*');
			$this->db->from($table);
			$this->db->where($table,$where);
			$query = $this->db->get('');
			//echo $this->db->last_query();
			$num = $query->num_rows();
			return $num;
		}

		public function checker_dtrs($where,$table){
			$this->db->select('*');
			$this->db->from(ERDBDTRS.".".$table);
			$this->db->where($table,$where);
			$query = $this->db->get('');
			//echo $this->db->last_query();
			$num = $query->num_rows();
			return $num;
		}

		public function check_alerts($userid){
			$this->db->select('a.id, a.status, a.date, a.remarks, read_status');
			$this->db->from('supplier_approval_history a');
			$this->db->where('a.userid',$userid);
			$this->db->where('a.read_status','0');
			$this->db->order_by('a.id','DESC');
			//$query = $this->db->get('');
			//echo $this->db->last_query();
			return $this->db->get()->result_object(); 
		}

		public function view_alert($id){
			$this->db->select('a.id, a.status, a.date, a.remarks, read_status');
			$this->db->from('supplier_approval_history a');
			$this->db->where('a.id',$id);
			//$query = $this->db->get('');
			//echo $this->db->last_query();
			return $this->db->get()->result_object(); 
		}

		public function view_opp($o_id){
			$this->db->select('a.o_id, a.ref_num, a.notice_title, a.details');
			$this->db->from('opportunities a');
			$this->db->where('a.o_id',$o_id);
			//$query = $this->db->get('');
			//echo $this->db->last_query();
			return $this->db->get()->result_object(); 
		}

		public function check_proposal_alert($id){
			$this->db->select('a.id, a.supplier_id, a.o_id, a.status, a.read_status, a.date');
			$this->db->from('proposals a');
			$this->db->where('a.read_status','0');
			$this->db->where('a.supplier_id',$id);
			$this->db->where('a.status !=','0');
			//$query = $this->db->get('');
			//echo $this->db->last_query();
			return $this->db->get()->result_object(); 
		}

		public function edit_opp($data,$id,$table,$id_name,$supplier_id){
			$this->db->where($id_name, $id); 
			$this->db->where('supplier_id', $supplier_id); 
			$this->db->update($table, $data); 
			//echo $this->db->last_query();
		}

		public function count_bids($status, $supplier_id){
			$this->db->select('count(*) as num');
			$this->db->from('proposals');
			$this->db->where('status', $status); 
			$this->db->where('supplier_id', $supplier_id); 
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get();
			//echo $this->db->last_query();

			return $query->row()->num;

		}

		public function signatories(){
			$this->db->select('a.*,b.divunit_name as div_name, b.divunit_abv as div_abv,bb.divunit_name as unit_name, bb.divunit_abv as unit_abv, u.fname, u.lname, u.mname, 
				UPPER(concat(u.fname," ",
				IF(u.middle_initial IS NULL OR u.middle_initial = "",IF(u.mname != "", CONCAT(LEFT(u.mname,1),"."),""), 
				 CONCAT(u.middle_initial,".")), " ",u.lname,
				IF(u.suffix IS NULL OR u.suffix = "","",CONCAT(", ",u.suffix)),
				IF(a.highest_salutation IS NOT NULL, 
				CONCAT(", ",a.highest_salutation),""))) as fullname,
				d.designation as designation, d.id as designation_id ');
			$this->db->from("signatories a");
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id=a.division");
			$this->db->join(ERDBDTRS.".divunit bb","bb.divunit_id=a.unit");
			$this->db->join(ERDBDTRS.".users u","u.uid=a.uid");
			$this->db->join("designation d","d.id = a.designation");
			//$this->db->where("a.is_active",'1');
			// $this->db->group_by("a.uid");
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function divunit(){
			$this->db->select('a.*, b.divunit_name as parent_name');
			$this->db->from(ERDBDTRS.".divunit a");
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id=a.unit_parent",'LEFT');
			// $this->db->group_by("a.divunit_id");
			//$this->db->order_by($table,'ASC');
			return $this->db->get()->result_object(); 
		}

		public function get_signature($id,$dtsno){
			$this->db->select('cs.uid as sig_uid, cs.position, aa.*,u.sign_initial as initial, u.sign_initial_img_type as i_img_type, b.divunit_abv,  b.divunit_name as div_name, bb.divunit_abv as unit_abv, u.signature, u.img_type as img_type, cs.is_signed,
				UPPER(concat(u.fname," ",
				IF(u.middle_initial IS NULL OR u.middle_initial = "",IF(u.mname != "", CONCAT(LEFT(u.mname,1),"."),""), 
				 CONCAT(u.middle_initial,".")), " ",u.lname,
				IF(u.suffix IS NULL OR u.suffix = "","",CONCAT(", ",u.suffix)),
				IF(aa.highest_salutation IS NOT NULL, 
				CONCAT(", ",aa.highest_salutation),""))) as fullname,
				UPPER(concat(u.fname," ",LEFT(u.mname,1),". ",u.lname)) as fullname_f, d.designation as designation, aa.designation as designation_id, cs.date_signed, aa.signatory_status, cs.orig_uid, dd.designation as sig_designation, cs.unit_name, sig_unit.divunit_abv as sig_unit,sig_div.divunit_abv as sig_div, b.divunit_abv as orig_divabv, bb.divunit_abv as orig_unitabv, bb.divunit_name as orig_unitname');
			$this->db->from("concerned_signatories cs");
			$this->db->join("signatories a","a.id = cs.sid");
			$this->db->join("signatories aa","aa.uid = cs.uid",'LEFT');
			//cs for original signatory
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id = cs.div_id");
			$this->db->join(ERDBDTRS.".divunit bb","bb.divunit_id = cs.unit_id");
			$this->db->join("designation d","d.id = a.designation");
			$this->db->join("designation dd","dd.id = aa.designation",'LEFT');
			//for the one who signed
			$this->db->join(ERDBDTRS.".users u","u.uid = cs.uid");
			$this->db->join(ERDBDTRS.".divunit sig_div","sig_div.divunit_id = u.division",'LEFT');
			$this->db->join(ERDBDTRS.".divunit sig_unit","sig_unit.divunit_id = u.unit",'LEFT');
			$this->db->where("cs.id",$id);
			$this->db->where("cs.dtsno",$dtsno);
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get(); 
			// echo $this->db->last_query();
			// exit();
			$result = $query->result();
			if(count($result)!=0){
				return $result[0]; 
			}
			else{
				return false;
			}		
		}

		public function get_signatory($id){
			$this->db->select('a.*, a.img_type as i_img_type, b.divunit_abv, b.is_region, u.unit as unit_id, u.division as div_id, u.signature, u.img_type as img_type, 
				UPPER(concat(u.fname," ",
				IF(u.middle_initial IS NULL OR u.middle_initial = "",IF(u.mname != "", CONCAT(LEFT(u.mname,1),"."),""), 
				 CONCAT(u.middle_initial,".")), " ",u.lname,
				IF(u.suffix IS NULL OR u.suffix = "","",CONCAT(", ",u.suffix)),
				IF(a.highest_salutation IS NOT NULL, 
				CONCAT(", ",a.highest_salutation),""))) as fullname,				d.designation as designation, d.id as designation_id, b.divunit_name as div_name, b.divunit_abv as div_abv, c.divunit_name as unit_name,  c.divunit_abv as unit_abv, UPPER(concat(u.fname," ",LEFT(u.mname,1),". ",u.lname)) as fullname_f ');
			$this->db->from("signatories a");
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id = a.division");
			$this->db->join(ERDBDTRS.".divunit c","c.divunit_id = a.unit");
			$this->db->join(ERDBDTRS.".users u","u.uid = a.uid");
			$this->db->join("designation d","d.id = a.designation");
			$this->db->where("a.id",$id);
			$this->db->where("a.is_active","1");
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get(); 
			$result = $query->result();
			if($result){
				return $result[0]; 
			}
			else{
				return false;
			}		
		}

		public function get_signatory_divunit($designation){
			$this->db->select('a.*, a.img_type as i_img_type, b.divunit_abv, u.unit as unit_id, u.division as div_id, u.signature, u.img_type as img_type, 
				UPPER(concat(u.fname," ",
				IF(u.middle_initial IS NULL OR u.middle_initial = "",IF(u.mname != "", CONCAT(LEFT(u.mname,1),"."),""), 
				 CONCAT(u.middle_initial,".")), " ",u.lname,
				IF(u.suffix IS NULL OR u.suffix = "","",CONCAT(", ",u.suffix)),
				IF(a.highest_salutation IS NOT NULL, 
				CONCAT(", ",a.highest_salutation),""))) as fullname,				d.designation as designation, d.id as designation_id');
			$this->db->from("signatories a");
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id = a.division");
			$this->db->join(ERDBDTRS.".users u","u.uid = a.uid");
			$this->db->join("designation d","d.id = a.designation");
			$this->db->where("a.designation",$designation);
			$this->db->where("a.is_active","1");
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get(); 
			$result = $query->result();
			if(count($result)!=0){
				return $result[0]; 
			}
			else{
				return false;
			}		
		}

		public function get_div_signatory($div_id){
			$this->db->select('a.*, a.img_type as i_img_type, b.divunit_abv, u.unit as unit_id, u.division as div_id, u.signature, u.img_type as img_type, 
				UPPER(concat(u.fname," ",
				IF(u.middle_initial IS NULL OR u.middle_initial = "",IF(u.mname != "", CONCAT(LEFT(u.mname,1),"."),""), 
				 CONCAT(u.middle_initial,".")), " ",u.lname,
				IF(u.suffix IS NULL OR u.suffix = "","",CONCAT(", ",u.suffix)),
				IF(a.highest_salutation IS NOT NULL, 
				CONCAT(", ",a.highest_salutation),""))) as fullname,				d.designation as designation, d.id as designation_id');
			$this->db->from("signatories a");
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id = a.division");
			$this->db->join(ERDBDTRS.".users u","u.uid = a.uid");
			$this->db->join("designation d","d.id = a.designation");
			$this->db->where("a.division",$div_id);
			$this->db->where("a.designation","3");
			$this->db->where("a.is_active","1");
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get(); 
			$result = $query->result();
			if(count($result)!=0){
				return $result[0]; 
			}
			else{
				return false;
			}		
		}

		public function get_sig_base_on_designation($designation){
			$this->db->select('a.*, a.img_type as i_img_type, b.divunit_abv, b.divunit_name,u.uid as uid, u.unit as unit_id, u.division as div_id, u.signature, u.img_type as img_type,
				UPPER(concat(u.fname," ",
				IF(u.middle_initial IS NULL OR u.middle_initial = "",IF(u.mname != "", CONCAT(LEFT(u.mname,1),"."),""), 
				 CONCAT(u.middle_initial,".")), " ",u.lname,
				IF(u.suffix IS NULL OR u.suffix = "","",CONCAT(", ",u.suffix)),
				IF(a.highest_salutation IS NOT NULL, 
				CONCAT(", ",a.highest_salutation),""))) as fullname,
				, d.designation as designation, d.id as designation_id');
			$this->db->from("signatories a");
			$this->db->join(ERDBDTRS.".divunit b","b.divunit_id = a.division");
			$this->db->join(ERDBDTRS.".users u","u.uid = a.uid");
			$this->db->join("designation d","d.id = a.designation");
			$this->db->where("a.designation",$designation);
			$this->db->where("a.is_active","1");
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get(); 
			$result = $query->result();
			if(count($result)!=0){
				return $result[0]; 
			}
			else{
				return false;
			}		
		}

		public function get_oc($divunit_id){
			$this->db->select('divunit_id');
			$this->db->from(ERDBDTRS.".divunit");
			$this->db->where("unit_parent",$divunit_id);
			$this->db->where("is_oc","1");
			//$this->db->order_by($table,'ASC');
			$query = $this->db->get(); 
			$result = $query->result();
			// echo $this->db->last_query();
			if(count($result)!=0){
				return $result[0]->divunit_id; 
			}
			else{
				return false;
			}		
		}
	}
?>

