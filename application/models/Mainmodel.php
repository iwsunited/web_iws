<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mainmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function hapus_bcahit($value='')
	{
		$this->db->truncate('master_bcahit');
	}

	public function clearTemporaryEvi($value='')
	{
		$data_temp = $this->db->get('master_evitemp')->result_array();
		if ($this->db->get('master_evitemp')->num_rows() > 0){
	      	$this->db->insert_batch('master_evitemp_histori', $data_temp);	
			$this->db->truncate('master_evitemp');
		}
	}

	public function hapus_notif_serial($value='')
	{
		$this->db->like('notif_text', 'INFO : Selamat User Anda Telah Aktif, berikut data nomer serial Anda', 'BOTH');
		$this->db->select('notif_created, notif_text, notif_id');
		$cek = $this->db->get('master_notif');
		foreach($cek->result() as $data){
			$tgl = date('Y-m-d', strtotime('-1 Day'));
			if (date('Y-m-d', strtotime($data->notif_created)) <= $tgl ){
				$this->db->where('notif_id', $data->notif_id);
				$this->db->delete('master_notif');
			}
		}
	}

	public function hapus_semua_penjualan_yang_belum_terbayar($value='')
	{
		$this->db->where('sale_status', 'belum_bayar');
		$cek = $this->db->get('master_sale');
		foreach ($cek->result() as $data) {
			$object['sale_datefailed'] = date('Y-m-d H:i:s');
			$object['sale_adminid'] = '1';
			$object['sale_response'] = 'EOD';
			$this->db->update('master_sale', $object);
		}

	}

	public function ubah_hak_akses_member($model='notdefault')
	{
		if ($model != 'default'){
			$update['secure_access'] = '100';
			$this->db->where('secure_access', '2');
		}else{
			$update['secure_access'] = '2';
			$this->db->where('secure_access', '100');
		}
		$this->db->update('master_secure', $update);	
	}

	public function checkPengirimanProduk()
	{
		$this->db->where('sale_pengiriman', 'kirim');
		$this->db->where('sale_statuskurir', 'on_transit');
		$cek = $this->db->get('master_sale');
		foreach ($cek->result() as $data) {
			if ($data->sale_datekirim != ''){
				$tgl = date('Y-m-d', strtotime('+7 Day', strtotime($data->sale_datekirim)));
				if ( $tgl < date('Y-m-d')  ){
					$upd['sale_statuskurir'] = 'sukses';
					$this->db->where('sale_id', $data->sale_id);
					$this->db->update('master_sale', $upd);
					foreach (json_decode($data->sale_datapembelian) as $items) {
						$object['secure_produk'] = $items->id;
						$this->db->where('secure_member_id', $data->sale_secureid);
						$this->db->update('master_secure', $object);
					}
				}
			}else{
				$tgl = date('Y-m-d', strtotime('+10 Day', strtotime($data->sale_datesuccess)));
				if ( $tgl < date('Y-m-d')  ){
					$upd['sale_statuskurir'] = 'sukses';
					$this->db->where('sale_id', $data->sale_id);
					$this->db->update('master_sale', $upd);
					foreach (json_decode($data->sale_datapembelian) as $items) {
						$object['secure_produk'] = $items->id;
						$this->db->where('secure_member_id', $data->sale_secureid);
						$this->db->update('master_secure', $object);
					}
				}
			}
		}

		$update_sale['sale_status'] = 'batal';
		$this->db->where('sale_status', 'belum_bayar');
		$this->db->update('master_sale', $update_sale);
		
	}

	public function checkRegisterJaringan($value='')
	{
		$this->db->where('DATE(register_end)', date('Y-m-d', strtotime('-30 day')));
		$cek = $this->db->get('master_register');
		
		if ($cek->num_rows() > 0){
			foreach ($cek->result() as $data) {
				// cek pin apakah sudah aktif
				$this->db->where('pin_upline', $data->register_upline);
				$this->db->where('pin_posisi', $data->register_posisi);
				$pins = $this->db->get('master_pin');
				if ($pins->num_rows() > 0){ 
					$pin = $pins->row();
					if ($pin->pin_status != 'aktif'){
						$insert_his['register_idpembayaran'] = $data->register_idpembayaran;
						$insert_his['register_statuspembayaran'] = $data->register_statuspembayaran;
						$insert_his['register_secureid'] = $data->register_secureid;
						$insert_his['register_upline'] = $data->register_upline;
						$insert_his['register_posisi'] = $data->register_posisi;
						$insert_his['register_price'] = $data->register_price;
						$insert_his['register_datepembayaran'] = $data->register_datepembayaran;
						$insert_his['register_va'] = $data->register_va;
						$insert_his['register_created'] = $data->register_created;
						$insert_his['register_end'] = $data->register_end;
						$insert_his['register_updated'] = $data->register_updated;
						$this->db->insert('master_register_histori', $insert_his);
						
						//Hapus data Register dan PIN
						$cek = $this->db->get_where('master_secure', ['secure_posisi' => $data->register_posisi, 'secure_upline' => $data->register_upline,'secure_serial' => 'no_serial']);
						if ($cek->num_rows > 0){
							$data_secure = $cek->row();
							//$this->db->where('member_id', $data_secure->secure_member_id);
							// $this->db->delete('master_member');

							//$this->db->where('bv_userid', $data_secure->secure_member_id);
							// $this->db->delete('master_bv');
						}
						//$this->db->where(['secure_posisi' => $data->register_posisi, 'secure_upline' => $data->register_upline,'secure_serial' => 'no_serial']);
						// $this->db->delete('master_secure');

						//$this->db->where('pin_id', $pin->pin_id);
						//$this->db->delete('master_pin');
						$this->db->where('register_id', $data->register_id);
						$this->db->delete('master_register');
					}
				}
			}
		}
	}

	function send_email($emailto='asd', $subject_email='Forget Password Code', $message='asd') {
    $config = [
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'protocol'  => 'smtp',
        'smtp_host' => 'smtp-relay.sendinblue.com',
        'smtp_user' => 'indo.wijaya.adm@gmail.com',  // Email gmail
        'smtp_pass'   => 'xWkOBqhFyEUS1z0s',  // Password gmail
        'smtp_crypto' => 'tls',
        'smtp_port'   => 587,
        'crlf'    => "\r\n",
        'newline' => "\r\n"
    ];

    $this->load->library('email', $config); 
    $this->email->from('indo.wijaya.adm@gmail.com', 'IWS UNITED');

    $this->email->to($emailto); 
    $this->email->subject(''.CNF_APPNAME.' - '.$subject_email); 
    
    $this->email->message($message);

		
		if ($this->email->send()) {
			return true;
		} else {
			return false;
		}
	
	}

	public function get_client_ip() {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if(getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if(getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if(getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if(getenv('HTTP_FORWARDED'))
       $ipaddress = getenv('HTTP_FORWARDED');
    else if(getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

	public function getIP($getHostByAddr=FALSE){
		foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key){
			if (array_key_exists($key, $_SERVER) === true){
				foreach (array_map('trim', explode(',', $_SERVER[$key])) as $ip){
					if (inet_pton($ip) !== false){
						if ($getHostByAddr === TRUE){
							return getHostByAddr($ip);
						}else{
							return $ip;
						}
					}
				}
			}
		}
	}

	public function ok($value='')
	{
		$ip = $this->getIP();
		$ch = curl_init();

	  // set url
	  curl_setopt($ch, CURLOPT_URL, "http://ads.my.id/geoip/ip.php?ip=".$this->get_client_ip());
	  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	  $output = curl_exec($ch);
	  curl_close($ch);
		$a = json_decode($output);
		if (isset($a)){
			if (isset($a->isp)){
				return $a->isp;
			}else{
				return 'Check Koneksi Anda';
			}
		}else{
			return 'Check Koneksi Anda';
		}
	}

	public function checkFormRegister90Days($value='')
	{
		$this->db->where('secure_paket', '0');
		$cek = $this->db->get('master_secure');
		foreach ($cek->result() as $member) {
			if (date('Y-m-d') > date('Y-m-d', strtotime($member->secure_created.'+90 days'))){
				$object['secure_access'] = '101'; // member_belum Beli Produk, tapi sudah bayar registrasi
				$object['secure_registered'] = 'F'; 
				$object['secure_password'] = 'BANNED'; 
				$this->db->where('secure_id', $member->secure_id);
				$this->db->update('master_secure', $object); //disini
				$insert['bv_amount'] = '0';
				$this->db->where('bv_userid', $member->secure_id);
				$this->db->update('master_bv', $insert);
			}
		}
	}


	public function cek_expired_user_ro($value='')
	{
		$this->db->where('DATE(ropoint_expired)', date('Y-m-d', strtotime('+1 Day')));
		$a = $this->db->get('master_ropoint');
		if ($a->num_rows() > 0){
			$userdata = userdata(['secure_id' => $a->row()->ropoint_userid]);
			$text_wa = 'Hallo '.$userdata->member_nama.' ('.$userdata->secure_username.') Segera lakukan pembelian ulang produk IWS untuk tetap mendapatkan Bonus Repeat Order hingga 1 bulan kedepan.';
			if ($userdata->member_wa != ''){
				$this->whatsapp->send($userdata->member_wa, $text_wa);
				makeNotif('INFO : Segera lakukan pembelian ulang produk IWS untuk tetap aktif mendapatkan Bonus Repeat Order', $userdata->secure_id);
			}
		}
	}

}

/* End of file  */
/* Location: ./application/models/ */
