<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mainmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function send_email($to='', $mail = '', $subject='Forget Password Code')
	{
		
		$config = [
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'protocol'  => 'smtp',
        'smtp_host' => 'smtp-relay.sendinblue.com',
        'smtp_user' => 'indo.wijaya.adm@gmail.com',  // Email gmail
        'smtp_pass'   => 'xWkOBqhFyEUS1z0s',  // Password gmail
        'smtp_crypto' => 'tls',
        'smtp_port'   => 587,
        'crlf'    => "\r\n",
        'newline' => "\r\n"
    ];

    $this->load->library('email', $config); 
    $this->email->from(CNF_EMAIL, CNF_APPNAME);

    $this->email->to($to); 
    $this->email->subject($subject); 
    
    $this->email->message($mail);

		
		if ($this->email->send()) {
			return true;
		} else {
			return false;
		}
	}

}

/* End of file  */
/* Location: ./application/models/ */