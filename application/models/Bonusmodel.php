<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bonusmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
	
	}

	public function antrikan_bonus_kemarin($value='')
	{
		$this->db->where('bonus_status', 'pending');
		$this->db->where('date(bonus_date)', date('Y-m-d', strtotime('-1 Day')));
		$get = $this->db->get('master_bonus');
		if ($get->num_rows() > 0){
			foreach ($get->result() as $data_trf) {
				$this->antrikan($data_trf->bonus_id,$data_trf->bonus_secureid);
			}
		}
	}

	public function transfer($bonusid='',$secureid='', $amount='')
	{
		$bonus_update['bonus_status'] = 'terkirim';
		$bonus_update['bonus_senddate'] = date('Y-m-d H:i:s');
		$this->db->where('bonus_id', $bonusid);
		$this->db->update('master_bonus', $bonus_update);

		$this->db->where('saldo_secureid', $secureid);
		$get_saldo = $this->db->get('master_saldo')->row();
		$saldo_update['saldo_keluar'] = $amount + $get_saldo->saldo_keluar;
		$this->db->where('saldo_secureid', $secureid);
		$this->db->update('master_saldo', $saldo_update);
	}

	public function antrikan($bonusid='',$secureid='')
	{
		if ($bonusid != 'ALL'){
			$this->db->where('bonus_id', $bonusid);
		}else{
			$this->db->where('date(bonus_date) <', date('Y-m-d'));
			$this->db->where(['bonus_secureid' => $secureid]);
			$this->db->where('bonus_status !=', 'terkirim');
		}
		$bonus_update['bonus_status'] = 'antri';
		$this->db->update('master_bonus', $bonus_update);
	}

	public function arsipkan($bonusid='',$secureid='')
	{
		if ($bonusid != 'ALL'){
			$this->db->where('bonus_id', $bonusid);
		}else{
			$this->db->where(['bonus_secureid' => $secureid, 'bonus_status !=' => 'terkirim']);
		}
		$bonus_update['bonus_status'] = 'arsip';
		$this->db->update('master_bonus', $bonus_update);
	}

	public function add_bonus($user='')
	{
		if ($user->secure_status == 'aktif'){
			$this->bonus_sponsor($user->secure_sponsor);

			makeNotif('Selamat Anda mendapatkan Bonus Sponsor dari pendaftaran member '.$user->secure_username, $user->secure_sponsor);

			$token = $user->secure_tokenweb;
			if ($token != ''){
				$this->androidmodel->sendPushWeb($token, 'Selamat Anda mendapatkan Bonus Sponsor dari pendaftaran member '.$user->secure_username);
			}
			// $this->bonus_pasangan($user);
			// Master Bonus untuk histori bonus dan nama bonusnya, systemnya insert terus
			// master Saldo untuk jumlah saldo yang dimiliki, systemnya insert dan update
		}
	}

	public function bonus_sponsor($sponsor_id = '')
	{
		$this->db->join('master_paket', 'paket_id = secure_paket', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', $sponsor_id);
		$paket_sponsor = $this->db->get('master_secure')->row();
		
		$data_bonus['bonus_name'] = 'SPONSOR';
		if ($paket_sponsor->member_bank == 0){
			$data_bonus['bonus_status'] = 'arsip';
		}
		$data_bonus['bonus_secureid'] = $sponsor_id;
		$data_bonus['bonus_amount'] = $paket_sponsor->paket_sponsor;
		$this->db->insert('master_bonus', $data_bonus);

		$this->db->where('saldo_secureid', $sponsor_id);
		$saldo = $this->db->get('master_saldo');
		if ($saldo->num_rows() != 0){
			$data_saldo = $saldo->row();
			$update['saldo_masuk'] = $paket_sponsor->paket_sponsor+$data_saldo->saldo_masuk;
			$this->db->where('saldo_secureid', $sponsor_id);
			$this->db->update('master_saldo', $update);
		}else{
			$insert['saldo_secureid'] = $sponsor_id;
			$insert['saldo_masuk'] = $paket_sponsor->paket_sponsor;
			$this->db->insert('master_saldo', $insert);
		}
	}

	public function bonus_pasangan_sudah_tidak_digunakan($user)
	{
		//$pin, $serial, $produk, $dataPaket, $sponsor, $telfon
		
		/*==========================================================================
		=            membuat variabel untuk mengambil data user terakhir            =
		==========================================================================*/
		$last_user_data 	= $user;
		$hari_ini 				= date('Y-m-d');
		
		/*=====  End of insert ke tb pembelian baru  ======*/

		/*==========================================================
		=            data modal user yang baru register            =
		==========================================================*/
		$this->db->where('paket_id', $user->secure_paket);
		$get_paket	= $this->db->get('master_paket')->row();
		/*=====  End of data modal user yang baru register  ======*/

		$id_upline 	= $last_user_data->secure_upline;
		$kaki_yang_diupdate			= null;

		for ($i=$last_user_data->secure_id; $i>=1 ; $i--) { 

			
			if ( ($i == $id_upline) || ($i == $last_user_data->secure_id) ) {
				
				$this->db->where('secure_id', $i);
				$get_user_data 	= $this->db->get('master_secure');
				if ( $get_user_data->num_rows() == 1 ) {
					
					$user_data 	= $get_user_data->row();

					$kaki_ki_awal = $user_data->secure_jmlkiri;
					$kaki_ka_awal = $user_data->secure_jmlkanan;


					if ( $kaki_yang_diupdate != null ) {
						$kolom_kaki 		= ( $kaki_yang_diupdate == 1 )? 'secure_jmlkiri' : 'secure_jmlkanan';
						$jumlah_kaki 		= $user_data->$kolom_kaki + 1;

						$this->db->update('master_secure', array( $kolom_kaki => $jumlah_kaki ), array('secure_id' => $user_data->secure_id) );

						$kakiGrowth = ( $kaki_yang_diupdate == 1 )? 'growth_left' : 'growth_right';
						$this->db->insert('master_growth', [$kakiGrowth => '1', 'growth_userid' => $user_data->secure_id]);

						$this->db->where('secure_id', $user_data->secure_id);
						$new = $this->db->get('master_secure')->row();
						// $this->load->model('pasanganmodel');
						// $this->pasanganmodel->add($user_data->secure_id,$kaki_yang_diupdate,$dataPaket);

						$kaki_ki_new = $new->secure_jmlkiri;
						$kaki_ka_new = $new->secure_jmlkanan;


						if ($kaki_ki_new <= $kaki_ka_new){
							if ($kaki_ka_awal == $kaki_ka_new){
								if($kaki_ki_awal < $kaki_ka_awal){
									$this->db->where('paket_id', $new->secure_paket);
									$get_paket	= $this->db->get('master_paket')->row();
									$presentase_bonus 	= $get_paket->paket_pasangan;
									$flashout 					= $this->cek_flashout($new->secure_id, $get_paket->paket_flashout);
									$posisi = 'kiri';
									if ( $flashout == TRUE ) {
										$this->insert_pasangan( $user_data->secure_id, $presentase_bonus);
										makeNotif('Selamat Anda mendapat Bonus Pasangan dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}else{
										$this->insert_reward($user_data->secure_id, $get_paket->paket_reward);
										makeNotif('Selamat Anda mendapat Bonus Reward dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}
								}
							}else {
								if ($kaki_ka_awal < $kaki_ki_awal){
									$this->db->where('paket_id', $new->secure_paket);
									$get_paket	= $this->db->get('master_paket')->row();
									$presentase_bonus 	= $get_paket->paket_pasangan;
									$flashout 					= $this->cek_flashout($new->secure_id, $get_paket->paket_flashout);
									$posisi = 'kanan';
									if ( $flashout == TRUE ) {
										$this->insert_pasangan( $user_data->secure_id, $presentase_bonus);
										makeNotif('Selamat Anda mendapat Bonus Pasangan dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}else{
										$this->insert_reward($user_data->secure_id, $get_paket->paket_reward);
										makeNotif('Selamat Anda mendapat Bonus Reward dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}
								}
							}
						}else{
							if ($kaki_ki_awal == $kaki_ki_new){
								if($kaki_ka_awal < $kaki_ki_awal){
									$this->db->where('paket_id', $new->secure_paket);
									$get_paket	= $this->db->get('master_paket')->row();
									$presentase_bonus 	= $get_paket->paket_pasangan;
									$flashout 					= $this->cek_flashout($new->secure_id, $get_paket->paket_flashout);
									$posisi = 'kanan';
									if ( $flashout == TRUE ) {
										$this->insert_pasangan( $user_data->secure_id, $presentase_bonus);
										makeNotif('Selamat Anda mendapat Bonus Pasangan dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}else{
										$this->insert_reward($user_data->secure_id, $get_paket->paket_reward);
										makeNotif('Selamat Anda mendapat Bonus Reward dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}
								}
							}else{
								if ($kaki_ki_awal < $kaki_ka_awal){
									$this->db->where('paket_id', $new->secure_paket);
									$get_paket	= $this->db->get('master_paket')->row();
									$presentase_bonus 	= $get_paket->paket_pasangan;
									$flashout 					= $this->cek_flashout($new->secure_id, $get_paket->paket_flashout);
									$posisi = 'kiri';
									if ( $flashout == TRUE ) {
										$this->insert_pasangan( $user_data->secure_id, $presentase_bonus);
										makeNotif('Selamat Anda mendapat Bonus Pasangan dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}else{
										$this->insert_reward($user_data->secure_id, $get_paket->paket_reward);
										makeNotif('Selamat Anda mendapat Bonus Reward dari pendaftaran member '.$user->secure_username,$user_data->secure_id);
									}
								}
							}
						}
					}
					$kaki_yang_diupdate 	= $user_data->secure_posisi;
				}
				$id_upline 	= $user_data->secure_upline;
			}
		}
		
		/*============================================
		=            kirim sms ke id baru            =
		============================================*/
		// $sms_message 	= 'Selamat bergabung di IWS United. Nomor ID: IWS Kunjungi iwsunited.co.id/member "Bulatkan Niat dan Tekad. Mari bersama IWS United wujudkan impian".';
		//$this->smsmodel->kirim('+62'.$telfon, $sms_message);
		/*=====  End of kirim sms ke id baru  ======*/
	}

	public function cek_flashout($secure_id='', $limit='')
	{
		$status_flashout 	= TRUE;
		
		$this->db->where('DATE(bonus_date)', date('Y-m-d'));
		
		$this->db->where('bonus_secureid', $secure_id);
		$this->db->where('bonus_name', 'PASANGAN');
		$this->db->select_sum('bonus_amount');
		$query 	= $this->db->get('master_bonus')->row();

		if ( $query->bonus_amount >= $limit ) {
			$status_flashout 	= FALSE;
		}

		return $status_flashout;
	}

	public function insert_pasangan($secure_id='', $nominal='')
	{
		
		$this->db->join('master_secure', 'secure_id = saldo_secureid', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('saldo_secureid', $secure_id);
		$saldo = $this->db->get('master_saldo');

		if ($saldo->num_rows() != 0){
			$data_saldo = $saldo->row();
			$update['saldo_masuk'] = $nominal + $data_saldo->saldo_masuk;
			$this->db->where('saldo_secureid', $secure_id);
			$this->db->update('master_saldo', $update);
		}else{
			$insert['saldo_secureid'] = $secure_id;
			$insert['saldo_masuk'] = $nominal;
			$this->db->insert('master_saldo', $insert);
		}

		if ($saldo->row()->member_bank == 0){
			$data_bonus['bonus_status'] = 'arsip';
		}
		$data_bonus['bonus_name'] = 'PASANGAN';
		$data_bonus['bonus_secureid'] = $secure_id;
		$data_bonus['bonus_amount'] = $nominal;
		$this->db->insert('master_bonus', $data_bonus);
	}

	public function get_bonus($type='',$secureid='')
	{
		$this->db->where('saldo_secureid', $secureid);
		$get = $this->db->get('master_saldo');
		if ($get->num_rows() != 0){
			$data = $get->row();
			return ($type == 'masuk')? $data->saldo_masuk : $data->saldo_keluar;
		}else{
			return 0;
		}
	}

	public function insert_reward($secureid='', $get_paket= '')
	{
		$reward = json_decode($get_paket);

		$this->db->where('date(reward_created)', date('Y-m-d'));
		$this->db->where('reward_userid', $secureid);
		$cek_reward = $this->db->get('master_reward');
		if ($cek_reward->num_rows() == 0){
			$insert_reward['reward_userid'] = $secureid; 
			$insert_reward['reward_created'] = date('Y-m-d H:i:s'); 
			if ($reward->reward_name == 'evi'){
				$this->db->where('evi_userid', $secureid);
				$cek = $this->db->get('master_evi');
				if ($cek->num_rows() > 0){
					$data = $cek->row();
					$this->db->where('evi_userid', $secureid);
					$update['evi_amount'] = $data->evi_amount + $reward->reward_amount;
					$this->db->update('master_evi', $update);
					$thereward = $update; 
					
					$thereward['evi_amount'] = $reward->reward_amount;
					$thereward['evi_userid'] = $secureid;
				}else{
					$insert['evi_amount'] = $reward->reward_amount;
					$insert['evi_userid'] = $secureid;
					$this->db->insert('master_evi', $insert);
					$thereward = $insert; 
				}
				
				
			}else if ($reward->reward_name == 'free_ongkir'){
				$insert['voucher_userid'] = $secureid;
				$insert['voucher_amount'] = $reward->reward_amount;
				$insert['voucher_value'] = $reward->reward_value;
				$insert['voucher_code'] = random_code(15);
				$insert['voucher_type'] = 'free_ongkir';
				$insert['voucher_datelimit'] = date('Y-m-d H:i:s', strtotime('+1 Year'));
				$thereward = $insert; 
				$this->db->insert('master_voucher', $insert);
			}
			$insert_reward['reward_data'] = json_encode($thereward); 
			$this->db->insert('master_reward', $insert_reward);
		}
	}

	function bonus_terbentuk($userid, $tanggal = 'all') {
		
		$total_bonus = 0;
		if ($tanggal != 'all') {
			$this->db->where('tgl', date('Y-m-d'));
		}
		$get_bonus = $this->db->get_where('tb_bonus', array(
			'id' => $userid
		));
		if ($get_bonus->num_rows() == 0) {
			$total_bonus = 0;
		} else {
			foreach ($get_bonus->result_array() as $bonus) {
				$total_bonus = $total_bonus + $bonus['cash'];
			}
		}
		
		return $total_bonus;

	}

	public function nominal_bonus_transfer($userid = 'null', $status)
	{
		$this->db->where('id', $userid);
		$this->db->where('status', $status);
		$query 		= $this->db->get('tb_saldo');
		$jumlah 	= 0;
		foreach ($query->result_array() as $bonus_transfer) {
			$jumlah = $jumlah + $bonus_transfer['saldo_last'];
		}

		return $jumlah;
	}

	public function bonus_pending($userid = null)
	{
		
		$user_id 	= ( $userid == null )? secureid() : $userid;

		$this->db->select('*, SUM(saldo_last) as jumlah_pending');
		$this->db->where('id', $user_id);
		$this->db->where('status', 2);
		$query 	= $this->db->get('tb_saldo');
		return $query->row();
	}

}

/* End of file  */
/* Location: ./application/models/ */