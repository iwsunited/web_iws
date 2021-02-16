<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Smsmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function cekBalance(){
		return json_decode(json_decode(json_encode(file_get_contents('https://gsm.zenziva.net/api/balance/?userkey=20t1ni&passkey=c3lc0mt3k'))));
	}

	public function send_wa($to='', $mail = '')
	{
		$userkey = '20t1ni';
		$passkey = 'c3lc0mt3k';
		$telepon = $to;
		$message = $mail;
		$url = 'https://console.zenziva.net/wareguler/api/sendWA/';
		$curlHandle = curl_init();
		curl_setopt($curlHandle, CURLOPT_URL, $url);
		curl_setopt($curlHandle, CURLOPT_HEADER, 0);
		curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($curlHandle, CURLOPT_TIMEOUT,30);
		curl_setopt($curlHandle, CURLOPT_POST, 1);
		curl_setopt($curlHandle, CURLOPT_POSTFIELDS, array(
		    'userkey' => $userkey,
		    'passkey' => $passkey,
		    'to' => $telepon,
		    'message' => $message
		));
		$results = json_decode(curl_exec($curlHandle), true);
		curl_close($curlHandle);
  }

}

/* End of file  */
/* Location: ./application/models/ */