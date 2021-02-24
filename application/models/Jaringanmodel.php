<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Jaringanmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function get_upline_keatas_mode_baru( $user_id = null, $where = '')
	{

		$userid = ( $user_id == null ) ? userid() : $user_id ;

		// $get = $this->db->query('
		// 	SELECT
		// 		`secure_id`,
		// 		`secure_username`,
		// 		`secure_upline`,
		// 		`secure_posisi`
		// 	FROM(SELECT	* FROM master_secure 
		// 	ORDER BY `secure_id`,`secure_upline`) tb_users_sorted, (SELECT @pv := '.$userid.') initialisation WHERE find_in_set(`secure_id`, @pv) > 0
		// 	AND @pv := concat(@pv, ",", `secure_upline`) ORDER BY secure_id DESC
		// ');
		// return $get->result();

		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->select('secure_id,secure_username,secure_upline,secure_posisi,member_nama');
		$this->db->where('secure_id', $userid);
		$get_member = $this->db->get('master_secure')->row();
		$data_jaringan[] = $get_member;
		$upline = $get_member->secure_upline;
		for ($i=$get_member->secure_id; $i > 0; $i--) { 
			if ($upline != 0){
				$this->db->join('master_member', 'member_id = secure_member_id', 'left');
				$this->db->select('secure_id,secure_username,secure_upline,secure_posisi,member_nama');
				$this->db->where('secure_id', $upline);
				$get_upline = $this->db->get('master_secure')->row();
				$data_jaringan[] = $get_upline;
				$upline = $get_upline->secure_upline;
			}
		}
		return $data_jaringan;

	}

	public function get_upline_keatas( $user_id = null, $where = '')
	{

		$userid = ( $user_id == null ) ? userid() : $user_id ;

		$get = $this->db->query('
			SELECT
				`secure_id`,
				`secure_username`,
				`secure_upline`,
				`secure_posisi`,
				`secure_jmlkiri`,
				`secure_jmlkanan`,
				`secure_paket`,
				`secure_status`,
				`secure_tokenweb`,
				`secure_token`
			FROM(SELECT	* FROM master_secure 
			ORDER BY `secure_id`,`secure_upline`) tb_users_sorted, (SELECT @pv := '.$userid.') initialisation WHERE find_in_set(`secure_id`, @pv) > 0
			AND @pv := concat(@pv, ",", `secure_upline`) ORDER BY secure_id DESC
		');
		return $get->result();
	}

	public function get_sponsor_keatas( $user_id = null)
	{

		$userid = ( $user_id == null ) ? userid() : $user_id ;

		$get = $this->db->query('
			SELECT
				`secure_id`,
				`secure_username`,
				`secure_sponsor`,
				`secure_posisi`
			FROM(SELECT	* FROM master_secure 
			ORDER BY `secure_id`,`secure_sponsor`) tb_users_sorted, (SELECT @pv := '.$userid.') initialisation WHERE find_in_set(`secure_id`, @pv) > 0
			AND @pv := concat(@pv, ",", `secure_sponsor`) ORDER BY secure_id DESC
		');

		return $get->result();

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
		$this->db->join('master_member', 'secure_member_id = member_id', 'left');
		$this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
		$this->db->join('master_bv', 'bv_userid = secure_id', 'left');

		$query = $this->db->get_where('master_secure', array(
			'secure_upline' => $upline,
			'secure_posisi' => $member_posisi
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
			$data['userid']       = $userdata->secure_id;
			$data['pin']       	  = $userdata->secure_username;
			$data['fullname']     = $userdata->member_nama;
			$data['mybv']   			= $userdata->bv_amount;
			$data['leftoffset']   = $userdata->bvjaringan_left;
			$data['rightoffset']  = $userdata->bvjaringan_right;
			$data['packet']       = $this->getJenisPacket($userdata->secure_paket . '')->paket_nama;
			$data['packet_color'] = $this->getJenisPacket($userdata->secure_paket . '')->paket_warna;
			$data['jenis_paket']  = $userdata->secure_paket;
			$data['avatar']		    = $member_foto;
			$data['result']       = '1';
		} else {
			$this->db->select('member_id, secure_upline');
			$this->db->join('master_secure', 'secure_member_id = member_id', 'left');
			$user_referensi_token = $this->db->get_where('master_member', array(
				'member_id' => $upline
			));
			if ($user_referensi_token->num_rows() == 1) {
				$result       = $user_referensi_token->row();
				$posisi     	= $member_posisi;
				$referensi_id = $upline;
			} else {
				$posisi     = 'null';
				$user_token   = 'null';
				$referensi_id = 'null';
			}
			$data['upline']      = $upline;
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