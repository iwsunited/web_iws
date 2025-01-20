<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Openapi extends CI_Controller {

	//PASSWORD BCA KUM2FPHM

	public $timestamp = '';
	public $client_id = "IWSxBCA25"; 
	public $client_secret = "h46si47s-7593-1674-hj46-i017n4k4h1yng"; 
// 	public $public_key = "-----BEGIN PUBLIC KEY-----
// MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA2LZkMU+yemb14+eKdwuQKUZMM1fK/XKKZAZDcYQ4dgN6q11IDUCr22txaP7gmnyHpFyJHcu4FEbVbnEJp9w8hCisiJTUsqT79aqzySYDK01j650NQUIDQWPBVBcoL4Cv1fGwd0rLoGaGrzQLekoqEUloXX9e0k2P+JeDzNnldX01+0V1gXq3c4wSYtrpovVbdMHqvj1toFUyZjVN2wUUJaUs2fC/IZvqpw5p5Bwak33J8e5soJ+i/ij7rttZoq+brHbgg5KwmGdIL7jUqLUx1uJZUPOVM+GwvKXau/7VZKCU1XWnYo7NCYyhoIdIXSRjotW3WFvXXQdXrsvQHxHFSwIDAQAB
// -----END PUBLIC KEY-----";
	public $public_key = "-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA6pTYBc5uIYmeURnQvhvWeGnzAMERfIOHMncqHvx14981RZH1pcfCi66ESoR/Qr2oL05d92dq7bxkUFHNQ/0+YX8KchbsTCYiT9xwi2ufMRPJu2hmFWqfvCU0qYTb1K2yX7w8lNZYAj+25xGzcgUdOU5ft1w/RKoeu6ifaCtNOwdEnuF7ZaH+aTZwm5Ylws3iqc33WnQqqxOQuIR1uYzsoVnceQSs6rsRL43+ctUGsXtKj5cLzeHjIGp/Qd35qzXryz2akJgDzgdTOXYs1MWegujOD8LnL9zjcbFeU3zm0f0rtbsV3dF8bwvxDbt3LzwwLLskWJODCBE63IKJSf/bzQIDAQAB
-----END PUBLIC KEY-----";
	public $chanel_id = '95231';
	public $partner = '13769';


	public $token = '';
	// public $CompanyCode = '13769';
	public $CompanyCode = '95051';

	public function __construct()
	{
		parent::__construct();
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		header("Access-Control-Allow-Origin: *");
		header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
		header("Access-Control-Allow-Headers: Content-Type, Content-Length, Accept-Encoding");
	}

	public function generateIsoTime()
  {
     	$date = date('Y-m-d\TH:i:sP');
      return $date;
  }

	public function verify($client_id,$timestamp,$signature)
	{
		$pubkeyid = openssl_pkey_get_public($this->public_key);

		$data = $client_id."|".$timestamp;
		$ok = openssl_verify($data, base64_decode($signature), $pubkeyid, "SHA256");
		
		if ($ok == 1) {
		    return true;
		} elseif ($ok == 0) {
		    return false;
		}
	}

	public function cek_signatures()
	{
		$pubkeyid = openssl_pkey_get_public($this->public_key);

		$json = file_get_contents('php://input');
  	$post = json_decode($json);

  	$client_id = $post->client_id;
		$timestamp = $post->timestamp;
		$signature = $post->signature;

		$data = $client_id."|".$timestamp;
		$ok = openssl_verify($data, base64_decode($signature), $pubkeyid, "SHA256");
		echo "1a<br><pre>";
		print_r ($ok);
		echo "</pre>2<br>";

		echo "<pre>";
		print_r ($post);
		echo "</pre>";
		if ($ok == 1) {
		    return 'true';
		} elseif ($ok == 0) {
		    return 'false';
		}
	}

	public function hashbody($body='')
  {
    $body = json_decode($body);
    return strtolower(hash('sha256', $body));
  }

  public function cek_hash()
  {
  	$json = file_get_contents('php://input');
  	$post = json_decode($json);

  	$timestamp = $post->Timestamp;
		$endpoinurl = $post->Endpoint;
		$payload = $post->body;
		$accesstoken = $post->accesstoken;
		echo 'Payload : ';
		echo $data = "POST:".$endpoinurl.':'.$accesstoken.':'.$payload.':'.$timestamp;
		echo "\n Signature : ";
		echo $signature = base64_encode(hash_hmac('SHA512', $data, $this->client_secret, true));

  }

  public function make_signature_service()
	{
		$header = apache_request_headers();
		$accesstoken = explode('Bearer ', $header['Authorization'])[1];
		$timestamp = $header['X-Timestamp'];
		$endpoinurl = $header['X-Endpoint'];
		$body = json_encode(file_get_contents('php://input'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
		
		$payload = $this->hashbody($body);
		$data = "POST:".$endpoinurl.':'.$accesstoken.':'.$payload.':'.$timestamp;
    	$str['signature'] = base64_encode(hash_hmac('SHA512', $data, $this->client_secret, true));
		echo json_encode($str);
	}

	public function verify2($endpoinurl='')
	{
		$header = apache_request_headers();
		$accesstoken = explode('Bearer ', $header['Authorization'])[1];
		$timestamp = $header['X-Timestamp'];
		$signature = $header['X-Signature'];
		$body = json_encode(file_get_contents('php://input'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
		$payload = $this->hashbody($body);
		$data = "POST:".$endpoinurl.':'.$accesstoken.':'.$payload.':'.$timestamp;
    $str = base64_encode(hash_hmac('SHA512', $data, $this->client_secret, true));

		if(strcmp($str, $signature) == 0){
      	return true;
    }else{
		  return false;
    }
	}

	function isTimestampIsoValid($timestamp)
	{
    if (preg_match('/^'.
            '(\d{4})-(\d{2})-(\d{2})T'. // YYYY-MM-DDT ex: 2014-01-01T
            '(\d{2}):(\d{2}):(\d{2})'.  // HH-MM-SS  ex: 17:00:00
            '(Z|((-|\+)\d{2}:\d{2}))'.  // Z or +01:00 or -01:00
            '$/', $timestamp, $parts) == true)
    {
        try {
            new \DateTime($timestamp);
            return true;
        }
        catch ( \Exception $e)
        {
            return false;
        }
    } else {
        return false;
    }
	}


	public function cek_auth($kode = '4012401')
	{
		$header = apache_request_headers();
		if (isset($header['Authorization'])){
			if ($this->check_token($header['Authorization'])) {
				$ret['status'] = true; 
				$ret['responseCode'] = "200";
			}else{
				$ret['responseCode'] = $kode; 
				$ret['responseMessage'] = 'Invalid Token (B2B)'; 
			}

		}else{
			$ret['status'] = false;
			$ret['responseCode'] = $kode; 
			$ret['responseMessage'] = 'Timeout'; 
  		$ret["virtualAccountData"]["inquiryReason"]["english"]		= "Timeout";
  		$ret["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Waktu Habis";
		}

		return json_encode($ret);
	}

	public function check_token($token='')
	{
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		$this->db->where('token_expires < ', date('Y-m-d H:i:s'));
		$this->db->delete('master_api_token');

		$this->db->where('token_access', $token);
		$get = $this->db->get('master_api_token');
		if ($get->num_rows() < 1){	
			$ret = false;  
		}else{
			$ret = true;
		}

		return $ret;
	}

	public function token()
	{
		$header = getallheaders();
		$isi_error = false;
		$timestamp = $header['X-Timestamp'];
		if (!$this->isTimestampIsoValid($timestamp)){
			header("HTTP/1.1 400");
			$return['responseCode'] = "4007301";
			$return['responseMessage'] = 'Invalid field format [X-TIMESTAMP]';
		}else{
			$client_key = $header['X-Client-Key'];
			$signature = $header['X-Signature'];

			$verif = $this->verify($client_key,$timestamp,$signature);
			$isi_error = false;
			header('Content-Type: application/json');
			$this->output->set_content_type('application/json');
			
			if ($client_key != $this->client_secret){
				header("HTTP/1.1 401");
				$return['responseCode'] = "4017300";
				$return['responseMessage'] = 'Unauthorized. [Unknown client]';
			}else {
				if (!$verif){
					header("HTTP/1.1 401");
					$return['responseCode'] = "4017300";
					$return['responseMessage'] = 'Unathorized. [Signature]';
				}else{
					$json = file_get_contents('php://input');
					$post = json_decode($json);
					$array = ['grantType'];
					$isi = array();
					$false = array();
					
					foreach($array as $needle => $isipost){
						if (!isset($post->$isipost)){
							$isi[] = $isipost;
						}else{
							$isi_error = true;
						}
					}
					if (isset($post->grantType)){
						if ($post->grantType == 'client_credentials'){
							$hash = hash('sha256',date('c'));
							header("HTTP/1.1 200");
							$return['responseCode'] = "2007300";
							$return['responseMessage'] = 'Successful';
							$return['accessToken'] = $hash;
							$return['tokenType'] = "bearer";
							$return['expiresIn'] = 900;

							$ins['token_user'] = 'BCA';
							$ins['token_pass'] = 'TOKEN';
							$ins['token_access'] = 'Bearer '.$hash;
							$ins['token_expires'] = date('Y-m-d H:i:s', strtotime('+900 Minutes'));
							$ins['token_created'] = date('Y-m-d H:i:s');
							$this->db->insert('master_api_token', $ins);

							$isi_error = false;
						}else{
							$isi_error = true;
						}
					}else{
						$isi_error = true;
					}
				}
			}
		}

		if ($isi_error){
			header("HTTP/1.1 400");
			$return['responseCode'] = "4007301";
			$return['responseMessage'] = 'Invalid field format [clientId/clientSecret/grantType]';
		}
		echo json_encode($return, JSON_PRETTY_PRINT);	
	}

	public function inquiry($value='')
	{
		// CEK AUTH + TOKEN
		$inquiryStatus = true;
		$lanjut = true;
		$nama_pembeli = '';
		header("HTTP/1.1 400");
		$output = array();
		$cek_1 = '';
		$AllStatus = false;
		$exit = false;
		$header = getallheaders();
		$timestamp = $header['X-Timestamp'];
		if (!$this->isTimestampIsoValid($timestamp)){
			header("HTTP/1.1 400");
			$return['responseCode'] = "4007301";
			$return['responseMessage'] = 'Invalid field format [X-TIMESTAMP]';
		}else{
			//check Channel ID
			if (($header['Channel-Id'] != $this->chanel_id) || ($header['X-Partner-Id'] != $this->partner)){
				header("HTTP/1.1 401");
				$inquiryStatus = false;
				$lanjut = false;
				$output["responseCode"] 		= "4012400";
			  $output["responseMessage"] 	= "Unauthorized. [Unknown client]";
			}else{
				$bodyy = json_encode(file_get_contents('php://input'), JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
				$cek_signature = $this->verify2('/openapi/v1.0/transfer-va/inquiry');
				if (!$cek_signature){
					header("HTTP/1.1 401");
					$inquiryStatus = false;
					$lanjut = false;
					$output["responseCode"] 		= "4012400";
				  $output["responseMessage"] 	= "Unauthorized. [Signature]";
				}else{
					$cek_1 = $this->cek_auth();
					if (json_decode($cek_1)->responseCode == '4012401'){
						header("HTTP/1.1 401");
						echo $cek_1;
						$inquiryStatus = false;
						$lanjut = false;
					}else{
						$json = file_get_contents('php://input');
						$post = json_decode($json);
						$array = ['partnerServiceId','customerNo','virtualAccountNo','inquiryRequestId'];
						$isi = array();
						$false = array();
						
						foreach($array as $needle => $isipost){
							if (!isset($post->$isipost)){
								$isi[] = $isipost;
								if (!isset($post->partnerServiceId)){
									$post->partnerServiceId = '';
								}
								if (!isset($post->customerNo)){
									$post->customerNo = '';
								}
								if (!isset($post->virtualAccountNo)){
									$post->virtualAccountNo = '';
								}
								if (!isset($post->inquiryRequestId)){
									$post->inquiryRequestId = '';
								}
							}else{
								if ($isipost == 'partnerServiceId'){
									$string = preg_replace('/\s+/','',$post->$isipost);
									if ((strlen($post->partnerServiceId) < 8) || (strlen($string) == '')){
										$isi[] = $isipost;
									}
									if (!is_string($post->$isipost)){
										$false[] = $isipost;
									}
								}
								if ($isipost == 'customerNo'){
									$string = preg_replace('/\s+/','',$post->$isipost);
									if ((strlen($post->customerNo) > 20) || (strlen($string) == '')){
										$isi[] = $isipost;
									}
									if (!is_string($post->$isipost)){
										$false[] = $isipost;
									}
								}
								if ($isipost == 'virtualAccountNo'){
									$string = preg_replace('/\s+/','',$post->$isipost);
									if ((strlen($post->virtualAccountNo) < 10) || (strlen($string) == '')){
										$isi[] = $isipost;
									}
									if ((strlen($post->virtualAccountNo) > 28) || (strlen($string) == '')){
										$false[] = $isipost;
									}
									if (!is_string($post->$isipost)){
										$false[] = $isipost;
									}
								}
								if ($isipost == 'inquiryRequestId'){
									$string = preg_replace('/\s+/','',$post->$isipost);
									if ((strlen($post->inquiryRequestId) > 128) || (strlen($string) == '')){
										$isi[] = $isipost;
									}
									if (!is_string($post->$isipost)){
										$false[] = $isipost;
									}
								}
							}
						}

						if (count($isi) > 0){
							$output["responseCode"] 		= "4002402";
				  		$output["responseMessage"] 	= "Invalid Mandatory Field {".implode (", ", $isi)."}";
				  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Missing Mandatory Field";
				  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Masukkan tidak sesuai";
				  		$lanjut = false;
				  		$exit = true;
						}else if (count($false) > 0){
							$output["responseCode"] 		= "4002401";
				  		$output["responseMessage"] 	= "Invalid Field Format {".implode (", ", $false)."}";
				  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Invalid Field Format";
				  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Masukkan tidak sesuai format";
				  		$lanjut = false;
				  		$exit = true;
						}
						// Cek EXTERNAL_ID disesuaikan dengan master_bcahit

						$external = $this->db->get_where('master_bcahit', ['bcahit_external_id' => $header['X-External-Id']]);
						if ($external->num_rows() > 0){
							header("HTTP/1.1 409");
							$output["responseCode"] 		= "4092400";
				  		$output["responseMessage"] 	= "Conflict";
				  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Cannot use the same X-EXTERNAL-ID";
				  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "X-EXTERNAL-ID tidak boleh sama";
				  		$lanjut = false;
				  		$inquiryStatus = true;
						}else{
							$hit['bcahit_external_id'] = $header['X-External-Id'];
							$hit['bcahit_header'] = json_encode($header);
							$hit['bcahit_data'] = json_encode($post);
							$this->db->insert('master_bcahit', $hit);
						}
					}

					if (!$exit){
						if ($inquiryStatus){
					    $output["virtualAccountData"]["inquiryStatus"] 							= "01";
							$output["virtualAccountData"]["partnerServiceId"] 					= $post->partnerServiceId;
							$num_padded = sprintf("%08d", $post->customerNo);
							$output["virtualAccountData"]["customerNo"] 								= $num_padded;
							$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
							$output["virtualAccountData"]["virtualAccountName"] 				= "";
							$output["virtualAccountData"]["inquiryRequestId"] 					= $post->inquiryRequestId;
						  $output["virtualAccountData"]["totalAmount"]["value"] 			= "";
						  $output["virtualAccountData"]["totalAmount"]["currency"] 		= "";
						  $output["virtualAccountData"]["subCompany"]									= "";
						  $output["virtualAccountData"]["billDetails"] 								= array();
						  $output["virtualAccountData"]["virtualAccountTrxType"] 			= "";
						  $output["virtualAccountData"]["additionalInfo"] 						= new stdClass();
				  		$output["virtualAccountData"]["feeAmount"]["currency"] 			= "";
				  		$output["virtualAccountData"]["feeAmount"]["value"] 				= "";
				  		$output["virtualAccountData"]["freeTexts"] 									= array();
				  		$output["virtualAccountData"]["virtualAccountEmail"] 				= "";
				  		$output["virtualAccountData"]["virtualAccountPhone"] 				= "";
					  }

					  // CEK SALES dengan nomer ID yg dikirimkan
					  if ($lanjut){
					  	if (substr($post->customerNo, 0,1) == '9'){ //khusus skincare
								$nomerID = substr($post->customerNo, 1,7);
								$this->db->join('sc_user', 'user_id = order_user', 'left');
								$this->db->where('order_id', $nomerID);
								$get = $this->db->get('sc_order');
								header("HTTP/1.1 404");
								$output["responseCode"] 		= "4042412";
					  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
					  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account not listed";
					  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

								if ($get->num_rows() > 0){
									// Return True
									$data_sale = $get->row();
									if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
										header("HTTP/1.1 404");
										$output["responseCode"] 		= "4042419";
							  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
							  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Expired";
							  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
									}else{
										$nama_pembeli = substr($data_sale->user_name, 0, 30);
										$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
										if ($data_sale->order_status == 'unpaid'){
											$harga_total = $data_sale->order_total;
											$AllStatus = true;
									    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
									    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
								    }else{
								    	header("HTTP/1.1 404");
								    	$output["responseCode"] 		= "4042414";
								  		$output["responseMessage"] 	= "Paid Bill";
								  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Already Paid";
								  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
								    }
								  }
							  }
							}else if (substr($post->customerNo, 0,1) == '6'){ //khusus topup
								$nomerID = $post->customerNo;
								$namauser = substr($post->customerNo, 1,7);
								$this->db->order_by('topup_id', 'desc');
								$this->db->where('topup_status', 'pending');
								$this->db->where('topup_paymentdata', $nomerID);
								$get = $this->db->get('master_topup');
								header("HTTP/1.1 404");
								$output["responseCode"] 		= "4042412";
					  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
					  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account not listed";
					  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Tidak Terdaftar";

								if ($get->num_rows() > 0){
									// Return True
									$data_topup = $get->row();
									$nama_pembeli = 'IWS'.substr($namauser, 0, 27);
									$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
									if ($data_topup->topup_status == 'pending'){
										$harga_total = $data_topup->topup_amount+1000;
								    $AllStatus = true;
								    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
								    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
							    }else{
							    	header("HTTP/1.1 404");
							    	$output["responseCode"] 		= "4042414";
							  		$output["responseMessage"] 	= "Paid Bill";
							  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Already Paid";
							  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
							    }
							  }
							}else if (substr($post->customerNo, 0,1) == '1'){ //khusus registrasi
								$nomerID = substr($post->customerNo, 1,7);
								$this->db->join('master_secure', 'secure_id = formregis_secureid', 'left');
								$this->db->join('master_member', 'secure_member_id = member_id', 'left');
								$this->db->where('formregis_secureid', $nomerID);
								$get = $this->db->get('master_formregis');
								header("HTTP/1.1 404");
								$output["responseCode"] 		= "4042412";
					  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
					  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Not Listed";
					  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Tidak Terdaftar";

						    if ($get->num_rows() > 0){
									// Return True
									$data_regis = $get->row();
									if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_regis->formregis_datelimit))){
										header("HTTP/1.1 404");
										$output["responseCode"] 		= "4042419";
							  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
							  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Expired";
							  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
									}else{
										$nama_pembeli = substr($data_regis->member_nama, 0, 30);
										$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
										if ($data_regis->formregis_status == 'proses'){
											$harga_total = 100000;
									    $AllStatus = true;
									    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
									    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
								    }else{
								    	header("HTTP/1.1 404");
								    	$output["responseCode"] 		= "4042414";
								  		$output["responseMessage"] 	= "Paid Bill";
								  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Already Paid";
								  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
								  		$output["virtualAccountData"]["additionalInfo"] 						= new stdClass();
								    }
								  }
							  }
							}else{
					  		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
								$this->db->join('master_member', 'secure_member_id = member_id', 'left');
								$this->db->where('sale_id', $post->customerNo);
								$get = $this->db->get('master_sale');
								header("HTTP/1.1 404");
								$output["responseCode"] 		= "4042412";
					  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found] ";
					  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Not Listed";
					  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Tidak Terdaftar";

								if ($get->num_rows() > 0){
									// Return True
									$data_sale = $get->row();
									if (date('Y-m-d H:i:s', strtotime($data_sale->sale_datelimit)) < date('Y-m-d H:i:s')){
										header("HTTP/1.1 404");
										$output["responseCode"] 		= "4042419";
							  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
							  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Expired";
							  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
									}else{
										$nama_pembeli = substr($data_sale->member_nama, 0, 30);
										$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
										if ($data_sale->sale_status == 'belum_bayar'){
											$sale_price = $data_sale->sale_price;
								    	$sale_ongkir = $data_sale->sale_ongkir;

											if ($data_sale->sale_discount != 0){
								        $this->db->where('voucher_code', $data_sale->sale_voucher);
								        $this->db->where('voucher_status', 'T');
								        $voucher = $this->db->get('master_voucher')->row();
								        if ($voucher->voucher_type == 'free_ongkir'){
								          $hasil_ongkirx = $sale_ongkir - $data_sale->sale_discount;
								          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
								        }else if ($voucher->voucher_type == 'minus_sale'){
								          $sale_price = $sale_price - $data_sale->sale_discount;
								        }
								      }
											$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
									    $AllStatus = true;
											
									    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
									    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
								    }else{
								    	header("HTTP/1.1 404");
								    	$output["responseCode"] 		= "4042414";
								  		$output["responseMessage"] 	= "Paid Bill";
								  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account Already Paid";
								  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
								    }
								  }
							  }
							}
						}
						if ($AllStatus){
							header("HTTP/1.1 200");
						  $output["responseCode"] 																		= "2002400";
						  $output["responseMessage"] 																	= "Successful";
					    $output["virtualAccountData"]["inquiryStatus"] 							= "00";
					    $output["virtualAccountData"]["inquiryReason"]["english"]		= "Success";
					    $output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Sukses";
						  $output["virtualAccountData"]["subCompany"]									= "00000";
						  $output["virtualAccountData"]["virtualAccountTrxType"] 			= "C";
						  $output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
						  $output["virtualAccountData"]["virtualAccountEmail"] 				= "";
						  $output["virtualAccountData"]["virtualAccountPhone"] 				= "";
						  $output["virtualAccountData"]["freeTexts"] 									= array();
						  $output["virtualAccountData"]["feeAmount"]["value"] 				= "";
						  $output["virtualAccountData"]["feeAmount"]["currency"] 			= "";
						  $output["virtualAccountData"]["additionalInfo"] 						= new stdClass();
						}
					}else{
						$output["virtualAccountData"]["inquiryStatus"] 							= "01";
						$output["virtualAccountData"]["partnerServiceId"] 					= $post->partnerServiceId;
						$num_padded = sprintf("%08d", $post->customerNo);
						$output["virtualAccountData"]["customerNo"] 								= $num_padded;
						$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
						$output["virtualAccountData"]["virtualAccountName"] 				= "";
						$output["virtualAccountData"]["inquiryRequestId"] 					= $post->inquiryRequestId;
					  $output["virtualAccountData"]["totalAmount"]["value"] 			= "";
					  $output["virtualAccountData"]["totalAmount"]["currency"] 		= "";
					  $output["virtualAccountData"]["subCompany"]									= "";
					  $output["virtualAccountData"]["billDetails"] 								= array();
					  $output["virtualAccountData"]["virtualAccountTrxType"] 			= "";
					  $output["virtualAccountData"]["additionalInfo"] 						= new stdClass();
			  		$output["virtualAccountData"]["feeAmount"]["currency"] 			= "";
			  		$output["virtualAccountData"]["feeAmount"]["value"] 				= "";
			  		$output["virtualAccountData"]["freeTexts"] 									= array();
			  		$output["virtualAccountData"]["virtualAccountEmail"] 				= "";
			  		$output["virtualAccountData"]["virtualAccountPhone"] 				= "";
					}
				}
			}
		}
		if (count($output) > 0){
	  	echo json_encode($output, JSON_PRETTY_PRINT);	
	  }
	}

	public function pay_va($value='')
	{
		$json = file_get_contents('php://input');
		$post = json_decode($json);
		$header = getallheaders();
		header("HTTP/1.1 404");
		$mbayar = $post->paidAmount->value;
		$lanjut = true;
		$output = array();
		$nama_pembeli = '';
		$hit_success = false;
		$dibayar = true;
		$save_hit = false;
		$setOutput = true;
		$muncul_nama = false;
		$exit = false;

		$array = ['partnerServiceId','customerNo','virtualAccountNo','virtualAccountName','paymentRequestId','channelCode','hashedSourceAccountNo','sourceBankCode','paidAmount','flagAdvise','additionalInfo'];
		$isi = array();
		$false = array();
		
		foreach($array as $needle => $isipost){
			if (!isset($post->$isipost)){
				$isi[] = $isipost;
				if (!isset($post->partnerServiceId)){
					$post->partnerServiceId = '';
				}
				if (!isset($post->customerNo)){
					$post->customerNo = '';
				}
				if (!isset($post->virtualAccountNo)){
					$post->virtualAccountNo = '';
				}
				if (!isset($post->virtualAccountName)){
					$post->virtualAccountName = '';
				}
				if (!isset($post->paymentRequestId)){
					$post->paymentRequestId = '';
				}
				if (!isset($post->channelCode)){
					$post->channelCode = '';
				}
				if (!isset($post->hashedSourceAccountNo)){
					$post->hashedSourceAccountNo = '';
				}
				if (!isset($post->sourceBankCode)){
					$post->sourceBankCode = '';
				}
				if (!isset($post->paidAmount)){
					$post->paidAmount = '';
				}
				if (!isset($post->flagAdvise)){
					$post->flagAdvise = '';
				}
				if (!isset($post->additionalInfo)){
					$post->additionalInfo = '';
				}
			}else if (!isset($post->paidAmount->value)){
				$post->paidAmount->value = '';
				$isi[] = 'Value';
			}else if (!isset($post->paidAmount->currency)){
				$post->paidAmount->currency = '';
				$isi[] = 'Currency';
			}else{
				if (isset($post->paidAmount->value)){
					$string = preg_replace('/\s+/','',$post->paidAmount->value);
					if ((strlen($post->paidAmount->value) > 19) || (strlen($string) == '')){
						$isi[] = 'value';
					}
					if (!is_string($post->paidAmount->value)){
						$false['value'] = 'value';
					}
					$a = explode('.', $post->paidAmount->value);
					if (!isset($a[1])) {
						$false['value'] = 'value';
					}else{
						if (strlen($a[1]) < 2) {
							$false['value'] = 'value';
						}
					}
				}
				if (isset($post->paidAmount->currency)){
					$string = preg_replace('/\s+/','',$post->paidAmount->currency);
					if ((strlen($post->paidAmount->currency) > 3) || (strlen($string) == '')){
						$isi[] = 'currency';
					}
					if (!is_string($post->paidAmount->currency)){
						$false['currency'] = 'currency';
					}
				}

				if ($isipost == 'partnerServiceId'){
					$string = preg_replace('/\s+/','',$post->$isipost);
					if ((strlen($post->$isipost) < 8) || (strlen($string) == '')){
						$isi[] = $isipost;
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'partnerServiceId';
					}
				}
				if ($isipost == 'customerNo'){
					$string = preg_replace('/\s+/','',$post->$isipost);
					if ((strlen($post->$isipost) > 20) || (strlen($string) == '')){
						$isi[] = $isipost;
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'customerNo';
					}
				}
				if ($isipost == 'virtualAccountNo'){
					$string = preg_replace('/\s+/','',$post->$isipost);
					if ((strlen($post->$isipost) < 10) || (strlen($string) == '')){
						$isi[] = $isipost;
					}
					if ((strlen($post->$isipost) > 28) || (strlen($string) == '')){
						$false[$isipost] = 'virtualAccountNo';
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'virtualAccountNo';
					}
				}
				if ($isipost == 'virtualAccountName'){
					if ((strlen($post->$isipost) > 255)){
						$false[$isipost] = 'virtualAccountName';
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'virtualAccountName';
					}
				}
				if ($isipost == 'paymentRequestId'){
					$string = preg_replace('/\s+/','',$post->$isipost);
					if ((strlen($post->$isipost) > 128) || (strlen($string) == '')){
						$isi[] = $isipost;
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'paymentRequestId';
					}
				}
				if ($isipost == 'channelCode'){
					if ((strlen($post->$isipost) > 4)){
						$false[$isipost] = 'channelCode';
					}
					if (!is_int($post->$isipost)){
						$false[$isipost] = 'channelCode';
					}
				}
				if ($isipost == 'hashedSourceAccountNo'){
					if ((strlen($post->$isipost) > 32)){
						$false[$isipost] = 'hashedSourceAccountNo';
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'hashedSourceAccountNo';
					}
				}
				if ($isipost == 'sourceBankCode'){
					if ((strlen($post->$isipost) > 3)){
						$false[$isipost] = 'sourceBankCode';
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'sourceBankCode';
					}
				}
				if ($isipost == 'paidAmount'){
					if (!is_object($post->$isipost)){ 
						$false[$isipost] = 'paidAmount';
					}
				}
				if ($isipost == 'flagAdvise'){
					$string = preg_replace('/\s+/','',$post->$isipost);
					if ((strlen($post->$isipost) > 1) || (strlen($string) == '')){
						$isi[] = $isipost;
					}
					if (!is_string($post->$isipost)){
						$false[$isipost] = 'flagAdvise';
					}
				}
				if ($isipost == 'additionalInfo'){
					if (!is_object($post->$isipost)){
						$false[$isipost] = 'additionalInfo';
					}
				}
			}
		}

		if (count($isi) > 0){
			$output["responseCode"] 		= "4002402";
  		$output["responseMessage"] 	= "Invalid Mandatory Field {".implode (", ", $isi)."}";
  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Missing Mandatory Field";
  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Masukkan tidak sesuai";
  		$lanjut = false;
  		$exit = true;
		}else if (count($false) > 0){
			foreach ($false as $key => $value) {
				$konten[] = $value;
			}
			$output["responseCode"] 		= "4002401";
  		$output["responseMessage"] 	= "Invalid Field Format {".implode (", ", $konten)."}";
  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Invalid Field Format";
  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Masukkan tidak sesuai format";
  		$lanjut = false;
  		$exit = true;
		}

		if (!$exit){

			$timestamp = $header['X-Timestamp'];
			if (!$this->isTimestampIsoValid($timestamp)){
				header("HTTP/1.1 400");
				$return['responseCode'] = "4007301";
				$return['responseMessage'] = 'Invalid field format [X-TIMESTAMP]';
			}else{
				if (($header['Channel-Id'] != $this->chanel_id) || ($header['X-Partner-Id'] != $this->partner)){
					header("HTTP/1.1 401");
					$lanjut = false;
					$output["responseCode"] 		= "4012500";
				  $output["responseMessage"] 	= "Unauthorized. [Unknown client]";
				}else{
					$cek_signature = $this->verify2('/openapi/v1.0/transfer-va/payment');
					if (!$cek_signature){
						header("HTTP/1.1 401");
						$lanjut = false;
						$output["responseCode"] 		= "4012500";
					  $output["responseMessage"] 	= "Unauthorized. [Signature]";
					}else{
						$cek_1 = $this->cek_auth('4012501');
						$AllStatus = false;
						if (json_decode($cek_1)->responseCode == '4012501'){
							header("HTTP/1.1 401");
							echo $cek_1;
							$lanjut = false;
						}else{
							if (isset($post->paymentRequestId)){
								$extraID = $this->db->get_where('master_bcahit', ['bcahit_external_id' => $header['X-External-Id']]);
								$paymentRquest = $this->db->get_where('master_bcahit', ['bcahit_paymentRequestId' => $post->paymentRequestId]);
								if (($extraID->num_rows() > 0) || ($paymentRquest->num_rows() > 0)){
									if (($extraID->num_rows() > 0) && ($paymentRquest->num_rows() == 0)){ // Ketika Extra ID SAMA
										header("HTTP/1.1 409");
										$lanjut = false;
								  	$dibayar = false;
								  	$setOutput = true;
								  	$output["responseCode"] 		= "4092500";
							  		$output["responseMessage"] 	= "Conflict";
							  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Cannot use the same X-EXTERNAL-ID";
							  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "X-EXTERNAL-ID tidak boleh sama";
							  		$output["virtualAccountData"]["virtualAccountName"] 				= $post->virtualAccountName;
									}else if (($extraID->num_rows() == 0) && ($paymentRquest->num_rows() > 0)){ // Ketika Pay ID SAMA
										header("HTTP/1.1 404");
										if ($extraID->num_rows() > 0){
											$out = $extraID->row()->bcahit_output;
										}else{
											$out = $paymentRquest->row()->bcahit_output;
										}
										$output = json_decode($out, true);
							  		$output["additionalInfo"] 																	= new stdClass();
							  		$output["virtualAccountData"]["trxDateTime"] 								= $post->trxDateTime;
							  		$output["virtualAccountData"]["paymentRequestId"] 					= $post->paymentRequestId;
							  		$lanjut = false;
								  	$dibayar = true;
								  	$setOutput = false;
									}else{ // Ketika Extra ID dan Pay ID SAMA
										header("HTTP/1.1 404");
										if ($extraID->num_rows() > 0){
											$out = $extraID->row()->bcahit_output;
										}else{
											$out = $paymentRquest->row()->bcahit_output;
										}
										$output = json_decode($out, true);
										$output["responseCode"] 		= "4042518";
							  		$output["responseMessage"] 	= "Inconsistent Request";
							  		$output["additionalInfo"] 																	= new stdClass();
							  		$output["virtualAccountData"]["trxDateTime"] 								= $post->trxDateTime;
							  		$output["virtualAccountData"]["paymentRequestId"] 					= $post->paymentRequestId;
							  		$lanjut = false;
								  	$dibayar = false;
								  	$setOutput = false;
								  }
								}else{
									$save_hit = true;	
								}
							}
							
							if ($lanjut){
								$output["virtualAccountData"]["virtualAccountName"] 				= "";
								if (substr($post->customerNo, 0,1) == '9'){ //khusus skincare
									$nomerID = substr($post->customerNo, 1,7);
									$this->db->join('sc_user', 'user_id = order_user', 'left');
									$this->db->where('order_id', $nomerID);
									$get = $this->db->get('sc_order');
									header("HTTP/1.1 404");
									$output["responseCode"] 		= "4042512";
						  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
						  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Invalid Bill";
						  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Tagihan tidak valid";

									if ($get->num_rows() > 0){
										// Return True
										$data_sale = $get->row();
										if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
											$output["responseCode"] 		= "4042519";
								  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
								  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Expired";
								  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
										}else{
										  $nama_pembeli = substr($data_sale->user_name, 0, 30);
										  $output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
											if ($data_sale->sale_status == 'unpaid'){
												$harga_total = $data_sale->order_total;
												if ($mbayar != $harga_total){
													$output["responseCode"] 																		= "4042513";
												  $output["responseMessage"] 																	= "Invalid Amount";
													$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment Not Match';
													$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
												}else{
													$hit_success = true;
											    // ADMIN MODEL PEMBAYARAN SUKSES

											    // insert data asli ke db
													$data_aslixx = array(
														'bca_trx_id' => $post->customerNo,
														'bca_virtual_account' => $this->CompanyCode.''.$post->customerNo,
														'bca_customer_name' => substr($data_sale->member_nama, 0, 30),
														'bca_trx_amount' => $harga_total,
														'bca_payment_amount' => $harga_total,
														'bca_cumulative_payment_amount' => '',
														'bca_payment_ntb' => 'N',
														'bca_datetime_payment' => date('Y-m-d H:i:s'),
														'bca_source_bank' => $post->sourceBankCode
													); 
													if ($dibayar){
														$this->load->model('adminmodel');
														$object_updatesale['order_pamentdate'] = date('Y-m-d H:i:s');
														$object_updatesale['order_tglbayar'] = date('Y-m-d H:i:s');
														$object_updatesale['order_totalbayar'] = $harga_total;
														$this->db->where('order_id', $data_sale->order_id);
														$this->db->update('sc_order', $object_updatesale);
														$this->adminmodel->konfirmasi_pembelian_skincare($data_sale->order_id, 'paid', 'callback');
														$this->db->insert('master_callback_bca', $data_aslixx);
														header("HTTP/1.1 200");
														$output["responseCode"] 																		= "2002500";
													  $output["responseMessage"] 																	= "Successful";
													}
													$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
													$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
											  }
									    }else{
									    	$output["responseCode"] 		= "4042514";
									  		$output["responseMessage"] 	= "Paid Bill";
									  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Already Paid";
									  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
									    }
									  }
								  }
								}else if (substr($post->customerNo, 0,1) == '6'){ //khusus topup
									$nomerID = $post->customerNo;
									$namauser = substr($post->customerNo, 1,7);
									$this->db->order_by('topup_id', 'desc');
									$this->db->where('topup_status', 'pending');
									$this->db->where('topup_paymentdata', $nomerID);
									$get = $this->db->get('master_topup');

									$output["responseCode"] 		= "4042512";
						  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
						  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Invalid Bill";
						  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Tagihan tidak valid";

									if ($get->num_rows() > 0){
										// Return True
										$data_topup = $get->row();
										$nama_pembeli = 'IWS'.substr($namauser, 0, 30);
										$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
										if ($data_topup->topup_status == 'pending'){
											$harga_total = $data_topup->topup_amount+1000;

											if ($mbayar != $harga_total){
												$output["responseCode"] 																		= "4042513";
											  $output["responseMessage"] 																	= "Invalid Amount";
												$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment Not Match';
												$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
											}else{
												$hit_success = true;
										    // insert data asli ke db
												$data_aslixx = array(
													'bca_trx_id' => $post->customerNo,
													'bca_virtual_account' => $this->CompanyCode.''.$post->customerNo,
													'bca_customer_name' => 'IWS'.substr($namauser, 0, 30),
													'bca_trx_amount' => $harga_total,
													'bca_payment_amount' => $harga_total,
													'bca_cumulative_payment_amount' => '',
													'bca_payment_ntb' => 'N',
													'bca_datetime_payment' => date('Y-m-d H:i:s'),
													'bca_source_bank' => $post->sourceBankCode
												);

												if ($dibayar){
													$object_topup['topup_successdate'] = date('Y-m-d H:i:s');
													$object_topup['topup_status'] = 'success';
													$this->db->where('topup_id', $data_topup->topup_id);
													$this->db->update('master_topup', $object_topup);

													$this->load->model('isaldomodel');
													$this->isaldomodel->upgrade_saldo($data_topup->topup_userid, $data_topup->topup_amount, 'plus');

													$this->db->insert('master_callback_bca', $data_aslixx);
													header("HTTP/1.1 200");
													$output["responseCode"] 																		= "2002500";
												  $output["responseMessage"] 																	= "Successful";
												}
												$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
												$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
										  }
									  }
								  }
								}else if (substr($post->customerNo, 0,1) == '1'){ //khusus registrasi
									$nomerID = substr($post->customerNo, 1,7);
									$this->db->join('master_secure', 'secure_id = formregis_secureid', 'left');
									$this->db->join('master_member', 'secure_member_id = member_id', 'left');
									$this->db->where('formregis_secureid', $nomerID);
									$get = $this->db->get('master_formregis');

									$output["responseCode"] 		= "4042512";
						  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
						  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Invalid Bill";
						  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Tagihan tidak valid";

							    if ($get->num_rows() > 0){
										// Return True
										$data_regis = $get->row();
										if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_regis->formregis_datelimit))){
											$output["responseCode"] 		= "4042519";
								  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
								  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Expired";
								  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
										}else{
											$nama_pembeli = substr($data_regis->member_nama, 0, 30);
											$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
											if ($data_regis->formregis_status == 'proses'){
												$harga_total = 100000;
										    $AllStatus = true;

								  			if ($mbayar != $harga_total){
													$output["responseCode"] 																		= "4042513";
												  $output["responseMessage"] 																	= "Invalid Amount";
													$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment Not Match';
													$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
												}else{
											    // ADMIN MODEL PEMBAYARAN SUKSES
											    $hit_success = true;

											    // insert data asli ke db
													$data_aslixx = array(
														'bca_trx_id' => $post->customerNo,
														'bca_virtual_account' => $this->CompanyCode.''.$post->customerNo,
														'bca_customer_name' => substr($data_regis->member_nama, 0, 30),
														'bca_trx_amount' => $harga_total,
														'bca_payment_amount' => $harga_total,
														'bca_cumulative_payment_amount' => '',
														'bca_payment_ntb' => 'N',
														'bca_datetime_payment' => date('Y-m-d H:i:s'),
														'bca_source_bank' => $post->sourceBankCode
													);  
													if ($dibayar){
														$this->db->insert('master_callback_bca', $data_aslixx);
														$this->load->model('adminmodel');
														$object_updatesale['formregis_paydate'] = date('Y-m-d H:i:s');
														$object_updatesale['formregis_totalbayar'] = $mbayar;
														$object_updatesale['formregis_status'] = 'success';
														$this->db->where('formregis_id', $data_regis->formregis_id);
														$this->db->update('master_formregis', $object_updatesale);
														$this->adminmodel->konfirmasi_bayar_regis($data_regis->formregis_secureid,'success','callback');
														header("HTTP/1.1 200");
														$output["responseCode"] 																		= "2002500";
													  $output["responseMessage"] 																	= "Successful";
													}
													$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
													$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
											  }
									    }else{
									    	$output["responseCode"] 		= "4042514";
									  		$output["responseMessage"] 	= "Paid Bill";
									  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Already Paid";
									  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
									    }
									  }
								  }
								}else{
						  		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
									$this->db->join('master_member', 'secure_member_id = member_id', 'left');
									$this->db->where('sale_id', $post->customerNo);
									$get = $this->db->get('master_sale');

									if ($get->num_rows() > 0){
										// Return True
										$data_sale = $get->row();
										if (date('Y-m-d H:i:s', strtotime($data_sale->sale_datelimit)) < date('Y-m-d H:i:s')){
											$output["responseCode"] 		= "4042519";
								  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
								  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Expired";
								  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
										}else{
											$nama_pembeli = substr($data_sale->member_nama, 0, 30);
											$output["virtualAccountData"]["virtualAccountName"] 				= $nama_pembeli;
											if ($data_sale->sale_status == 'belum_bayar'){
												$sale_price = $data_sale->sale_price;
									    	$sale_ongkir = $data_sale->sale_ongkir;

												if ($data_sale->sale_discount != 0){
									        $this->db->where('voucher_code', $data_sale->sale_voucher);
									        $this->db->where('voucher_status', 'T');
									        $voucher = $this->db->get('master_voucher')->row();
									        if ($voucher->voucher_type == 'free_ongkir'){
									          $hasil_ongkirx = $sale_ongkir - $data_sale->sale_discount;
									          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
									        }else if ($voucher->voucher_type == 'minus_sale'){
									          $sale_price = $sale_price - $data_sale->sale_discount;
									        }
									      }
												$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;

												if ($mbayar != $harga_total){
											    $output["responseCode"] 																		= "4042513";
												  $output["responseMessage"] 																	= "Invalid Amount";
													$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment Not Match';
													$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
												}else{
													
													$hit_success = true;
											    // ADMIN MODEL PEMBAYARAN SUKSES

											    // insert data asli ke db
													$data_aslixx = array(
														'bca_trx_id' => $post->customerNo,
														'bca_virtual_account' => $this->CompanyCode.''.$post->customerNo,
														'bca_customer_name' => substr($data_sale->member_nama, 0, 30),
														'bca_trx_amount' => $harga_total,
														'bca_payment_amount' => $harga_total,
														'bca_cumulative_payment_amount' => '',
														'bca_payment_ntb' => 'N',
														'bca_datetime_payment' => date('Y-m-d H:i:s'),
														'bca_source_bank' => $post->sourceBankCode
													); 
													if ($dibayar){
														$this->load->model('adminmodel');
														$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
														$object_update_sale['sale_datetrf'] = date('Y-m-d H:i:s');
														$object_update_sale['sale_totalbayar'] = $harga_total;
														$object_update_sale['sale_tanggalbayar'] =  date('Y-m-d H:i:s');
														$object_update_sale['sale_status'] =  'sukses';
														$this->db->where('sale_id', $data_sale->sale_id);
														$this->db->update('master_sale', $object_update_sale);
														$this->adminmodel->konfirmasi_pembelian($data_sale->sale_id, 'sukses', 'callback');
														$this->db->insert('master_callback_bca', $data_aslixx);
														header("HTTP/1.1 200");
														$output["responseCode"] 																		= "2002500";
													  $output["responseMessage"] 																	= "Successful";
													}
													$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
													$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
											  }
										    
									    }else{
									    	if ($dibayar){
										    	$output["responseCode"] 		= "4042514";
										  		$output["responseMessage"] 	= "Paid Bill";
										  	}
									  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Already Paid";
									  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Sudah Lunas";
									    }
									  }
								  }else{
								  	$output["responseCode"] 		= "4042512";
							  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found] ";
							  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Invalid Bill";
							  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Tagihan tidak valid";
								  }
								}
							}
							
							if ($setOutput){	
							  $output["virtualAccountData"]["partnerServiceId"]						= sprintf("%' 8s",$header['X-Partner-Id']);
							  $output["virtualAccountData"]["referenceNo"] 								= $post->referenceNo;
							  $num_padded = sprintf("%08d", $post->customerNo);
								$output["virtualAccountData"]["customerNo"] 								= $num_padded;
								$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
								$output["virtualAccountData"]["paymentRequestId"] 					= $post->paymentRequestId;
								$output["virtualAccountData"]["trxDateTime"] 								= $post->trxDateTime;
								$output["virtualAccountData"]["virtualAccountEmail"] 				= "";
								$output["virtualAccountData"]["virtualAccountPhone"] 				= "";
								$output["virtualAccountData"]["trxId"] 											= "";
								$output["virtualAccountData"]["paidBills"] 									= "";
								$output["virtualAccountData"]["paidAmount"]["value"] 				= $post->paidAmount->value;
								$output["virtualAccountData"]["paidAmount"]["currency"] 		= $post->paidAmount->currency;
								$output["virtualAccountData"]["totalAmount"]["value"] 			= $post->totalAmount->value;
		            $output["virtualAccountData"]["totalAmount"]["currency"] 		= $post->totalAmount->currency;
		            $output["virtualAccountData"]["journalNum"] 								= "";
				        $output["virtualAccountData"]["paymentType"] 								= "";
				        $output["virtualAccountData"]["flagAdvise"] 								= "N";
		            $output["virtualAccountData"]["paymentFlagStatus"] 					= "01";
		            $output["virtualAccountData"]["billDetails"] 								= array();
		            $output["virtualAccountData"]["freeTexts"] 									= array();
		            $output["additionalInfo"] 																	= new stdClass();
		          }
							
							if ($hit_success){
				        $output["virtualAccountData"]["paidAmount"]["value"] 			= $mbayar;
								$output["virtualAccountData"]["paidAmount"]["currency"] 	= 'IDR';
	              $output["virtualAccountData"]["totalAmount"]["value"] 		= $mbayar;
	              $output["virtualAccountData"]["totalAmount"]["currency"] 	= "IDR";
				        $output["virtualAccountData"]["paymentFlagStatus"] 				= "00";
				      }
						}
					}
				}
			}

			if ($save_hit){
				$hit['bcahit_external_id'] = $header['X-External-Id'];
				$hit['bcahit_paymentRequestId'] = $post->paymentRequestId;
				$hit['bcahit_header'] = json_encode($header);
				$hit['bcahit_data'] = json_encode($post);
				$hit['bcahit_output'] = json_encode($output);
				$this->db->insert('master_bcahit', $hit);	
			}
		}else{
			$output["virtualAccountData"]["partnerServiceId"]						= sprintf("%' 8s",$header['X-Partner-Id']);
		  $output["virtualAccountData"]["referenceNo"] 								= $post->referenceNo;
		  $num_padded = sprintf("%08d", $post->customerNo);
			$output["virtualAccountData"]["customerNo"] 								= $num_padded;
			$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
			$output["virtualAccountData"]["paymentRequestId"] 					= $post->paymentRequestId;
			$output["virtualAccountData"]["trxDateTime"] 								= $post->trxDateTime;
			$output["virtualAccountData"]["virtualAccountEmail"] 				= "";
			$output["virtualAccountData"]["virtualAccountPhone"] 				= "";
			$output["virtualAccountData"]["trxId"] 											= "";
			$output["virtualAccountData"]["paidBills"] 									= "";
			$output["virtualAccountData"]["paidAmount"]["value"] 				= $post->paidAmount->value;
			$output["virtualAccountData"]["paidAmount"]["currency"] 		= $post->paidAmount->currency;
			$output["virtualAccountData"]["totalAmount"]["value"] 			= $post->totalAmount->value;
      $output["virtualAccountData"]["totalAmount"]["currency"] 		= $post->totalAmount->currency;
      $output["virtualAccountData"]["journalNum"] 								= "";
      $output["virtualAccountData"]["paymentType"] 								= "";
      $output["virtualAccountData"]["flagAdvise"] 								= "N";
      $output["virtualAccountData"]["paymentFlagStatus"] 					= "01";
      $output["virtualAccountData"]["billDetails"] 								= array();
      $output["virtualAccountData"]["freeTexts"] 									= array();
      $output["additionalInfo"] 																	= new stdClass();
		}

		if (count($output) > 0){
	  	echo json_encode($output, JSON_PRETTY_PRINT);	
	  }
	
	}

	public function status($value='')
	{
		$json = file_get_contents('php://input');
		$post = json_decode($json);
		$header = getallheaders();
		$harga_total = 0;
		header("HTTP/1.1 200");
		$statusBayar = 'Failed';
		$statusBayarInd = 'Batal';

		$timestamp = $header['X-Timestamp'];
		if (!$this->isTimestampIsoValid($timestamp)){
			header("HTTP/1.1 400");
			$return['responseCode'] = "4007301";
			$return['responseMessage'] = 'Invalid field format [X-TIMESTAMP]';
		}else{
			if (($header['Channel-Id'] != $this->chanel_id) || ($header['X-Partner-Id'] != $this->partner)){
				header("HTTP/1.1 401");
				$output["responseCode"] 		= "4012400";
			  $output["responseMessage"] 	= "Unauthorized. [Unknown client]";
			}else{
				$cek_signature = $this->verify2('/openapi/v1.0/transfer-va/status');
				if (!$cek_signature){
					header("HTTP/1.1 401");
					$output["responseCode"] 		= "4012400";
				  $output["responseMessage"] 	= "Unauthorized. [Signature]";
				}else{

					$cek_1 = $this->cek_auth();
					if (json_decode($cek_1)->responseCode == '4012401'){
						header("HTTP/1.1 401");
						echo $cek_1;
					}else{

						$hit['bcahit_external_id'] = $header['X-External-Id'];
						$hit['bcahit_header'] = json_encode($header);
						$hit['bcahit_data'] = json_encode($post);
						$this->db->insert('master_bcahit', $hit);		

						$output["virtualAccountData"]["paymentFlagStatus"]	= "01";

						if (substr($post->customerNo, 0,1) == '9'){ //khusus skincare
							$nomerID = substr($post->customerNo, 1,7);
							$this->db->join('sc_user', 'user_id = order_user', 'left');
							$this->db->where('order_id', $nomerID);
							$get = $this->db->get('sc_order');
							$output["responseCode"] 		= "2002600";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Not Listed";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Virtual Account Tidak Terdaftar";

							if ($get->num_rows() > 0){
								$data_sale = $get->row();
								$harga_total = $data_sale->order_total;
								$statusBayar = ($data_sale->sale_status == 'batal')? 'Failed' : $data_sale->sale_status;
								$statusBayarInd = ($data_sale->sale_status == 'batal')? 'Batal' : $data_sale->sale_status;
								$statusBayar = ($statusBayar == 'success')? 'Sukses' : $statusBayar;
								$statusBayarInd = ($statusBayarInd == 'success')? 'Sukses' : $statusBayarInd;

						    $output["virtualAccountData"]["virtualAccountName"] 				= substr($data_sale->user_name, 0, 30);
								$output["responseCode"] 																		= "2002500";
							  $output["responseMessage"] 																	= "Successful";
							  $output["virtualAccountData"]["paymentFlagStatus"]	= "00";
								$output["virtualAccountData"]["paymentFlagReason"]['english'] = humanize($statusBayar);
								$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = humanize($statusBayarInd);
								if ($statusBayar == 'Failed'){
									$harga_total = 0;
								}
						  }
						}else if (substr($post->customerNo, 0,1) == '6'){ //khusus topup
							$nomerID = $post->customerNo;
							$namauser = substr($post->customerNo, 1,7);
							$this->db->order_by('topup_id', 'desc');
							$this->db->where('topup_status', 'pending');
							$this->db->where('topup_paymentdata', $nomerID);
							$get = $this->db->get('master_topup');

							$output["responseCode"] 		= "2002600";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Not Listed";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Tidak Terdaftar";

							if ($get->num_rows() > 0){
								// Return True
								$data_topup = $get->row();
								$harga_total = $data_topup->topup_amount+1000;
								$statusBayar = ($data_topup->topup_status == 'failed')? 'Failed' : $data_topup->topup_status;
								$statusBayarInd = ($data_topup->topup_status == 'failed')? 'Batal' : $data_topup->topup_status;
								$statusBayar = ($statusBayar == 'success')? 'Sukses' : $statusBayar;
								$statusBayarInd = ($statusBayarInd == 'success')? 'Sukses' : $statusBayarInd;

								$output["virtualAccountData"]["virtualAccountName"] 				= 'IWS'.substr($namauser, 0, 30);
								$output["responseCode"] 																		= "2002500";
							  $output["responseMessage"] 																	= "Successful";
							  $output["virtualAccountData"]["paymentFlagStatus"]	= "00";
								$output["virtualAccountData"]["paymentFlagReason"]['english'] = humanize($statusBayar);
								$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = humanize($statusBayarInd);
								if ($statusBayar == 'Failed'){
									$harga_total = 0;
								}
						  }
						}else if (substr($post->customerNo, 0,1) == '1'){ //khusus registrasi
							$nomerID = substr($post->customerNo, 1,7);
							$this->db->join('master_secure', 'secure_id = formregis_secureid', 'left');
							$this->db->join('master_member', 'secure_member_id = member_id', 'left');
							$this->db->where('formregis_secureid', $nomerID);
							$get = $this->db->get('master_formregis');

							$output["responseCode"] 		= "2002600";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Not Listed";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Tidak Terdaftar";

					    if ($get->num_rows() > 0){
								$data_regis = $get->row();
								$statusBayar = ($data_regis->formregis_status == 'failed')? 'Failed' : $data_regis->formregis_status;
								$statusBayarInd = ($data_regis->formregis_status == 'failed')? 'Batal' : $data_regis->formregis_status;
								$statusBayar = ($statusBayar == 'success')? 'Sukses' : $statusBayar;
								$statusBayarInd = ($statusBayarInd == 'success')? 'Sukses' : $statusBayarInd;
								$harga_total = 100000;
								$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_regis->member_nama, 0, 30);
								$output["responseCode"] 																		= "2002500";
							  $output["responseMessage"] 																	= "Successful";
							  $output["virtualAccountData"]["paymentFlagStatus"]	= "00";
								$output["virtualAccountData"]["paymentFlagReason"]['english'] = humanize($statusBayar);
								$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = humanize($statusBayarInd);
								if ($statusBayar == 'Failed'){
									$harga_total = 0;
								}
						  }
						}else{
				  		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
							$this->db->join('master_member', 'secure_member_id = member_id', 'left');
							$this->db->where('sale_id', $post->customerNo);
							$get = $this->db->get('master_sale');

							$output["responseCode"] 		= "2002600";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found] ";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Not Listed";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Tidak Terdaftar";

							if ($get->num_rows() > 0){
								$data_sale = $get->row();
								if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_sale->sale_datelimit))){
									header("HTTP/1.1 404");
									$output["responseCode"] 		= "4042519";
						  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
						  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account Expired";
						  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Kadaluarsa";
								}else{
								
									$sale_price = $data_sale->sale_price;
						    	$sale_ongkir = $data_sale->sale_ongkir;

									if ($data_sale->sale_discount != 0){
						        $this->db->where('voucher_code', $data_sale->sale_voucher);
						        $this->db->where('voucher_status', 'T');
						        $voucher = $this->db->get('master_voucher')->row();
						        if ($voucher->voucher_type == 'free_ongkir'){
						          $hasil_ongkirx = $sale_ongkir - $data_sale->sale_discount;
						          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
						        }else if ($voucher->voucher_type == 'minus_sale'){
						          $sale_price = $sale_price - $data_sale->sale_discount;
						        }
						      }
									$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
									$statusBayar = ($data_sale->sale_status == 'batal')? 'Failed' : $data_sale->sale_status;
									$statusBayarInd = ($data_sale->sale_status == 'batal')? 'Batal' : $data_sale->sale_status;
									$statusBayar = ($statusBayar == 'success')? 'Sukses' : $statusBayar;
									$statusBayarInd = ($statusBayarInd == 'success')? 'Sukses' : $statusBayarInd;

									$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_sale->member_nama, 0, 30);
									$output["responseCode"] 																		= "2002500";
								  $output["responseMessage"] 																	= "Successful";
								  $output["virtualAccountData"]["paymentFlagStatus"]	= "00";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = humanize($statusBayar);
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = humanize($statusBayarInd);
									if ($statusBayar == 'Failed'){
										$harga_total = 0;
									}
							  }
							}
						}

						$reqID = (isset($post->inquiryRequestId))?$post->inquiryRequestId : '';
						$payID = (isset($post->paymentRequestId))?$post->paymentRequestId : '';
						

						$output["virtualAccountData"]["partnerServiceId"]						= sprintf("%' 8s", $header['X-Partner-Id']);
						$num_padded = sprintf("%08d", $post->customerNo);
						$output["virtualAccountData"]["customerNo"] 								= $num_padded;
						$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
						$output["virtualAccountData"]["inquiryRequestId"] 					= $reqID;
						$output["virtualAccountData"]["paymentRequestId"] 					= $payID;
						$output["virtualAccountData"]["paidAmount"]["value"] 				= $harga_total.'.00';
						$output["virtualAccountData"]["paidAmount"]["currency"] 		= 'IDR';
						$output["virtualAccountData"]["trxDateTime"] 								= $this->generateIsoTime();
					}
				}
			}
		}

		if (count($output) > 0){
	  	echo json_encode($output, JSON_PRETTY_PRINT);	
	  }
	}

}

/* End of file  */
/* Location: ./application/controllers/ */