<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Paymentapi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function choose($value='')
	{
		$data['price'] = uang(post('price'));
		echo json_encode($data);
	}

	public function BNI_CEK_VA($trx_id='shop-1838344142')
	{	
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = '16003';
		$secret_key = 'db07e1e477f4f54035783b55ae6ceb51';
		$url = 'https://apibeta.bni-ecollection.com/';

		$data_asli = array(
			'type' => 'inquirybilling',
			'client_id' => $client_id,
			'trx_id' => $trx_id, 
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			// handling jika gagal
			echo "<pre>";
			print_r ($response_json);
			echo "</pre>";
		}
		else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			echo "<pre>";
			print_r ($data_response);
			echo "</pre>";
		}

	}

	public function BNI_CREATE_VA($type='inquirybilling',$va='9881600300000002')
	{
		
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = '16003';
		$secret_key = 'db07e1e477f4f54035783b55ae6ceb51';
		$url = 'https://apibeta.bni-ecollection.com/';

		$data_asli = array(
			'type' => 'createbilling',
			'client_id' => $client_id,
			'trx_id' => 'shop-'.mt_rand(), 
			'trx_amount' => 2000000,
			'billing_type' => 'c',
			'datetime_expired' => date('c', time() + 2 * 3600), // billing will be expired in 2 hours
			'virtual_account' => $va,
			'customer_name' => 'Mr. Andreas',
			'customer_email' => '',
			'customer_phone' => '',
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			// handling jika gagal
			echo "<pre>";
			print_r ($response_json);
			echo "</pre>";
		}
		else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			// $data_response will contains something like this: 
			// array(
			// 	'virtual_account' => 'xxxxx',
			// 	'trx_id' => 'xxx',
			// );
			echo "<pre>";
			print_r ($data_response);
			echo "</pre>";
		}

	}

	function BNI_CURL($url, $post = '') {
		$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($post)
		{
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		}

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if(empty($rs)){
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		return $rs;
	}

}

/* End of file  */
/* Location: ./application/controllers/ */