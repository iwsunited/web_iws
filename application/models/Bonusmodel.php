<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bonusmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('officemodel');
		$this->load->model('isaldomodel');
	}

	public function antrikan_bonus_generasi_titik($nama_bonus = 'TITIK')
	{
		// $bonus_secureid = array();
		$this->db->select('*');
		$this->db->select_sum('bonus_amount');
		$this->db->order_by('bonus_id', 'asc');
		$this->db->where('bonus_name', $nama_bonus);
		$this->db->where('bonus_status', 'hide');
		$this->db->group_by('bonus_secureid');
		$bonus = $this->db->get('master_bonus')->result();
		$i = 0;
		foreach ($bonus as $data) {
			$sisa = 0;
			$jumlah_trf = $data->bonus_amount / 200000;
			if ($jumlah_trf >= 1){
				$perkalian =  floor($jumlah_trf);
				$sisa = ($data->bonus_amount - ($perkalian * 200000));
				$bonus_secureid[$i]['secureid'] = $data->bonus_secureid;				
				$bonus_secureid[$i]['perkalian'] = $perkalian;				
				$bonus_secureid[$i]['sisa'] = $sisa;				
				$i++;
			}
		}

		if (isset($bonus_secureid)){
			foreach ($bonus_secureid as $kirim) {
				$this->db->order_by('bonus_id', 'asc');
				$this->db->where('bonus_secureid', $kirim['secureid']);
				$this->db->where('bonus_name', $nama_bonus);
				$this->db->where('bonus_status', 'hide');
				$bonus2 = $this->db->get('master_bonus')->result_array();
				$amount = 0;
				foreach ($bonus2 as $data2) {
					if ($amount < ($kirim['perkalian'] * 200000)){
						$amount += $data2['bonus_amount'];
						$this->db->insert('master_bonus_pindahan_gen_tit', $data2);
						$this->db->where('bonus_id', $data2['bonus_id']);
						$this->db->delete('master_bonus');
					}
				}
				$insrt['bonus_name'] = $nama_bonus;
				$insrt['bonus_amount'] = '200000';
				$insrt['bonus_secureid'] = $kirim['secureid'];
				$insrt['bonus_status'] = 'antri';
				$insrt['bonus_notes'] = 'KUMPULAN BONUS '.strtoupper($nama_bonus);
				$this->db->insert('master_bonus', $insrt);
			}
		}
	}

	public function add_bonus_ro($userid='', $amount='0', $title='CASHBACK')
	{
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', $userid);
		$secure = $this->db->get('master_secure');
		if ($secure->num_rows() != 0){
			if ($secure->row()->member_bank == 0){
				$bns['bonus_notes'] = 'REKENING KOSONG';
			}
		}
		// Semua Bonus di arsipkan
		if ($title == 'CASHBACK'){
			$bns['bonus_status'] = 'pending';
		}else{
			$bns['bonus_status'] = 'hide';
		}
		$bns['bonus_secureid'] = $userid;
		$bns['bonus_amount'] = $amount;
		$bns['bonus_name'] = $title;
		$this->db->insert('master_bonus', $bns);
		$bonus_ro['username']	= userdata(['secure_id' => $userid])->secure_username;
		$bonus_ro['nominal'] = $amount;
		$this->officemodel->jurnalBKK('','',json_encode($bonus_ro));
		$this->upgrade_saldo($userid, $amount);
	}

	public function add_bonus_ro_upline($userid='', $amount='0')
	{
		$bns['bonus_secureid'] = $userid;
		$bns['bonus_amount'] = $amount;
		$bns['bonus_name'] = 'REPEAT ORDER';
		$this->db->insert('master_bonus', $bns);
		$bonus_ro['username']	= userdata(['secure_id' => $userid])->secure_username;
		$bonus_ro['nominal'] = $amount;
		$this->officemodel->jurnalBKK('','',json_encode($bonus_ro));
		$this->upgrade_saldo($userid, $amount);
	}

	public function upgrade_saldo($userid='', $amount='')
	{
		$this->db->where('saldo_secureid', $userid);
		$saldo = $this->db->get('master_saldo');
		if ($saldo->num_rows() != 0){
			$data_saldo = $saldo->row();
			$update['saldo_masuk'] = $amount + $data_saldo->saldo_masuk;
			$this->db->where('saldo_secureid', $userid);
			$this->db->update('master_saldo', $update);
		}else{
			$insert['saldo_secureid'] = $userid;
			$insert['saldo_masuk'] = $amount;
			$this->db->insert('master_saldo', $insert);
		}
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
			$this->db->where('bonus_secureid', $secureid);
			$this->db->where('bonus_status !=', 'terkirim');
		}
		$bonus_update['bonus_status'] = 'antri';
		$this->db->update('master_bonus', $bonus_update);

		if ($bonusid == 'ALL'){
			$this->db->where('bonus_secureid', $secureid);
			$ok = $this->db->get('master_bonus')->result();
			foreach ($ok as $bon){
				if (($bon->bonus_name == 'GENERASI') || ($bon->bonus_name == 'TITIK')){
					$updt['bonus_status'] = 'hide';
					$this->db->where('bonus_id', $bon->bonus_id);
					$this->db->update('master_bonus', $updt);
				}
			}
		}
	}

	public function arsipkan($bonusid='',$secureid='')
	{
		if ($bonusid != 'ALL'){
			$this->db->where('bonus_id', $bonusid);
		}else{
			$this->db->where(['bonus_secureid' => $secureid, 'bonus_status !=' => 'terkirim']);
		}
		$bonus_update['bonus_status'] = 'arsip';
		$bonus_update['bonus_notes'] = 'DAILY ARSIP';
		$this->db->update('master_bonus', $bonus_update);
	}

	public function add_bonus($user='', $nominal='')
	{
		if ($user->secure_access == '99'){
			// cek user ini gak dapat bonus
		}else if ($user->secure_status == 'aktif'){
			$this->bonus_sponsor($user->secure_sponsor, $nominal);
			// $sponsor['username'] = $user->secure_username;
			// $sponsor['nominal'] = $nominal;
			// $this->officemodel->jurnalBKK(json_encode($sponsor),'','');

			makeNotif('Selamat '.$user->secure_username.', Anda mendapatkan Bonus Sponsor sebesar '.uang($nominal).' dari pendaftaran member '.$user->secure_username, $user->secure_sponsor);

			$token = $user->secure_tokenweb;
			$token2 = $user->secure_token;
			if ($token != ''){
				$this->androidmodel->sendPushWeb($token, 'Selamat '.$user->secure_username.', Anda mendapatkan Bonus Sponsor sebesar '.uang($nominal).' dari pendaftaran member '.$user->secure_username);
			}
			if ($token2 != ''){
				$this->androidmodel->sendPushNotification($token2, 'Selamat '.$user->secure_username.', Anda mendapatkan Bonus Sponsor sebesar '.uang($nominal).' dari pendaftaran member '.$user->secure_username, 'false', 'notif');
			}
		}
	}

	public function bonus_sponsor($sponsor_id = '', $nominal='')
	{
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', $sponsor_id);
		$paket_sponsor = $this->db->get('master_secure')->row();

		$data_bonus['bonus_name'] = 'SPONSOR';
		if ($paket_sponsor->member_bank == 0){
			$data_bonus['bonus_status'] = 'arsip';
			$data_bonus['bonus_notes'] = 'REKENING KOSONG';
		}
		$data_bonus['bonus_secureid'] = $sponsor_id;
		$data_bonus['bonus_amount'] = $nominal;
		$this->db->insert('master_bonus', $data_bonus);

		$this->upgrade_saldo($sponsor_id, $nominal);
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

	public function create_bonustemp($type='', $user='', $nominal='', $grade='1')
	{
		$object['bonustemp_secureid'] = $user;
		$object['bonustemp_type'] = $type;
		$object['bonustemp_grade'] = $grade;
		$object['bonustemp_amount'] = $nominal;
		$this->db->insert('master_bonustemp', $object);
	}

	public function cek_flashout_index($secure_id='', $limit='')
	{
		$status_flashout 	= TRUE;
		
		$this->db->where('DATE(bonustemp_created)', date('Y-m-d'));
		$this->db->where('bonustemp_secureid', $secure_id);
		$this->db->where('bonustemp_type', 'P');
		$this->db->select_sum('bonustemp_amount');
		$query 	= $this->db->get('master_bonustemp')->row();

		if ( $query->bonustemp_amount >= $limit ) {
			$status_flashout 	= FALSE;
		}

		return $status_flashout;
	}

	public function sisa_flashout($secure_id='', $limit='')
	{	
		$this->db->where('DATE(bonus_date)', date('Y-m-d'));
		
		$this->db->where('bonus_secureid', $secure_id);
		$this->db->where('bonus_name', 'PASANGAN');
		$this->db->select_sum('bonus_amount');
		$query 	= $this->db->get('master_bonus')->row();

		$sisa_flashout 	= $limit - $query->bonus_amount;

		return $sisa_flashout;
	}

	public function insert_pasangan($secure_id='', $nominal='', $tanggalan='')
	{
		$tanggal = if ($tanggalan == '')? date('Y-m-d H:i:s') : $tanggalan;
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_id', $secure_id);
		$secure = $this->db->get('master_secure');
		$this->upgrade_saldo($secure_id, $nominal);
		
		if ($secure->num_rows() != 0){
			if ($secure->row()->member_bank == 0){
				$data_bonus['bonus_status'] = 'arsip';
				$data_bonus['bonus_notes'] = 'REKENING KOSONG';
			}
		}
		$data_bonus['bonus_name'] = 'PASANGAN';
		$data_bonus['bonus_date'] = date('Y-m-d H:i:s', strtotime($tanggal));
		$data_bonus['bonus_secureid'] = $secure_id;
		$data_bonus['bonus_amount'] = $nominal;
		$this->db->insert('master_bonus', $data_bonus);
		// $nomer_acak = random_int(1, 100);
		// $pasangan[$secure_id.'-'.$nomer_acak]['username'] = userdata(['secure_id' => $secure_id])->secure_username;
		// $pasangan[$secure_id.'-'.$nomer_acak]['nominal'] = $nominal;
		// $this->officemodel->jurnalBKK('',json_encode($pasangan),'');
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

	// Untuk bonus Lama
	function bonus_terbentuk($userid='', $tanggal = 'all') {
		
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

	public function nominal_bonus_transfer($userid = 'null', $status='null')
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
