<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Isaldomodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
	}

	public function getSaldo($user='1')
	{
		$this->db->where('isaldo_userid', $user);
		$get = $this->db->get('master_isaldo');
		$isaldo = 0;
		if ($get->num_rows() > 0){
			$dataISaldo = $get->row();
			$isaldo = $dataISaldo->isaldo_masuk - $dataISaldo->isaldo_keluar;
		}

		return $isaldo;
	}

	public function upgrade_saldo($userid='', $amount='',$operator='plus')
	{
		$this->db->where('isaldo_userid', $userid);
		$saldo = $this->db->get('master_isaldo');
		if ($saldo->num_rows() != 0){
			$data_saldo = $saldo->row();
			if ($operator == 'plus'){
				$update['isaldo_masuk'] = $amount + $data_saldo->isaldo_masuk;
			}else if ($operator == 'minus'){
				$update['isaldo_keluar'] = $data_saldo->isaldo_keluar + $amount;
			}
			$this->db->where('isaldo_userid', $userid);
			$this->db->update('master_isaldo', $update);
		}else{
			$insert['isaldo_userid'] = $userid;
			$insert['isaldo_masuk'] = $amount;
			$this->db->insert('master_isaldo', $insert);
		}
	}

	public function add_bonus($userid='', $amount='0', $title='GENERASI')
	{
		$bns['bonusgentit_secureid'] = $userid;
		$bns['bonusgentit_amount'] = $amount;
		$bns['bonusgentit_name'] = $title;
		$this->db->insert('master_bonusgentit', $bns);
		$this->upgrade_saldo($userid, $amount);
		
		$bonus_ro['username']	= userdata(['secure_id' => $userid])->secure_username;
		$bonus_ro['nominal'] = $amount;
		$this->officemodel->jurnalBKK('','',json_encode($bonus_ro));
	}

	public function withdrawl()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		$userid = post('userid');
		$amount = post('amount'); 
		
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', $userid);
		$secure = $this->db->get('master_secure')->row();
		if ($secure->member_bank == '0'){
			$return['message'] = 'Mohon Lengkapi Data Bank Anda Terlebih Dahulu';
			$return['status'] = false;
		}

		if ($amount < 200000 ){
			$return['message'] = 'Minimum withdrawl adalah Rp. 200.000';	
			$return['status'] = false;
		}else{
			if ($amount % 10000 != 0 ){
				$return['message'] = 'Hanya dapat mengambil dengan kelipatan Rp. 10.000';	
				$return['status'] = false;
			}
		}

		$saldo_member = $this->getSaldo($userid);
		if ($amount > $saldo_member){
			$return['message'] = 'Saldo tidak cukup!';	
			$return['status'] = false;
		}

		if (post('serial') != $secure->secure_serial){
			$return['message'] = 'Nomer Serial Tidak Sesuai!';	
			$return['status'] = false;
		}

		$this->db->where('withdrawl_secureid', $userid);
		$this->db->where('withdrawl_status', 'pending');
		if ($this->db->get('master_withdrawl')->num_rows() > 0){
			$return['message'] = 'Hanya dapat mengambil 1x dalam sekali waktu, mohon menunggu permintaan sebelumnya di respons oleh Admin Kami, Atau Anda dapat menghubungi kami melalui TIKET';	
			$return['status'] = false;
		}

		if ($return['status']){
			$return['type'] = 'success';
			$return['message'] = 'Mohon menunggu 1*24 Jam pada hari kerja untuk pencairan bonus';

			$wth['withdrawl_secureid'] = $userid;
			$wth['withdrawl_amount'] = $amount;
			$wth['withdrawl_for'] = strtoupper('WITHDRAWL');
			$this->db->insert('master_withdrawl', $wth);
			$this->upgrade_saldo($userid, $amount,'minus');

			$userdata = userdata(['secure_id' => $userid]);
			$text = 'User '.$userdata->member_nama.' melakukan penarikan uang';
			makeNotif($text,'1','2','adminpage/withdrawl');
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text,'admin');
			$this->androidmodel->sendPushAdmin('token_admin', $text, 'admin');
		}
	
		return $return;
	}

	public function kirim_withdrawl()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', post('userid'));
		$secure = $this->db->get('master_secure')->row();

		if ($secure->member_bank == '0'){
			$return['message'] = 'Tidak dapat diproses karena bank kosong';
			$return['status'] = false;
		}

		if ($return['status']){
			$this->db->where('withdrawl_id', post('id'));
			$wd = $this->db->get('master_withdrawl')->row();

			$upd['withdrawl_status'] = post('status');
			$upd['withdrawl_adminid'] = $this->session->userdata('member_id');
			if (post('status') == 'success'){
				$upd['withdrawl_successdate'] = date('Y-m-d H:i:s');
				$text = "Penarikan i-Saldo telah dikonfirmasi oleh Admin, Silahkan cek mutasi rekening Anda";
				$return['message'] = 'Sukses kirim withdrawl';
			}else{
				$this->db->where('isaldo_userid', post('userid'));
				$data_saldo = $this->db->get('master_isaldo')->row();
				$update['isaldo_keluar'] = $data_saldo->isaldo_keluar - $wd->withdrawl_amount;
				$this->db->where('isaldo_userid', post('userid'));
				$this->db->update('master_isaldo', $update);

				$upd['withdrawl_faileddate'] = date('Y-m-d H:i:s');
				$text = 'Penarikan i-Saldo GAGAL, mohon cek Virtual Office Anda';
				$return['message'] = 'Withdrawl dibatalkan';
			}
			$this->db->where('withdrawl_id', post('id'));
			$this->db->update('master_withdrawl', $upd);

			if ($secure->secure_tokenweb != ''){
				$this->androidmodel->sendPushWeb($secure->secure_tokenweb, $text);
			}
			if ($secure->member_wa != ''){
				$this->smsmodel->send_wa($secure->member_wa, $text);
			}
			makeNotif($text, $secure->secure_id);
			$return['type'] = 'success';
		}
		return $return;
	}

}

/* End of file  */
/* Location: ./application/models/ */