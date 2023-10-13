<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Isaldomodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('officemodel');
	}

	public function setting_pin($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$object['pinauth_userid'] = secureid();
			$object['pinauth_pin'] = strtolower(post('value')[0]);
			$this->db->insert('master_pinauth', $object);
			$return['type'] = 'success';
			$return['message'] = 'PIN Terbentuk';
		}

		return $return;
	}

	public function reset_pin($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		$value = (post('user') != '')? post('user') : secureid();
		if (post('from_admin') == 'true'){
			$object['pinauth_status'] = 'pasif';
			$this->db->where('pinauth_userid', $value);
			$this->db->update('master_pinauth', $object);
		}else{
			$this->db->where('pinauth_status', 'active');
			$this->db->where('pinauth_userid', $value);
			$this->db->join('master_secure', 'secure_id = pinauth_userid', 'left');
			$get = $this->db->get('master_pinauth')->row();
			if ($get->pinauth_pin != strtolower(post('value')[0])){
				$return['status'] = false;
				$return['message'] = 'PIN Salah';
			}
			if (strtolower($get->secure_serial) != strtolower(post('value')[1])){
				$return['status'] = false;
				$return['message'] = 'Nomor Serial Salah';
			}

			if ($return['status']){
				$object['pinauth_status'] = 'pasif';
				$this->db->where('pinauth_id', $get->pinauth_id);
				$this->db->update('master_pinauth', $object);
				$return['type'] = 'success';
				$return['message'] = 'Silahkan buat pin baru Anda';
			}
		}

		return $return;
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

	public function create_history($userid,$amount,$name,$inout)
	{
		$wth['isaldohistory_userid'] = $userid;
		$wth['isaldohistory_amount'] = $amount;
		$wth['isaldohistory_name'] = $name;
		$wth['isaldohistory_mode'] = $inout;
		$this->db->insert('master_isaldohistory', $wth);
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

	public function add_bonus($userid='', $amount='0', $title='GENERASI', $fromiws = '')
	{
		$give_bonus = true;
		//cek flashout generasi
		if ($title == 'GENERASI'){
			$this->db->where('DATE(bonusgentit_date)', date('Y-m-d'));
			$this->db->where('bonusgentit_secureid', $userid);
			$this->db->where('bonusgentit_name', 'GENERASI');
			$cek = $this->db->get('master_bonusgentit')->num_rows();
			if ($cek >= 120){
				$give_bonus = false;
			}else{
				$give_bonus = true;
			}
		}

		if ($give_bonus){
			$bns['bonusgentit_secureid'] = $userid;
			$bns['bonusgentit_amount'] = $amount;
			$bns['bonusgentit_name'] = $title;
			$this->db->insert('master_bonusgentit', $bns);
			$this->upgrade_saldo($userid, $amount);
			$this->isaldomodel->create_history( $userid, $amount, 'Penambahan dari Bonus Generasi atau Titik dari '.$fromiws, 'in');
			
			$bonus_ro['username']	= userdata(['secure_id' => $userid])->secure_username;
			$bonus_ro['nominal'] = $amount;
			$this->officemodel->jurnalBKK('','',json_encode($bonus_ro));
		}
	}

	public function withdrawl()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		$userid = post('userid');
		$amount = post('amount'); 
		
		$this->db->join('master_pinauth', 'pinauth_userid = secure_id', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', $userid);
		$this->db->where('pinauth_status', 'active');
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

		if (strtolower(post('pin')) != strtolower($secure->pinauth_pin)){
			$return['message'] = 'Kode PIN Tidak Sesuai!';	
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
			$this->db->join('master_secure', 'secure_id = withdrawl_secureid', 'left');
			$this->db->join('master_member', 'secure_member_id = member_id', 'left');
			$wd = $this->db->get('master_withdrawl')->row();

			$upd['withdrawl_status'] = post('status');
			$upd['withdrawl_adminid'] = $this->session->userdata('member_id');
			if (post('status') == 'success'){
				$upd['withdrawl_successdate'] = date('Y-m-d H:i:s');
				$text = "Hallo, *".$wd->member_nama."* (".$wd->secure_username.") \nPenarikan i-Saldo telah dikonfirmasi oleh Admin, Silahkan cek mutasi rekening Anda";
				$return['message'] = 'Sukses kirim withdrawl';
				$this->isaldomodel->create_history($wd->withdrawl_secureid,$wd->withdrawl_amount,'Withdrawl i-Saldo','out');
			}else{
				$this->db->where('isaldo_userid', post('userid'));
				$data_saldo = $this->db->get('master_isaldo')->row();
				$update['isaldo_keluar'] = $data_saldo->isaldo_keluar - $wd->withdrawl_amount;
				$this->db->where('isaldo_userid', post('userid'));
				$this->db->update('master_isaldo', $update);

				$upd['withdrawl_faileddate'] = date('Y-m-d H:i:s');
				$text = "Hallo, *".$wd->member_nama."* (".$wd->secure_username.") \nPenarikan i-Saldo *GAGAL*, mohon cek Virtual Office Anda";
				$return['message'] = 'Withdrawl dibatalkan';
			}
			$this->db->where('withdrawl_id', post('id'));
			$this->db->update('master_withdrawl', $upd);

			if ($secure->secure_tokenweb != ''){
				$this->androidmodel->sendPushWeb($secure->secure_tokenweb, $text);
			}
			if ($secure->member_wa != ''){
				$this->whatsapp->send($secure->member_wa,$text);
			}
			makeNotif($text, $secure->secure_id);
			$return['type'] = 'success';

			$jurnalbonus['username'] = $secure->secure_username;
			$jurnalbonus['nominal'] = $wd->withdrawl_amount;
			$this->officemodel->jurnalBKKTotal(json_encode($jurnalbonus));
		}
		return $return;
	}

	public function ubah_status_wd($id='',$amount='',$secure='')
	{
		$upd['withdrawl_status'] = 'success';
		$upd['withdrawl_adminid'] = '1';
		$upd['withdrawl_successdate'] = date('Y-m-d H:i:s');
		$text = "Penarikan i-Saldo telah dikonfirmasi oleh Admin, Silahkan cek mutasi rekening Anda";
		$this->db->where('withdrawl_id', $id);
		$this->db->update('master_withdrawl', $upd);

		$this->isaldomodel->create_history($secure->secure_id,$amount,'Withdrawl i-Saldo','out');

		if ($secure->secure_tokenweb != ''){
			$this->androidmodel->sendPushWeb($secure->secure_tokenweb, $text);
		}
		if ($secure->member_wa != ''){
			$this->whatsapp->send($secure->member_wa,$text);
		}
		makeNotif($text, $secure->secure_id);
	}

	public function transfer_wd($value='')
	{
		$id = post('id');
		$user = post('user');
		$mode = post('mode');
		$bank = post('bank');
		$nominal = post('nominal');
		$insert_jurnal = false;

		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		$this->db->where('withdrawl_id', $id);
		$this->db->join('master_secure', 'secure_id = withdrawl_secureid', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->join('master_bank', 'bank_id = member_bank', 'left');
		$dataWD = $this->db->get('master_withdrawl')->row();
		$pesan = 'Penarikan i-Saldo';
		if ($mode == 'transferbni'){
			$cek = $this->bni->transfer_sesama($dataWD->member_no_rekening, $nominal, $pesan, 'admin_operating', 'ret');
			if ($cek->responseCode == '0001'){
				$return['type'] = 'success';
				$return['message'] = 'Bonus Di Transfer Oleh BNI, Mohon Cek Mutasi Rekening!';
				$this->ubah_status_wd($id, $nominal,$dataWD);
				$insert_jurnal = true;
			}else{
				$return['type'] = 'error';
				$return['status'] = false;
				$return['message'] = 'Bonus Gagal Transfer BNI, Mohon Cek Mutasi Rekening!';
			}
		}else if ($mode == 'transferbca'){
			$this->load->model('bcamodel');
			$payload = ['no_rekening' => $dataWD->member_no_rekening, 'amount' => $nominal, 'pesan' => $pesan, 'secureid' => $dataWD->secure_id];
			$cek = $this->bcamodel->do('transfer_sesama', $payload);

			if (json_decode($cek)->Status == 'Success'){
				$return['type'] = 'success';
				$return['message'] = 'Bonus Di Transfer Oleh BCA, Mohon Cek Mutasi Rekening!';
				// Ubah status semua bonus menjadi trf
				$this->ubah_status_wd($id, $nominal,$dataWD);
				$insert_jurnal = true;
			}else{
				$return['type'] = 'error';
				$return['message'] = 'Bonus Gagal Transfer BCA, Mohon Cek Mutasi Rekening!';;
				$kirim_wa = false;
			}
		}

		if ($insert_jurnal){
			$jurnalbonus['username'] = $dataWD->secure_username;
			$jurnalbonus['nominal'] = $nominal;
			$this->officemodel->jurnalBKKTotal(json_encode($jurnalbonus));
		}

		return $return;
	}

	public function pay($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		//cek pin
		$this->db->where('pinauth_status', 'active');
		$this->db->where('pinauth_userid', secureid());
		$pin = $this->db->get('master_pinauth')->row();
		if (strtolower(post('inputpin')) != strtolower($pin->pinauth_pin)){
			$return['status'] = false;
			$return['message'] = 'PIN Salah';
		}

		//cek sale
		$this->db->where('sale_id', post('saleid'));
		$sale = $this->db->get('master_sale')->row();

		$saldo = $this->getSaldo(secureid());
		$shop_total = $sale->sale_price + $sale->sale_ongkir + $sale->sale_biayalain - $sale->sale_discount;
		if ($saldo < $shop_total){
			$return['status'] = false;
			$return['message'] = 'Saldo Tidak Mencukupi, silahkan pilih metode pembayaran lain';
		}
	
		if ($return['status']){
			$this->isaldomodel->create_history(secureid(),$shop_total,'Pembelian Produk RSP','out');
			$this->upgrade_saldo(secureid(), $shop_total,'minus');
			$this->load->model('adminmodel');
			$this->adminmodel->konfirmasi_pembelian($sale->sale_id, 'sukses', 'callback');
			$return['type'] = 'success';
			$return['message'] = 'Pembelian Sukses';
		}
	
		return $return;
	}

}

/* End of file  */
/* Location: ./application/models/ */