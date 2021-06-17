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
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL MEMBER
	  function get_member($filter_pin= '', $filter_nama='')
	  {
	  	// $this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	
	    $this->_get_datatables_query(['master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member($filter_pin= '', $filter_nama='')
	  {	
	  	// $this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	
	    $this->_get_datatables_query(['master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL MEMBER_REG
	  function get_member_reg($filter_pin= '', $filter_nama='')
	  {
	  	$this->db->join('master_secure', 'secure_id = register_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	
	    $this->_get_datatables_query(['master_register', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member_reg($filter_pin= '', $filter_nama='')
	  {	
	  	$this->db->join('master_secure', 'secure_id = register_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	
	    $this->_get_datatables_query(['master_register', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL MEMBER_REKENING
	  function get_member_rek($filter_pin= '', $filter_nama='', $status='')
	  {
	  	if ($status != ''){
	  		$this->db->where('rekening_status', $status);
	  	}
	  	$this->db->join('master_secure', 'secure_id = rekening_userid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	
	    $this->_get_datatables_query(['master_rekening', 'master_secure', 'master_member','master_bank']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member_rek($filter_pin= '', $filter_nama='', $status='')
	  {	
	  	if ($status != ''){
	  		$this->db->where('rekening_status', $status);
	  	}
	  	$this->db->join('master_secure', 'secure_id = rekening_userid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	
	    $this->_get_datatables_query(['master_rekening', 'master_secure', 'master_member','master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL SALE
	  function get_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {
	  	if ($this->accessmodel->CheckHakAccess() == false){
	  		$this->db->join('master_produk', 'produk_id = table.column', 'left');
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('sale_method', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('sale_status', $filter_status);
	  	}
	  	
	  	$this->db->join('master_payment', 'payment_id = sale_payment', 'left');
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->order_by('sale_id', 'desc');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {	
	  	if ($this->accessmodel->CheckHakAccess() == false){
	  		$this->db->join('master_produk', 'produk_id = table.column', 'left');
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('sale_method', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('sale_status', $filter_status);
	  	}
	  	
	  	$this->db->join('master_payment', 'payment_id = sale_payment', 'left');
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->order_by('sale_id', 'desc');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL PENGIRIMAN
	  function get_pengiriman($filter_status= 'resi', $pin = '', $nama = '') 
	  {
	  	$this->db->order_by('sale_id', 'desc');
	  	if ($pin != ''){
	  		$this->db->like('secure_username', $pin, 'BOTH');
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('sale_statuskurir', $filter_status);
	  	}
	  	$this->db->where('sale_status', 'sukses');
	  	$this->db->where('sale_pengiriman', 'kirim');
	  	$this->db->or_where('sale_status', 'kirim');
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_pengiriman($filter_status= 'resi', $pin = '', $nama = '')
	  {	
	  	$this->db->order_by('sale_id', 'desc');
	  	if ($pin != ''){
	  		$this->db->like('secure_username', $pin, 'BOTH');
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('sale_statuskurir', $filter_status);
	  	}
	  	$this->db->where('sale_status', 'sukses');
	  	$this->db->where('sale_pengiriman', 'kirim');
	  	$this->db->or_where('sale_status', 'kirim');
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL PENGAMBILAN
	  function get_pengambilan($filter_status= 'cetak')
	  {
	  	if ($filter_status != ''){
	  		$this->db->where('sale_statuskurir', $filter_status);
	  	}
	  	$this->db->order_by('sale_id', 'desc');
	  	$this->db->where('sale_status', 'sukses');
	  	$this->db->where('sale_pengiriman', 'ambil');
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_pengambilan($filter_status= 'cetak')
	  {	
	  	if ($filter_status != ''){
	  		$this->db->where('sale_statuskurir', $filter_status);
	  	}
	  	$this->db->order_by('sale_id', 'desc');
	  	$this->db->where('sale_status', 'sukses');
	  	$this->db->where('sale_pengiriman', 'ambil');
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL REPORT PENGAMBILAN
	  function get_report_pengambilan()
	  {
  		$this->db->where('take_status', 'Y');
  		$this->db->group_by('take_no');
	  	$this->db->join('master_secure', 'take_from = secure_username', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->select('*');

	  	$this->db->select('GROUP_CONCAT((take_serial) SEPARATOR "," ) as take_serial');
	  	$this->db->select('COUNT(take_serial) as jml');

	    $this->_get_datatables_query(['master_take', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_report_pengambilan()
	  {	
  		$this->db->where('take_status', 'Y');	
  		$this->db->group_by('take_no');  	
	  	$this->db->join('master_secure', 'take_from = secure_username', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->select('*');

	  	$this->db->select('GROUP_CONCAT((take_serial) SEPARATOR "," ) as take_serial');
	  	$this->db->select('COUNT(take_serial) as jml');

	    $this->_get_datatables_query(['master_take', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// DAILY BONUS
	  function get_bonus($datemin = '', $datemax = '', $status = '', $bank = '')
	  {
	  	$admin = karyawandata()->karyawan_allowed_bank;
	  	$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
			if ($bank != ''){
				$this->db->where('member_bank', $bank);
			}else{
				if ($admin!= 'ALL'){
	  			$data_admin = explode(',', $admin);
	  			$count = count($data_admin);
	  			for ($i=0; $i < $count; $i++) { 
	  				//$this->db->where('bank_id', $data_admin[$i]);
	    			//$get = $this->db->get('master_bank')->row();
	    			$this->db->where('member_bank', $data_admin[$i]);
	  			}
	  		}
	  	}

	  	if (($datemin != '') && ($status != 'antri')){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if (($datemax != '') && ($status != 'antri')){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
			if ($status != ''){
	  		$this->db->where('bonus_status', $status);
	  	}

	  	$this->db->group_by('secure_id');
	  	$this->db->group_by('date(bonus_date)');
	  	$this->db->group_by('bonus_status');
	  	$this->db->select('bonus_secureid,secure_username,member_nama,bonus_date,bonus_amount,bonus_status,bonus_id,bank_nama,member_nama_rekening,member_no_rekening');

	  	$this->db->select('GROUP_CONCAT((bonus_name) SEPARATOR "," ) as bonus_name');
	  	$this->db->select('COUNT(bonus_name) as jml');
	  	$this->db->select_sum('bonus_amount');
	    $this->_get_datatables_query(['master_bonus','master_secure', 'master_bank', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_bonus($datemin = '', $datemax = '', $status = '', $bank = '')
	  {	
	  	$admin = karyawandata()->karyawan_allowed_bank;
	  	$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
			if ($bank != ''){
				$this->db->where('member_bank', $bank);
			}else{
				if ($admin!= 'ALL'){
	  			$data_admin = explode(',', $admin);
	  			$count = count($data_admin);
	  			for ($i=0; $i < $count; $i++) { 
	  				//$this->db->where('bank_id', $data_admin[$i]);
	    			//$get = $this->db->get('master_bank')->row();
	    			$this->db->where('member_bank', $data_admin[$i]);
	  			}
	  		}
	  	}
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
			if ($status != ''){
	  		$this->db->where('bonus_status', $status);
	  	}
	  	$this->db->group_by('secure_id');
	  	$this->db->group_by('date(bonus_date)');
	  	$this->db->group_by('bonus_status');
	  	$this->db->select('bonus_secureid,secure_username,member_nama,bonus_date,bonus_amount,bonus_status,bonus_id,bank_nama,member_nama_rekening,member_no_rekening');

	  	$this->db->select('GROUP_CONCAT((bonus_name) SEPARATOR "," ) as bonus_name');
	  	$this->db->select('COUNT(bonus_name) as jml');
	  	$this->db->select_sum('bonus_amount');
	    $this->_get_datatables_query(['master_bonus','master_secure', 'master_bank', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL SALE
	  function get_report_sale($filter_status= 'sukses', $date_start='', $date_end='', $metode_pembayaran='')
	  {
	  	if ($this->accessmodel->CheckHakAccess() == false){
	  		$this->db->join('master_produk', 'produk_id = table.column', 'left');
	  		$this->db->where('Field / comparison', $Value);
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('sale_status', $filter_status);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('sale_method', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_report_sale($filter_status= 'sukses', $date_start='', $date_end='', $metode_pembayaran='')
	  {	
	  	if ($this->accessmodel->CheckHakAccess() == false){
	  		$this->db->join('master_produk', 'produk_id = table.column', 'left');
	  		$this->db->where('Field / comparison', $Value);
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('sale_status', $filter_status);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('sale_method', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	
	  	$this->db->join('master_secure', 'sale_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// REPORT BONUS PENDING
	  function get_report_bonus($status,$date_start='', $date_end='')
	  {
	  	$field = 'bonus_date';
	  	if ($date_start != ''){
	  		if ($status == 'terkirim'){
	  			$field = 'bonus_senddate';
	  		}
	  		$this->db->where('DATE('.$field.') >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		if ($status == 'terkirim'){
	  			$field = 'bonus_senddate';
	  		}
	  		$this->db->where('DATE('.$field.') <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	if ($status == 'terkirim'){
	  		$this->db->where('bonus_status', $status);
	  	}else{
	  		$this->db->where('bonus_status !=', 'terkirim');
	  	}
	  	$this->db->group_by('bonus_secureid');
	  	$this->db->group_by('date(bonus_date)');
	  	$this->db->select('*,SUM(bonus_amount)');
	  	$this->db->join('master_secure', 'bonus_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	    $this->_get_datatables_query(['master_bonus', 'master_bank', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_report_bonus($status,$date_start='', $date_end='')
	  {	
	  	$field = 'bonus_date';
	  	if ($date_start != ''){
	  		if ($status == 'terkirim'){
	  			$field = 'bonus_senddate';
	  		}
	  		$this->db->where('DATE('.$field.') >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		if ($status == 'terkirim'){
	  			$field = 'bonus_senddate';
	  		}
	  		$this->db->where('DATE('.$field.') <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	
	  	$this->db->where('bonus_status', $status);
	  	$this->db->group_by('bonus_secureid');
	  	$this->db->group_by('date(bonus_date)');
	  	$this->db->select('*,SUM(bonus_amount)');
	  	$this->db->join('master_secure', 'bonus_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	    $this->_get_datatables_query(['master_bonus', 'master_bank', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// REPORT BONUS PENDING
	  function get_kategori_produk()
	  {
	  	$this->db->where('produkcategory_id >', '2');
	    $this->_get_datatables_query(['master_produkcategory']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_kategori_produk()
	  {	
	  	$this->db->where('produkcategory_id >', '2');
	  	$this->_get_datatables_query(['master_produkcategory']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// REPORT BONUS PENDING
	  function get_produk()
	  {
	    $this->_get_datatables_query(['master_produk']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_produk()
	  {	
	  	$this->_get_datatables_query(['master_produk']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// NOTIFIKASI
	  function get_notifikasi($status = '')
	  {
	  	if ($status != ''){
	  		$this->db->where('notif_statusadmin', $status);
	  	}
	  	$this->db->order_by('notif_id', 'desc');
	  	$this->db->order_by('notif_statusadmin', 'desc');
	  	$this->db->where('notif_adminid', '1');
	    $this->_get_datatables_query(['master_notif']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_notifikasi($status = '')
	  {	
	  	if ($status != ''){
	  		$this->db->where('notif_statusadmin', $status);
	  	}
	  	$this->db->order_by('notif_id', 'desc');
	  	$this->db->order_by('notif_statusadmin', 'desc');
	  	$this->db->where('notif_adminid', '1');
	    $this->_get_datatables_query(['master_notif']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
}

/* End of file Admintablemodel.php */
/* Location: ./application/models/Admintablemodel.php */