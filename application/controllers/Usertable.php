<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Usertable extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('usertablemodel');
	}

  function get_bonus_harian(){

    $list = $this->usertablemodel->get_daily_bonus(get('mindate'),get('maxdate'));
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
      "recordsTotal" => $this->usertablemodel->count_filtered_daily_bonus(get('mindate'),get('maxdate')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_daily_bonus(get('mindate'),get('maxdate')),
      "data" => $data,
    );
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

    $list = $this->usertablemodel->get_notifikasi(get('mindate'),get('maxdate'));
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
            url: '".site_url('userdata/status_view_notif')."' ,
            data: 'submit=true&view=' + view +'&id=' + id,
            type: 'get',
            success: function(data){
              $('#data_table_notif').DataTable().ajax.reload();  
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
          data-href="'.site_url('user/modal/notifikasi?id='.$view->notif_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-window-restore"></i>
        </button>';

      $row[] = $edit;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_notifikasi(get('mindate'),get('maxdate')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_notifikasi(get('mindate'),get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_pembelian(){

    $list = $this->usertablemodel->get_notifikasi(get('mindate'),get('maxdate'));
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
            url: '".site_url('userdata/status_view_notif')."' ,
            data: 'submit=true&view=' + view +'&id=' + id,
            type: 'get',
            success: function(data){
              $('#data_table_notif').DataTable().ajax.reload();  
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
          data-href="'.site_url('user/modal/notifikasi?id='.$view->notif_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-window-restore"></i>
        </button>';

      $row[] = $edit;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->usertablemodel->count_filtered_notifikasi(get('mindate'),get('maxdate')),
      "recordsFiltered" => $this->usertablemodel->count_filtered_notifikasi(get('mindate'),get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

}

/* End of file  */
/* Location: ./application/controllers/ */