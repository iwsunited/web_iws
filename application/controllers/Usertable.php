<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Usertable extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('usertablemodel');
	}

  function get_isaldo(){

    $list = $this->usertablemodel->get_isaldo(get('mindate'),get('maxdate'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->withdrawl_date));
      $row[] = humanize($view->withdrawl_status);
      $row[] = $view->withdrawl_for;
      $delimeter = ($view->withdrawl_for != 'TOPUP')? '-':'';
      $warna = ($view->withdrawl_for != 'TOPUP')? 'danger':'success';
      $row[] = '<span class="text-'.$warna.'">'.$delimeter.uang($view->withdrawl_amount).'</span>';

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_isaldo(get('mindate'),get('maxdate')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_isaldo(get('mindate'),get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_bonus_gentit(){

    $list = $this->usertablemodel->get_gentit(get('mindate'),get('maxdate'),get('memberid'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->bonus_name;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      $row[] = uang($view->bonus_amount);

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_gentit(get('mindate'),get('maxdate'),get('memberid')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_gentit(get('mindate'),get('maxdate'),get('memberid')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_bonus_harian(){

    $list = $this->usertablemodel->get_daily_bonus(get('mindate'),get('maxdate'),get('memberid'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->bonus_name;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      $row[] = uang($view->bonus_amount);

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_daily_bonus(get('mindate'),get('maxdate'),get('memberid')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_daily_bonus(get('mindate'),get('maxdate'),get('memberid')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_bonus_harian_old(){

    $list = $this->usertablemodel->get_table_bonus_daily_old(get('mindate'), get('maxdate'));
    $data = array();
    $no = get('start');
    foreach ($list as $field) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $field->nama;
      $row[] = $field->tgl;
      $row[] = uang($field->cash);

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_bonus_daily_old(get('mindate'), get('maxdate')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_bonus_daily_old(get('mindate'), get('maxdate')),
      "data" => $data,
    );
    //output dalam format JSON
    echo json_encode($output);
  } 

  function get_statement_bank(){

    $list = $this->usertablemodel->get_statement_bank(get('mindate'),get('maxdate'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      $row[] = $view->bonus_name.' ('.$view->jml.')';
      $row[] = uang($view->bonus_amount);
      if ($view->bonus_status == 'pending'){
        $status = '<span class="badge badge-dark">'.humanize($view->bonus_status).'</span>';
      }else{
        $status = '<span class="badge badge-success">'.humanize($view->bonus_status).'</span>';
      }
      $row[] = $status;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_statement_bank(get('mindate'),get('maxdate')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_statement_bank(get('mindate'),get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_notifikasi(){

    $list = $this->usertablemodel->get_notifikasi();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = '<input value="'.$view->notif_id.'" type="hidden">';
      
      $status = ($view->notif_statusmember == 'unread')? 'checked' : '';
      $switch = '<div class="material-switch">
                    <input id="notif_view'.$view->notif_id.'" name="notif_view" '.$status.' type="checkbox"/>
                    <label for="notif_view'.$view->notif_id.'" title="'.humanize($view->notif_statusmember).'" data-view="'.$view->notif_statusmember.'" data-id="'.$view->notif_id.'" class="label-success notif_view'.$view->notif_id.'"></label>
                </div>';
      $script = "
        <script>
        $('.notif_view".$view->notif_id."').click(function(event){
          id = $(this).data('id');
          view = $(this).data('view');
          event.preventDefault();
          $.ajax({
            url: '".base_url('userdata/status_view_notif')."' ,
            data: 'submit=true&view=' + view +'&id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table_notif').DataTable().ajax.reload(null, false);  
            }
          }); 
        })  
        </script>
      ";
      
      $row[] = $switch.''.$script;
      $row[] = '<input value="'.strtotime($view->notif_created).'" type="hidden">'.date('d F Y H:i:s', strtotime($view->notif_created));

      $row[] = (strlen($view->notif_text) > 80 )? substr($view->notif_text, 0, 80).'...' : $view->notif_text;
      $edit = '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail" 
          data-href="'.base_url('user/modal/notifikasi?id='.$view->notif_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-window-restore"></i>
        </button>';

      $row[] = $edit;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_notifikasi(),
      "recordsFiltered" => $this->usertablemodel->count_filtered_notifikasi(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_pembelian(){

    $list = $this->usertablemodel->get_pembelian(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = '<input value="'.strtotime($view->sale_date).'" type="hidden">'.date('d F Y H:i:s', strtotime($view->sale_date));
      $row[] = 'Sukses';
      $row[] = $view->sale_orderid;

      $row[] = uang($view->sale_price+$view->sale_ongkir-$view->sale_discount+$view->sale_biayalain);
      $row[] = 'IWS-F'.$view->sale_faktur;
      $edit = '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail" 
          data-href="'.base_url('user/modal/cetak_report?id='.$view->sale_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-print"></i> Cetak
        </button>';

      $row[] = $edit;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_pembelian(get('status')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_pembelian(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  public function warna($status='')
  {
    if ($status != 'open'){
      return '<span class="text-success"><i class="fa fa-lock"></i> '.humanize($status).'</span>';
    }else{
      return '<span class="text-danger"><i class="fa fa-lock-open"></i> '.humanize($status).'</span>';
    }
  }

  function get_tiket(){

    $list = $this->usertablemodel->get_tiket(get('filter_status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $this->warna($view->tiket_status);
      $row[] = $view->tiket_no;
      $row[] = date('d F Y H:i:s', strtotime($view->tiket_created));
      if ($this->session->userdata('type') == 'admin'){ 
        $this->db->where('secure_id', $view->tiket_userid);
        $this->db->join('master_member', 'member_id = secure_member_id', 'left');
        $cek = $this->db->get('master_secure');
        if ($cek->num_rows() == 0){
          $row[] = '';
          $row[] = '';
        }else{
          $user = $cek->row();
          $row[] = $user->secure_username;
          $row[] = $user->member_nama;  
        }
      }
      $row[] = $view->topik_name;
      $row[] = $view->tiket_judul;
      if ($this->session->userdata('type') == 'admin'){
        $explode = explode(', ', $view->karyawan_nama);
        $isi = '';
        foreach (array_count_values($explode) as $key => $value) {
          $isi .= $key.', ';
        }
        $row[] = substr($isi, 0, -2);

        
      }

      $edit = '<a 
          href="?todo=show_detail&detail_id='.$view->tiket_id.'" target="_blank"
          class="btn btn-success">
          <i class="fa fa-eye"></i> Lihat
        </a>';
      

      $row[] = $edit;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_tiket(get('filter_status')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_tiket(get('filter_status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

}

/* End of file  */
/* Location: ./application/controllers/ */