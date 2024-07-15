<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Whatsapp
{
	protected $ci;
	public $URL = 'https://app.ruangwa.id/api/';
	public $TOKEN = 'auRS13L3rbgTFuRhXGyUWEKFtV5jqTd8DWPXC8chfPjZPAD6xW';
	public $USERNAME = 'iwsunited';
	public $PASSWORD = 'passwordadmin123';
	public $NOMOR = '081331254447';
	public $URL_WEBHOOK = 'https://login.iwsunited.net/whatsapp/callback_wa';
	public $SENDER = 'IWS UNITED';
	public $PAKET = '2';

	public function __construct()
	{
    $ci =& get_instance();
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

	public function callback_wa($value='')
	{
		return true;
	}

	public function qrcode($value='')
	{
		$payload["token"] = $this->TOKEN;
		$response = $this->CURL('qrcode', json_encode($payload));
		return $response;
	}

	
	public function info($value='')
	{
		$payload["token"] = $this->TOKEN;
		$payload["username"] = $this->USERNAME;

		$response = $this->CURL('info', json_encode($payload));
		return $response;
	}

	public function device($value='')
	{
		$payload["token"] = $this->TOKEN;

		$response = $this->CURL('device', json_encode($payload));
		return $response;
	}

	public function send($nomor='',$pesan='',$code='')
	{
		$ci =& get_instance();
		if ($code != ''){
			$ci->db->where('wa_code', $code);
			$ci->db->delete('master_wa');
		}
		$code = random_int(100000,999999);
		$payload["token"] = $this->TOKEN;
		$payload["number"] = '62'.$nomor;
		$payload["message"] = $pesan."\n\nSemoga Sukses Bersama IWS. \niwsunited.co.id";
		$payload["messageid"] = $code;

		$response = $this->CURL('send_express', json_encode($payload));
		$id = '';
		$status = '';
		$message = ''; 
		if (isset($response->id)){
			$id = $response->id;
			$status = $response->status;
			$message = $response->message;
		}
		$object['wa_status'] = $status.' - '.$message;
		$object['wa_nomer'] = $nomor;
		$object['wa_text'] = $pesan."\n\nSemoga Sukses Bersama IWS. \niwsunited.co.id";
		$object['wa_nomorid'] = $id;
		$object['wa_code'] = $code;
		$ci->db->insert('master_wa', $object);
		return $response;
	}

	public function send_message($nomor='',$pesan='')
	{
		$code = random_int(100000,999999);
		$payload["token"] = $this->TOKEN;
		$payload["number"] = '62'.$nomor;
		$payload["message"] = $pesan."\n\nSemoga Sukses Bersama IWS. \niwsunited.co.id";
		// // $payload["date"] = date('Y-m-d');
		// // $payload["time"] = date('H:i-d');
		// $payload["date"] = '';
		// $payload["time"] = '';

		$response = $this->CURL('send_message', json_encode($payload));
		$id = '';
		$status = '';
		$message = '';
		if (isset($response->id)){
			$id = $response->id;
			$status = $response->status;
			$message = $response->message;
		}
		$object['wa_status'] = $status.' - '.$message;
		$object['wa_nomer'] = '62'.$nomor;
		$object['wa_text'] = $pesan."\n\nSemoga Sukses Bersama IWS. \niwsunited.co.id";
		$object['wa_nomorid'] = $id;
		$object['wa_code'] = $code;
		$ci =& get_instance();
		$ci->db->insert('master_wa', $object);
		return $response;
	}

	public function create_group($value='')
	{
		$code = random_int(100000,999999);
		$payload["token"] = $this->TOKEN;
		$payload["groupname"] = 'Group System IWS';
		$payload["numbers"] = '6281331254447';
		$payload["message"] = 'Test Group';

		$response = $this->CURL('create_group', json_encode($payload));
		echo "<pre>";
		print_r ($response);
		echo "</pre>";
	}

	public function add_number_group($value='')
	{
		$payload["token"] = $this->TOKEN;
		echo $this->TOKEN;
		$payload["groupid"] = '120363171291689645@g.us';
		$payload["numbers"] = '6285157511818';

		$response = $this->CURL('add_number_group', json_encode($payload));
		return $response;
	}

	public function send_message_group($pesan='')
	{
		$payload["token"] = $this->TOKEN;
		$payload["number"] = '120363171291689645@g.us';
		$payload["message"] = $pesan;

		$response = $this->CURL('send_message', json_encode($payload));
		return $response;
	}

}

/* End of file whatsapp.php */
/* Location: ./application/libraries/whatsapp.php */
