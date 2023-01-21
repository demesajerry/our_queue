<?php
	class Dashboard_model extends CI_Model
	{
		public function __construct()
		{
			parent::__construct();
		}

		public function count_incoming(){
			$this->db->select('tracker_id');
			$this->db->from('tracker');
			$this->db->join('first_track', "first_track.dtsno = tracker.dtsno");
			$this->db->where('to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('received_time',null);
			$this->db->where('receiver',"");
			$this->db->where('status',"0");
			$this->db->group_by('tracker.dtsno');
			$result = $this->db->get();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}

		public function count_received(){
			$this->db->select('tracker_id');
			$this->db->from('tracker');
			$this->db->join('first_track', "first_track.dtsno = tracker.dtsno");
			$this->db->where('to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('received_time is NOT NULL', NULL, FALSE);
			$this->db->where('receiver !=',"");
			$this->db->group_start();
				$this->db->where('action_done',"");
				$this->db->or_where('action_done',null);
			$this->db->group_end();
			$this->db->where('actioner',"");
			$this->db->where('status',"0");
			$this->db->where('tracker.archive',"0");
			$this->db->group_by('tracker.dtsno,tracker.copy_no');
			$result = $this->db->get();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}

		public function count_forwarded(){
			$this->db->select('tracker_id');
			$this->db->from('tracker');
			$this->db->join('first_track', "first_track.dtsno = tracker.dtsno");
			$this->db->where('from_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('receiver',"");
			$this->db->where('status',"0");
			$this->db->group_by('tracker.dtsno,tracker.copy_no');
			$result = $this->db->get();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}

		public function count_for_archived(){
			$this->db->select('first_track.dtsno');
			$this->db->from('first_track');
			$this->db->join('(select MAX(tracker_id) tracker_id, dtsno from tracker group by dtsno, copy_no) as max_tracker','max_tracker.dtsno = first_track.dtsno');
			$this->db->join('(select tracker_id, dtsno,receiver,received_time, date_forwarded, to_unit, archive,action_done,action_time,copy_no, from_unit from tracker) as tracker','tracker.tracker_id = max_tracker.tracker_id');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('first_track.archive',"0");
			$this->db->where('tracker.archive',"1");
			$this->db->group_start();
				$this->db->where('action_done !=',"");
				$this->db->or_where('action_done is NOT NULL',NULL,FALSE);
			$this->db->group_end();
			$this->db->where('first_track.status',"0");
			$this->db->group_by('first_track.dtsno,tracker.copy_no');
			$this->db->order_by('tracker.action_time','ASC');			
			$result = $this->db->get();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}

		public function count_exigent(){
			$this->db->select('tracker_id');
			$this->db->from('tracker');
			$this->db->join('first_track', "first_track.dtsno = tracker.dtsno");
			$this->db->where('to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('receiver !=',"");
			$this->db->group_start();
				$this->db->where('action_done',"");
				$this->db->or_where('action_done',null);
			$this->db->group_end();
			$this->db->where('DATEDIFF(received_time, date_forwarded) >',"7");
			$this->db->where('status',"0");
			$this->db->where('tracker.archive',"0");
			$this->db->group_by('tracker.dtsno,tracker.copy_no');
			$result = $this->db->get();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}

		public function count_ada(){
			$this->db->select('a.first_trackid');
			$this->db->from('first_track a');
			$this->db->join('linked_documents b','b.linked_to = a.dtsno');
			$this->db->join('(select * from doc_detail where fieldname_id = 9) c','c.dtsno = b.linked_dtsno');
			$this->db->where('c.value',$this->session->userdata('logged_in')->userid);
			$this->db->where('a.type',"117");
			$result = $this->db->get();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}

		public function exigent_list(){
			$this->db->select('first_track.doc_details, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type');
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.receiver !=',"");
			$this->db->group_start();
				$this->db->where('tracker.action_done',"");
				$this->db->or_where('tracker.action_done',null);
			$this->db->group_end();
			$this->db->where('tracker.archive',"0");
			$this->db->where('DATEDIFF(tracker.received_time, tracker.date_forwarded) >',"7");
			$this->db->group_by('first_track.dtsno');
			return $this->db->get()->result_object(); 
		}

		public function received_list(){
			$this->db->select('first_track.doc_details, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type');
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.receiver !=',"");
			$this->db->group_start();
				$this->db->where('tracker.action_done',"");
				$this->db->or_where('tracker.action_done',null);
			$this->db->group_end();
			$this->db->where('tracker.actioner',"");
			$this->db->where('first_track.status',"0");
			$this->db->where('tracker.archive',"0");
			$this->db->group_by('first_track.dtsno');
			$this->db->order_by('tracker.received_time','ASC');
			return $this->db->get()->result_object(); 
		}

		public function incoming_list(){
			$this->db->select('first_track.doc_details,first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno',"LEFT");
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit',"LEFT");
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit',"LEFT");
			$this->db->join('doc_type','doc_type.id = first_track.type',"LEFT");
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.received_time',null);
			$this->db->where('tracker.receiver',"");
			$this->db->where('first_track.status',"0");
			$this->db->group_by('first_track.dtsno');
			$this->db->order_by('tracker.date_forwarded','ASC');
			return $this->db->get()->result_object(); 
		}

		public function forwarded_list(){
			$this->db->select('first_track.doc_details, first_track.dtsno, first_track.doc_details, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type');
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->where('tracker.from_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.receiver',"");
			$this->db->where('first_track.status',"0");
			$this->db->group_by('first_track.dtsno,tracker.copy_no');
			$this->db->order_by('tracker.date_forwarded','ASC');
			return $this->db->get()->result_object(); 
		}

		public function for_archive_list(){
			$this->db->select('first_track.doc_details, first_track.doc_details, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select MAX(tracker_id) tracker_id, dtsno from tracker group by dtsno, copy_no) as max_tracker','max_tracker.dtsno = first_track.dtsno');
			$this->db->join('(select tracker_id, dtsno,receiver,received_time, date_forwarded, to_unit, archive,action_done,action_time,copy_no, from_unit from tracker) as tracker','tracker.tracker_id = max_tracker.tracker_id');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type');
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.archive',"1");
			$this->db->where('first_track.archive',"0");
			$this->db->group_start();
				$this->db->where('action_done !=',"");
				$this->db->or_where('action_done is NOT NULL',NULL,FALSE);
			$this->db->group_end();
			$this->db->where('first_track.status',"0");
			$this->db->group_by('first_track.dtsno,tracker.copy_no');
			$this->db->order_by('tracker.action_time','ASC');
			// $result = $this->db->get();
			// echo $this->db->last_query();
			// exit();
			return $this->db->get()->result_object(); 
		}

		public function ada_list(){
			$this->db->select('first_track.doc_details, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');


			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type');
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->join('linked_documents b','b.linked_to = first_track.dtsno');
			$this->db->join('(select * from doc_detail where fieldname_id = 9) c','c.dtsno = b.linked_dtsno');

			$this->db->where('c.value',$this->session->userdata('logged_in')->userid);
			$this->db->where('first_track.type',"117");
			$this->db->group_by('first_track.dtsno,tracker.copy_no');			
			return $this->db->get()->result_object(); 
		}

		public function my_recent_docs(){
			$this->db->select('first_track.doc_details, first_track.date_created, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type');
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->where('first_track.dts_creatorid',$this->session->userdata('logged_in')->userid);
			$this->db->order_by('first_track.first_trackid','DESC');			
			$this->db->group_by('first_track.dtsno,tracker.copy_no');			
			$this->db->LIMIT('100');			
			return $this->db->get()->result_object(); 
		}

		public function count_uvoucher(){
			$this->db->select('first_track.dtsno');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join('doc_type','doc_type.id = first_track.type',"LEFT");
			// $this->db->join('cotc','cotc.dtsno = first_track.dtsno',"LEFT");
			// $this->db->join('travel_report','travel_report.dtsno = first_track.dtsno',"LEFT");
			// $this->db->join('iot_main','iot_main.dtsno = first_track.dtsno',"LEFT");
			// $this->db->join('obr_main','obr_main.dtsno = first_track.dtsno',"LEFT");
			$this->db->where('first_track.status',"2");
			// $this->db->where('first_track.sub_type',"77");
			$this->db->where('first_track.unit',$this->session->userdata('logged_in')->unit_id);
			// $this->db->group_start();
			// $this->db->where('travel_report.dtsno',NULL);
			// $this->db->or_where('cotc.dtsno',NULL);
			// $this->db->or_where('iot_main.dtsno',NULL);
			// $this->db->or_where('obr_main.dtsno',NULL);
			// $this->db->group_end();
			$this->db->order_by('first_track.first_trackid','DESC');			
			$this->db->group_by('first_track.dtsno,tracker.copy_no');	
			$result = $this->db->get();
			// echo $this->db->last_query();
			// exit();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}	

		public function uvoucher_list(){
			$this->db->select('first_track.doc_details, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			// $this->db->join('doc_detail','doc_detail.dtsno = first_track.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type',"LEFT");
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			// $this->db->join('cotc','cotc.dtsno = first_track.dtsno',"LEFT");
			// $this->db->join('travel_report','travel_report.dtsno = first_track.dtsno',"LEFT");
			// $this->db->join('iot_main','iot_main.dtsno = first_track.dtsno',"LEFT");
			// $this->db->join('obr_main','obr_main.dtsno = first_track.dtsno',"LEFT");
			$this->db->where('first_track.status',"2");
			// $this->db->where('first_track.sub_type',"77");
			$this->db->where('first_track.unit',$this->session->userdata('logged_in')->unit_id);
			// $this->db->group_start();
			// $this->db->where('travel_report.dtsno',NULL);
			// $this->db->or_where('cotc.dtsno',NULL);
			// $this->db->or_where('iot_main.dtsno',NULL);
			// $this->db->or_where('obr_main.dtsno',NULL);
			// $this->db->group_end();
			$this->db->order_by('first_track.first_trackid','DESC');			
			$this->db->group_by('first_track.dtsno,tracker.copy_no');	
			$this->db->order_by('tracker.date_forwarded','ASC');
			return $this->db->get()->result_object(); 
		}

		public function count_incoming_tev(){
			$this->db->select('first_track.dtsno');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			$this->db->where_in('first_track.type',[2,107]);
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.received_time',null);
			$this->db->where('tracker.receiver',"");
			$this->db->where('first_track.status',0);
			$this->db->group_by('first_track.dtsno,tracker.copy_no');	
			$this->db->order_by('tracker.date_forwarded','ASC');
			$result = $this->db->get();
			// echo $this->db->last_query();
			// exit();
			return ($result->num_rows())?$result = $result->num_rows():0;
		}	

		public function incoming_tev_list(){
			$this->db->select('first_track.doc_details, first_track.dtsno, tracker.receiver, tracker.received_time, tracker.date_forwarded, to_unit.divunit_abv as to_unit, from_unit.divunit_abv as from_unit, doc_type.doc_t, st.doc_t as sub_type');
			$this->db->from('first_track');
			$this->db->join('(select * from tracker order by tracker_id DESC) as tracker','first_track.dtsno = tracker.dtsno');
			$this->db->join(ERDBDTRS.'.divunit to_unit','to_unit.divunit_id = tracker.to_unit');
			$this->db->join(ERDBDTRS.'.divunit from_unit','from_unit.divunit_id = tracker.from_unit');
			$this->db->join('doc_type','doc_type.id = first_track.type',"LEFT");
			$this->db->join('doc_type st','st.id = first_track.sub_type','LEFT');
			$this->db->where_in('first_track.type',[2,107]);
			$this->db->where('tracker.to_unit',$this->session->userdata('logged_in')->unit_id);
			$this->db->where('tracker.received_time',null);
			$this->db->where('tracker.receiver',"");
			$this->db->where('first_track.status',0);
			$this->db->order_by('first_track.first_trackid','DESC');			
			$this->db->group_by('first_track.dtsno,tracker.copy_no');

			return $this->db->get()->result_object(); 
		}
	}
?>

