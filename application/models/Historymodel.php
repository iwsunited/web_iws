<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Historymodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function insert($perubahan = '', $userid = '')
	{
		$history['history_userid'] = ($userid == '')? secureid() : $userid;
		$history['history_content'] = json_encode($perubahan);
		$this->db->insert('master_history', $history);
	}

}

/* End of file  */
/* Location: ./application/models/ */