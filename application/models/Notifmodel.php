<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Notifmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function send($member)
	{
		//$this->load->model('smsmodel');

		//$this->smsmodel->kirim($member->tlf, 'PEMBERITAHUAN! Segera lakukan perubahan data Bank Anda, karena kami tidak dapat melakukan proses Auto Transfer ke Rekening Anda. IWS UNITED');
		
		$message = 'PEMBERITAHUAN! <br>
		Dengan ini menerangkan bahwa nomor rekening sebagai berikut :
		<br>
		Nama Bank	: '.$member->bank_nama.'<br>

		Atas Nama : '.$member->member_nama_rekening.'<br>

		Nomor Rekening : '.$member->member_no_rekening.'<br><br>

		Merupakan rekening yang <b>TIDAK VALID</b>
		Segera lakukan perubahan data Bank Anda, karena kami tidak dapat melakukan proses Auto Transfer ke Rekening Anda.<br><br>

		Salam Hangat,<br>
		TIM IWS UNITED';
		$subject = 'Pemberitahuan Kesalahan Data Bank';
		$this->mainmodel->send_email($member->member_email, $message, $subject);

		// $this->mainmodel->notifMessage($member->id,$subject, $message);
	}

}

/* End of file  */
/* Location: ./application/models/ */