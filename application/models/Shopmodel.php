<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Shopmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function buyItem()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$produk = '';

		// Verifikasi KTP ditunda dulu
		/*if (!is_verified()){
			if ((verified_status() == '-') || (verified_status() == 'failed')){
				$return['status'] = false;
				$return['message'] = 'Silahkan mengkonfimasi data KTP Anda di halaman Beranda. Setelah upload Anda dapat langsung melakukan pembelian kembali. Terima Kasih';
			}
		}*/

		// cek apakah ada pembelian barang rsp
		$isi_cart = $this->cart->contents();
	  foreach ($isi_cart as $key) {
	    if ($key['type'] == 'rsp'){
	      $return['status'] = false;
				$return['message'] = 'Anda tidak dapat melakukan pembelian ini. Mohon kosongkan keranjang belanja Anda terlebih dahulu. 1 Keranjang belanja untuk 1 Model pembelian';
	    } 
	  }

		$this->db->join('master_promo', 'promo_produkid = produk_id', 'left');
		$getProduk = $this->db->get_where('master_produk', ['produk_id' => get('produkId')]);
		if ($getProduk->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'Produk Tidak ditemukan';
		}else{
			$produk = $getProduk->row();
			if ($produk->produk_maxbuy != '0'){
				foreach ($this->cart->contents() as $items){
					if ($items['id'] == $produk->produk_id){
						if ($items['qty'] >= $produk->produk_maxbuy){
							$return['status'] = false;
							$return['message'] = 'Maximal pembelian hanya '.$produk->produk_maxbuy;
						}
					}
				}
			}

			foreach ($this->cart->contents() as $caripaket){
				if (isset($caripaket['paket'])){
					if ($caripaket['paket'] != ''){
						$return['status'] = false;
						$return['message'] = 'Hanya bisa membeli 1 jenis paket join saja.';
					}
				}
			}

			$getStock = $produk->produk_stock;
	    
	    if ($getStock < 1){
	    	$return['status'] = false;
				$return['message'] = 'Maaf Stock limit';
	    }
	  
		}
		if ($return['status']){
			$promo = '';
			if (($produk->promo_start <= date('Y-m-d H:i:s')) && ($produk->promo_end >= date('Y-m-d H:i:s'))){
				$promo = $produk->promo_promo;
			}

			$data = array(
        'id'      			=> $produk->produk_id,
        'qty'     			=> 1,
        'price'   			=> $produk->produk_price,
        'name'    			=> $produk->produk_name,
        'type'      		=> $produk->produk_type,
        'options'				=> ['image' => $produk->produk_image],
        'maxbuy' 				=> $produk->produk_maxbuy,
        'promo' 				=> $promo,
        'diskon' 				=> $produk->produk_discount, 
        'weight' 				=> $produk->produk_weight,
        'tanggal_acara' => $produk->produk_date_acara,
        'bv'						=> $produk->produk_bv,
        'paket'					=> $produk->produk_paket,
        'rsp'						=> $produk->produk_rsp,
        'shipping'      => $produk->produk_shipping,
        'join_amount' 	=> $produk->produk_join_amount,
        'ro_point' 			=> $produk->produk_point,
			);

			$this->cart->insert($data);

			$return['type'] = 'success';
			$return['message'] = 'Produk ditambahkan ke keranjang';
		}

		return $return;
	}

	public function change_item()
	{
		$return['status'] = true;
		$return['type'] = 'warning';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$qty = $this->cart->get_item(get('rowID'))['qty'];
		$produk = $this->db->get_where('master_produk', ['produk_id' => $this->cart->get_item(get('rowID'))['id']])->row();
		$getStock = $produk->produk_stock;

		$new_qty = 0;
		if (get('option') == 'plus'){
			if ($produk->produk_maxbuy){
				if ($qty >= $produk->produk_maxbuy){
					$return['status'] = false;
					$return['message'] = 'Maximal pembelian hanya '.$produk->produk_maxbuy;
					$new_qty = $produk->produk_maxbuy;
				}else{
					$new_qty = $qty + 1;
				}
			}else{
				if ($qty < $getStock){
					$new_qty = $qty + 1;
				}else{
					$return['status'] = false;
					$return['message'] = 'Maaf stok kami terbatas'; 
				}
			}
		}else{
			if ($qty > 1){
				$new_qty = $qty - 1;
			}else{
				$return['status'] = false;
				$return['message'] = 'Maaf, tidak boleh kurang dari 1';
			}
		}

		if ($return['status']){
			$data = array(
        'rowid'  => get('rowID'),
        'qty'    => $new_qty,
			);

			$this->cart->update($data);
		}
	
		return $return;
	}

	public function deleteItem()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';

			$this->cart->remove(get('rowID'));
		}
	
		return $return;
	}

	public function checkout($value='')
	{
		$return['status'] = true;
		$return['message'] = '';
		$return['type'] = 'error';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$harga  = $this->cart->total();
		$userdata = userdata();
		$penerima  = $userdata->member_nama;
		$alamat    = $userdata->member_alamat;
		$provinsi  = $userdata->member_provinsi;
		$kota      = $userdata->member_kota;
		$kecamatan = $userdata->member_kecamatan;
		$kodepos   = $userdata->member_kodepost;
		$email     = $userdata->member_email;
		if (count(explode('+62', $userdata->member_telf)) > 1){
			$telp = explode('+62', $userdata->member_telf)[1];
		}else{
			$telp = explode('+62', $userdata->member_telf)[0];
		}

		//cek apakah member sudah melakukan pembelian untuk aktivasi
		$secureid = secureid();
		if ($userdata->secure_serial == 'no_serial'){
			$this->db->where('sale_secureid', $secureid);
			$this->db->where('sale_status !=', 'batal');
			$cek_sale = $this->db->get('master_sale');
			if ($cek_sale->num_rows() > 0){
				$return['status'] = false;
				$return['message'] = 'Anda sudah melakukan pembelian untuk aktivasi akun, silahkan menunggu konfirmasi Admin apabila Anda sudah melakukan pembayaran, namun apabila Anda ingin mengubah data pembelian, silahkan untuk melakukan pembatalan pembelian sebelumnya dan lakukan pembelian ulang. Terima Kasih';
			}
		}

		if (post('pengiriman') == 2){

			$this->form_validation->set_rules('kurir', 'Kurir', 'trim|required');
			$this->form_validation->set_rules('service', 'Service Kurir', 'trim|required');
			$this->form_validation->set_rules('hasil_ongkir', 'Jasa Pengiriman', 'trim|required');
			if ($this->form_validation->run() == FALSE) {
				$return['status'] = false;
				$return['message'] = validation_errors(' ',' <br>');
			}
			$alamat_pengiriman = $alamat;
		}else if (post('pengiriman') == 3){

			$this->form_validation->set_rules('penerima', 'Nama Penerima', 'trim|required');
			$this->form_validation->set_rules('kodepos', 'Kode Pos', 'trim|required');
			$this->form_validation->set_rules('email', 'E-Mail', 'trim|required');
			$this->form_validation->set_rules('telp', 'No. Telefon', 'trim|required');
			$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
			$this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required');
			$this->form_validation->set_rules('kota', 'Kota / Kabupaten', 'trim|required');
			$this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|required');
			$this->form_validation->set_rules('kurir', 'Kurir', 'trim|required');
			$this->form_validation->set_rules('penanganan', 'penanganan', 'trim|required');
			$this->form_validation->set_rules('service', 'Service Kurir', 'trim|required');
			$this->form_validation->set_rules('hasil_ongkir', 'Jasa Pengiriman', 'trim|required');
			if ($this->form_validation->run() == FALSE) {
				$return['status'] = false;
				$return['message'] = validation_errors(' ',' <br>');
			}
		}else{
			$alamat_pengiriman = 'DIAMBIL KE KANTOR PUSAT';
		}

		if ($harga <= 1){
			$return['status'] = false;
			$return['message'] = 'Silahkan memilih item belanja Anda';
		}

		$hasil_ongkir = post('hasil_ongkir');
		$diskonnnn = 0;
		$kode_voucher = '';

		if (post('voucher')){
			$cek_vouchrt = $this->check_voucher(post('voucher'),post('pengiriman'));
			if ($cek_vouchrt['status'] == 0){
				$return['status'] = false;
				$return['message'] = 'Kode Voucher Tidak Valid';
			}else if ((post('kurir') != 'jne') && ( strtolower(post('voucher')) == 'pakaijne' )){
				$return['status'] = false;
				$return['message'] = 'Kode Voucher Tidak Valid, Silahkan gunakan JNE sebagai mitra pengiriman untuk menikmati potongan ongkir';	
			}else{
				// cek jam penggunaan
				if ( (date('H:i:s') < date('H:i:s', strtotime('05:00:00'))) || (date('H:i:s') > date('H:i:s', strtotime('12:00:00')))){
					$return['status'] = false;
					$return['message'] = 'Kode Voucher hanya berlaku diantara jam 5 pagi hingga jam 12 siang saja.';	
				}else{
					$this->update_voucher(post('voucher'));
					if ($cek_vouchrt['type'] == 'free_ongkir'){
						$hasil_ongkirx = $hasil_ongkir - $cek_vouchrt['value'];
						$hasil_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
						$diskonnnn = $cek_vouchrt['value'];
					}else if ($cek_vouchrt['type'] == 'minus_sale'){
						$harga = $harga - $cek_vouchrt['value'];
						$diskonnnn = $cek_vouchrt['value'];
					}
					$kode_voucher = post('voucher');
				}
			}
		}

		if ($return['status']){

      if ($userdata->secure_registered == 'F'){
      	$produk2 = $this->db->get_where('master_produk', ['produk_id' == '0'])->row();
      	$data = array(
	        'id'      			=> $produk2->produk_id,
	        'qty'     			=> 1,
	        'price'   			=> $produk2->produk_price,
	        'name'    			=> $produk2->produk_name,
	        'type'      		=> $produk2->produk_type,
	        'options'				=> ['image' => $produk2->produk_image],
	        'maxbuy' 				=> $produk2->produk_maxbuy,
	        'promo' 				=> '',
	        'diskon' 				=> $produk2->produk_discount, 
	        'weight' 				=> $produk2->produk_weight,
	        'tanggal_acara' => $produk2->produk_date_acara,
	        'bv'						=> $produk2->produk_bv,
	        'paket'					=> $produk2->produk_paket,
	        'rsp'						=> $produk2->produk_rsp,
	        'shipping'      => $produk2->produk_shipping,
	        'join_amount' 	=> $produk2->produk_join_amount,
	        'ro_point' 			=> $produk2->produk_point,
				);

				$this->cart->insert($data);
				$harga += $produk2->produk_price;
      }

			$isi_cart = $this->cart->contents();
			$object['sale_type'] 			= '';
		  foreach ($isi_cart as $key) {
		    if ($key['type'] == 'rsp'){
		      $object['sale_type'] 			= 'RSP';
		    } 
		  }

			$now = strtotime("now");
			$nomer_order = 'shop-'.$secureid.$now;
			$pengiriman = (post('pengiriman') == 1)? 'ambil' : 'kirim';

			$object['sale_orderid'] 			= $nomer_order;
			$object['sale_secureid'] 			= $secureid;
			$object['sale_pengiriman'] 		= $pengiriman;
			$object['sale_price'] 				= $harga;
			$object['sale_voucher']				= $kode_voucher; 
			$object['sale_notes']					= post('deskripsi');
			$object['sale_image']					= 'white.png';
			$object['sale_method']				= 'manual';
			$object['sale_datapembelian'] = json_encode($this->cart->contents());
			$object['sale_datelimit'] 		= date('Y-m-d H:i:s', strtotime("+4 Hours"));
			$object['sale_discount']			= $diskonnnn; 
			$object['sale_checkoutby']		= 'web';
			if (post('pengiriman') == 2){

				$sale_datamember['member_name']  			= $penerima;
				$sale_datamember['member_alamat']  		= $alamat;
				$sale_datamember['member_email'] 			= strtolower($email);
				$sale_datamember['member_telf'] 			= ltrim($telp, '0');
				$sale_datamember['member_kota']  			= $kota;
				$sale_datamember['member_kecamatan']  = $kecamatan;
				$sale_datamember['member_provinsi']		= $provinsi;
				$sale_datamember['member_pos']				= $kodepos;

				$sale_datapengiriman['kirim_kurir']   = post('kurir');
				$sale_datapengiriman['kirim_service'] = explode('-', post('service'))[0];

				$object['sale_datamember'] 			= json_encode($sale_datamember);
				$object['sale_datapengiriman'] 	= json_encode($sale_datapengiriman);
				$object['sale_ongkir']					= $hasil_ongkir;
			}else if (post('pengiriman') == 3){

				$sale_datamember['member_name']  			= post('penerima');
				$sale_datamember['member_alamat']  		= post('alamat');
				$sale_datamember['member_email'] 			= strtolower(post('email'));
				$sale_datamember['member_telf'] 			= ltrim(post('telp'), '0');
				$sale_datamember['member_kota']  			= post('kota');
				$sale_datamember['member_kecamatan']  = post('kecamatan');
				$sale_datamember['member_provinsi']		= post('provinsi');
				$sale_datamember['member_pos']				= post('kodepos');

				$sale_datapengiriman['kirim_kurir']   = post('kurir');
				$sale_datapengiriman['kirim_service'] = explode('-', post('service'))[0];

				$sale_databiayalain['biaya_asuransi'] = post('asuransi');
				$sale_databiayalain['biaya_bublewrap'] = post('bublewrap');
				$sale_databiayalain['biaya_penanganan'] = post('penanganan');


				$object['sale_datamember'] 			= json_encode($sale_datamember);
				$object['sale_datapengiriman'] 	= json_encode($sale_datapengiriman);
				$object['sale_databiayalain'] 	= json_encode($sale_databiayalain);
				$object['sale_ongkir']					= $hasil_ongkir;
				$object['sale_biayalain']				= post('asuransi') + post('bublewrap') + post('penanganan');
			}else{
				$object['sale_datamember'] 			= '';
				$object['sale_datapengiriman'] 	= '';
				$object['sale_ongkir']					= '0';
				$object['sale_biayalain']				= '0';
			}
		
			$this->db->insert('master_sale', $object);

			$return['csrf_data'] = $this->security->get_csrf_hash(); 
			$return['type'] = 'success';

			$return['orderid'] = $nomer_order;
			$this->cart->destroy();
		}
	
		return $return;
	}

	public function update_keranjang($value='')
	{
		$object['sale_method']				= 'manual';
		
		$this->db->where('sale_orderid', post('orderid'));
		$this->db->update('master_sale', $object);

		$return['status'] = true;
		$return['orderid'] = post('orderid');
		return $return;
	}

	public function voucher_name($name='')
	{
		if ($name == 'free_ongkir'){
			$ret = 'Potongan Ongkir';
		}else if ($name == 'minus_sale'){
			$ret = 'Potongan Harga';
		}else{
			$ret = '';
		}

		return $ret;
	}

	public function update_voucher($voucher='')
	{
		$this->db->where('voucher_code', $voucher);
		$get = $this->db->get('master_voucher')->row();
		if ($get->voucher_amount != 1){
			$upt['voucher_amount'] = $get->voucher_amount - 1;
		}else{
			$upt['voucher_status'] = 'F';
		}
		$this->db->where('voucher_code', $voucher);
		$cek = $this->db->update('master_voucher', $upt);
	}


	public function check_voucher($voucher = '', $mode = '')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$vouchers = ($voucher != '')? $voucher : get('code');
		$this->db->where('voucher_code', $vouchers);
		$this->db->where('voucher_status', 'T');
		$this->db->where('voucher_datelimit >=', date('Y-m-d H:i:s'));
		$cek = $this->db->get('master_voucher');
		
		if ($cek->num_rows() == 0){
			$return['message'] = '0';
			$return['value'] = 0;
			$return['text'] = '';
			$return['type'] = '';
			$return['status'] = false;
		}else{
			$voucher = $cek->row();
			if ($voucher->voucher_type == 'free_ongkir'){
				$modes = ($mode != '')? $mode : get('model_kirim');
				if ($modes != 2){
					$return['status'] = false;
					$return['message'] = '0';
					$return['value'] = 0;
					$return['type'] = '';
					$return['text'] = '';
				}
			}
			$return['message'] = '-'.uang($voucher->voucher_value).',00';
			$return['value'] = $voucher->voucher_value;
			$return['text'] = $this->voucher_name($voucher->voucher_type);
			$return['type'] = $voucher->voucher_type;
			$return['status'] = true;
			
		}
		
	
		return $return;
	}

	public function user_confirm()
	{
		$userdata = userdata();
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		$this->form_validation->set_rules('tanggal', 'Tanggal Pembayaran', 'trim|required');
		$this->form_validation->set_rules('hp_sponsor', 'Nomor HP Upline/Leader', 'trim|required');
		$this->form_validation->set_rules('rekening', 'Nomor Rekening Pembayaran', 'trim|required');
		if ($this->form_validation->run() == FALSE) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		$config['upload_path'] = './assets/uploads/confirm/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$config['max_size']  = '1000';
		$config['max_width']  = '5000';
		$config['max_height']  = '5000';
		$new_name = post('sale_id').'_'.time().'_'.$_FILES["userfile"]['name'];
		$config['file_name'] = $new_name;
		
		$this->load->library('upload', $config);
		if ( ! $this->upload->do_upload() ){
			$return['message'] = $this->upload->display_errors();
			$return['status'] = false;
		}

		if ($return['status']){
				
			$upload_data 	=  $this->upload->data();
			$image = $upload_data['file_name'];
			$update['sale_image'] = $image;
			
				
			$update['sale_rekening'] = post('rekening');
			$update['sale_nomerhp'] = post('hp_sponsor');
			$update['sale_status'] = 'proses';
			$update['sale_datetrf'] = date('Y-m-d', strtotime(post('tanggal')));
			$this->db->where('sale_id', post('sale_id'));
			$this->db->update('master_sale', $update);
			
			$return['message'] = 'Konfirmasi pembelian berhasil disimpan';
			$return['type'] = 'success';

			//add_message('0', 'Konfirmasi Pembelian Produk','Member melakukan konfirmasi pembelian produk <a href="'.base_url('adminpage/sale_produk?sale_status=proses').'">disini</a>', post('sale_id'), 'notif_pembelian');
			$this->db->join('master_payment', 'sale_payment = payment_id', 'left');
			$getShop = $this->db->get_where('master_sale', ['sale_id' => post('sale_id')])->row();
			$sale_price = $getShop->sale_price;
	    $sale_ongkir = $getShop->sale_ongkir;
	    $sale_discount = $getShop->sale_discount;
	    $sale_biayalain = $getShop->sale_biayalain;
			$shop_total = $sale_price + $sale_ongkir + $sale_biayalain - $sale_discount ;
			
			$data_email['content'] = 'confirm';
			$data_email['additional']['confirm_image'] = $image;
			$data_email['additional']['confirm_pin'] = $userdata->secure_username;
			$data_email['additional']['confirm_nama'] = $userdata->member_nama;
			$data_email['additional']['confirm_shopid'] = post('sale_id');
			$data_email['additional']['confirm_rekening'] = post('rekening');
			$data_email['additional']['confirm_total'] = $shop_total;
			// $this->mainmodel->send_email(option('email_server'), 'KONFIRMASI PEMBAYARAN', $this->load->view('app_email', $data_email, TRUE));

			$wa_mess = "*KONFIRMASI PEMBELIAN* \n". $userdata->secure_username.', ';
			$wa_mess .= $userdata->member_nama.', ';
			$nama_kota = $userdata->member_kota;
			if ($userdata->member_kota > 0){
				$get_ko = $this->db->get_where('master_city', ['city_id' => $userdata->member_kota]);
				if ($get_ko->num_rows() > 0){
					$nama_kota = $get_ko->row()->city_name;
				}else{
					$nama_kota = 'kosong';
				}
			}
			$wa_mess .= $nama_kota.', ';
			$wa_mess .= 'wa.me/62'.$userdata->member_wa.', ';
			$wa_mess .= $getShop->sale_orderid.', ';
			$wa_mess .= date('d/m/Y', strtotime($userdata->member_tanggal_join)).', ';
			$barang_yang_dibeli = '';
			$nomer_barang = 0;
			foreach (json_decode($getShop->sale_datapembelian) as $barang) {
				$barang_yang_dibeli .= ($nomer_barang > 0)? ' | ' : '';
				$barang_yang_dibeli .= $barang->name.' Jml '.$barang->qty.' Pcs';
				$nomer_barang++;
			}
			$wa_mess .= $barang_yang_dibeli.', ';
			$wa_mess .= humanize($getShop->sale_method).' '.$getShop->payment_name.', ';
			$wa_mess .= humanize($getShop->sale_pengiriman);
			if ($getShop->sale_datapengiriman != ''){
				$kurir = json_decode($getShop->sale_datapengiriman);
      	$wa_mess .= ' '.strtoupper($kurir->kirim_kurir);
			}

			$this->whatsapp->send(option('wa_server'), $wa_mess);

			$text = 'User '.$userdata->secure_username.' Melakukan konfirmasi Pembayaran dengan sale id : '.$getShop->sale_orderid;
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text,'admin'); // Kirim notif ke WEB
			$this->androidmodel->sendPushAdmin('token_admin', $text, 'admin'); // Kirim ke notif APP Baru
			makeNotif($text,'1','2','adminpage/sale_produk'); // Notif Ke admin
			// Cek Member Baru Atau Bukan
			$this->db->where('secure_id', secureid());
			$secure_ = $this->db->get('master_secure')->row();

			$this->db->limit(1);
			$this->db->order_by('register_id', 'desc');
			$this->db->where('register_upline', $secure_->secure_upline);
			$this->db->where('register_posisi', $secure_->secure_posisi);
			$cek_regis = $this->db->get('master_register');
			if ($cek_regis->num_rows() > 0){
				// Member Baru
				$data_regis = $cek_regis->row();
				$upd['register_end'] = date('Y-m-d H:i:s', strtotime('+12 Hours'));
				$this->db->where('register_id', $data_regis->register_id);
				$this->db->update('master_register', $upd);
			}
		}
	
		return $return;
	}

	public function konfirm_terima($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$object['sale_statuskurir'] = 'sukses';
			$object['sale_status'] = 'sukses';
			$this->db->where('sale_id', post('sale_id'));
			$this->db->update('master_sale', $object);
		}
	
		return $return;
	}

	public function batal_beli($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$object['sale_status'] = 'batal';
			$this->db->where('sale_id', post('sale_id'));
			$this->db->update('master_sale', $object);
		}
	
		return $return;
	}


}

/* End of file  */
/* Location: ./application/models/ */
