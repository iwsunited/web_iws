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
	// I-SALDO
	  function get_isaldo($datemin = '', $datemax = '')
	  {
	  	$this->db->where('withdrawl_secureid', secureid());
	  	if ($datemin != ''){
	  		$this->db->where('DATE(withdrawl_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(withdrawl_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '0':
	  			$ordering = 'withdrawl_date';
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
	    $this->_get_datatables_query(['master_withdrawl']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_isaldo($datemin = '', $datemax = '')
	  {	
	  	$this->db->where('withdrawl_secureid', secureid());
	  	if ($datemin != ''){
	  		$this->db->where('DATE(withdrawl_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(withdrawl_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	    $this->_get_datatables_query(['master_withdrawl']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////
  
  ////////////////////////////////////////
	// DAILY BONUS
	  function get_gentit($datemin = '', $datemax = '', $id_member='')
	  {
	  	if ($id_member != ''){
	  		$this->db->where('bonus_secureid', $id_member);
	  	}else{
	  		$this->db->where('bonus_secureid', secureid());
	  	}
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_name';
	  			break;
	  		case '2':
	  			$ordering = 'bonus_date';
	  			break;
	  		default:
	  			$ordering = 'bonus_date';
	  			break;
	  	}
	  	$this->db->where('bonus_name !=', 'PASANGAN');
	  	$this->db->where('bonus_name !=', 'SPONSOR');
	  	$this->db->where('bonus_name !=', 'PINDAHAN');
	  	
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_gentit($datemin = '', $datemax = '', $id_member='')
	  {	
	  	if ($id_member != ''){
	  		$this->db->where('bonus_secureid', $id_member);
	  	}else{
	  		$this->db->where('bonus_secureid', secureid());
	  	}
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}

	  	$this->db->where('bonus_name !=', 'PASANGAN');
	  	$this->db->where('bonus_name !=', 'SPONSOR');
	  	$this->db->where('bonus_name !=', 'PINDAHAN');
	  	

	    $this->_get_datatables_query(['master_bonus']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

  ////////////////////////////////////////
	// DAILY BONUS
	  function get_daily_bonus($datemin = '', $datemax = '', $id_member='')
	  {
	  	if ($id_member != ''){
	  		$this->db->where('bonus_secureid', $id_member);
	  	}else{
	  		$this->db->where('bonus_secureid', secureid());
	  	}
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_name';
	  			break;
	  		case '2':
	  			$ordering = 'bonus_date';
	  			break;
	  		default:
	  			$ordering = 'bonus_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_daily_bonus($datemin = '', $datemax = '', $id_member='')
	  {	
	  	if ($id_member != ''){
	  		$this->db->where('bonus_secureid', $id_member);
	  	}else{
	  		$this->db->where('bonus_secureid', secureid());
	  	}
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_name';
	  			break;
	  		case '2':
	  			$ordering = 'bonus_date';
	  			break;
	  		default:
	  			$ordering = 'bonus_date';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// DAILY BONUS OLD
		function get_table_bonus_daily_old($mindate = '', $maxdate = 'today')
	  {
	  	if($mindate != ''){
		   	$this->db->where('date(tgl) >=', date("Y-m-d", strtotime($mindate)) );
			}
			if($maxdate != 'today'){
			  $this->db->where('date(tgl) <=', date("Y-m-d", strtotime($maxdate)) );
			}
	  	$this->db->where('id', secureid());
	    $this->_get_datatables_query(['tb_bonus']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_bonus_daily_old($mindate = '', $maxdate = 'today')
	  {
	  	if($mindate != ''){
		   	$this->db->where('date(tgl) >=', date("Y-m-d", strtotime($mindate)) );
			}
			if($maxdate != 'today'){
			  $this->db->where('date(tgl) <=', date("Y-m-d", strtotime($maxdate)) );
			}
			$this->db->where('id', secureid());
	    $this->_get_datatables_query(['tb_bonus']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
	////////////////////////////////////////
	  
  ////////////////////////////////////////
	// DAILY STATEMENT BANK
	  function get_statement_bank($datemin = '', $datemax = '')
	  {
	  	$this->db->where('bonus_secureid', secureid());
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	  	$this->db->select('count(bonus_name) as jml, sum(bonus_amount) as bonus_amount, bonus_name, bonus_status, bonus_date');
	  	$this->db->group_by('bonus_name');
	  	$this->db->group_by('date(bonus_date)');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_date';
	  			break;
	  		case '2':
	  			$ordering = 'bonus_name';
	  			break;
	  		case '3':
	  			$ordering = 'bonus_amount';
	  			break;
	  		case '4':
	  			$ordering = 'bonus_status';
	  			break;
	  		default:
	  			$ordering = 'bonus_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_statement_bank($datemin = '', $datemax = '')
	  {	
	  	$this->db->where('bonus_secureid', secureid());
	  	if ($datemin != ''){
	  		$this->db->where('DATE(bonus_date) >= ', date('Y-m-d', strtotime($datemin)));
	  	}
	  	if ($datemax != ''){
	  		$this->db->where('DATE(bonus_date) <= ', date('Y-m-d', strtotime($datemax)));
	  	}
	  	$this->db->select('count(bonus_name) as jml, sum(bonus_amount) as bonus_amount, bonus_name, bonus_status, bonus_date');
	  	$this->db->group_by('bonus_name');
	  	$this->db->group_by('date(bonus_date)');
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'bonus_date';
	  			break;
	  		case '2':
	  			$ordering = 'bonus_name';
	  			break;
	  		case '3':
	  			$ordering = 'bonus_amount';
	  			break;
	  		case '4':
	  			$ordering = 'bonus_status';
	  			break;
	  		default:
	  			$ordering = 'bonus_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_bonus']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// NOTIFIKASI
	  function get_notifikasi()
	  {
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'notif_statusmember';
	  			break;
	  		case '2':
	  			$ordering = 'notif_created';
	  			break;
	  		case '3':
	  			$ordering = 'notif_text';
	  			break;
	  		default:
	  			$ordering = 'notif_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->where('notif_secureid', secureid());
	    $this->_get_datatables_query(['master_notif']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_notifikasi()
	  {	
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'notif_statusmember';
	  			break;
	  		case '2':
	  			$ordering = 'notif_created';
	  			break;
	  		case '3':
	  			$ordering = 'notif_text';
	  			break;
	  		default:
	  			$ordering = 'notif_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	  	$this->db->where('notif_secureid', secureid());
	    $this->_get_datatables_query(['master_notif']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// NOTIFIKASI
	  function get_pembelian($status = '')
	  {
	  	$this->db->where('sale_status', $status);
	  	$this->db->where('sale_statuskurir', 'sukses');
	  	$this->db->where('sale_secureid', secureid());
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_date';
	  			break;
	  		case '2':
	  			$ordering = 'sale_status';
	  			break;
	  		case '3':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '5':
	  			$ordering = 'sale_faktur';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_sale']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_pembelian($status = '')
	  {	
	  	$this->db->where('sale_status', $status);
	  	$this->db->where('sale_statuskurir', 'sukses');
	  	$this->db->where('sale_secureid', secureid());
	  	switch ($_GET['order'][0]['column']) {
	  		case '1':
	  			$ordering = 'sale_date';
	  			break;
	  		case '2':
	  			$ordering = 'sale_status';
	  			break;
	  		case '3':
	  			$ordering = 'sale_orderid';
	  			break;
	  		case '5':
	  			$ordering = 'sale_faktur';
	  			break;
	  		default:
	  			$ordering = 'sale_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $this->_get_datatables_query(['master_sale']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

	////////////////////////////////////////
	// TIKET
	  function get_tiket($status = '')
	  {
	  	$this->db->join('master_topik', 'topik_id = tiket_topik', 'left');
	  	if ($this->session->userdata('type') != 'admin'){
	  		$this->db->where('tiket_userid', secureid());
	  		$this->_get_datatables_query(['master_tiket', 'master_topik']);
	  	}else{
	  		$this->db->join('master_chat', 'chat_tiketid = tiket_id', 'left');
	  		$this->db->join('master_karyawan', 'karyawan_id = chat_from', 'left');
	  		if ($status != ''){
	  			$this->db->where('tiket_status', $status);
	  		}
	  		$this->db->select('*');
	  		$this->db->select('GROUP_CONCAT((karyawan_nama) SEPARATOR "," ) as karyawan_nama');
	  		$this->db->group_by('tiket_no');
	  		$this->_get_datatables_query(['master_tiket', 'master_topik','master_karyawan']);
	  	}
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
	  			$ordering = 'tiket_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    if($_GET['length'] != -1)
	    $this->db->limit($_GET['length'], $_GET['start']);
	    $query = $this->db->get();
	    return $query->result();
	  }

	  function count_filtered_tiket($status = '')
	  {	
	  	$this->db->join('master_topik', 'topik_id = tiket_topik', 'left');
	  	if ($this->session->userdata('type') != 'admin'){
	  		$this->db->where('tiket_userid', secureid());
	  		$this->_get_datatables_query(['master_tiket', 'master_topik']);
	  	}else{
	  		$this->db->join('master_chat', 'chat_tiketid = tiket_id', 'left');
	  		$this->db->join('master_karyawan', 'karyawan_id = chat_from', 'left');
	  		if ($status != ''){
	  			$this->db->where('tiket_status', $status);
	  		}
	  		$this->db->select('*');
	  		$this->db->select('GROUP_CONCAT((karyawan_nama) SEPARATOR "," ) as karyawan_nama');
	  		$this->db->group_by('tiket_no');
	  		$this->_get_datatables_query(['master_tiket', 'master_topik','master_karyawan']);
	  	}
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
	  			$ordering = 'tiket_id';
	  			break;
	  	}
	  	$this->db->order_by($ordering, $_GET['order'][0]['dir']);
	    $query = $this->db->get();
	    return $query->num_rows();
	  }
  ////////////////////////////////////////

}

/* End of file  */
/* Location: ./application/models/ */