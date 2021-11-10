<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bca extends CI_Controller {

	public $CompanyCode = '13769';

	

	public function __construct()
	{
		parent::__construct();
		header('Access-Control-Allow-Origin: *');
	}

	public function main($function='')
	{
		$this->load->library('bcaapi');
		$data 	= $this->bcaapi->$function();
		$this->output->set_content_type('application/json');
		return json_encode($data);
	}

	public function main2($value='')
	{
		require 'bca-api-sdk-php.phar';
		$builder = new \Bca\Api\Sdk\BusinessBanking\BusinessBankingApiConfigBuilder();
		// $builder->baseApiUri('https://api.klikbca.com:443');
		// $builder->baseOAuth2Uri('https://api.klikbca.com:443');
		// $builder->clientId('3ed3a742-b3bc-42f2-969c-fa1b8eb1ba62');
		// $builder->clientSecret('c5b93ad6-dd5a-453d-8b4e-a07c0299dbdb');
		// $builder->apiKey('b77cbfce-6f49-4ee5-a18d-859ce06011ef');
		// $builder->apiSecret('edc9d02f-19b1-4425-a852-7abdc37fb643');
		// $builder->origin('5.181.217.171');
		// $builder->corporateID('IBSINWISEA');

		$builder->baseApiUri('https://devapi.klikbca.com:9443');
		$builder->baseOAuth2Uri('https://devapi.klikbca.com:9443');
		$builder->clientId('e305a76a-78d3-4f92-b734-c23ae58c97d8');
		$builder->clientSecret('04031743-9645-4bc7-84e5-c8943618c2c8');
		$builder->apiKey('a16c5bb4-49d1-4a12-9194-db3df367d893');
		$builder->apiSecret('2ad77de8-7f0e-4379-bce5-71d70529a611');
		$builder->origin('5.181.217.171');
		$builder->corporateID('UATCORP001');

		$config = $builder->build();

		$businessBankingApi = new \Bca\Api\Sdk\BusinessBanking\BusinessBankingApi($config);
		$response = $businessBankingApi->getBalance(['0611104625','111111111']);

		echo "<pre>";
		print_r ($response);
		echo "</pre>";
	}

	public function token()
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		if ($_SERVER['HTTP_AUTHORIZATION'] == 'Basic ZTMwNWE3NmEtNzhkMy00ZjkyLWI3MzQtYzIzYWU1OGM5N2Q4OjA0MDMxNzQzLTk2NDUtNGJjNy04NGU1LWM4OTQzNjE4YzJjOA=='){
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
			$status = true;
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
				}else if (strlen($post->CustomerNumber) != 8){
					$status = false; 
					$ret['InquiryStatus'] = '01';
					$ret["InquiryReason"]["Indonesian"] = 'Gagal, Data Kurang Lengkap';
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

				if ($get->num_rows() == 1){
					// Return True
					$data_sale = $get->row();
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
				}else if (strlen($post->CustomerNumber) != 8){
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
				}else if (date('Y-m-d H:i:s', strtotime($post->TransactionDate)) > date('Y-m-d H:i:s')){
					$status = false;
		    	$ret["PaymentFlagStatus"] = "01";
		    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Tanggal Tidak Boleh melebihi hari ini';
		    	$ret["PaymentFlagReason"]["English"] = 'Failed, Date Cannot more then today';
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

				if ($get->num_rows() == 1){
					// Return True
					$data_sale = $get->row();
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
							$object_update_sale['sale_datetrf'] = date('Y-m-d H:i:s', strtotime($post->TransactionDate));
							$object_update_sale['sale_price'] = $harga_total;
							$this->db->where('sale_id', $data_sale->sale_id);
							$this->db->update('master_sale', $object_update_sale);
							$this->adminmodel->konfirmasi_pembelian($data_sale->sale_id, 'sukses', 'callback');
							$this->db->insert('master_callback_bca', $data_aslixx);

					  }
			    }else{
			    	$ret["PaymentFlagReason"]["Indonesian"] = 'Gagal, Pembelian Sudah Terbayar';
		    		$ret["PaymentFlagReason"]["English"] = 'Failed, Already Paid';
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

}

/* End of file  */
/* Location: ./application/controllers/ */