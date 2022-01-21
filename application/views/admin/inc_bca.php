<style type="text/css">
  .text-big{
    font-size: 42px;
    color: #fff;
    font-weight: bold;
    padding: 0px 7px;
    border: 1px solid #ebebeb;
  }
</style>
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body" >
    <h4 class="card-title text-white" style="width: 50%">KEUANGAN</h4>
    <h5 class="card-subtitle text-white op-5">Dashboard</h5>
    <div class="row m-t-30 m-b-20 reload-div"> 
      <div class="col-sm-12 col-lg-12">
        <div class="row"> 
          <div class="col-sm-12 col-md-6">
            <div class="info d-flex align-items-center" id="bni-reload">
              <div class="mr-2">
                <span class="text-big">BCA 444</span>
              </div>
              <?php 
                $this->db->order_by('keuangan_id', 'desc');
                $this->db->where('keuangan_bank', 'BCA444');
                $get = $this->db->get('master_keuangan')->row();
              ?>
              <div>
                <h3 class="text-white mb-0" title="<?=uang($get->keuangan_saldo)?>">
                  <?php 
                    echo uang($get->keuangan_saldo);
                  ?>
                </h3>
                <span class="text-white op-5"><?php echo $get->keuangan_date;?></span> <br>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-6">
            <div class="info d-flex align-items-center" id="bca-reload">
              <div class="mr-2">
                <span class="text-big">BCA 706</span>
              </div>
              <?php 
                $this->db->order_by('keuangan_id', 'desc');
                $this->db->where('keuangan_bank', 'BCA706');
                $get = $this->db->get('master_keuangan')->row();
              ?>
              <div>
                <h3 class="text-white mb-0" title="<?=uang($get->keuangan_saldo)?>">
                  <?php 
                    echo uang($get->keuangan_saldo);
                  ?>
                </h3>
                <span class="text-white op-5"><?php echo $get->keuangan_date;?></span> <br>
              </div>
            </div>
            <div class="row">
              <div class="col-12 text-right">
                <button class="btn get_saldo bg-white ml-1" data-reload="bca-reload" style="float: right;">Get Saldo</button>
                <button class="btn btn-reload bg-white" data-reload="bca-reload" style="float: right;"><i class="fa mdi mdi-reload"></i></button>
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
        Transfer Ke Rekening <br>
        <?=form_open('', ['id' => 'kirimuang']);?>
        <table class="table table-sm" >
          <tr>
            <td width="40%">
              <div class="form-group">
                <label for="input" class="col-sm-2 control-label">Tujuan</label>
                <select name="bank" class="form-control">
                  <option value="bca">BCA 444</option>
                  <option value="bni">BNI 8005758596</option>
                  <option value="bri">BRI 003301004228306</option>
                </select>
              </div>
            </td>
            <td width="55%">
              <div class="form-group">
                <label for="input" class="col-sm-2 control-label">Amount </label>
                <div class="col-sm-12">
                  <input type="text" name="amount" id="input" class="form-control" value="" required="required">
                </div>
              </div>
            </td>
            <td width="5%">
              <div class="form-group">
                <label for="input" class="col-sm-2 control-label">&nbsp;</label>
                <button type="submit" class="btn btn-success">KIRIM</button>
              </div>
            </td>
          </tr>
        </table>
        <?=form_close();?>
        <script type="text/javascript">
          $('#kirimuang').submit(function(event) {
            event.preventDefault();
            $('body').loading();
            $.ajax({
              url: '<?=base_url('admindata/send_money') ?>',
              type: 'post',
              dataType: 'json',
              data: $('#kirimuang').serialize(),
            })
            .done(function( data ) {
              Swal.fire({
                title: data.heading,
                html: data.message,
                icon: data.type
              }).then(function(){
                if (data.status) {location.reload();}
              })
            })
            .always(function(){
              $('body').loading('stop');
            });
          });
        </script>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        Mutasi Rekening
        <div class="table-responsive ">
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
          <div class="form-group">
            <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
          </div>
          <i class="mdi mdi-minus"></i>
          <div class="form-group">
              <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
          </div>
          <div class="form-group">
            <select class="form-control" name="bank" id="bank">
              <option value="">Semua</option>
              <option value="bca444">BCA 4444</option>
              <option value="bca706">BCA 706</option>
            </select>
          </div>
        <?php echo form_close(); ?> 
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/transaksi_bank')?>">
            <thead>
              <tr> 
                <th width="10%">TANGGAL</th>
                <th width="10%">BANK</th>
                <th width="15%">UANG MASUK</th>
                <th width="10%">UANG KELUAR</th>
                <th width="15%">DESKRIPSI</th> 
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $('.btn-reload').click(function(event) {
    var theCard = $(this).data('reload');
    $(this).find('i').addClass('fa-spin');
    $('#'+theCard).load(" #"+theCard+" > *");
    setTimeout((e) => {$(this).find('i').removeClass('fa-spin');}, 4000);
  });

  $('.get_saldo').click(function(event) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('bca/get_saldo') ?>',
      type: 'post',
      dataType: 'json',
      data: {ok:'ok'},
    })
    .done(function( data ) {
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type
      }).then(function(){
        if (data.status) {
          $(this).find('i').removeClass('fa-spin');
          $('#'+theCard).load(" #"+theCard+" > *");
        }
      })
    })
    .always(function(){
      $('body').loading('stop');
    });
  })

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
              data.bank         = $('#bank').val();
            }
        },

        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-list-alt" title="list-alt"> Get Mutasi</i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              event.preventDefault();
               $('body').loading();
               $.ajax({
                 url: '<?=base_url('admindata/get_mutasi_bca') ?>',
                 type: 'post',
                 dataType: 'json',
                 data: {},
               })
               .done(function( data ) {
                 Swal.fire({
                   title: data.heading,
                   html: data.message,
                   icon: data.type
                 }).then(function(){
                   if (data.status) {$('#data_table').DataTable().ajax.reload();}
                 })
               })
               .always(function(){
                 $('body').loading('stop');
               }); 
            }
          },{
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table').DataTable().ajax.reload();  
            }
          },{
            "extend": 'print',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5, 6 ]
            }
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5, 6 ]
            }
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5, 6 ]
            }
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5, 6 ]
            }
          }
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#bank, #min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload();   
    } );
  });
  
</script>