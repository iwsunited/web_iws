<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Lokasimodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function provinsi($getid='')
	{
		$this->db->where('provinsi_id', $getid);
		return $this->db->get('master_provinsi')->row();
	}

	public function kota($getid='')
	{
		$this->db->where('city_id', $getid);
		return $this->db->get('master_city')->row();
	}

}

/* End of file  */
/* Location: ./application/models/ */