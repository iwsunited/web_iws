<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bcaapi2 {

	// Sandbox

		// public $corp = "UATCORP001"; 
		// public $url = "https://devapi.klikbca.com:9443"; 
		// public $nomer_rekening = "0613005827"; 
		// public $nomer_rekening2 = "0611111231"; 
		// public $api_key = "a16c5bb4-49d1-4a12-9194-db3df367d893";
		// public $api_secret = "2ad77de8-7f0e-4379-bce5-71d70529a611";
		// public $timestamp = '';
		// public $authen = 'Basic ZTMwNWE3NmEtNzhkMy00ZjkyLWI3MzQtYzIzYWU1OGM5N2Q4OjA0MDMxNzQzLTk2NDUtNGJjNy04NGU1LWM4OTQzNjE4YzJjOA==';

	// Productions
		public $corp = "H2HAUTO016"; 
		public $url = "https://devapi.klikbca.com:8443"; 
		public $nomer_rekening = "0333044444"; // ini untuk trf bonus
		public $nomer_rekening2 = "0333816706"; // ini 
		public $api_key = "b77cbfce-6f49-4ee5-a18d-859ce06011ef";
		public $api_secret = "edc9d02f-19b1-4425-a852-7abdc37fb643";
		public $timestamp = '';
		public $authen = 'Basic M2VkM2E3NDItYjNiYy00MmYyLTk2OWMtZmExYjhlYjFiYTYyOmM1YjkzYWQ2LWRkNWEtNDUzZC04YjRlLWEwN2MwMjk5ZGJkYg==';
		


	public function bca_curl($method ='', $header=[], $url='', $post='', $get='', $hit = 'true')
	{
		$ch = curl_init();
		$complete_url = $this->url . '' . $url;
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
     	$date = date('Y-m-d\TH:i:s');
      $ISO8601 = sprintf("$date.%s%s", substr(microtime(), 2, 3), date('P'));
      return $ISO8601;
  }

  public function get_token($value='')
	{
		$header = ["Content-Type: application/x-www-form-urlencoded", "X-SIGNATURE: cjCDSRIf8FIXGs28uVFhxBuRhgV/xEnMOxargNqkTwvgMqDMdyEfwqQ2PIFz891K0LE81dgNb2CEsJrGAG7tRTur68A0YEHpx8iXXWHD40+iSCgBa8o3QsVBB1ryP1d8FV+dMEeixUKw08fhQCsN1vqIJhPyZFkg2r3Sr8h+dzG4t7ldr7fTkO7wvEFT4LG9kTAEDqPNPW1P8bZqdHZUe6VDzqlUWO12Zu2wHofuzRjvXXVYDm1/lwhDmdJqVrvi9g8L5/PmLnzGkjcniJlpBGYYkGE0eA25bOdJEWdaklQjQDrFg+G8Pl4EnY3PXW1/u7ZwGU131mVy1kvUw801Yw=="];
		$url = '/apenapi/v1.0/access-token/b2b';
		$post = "grant_type=client_credentials";
		$rs = $this->bca_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function signature($method='',$url = '',$payloads=""){
		$this->token = $this->get_token();
		$this->timestamp = $this->generateIsoTime();

		$hash = hash("sha256", "");
    if ($payloads!= '') {
        $hash = hash("sha256", preg_replace('/\s+/', '', $payloads));
    }
    
    $stringToSign = $method . ":" . $url . ":" . $this->token . ":" . $hash . ":" . $this->timestamp;

    $output['signature'] = hash_hmac('sha256', $stringToSign, $this->api_secret);
    $output['token'] = $this->token;
    $output['timestamp'] = $this->timestamp;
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
			$key->AvailableBalance;
			$hasil = $key->AvailableBalance;
			$nama = ($key->AccountNumber == '0333044444') ? 'BCA444' : 'BCA706';
			$insertt['keuangan_bank'] = $nama;
			$insertt['keuangan_rekening'] = $key->AccountNumber;
			$insertt['keuangan_saldo'] = $key->AvailableBalance;
			$insertt['keuangan_date'] = date('Y-m-d H:i:s');
			$ci->db->insert('master_keuangan', $insertt);
		}

		return true;
	}

	public function transfer_sesama($where_data = array()) // AMAN
	{
		$ci =& get_instance();
		$nomer_ref = date('dHis');
		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :
				if ($key == 'no_rekening'){$no_rekening = $value;}
				if ($key == 'amount'){$amount = $value;}
				if ($key == 'secureid'){$secureid = $value;}
				if ($key == 'pesan'){$pesan = $value;}
			endforeach;
		endif;

		$userdata = userdata(['secure_id' => $secureid]);

		if (($no_rekening == '') && ($amount == '')){
			$ci->output->set_content_type('application/json');
			$hasil['status'] = false;
			$hasil['message'] = 'Gagal Transfer';
			return json_encode( $hasil ); 
		}else{
			$url = '/banking/corporates/transfers';
			$payload["CorporateID"] = $this->corp;
			$payload["SourceAccountNumber"] = $this->nomer_rekening;
			$payload["TransactionID"] =  $nomer_ref;
			$payload["TransactionDate"] = date('Y-m-d');
			$payload["ReferenceID"] = "0".date('Ymd');
			$payload["CurrencyCode"] = "IDR";
			$payload["Amount"] = $amount;
			$payload["BeneficiaryAccountNumber"] = $no_rekening;
			$payload["Remark1"] = $pesan;
			$payload["Remark2"] = 'Bonus '.date('Y-m-d');

			$generate_signature = $this->signature('POST', $url, json_encode($payload));
			
			$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json"];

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

	public function kode_bank($bank='')
	{
		$ci =& get_instance();
		$ci->db->where('bank_nama', $bank);
		$cek = $ci->db->get('master_bank');
		if ($cek->num_rows() == 0){
			return false;
		}else{
			return $cek->row();
		}
	}

	public function cek_rekening_beda($ret = 'echo', $no_rekening='', $kode_banks='') // aman
	{
		$ci =& get_instance();
		// $nomer_rekening = ($rekening == '')? post('no_rekening') : $rekening;
		$nomer_rekening = $no_rekening;
		$kode_bank = 0;
		if ($this->kode_bank($kode_banks) != false){
			$kode_bank = $this->kode_bank($kode_banks)->bank_bcacode;
			$url = '/banking/corporates/transfers/v2/domestic/beneficiaries/banks/'.$kode_bank.'/accounts/'.$nomer_rekening;
			$payload[] = null;
			
			$generate_signature = $this->signature('GET', $url);

			$header = ["Authorization: Bearer ".$generate_signature['token'], "X-BCA-Timestamp: ".$generate_signature['timestamp'], "X-BCA-Key: ".$this->api_key, "X-BCA-Signature: ".$generate_signature['signature'], "Content-Type: application/json", "channel-id : 95051", "credential-id: ".$this->corp];

			$rs = $this->bca_curl('GET',$header, $url, json_encode($payload) );
			
			if (isset($rs->ErrorCode)){
				$hasil['responseCode'] = '000';
				$hasil['Output'] = 'Bank Salah';
				$hasil['rs'] = json_encode($rs);
			}else{
				$hasil['url'] = $url;
				$hasil['rs'] = json_encode($rs);
				$hasil['responseCode'] = '001';
				$hasil['beneficiary_bank_code'] = $rs->beneficiary_bank_code;
				$hasil['beneficiary_account_number'] = $rs->beneficiary_account_number;
				$hasil['beneficiary_account_name'] = $rs->beneficiary_account_name;
			}
		}else{
			$hasil['responseCode'] = '000';
			$hasil['Output'] = 'Bank Salah';
			$hasil['Outputs'] = json_encode($this->kode_bank($kode_banks));
		}
		if ($ret == 'echo'){
			echo "<pre>";
			print_r ($hasil);
			echo "</pre>";
		}else{
			return $hasil;
		}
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