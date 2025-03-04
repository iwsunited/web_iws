<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bvmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('jaringanmodel');
		$this->load->model('isaldomodel');
		$this->load->model('officemodel');
	}

	public function insertRsp($jumlah_rsp, $member)
	{
		$this->db->where('bv_userid', $member);
		$datarsp = $this->db->get('master_bv')->row();
		$update['bv_rsp'] = $datarsp->bv_rsp + $jumlah_rsp;
		$this->db->where('bv_userid', $member);
		$this->db->update('master_bv', $update);
	}

	public function insertBv($paket_user,$jumlah_bv, $user, $cek_pangkat='yes')
	{
		$member_baru = $user->secure_id;
		$the_paket = $this->db->get_where('master_paket', ['paket_id >=' => $paket_user, 'paket_active' => 'T'])->row(); 
		if ($cek_pangkat == 'no'){ //khusus selain upgrade pangkat pokoknya
			$this->bonusmodel->add_bonus($user, $the_paket->paket_sponsor);
		}

		// Bonus Titik
		$cek_generasi = $the_paket->paket_generasi;
		$nominal_bonus = 0; //5000
		if ($jumlah_bv <= 1999){
			$nominal_bonus = 0; //5000
		}else if ($jumlah_bv <= 3999){
			$nominal_bonus = $the_paket->paket_titik;
		}else if ($jumlah_bv >= 4000){
			$nominal_bonus = 0; //20000
		}
		if ($nominal_bonus > 0){
			$this->bonus_titik($user->secure_id, $nominal_bonus);
		}
		
		if ($user->secure_sponsor != 0){
			$sponsor['username'] = userdata(['secure_id' => $user->secure_sponsor])->secure_username;
			$sponsor['nominal'] = $the_paket->paket_sponsor;
		}else{
			$sponsor['username'] = 'PUSAT';
			$sponsor['nominal'] = '0';
		}
		$pasangan = array();
		
		$pin_member_baru = $user->secure_username;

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
			// Naik pangkat 
			$update_member['secure_paket'] = $paket_user;
			$this->db->where('secure_id', $member_baru);
			$this->db->update('master_secure', $update_member);
		}
		$jaringan = $this->jaringanmodel->get_upline_keatas($member_baru);
		
		$no = 0;
		$urutan_grade=1;
		foreach ($jaringan as $data) {
			// cek dia sudah ada record belum
			$this->db->where('bvjaringan_userid', $data->secure_id);
			$cek = $this->db->get('master_bvjaringan');
			$claim_posisi[$no]['id'] = $data->secure_id;
			$claim_posisi[$no]['posisi'] = $data->secure_posisi;
			
			if ($data->secure_id != $member_baru){
				$posisi_sebelumnya = $claim_posisi[$no-1]['posisi'];
				
				// model update
				if ($cek->num_rows() > 0){
					$data_bv = $cek->row();
					
					if ($posisi_sebelumnya == 1){
						$bv_update['bvjaringan_left'] = $jumlah_bv+$data_bv->bvjaringan_left;
						$bv_update['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv_update['bvjaringan_right'] = $jumlah_bv+$data_bv->bvjaringan_right;
						$bv_update['bvjaringan_left'] = $data_bv->bvjaringan_left;			
					}
					$this->db->where('bvjaringan_userid', $data->secure_id);
					$this->db->update('master_bvjaringan', $bv_update);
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
				if ($regulasi_paket != 0){
					// Menentukan jumlah perkalian BV baru dengan regulasi paket
					$perkalian = ceil($jumlah_bv/$regulasi_paket);
					$nomer_pas = 0;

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
							$flashout 					= $this->bonusmodel->cek_flashout_index($data->secure_id, $get_paket->paket_flashout);
							if ($data->secure_id >= 64271){
								if ($cek_generasi > 0){
									$this->bonus_generasi($data->secure_id);
								}
							}
							if ( $flashout == TRUE ) {
								if ($data->secure_status != ''){
									if ($data->secure_access != 99){
										$this->bonusmodel->create_bonustemp('P', $data->secure_id, $presentase_bonus, $urutan_grade);
										$urutan_grade++;
									}else{
										$inser['simpan_secureid'] = $data->secure_id;
										$inser['simpan_amount'] = $presentase_bonus;
										$inser['simpan_name'] = 'PASANGAN';
										$this->db->insert('master_simpan', $inser);
									}
								}else{
									$inser['simpan_secureid'] = $data->secure_id;
									$inser['simpan_amount'] = $presentase_bonus;
									$inser['simpan_name'] = 'PASANGAN';
									$this->db->insert('master_simpan', $inser);
								}
							}else{
								// berikan bonus evi
								$this->db->where('bv_userid', $data->secure_id);
								$bv_user_ini = $this->db->get('master_bv')->row()->bv_amount;
								$limit = ($bv_user_ini >= 2000)? 7 : 5;
								// harus ada perimbangan 16 orang kiri dan 16 orang kanan,, bukan penambahan di jalur pendek sebanyak 16 orang baru.
								// $this->evimodel->give_evi($data->secure_id,$limit, $get_paket->paket_reward);
							}
						}
					}
					
					$bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
					$bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
					$bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
					$bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s');
					$bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member '.$pin_member_baru;
					$nomer++;
				}
			}
			
			$no++;
		}
		if (count($bv_history) > 0){
			$this->db->insert_batch('master_bvhistori', $bv_history);
		}
		// insert Jurnal Bonus
		// $this->officemodel->jurnalBKK(json_encode($sponsor),json_encode($pasangan));
	}

	public function insertBv_sebelum_icleaner($jumlah_bv, $user, $cek_pangkat='yes')
	{
		$member_baru = $user->secure_id;
		$nominal_bonus_sponsor = $this->db->get_where('master_paket', ['paket_bv >=' => $jumlah_bv, 'paket_active' => 'T'])->row()->paket_sponsor; 
		$this->bonusmodel->add_bonus($user, $nominal_bonus_sponsor);
		$this->bonus_titik($user->secure_id);

		$sponsor['username'] = userdata(['secure_id' => $user->secure_sponsor])->secure_username;
		$sponsor['nominal'] = $nominal_bonus_sponsor;
		$pasangan = array();
		
		$pin_member_baru = $user->secure_username;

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
			$cek_pangkat = 'yes';
		}
		// Cek Naik Pangkat paket atau tidak
		if ($cek_pangkat == 'yes'){
			$this->cek_kenaikan_pangkat($member_baru, $bvvvvv);
		}
		
		$no = 0;
		$urutan_grade=1;
		foreach ($jaringan as $data) {
			// cek dia sudah ada record belum
			$this->db->where('bvjaringan_userid', $data->secure_id);
			$cek = $this->db->get('master_bvjaringan');
			$claim_posisi[$no]['id'] = $data->secure_id;
			$claim_posisi[$no]['posisi'] = $data->secure_posisi;
			
			if ($data->secure_id != $member_baru){
				$posisi_sebelumnya = $claim_posisi[$no-1]['posisi'];
				
				// model update
				if ($cek->num_rows() > 0){
					$data_bv = $cek->row();
					
					if ($posisi_sebelumnya == 1){
						$bv_update['bvjaringan_left'] = $jumlah_bv+$data_bv->bvjaringan_left;
						$bv_update['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv_update['bvjaringan_right'] = $jumlah_bv+$data_bv->bvjaringan_right;
						$bv_update['bvjaringan_left'] = $data_bv->bvjaringan_left;			
					}
					$this->db->where('bvjaringan_userid', $data->secure_id);
					$this->db->update('master_bvjaringan', $bv_update);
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
				if ($regulasi_paket != 0){
					// Menentukan jumlah perkalian BV baru dengan regulasi paket
					$perkalian = ceil($jumlah_bv/$regulasi_paket);
					$nomer_pas = 0;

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
							$flashout 					= $this->bonusmodel->cek_flashout_index($data->secure_id, $get_paket->paket_flashout);
							if ($data->secure_id >= 66137){ //64271
								$this->bonus_generasi($data->secure_id);
							}
							if ( $flashout == TRUE ) {
								if ($data->secure_status != ''){
									if ($data->secure_access != 99){
										$this->bonusmodel->create_bonustemp('P', $data->secure_id, $presentase_bonus, $urutan_grade);
										$urutan_grade++;
									}
								}else{
									$inser['simpan_secureid'] = $data->secure_id;
									$inser['simpan_amount'] = '200000';
									$inser['simpan_name'] = 'PASANGAN';
									$this->db->insert('master_simpan', $inser);
								}
							}
						}
					}

					$bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
					$bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
					$bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
					$bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s');
					$bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member '.$pin_member_baru;
					$nomer++;
				}
			}
			
			$no++;
		}
		$this->db->insert_batch('master_bvhistori', $bv_history);
		// insert Jurnal Bonus
		// $this->officemodel->jurnalBKK(json_encode($sponsor),json_encode($pasangan));
	}

	public function insertBv_langsung_bonus_tanpa_index($jumlah_bv, $user, $cek_pangkat='yes')
	{
		$member_baru = $user->secure_id;
		$nominal_bonus_sponsor = $this->db->get_where('master_paket', ['paket_bv >=' => $jumlah_bv, 'paket_active' => 'T'])->row()->paket_sponsor; 
		$this->bonusmodel->add_bonus($user, $nominal_bonus_sponsor);
		$this->bonus_titik($user->secure_upline);

		$sponsor['username'] = userdata(['secure_id' => $user->secure_sponsor])->secure_username;
		$sponsor['nominal'] = $nominal_bonus_sponsor;
		$pasangan = array();
		
		$pin_member_baru = $user->secure_username;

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
			$cek_pangkat = 'yes';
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
				
				// model update
				if ($cek->num_rows() > 0){
					$data_bv = $cek->row();
					
					if ($posisi_sebelumnya == 1){
						$bv_update['bvjaringan_left'] = $jumlah_bv+$data_bv->bvjaringan_left;
						$bv_update['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv_update['bvjaringan_right'] = $jumlah_bv+$data_bv->bvjaringan_right;
						$bv_update['bvjaringan_left'] = $data_bv->bvjaringan_left;			
					}
					$this->db->where('bvjaringan_userid', $data->secure_id);
					$this->db->update('master_bvjaringan', $bv_update);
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
				$nomer_pas = 0;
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
						$this->bonus_generasi($data->secure_id);
						if ( $flashout == TRUE ) {
							if ($data->secure_status != ''){
								if ($data->secure_access != 99){
									// $this->bonusmodel->insert_pasangan( $data->secure_id, $presentase_bonus);
									// $this->bonusmodel->create_bonustemp('P', $data->secure_id, $presentase_bonus, $urutan_grade);
									// 	$urutan_grade++;
									if ($presentase_bonus > 0){
										$nomer_acak = random_int(1, 100);
										$pasangan[$data->secure_id.'-'.$nomer_acak]['username'] = $data->secure_username;
										$pasangan[$data->secure_id.'-'.$nomer_acak]['nominal'] = $presentase_bonus;
									}
									$text = 'Selamat *'.$data->member_nama.'* ('.$data->secure_username.') Anda mendapat Bonus Pasangan '.uang($presentase_bonus).' dari pendaftaran member '.$pin_member_baru."\nCek bonus di halaman virtual office anda";
									makeNotif($text,$data->secure_id);
									if ($data->secure_tokenweb != ''){
										$this->androidmodel->sendPushWeb($data->secure_tokenweb, $text);
									}
									$this->db->where('member_id', $data->secure_member_id);
									$data_phone = $this->db->get('master_member')->row();
									if ($data_phone->member_wa != ''){
										$this->whatsapp->send($data_phone->member_wa,$text);
									}
								}
							}
						}else{
							if ($get_paket->paket_reward != ''){
								if ($data->secure_status != ''){
									$this->bonusmodel->insert_reward($data->secure_id, $get_paket->paket_reward);
								}
							}
							$flash['flashout_secureid'] = $data->secure_id;
							$flash['flashout_secureusername'] = $data->secure_username;
							$flash['flashout_nama'] = $data->member_nama;
							$flash['flashout_nominal'] = $presentase_bonus;
							$this->db->insert('master_flashout', $flash);
							// insert ke table flashout
						}
					}
				}

				$bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
				$bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
				$bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
				$bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s');
				$bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member '.$pin_member_baru;
				$nomer++;
			}
			
			$no++;
		}
		$this->db->insert_batch('master_bvhistori', $bv_history);
		// insert Jurnal Bonus


		$this->officemodel->jurnalBKK(json_encode($sponsor),json_encode($pasangan));
	}

	public function insertBv_fix($jumlah_bv, $user, $cek_pangkat='yes')
	{
		$member_baru = $user->secure_id;
		
		$nominal_bonus_sponsor = $this->db->get_where('master_paket', ['paket_bv >=' => $jumlah_bv, 'paket_active' => 'T'])->row()->paket_sponsor; 
		$this->bonusmodel->add_bonus($user, $nominal_bonus_sponsor);

		$sponsor['username'] = userdata(['secure_id' => $user->secure_sponsor])->secure_username;
		$sponsor['nominal'] = $nominal_bonus_sponsor;
		$pasangan = array();
		
		$pin_member_baru = $user->secure_username;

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
			$cek_pangkat = 'yes';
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
				
				// model update
				if ($cek->num_rows() > 0){
					$data_bv = $cek->row();
					
					if ($posisi_sebelumnya == 1){
						$bv_update['bvjaringan_left'] = $jumlah_bv+$data_bv->bvjaringan_left;
						$bv_update['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv_update['bvjaringan_right'] = $jumlah_bv+$data_bv->bvjaringan_right;
						$bv_update['bvjaringan_left'] = $data_bv->bvjaringan_left;			
					}
					$this->db->where('bvjaringan_userid', $data->secure_id);
					$this->db->update('master_bvjaringan', $bv_update);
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
				$nomer_pas = 0;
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
							if ($data->secure_status != ''){
								if ($data->secure_access != 99){
									$this->bonusmodel->insert_pasangan( $data->secure_id, $presentase_bonus);
									if ($presentase_bonus > 0){
										$nomer_acak = random_int(1, 100);
										$pasangan[$data->secure_id.'-'.$nomer_acak]['username'] = $data->secure_username;
										$pasangan[$data->secure_id.'-'.$nomer_acak]['nominal'] = $presentase_bonus;
									}
									$text = 'Selamat '.$data->secure_username.' Anda mendapat Bonus Pasangan '.uang($presentase_bonus).' dari pendaftaran member '.$pin_member_baru;
									makeNotif($text,$data->secure_id);
									if ($data->secure_tokenweb != ''){
										$this->androidmodel->sendPushWeb($data->secure_tokenweb, $text);
									}
									$this->db->where('member_id', $data->secure_member_id);
									$data_phone = $this->db->get('master_member')->row();
									if ($data_phone->member_wa != ''){
										$this->whatsapp->send($data_phone->member_wa,$text);
										
									}
								}
							}
						}else{
							if ($get_paket->paket_reward != ''){
								if ($data->secure_status != ''){
									$this->bonusmodel->insert_reward($data->secure_id, $get_paket->paket_reward);
								}
							}
							$flash['flashout_secureid'] = $data->secure_id;
							$flash['flashout_secureusername'] = $data->secure_username;
							$flash['flashout_nama'] = $data->member_nama;
							$flash['flashout_nominal'] = $presentase_bonus;
							$this->db->insert('master_flashout', $flash);
							// insert ke table flashout
						}
					}
				}

				$bv_history[$nomer]['bvhistori_userid'] 	= $data->secure_id;
				$bv_history[$nomer]['bvhistori_left'] 		= ($posisi_sebelumnya == 1)? $jumlah_bv : 0;
				$bv_history[$nomer]['bvhistori_right'] 		= ($posisi_sebelumnya == 2)? $jumlah_bv : 0;
				$bv_history[$nomer]['bvhistori_date']	 		= date('Y-m-d H:i:s');
				$bv_history[$nomer]['bvhistori_detail'] 	= 'Get Dari Member '.$pin_member_baru;
				$nomer++;
			}
			
			$no++;
		}
		$this->db->insert_batch('master_bvhistori', $bv_history);
		// insert Jurnal Bonus


		$this->officemodel->jurnalBKK(json_encode($sponsor),json_encode($pasangan));
	}

	public function cek_passed($secureid='')
	{
		$user = userdata(['secure_id' => $secureid])->secure_passed;
		return ($user == 'T')? true : false;
	}

	public function bonus_generasi($secureid = '')
	{
		$jaringan = $this->jaringanmodel->get_sponsor_keatas($secureid);
		$int = 1;
		$nomer = 0;
		foreach ($jaringan as $data) {
			$urutan[$nomer++] = $data->secure_id;
			if ($data->secure_id != $secureid){ //karena data pertama adalah dirinya sendiri
				if ($int <= 3){
					$this->db->where('bv_userid', $data->secure_id);
					$bepe = $this->db->get('master_bv')->row();
					if ($bepe->bv_amount >= 2000 ){
						if ($this->cek_passed($data->secure_id)){
							if ($nomer >= 2){
								$idnya = $urutan[$nomer-2];
								if ($idnya >= 66133 ){ // karena awal mula adanya bonus generasi di bulan 5 tgl 4
									$fromiws = userdata(['secure_id' => $secureid])->secure_username;
									$this->isaldomodel->add_bonus($data->secure_id, '25000', 'GENERASI',$fromiws);		
								}
							}
						}else{
							$inser['simpan_secureid'] = $data->secure_id;
							$inser['simpan_amount'] = '25000';
							$inser['simpan_name'] = 'GENERASI';
							$this->db->insert('master_simpan', $inser);
						}
					}else{
						$inser['simpan_secureid'] = $data->secure_id;
						$inser['simpan_amount'] = '25000';
						$inser['simpan_name'] = 'GENERASI';
						$this->db->insert('master_simpan', $inser);
					}
					$int += 1; // meskipun bv 1000 dia dihitung masuk tapi gak dapat bonus generasi
				}else{
					break;
				}
			}
		}
	}

	public function bonus_titik($secureid = '', $nominal_bonus = '')
	{
		$jaringan = $this->jaringanmodel->get_upline_keatas($secureid);
		$int = 1;
		$jumlah_bonus_all = 0;
		foreach ($jaringan as $data) {
			if ($data->secure_id != $secureid){
				if (($int <= 20) || ($jumlah_bonus_all <= 200000)){
					$this->db->where('bv_userid', $data->secure_id);
					$bepe = $this->db->get('master_bv')->row();
					if (($bepe->bv_amount >= 1999 ) and ($bepe->bv_amount <= 2001 )){
						$fromiws = userdata(['secure_id' => $secureid])->secure_username;
						$this->isaldomodel->add_bonus($data->secure_id, $nominal_bonus, 'TITIK',$fromiws);
						$jumlah_bonus_all += $nominal_bonus;
					}
					$int += 1; // meskipun bv 1000 dia dihitung masuk tapi gak dapat bonus titik
				}else{
					break;
				}
			}
		}
	}

	public function cek_kenaikan_pangkat($memberid='', $paket_user='')
	{

		// $this->db->join('master_member', 'member_id = secure_member_id', 'left');
		// $member_naik = $this->db->get_where('master_secure', ['secure_id' => $memberid])->row();
		
		// $text = "Selamat status Anda Naik menjadi Member ".$nama;
		// if ($member_naik->secure_tokenweb != ''){
		// 	$this->androidmodel->sendPushWeb($member_naik->secure_tokenweb, $text);
		// }
		// if ($member_naik->member_wa != ''){
		// $this->whatsapp->send($member_naik->member_wa,$text);
		// }
		// makeNotif($text, $memberid);
	}

	public function bonusRO_model_old($userid='', $amount='') // pemberian cashback model lama
	{
		// Bonus upline 10%
		// cashback ke member itu sendiri 40%
		$persen_cashback = option('persen_cashback');
		$persen_cashback_upline = option('persen_cashback_upline');
		$object['bonusro_secureid'] = $userid;
		$object['bonusro_amount'] = $persen_cashback * $amount;
		$this->db->insert('master_bonusro', $object);
		// $this->bonusmodel->add_bonus_ro($userid, ($persen_cashback * $amount));
		// $this->bonusmodel->add_bonus_ro_upline(userdata(['secure_id' => $userid])->secure_upline, ($persen_cashback_upline * $amount));
	}

	public function bonusRO($userid='', $amount='5000')
	{
		//ubah user ini valid untuk mendapatkan bonus RO hingga 1 bulan kedepan
		$this->db->where('ropoint_userid', $userid);
		$cek_awal = $this->db->get('master_ropoint');
		if ($cek_awal->num_rows() > 0){
			$data_awal = $cek_awal->row();
			if (date('Y-m-d H:i:s', strtotime($data_awal->ropoint_expired)) <= date('Y-m-d H:i:s')){
				$tgl_awal = date('Y-m-d H:i:s', strtotime('+1 MONTH'));
			}else{
				$tgl_awal = date('Y-m-d H:i:s', strtotime($data_awal->ropoint_expired.'+1 Month'));
			}
			$updated_user['ropoint_expired'] = $tgl_awal;
			$updated_user['ropoint_amount'] = $data_awal->ropoint_amount + $amount;
			$this->db->where('ropoint_userid', $userid);
			$this->db->update('master_ropoint', $updated_user);
		}else{
			$insert_user['ropoint_userid'] = $userid;
			$insert_user['ropoint_amount'] = $amount;
			$insert_user['ropoint_expired'] = date('Y-m-d H:i:s', strtotime('+1 MONTH'));
			$insert_user['ropoint_created'] = date('Y-m-d H:i:s');
			$this->db->insert('master_ropoint', $insert_user);
		}

		$jaringan = $this->jaringanmodel->get_upline_keatas($userid);
		$count = 1;
		foreach ($jaringan as $user) {
			if ($count <= 12 ){
				if ($userid != $user->secure_id){
					$this->db->where('YEAR(ropoint_expired)', date('Y'));
					$this->db->where('MONTH(ropoint_expired)', date('m'));
					$this->db->where('ropoint_userid', $user->secure_id);
					$cek_ro = $this->db->get('master_ropoint');
					$include_uri = array('8','32','4');
					if (($cek_ro->num_rows() > 0) || in_array($user->secure_id, $include_uri)){
						if ($cek_ro->num_rows() == 0){
							$user_roz = $this->db->get_where('master_ropoint', ['ropoint_userid' => $user->secure_id]);
							if ($user_roz->num_rows() == 0){
								$insert_user['ropoint_userid'] = $user->secure_id;
								$insert_user['ropoint_amount'] = $amount;
								$insert_user['ropoint_expired'] = date('Y-m-d H:i:s', strtotime('+1 MONTH'));
								$insert_user['ropoint_created'] = date('Y-m-d H:i:s');
								$this->db->insert('master_ropoint', $insert_user);
							}
						}else{
							$user_ro = $cek_ro->row();
							$update_user['ropoint_amount'] = $user_ro->ropoint_amount + $amount;
							$this->db->where('ropoint_userid', $user->secure_id);
							$this->db->update('master_ropoint', $update_user);
						}
						$count++;
						$histori['ropointhistory_userid'] = $user->secure_id;
						$histori['ropointhistory_from'] = $userid;
						$histori['ropointhistory_amount'] = $amount;
						$this->db->insert('master_ropointhistory', $histori);
						$this->load->model('isaldomodel');
						$this->isaldomodel->upgrade_saldo($user->secure_id, $amount);
						$this->isaldomodel->create_history( $user->secure_id, $amount, 'Penambahan dari Repeat Order Downline Anda', 'in');
					}
				}
			}
		}
	}
}

/* End of file  */
/* Location: ./application/models/ */
