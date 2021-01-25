<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admintable extends CI_Controller {
	public $allow_edit = true;
  public $allow_update = true;
  public $allow_create = true;
  public $allow_delete = true;
	public function __construct()
	{
		parent::__construct();
		$this->load->model('admintablemodel');
    
	}

  function all_hakakses(){

    $list = $this->admintablemodel->get_hakakses();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      
      $status = ($view->access_status == 'T')? 'checked' : '';
      $switch = '<div class="material-switch">
                    <input id="access_view'.$view->access_id.'" name="access_view" '.$status.' type="checkbox"/>
                    <label for="access_view'.$view->access_id.'" title="'.humanize($view->access_status).'" data-status="'.$view->access_status.'" data-id="'.$view->access_id.'" class="label-success access_view'.$view->access_id.'"></label>
                </div>';
      
      $script = "
        <script>
        $('.access_view".$view->access_id."').click(function(event){
          id = $(this).data('id');
          status = $(this).data('status');
          event.preventDefault();
          $.ajax({
            url: '".site_url('admindata/update_status')."' ,
            data: 'table=access&status=' + status +'&id=' + id,
            type: 'get',
            success: function(data){
              $('#data_table').DataTable().ajax.reload();
            }
          }); 
        })  
        </script>
      ";

      $this->allow_update = $this->accessmodel->CheckHakAccess('update');
      $script = ($this->allow_update)? $script : '';
      $switch = ($this->allow_update)? $switch : $view->access_status;
      $row[] = $no;
      $row[] = $switch.$script;
      $row[] = $view->access_name;
      $row[] = date('d F Y H:i:s', strtotime($view->access_created));
      $row[] = date('d F Y H:i:s', strtotime($view->access_updated));
      
      $this->allow_delete = $this->accessmodel->CheckHakAccess('delete');
      $hapus = ($this->allow_delete)? '<a href="javascript:void(0);" onclick="hapus_data('.$view->access_id.', \'access\' )" title="Hapus" class="btn btn-danger btn-sm ml-1" data-id="'.$view->access_id.'"><i class="fas fa-trash"></i></a>' : '';

      $this->allow_update = $this->accessmodel->CheckHakAccess('update');
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Edit Hak Akses" 
          data-href="'.site_url('adminmodal/hakakses?id='.$view->access_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';
      $row[] = $edit.' '.$hapus;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_hakakses(),
      "recordsFiltered" => $this->admintablemodel->count_filtered_hakakses(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function all_pin(){

    $list = $this->admintablemodel->get_pin(get('filter_pin'), get('filter_paket') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->paket_nama;
      $row[] = $view->pin_id;
      $row[] = $view->pin_serial;
      $row[] = $view->pin_jenis;

      $row[] = date('d F Y H:i:s', strtotime($view->pin_created));
      
      $this->allow_delete = $this->accessmodel->CheckHakAccess('delete');

      $this->allow_update = $this->accessmodel->CheckHakAccess('update');
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Edit Hak Akses" 
          data-href="'.site_url('adminmodal/hakakses?id='.$view->pin_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';
      $row[] = $edit;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_pin(get('filter_pin'), get('filter_paket') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_pin(get('filter_pin'), get('filter_paket') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function userlist(){

    $list = $this->admintablemodel->get_member(get('filter_pin'), get('filter_nama') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      if ($view->secure_sponsor != 0){
        $sponsor = userdata(['secure_id' => $view->secure_sponsor]);
        $secure_username = $sponsor->secure_username;
        $member_nama = $sponsor->member_nama;
      }else{
        $secure_username = 'SYSTEM';
        $member_nama = 'SYSTEM';
      }
      $row[] = $secure_username.' <br>'.$member_nama;
      $row[] = number_format($view->bv_amount, 0, ',','.');

      $row[] = date('d F Y H:i:s', strtotime($view->secure_created));
      
      $edit = '<a href="'.base_url('adminpage/edit_user/'.$view->secure_id).'" target="_blank" title="Edit Profil" class="btn btn-warning btn-sm" ><i class="fas fa-edit"></i></a>';
      $jaringan = '<a href="'.base_url('networktree/'.$view->secure_id).'" target="_blank" title="Lihat Jaringan" class="btn btn-info btn-sm" ><i class="fas fa-sitemap"></i></a>';
      $row[] = $edit.' '.$jaringan;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member(get('filter_pin'), get('filter_nama') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member(get('filter_pin'), get('filter_nama') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function data_sale(){

    $list = $this->admintablemodel->get_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->sale_orderid;
      $row[] = date('d F Y H:i:s', strtotime($view->sale_date));
      $row[] = $view->member_nama.' ('.$view->secure_username.')';
      $sale_price = $view->sale_price;
      $sale_ongkir = $view->sale_ongkir;
      $sale_discount = $view->sale_discount;
      $sale_biayalain = $view->sale_biayalain;
      $row[] = uang($sale_price + $sale_ongkir + $sale_biayalain - $sale_discount);
      $row[] = strtoupper(humanize($view->sale_status));
      $row[] = humanize($view->sale_method);
      $row[] = ($view->sale_pengiriman == 'ambil')? 'Diambil' : 'Dikirim';
      
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail Pembelian" 
          data-href="'.site_url('adminmodal/detailpembelian?id='.$view->sale_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-info"></i>
        </button>' : '';
      $row[] = $edit;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') ),
      "data" => $data,
    );
    echo json_encode($output);
  } 

}

/* End of file  */
/* Location: ./application/controllers/ */