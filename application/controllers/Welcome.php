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

	public function index($values=['master_paket', 'master_pin'])
	{
		
		$coloumn = [];
		foreach ($values as $key => $value) {
			$coloumn = array_merge($coloumn, $this->db->list_fields($value));
		}

		echo "<pre>";
		print_r ($coloumn);
		echo "</pre>";
	}

}
