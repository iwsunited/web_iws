<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admintablemodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	private function _get_datatables_query($table = ['master_member']){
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
	// ALL HAK AKSES	
	  function get_hakakses()
	  {
	    $this->_get_datatables_query(['master_access']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_hakakses()
	  {	
	    $this->_get_datatables_query(['master_access']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }

	  public function count_all_hakakses()
	  {
	    $this->db->from(['master_access']);
	    return $this->db->count_all_results();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL PIN
	  function get_pin($filter_pin= '', $filter_paket='')
	  {
	  	$this->db->join('master_paket', 'paket_id = pin_paket', 'left');
	  	if ($filter_pin != 'all'){
	  		$this->db->where('pin_jenis', $filter_pin);
	  	}
	  	if ($filter_paket != 'all'){
	  		$this->db->where('paket_id', $filter_paket);
	  	}
	  	
	    $this->_get_datatables_query(['master_pin', 'master_paket']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_pin($filter_pin= '', $filter_paket='')
	  {	
	  	$this->db->join('master_paket', 'paket_id = pin_paket', 'left');
	  	if ($filter_pin != 'all'){
	  		$this->db->where('pin_jenis', $filter_pin);
	  	}
	  	if ($filter_paket != 'all'){
	  		$this->db->where('paket_id', $filter_paket);
	  	}
	  	
	    $this->_get_datatables_query(['master_pin', 'master_paket']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }

	  public function count_all_pin()
	  {
	    $this->db->from(['master_pin', 'master_paket']);
	    return $this->db->count_all_results();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL SALE
	  function get_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {
	  	if ($filter_status != ''){
	  		$this->db->where('sale_status', $filter_status);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) <= ', strtotime($date_start));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('sale_method', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) >= ', strtotime($date_end));
	  	}
	  	
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {	
	  	if ($filter_status != ''){
	  		$this->db->where('sale_status', $filter_status);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) <= ', strtotime($date_start));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('sale_method', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) >= ', strtotime($date_end));
	  	}
	  	
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
	  public function count_all_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    return $this->db->count_all_results();
	  }
  ////////////////////////////////////////

}

/* End of file Admintablemodel.php */
/* Location: ./application/models/Admintablemodel.php */