<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bcaapi {

	public $corp = "UATCORP001"; 
	public $url = "https://devapi.klikbca.com:9443"; 
	public $nomer_rekening = "0613005827"; 
	public $api_key = "a16c5bb4-49d1-4a12-9194-db3df367d893";
	public $api_secret = "2ad77de8-7f0e-4379-bce5-71d70529a611";
	public $timestamp = '';
	public $authen = 'Basic ZTMwNWE3NmEtNzhkMy00ZjkyLWI3MzQtYzIzYWU1OGM5N2Q4OjA0MDMxNzQzLTk2NDUtNGJjNy04NGU1LWM4OTQzNjE4YzJjOA==';

	public function bca_curl($method ='', $header='', $url='', $post='', $get='')
	{
		$ch = curl_init();
		$complete_url = $this->url . '' . $url;
    echo 'URL = '.$complete_url;
		curl_setopt($ch, CURLOPT_URL, $complete_url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, true);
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

	function bca_get($header='', $url='', $post='', $get='')
	{
      $curl = curl_init();
      $complete_url = $this->url . '' . $url;
      echo $complete_url;
      curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
      curl_setopt($curl, CURLOPT_URL, $complete_url);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
      curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
      curl_setopt($curl, CURLOPT_ENCODING, "");
      curl_setopt($curl, CURLOPT_MAXREDIRS,  10);
      curl_setopt($curl, CURLOPT_TIMEOUT,  30);
      curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
      $request = curl_exec($curl);
      $return = ($request === FALSE) ? curl_error($curl) : $request;
      curl_close($curl);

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
    echo 'stringToSign = '.$stringToSign.'<br>';
    $output['signature'] = hash_hmac('sha256', $stringToSign, $this->api_secret);
    $output['token'] = $this->token;
    $output['timestamp'] = $this->timestamp;

    return $output;

	}

	public function get_balance($sourceAccountId = [])
	{
		$sourceAccountId = array('0613005827');
		ksort($sourceAccountId);
    $arraySplit = implode(",", $sourceAccountId);
    $arraySplit = urlencode($arraySplit);
		$url = '/banking/v3/corporates/'.$this->corp.'/accounts/'.$arraySplit;
		$payload[] = null;
		$generate_signature = $this->signature('GET', $url);

		$header['Authorization'] = 'Bearer '.$generate_signature['token'];
		$header['X-BCA-Timestamp'] = $generate_signature['timestamp'];
		$header['X-BCA-Key'] = $this->api_key;
		$header['X-BCA-Signature'] = $generate_signature['signature'];
		$header['Content-Type'] = "application/json";
		$rs = $this->bca_curl('GET',$header, $url, json_encode($payload) );

		$ci =& get_instance();
		// $return = $rs->getBalanceResponse;
		// if ($return->parameters->responseCode == '001'){
		// 	$hasil = $return->parameters;
		// 	$insertt['keuangan_bank'] = 'BCA';
		// 	$insertt['keuangan_saldo'] = $hasil->accountBalance;
		// 	$insertt['keuangan_date'] = date('Y-m-d H:i:s');
		// 	$ci->db->insert('master_keuangan', $insertt);
		// }else{
		// 	$hasil = $return->parameters->errorMessage;
		// }

		$ci->output->set_content_type('application/json');
		// $data['url'] = $url;
		// $data['headers'] = json_encode($header);
		// $data['output'] = json_encode($rs);
		
		// echo json_encode( $data );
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
		$rs = $this->bca_curl($header, $url, json_encode($posts) );
		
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
		$rs = $this->bca_curl($header, $url, json_encode($posts) );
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
			$rs = $this->bca_curl($header, $url, json_encode($posts) );
			if (isset($rs->getInHouseInquiryResponse)){
				$hasil = $rs->getInHouseInquiryResponse->parameters->errorMessage;
			}else{
				$return = $rs->doPaymentResponse;
				if ($return->parameters->responseCode == '001'){
					$hasil = $return->parameters;
					$hasil->customerReferenceNumber = $nomer_ref;
					$insertt['trbank_bank'] = 'BCA';
					$insertt['trbank_masuk'] = '0';
					$insertt['trbank_keluar'] = $amount;
					$insertt['trbank_kode'] = $nomer_ref;
					$insertt['trbank_desc'] = $pesan;
					$insertt['trbank_tujuan'] = 'BCA';
					$insertt['trbank_no_rekening'] = 'BCA';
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