<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Aspi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function index($todo = '',$data = '')
	{
		$this->load->library('snap');
		$do = $this->snap->$todo($data);
		$this->output->set_content_type('application/json');
		echo json_encode( $do );
	}

}

/* End of file  */
/* Location: ./application/controllers/ */