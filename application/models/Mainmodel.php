<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mainmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function checkRegisterJaringan($value='')
	{
		$this->db->where('register_end <', date('Y-m-d H:i:s'));
		$cek = $this->db->get('master_register');
		if ($cek->num_rows() > 0){
			foreach ($cek->result() as $data) {
				// cek pin apakah sudah aktif
				$this->db->where('pin_upline', $data->register_upline);
				$this->db->where('pin_posisi', $data->register_posisi);
				$pin = $this->db->get('master_pin')->row();
				if ($pin->pin_status != 'aktif'){
					//Hapus data Register dan PIN
					$this->db->where('pin_id', $pin->pin_id);
					$this->db->delete('master_pin');
					$this->db->where('register_id', $data->register_id);
					$this->db->delete('master_register');
				}
			}
		}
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