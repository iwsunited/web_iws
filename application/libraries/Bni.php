<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bni {

	public $client_id = "IDBNISVdTVU5JVEVE"; 
	public $url = "https://api.bni.co.id/"; 
	public $nomer_rekening = "8005758596"; 
	public $x_api_key = "9abcc704-0beb-460c-ae8c-d212f9f2b962";
	public $x_api_secret = "3d6ad0dd-bbbd-470d-9a4d-4b339dc9c5ab";
	public $api_client_id = "4db71d59-526b-4ba0-a5ab-8e4f4b67e3d6";
	public $api_client_secret = "6a6b60f0-c6b1-4f9f-a174-72678aa7b7e3";

	public function cekLimit($value='')
	{
		$ci =& get_instance();
		$ci->db->where('YEAR(counter_month)', date('Y'));
		$ci->db->where('MONTH(counter_month)', date('m'));
		$ci->db->where('counter_api', 'BNI');
		$cek = $ci->db->get('master_counter');
		if ($cek->num_rows() == 0){
			$return = 0;
		}else{
			$return = $cek->row()->counter_count;
		}
		return $return;
	}

	public function bni_curl($header='', $url='', $post='', $get='', $hit='true')
	{
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $this->url.''.$url);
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
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$return = curl_exec($ch);
		curl_close($ch);
		if ($hit == 'true'){
			the_counter('BNI');
		}

		return json_decode($return);
	}

	public function signature($payloads=''){
		// Create token header as a JSON string
		$header = json_encode([
		  'alg' => 'HS256',
		  'typ' => 'JWT'
		]);
		
		$payload = json_encode($payloads);

		// Encode Header to Base64Url String
		$base64UrlHeader = str_replace(
		  ['+', '/', '='], ['-', '_', ''], base64_encode($header)
		);
		// Encode Payload to Base64Url String
		$base64UrlPayload = str_replace(
		  ['+', '/', '='], ['-', '_', ''], base64_encode($payload)
		);
		// Create Signature Hash
		$signature = hash_hmac(
		  'sha256', $base64UrlHeader.".".$base64UrlPayload, $this->x_api_secret, true
		);
		
		// Encode Signature to Base64Url String
		$base64UrlSignature = str_replace(
		  ['+', '/', '='], ['-', '_', ''], base64_encode($signature)
		);
		// Create JWT
		$jwt = $base64UrlHeader.".".$base64UrlPayload.".".$base64UrlSignature;
		return $jwt;
	}

	public function get_token($value='')
	{
		$header = ["Content-Type: application/x-www-form-urlencoded", "Authorization: Basic NGRiNzFkNTktNTI2Yi00YmEwLWE1YWItOGU0ZjRiNjdlM2Q2OjZhNmI2MGYwLWM2YjEtNGY5Zi1hMTc0LTcyNjc4YWE3YjdlMw=="];
		$url = 'api/oauth/token';
		$post = "grant_type=client_credentials";
		$rs = $this->bni_curl($header,$url,$post,'nohit');
		return $rs->access_token;
	}

	public function get_balance()
	{
		$header = ["Content-Type: application/json", "x-api-key: ".$this->x_api_key];
		$payload = ["clientId" => $this->client_id, "accountNo" => $this->nomer_rekening];
		$signature = $this->signature($payload);
		$token = $this->get_token();
		$url = 'H2H/v2/getbalance?access_token='.$token;
		$post = ['signature' => $signature]; 
		$posts = array_merge($payload,$post);
		$rs = $this->bni_curl($header, $url, json_encode($posts) );

		$ci =& get_instance();
		$return = $rs->getBalanceResponse;
		if ($return->parameters->responseCode == '001'){
			$hasil = $return->parameters;
			$insertt['keuangan_bank'] = 'BNI';
			$insertt['keuangan_rekening'] = '8005758596';
			$insertt['keuangan_saldo'] = $hasil->accountBalance;
			$insertt['keuangan_date'] = date('Y-m-d H:i:s');
			$ci->db->insert('master_keuangan', $insertt);
		}else{
			$hasil = $return->parameters->errorMessage;
		}

		$ci->output->set_content_type('application/json');
		echo json_encode( $hasil );
	}

	public function cek_nomer_sama($ret='echo', $rekening='')
	{
		$ci =& get_instance();
		$rek = ($rekening == '')? post('no_rekening') : $rekening;
		$header = ["Content-Type: application/json", "x-api-key: ".$this->x_api_key];
		$payload = [
			"clientId" => $this->client_id, 
	    "customerReferenceNumber" => date('YmdHis').random_int(100000, 999999),
	    "accountNo" => $rek,
		];
		$signature = $this->signature($payload);
		$token = $this->get_token();
		$url = 'H2H/v2/getinhouseinquiry?access_token='.$token;
		$post = ['signature' => $signature]; 
		$posts = array_merge($payload,$post);
		$rs = $this->bni_curl($header, $url, json_encode($posts) );
		
		$return = $rs->getInHouseInquiryResponse;
		if ($return->parameters->responseCode == '001'){
			$hasil = $return->parameters;
		}else{
			$hasil = $return->parameters->errorMessage;
		}
		if ($ret == 'echo'){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil );
		}else{
			return $hasil;
		}
	}

	public function cek_nomer_lain($ret='echo', $rekening='', $kode ='')
	{
		$ci =& get_instance();
		$rek = ($rekening == '')? post('no_rekening') : $rekening;
		$kode_bank = ($kode == '')? post('kode_bank') : $kode;
		$header = ["Content-Type: application/json", "x-api-key: ".$this->x_api_key];
		$payload = [
			"clientId" => $this->client_id, 
	    "customerReferenceNumber" => date('YmdHis').random_int(100000, 999999),
	    "accountNum" => $this->nomer_rekening,
	    "destinationBankCode" => $kode_bank,
	    "destinationAccountNum" => $rek,
		];
		$signature = $this->signature($payload);
		$token = $this->get_token();
		$url = 'H2H/v2/getinterbankinquiry?access_token='.$token;
		$post = ['signature' => $signature]; 
		$posts = array_merge($payload,$post);
		$rs = $this->bni_curl($header, $url, json_encode($posts) );
		$return = $rs->getInterbankInquiryResponse;
		if ($return->parameters->responseCode == '001'){
			$hasil = $return->parameters;
		}else{
			$hasil = $return->parameters;
		}
		if ($ret == 'echo'){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil );
		}else{
			return $hasil;
		}
	}

	public function transfer_sesama($no_rekening='',$amount='',$pesan='', $cek = '',$ret='echo')
	{
		$ci =& get_instance();
		$header = ["Content-Type: application/json", "x-api-key: ".$this->x_api_key];
		$nomer_ref = date('YmdHis').random_int(100000, 999999);
		if ($cek != 'admin_operating'){
			$no_rekening = post('no_rekening');
			$amount = post('amount');
			$pesan = post('pesan');
		}

		if (($no_rekening == '') && ($amount == '') && ($pesan == '')){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil['message'] = 'transfer Gagal' ); 
		}else{

			$payload = [
				"clientId" => $this->client_id, 
		    "customerReferenceNumber" => $nomer_ref,
		    "paymentMethod" => "0", // ubah ke 2 jika ingin LLG atau 1 jika RTGS
		    "debitAccountNo" => $this->nomer_rekening,
		    "creditAccountNo" => $no_rekening,
		    "valueDate" => date('YmdHis'),
		    "valueCurrency" => "IDR",
		    "valueAmount" => $amount,
		    "remark" => $pesan,
		    /* 
					Tambahan jika ingin melakukan paymentMethod selain 0
					"destinationBankCode" => 'KODE BANK LAIN',
					"beneficiaryName" => 'NAMA PEMILIK REKENING',
					"beneficiaryAddress1" => 'ALAMAT PEMILIK REKENING',
					"chargingModelId" => 'OUR' // MEMANG SEPERTI INI
		    */
			];
			$signature = $this->signature($payload);
			$token = $this->get_token();
			$url = 'H2H/v2/dopayment?access_token='.$token;
			$post = ['signature' => $signature]; 
			$posts = array_merge($payload,$post);
			$rs = $this->bni_curl($header, $url, json_encode($posts) );
			if (isset($rs->getInHouseInquiryResponse)){
				$hasil = $rs->getInHouseInquiryResponse->parameters->errorMessage;
			}else{
				$return = $rs->doPaymentResponse;
				if ($return->parameters->responseCode == '001'){
					$hasil = $return->parameters;
					$hasil->customerReferenceNumber = $nomer_ref;
					$insertt['trbank_bank'] = 'BNI';
					$insertt['trbank_masuk'] = '0';
					$insertt['trbank_keluar'] = $amount;
					$insertt['trbank_kode'] = $nomer_ref;
					$insertt['trbank_desc'] = $pesan;
					$insertt['trbank_tujuan'] = 'BNI';
					$insertt['trbank_kodetrf'] = $return->parameters->bankReference;
					$insertt['trbank_no_rekening'] = $no_rekening;
					$insertt['trbank_nama_rekening'] = '';
					$insertt['trbank_created'] = date('Y-m-d H:i:s');
					$insertt['trbank_date'] = date('Y-m-d H:i:s');
					$ci->db->insert('master_trbank', $insertt);
				}else{
					$hasil = $return->parameters;
				}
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
				$rs = $this->bni_curl($header, $url, json_encode($posts) );

				if (isset($rs->getInterbankInquiryResponse)){
					$hasil = $rs->getInterbankInquiryResponse->parameters;
				}else{
					$return = $rs->getInterbankPaymentResponse;
					if ($return->parameters->responseCode == '001'){
						$hasil = $return->parameters;
						$insertt['trbank_bank'] = 'BNI';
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
		$rs = $this->bni_curl($header, $url, json_encode($posts) );
		$hasil = $rs->getPaymentStatusResponse->parameters;
		
		$ci->output->set_content_type('application/json');
		echo json_encode( $hasil );
	}

	public function cek_mutasi()
	{
		$ci =& get_instance();
		
		$payload = [
	    "corporateId" => "INDOWSGA",
	    "userId" => "IWS01",
	    "fromDate" => "20230301",
	    "toDate" => "20230303",
	    "transactionType" => "All",
	    "accountList" => "8005758596" 
		];
		$signature = $this->signature($payload);
		$token = $this->get_token();
		$bniDirectApi = hash('sha256', 'INDOWSGA+IWS01+'.$this->x_api_key);
		$header = ["Content-Type: application/json","x-signature" => $signature, "x-timestamp" => date('c'),"x-api-key: ".$this->x_api_key, 'bnidirect-api-key' => $bniDirectApi];
		$url = 'bnidirect/api/Account/InquiryTransaction?access_token='.$token;
		$post = ['signature' => $signature]; 
		$posts = array_merge($payload,$post);
		$rs = $this->bni_curl($header, $url, json_encode($payload) );
		echo 'Url : '.$this->url.$url;
		echo "<pre>";
		print_r ('Header : '. json_decode(json_encode($header)));
		echo "</pre>";
		echo "Token : ".$token;
		echo "<pre>";
		print_r ('Payload : '.json_encode($payload));
		echo "</pre>";
		echo "<pre>";
		print_r ('Signature : '.$signature);
		echo "</pre>";
		$hasil = $rs;
		
		$ci->output->set_content_type('application/json');
		echo "<pre>";
		print_r (json_encode( $hasil ));
		echo "</pre>";
	}

}

/* End of file Bni.php */
/* Location: ./application/controllers/Bni.php */