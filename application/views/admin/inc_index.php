<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body card-reload" >
    <button class="btn btn-reload bg-white" data-reload="reload-div" style="float: right;"><i class="fa mdi mdi-reload"></i></button>
    <h4 class="card-title text-white" style="width: 50%">Welcome Admin</h4>
    <h5 class="card-subtitle text-white op-5">Dashboard</h5>
    <div class="row m-t-30 m-b-20 reload-div" id="reload-div"> 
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
                <?php 
                  $tnggal_habis = $this->smsmodel->cekBalance()->expired;
                  $kasiknotif = date('d-m-Y', strtotime($tnggal_habis.'-4 days'));
                  $blink = (date('d-m-Y', strtotime($kasiknotif)) <= date('d', strtotime("24"))) ? 'text-blink':'';?>

                <span class="text-white op-5 <?=$blink?>"><?php echo $tnggal_habis;?></span>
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
        <div class="row mt-2">
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <hr>
            <div class="card">
              <div class="card-header bg-transparent text-center font-weight-bold"><h5>Bilik Informasi</h5></div>
              <center><hr style="width: 20%;margin-top: -10px;" class="text-blink"></center>
              <div class="card-body">
                <?php 
                  $CI =& get_instance();
                  $CI->load->model('adminmodel');
                  $omset = $CI->adminmodel->cek_omzet(date('Y-m-d'));
                  if ($omset == 0){
                    $persen = '100';
                  }else{
                    $persen = $CI->adminmodel->persen_index_bonus()/$omset*100;  
                  }
                ?>
                <?php // echo '<h5 class="card-title">Index Payout Hari Ini : '.$persen.'%</h5>'; ?>
                <?php 
                  $this->db->order_by('bilik_id', 'desc');
                  $this->db->where('bilik_for', 'admin');
                  foreach($this->db->get('master_bilik')->result() as $bilik){
                ?>
                <h6 class="card-title"><?=$bilik->bilik_title?></h6>
                <p class="card-text"><?=$bilik->bilik_text?></p>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<br>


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
    $(this).find('i').addClass('fa-spin');
    $('#'+theCard).load(" #"+theCard+" > *");
    setTimeout((e) => {$(this).find('i').removeClass('fa-spin');}, 4000);
  });
</script>
