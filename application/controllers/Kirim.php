<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Kirim extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function _curl($method ='GET',$header=[], $url='', $data=[])
	{
		$curl = curl_init();
    // $header[] = "key: ";
    // $header[] = "Content-Type:	application/json;";
    $header = ["Content-Type: application/json", "key: 470bea2030759c6b6b9014fa7354fba0"];
    // $header = ["Content-Type: application/x-www-form-urlencoded", "key: 470bea2030759c6b6b9014fa7354fba0"];

    $ch = curl_init();
		$complete_url = 'https://rajaongkir.komerce.id/api/v1' . $url;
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

		return json_decode($return);

	}

	public function location($need='province', $data='', $ret='echo')
	{
		$method = 'GET';
		$header = [];
		$url = '/destination/'.$need.'/'.$data;
		$data = [];

		$ok = $this->_curl($method,$header,$url,$data);
		if ($ok->meta->code == 200){
			if ($ret != 'echo'){
				return $ok->data;
			}else{
				echo "<pre>";
				print_r ($ok->data);
				echo "</pre>";
			}
		}
		
	}

	public function city($provinsi='1', $ret = 'echo')
	{
		$method = 'GET';
		$header = [];
		$url = '/destination/city/'.$provinsi;
		$data = [];

		$ok = $this->_curl($method,$header,$url,$data);
		if ($ok->meta->code == 200){
			if ($ret != 'echo'){
				return $ok->data;
			}else{
				echo "<pre>";
				print_r ($ok->data);
				echo "</pre>";
			}
		}
		
	}

	public function district($city='1', $ret = 'echo')
	{
		$method = 'GET';
		$header = [];
		$url = '/destination/district/'.$city;
		$data = [];

		$ok = $this->_curl($method,$header,$url,$data);
		if ($ok->meta->code == 200){
			if ($ret != 'echo'){
				return $ok->data;
			}else{
				echo "<pre>";
				print_r ($ok->data);
				echo "</pre>";
			}
		}
		
	}



}

/* End of file  */
/* Location: ./application/controllers/ */