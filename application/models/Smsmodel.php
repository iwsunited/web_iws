<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Smsmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function cekBalance(){
		return json_decode(json_decode(json_encode(file_get_contents('https://gsm.zenziva.net/api/balance/?userkey=20t1ni&passkey=c3lc0mt3k'))));
	}

}

/* End of file  */
/* Location: ./application/models/ */