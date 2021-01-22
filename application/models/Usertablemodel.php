<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Usertablemodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	private function _get_datatables_query($table = ['master_sale']){
		$coloumn = [];

		foreach ($table as $key => $value) :

			$coloumn = array_merge($coloumn, $this->db->list_fields($value));

		endforeach;

    $this->db->from($table[0]);
    $i = 0;
    foreach ($coloumn as $item){
      if($_GET['search']['value']){
        if($i===0){
            $this->db->group_start(); 
            $this->db->like($item, $_GET['search']['value']);
        }else{
            $this->db->or_like($item, $_GET['search']['value']);
        }
        if(count($coloumn) - 1 == $i) 
            $this->db->group_end(); 
    	}
      $i++;
    }
    if(isset($_GET['order'])) {
      $this->db->order_by($coloumn[$_GET['order']['0']['column']], $_GET['order']['0']['dir']);
    }else if(isset($this->order)){
      $order = $this->order;
      $this->db->order_by(key($order), $order[key($order)]);
    }
  }

  ////////////////////////////////////////
	// ALL SHOP HISTORI
	  function get_shop_histori()
	  {
	  	$this->db->where('sale_secureid', secureid());
	    $this->_get_datatables_query(['master_sale']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_shop_histori()
	  {	
	  	$this->db->where('sale_secureid', secureid());
	    $this->_get_datatables_query(['master_sale']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }

	  public function count_all_shop_histori()
	  {
	  	$this->db->where('sale_secureid', secureid());
	    $this->db->from(['master_sale']);
	    return $this->db->count_all_results();
	  }
  ////////////////////////////////////////

}

/* End of file  */
/* Location: ./application/models/ */