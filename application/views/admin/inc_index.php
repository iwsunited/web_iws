<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body card-reload">
    <button class="btn btn-reload bg-white" style="float: right;"><i class="mdi mdi-reload"></i></button>
    <h4 class="card-title text-white" style="width: 50%">Welcome Admin</h4>
    <h5 class="card-subtitle text-white op-5">Dashboard</h5>
    <div class="row m-t-30 m-b-20 reload-div"> 
      <div class="col-sm-12 col-lg-12">
        <div class="row"> 
          <div class="col-sm-12 col-md-3">
	          <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-message text-white display-5 op-5"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                	<?php 
                		echo '-';// echo uang($this->smsmodel->cekBalance()->credit);
                    
                	?>
                </h3>
                <span class="text-white op-5"><?php echo 'SMS Server Unavailable'//echo $this->smsmodel->cekBalance()->expired;?></span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-3">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-account text-white display-5 op-5"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                	<?php 
                		$user = $this->db->get('master_member');
                		echo angka($user->num_rows());
                	?></h3>
                <span class="text-white op-5">Total Member</span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-3">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-account-star text-white display-5 op-5"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                <?php 
                		$user = $this->db->get_where('master_secure', ['secure_status' => 'aktif']);
                		echo angka($user->num_rows());
              	?></h3>
                <span class="text-white op-5">Member Aktif</span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-3">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-basket text-white display-5 op-5"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                	<?php 
                		$pembelian = $this->db->get('master_sale');
                		echo angka($pembelian->num_rows());
                	?></h3>
                <span class="text-white op-5">Produk Terjual</span>
              </div>
            </div>
          </div> 
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row small-spacing">
  <div class="col-md-12 col-xs-12" >
    <div class="card">
      <div class="card-body">
        <div class="d-md-flex align-items-center">
          <div>
            <h4 class="card-title">ADMINISTRATOR PAGE ONLY</h4>
            <h5 class="card-subtitle">Welcome Back Admin</h5>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<br>
<div class="row small-spacing">
  <div class="col-md-6 col-xs-12" >
    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col-sm-9">
            <div>
              <h4 class="card-title">Notifikasi Stockis Admin</h4>
            </div>
          </div>
          <div class="col-sm-3 float-right">
            <button data-reload="stockis" class="btn btn-sm btn-primary float-right btn-reload"><i class="mdi mdi-reload"></i></button>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="zero_config" class="table table-hover table-sm" style="margin-bottom: 20px">
            <thead>
              <tr>
                <th>No</th>
                <th class="text-uppercase"><strong>Tanggal</strong></th>
                <th class="text-uppercase"><strong>Judul</strong></th>
                <th class="text-uppercase"><strong>Opsi</strong></th>
              </tr>
            </thead>
            <tbody id="stockis">
              <?php 
                $this->db->order_by('message_status', 'asc');
                $this->db->order_by('message_id', 'desc');
                $this->db->where('message_to', '0');
                $this->db->where('message_mode', 'notif_stockis');
                $get_message = $this->db->get('master_message'); 
                $no = 1;
                foreach ($get_message->result() as $data_message) {
                  $warna = ($data_message->message_status == 1)? option('notif_read') : option('notif_unread');
                  echo '
                    <tr style="color:'.$warna.'">
                      <td>'.$no++.'</td>
                      <td style="font-size:12px">'.nice_date($data_message->message_created, 'd-m-Y H:i:s').'</td>
                      <td style="font-size:12px">'.$data_message->message_judul.'</td>
                      <td style="font-size:12px">
                        <button class="btn btn-sm btn-default" data-toggle="modal" data-title="'.$data_message->message_judul.'" data-href="'.site_url('user/modal/message_modal?id=').$data_message->message_id.'" data-target="#ajax-modal"><i class="mdi mdi-magnify"></i></button>
                      </td>
                    </tr>
                  ';
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xs-12" >
    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col-sm-9">
            <div>
              <h4 class="card-title">Notifikasi Pembelian Admin</h4>
            </div>
          </div>
          <div class="col-sm-3 float-right">
            <button data-reload="pembelian" class="btn btn-sm btn-primary float-right btn-reload"><i class="mdi mdi-reload"></i></button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="zero_config2" class="table table-hover table-sm" style="margin-bottom: 20px">
            <thead>
              <tr>
                <th>No</th>
                <th class="text-uppercase"><strong>Tanggal</strong></th>
                <th class="text-uppercase"><strong>Judul</strong></th>
                <th class="text-uppercase"><strong>Opsi</strong></th>
              </tr>
            </thead>
            <tbody id="pembelian">
              <?php 
                $this->db->order_by('message_id', 'desc');
                $this->db->order_by('message_status', 'asc');
                $this->db->where('message_to', '0');
                $this->db->where('message_mode', 'notif_pembelian');
                $get_message = $this->db->get('master_message'); 
                $no = 1;
                foreach ($get_message->result() as $data_message) {
                  $warna = ($data_message->message_status == 1)? option('notif_read') : option('notif_unread');
                  echo '
                    <tr style="color:'.$warna.'">
                      <td>'.$no++.'</td>
                      <td style="font-size:12px">'.nice_date($data_message->message_created, 'd-m-Y H:i:s').'</td>
                      <td style="font-size:12px">'.$data_message->message_judul.'</td>
                      <td style="font-size:12px">
                        <button class="btn btn-sm btn-default" data-toggle="modal" data-title="'.$data_message->message_judul.'" data-href="'.site_url('user/modal/message_modal?id=').$data_message->message_id.'" data-target="#ajax-modal"><i class="mdi mdi-magnify"></i></button>
                      </td>
                    </tr>
                  ';
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row small-spacing">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col-sm-9">
            <div>
              <h4 class="card-title">Notifikasi Admin</h4>
            </div>
          </div>
          <div class="col-sm-3 float-right">
            <button data-reload="all_notif" class="btn btn-sm btn-primary float-right btn-reload"><i class="mdi mdi-reload"></i></button>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="zero_config3" class="table table-hover table-sm" style="margin-bottom: 20px">
            <thead>
              <tr>
                <th>No</th>
                <th class="text-uppercase"><strong>Tanggal</strong></th>
                <th class="text-uppercase"><strong>Judul</strong></th>
                <th class="text-uppercase"><strong>Opsi</strong></th>
              </tr>
            </thead>
            <tbody id="all_notif">
              <?php 
                $this->db->order_by('message_status', 'asc');
                $this->db->order_by('message_id', 'desc');
                $this->db->where('message_to', '0');
                $this->db->where('message_mode', 'notif');
                $get_message = $this->db->get('master_message'); 
                $no = 1;
                foreach ($get_message->result() as $data_message) {
                  $warna = ($data_message->message_status == 1)? option('notif_read') : option('notif_unread');
                  echo '
                    <tr style="color:'.$warna.'">
                      <td>'.$no++.'</td>
                      <td style="font-size:12px">'.nice_date($data_message->message_created, 'd-m-Y H:i:s').'</td>
                      <td style="font-size:12px">'.$data_message->message_judul.'</td>
                      <td style="font-size:12px">
                        <button class="btn btn-sm btn-default" data-toggle="modal" data-title="'.$data_message->message_judul.'" data-href="'.site_url('user/modal/message_modal?id=').$data_message->message_id.'" data-target="#ajax-modal"><i class="mdi mdi-magnify"></i></button>
                      </td>
                    </tr>
                  ';
                }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>



<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-flash-1.6.1/b-html5-1.6.1/b-print-1.6.1/datatables.min.js"></script>
<script type="text/javascript">
  var table;
  table = $('#zero_config').DataTable({ 
    "processing": true, 
    "dom" : "rtp",
    "pageLength" : 10,
  });
  table = $('#zero_config2').DataTable({ 
    "processing": true, 
    "dom" : "rtp",
    "pageLength" : 10,
  });
  table = $('#zero_config3').DataTable({ 
    "processing": true, 
    "dom" : "rtp",
    "pageLength" : 10,
  });

table.buttons().container().appendTo( $('.placing', table.table().container() ) );
</script>
<script type="text/javascript">
  $('.btn-reload').click(function(event) {
    var theCard = $(this).data('reload');
    $('#'+theCard).loading();
    $('#'+theCard).load(" #"+theCard+" > *");
    $('#'+theCard).loading('stop');
  });
</script>