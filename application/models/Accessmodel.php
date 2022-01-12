<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Accessmodel extends CI_Model {
 
	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	function CheckHakAccess($todo='view', $menu = null)
	{
		$return = false;
		$menus = ($menu != null) ? $menu : $this->session->userdata('menu_id') ;
		$access_id = $this->session->userdata('hak_access');	
		
		$this->db->join('master_menu', 'menu_id = amenu_menuid', 'left');
		$this->db->where('amenu_accessid', $access_id);
		$this->db->where('amenu_menuid', $menus); 
		$access_menus = $this->db->get('master_amenu');

		$access_menu = '';
		if ($access_menus->num_rows() > 0){
			$access_menu = $access_menus->row();
		
			if (($todo == 'view') && ($access_menu->amenu_read == 1)){
				$return = true;	
			}else if (($todo == 'read') && ($access_menu->amenu_read == 1)){
				$return = true;	
			}else if (($todo == 'create') && ($access_menu->amenu_create == 1)){
				$return = true;	
			}else if (($todo == 'insert') && ($access_menu->amenu_create == 1)){
				$return = true;	
			}else if (($todo == 'update') && ($access_menu->amenu_update == 1)){
				$return = true;	
			}else if (($todo == 'edit') && ($access_menu->amenu_update == 1)){
				$return = true;	
			}else if (($todo == 'delete') && ($access_menu->amenu_delete == 1)){
				$return = true;	
			}
		}

		return $return;
	}

}

/* End of file  */
/* Location: ./application/models/ */