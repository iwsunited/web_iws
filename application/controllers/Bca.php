<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bca extends CI_Controller {

	public $CompanyCode = '12345';

	public function __construct()
	{
		parent::__construct();
		header('Access-Control-Allow-Origin: *');
	}

	public function test($val)
	{
		$this->load->library('bcaapi2');
		$this->output->set_content_type('application/json');
		print_r ($this->bcaapi2->$val());
	}

	public function getbalance($value='')
	{
		$re = $this->main('get_balance');
		echo "<pre>";
		print_r (json_decode($re));
		echo "</pre>";
	}

	public function get_saldo($value='')
	{
		$this->main('get_balance');
		$ret['status'] = true;
		$this->output->set_content_type('application/json');
		return json_encode($ret);
	}

	public function main($function='', $arrayData = []) // Untuk real API
	{
		$this->load->library('bcaapi');
		$data 	= $this->bcaapi->$function($arrayData);
		$this->output->set_content_type('application/json');
		return json_encode($data);
	}

}

/* End of file  */
/* Location: ./application/controllers/ */

