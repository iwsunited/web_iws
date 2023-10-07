<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Notifmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function count($is_admin = 'F', $secureid='')
	{
		$is_admin = ($this->session->userdata('type') != 'admin')? 'F' : 'T';
		$secureid = ($secureid == '')? secureid() : $secureid;
		if ($is_admin == 'T'){
			$this->db->where('notif_adminid', $secureid);
			$this->db->where('notif_statusadmin', 'unread');
		}else{
			$this->db->where('notif_secureid', $secureid);
			$this->db->where('notif_statusmember', 'unread');
		}
		$get = $this->db->get('master_notif');
		return $get->num_rows();
	}

	public function contents($secureid='')
	{
		$secureid = ($secureid == '')? secureid() : $secureid;
		$this->db->where('notif_secureid', $secureid);
		$this->db->where('notif_statusmember', 'unread');
		$this->db->limit(5);
		$this->db->order_by('notif_id', 'desc');
		$this->db->order_by('notif_statusmember', 'asc');
		$get = $this->db->get('master_notif');
		if ($get->num_rows != 0){
			return $get->result();
		}else{
			return 'false';
		}
	}

	public function send($token='', $nomer_wa='')
	{
		if ($token != ''){
			$this->androidmodel->sendPushWeb($token, 'Nomer Rekening Anda Salah, silahkan lakukan perubahan data Rekening');
		}
		if ($nomer_wa != ''){
			$this->smsmodel->send_wa($nomer_wa, "Nomer Rekening Anda Salah, silahkan lakukan perubahan data Rekening");
			$this->whatsapp->send($nomer_wa, "Nomer Rekening Anda Salah, silahkan lakukan perubahan data Rekening");
		}
	}

}

/* End of file  */
/* Location: ./application/models/ */