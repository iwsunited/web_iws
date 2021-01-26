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

	public function index($datemin ='',$datemax='', $status='', $bank='')
	{
		$admin = karyawandata()->karyawan_allowed_bank;
		$where_datemin = '';
		$where_datemax = '';
		$where_status = '';
		$where_bank = 'WHERE ';
		if ($datemin != ''){
    	$where_datemin = "AND DATE(bonus_date) >= ".date('Y-m-d', strtotime($datemin));
    }
    if ($datemax != ''){
    	$where_datemax = "AND DATE(bonus_date) <= ".date('Y-m-d', strtotime($datemax));
    }
    if ($status){
    	$where_status = "AND bonus_status = ".$status;
    }
    if ($bank == ''){
			$where_bank = '';
		}else{
			if ($admin!= 'ALL'){
  			$data_admin = explode(',', $admin);
  			$count = count($data_admin);
  			for ($i=0; $i < $count; $i++) { 
  				$this->db->where('bank_id', $data_admin[$i]);
    			$get = $this->db->get('master_bank')->row();
    			$where_bank .= 'member_bank ='. $get->bank_id;
    			if ($i < $count){
    				$where_bank .= 'OR ';
    			}
  			}
  		}
  	}
		$get = $this->db->query("SELECT CONCAT(date(bonus_date),'|',bonus_secureid) as the_id,bonus_status,secure_username,member_nama,bonus_amount,bonus_date,bonus_secureid,GROUP_CONCAT(CONCAT(bonus_name ,'(',cnt,')')) cnt
		FROM (SELECT bonus_status,sum(bonus_amount) as bonus_amount,bonus_name, bonus_date, bonus_secureid,COUNT(*) cnt FROM master_bonus GROUP BY bonus_secureid,DATE(bonus_date)) q
		
    INNER JOIN master_secure on bonus_secureid = secure_id
    INNER JOIN master_member on member_id = secure_member_id
    INNER JOIN master_bank on bank_id = member_bank
    ".$where_bank." ". $where_datemin." ".$where_datemax." ".$where_status."
    GROUP BY DATE(bonus_date),bonus_secureid 
    ");
		

		echo "<pre>";
		print_r ($get->result());
		echo "</pre>";
	}

	public function indexx($bv = 2000)
	{
		$this->db->where('sale_id', '19');
		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$user = $this->db->get('master_sale')->row();

		$get_bv = 0;
		foreach (json_decode($user->sale_datapembelian) as $item) {
			$get_bv += $item->bv;
		}
		echo $get_bv;
		echo explode('IWS', 'IWS0000001')[1];
		echo '<br>';
		if ($bv < 2000){
			$paket = 0;
		}else if ($bv < 4000){
			$paket = 1;
		}else if ($bv < 5000){
			$paket = 2;
		}else{
			$paket = 3;
		}

		echo $paket;
	}

}
