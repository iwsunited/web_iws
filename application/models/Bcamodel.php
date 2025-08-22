<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bcamodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function do($function = '', $arrayData = [])
	{
		$this->load->library('bcaapi');
		$data 	= $this->bcaapi->$function($arrayData);
		$this->output->set_content_type('application/json');
		return json_encode($data);
	}

	public function todo($function = '', $arrayData = [])
	{
		$this->load->library('bcaapi2');
		$data 	= $this->bcaapi2->$function($arrayData);
		$this->output->set_content_type('application/json');
		return json_encode($data);
	}

}

/* End of file  */
/* Location: ./application/models/ */