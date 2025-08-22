
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-whatsapp"></i> WhatsApp API</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">WhatsApp</a></li>
              <li class="breadcrumb-item active" aria-current="page">Setting</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="card gredient-info-bg m-t-0 mb-0" id="bni-reload">
    <div class="card-body" >
      <h4 class="card-title text-white" style="width: 50%">STATUS WHATSAPP</h4>
      <h5 class="card-subtitle text-white op-5"></h5>
      <div class="row m-t-30 m-b-20 reload-div"> 
        <div class="col-sm-12 col-lg-12">
          <div class="row"> 
            <div class="col-sm-12 col-md-12">
              <div class="info d-flex align-items-center">
                <div class="mr-2">
                  <span class="text-big"><i class="mdi mdi-whatsapp fa-4x text-white"></i></span>
                </div>
                <div id="reload_div">
                  <?php if ($this->widgetmodel->get_balance() != 'InActive'){ ?>
                  <?php if ($this->whatsapp->qrcode()->message != 'AUTHENTICATED'){ ?>
                    <script type="text/javascript">
                      setInterval(function () {
                        $("#reload_div").load(" #reload_div > *");
                        console.log('reload');
                      }, 20000);
                    </script>
                  <img src="<?=$this->whatsapp->qrcode()->qrcode?>" alt="WhatsApp QR-Code" class="img-fluid" width="220" height="220">
                  <p>Silahkan Scan kode diatas dengan whatsapp Anda</p>
                  <?php }else{ $info = $this->whatsapp->info(); ?>
                    <i class="fa fa-check-circle fa-4x p-2 m-2"></i>
                  <p class="mb-0"><?=date('d-m-Y H:i:s', strtotime($info->devices[0]->expired));?></p>
                  <p class="mb-0"><?=uang($info->balance);?></p><hr>
                  <div class="row p-2 align-content-center" style="height:60px">
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 border-end bg-light-primary">
                      <p class="mb-0">Pesan <br><?=angka($this->widgetmodel->wa(''));?></p>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 border-end bg-light-success">
                      <p class="mb-0">Terkirim <br><?=angka($this->widgetmodel->wa('terkirim'));?></p>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 bg-light-danger">
                      <p class="mb-0">Gagal <br><?=angka($this->widgetmodel->wa('gagal'));?></p>
                    </div>
                  </div>
                  <div class="d-flex align-items-center justify-content-center my-4 gap-6">
                    <button class="btn bg-success-subtle text-success">Connected</button>
                  </div>
                  <?php }}else { Echo 'InActive';}?>
                </div>
              </div>
              <div class="row">
                <div class="col-8 text-left text-white">
                  Balance : <?=$this->widgetmodel->get_balance();?>
                </div>
                <div class="col-4 text-right">
                  <button class="btn btn-reload bg-white" data-reload="reload_div" style="float: right;"><i class="fa mdi mdi-reload"></i></button>
                </div>
              </div>
            </div>  
          </div>
        </div>
      </div>
    </div>
  </div>
    
  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="card">
        <div class="card-body">
        	<div class="table-responsive ">
            <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
            <div class="form-group">
              <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
            </div>
            <i class="mdi mdi-minus"></i>
            <div class="form-group">
                <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
            </div>
            <i class="mdi mdi-minus"></i>
            <div class="form-group">
              <select id="status" class="form-control">
                <option value="">SEMUA</option>
                <option value='terkirim'>Terkirim</option>
                <option value='gagal'>GAGAL</option>
              </select>
            </div>
          <?php echo form_close(); ?> 
            <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/whatsapp')?>">
              <thead>
                <tr> 
                  <th width="5%">NO</th>
                  <th width="15%">TANGGAL</th>
                  <th width="15%">STATUS</th>
                  <th width="15%">NOMOR</th>
                  <th width="40%">TEXT</th>
                  <th width="10%">OPSI</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        </div>
      </div>
    </div>
  </div>
    
  <script type="text/javascript">
    $('.btn-reload').click(function(event) {
      var theCard = $(this).data('reload');
      $('#'+theCard).addClass('op-5');
      $(this).find('i').addClass('fa-spin');
      $('#'+theCard).load(" #"+theCard+" > *");
      setTimeout((e) => {$(this).find('i').removeClass('fa-spin');$('#'+theCard).removeClass('op-5');}, 3000);
    });

    var table;
  $(document).ready(function() {
    //datatables

    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "order": [[0, 'desc']], 
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.date_start      = $('#min').val();
              data.date_end      = $('#max').val();
              data.status      = $('#status').val();
            }
        },

        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table').DataTable().ajax.reload();  
            },"footer": true
          },{
            "extend": 'print',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4 ]
            },"footer": true
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4 ]
            },"footer": true
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4 ]
            },"footer": true
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4 ]
            },"footer": true
          }
        ],
        "footerCallback": function (row, data, start, end, display) {
            $('#totalmasuk').html(table.ajax.json().totalMasuk);
            $('#totalkeluar').html(table.ajax.json().totalKeluar);
        },  
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#min, #max, #status').change( function() {
        $('#data_table').DataTable().ajax.reload();   
    } );

  });
  </script>