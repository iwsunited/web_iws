<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-newspaper"></i> SERTIFIKAT</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sertifikat</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<style type="text/css">
  .bg-image {
    height: 100%;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
  }
</style>
<br>

<div class="row small-spacing">
  <div class="col-md-12 col-xs-12" >
    <div class="card">
      <div class="card-body">
        <div class="card-deck">
          <?php 
            $userdata = userdata();
            if ($userdata->secure_sertifikat == ''){
              echo '<div style="height:40vh; width:100%"><center><h5>ANDA BELUM MEMILIKI SERTIFIKAT</h5></center></div>';
            }else{
              $exp = explode(',',$userdata->secure_sertifikat);
              for ($i=0; $i < count($exp); $i++) {
                $this->db->where('sertifikat_id', $exp[$i]); 
                $data = $this->db->get('master_sertifikat');
                if ($data->num_rows() > 0){
                  $sertif = $data->row();
          ?>
                <div class="card col-md-4" id="cetak<?=$i?>" style="border:1px solid #ebebeb">
                  <style type="text/css">
                    @font-face {
                      font-family: 'parchmentregular';
                      src: url('<?=base_url('assets/fonts/parchm-webfont.woff2')?>') format('woff2'),
                           url('<?=base_url('assets/fonts/parchm-webfont.woff')?>') format('woff');
                      font-weight: normal;
                      font-style: normal;
                      }
                    /* Position text in the middle of the page/image */
                    .bg-text {
                      top:  40%;
                      left: 50%;
                      color: white;
                      font-weight: bold;
                      position: absolute;
                      z-index: 2;
                      width: 100%;
                      padding: 20px;
                      text-align: center;
                    }
                    .font-aneh{
                      font-family: 'parchmentregular' !important;
                    }
                  </style>
                  <img src="<?=base_url().$sertif->sertifikat_image?>" class="card-img-top bg-image" alt="...">
                  <div class="card-body bg-text">
                    <h5 class="card-title font-aneh" style="color: <?=$sertif->sertifikat_warna?>;transform: translate(-<?=$sertif->sertifikat_width?>%, -<?=$sertif->sertifikat_height?>%)"><?=humanize($userdata->member_nama)?></h5>
                  </div>
                </div>
                <button class="btn btn-info" onclick="printElem('cetak<?=$i?>', '<?=$sertif->sertifikat_name?>')">Cetak</button>
        <?php }}} ?>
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
    $(this).find('i').addClass('fa-spin');
    $('#'+theCard).load(" #"+theCard+" > *");
    setTimeout((e) => {$(this).find('i').removeClass('fa-spin');}, 4000);
  });
</script>