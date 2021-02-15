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

	public function pecah_bonus($value='')
	{
		$text = 'SPONSOR, PASANGAN, SPONSOR, PASANGAN, SPONSOR, PASANGAN, PASANGAN, SPONSOR, PASANGAN, PASANGAN';
		$exp = explode(', ', $text);
		echo "<pre>";
		print_r ($exp);
		echo "</pre>";
		foreach (array_count_values($exp) as $key => $value) {
			echo $key.' - '.$value;
		}
	}

	public function cek_jaringan($member_baru='11')
	{
		//45689
		$this->db->select('secure_id,secure_username,secure_upline,secure_posisi');
		$this->db->where('secure_id', $member_baru);
		$get_member = $this->db->get('master_secure')->row();
		$data_jaringan[] = $get_member;
		$upline = $get_member->secure_upline;
		for ($i=$get_member->secure_id; $i > 0; $i--) { 
			if ($upline != 0){
				$this->db->select('secure_id,secure_username,secure_upline,secure_posisi');
				$this->db->where('secure_id', $upline);
				$get_upline = $this->db->get('master_secure')->row();
				$data_jaringan[] = $get_upline;
				$upline = $get_upline->secure_upline;
			}
		}
		echo "<pre>";
		print_r ($data_jaringan);
		echo "</pre>";
	} 

	public function jaringan($value='11')
	{
		echo "<pre>";
		print_r ($this->jaringanmodel->get_upline_keatas_mode_baru($value));
		echo "</pre>";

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
