<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bca extends CI_Controller {

	public $CompanyCode = '13769';

	public function __construct()
	{
		parent::__construct();
		header('Access-Control-Allow-Origin: *');
	}

	public function test($val)
	{
		$this->load->library('bcaapi2');
		$this->output->set_content_type('application/json');
		echo "<pre>";
		print_r (json_encode($this->bcaapi2->$val()));
		echo "</pre>";
	}

	public function getbalance($value='')
	{
		$re = $this->main('get_balance');
		echo "<pre>";
		print_r (json_decode($re));
		echo "</pre>";
	}

	public function cobatrf($value=['no_rekening' => '0611111231', 'amount' => '10000', 'pesan' => 'Coba Trf API', 'secureid' => '2']) 
	{
		$rs = $this->main('transfer_sesama', $value);
		echo "<pre>";
		print_r ($rs);
		echo "</pre>";
	}
	public function cobatrf2($value=['no_rekening' => '1281460481', 'amount' => '11000', 'pesan' => 'Coba Trf API', 'kode_bank' => 'BNI', 'secureid' => '2'])
	{
		$rs = $this->main('transfer_berbeda', $value);
		echo "<pre>";
		print_r ($rs);
		echo "</pre>";
	}

	// ini hanya percobaan, yang real di BCAMODEL dan library BCAAPI

	public function get_saldo($value='')
	{
		$this->main('get_balance');
		$ret['status'] = true;
		$this->output->set_content_type('application/json');
		return json_encode($ret);
	}

	public function main($function='', $arrayData = []) // Untuk real API
	{
		$this->load->library('bcaapi');
		$data 	= $this->bcaapi->$function($arrayData);
		$this->output->set_content_type('application/json');
		return json_encode($data);
	}

	public function token()
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		if (isset($_SERVER['HTTP_AUTHORIZATION'])){
			if ($_SERVER['HTTP_AUTHORIZATION'] == 'Basic SVdTeEJDQTIyOnVma3V3NzJmLWNrM2Qta2pzZDktc2NsYS1oa2poODN1ZGg5MmU='){
				if (post('grant_type') == 'client_credentials'){
					$hash = hash('sha256',date('c'));
					$return['access_token'] = $hash;
					$return['token_type'] = "Bearer";
					$return['expires_in'] = 120;
					$return['scope'] = "resource.WRITE resource.READ";

					$ins['token_user'] = 'BCA';
					$ins['token_pass'] = 'TOKEN';
					$ins['token_access'] = 'Bearer '.$hash;
					$ins['token_expires'] = date('Y-m-d H:i:s', strtotime('+200 Minutes'));
					$ins['token_created'] = date('Y-m-d H:i:s');
					$this->db->insert('master_api_token', $ins);

					$this->db->where('token_expires<', date('Y-m-d H:i:s'));
					$this->db->delete('master_api_token');

				}else{
					$return['error'] = 'Invalid Client Data';
					$return['error_description'] = 'Failed when get data grant_type';
				}
			}else{
				$return['error'] = 'Invalid OAuth';
				$return['error_description'] = 'Invalid ID or Secrets';
			} 
			echo json_encode($return, JSON_PRETTY_PRINT);
		}else{
			$this->whatsapp->send('85157511818','BCA Error, gak bisa get token');
		}
	}

	public function check_token($token='')
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		$this->db->where('token_expires<', date('Y-m-d H:i:s'));
		$this->db->delete('master_api_token');


		$this->db->where('token_access', $token);
		$get = $this->db->get('master_api_token');
		if ($get->num_rows() < 1){	
			$ret = false;  
		}else{
			$ret = true;
			$this->db->where('token_access', $token);
			$this->db->delete('master_api_token');
		}

		return $ret;
	}

	public function cek_auth($value='')
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		if (isset($_SERVER['HTTP_AUTHORIZATION'])){
			if ($this->check_token($_SERVER['HTTP_AUTHORIZATION'])) {
				$ret['status'] = true; 
			}else{
				$ret['status'] = false; 
				$ret['code'] = 'IWS-API-001'; 
				$ret['error'] = 'Tidak Berhak'; 
			}

		}else{
			$ret['status'] = false;
			$ret['code'] = 'IWS-API-000'; 
			$ret['error'] = 'Timeout'; 
		}

		return json_encode($ret);
	}

	function validateDate($date, $format = 'd/m/Y H:i:s'){
    $d = DateTime::createFromFormat($format, $date);
    return ($d && $d->format($format) === $date);
	}

	public function inquiry()
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		$cek_auth = $this->cek_auth();
		if (json_decode($cek_auth)->status){
			$json = file_get_contents('php://input');
			// Converts it into a PHP object
			$post = json_decode($json);
			// Validasi Input Post
			$status = true; //1376990000003
			$ret["CompanyCode"] = '';
			if (isset($post->CompanyCode)){
				if ($post->CompanyCode == ''){
					$status = false; 
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
		    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Complete';
				}
				if ($post->CompanyCode != $this->CompanyCode){
					$status = false;
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Company Tidak Ditemukan';
		    	$ret["InquiryReason"]["English"] = 'Failed, Company Not Found';
				}
			}
			if (isset($post->CustomerNumber)){
				if ($post->CustomerNumber == ''){
					$status = false; 
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
		    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Complete';
				}else if (strlen($post->CustomerNumber) >= 12){
					$status = false; 
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap '.$post->CustomerNumber;
		    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Complete';
				}
			}
			if (isset($post->RequestID)){
				if ($post->RequestID == ''){
					$status = false;
					$ret['InquiryStatus'] = '01'; 
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
		    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Complete';
				}
			}
			if (isset($post->ChannelType)){
				if ($post->ChannelType == ''){
					$status = false;
					$ret['InquiryStatus'] = '01'; 
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
		    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Complete';
				}
			}
			if (isset($post->TransactionDate)){
				if ($post->TransactionDate == ''){
					$status = false;
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
		    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Complete';
				}else if ($this->validateDate($post->TransactionDate) == false) {
					$status = false;
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Tanggal Tidak Sesuai Format';
		    	$ret["InquiryReason"]["English"] = 'Failed, Date Format is not Match';
				}
			}
			$ret["RequestID"] = $post->RequestID;
			$ret["CustomerNumber"] = $post->CustomerNumber;
			$ret["CustomerName"] = "";
	    $ret["TotalAmount"] = "";
	    $ret["CurrencyCode"] = "IDR";
	    $ret["SubCompany"] = "00000";
	    $ret["DetailBills"] = [];
	    $ret["FreeTexts"] = [];
	    $ret["AdditionalData"] = "";

			if ($status){

				// 8 digit + nomer secure_id $num_padded = sprintf("%08s", $num);
				if (substr($post->CustomerNumber, 0,1) == '9'){ //khusus skincare
					$nomerID = substr($post->CustomerNumber, 1,7);
					$this->db->join('sc_user', 'user_id = order_user', 'left');
					$this->db->where('order_id', $nomerID);
					$get = $this->db->get('sc_order');

					$ret["CompanyCode"] = $this->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["InquiryStatus"] = "01";
			    $ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["TotalAmount"] = "";

					if ($get->num_rows() > 0){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else if ($data_sale->order_total < 10){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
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
				}else if (substr($post->CustomerNumber, 0,1) == '6'){ //khusus topup
					$nomerID = $post->CustomerNumber;
					$namauser = substr($post->CustomerNumber, 1,7);
					$this->db->order_by('topup_id', 'desc');
					$this->db->where('topup_status', 'pending');
					$this->db->where('topup_paymentdata', $nomerID);
					$get = $this->db->get('master_topup');

					$ret["CompanyCode"] = $this->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["InquiryStatus"] = "01";
			    $ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["TotalAmount"] = "";

					if ($get->num_rows() > 0){
						// Return True
						$data_topup = $get->row();
						if ($data_topup->topup_status == 'pending'){
							$harga_total = $data_topup->topup_amount+1000;
					    $ret["InquiryStatus"] = "00";
					    $ret["InquiryReason"]["Indonesian"] = 'Sukses';
					    $ret["InquiryReason"]["English"] = 'Success';
					    $ret["CustomerName"] = 'IWS'.substr($namauser, 0, 27);
					    $ret["CurrencyCode"] = "IDR";
					    $ret["TotalAmount"] = $harga_total.".00";
				    }else{
				    	$ret["InquiryReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
			    		$ret["InquiryReason"]["English"] = 'Failed, Already Paid';
				    }
				  }
				}else if (substr($post->CustomerNumber, 0,1) == '1'){ //khusus registrasi
					$nomerID = substr($post->CustomerNumber, 1,7);
					$this->db->join('master_secure', 'secure_id = formregis_secureid', 'left');
					$this->db->join('master_member', 'secure_member_id = member_id', 'left');
					$this->db->where('formregis_secureid', $nomerID);
					$get = $this->db->get('master_formregis');

					$ret["CompanyCode"] = $this->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["InquiryStatus"] = "01";
			    $ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["InquiryReason"]["English"] = 'Failed, Data Not Found 1';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["TotalAmount"] = "";

			    if ($get->num_rows() > 0){
						// Return True
						$data_regis = $get->row();
						if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_regis->formregis_datelimit))){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found 2';
						}else{
							if ($data_regis->formregis_status == 'proses'){
								$harga_total = 100000;
						    $ret["InquiryStatus"] = "00";
						    $ret["InquiryReason"]["Indonesian"] = 'Sukses';
						    $ret["InquiryReason"]["English"] = 'Success';
						    $ret["CustomerName"] = substr($data_regis->member_nama, 0, 30);
						    $ret["CurrencyCode"] = "IDR";
						    $ret["TotalAmount"] = $harga_total;
					    }else{
					    	$ret["InquiryReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
				    		$ret["InquiryReason"]["English"] = 'Failed, Already Paid';
					    }
					  }
				  }

				}else if (substr($post->CustomerNumber, 0,1) == '8'){ //khusus undangan
					$nomerID = substr($post->CustomerNumber, 1,7);
					$this->db->where('undangan_id', $nomerID);
					$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
					$get = $this->db->get('master_undangan');

					$ret["CompanyCode"] = $this->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["InquiryStatus"] = "01";
			    $ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["TotalAmount"] = "";

					if ($get->num_rows() > 0){
						// Return True
						$data_invite = $get->row();
						if ($data_invite->undangan_status == 'unpaid'){
							$harga_total = $data_invite->themeundangan_price;
					    $ret["InquiryStatus"] = "00";
					    $ret["InquiryReason"]["Indonesian"] = 'Sukses';
					    $ret["InquiryReason"]["English"] = 'Success';
					    $ret["CustomerName"] = substr($data_invite->undangan_name, 0, 30);
					    $ret["CurrencyCode"] = "IDR";
					    $ret["TotalAmount"] = $harga_total.".00";
				    }else{
				    	$ret["InquiryReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
			    		$ret["InquiryReason"]["English"] = 'Failed, Already Paid';
				    }
				  }
				}else{
					$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
					$this->db->join('master_member', 'secure_member_id = member_id', 'left');
					$this->db->where('sale_id', $post->CustomerNumber);
					$get = $this->db->get('master_sale');

					$ret["CompanyCode"] = $this->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["InquiryStatus"] = "01";
			    $ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["TotalAmount"] = "";

					if ($get->num_rows() > 0){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d', strtotime($data_sale->sale_date)) != date('Y-m-d')){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else if ($data_sale->sale_price < 10){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else{
							if ($data_sale->sale_status == 'belum_bayar'){
								$sale_price = $data_sale->sale_price;
					    	$sale_ongkir = $data_sale->sale_ongkir;

								if ($data_sale->sale_discount != 0){
					        $this->db->where('voucher_code', $data_sale->sale_voucher);
					        $this->db->where('voucher_status', 'T');
					        $voucher = $this->db->get('master_voucher')->row();
					        if ($voucher->voucher_type == 'free_ongkir'){
					          $hasil_ongkirx = $sale_ongkir - $data_sale->sale_discount;
					          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
					        }else if ($voucher->voucher_type == 'minus_sale'){
					          $sale_price = $sale_price - $data_sale->sale_discount;
					        }
					      }
								$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
						    $ret["InquiryStatus"] = "00";
						    $ret["InquiryReason"]["Indonesian"] = 'Sukses';
						    $ret["InquiryReason"]["English"] = 'Success';
						    $ret["CustomerName"] = substr($data_sale->member_nama, 0, 30);
						    $ret["CurrencyCode"] = "IDR";
						    $ret["TotalAmount"] = $harga_total.".00";
					    }else{
					    	$ret["InquiryReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
				    		$ret["InquiryReason"]["English"] = 'Failed, Already Paid';
					    }
					  }
				  }
				}
			  // default output
			  $ret["SubCompany"] = "00000";
			  $ret["DetailBills"] = [];
		    $ret["FreeTexts"] = [];
		    $ret["AdditionalData"] = "";
			}
			echo json_encode($ret);
		}else{
			echo $cek_auth;
		}
	}

	public function pay()
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		$cek_auth = $this->cek_auth();
		if (json_decode($cek_auth)->status){
			$json = file_get_contents('php://input');
			// Converts it into a PHP object
			$post = json_decode($json);
			// Validasi Input Post
			$status = true;

			if (isset($post->CompanyCode)){
				if ($post->CompanyCode == ''){
					$status = false; 
					$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
				if ($post->CompanyCode != $this->CompanyCode){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Company Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Company Not Found';
				}
			}
			if (isset($post->CustomerNumber)){
				if ($post->CustomerNumber == ''){
					$status = false; 
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}else if (strlen($post->CustomerNumber) >= 12){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Customer Number Tidak Ditemkan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Customer Number Not Found';
				}
			}
			if (isset($post->RequestID)){
				if ($post->RequestID == ''){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
			}
			if (isset($post->FlagAdvice)){
				if ($post->FlagAdvice == ''){
					$status = false; 
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Flag Advice Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Flag Advice Not Found';
				}else if (($post->FlagAdvice != 'Y') && ($post->FlagAdvice != 'N')){
					$status = false; 
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Flag Advice Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Flag Advice Not Found';
				}
			}
			if (isset($post->ChannelType)){
				if ($post->ChannelType == ''){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
			}
			if (isset($post->CustomerName)){
				if ($post->CustomerName == ''){
					$status = false; 
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
			}
			if (isset($post->CurrencyCode)){
				if ($post->CurrencyCode == ''){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
			}
			if (isset($post->SubCompany)){
				if ($post->SubCompany == ''){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
			}
			if (isset($post->Reference)){
				if ($post->Reference == ''){
					$status = false; 
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
				}
			}
			if (isset($post->TransactionDate)){
				if ($post->TransactionDate == ''){
					$status = false; 
					$ret['PaymentFlagStatus'] = '01';
					$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Complete';
				}else if ($this->validateDate($post->TransactionDate) == false) {
					$status = false;
					$ret['PaymentFlagStatus'] = '01';
					$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Tanggal Tidak Sesuai Format';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Date Format is not Match';
				}
			}
			if ((isset($post->PaidAmount)) && (isset($post->TotalAmount))){
				if ($post->PaidAmount != $post->TotalAmount){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembayaran Tidak Sesuai';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Payment Not Match';
				}
			}

			$ret["CompanyCode"] = $post->CompanyCode;
	    $ret["CustomerNumber"] = $post->CustomerNumber;
	    $ret["RequestID"] = $post->RequestID;
	    $ret["CustomerName"] = "";
	    $ret["CurrencyCode"] = "IDR";
	    $ret["PaidAmount"] = "0";
	    $ret["TotalAmount"] = "0";
	    $ret["TransactionDate"] = $post->TransactionDate;
		  $ret["DetailBills"] = [];
	    $ret["FreeTexts"] = [];
	    $ret["AdditionalData"] = "";

			if ($status){

				if (substr($post->CustomerNumber, 0,1) == '9'){ //khusus skincare
					$nomerID = substr($post->CustomerNumber, 1,7);
					$this->db->join('sc_user', 'user_id = order_user', 'left');
					$this->db->where('order_id', $nomerID);
					$get = $this->db->get('sc_order');

					$ret["CompanyCode"] = $post->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["PaymentFlagStatus"] = "01";
			    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["PaidAmount"] = "0";
			    $ret["TotalAmount"] = "0";

					if ($get->num_rows() > 0){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else{
							if ($data_sale->sale_status == 'unpaid'){
								$harga_total = $data_sale->order_total;
								$ret["CustomerName"] = substr($data_sale->user_name, 0, 30);
						    $ret["CurrencyCode"] = "IDR";
								if ($post->PaidAmount != $harga_total){
									$ret["PaymentFlagStatus"] = "01";
							    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembayaran Tidak Sesuai';
							    $ret["PaymentFlagReason"]["English"] = 'Failed, Payment not match';
							    $ret["PaidAmount"] = "";
							    $ret["TotalAmount"] = "";
								}else{
									$ret["CompanyCode"] = $this->CompanyCode;
							    $ret["PaymentFlagStatus"] = "00";
							    $ret["PaymentFlagReason"]["Indonesian"] = 'Sukses';
							    $ret["PaymentFlagReason"]["English"] = 'Success';
							    $ret["PaidAmount"] = $harga_total.".00";
							    $ret["TotalAmount"] = $harga_total.".00";
							    // ADMIN MODEL PEMBAYARAN SUKSES

							    // insert data asli ke db
									$data_aslixx = array(
										'bca_trx_id' => $post->CustomerNumber,
										'bca_virtual_account' => $this->CompanyCode.''.$post->CustomerNumber,
										'bca_customer_name' => $post->CustomerName,
										'bca_trx_amount' => $harga_total,
										'bca_payment_amount' => $harga_total,
										'bca_cumulative_payment_amount' => '',
										'bca_payment_ntb' => $post->FlagAdvice,
										'bca_datetime_payment' => $post->TransactionDate
									); 

									$this->load->model('adminmodel');
									$object_updatesale['order_pamentdate'] = date('Y-m-d H:i:s');
									$object_updatesale['order_tglbayar'] = date('Y-m-d H:i:s');
									$object_updatesale['order_totalbayar'] = $harga_total;
									$this->db->where('order_id', $data_sale->order_id);
									$this->db->update('sc_order', $object_updatesale);
									$this->adminmodel->konfirmasi_pembelian_skincare($data_sale->order_id, 'paid', 'callback');
									$this->db->insert('master_callback_bca', $data_aslixx);
							  }
					    }else{
					    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
				    		$ret["PaymentFlagReason"]["English"] = 'Failed, Already Paid';
					    }
					  }
				  }
				}else if (substr($post->CustomerNumber, 0,1) == '6'){ //khusus topup
					$nomerID = $post->CustomerNumber;
					$namauser = substr($post->CustomerNumber, 1,7);
					$this->db->order_by('topup_id', 'desc');
					$this->db->where('topup_status', 'pending');
					$this->db->where('topup_paymentdata', $nomerID);
					$get = $this->db->get('master_topup');

					$ret["CompanyCode"] = $post->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["PaymentFlagStatus"] = "01";
			    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["PaidAmount"] = "0";
			    $ret["TotalAmount"] = "0";

					if ($get->num_rows() > 0){
						// Return True
						$data_topup = $get->row();
						
						if ($data_topup->topup_status == 'pending'){
							$harga_total = $data_topup->topup_amount+1000;
							$ret["CustomerName"] = 'IWS'.substr($namauser, 0, 30);
					    $ret["CurrencyCode"] = "IDR";
							if ($post->PaidAmount != $harga_total){
								$ret["PaymentFlagStatus"] = "01";
						    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembayaran Tidak Sesuai';
						    $ret["PaymentFlagReason"]["English"] = 'Failed, Payment not match';
						    $ret["PaidAmount"] = "";
						    $ret["TotalAmount"] = "";
							}else{
								$ret["CompanyCode"] = $this->CompanyCode;
						    $ret["PaymentFlagStatus"] = "00";
						    $ret["PaymentFlagReason"]["Indonesian"] = 'Sukses';
						    $ret["PaymentFlagReason"]["English"] = 'Success';
						    $ret["PaidAmount"] = $harga_total.".00";
						    $ret["TotalAmount"] = $harga_total.".00";
						    // ADMIN MODEL PEMBAYARAN SUKSES

						    // insert data asli ke db
								$data_aslixx = array(
									'bca_trx_id' => $post->CustomerNumber,
									'bca_virtual_account' => $this->CompanyCode.''.$post->CustomerNumber,
									'bca_customer_name' => $post->CustomerName,
									'bca_trx_amount' => $harga_total,
									'bca_payment_amount' => $harga_total,
									'bca_cumulative_payment_amount' => '',
									'bca_payment_ntb' => $post->FlagAdvice,
									'bca_datetime_payment' => $post->TransactionDate
								); 

								$object_topup['topup_successdate'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
								$object_topup['topup_status'] = 'success';
								$this->db->where('topup_id', $data_topup->topup_id);
								$this->db->update('master_topup', $object_topup);

								$this->load->model('isaldomodel');
								$this->isaldomodel->upgrade_saldo($data_topup->topup_userid, $data_topup->topup_amount, 'plus');

								$this->db->insert('master_callback_bca', $data_aslixx);
						  }
					  }
					}
				}else if (substr($post->CustomerNumber, 0,1) == '1'){ //khusus registrasi
					$nomerID = substr($post->CustomerNumber, 1,7);
					$this->db->where('formregis_secureid', $nomerID);
					$this->db->join('master_secure', 'secure_id = formregis_secureid', 'left');
					$this->db->join('master_member', 'secure_member_id = member_id', 'left');
					$get = $this->db->get('master_formregis');

					$ret["CompanyCode"] = $post->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["PaymentFlagStatus"] = "01";
			    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["PaidAmount"] = "0";
			    $ret["TotalAmount"] = "0";

			    if ($get->num_rows() > 0){
						// Return True
						$data_regis = $get->row();
						if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_regis->formregis_datelimit))){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else{
							if ($data_regis->formregis_status == 'proses'){
								$harga_total = 100000;
								$ret["CustomerName"] = substr($data_regis->member_nama, 0, 30);
						    $ret["CurrencyCode"] = "IDR";
								if ($post->PaidAmount != $harga_total){
									$ret["PaymentFlagStatus"] = "01";
							    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembayaran Tidak Sesuai';
							    $ret["PaymentFlagReason"]["English"] = 'Failed, Payment not match';
							    $ret["PaidAmount"] = "";
							    $ret["TotalAmount"] = "";
								}else{
									$ret["CompanyCode"] = $this->CompanyCode;
							    $ret["PaymentFlagStatus"] = "00";
							    $ret["PaymentFlagReason"]["Indonesian"] = 'Sukses';
							    $ret["PaymentFlagReason"]["English"] = 'Success';
							    $ret["PaidAmount"] = $harga_total.".00";
							    $ret["TotalAmount"] = $harga_total.".00";
							    // ADMIN MODEL PEMBAYARAN SUKSES

							    // insert data asli ke db
									$data_aslixx = array(
										'bca_trx_id' => $post->CustomerNumber,
										'bca_virtual_account' => $this->CompanyCode.''.$post->CustomerNumber,
										'bca_customer_name' => $post->CustomerName,
										'bca_trx_amount' => $harga_total,
										'bca_payment_amount' => $harga_total,
										'bca_cumulative_payment_amount' => '',
										'bca_payment_ntb' => $post->FlagAdvice,
										'bca_datetime_payment' => $post->TransactionDate
									); 

									$this->db->insert('master_callback_bca', $data_aslixx);
									$this->load->model('adminmodel');
									$object_updatesale['formregis_paydate'] = date('Y-m-d H:i:s');
									$object_updatesale['formregis_totalbayar'] = $post->PaidAmount;
									$object_updatesale['formregis_status'] = 'success';
									$this->db->where('formregis_id', $data_regis->formregis_id);
									$this->db->update('master_formregis', $object_updatesale);
									$this->adminmodel->konfirmasi_bayar_regis($data_regis->formregis_secureid,'success','callback');
							  }
					    }else{
					    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
				    		$ret["PaymentFlagReason"]["English"] = 'Failed, Already Paid';
					    }
					  }
				  }
				}else if (substr($post->CustomerNumber, 0,1) == '8'){ //khusus undangan
					$nomerID = substr($post->CustomerNumber, 1,7);
					
					$this->db->where('undangan_id', $nomerID);
					$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
					$get = $this->db->get('master_undangan');

					$ret["CompanyCode"] = $post->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["PaymentFlagStatus"] = "01";
			    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["PaidAmount"] = "0";
			    $ret["TotalAmount"] = "0";

					if ($get->num_rows() > 0){
						// Return True
						$data_invite = $get->row();
						
						if ($data_invite->undangan_status == 'unpaid'){
							$harga_total = $data_invite->themeundangan_price;
							$ret["CustomerName"] = substr($data_invite->undangan_name, 0, 30);
					    $ret["CurrencyCode"] = "IDR";
							if ($post->PaidAmount != $harga_total){
								$ret["PaymentFlagStatus"] = "01";
						    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembayaran Tidak Sesuai';
						    $ret["PaymentFlagReason"]["English"] = 'Failed, Payment not match';
						    $ret["PaidAmount"] = "";
						    $ret["TotalAmount"] = "";
							}else{
								$ret["CompanyCode"] = $this->CompanyCode;
						    $ret["PaymentFlagStatus"] = "00";
						    $ret["PaymentFlagReason"]["Indonesian"] = 'Sukses';
						    $ret["PaymentFlagReason"]["English"] = 'Success';
						    $ret["PaidAmount"] = $harga_total.".00";
						    $ret["TotalAmount"] = $harga_total.".00";
						    // ADMIN MODEL PEMBAYARAN SUKSES

						    // insert data asli ke db
								$data_aslixx = array(
									'bca_trx_id' => $post->CustomerNumber,
									'bca_virtual_account' => $this->CompanyCode.''.$post->CustomerNumber,
									'bca_customer_name' => $post->CustomerName,
									'bca_trx_amount' => $harga_total,
									'bca_payment_amount' => $harga_total,
									'bca_cumulative_payment_amount' => '',
									'bca_payment_ntb' => $post->FlagAdvice,
									'bca_datetime_payment' => $post->TransactionDate
								); 

								$this->load->model('adminmodel');
								$object_updatesale['undangan_paymentcode'] = 'Tanggal Bayar : '.date('Y-m-d H:i:s');
								$object_updatesale['undangan_status'] = 'paid';
								$this->db->where('undangan_id', $data_invite->undangan_id);
								$this->db->update('master_undangan', $object_updatesale);

								$this->db->insert('master_callback_bca', $data_aslixx);
						  }
					  }
				  }
				}else{
					// 8 digit + nomer secure_id $num_padded = sprintf("%08s", $num);
					$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
					$this->db->join('master_member', 'secure_member_id = member_id', 'left');
					$this->db->where('sale_id', $post->CustomerNumber);
					$get = $this->db->get('master_sale');

					$ret["CompanyCode"] = $post->CompanyCode;
			    $ret["CustomerNumber"] = $post->CustomerNumber;
			    $ret["RequestID"] = $post->RequestID;
			    $ret["PaymentFlagStatus"] = "01";
			    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
			    $ret["PaymentFlagReason"]["English"] = 'Failed, Data Not Found';
			    $ret["CustomerName"] = "";
			    $ret["CurrencyCode"] = "IDR";
			    $ret["PaidAmount"] = "0";
			    $ret["TotalAmount"] = "0";

					if ($get->num_rows() > 0){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d', strtotime($data_sale->sale_date)) != date('Y-m-d')){
							$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Tidak Ditemukan';
				    	$ret["InquiryReason"]["English"] = 'Failed, Data Not Found';
						}else{
							if ($data_sale->sale_status == 'belum_bayar'){
								$sale_price = $data_sale->sale_price;
					    	$sale_ongkir = $data_sale->sale_ongkir;

								if ($data_sale->sale_discount != 0){
					        $this->db->where('voucher_code', $data_sale->sale_voucher);
					        $this->db->where('voucher_status', 'T');
					        $voucher = $this->db->get('master_voucher')->row();
					        if ($voucher->voucher_type == 'free_ongkir'){
					          $hasil_ongkirx = $sale_ongkir - $data_sale->sale_discount;
					          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
					        }else if ($voucher->voucher_type == 'minus_sale'){
					          $sale_price = $sale_price - $data_sale->sale_discount;
					        }
					      }
								$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
								$ret["CustomerName"] = substr($data_sale->member_nama, 0, 30);
						    $ret["CurrencyCode"] = "IDR";
								if ($post->PaidAmount != $harga_total){
									$ret["PaymentFlagStatus"] = "01";
							    $ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembayaran Tidak Sesuai';
							    $ret["PaymentFlagReason"]["English"] = 'Failed, Payment not match';
							    $ret["PaidAmount"] = "";
							    $ret["TotalAmount"] = "";
								}else{
									$ret["CompanyCode"] = $this->CompanyCode;
							    $ret["PaymentFlagStatus"] = "00";
							    $ret["PaymentFlagReason"]["Indonesian"] = 'Sukses';
							    $ret["PaymentFlagReason"]["English"] = 'Success';
							    $ret["PaidAmount"] = $harga_total.".00";
							    $ret["TotalAmount"] = $harga_total.".00";
							    // ADMIN MODEL PEMBAYARAN SUKSES

							    // insert data asli ke db
									$data_aslixx = array(
										'bca_trx_id' => $post->CustomerNumber,
										'bca_virtual_account' => $this->CompanyCode.''.$post->CustomerNumber,
										'bca_customer_name' => $post->CustomerName,
										'bca_trx_amount' => $harga_total,
										'bca_payment_amount' => $harga_total,
										'bca_cumulative_payment_amount' => '',
										'bca_payment_ntb' => $post->FlagAdvice,
										'bca_datetime_payment' => $post->TransactionDate
									); 

									$this->load->model('adminmodel');
									$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
									$object_update_sale['sale_datetrf'] = date('Y-m-d H:i:s');
									$object_update_sale['sale_totalbayar'] = $harga_total;
									$object_update_sale['sale_tanggalbayar'] =  date('Y-m-d H:i:s');
									$this->db->where('sale_id', $data_sale->sale_id);
									$this->db->update('master_sale', $object_update_sale);
									$this->adminmodel->konfirmasi_pembelian($data_sale->sale_id, 'sukses', 'callback');
									// $this->adminmodel->konfirmasi_pembelian_skincare($data_sale->sale_id, 'sukses', 'callback');
									$this->db->insert('master_callback_bca', $data_aslixx);

									$this->send_wa($data_sale->sale_id, $data_sale->sale_secureid);
							  }
					    }else{
					    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
				    		$ret["PaymentFlagReason"]["English"] = 'Failed, Already Paid';
					    }
					  }
				  }
				}
			  // default output
			  $ret["TransactionDate"] = $post->TransactionDate;
			  $ret["DetailBills"] = [];
		    $ret["FreeTexts"] = [];
		    $ret["AdditionalData"] = "";
			}

			echo json_encode($ret);
		}else{
			echo $cek_auth;
		}
	}

	public function send_wa($saleid='', $saleuser='')
	{
		$userdata = userdata(['secure_id' => $saleuser]);
		$this->db->join('master_payment', 'payment_id = sale_payment', 'left');
		$getShop = $this->db->get_where('master_sale', ['sale_id' => $saleid])->row();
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

		$this->whatsapp->send(option('wa_server'),$wa_mess);
	}

}

/* End of file  */
/* Location: ./application/controllers/ */

