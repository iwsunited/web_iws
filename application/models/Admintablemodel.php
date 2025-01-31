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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'access_status';
	  			break;
	  		case '2':
	  			$ordering = 'access_name';
	  			break;
	  		case '3':
	  			$ordering = 'access_created';
	  			break;
	  		case '4':
	  			$ordering = 'access_updated';
	  			break;
	  		default:
	  			$ordering = 'access_updated';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_access']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_hakakses()
	  {	
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'access_status';
	  			break;
	  		case '2':
	  			$ordering = 'access_name';
	  			break;
	  		case '3':
	  			$ordering = 'access_created';
	  			break;
	  		case '4':
	  			$ordering = 'access_updated';
	  			break;
	  		default:
	  			$ordering = 'access_updated';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'pin_jenis';
	  			break;
	  		case '2':
	  			$ordering = 'pin_id';
	  			break;
	  		case '3':
	  			$ordering = 'pin_serial';
	  			break;
	  		case '4':
	  			$ordering = 'pin_jenis';
	  			break;
	  		case '5':
	  			$ordering = 'pin_created';
	  			break;
	  		default:
	  			$ordering = 'pin_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'pin_jenis';
	  			break;
	  		case '2':
	  			$ordering = 'pin_id';
	  			break;
	  		case '3':
	  			$ordering = 'pin_serial';
	  			break;
	  		case '4':
	  			$ordering = 'pin_jenis';
	  			break;
	  		case '5':
	  			$ordering = 'pin_created';
	  			break;
	  		default:
	  			$ordering = 'pin_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_pin', 'master_paket']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL MEMBER
	  function get_member($filter_pin= '', $filter_nama='', $filter_aktif='', $filter_passed='')
	  {
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_passed != ''){
	  		$this->db->where('secure_passed', $filter_passed);
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	if ($filter_aktif != ''){
	  		$this->db->where('date(secure_last_login) <=', date('Y-m-d', strtotime('-'.$filter_aktif.' Year')));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'secure_id';
	  			break;
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'secure_sponsor';
	  			break;
	  		case '7':
	  			$ordering = 'secure_jmlkiri';
	  			break;
	  		case '8':
	  			$ordering = 'secure_jmlkanan';
	  			break;
	  		case '9':
	  			$ordering = 'secure_created';
	  			break;
	  		default:
	  			$ordering = 'secure_username';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member($filter_pin= '', $filter_nama='', $filter_aktif='', $filter_passed='')
	  {	
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->like('secure_username', $filter_pin, 'BOTH');
	  	}
	  	if ($filter_passed != ''){
	  		$this->db->where('secure_passed', $filter_passed);
	  	}
	  	if ($filter_nama != 'all'){
	  		$this->db->like('member_nama', $filter_nama, 'BOTH');
	  	}
	  	if ($filter_aktif != ''){
	  		$this->db->where('date(secure_last_login) <=', date('Y-m-d', strtotime('-'.$filter_aktif.' Year')));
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'register_statuspembayaran';
	  			break;
	  		case '2':
	  			$ordering = 'register_secureid';
	  			break;
	  		case '3':
	  			$ordering = 'register_upline';
	  			break;
	  		case '4':
	  			$ordering = 'register_created';
	  			break;
	  		case '5':
	  			$ordering = 'register_end';
	  			break;
	  		default:
	  			$ordering = 'register_end';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'rekening_status';
	  			break;
	  		case '2':
	  			$ordering = 'rekening_created';
	  			break;
	  		case '3':
	  			$ordering = 'secure_id';
	  			break;
	  		default:
	  			$ordering = 'rekening_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'rekening_status';
	  			break;
	  		case '2':
	  			$ordering = 'rekening_created';
	  			break;
	  		case '3':
	  			$ordering = 'secure_id';
	  			break;
	  		default:
	  			$ordering = 'rekening_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_rekening', 'master_secure', 'master_member','master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL SALE
	  function get_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='', $shop_type='')
	  {
	  	if ($this->accessmodel->CheckHakAccess() == false){
	  		$this->db->join('master_produk', 'produk_id = table.column', 'left');
	  	}
	  	if ($shop_type != 'ALL'){ //RSP
	  		$this->db->where('sale_type', $shop_type);
	  	}else{ // kecuali RSP
	  		$this->db->where('sale_type !=', 'RSP');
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'sale_id';
	  			break;
	  		case '1':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '2':
	  			$ordering = 'sale_date';
	  			break;
	  		case '3':
	  			$ordering = 'secure_id';
	  			break;
	  		case '4':
	  			$ordering = 'sale_price';
	  			break;
	  		case '5':
	  			$ordering = 'sale_status';
	  			break;
	  		case '6':
	  			$ordering = 'sale_payment';
	  			break;
	  		case '7':
	  			$ordering = 'sale_pengiriman';
	  			break;
	  		case '9':
	  			$ordering = 'sale_type';
	  			break;
	  		default:
	  			$ordering = 'sale_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_sale($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='', $shop_type='')
	  {	
	  	if ($this->accessmodel->CheckHakAccess() == false){
	  		$this->db->join('master_produk', 'produk_id = table.column', 'left');
	  	}
	  	if ($shop_type != 'ALL'){ //RSP
	  		$this->db->where('sale_type', $shop_type);
	  	}else{ // kecuali RSP
	  		$this->db->where('sale_type !=', 'RSP');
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'sale_id';
	  			break;
	  		case '1':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '2':
	  			$ordering = 'sale_date';
	  			break;
	  		case '3':
	  			$ordering = 'secure_id';
	  			break;
	  		case '4':
	  			$ordering = 'sale_price';
	  			break;
	  		case '5':
	  			$ordering = 'sale_status';
	  			break;
	  		case '6':
	  			$ordering = 'sale_payment';
	  			break;
	  		case '7':
	  			$ordering = 'sale_pengiriman';
	  			break;
	  		default:
	  			$ordering = 'sale_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL PENGIRIMAN
	  function get_pengiriman($filter_status= 'resi', $pin = '', $nama = '', $sale_type='') 
	  {
	  	if ($sale_type == 'RSP'){
	  		$this->db->where('sale_type', $sale_type);
	  	}else{
	  		$this->db->where('sale_type !=', 'RSP');
	  	}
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_statuskurir';
	  			break;
	  		case '2':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '3':
	  			$ordering = 'sale_date';
	  			break;
	  		case '4':
	  			$ordering = 'secure_id';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_pengiriman($filter_status= 'resi', $pin = '', $nama = '', $sale_type='')
	  {	
	  	if ($sale_type == 'RSP'){
	  		$this->db->where('sale_type', $sale_type);
	  	}else{
	  		$this->db->where('sale_type !=', 'RSP');
	  	}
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_statuskurir';
	  			break;
	  		case '2':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '3':
	  			$ordering = 'sale_date';
	  			break;
	  		case '4':
	  			$ordering = 'secure_id';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_sale', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// ALL PENGAMBILAN
	  function get_pengambilan($filter_status= 'cetak', $date_start='', $date_end='')
	  {
	  	if ($filter_status != ''){
	  		$this->db->where('sale_statuskurir', $filter_status);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_status';
	  			break;
	  		case '2':
	  			$ordering = 'sale_id';
	  			break;
	  		case '3':
	  			$ordering = 'sale_date';
	  			break;
	  		case '4':
	  			$ordering = 'secure_id';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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

	  function count_filtered_pengambilan($filter_status= 'cetak', $date_start='', $date_end='')
	  {	
	  	if ($filter_status != ''){
	  		$this->db->where('sale_statuskurir', $filter_status);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(sale_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(sale_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_status';
	  			break;
	  		case '2':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '3':
	  			$ordering = 'sale_date';
	  			break;
	  		case '4':
	  			$ordering = 'secure_id';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'take_no';
	  			break;
	  		case '2':
	  			$ordering = 'take_for';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = 'take_date';
	  			break;
	  		default:
	  			$ordering = 'take_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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

	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'take_no';
	  			break;
	  		case '2':
	  			$ordering = 'take_for';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = 'take_date';
	  			break;
	  		default:
	  			$ordering = 'take_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_take', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// DAILY BONUS
	  function get_bonus($datemin = '', $datemax = '', $status = '', $bank = '', $khusus = 'false')
	  {
	  	$karyawandata = karyawandata();
	  	$admin = $karyawandata->karyawan_allowed_bank;
	  	$status_bonus = $karyawandata->karyawan_allowed_statusbonus;
	  	$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($khusus == 'khusus_bni'){
	  		$this->db->where('bank_id >', '2');
	  	}else if ($khusus == 'khusus_bri'){
	  		$this->db->where('bank_id', '2');
	  	}

	  	if (($datemin != '') && ($status != 'antri') && ($status != 'hide')){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if (($datemax != '') && ($status != 'antri') && ($status != 'hide')){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}

	  	$this->db->where('bonus_status', $status);
			
			if ($admin!= 'ALL'){
  			$data_admin = explode(',', $admin);
  			$count = count($data_admin);
  			if ($count > 1){
	  			for ($i=0; $i < $count; $i++) { 
	    			$this->db->or_where('member_bank', $data_admin[$i]);
	  			}
	  		}else{
	  			$this->db->where('member_bank', $admin);
	  		}
  		}else{
  			if ($bank != ''){
					$this->db->where('member_bank', $bank);
				}
			}

	  	$this->db->group_by('secure_id,bonus_status,DATE(bonus_date)');
	  	$this->db->select('bonus_affiliate,bonus_secureid,bonus_notes,secure_username,member_nama,bonus_date,bonus_amount,bonus_status,bonus_id,bank_nama,member_nama_rekening,member_no_rekening,bank_id,member_bank,bonus_senddate,GROUP_CONCAT((bonus_name) SEPARATOR "," ) as bonus_name, COUNT(bonus_name) as jml, SUM(bonus_amount)  as bonus_amounts');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = ($status == 'terkirim')? 'bonus_date' : '';
	  			break;
	  		case '2':
	  			$ordering = ($status == 'terkirim')? 'bonus_senddate' : 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = ($status == 'terkirim')? 'secure_username' : 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = ($status == 'terkirim')? 'member_nama' : 'bonus_date';
	  			break;
	  		case '5':
	  			$ordering = 'bonus_name';
	  			break;
	  		case '6':
	  			$ordering = 'bonus_amount';
	  			break;
	  		case '7':
	  			$ordering = 'bank_nama';
	  			break;
	  		case '8':
	  			$ordering = 'bonus_status';
	  			break;
	  		default:
	  			$ordering = 'member_nama';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus','master_secure', 'master_bank', 'master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_bonus($datemin = '', $datemax = '', $status = '', $bank = '', $khusus = 'false')
	  {	
	  	$karyawandata = karyawandata();
	  	$admin = $karyawandata->karyawan_allowed_bank;
	  	$status_bonus = $karyawandata->karyawan_allowed_statusbonus;
	  	$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($khusus == 'khusus_bni'){
	  		$this->db->where('bank_id >', '2');
	  	}else if ($khusus == 'khusus_bri'){
	  		$this->db->where('bank_id', '2');
	  	}

	  	if (($datemin != '') && ($status != 'antri') && ($status != 'hide')){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if (($datemax != '') && ($status != 'antri') && ($status != 'hide')){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}

	  	$this->db->where('bonus_status', $status);
			
			if ($admin!= 'ALL'){
  			$data_admin = explode(',', $admin);
  			$count = count($data_admin);
  			if ($count > 1){
	  			for ($i=0; $i < $count; $i++) { 
	    			$this->db->or_where('member_bank', $data_admin[$i]);
	  			}
	  		}else{
	  			$this->db->where('member_bank', $admin);
	  		}
  		}else{
  			if ($bank != ''){
					$this->db->where('member_bank', $bank);
				}
			}

	  	// $this->db->group_by('secure_id');
	  	// $this->db->group_by('bonus_status');
	  	// $this->db->group_by('DATE(bonus_date)');
	  	$this->db->group_by('secure_id,bonus_status,DATE(bonus_date)');
	  	$this->db->select('bonus_affiliate,bonus_secureid,bonus_notes,secure_username,member_nama,bonus_date,bonus_amount,bonus_status,bonus_id,bank_nama,member_nama_rekening,member_no_rekening,bank_id,member_bank,bonus_senddate,GROUP_CONCAT((bonus_name) SEPARATOR "," ) as bonus_name, COUNT(bonus_name) as jml');
	  	$this->db->select_sum('bonus_amount');
	  	
	    $this->_get_datatables_query(['master_bonus','master_secure', 'master_bank', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////// 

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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '2':
	  			$ordering = 'sale_faktur';
	  			break;
	  		case '3':
	  			$ordering = 'sale_date';
	  			break;
	  		case '4':
	  			$ordering = 'secure_id';
	  			break;
	  		case '6':
	  			$ordering = 'sale_status';
	  			break;
	  		case '7':
	  			$ordering = 'sale_method';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '2':
	  			$ordering = 'sale_faktur';
	  			break;
	  		case '3':
	  			$ordering = 'sale_date';
	  			break;
	  		case '4':
	  			$ordering = 'secure_id';
	  			break;
	  		case '6':
	  			$ordering = 'sale_status';
	  			break;
	  		case '7':
	  			$ordering = 'sale_method';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	if ($status != 'terkirim'){
	  		$this->db->where('bonus_status !=', 'terkirim');
	  	}else{
	  		$this->db->where('bonus_status', $status);
	  	}
	  	$this->db->group_by('bonus_secureid');
	  	$this->db->group_by('date(bonus_date)');
	  	$this->db->select('*,SUM(bonus_amount)');
	  	$this->db->join('master_secure', 'bonus_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_date';
	  			break;
	  		case '2':
	  			$ordering = ($status == 'terkirim')? 'bonus_senddate' : 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = ($status == 'terkirim')? 'secure_username' : 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = ($status == 'terkirim')? 'member_nama' : 'bank_nama';
	  			break;
	  		case '5':
	  			$ordering = ($status == 'terkirim')? 'bank_nama' : 'member_nama_rekening';
	  			break;
	  		case '6':
	  			$ordering = ($status == 'terkirim')? 'member_nama_rekening' : 'bonus_date';
	  			break;
	  		case '7':
	  			$ordering = ($status == 'terkirim')? 'bonus_date' : 'bonus_amount';
	  			break;
	  		case '8':
	  			$ordering = ($status == 'terkirim')? 'bonus_amount' : 'bonus_date';
	  			break;
	  		default:
	  			$ordering = 'bonus_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_date';
	  			break;
	  		case '2':
	  			$ordering = ($status == 'terkirim')? 'bonus_senddate' : 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = ($status == 'terkirim')? 'secure_username' : 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = ($status == 'terkirim')? 'member_nama' : 'bank_nama';
	  			break;
	  		case '5':
	  			$ordering = ($status == 'terkirim')? 'bank_nama' : 'member_nama_rekening';
	  			break;
	  		case '6':
	  			$ordering = ($status == 'terkirim')? 'member_nama_rekening' : 'bonus_amount';
	  			break;
	  		case '7':
	  			$ordering = ($status == 'terkirim')? 'bonus_date' : 'bonus_amount';
	  			break;
	  		case '8':
	  			$ordering = ($status == 'terkirim')? 'bonus_amount' : 'bonus_date';
	  			break;
	  		default:
	  			$ordering = 'bonus_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus', 'master_bank', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// REPORT BONUS PENDING
	  function get_kategori_produk()
	  {
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'produkcategory_id';
	  			break;
	  		case '1':
	  			$ordering = 'produkcategory_name';
	  			break;
	  		default:
	  			$ordering = 'produkcategory_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->where('produkcategory_id >', '2');
	    $this->_get_datatables_query(['master_produkcategory']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_kategori_produk()
	  {	
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'produkcategory_id';
	  			break;
	  		case '1':
	  			$ordering = 'produkcategory_name';
	  			break;
	  		default:
	  			$ordering = 'produkcategory_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->where('produkcategory_id >', '2');
	  	$this->_get_datatables_query(['master_produkcategory']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// GET ALL PRODUK
	  function get_produk()
	  {
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'produk_status';
	  			break;
	  		case '2':
	  			$ordering = 'produk_name';
	  			break;
	  		case '3':
	  			$ordering = 'produk_cat';
	  			break;
	  		case '4':
	  			$ordering = 'produk_stock';
	  			break;
	  		case '5':
	  			$ordering = 'produk_bv';
	  			break;
	  		case '6':
	  			$ordering = 'produk_created';
	  			break;
	  		default:
	  			$ordering = 'produk_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'notif_statusadmin';
	  			break;
	  		case '2':
	  			$ordering = 'notif_created';
	  			break;
	  		default:
	  			$ordering = 'notif_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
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
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'notif_statusadmin';
	  			break;
	  		case '2':
	  			$ordering = 'notif_created';
	  			break;
	  		default:
	  			$ordering = 'notif_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->db->where('notif_adminid', '1');
	    $this->_get_datatables_query(['master_notif']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// TRANSAKSI_BNI
	  function get_transaksi_bank($date_start = '', $date_end = '', $bank='')
	  {
	  	$this->db->where('trbank_bank', $bank);
	  	if ($date_start != ''){
	  		$this->db->where('DATE(trbank_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(trbank_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'trbank_date';
	  			break;
	  		case '1':
	  			$ordering = 'trbank_bank';
	  			break;
	  		case '2':
	  			$ordering = 'trbank_masuk';
	  			break;
	  		case '3':
	  			$ordering = 'trbank_keluar';
	  			break;
	  		case '4':
	  			$ordering = 'trbank_desc';
	  			break;
	  		default:
	  			$ordering = 'trbank_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_trbank']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_transaksi_bank($date_start = '', $date_end = '', $bank='')
	  {	
	  	$this->db->where('trbank_bank', $bank);
	  	if ($date_start != ''){
	  		$this->db->where('DATE(trbank_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(trbank_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'trbank_date';
	  			break;
	  		case '1':
	  			$ordering = 'trbank_bank';
	  			break;
	  		case '2':
	  			$ordering = 'trbank_masuk';
	  			break;
	  		case '3':
	  			$ordering = 'trbank_keluar';
	  			break;
	  		case '4':
	  			$ordering = 'trbank_desc';
	  			break;
	  		default:
	  			$ordering = 'trbank_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_trbank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }

	  function sum_transaksi_bank($date_start = '', $date_end = '', $bank='', $summing = '')
	  {	
	  	$this->db->where('trbank_bank', $bank);
	  	if ($date_start != ''){
	  		$this->db->where('DATE(trbank_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(trbank_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	
	    $this->_get_datatables_query(['master_trbank']);
	    if ($summing == 'C'){
	    	$this->db->select_sum('trbank_masuk', 'total');
	    }else{
	    	$this->db->select_sum('trbank_keluar', 'total');
	    }
	    $query = $this->db->get();
	    return $query->row();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// TRANSAKSI_BCA
	  function get_mutasi_bank($date_start = '', $date_end = '', $bank = '', $type='')
	  {
	  	if ($type == 'C'){
	  		$this->db->where('mutasi_type', 'C');
	  	}else if ($type == 'D'){
	  		$this->db->where('mutasi_type', 'D');
	  	}
	  	if ($bank != ''){
	  		$this->db->where('mutasi_bank', $bank);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(mutasi_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(mutasi_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'mutasi_date';
	  			break;
	  		case '1':
	  			$ordering = 'mutasi_bank';
	  			break;
	  		case '2':
	  			$ordering = 'mutasi_amount';
	  			break;
	  		case '3':
	  			$ordering = 'mutasi_amount';
	  			break;
	  		case '4':
	  			$ordering = 'mutasi_desc';
	  			break;
	  		default:
	  			$ordering = 'mutasi_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_mutasi']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_mutasi_bank($date_start = '', $date_end = '', $bank = '', $type='')
	  {	
	  	if ($type == 'C'){
	  		$this->db->where('mutasi_type', 'C');
	  	}else if ($type == 'D'){
	  		$this->db->where('mutasi_type', 'D');
	  	}
	  	if ($bank != ''){
	  		$this->db->where('mutasi_bank', $bank);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(mutasi_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(mutasi_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'mutasi_date';
	  			break;
	  		case '1':
	  			$ordering = 'mutasi_bank';
	  			break;
	  		case '2':
	  			$ordering = 'mutasi_amount';
	  			break;
	  		case '3':
	  			$ordering = 'mutasi_amount';
	  			break;
	  		case '4':
	  			$ordering = 'mutasi_desc';
	  			break;
	  		default:
	  			$ordering = 'mutasi_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_mutasi']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }

	  function sum_mutasi_bank($date_start = '', $date_end = '', $bank = '',$type='', $summing = '')
	  {	
	  	if ($type == 'C'){
	  		$this->db->where('mutasi_type', 'C');
	  	}else if ($type == 'D'){
	  		$this->db->where('mutasi_type', 'D');
	  	}else{
	  		$this->db->where('mutasi_type', $summing);
	  	}
	  	if ($bank != ''){
	  		$this->db->where('mutasi_bank', $bank);
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(mutasi_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(mutasi_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	
	    $this->_get_datatables_query(['master_mutasi']);
	    $this->db->select_sum('mutasi_amount', 'total');
	    $query = $this->db->get();
	    return $query->row();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// NOTIFIKASI
	  function get_karyawan($status = '')
	  {
	  	if ($status != ''){
	  		$this->db->where('karyawan_status', $status);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'karyawan_status';
	  			break;
	  		case '2':
	  			$ordering = 'access_name';
	  			break;
	  		case '3':
	  			$ordering = 'karyawan_nama';
	  			break;
	  		case '4':
	  			$ordering = 'karyawan_username';
	  			break;
	  		case '5':
	  			$ordering = 'karyawan_created';
	  			break;
	  		default:
	  			$ordering = 'karyawan_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->join('master_access', 'access_id = karyawan_accessid', 'left');
	    $this->_get_datatables_query(['master_karyawan', 'master_access']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_karyawan($status = '')
	  {	
	  	if ($status != ''){
	  		$this->db->where('karyawan_status', $status);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'karyawan_status';
	  			break;
	  		case '2':
	  			$ordering = 'access_name';
	  			break;
	  		case '3':
	  			$ordering = 'karyawan_nama';
	  			break;
	  		case '4':
	  			$ordering = 'karyawan_username';
	  			break;
	  		case '5':
	  			$ordering = 'karyawan_created';
	  			break;
	  		default:
	  			$ordering = 'karyawan_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->join('master_access', 'access_id = karyawan_accessid', 'left');
	    $this->_get_datatables_query(['master_karyawan', 'master_access']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// REKAP BONUS
	  function get_rekap_bonus($mindate='',$maxdate='', $mode = '')
	  {
	  	$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_date';
	  			break;
	  		case '2':
	  			$ordering = 'bank_nama';
	  			break;
	  		case '3':
	  			$ordering = 'total_terkirim';
	  			break;
	  		case '4':
	  			$ordering = 'total_arsip';
	  			break;
	  		case '5':
	  			$ordering = 'total_pending';
	  			break;
	  		case '6':
	  			$ordering = 'total_antri';
	  			break;
	  		default:
	  			$ordering = 'bank_nama';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	if ($mode == 'antri_only'){
	  		$this->db->where('DATE(bonus_date) !=', date('Y-m-d', strtotime($mindate)));
	  		$this->db->where('bonus_status', 'antri');
	  	}else{
	  		if ($mindate != ''){
		  		$this->db->where('DATE(bonus_date) >=', date('Y-m-d', strtotime($mindate)));
		  	}
		  	if ($maxdate != ''){
		  		$this->db->where('DATE(bonus_date) <=', date('Y-m-d', strtotime($maxdate)));
		  	}
	  	}
	  	$this->db->select('bonus_amount, bonus_date, bonus_status, secure_id, secure_member_id, member_id, member_bank, bank_nama, bank_id');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("terkirim").' THEN bonus_amount END) as total_terkirim');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("arsip").' THEN bonus_amount END) as total_arsip');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("pending").' THEN bonus_amount END) as total_pending');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("antri").' THEN bonus_amount END) as total_antri');
	  	$this->db->group_by('DATE(bonus_date), bank_id');
	  	$this->_get_datatables_query(['master_bonus','master_secure', 'master_bank', 'master_member']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_rekap_bonus($mindate='', $maxdate='', $mode = '')
	  {	
	  	$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($mode == 'antri_only'){
	  		$this->db->where('DATE(bonus_date) !=', date('Y-m-d', strtotime($mindate)));
	  		$this->db->where('bonus_status', 'antri');
	  	}else{
	  		if ($mindate != ''){
		  		$this->db->where('DATE(bonus_date) >=', date('Y-m-d', strtotime($mindate)));
		  	}
		  	if ($maxdate != ''){
		  		$this->db->where('DATE(bonus_date) <=', date('Y-m-d', strtotime($maxdate)));
		  	}
	  	}
	  	$this->db->select('bonus_amount, bonus_date, bonus_status, secure_id, secure_member_id, member_id, member_bank, bank_nama, bank_id');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("terkirim").' THEN bonus_amount END) as total_terkirim');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("arsip").' THEN bonus_amount END) as total_arsip');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("pending").' THEN bonus_amount END) as total_pending');
	  	$this->db->select('SUM(CASE WHEN bonus_status = '.$this->db->escape("antri").' THEN bonus_amount END) as total_antri');
	  	$this->db->group_by('DATE(bonus_date), bank_id');
	  	$this->_get_datatables_query(['master_bonus','master_secure', 'master_bank', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// GET BONUS HARIAN OLD
	  function get_bonus_harian_old($userid='1', $status = '')
	  {
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('tb_saldo', 'tb_saldo.id = secure_id', 'left');
	  	$this->db->join('tb_bonus', 'tb_bonus.no = bonus_id', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'jenis_bonus';
	  			break;
	  		case '4':
	  			$ordering = 'tb_bonus.tgl';
	  			break;
	  		case '5':
	  			$ordering = 'cash';
	  			break;
	  		default:
	  			$ordering = 'secure_username';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->db->where('secure_username', 'IWS'.$userid);
	  	if ($status != ''){
	  		if($status == '3'){
	  			$this->db->where('type', 'data_arsip');
	  		}else{
	  			$this->db->where('status', $status);
	  		}
	  	}
	  	$this->_get_datatables_query(['master_secure', 'tb_bonus', 'tb_saldo', 'master_member']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_bonus_harian_old($userid='1', $status = '')
	  {	
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('tb_saldo', 'tb_saldo.id = secure_id', 'left');
	  	$this->db->join('tb_bonus', 'tb_bonus.no = bonus_id', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'jenis_bonus';
	  			break;
	  		case '4':
	  			$ordering = 'tb_bonus.tgl';
	  			break;
	  		case '5':
	  			$ordering = 'cash';
	  			break;
	  		default:
	  			$ordering = 'secure_username';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->where('secure_username', 'IWS'.$userid);
	  	if ($status != ''){
	  		if($status == '3'){
	  			$this->db->where('type', 'data_arsip');
	  		}else{
	  			$this->db->where('status', $status);
	  		}
	  	}
	  	$this->_get_datatables_query(['master_secure', 'tb_bonus', 'tb_saldo', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// GET MEMBER RSP
	  function get_member_rsp($pin='', $nama = '')
	  {
	  	if ($pin != ''){
	  		$this->db->where('secure_username', 'IWS'.$pin);
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->where('bv_rsp >', '0');
	  	$this->db->join('master_secure', 'bv_userid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'bv_rsp';
	  			break;
	  		default:
	  			$ordering = 'bv_rsp';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->_get_datatables_query(['master_bv', 'master_secure', 'master_member']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member_rsp($pin='', $nama = '')
	  {	
	  	if ($pin != ''){
	  		$this->db->where('secure_username', 'IWS'.$pin);
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->where('bv_rsp >', '0');
	  	$this->db->join('master_secure', 'bv_userid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'bv_rsp';
	  			break;
	  		default:
	  			$ordering = 'bv_rsp';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->_get_datatables_query(['master_bv', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// GET MEMBER WIDRAWL RSP
	  function get_member_rsp_withdrawl($pin='', $nama = '')
	  {
	  	if ($pin != ''){
	  		$this->db->where('secure_username', 'IWS'.$pin);
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->join('master_secure', 'rsp_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'rsp_status';
	  			break;
	  		case '2':
	  			$ordering = 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = 'rsp_amount';
	  			break;
	  		case '5':
	  			$ordering = 'rsp_amountrp';
	  			break;
	  		case '7':
	  			$ordering = 'rsp_requestdate';
	  			break;
	  		default:
	  			$ordering = 'rsp_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->_get_datatables_query(['master_rsp', 'master_secure', 'master_member', 'master_bank']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member_rsp_withdrawl($pin='', $nama = '')
	  {	
	  	if ($pin != ''){
	  		$this->db->where('secure_username', 'IWS'.$pin);
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->join('master_secure', 'rsp_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'rsp_status';
	  			break;
	  		case '2':
	  			$ordering = 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = 'rsp_amount';
	  			break;
	  		case '5':
	  			$ordering = 'rsp_amountrp';
	  			break;
	  		case '7':
	  			$ordering = 'rsp_requestdate';
	  			break;
	  		default:
	  			$ordering = 'rsp_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->_get_datatables_query(['master_rsp', 'master_secure', 'master_member', 'master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////


	////////////////////////////////////////
	// GET MEMBER WIDRAWL RSP
	  function get_basic_training($pin='', $nama = '', $status = '')
	  {
	  	if ($pin != ''){
	  		$this->db->where('secure_username', 'IWS'.$pin);
	  	}
	  	if ($status != ''){
	  		$this->db->where('basic_sertifikat', $status);
	  	}

	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->join('master_secure', 'basic_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'basic_created';
	  			break;
	  		default:
	  			$ordering = 'basic_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->_get_datatables_query(['office_basic', 'master_secure', 'master_member']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_basic_training($pin='',$nama = '', $status = '')
	  {	
	  	if ($pin != ''){
	  		$this->db->where('secure_username', 'IWS'.$pin);
	  	}
	  	if ($status != ''){
	  		$this->db->where('basic_sertifikat', $status);
	  	}

	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->join('master_secure', 'basic_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'basic_created';
	  			break;
	  		default:
	  			$ordering = 'basic_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->_get_datatables_query(['office_basic', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// GET KTP
	  function get_ktp($pin='', $nama = '', $status = '')
	  {
	  	if ($pin != ''){
	  		$this->db->like('secure_username', 'IWS'.$pin, 'BOTH');
	  	}
	  	if ($status != ''){
	  		$this->db->where('ktp_status', $status);
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->join('master_secure', 'ktp_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'ktp_status';
	  			break;
	  		case '2':
	  			$ordering = 'ktp_created';
	  			break;
	  		case '3':
	  			$ordering = 'secure_username';
	  			break;
	  		case '4':
	  			$ordering = 'member_nama';
	  			break;
	  		case '5':
	  			$ordering = 'city_name';
	  			break;
	  		default:
	  			$ordering = 'ktp_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->_get_datatables_query(['master_ktp', 'master_secure', 'master_member', 'master_city']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_ktp($pin='',$nama = '', $status = '')
	  {	
	  	if ($pin != ''){
	  		$this->db->like('secure_username', 'IWS'.$pin, 'BOTH');
	  	}
	  	if ($status != ''){
	  		$this->db->where('ktp_status', $status);
	  	}
	  	if ($nama != ''){
	  		$this->db->like('member_nama', $nama, 'BOTH');
	  	}
	  	$this->db->join('master_secure', 'ktp_secureid = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'ktp_status';
	  			break;
	  		case '2':
	  			$ordering = 'ktp_created';
	  			break;
	  		case '3':
	  			$ordering = 'secure_username';
	  			break;
	  		case '4':
	  			$ordering = 'member_nama';
	  			break;
	  		case '5':
	  			$ordering = 'city_name';
	  			break;
	  		default:
	  			$ordering = 'ktp_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->_get_datatables_query(['master_ktp', 'master_secure', 'master_member', 'master_city']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// GET GALERY
	  function get_galery($status = '')
	  {
	  	if ($status != ''){
	  		$this->db->where('galery_status', $status);
	  	}else{
	  		$this->db->where('galery_status !=', 'delete');
	  	}
	  	$this->db->join('master_secure', 'galery_by = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'galery_status';
	  			break;
	  		case '2':
	  			$ordering = 'secure_id';
	  			break;
	  		case '3':
	  			$ordering = 'galery_image';
	  			break;
	  		case '4':
	  			$ordering = 'galery_name';
	  			break;
	  		case '5':
	  			$ordering = 'galery_date';
	  			break;
	  		default:
	  			$ordering = 'galery_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	
	  	$this->_get_datatables_query(['master_galery', 'master_secure', 'master_member']);

	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_galery($status = '')
	  {	
	  	if ($status != ''){
	  		$this->db->where('galery_status', $status);
	  	}else{
	  		$this->db->where('galery_status !=', 'delete');
	  	}
	  	$this->db->join('master_secure', 'galery_by = secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'galery_status';
	  			break;
	  		case '2':
	  			$ordering = 'secure_id';
	  			break;
	  		case '3':
	  			$ordering = 'galery_image';
	  			break;
	  		case '4':
	  			$ordering = 'galery_name';
	  			break;
	  		case '5':
	  			$ordering = 'galery_date';
	  			break;
	  		default:
	  			$ordering = 'galery_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->_get_datatables_query(['master_galery', 'master_secure', 'master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL MEMBER BARU
	  function get_newmember($datemin= '', $datemax='')
	  {
	  	
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($datemin != ''){
	  		$this->db->where('date(secure_created) >=', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('date(secure_created) <=', date('Y-m-d', strtotime($datemax)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'secure_id';
	  			break;
	  		case '1':
	  			$ordering = 'secure_created';
	  			break;
	  		case '2':
	  			$ordering = 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '5':
	  			$ordering = 'city_name';
	  			break;
	  		case '6':
	  			$ordering = 'bank_nama';
	  			break;
	  		default:
	  			$ordering = 'secure_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_secure', 'master_member','master_city', 'master_bank']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_newmember($datemin= '', $datemax='')
	  {	
	  	
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($datemin != ''){
	  		$this->db->where('date(secure_created) >=', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('date(secure_created) <=', date('Y-m-d', strtotime($datemax)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'secure_id';
	  			break;
	  		case '1':
	  			$ordering = 'secure_created';
	  			break;
	  		case '2':
	  			$ordering = 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '5':
	  			$ordering = 'city_name';
	  			break;
	  		case '6':
	  			$ordering = 'bank_nama';
	  			break;
	  		default:
	  			$ordering = 'secure_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_secure', 'master_member','master_city', 'master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
	////////////////////////////////////////
	// ALL ORDER
	  function get_order($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {
	  	if ($date_start != ''){
	  		$this->db->where('DATE(order_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('order_paymentmode', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(order_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	if ($filter_status != ''){
	  		if ($filter_status == 'done'){
	  			$this->db->or_where('order_status', 'review');
	  		}
	  		$this->db->where('order_status', $filter_status);
	  		
	  	}

	  	$this->db->join('master_payment', 'payment_id = order_paymentmode', 'left');
	  	$this->db->join('sc_user', 'user_id = order_user', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'order_id';
	  			break;
	  		case '1':
	  			$ordering = 'order_code';
	  			break;
	  		case '2':
	  			$ordering = 'order_date';
	  			break;
	  		case '3':
	  			$ordering = 'user_id';
	  			break;
	  		case '4':
	  			$ordering = 'order_total';
	  			break;
	  		case '5':
	  			$ordering = 'order_status';
	  			break;
	  		case '6':
	  			$ordering = 'order_paymentmode';
	  			break;
	  		default:
	  			$ordering = 'order_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['sc_order', 'sc_user']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_order($filter_status= 'proses', $date_start='', $date_end='', $metode_pembayaran='')
	  {	
	  	if ($date_start != ''){
	  		$this->db->where('DATE(order_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($metode_pembayaran != ''){
	  		$this->db->where('order_paymentmode', $metode_pembayaran);	
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(order_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	if ($filter_status != ''){
	  		if ($filter_status == 'done'){
	  			$this->db->or_where('order_status', 'review');
	  		}
	  		$this->db->where('order_status', $filter_status);
	  		
	  	}
	  	
	  	$this->db->join('master_payment', 'payment_id = order_paymentmode', 'left');
	  	$this->db->join('sc_user', 'user_id = order_user', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'order_id';
	  			break;
	  		case '1':
	  			$ordering = 'order_code';
	  			break;
	  		case '2':
	  			$ordering = 'order_date';
	  			break;
	  		case '3':
	  			$ordering = 'user_id';
	  			break;
	  		case '4':
	  			$ordering = 'order_total';
	  			break;
	  		case '5':
	  			$ordering = 'order_status';
	  			break;
	  		case '6':
	  			$ordering = 'order_paymentmode';
	  			break;
	  		default:
	  			$ordering = 'order_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['sc_order', 'sc_user']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL PENGIRIMAN SKINCARE
	  function get_pengiriman_sc($filter_status= 'resi', $nama = '') 
	  {
	  	if ($nama != ''){
	  		$this->db->like('user_username', $nama, 'BOTH');
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('order_status', $filter_status);
	  	}
	  	$this->db->join('sc_user', 'user_id = order_user', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'order_status';
	  			break;
	  		case '2':
	  			$ordering = 'order_code';
	  			break;
	  		case '3':
	  			$ordering = 'order_date';
	  			break;
	  		case '4':
	  			$ordering = 'user_username';
	  			break;
	  		default:
	  			$ordering = 'order_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['sc_order', 'sc_user']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_pengiriman_sc($filter_status= 'resi', $nama = '')
	  {	
	  	if ($nama != ''){
	  		$this->db->like('user_username', $nama, 'BOTH');
	  	}
	  	if ($filter_status != ''){
	  		$this->db->where('order_status', $filter_status);
	  	}
	  	$this->db->join('sc_user', 'user_id = order_user', 'left');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'order_status';
	  			break;
	  		case '2':
	  			$ordering = 'order_code';
	  			break;
	  		case '3':
	  			$ordering = 'order_date';
	  			break;
	  		case '4':
	  			$ordering = 'user_username';
	  			break;
	  		default:
	  			$ordering = 'order_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['sc_order', 'sc_user']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL LIST RESELLER
	  function get_list_reseller($filter_nama='')
	  {
	  	$this->db->join('sc_user', 'user_id = reseller_user', 'left');
	  	$this->db->join('master_city', 'city_id = reseller_kota', 'left');
	  	if ($filter_nama != ''){
	  		$this->db->where('user_username', $filter_nama);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'reseller_date';
	  			break;
	  		case '2':
	  			$ordering = 'reseller_status';
	  			break;
	  		case '3':
	  			$ordering = 'reseller_type';
	  			break;
	  		case '4':
	  			$ordering = 'user_username';
	  			break;
	  		case '5':
	  			$ordering = 'city_name';
	  			break;
	  		default:
	  			$ordering = 'reseller_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['sc_reseller', 'sc_user', 'master_city']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_list_reseller($filter_nama='')
	  {	
	  	$this->db->join('sc_user', 'user_id = reseller_user', 'left');
	  	$this->db->join('master_city', 'city_id = reseller_kota', 'left');
	  	if ($filter_nama != ''){
	  		$this->db->where('user_username', $filter_nama);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'reseller_date';
	  			break;
	  		case '2':
	  			$ordering = 'reseller_status';
	  			break;
	  		case '3':
	  			$ordering = 'reseller_type';
	  			break;
	  		case '4':
	  			$ordering = 'user_username';
	  			break;
	  		case '5':
	  			$ordering = 'city_name';
	  			break;
	  		default:
	  			$ordering = 'reseller_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['sc_reseller', 'sc_user', 'master_city']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL LIST JARINGAN
	  function get_list_jaringan($filter_pin='')
	  {
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->where('secure_username', $filter_pin);
	  	}else{
	  		$this->db->where('secure_username', 'IWS0000001');
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'secure_username';
	  			break;
	  		case '1':
	  			$ordering = 'member_nama';
	  			break;
	  		case '2':
	  			$ordering = 'city_name';
	  			break;
	  		case '3':
	  			$ordering = 'member_telf';
	  			break;
	  		case '4':
	  			$ordering = 'bvjaringan_left';
	  			break;
	  		case '5':
	  			$ordering = 'bvjaringan_right';
	  			break;
	  		case '6':
	  			$ordering = 'secure_upline';
	  			break;
	  		case '7':
	  			$ordering = 'secure_posisi';
	  			break;
	  		case '8':
	  			$ordering = 'secure_created';
	  			break;
	  		default:
	  			$ordering = 'secure_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_secure', 'master_member', 'master_bvjaringan', 'master_city']);
	    if($_GET['length'] != -1)
	    // $this->db->limit($_GET['length'], $_GET['start']);
	    	$this->db->limit(10);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_list_jaringan($filter_pin='')
	  {	
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	if ($filter_pin != ''){
	  		$this->db->where('secure_username', $filter_pin);
	  	}else{
	  		$this->db->where('secure_username', 'IWS0000001');
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'secure_username';
	  			break;
	  		case '1':
	  			$ordering = 'member_nama';
	  			break;
	  		case '2':
	  			$ordering = 'city_name';
	  			break;
	  		case '3':
	  			$ordering = 'member_telf';
	  			break;
	  		case '4':
	  			$ordering = 'bvjaringan_left';
	  			break;
	  		case '5':
	  			$ordering = 'bvjaringan_right';
	  			break;
	  		case '6':
	  			$ordering = 'secure_upline';
	  			break;
	  		case '7':
	  			$ordering = 'secure_posisi';
	  			break;
	  		case '8':
	  			$ordering = 'secure_created';
	  			break;
	  		default:
	  			$ordering = 'secure_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_secure', 'master_member', 'master_bvjaringan', 'master_city']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL LIST UNDANGAN
	  function get_list_undangan($filter_pin='',$filter_nama='', $filter_event='1')
	  {
		  $this->db->where('themeundangan_id', $filter_event);
	  	$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
	  	$this->db->join('master_secure', 'secure_id = undangan_secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		  
	  	if ($filter_pin != ''){
	  		$this->db->where('undangan_for', $filter_pin);
	  	}
	  	if ($filter_nama != ''){
	  		$this->db->like('undangan_name', $filter_nama, 'BOTH');
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'undangan_status';
	  			break;
	  		case '2':
	  			$ordering = 'undangan_for';
	  			break;
	  		case '3':
	  			$ordering = 'undangan_name';
	  			break;
	  		case '4':
	  			$ordering = 'undangan_paymentcode';
	  			break;
	  		case '5':
	  			$ordering = 'undangan_id';
	  			break;
	  		default:
	  			$ordering = 'undangan_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_undangan', 'master_themeundangan','master_secure','master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_list_undangan($filter_pin='',$filter_nama='', $filter_event='1')
	  {
		  $this->db->where('themeundangan_id', $filter_event);
	  	$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
	  	$this->db->join('master_secure', 'secure_id = undangan_secure_id', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		  
	  	if ($filter_pin != ''){
	  		$this->db->where('undangan_for', $filter_pin);
	  	}
	  	if ($filter_nama != ''){
	  		$this->db->like('undangan_name', $filter_nama, 'BOTH');
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'undangan_status';
	  			break;
	  		case '2':
	  			$ordering = 'undangan_for';
	  			break;
	  		case '3':
	  			$ordering = 'undangan_name';
	  			break;
	  		case '4':
	  			$ordering = 'undangan_paymentcode';
	  			break;
	  		case '5':
	  			$ordering = 'undangan_id';
	  			break;
	  		default:
	  			$ordering = 'undangan_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_undangan', 'master_themeundangan','master_secure','master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// REPORT TIKET
	  function get_rtiket($status = '', $date_start = '', $date_end = '')
	  {
	  	$this->db->join('master_topik', 'topik_id = tiket_topik', 'left');
  		$this->db->join('master_chat', 'chat_tiketid = tiket_id', 'left');
  		$this->db->join('master_karyawan', 'karyawan_id = chat_from', 'left');
  		if ($status != ''){
  			$this->db->where('tiket_status', $status);
  		}
  		if ($date_start != ''){
	  		$this->db->where('DATE(tiket_created) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(tiket_created) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
  		$this->db->select('*');
  		$this->db->select('GROUP_CONCAT((karyawan_nama) SEPARATOR "," ) as karyawan_nama');
  		$this->db->group_by('tiket_no');
  		$this->_get_datatables_query(['master_tiket', 'master_topik','master_karyawan']);
  	
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'tiket_id';
	  			break;
	  		case '2':
	  			$ordering = 'tiket_created';
	  			break;
	  		case '4':
	  			$ordering = 'tiket_topik';
	  			break;
	  		case '5':
	  			$ordering = 'tiket_judul';
	  			break;
	  		default:
	  			$ordering = 'tiket_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_rtiket($status = '', $date_start = '', $date_end = '')
	  {	
	  	$this->db->join('master_topik', 'topik_id = tiket_topik', 'left');
  		$this->db->join('master_chat', 'chat_tiketid = tiket_id', 'left');
  		$this->db->join('master_karyawan', 'karyawan_id = chat_from', 'left');
  		if ($status != ''){
  			$this->db->where('tiket_status', $status);
  		}
  		if ($date_start != ''){
	  		$this->db->where('DATE(tiket_created) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(tiket_created) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
  		$this->db->select('*');
  		$this->db->select('GROUP_CONCAT((karyawan_nama) SEPARATOR "," ) as karyawan_nama');
  		$this->db->group_by('tiket_no');
  		$this->_get_datatables_query(['master_tiket', 'master_topik','master_karyawan']);
	  
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'tiket_id';
	  			break;
	  		case '2':
	  			$ordering = 'tiket_created';
	  			break;
	  		case '4':
	  			$ordering = 'tiket_topik';
	  			break;
	  		case '5':
	  			$ordering = 'tiket_judul';
	  			break;
	  		default:
	  			$ordering = 'tiket_created';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// ALL MEMBER VAKUM
	  function get_member_vakum($status= '')
	  {
	  	$this->db->join('master_secure', 'secure_id = vakum_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($status != ''){
	  		$this->db->where('vakum_status', $status);
	  	}

	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'vakum_id';
	  			break;
	  		case '1':
	  			$ordering = 'vakum_created';
	  			break;
	  		case '2':
	  			$ordering = 'vakum_status';
	  			break;
	  		case '3':
	  			$ordering = 'secure_username';
	  			break;
	  		case '5':
	  			$ordering = 'member_nama';
	  			break;
	  		case '6':
	  			$ordering = 'city_name';
	  			break;
	  		case '7':
	  			$ordering = 'bank_nama';
	  			break;
	  		default:
	  			$ordering = 'vakum_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_vakum','master_secure', 'master_member','master_city', 'master_bank']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_member_vakum($status= '')
	  {	
	  	$this->db->join('master_secure', 'secure_id = vakum_secureid', 'left');
	  	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	  	$this->db->join('master_city', 'city_id = member_kota', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	if ($status != ''){
	  		$this->db->where('vakum_status', $status);
	  	}

	    $this->_get_datatables_query(['master_vakum','master_secure', 'master_member','master_city', 'master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////


	////////////////////////////////////////
	// ALL JURNAL UMUM
	  function get_jurnalumum($date_start = '', $date_end = '')
	  {
	  	$this->db->where('keuanganjurnalumum_costcenter', 'H0');
	  	$this->db->where('keuanganjurnalumum_type', 'BKK');
	  	if ($date_start != ''){
	  		$this->db->where('DATE(keuanganjurnalumum_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(keuanganjurnalumum_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'keuanganjurnalumum_id';
	  			break;
	  		case '1':
	  			$ordering = 'keuanganjurnalumum_status';
	  			break;
	  		case '2':
	  			$ordering = 'keuanganjurnalumum_date';
	  			break;
	  		case '3':
	  			$ordering = 'keuanganjurnalumum_ket';
	  			break;
	  		case '4':
	  			$ordering = 'cast(keuanganjurnalumum_nominal as unsigned)';
	  			break;
	  		default:
	  			$ordering = 'keuanganjurnalumum_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['office_keuanganjurnalumum']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_jurnalumum($date_start = '', $date_end = '')
	  {
	  	$this->db->where('keuanganjurnalumum_costcenter', 'H0');
	  	$this->db->where('keuanganjurnalumum_type', 'BKK');
	  	if ($date_start != ''){
	  		$this->db->where('DATE(keuanganjurnalumum_date) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(keuanganjurnalumum_date) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	    $this->_get_datatables_query(['office_keuanganjurnalumum']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// I-SALDO
	  function get_isaldo($status = '')
	  {
	  	$this->db->join('master_secure', 'secure_id = withdrawl_secureid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	$this->db->where('withdrawl_for', 'WITHDRAWL');
	  	if ($status != ''){
	  		$this->db->where('withdrawl_status', $status);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'withdrawl_id';
	  			break;
	  		case '1':
	  			$ordering = 'withdrawl_status';
	  			break;
	  		case '2':
	  			$ordering = 'withdrawl_for';
	  			break;
	  		case '3':
	  			$ordering = 'withdrawl_amount';
	  			break;
	  		default:
	  			$ordering = 'withdrawl_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_withdrawl', 'master_secure','master_member','master_bank']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_isaldo($status = '')
	  {	
	  	$this->db->join('master_secure', 'secure_id = withdrawl_secureid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	$this->db->where('withdrawl_for', 'WITHDRAWL');
	  	if ($status != ''){
	  		$this->db->where('withdrawl_status', $status);
	  	}
	    $this->_get_datatables_query(['master_withdrawl', 'master_secure','master_member','master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// TOPUP
	  function get_topup($status = '')
	  {
	  	$this->db->join('master_secure', 'secure_id = topup_userid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	
	  	if ($status != ''){
	  		$this->db->where('topup_status', $status);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'topup_date';
	  			break;
	  		case '1':
	  			$ordering = 'topup_status';
	  			break;
	  		case '2':
	  			$ordering = 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = 'topup_amount';
	  			break;
	  		default:
	  			$ordering = 'topup_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_topup', 'master_secure','master_member','master_bank']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_topup($status = '')
	  {	
	  	$this->db->join('master_secure', 'secure_id = topup_userid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	  	
	  	if ($status != ''){
	  		$this->db->where('topup_status', $status);
	  	}
	    $this->_get_datatables_query(['master_topup', 'master_secure','master_member','master_bank']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
  ////////////////////////////////////////
	// GET ALL PRODUK EVI
	  function get_produkevi()
	  {
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'produkevi_status';
	  			break;
	  		case '2':
	  			$ordering = 'produkevi_name';
	  			break;
	  		case '3':
	  			$ordering = 'produkevi_price';
	  			break;
	  		case '4':
	  			$ordering = 'produkevi_date';
	  			break;
	  		default:
	  			$ordering = 'produkevi_price';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_produkevi']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_produkevi()
	  {	
	  	$this->_get_datatables_query(['master_produkevi']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
  ////////////////////////////////////////
	// EVI
	  function get_evi($status = '')
	  {
	  	$this->db->join('master_secure', 'secure_id = redeem_userid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->join('master_produkevi', 'produkevi_id = redeem_produkid', 'left');
	  	if ($status != ''){
	  		$this->db->where('redeem_status', $status);
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'redeem_date';
	  			break;
	  		case '2':
	  			$ordering = 'redeem_status';
	  			break;
	  		case '3':
	  			$ordering = 'secure_id';
	  			break;
	  		case '4':
	  			$ordering = 'redeem_produkid';
	  			break;
	  		default:
	  			$ordering = 'redeem_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_redeem', 'master_secure','master_member','master_produkevi']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_evi($status = '')
	  {	
	  	$this->db->join('master_secure', 'secure_id = redeem_userid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->join('master_produkevi', 'produkevi_id = redeem_produkid', 'left');
	  	if ($status != ''){
	  		$this->db->where('redeem_status', $status);
	  	}
	    $this->_get_datatables_query(['master_redeem', 'master_secure','master_member','master_produkevi']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
  ////////////////////////////////////////
	// REPORT I SALDO
	  function get_report_isaldo()
	  {
	  	$this->db->join('master_secure', 'secure_id = isaldo_userid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	$this->db->select('*,(isaldo_masuk-isaldo_keluar) AS total');
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'isaldo_id';
	  			break;
	  		case '1':
	  			$ordering = 'secure_username';
	  			break;
	  		case '2':
	  			$ordering = 'member_nama';
	  			break;
	  		case '3':
	  			$ordering = 'isaldo_masuk';
	  			break;
	  		case '4':
	  			$ordering = 'isaldo_keluar';
	  			break;
	  		case '5':
	  			$ordering = 'total';
	  			break;
	  		default:
	  			$ordering = 'redeem_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_isaldo', 'master_secure','master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_report_isaldo()
	  {	
	  	$this->db->join('master_secure', 'secure_id = isaldo_userid', 'left');
	  	$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	  	
	    $this->_get_datatables_query(['master_isaldo', 'master_secure','master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
  ////////////////////////////////////////
	// WHATSAPP
	  function get_whatsapp($status = '',$date_start = '',$date_end='')
	  {
	  	if ($status != ''){
	  		if ($status == 'terkirim'){
	  			$this->db->where('wa_nomorid !=', '');
	  		}else{
	  			$this->db->where('wa_nomorid', '');
	  		}
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(wa_created) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(wa_created) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'wa_id';
	  			break;
	  		case '1':
	  			$ordering = 'wa_created';
	  			break;
	  		case '2':
	  			$ordering = 'wa_status';
	  			break;
	  		case '3':
	  			$ordering = 'wa_nomer';
	  			break;
	  		case '4':
	  			$ordering = 'wa_text';
	  			break;
	  		case '5':
	  			$ordering = 'wa_id';
	  			break;
	  		default:
	  			$ordering = 'wa_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_wa']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_whatsapp($status = '',$date_start = '',$date_end='')
	  {	
	  	if ($status != ''){
	  		if ($status == 'terkirim'){
	  			$this->db->where('wa_nomorid !=', '');
	  		}else{
	  			$this->db->where('wa_nomorid', '');
	  		}
	  	}
	  	if ($date_start != ''){
	  		$this->db->where('DATE(wa_created) >= ', date('Y-m-d', strtotime($date_start)));
	  	}
	  	if ($date_end != ''){
	  		$this->db->where('DATE(wa_created) <= ', date('Y-m-d', strtotime($date_end)));
	  	}
	  	$this->_get_datatables_query(['master_wa']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
  ////////////////////////////////////////
	// resellerList
	  function get_resellerList($status = '')
	  {
	  	if ($status != ''){
	  		$this->db->where('reseller_status', $status);
	  	}
	  	$this->db->where('reseller_id !=', '1');
	  	
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'reseller_id';
	  			break;
	  		case '1':
	  			$ordering = 'reseller_status';
	  			break;
	  		case '2':
	  			$ordering = 'secure_username';
	  			break;
	  		case '3':
	  			$ordering = 'member_nama';
	  			break;
	  		case '4':
	  			$ordering = 'reseller_created';
	  			break;
	  		case '5':
	  			$ordering = 'reseller_enddate';
	  			break;
	  		case '6':
	  			$ordering = 'sponsor_pin';
	  			break;
	  		default:
	  			$ordering = 'reseller_id';
	  			break;
	  	}
	  	$this->db->join('master_secure as secure_asli', 'secure_asli.secure_id = reseller_user', 'left');
	  	$this->db->join('master_member as member_asli', 'member_asli.member_id = secure_asli.secure_member_id', 'left');
	  	$this->db->join('master_secure as sponsor', 'sponsor.secure_id = reseller_sponsor', 'left');
	  	$this->db->join('master_member as memspon', 'memspon.member_id = sponsor.secure_member_id', 'left');
	  	$this->db->select('*, sponsor.secure_username as sponsor_pin, memspon.member_nama as sponsor_nama,secure_asli.secure_username as secure_username, member_asli.member_nama as member_nama');
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_reseller','master_secure','master_member']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_resellerList($status = '')
	  {	
	  	if ($status != ''){
	  		$this->db->where('reseller_status', $status);
	  	}
	  	$this->db->where('reseller_id !=', '1');
	  	$this->db->join('master_secure as secure_asli', 'secure_asli.secure_id = reseller_user', 'left');
	  	$this->db->join('master_member as member_asli', 'member_asli.member_id = secure_asli.secure_member_id', 'left');
	  	$this->db->join('master_secure as sponsor', 'sponsor.secure_id = reseller_sponsor', 'left');
	  	$this->db->join('master_member as memspon', 'memspon.member_id = sponsor.secure_member_id', 'left');
	  	$this->db->select('*, sponsor.secure_username as sponsor_pin, memspon.member_nama as sponsor_nama,secure_asli.secure_username as secure_username, member_asli.member_nama as member_nama');
	  	$this->_get_datatables_query(['master_reseller','master_secure','master_member']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
}



/* End of file Admintablemodel.php */
/* Location: ./application/models/Admintablemodel.php */
