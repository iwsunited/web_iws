<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Whatsapp extends CI_Controller {

	public $URL = 'https://app.ruangwa.id/api/';
	public $TOKEN = 'vobnAX7nWhjeknn6nhaKLoVRn5NYH31kBLMdiZgonNogVYFhPP';
	public $USERNAME = 'iwsunited';
	public $PASSWORD = 'passwordadmin123';
	public $NOMOR = '081331254447';
	public $URL_WEBHOOK = 'https://login.iwsunited.net/whatsapp/callback_wa';
	public $SENDER = 'IWS UNITED';
	public $PAKET = '2';

	public function __construct()
	{
		parent::__construct();
	}

	function CURL($url, $post = '') {
		$ch = curl_init();
		$header = ["Content-Type: application/x-www-form-urlencoded"];
		$complete_url = $this->URL . '' . $url;
		
		$curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $complete_url);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($curl, CURLOPT_TIMEOUT,30);
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_decode($post));

		$response = curl_exec($curl); 
		curl_close($curl);

		return json_decode($response);
	}

	public function info()
	{
		
		$payload["token"] = $this->TOKEN;
		$payload["username"] = $this->USERNAME;

		$response = $this->CURL('info', json_encode($payload));
		echo "<pre>";
		print_r ($response);
		echo "</pre>";
		

	}

}

/* End of file  */
/* Location: ./application/controllers/ */