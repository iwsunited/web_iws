<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Openapi extends CI_Controller {

	//PASSWORD BCA KUM2FPHM

	public $timestamp = '';
	public $client_id = "IWSBCA"; 
	public $client_secret = "ashdkahkj-ajdh272-827hjas-37293"; 
	public $public_key = "-----BEGIN PUBLIC KEY-----
MIIBIjANBgk4hkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA2LZkuU+yemb14+eKdwuQKUZMM1fK/XKKZAZDcYQ4dgN6q11IDUCr22txaP7gmnyHpFyJHcu4FEbVbnEJp9w8hCisiJTUsqT79aqzySYDK01j650NQUIDQWPBVBcoL4Cv1fGwd0rLoGaGrzQLekoqEUloXX9e0k2P+JeDzNnldX01+0V1gXq3c4wSYtrpovVbdMHqvj1toFUyZjVN2wUUJaUs2fC/IZvqpw5p5Bwak33J8e5soJ+i/ij7rttZoq+brHbgg5KwmGdIL7jUqLUx1uJZUPOVM+GwvKXau/7VZKCU1XWnYo7NCYyhoIdIXSRjotW3WFvXXQdXrsvQHxHFSwIDAQAB
-----END PUBLIC KEY-----";
	
	public $chanel_id = '12345';
	public $partner = '67890';


	public $token = '';
	// public $CompanyCode = '12345';
	public $CompanyCode = '67890';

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


	
	public function token()
	{
		$header = getallheaders();
		$isi_error = false;
		$timestamp = $header['X-Timestamp'];
		if (!$this->isTimestampIsoValid($timestamp)){
			header("HTTP/1.1 400");
			$return['responseCode'] = "4007301";
			$return['responseMessage'] = 'Invalid field format [X-TIMESTAMP]';
		}

		if (is_error){
			header("HTTP/1.1 400");
			$return['responseCode'] = "4007301";
			$return['responseMessage'] = 'Invalid field format [clientId/clientSecret/grantType]';
		}
		echo json_encode($return, JSON_PRETTY_PRINT);	
	}

}

/* End of file  */
/* Location: ./application/controllers/ */
