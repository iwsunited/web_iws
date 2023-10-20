<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whatsapp
{
	protected $ci;

	public $userkey = '7v7922egcy4zko6zisgg';
	public $passkey = 'vzw371iyvhew1up5hdjq';
	public $telepon = '+6281331254440';
	public $instance = '231887';
	public $url = 'http://iwsunited.zenziva.co.id/api/';

	public function __construct()
	{
    $this->ci =& get_instance();
	}

	public function info($value='')
	{
		// $payload["token"] = $this->TOKEN;
		// $payload["username"] = $this->USERNAME;

		// $response = $this->CURL('info', json_encode($payload));
		return true;
	}

	public function device($value='')
	{
		// $payload["token"] = $this->TOKEN;

		// $response = $this->CURL('device', json_encode($payload));
		return true;
	}

	public function cekBalance(){
		ini_set("allow_url_fopen", 1);
		// return json_decode(json_decode(json_encode(file_get_contents('https://gsm.zenziva.net/api/balance/?userkey=20t1ni&passkey=f506661d6e034134bf97b137'))));
		if (is_connected()){
			$stream_default_opts = [
			  'ssl' => [
			    'verify_peer'=>false,
			  ]
			];
			stream_context_set_default($stream_default_opts);
			return 'Credit : ' .angka(json_decode(json_decode(json_encode(file_get_contents($this->url.'balance/?userkey='.$this->userkey.'&passkey='.$this->passkey))))->credit);
		}else{
			return 'ERROR';
		}
	}

	public function cekExpired($value='')
	{
		if (is_connected()){
			$stream_default_opts = [
			  'ssl' => [
			    'verify_peer'=>false,
			  ]
			];
			stream_context_set_default($stream_default_opts);
			return json_decode(json_decode(json_encode(file_get_contents($this->url.'balance/?userkey='.$this->userkey.'&passkey='.$this->passkey)), false))->expired;
		}else{
			return '#############';
		}
	}

	public function send($tel='', $message = '',$code='')
	{
		$ci =& get_instance();
		// if ($_SERVER['HTTP_HOST'] != 'localhost'){

			$ci->db->where('wa_text', $message);
			$cek_wa = $ci->db->get('master_wa');
			if ($cek_wa->num_rows() == 0){
				if ($tel[0] == '0'){
					$telepon = $tel;
				}else if ($tel[0] == '+'){
					$telepon = substr($tel, 1);
				}else{
					$telepon = '0'.$tel;
				}

				$url = 	$this->url.'WAsendMsg/';
				$this->the_curl($url,['userkey' => $this->userkey,'passkey' => $this->passkey,'instance' => $this->instance,'nohp' => $telepon,'pesan' => $message]);

				$isi_wa['wa_nomer'] = $telepon;
				$isi_wa['wa_text'] = $message;
				$isi_wa['wa_created'] = date('Y-m-d H:i:s');
				$ci->db->insert('master_wa', $isi_wa);
			}
		// }
  }

  public function add_contact($nama='', $noHp='')
  {
		$url = 	$this->url.'addkontak/';
		$this->the_curl($url,['userkey' => $this->userkey,'passkey' => $this->passkey,'nama' => $nama,'nohp' => $noHp]);
  }

  public function the_curl($url,$payloads)
  {
  	$curlHandle = curl_init();
		curl_setopt($curlHandle, CURLOPT_URL, $url);
		curl_setopt($curlHandle, CURLOPT_HEADER, 0);
		curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($curlHandle, CURLOPT_TIMEOUT,30);
		curl_setopt($curlHandle, CURLOPT_POST, 1);
		curl_setopt($curlHandle, CURLOPT_POSTFIELDS, $payloads);
		$results = json_decode(curl_exec($curlHandle), true);
		curl_close($curlHandle);
  }

}

/* End of file whatsapp.php */
/* Location: ./application/libraries/whatsapp.php */
