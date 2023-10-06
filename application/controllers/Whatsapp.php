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
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
	
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		echo "<pre>";
		print_r ($post);
		echo "</pre>";
		$return = curl_exec($ch);
		curl_close($ch);

		return json_decode($return);
	}

	public function info()
	{
		$data = [
			'token' => $this->TOKEN,
			'username' => $this->USERNAME,
		];
		
		$payload["token"] = $this->TOKEN;
		$payload["username"] = $this->USERNAME;

		$response = $this->CURL('info', json_encode($data));
		$response2 = $this->CURL('info', json_encode($payload));
		
		echo "<pre>";
		print_r ($response);
		echo "</pre>";echo "<pre>";
		print_r ($response2);
		echo "</pre>";
		

	}

}

/* End of file  */
/* Location: ./application/controllers/ */