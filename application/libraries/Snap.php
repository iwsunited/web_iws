<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Snap
{
	protected $clientId = 'e5c38170a55f43c8b668db13318f93df';
	protected $secret = 'Nk63HZIrUq/zUPptFLxuN8dYWe/3tO5MPljmJPI8p0E=';
	protected $publicKey = '8e2884c8927045f2b20aaa588fc99a48';
	protected $privateKey = '+lNTh1AUgDu+wXGonzVLODbIisrh0ciyeu90CMJZRfk=';
	protected $url = 'https://apidevportal.bi.go.id/snap/v1';

	protected $partnerId = '41807553358950093184162180797837';
	protected $chanelId = '95221';
	protected $customerMerchantId = '8a95f0026d2860f301'; // Sembuarang
	protected $partnerReferenceNo = '2020102900000000000001';
	protected $CompanyCode = '13769';

	public  $encrypt_method = 'AES-256-CBC';
	public $waktu = '';
	public $token = '';

	public function __construct()
	{
        $this->ci =& get_instance();
	}

	public function encrypt ( $string = '')
  {
		$iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
		$encrypted = openssl_encrypt($string, 'aes-256-cbc', $this->secret, 0, $iv);
  	
    return $encrypted;
  }

	public function snap_curl($method ='', $header=[], $url='', $post='', $get='', $hit = 'true')
	{
		$ch = curl_init();
		$complete_url = $this->url . '' . $url;
		curl_setopt($ch, CURLOPT_URL, $complete_url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, true);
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
		if ($hit == 'true'){
			the_counter('BCA');
		}

		return json_decode($return);
	}

	public function generateIsoTime()
  {
   	$date = date('Y-m-d\TH:i:s');
    $ISO8601 = sprintf("$date%s%s", substr(microtime(), 0, 0), date('P'));
    $this->waktu = $ISO8601;
    return $ISO8601;
  }

  public function makeIsoTime($dates='')
  {
  	$dates = ($dates == '')? date('Y-m-d H:i:s') : $dates;
   	$date = date('Y-m-d\TH:i:s', strtotime($dates));
    $ISO8601 = sprintf("$date%s%s", substr(microtime(), 0, 0), date('P'));
    return $ISO8601;
  }

  public function get_signature_access_token($value='')
	{
		$this->generateIsoTime();
		$header = ["X-TIMESTAMP: ".$this->waktu, "X-CLIENT-KEY: ".$this->clientId, "Private_Key: ".$this->privateKey, "Content-Type: application/json"];
		$url = '/api/v1.0/utilities/signature-auth';
		$post = "";
		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs->signature;
	}

	public function generateToken($value='')
	{
		$this->generateIsoTime();
		$signature = $this->get_signature_access_token();
		echo 'Time : '.$this->waktu;
		echo '<br>';
		echo 'Signature Token : '.$signature;
		echo '<br>';
		$header = ["X-TIMESTAMP: ".$this->waktu, "X-CLIENT-KEY: ".$this->clientId, "X-SIGNATURE: ".$signature, "Content-Type: application/json"];
		$url = '/api/v1.0/access-token/b2b';
		$post = "{'grantType':'client_credentials'}";
		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		if (isset($rs->accessToken)){
			$this->token = $rs->accessToken;
			return $rs->accessToken;
		}else{
			return false;
		}
	}

	public function get_signature_service($method='', $TheUrl='',$content='')
	{
		$this->generateToken();
		echo 'Token : '.$this->token;
		echo '<br>';
		$header = ["X-TIMESTAMP: ".$this->waktu, "X-CLIENT-SECRET: ".$this->secret, "HttpMethod: ".$method, "EndpoinUrl: ".$TheUrl,"AccessToken: ". $this->token, "Content-Type: application/json"];
		$url = '/api/v1.0/utilities/signature-service';
		$post = $content;
		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs->signature;
	}

	public function generateTokenB2BC($value='')
	{
		$signature = $this->get_signature_access_token();
		$header = ["X-TIMESTAMP: ".$this->waktu, "X-CLIENT-KEY: ".$this->clientId, "X-SIGNATURE: ".$signature, "Content-Type: application/json"];
		$url = '/api/v1.0/access-token/b2b2c';
		$post = "{'grantType':'authorization_code','authCode':'a6975f82-d00a-4ddc-9633-087fefb6275e','refreshToken':'83a58570-6795-11ec-90d6-0242ac120003'}";
		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function setNewCard($value='') /// masih menjadi pertanyaan
	{
		$url = '/api/v1.0/registration-card-bind';

		$cardData = [
			'bankCardType' => 'D',
			'bankCardNo' => '5221843000100021',
			'identificationNo' => '1234567',
			'identificationType' => '02',
			'email' => 'crisevan@gmail.com',
			'expiryDate' => '1023'
		];
		$string = json_encode($cardData);
		$card = $this->encrypt($string);

		$payload = [
			'cardData' => $card,
			'custIdMerchant' => $this->customerMerchantId,
			'accountName' => 'Bank1',
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];
		
		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;	
	}

	public function ListCard($value='')
	{
		$url = '/api/v1.0/registration-card-inquiry';
		$url .= '?custIdMerchant='.$this->customerMerchantId;
		$post = "{}";
		$signature = $this->get_signature_service('GET',$url, $post);
		
		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];
		$rs = $this->snap_curl('GET',$header,$url,$post,'nohit');
		return $rs;	
	}

	public function getBalance($value='')
	{
		$url = '/api/v1.0/balance-inquiry';
		$payload = [
			'bankCardToken' => '6d7963617264746f6b656e',
			'accountNo' => '2000100101'
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function getMutasi($value='')
	{
		$url = '/api/v1.0/bank-statement';
		$payload = [
			'partnerReferenceNo' => $this->partnerReferenceNo,
			'bankCardToken' => '6d7963617264746f6b656e',
			'accountNo' => '2000200202',
			'fromDateTime' => $this->makeIsoTime(date('Y-m-d H:i:s', strtotime('-5 days'))),
			'toDateTime' => $this->makeIsoTime(),
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function cekRekening($value='')
	{
		$url = '/api/v1.0/account-inquiry-internal';
		$payload = [
			'partnerReferenceNo' => $this->partnerReferenceNo,
			'beneficiaryAccountNo' => '2000100101'
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function cekRekeningLain($value='')
	{
		$url = '/api/v1.0/account-inquiry-external';
		$payload = [
			'beneficiaryBankCode' => '008',
			'beneficiaryAccountNo' => '8000800808'
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function transferSesama($value='')
	{
		$amount = '10000';
		$url = '/api/v1.0/transfer-intrabank';
		$payload = [
			"partnerReferenceNo" => $this->partnerReferenceNo, 
			"amount" => [
				"value" => $amount.'.00',
				"currency" => "IDR"
			],
			"currency" => "IDR",
			"sourceAccountNo" => '2000200202',
			"beneficiaryAccountNo" => '2000100101',
			"transactionDate" => $this->makeIsoTime()
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function transferKeluar($value='')
	{
		$amount = '100000';
		$url = '/api/v1.0/transfer-intrabank';
		$payload = [
			"partnerReferenceNo" => $this->partnerReferenceNo, 
			"amount" => [
				"value" => $amount.'.00',
				"currency" => "IDR"
			],
			"currency" => "IDR",
			"sourceAccountNo" => '2000200202',
			"beneficiaryAccountNo" => '2000100101',
			"beneficiaryBankCode" => '008',
			"transactionDate" => $this->makeIsoTime()
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	// Virtual Account BI Snap

	public function createVA($value='')
	{
		$amount = '100000';
		$url = '/api/v1.0/transfer-va/create-va';
		$payload = [
			"partnerServiceId" => $this->CompanyCode, 
			"customerNo" => 'IWS0000001', 
			"virtualAccountNo" => "67856",
			"virtualAccountName" => "Sdr. Jhono Mande",
			"trxId" => "IWS0000001-1",
			"totalAmount" => [
				"value" => $amount.'.00',
				"currency" => "IDR"
			],
			"expiredDate" => $this->makeIsoTime(date('Y-m-d H:i:s', strtotime('+6 Hours')))
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function cekVA($value='')
	{
		$amount = '100000';
		$url = '/api/v1.0/transfer-va/inquiry';
		$payload = [
			"partnerServiceId" => $this->CompanyCode, 
			"customerNo" => 'IWS0000001', 
			"inquiryRequestId" => "IWS0000001-1",
			"virtualAccountNo" => "67856",
			"trxId" => "IWS0000001-1",
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function payVA($value='')
	{
		$amount = '100000';
		$url = '/api/v1.0/transfer-va/payment';
		$payload = [
			"partnerServiceId" => $this->CompanyCode, 
			"customerNo" => 'IWS0000001', 
			"inquiryRequestId" => "IWS0000001-1",
			"virtualAccountNo" => "67856",
			"trxId" => "IWS0000001-1",
			"paidAmount" => [
				"value" => $amount.'.00',
				"currency" => "IDR"
			],
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}

	public function statusVA($value='')
	{
		$amount = '100000';
		$url = '/api/v1.0/transfer-va/status';
		$payload = [
			"partnerServiceId" => $this->CompanyCode, 
			"customerNo" => 'IWS0000001', 
			"virtualAccountNo" => "67856",
			"inquiryRequestId" => "IWS0000001-1",
			"paymentRequestId" => "IWS0000001-1"
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('POST',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('POST',$header,$url,$post,'nohit');
		return $rs;
	}



	public function deleteVA($value='')
	{
		$amount = '100000';
		$url = '/api/v1.0/transfer-va/delete';
		$payload = [
			"partnerServiceId" => $this->CompanyCode, 
			"customerNo" => 'IWS0000001', 
			"virtualAccountNo" => "67856",
			"trxId" => "IWS0000001-1"
		];
		$post = json_encode($payload);
		$signature = $this->get_signature_service('DELETE',$url, $post);

		$header = [
			"X-TIMESTAMP: ".$this->waktu, 
			"X-PARTNER-ID: ".$this->clientId, 
			"X-EXTERNAL-ID: ".$this->partnerId, 
			"X-SIGNATURE: ".$signature,
			"CHANNEL-ID: ".$this->chanelId,
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json"
		];

		$rs = $this->snap_curl('DELETE',$header,$url,$post,'nohit');
		return $rs;
	}

}

/* End of file snap.php */
/* Location: ./application/libraries/snap.php */
