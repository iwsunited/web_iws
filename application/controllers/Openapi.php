<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Openapi extends CI_Controller {

	public $timestamp = '';
	public $client_id = "IWSxBCA"; 
	public $client_secret = "6hd829s0-1673-4981-gsd6-a5peh7192h5sn"; 
	public $private_key = "-----BEGIN PRIVATE KEY----- MIIEvwIBADANBgkqhkiG9w0BAQEFAASCBKkwggSlAgEAAoIBAQCrHberDsIjI6HdaBw5mizql1B+7afyDTBKJxNBEsQGX8vyWm93NbcuGZX0ro1r6gJe0lVrwB2eoSfK8it4q+xVsUUTttGug3y1wJVEri4L3aPaDrI4LDgzFSLVkqkK7VgVJsPRro8ep28rMzT1/GH9SuTrxuS5Zcl+f7BOwSKt2dX6Vr8lO5nd3ScNXTX4Jup8l/aqwlpNgGonOTW5xTV9ZSpNTcrKuijgcJUU7eeKddcvX+nJ2O4UFD0WrAvJQn1UcOMe6FDtueWawZGSdf4bRktYxFKw6QRP57xnfSBGpwB0pH0+NLyRHNwmvjHtvlBWg1qxzpf+Utw9w4swFUURAgMBAAECggEBAJV8l6jLctRJ261Vt1qnEtg6KmtIaTCvTuFo84wkvbUn2T62vKvy9D1EwtkH6Ko+u6VksJU6N2YOOXo1R77aytMt0z/etZ10Zu1M+doPJFDfZrYnopAqKUqPC2hzAFR4dju8KtOyYHuSIC8oQ/slaeFinUxQ7B3/CyEEodybIxWmS1E1gCgOttB+J7BcFRRNoAOfKE2kHKwn1Z0nxBddfuRCSsrto+EK4Tn/fj+hY/qUtArt9YlL5cNKd6P9ew1gfC2yeSVUXvcr4ynQXaNIjuhR3vJlzDVa3FWqnEU2Am7+kRL//T9KbrtJTNqQ9sMzMOBRWEwCmpI9AaD+03CKKzUCgYEA1yi7q3uxSEAvMUn+B9b8Adi4lA5qJ5lld2QwVwqegjQJB+FRk4OHSUetyY226uld2pOwLnE+iguwNDlBnfMfeATF1P1KtMjgD8eMTjHBRIzgmq9scYgihW0QdAQpWtdk4oO8gJPHHuHnYQ/FuiwMVmIaIN8TJRmCMP4wnGbXKJ8CgYEAy5jLD+Gm+fnW3QeXulCIxmkdCE/kF7+0y8/LVWc7GP5jLl5NBOVhH8r68g654Ruo//MtjxLlk6bzCwpZHZyQu4hYMTgYb/249vIlzJRGBYH2mzqdeU+OK8mfYuUoMdon1FN+0s2sTNavxJvY8W5d5EeYeyzgLt3uWuN/SuGqxE8CgYBR55upZ+jQzD4q0TP24AwG1+1Lz0Dx2h8aF/We7NfyUMSvT0KymPtDFho+A8iCHFwx/M6wn0NjYZeuCa3E5uwv0AFPVyy9LUq+NwReL+qWodpOiEEL5vrdN+tvfrYPcrdg0y1K9PZz9yMRe+OVP3di2u1/Xev3z4IUDG+M2klFmQKBgQDIGuOyN0njNWCuG1FQaOkVgahsTAFWKjCrhQ9HYE/gb97RaxPt9Pjxw5HDqR+elY4UClHD5oHIDnWga0pNZV2HRCnSLl0ubUSHSlZGbZEoxqS3yvONkNieRuulyq8n2E//SxVCYa2wU+2rorWmDaCwxoGixueMiMpFgIXS9lvd1wKBgQCCI0aC6dbdgMrWA1YhxAddeoSNQw2CEe7j5KSt1Fgupf0IUPdb0ZmAbzRx7SE6pHdcvEeG/LyTAE8mcYIabReaydjVJrxhrpopbYoCdMN+WWgZBf2UvT0cXp8nI9YzYlNCF59c5CHcwIrTjBMs19uf6aYrYR6eRrA2vkzSCYrF2w== -----END PRIVATE KEY-----";
	public $public_key = "-----BEGIN PUBLIC KEY----- MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA2LZkMU+yemb14+eKdwuQKUZMM1fK/XKKZAZDcYQ4dgN6q11IDUCr22txaP7gmnyHpFyJHcu4FEbVbnEJp9w8hCisiJTUsqT79aqzySYDK01j650NQUIDQWPBVBcoL4Cv1fGwd0rLoGaGrzQLekoqEUloXX9e0k2P+JeDzNnldX01+0V1gXq3c4wSYtrpovVbdMHqvj1toFUyZjVN2wUUJaUs2fC/IZvqpw5p5Bwak33J8e5soJ+i/ij7rttZoq+brHbgg5KwmGdIL7jUqLUx1uJZUPOVM+GwvKXau/7VZKCU1XWnYo7NCYyhoIdIXSRjotW3WFvXXQdXrsvQHxHFSwIDAQAB -----END PUBLIC KEY-----";


	public $token = '';
	// public $CompanyCode = '13769';
	public $CompanyCode = '95051';

	public function __construct()
	{
		parent::__construct();
		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
	}

	public function generateIsoTime()
  {
     	$date = date('Y-m-d\TH:i:sP');
      return $date;
  }

  function destroy_private($private=''){
  	$a1 = explode('-----BEGIN PRIVATE KEY----- ', $private);
  	echo "<pre>";
  	print_r ($a1);
  	echo "</pre>";
  	$a2 = explode(' -----END PRIVATE KEY-----', $a1[0]);
  	echo "<pre>";
  	print_r ($a2);
  	echo "</pre>";
  	$private = $a2[0];
  	
  	$split = chunk_split($private, 64);
  	$ret = "-----BEGIN PRIVATE KEY----- ".$split." -----END PRIVATE KEY-----";
  	echo $ret;
  }

  public function make_signature($timestamp='',$return = 'echo')
	{
		$header = getallheaders();
		$lanjut = true;

		if ($timestamp == ''){
			$client_key = $header['X-Client-Key'];
			$timestamp = $header['X-Timestamp'];
			$private = $header['X-Private-Key'];

			if ($client_key != $this->client_secret){
				$returns['responseCode'] = "4017100";
				$returns['responseMessage'] = 'Unauthorized. [Unknown client]';

				echo json_encode($returns);
				$lanjut = false;
			}

			// if ($private != $this->private_key){
			// 	$returns['responseCode'] = "5000000";
			// 	$returns['responseMessage'] = 'Internal Server Error';

			// 	echo json_encode($returns);
			// 	$lanjut = false;
			// }
		}

		if ($lanjut){
			$private = $header['X-Private-Key'];
			$data = $this->client_id."|".$timestamp;
			$privates = $this->destroy_private($private);
			$privateKeyId = openssl_pkey_get_private($privates);
			openssl_sign($data, $signature, $privateKeyId, 'RSA-SHA256');
			openssl_free_key($privateKeyId);
			$ret['signature'] = base64_encode( $signature );
			if ($return == 'echo'){
				echo json_encode($ret);
			}else{
				return base64_encode( $signature );
			}
		}
	}

	public function verify($client_key,$timestamp,$signature)
	{
		$signature_ori = $this->make_signature($timestamp, 'return');
		if ($signature == $signature_ori){
			return true;
		}else{
			return false;
		}
	}

	public function token()
	{
		$header = getallheaders();

		$timestamp = $header['X-Timestamp'];
		$client_key = $header['X-Client-Key'];
		$signature = $header['X-Signature'];

		$verif = $this->verify($client_key,$timestamp,$signature);

		header('Content-Type: application/json');
		$this->output->set_content_type('application/json');
		
		if ($client_key != $this->client_secret){
			$return['responseCode'] = "4017300";
			$return['responseMessage'] = 'Unauthorized. [Unknown client]';
		}else {
			if (!$verif){
				$return['responseCode'] = "4017300";
				$return['responseMessage'] = 'Unathorized. [Signature]';
			}else{
				if (post('grant_type') == 'client_credentials'){
					$hash = hash('sha256',date('c'));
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

					$this->db->where('token_expires<', date('Y-m-d H:i:s'));
					$this->db->delete('master_api_token');

				}else{
					$return['responseCode'] = "4017301";
					$return['responseMessage'] = 'Invalid field format [clientId/clientSecret/grantType]';
				}
			}
		}
		echo json_encode($return, JSON_PRETTY_PRINT);	
	}

	public function cek_auth()
	{
		$header = apache_request_headers();
		if (isset($header['Authorization'])){
			if ($this->check_token($header['Authorization'])) {
				$ret['status'] = true; 
			}else{
				$ret['status'] = false; 
				$ret['responseCode'] = "4012401"; 
				$ret['responseMessage'] = 'Invalid Token (B2B)'; 
	  		$ret["virtualAccountData"]["inquiryReason"]["english"]		= "Unauthorized .";
	  		$ret["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Unknown Client";
			}

		}else{
			$ret['status'] = false;
			$ret['responseCode'] = "4012401"; 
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
			$this->db->where('token_access', $token);
			$this->db->delete('master_api_token');
		}

		return $ret;
	}

	public function inquiry($value='')
	{
		// CEK AUTH + TOKEN
		$inquiryStatus = true;
		$lanjut = true;
		$output = array();
		$cek_1 = $this->cek_auth();
		$AllStatus = false;
		if (!json_decode($cek_1)->status){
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
						if (strlen($post->$isipost) < 8){
							$false[] = $isipost.' Must in 8 String';
						}
					}
					if ($isipost == 'customerNo'){
						if (strlen($post->$isipost) > 20){
							$false[] = $isipost.' less then 20 digit';
						}
					}
					if ($isipost == 'virtualAccountNo'){
						if (strlen($post->$isipost) < 10){
							$false[] = $isipost.' must more then 10 digit ';
						}
						if (strlen($post->$isipost) > 28){
							$false[] = $isipost.' less then 28 digit';
						}
					}
					if ($isipost == 'inquiryRequestId'){
						if (strlen($post->$isipost) > 128){
							$false[] = $isipost.' less then 128 digit';
						}
					}
				}
			}

			if (count($isi) > 0){
				$output["responseCode"] 		= "4002402";
	  		$output["responseMessage"] 	= "Invalid Field Format [".implode (", ", $isi)."]";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Missing Mandatory Field";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Masukkan tidak sesuai";
	  		$lanjut = false;
			}else if (count($false) > 0){
				$output["responseCode"] 		= "4002401";
	  		$output["responseMessage"] 	= "Invalid Mandatory Field [".implode (", ", $false)."]";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Invalid Field Format";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Masukkan tidak sesuai format";
	  		$lanjut = false;
			}
			// Cek EXTERNAL_ID disesuaikan dengan master_bcahit
			$header = getallheaders();

			$external = $this->db->get_where('master_bcahit', ['bcahit_external_id' => $header['X-External-Id']]);
			if ($external->num_rows() > 0){
				$output["responseCode"] 		= "4092400";
	  		$output["responseMessage"] 	= "Conflict";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Cannot use the same X-EXTERNAL-ID";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "X-EXTERNAL-ID tidak boleh sama";
	  		$lanjut = false;
			}else{
				$hit['bcahit_external_id'] = $header['X-External-Id'];
				$hit['bcahit_header'] = json_encode($header);
				$hit['bcahit_data'] = json_encode($post);
				$this->db->insert('master_bcahit', $hit);
			}
		}

		if ($inquiryStatus){
	    $output["virtualAccountData"]["inquiryStatus"] 							= "01";
			$output["virtualAccountData"]["partnerServiceId"] 					= $post->partnerServiceId;
			$output["virtualAccountData"]["customerNo"] 								= $post->customerNo;
			$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
			$output["virtualAccountData"]["virtualAccountName"] 				= "";
			$output["virtualAccountData"]["inquiryRequestId"] 					= $post->inquiryRequestId;
		  $output["virtualAccountData"]["totalAmount"]["value"] 			= "";
		  $output["virtualAccountData"]["totalAmount"]["currency"] 		= "";
		  $output["virtualAccountData"]["subCompany"]									= "";
		  $output["virtualAccountData"]["billDetails"]["billAmount"]["value"] = "";
		  $output["virtualAccountData"]["billDetails"]["billAmount"]["currency"] = "";
		  $output["virtualAccountData"]["virtualAccountTrxType"] 			= "";
	  }

	  // CEK SALES dengan nomer ID yg dikirimkan
	  if ($lanjut){
	  	if (substr($post->customerNo, 0,1) == '9'){ //khusus skincare
				$nomerID = substr($post->customerNo, 1,7);
				$this->db->join('sc_user', 'user_id = order_user', 'left');
				$this->db->where('order_id', $nomerID);
				$get = $this->db->get('sc_order');

				$output["responseCode"] 		= "4042412";
	  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

				if ($get->num_rows() > 0){
					// Return True
					$data_sale = $get->row();
					if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
						$output["responseCode"] 		= "4042419";
			  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
			  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account expired";
			  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid kadaluarsa";
					}else{
						if ($data_sale->order_status == 'unpaid'){
							$harga_total = $data_sale->order_total;
							$AllStatus = true;
							$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_sale->user_name, 0, 30);
					    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
					    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
					    $output["virtualAccountData"]["billDetails"]["billAmount"]["value"] = $harga_total.".00";
			  			$output["virtualAccountData"]["billDetails"]["billAmount"]["currency"] = "IDR";
				    }else{
				    	$output["responseCode"] 		= "4042414";
				  		$output["responseMessage"] 	= "Paid Bill";
				  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account already paid";
				  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
				    }
				  }
			  }
			}else if (substr($post->customerNo, 0,1) == '6'){ //khusus topup
				$nomerID = $post->customerNo;
				$namauser = substr($post['customerNo'], 1,7);
				$this->db->order_by('topup_id', 'desc');
				$this->db->where('topup_status', 'pending');
				$this->db->where('topup_paymentdata', $nomerID);
				$get = $this->db->get('master_topup');

				$output["responseCode"] 		= "4042412";
	  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

				if ($get->num_rows() > 0){
					// Return True
					$data_topup = $get->row();
					if ($data_topup->topup_status == 'pending'){
						$harga_total = $data_topup->topup_amount+1000;
				    $AllStatus = true;
						$output["virtualAccountData"]["virtualAccountName"] 				= 'IWS'.substr($namauser, 0, 27);
				    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
				    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
				    $output["virtualAccountData"]["billDetails"]["billAmount"]["value"] = $harga_total.".00";
		  			$output["virtualAccountData"]["billDetails"]["billAmount"]["currency"] = "IDR";
			    }else{
			    	$output["responseCode"] 		= "4042414";
			  		$output["responseMessage"] 	= "Paid Bill";
			  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account already paid";
			  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
			    }
			  }
			}else if (substr($post->customerNo, 0,1) == '1'){ //khusus registrasi
				$nomerID = substr($post->customerNo, 1,7);
				$this->db->join('master_secure', 'secure_id = formregis_secureid', 'left');
				$this->db->join('master_member', 'secure_member_id = member_id', 'left');
				$this->db->where('formregis_secureid', $nomerID);
				$get = $this->db->get('master_formregis');

				$output["responseCode"] 		= "4042412";
	  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

		    if ($get->num_rows() > 0){
					// Return True
					$data_regis = $get->row();
					if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_regis->formregis_datelimit))){
						$output["responseCode"] 		= "4042419";
			  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
			  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account expired";
			  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid kadaluarsa";
					}else{
						if ($data_regis->formregis_status == 'proses'){
							$harga_total = 100000;
					    $AllStatus = true;
							$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_regis->member_nama, 0, 30);
					    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
					    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
					    $output["virtualAccountData"]["billDetails"]["billAmount"]["value"] = $harga_total.".00";
			  			$output["virtualAccountData"]["billDetails"]["billAmount"]["currency"] = "IDR";
				    }else{
				    	$output["responseCode"] 		= "4042414";
				  		$output["responseMessage"] 	= "Paid Bill";
				  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account already paid";
				  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
				    }
				  }
			  }
			}else{
	  		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
				$this->db->join('master_member', 'secure_member_id = member_id', 'left');
				$this->db->where('sale_id', $post->customerNo);
				$get = $this->db->get('master_sale');

				$output["responseCode"] 		= "4042412";
	  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found] ";
	  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

				if ($get->num_rows() > 0){
					// Return True
					$data_sale = $get->row();
					if (date('Y-m-d H:i:s', strtotime($data_sale->sale_datelimit)) < date('Y-m-d H:i:s')){
						$output["responseCode"] 		= "4042419";
			  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
			  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account expired";
			  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid kadaluarsa";
					}else{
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
							$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_sale->member_nama, 0, 30);
					    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
					    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
					    $output["virtualAccountData"]["billDetails"]["billAmount"]["value"] = $harga_total.".00";
			  			$output["virtualAccountData"]["billDetails"]["billAmount"]["currency"] = "IDR";
				    }else{
				    	$output["responseCode"] 		= "4042414";
				  		$output["responseMessage"] 	= "Paid Bill";
				  		$output["virtualAccountData"]["inquiryReason"]["english"]		= "Virtual Account already paid";
				  		$output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
				    }
				  }
			  }
			}
		}
		if ($AllStatus){
		  $output["responseCode"] 																		= "2002400";
		  $output["responseMessage"] 																	= "Successful";
	    $output["virtualAccountData"]["inquiryStatus"] 							= "00";
	    $output["virtualAccountData"]["inquiryReason"]["english"]		= "Success";
	    $output["virtualAccountData"]["inquiryReason"]["indonesia"]	= "Sukses";
		  $output["virtualAccountData"]["subCompany"]									= "00000";
		  $output["virtualAccountData"]["virtualAccountTrxType"] 			= "C";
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
		$mbayar = $post->paidAmount->value;
		$lanjut = true;

		$cek_1 = $this->cek_auth();
		$AllStatus = false;
		if (!json_decode($cek_1)->status){
			echo $cek_1;
			$lanjut = false;
		}else{
		
			if (isset($post->paymentRequestId)){
				$extraID = $this->db->get_where('master_bcahit', ['bcahit_external_id' => $header['X-External-Id'],'bcahit_paymentRequestId' => $post->paymentRequestId]);
				if ($extraID->num_rows() > 0){
					$output["responseCode"] 		= "4042518";
		  		$output["responseMessage"] 	= "Inconsistent Request";
		  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Duplicate X-EXTERNAL-ID and paymentRequestId";
		  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "X-EXTERNAL-ID dan paymentRequestId tidak boleh sama";
		  		$lanjut = false;

				}else{
					$hit['bcahit_external_id'] = $header['X-External-Id'];
					$hit['bcahit_paymentRequestId'] = $post->paymentRequestId;
					$hit['bcahit_header'] = json_encode($header);
					$hit['bcahit_data'] = json_encode($post);
					$this->db->insert('master_bcahit', $hit);		
				}

			}
			
			if ($lanjut){
				if (substr($post->customerNo, 0,1) == '9'){ //khusus skincare
					$nomerID = substr($post->customerNo, 1,7);
					$this->db->join('sc_user', 'user_id = order_user', 'left');
					$this->db->where('order_id', $nomerID);
					$get = $this->db->get('sc_order');

					$output["responseCode"] 		= "4042512";
		  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
		  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
		  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

					if ($get->num_rows() > 0){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d', strtotime($data_sale->order_date)) != date('Y-m-d')){
							$output["responseCode"] 		= "4042519";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account expired";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Valid kadaluarsa";
						}else{
							if ($data_sale->sale_status == 'unpaid'){
								$harga_total = $data_sale->order_total;
						    $output["virtualAccountData"]["virtualAccountName"] 				= substr($data_sale->user_name, 0, 30);
								if ($mbayar != $harga_total){
									$output["responseCode"] 																		= "4042513";
								  $output["responseMessage"] 																	= "Invalid Amount";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment not match';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
								}else{
									$output["responseCode"] 																		= "2002500";
								  $output["responseMessage"] 																	= "Successful";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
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

									$this->load->model('adminmodel');
									$object_updatesale['order_pamentdate'] = date('Y-m-d H:i:s');
									$object_updatesale['order_tglbayar'] = date('Y-m-d H:i:s');
									$object_updatesale['order_totalbayar'] = $harga_total;
									$this->db->where('order_id', $data_sale->order_id);
									$this->db->update('sc_order', $object_updatesale);
									$this->adminmodel->konfirmasi_pembelian_skincare($data_sale->order_id, 'paid', 'callback');
									$this->db->insert('master_callback_bca', $data_aslixx);
							  }
					    }else{
					    	$output["responseCode"] 		= "4042514";
					  		$output["responseMessage"] 	= "Paid Bill";
					  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account already paid";
					  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
					    }
					  }
				  }
				}else if (substr($post->customerNo, 0,1) == '6'){ //khusus topup
					$nomerID = $post->customerNo;
					$namauser = substr($post['customerNo'], 1,7);
					$this->db->order_by('topup_id', 'desc');
					$this->db->where('topup_status', 'pending');
					$this->db->where('topup_paymentdata', $nomerID);
					$get = $this->db->get('master_topup');

					$output["responseCode"] 		= "4042512";
		  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
		  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
		  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

					if ($get->num_rows() > 0){
						// Return True
						$data_topup = $get->row();
						if ($data_topup->topup_status == 'pending'){
							$harga_total = $data_topup->topup_amount+1000;
							$output["virtualAccountData"]["virtualAccountName"] = 'IWS'.substr($namauser, 0, 30);

							if ($mbayar != $harga_total){
								$output["responseCode"] 																		= "4042513";
								  $output["responseMessage"] 																	= "Invalid Amount";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment not match';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
							}else{
								$output["responseCode"] 																		= "2002500";
							  $output["responseMessage"] 																	= "Successful";
								$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
								$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';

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

								$object_topup['topup_successdate'] = date('Y-m-d H:i:s');
								$object_topup['topup_status'] = 'success';
								$this->db->where('topup_id', $data_topup->topup_id);
								$this->db->update('master_topup', $object_topup);

								$this->load->model('isaldomodel');
								$this->isaldomodel->upgrade_saldo($data_topup->topup_userid, $data_topup->topup_amount, 'plus');

								$this->db->insert('master_callback_bca', $data_aslixx);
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
		  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
		  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

			    if ($get->num_rows() > 0){
						// Return True
						$data_regis = $get->row();
						if (date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime($data_regis->formregis_datelimit))){
							$output["responseCode"] 		= "4042519";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account expired";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Valid kadaluarsa";
						}else{
							if ($data_regis->formregis_status == 'proses'){
								$harga_total = 100000;
						    $AllStatus = true;
								$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_regis->member_nama, 0, 30);
						    $output["virtualAccountData"]["totalAmount"]["value"] 			= $harga_total.".00";
						    $output["virtualAccountData"]["totalAmount"]["currency"] 		= "IDR";
						    $output["virtualAccountData"]["billDetails"]["billAmount"]["value"] = $harga_total.".00";
				  			$output["virtualAccountData"]["billDetails"]["billAmount"]["currency"] = "IDR";

				  			if ($mbayar != $harga_total){
									$output["responseCode"] 																		= "4042513";
								  $output["responseMessage"] 																	= "Invalid Amount";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment not match';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
								}else{
									$output["responseCode"] 																		= "2002500";
								  $output["responseMessage"] 																	= "Successful";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
							    // ADMIN MODEL PEMBAYARAN SUKSES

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

									$this->db->insert('master_callback_bca', $data_aslixx);
									$this->load->model('adminmodel');
									$object_updatesale['formregis_paydate'] = date('Y-m-d H:i:s');
									$object_updatesale['formregis_totalbayar'] = $mbayar;
									$object_updatesale['formregis_status'] = 'success';
									$this->db->where('formregis_id', $data_regis->formregis_id);
									$this->db->update('master_formregis', $object_updatesale);
									$this->adminmodel->konfirmasi_bayar_regis($data_regis->formregis_secureid,'success','callback');
							  }
					    }else{
					    	$output["responseCode"] 		= "4042514";
					  		$output["responseMessage"] 	= "Paid Bill";
					  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account already paid";
					  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
					    }
					  }
				  }
				}else{
		  		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
					$this->db->join('master_member', 'secure_member_id = member_id', 'left');
					$this->db->where('sale_id', $post->customerNo);
					$get = $this->db->get('master_sale');

					$output["responseCode"] 		= "4042512";
		  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found] ";
		  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
		  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

					if ($get->num_rows() > 0){
						// Return True
						$data_sale = $get->row();
						if (date('Y-m-d H:i:s', strtotime($data_sale->sale_datelimit)) < date('Y-m-d H:i:s')){
							$output["responseCode"] 		= "4042519";
				  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account";
				  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account expired";
				  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Valid kadaluarsa";
						}else{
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
								$output["virtualAccountData"]["virtualAccountName"] 				= substr($data_sale->member_nama, 0, 30);

								if ($mbayar != $harga_total){
							    $output["responseCode"] 																		= "4042513";
								  $output["responseMessage"] 																	= "Invalid Amount";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Failed, Payment not match';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Gagal, Pembayaran Tidak Sesuai';
								}else{
									$output["responseCode"] 																		= "2002500";
								  $output["responseMessage"] 																	= "Successful";
									$output["virtualAccountData"]["paymentFlagReason"]['english'] = 'Success';
									$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = 'Sukses';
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

									$this->load->model('adminmodel');
									$harga_total = $sale_price+$sale_ongkir+$data_sale->sale_biayalain;
									$object_update_sale['sale_datetrf'] = date('Y-m-d H:i:s');
									$object_update_sale['sale_totalbayar'] = $harga_total;
									$object_update_sale['sale_tanggalbayar'] =  date('Y-m-d H:i:s');
									$this->db->where('sale_id', $data_sale->sale_id);
									$this->db->update('master_sale', $object_update_sale);
									$this->adminmodel->konfirmasi_pembelian($data_sale->sale_id, 'sukses', 'callback');
									$this->db->insert('master_callback_bca', $data_aslixx);
									

									// $this->send_wa($data_sale->sale_id, $data_sale->sale_secureid);
							  }
						    
					    }else{
					    	$output["responseCode"] 		= "4042514";
					  		$output["responseMessage"] 	= "Paid Bill";
					  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account already paid";
					  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account Valid sudah lunas";
					    }
					  }
				  }
				}
			}
				
		  $output["virtualAccountData"]["partnerServiceId"]						= sprintf("%' 8s", $header['X-Partner-Id']);
			$output["virtualAccountData"]["customerNo"] 								= $post->customerNo;
			$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
			$output["virtualAccountData"]["paymentRequestId"] 					= $post->paymentRequestId;
			$output["virtualAccountData"]["paidAmount"]["value"] 				= $mbayar;
			$output["virtualAccountData"]["paidAmount"]["currency"] 		= 'IDR';
			$output["virtualAccountData"]["trxDateTime"] 								= $this->generateIsoTime();

			echo json_encode($output, JSON_PRETTY_PRINT);	
		}
	
	}

	public function status($value='')
	{
		$json = file_get_contents('php://input');
		$post = json_decode($json);
		$header = getallheaders();
		$harga_total = 0;
		$statusBayar = 'Failed';
		$statusBayarInd = 'Batal';

		$cek_1 = $this->cek_auth();
		if (!json_decode($cek_1)->status){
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
	  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";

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
					$output["virtualAccountData"]["paymentFlagReason"]['english'] = $statusBayar;
					$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = $statusBayarInd;
					if ($statusBayar == 'Failed'){
						$harga_total = 0;
					}
			  }
			}else if (substr($post->customerNo, 0,1) == '6'){ //khusus topup
				$nomerID = $post->customerNo;
				$namauser = substr($post['customerNo'], 1,7);
				$this->db->order_by('topup_id', 'desc');
				$this->db->where('topup_status', 'pending');
				$this->db->where('topup_paymentdata', $nomerID);
				$get = $this->db->get('master_topup');

				$output["responseCode"] 		= "2002600";
	  		$output["responseMessage"] 	= "Invalid Bill/Virtual Account [Not Found]";
	  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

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
					$output["virtualAccountData"]["paymentFlagReason"]['english'] = $statusBayar;
					$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = $statusBayarInd;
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
	  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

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
					$output["virtualAccountData"]["paymentFlagReason"]['english'] = $statusBayar;
					$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = $statusBayarInd;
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
	  		$output["virtualAccountData"]["paymentFlagReason"]["english"]		= "Virtual Account not listed";
	  		$output["virtualAccountData"]["paymentFlagReason"]["indonesia"]	= "Input no Virtual Account tidak terdaftar";

				if ($get->num_rows() > 0){
					$data_sale = $get->row();
					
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
					$output["virtualAccountData"]["paymentFlagReason"]['english'] = $statusBayar;
					$output["virtualAccountData"]["paymentFlagReason"]['indonesia'] = $statusBayarInd;
					if ($statusBayar == 'Failed'){
						$harga_total = 0;
					}
			  }
			}

			$reqID = (isset($post->inquiryRequestId))?$post->inquiryRequestId : '';
			$payID = (isset($post->paymentRequestId))?$post->paymentRequestId : '';
			

			$output["virtualAccountData"]["partnerServiceId"]						= sprintf("%' 8s", $header['X-Partner-Id']);
			$output["virtualAccountData"]["customerNo"] 								= $post->customerNo;
			$output["virtualAccountData"]["virtualAccountNo"] 					= $post->virtualAccountNo;
			$output["virtualAccountData"]["inquiryRequestId"] 					= $reqID;
			$output["virtualAccountData"]["paymentRequestId"] 					= $payID;
			$output["virtualAccountData"]["paidAmount"]["value"] 				= $harga_total.'.00';
			$output["virtualAccountData"]["paidAmount"]["currency"] 		= 'IDR';
			$output["virtualAccountData"]["trxDateTime"] 								= $this->generateIsoTime();

			echo json_encode($output, JSON_PRETTY_PRINT);	
		}
	}

}

/* End of file  */
/* Location: ./application/controllers/ */