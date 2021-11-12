<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bcaapi {

	public $corp = "UATCORP001"; 
	public $url = "https://devapi.klikbca.com:9443"; 
	public $nomer_rekening = "0613005827"; 
	public $nomer_rekening2 = "0611111231"; 
	public $api_key = "a16c5bb4-49d1-4a12-9194-db3df367d893";
	public $api_secret = "2ad77de8-7f0e-4379-bce5-71d70529a611";
	public $timestamp = '';
	public $authen = 'Basic ZTMwNWE3NmEtNzhkMy00ZjkyLWI3MzQtYzIzYWU1OGM5N2Q4OjA0MDMxNzQzLTk2NDUtNGJjNy04NGU1LWM4OTQzNjE4YzJjOA==';

	// $builder->baseApiUri('https://api.klikbca.com:443');
	// $builder->baseOAuth2Uri('https://api.klikbca.com:443');
	// $builder->clientId('3ed3a742-b3bc-42f2-969c-fa1b8eb1ba62');
	// $builder->clientSecret('c5b93ad6-dd5a-453d-8b4e-a07c0299dbdb');
	// $builder->apiKey('b77cbfce-6f49-4ee5-a18d-859ce06011ef');
	// $builder->apiSecret('edc9d02f-19b1-4425-a852-7abdc37fb643');
	// $builder->origin('5.181.217.171');
	// $builder->corporateID('IBSINWISEA');

	public function bca_curl($method ='', $header=[], $url='', $post='', $get='')
	{
		$ch = curl_init();
		echo $complete_url = $this->url . '' . $url;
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

		echo "<pre>";
		print_r ($header);
		echo "</pre>";

		echo "<pre>";
		print_r ($post);
		echo "</pre>";

		echo "<pre>";
		print_r ($return);
		echo "</pre>";

		curl_close($ch);
		// the_counter('BCA');

		return json_decode($return);
	}

	public function generateIsoTime()
  {
     	$date = date('Y-m-d\TH:i:s');
      $ISO8601 = sprintf("$date.%s%s", substr(microtime(), 2, 3), date('P'));
      return $ISO8601;
      // return date('Y-m-d\TH:i:s.v\Z');
  }

  public function get_token($value='')
	{
		$header = ["Content-Type: application/x-www-form-urlencoded", "Authorization: ".$this->authen." "];
		$url = '/api/oauth/token';
		$post = "grant_type=client_credentials";
		$rs = $this->bca_curl('POST',$header,$url,$post);
		return $rs->access_token;
	}

	public function signature($method='',$url = '',$payloads=null){
		$this->token = $this->get_token();
		$this->timestamp = $this->generateIsoTime();
		
		$hash = hash("sha256", "");
    if (is_array($payloads)) {
        ksort($payloads);
        $encoderData = json_encode($payloads, JSON_UNESCAPED_SLASHES);
        $hash = hash("sha256", $encoderData);
    }
    
    $stringToSign = $method . ":" . $url . ":" . $this->token . ":" . $hash . ":" . $this->timestamp;

    $output['signature'] = hash_hmac('sha256', $stringToSign, $this->api_secret);
    $output['token'] = $this->token;
    $output['timestamp'] = $this->timestamp;
    echo "<pre>";
    print_r ($output);
    echo "</pre>";
    return $output;

	}

	public function get_balance($sourceAccountId = []) // AMAN dan SUKSES
	{
		$sourceAccountId = array($this->nomer_rekening,$this->nomer_rekening2);
		ksort($sourceAccountId);
    $arraySplit = implode(",", $sourceAccountId);
    $arraySplit = urlencode($arraySplit);
		$url = '/banking/v3/corporates/'.$this->corp.'/accounts/'.$arraySplit;
		$payload[] = null;
		$generate_signature = $this->signature('GET', $url);

		$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json"];

		$rs = $this->bca_curl('GET',$header, $url, json_encode($payload) );

		$ci =& get_instance();
		$out = json_encode($rs->AccountDetailDataSuccess);
		foreach (json_decode($out) as $key ) {
			echo $key->AvailableBalance;
			$hasil = $key->AvailableBalance;
			$insertt['keuangan_bank'] = 'BCA';
			$insertt['keuangan_rekening'] = $key->AccountNumber;
			$insertt['keuangan_saldo'] = $key->AvailableBalance;
			$insertt['keuangan_date'] = date('Y-m-d H:i:s');
			$ci->db->insert('master_keuangan', $insertt);
		}
	}

	public function transfer_sesama($no_rekening='',$amount='',$pesan='', $cek = '',$ret='echo')
	{
		$ci =& get_instance();
		$nomer_ref = random_int(10000000, 99999999);
		if ($cek != 'admin_operating'){
			$no_rekening = post('no_rekening');
			$amount = post('amount');
			$pesan = post('pesan');
		}

		// if (($no_rekening == '') && ($amount == '') && ($pesan == '')){
		// 	$ci->output->set_content_type('application/json');
		// 	echo json_encode( $hasil['message'] = 'transfer Gagal' ); 
		// }else{

			$url = '/banking/corporates/transfers';
			$payload = [
			   "CorporateID: UATCORP001",
			   "SourceAccountNumber: 0613005827",
			   "TransactionID: ".$nomer_ref,
			   "TransactionDate: ".date('Y-m-d'),
			   "ReferenceID: 12345/PO/".date('Y'),
			   "CurrencyCode: IDR",
			   "Amount: 10000.00",
			   "BeneficiaryAccountNumber: 0611111231",
			   "Remark1: Transfer Test",
			   "Remark2: Online Transfer"
				];

			
			//    $payload["CorporateID"] = "UATCORP001";
			//    $payload["SourceAccountNumber"] = "0613005827";
			//    $payload["TransactionID"] =  $nomer_ref;
			//    $payload["TransactionDate"] = "2021-11-10";
			//    $payload["ReferenceID"] = "12345/PO/".date('Y');
			//    $payload["CurrencyCode"] = "IDR";
			//    $payload["Amount"] = "10000.00";
			//    $payload["BeneficiaryAccountNumber"] = "0611111231";
			//    $payload["Remark1"] = "Transfer Test";
			//    $payload["Remark2"] = "Online Transfer";

			// $payload = http_build_query($payload);
			$generate_signature = $this->signature('POST', $url, json_encode($payload));

			$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json", "Origin: 127.0.0.1"];

			$rs = $this->bca_curl('POST',$header, $url, json_encode($payload));

			$ci->output->set_content_type('application/json');
			// echo json_encode( $rs );


			// if (isset($rs->getInHouseInquiryResponse)){
			// 	$hasil = $rs->getInHouseInquiryResponse->parameters->errorMessage;
			// }else{
			// 	$return = $rs->doPaymentResponse;
			// 	if ($return->parameters->responseCode == '001'){
			// 		$hasil = $return->parameters;
			// 		$hasil->customerReferenceNumber = $nomer_ref;
			// 		$insertt['trbank_bank'] = 'BCA';
			// 		$insertt['trbank_masuk'] = '0';
			// 		$insertt['trbank_keluar'] = $amount;
			// 		$insertt['trbank_kode'] = $nomer_ref;
			// 		$insertt['trbank_desc'] = $pesan;
			// 		$insertt['trbank_tujuan'] = 'BCA';
			// 		$insertt['trbank_no_rekening'] = 'BCA';
			// 		$insertt['trbank_nama_rekening'] = '';
			// 		$insertt['trbank_created'] = date('Y-m-d H:i:s');
			// 		$insertt['trbank_date'] = date('Y-m-d H:i:s');
			// 		$ci->db->insert('master_trbank', $insertt);
			// 	}else{
			// 		$hasil = $return->parameters;
			// 	}
			// }
			// if ($ret == 'echo'){
			// 	$ci->output->set_content_type('application/json');
			// 	echo json_encode( $hasil );
			// }else{
			// 	return $hasil;
			// }
		// }
	}

	public function kode_bank($bank='')
	{
		$ci =& get_instance();
		$ci->db->where('bank_nama', $bank);
		$cek = $ci->db->get('master_bank');
		if ($cek->num_rows() == 0){
			return false;
		}else{
			return $cek->row()->bank_bcacode;
		}
	}

	public function cek_rekening_beda($ret='echo')
	{
		$ci =& get_instance();
		// $nomer_rekening = ($rekening == '')? post('no_rekening') : $rekening;
		$nomer_rekening = '123467894';
		$kode_bank = $this->kode_bank('BRI');
		if ($kode_bank == ''){
			return 'Error Kode Bank Not Found';
		}else{

			$url = '/banking/corporates/transfers/v2/domestic/beneficiaries/banks/'.$kode_bank.'/accounts/'.$nomer_rekening;
			$payload[] = null;
			
			$generate_signature = $this->signature('GET', $url);

			$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json", "channel-id : 95051", "credential-id: ".$this->corp];

			$rs = $this->bca_curl('GET',$header, $url, json_encode($payload) );

			if (isset($rs->ErrorCode)){
				$hasil = 'Bank Salah';
			}else{
				$hasil['beneficiary_bank_code'] = $rs->beneficiary_bank_code;
				$hasil['beneficiary_account_number'] = $rs->beneficiary_account_number;
				$hasil['beneficiary_account_name'] = $rs->beneficiary_account_name;
			}

			if ($ret == 'echo'){
				$ci->output->set_content_type('application/json');
				echo json_encode( $hasil );
			}else{
				return $hasil;
			}
		}

	}

	public function transfer_berbeda($no_rekening = '',$amount = '',$kode_bank = '', $cek = '',$ret='echo')
	{
		$ci =& get_instance();
		$header = ["Content-Type: application/json", "x-api-key: ".$this->x_api_key];
		$nomer_ref = date('YmdHis').random_int(100000, 999999);
		if ($cek != 'admin_operating'){
			$no_rekening = post('no_rekening');
			$amount = post('amount');
			$kode_bank = post('kode_bank');
		}
		if (($no_rekening == '') && ($amount == '') && ($kode_bank == '')){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil['message'] = 'transfer Gagal' ); 
		}else{
			$get_info_rekening = $this->cek_nomer_lain('return', $no_rekening, $kode_bank);
			if ($get_info_rekening->responseCode == '001'){
				$payload = [
					"clientId" => $this->client_id, 
			    "accountNum" => $this->nomer_rekening,
			    "customerReferenceNumber" => $nomer_ref,
			    "destinationAccountNum" => $no_rekening, // Nomer Rekening Lain
			    "amount" => $amount,
			    "destinationBankCode" => $kode_bank, // Kode Bank
			    "destinationAccountName" => $get_info_rekening->destinationAccountName, // Get Dari cek_nomer_lain
			    "destinationBankName" => $get_info_rekening->destinationBankName, // Get Dari cek_nomer_lain
			    "retrievalReffNum" => $get_info_rekening->retrievalReffNum // Get Dari cek_nomer_lain
				];
				$signature = $this->signature($payload);
				$token = $this->get_token();
				$url = 'H2H/v2/getinterbankpayment?access_token='.$token;
				$post = ['signature' => $signature]; 
				$posts = array_merge($payload,$post);
				$rs = $this->bca_curl($header, $url, json_encode($posts) );

				if (isset($rs->getInterbankInquiryResponse)){
					$hasil = $rs->getInterbankInquiryResponse->parameters;
				}else{
					$return = $rs->getInterbankPaymentResponse;
					if ($return->parameters->responseCode == '001'){
						$hasil = $return->parameters;
						$insertt['trbank_bank'] = 'BCA';
						$insertt['trbank_masuk'] = '0';
						$insertt['trbank_keluar'] = $amount;
						$insertt['trbank_kode'] = $nomer_ref;
						$insertt['trbank_desc'] = 'Transfer Keluar Bank';
						$insertt['trbank_tujuan'] = strtoupper($get_info_rekening->destinationBankName);
						$insertt['trbank_no_rekening'] = $no_rekening;
						$insertt['trbank_nama_rekening'] = $get_info_rekening->destinationAccountName;
						$insertt['trbank_created'] = date('Y-m-d H:i:s');
						$insertt['trbank_date'] = date('Y-m-d H:i:s');
						$ci->db->insert('master_trbank', $insertt);
					}else{
						$hasil = $return->parameters;
					}
				}
			}else{
				$hasil = $get_info_rekening;
			}
			if ($ret == 'echo'){
				$ci->output->set_content_type('application/json');
				echo json_encode( $hasil );
			}else{
				return $hasil;
			}
		}
	}

	public function cek_status_transfer($nomer = '')
	{
		$ci =& get_instance();
		$no = ($nomer == '')? get('no') : $nomer;
		$header = ["Content-Type: application/json", "x-api-key: ".$this->x_api_key];
		$payload = [
			"clientId" => $this->client_id, 
	    "customerReferenceNumber" => $no
		];
		$signature = $this->signature($payload);
		$token = $this->get_token();
		$url = 'H2H/v2/getpaymentstatus?access_token='.$token;
		$post = ['signature' => $signature]; 
		$posts = array_merge($payload,$post);
		$rs = $this->bca_curl($header, $url, json_encode($posts) );
		$hasil = $rs->getPaymentStatusResponse->parameters;
		
		$ci->output->set_content_type('application/json');
		echo json_encode( $hasil );
	}

}

/* End of file Bcaapi.php */
/* Location: ./application/controllers/Bcaapi.php */