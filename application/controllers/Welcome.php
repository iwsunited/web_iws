<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	public function cek_jaringan($member_baru='45689')
	{
		$jaringan = $this->jaringanmodel->get_upline_keatas($member_baru);
		echo "<pre>";
		print_r ($jaringan);
		echo "</pre>";
	}

	public function cek_data($jumlah_bv='2000', $member_baru='')
	{
		$jaringan = $this->jaringanmodel->get_upline_keatas($member_baru);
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
				$bv_his['bvhistori_detail'] 	= 'Get Dari Member'.$data->secure_username;
				$this->db->insert('master_bvhistori', $bv_his);
			}
			
			$no++;
		}
		// $this->db->insert_batch('master_bvhistori', $bv_history);
	}
	}

	public function update_secure($value='')
	{
		$this->db->where('secure_member_id >', '45040');
		$tab = $this->db->get('master_secure');
		foreach ($tab->result() as $data) {
			$this->db->where('secure_member_id', $data->secure_member_id);
			$update['secure_id'] = $data->secure_member_id;
			$this->db->update('master_secure',$update);
		}
		// echo "<pre>";
		// print_r ($cek->result());
		// echo "</pre>";
	}

	public function tes($length='')
	{
		$explode 	= explode('IWS', $length) ;
		echo count($explode);

		// $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  //   $charactersLength = strlen($characters);
  //   $randomString = '';
  //   for ($i = 0; $i < $length; $i++) {
  //       $randomString .= $characters[rand(0, $charactersLength - 1)];
  //   }
  //   echo $randomString;
	}

	// public function update_masteranggota($value='')
	// {
	// 	$this->db->where('id <= ', '45038');
	// 	$member = $this->db->get('tb_anggota');
	// 	foreach ($member->result() as $data) {
	// 		$update['secure_jmlkiri'] 	= $data->jmlkiri;
	// 		$update['secure_jmlkanan'] 	= $data->jmlkanan;
	// 		$update['secure_serial'] 		= $data->actifasi_user;
	// 		$update['secure_password'] 	= $data->password;
	// 		$this->db->update('master_secure', $update);
	// 	}
	// }

	// public function insert_anggota($value='')
	// {
	// 	$this->db->where('id >', '45038');
	// 	$memberx = $this->db->get('tb_anggota');
		
	// 	foreach ($memberx->result() as $data) {
	// 		$secure['secure_member_id'] = $data->id;
	// 		$secure['secure_username'] 	= 'IWS'.$data->pin;
	// 		$secure['secure_password'] 	= $data->password;
	// 		$secure['secure_serial'] 		= strtoupper($data->actifasi_user);
	// 		$secure['secure_sponsor'] 	= $data->generasi_dari;
	// 		$secure['secure_upline'] 		= $data->idreferensi;
	// 		$secure['secure_posisi'] 		= $data->posisi;
	// 		$secure['secure_jmlkiri'] 	= $data->jmlkiri;
	// 		$secure['secure_jmlkanan'] 	= $data->jmlkanan;
	// 		$secure['secure_paket'] 		= $data->jenis_paket;

			

	// 		$member['member_nama'] 						= $data->nama;
	// 		$member['member_id'] 							= $data->id;
	// 		$member['member_email'] 					= $data->email;
	// 		$member['member_kelamin'] 				= $data->jk;
	// 		$member['member_telf'] 						= '+62'.$data->tlf;
	// 		$member['member_wa'] 							= '+62'.$data->tlf;
	// 		$member['member_alamat'] 					= $data->alamat;
	// 		$member['member_provinsi'] 				= $data->provinsi;
	// 		$member['member_kota'] 						= $data->kota;
	// 		$member['member_kecamatan'] 			= '';
	// 		$member['member_kodepost'] 				= $data->kodepos;
	// 		$member['member_tempatlahir'] 		= $data->kota_lahir;
	// 		$member['member_tanggallahir'] 		= date('Y-m-d', strtotime($data->tgllahir));
	// 		$member['member_nama_rekening'] 	= $data->namarekening;
	// 		$member['member_no_rekening'] 		= $data->norekening;
	// 		$member['member_bank'] 						= $data->namabank;
	// 		$member['member_ktp'] 						= $data->ktp;
	// 		$member['member_npwp'] 						= $data->npwp;
	// 		$member['member_nama_ibu'] 				= $data->waris_nama_ibu;
	// 		$member['member_nama_ahli_waris'] = $data->waris_nama_ahli;
	// 		$member['member_hubungan_aw'] 		= $data->waris_hubungan;
	// 		$member['member_tanggal_join'] 		= date('Y-m-d H:i:s', strtotime($data->date_join));
	// 		$member['member_foto'] 						= $data->avatar;
			
			

	// 		$bv['bv_userid'] = $data->id;
	// 		$bv['bv_amount'] = '2000';
			
	// 		// $this->db->insert('master_member', $member);
	// 		// $this->db->insert('master_secure', $secure);
	// 		// $this->db->insert('master_bv', $bv);
	// 	}
	// }

	// public function update_serial($value='')
	// {
	// 	$get = $this->db->get('master_secure');
	// 	foreach ($get->result() as $data) {
	// 		$this->db->where('secure_member_id', $data->secure_member_id);
	// 		$secure['secure_serial'] 		= strtoupper($data->secure_serial);
	// 		$this->db->update('master_secure', $secure);
	// 	}
	// }

	// public function cek_bank($value='')
	// {
	// 	$this->db->where('member_provinsi', 'JAKARTA TIMUR');
	// 	$this->db->select('distinct(member_provinsi)');
	// 	$get = $this->db->get('master_member');
		
	// 	foreach ($get->result() as $data) {
	// 		$this->db->where('member_provinsi', 'JAKARTA TIMUR');
	// 		// $this->db->or_where('member_provinsi', 'Jateng');
	// 		$object['member_provinsi'] = '6';
	// 		$this->db->update('master_member', $object);
	// 	}
	// 	echo "<pre>";
	// 	print_r ($get->result());
	// 	echo "</pre>";
	// }

	// Tinggal ubah Provinsi dan kota
	// ubah juga BANK
}
