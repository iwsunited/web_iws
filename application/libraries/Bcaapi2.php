<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bcaapi2 {

		public $corp = "uatcorp001"; 
		public $url = "https://sandbox.bca.co.id"; 
		public $nomer_rekening = "0613005908"; 
		public $nomer_rekening2 = "0611111231"; 
		public $client_id = "7ea6bed2-0be2-409e-adfb-f344d60f9017"; 
		public $client_secret = "a8fcb295-7d44-4981-890c-c9c87c4480f7"; 
		public $private_key = "-----BEGIN PRIVATE KEY----- MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQCe5ktDYufsqjv8HH78fzloRa6DjuDMMD8YxVCc3uQYOPxN2IWb2cNs/pG3NnO6cfuqnEvUgvougsUMhVUVl1n670pA2B2eiOQdsYPNxZsSUVPHUjg1ZHSWn5yNxMZ9MIZv1DhZVzdiRMtAw66jTyF9BleCcjq/oW3uHqKWGtepOJVHNtgLz9MGJTzEXb0uEOOK0uCuJK+VMMqKXlUhMZur2Bah99D6vuMnmpmCnNQEvVj4MqhFQHD4uzW6qq2IevwHVbk8wPOq1HByftBQW/fowdtJKfSRaUf6dShHBrdcHDWlu+5TOB7LcbUY7oKFDk8NGdrHQiRaKlgLfU2BGHVVAgMBAAECggEAUseq4fo+1N6CzX6S8TveTmIu3j6rAfUIigERVAgSUEQvvOZWBLFXzAp7IzVs6O7Eq0ctghKR/3UE7tbvUoY8zCupRUrRc2vhW07FWYfel5ZizO4adkZVLrsMNhcTSNjk0JGAoZp8Meeg86Z97nok+hs5r62OyZJx0KGJFiX5wB/ziNwBlrc5asxGk4DhwGsSILrpi+3/xTdTeUu1kAnSREHSEgunGW+VFE/lGXiG8gd254m6MW8nRlaKnSODlZd3+YRKbbRUAaZ/GyTdwMZZrptn9H+ZSRMl0Z9sS0pe8LmJM5eqiCjqCLaxeJ/nEQeJm5x3L1JQpGsnGVfZjDZowQKBgQDrevLyjZzFFJisTMBV1pe+KQuP0hF9SJqgzOXeMMMxnM93kC4obimgAcmJmiHUnWWLt1UGyut96kUZIkdZg3rj/rBrk2uKrnyrgdbhEtPtfWGJFSItLfcZcTBr+VoGWqqKEMhMFcVqxFTA8sY3Xzv6vzcrPtGtX0Q9PEj1Qo9A2QKBgQCsvv89kz98PYl+qx2oHZEXQcyEeGI6ibfDq98EYpoYjcflNSpzQm/QHNtLQLiJ9t5TW1gi/cNry24FiJTADw4O/6k3wIbuAIm7HsjUVwJYoeTtn98Q2Ymsksv4yu7K/F8qXb6ELIlYlXOV19ZERcJLKbbQ2yl88Ww7+i0reu0K3QKBgAn/45c3OkQINt+CNtyuSy1REuOdmQ6H6cEQUmaYDYHq1ciO/9bJrszTpppISE1+DZTcSSkLrupe62ZA1WTQt4Q9CYLX9MYj2Llzvws5wHQiUeT/V78xZ3/WFadQJGmGqh1Izyij+Akroym6ZX5udd6VBiO4/DBvjjdHexWnKOwpAoGBAJ5/0OnKhWGVhOa4UsnB9zKDqQeS/W4Alp/uvv3jCsikrljcY0rGFpm5IGz3wVq1LGEHWuMgO4JYcWaaXwGpzphsc/M3r5YI4FbUdCiAfSKdyNNO8Pkg4HV7a7OnX1rYHOlegkP8KTkiR5+hHnQeHZuhdqBDttlxGoIdlfxjGcPxAoGBALSkWh2WzX+rt5Q8jA2nPoj01Je2KXt1NkwWVddaYhI4M65Wsdi2qvi5nradXzOs2p2E/VuoJ0nDotPPxrzdygZ3at0teyGlYEAnfIJPacA3G9FD73smM/2CkVAbaMVt6kNZuVFypnEhMbf6A8SKbH0/N4QBo0GBAXH7OmA0hkSp -----END PRIVATE KEY-----"; 
		public $public_key = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAnuZLQ2Ln7Ko7/Bx+/H85aEWug47gzDA/GMVQnN7kGDj8TdiFm9nDbP6RtzZzunH7qpxL1IL6LoLFDIVVFZdZ+u9KQNgdnojkHbGDzcWbElFTx1I4NWR0lp+cjcTGfTCGb9Q4WVc3YkTLQMOuo08hfQZXgnI6v6Ft7h6ilhrXqTiVRzbYC8/TBiU8xF29LhDjitLgriSvlTDKil5VITGbq9gWoffQ+r7jJ5qZgpzUBL1Y+DKoRUBw+Ls1uqqtiHr8B1W5PMDzqtRwcn7QUFv36MHbSSn0kWlH+nUoRwa3XBw1pbvuUzgey3G1GO6ChQ5PDRnax0IkWipYC31NgRh1VQIDAQAB';
		public $timestamp = '';
		public $authen = 'Basic ZTMwNWE3NmEtNzhkMy00ZjkyLWI3MzQtYzIzYWU1OGM5N2Q4OjA0MDMxNzQzLTk2NDUtNGJjNy04NGU1LWM4OTQzNjE4YzJjOA==';

	// Productions
		// public $corp = "H2HAUTO016"; 
		// public $url = "https://devapi.klikbca.com:8443"; 
		// public $nomer_rekening = "0333044444"; // ini untuk trf bonus
		// public $nomer_rekening2 = "0333816706"; // ini 
		// public $api_key = "b77cbfce-6f49-4ee5-a18d-859ce06011ef";
		// public $api_secret = "edc9d02f-19b1-4425-a852-7abdc37fb643";
		// public $timestamp = '';
		// public $authen = 'Basic M2VkM2E3NDItYjNiYy00MmYyLTk2OWMtZmExYjhlYjFiYTYyOmM1YjkzYWQ2LWRkNWEtNDUzZC04YjRlLWEwN2MwMjk5ZGJkYg==';
		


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
      return $date.'+07:00';
  }

  public function signature_token(){
		$this->timestamp = $this->generateIsoTime();
    $stringToSign = $this->client_id."|".$this->timestamp;
    $url = '/api/v1/utilities/signature-auth';
    $header = ["X-CLIENT-KEY: ".$this->client_id." ", "Private_Key: ".$this->private_key."","X-Timestamp: ".$this->timestamp];
    $output = $this->bca_curl('POST',$header,$url,'','nohit');
    return $output->signature;

	}

  public function get_token($value='')
	{
		$url = '/apenapi/v1.0/access-token/b2b';
		$post['grantType'] = 'client_credentials';
		// $posts = json_encode($post);
		$posts = '{"grantType":"client_credentials"}';
		// $signature = $this->signature_token();
		$header = ["Content-Type: application/json","X-CLIENT-KEY: ".$this->client_id."", "X-SIGNATURE: USkfcNULU4CwdwK2ewzvsls0pKAolYaYusreLO421FpSVw6tICAASdI9pDyXnu6ag3mxZ9xgnQ/0EpzFa0bQMgtQ+NWCyMAnU15T/s/sHKm7dACFEgNghLdupCMJfVzi+9YpsA9AXm5G3l2mPiPSlCZdSqUqbjQBTSV0lsdrNPw0aTIuUQM2S0oO4fJR/2YXByamydkJgRIQVQk4fKldFR5EJxyTbrg4djAdVWmYf2qskvzB1yiJqd9ZDkvlYsoCn9Ox0TLSH386a5e5WgnVN1LQF/QYhL2m8VVcDjpjp6vs+pDXiiLrZUt1XxluFC6fJTDq/ySoLgi7SkPyhI997Q==","X-TIMESTAMP: 2024-07-03T20:26:05+07:00"];
		// $header = ["Content-Type: application/json","X-CLIENT-KEY: ".$this->client_id." ", "X-SIGNATURE: ".$signature."","X-TIMESTAMP: ".$this->timestamp];
		$rs = $this->bca_curl('POST',$header,$url,$posts,'nohit');
		echo "<pre>Header : ";
		print_r ($header);
		echo "</pre>";
		echo "<pre>Body : Json";
		print_r ($posts);
		echo "</pre>";
		echo "<pre>Results : ";
		print_r ($rs);
		echo "</pre>";
		return $rs;
	}

	public function signature($method='',$url = '',$payloads=""){
		// $this->token = $this->get_token();
		$this->timestamp = $this->generateIsoTime();

		$hash = hash("sha256", "");
    if ($payloads!= '') {
        $hash = hash("sha256", preg_replace('/\s+/', '', $payloads));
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