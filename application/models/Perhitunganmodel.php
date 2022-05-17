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

	public function omset($tanggal='')
	{
		$this->db->where('sale_status', 'sukses');
		$this->db->where('DATE(sale_date)', date('Y-m-d', strtotime($tanggal)));
		$this->db->where('sale_type !=', 'Repeat Order');
		$this->db->where('date(sale_date)', date('Y-m-d'));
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

	public function ubah_hak_akses_member($model='notdefault')
	{
		if ($model != 'default'){
			$update_sale['sale_status'] = 'batal';
			$this->db->where('sale_status', 'belum_bayar');
			$this->db->update('master_sale', $update_sale);

			$update['secure_access'] = '100';
			$this->db->where('secure_access', '2');
		}else{
			$update['secure_access'] = '2';
			$this->db->where('secure_access', '100');
		}
		$this->db->update('master_secure', $update);	
	}

	public function running($value='')
	{
		$this->db->order_by('bonustemp_id', 'desc');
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

			/*$this->db->select_sum('bonus_amount');
			$this->db->select('bonus_secureid');
			$this->db->group_by('bonus_secureid');
			$re = $this->db->get('master_bonus');
			foreach ($re->result() as $bonusnya) {
				echo "bonus_secureid : ".$bonusnya->bonus_secureid;echo "\n";
				echo "bonus_asli : ".$bonusnya->bonus_amount;echo "\n";
				echo "\n";            
				echo "\n";            
			}
			echo "sisa_bonus : ".$sisa_bonus;*/

			$objjj['sisaomset_amount'] = $sisa_bonus;
			$this->db->insert('master_sisaomset', $objjj);
			$payouthis['payouthistory_amount'] = $indexnya; 
			$payouthis['payouthistory_date'] = date('Y-m-d', strtotime($tanggal_omset)); 
			$this->db->insert('master_payouthistory', $payouthis);
			option_update('index_bonus', '51.25');
			$this->db->insert_batch('master_bonustemp_histori', $histori);
			$this->db->truncate('master_bonustemp');
			$this->ubah_hak_akses_member('default');
		}
		$this->load->model('smsmodel');
		$this->smsmodel->send_wa('085157511818', 'cron job running');
	}

}

/* End of file  */
/* Location: ./application/models/ */