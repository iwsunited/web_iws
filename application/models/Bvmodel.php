<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bvmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('jaringanmodel');
	}


	public function insertBv($jumlah_bv, $member_baru, $cek_pangkat='yes')
	{
		$pin_member_baru = userdata(['secure_id' => $member_baru])->secure_username;
		
		$insert_kaki['kaki_kiri'] = '0';
		$insert_kaki['kaki_kanan'] = '0';
		$insert_kaki['kaki_userid'] = $member_baru;
		$this->db->insert('master_kaki', $insert_kaki);

		$jaringan = $this->jaringanmodel->get_upline_keatas($member_baru);
		$nomer = 0;
		$bv_history = [];

		// insert BV Pribadi
		$this->db->where('bv_userid', $member_baru);
		$cek_probadi = $this->db->get('master_bv');
		if ($cek_probadi->num_rows() == 0){
			$insert['bv_amount'] = $jumlah_bv;
			$insert['bv_userid'] = $member_baru;
			$this->db->insert('master_bv', $insert);
			$bvvvvv = $insert['bv_amount'];
		}else{
			$get_bv = $cek_probadi->row();
			$update['bv_amount'] = $jumlah_bv+$get_bv->bv_amount;
			$this->db->where('bv_userid', $member_baru);
			$this->db->update('master_bv', $update);
			$bvvvvv = $update['bv_amount'];
		}
		// Cek Naik Pangkat paket atau tidak
		if ($cek_pangkat == 'yes'){
			$this->cek_kenaikan_pangkat($member_baru, $bvvvvv);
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
				$get_kaki = $this->db->get_where('master_kaki', ['kaki_userid' => $data->secure_id])->row();
				$kaki['kaki_kiri'] 	= ($posisi_sebelumnya == 1)? ($get_kaki->kaki_kiri+$jumlah_bv) : $get_kaki->kaki_kiri;
				$kaki['kaki_kanan'] = ($posisi_sebelumnya == 2)? ($get_kaki->kaki_kanan+$jumlah_bv) : $get_kaki->kaki_kanan;

				$this->db->where('kaki_userid', $data->secure_id);
				$this->db->update('master_kaki', $kaki);
				
				// Update Jumlah Kaki Member
				$update_jmlkaki['secure_jmlkiri'] = ($posisi_sebelumnya == 1)? $data->secure_jmlkiri+1 : $data->secure_jmlkiri;
				$update_jmlkaki['secure_jmlkanan'] = ($posisi_sebelumnya == 2)? $data->secure_jmlkanan+1 : $data->secure_jmlkanan;
				$this->db->where('secure_id', $data->secure_id);
				$this->db->update('master_secure', $update_jmlkaki);


				$this->db->where('paket_id', $data->secure_paket);
				$get_paket	= $this->db->get('master_paket')->row();
				$regulasi_paket = $get_paket->paket_bvpair;
				
				// Menentukan jumlah perkalian BV baru dengan regulasi paket
				$perkalian = ceil($jumlah_bv/$regulasi_paket);
				for ($i=0; $i < $perkalian; $i++) { 
					$get_kaki = $this->db->get_where('master_kaki', ['kaki_userid' => $data->secure_id])->row();
					// cek apakah semua kaki bisa dikurangi regulasi
					$cek_kaki_kiri = $get_kaki->kaki_kiri - $regulasi_paket;
					$cek_kaki_kanan = $get_kaki->kaki_kanan - $regulasi_paket;
					if (($cek_kaki_kiri >= 0) && ($cek_kaki_kanan >= 0)){
						// Update Kaki karena sesuai dengan regulasi
						$kaki['kaki_kiri'] 	= ($get_kaki->kaki_kiri-$regulasi_paket);
						$kaki['kaki_kanan'] = ($get_kaki->kaki_kanan-$regulasi_paket);
						$this->db->where('kaki_userid', $data->secure_id);
						$this->db->update('master_kaki', $kaki);

						$presentase_bonus 	= $get_paket->paket_pasangan;
						$flashout 					= $this->bonusmodel->cek_flashout($data->secure_id, $get_paket->paket_flashout);
						if ( $flashout == TRUE ) {
							$this->bonusmodel->insert_pasangan( $data->secure_id, $presentase_bonus);
							makeNotif('Selamat Anda mendapat Bonus Pasangan dari pendaftaran member '.$pin_member_baru,$data->secure_id);
						}else{
							if ($get_paket->paket_reward != ''){
								$this->bonusmodel->insert_reward($data->secure_id, $get_paket->paket_reward);
								// makeNotif('Selamat Anda mendapat Bonus Reward dari pendaftaran member '.$pin_member_baru,$data->secure_id);
							}
						}
					}
				}

				$bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
				$bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
				$bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
				$bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s');
				$bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member'.$pin_member_baru;
				$nomer++;
			}
			
			$no++;
		}
		$this->db->insert_batch('master_bvhistori', $bv_history);
	}


	public function cek_kenaikan_pangkat($memberid='', $nilai_bv='')
	{
		$this->db->order_by('paket_id', 'asc');
		$paket = $this->db->get('master_paket');
		foreach ($paket->result() as $data) {
			if ($nilai_bv >= $data->paket_bv){
				$paket = $data->paket_id;
				$nama = $data->paket_nama; 
			}
		}
		$this->db->where('secure_id', $memberid);
		$update_member['secure_paket'] = $paket;
		$this->db->update('master_secure', $update_member);

		makeNotif('Selamat status Anda Naik menjadi Member '.$nama, $memberid);
	}
}

/* End of file  */
/* Location: ./application/models/ */