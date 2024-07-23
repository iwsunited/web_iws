<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bcaapi2 {

		public $corp 						= BCA_Corp; 
		public $url 						= BCA_URL; 
		public $nomer_rekening 	= "0611102380"; // 0333044444
		public $nomer_rekening2 = "1234567890"; // 0333816706
		public $client_id 			= BCA_ClientID; 
		public $client_secret 	= BCA_ClientSecret; 
		public $channel_id 			= BCA_ChannelId; 
		public $timestamp 			= '';
		public $nomer_prefix		= BCA_Prefix;


	public function __construct()
		{
			parent::__construct();
			$this->output->set_content_type('application/json');
		}

	public function bca_curl($method ='', $header=[], $url='', $post='', $get='', $hit = 'true')
	{
		$ch = curl_init();
		echo $complete_url = $this->url . '' . $url;
		echo "<br>";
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
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		}else{
			curl_setopt($ch, CURLOPT_HTTPGET, true);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$return = curl_exec($ch);

		curl_close($ch);
		if ($hit == 'true'){
			the_counter('BCA');
		}

		return json_decode($return);
	}

	public function generateIsoTime()
  {
     	$date = date('Y-m-d\TH:i:sP');
      return $date;
  }

	public function make_signature_token(){
		$this->timestamp = $this->generateIsoTime();
    $stringToSign = $this->client_id."|".$this->timestamp;
    $private_key = openssl_pkey_get_private(file_get_contents('iws_private_key.pem'));
    openssl_sign($stringToSign, $signature, $private_key, OPENSSL_ALGO_SHA256);
    return base64_encode($signature);
	}

  public function get_token($value='')
	{
		$signature = $this->make_signature_token();
		$url = '/openapi/v1.0/access-token/b2b';
		$post['grantType'] = 'client_credentials';
		$posts = json_encode($post);
		$header = ["Content-Type: application/json","X-CLIENT-KEY: ".$this->client_secret, "X-SIGNATURE: ".$signature,"X-TIMESTAMP: ".$this->timestamp];
		$rs = $this->bca_curl('POST',$header,$url,$posts,'nohit');
		echo "<br>";
		echo "Header : ";
		echo "<br>";
		print_r ($header);
		echo "<br>";echo "<br>";
		echo "Body :";
		echo "<br>";
		print_r ($posts);
		echo "<br>";echo "<br>";
		echo "Results : ";
		echo "<br>";
		print_r ($rs);
		// return null;
	}

	public function hashbody($body='')
  {
    $body = json_decode($body);
    return strtolower(hash('sha256', $body));
  }

  public function kode_bank($bank='')
	{
		$ci =& get_instance();
		$ci->db->where('kdbank_name', $bank);
		$cek = $ci->db->get('master_kdbank');
		if ($cek->num_rows() == 0){
			return false;
		}else{
			return $cek->row();
		}
	}

	public function signature($method='',$url = '',$payloads=""){
		$this->token = $this->get_token();
		$body = $this->hashbody($payloads);
    $data = $method.":".$url.':'.$this->token.':'.$body.':'.$this->timestamp;
    $str['signature'] = base64_encode(hash_hmac('SHA512', $data, $this->client_secret, true));
    return json_encode($str);

	}

	public function get_status_va($shop_id='40012')
	{
		$url = '/openapi/v1.0/transfer-va/status';
		$method = 'POST';
		$nomer_ref = date('YmdHis');
		$nomer_external = $nomer_ref.random_int(100000, 999999);
		
		$partner = str_pad($this->nomer_prefix,8," ");
		$sale_id = str_pad($shop_id,8,"0");

		$payload["partnerServiceId"] = $partner;
		$payload["customerNo"] = $sale_id;
		$payload["virtualAccountNo"] = $this->nomer_prefix.''.$sale_id;
		$payload["inquiryRequestId"] = '202407230102800137692202366002';
		$payload["paymentRequestId"] = '202407230102800137692202366002';
		$generate_signature = $this->signature($method, $url, json_encode($payload));

		$header = ["Authorization: Bearer ".$this->token,"X-PARTNER-ID: ".$this->corp,"CHANNEL-ID: ".$this->channel_id, "X-TIMESTAMP: ".$this->timestamp, "X-SIGNATURE: ".$generate_signature, "Content-Type: application/json", "X-EXTERNAL-ID: ".$nomer_external];
		$rs = $this->bca_curl($method,$header, $url, json_encode($payload));

		$ci =& get_instance();
		return json_encode($rs);
	}

	public function get_balance($rekening = '1')
	{
		$method = 'POST';
		$nomer_ref = date('YmdHis');
		$url = '/openapi/v1.0/balance-inquiry';
		
		$payload["partnerReferenceNo"] = $nomer_ref;
		$payload["bankCardToken"] = '';
		$payload["accountNo"] = ($rekening == 1)? $this->nomer_rekening : $this->nomer_rekening2;
		$generate_signature = $this->signature($method, $url, json_encode($payload));

		$header = ["Authorization: Bearer ".$this->token,"X-PARTNER-ID: ".$this->corp,"CHANNEL-ID: ".$this->channel_id, "X-TIMESTAMP: ".$this->timestamp, "X-SIGNATURE: ".$generate_signature, "Content-Type: application/json"];
		$rs = $this->bca_curl($method,$header, $url, json_encode($payload) );

		$ci =& get_instance();
		if (json_encode($rs)->responseCode == 2001100){
			$key = json_encode($rs);
			$nama = ($rekening == '1') ? 'BCA444' : 'BCA706';
			$insertt['keuangan_bank'] = $nama;
			$insertt['keuangan_rekening'] = $key->accountNo;
			$insertt['keuangan_saldo'] = json_decode($key->accountInfos)->availableBalance;
			$insertt['keuangan_date'] = date('Y-m-d H:i:s');
			$ci->db->insert('master_keuangan', $insertt);
			return true;
		}else{
			return false;
		}
	}

	public function cek_rekening_beda($ret = 'echo', $no_rekening='637601027211532', $kode_banks='BRI')
	{
		$ci =& get_instance();
		$kode_bank = 0;
		$method = 'POST';
		$nomer_ref = date('YmdHis');
		$url = '/openapi/v1.0/account-inquiry-external';
		$getCodeBank = $this->kode_bank($kode_banks);
		if ($getCodeBank != false){
			$payload["partnerReferenceNo"] = $nomer_ref;
			$payload["beneficiaryBankCode"] = $getCodeBank->kdbank_kode;
			$payload["beneficiaryAccountNo"] = $no_rekening;
			$generate_signature = $this->signature($method, $url, json_encode($payload));

			$header = ["Authorization: Bearer ".$this->token,"X-PARTNER-ID: ".$this->corp,"CHANNEL-ID: ".$this->channel_id, "X-TIMESTAMP: ".$this->timestamp, "X-SIGNATURE: ".$generate_signature, "Content-Type: application/json"];

			$rs = $this->bca_curl($method,$header, $url, json_encode($payload) );
			
			if ($rs->responseCode == '2001600'){
				$hasil['rs'] = json_encode($rs);
				$hasil['responseCode'] = '001';
				$hasil['beneficiary_bank_code'] = $rs->beneficiaryBankCode;
				$hasil['beneficiary_account_number'] = $rs->beneficiaryAccountNo;
				$hasil['beneficiary_account_name'] = $rs->beneficiaryAccountName;
			}else{
				$hasil['rs'] = json_encode($rs);
			}
		}else{
			$hasil['responseCode'] = '000';
			$hasil['Output'] = 'Bank Salah';
		}
		if ($ret == 'echo'){
			echo "<pre>";
			print_r ($hasil);
			echo "</pre>";
		}else{
			return $hasil;
		}
	}

	public function transfer($where_data = array())
	{
		$ci =& get_instance();
		$nomer_ref = date('YmdHis');
		$nomer_external = $nomer_ref.random_int(100000, 999999);
		$method = 'POST';
		$url = '/openapi/v2.0/transfer-interbank';

		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'no_rekening'){$no_rekening = $value;}
				if ($key == 'amount'){$amount = $value;}
				if ($key == 'secureid'){$secureid = $value;}
				if ($key == 'pesan'){$pesan = $value;}
				if ($key == 'kdbank'){$kdbank = $value;}
			endforeach;
		else:
			$no_rekening = '0190546306';
			$amount = '100000';
			$secureid = '1';
			$pesan = 'Test Kirim Uang';
			$kdbank = 'Test Kirim Uang';
		endif;

		$userdata = userdata(['secure_id' => $secureid]);

		if (($no_rekening == '') && ($amount == '')){
			$ci->output->set_content_type('application/json');
			$hasil['status'] = false;
			$hasil['message'] = 'Gagal Transfer';
			return json_encode( $hasil ); 
		}else{
			$payload["partnerReferenceNo"] = $nomer_ref;
			$payload["amount"]["value"] = $amount;
			$payload["amount"]["currency"] = 'IDR';
			$payload["beneficiaryAccountName"] =  $userdata->member_nama_rekening;
			$payload["beneficiaryAccountNo"] = $no_rekening;
			$payload["beneficiaryBankCode"] = $no_rekening;
			$payload["ReferenceID"] = "0".date('Ymd');
			$payload["CurrencyCode"] = "IDR";
			$payload["Amount"] = $amount;
			$payload["BeneficiaryAccountNumber"] = $no_rekening;
			$payload["Remark1"] = $pesan;
			$payload["Remark2"] = 'Bonus '.date('Y-m-d');

			$generate_signature = $this->signature($method, $url, json_encode($payload));

			$header = ["Authorization: Bearer ".$this->token,"X-PARTNER-ID: ".$this->corp,"CHANNEL-ID: ".$this->channel_id, "X-TIMESTAMP: ".$this->timestamp, "X-SIGNATURE: ".$generate_signature, "Content-Type: application/json", "X-EXTERNAL-ID: ".$nomer_external];

			$rs = $this->bca_curl($method,$header, $url, json_encode($payload) );

			$rs = $this->bca_curl('POST',$header, $url, json_encode($payload));
			if (isset($rs->ErrorCode)){
				$hasil['Status'] = false;
				$hasil['message'] = $rs->ErrorMessage->Indonesian;
			}else{
				$hasil = $rs;
				$insertt['trbank_bank'] = 'BCA';
				$insertt['trbank_masuk'] = '0';
				$insertt['trbank_keluar'] = $amount;
				$insertt['trbank_kodetrf'] = $nomer_ref;
				$insertt['trbank_desc'] = 'Transfer Sesama Bank';
				$insertt['trbank_tujuan'] = 'BCA';
				$insertt['trbank_no_rekening'] = $no_rekening;
				$insertt['trbank_nama_rekening'] = $userdata->secure_username.' '.$userdata->member_nama;
				$insertt['trbank_created'] = date('Y-m-d H:i:s');
				$insertt['trbank_date'] = date('Y-m-d H:i:s');
				$ci->db->insert('master_trbank', $insertt);
			}

			$ci->output->set_content_type('application/json');
			return $hasil;
		}
	}

	public function transfer_bisnis($where_data = array()) // AMAN
	{
		$ci =& get_instance();
		$nomer_ref = date('dHis');
		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'no_rekening'){$no_rekening = $value;}
				if ($key == 'amount'){$amount = $value;}
				if ($key == 'pesan'){$pesan = $value;}
			endforeach;
		endif;

		if (($no_rekening == '') && ($amount == '')){
			$ci->output->set_content_type('application/json');
			$hasil['status'] = false;
			$hasil['message'] = 'Gagal Transfer';
			return json_encode( $hasil ); 
		}else{
			$url = '/banking/corporates/transfers';
			$payload["CorporateID"] = $this->corp;
			$payload["SourceAccountNumber"] = '0333816706';
			$payload["TransactionID"] =  $nomer_ref;
			$payload["TransactionDate"] = date('Y-m-d');
			$payload["ReferenceID"] = "0".date('Ymd');
			$payload["CurrencyCode"] = "IDR";
			$payload["Amount"] = $amount.".00";
			$payload["BeneficiaryAccountNumber"] = $no_rekening;
			$payload["Remark1"] = $pesan;
			$payload["Remark2"] = 'Transfer Bisnis'; //'Bonus '.date('Y-m-d');

			$generate_signature = $this->signature('POST', $url, json_encode($payload));
			
			$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json"];

			$rs = $this->bca_curl('POST',$header, $url, json_encode($payload));
			if (isset($rs->ErrorCode)){
				$hasil['Status'] = false;
				$hasil['message'] = $rs->ErrorMessage->Indonesian;
				$ci->db->insert('master_error', ['error_text' => $rs->ErrorMessage->Indonesian]);
			}else{
				$hasil['Status'] = true;
				$hasil['message'] = 'Sukses Transfer';
				$this->insert_trf_bisnis($amount,$nomer_ref,$no_rekening,'BCA');
			}

			$ci->output->set_content_type('application/json');
			return $hasil;
		}
	}

	public function transfer_bisnis_lain($where_data = array()) // AMAN
	{
		$ci =& get_instance();
		$nomer_ref = date('dHis');
		
		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'no_rekening'){$no_rekening = $value;}
				if ($key == 'kode_bank'){$kode_bank = $value;}
				if ($key == 'amount'){$amount = $value;}
				if ($key == 'pesan'){$pesan = $value;}
			endforeach;
		endif;

		if (($no_rekening == '') && ($amount == '') && ($kode_bank == '')){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil['message'] = 'transfer Gagal' ); 
		}else{
			
			$get_info_rekening = $this->cek_rekening_beda('return', $no_rekening, $kode_bank);
			
			if ($get_info_rekening['responseCode'] == '001'){
				$payload = [
					"transaction_id" => $nomer_ref, 
			    "transaction_date" => date('Y-m-d'),
			    "source_account_number" => '0333816706',
			    "beneficiary_account_number" => $no_rekening, // Nomer Rekening Lain
			    "beneficiary_bank_code" => $get_info_rekening['beneficiary_bank_code'], // Get Dari cek_nomer_lain
			    "beneficiary_name" => $get_info_rekening['beneficiary_account_name'], // Get Dari cek_nomer_lain
			    "amount" => $amount.'.00',
			    "transfer_type" => 'ONL',
			    "beneficiary_cust_type" => '1',
			    "beneficiary_cust_residence" => '1',
			    "currency_code" => 'IDR',
			    "remark1" => $pesan,
			    "remark2" => 'API Bisnis',
			    "beneficiary_email" => "indo.wijaya.adm@gmail.com"
				];

				$url = '/banking/corporates/transfers/v2/domestic';
				$generate_signature = $this->signature('POST', $url, json_encode($payload));
				
				$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json", "channel-id: 95051", "credential-id: ". $this->corp];

				$rs = $this->bca_curl('POST',$header, $url, json_encode($payload));

				$ci->output->set_content_type('application/json');
				if (isset($rs->ErrorCode)){
					$hasil['status'] = false;
					$hasil['message'] = $rs->ErrorMessage->Indonesian;
				}else{
					$hasil['Status'] = true;
					$hasil['message'] = 'Sukses Transfer';
					$this->insert_trf_bisnis($amount,$nomer_ref,$no_rekening,$kode_bank);
				}
			}else{
				$hasil = $get_info_rekening;
			}
			
			return $hasil;
			
		}
	}

	public function insert_trf_bisnis($amount='',$nomer_ref='',$no_rekening='',$tujuan='BCA')
	{
		$ci =& get_instance();
		$insertt['trbank_bank'] = 'BCA 706';
		$insertt['trbank_masuk'] = '0';
		$insertt['trbank_keluar'] = $amount;
		$insertt['trbank_kodetrf'] = $nomer_ref;
		$insertt['trbank_desc'] = 'Transfer Ke '.$no_rekening;
		$insertt['trbank_tujuan'] = $tujuan;
		$insertt['trbank_no_rekening'] = $no_rekening;
		$insertt['trbank_nama_rekening'] = 'ANTAR BISNIS';
		$insertt['trbank_created'] = date('Y-m-d H:i:s');
		$insertt['trbank_date'] = date('Y-m-d H:i:s');
		$ci->db->insert('master_trbank', $insertt);
	}

	public function transfer_berbeda($where_data = array()) // AMAN
	{
		$ci =& get_instance();
		$nomer_ref = date('dHis');
		
		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'no_rekening'){$no_rekening = $value;}
				if ($key == 'kode_bank'){$kode_bank = $value;}
				if ($key == 'amount'){$amount = $value;}
				if ($key == 'secureid'){$secureid = $value;}
				if ($key == 'pesan'){$pesan = $value;}
			endforeach;
		endif;

		$userdata = userdata(['secure_id' => $secureid]);

		if (($no_rekening == '') && ($amount == '') && ($kode_bank == '')){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil['message'] = 'transfer Gagal' ); 
		}else{
			$get_info_rekening = $this->cek_rekening_beda('return', $no_rekening, $kode_bank);
			if ($get_info_rekening['responseCode'] == '001'){
				$payload = [
					"transaction_id" => $nomer_ref, 
			    "transaction_date" => date('Y-m-d'),
			    "source_account_number" => $this->nomer_rekening,
			    "beneficiary_account_number" => $no_rekening, // Nomer Rekening Lain
			    "beneficiary_bank_code" => $get_info_rekening['beneficiary_bank_code'], // Get Dari cek_nomer_lain
			    "beneficiary_name" => $get_info_rekening['beneficiary_account_name'], // Get Dari cek_nomer_lain
			    "amount" => $amount.'.00',
			    "transfer_type" => 'ONL',
			    "beneficiary_cust_type" => '1',
			    "beneficiary_cust_residence" => '1',
			    "currency_code" => 'IDR',
			    "remark1" => $pesan,
			    "remark2" => 'Transfer Bonus',
			    "beneficiary_email" => "indo.wijaya.adm@gmail.com"
				];

				$url = '/banking/corporates/transfers/v2/domestic';
				$generate_signature = $this->signature('POST', $url, json_encode($payload));
				
				$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json", "channel-id: 95051", "credential-id: ". $this->corp];

				$rs = $this->bca_curl('POST',$header, $url, json_encode($payload));

				$ci->output->set_content_type('application/json');
				
				if (isset($rs->ErrorCode)){
					$hasil['status'] = false;
					$hasil['message'] = $rs->ErrorMessage->Indonesian;
				}else{
					$hasil = $rs;
					$insertt['trbank_bank'] = 'BCA';
					$insertt['trbank_masuk'] = '0';
					$insertt['trbank_keluar'] = $amount;
					$insertt['trbank_kodetrf'] = $nomer_ref;
					$insertt['trbank_desc'] = 'Transfer Keluar Bank';
					$insertt['trbank_tujuan'] = strtoupper($get_info_rekening['beneficiary_bank_code']);
					$insertt['trbank_no_rekening'] = $no_rekening;
					$insertt['trbank_nama_rekening'] = $userdata->secure_username.' '.$get_info_rekening['beneficiary_account_name'];
					$insertt['trbank_created'] = date('Y-m-d H:i:s');
					$insertt['trbank_date'] = date('Y-m-d H:i:s');
					$ci->db->insert('master_trbank', $insertt);
				}
			}else{
				$hasil = $get_info_rekening;
			}
			
			return $hasil;
			
		}
	}

	public function cek_mutasi($where_data=[])
	{
		$ci =& get_instance();
		// $nomer_rekening = $no_rekening;

		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'start_date'){$start_date = $value;}
				if ($key == 'end_date'){$end_date = $value;}
				if ($key == 'rek'){$rek = $value;}
			endforeach;
		endif;

		$url = '/banking/v3/corporates/'.$this->corp.'/accounts/'.$rek.'/statements?EndDate='.$end_date.'&StartDate='.$start_date;
		$payload[] = null;
		
		$generate_signature = $this->signature('GET', $url);

		$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json"];

		$rs = $this->bca_curl('GET',$header, $url, json_encode($payload) );

		return $rs;
	}

	public function check_va($where_data = array()) // AMAN
	{
		$ci =& get_instance();
		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'nomer'){$no_va = $value;}
			endforeach;
		endif;

		$url = '/va/transfer/customer-number/'.$no_va;
		$payload[] = null;
		
		$generate_signature = $this->signature('GET', $url);

		$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json"];

		$rs = $this->bca_curl('GET',$header, $url, json_encode($payload) );

		$ci->output->set_content_type('application/json');
		return $rs;
		
	}

	public function transfer_va($where_data = array()) // AMAN
	{
		$ci =& get_instance();
		$nomer_ref = date('dHis');
		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'no_rekening'){$no_rekening = $value;}
				if ($key == 'amount'){$amount = $value;}
				if ($key == 'pesan'){$pesan = $value;}
			endforeach;
		endif;

		if (($no_rekening == '') && ($amount == '')){
			$ci->output->set_content_type('application/json');
			$hasil['status'] = false;
			$hasil['message'] = 'Gagal Transfer';
			return json_encode( $hasil ); 
		}else{
			$url = '/banking/corporates/transfers';
			$payload["CorporateID"] = $this->corp;
			$payload["SourceAccountNumber"] = '0333816706';
			$payload["TransactionID"] =  $nomer_ref;
			$payload["TransactionDate"] = date('Y-m-d');
			$payload["ReferenceID"] = "0".date('Ymd');
			$payload["CurrencyCode"] = "IDR";
			$payload["Amount"] = $amount.".00";
			$payload["BeneficiaryAccountNumber"] = $no_rekening;
			$payload["Remark1"] = $pesan;
			$payload["Remark2"] = 'Transfer Bisnis'; //'Bonus '.date('Y-m-d');

			$generate_signature = $this->signature('POST', $url, json_encode($payload));
			
			$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json"];

			$rs = $this->bca_curl('POST',$header, $url, json_encode($payload));
			if (isset($rs->ErrorCode)){
				$hasil['Status'] = false;
				$hasil['message'] = $rs->ErrorMessage->Indonesian;
				$ci->db->insert('master_error', ['error_text' => $rs->ErrorMessage->Indonesian]);
			}else{
				$hasil['Status'] = true;
				$hasil['message'] = 'Sukses Transfer';
				$this->insert_trf_bisnis($amount,$nomer_ref,$no_rekening,'BCA');
			}

			$ci->output->set_content_type('application/json');
			return $hasil;
		}
	}

}

/* End of file Bcaapi.php */
/* Location: ./application/controllers/Bcaapi.php */