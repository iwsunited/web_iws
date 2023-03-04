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
                <span class="text-big">BNI</span>
              </div>
              <?php 
                $this->db->order_by('keuangan_id', 'desc');
                $this->db->where('keuangan_bank', 'BNI');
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
              <div class="col-8 text-left text-white">
                SISA API HIT : <?=angka(1000 - $this->bni->cekLimit())?>
              </div>
              <div class="col-4 text-right">
                <button class="btn btn-reload bg-white" data-reload="bni-reload" style="float: right;"><i class="fa mdi mdi-reload"></i></button>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-6">
            <div class="info d-flex align-items-center" id="bca-reload">
              <div class="mr-2">
                <span class="text-big">BCA</span>
              </div>
              <?php 
                $this->db->order_by('keuangan_id', 'desc');
                $this->db->where('keuangan_bank', 'BNI');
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
              <div class="col-8 text-left text-white">
                SISA API HIT : <?=angka(1000 - option('counter_bni'))?>
              </div>
              <div class="col-4 text-right">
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
          In / Out
          <div class="table-responsive ">
            <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
            <div class="form-group">
              <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
            </div>
            <i class="mdi mdi-minus"></i>
            <div class="form-group">
                <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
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
              <tfoot>
                <th colspan="2">&nbsp;</th>
                <th>Total : <span id="totalmasuk"></span></th>
                <th>Total : <span id="totalkeluar"></span></th>
                <th>&nbsp;</th>
              </tfoot>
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
    $(this).find('i').addClass('fa-spin');
    $('#'+theCard).load(" #"+theCard+" > *");
    setTimeout((e) => {$(this).find('i').removeClass('fa-spin');}, 4000);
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

    $('#min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload();   
    } );

  });
  
</script>