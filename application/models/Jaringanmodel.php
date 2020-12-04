<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Jaringanmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	function getJenisPacket($id = '1') {
		$get = $this->db->get_where('master_paket', array(
			'paket_id' => $id
		));
		if ($get->num_rows() == 1) {
			$data = $get->row();
			return $data;
		}
	}

	function userPosition($upline = 'null', $member_posisi = 'null') {
		$query = $this->db->get_where('master_member', array(
			'member_upline' => $upline,
			'member_posisi' => $member_posisi
		));
		if ($query->num_rows() > 0) {
			$userdata = $query->row();
			//cecking file user avatar
			if (file_exists('assets/uploads/user/' . $userdata->member_foto . '')) {
				$member_foto = $userdata->member_foto;
			} else {
				$member_foto = 'user_man.png';
			}
			$data['upline']       = $upline;
			$data['posisi']    		= $member_posisi;
			$data['userid']       = $userdata->member_id;
			$data['pin']       	  = $userdata->member_pin;
			$data['fullname']     = $userdata->member_nama;
			$data['leftoffset']   = $userdata->member_jmlkiri;
			$data['rightoffset']  = $userdata->member_jmlkanan;
			$data['packet']       = $this->getJenisPacket($userdata->member_paket . '')->paket_nama;
			$data['packet_color'] = $this->getJenisPacket($userdata->member_paket . '')->paket_warna;
			$data['jenis_paket']  = $userdata->member_paket;
			$data['avatar']		    = $member_foto;
			$data['result']       = '1';
		} else {
			$this->db->select('member_id, member_upline, member_token');
			$user_referensi_token = $this->db->get_where('master_member', array(
				'member_id' => $upline
			));
			if ($user_referensi_token->num_rows() == 1) {
				$result       = $user_referensi_token->row();
				$posisi     	= $member_posisi;
				$user_token   = $result->member_token;
				$referensi_id = $upline;
			} else {
				$posisi     = 'null';
				$user_token   = 'null';
				$referensi_id = 'null';
			}
			$data['upline']      = $upline;
			$data['token']       = $user_token;
			$data['posisi']    	 = $member_posisi;
			$data['userid']      = '';
			$data['username']    = '';
			$data['fullname']    = 'ADD NEW';
			$data['leftoffset']  = '';
			$data['rightoffset'] = '';
			$data['packet']      = 'NEW MEMBER';
			$data['packet']      = '#E55957';
			$data['result']      = '0';
			$data['jenis_paket'] = '0';
		}
		return $data;
	}

}

/* End of file  */
/* Location: ./application/models/ */