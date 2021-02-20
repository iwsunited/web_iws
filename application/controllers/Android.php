<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Android extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function setToken()
	{
		if (! $this->input->post()){
			echo 'Must Be In post';
		}else{
			$user_token 	= post('user_token');
			$user_id 			= post('user_id');
			$user_type 		= post('user_type');

			if ($user_type == 'admin'){
				$this->db->where('karyawan_id', $user_id);
				$karyawan['karyawan_token'] = $user_token;
				$this->db->update('master_karyawan', $karyawan);
			}else{
				echo 'cant set Token';
			}
		}
		
	}



}

/* End of file  */
/* Location: ./application/controllers/ */