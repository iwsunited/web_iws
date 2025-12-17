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
            url: '".base_url('admindata/update_status')."' ,
            data: 'table=access&status=' + status +'&id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table').DataTable().ajax.reload(null, false);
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
          data-href="'.base_url('adminmodal/hakakses?id='.$view->access_id).'" 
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
          data-href="'.base_url('adminmodal/hakakses?id='.$view->pin_id).'" 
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

    $list = $this->admintablemodel->get_member(get('filter_pin'), get('filter_nama'), get('filter_aktif'), get('filter_passed') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $cek_pass = $this->bvmodel->cek_passed($view->secure_id);
      $badge = ($cek_pass)? 'mdi mdi-bookmark-check-outline' : '';
      $row[] = '<span style="display:none">'.$view->secure_id.'</span>'.$view->secure_username.' <i class="'.$badge.' text-info" title="Bonus Passed"></i>';
      $row[] = $view->member_nama;
      if (($view->secure_sponsor != 0) || ($view->secure_upline != 0)){
        $sponsor = userdata(['secure_id' => $view->secure_sponsor]);
        $secure_username = $sponsor->secure_username;
        $member_nama = $sponsor->member_nama;
      }else{
        $secure_username = 'SYSTEM';
        $member_nama = 'SYSTEM';
      }
      $row[] = $secure_username.' <br>'.$member_nama;
      $get_bv = $this->db->get_where('master_bv', ['bv_userid' => $view->secure_id]);
      $cek_dulu = ($get_bv->num_rows() == 0)? '0' : $get_bv->row()->bv_amount;
      $row[] = angka($cek_dulu);
      $isaldo = $this->isaldomodel->getSaldo($view->secure_id);

      $row[] = uang($isaldo);
      $cek_dulu2 = ($get_bv->num_rows() == 0)? '0' : $get_bv->row()->bv_rsp;
      $row[] = rsp($cek_dulu2);
      $this->db->where('bvjaringan_userid', $view->secure_id);
      $bv_jaringan = $this->db->get('master_bvjaringan');
      $kiri = $knan = 0;
      if ($bv_jaringan->num_rows() != 0){
        $thebv = $bv_jaringan->row();
        $kiri = $thebv->bvjaringan_left;
        $knan = $thebv->bvjaringan_right;
      }
      $row[] = number_format($kiri, 0, ',','.');
      $row[] = number_format($knan, 0, ',','.');

      $row[] = '<span style="display:none;">'.strtotime($view->secure_created).'</span>'.date('d F Y H:i:s', strtotime($view->secure_created));
      $row[] = '<span style="display:none;">'.strtotime($view->secure_last_login).'</span>'.date('d F Y H:i:s', strtotime($view->secure_last_login));
      
      $edit = '<a href="'.base_url('adminpage/edit_user/'.$view->secure_id).'" target="_blank" title="Edit Profil" class="btn btn-warning btn-sm" ><i class="mdi mdi-account-edit"></i></a>';
      $jaringan = '<a href="'.base_url('networktree/'.$view->secure_id).'" target="_blank" title="Lihat Jaringan" class="btn btn-info btn-sm" ><i class="mdi mdi-sitemap"></i></a>';

      $coba_notif = "<button title='Check Bonus' type='button' data-toggle='modal' data-title='Lihat Bonus' data-href='".base_url('adminmodal/lihat_bonus?id=').$view->secure_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'> <i class='mdi mdi-briefcase-check'></i></button>";

      if ($view->secure_status == 'pasif'){
        $blokir = '<a href="javascript:void(0);" onclick="blokir_sementara('.$view->secure_id.', \''.$view->secure_username.'\',\'unblack\')" title="Hilangkan Blokir Sementara" class="btn btn-warning btn-sm " data-id="'.$view->secure_id.'"><i class="mdi mdi-account-circle-outline"></i></a>';
      }else{
        $blokir = '<a href="javascript:void(0);" onclick="blokir_sementara('.$view->secure_id.', \''.$view->secure_username.'\')" title="Blokir Sementara" class="btn btn-default btn-sm " data-id="'.$view->secure_id.'"><i class="mdi mdi-window-close"></i></a>';
      }

      if ($view->secure_access == '99'){
        $hapus = '<a href="javascript:void(0);" onclick="blacklist('.$view->secure_id.', \''.$view->secure_username.'\',\'unblack\')" title="Hilangkan Blacklist" class="btn btn-success btn-sm " data-id="'.$view->secure_id.'"><i class="mdi mdi-account-check"></i></a>';
      }else{
        $hapus = '<a href="javascript:void(0);" onclick="blacklist('.$view->secure_id.', \''.$view->secure_username.'\')" title="Blacklist" class="btn btn-danger btn-sm " data-id="'.$view->secure_id.'"><i class="mdi mdi-account-remove"></i></a>';
      }

      $rjaringan = "<button title='Report Jaringan' type='button' data-toggle='modal' data-title='Report Jaringan' data-href='".base_url('adminmodal/report_jaringan?pin=').$view->secure_id."' class='btn btn-sm btn-dark' data-target='#ajax-modal'> <i class='mdi mdi-network'></i></button>";	

      $hapus_pin = "<button class='btn btn-sm bg-purple text-white reset_pin' data-id='".$view->secure_id."'> <i class='mdi mdi-lock-open-remove-outline'></i></button>"; 
      $hapus_pin .= "<script>$('.reset_pin').click(function(event){
            user = $(this).data('id');
            from_admin = 'true';
            $('body').loading();
            event.preventDefault();
            $.ajax({
              url: '".base_url('isaldodata/reset_pin')."' ,
              data: {user,from_admin},
              type: 'post',
              dataType: 'json',
              success: function(data){
                Swal.fire({
                  position: 'top-end',
                  icon: 'success',
                  title: 'PIN Sukses Reset',
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
                $('body').loading('stop');
              }
            }); 
          })</script>";
      $cek_sponsorisasi = "<button title='Garis Sponsor' type='button' data-toggle='modal' data-title='Garis Sponsor' data-href='".base_url('adminmodal/report_sponsor?id=').$view->secure_id."' class='btn btn-sm btn-light' data-target='#ajax-modal'> <i class='mdi mdi-account-network'></i></button>"; 

      $row[] = $edit.''.$jaringan.''.$cek_sponsorisasi.''.$rjaringan.''.$coba_notif.''.$blokir.''.$hapus_pin.''.$hapus;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member(get('filter_pin'), get('filter_nama'), get('filter_aktif'), get('filter_passed') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member(get('filter_pin'), get('filter_nama'), get('filter_aktif'), get('filter_passed') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function user_reg(){

    $list = $this->admintablemodel->get_member_reg(get('filter_pin'), get('filter_nama') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->register_statuspembayaran);
      $row[] = $view->secure_username.' <br>'.$view->member_nama;

      $upline = userdata(['secure_id' => $view->register_upline]);
      $secure_username = $upline->secure_username;
      $member_nama = $upline->member_nama;
      
      $row[] = $secure_username.' <br>'.$member_nama;
      $row[] = date('d F Y H:i:s', strtotime($view->register_created));

      $row[] = date('d F Y H:i:s', strtotime($view->register_end));
      
      // $edit = '<a href="'.base_url('adminpage/edit_user/'.$view->secure_id).'" target="_blank" title="Edit Profil" class="btn btn-warning btn-sm" ><i class="fas fa-edit"></i></a>';
      $jaringan = '<a href="'.base_url('networktree/'.$view->register_upline).'" target="_blank" title="Lihat Jaringan" class="btn btn-info btn-sm" ><i class="fas fa-sitemap"></i></a>';
      // $row[] = $edit.' '.$jaringan;
      $row[] = $jaringan;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member_reg(get('filter_pin'), get('filter_nama') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member_reg(get('filter_pin'), get('filter_nama') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function user_rekening(){

    $list = $this->admintablemodel->get_member_rek(get('filter_pin'), get('filter_nama'), get('status') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->rekening_status);
      $row[] = date('d F Y H:i:s', strtotime($view->rekening_created));
      $row[] = $view->secure_username.'<br>'.$view->member_nama;
      $nama_bank2 = '';
      $nama_bank = '';
      if (($view->rekening_bank != '') && ($view->rekening_bank != '0') && ($view->rekening_bank != '-')){
        $nama_bank = $this->db->get_where('master_bank', ['bank_id' => $view->rekening_bank])->row()->bank_nama;
      }
      if (($view->rekening_bank_old != '') && ($view->rekening_bank_old != '0') && ($view->rekening_bank_old != '-')){
        $nama_bank2 = $this->db->get_where('master_bank', ['bank_id' => $view->rekening_bank_old])->row()->bank_nama;
      }
      $row[] = 'Bank Lama : '.$nama_bank2.'<br>Bank Baru :'.$nama_bank;
      $row[] = 'Nama Lama : '.$view->rekening_name_old.'<br>Nama Baru : '.$view->rekening_name;
      $row[] = 'Nomor Lama : '.$view->rekening_nomer_old.'<br>Nomor Baru : '.$view->rekening_nomer;
      
      $histori = '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Histori Perubahan Rekening" 
          data-href="'.base_url('adminmodal/historirekening?id='.$view->rekening_userid).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-history"></i>
        </button>';
      $lihat = '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Cek Perubahan Rekening" 
          data-href="'.base_url('adminmodal/ubahrekening?id='.$view->rekening_id).'" 
          class="btn btn-sm btn-warning ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>';
        $btn = ($view->rekening_status == 'validasi')? $lihat : '';
      $row[] = $histori.' '.$btn;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member_rek(get('filter_pin'), get('filter_nama'), get('status') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member_rek(get('filter_pin'), get('filter_nama'), get('status') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function data_sale(){

    $list = $this->admintablemodel->get_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran'),get('shop_type') );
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

      if ($view->sale_discount != 0){
        $this->db->where('voucher_code', $view->sale_voucher);
        $this->db->where('voucher_status', 'T');
        $voucher = $this->db->get('master_voucher');
        if ($voucher->num_rows() > 0){
          $vouchers = $voucher->row();
          if ($vouchers->voucher_type == 'free_ongkir'){
            $hasil_ongkirx = $sale_ongkir - $view->sale_discount;
            $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
          }else if ($vouchers->voucher_type == 'minus_sale'){
            $sale_price = $sale_price - $view->sale_discount;
          }
        }
      }

      $uang = $sale_price+$sale_ongkir+$sale_biayalain;

      $row[] = uang($uang);
      $row[] = strtoupper(humanize($view->sale_status));
      if ($view->sale_payment == ''){
        $bank = 'BCA';
      }else{
        $bank = $view->payment_name;
      }
      $pembayaran = humanize($view->sale_method)." (".$bank.')';
      $row[] = $pembayaran;
      $pengiriman = ($view->sale_pengiriman == 'ambil')? 'Diambil' : 'Dikirim';
      if ($pengiriman == 'Dikirim'){
        $pengiriman .= ' (';
        $kurir = json_decode($view->sale_datapengiriman);
        $pengiriman .= strtoupper($kurir->kirim_kurir);
        $pengiriman .= ')';
      }
      $row[] = $pengiriman;

      $isi_produk = '';
      foreach (json_decode($view->sale_datapembelian) as $key => $value) {
        $isi_produk .= $value->name.' ('.$value->qty.')<br>';
      }
      $row[] = $isi_produk;
      $row[] = humanize($view->sale_type);
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail Pembelian" 
          data-href="'.base_url('adminmodal/detailpembelian?id='.$view->sale_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-info"></i>
        </button>' : '';
      $row[] = $edit;
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran'),get('shop_type') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran'),get('shop_type') ),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function data_sale_apparel(){

    $list = $this->admintablemodel->get_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $row = array();
      foreach (json_decode($view->sale_datapembelian) as $pembelian) {
        if ($pembelian->id == 4){
          $no++;
          $row[] = $no;
          $row[] = $view->sale_orderid;
          $row[] = date('d F Y H:i:s', strtotime($view->sale_date));
          $row[] = $view->member_nama.' ('.$view->secure_username.')';
          $sale_price = $view->sale_price;
          $sale_ongkir = $view->sale_ongkir;
          $sale_discount = $view->sale_discount;
          $sale_biayalain = $view->sale_biayalain;
          if ($view->sale_discount != 0){
            $this->db->where('voucher_code', $view->sale_voucher);
            $this->db->where('voucher_status', 'T');
            $voucher = $this->db->get('master_voucher')->row();
            if ($voucher->voucher_type == 'free_ongkir'){
              $hasil_ongkirx = $sale_ongkir - $view->sale_discount;
              $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
            }else if ($voucher->voucher_type == 'minus_sale'){
              $sale_price = $sale_price - $view->sale_discount;
            }
          }

          $uang = $sale_price+$sale_ongkir+$sale_biayalain;
          $row[] = uang($uang);
          $row[] = strtoupper(humanize($view->sale_status));
          $row[] = humanize($view->sale_method);
          $row[] = ($view->sale_pengiriman == 'ambil')? 'Diambil' : 'Dikirim';
          
          $edit = ($this->allow_update)? '<button 
              type="button" 
              data-toggle="modal" 
              data-title="Lihat Detail Pembelian" 
              data-href="'.base_url('adminmodal/detailpembelian?id='.$view->sale_id).'" 
              class="btn btn-sm btn-info ml-1" 
              data-target="#ajax-modal">
              <i class="fa fa-info"></i>
            </button>' : '';
          $row[] = $edit;
        }
      }
      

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

  function get_bonus(){

    $list = $this->admintablemodel->get_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $hasil_potongan = $view->bonus_amounts;
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Month')) ){
        $hasil_potongan -= (0.05 * $hasil_potongan);
      }
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Year')) ){
        $hasil_potongan -= (0.1 * $hasil_potongan);
      }
      if (($view->member_bank > 1) || ($view->member_bank == '')){
        $hasil_potongan -= 7500;
      }

      $row[] = '<input value="'.date('Y-m-d', strtotime($view->bonus_date)).'|'.$view->bonus_secureid.'|'.$hasil_potongan.'" type="hidden"> ';
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      $explode = explode(', ', $view->bonus_name);
      $isi = '';
      $content = '';
      foreach (array_count_values($explode) as $key => $value) {
        $isi .= $key.' ('.$value.') <br>';
        $content = $key;
      }
      $det = $isi;
      if ($view->bonus_affiliate != ''){
        json_decode($view->bonus_affiliate);
        if (json_last_error() === JSON_ERROR_NONE){
          $det = $content.' <a href="javascript:void(0)" data-toggle="modal" 
          data-title="Info Detail Pindahan Bonus" 
          data-href="'.base_url('adminmodal/cek_detail_bonus?data='.$view->bonus_id).'" 
          data-target="#ajax-modal" title="Cek Info"><i class="fa fa-info-circle"></i></a>';
        }
      }
      $row[] = $det;
      
      $row[] = uang($hasil_potongan);
      $row[] = $view->bank_nama.'<br>'.$view->member_nama_rekening.'<br>'.$view->member_no_rekening;
      $row[] = humanize($view->bonus_status);
      $transfer = '';
      $kirim_notif = '';
      $transfer2 = '';
      if ($view->bonus_status == 'antri'){
        $transfer = '<button 
            type="button" 
            data-mode="terkirim"
            data-bank="bca"
            data-nominal="0"
            data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
            data-user="'.$view->bonus_secureid.'"
            class="btn btn-sm btn-info ml-1 transfer'.$no.'">Transfer</button>';
        $kirim_notif = '';
        if ( $this->session->userdata('hak_access') == '1' ){
          $kirim_notif = '<button
            type="button" 
            data-mode="arsip" 
            class="btn btn-sm btn-danger ml-1 kirim_notif'.$no.'" >
            Kirim Notif
          </button>';
          if ($view->bank_id == 1){
            $transfer2 = '<button 
              type="button" 
              data-mode="transferbca"
              data-bank="bca"
              data-nominal="'.$hasil_potongan.'"
              data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
              data-user="'.$view->bonus_secureid.'"
              class="btn btn-sm btn-warning ml-1 transfer'.$no.'">Online Transfer</button>';
          }else{
            $transfer2 = '<button 
              type="button" 
              data-mode="transferbca"
              data-bank="'.$view->bank_nama.'"
              data-nominal="'.$hasil_potongan.'"
              data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
              data-user="'.$view->bonus_secureid.'"
              class="btn btn-sm btn-warning ml-1 transfer'.$no.'">Online Transfer Dari BCA</button>';
          }
        }
      }else if ($view->bonus_status == 'arsip'){
        $transfer = '<button 
            type="button" 
            data-mode="antri"
            data-bank=""
            data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
            data-user="'.$view->bonus_secureid.'"
            class="btn btn-sm btn-primary ml-1 transfer'.$no.'">Antrikan</button>';
            if ( $this->session->userdata('hak_access') == '1' ){
              $kirim_notif = '<button
                  type="button"  
                  data-mode="arsip"
                  class="btn btn-sm btn-danger ml-1 kirim_notif'.$no.'" >
                  Kirim Notif
                </button>';
              }
      }
      
      
      $script = "
          <script>
          $('.transfer".$no."').click(function(event){
            user = $(this).data('user');
            tgl = $(this).data('tgl');
            mode = $(this).data('mode');
            bank = $(this).data('bank');
            nominal = $(this).data('nominal');

            $('body').loading();
            status = $(this).data('status');
            event.preventDefault();
            $.ajax({
              url: '".base_url('admindata/transfer_bonus')."' ,
              data: {tgl,user,mode,bank,nominal},
              type: 'post',
              dataType: 'json',
              success: function(data){
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
                $('body').loading('stop');
              }
            }); 
          })  
          $('.kirim_notif".$no."').click(function(event){
            id = $(this).data('id');
            $('body').loading();
            status = $(this).data('status');
            event.preventDefault();
            $.ajax({
              url: '".base_url('admindata/kirim_notif')."' ,
              data: {secure_id:".$view->bonus_secureid."},
              type: 'get',
              dataType: 'json',
              success: function(data){
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
                $('body').loading('stop');
              }
            }); 
          })   
          </script>
        ";
      $row[] = '<center><div class="btn-group btn-group-sm" role="group">'.$transfer.''.$kirim_notif."".$transfer2.' </div></center>'.$script;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), get('status'), get('bank')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), get('status'), get('bank')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_bonus_bni(){

    $list = $this->admintablemodel->get_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'),'khusus_bni');
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = '<input value="'.date('Y-m-d', strtotime($view->bonus_date)).'|'.$view->bonus_secureid.'" type="hidden">';
      $row[] = $view->secure_username;
      $keterangan_tambahan = '';
      $cek_saldo = $this->db->get_where('master_saldo', ['saldo_secureid' => $view->bonus_secureid]);
      if ($cek_saldo->num_rows() > 0){
        $saldo_member = $cek_saldo->row();
        if ($saldo_member->saldo_keluar > $saldo_member->saldo_masuk){
          $hutang = ($saldo_member->saldo_keluar - $saldo_member->saldo_masuk);
          $keterangan_tambahan = "\n <span class='text-danger'>(Member Ini Punya Hutang = ".uang($hutang).", mohon konfirmasi dahulu ke Pak Menejer)</span>";
        }
      }
      $row[] = $view->member_nama.$keterangan_tambahan;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      $explode = explode(', ', $view->bonus_name);
      $isi = '';
      foreach (array_count_values($explode) as $key => $value) {
        $isi .= $key.' ('.$value.') <br>';
      }
      $row[] = $isi;
      $hasil_potongan = $view->bonus_amounts;
      
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Month')) ){
        $hasil_potongan -= (0.05 * $hasil_potongan);
      }
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Year')) ){
        $hasil_potongan -= (0.1 * $hasil_potongan);
      }
      if (($view->member_bank > 1) || ($view->member_bank == '')){
        $hasil_potongan -= 7500;
      }

      $row[] = uang($hasil_potongan);
      $row[] = $view->bank_nama.'<br>'.$view->member_nama_rekening.'<br>'.$view->member_no_rekening;
      $row[] = humanize($view->bonus_status);
      $transfer = '';
      $kirim_notif = '';
      if ($view->bonus_status == 'antri'){
        $transfer = '<button 
            type="button" 
            data-mode="terkirim"
            data-nominal="'.$hasil_potongan.'"
            data-bank="bni"
            data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
            data-user="'.$view->bonus_secureid.'"
            class="btn btn-sm btn-info ml-1 transfer'.$no.'">Transfer</button>';
        if ( $this->session->userdata('hak_access') == '1' ){
          // if (($view->bank_id != '1') && ($view->bank_id != '2')){
          if (($view->bank_id != '1')){
            $transfer .= '<button 
                type="button" 
                data-mode="transferbni";
                data-nominal="'.$hasil_potongan.'"
                data-bank="bni";
                data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
                data-user="'.$view->bonus_secureid.'"
                class="btn btn-sm btn-warning ml-1 transfer'.$no.'">KIRIM BONUS BNI</button>';
          }
        }
        $kirim_notif = '<a
            type="button"  
            href="javascript:void(0)" 
            class="btn btn-sm btn-danger ml-1 kirim_notif'.$no.'" >
            Kirim Notif
          </a>';
      }else if ($view->bonus_status == 'arsip'){
        $transfer = '<button 
            type="button" 
            data-mode="antri"
            data-bank=""
            data-nominal=""
            data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
            data-user="'.$view->bonus_secureid.'"
            class="btn btn-sm btn-primary ml-1 transfer'.$no.'">Antrikan</button>';
        $kirim_notif = '<a
            type="button"  
            href="javascript:void(0)" 
            class="btn btn-sm btn-danger ml-1 kirim_notif'.$no.'" >
            Kirim Notif
          </a>';
      }
      // else if ($view->bonus_status == 'terkirim'){
      //   $transfer = '<button 
      //       type="button" 
      //       data-mode="antriulang"
      //       data-bank=""
      //       data-nominal=""
      //       data-tgl="'.date('Y-m-d', strtotime($view->bonus_date)).'"
      //       data-user="'.$view->bonus_secureid.'"
      //       class="btn btn-sm btn-primary ml-1 transfer'.$no.'">Kembalikan ke Antri</button>';
      // }
      
      
      $script = "
          <script>
          $('.transfer".$no."').click(function(event){
            $(this).prop('disabled' , true);
            user = $(this).data('user');
            tgl = $(this).data('tgl');
            mode = $(this).data('mode');
            bank = $(this).data('bank');
            nominal = $(this).data('nominal');
            $('body').loading();
            status = $(this).data('status');
            event.preventDefault();
            $.ajax({
              url: '".base_url('admindata/transfer_bonus')."' ,
              data: {tgl,user,mode,bank,nominal},
              type: 'post',
              dataType: 'json',
              success: function(data){
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                  $(this).prop('disabled' , false);
                })
                $('body').loading('stop');
              }
            }); 
          })   
          $('.kirim_notif".$no."').click(function(event){
            id = $(this).data('id');
            $('body').loading();
            status = $(this).data('status');
            event.preventDefault();
            $.ajax({
              url: '".base_url('admindata/kirim_notif')."' ,
              data: {secure_id:".$view->bonus_secureid."},
              type: 'get',
              dataType: 'json',
              success: function(data){
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
                $('body').loading('stop');
              }
            }); 
          })  
          </script>
        ";
      $row[] = '<center>'.$transfer.' '.$kirim_notif.' </center>'.$script;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'),'khusus_bni'),
      "recordsFiltered" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'),'khusus_bni'),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_bonus_bri(){

    $list = $this->admintablemodel->get_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'),'khusus_bri');
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = 'P';
      $row[] = date('Y').'IWS';
      $row[] = 'INDONESIA_WS';
      $row[] = 'IFT_BULK';
      $row[] = date('d/m/Y').'&nbsp;';
      $row[] = 'IDR';
      $hasil_potongan = $view->bonus_amounts;
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Month')) ){
        $hasil_potongan -= (0.05 * $hasil_potongan);
      }
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Year')) ){
        $hasil_potongan -= (0.1 * $hasil_potongan);
      }
      if (($view->member_bank > 1) || ($view->member_bank == '')){
        $hasil_potongan -= 7500;
      }
      $row[] = $hasil_potongan.'&nbsp;';
      $keterangan_tambahan = '';
      $cek_saldo = $this->db->get_where('master_saldo', ['saldo_secureid' => $view->bonus_secureid]);
      if ($cek_saldo->num_rows() > 0){
        $saldo_member = $cek_saldo->row();
        if ($saldo_member->saldo_keluar > $saldo_member->saldo_masuk){
          $hutang = ($saldo_member->saldo_keluar - $saldo_member->saldo_masuk);
          $keterangan_tambahan = "\n <span class='text-danger'>(Member Ini Punya Hutang = ".uang($hutang).", mohon konfirmasi dahulu ke Pak Menejer)</span>";
        }
      }
      $row[] = $view->secure_username.$keterangan_tambahan;
      $row[] = '';
      $row[] = 'our';
      $row[] = '003301004228306&nbsp;';
      $row[] = "INDONESIA WIJAYA SEJAHTERA";
      $row[] = $view->member_no_rekening.'&nbsp;';
      $row[] = strtoupper($view->member_nama_rekening);
      $row[] = "MALANG";
      $row[] = "";
      $row[] = "ID";
      $row[] = "0002&nbsp;";
      $row[] = "";
      $row[] = "";
      $row[] = "";
      $row[] = "";
      $row[] = "";
      $row[] = "";
      $row[] = "";

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'),'khusus_bri'),
      "recordsFiltered" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), get('status'), get('bank'),'khusus_bri'),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function sale_pengiriman(){

    $list = $this->admintablemodel->get_pengiriman(get('status_kurir'), get('pin'), get('nama'),get('sale_type'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->sale_statuskurir);
      $row[] = $view->sale_orderid;
      $row[] = date('d F Y H:i:s', strtotime($view->sale_date));
      $row[] = $view->member_nama.' ('.$view->secure_username.')';
      $sale_price = $view->sale_price;
      $sale_ongkir = $view->sale_ongkir;
      $sale_discount = $view->sale_discount;
      $sale_biayalain = $view->sale_biayalain;
      if ($view->sale_discount != 0){
        $this->db->where('voucher_code', $view->sale_voucher);
        $this->db->where('voucher_status', 'T');
        $vouchers = $this->db->get('master_voucher');
        if ($vouchers->num_rows() > 0){
          $voucher = $vouchers->row();
          if ($voucher->voucher_type == 'free_ongkir'){
            $hasil_ongkirx = $sale_ongkir - $view->sale_discount;
            $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
          }else if ($voucher->voucher_type == 'minus_sale'){
            $sale_price = $sale_price - $view->sale_discount;
          }
        }
      }

      $uang = $sale_price+$sale_ongkir+$sale_biayalain;
      $row[] = uang($uang);
      $kurir = json_decode($view->sale_datapengiriman);
      $out_kurir = '<center>'.strtoupper($kurir->kirim_kurir).' - '.$kurir->kirim_service.' ';
      if ($view->sale_realkurir != ''){
        $realkurir = json_decode($view->sale_realkurir);
        $out_kurir .= '<br>'.strtoupper($realkurir->kirim_kurir).' - '.$realkurir->kirim_service.' ';
      }
      $out_kurir .= '<br>'.$view->sale_resi;
      $isi_produk = '';
      foreach (json_decode($view->sale_datapembelian) as $key => $value) {
        $isi_produk .= $value->name.' ('.$value->qty.')<br>';
      }
      $row[] = $isi_produk;
      $row[] = $out_kurir.'</center>';
      if ($view->sale_statuskurir == 'cetak'){
        $button = "<center><button title='LIHAT' type='button' data-toggle='modal' data-title='Cetak BASTP' data-href='".base_url('adminmodal/detailpembelian?view=bastp&id=').$view->sale_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-eye'></i> Detail</button>";
        if (strtolower(json_decode($view->sale_datapengiriman)->kirim_kurir) == 'iws'){
          if ($view->sale_realkurir == ''){
            $button .= "<button title='PINDAH KURIR' type='button' data-toggle='modal' data-modalsize='modal-sm' data-title='Pindah Kurir'  data-href='".base_url('adminmodal/pindahkurir?&id=').$view->sale_id."' class='btn btn-sm btn-dark' data-target='#ajax-modal'><i class='mdi mdi-bus'></i></button>";
          }else{
            $button .= "<button title='CETAK' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman?create_pengambilan=true&id=').$view->sale_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button>";
          }
        }else{
          $button .= "<button title='CETAK' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman?create_pengambilan=true&id=').$view->sale_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button>";
        }
        $button .= '</center>';
      }else if ($view->sale_statuskurir == 'resi'){
        $button = "<center><button title='CETAK ULANG' type='button' data-toggle='modal' data-title='Cetak BASTP' data-href='".base_url('adminmodal/cetak_pengiriman?create_pengambilan=true&id=').$view->sale_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'> <i class='mdi mdi-printer'></i></button><button type='button' onclick=input_resi('".$view->sale_id."','".$view->sale_orderid."') class='btn btn-sm btn-warning'><i class='mdi mdi-pencil'></i></button></center>";
      }else if ($view->sale_statuskurir == 'on_transit'){
        $button = "<center><button title='CETAK ULANG' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman?create_resi=no&create_pengambilan=true&id=').$view->sale_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button>";
        $button .= "<button type='button' onclick=input_resi(".$view->sale_id.",'".$view->sale_orderid."','".$view->sale_resi."') class='btn btn-sm btn-warning'><i class='mdi mdi-pencil'></i></button><button type='button' data-toggle='modal' data-title='Lacak Pengiriman' data-href='".base_url('user/modal/modal_lacak?id=').$view->sale_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-map-marker'> Lacak</i></button></center>";

      }else if ($view->sale_statuskurir == 'sukses'){
        $button = "<center><button type='button' data-toggle='modal' data-title='Shop Detail' data-href='".base_url('adminmodal/detailpembelian?view=bastp&id=').$view->sale_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-eye'></i> Detail</button><button type='button' data-toggle='modal' data-title='Lacak Pengiriman' data-href='".base_url('user/modal/modal_lacak?id=').$view->sale_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-map-marker'> Lacak</i></button></center>";
      }
      $row[] = $button;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_pengiriman(get('status_kurir'), get('pin'), get('nama'),get('sale_type')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_pengiriman(get('status_kurir'), get('pin'), get('nama'),get('sale_type')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function sale_pengambilan(){

    $list = $this->admintablemodel->get_pengambilan(get('status_kurir'), get('mindate'), get('maxdate'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->sale_statuskurir);
      $row[] = $view->sale_orderid;
      $row[] = date('d F Y H:i:s', strtotime($view->sale_date));
      $row[] = $view->member_nama.' ('.$view->secure_username.')';
      $sale_price = $view->sale_price;
      $sale_ongkir = $view->sale_ongkir;
      $sale_discount = $view->sale_discount;
      $sale_biayalain = $view->sale_biayalain;
      if ($view->sale_discount != 0){
        $this->db->where('voucher_code', $view->sale_voucher);
        $this->db->where('voucher_status', 'T');
        $vouchers = $this->db->get('master_voucher');

        if ($vouchers->num_rows() > 0){
          $voucher = $vouchers->row();
          if ($voucher->voucher_type == 'free_ongkir'){
            $hasil_ongkirx = $sale_ongkir - $view->sale_discount;
            $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
          }else if ($voucher->voucher_type == 'minus_sale'){
            $sale_price = $sale_price - $view->sale_discount;
          }
        }
      }

      $uang = $sale_price+$sale_ongkir+$sale_biayalain;
      $row[] = uang($uang);

      $button = "<center><button title='LIHAT' type='button' data-toggle='modal' data-title='Cetak BASTP' data-href='".base_url('adminmodal/detailpembelian?view=bastp&id=').$view->sale_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-eye'></i></button> <button title='CETAK' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman?create_pengambilan=true&mode_ambil=ambil&id=').$view->sale_id."' class='btn btn-sm btn-warning' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button></center>";
      
      $row[] = $button;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_pengambilan(get('status_kurir'), get('mindate'), get('maxdate')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_pengambilan(get('status_kurir'), get('mindate'), get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function report_pengambilan(){

    $list = $this->admintablemodel->get_report_pengambilan();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = 'NO-BASTP-'.bastp($view->take_no);
      $row[] = $view->secure_username;
      $row[] = $view->member_nama.' ('.$view->secure_username.')';
      $row[] = date('d F Y H:i:s', strtotime($view->take_date));
      $row[] = $view->jml;
      $row[] = $view->take_serial;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_report_pengambilan(),
      "recordsFiltered" => $this->admintablemodel->count_filtered_report_pengambilan(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function report_sale(){

    $list = $this->admintablemodel->get_report_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->sale_orderid;
      $row[] = $view->sale_faktur;
      $row[] = date('d F Y H:i:s', strtotime($view->sale_date));
      $row[] = $view->member_nama.' ('.$view->secure_username.')';
      $sale_price = $view->sale_price;
      $sale_ongkir = $view->sale_ongkir;
      $sale_discount = $view->sale_discount;
      $sale_biayalain = $view->sale_biayalain;
      if ($view->sale_discount != 0){
        $this->db->where('voucher_code', $view->sale_voucher);
        $this->db->where('voucher_status', 'T');
        $voucher = $this->db->get('master_voucher')->row();
        if ($voucher->voucher_type == 'free_ongkir'){
          $hasil_ongkirx = $sale_ongkir - $view->sale_discount;
          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
        }else if ($voucher->voucher_type == 'minus_sale'){
          $sale_price = $sale_price - $view->sale_discount;
        }
      }

      $uang = $sale_price+$sale_ongkir+$sale_biayalain;
      $row[] = uang($uang);
      $row[] = strtoupper(humanize($view->sale_status));
      $row[] = humanize($view->sale_method);
      
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail Pembelian" 
          data-href="'.base_url('adminmodal/detailpembelian?view=bastp&id='.$view->sale_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-info"></i>
        </button>' : '';
      $row[] = $edit;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_report_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_report_sale(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') ),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  public function report_bonus_terbayar($value='')//ubahini
  {
    $list = $this->admintablemodel->get_bonus(get('mindate'),get('maxdate'), 'terkirim', get('bank'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      if (get('status') == 'terkirim'){
        $row[] = date('d F Y H:i:s', strtotime($view->bonus_senddate));
      }
      $hasil_potongan = $view->bonus_amount;
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = $view->bank_nama;
      $row[] = $view->member_nama_rekening;
      $row[] = $view->member_no_rekening;
      $explode = explode(', ', $view->bonus_name);
      $isi = '';
      $content = '';
      foreach (array_count_values($explode) as $key => $value) {
        $isi .= $key.' ('.$value.') <br>';
      }
      $row[] = $isi;
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Month')) ){
        $hasil_potongan -= (0.05 * $hasil_potongan);
      }
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Year')) ){
        $hasil_potongan -= (0.1 * $hasil_potongan);
      }
      if (($view->member_bank > 1) || ($view->member_bank == '')){
        $hasil_potongan -= 7500;
      }
      $row[] = uang($hasil_potongan);
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), 'terkirim', get('bank')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_bonus(get('mindate'),get('maxdate'), 'terkirim', get('bank')),
      "data" => $data,
    );
    echo json_encode($output);
  }

  function report_bonus(){ 

    $list = $this->admintablemodel->get_report_bonus(get('status'), get('mindate'), get('maxdate') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->bonus_date));
      if (get('status') == 'terkirim'){
        $row[] = date('d F Y H:i:s', strtotime($view->bonus_senddate));
      }
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = $view->bank_nama;
      $row[] = $view->member_nama_rekening;
      $row[] = $view->member_no_rekening;
      $hasil_potongan = $view->bonus_amount;
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Month')) ){
        $hasil_potongan -= (0.05 * $hasil_potongan);
      }
      if ($view->bonus_date <= date('Y-m-d', strtotime('-1 Year')) ){
        $hasil_potongan -= (0.1 * $hasil_potongan);
      }
      if (($view->member_bank > 1) || ($view->member_bank == '')){
        $hasil_potongan -= 7500;
      }
      $row[] = uang($hasil_potongan);
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_report_bonus(get('status'), get('mindate'), get('maxdate') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_report_bonus(get('status'), get('mindate'), get('maxdate') ),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function kategori_produk(){

    $list = $this->admintablemodel->get_kategori_produk();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->produkcategory_name;
      $row[] = $view->produkcategory_desc;
      $this->allow_update = $this->accessmodel->CheckHakAccess('edit');
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Edit Kategori Produk" 
          data-href="'.base_url('adminmodal/produk_cat?id='.$view->produkcategory_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';


      $this->allow_delete = $this->accessmodel->CheckHakAccess('delete');
      $hapus = ($this->allow_delete)? '<a href="javascript:void(0);" onclick="hapus_data('.$view->produkcategory_id.', \'produkcategory\' )" title="Hapus" class="btn btn-danger btn-sm ml-1" data-id="'.$view->produkcategory_id.'"><i class="fas fa-trash"></i></a>' : '';
      $row[] = $edit.' '.$hapus;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_kategori_produk(),
      "recordsFiltered" => $this->admintablemodel->count_filtered_kategori_produk(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function produk(){

    $list = $this->admintablemodel->get_produk();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $status = ($view->produk_status == 'T')? 'checked' : '';
      $switch = '<div class="material-switch">
                    <input id="access_view'.$view->produk_id.'" name="access_view" '.$status.' type="checkbox"/>
                    <label for="access_view'.$view->produk_id.'" title="'.humanize($view->produk_status).'" data-status="'.$view->produk_status.'" data-id="'.$view->produk_id.'" class="label-success access_view'.$view->produk_id.'"></label>
                </div>';
      
      $script = "
        <script>
        $('.access_view".$view->produk_id."').click(function(event){
          id = $(this).data('id');
          status = $(this).data('status');
          event.preventDefault();
          $.ajax({
            url: '".base_url('admindata/update_status')."' ,
            data: 'table=produk&status=' + status +'&id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table').DataTable().ajax.reload(null, false);
            }
          }); 
        })  
        </script>
      ";
      $row[] = $switch.' '.$script;
      $row[] = $view->produk_name;
      $exp = explode(',', $view->produk_cat);
      $cat = '';
      for ($i=0; $i < count($exp); $i++) { 
        if ($exp[$i] != '1'){
          $this->db->where('produkcategory_id', $exp[$i]);
          $cceekk = $this->db->get('master_produkcategory');
          if ($cceekk->num_rows() > 0){
            $produk_cat = $cceekk->row();
            $cat .= $produk_cat->produkcategory_name;
            if ($i < (count($exp) -1)){
              $cat .= ',';
            }
          }
        }
      }

      $script_add = '<script type="text/javascript">
          $(".add-stok'.$view->produk_id.'").click(function(event) {
            id_produk = $(this).data("id");
            name = $(this).data("name");
            Swal.fire({
              title: "Tambahkan Stok",
              html: "<b>"+name+"</b>",
              input: "number",
              inputAttributes: {
                autocapitalize: "off"
              },
              showCancelButton: true,
              showLoaderOnConfirm: true,
              preConfirm: (login) => {
                $.ajax({
                  url: "'.base_url('admindata/add_stok').'",
                  type: "get",
                  dataType: "json",
                  data: {id_produk, jumlah:login},
                })
                .done(function(result) {
                  if (result.status) {
                    $("#data_table").DataTable().ajax.reload(null, false);
                  }
                })
                
              },
              allowOutsideClick: () => !Swal.isLoading()
            })
          });
        </script>';
      $row[] = $cat;
      $row[] = '<label style="width:80px; text-align:right">'.angka($view->produk_stock).'</label> <button data-id="'.$view->produk_id.'" data-name="'.$view->produk_name.'" class="add-stok'.$view->produk_id.' btn btn-xs btn-success"><i class="mdi mdi-plus"></i></button>'.$script_add;
      $row[] = $view->produk_bv;
      $row[] = date('d F Y', strtotime($view->produk_created));

      $this->allow_update = $this->accessmodel->CheckHakAccess('edit');
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Edit Produk" 
          data-href="'.base_url('adminmodal/produk?id='.$view->produk_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';


      $this->allow_delete = $this->accessmodel->CheckHakAccess('delete');
      $hapus = ($this->allow_delete)? '<a href="javascript:void(0);" onclick="hapus_data('.$view->produk_id.', \'produk\' )" title="Hapus" class="btn btn-danger btn-sm ml-1" data-id="'.$view->produk_id.'"><i class="fas fa-trash"></i></a>' : '';
      $row[] = $edit.' '.$hapus;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_produk(),
      "recordsFiltered" => $this->admintablemodel->count_filtered_produk(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_notifikasi(){

    $list = $this->admintablemodel->get_notifikasi(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = '<input value="'.$view->notif_id.'" type="hidden">';
      
      $status = ($view->notif_statusadmin == 'unread')? 'checked' : '';
      $switch = '<div class="material-switch">
                    <input id="notif_view'.$view->notif_id.'" name="notif_view" '.$status.' type="checkbox"/>
                    <label for="notif_view'.$view->notif_id.'" title="'.humanize($view->notif_statusadmin).'" data-view="'.$view->notif_statusadmin.'" data-id="'.$view->notif_id.'" class="label-success notif_view'.$view->notif_id.'"></label>
                </div>';
      $script = "
        <script>
        $('.notif_view".$view->notif_id."').click(function(event){
          id = $(this).data('id');
          view = $(this).data('view');
          event.preventDefault();
          $.ajax({
            url: '".base_url('admindata/status_view_notif')."' ,
            data: 'submit=true&view=' + view +'&id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table_notif').DataTable().ajax.reload(null, false);  
              $('.notifikasi').load(' .notifikasi > *');
            }
          }); 
        })  
        </script>
      ";
      
      $row[] = $switch.''.$script;
      // $row[] = '<input value="'.strtotime($view->notif_created).'" type="hidden">'.date('d F Y H:i:s', strtotime($view->notif_created));
      $row[] = date('d F Y H:i:s', strtotime($view->notif_created));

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
      "recordsTotal" => $this->admintablemodel->count_filtered_notifikasi(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_notifikasi(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function transaksi_bank(){

    $list = $this->admintablemodel->get_transaksi_bank(get('date_start'), get('date_end'), get('bank'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = date('d F Y H:i:s', strtotime($view->trbank_created));
      $row[] = $view->trbank_bank;
      $row[] = uang($view->trbank_masuk);
      $row[] = uang($view->trbank_keluar);
      $row[] = $view->trbank_desc;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "totalMasuk" => uang($this->admintablemodel->sum_transaksi_bank(get('date_start'), get('date_end'), get('bank'),'C')->total),
      "totalKeluar" => uang($this->admintablemodel->sum_transaksi_bank(get('date_start'), get('date_end'), get('bank'),'D')->total),
      "recordsTotal" => $this->admintablemodel->count_filtered_transaksi_bank(get('date_start'), get('date_end'), get('bank')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_transaksi_bank(get('date_start'), get('date_end'), get('bank')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function mutasi_bca(){

    $list = $this->admintablemodel->get_mutasi_bank(get('date_start'), get('date_end'), get('bank'), get('type'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = date('d F Y', strtotime($view->mutasi_date));
      $row[] = $view->mutasi_bank;
      $masuk = ($view->mutasi_type == 'C')? $view->mutasi_amount : 0;
      $keluar = ($view->mutasi_type == 'D')? $view->mutasi_amount : 0;
      $row[] = uang($masuk);
      $row[] = uang($keluar);
      $row[] = $view->mutasi_desc;
      $data[] = $row;
    }

    $total_masuk = uang($this->admintablemodel->sum_mutasi_bank(get('date_start'), get('date_end'), get('bank'), get('type'),'C')->total);
    $total_keluar = uang($this->admintablemodel->sum_mutasi_bank(get('date_start'), get('date_end'), get('bank'), get('type'),'D')->total);
    if (get('type') == 'C'){
      $total_keluar = 0;
    }else if (get('type') == 'D'){
      $total_masuk = 0;
    }

    $output = array(
      "draw" => get('draw'),
      "totalMasuk" => $total_masuk,
      "totalKeluar" => $total_keluar,
      "recordsTotal" => $this->admintablemodel->count_filtered_mutasi_bank(get('date_start'), get('date_end'), get('bank'), get('type')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_mutasi_bank(get('date_start'), get('date_end'), get('bank'), get('type')),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  public function update_status()
  {
    $return['status'] = true;
    $return['type'] = 'error';
    $return['message'] = '';
    $return['csrf_data'] = $this->security->get_csrf_hash();
  
    if ($return['status']){
      $table = get('table');
      $this->db->where($table.'_id', get('id'));
      $object[$table.'_status'] = get('status');
      $this->db->update('master_'.$table, $object);
      $return['type'] = 'success';
      $return['message'] = 'Success';
    }
  
    return $return;
  }

  function get_karyawan(){

    $list = $this->admintablemodel->get_karyawan(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $selactive = ($view->karyawan_status == 'active')? 'selected' : '';
      $selblokir = ($view->karyawan_status == 'blokir')? 'selected' : '';
      $selresign = ($view->karyawan_status == 'resign')? 'selected' : '';
      $switch = '<div class="form-group">
                    <select class="form-control change_status'.$no.'" data-id="'.$view->karyawan_id.'">
                      <option '.$selactive.' value="active">Aktif</option>
                      <option '.$selblokir.' value="blokir">Blokir</option>
                      <option '.$selresign.' value="resign">Resign</option>
                    </select>
                </div>';
      
      $script = "
        <script>
        $('.change_status".$no."').change(function(event){
          id = $(this).data('id');
          status = $(this).val();
          event.preventDefault();
          $.ajax({
            url: '".base_url('admintable/update_status')."' ,
            data: 'table=karyawan&status=' + status +'&id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table').DataTable().ajax.reload(null, false);
            }
          }); 
        })  
        </script>
      ";
      $row[] = $switch.''.$script;
      $row[] = $view->access_name;
      $row[] = $view->karyawan_nama;
      $row[] = $view->karyawan_username;
      $row[] = date('d F Y H:i:s', strtotime($view->karyawan_created));
      $row[] = '-';

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_karyawan(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_karyawan(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  public function get_rekap_bonus($value='')
  {
    $list = $this->admintablemodel->get_rekap_bonus(get('mindate'), get('maxdate'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('Y-m-d', strtotime($view->bonus_date));
      $row[] = ($view->bank_nama == '')? ' - ' : $view->bank_nama;
      $row[] = uang($view->total_terkirim);
      $row[] = uang($view->total_arsip);
      $row[] = uang($view->total_pending);
      $row[] = uang($view->total_antri);
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_rekap_bonus(get('mindate'), get('maxdate')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_rekap_bonus(get('mindate'), get('maxdate')),
      "data" => $data
    );
    echo json_encode($output);
  }
  
  public function get_rekap_bonus_antri($value='')
  {
    $list = $this->admintablemodel->get_rekap_bonus(get('mindate'),get('maxdate'), 'antri_only');
    $data = array();
    $no = get('start');
    $tot = 0;
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('Y-m-d', strtotime($view->bonus_date));
      $row[] = ($view->bank_nama == '')? ' - ' : $view->bank_nama;
      $row[] = uang($view->total_antri);
      $tot +=$view->total_antri; 
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_rekap_bonus(get('mindate'),get('maxdate'), 'antri_only'),
      "recordsFiltered" => $this->admintablemodel->count_filtered_rekap_bonus(get('mindate'),get('maxdate'), 'antri_only'),
      "data" => $data,
      "total" => $tot
    );
    echo json_encode($output);
  }

  public function get_bonus_harian_old($value='')
  {
    $theuser = strtolower(get('pin'));
    $theusers = 0;
    if ($theuser != ''){
      $exp = explode('iws', $theuser);
      if ($exp[0] == ''){
        $theusers = $exp[1];
      }else{
        $theusers = $exp[0];
      }
    }
    $list = $this->admintablemodel->get_bonus_harian_old($theusers, get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $untuk_select = '<input value="disable" type="hidden">';
      if ($view->status == '2'){
        $untuk_select = '<input value="'.$view->bonus_id.'" type="hidden">';
      }
      $row[] = $untuk_select;
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = $view->jenis_bonus;
      $row[] = date('Y-m-d', strtotime($view->tgl));
      $row[] = uang($view->cash);
      $arsip = ($view->type == 'data_arsip')? '<span class="text-danger">(ARSIP)</span>' : '';
      $status_bonus = '<span class="text-success">TERKIRIM </span>'.$arsip.'';
      if ($view->status == '2'){
        $status_bonus = '<span class="text-danger">PENDING </span>'.$arsip;
      }
      $row[] = $status_bonus;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_bonus_harian_old($theusers, get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_bonus_harian_old($theusers, get('status')),
      "data" => $data
    );
    echo json_encode($output);
  }

  public function member_rsp()
  {
    $theuser = strtolower(get('filter_pin'));
    $theusers = 0;
    if ($theuser != ''){
      $exp = explode('iws', $theuser);
      if ($exp[0] == ''){
        $theusers = $exp[1];
      }else{
        $theusers = $exp[0];
      }
    }
    $list = $this->admintablemodel->get_member_rsp($theusers, get('filter_nama'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = $no;
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = angka($view->bv_rsp);
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member_rsp($theusers, get('filter_nama')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member_rsp($theusers, get('filter_nama')),
      "data" => $data
    );
    echo json_encode($output);
  }

  public function member_rsp_withdrawl()
  {
    $theuser = strtolower(get('filter_pin'));
    $theusers = 0;
    if ($theuser != ''){
      $exp = explode('iws', $theuser);
      if ($exp[0] == ''){
        $theusers = $exp[1];
      }else{
        $theusers = $exp[0];
      }
    }
    $list = $this->admintablemodel->get_member_rsp_withdrawl($theusers, get('filter_nama'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = $no;
      $row[] = strtoupper($view->rsp_status);
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = angka($view->rsp_amount);
      $row[] = uang($view->rsp_amountrp);
      $row[] = '<p>'.$view->bank_nama.'</p><p>'.$view->member_nama_rekening.'</p><p>'.$view->member_no_rekening.'</p>';
      $row[] = date('d F Y H:i:s', strtotime($view->rsp_requestdate));
      $button = '<div class="btn-group btn-group-sm" role="group"><button class="btn btn-success btn-sm" title="Approve"><i class="fa fa-check"></i></button>';
      $button .= '<button class="btn btn-danger btn-sm" title="Cancel"><i class="fa fa-times"></i></button></div>';
      $row[] = $button;
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member_rsp_withdrawl($theusers, get('filter_nama')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member_rsp_withdrawl($theusers, get('filter_nama')),
      "data" => $data
    );
    echo json_encode($output);
  }

  public function basic_training()
  {
    $theuser = strtolower(get('filter_pin'));
    $theusers = 0;
    if ($theuser != ''){
      $exp = explode('iws', $theuser);
      if ($exp[0] == ''){
        $theusers = $exp[1];
      }else{
        $theusers = $exp[0];
      }
    }
    $list = $this->admintablemodel->get_basic_training($theusers, get('filter_nama'),get('filter_status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = $no;
      $row[] = $view->secure_username;
      $row[] = humanize($view->member_nama);
      $row[] = date('H:i:s', strtotime($view->basic_created));
      $model = ($view->basic_sertifikat == 'F')? 'btn-success' : 'btn-danger';
      $te = ($view->basic_sertifikat == 'F')? 'GET' : 'REMOVE';
      $button = '<button type="button" class="opsi'.$no.' btn btn-sm '.$model.'" data-id="'.$view->basic_id.'">'.$te.'</button>';
      $script = "
        <script>
        $('.opsi".$no."').click(function(event){
          id = $(this).data('id');
          status = $(this).val();
          event.preventDefault();
          $.ajax({
            url: '".base_url('admindata/dapatsertifikat')."' ,
            data: 'id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table').DataTable().ajax.reload(null, false);
            }
          }); 
        })  
        </script>
      ";
      $row[] = $script.$button;
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_basic_training($theusers, get('filter_nama'),get('filter_status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_basic_training($theusers, get('filter_nama'),get('filter_status')),
      "data" => $data
    );
    echo json_encode($output);
  }

  public function user_ktp()
  {
    $theuser = strtolower(get('filter_pin'));
    $theusers = 0;
    if ($theuser != ''){
      $exp = explode('iws', $theuser);
      if ($exp[0] == ''){
        $theusers = $exp[1];
      }else{
        $theusers = $exp[0];
      }
    }
    $list = $this->admintablemodel->get_ktp($theusers, get('filter_nama'),get('filter_status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = $no;
      $row[] = humanize($view->ktp_status);
      $row[] = date('d F Y H:i:s', strtotime($view->ktp_created));
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = $view->city_name;
      $row[] = '<button 
          type="button" 
          data-toggle="modal" 
          data-modalsize="modal-md" 
          data-title="Cek KTP" 
          data-href="'.base_url('adminmodal/ktp?id='.$view->ktp_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>';
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_ktp($theusers, get('filter_nama'),get('filter_status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_ktp($theusers, get('filter_nama'),get('filter_status')),
      "data" => $data
    );
    echo json_encode($output);
  }

  public function get_galery()
  {
    $list = $this->admintablemodel->get_galery(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();

      $row[] = $no;
      $row[] = humanize($view->galery_status);
      $row[] = $view->secure_username.' - '.$view->member_nama;
      $row[] = '<img style="width:100px; height:80px" src="'.base_url('assets/uploads/galery/'.$view->galery_image).'" class="img-thumbnail">';
      $row[] = $view->galery_name;
      $row[] = date('d F Y H:i:s', strtotime($view->galery_date));
      $row[] = '<button 
          type="button" 
          data-toggle="modal" 
          data-modalsize="modal-md" 
          data-title="Cek Gambar" 
          data-href="'.base_url('adminmodal/cek_galery?id='.$view->galery_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>';
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_galery(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_galery(get('status')),
      "data" => $data
    );
    echo json_encode($output);
  }

  function member_baru(){

    $list = $this->admintablemodel->get_newmember(get('mindate'), get('maxdate') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = ($view->secure_registered == 'F')? 'Belum Regis' : 'Aktif 1 Bv';
      $row[] = date('d F Y H:i:s', strtotime($view->secure_created));
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = $view->city_name;
      if (($view->member_bank != '0') && ($view->member_bank != '') && ($view->member_no_rekening != '')){
        // $norek = preg_replace('/(\s|-)+/', '', $view->member_no_rekening);
        $norek = $view->member_no_rekening;
        $norek2 = (substr($norek, 0, 1) == '0')? "'".$norek : $norek;
        $warna = ($view->secure_bank_check == 'ok')? 'btn-success' : 'btn-default';
        $bank = $view->bank_nama.', <br>'."\n".$view->member_nama_rekening.', <br>'.$norek2;
        $is_button = true;
      }else{
        $bank = 'Tidak Punya Rekening';
        $is_button = false;
      }
      
      $row[] = $bank;
      $button = '';
      $this->allow_update = $this->accessmodel->CheckHakAccess('update');
      if ($is_button){
        if ($this->allow_update){
          $button .= '<button type="button" id="button'.$view->secure_id.'" onclick="check_rekening('.$view->secure_id.')" class="btn btn-xs '.$warna.'">Check Rekening</button>';
        }
        $button .= '<button type="button" id="button2'.$view->secure_id.'" onclick="rek_benar('.$view->secure_id.')" class="btn btn-xs btn-success">Rekening Benar</button>';
      }
      $button .= '<button type="button" id="button3'.$view->secure_id.'" onclick="kirim_notif('.$view->secure_id.')" class="btn btn-xs btn-danger">Kirim Notif</button>';
      $row[] = ($view->secure_bank_check == 'failed')? $button : 'Sukses';

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_newmember(get('mindate'), get('maxdate') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_newmember(get('mindate'), get('maxdate') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function data_order(){

    $list = $this->admintablemodel->get_order(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->order_code;
      $row[] = date('d F Y H:i:s', strtotime($view->order_date));
      $row[] = $view->user_username.' ('.$view->user_email.')';

      $row[] = uang($view->order_total);
      $row[] = strtoupper(humanize($view->order_status));
      if ($view->order_payment == ''){
        $bank = 'BCA';
      }else{
        $bank = $view->payment_name;
      }
      $pembayaran = humanize($view->order_paymentmode)." (".$bank.')';
      $row[] = $pembayaran;

      $isi_produk = '';
      foreach (json_decode($view->order_cart) as $key => $value) {
        $isi_produk .= $value->name.' ('.$value->qty.')<br>';
      }
      $row[] = $isi_produk;
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail Pembelian" 
          data-href="'.base_url('adminmodal/detailpembelian_skincare?id='.$view->order_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-info"></i>
        </button>' : '';
      $row[] = $edit;
      
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_order(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_order(get('shop_status'), get('mindate'), get('maxdate'), get('metode_pembayaran') ),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function order_pengiriman(){

    $list = $this->admintablemodel->get_pengiriman_sc(get('status_kurir'), get('nama'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->order_status);
      $row[] = $view->order_code;
      $row[] = date('d F Y H:i:s', strtotime($view->order_date));
      $row[] = $view->user_username.' ('.$view->user_email.')';
      
      $row[] = uang($view->order_total);
      $kurir = json_decode($view->order_kurir);
      $out_kurir = '<center>'.strtoupper($kurir->kirim_kurir).' - '.$kurir->kirim_service.' ';
      if ($view->order_realkurir != ''){
        $realkurir = json_decode($view->order_realkurir);
        $out_kurir .= '<br>'.strtoupper($realkurir->kirim_kurir).' - '.$realkurir->kirim_service.' ';
      }
      $out_kurir .= '<br>'.$view->order_resi;
      $isi_produk = '';
      foreach (json_decode($view->order_cart) as $key => $value) {
        $isi_produk .= $value->name.' ('.$value->qty.')<br>';
      }
      $row[] = $isi_produk;
      $row[] = $out_kurir.'</center>';
      if ($view->order_status == 'cetak'){
        $button = "<center><button title='LIHAT' type='button' data-toggle='modal' data-title='Cetak BASTP' data-href='".base_url('adminmodal/detailpembelian_skincare?view=bastp&id=').$view->order_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-eye'></i> Detail</button>";
        if (strtolower(json_decode($view->order_kurir)->kirim_kurir) == 'iws'){
          if ($view->order_realkurir == ''){
            $button .= "<button title='PINDAH KURIR' type='button' data-toggle='modal' data-modalsize='modal-sm' data-title='Pindah Kurir'  data-href='".base_url('adminmodal/pindahkurir?sc=true&id=').$view->order_id."' class='btn btn-sm btn-dark' data-target='#ajax-modal'><i class='mdi mdi-bus'></i></button>";
          }else{
            $button .= "<button title='CETAK' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman_skincare?create_pengambilan=true&id=').$view->order_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button>";
          }
        }else{
          $button .= "<button title='CETAK' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman_skincare?create_pengambilan=true&id=').$view->order_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button>";
        }
        $button .= '</center>';
      }else if ($view->order_status == 'resi'){
        $button = "<center><button title='CETAK ULANG' type='button' data-toggle='modal' data-title='Cetak BASTP' data-href='".base_url('adminmodal/cetak_pengiriman_skincare?create_pengambilan=true&id=').$view->order_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'> <i class='mdi mdi-printer'></i></button><button type='button' onclick=input_resi('".$view->order_id."','".$view->order_code."') class='btn btn-sm btn-warning'><i class='mdi mdi-pencil'></i></button></center>";
      }else if ($view->order_status == 'proses'){
        $button = "<center><button title='CETAK ULANG' type='button' data-toggle='modal' data-title='Cetak BASTP'  data-href='".base_url('adminmodal/cetak_pengiriman_skincare?create_resi=no&create_pengambilan=true&id=').$view->order_id."' class='btn btn-sm btn-info' data-target='#ajax-modal'><i class='mdi mdi-printer'></i></button>";
        $button .= "<button type='button' onclick=input_resi(".$view->order_id.",'".$view->order_code."','".$view->order_resi."') class='btn btn-sm btn-warning'><i class='mdi mdi-pencil'></i></button><button type='button' data-toggle='modal' data-title='Lacak Pengiriman' data-href='".base_url('user/modal/modal_lacak_skincare?id=').$view->order_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-map-marker'> Lacak</i></button></center>";

      }else if (($view->order_status == 'done') || ($view->order_status == 'rating')){
        $button = "<center><button type='button' data-toggle='modal' data-title='Shop Detail' data-href='".base_url('adminmodal/detailpembelian_skincare?view=bastp&id=').$view->order_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-eye'></i> Detail</button><button type='button' data-toggle='modal' data-title='Lacak Pengiriman' data-href='".base_url('user/modal/modal_lacak_skincare?id=').$view->order_id."' class='btn btn-sm btn-success' data-target='#ajax-modal'><i class='mdi mdi-map-marker'> Lacak</i></button></center>";
      }
      $row[] = $button;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_pengiriman_sc(get('status_kurir'), get('nama')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_pengiriman_sc(get('status_kurir'), get('nama')),
      "data" => $data,
    );
    echo json_encode($output);
  } 
  


  function list_reseller(){

    $list = $this->admintablemodel->get_list_reseller(get('nama') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->reseller_date));
      $row[] = humanize($view->reseller_status);
      $row[] = reseller_type($view->reseller_type);
      $row[] = $view->user_name;
      $row[] = getAddress($view->reseller_provinsi, 'provinsi').' - '.getAddress($view->reseller_kota, 'city');

      $this->allow_update = $this->accessmodel->CheckHakAccess('update');
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Reseller Info" 
          data-href="'.base_url('adminmodal/cek_reseller?id='.$view->reseller_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';
      $row[] = $edit;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_list_reseller(get('nama') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_list_reseller(get('nama') ),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_jaringan(){

    $list = $this->admintablemodel->get_list_jaringan(get('pin') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $view->secure_username;
      $row[] = humanize($view->member_nama);
      $row[] = $view->city_name;
      $row[] = '+62'.$view->member_telf;
      $row[] = angka($view->bvjaringan_left).' BV';
      $row[] = angka($view->bvjaringan_right).' BV';
      if ($view->secure_upline != 0){
        $row[] = userdata(['secure_id' => $view->secure_upline])->secure_username;
      }else{
        $row[] = 'PERUSAHAAN';
      }
      $row[] = ($view->secure_posisi == '1')? 'L' : 'R';
      $row[] = date('d F Y H:i:s', strtotime($view->secure_created));
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_list_jaringan(get('pin') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_list_jaringan(get('pin') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function list_undangan(){

    $list = $this->admintablemodel->get_list_undangan(get('pin'),get('nama'),get('event') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->undangan_status);
      $row[] = $view->undangan_for;
      $row[] = $view->undangan_name;
      $modal_wa  = ' <button 
          type="button" 
          data-toggle="modal" 
          data-title="Kirim WA" 
          data-modalsize="modal-md"
          data-href="'.base_url('adminmodal/kirim_wa_undangan?idundangan='.$view->undangan_theme.'&tel='.$view->member_telf.'&wa='.$view->member_wa.'&id='.$view->secure_id.'&code='.$view->undangan_code).'" 
          class="btn btn-sm btn-success ml-1" 
          data-target="#ajax-modal">
          <i class="mdi mdi-whatsapp"></i>
        </button>';
      $row[] = '0'.$view->member_telf.$modal_wa;
      $row[] = $view->undangan_paymentcode;
      $this->allow_delete = $this->accessmodel->CheckHakAccess('delete');
      $hapus = ($this->allow_delete)? '<a href="javascript:void(0);" onclick="hapus_data('.$view->undangan_id.', \'undangan\' )" title="Hapus" class="btn btn-danger btn-sm ml-1" data-id="'.$view->undangan_id.'"><i class="fas fa-trash"></i></a>' : '';

      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Ubah Status" 
          data-href="'.base_url('adminmodal/lihat_undangan?id='.$view->undangan_id).'" 
          class="btn btn-sm btn-success ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';
      $copy = '<div class="input-group"><input class="form-control" type="text" id="link'.$no.'" value="'.base_url('undangan/'.$view->undangan_code).'"><button onclick="copy_text(\'link'.$no.'\')" class="input-group-text btn-success" style="cursor: pointer;" id="basic-addon1"><i class="fa fa-copy"></i></button></div>';
      $row[] = $copy.'<a class="btn btn-sm btn-info ml-1"  href="'.base_url('undangan/'.$view->undangan_code).'" target="_blank"><i class="fa fa-search" title="Lihat Undangan"></i></a>'.$edit.$hapus;
     
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_list_undangan(get('pin'),get('nama'),get('event') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_list_undangan(get('pin'),get('nama'),get('event') ),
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

  function get_rtiket(){

    $list = $this->admintablemodel->get_rtiket(get('status'), get('mindate'), get('maxdate'));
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

      $explode = explode(', ', $view->karyawan_nama);
      $isi = '';
      foreach (array_count_values($explode) as $key => $value) {
        $isi .= $key.', ';
      }
      $row[] = substr($isi, 0, -2);


      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_rtiket(get('status'), get('mindate'), get('maxdate')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_rtiket(get('status'), get('mindate'), get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function member_vakum(){

    $list = $this->admintablemodel->get_member_vakum(get('status') );
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->vakum_created));
      $row[] = humanize($view->vakum_status);
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = $view->city_name;
      if (($view->member_bank != '0') && ($view->member_bank != '') && ($view->member_no_rekening != '')){
        $norek = $view->member_no_rekening;
        $norek2 = (substr($norek, 0, 1) == '0')? "'".$norek : $norek;
        $bank = $view->bank_nama.', <br>'."\n".$view->member_nama_rekening.', <br>'.$norek2;
      }else{
        $bank = 'Tidak Punya Rekening';
      }
      
      $row[] = $bank;
      $button = '';
      $this->allow_update = $this->accessmodel->CheckHakAccess('update');
      $button .= '<button type="button" id="button'.$view->secure_id.'" onclick="aktifkan_member('.$view->vakum_secureid.')" class="btn btn-xs btn-danger">Aktifkan Member</button>';
      $row[] = ($view->vakum_status == 'pending')? $button : 'Member Aktif';

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_member_vakum(get('status') ),
      "recordsFiltered" => $this->admintablemodel->count_filtered_member_vakum(get('status') ),
      "data" => $data,
    );
    echo json_encode($output);
  }  

  function jurnalumum(){

    $list = $this->admintablemodel->get_jurnalumum(get('mindate'), get('maxdate'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $kode_awal = json_decode($view->keuanganjurnalumum_data)[0]->kode;
      $ref = strtoupper($view->keuanganjurnalumum_type.'-'.date('ymd')).'-'.$kode_awal;
      $row[] = $ref;
      $row[] = humanize($view->keuanganjurnalumum_status);
      $row[] = date('d F Y', strtotime($view->keuanganjurnalumum_date));
      $row[] = $view->keuanganjurnalumum_ket;
      $row[] = uang($view->keuanganjurnalumum_nominal);
      $edit = '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Lihat Detail" 
          data-href="'.base_url('adminmodal/jurnalkasbank?id='.$view->keuanganjurnalumum_id).'" 
          class="btn btn-sm btn-success ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-desktop"></i>
        </button>';
      $row[] = $edit; 
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_jurnalumum(get('mindate'), get('maxdate')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_jurnalumum(get('mindate'), get('maxdate')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_isaldo(){

    $list = $this->admintablemodel->get_isaldo(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->withdrawl_date));
      $row[] = humanize($view->withdrawl_status);
      $row[] = $view->secure_username.'<br>'.$view->bank_nama.' - '.$view->member_nama_rekening.' - '.$view->member_no_rekening;

      $hasil_potongan = $view->withdrawl_amount - 1000; //Default Potongan WD
      if (($view->member_bank > 3) || ($view->member_bank == '')){
        $hasil_potongan -= 6500;
      }
      $row[] = uang($hasil_potongan);
      $button = '<button type="button" class="btn btn-success btn-sm" onclick="trf_isaldo('.$view->withdrawl_id.','.$view->withdrawl_secureid.')">KIRIMKAN</button>';
      if ( $this->session->userdata('hak_access') == '1' ){
        if ($view->bank_nama == 'BCA'){
          $button .= '<button type="button" 
            data-mode="transferbca"
            data-bank="bca"
            data-nominal="'.$hasil_potongan.'"
            data-id="'.$view->withdrawl_id.'"
            data-user="'.$view->withdrawl_secureid.'"
            class="btn btn-sm btn-info transfer'.$no.'">BCA TRANSFER</button>';
        }else if ($view->bank_nama == 'BNI'){
          $button .= '<button type="button" 
              data-mode="transferbni";
              data-nominal="'.$hasil_potongan.'"
              data-bank="bni";
              data-id="'.$view->withdrawl_id.'"
              data-user="'.$view->withdrawl_secureid.'"
              class="btn btn-sm btn-warning transfer'.$no.'">BNI TRANSFER</button>';
        }
       // else{
       //  $button .= '<button type="button" 
       //      data-mode="transferbca"
       //      data-bank="'.$view->bank_nama.'"
       //      data-nominal="'.$hasil_potongan.'"
       //      data-id="'.$view->withdrawl_id.'"
       //      data-user="'.$view->withdrawl_secureid.'"
       //      class="btn btn-sm btn-danger transfer'.$no.'">BCA TRANSFER BANK LAIN</button>'
       // }
      }
      $button .= '<button type="button" class="btn btn-danger btn-sm" onclick="batalkan_isaldo('.$view->withdrawl_id.','.$view->withdrawl_secureid.')">BATALKAN</button>';

      $button .= "
          <script>
          $('.transfer".$no."').click(function(event){
            user = $(this).data('user');
            id = $(this).data('id');
            mode = $(this).data('mode');
            bank = $(this).data('bank');
            nominal = $(this).data('nominal');

            $('body').loading();
            status = $(this).data('status');
            event.preventDefault();
            $.ajax({
              url: '".base_url('isaldodata/transfer_wd')."' ,
              data: {id,user,mode,bank,nominal},
              type: 'post',
              dataType: 'json',
              success: function(data){
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
                $('body').loading('stop');
              }
            }); 
          })";
		$btns = ($view->withdrawl_status == 'success')?'-': $button;
      $row[] = $btns;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_isaldo(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_isaldo(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_topup(){

    $list = $this->admintablemodel->get_topup(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->topup_date));
      $row[] = humanize($view->topup_status);
      $row[] = $view->secure_username.' - '.$view->member_nama;
      $row[] = uang($view->topup_amount);

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_topup(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_topup(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function produkevi(){
    $list = $this->admintablemodel->get_produkevi();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $status = ($view->produkevi_status == 'T')? 'checked' : '';
      $switch = '<div class="material-switch">
                    <input id="access_view'.$view->produkevi_id.'" name="access_view" '.$status.' type="checkbox"/>
                    <label for="access_view'.$view->produkevi_id.'" title="'.humanize($view->produkevi_status).'" data-status="'.$view->produkevi_status.'" data-id="'.$view->produkevi_id.'" class="label-success access_view'.$view->produkevi_id.'"></label>
                </div>';
      
      $script = "
        <script>
        $('.access_view".$view->produkevi_id."').click(function(event){
          id = $(this).data('id');
          status = $(this).data('status');
          event.preventDefault();
          $.ajax({
            url: '".base_url('admindata/update_status')."' ,
            data: 'table=produkevi&status=' + status +'&id=' + id,
            type: 'get',
            dataType: 'json',
            success: function(data){
              $('#data_table').DataTable().ajax.reload(null, false);
            }
          }); 
        })  
        </script>
      ";
      $row[] = $switch.' '.$script;
      $row[] = $view->produkevi_name;
      $row[] = angka($view->produkevi_price).'<i class="mdi mdi-alpha-e-box" style="font-size:16px"></i>';
      $row[] = '<label>'.angka($view->produkevi_stock).'</label>';
      $row[] = date('d F Y', strtotime($view->produkevi_date));

      $this->allow_update = $this->accessmodel->CheckHakAccess('edit');
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Edit produkevi" 
          data-href="'.base_url('adminmodal/produkevi?id='.$view->produkevi_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';


      $this->allow_delete = $this->accessmodel->CheckHakAccess('delete');
      $hapus = ($this->allow_delete)? '<a href="javascript:void(0);" onclick="hapus_data('.$view->produkevi_id.', \'produkevi\' )" title="Hapus" class="btn btn-danger btn-sm ml-1" data-id="'.$view->produkevi_id.'"><i class="fas fa-trash"></i></a>' : '';
      $row[] = $edit.' '.$hapus;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_produkevi(),
      "recordsFiltered" => $this->admintablemodel->count_filtered_produkevi(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function get_evi(){

    $list = $this->admintablemodel->get_evi(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d F Y H:i:s', strtotime($view->redeem_date));
      $row[] = humanize($view->redeem_status);
      $row[] = $view->secure_username.' - '.$view->member_nama;
      $row[] = $view->produkevi_name.' ('.angka($view->produkevi_price).'<i class="mdi mdi-alpha-e-box" style="font-size:16px"></i>)';
      $button = '<button type="button" class="btn btn-success btn-sm" onclick="trf_evi('.$view->redeem_id.','.$view->redeem_id.')">KIRIMKAN</button>';
      $button .= '<button type="button" class="btn btn-danger btn-sm" onclick="batalkan_evi('.$view->redeem_id.','.$view->redeem_id.')">BATALKAN</button>';
      $row[] = $button;

      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_evi(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_evi(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function report_isaldo(){

    $list = $this->admintablemodel->get_report_isaldo();
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = $view->secure_username;
      $row[] = humanize($view->member_nama);
      $row[] = angka($view->isaldo_masuk);
      $row[] = angka($view->isaldo_keluar);
      $row[] = angka($view->total);
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_report_isaldo(),
      "recordsFiltered" => $this->admintablemodel->count_filtered_report_isaldo(),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function whatsapp(){

    $list = $this->admintablemodel->get_whatsapp(get('status'),get('date_start'),get('date_end'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = date('d-m-Y H:i:s',strtotime($view->wa_created));
      $row[] = ($view->wa_status == ' - ')? 'error - Kirim pesan error!' : $view->wa_status;
      $row[] = '62'.($view->wa_nomer);
      $row[] = $view->wa_text;
      $textnya = str_replace(' 
', '',$view->wa_text);
      $textnya = str_replace('
', '',$view->wa_text);
      $script = "<script>
        $('.sendd".$no."').click(function(event){
          $(this).prop('disabled' , true);
          $('body').loading();
          id = '".$view->wa_id."';
          nomer = '".$view->wa_nomer."';
          pesan = '".$textnya."';
          code = '".$view->wa_code."';
          event.preventDefault();
          $.ajax({
            url: '".base_url('admindata/kirim_ulang_wa')."' ,
            data: {nomer,pesan,code},
            type: 'get',
            dataType: 'json',
            success: function(data){
              Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Sukses Kirim Ulang',
                showConfirmButton: false,
                timer: 1500
              }).then(function(){
                $('#data_table').DataTable().ajax.reload(null, false);
                $(this).prop('disabled' , false);
              })
              $('body').loading('stop');
            }
          }); 
        })
        </script>";
      $button = '';
      if ($view->wa_nomorid == ''){
        $button = '<button class="btn btn-info sendd'.$no.'">KIRIM ULANG</button>'.$script;
      }
      $row[] = $button;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_whatsapp(get('status'),get('date_start'),get('date_end')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_whatsapp(get('status'),get('date_start'),get('date_end')),
      "data" => $data,
    );
    echo json_encode($output);
  } 

  function resellerList(){

    $list = $this->admintablemodel->get_resellerList(get('status'));
    $data = array();
    $no = get('start');
    foreach ($list as $view) {
      $no++;
      $row = array();
      $row[] = $no;
      $row[] = humanize($view->reseller_status);
      $row[] = $view->secure_username;
      $row[] = $view->member_nama;
      $row[] = date('d F Y',strtotime($view->reseller_created));
      $row[] = date('d F Y',strtotime($view->reseller_enddate));
      $row[] = $view->sponsor_pin.' '.$view->sponsor_nama;
      $edit = ($this->allow_update)? '<button 
          type="button" 
          data-toggle="modal" 
          data-title="Detail Reseller" 
          data-href="'.base_url('adminmodal/detail_reseller?id='.$view->reseller_id).'" 
          class="btn btn-sm btn-info ml-1" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>' : '';
      $row[] = $edit;
      $data[] = $row;
    }

    $output = array(
      "draw" => get('draw'),
      "recordsTotal" => $this->admintablemodel->count_filtered_resellerList(get('status')),
      "recordsFiltered" => $this->admintablemodel->count_filtered_resellerList(get('status')),
      "data" => $data,
    );
    echo json_encode($output);
  } 



}

/* End of file  */
/* Location: ./application/controllers/ */
