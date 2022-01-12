<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bri {

	public $corp_id = "J104408"; 
	public $briva_no = "77777"; 
	public $url = "https://sandbox.partner.api.bri.co.id";
	public $nomer_rekening = "888801000157508"; 
	public $api_client_id = "wR02yGQGfsSIbFBt51PAkxUdUSBc9llf";
	public $api_client_secret = "bHPxFV5nEzibAGrV";
	public $token = "";

	public function cekLimit($value='')
	{
		$ci =& get_instance();
		$ci->db->where('YEAR(counter_month)', date('Y'));
		$ci->db->where('MONTH(counter_month)', date('m'));
		$ci->db->where('counter_api', 'BRI');
		$cek = $ci->db->get('master_counter');
		if ($cek->num_rows() == 0){
			$return = 0;
		}else{
			$return = $cek->row()->counter_count;
		}
		return $return;
	}

	public function bri_curl($method ='', $header=[], $url='', $post='')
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
		if ($method == 'POST'){
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		}else{
			curl_setopt($ch, CURLOPT_HTTPGET, true);
		}
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$return = curl_exec($ch);

		curl_close($ch);
		// the_counter('BRI');

		return json_decode($return);
	}

	public function generateIsoTime()
  {
  	$date = gmdate("Y-m-d\TH:i:s");
    $ISO8601 = sprintf("$date.%sZ", substr(microtime(), 2, 3), date('P'));
    return $ISO8601;
    // return '2022-01-12T06:12:01.946Z';
  }

	public function signature($method = '', $url='', $requestBody='', $token= ''){
    
   	$timestamp = $this->generateIsoTime();
    
    $payload = 'path=' .$url. '&verb=' .$method. '&token=Bearer ' .$token. '&timestamp=' .$timestamp. '&body=' .$requestBody;
    // echo $payload;

    $signature['data'] = base64_encode(hash_hmac('sha256', $payload, $this->api_client_secret, true));
    $signature['timestamp'] = $timestamp;
		
		return $signature;
	}

	public function get_token($value='')
	{
		$header = ["Content-Type: application/x-www-form-urlencoded"];
		$url = '/oauth/client_credential/accesstoken?grant_type=client_credentials';
		$post = 'client_id='.$this->api_client_id.'&client_secret='.$this->api_client_secret;
		$rs = $this->bri_curl('POST',$header,$url,$post);
		return $rs->access_token;
		// return  'OhEHcuVBnreRGubyMUANMpiJtqvG';
	}

	public function get_balance()
	{
		$payload = '';
		$token = $this->get_token();
		$url = '/v2/inquiry/'.$this->nomer_rekening;
		$method = 'GET';
		$signature = $this->signature($method, $url, $payload, $token);
		$header = ["Authorization: Bearer ".$token." ", "BRI-Signature: ".$signature['data']." " , "BRI-Timestamp: ".$signature['timestamp']." "];
		
		$rs = $this->bri_curl($method,$header,$url,$payload);

		$ci =& get_instance();
		$return = $rs;
		if ($return->responseCode == '0100'){
			$hasil = $return->Data;
			$insertt['keuangan_bank'] = 'BRI';
			$insertt['keuangan_rekening'] = $this->nomer_rekening;
			$insertt['keuangan_saldo'] = $hasil->sourceAccountBalace;
			$insertt['keuangan_date'] = date('Y-m-d H:i:s');
			// $ci->db->insert('master_keuangan', $insertt);
		}else{
			$hasil = $return->errorDescription;
		}

		$ci->output->set_content_type('application/json');
		echo json_encode( $hasil );
	}

	public function cek_nomer_sama($ret='echo', $rekening='888801000157506')
	{
		$ci =& get_instance();
		$rek = ($rekening == '')? post('no_rekening') : $rekening;
		$method = 'POST';
		$token = $this->get_token();
		$url = '/v3.1/transfer/internal/accounts';

		$payload = [
			"sourceAccount" => $this->nomer_rekening, 
	    "beneficiaryAccount" => $rek
		];

		$signature = $this->signature($method, $url, json_encode($payload), $token);
		$header = ["Authorization: Bearer ".$token." ", "Content-Type: application/json", "BRI-Signature: ".$signature['data']." " , "BRI-Timestamp: ".$signature['timestamp']." "];
		
		$rs = $this->bri_curl($method,$header,$url,json_encode($payload));
		
		$return = $rs;
		if ($return->responseCode == '0100'){
			$hasil = $return->data;
		}else{
			$hasil = $return->errorDescription;
		}
		if ($ret == 'echo'){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil );
		}else{
			return $hasil;
		}
	}

	public function cek_nomer_lain($ret='echo', $rekening='8888123123', $kode ='014')
	{
		$ci =& get_instance();
		$rek = ($rekening == '')? post('no_rekening') : $rekening;
		$code = ($kode == '')? post('kode_bank') : $kode;
		$method = 'GET';
		$token = $this->get_token();
		$url = '/v2/transfer/external/accounts';
		$param = '?bankcode='.$code.'&beneficiaryaccount='.$rek;

		$payload = '';

		$signature = $this->signature($method, $url, $payload, $token);
		$header = ["Authorization: Bearer ".$token." ", "BRI-Signature: ".$signature['data']." " , "BRI-Timestamp: ".$signature['timestamp']." "];
		
		$rs = $this->bri_curl($method,$header,$url.$param,$payload);
		
		$return = $rs;
		$hasil['code'] = $return->responseCode;
		if ($return->responseCode == '0600'){
			$hasil['name'] = $return->Name;
		}else{
			$hasil['name'] = $return->errorDescription;
		}
		if ($ret == 'echo'){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil );
		}else{
			return json_encode($hasil);
		}
	}

	public function transfer_sesama($rekening='888801000157508',$amount='11000',$pesan='Test Kirim', $cek = '',$ret='echo')
	{
		$ci =& get_instance();
		$rek = ($rekening == '')? post('no_rekening') : $rekening;
		$amount = ($amount == '')? post('amount') : $amount;
		$pesan = ($pesan == '')? post('pesan') : $pesan;

		$method = 'POST';
		$token = $this->get_token();
		$url = '/v3.1/transfer/internal';
		$nomer_ref = date('Ymd').'--'.time();
		$payload = [
		    "noReferral" => $nomer_ref,
		    "sourceAccount" => "888801000157508", //$this->nomer_rekening
		    "beneficiaryAccount" => $rek,
		    "amount" => $amount.".00",
		    "feeType" => "BEN",
		    "transactionDateTime" => date('d-m-Y H:i:s'),
		    "remark" => $pesan
		];

		$signature = $this->signature($method, $url, json_encode($payload), $token);
		$header = ["Authorization: Bearer ".$token." ", "Content-Type: application/json", "BRI-Signature: ".$signature['data']." " , "BRI-Timestamp: ".$signature['timestamp']." "];
		
		$rs = $this->bri_curl($method,$header,$url,json_encode($payload));
		
		if ($rs->responseCode != '0200'){
			$hasil = $rs->errorDescription;
		}else{
			$return = $rs;
			if ($return->responseCode == '0200'){
				$hasil = $return;
				$insertt['trbank_bank'] = 'BRI';
				$insertt['trbank_masuk'] = '0';
				$insertt['trbank_keluar'] = $amount;
				$insertt['trbank_kode'] = $nomer_ref;
				$insertt['trbank_kodetrf'] = $return->JournalSeq;
				$insertt['trbank_desc'] = $pesan;
				$insertt['trbank_tujuan'] = 'BRI';
				$insertt['trbank_no_rekening'] = $rek;
				$insertt['trbank_nama_rekening'] = '';
				$insertt['trbank_created'] = date('Y-m-d H:i:s');
				$insertt['trbank_date'] = date('Y-m-d H:i:s');
				$ci->db->insert('master_trbank', $insertt);
			}else{
				$hasil = $return;
			}
		}

		if ($ret == 'echo'){
			$ci->output->set_content_type('application/json');
			echo json_encode( $hasil );
		}else{
			return $hasil;
		}
		
	}

	public function transfer_berbeda($rekening = '8888123123',$amount = '11000',$kode_bank = '014',$ret='echo')
	{
		$ci =& get_instance();
		$rek = ($rekening == '')? post('no_rekening') : $rekening;
		$amount = ($amount == '')? post('amount') : $amount;
		$kode_bank = ($kode_bank == '')? post('kode_bank') : $kode_bank;

		$method = 'POST';
		$token = $this->get_token();
		$url = '/v2/transfer/external';
		$nomer_ref = date('Ymd').'--'.time();

		$cek_nama_rekening = json_decode($this->cek_nomer_lain('ret', $rek, $kode_bank));

		if ($cek_nama_rekening->code == '0600'){
			$payload = [
			    "noReferral" => $nomer_ref,
			    "bankCode" => $kode_bank,
			    "sourceAccount" => "888801000157508", //$this->nomer_rekening
			    "beneficiaryAccount" => $rek,
			    "beneficiaryAccountName" => $cek_nama_rekening->name,
			    "amount" => $amount.".00",
			];

			$signature = $this->signature($method, $url, json_encode($payload), $token);
			$header = ["Authorization: Bearer ".$token." ", "Content-Type: application/json", "BRI-Signature: ".$signature['data']." " , "BRI-Timestamp: ".$signature['timestamp']." "];
			
			$rs = $this->bri_curl($method,$header,$url,json_encode($payload));
			
			if ($rs->responseCode != '0700'){
				$hasil = $rs->errorDescription;
			}else{
				$return = $rs;
				if ($return->responseCode == '0700'){
					$hasil = $return;
					$hasil->noref = $nomer_ref;
					$insertt['trbank_bank'] = 'BRI';
					$insertt['trbank_masuk'] = '0';
					$insertt['trbank_keluar'] = $amount;
					$insertt['trbank_kode'] = $nomer_ref;
					$insertt['trbank_kodetrf'] = $return->JurnalSeq;
					$insertt['trbank_desc'] = '';
					$insertt['trbank_tujuan'] = $kode_bank;
					$insertt['trbank_no_rekening'] = $rek;
					$insertt['trbank_nama_rekening'] = $cek_nama_rekening->name;
					$insertt['trbank_created'] = date('Y-m-d H:i:s');
					$insertt['trbank_date'] = date('Y-m-d H:i:s');
					$ci->db->insert('master_trbank', $insertt);
				}else{
					$hasil = $return;
					$hasil['noref'] = $nomer_ref;
				}
			}
		}else{
			$rs['message'] = 'Nomer rekening Salah';
		}

		if ($ret == 'echo'){
			$ci->output->set_content_type('application/json');
			echo json_encode( $rs );
		}else{
			return $rs;
		}
	}

}

/* End of file Bri.php */
/* Location: ./application/controllers/Bri.php */