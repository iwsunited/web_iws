<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Kirim extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function province($value='')
	{
		$method = 'GET';
		$header = [];
		$url = '/destination/province';
		$data = [];

		$ok = $this->_curl($method,$header,$url,$data);
		echo "<pre>";
		print_r ($ok);
		echo "</pre>";
	}

	public function _curl($method ='GET',$header=[], $url='', $data=[])
	{
		$curl = curl_init();
    // $header[] = "key: ";
    // $header[] = "Content-Type:	application/json;";
    $header = ["Content-Type: application/json", "key: 470bea2030759c6b6b9014fa7354fba0"];
    // $header = ["Content-Type: application/x-www-form-urlencoded", "key: 470bea2030759c6b6b9014fa7354fba0"];

    curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
    curl_setopt($curl, CURLOPT_URL, "https://rajaongkir.komerce.id/api/v1");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($curl, CURLOPT_ENCODING, "");
    curl_setopt($curl, CURLOPT_MAXREDIRS,  10);
    curl_setopt($curl, CURLOPT_TIMEOUT,  30);
    if ($method != 'GET'){
			curl_setopt($curl, CURLOPT_POST, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
		}else{
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST,  'GET');
			curl_setopt($curl, CURLOPT_HTTPGET, true);
		}
    curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1); 
    $request = curl_exec($curl);
    $return = ($request === FALSE) ? curl_error($curl) : $request;
    curl_close($curl);

    echo "<pre>";
    print_r (json_decode($return));
    echo "</pre>"; //https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost


    // return json_decode($return);
    // return json_decode($return)->rajaongkir->results;
	}

}

/* End of file  */
/* Location: ./application/controllers/ */