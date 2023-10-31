<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<style type="text/css">
  .bg-images {
    filter: blur(50px);
    -webkit-filter: blur(50px);
    height: 100%;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
  }

  /* Position text in the middle of the page/image */
  .bg-texts {
    background-color: rgb(0,0,0);
    background-color: rgba(0,0,0, 0.4);
    color: white;
    font-weight: bold;
    border: 3px solid #f1f1f1;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 2;
    width: 80%;
    padding: 20px;
    text-align: center;
  }
</style>
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body card-reload" >
    <h4 class="card-title text-white" style="width: 50%">My Point RSP</h4>
    <div class="row m-t-30 m-b-20 reload-div" id="reload-div"> 
      <div class="col-sm-12 col-lg-12">
        <div class="row"> 
          <div class="col-sm-6 col-md-6">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-credit-card-check text-white display-6"></i>
              </div>
              <div>
                <?php 
                  $this->db->where('ropoint_userid', secureid());
                  $ok = $this->db->get('master_ropoint');
                  $point = ($ok->num_rows() > 0)? $ok->row()->ropoint_amount : 0;
                ?>
                <h3 class="text-white mb-0"><?=angka($point)?> RSP</h3>
                <span class="text-white op-5">Total Point RSP</span>
              </div>
            </div>
          </div> 
        </div>
      </div>
    </div>
  </div>
</div>

<br>

<div class="row small-spacing">
  <div class="col-md-12 col-xs-12" >
    <div class="card">
      <div class="card-header gredient-info-bg text-white">
        <div class="row">
          <div class="col-sm-9">
            <div>
              <h4 class="card-title">Tukarkan RSP</h4>
              <h7 class="text-dark">Untuk info withdrawl RSP atau penukaran dapat menghubungi Admin melalui fitur Tiket dengan topik RSP</h7>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="card-deck">
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_phone.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">Android / iPhone / Windows Phone</p>
              <p class="card-text"><span class="text-muted">60 RSP</span></p>
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_laptop.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">NetBook / NoteBook</p>
              <p class="card-text"><span class="text-muted">150 RSP</span></p>
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_motor.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">Motor Matic / Manual</p>
              <p class="card-text"><span class="text-muted">490 RSP</span></p>
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_umroh.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">Perjalanan Umroh</p>
              <p class="card-text"><span class="text-muted">900 RSP</span></p>
            </div>
          </div>
        </div>
        <div class="card-deck">
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_motorsport.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">Motor Sport</p>
              <p class="card-text"><span class="text-muted">1.500 RSP</span></p>
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_brio.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">LCGC Car</p>
              <p class="card-text"><span class="text-muted">6.000 RSP</span></p>
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_zenix.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">Innova Zenix</p>
              <p class="card-text"><span class="text-muted">10.000 RSP</span></p>
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rsp_pajfor.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <p class="card-text">Mitsubishi Pajero / Toyota Fortuner</p>
              <p class="card-text"><span class="text-muted">15.000 RSP</span></p>
            </div>
          </div>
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
    $(this).find('i').addClass('fa-spin');
    $('#'+theCard).load(" #"+theCard+" > *");
    setTimeout((e) => {$(this).find('i').removeClass('fa-spin');}, 4000);
  });
</script>