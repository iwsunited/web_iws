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

	public function index($bv = 2000)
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
