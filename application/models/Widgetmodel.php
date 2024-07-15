<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Widgetmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
    $this->load->library('whatsapp');
	}

	public function get_balance($value='')
	{
    $wa = $this->whatsapp->info();
    if ($wa->result != 'false'){
    	return uang($wa->balance);
    }else{
    	return 'InActive';
    }
	}

	public function get_date($value='')
	{
		$wa = $this->whatsapp->info();
		if ($wa->result != 'false'){
    	return date('d F Y', strtotime($wa->devices[0]->expired));
    }else{
    	return '-';
    }
		
	}

	public function wa($by='')
	{
		if($by != ''){
			if ($by == 'terkirim'){
				$this->db->where('wa_status', 'sent - Kirim pesan sukses!');
			}else{
				$this->db->where('wa_status !=', 'sent - Kirim pesan sukses!');
			}
		}
		$this->db->select('count(wa_id) as jml, wa_status');
		return $this->db->get('master_wa')->row()->jml;
	}

	public function getROPoint($secure_id='', $mode = '')
	{
		$this->db->where('ropoint_userid', $secure_id);
		$a = $this->db->get('master_ropoint');
		$amount = 0;
		if ($a->num_rows() > 0){
			$amount = $a->row()->ropoint_amount;
		}

		if ($mode == 'point'){
			return $amount;
		}else{
			return $amount * 5000;
		}
	}

	public function getExpRO($secure_id='')
	{
		$this->db->where('ropoint_userid', $secure_id);
		$a = $this->db->get('master_ropoint')->row();
		return date('d F Y', strtotime($a->ropoint_expired));
	}

	public function getActiveRO($secure_id='')
	{
		$this->db->where('ropoint_userid', $secure_id);
		$a = $this->db->get('master_ropoint');
		$status = false;
		if ($a->num_rows() > 0){
			$now = date('Y-m-d');
			if ($now > date('d F Y', strtotime($a->row()->ropoint_expired))){
				$status = 'Expired';
			}else{
				$status = 'Aktif';
			}
		}
		return $status;
	}

}

/* End of file  */
/* Location: ./application/models/ */