<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Evimodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('bonusmodel');
		
	}

	public function give_evi($userid='', $limit='5', $get_paket='')
	{
		$this->db->where('evitemp_userid', $userid);
		$ok = $this->db->get('master_evitemp');
		if ($ok->num_rows() <= $limit){
			$this->bonusmodel->insert_reward($userid,$get_paket);
		}
	}

	public function getSaldo($user='1')
	{
		$this->db->where('evi_userid', $user);
		$get = $this->db->get('master_evi');
		$evi = 0;
		if ($get->num_rows() > 0){
			$dataEvi = $get->row();
			$evi = $dataEvi->evi_amount;
		}

		return $evi;
	}

	public function upgrade_saldo($id='',$amount='',$operator='')
	{
		$saldo_now = $this->getSaldo($id);
		if ($operator == 'plus'){
			$saldo_now += $amount;
		}else{
			$saldo_now -= $amount;
		}

		$saldoUp['evi_amount'] = $saldo_now;
		$this->db->where('evi_userid', $id);
		$this->db->update('master_evi', $saldoUp);
	}

	public function redeem()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Redeem Gagal';
	
		$id = post('eviId');
		$this->db->where('produkevi_id', $id);
		$produkevi = $this->db->get('master_produkevi')->row();
		$saldo_evi = $this->getSaldo(userid());

		if ($saldo_evi < $produkevi->produkevi_price){
			$return['status'] = false;
			$return['message'] = 'Saldo Tidak Mencukupi';
		}

		if ($return['status']){
			$ins['redeem_userid'] = userid();
			$ins['redeem_produkid'] = $id;
			$ins['redeem_amount'] = $produkevi->produkevi_price;
			$this->db->insert('master_redeem', $ins);

			$this->upgrade_saldo(userid(),$produkevi->produkevi_price,'min');
			$return['type'] = 'success';
			$return['message'] = 'Mohon menunggu konfirmasi Admin, Anda akan dihubungi mengenai proses pengiriman melalui WhatsApp';

			$wa_mess = "*MEMBER REDEEM* \n".', User melakukan redeem EVI, mohon segera ditindaklanjuti';
			$this->smsmodel->send_wa(option('wa_server'), $wa_mess);

			$text = 'Member melakukan redeem EVI, mohon segera ditindaklanjuti';
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text,'admin'); // Kirim notif ke WEB
			$this->androidmodel->sendPushAdmin('token_admin', $text, 'admin'); // Kirim ke notif APP Baru
			makeNotif($text,'1','2','adminpage/redeem'); // Notif Ke admin
		}
	
		return $return;
	}

	public function redeeming($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', post('userid'));
		$secure = $this->db->get('master_secure')->row();

		if ($return['status']){
			$this->db->where('redeem_id', post('id'));
			$this->db->join('master_produkevi', 'produkevi_id = redeem_produkid', 'left');
			$produkevi = $this->db->get('master_redeem')->row();

			$upd['redeem_status'] = post('status');
			$upd['redeem_adminid'] = $this->session->userdata('member_id');
			if (post('status') == 'success'){
				$upd['redeem_successdate'] = date('Y-m-d H:i:s');
				$text = "Penarikan e-Vi telah dikonfirmasi oleh Admin, mohon menunggu...";
				$return['message'] = 'Sukses kirim redeem';
			}else{
				// evi dikembalikan
				$this->upgrade_saldo($secure->secure_id,$produkevi->produkevi_price,'plus');
				$upd['redeem_faileddate'] = date('Y-m-d H:i:s');
				$text = 'Redeem GAGAL, mohon cek Virtual Office Anda';
				$return['message'] = 'redeem dibatalkan';
			}
			$this->db->where('redeem_id', post('id'));
			$this->db->update('master_redeem', $upd);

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