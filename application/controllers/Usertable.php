<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Usertable extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('usertablemodel');
	}

	function shop_histori(){

    $list = $this->usertablemodel->get_shop_histori();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->sale_orderid;
      $row[] = date('d F Y H:i:s', strtotime($view->sale_date));
      if ($view->sale_pengiriman == 'kirim'){
      	$alamat = json_decode($view->sale_datamember)->member_alamat;
      }
      $row[] = ($view->sale_pengiriman == 'ambil')? 'AMBIL DI KANTOR' : $alamat;
      $row[] = uang($view->sale_price - $view->sale_discount);
      $row[] = $view->sale_orderid;

      
      $check = '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Konfirmasi Pembayaran" 
          data-href="'.site_url('user/modal/konfirmasi_pembayaran?id='.$view->sale_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>';
      $row[] = $check;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_shop_histori(),
      "recordsFiltered" => $this->usertablemodel->count_all_shop_histori(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

}

/* End of file  */
/* Location: ./application/controllers/ */