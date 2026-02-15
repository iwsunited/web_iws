<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */ 

	function in_array_r($needle, $haystack, $strict = false) {
    foreach ($haystack as $item) {
        if (($strict ? $item === $needle : $item == $needle) || (is_array($item) && in_array_r($needle, $item, $strict))) {
            return true;
        }
    }

    return false;
	}

	public function akdiqjdnkjsnd982jd($value='')
	{
		$this->load->model('bcamodel');
		$ok = $this->bcamodel->do('transfer_bisnis_lain', ['amount' => '6500000', 'pesan' => '','no_rekening' => '637601022639531', 'kode_bank' => 'BRI']);
		echo "<pre>";
		print_r ($ok);
		echo "</pre>";
		// echo 'ok';
	}

	public function getOngkir($param2='11', $param1='city', $method = 'GET')
	{
		$curl = curl_init();
		$header = ["Content-Type: application/json", "key: drbveLrB3190c894945a3ee0wKW0z3jU"];
    $ch = curl_init();
		$complete_url = 'https://rajaongkir.komerce.id/api/v1/destination/' . $param1.'/'.$param2;
		curl_setopt($ch, CURLOPT_URL, $complete_url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");
		if ($method != 'GET'){
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		}else{
			curl_setopt($ch, CURLOPT_HTTPGET, true);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$return = curl_exec($ch);

		curl_close($ch);

		$isikota = json_decode($return)->data;
		
		$provinsi = $this->db->get_where('master_provinsi', ['provinsi_ongkir' => $param2])->row();

		echo "<pre>";
		print_r ($isikota);
		echo "</pre>";

		$siti = $this->db->get_where('master_city', ['city_provinceid' => $provinsi->provinsi_id]);

		foreach ($siti->result() as $kota) {
			$key = array_search(strtoupper($kota->city_name), array_column($isikota, 'name'));
			$id = $isikota[$key]->id;
			echo 'si '.$kota->city_name.' ada di id '.$id.'<br>';
			$upd['city_ongkir'] = $id;
			$upd['city_province_ongkir'] = $param2;
			$this->db->where('city_id', $kota->city_id);
			$this->db->update('master_city', $upd);
		}		    
		

	}

  public function cek_ongkir($value='')
  {
  	echo "<pre>";
  	print_r ($this->kirim->province());
  	echo "</pre>";
  }

	public function mb($value='')
	{
		echo "<pre>";
		print_r ($this->getOngkir(['' => '']));
		echo "</pre>";
		echo 'ok';
	}

	public function test_kirim_bri($value='')
	{
		$this->load->model('bcamodel');
		$payload = ['no_rekening' => '637601027211532', 'amount' => '10', 'pesan' => '', 'secureid' => '700046', 'kode_bank' => 'BRIII'];
		$cek = $this->bcamodel->do('transfer_berbeda', $payload);

		if (isset(json_decode($cek)->transaction_id)){
			echo 'SUkses';
		}else{
			echo 'gagal';
		}
	}

	public function lodview($value='')
	{
		$this->load->view('unavailable', [], false);
	}

	public function kirim($value='')
	{
		//echo $this->bni->transfer_berbeda('0190546306','10000','014','admin_operating');
	}

	public function getBalan($value='')
	{
		$a = $this->bni->get_balance();
		echo "<pre>";
		print_r ($a);
		echo "</pre>";
	}

	public function reset_data_sale()
	{

		$array = ['40053','40052','40051','40050','40012'];

		foreach($array as $ok){
			$status['sale_status'] = 'belum_bayar';
			$status['sale_date'] = date('Y-m-d H:i:s');
			$status['sale_datelimit'] = date('Y-m-d H:i:s', strtotime('+10 Hours'));
			$status['sale_datetrf'] = null;
			$status['sale_datesuccess'] = null;
			$this->db->where('sale_id', $ok);
			$this->db->update('master_sale', $status);
		}

		$status2['sale_status'] = 'belum_bayar';
		$status2['sale_date'] = date('Y-m-d H:i:s');
		$status2['sale_datelimit'] = date('Y-m-d H:i:s', strtotime('-1 Hours'));
		$status2['sale_datetrf'] = null;
		$status2['sale_datesuccess'] = null;
		$this->db->where('sale_id', '40013');
		$this->db->update('master_sale', $status2);
		
		echo 'ok';

	}

	public function bca($value='')
	{
		$a = sprintf("%' 8s", 12345);
		echo form_input('name', $a);
	}
	
	public function ok2(){
		$this->db->order_by('pin_id','desc');
		$pinakhir = $this->db->get('master_pin')->row()->pin_id;
		$randomm = random_int(10,15);
		echo $hasilpin = $pinakhir + $randomm;
		
		
	}

	public function ubah_paket(){
		$this->load->library('bcaapi');
		echo "<pre>";
		print_r ($this->bcaapi->get_balance());
		echo "</pre>";
	}

	public function cek_wa($value='85157511818')
	{
		$this->load->library('whatsapp');
		$this->whatsapp->send_message($value,'WA Sukses');
		echo 'ok';
	}

	public function cek_koneksi_bca($value='')
	{
		echo "<pre>";
		print_r ($this->bcaapi->get_balance());
		echo "</pre>";
	}

	public function kurangi_bv_keatas($value='67000', $nominal = '0')
	{
		$this->load->model('jaringanmodel');
		$a = $this->jaringanmodel->get_upline_keatas($value);
		$posisi_sebelumnya = '2';
		foreach($a as $data){
			if ($data->secure_id != $value){
				if ($data->secure_id >= 1){
					$this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
					$this->db->where('secure_id', $data->secure_id);
					$user = $this->db->get('master_secure')->row();
					$update['bvjaringan_left'] = ($posisi_sebelumnya == '1')? $user->bvjaringan_left - $nominal : $user->bvjaringan_left;
					$update['bvjaringan_right'] = ($posisi_sebelumnya == '2')? $user->bvjaringan_right - $nominal : $user->bvjaringan_right;

					$this->db->where('bvjaringan_userid', $user->secure_id);
					$this->db->update('master_bvjaringan', $update);
					$posisi_sebelumnya = $user->secure_posisi;
				}
			}
		}
	}

	public function tambah_bv_munggahjashkajnxkjashdkahsdjakdjandajhdahn($value='')
	{
		// $this->bvmodel->insertBv('10','2000','801167','no');
		$paket_user = 21;
		$jumlah_bv = 2000;
		$member_baru = 801811;
		 
		$pasangan = array();

		$nomer = 0;
		$bv_history = [];

		$jaringan = $this->jaringanmodel->get_upline_keatas(801811);
		
		$no = 0;
		$urutan_grade=1;
		foreach ($jaringan as $data) {
			// cek dia sudah ada record belum
			$this->db->where('bvjaringan_userid', $data->secure_id);
			$cek = $this->db->get('master_bvjaringan');
			$claim_posisi[$no]['id'] = $data->secure_id;
			$claim_posisi[$no]['posisi'] = $data->secure_posisi;
			
			if ($data->secure_id != $member_baru){
				$posisi_sebelumnya = $claim_posisi[$no-1]['posisi'];
				
				// model update
				if ($cek->num_rows() > 0){
					$data_bv = $cek->row();
					
					if ($posisi_sebelumnya == 1){
						$bv_update['bvjaringan_left'] = $jumlah_bv+$data_bv->bvjaringan_left;
						$bv_update['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv_update['bvjaringan_right'] = $jumlah_bv+$data_bv->bvjaringan_right;
						$bv_update['bvjaringan_left'] = $data_bv->bvjaringan_left;			
					}
					$this->db->where('bvjaringan_userid', $data->secure_id);
					$this->db->update('master_bvjaringan', $bv_update);
				}
				$get_kaki = $this->db->get_where('master_kaki', ['kaki_userid' => $data->secure_id])->row();
				
				$kaki['kaki_kiri'] 	= ($posisi_sebelumnya == 1)? ($get_kaki->kaki_kiri+$jumlah_bv) : $get_kaki->kaki_kiri;
				$kaki['kaki_kanan'] = ($posisi_sebelumnya == 2)? ($get_kaki->kaki_kanan+$jumlah_bv) : $get_kaki->kaki_kanan;

				$this->db->where('kaki_userid', $data->secure_id);
				$this->db->update('master_kaki', $kaki);
				
				// Update Jumlah Kaki Member
				$update_jmlkaki['secure_jmlkiri'] = ($posisi_sebelumnya == 1)? $data->secure_jmlkiri+1 : $data->secure_jmlkiri;
				$update_jmlkaki['secure_jmlkanan'] = ($posisi_sebelumnya == 2)? $data->secure_jmlkanan+1 : $data->secure_jmlkanan;
				$this->db->where('secure_id', $data->secure_id);
				$this->db->update('master_secure', $update_jmlkaki);


				$this->db->where('paket_id', $data->secure_paket);
				$get_paket	= $this->db->get('master_paket')->row();
				$regulasi_paket = $get_paket->paket_bvpair;
				if ($regulasi_paket != 0){
					// Menentukan jumlah perkalian BV baru dengan regulasi paket
					$perkalian = ceil($jumlah_bv/$regulasi_paket);
					$nomer_pas = 0;

					for ($i=0; $i < $perkalian; $i++) { 
						$get_kaki = $this->db->get_where('master_kaki', ['kaki_userid' => $data->secure_id])->row();
						// cek apakah semua kaki bisa dikurangi regulasi
						$cek_kaki_kiri = $get_kaki->kaki_kiri - $regulasi_paket;
						$cek_kaki_kanan = $get_kaki->kaki_kanan - $regulasi_paket;
						if (($cek_kaki_kiri >= 0) && ($cek_kaki_kanan >= 0)){
							// Update Kaki karena sesuai dengan regulasi
							$kaki['kaki_kiri'] 	= ($get_kaki->kaki_kiri-$regulasi_paket);
							$kaki['kaki_kanan'] = ($get_kaki->kaki_kanan-$regulasi_paket);
							$this->db->where('kaki_userid', $data->secure_id);
							$this->db->update('master_kaki', $kaki);

							$presentase_bonus 	= $get_paket->paket_pasangan;
							$flashout 					= $this->bonusmodel->cek_flashout_index($data->secure_id, $get_paket->paket_flashout);
							if ( $flashout == TRUE ) {
								if ($data->secure_status != ''){
									if ($data->secure_access != 99){
										$this->bonusmodel->create_bonustemp('P', $data->secure_id, $presentase_bonus, $urutan_grade);
										$urutan_grade++;
									}else{
										$inser['simpan_secureid'] = $data->secure_id;
										$inser['simpan_amount'] = $presentase_bonus;
										$inser['simpan_name'] = 'PASANGAN';
										$this->db->insert('master_simpan', $inser);
									}
								}else{
									$inser['simpan_secureid'] = $data->secure_id;
									$inser['simpan_amount'] = $presentase_bonus;
									$inser['simpan_name'] = 'PASANGAN';
									$this->db->insert('master_simpan', $inser);
								}
							}else{
								// berikan bonus evi
								$this->db->where('bv_userid', $data->secure_id);
								$bv_user_ini = $this->db->get('master_bv')->row()->bv_amount;
								$limit = ($bv_user_ini >= 2000)? 7 : 5;
								// harus ada perimbangan 16 orang kiri dan 16 orang kanan,, bukan penambahan di jalur pendek sebanyak 16 orang baru.
								// $this->evimodel->give_evi($data->secure_id,$limit, $get_paket->paket_reward);
							}
						}
					}
					
					$bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
					$bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
					$bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
					$bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s', strtotime('2024-01-22 15:11:11'));
					$bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member IWS0084105';
					$nomer++;
				}
			}
			
			$no++;
		}
		$this->db->insert_batch('master_bvhistori', $bv_history);
		// insert Jurnal Bonus
		// $this->officemodel->jurnalBKK(json_encode($sponsor),json_encode($pasangan));
	}



	public function hilangkan_history($value='')
	{
		// code...
	}

	public function view_bonus($value='TITIK', $user = '', $tanggal='')
	{
		if ($tanggal == ''){
			$tanggal = date('Y-m-d');
		}
		if ($user != ''){
			$this->db->where('bonus_status', 'hide');
			$this->db->where('bonus_secureid', $user);
		}else{
			$this->db->where('date(bonus_date)', date('Y-m-d', strtotime($tanggal)));
		}
		$this->db->where('bonus_name', $value);
		// $this->db->select_sum('bonus_amount');
		$a = $this->db->get('master_bonus')->result();
		echo "<pre>";
		print_r ($a);
		echo "</pre>";
	}

	public function isoTime($amount='200000')
	{
		if ($amount < 200000 ){
echo 'Minimum withdrawl adalah Rp. 200.000';	
		}else{
			if ($amount % 10000 != 0 ){
echo 'Hanya dapat mengambil dengan kelipatan Rp. 10.000';	
			}
		}
	}

	public function cek($value='')
	{
		$this->load->library('Snap');
		echo "<pre>";
		print_r ($this->snap->deleteVA());
		echo "</pre>";
	}


	public function cek_date($value='')
	{
		$date_limit = date('d-m-Y H:i:s', strtotime('31-05-2023 15:31:01'."+1 Day"));
		if (strtotime(date('d-m-Y H:i:s')) > strtotime($date_limit)){
			echo 'Ya';
		}else{
			echo 'no';
		}
		echo $date_limit;
	}

	// LIST TABLE YANG HARUS DIUBAH SAAT LAUNCHING
	// TABLE PAKET BV 1000, bv pair diubah menjadi 2000 bukan 1000 lagi

	public function add_points($a='1',$b='1',$c='1')
	{
		$this->load->model('rspmodel');
		$this->rspmodel->add_point($a,$b,$c);
	}

	public function cek_jaringans($value='')
	{
		$this->load->model('jaringanmodel');
		$a = $this->jaringanmodel->get_upline_keatas($value);
		echo "<pre>";
		print_r ($a);
		echo "</pre>";
	}

	public function okok($secureid='6', $point='1')
	{
		$this->load->model('rspmodel');
		$this->rspmodel->cek_reward_list();
	}


	public function cek_payout($value='')
	{

		$list_id = ['8','34','5609','13810'];
		$jumlah_terbentuk = 20;
		$mod = floor($jumlah_terbentuk/15);

		// $randomjmlpenerima = rand($mod, count($list_id));
		$win = array();
		for ($i=1; $i <= $jumlah_terbentuk; $i++) { 
			$nomer_pilihan = array_rand($list_id,1);
			if (isset($win[$list_id[$nomer_pilihan]])){
				if ($win[$list_id[$nomer_pilihan]] <= 15){
					$win[$list_id[$nomer_pilihan]] += 1;
				}else{
					$win[$list_id[$nomer_pilihan]] -= 1;
				}
			}else{
				$win[$list_id[$nomer_pilihan]] = 1;
			}
		}

		echo "<pre>";
		print_r ($win);
		echo "</pre>";
	}

	public function cek_posisi_sponsor($value='50')
	{
		$active_user = '12'; //$this->session->userdata('secure_id');
		$spon = $this->jaringanmodel->cek_posisi_sponsor($value);
		$new_list = array(); 
		foreach($spon as $list){
			$new_list[] = $list; 
			if ($list->secure_id == $active_user){
				break;
			}
		}

		$jml = (count($new_list) == 1 )? 0 : count($new_list) -2;
		
		echo ($new_list[$jml]->secure_posisi == '1')? 'Kiri' : 'Kanan';
	}



public function cekBonus($value='')
	{
		$this->db->select('bonus_secureid, bonus_notes, bonus_amount');
		$this->db->where('bonus_notes', 'EXPIRED');
		$bonus = $this->db->get('master_bonus');
		$i = 0;
		foreach($bonus->result() as $data){
			$this->db->where('saldo_secureid', $data->bonus_secureid);
			$gets = $this->db->get('master_saldo');
			if ($gets->num_rows() == 0){
				echo $data->bonus_secureid.' kosong';
			}else{
				$get = $gets->row();
				$saldo_awal = $get->saldo_keluar;
				$saldo_akhir = $saldo_awal + $data->bonus_amount;

		}
	}
}
	public function cek_jaringan($secureid='68')
	{
		$this->load->model('jaringanmodel');
		$ok = $this->jaringanmodel->get_upline_keatas_mode_baru($secureid);
		echo "<pre>";
		print_r ($ok);
}


	public function pindah_th($sampai='01')
	{
		$this->db->where('YEAR(bvhistori_date)', date('Y', strtotime('2022')) );
		$this->db->where('MONTH(bvhistori_date)', date('m', strtotime($sampai)) );
		$get = $this->db->get('master_bvhistori_backupJanganDihapus');
		$no = 0;
		foreach ($get->result() as $data) {
			$insertt[$no]['bvhistori_userid'] = $data->bvhistori_userid;
			$insertt[$no]['bvhistori_left'] = $data->bvhistori_left;
			$insertt[$no]['bvhistori_right'] = $data->bvhistori_right;
			$insertt[$no]['bvhistori_date'] = $data->bvhistori_date;
			$insertt[$no]['bvhistori_detail'] = $data->bvhistori_detail;
			$no++;
		}
		$this->db->insert_batch('master_bvhistori2', $insertt);
	}

	public function cek_va($value='')
	{

		$no = '90020133';
		if (substr($no, 0,1) == '9'){ //khusus skincare
					$nomerID = substr($no, 1,7);
					$this->db->join('sc_user', 'user_id = order_user', 'left');
					$this->db->where('order_id', $nomerID);
					$get = $this->db->get('sc_order');

					$ret["CompanyCode"] = 'asd';
			    $ret["CustomerNumber"] = $no;
			    $ret["RequestID"] = 'RequestID';
			    $ret["InquiryStatus"] = "01";
			    $ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan3';
			    $ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["TotalAmount"] = "";

					if ($get->num_rows() == 1){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan1';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else if ($data_sale->order_total < 10){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan2';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else{
							if ($data_sale->order_status == 'unpaid'){
								$harga_total = $data_sale->order_total;
						    $ret["InquiryStatus"] = "00";
						    $ret["InquiryReason"]["Indonesian"] = 'Sukses';
						    $ret["InquiryReason"]["English"] = 'Success';
						    $ret["CustomerName"] = substr($data_sale->user_name, 0, 30);
						    $ret["CurrencyCode"] = "IDR";
						    $ret["TotalAmount"] = $harga_total.".00";
					    }else{
					    	$ret["InquiryReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
				    		$ret["InquiryReason"]["English"] = 'Failed, Already Paid';
					    }
					  }
				  }
				}

			echo "<pre>";
			print_r ($ret);
			echo "</pre>";
	}

	public function bri($value='')
	{ 
		$this->load->library('bri');
		echo $this->bri->transfer_berbeda();
	}

	public function dates($value='')
	{
		$mydate = '13/01';
		echo $mydate;
		echo '<br>';
		$date = DateTime::createFromFormat('d/m', $mydate)->format('Y-m-d');
		echo $date->format('Y-m-d');
	}

	public function cek_bri($value='')
	{
		$this->load->library('bri');
		echo $this->bri->cek_status_transfer($value);
	}

	public function get_balance($value='')
	{
		
		$businessBankingApi = $this->init_bca();
		$response = $businessBankingApi->getBalance(['0613005827','111111']);
		  foreach ($response->getAccountDetailDataSuccess() as $data) {
			  $data->getAccountNumber();
			  $data->getCurrency();
			  $data->getBalance();
			  $data->getAvailableBalance();
			  $data->getFloatAmount();
			  $data->getHoldAmount();
			  $data->getPlafon();
			}
			foreach ($response->getAccountDetailDataFailed() as $data) {
			  $data->getEnglish();
			  $data->getIndonesian();
			  $data->getAccountNumber();
			}
	}

	// public function isoTime()
	// {
	// 	$date = date('Y-m-d\TH:i:s');
  //   $ISO8601 = sprintf("$date.%s%s", substr(microtime(), 2, 3));

  //   echo $ISO8601.'<br>';
  //   echo $date->toIso8601ZuluString('millisecond');
	// }

	public function cek_resi($shop_id='10338')
	{
		$this->load->model('jnemodel');
		$ok = $this->jnemodel->create_resi22($shop_id);
	}

	public function makeSignature($method='',$post='',$token='',$URL='/banking/corporates/transfers')
	{
		$timestamp = date('c');
		
		$hash = hash('sha256', $post);
	
		$StringToSign = $method.":".$URL.":".$token.":".$hash.":".$timestamp;
		

		$Secret = '2ad77de8-7f0e-4379-bce5-71d70529a611';
		$signature = hash_hmac('sha256', $StringToSign, $Secret);
	
		$return['timestamp'] = $timestamp;
		$return['signature'] = $signature;
		return $return;
		
	}

	public function cek_iws()
	{
		$token = $this->create_token();
		$url = "https://devapi.klikbca.com:9443/banking/corporates/transfers";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$data = [
		  "CorporateID"=> "UATCORP001",
		  "SourceAccountNumber"=> "0613005827",
		  "TransactionID"=> "00000003",
		  "TransactionDate"=> "2021-10-08",
		  "ReferenceID"=> "12345/PO/2021",
		  "CurrencyCode"=> "IDR",
		  "Amount"=> "10000.00",
		  "BeneficiaryAccountNumber"=> "0611111231",
		  "Remark1"=> "TransferTest",
		  "Remark2"=> "OnlineTransfer"
		];

		$sign = $this->makeSignature('POST',json_encode($data),$token);

		$headers = [
		   "Authorization"=> "Bearer ".$token,
		   "Content-Type"=> "application/json",
		   "X-BCA-Timestamp"=> $sign['timestamp'],
		   "X-BCA-Signature"=> $sign['signature'],
		   "X-BCA-Key" => "a16c5bb4-49d1-4a12-9194-db3df367d893",
		];
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$return = curl_exec($curl);
		curl_close($curl);

		$OPTION['token'] = $token;
		$OPTION['timestamp'] = $sign['timestamp'];
		$OPTION['signature'] = $sign['signature'];
		$OPTION['data'] = $data;
		$OPTION['hash'] = hash('sha256', json_encode($data));
		

		echo "<pre>";
		print_r ($return);
		echo "</pre>";
		echo "<pre>";
		print_r ($OPTION);
		echo "</pre>";
	}

	public function cek_saldo($mode = 'saldobni')
	{
		$this->load->library('bni');
		
		return $this->bni->get_balance();
		
	}

	public function cek_rekening($mode='sesama', $norek = '', $kode = '')
	{
		$this->load->library('bni');
		if ($mode == 'sesama'){
			return $this->bni->cek_nomer_sama('echo', $norek);
		}else{
			return $this->bni->cek_nomer_lain('echo', $norek, $kode);
		}
	}

	
	public function get_token_bni($value='')
	{

		$header[] = "Content-Type: application/x-www-form-urlencoded";
		$header[] = "Authorization: Basic NzBlMGIxYTctY2RkMC00NzYxLThiNzQtMWFmNTEzZWU5NDhiOjE4NWI4NDc3LWUwMWMtNGMwNS05NzM4LTViMTk2ZDEyY2M5ZQ==";
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://apidev.bni.co.id:8067/api/oauth/token');
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$rs = curl_exec($ch);
		curl_close($ch);

		echo "<pre>";
		print_r (json_decode($rs)->access_token);
		echo "</pre>";
		
	}

	public function asdasd($value='')
	{

		$header[] = 'Content-Type: application/json';
		$header[] = "Authorization: Bearer OPeAH0HgAr2OqFixw19W0j4AFhXX";
		$header[] = "BRI-Signature: KoGSJm/zY06t8Ijt55h7S03Dy+44SggD46eLjx1vMCg=";
		$header[] = "BRI-Timestamp: 2021-03-24T04:06:50.140Z";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$payloads['institutionCode'] = 'J104408';
		$payloads['brivaNo'] = '77777';
		$payloads['custCode'] = '2234';
		$payloads['nama'] = 'rose';
		$payloads['amount'] = '10000';
		$payloads['keterangan'] = 'sadsadasdsaasas';
		$payloads['expiredDate'] = '2019-05-20 09:57:26';

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://sandbox.partner.api.bri.co.id/v1/briva/status/j104408/77777/222999800');
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_TIMEOUT,30);
		// curl_setopt($ch, CURLOPT_POST, 1);
		// curl_setopt($ch, CURLOPT_POSTFIELDS, $payloads);
		$results = json_decode(curl_exec($ch), true);
		curl_close($ch);

		echo "<pre>";
		print_r ($results);
		echo "</pre>";
		
	}

}
