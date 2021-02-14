<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bvmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('jaringanmodel');
	}


	public function insertBv($jumlah_bv, $member_baru)
	{
		$pin_member_baru = userdata(['secure_id' => $member_baru])->secure_username;
		if (option('send_bv') == 'sponsor'){
			$jaringan = $this->jaringanmodel->get_sponsor_keatas($member_baru);
		}else{
			$jaringan = $this->jaringanmodel->get_upline_keatas($member_baru);
		}
		$nomer = 0;
		$bv_history = [];

		// insert BV Pribadi
		$this->db->where('bv_userid', $member_baru);
		$cek_probadi = $this->db->get('master_bv');
		if ($cek_probadi->num_rows() == 0){
			$insert['bv_amount'] = $jumlah_bv;
			$insert['bv_userid'] = $member_baru;
			$this->db->insert('master_bv', $insert);
		}else{
			$get_bv = $cek_probadi->row();
			$update['bv_amount'] = $jumlah_bv+$get_bv->bv_amount;
			$this->db->where('bv_userid', $member_baru);
			$this->db->update('master_bv', $update);
		}
		
		$no = 0;
		foreach ($jaringan as $data) {
			// cek dia sudah ada record belum
			$this->db->where('bvjaringan_userid', $data->secure_id);
			$cek = $this->db->get('master_bvjaringan');
			$claim_posisi[$no]['id'] = $data->secure_id;
			$claim_posisi[$no]['posisi'] = $data->secure_posisi;
			
			if ($data->secure_id != $member_baru){
				$posisi_sebelumnya = $claim_posisi[$no-1]['posisi'];

				if ($cek->num_rows() == 0){
					// model insert
					$bv['bvjaringan_left'] = ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
					$bv['bvjaringan_right'] = ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
					$bv['bvjaringan_userid'] = $data->secure_id;
					
					$this->db->insert('master_bvjaringan', $bv);
				}else{
					// model update
					$data_bv = $cek->row();
					if ($posisi_sebelumnya == 1){
						$bv['bvjaringan_left'] = $jumlah_bv+$data_bv->bvjaringan_left;
						$bv['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv['bvjaringan_right'] = $jumlah_bv+$data_bv->bvjaringan_right;
						$bv['bvjaringan_left'] = $data_bv->bvjaringan_left;
					}
					$this->db->where('bvjaringan_userid', $data->secure_id);
					$this->db->update('master_bvjaringan', $bv);
				}
				// $bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
				// $bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
				// $bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
				// $bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s');
				// $bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member'.$data->secure_username;
				$nomer++;

				$bv_his['bvhistori_userid'] 	= $data->secure_id;
				$bv_his['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
				$bv_his['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
				$bv_his['bvhistori_date']	 		= date('Y-m-d H:i:s');
				$bv_his['bvhistori_detail'] 	= 'Get Dari Member'.$pin_member_baru;
				$this->db->insert('master_bvhistori', $bv_his);
			}else{
				$bv_his['bvhistori_userid'] 	= $data->secure_id;
				$bv_his['bvhistori_left'] 		= '2222';
				$bv_his['bvhistori_right'] 		= '2222';
				$bv_his['bvhistori_date']	 		= date('Y-m-d H:i:s');
				$bv_his['bvhistori_detail'] 	= 'test error';
				$this->db->insert('master_bvhistori', $bv_his); 
			}
			
			$no++;
		}
		// $this->db->insert_batch('master_bvhistori', $bv_history);
	}

}

/* End of file  */
/* Location: ./application/models/ */