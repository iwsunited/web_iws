<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Paymentapi extends CI_Controller {

	public $sandbox_url_bni = 'https://apibeta.bni-ecollection.com/';
	public $sandbox_CID_bni = '16003';
	public $sandbox_secret_bni = 'db07e1e477f4f54035783b55ae6ceb51';

	// Production
	public $url_bni = 'https://api.bni-ecollection.com/';
	public $cid_bni = '58596';
	public $secret_bni = '0f2c9e6a5b267fc07d59f50bd8810dc1';

	public function __construct()
	{
		parent::__construct();
		$this->load->library('whatsapp');
	}

	public function change_method($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';
			$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
			$this->db->join('master_member', 'member_id = secure_member_id', 'left');
			$sale = $this->db->get_where('master_sale', ['sale_orderid' => post('orderid')])->row();

			if ($sale->sale_payment == '1'){
				$this->BNI_UPDATE_VA(post('orderid'));
			}
			$this->db->where('sale_orderid', post('orderid'));
			$this->db->update('master_sale', ['sale_payment' => '','sale_method' => 'otomatis']);
		}
	
		echo json_encode($return);
	}

	public function change_method_topup($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$id = (post('topup_id') == '')? post('trx_id') : post('topup_id');

		if ($return['status']){
			$return['type'] = 'success';
			$this->db->join('master_secure', 'secure_id = topup_userid', 'left');
			$this->db->join('master_member', 'member_id = secure_member_id', 'left');
			$topup = $this->db->get_where('master_topup', ['topup_trxid' => $id])->row();
			$explod = str_replace('IWS', '98', $topup->secure_username);
			if ($topup->topup_paymentid == '1'){
				$this->BNI_UPDATE_VA($id);
			}
			$this->db->where('topup_trxid', $id);
			$this->db->update('master_topup', ['topup_paymentid' => '2']);
			$return['amount'] = uang($topup->topup_amount+1000);
		}
	
		echo json_encode($return);
	}

	public function change_method_invite($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$return['type'] = 'success';
			$this->db->order_by('undangan_id', 'desc');
			$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
		  $this->db->join('master_payment', 'payment_id = undangan_payment', 'left');
		  $invite = $this->db->get_where('master_undangan', ['undangan_code' => post('code')])->row();

			if ($invite->undangan_payment == '1'){
				$this->BNI_UPDATE_VA(post('code'));
			}
			$this->db->where('undangan_code', post('code'));
			$this->db->update('master_undangan', ['undangan_payment' => '', 'undangan_paymentmode' => 'o']);
		}
	
		echo json_encode($return);
	}

	public function change_method_regis($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$return['type'] = 'success';
			$this->db->where('formregis_secureid', post('secureid'));
			$this->db->delete('master_formregis');
		}
	
		echo json_encode($return);
	}

	public function choose($value='')
	{
		$this->db->order_by('sale_id', 'desc');
		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$sale = $this->db->get_where('master_sale', ['sale_orderid' => post('orderid')])->row();
		$date_limit = date('H:i:s', strtotime("+3 Hours"));
		$data['status'] = true;
		$text_wa = 'Hallo, *'.$sale->member_nama.'* ('.$sale->secure_username.')';
		$text_wa .= "\nSilahkan lakukan pembayaran Anda melalui Portal pilihan Anda untuk menyelesaikan pembelian dengan Shop Order *".$sale->sale_orderid."*.\n";

		// cek limit pembayaran
		if (date('Y-m-d H:i:s') > $sale->sale_datelimit) {
			$data['status'] = false;
			$data['message'] = 'Anda tidak memproses pembelian ini. Karena waktu pembayaran sudah habis, silahkan lakukan pembelian ulang';
			$object_upd['sale_status'] = 'batal';
			$this->db->where('sale_orderid', post('orderid'));
			$this->db->update('master_sale', $object_upd);
		}else{

			$this->db->where('payment_id', post('payment'));
			$payment = $this->db->get('master_payment')->row();

			$sale_price = $sale->sale_price;
    	$sale_ongkir = $sale->sale_ongkir;

			if ($sale->sale_discount != 0){
        $this->db->where('voucher_code', $sale->sale_voucher);
        $this->db->where('voucher_status', 'T');
        $voucher = $this->db->get('master_voucher')->row();
        if ($voucher->voucher_type == 'free_ongkir'){
          $hasil_ongkirx = $sale_ongkir - $sale->sale_discount;
          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
        }else if ($voucher->voucher_type == 'minus_sale'){
          $sale_price = $sale_price - $sale->sale_discount;
        }
      }

			$harga_total = $sale_price+$sale_ongkir+$sale->sale_biayalain;
			$data['price'] = uang($harga_total);
			$data['date_limit'] = date('H:i:s', strtotime($sale->sale_datelimit));
			$data['bank'] = base_url('assets/uploads/payment/'.$payment->payment_icon);

			if ($payment->payment_mode == 'o'){
				$data['mode'] = 'mode_va';
				if (post('payment') == '1'){
					$nomer_va_bni = sprintf("%08d", $sale->sale_id);
					if ($this->BNI_CREATE_VA($nomer_va_bni, $sale->member_nama, $harga_total, post('orderid'))){
						$decode = json_decode($payment->payment_code);
						$nomer_vaaaa = $decode->no.''.sprintf("%08d", $sale->sale_id);
						$data['nomer_va'] = $nomer_vaaaa;
						$data['status'] = true;
						$text_wa .= "\nNomer BNI VA : *".$nomer_vaaaa.'*. Segera lakukan pembayaran sebelum jam '.date('H:i:s', strtotime($sale->sale_datelimit)). "\nTerima Kasih"; 
					}else{
						$cek_inquiry = $this->BNI_CEK_VA(post('orderid'));
						if ($cek_inquiry['status']){
							$decode = json_decode($payment->payment_code);
							$data['nomer_va'] = $cek_inquiry['virtual_account'];
							$data['date_limit'] = date('H:i:s', strtotime($sale->sale_datelimit));
							$data['status'] = true;
						}else{
							$this->BNI_UPDATE_VA(post('orderid'));
							$data['status'] = false;
							$data['message'] = 'Mohon selesaikan pembayaran Anda sebelumnya';
						}
					}
				}
				if (post('payment') == '10'){
					$data['mode'] = 'mode_pin';
					$data['kode_sale'] = $sale->sale_id;
					$data['status'] = true;
				}
				if (post('payment') == '2'){
					$pay = $this->db->get_where('master_payment', ['payment_id' => '2'])->row();
					$nomer_va = json_decode($pay->payment_code)->no;
					$num_padded = sprintf("%08d", $sale->sale_id);
					$data['nomer_va'] = $nomer_va.''.$num_padded;
					$data['date_limit'] = date('H:i:s', strtotime($sale->sale_datelimit));
					$data['status'] = true;
					$text_wa .= "\nNomer BCA VA : *".$nomer_va.''.$num_padded.'*. '."\n".'Segera lakukan pembayaran sebelum jam '.date('H:i:s', strtotime($sale->sale_datelimit)). "\n*Terima Kasih*";
				}
			}else{
				$data['mode'] = 'mode_manual';
				$decode = json_decode($payment->payment_code);
				$data['nomer_va'] = $decode->no.''.sprintf("%08d", $sale->sale_id);
				$data['nomer_rekening'] = $decode->no;
				$data['atas_nama'] = $decode->nama;
				$data['status'] = true;
				$text_wa .= "\nBank : *".$payment->payment_name."* \nNomer Rekening : *".$decode->no.'*.'."\nAtas Nama : *".$decode->nama."*\n\n".'Segera lakukan pembayaran sebelum jam '.date('H:i:s', strtotime($sale->sale_datelimit)). "\n*Terima Kasih*";
			}

			if ($data['status']){
				$this->db->where('sale_orderid', post('orderid'));
				$object['sale_payment'] = post('payment');
				$object['sale_method'] = ($payment->payment_mode == 'o')? 'otomatis' : 'manual';
				$this->db->update('master_sale', $object);
				if ($sale->member_wa != ''){
					$this->whatsapp->send($sale->member_wa,$text_wa);
				}
			}
		}

		echo json_encode($data);
	}

	public function choose_regis($value='')
	{
		$this->db->join('master_member', 'secure_member_id = member_id', 'left');
		$user = $this->db->get_where('master_secure', ['secure_id' => post('secureid')])->row();
		
		$date_limit = date('d-m-Y H:i:s', strtotime($user->secure_created."+1 Day"));
		$data['status'] = true;
		$text_wa = 'Hallo, *'.$user->member_nama.'* ('.$user->secure_username.')';
		$text_wa .= "\nSilahkan lakukan pembayaran Anda melalui Portal pilihan Anda untuk menyelesaikan proses registrasi.\n";

		// cek limit pembayaran
		if (strtotime(date('d-m-Y H:i:s')) > strtotime($date_limit)){
			$data['status'] = false;
			$data['message'] = 'Anda tidak memproses pembelian ini. Karena waktu pembayaran sudah habis, silahkan lakukan pembelian ulang';
		}else{

			$this->db->where('payment_id', post('payment'));
			$payment = $this->db->get('master_payment')->row();

			$harga_total = '100000';
			$data['price'] = uang($harga_total);
			$data['date_limit'] = $date_limit;
			$data['bank'] = base_url('assets/uploads/payment/'.$payment->payment_icon);

			if ($payment->payment_mode == 'o'){
				$data['mode'] = 'mode_va';
				if (post('payment') == '1'){
					$nomer_va_bni = '1'.sprintf("%07d", $user->secure_id);
					if ($this->BNI_CREATE_VA($nomer_va_bni, $user->member_nama, $harga_total, post('secureid'))){
						$decode = json_decode($payment->payment_code);
						$nomer_vaaaa = $decode->no.''.$nomer_va_bni;
						$data['nomer_va'] = $nomer_vaaaa;
						$data['status'] = true;
						$text_wa .= "\nNomer BNI VA : *".$nomer_vaaaa.'*. Segera lakukan pembayaran sebelum jam '.$date_limit. "\nTerima Kasih"; 
					}else{
						$cek_inquiry = $this->BNI_CEK_VA(post('secureid'));
						if ($cek_inquiry['status']){
							$decode = json_decode($payment->payment_code);
							$data['nomer_va'] = $cek_inquiry['virtual_account'];
							$data['date_limit'] = $date_limit;
							$data['status'] = true;
						}else{
							$this->BNI_UPDATE_VA(post('secureid'));
							$data['status'] = false;
							$data['message'] = 'Mohon selesaikan pembayaran Anda sebelumnya';
						}
					}
				}if (post('payment') == '2'){
					$pay = $this->db->get_where('master_payment', ['payment_id' => '2'])->row();
					$nomer_va = json_decode($pay->payment_code)->no;
					$num_padded = '1'.sprintf("%07d", $user->secure_id);
					$data['nomer_va'] = $nomer_va.''.$num_padded;
					$data['date_limit'] = $date_limit;
					$data['status'] = true;
					$text_wa .= "\nNomer BCA VA : *".$nomer_va.''.$num_padded.'*. '."\n".'Segera lakukan pembayaran sebelum jam '.$date_limit. "\n*Terima Kasih*";
				}
			}

			if ($data['status']){
				
				$object['formregis_secureid'] = post('secureid');
				$object['formregis_payment'] = post('payment');
				$object['formregis_datelimit'] = date('Y-m-d H:i:s', strtotime($user->secure_created."+24 Hours"));
				$this->db->insert('master_formregis', $object);
				
				if ($user->member_wa != ''){
					$this->whatsapp->send($user->member_wa,$text_wa);
				}
			}
		}

		echo json_encode($data);
	}

	public function skip_pay($value='')
	{

		$this->db->where('formregis_secureid', post('secureid'));
		$cek_regis = $this->db->get('master_formregis');

		if ($cek_regis->num_rows()){
			$this->db->where('formregis_secureid', post('secureid'));
			$this->db->delete('master_formregis');
		}

		$object['formregis_secureid'] = post('secureid');
		$object['formregis_payment'] = '0';
		$object['formregis_datelimit'] = date('Y-m-d H:i:s', strtotime("+24 Hours"));
		$this->db->insert('master_formregis', $object);

		$objects['secure_access'] = '3'; // member_belum Beli Produk, tapi sudah bayar registrasi
		$objects['secure_registered'] = 'F'; 
		$this->db->where('secure_id', post('secureid'));
		$this->db->update('master_secure', $objects); //disini
		$this->session->set_userdata(['hak_access' => '3']);

		$data['status'] = true;
		$data['message'] = 'Silahkan lakukan pembayaran nanti';
		echo json_encode($data);
	}

	public function choose_topup($value='')
	{
		$data['status'] = true;
		$payment = post('payment');
		$secureid = post('secureid');
		$userdata = userdata(['secure_id' => $secureid]);
		$amount = post('amount')*1000 + 1000;
		$amountDB = post('amount')*1000;
		$username = post('username');
		$explod = str_replace('IWS', '6', $username);
		$date_limit = date('Y-m-d H:i:s', strtotime('+3 Hours'));

		$this->db->where('payment_id', $payment);
		$payment_method = $this->db->get('master_payment')->row();
		$decode = json_decode($payment_method->payment_code)->no;

		$data['bank'] = base_url('assets/uploads/payment/'.$payment_method->payment_icon);
		$text_wa = '';
		// cek apakah ada pembayaran yang belum terbayar
		$this->cek_topup_sebelumnya($secureid);
		$this->db->order_by('topup_id', 'desc');
		$this->db->where('topup_userid', $secureid);
		$this->db->where('topup_status', 'pending');
		$this->db->where('topup_limitdate >', date('Y-m-d H:i:s'));
		$this->db->join('master_payment', 'payment_id = topup_paymentid', 'left');
		$cek = $this->db->get('master_topup');
		$kodeVA = '';
		$lastID = '';
		if ($cek->num_rows() > 0){
			$datatopup = $cek->row();
			$kodeVA = $datatopup->topup_paymentdata;
			$trxID = $kodeVA.''.random_int(1000, 9999);
			$data['nomer_va'] = $decode.''.$kodeVA;
			$data['date_limit'] = date('Y-m-d H:i:s', strtotime($datatopup->topup_limitdate));
			$data['status'] = true;
			$data['trx_id'] = $datatopup->topup_trxid;
			$this->db->where('topup_id', $datatopup->topup_id);
			$updatepay['topup_paymentid'] = $payment;
			$updatepay['topup_amount'] = $amount;
			$this->db->update('master_topup', $updatepay);
		}else{
			$kodeVA = $decode.''.$explod;
			$trxID = $explod.''.random_int(1000, 9999);
			$instu['topup_userid'] = $secureid;
			$instu['topup_amount'] = $amountDB;
			$instu['topup_paymentid'] = $payment;
			$instu['topup_limitdate'] = $date_limit;
			$instu['topup_paymentdata'] = $explod;
			$instu['topup_trxid'] = $trxID; 
			$this->db->insert('master_topup', $instu);
			$lastID = $this->db->insert_id();
			$data['trx_id'] = $trxID;
			$data['nomer_va'] = $kodeVA;
		}
		
		$nomorva = $decode.''.$explod;
		if ($payment == '1'){ //BNI VA CREATE
			// $nomer_va_bni = sprintf("%08d", $sale->sale_id);
			if ($this->BNI_CREATE_VA($explod, $username, $amount, $trxID)){
				$data['nomer_va'] = $nomorva;
				$data['date_limit'] = $date_limit;
				$data['status'] = true;
			}
		}else if (post('payment') == '2'){
			$data['nomer_va'] = $nomorva;
			$data['date_limit'] = $date_limit;
			$data['status'] = true;
		}

		echo json_encode($data);
	}

	public function choose_invite($value='')
	{
		$this->db->order_by('undangan_id', 'desc');
		$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
	  $this->db->join('master_payment', 'payment_id = undangan_payment', 'left');
	  $invite = $this->db->get_where('master_undangan', ['undangan_code' => post('code')])->row();

		$date_limit = date('H:i:s', strtotime("+3 Hours"));
		$data['status'] = true;
		$text_wa = 'Silahkan lakukan pembayaran Anda melalui Portal pilihan Anda.';

		// cek limit pembayaran
		if (strtotime(date('d-m-Y H:i:s')) > strtotime($invite->themeundangan_limit)) {
			$data['status'] = false;
			$data['message'] = 'Anda tidak dapat mengikuti event tersebut karena tenggang waktu pembayaran telah habis';
			$object_upd['undangan_status'] = 'skip';
			$this->db->where('undangan_code', post('code'));
			$this->db->update('master_undangan', $object_upd);
		}else{

			$this->db->where('payment_id', post('payment'));
			$payment = $this->db->get('master_payment')->row();

			$harga_total = $invite->themeundangan_price;
			$data['price'] = uang($harga_total);
			$data['date_limit'] = date('H:i:s', strtotime($invite->themeundangan_limit));
			$data['bank'] = base_url('assets/uploads/payment/'.$payment->payment_icon);

			if ($payment->payment_mode == 'o'){
				$data['mode'] = 'mode_va';
				if (post('payment') == '1'){
					$nomer_va_bni = '8'.sprintf("%07d", $invite->invite_id);
					if ($this->BNI_CREATE_VA($nomer_va_bni, $invite->undangan_name, $harga_total, post('code'))){
						$decode = json_decode($payment->payment_code);
						$nomer_vaaaa = $decode->no.'8'.sprintf("%07d", $invite->invite_id);
						$data['nomer_va'] = $nomer_vaaaa;
						$data['status'] = true;
						$text_wa .= "\nNomer BNI VA : *".$nomer_vaaaa.'*. Segera lakukan pembayaran sebelum jam '.date('H:i:s', strtotime($date_limit)). "\nTerima Kasih"; 
					}else{
						$cek_inquiry = $this->BNI_CEK_VA(post('code'));
						if ($cek_inquiry['status']){
							$decode = json_decode($payment->payment_code);
							$data['nomer_va'] = $cek_inquiry['virtual_account'];
							$data['date_limit'] = date('H:i:s', strtotime($invite->themeundangan_limit));
							$data['status'] = true;
						}else{
							$this->BNI_UPDATE_VA(post('code'));
							$data['status'] = false;
							$data['message'] = 'Mohon selesaikan pembayaran Anda sebelumnya';
						}
					}
				}if (post('payment') == '2'){
					$pay = $this->db->get_where('master_payment', ['payment_id' => '2'])->row();
					$nomer_va = json_decode($pay->payment_code)->no;
					$num_padded = '8'.sprintf("%07d", $invite->undangan_id);
					$data['nomer_va'] = $nomer_va.''.$num_padded;
					$data['date_limit'] = date('H:i:s', strtotime($invite->themeundangan_limit));
					$data['status'] = true;
					$text_wa .= "\nNomer BCA VA : *".$nomer_va.''.$num_padded.'*. '."\n".'Segera lakukan pembayaran sebelum jam '.date('H:i:s', strtotime($date_limit)). "\n*Terima Kasih*";
				}
			}else{
				$data['mode'] = 'mode_manual';
				$decode = json_decode($payment->payment_code);
				$data['nomer_va'] = '';
				$data['nomer_rekening'] = $decode->no;
				$data['atas_nama'] = $decode->nama;
				$data['status'] = true;
				$text_wa .= "\nBank : *".$payment->payment_name."* \nNomer Rekening : *".$decode->no.'*.'."\nAtas Nama : *".$decode->nama."*\n".'Segera lakukan pembayaran sebelum jam '.date('H:i:s', strtotime($invite->themeundangan_limit)). "\n*Terima Kasih*";
			}

			if ($data['status']){
				$this->db->where('undangan_code', post('code'));
				$object['undangan_payment'] = post('payment');
				$object['undangan_paymentmode'] = $payment->payment_mode;
				$this->db->update('master_undangan', $object);
			}
		}

		echo json_encode($data);
	}

	public function BNI_CEK_VA($trx_id='shop-1838344142', $ope = 'ret')
	{	
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = $this->cid_bni;
		$secret_key = $this->secret_bni;
		$url = $this->url_bni;

		$data_asli = array(
			'type' => 'inquirybilling',
			'client_id' => $client_id,
			'trx_id' => $trx_id, 
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {	
			$ret['status'] = false;
			$ret['message'] = json_encode($response);
		}else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			$ret['status'] = true;
			$ret['virtual_account'] = $data_response['virtual_account'];
			$ret['datetime_expired'] = $data_response['datetime_expired'];
		}
		if ($ope == 'ret'){
			return $ret;
		}else{
			echo "<pre>";
			print_r ($ret);
			echo "</pre>";
		}
	}

	public function BNI_CREATE_VA($va,$name,$price, $orderid)
	{
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = $this->cid_bni;
		$secret_key = $this->secret_bni;
		$url = $this->url_bni;

		$data_asli = array(
			'type' => 'createbilling',
			'client_id' => $client_id,
			'trx_id' => $orderid, 
			'trx_amount' => $price,
			'billing_type' => 'c',
			'datetime_expired' => date('c', time() + 4 * 3600), 
			'virtual_account' => '98858596'.$va, 
			'customer_name' => $name,
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			$data_response = $response_json;
			return false;

		}
		else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			return true;
		}
	}

	public function BNI_UPDATE_VA($orderid)
	{
		
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = $this->cid_bni;
		$secret_key = $this->secret_bni;
		$url = $this->url_bni;

		$data_asli = array(
			'type' => 'updatebilling',
			'client_id' => $client_id,
			'trx_id' => $orderid, 
			'trx_amount' => '0',
			'datetime_expired' => date('c', time() + 1 * 3), // billing will be expired in 6 Secconds
			'customer_name' => '-',
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			return false;
		}
		else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			return true;
		}

	}

	function BNI_CURL($url, $post = '') {
		$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($post)
		{
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		}

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if(empty($rs)){
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		return $rs;
	}

	public function cek_topup_sebelumnya($secureid)
	{
		$this->db->where('topup_userid', $secureid);
		$this->db->where('topup_status', 'pending');
		$this->db->where('topup_limitdate <', date('Y-m-d H:i:s'));
		$cek = $this->db->get('master_topup');
		if ($cek->num_rows() > 0){
			foreach ($cek->result() as $data) {
				$objects['topup_status'] = 'failed';
				$objects['topup_response'] = 'Waktu Habis';
				$this->db->where('topup_id', $data->topup_id);
				$this->db->update('master_topup', $objects);
			}
		}
	}

}

/* End of file  */
/* Location: ./application/controllers/ */