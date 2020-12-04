<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mainmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function send_email($to='', $mail = '', $subject='Forget Password Code')
	{
		$config['wordwrap'] = TRUE;
		$config['mailtype'] = 'html';
		$config['protocol	'] = 'mail';
		$this->load->library('email', $config);
		$this->email->from(CNF_EMAIL1, APP_NAME);
		$this->email->to($to);
		$this->email->subject($subject);
		$this->email->message($mail);
		$this->email->send();
	}

}

/* End of file  */
/* Location: ./application/models/ */