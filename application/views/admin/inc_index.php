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
                		echo 'Credit : '.angka($this->smsmodel->cekBalance()->credit);
                	?>
                </h3>
                <span class="text-white op-5"><?php echo $this->smsmodel->cekBalance()->expired;?></span>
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
                <span class="text-white op-5">Total Penjualan</span>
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
          <table id="zero_config" class="table table-hover table-sm" style="margin-bottom: 20px">
            <thead>
              <tr>
                <th width="5%">No</th>
                <th class="text-uppercase" width="30%"><strong>Tanggal</strong></th>
                <th class="text-uppercase" width="50%"><strong>Text</strong></th>
                <th class="text-uppercase" width="15%"><strong>Opsi</strong></th>
              </tr>
            </thead>
            <tbody id="all_notif">
              <?php 
                $this->db->order_by('notif_statusadmin', 'asc');
                $this->db->order_by('notif_id', 'desc');
                $this->db->where('notif_adminid', '1');
                $this->db->or_where('notif_adminid', $this->session->userdata('member_id'));
                $get_notif = $this->db->get('master_notif'); 
                $no = 1;
                foreach ($get_notif->result() as $notif) {
                  $warna = ($notif->notif_statusadmin != 'unread')? option('notif_read') : option('notif_unread');  
                  echo '
                    <tr style="color:'.$warna.'">
                      <td>'.$no++.'</td>
                      <td style="font-size:12px">'.nice_date($notif->notif_created, 'd-m-Y H:i:s').'</td>
                      <td style="font-size:12px">'.$notif->notif_text.'</td>
                      <td style="font-size:12px">
                        <button class="btn btn-xs btn-default" data-toggle="modal" data-title="Notifikasi Admin" data-href="'.site_url('user/modal/notifikasi?id=').$notif->notif_id.'" data-target="#ajax-modal"><i class="mdi mdi-magnify"></i></button>
                        ';
                        if($notif->notif_url != ''){
                          echo '<a class="btn btn-xs btn-default ml-1" href="'.site_url($notif->notif_url).'"><i class="mdi mdi-link"></i></a>';
                        }
                        echo '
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
                <th width="5%">No</th>
                <th class="text-uppercase" width="30%"><strong>Tanggal</strong></th>
                <th class="text-uppercase" width="50%"><strong>Judul</strong></th>
                <th class="text-uppercase" width="15%"><strong>Opsi</strong></th>
              </tr>
            </thead>
            <tbody id="pembelian">
              <?php 
                $this->db->order_by('notif_statusadmin', 'asc');
                $this->db->order_by('notif_id', 'desc');
                $this->db->where('notif_url', 'adminpage/sale_produk');
                $this->db->where('notif_adminid', '1');
                $this->db->or_where('notif_adminid', $this->session->userdata('member_id'));
                $get_notif = $this->db->get('master_notif'); 
                $no = 1;
                foreach ($get_notif->result() as $notif) {
                  $warna = ($notif->notif_statusadmin != 'unread')? option('notif_read') : option('notif_unread');  
                  echo '
                    <tr style="color:'.$warna.'">
                      <td>'.$no++.'</td>
                      <td style="font-size:12px">'.nice_date($notif->notif_created, 'd-m-Y H:i:s').'</td>
                      <td style="font-size:12px">'.$notif->notif_text.'</td>
                      <td style="font-size:12px">
                        <button class="btn btn-xs btn-default" data-toggle="modal" data-title="Notifikasi Admin" data-href="'.site_url('user/modal/notifikasi?id=').$notif->notif_id.'" data-target="#ajax-modal"><i class="mdi mdi-magnify"></i></button>
                        ';
                        if($notif->notif_url != ''){
                          echo '<a class="btn btn-xs btn-default ml-1" href="'.site_url($notif->notif_url).'"><i class="mdi mdi-link"></i></a>';
                        }
                        echo '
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