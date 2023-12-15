<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Paymentsmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function register($value='')
	{
		$this->db->where([
			'register_upline' => post('upline'),
			'register_posisi' => post('posisi')]
		);
		$cek = $this->db->get('master_register');
		$re_order = true;
		if ($cek->num_rows() > 0){
			$data = $cek->row();
			if ($data->register_secureid != $this->session->userdata('secure_id')){
				$snapToken['csrf_data'] = $this->security->get_csrf_hash();
				$snapToken['status'] = true;
				$snapToken['message'] = 'Posisi Sudah Diklaim Orang Lain';
				$re_order = false;
			}else{
				if ($data->register_statuspembayaran == 'success'){
					$re_order = false;
					redirect(base_url('register/'.$data->register_upline.'/'.$data->register_posisi),'refresh');
				}else{
					$this->db->where([
						'register_upline' => post('upline'),
						'register_posisi' => post('posisi')]
					);
					$this->db->delete('master_register');
					$re_order = true;
				}
			}
		}else{
			$re_order = true;
		}
		if ($re_order == true){
			$nomer_order = 'NEWREGISTER-'.strtotime('now').''.random_int(100, 400);
			$object = [
				'register_idpembayaran' 	=> $nomer_order,
				'register_datepembayaran' => date('Y-m-d H:i:s'),
				'register_statuspembayaran' => (option('harga_join_iws') == 0)? 'success' : 'pending',
				'register_upline' => post('upline'),
				'register_posisi' => post('posisi'),
				'register_secureid' => $this->session->userdata('secure_id'),
				'register_price' => option('harga_join_iws'),
				'register_end' => date('Y-m-d H:i:s', strtotime(option('register_end'))),
			];
			$this->db->insert('master_register', $object);


			$this->db->join('master_city', 'city_id = member_kota', 'left');
			$userdata = userdata();

			$jumlah = 1;
			$harga  = option('harga_join_iws');
			if ($harga != 0){
				$transaction = array(
			    'transaction_details' => array(
		        'order_id' 			=> $nomer_order,
		        'gross_amount' 	=> $harga,
		        'email' 				=> $userdata->member_email,
		      ),
			    'customer_details' => array(
				    'first_name' 		=> $userdata->member_nama,
				    'last_name' 		=> "",
				    'email' 				=> $userdata->member_email,
				    'billing_address' => array(
				      'first_name' 		=> $userdata->member_nama,
				      'last_name' 		=> "",
				      'email' 				=> $userdata->member_email,
				      'phone' 				=> '0'.$userdata->member_telf,
				      'address' 			=> $userdata->member_alamat,
				      'city' 					=> $userdata->city_type.' '.$userdata->city_name,
				      'postal_code' 	=> $userdata->member_kodepost,
				      'country_code' 	=> "IDN"
				    ),
				    'shipping_address' 	=> array(
				      'first_name' 			=> $userdata->member_nama,
				      'last_name' 			=> "",
				      'email' 					=> $userdata->member_email,
				      'phone' 					=> '0'.$userdata->member_telf,
				      'address' 				=> $userdata->member_alamat,
				      'city' 						=> $userdata->city_type.' '.$userdata->city_name,
				      'postal_code' 		=> $userdata->member_kodepost,
				      'country_code' 		=> "IDN"
				    )
				  ),
		    );
				$snapToken['csrf_data'] = $this->security->get_csrf_hash();
				$snapToken['snap'] = \Midtrans\Snap::getSnapToken($transaction);
				$snapToken['status'] = true;
				$snapToken['model'] = 'paid';
			}else{
				$snapToken['csrf_data'] = $this->security->get_csrf_hash();
				$snapToken['status'] = true;
				$snapToken['model'] = 'free';
				$snapToken['message'] = 'Pembelian Sukses, Silahkan isi data';
				$this->createPinOnly($this->session->userdata('secure_id'),post('upline'),post('posisi'),'system');
			}
		}
		return $snapToken;
	}

	public function getSnap(){
		require_once('Midtrans.php');

		
		\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;

		\Midtrans\Config::$isSanitized = true;
		\Midtrans\Config::$is3ds = true;

		$get = $this->db->get_where('tb_paketpin', ['paketpin_id' => $this->input->post('paketpin')]);
		if ($get->num_rows() > 0){
			$data = $get->row();

			$jumlah = $data->paketpin_jumlah;
			$harga  = $data->paketpin_dp;
			$userdata = userdata();
			$nomer_order = $userdata->id.'-'.$userdata->pin.'-'.strtotime("now");
			$object = [
				'orderpin_order' 	=> $nomer_order,
				'orderpin_userid' => $userdata->id,
				'orderpin_jumlah' => $jumlah,
				'orderpin_paket'  => post('paketpin'),
				'orderpin_harga' 	=> $harga, 
				'orderpin_status' => '-', 
			];
			$this->db->insert('tb_orderpin', $object);
			$transaction = array(
		    'transaction_details' => array(
	        'order_id' 			=> $nomer_order,
	        'gross_amount' 	=> $harga,
	        'email' 				=> $userdata->email,
	      ),
		    'customer_details' => array(
			    'first_name' 		=> $userdata->nama,
			    'last_name' 		=> "IWS UNITED",
			    'email' 				=> $userdata->email,
			    'billing_address' => array(
			      'first_name' 		=> $userdata->nama,
			      'last_name' 		=> "IWS UNITED",
			      'email' 				=> $userdata->email,
			      'phone' 				=> $userdata->tlf,
			      'address' 			=> $userdata->alamat,
			      'city' 					=> $userdata->kota,
			      'postal_code' 	=> $userdata->kodepos,
			      'country_code' 	=> "IDN"
			    ),
			    'shipping_address' 	=> array(
			      'first_name' 			=> $userdata->nama,
			      'last_name' 			=> "IWS UNITED",
			      'email' 					=> $userdata->email,
			      'phone' 					=> $userdata->tlf,
			      'address' 				=> $userdata->alamat,
			      'city' 						=> $userdata->kota,
			      'postal_code' 		=> $userdata->kodepos,
			      'country_code' 		=> "IDN"
			    )
			  ),
	    );
			$snapToken['csrf_data'] = $this->security->get_csrf_hash();
			$snapToken['snap'] = \Midtrans\Snap::getSnapToken($transaction);
			$snapToken['status'] = true;
			return $snapToken;
		}else{
			$return['csrf_data'] = $this->security->get_csrf_hash();
			$return['status'] = 'false';
			return $return;
		}
		
	}
	

	public function handling(){
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$dataResult = get('result_data');

		if (get('destroyCart')){
			$this->cart->destroy();
		}

		if (get('status') == 'success'){
			$return['type'] = 'success';
			$return['message'] = 'Pembayaran Anda success, Cek Inbox E-Mail dan SMS';
		}else if (get('status') == 'pending'){
			$return['type'] = 'warning';
			$return['message'] = 'Pembayaran Anda masih pending, System kami akan mengecek secara otomatis max 24 Jam';
		}else {
			$return['type'] = 'error';
			$return['message'] = 'Pembayaran Anda gagal, cek kembali pembayaran yang Anda gunakan';
		} 
	
		return $return;
	}
	
	public function done(){
		require_once('Midtrans.php');
		
		\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;
		
		$notif = new \Midtrans\Notification();
		$transaction = $notif->transaction_status;
		$type = $notif->payment_type;
		$order_id = $notif->order_id;
		$fraud = $notif->fraud_status;

		$this->db->insert('tb_midtrans', ['content' => $type.' - '.$transaction.' - '.$order_id]);

		if ($transaction == 'capture') { 
	    if ($type == 'credit_card') {
        if ($fraud == 'challenge') { 
          $response_message = "Transaksi Gagal oleh FDS";
          $response_status  = 'failed';
        } else { 
          $response_message = "Transaksi Sukses menggunakan kartu kredit";
          $response_status  = 'success';
        }
	    }
		} else if ($transaction == 'settlement') { 
	    $response_message = "Transaksi Sukses menggunakan Bank Transfer";
	    $response_status  = 'success';
		} else if ($transaction == 'pending') { 
	    $response_message = "Transaksi Pending, lakukan pembayaran segera";
	    $response_status  = 'pending';
		} else if ($transaction == 'deny') { 
	    $response_message = "Transaksi gagal";
	    $response_status  = 'failed';
		} else if ($transaction == 'expire') { 
	    $response_message = "Transaksi Kadaluarsa";
	    $response_status  = 'failed';
		} else if ($transaction == 'cancel') { 
	    $response_message = "Transaksi dibatalkan";
	    $response_status  = 'failed';
		}

		$explode = explode('-', $order_id);
		if (count($explode) == 2) { // untuk pelunasan
			if ($explode[0] == 'NEWREGISTER'){
				$this->db->limit(1);
				$this->db->order_by('register_id', 'desc');
				$update['register_status'] = $response_status;
				$this->db->where('register_idpembayaran', $order_id);
				$this->db->update('master_register', $update);
				if ($response_status == 'success'){
					$this->db->limit(1);
					$this->db->order_by('register_id', 'desc');
					$this->db->where('register_idpembayaran', $order_id);
					$this->createPinOnly($data_reg->register_secureid,$data_reg->register_upline,$data_reg->register_posisi,'midtrans');
					$data_reg = $this->db->get('tb_register')->row();
					redirect(base_url('register/'.$data_reg->register_upline.'/'.$data_reg->register_posisi),'refresh');
				}
			}else if ($explode[0] == 'register'){
				// Untuk pembelian PIN diluar
				$update['orderpin_status'] = $response_status;
				$update['orderpin_result'] = $response_message;
				$this->db->where('orderpin_order', $order_id);
				$this->db->update('tb_orderpin', $update);
				if ($response_status == 'success'){
					$this->buildPinSerialFor($order_id, 'midtrans');
				}
			}else if ($explode[0] == 'shop'){
				$this->db->where('shop_orderid', $order_id);
				$shop = $this->db->get('tb_shop')->row();
				$update_status_shop['shop_status'] = $response_status;
				$update_status_shop['shop_deskripsi'] = $response_message;
				if ($response_status == 'success'){
					$update_status_shop['shop_shipping_status'] = ($shop->shop_pengambilan == 'kirim')? 'cetak' : '-' ;
					$update_status_shop['shop_success_date'] = date('Y-m-d H:i:s') ;

					foreach (json_decode($shop->shop_items) as $items){
						$this->db->join('tb_promo', 'promo_produkid = produk_id', 'left');
						$get_produk = $this->db->get_where('tb_produk', ['produk_id' => $items->id]);
						if ($get_produk->num_rows() > 0){
							$dataProduk = $get_produk->row();
							if ($dataProduk->produk_bonus == 'pinserial'){ 
								$its_promo = '';
								if (($dataProduk->promo_start <= date('Y-m-d H:i:s')) && ($dataProduk->promo_end >= date('Y-m-d H:i:s'))){
									$its_promo = $dataProduk->promo_promo;
								} 
								$paket = ($its_promo == 'MERDEKA')? '6' : '2';
								$this->createPinSerial($shop->shop_userid, $items->qty, 'Perusahaan', 'true', $order_id, $paket, 'no', $items->id, $shop->shop_id,$its_promo,'midtrans');
							}else if ($dataProduk->produk_bonus == 'tiket_basic'){
								$this->createTiket($shop->shop_userid, $items->qty, $items->tanggal_acara);
							}
						}
					}
				} 
				$this->db->where('shop_id', $shop->shop_id);
				$this->db->update('tb_shop', $update_status_shop);

			}else{ 
				$objectUpdate['generate_statuspembayaran'] = $response_status;
				$this->db->where('generate_idpembayaran', $order_id);
				$this->db->update('tb_pin', $objectUpdate);

				$this->checkFee($explode[1]);
			}
		}else{ // ini untuk orderan paket PIN,  
			$objectUpdate['orderpin_status'] = $response_status;
			$objectUpdate['orderpin_result'] = $response_message;
			$this->db->where('orderpin_order', $order_id);
			$this->db->update('tb_orderpin', $objectUpdate);

			if ($response_status == 'success'){
				$this->create_pin($order_id,'midtrans');
				// membuatkan PIN untuk USER yang sudah beli
			}
		}

		// Hapus Orderan yang di cancel user sebelum bayar
		$this->db->where('orderpin_created <=', date('Y-m-d H:i:s', strtotime('-3 day')));
		$this->db->where('orderpin_status', '-');
		$this->db->delete('tb_orderpin');
		// nothing to return, just set database is success or not
	}

	public function createPinOnly($secure_id='',$upline='',$posisi='',$creator='',$statuse='no_serial')
	{
		// cron job hapus PIN yang di posisi itu 
		$this->db->order_by('pin_id','desc');
		$pinakhir = $this->db->get('master_pin')->row()->pin_id;
		$randomm = random_int(10,15);
		$hasilpin = $pinakhir + $randomm;
		
		$serial = strtoupper('IWS'.random_string('alnum', 10));
		$create_pin = [
			'pin_id' => $hasilpin,
			'pin_serial' => $serial,
			'pin_memberid'	=> $secure_id,
			'pin_status'	=> $statuse,
			'pin_upline'	=> $upline,
			'pin_posisi'	=> $posisi,
			'pin_paket'		=> 0,
			'pin_sentto'	=> $secure_id,
			'pin_jenis'		=> 'CLAIM_50rb',
			'pin_buildby' => $creator
		];
		$this->db->insert('master_pin', $create_pin);
		if ($statuse == 'no_serial_active'){
			return $hasilpin;
		}
	}

	public function createPinSerial($id='', $jumlah = '1', $mode = 'Perusahaan', $sendNotif = 'false', $order = '0', $paket = '2', $leader = 'no',$produkid = '', $nomer_pembelian = '', $kode_promo = '', $buildBy = 'manual_payment')
	{
		for ($i=1; $i <= $jumlah; $i++) { 
			$fix = true;
			// if ($nomer_pembelian != ''){
			// 	$cek_shop = $this->db->get_where('tb_pin', ['generate_shop_id' => $nomer_pembelian]);
			// 	if ($cek_shop->num_rows() != 0){
			// 		$dapat_produk_sebelumnya = $cek_shop->row();
			// 		foreach ($cek_shop->result() as $dapat_produk_sebelumnya) {
			// 			if ($produkid != $dapat_produk_sebelumnya->generate_produkid){
			// 				$fix = true;
			// 			}else{
			// 				$fix = false;
			// 			}
			// 		}
			// 	}
			// }



			if ($fix){
				$generate_sn = strtoupper('IWS'.random_string('alnum', 10));
				$data_pin = [
					'generate_sn' 		=> $generate_sn,
					'generate_status' => 'pasif', 
					'generate_paket' 	=> $paket, 
					'generate_jenis' 	=> $mode, 
					'generate_leader' => $leader, 
					'generate_date' 	=> date('Y-m-d H:i:s'),
					'generate_order' 	=> $order,
					'generate_for' 		=> $id, // penentu ini milik siapa
					'generate_shop_id' => $nomer_pembelian,
					'generate_produkid' => $produkid,
					'generate_buildby' => $buildBy
				];

				$this->db->insert('tb_pin', $data_pin);

				if ($sendNotif == 'true'){
					$this->db->order_by('generate_id', 'desc');
					$this->db->limit(1);
					$this->db->where('generate_sn', $generate_sn);
					$get_lastPin = $this->db->get('tb_pin')->row();
				
					add_message($id, 'PIN & Serial Number Activation' , 'System has been sent PIN and Serial Number for activation, for detail bellow:<br>
						NOMOR PIN : IWS'.$get_lastPin->generate_id.'<br>
						SERIAL : '.strtoupper( $generate_sn ).'<br>
						JENIS PIN: 	'.strtoupper( $mode ).'
						', $get_lastPin->generate_id, 'pin');
				}
			}
		}
		
	}

	public function createTiket($id='',  $jumlah = '1', $tgl_acara = '')
	{
		for ($i=0; $i < $jumlah; $i++) { 
			$generate_sn = 'BT-'.strtoupper(random_string('alnum', 10));
			$tiket[$i] = [
				'tiket_sn' 			=> $generate_sn,
				'tiket_userid'	=> $id,
				'tiket_untuk'		=> 'Basic Training',
				'tiket_date'		=> date('Y-m-d H:i:s'),
				'tiket_valid'		=> 'valid',
				'tiket_when'		=> $tgl_acara

			];
			$pesan = 'Pembelian tiket berhasil, Anda dapat mengikuti program basic traning dengan jadwal yang telah dibuat oleh menejemen kami';
			add_message($id, 'Pembelian Tiket' , $pesan, $generate_sn, 'notif');
		}
		
		$this->db->insert_batch('tb_tiket', $tiket);
		
	}

	public function checkFee($pin){
		$get_pin = $this->db->get_where('tb_pin', ['generate_id' => $pin]);
		if ($get_pin->num_rows() > 0){
			$dataPin = $get_pin->row();
			$this->db->join('tb_paketpin', 'orderpin_paket = paketpin_id', 'left');
			$getOrder = $this->db->get_where('tb_orderpin', ['orderpin_order' => $dataPin->generate_order]);
			$dataFetchOrder = $getOrder->row();

			$getPinLunas = $this->db->get_where('tb_pin', ['generate_order' => $dataPin->generate_order, 'generate_statuspembayaran' => 'success'])->num_rows();

			if ($getPinLunas == $dataFetchOrder->orderpin_jumlah){
				$fee = $dataFetchOrder->paketpin_fee;
				$userid = $dataFetchOrder->orderpin_userid;
				$this->load->model('bonusmodel');
				$this->bonusmodel->add($userid, 'FEE STOCKIS', $fee);
			}
		}
	}

	public function buildPinSerialFor($order_id='', $buildBy = 'manual_payment')
	{
		$cek = $this->db->get_where('tb_orderpin', ['orderpin_order' => $order_id])->row();
		$phone = $cek->orderpin_tlf;
		$email = $cek->orderpin_email;
		// Create Pin
		$sn = strtoupper('IWS'.random_string('alnum', 10));
		$this->db->insert('tb_pin', 
			[
				'generate_sn' 		=> $sn, 
				'generate_status' => 'pasif', 
				'generate_paket' 	=> 2,
				'generate_jenis' 	=> 'Perusahaan', 
				'generate_leader' => 'no', 
				'generate_date' 	=> date('Y-m-d H:i:s'),
				'generate_expired' 	=> date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s') . ' +1 day')),
				'generate_buildby' => $buildBy,
			]
		);
		$this->db->order_by('generate_date', 'desc');
		$pin = $this->db->get_where('tb_pin', ['generate_sn' => $sn])->row();
		$this->load->model('smsmodel');
		$this->smsmodel->sms_beli_pin($order_id, $pin->generate_id, $pin->generate_sn, $phone);
		$message = 'Dear Registran,<br><br>
				Terima kasih telah membeli PIN dan Serial di PT. Indonesia Wijaya Sejahtera Global Asia<br>
				Berikut data Anda: <br><br>
				PIN : IWS'.$pin->generate_id.'<br>
				Serial : '.$pin->generate_sn.' <br>

				Mohon simpan data tersebut dengan baik dan jangan sampai hilang, karena dibutuhan untuk kebutuhan virtual office Anda.<br><br>

				Silahkan melakukan registrasi data Anda di laman <a href="'.base_url('register').'">BERIKUT</a>.<br><br>

				Salam Hangat,<br>
				TIM IWS UNITED<br>
			';
		$this->mainmodel->kirimEmail($email, 'Pembelian PIN & Serial', $message);
	}
	
	

	public function error(){
		$return['status'] = false;
		$return['type'] = 'error';
		$return['message'] = 'Maaf kami sedang mengalami trouble dengan akses pihak ketiga';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		return $return;
	}

	private function create_pin($no_order = '2-0000002-1576062134', $buildBy = 'manual_payment'){
		$get_order = $this->db->get_where('tb_orderpin', ['orderpin_order' => $no_order]);
		if ($get_order->num_rows() > 0){
			$data_order = $get_order->row();

			$exp = explode('-', $no_order);

			for ($i=1; $i <= $data_order->orderpin_jumlah ; $i++) { 
					$data_pin[$i] = [
						'generate_sn' 		=> strtoupper('IWS'.random_string('alnum', 10)), 
						'generate_status' => 'pasif', 
						'generate_paket' 	=> '2', // semua dijadikan paket Baru
						'generate_jenis' 	=> 'Stockis', 
						'generate_leader' => 'no', 
						'generate_date' 	=> date('Y-m-d H:i:s'),
						'generate_order' 	=> $no_order,
						'generate_for' 		=> $exp[0], // penentu ini milik siapa
						'generate_buildby' => $buildBy
					];
			}
			$this->db->insert_batch('tb_pin', $data_pin);
		}else{
			redirect('404_override','refresh');
		}
	}
	
	public function getSnapPin(){
		require_once('Midtrans.php');

		\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;

		\Midtrans\Config::$isSanitized = true;
		\Midtrans\Config::$is3ds = true;

		$get = $this->db->get_where('tb_pin', ['generate_order' => get('id_order')]);
		if ($get->num_rows() > 0){
			$data = $get->row();

			$jumlah = 1;
			$harga  = 1500000;
			$userdata = userdata();
			$nomer_order = 'PIN-'.get('id_pin');
			$object = [
				'generate_idpembayaran' 	=> $nomer_order,
				'generate_datepembayaran' => date('Y-m-d H:i:s'),
				'generate_statuspembayaran' => '-',
			];
			$this->db->where('generate_id', get('id_pin'));
			$this->db->update('tb_pin', $object);
			$transaction = array(
		    'transaction_details' => array(
	        'order_id' 			=> $nomer_order,
	        'gross_amount' 	=> $harga,
	        'email' 				=> $userdata->email,
	      ),
		    'customer_details' => array(
			    'first_name' 		=> $userdata->nama,
			    'last_name' 		=> "IWS UNITED",
			    'email' 				=> $userdata->email,
			    'phone' 				=> $userdata->tlf,
			    'billing_address' => array(
			      'first_name' 		=> $userdata->nama,
			      'last_name' 		=> "IWS UNITED",
			      'email' 				=> $userdata->email,
			      'phone' 				=> $userdata->tlf,
			      'address' 			=> $userdata->alamat,
			      'city' 					=> $userdata->kota,
			      'postal_code' 	=> $userdata->kodepos,
			      'country_code' 	=> "IDN"
			    ),
			    'shipping_address' 	=> array(
			      'first_name' 			=> $userdata->nama,
			      'last_name' 			=> "IWS UNITED",
			      'email' 					=> $userdata->email,
			      'phone' 					=> $userdata->tlf,
			      'address' 				=> $userdata->alamat,
			      'city' 						=> $userdata->kota,
			      'postal_code' 		=> $userdata->kodepos,
			      'country_code' 		=> "IDN"
			    )
			  ),
	    );
			$snapToken['csrf_data'] = $this->security->get_csrf_hash();
			$snapToken['snap'] = \Midtrans\Snap::getSnapToken($transaction);
			$snapToken['status'] = true;
			return $snapToken;
		}else{
			$return['csrf_data'] = $this->security->get_csrf_hash();
			$return['status'] = 'false';
			return $return;
		}
		
	}

	public function handlingPin(){
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$dataResult = get('result_data');

		if (get('status') == 'success'){
			$return['type'] = 'success';
			$return['message'] = 'Pembayaran Anda success';
		}else if (get('status') == 'pending'){
			$return['type'] = 'warning';
			$return['message'] = 'Pembayaran Anda masih pending, System kami akan mengecek secara otomatis max 24 Jam';
		}else {
			$return['type'] = 'error';
			$return['message'] = 'Pembayaran Anda gagal, cek kembali pembayaran yang Anda gunakan';
		} 

		$objectUpdate['generate_statuspembayaran'] = get('status');
		$objectUpdate['generate_datepembayaran'] = date('Y-m-d H:i:s'); 
		// ubah status orderan user

		$this->db->where('generate_idpembayaran', $dataResult['order_id']);
		$this->db->update('tb_pin', $objectUpdate);
	
		return $return;
	}	

	public function konfirmasi_pembayaran()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$config['upload_path'] = './assets/uploads/confirm/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$config['max_size']  = '1000';
		$config['max_width']  = '5000';
		$config['max_height']  = '5000';
		
		$this->load->library('upload', $config);
		
		if ( ! $this->upload->do_upload() ){
			$return['status'] = false;
			$return['message'] = $this->upload->display_errors();
		}else{
			
			$upload_data 	=  $this->upload->data();
			$config['image_library']    =   'gd2';
			$config['source_image']     =   $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/confirm/'. $upload_data['file_name'];
			$config['create_thumb']     =   false;
			$config['maintain_ratio']   =   TRUE;
			$config['quality']          =   '80%';
			$config['width']            =   600;
			$config['new_image']        =   $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/confirm/'. $upload_data['file_name'];
			$this->load->library('image_lib', $config);
			$this->image_lib->resize();

			if (post('data_page') == 'dp_pin'){

				$return['message'] = 'Konfirmasi pembelian berhasil disimpan';
				$return['type'] = 'success';
				$this->db->update('tb_orderpin', array('orderpin_status' => 'process','orderpin_image' => $upload_data['file_name'], 'orderpin_paydate' => date('Y-m-d', strtotime(post('tanggal')))), array('orderpin_id' => post('data_id')) );
				add_message('0', 'Konfirmasi Pembayaran DP Stockis','Member melakukan konfirmasi Pembayaran DP Stockis , cek <a href="'.base_url('administrator/page/pembelian_stockis').'">disini</a>', post('data_id'), 'notif_stockis');

			}else{
				$get = $this->db->get_where('tb_pin', ['generate_id' => post('data_id')]);
				if ($get->num_rows() > 0){
					$data = $get->row();

					$jumlah = 1;
					$harga  = 1500000;
					$userdata = userdata();
					$nomer_order = 'PIN-'.post('data_id');
					$object = [
						'generate_idpembayaran' 	=> $nomer_order,
						'generate_datepembayaran' => date('Y-m-d H:i:s'),
						'generate_statuspembayaran' => 'pending',
						'generate_model' => 'manual',
						'generate_image' => $upload_data['file_name']
					];
					$this->db->where('generate_id', post('data_id'));
					$this->db->update('tb_pin', $object);

					$return['message'] = 'Konfirmasi pembelian berhasil disimpan';
					$return['type'] = 'success';
					
					add_message('0', 'Konfirmasi Pelunasan PIN','Member melakukan konfirmasi pelunasan PIN, cek <a href="'.base_url('administrator/page/pembelian_pin').'">disini</a>', $nomer_order, 'notif_stockis');
				}else{
					$return['message'] = 'Konfirmasi pembelian gagal';
					$return['type'] = 'error';
				}

			}
		}
	
		return $return;
	}
	
}

/* End of file paymentmodel.php */
/* Location: ./application/models/paymentmodel.php */