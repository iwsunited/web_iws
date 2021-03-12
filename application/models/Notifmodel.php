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

	public function send($member)
	{
		//$this->load->model('smsmodel');

		//$this->smsmodel->kirim($member->tlf, 'PEMBERITAHUAN! Segera lakukan perubahan data Bank Anda, karena kami tidak dapat melakukan proses Auto Transfer ke Rekening Anda. IWS UNITED');
		
		$message = 'PEMBERITAHUAN! <br>
		Dengan ini menerangkan bahwa nomor rekening sebagai berikut :
		<br>
		Nama Bank	: '.$member->bank_nama.'<br>

		Atas Nama : '.$member->member_nama_rekening.'<br>

		Nomor Rekening : '.$member->member_no_rekening.'<br><br>

		Merupakan rekening yang <b>TIDAK VALID</b>
		Segera lakukan perubahan data Bank Anda, karena kami tidak dapat melakukan proses Auto Transfer ke Rekening Anda.<br><br>

		Salam Hangat,<br>
		TIM IWS UNITED';
		$subject = 'Pemberitahuan Kesalahan Data Bank';
		$this->mainmodel->send_email($member->member_email, $message, $subject);

		$token = $member->secure_tokenweb;
		if ($token != ''){
			$this->androidmodel->sendPushWeb($token, 'Nomer Rekening Anda Salah, silahkan lakukan perubahan data Rekening');
		}
		if ($member->member_wa != ''){
			$this->smsmodel->send_wa($member->member_wa, "Nomer Rekening Anda Salah, silahkan lakukan perubahan data Rekening");
		}

		// $this->mainmodel->notifMessage($member->id,$subject, $message);
	}

}

/* End of file  */
/* Location: ./application/models/ */