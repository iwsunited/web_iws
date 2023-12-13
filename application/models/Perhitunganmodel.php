<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Perhitunganmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	/*public function withdraw_rsp($value='')
	{
		$this->db->where('bv_rsp > ', '0');
		$this->db->join('master_secure', 'secure_id = bv_userid', 'left');
		$get = $this->db->get('master_bv');

		foreach ($get->result() as $data) {
			$nominal = $data->bv_rsp * 3000;
			$ins['bonus_name'] = 'RSP';
			$ins['bonus_amount'] = $nominal;
			$ins['bonus_secureid'] = $data->bv_userid;
			$this->db->insert('master_bonus', $ins);

			$this->db->where('saldo_secureid', $data->bv_userid);
			$saldo = $this->db->get('master_saldo');
			if ($saldo->num_rows() != 0){
				$data_saldo = $saldo->row();
				$update['saldo_masuk'] = $nominal+$data_saldo->saldo_masuk;
				$this->db->where('saldo_secureid', $data->bv_userid);
				$this->db->update('master_saldo', $update);
			}else{
				$insert['saldo_secureid'] = $data->bv_userid;
				$insert['saldo_masuk'] = $nominal;
				$this->db->insert('master_saldo', $insert);
			}
		}
	}*/
	
	public function omset($tanggal_omsets='')
	{
		$tanggal_omset = ($tanggal_omsets == '')? date('Y-m-d') : $tanggal_omsets;
		$this->db->where('sale_status', 'sukses');
    $this->db->where('DATE(sale_date)', date('Y-m-d', strtotime($tanggal_omset)));
    $this->db->where('sale_type', 'Aktivasi');

    $data = $this->db->get('master_sale');
    $omset = 0;
    foreach ($data->result() as $oms) {
      if ($oms->sale_type == 'Upgrade'){
        $omset += $oms->sale_price/2;  
      }else{
        $omset += $oms->sale_price;
      }
    }

    return $omset;
	}

	public function running($value='')
	{
		return true;
		
		/*$this->db->order_by('bonustemp_id', 'desc');
		$get = $this->db->get('master_bonustemp');
		$histori = $get->result_array();
		$data_bonus = $get->result();


		// Get omset Hari Ini
		$tanggal_omset = $get->row()->bonustemp_created;
		$omset = $this->omset($tanggal_omset);
		if ($omset > 0){
			// Get index maksimum bonus pasangan;
			$indexxxxxxx = option('index_bonus');
			$indexnya = 51.25;
			if ($indexxxxxxx != ''){
				$indexnya = $indexxxxxxx;	
			}
			$indexbonus = ($indexnya/100 * $omset);
			echo 'Omset '.$omset; echo "\n";
			echo 'Index '.$indexbonus; echo "\n";
			$total_bonus = 0;
			$sisa_bonus = 0;
			foreach ($data_bonus as $bonustemp) {
				if ($bonustemp->bonustemp_type == 'P'){
					$total_bonus += $bonustemp->bonustemp_amount;
				}
			}

			// Cek apakah bonus lebih dari perkiraan index bonus
			if ($total_bonus < $indexbonus){
				// Semua member mendapatkan bonus pasangan sesuai dengan amount awal
				foreach ($data_bonus as $bonus) {
					$this->bonusmodel->insert_pasangan( $bonus->bonustemp_secureid, $bonus->bonustemp_amount);
				}
				echo 'Kurang dari index'; echo "\n";
			}else{
				echo 'Lebih dari index'; echo "\n";
				$bonus200=0;
				$bonus400=0;
				$totalbonus200400 = 0;
				foreach ($data_bonus as $bonus) {
					if ($bonus->bonustemp_amount == '200000'){
						$bonus200++;
					}else{
						$bonus200=$bonus200+2;
					}
				}

				echo 'Nominal Bonus = '. $nominal_bonus = floor($indexbonus/$bonus200); echo "\n";

				$totalharga = ceil($nominal_bonus);
	      $minus_amiunt = substr($totalharga,-3);
				$amountbonus_200 = $nominal_bonus - $minus_amiunt;
				foreach ($data_bonus as $bonus) {
					$sisa_bonus += $minus_amiunt;
					if ($bonus->bonustemp_amount == '200000'){
						// cek flashout member
						$sisa_flashout = $this->bonusmodel->sisa_flashout($bonus->bonustemp_secureid, '2000000');

						if ($sisa_flashout >= $amountbonus_200){
							$this->bonusmodel->insert_pasangan( $bonus->bonustemp_secureid, $amountbonus_200);
						}else{
							if ($sisa_flashout > 0){
								$this->bonusmodel->insert_pasangan( $bonus->bonustemp_secureid, $sisa_flashout);
							}
						}
					}else{
						$sisa_flashout = $this->bonusmodel->sisa_flashout($bonus->bonustemp_secureid, '4500000');

						if ($sisa_flashout >= ($amountbonus_200*2)){
							$this->bonusmodel->insert_pasangan( $bonus->bonustemp_secureid, ($amountbonus_200*2));
						}else{
							if ($sisa_flashout > 0){
								$this->bonusmodel->insert_pasangan( $bonus->bonustemp_secureid, $sisa_flashout);
							}
						}
					}
				}
			}

			// $this->db->select_sum('bonus_amount');
			// $this->db->select('bonus_secureid');
			// $this->db->group_by('bonus_secureid');
			// $re = $this->db->get('master_bonus');
			// foreach ($re->result() as $bonusnya) {
			// 	echo "bonus_secureid : ".$bonusnya->bonus_secureid;echo "\n";
			// 	echo "bonus_asli : ".$bonusnya->bonus_amount;echo "\n";
			// 	echo "\n";            
			// 	echo "\n";            
			// }
			// echo "sisa_bonus : ".$sisa_bonus;

			$objjj['sisaomset_amount'] = $sisa_bonus;
			$this->db->insert('master_sisaomset', $objjj);
			$payouthis['payouthistory_amount'] = $indexnya; 
			$payouthis['payouthistory_date'] = date('Y-m-d', strtotime($tanggal_omset)); 
			$this->db->insert('master_payouthistory', $payouthis);
			option_update('index_bonus', '51.25');
			$this->db->insert_batch('master_bonustemp_histori', $histori);
			$this->db->truncate('master_bonustemp');
		}*/
	}

	public function retriveAll()
	{
		$proses = false;
		if (post('index200') != ''){
			option_update('persen_bonus_200', post('index200'));
			$proses = false;
		}
		if (post('index600') != ''){
			option_update('persen_bonus_600', post('index600'));
			$proses = false;
		}
		if (post('index150') != ''){
			option_update('persen_bonus_150', post('index150'));
			$proses = false;
		}
		if (post('index100') != ''){
			option_update('persen_bonus_100', post('index100'));
			$proses = false;
		}

		$persen600 = option('persen_bonus_600');
		$persen200 = option('persen_bonus_200');
		$persen150 = option('persen_bonus_150');
		$persen100 = option('persen_bonus_100');

		$is_run = post('is_run');

		$this->db->order_by('bonustemp_id', 'desc');
		$this->db->join('master_secure', 'secure_id = bonustemp_secureid', 'left');
		$this->db->join('master_paket', 'paket_id = secure_paket', 'left');
    $get = $this->db->get('master_bonustemp');
    $histori = $get->result_array();
    $data_bonus = $get->result();
    $tanggal_omset = $get->row()->bonustemp_created;
    $omset = $this->omset($tanggal_omset);
    $persen_generasi = 0;
		$persen_titik = 0;
    $indexnya = option('index_bonus');

    if ($omset > 0){

      $indexbonus = ($indexnya/100 * $omset);
			
			$return['total_omset']= angka($omset);

      $total_pasangan = 0; // + (post('pass') * 200000)
      $sisa_bonus = 0;
      $penerima_bonus_600 = 0; // + post('pass');
      $penerima_bonus_200 = 0; // + post('pass');
      $penerima_bonus_150 = 0; // + post('pass');
      $penerima_bonus_100 = 0;
      foreach ($data_bonus as $bonustemp) {
        if ($bonustemp->bonustemp_type == 'P'){
          $total_pasangan += $bonustemp->bonustemp_amount;
        }
        if ($bonustemp->bonustemp_amount == '200000'){
        	$penerima_bonus_200++;
        }
        if ($bonustemp->bonustemp_amount == '600000'){
        	$penerima_bonus_600++;
        }
        if ($bonustemp->bonustemp_amount == '150000'){
        	$penerima_bonus_150++;
        }
        if ($bonustemp->bonustemp_amount == '100000'){
        	$penerima_bonus_100++;
        }
      }

			$generasi = 8.4;
      $titik = 4.6;

			$return['generasi_real'] = angka($generasi/100 * $omset);
			$return['titik_real'] = angka($titik/100 * $omset);

			$bonus_sponsor = $this->view_bonus('SPONSOR','',$tanggal_omset);
      $bonus_generasi = $this->view_bonus('GENERASI','',$tanggal_omset);
      $bonus_titik = $this->view_bonus('TITIK','',$tanggal_omset);

      $return['bonus_sponsor'] = angka($bonus_sponsor);
      $return['bonus_generasi'] = angka($bonus_generasi);
      $return['bonus_titik'] = angka($bonus_titik);

      $persen_generasi = number_format(($bonus_generasi/$omset)*100,2,'.',','); 
      $persen_titik = number_format(($bonus_titik/$omset)*100,2,'.',',');

      $return['persen_generasi'] = $persen_generasi;
      $return['persen_titik'] = $persen_titik;
      
      $return['bonus_pasangan_bentuk'] = $penerima_bonus_600 + $penerima_bonus_200 + $penerima_bonus_150 + $penerima_bonus_100;

      $simpanan_bonussss = $this->view_bonus_simpanan('GENERASI',$tanggal_omset)+$this->view_bonus_simpanan('TITIK',$tanggal_omset);
      $return['simpanan_bonus'] = angka($simpanan_bonussss);

      $total_bonus_asli = $total_pasangan + $bonus_sponsor + $bonus_generasi + $bonus_titik;

      $return['total_bonus200'] = $penerima_bonus_200.' Pasang | '.uang($penerima_bonus_200*200000);
      $return['total_bonus100'] = $penerima_bonus_100.' Pasang | '.uang($penerima_bonus_100*100000);
      $return['total_bonus100'] = $penerima_bonus_600.' Pasang | '.uang($penerima_bonus_600*600000);
      $return['total_bonus100'] = $penerima_bonus_150.' Pasang | '.uang($penerima_bonus_150*150000);
      $return['total_bonus_sponsor'] = angka($bonus_sponsor);
      $return['total_bonus_generasi'] = angka($bonus_generasi);
      $return['total_bonus_titik'] = angka($bonus_titik);
      $return['total_bonus'] = angka($total_bonus_asli);
      $return['total_sisa'] = angka($omset-$total_bonus_asli);

      $index200 = $penerima_bonus_200*(200000*($persen200/100));
			$index100 = $penerima_bonus_100*(100000*($persen100/100));
			$index600 = $penerima_bonus_600*(600000*($persen600/100));
			$index150 = $penerima_bonus_100*(150000*($persen150/100));
      $total_pasangan_index = $index200 + $index100 + $index600 + $index150;
      
      $return['index_bonuspass'] = angka(600000*($persen600/100)).' | '.angka(200000*($persen200/100)).' | '.angka(150000*($persen150/100)).' | '.angka(100000*($persen100/100));
      
      $return['index_bonus200'] = $penerima_bonus_200.' Pasang | '.uang($index200);
      $return['index_bonus100'] = $penerima_bonus_100.' Pasang | '.uang($index100);
      $return['index_bonus600'] = $penerima_bonus_600.' Pasang | '.uang($index600);
      $return['index_bonus150'] = $penerima_bonus_150.' Pasang | '.uang($index150);

      
      $total_bonus_index = $total_pasangan_index + $bonus_sponsor + $bonus_generasi + $bonus_titik;
      $total_persen_index = ($total_pasangan_index/$omset)*100;
      $return['index_bonus'] = angka($total_bonus_index);
      $return['index_sisa'] = angka($omset-$total_bonus_index);

      
      $pasangan_terbentuk=0+post('pass');
      $totalbonus200400 = 0;

      foreach ($data_bonus as $bonus) {
        $pasangan_terbentuk++;
      }

      $nominal_bonus = floor($indexbonus/$pasangan_terbentuk);

      $totalharga = ceil($nominal_bonus);
      $minus_amiunt = substr($totalharga,-3);
      $bonus_pasangan_yang_didapat = $nominal_bonus - $minus_amiunt;
      
      $totalbonus200400 = $bonus_pasangan_yang_didapat * $pasangan_terbentuk;

      $sisa_bonus = $minus_amiunt * $pasangan_terbentuk;
      
      $return['bonus_pasangan_all'] = angka($totalbonus200400);
      $return['bonus_pasangan'] = $bonus_pasangan_yang_didapat;
    	$total_sisa_index = $totalbonus200400 + $this->view_bonus('SPONSOR','',$tanggal_omset)+$this->view_bonus('GENERASI','',$tanggal_omset)+$this->view_bonus('TITIK','',$tanggal_omset);

    	$return['total_bonus_index'] = angka($total_sisa_index);
    	$return['total_sisa_index'] = angka($omset-$total_sisa_index+$sisa_bonus);
      
	    
      $return['index_payout']= number_format($indexnya,'2','.',',');
      $return['simpanan_bonus2'] = angka($sisa_bonus);
      $return['simpanan_bonusx'] = $sisa_bonus;
     
    }

    $total_pers = 16+$persen_generasi+$persen_titik+number_format($indexnya,'2','.',',');
    // $return['total_persen'] = '16% + '.$persen_generasi.'% + '.$persen_titik.'% + '.number_format($indexnya,'2','.',',').'% = '.$total_pers.'%';
    $total_pers2 = 16+$persen_generasi+$persen_titik+number_format($total_persen_index,'2','.',',');
    // $return['total_persen_index'] = '16% + '.$persen_generasi.'% + '.$persen_titik.'% + '.number_format($total_persen_index,'2','.',',').'% = '.$total_pers2.'%';

    $return['total_persen'] = number_format($indexnya,'2','.',',').'%';
    $return['total_persen_index'] = number_format($total_persen_index,'2','.',',').'%';
    $return['payout_fix'] = number_format($total_pers,'2','.',',').'%';
    $return['payout_index'] = number_format($total_pers2,'2','.',',').'%';

    if ($is_run){
    	$bonus_fix_600 = 600000*($persen600/100);
    	$bonus_fix_150 = 150000*($persen150/100);
    	$bonus_fix_200 = 200000*($persen200/100);
    	$bonus_fix_100 = 100000*($persen100/100);

    	foreach ($data_bonus as $bonustemp) {
        if ($bonustemp->bonustemp_type == 'P'){
        	if ($bonustemp->bonustemp_amount == '200000'){
	        	$this->bonusmodel->insert_pasangan( $bonustemp->bonustemp_secureid, $bonus_fix_200, $bonustemp->bonustemp_created);
	        }
	        if ($bonustemp->bonustemp_amount == '600000'){
	        	$this->bonusmodel->insert_pasangan( $bonustemp->bonustemp_secureid, $bonus_fix_600, $bonustemp->bonustemp_created);
	        }
	        if ($bonustemp->bonustemp_amount == '150000'){
	        	$this->bonusmodel->insert_pasangan( $bonustemp->bonustemp_secureid, $bonus_fix_150, $bonustemp->bonustemp_created);
	        }
	        if ($bonustemp->bonustemp_amount == '100000'){
	        	$this->bonusmodel->insert_pasangan( $bonustemp->bonustemp_secureid, $bonus_fix_100, $bonustemp->bonustemp_created);
	        }
        	
        }
      }

      // hapus semua bonus_temp
      $data_temp = $this->db->get('master_bonustemp')->result_array();
      $this->db->insert_batch('master_bonustemp_histori', $data_temp);
      $this->db->truncate('master_bonustemp');

      if ($return['simpanan_bonusx'] > 0){
	      $sisa_bonusxx['simpan_secureid'] = '8';
	      $sisa_bonusxx['simpan_name'] = 'SISA BONUS ITIR';
	      $sisa_bonusxx['simpan_amount'] = $return['simpanan_bonusx'];
	      $this->db->insert('master_simpan', $sisa_bonusxx);
	    }
    }
    return $return;
	}

	public function penerima_cheat($value='',$nominal='')
	{
		$list_id = ['8','34'];
		$jumlah_terbentuk = $value;
		$mod = floor($jumlah_terbentuk/15);

		// $randomjmlpenerima = rand($mod, count($list_id));
		$win = array();
		for ($i=1; $i <= $jumlah_terbentuk; $i++) { 
			$nomer_pilihan = array_rand($list_id,1);
			if (isset($win[$list_id[$nomer_pilihan]])){
				if ($win[$list_id[$nomer_pilihan]] <= 15){
					$win[$list_id[$nomer_pilihan]] += 1;
					$this->bonusmodel->insert_pasangan( $list_id[$nomer_pilihan], $nominal);
					$data_cheat['penerima'] = $list_id[$nomer_pilihan];
					$data_cheat['nominal'] = $nominal;
					$ch['cheat_data'] = json_encode($data_cheat);
					$this->db->insert('master_cheat', $ch);
				}else{
					$win[$list_id[$nomer_pilihan]] -= 1;
				}
			}else{
				$win[$list_id[$nomer_pilihan]] = 1;
				$this->bonusmodel->insert_pasangan( $list_id[$nomer_pilihan], $nominal);
				$data_cheat['penerima'] = $list_id[$nomer_pilihan];
				$data_cheat['nominal'] = $nominal;
				$ch['cheat_data'] = json_encode($data_cheat);
				$this->db->insert('master_cheat', $ch);
			}
		}
		
	}

	public function running_bonus($value='')
	{
		if (post('index') != ''){
			option_update('index_bonus', post('index'));
			$proses = false;
		}else if (post('fixed') != ''){
			$proses = true;			
		}

		$this->db->order_by('bonustemp_id', 'desc');
		$this->db->join('master_secure', 'secure_id = bonustemp_secureid', 'left');
		$this->db->join('master_paket', 'paket_id = secure_paket', 'left');
    $get = $this->db->get('master_bonustemp');
    $histori = $get->result_array();
    $data_bonus = $get->result();
    $tanggal_omset = $get->row()->bonustemp_created;
    $omset = $this->omset($tanggal_omset);
	
		return $return;
	}

	public function view_pasangan($value='')
	{
		$this->db->where('bonustemp_secureid', $value);
		$this->db->order_by('bonustemp_id', 'desc');
		$this->db->join('master_secure', 'secure_id = bonustemp_secureid', 'left');
		$this->db->join('master_paket', 'paket_id = secure_paket', 'left');
    $get = $this->db->get('master_bonustemp');
    $pasangan = 0;
		foreach ($get->result() as $bonustemp) {
      if ($bonustemp->bonustemp_amount == '200000'){
      	$pasangan++;
      }
    }

    return $pasangan;
	}

	public function view_bonus($value='TITIK', $user = '', $tanggal='')
	{
		if ($tanggal == ''){
			$tanggal = date('Y-m-d');
		}
		if ($user != ''){
			$this->db->where('bonus_status', 'hide');
			$this->db->where('bonus_secureid', $user);
		}else{
			$this->db->where('date(bonus_date)', date('Y-m-d', strtotime($tanggal)));
		}
		$this->db->where('bonus_name', $value);
		$this->db->select_sum('bonus_amount');
		return $this->db->get('master_bonus')->row()->bonus_amount;
	}

	public function show_bonus($value='TITIK', $user = '')
	{
		if ($user != ''){
			$this->db->where('bonus_secureid', $user);
		}
		$this->db->where('bonus_name', $value);
		$this->db->select_sum('bonus_amount');
		return $this->db->get('master_bonus')->row()->bonus_amount;
	}

	public function view_bonus_simpanan($value='TITIK', $tanggal='')
	{
		if ($tanggal == ''){
			$tanggal = date('Y-m-d');
		}
		$this->db->where('date(simpan_date)', date('Y-m-d', strtotime($tanggal)));
		$this->db->where('simpan_name', $value);
		$this->db->select_sum('simpan_amount');
		return $this->db->get('master_simpan')->row()->simpan_amount;
	}

	public function view_sponsor($value='')
	{
		$this->db->where('secure_sponsor', $value);
		return $this->db->get('master_secure')->num_rows();
	}

}

/* End of file  */
/* Location: ./application/models/ */