<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body card-reload" >
    <h4 class="card-title text-white" style="width: 50%">My RSP</h4>
    <div class="row m-t-30 m-b-20 reload-div" id="reload-div"> 
      <div class="col-sm-12 col-lg-12">
        <div class="row"> 
          <div class="col-sm-12 col-md-4">
	          <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-credit-card-plus text-white display-6"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                	<?php 
                    $get = $this->db->get_where('master_bv', ['bv_userid' => secureid()])->row();
                    echo angka($get->bv_rsp);
                	?>
                </h3>
                <span class="text-white op-5">Credit</span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-4">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-credit-card-minus text-white display-6"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">0</h3>
                <span class="text-white op-5">Debit</span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-4">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-basket text-white display-6 "></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                1 RSP = <?=uang('3000')?></h3>
                <span class="text-white op-5">Nilai Tukar</span>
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
            </div>
          </div>
        </div>
      </div>

      <style type="text/css">
        .bg-image {
          filter: blur(70px);
          -webkit-filter: blur(70px);

          /* Full height */
          height: 100%;

          /* Center and scale the image nicely */
          background-position: center;
          background-repeat: no-repeat;
          background-size: cover;
        }

        /* Position text in the middle of the page/image */
        .bg-text {
          background-color: rgb(0,0,0); /* Fallback color */
          background-color: rgba(0,0,0, 0.4); /* Black w/opacity/see-through */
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

      <div class="card-body">
        <div class="card-deck">
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/bali.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <h5 class="card-title">Comming Soon</h5>
              <!-- <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p> -->
              <!-- <p class="card-text"><span class="text-muted">1.000.000 RSP</span></p> -->
              <!-- <p class="text-right"> -->
                <!-- <button class="btn btn-primary">Tukarkan</button> -->
              <!-- </p> -->
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/disney.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <h5 class="card-title">Comming Soon</h5>
              <!-- <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p> -->
              <!-- <p class="card-text"><span class="text-muted">1.000.000 RSP</span></p> -->
              <!-- <p class="text-right"> -->
                <!-- <button class="btn btn-primary">Tukarkan</button> -->
              <!-- </p> -->
            </div>
          </div>
          <div class="card" style="border:1px solid #ebebeb">
            <img src="<?=base_url('assets/uploads/rsp/rajaampat.jpg')?>" class="card-img-top bg-image" alt="...">
            <div class="card-body bg-text">
              <h5 class="card-title">Comming Soon</h5>
              <!-- <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p> -->
              <!-- <p class="card-text"><span class="text-muted">1.000.000 RSP</span></p> -->
              <!-- <p class="text-right"> -->
                <!-- <button class="btn btn-primary">Tukarkan</button> -->
              <!-- </p> -->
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