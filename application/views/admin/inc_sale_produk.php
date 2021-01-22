
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-cart-outline"></i> KELOLA PEMBELIAN PRODUK</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Penjualan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pembelian Produk</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<!-- End #header-sec --> 
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          Filter Status Pembayaran :  <br>
          <button type=" button" class="change_status btn btn-info btn-sm" data-status="proses">Pending Admin</button>
          <button type=" button" class="change_status btn btn-success btn-sm" data-status="sukses">Sukses</button>
          <button type=" button" class="change_status btn btn-primary btn-sm" data-status="belum_bayar">Pending User</button>
          <button type=" button" class="change_status btn btn-danger btn-sm" data-status="batal">Cancel</button>
          <button type=" button" class="change_status btn btn-default btn-sm" data-status="">Semua</button>
          <br><br>
          Filter Tanggal 
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
          <div class="form-group">
              <input type="date" name="dari_tanggal" id="min" class="form-control pickadate" placeholder="Dari tanggal" >
          </div>
          <i class="mdi mdi-minus"></i>
          <div class="form-group">
              <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control pickadate pickadate-datelimits" placeholder="Sampai tanggal" >
          </div>
          <select id="metode_pembayaran" class="form-control ml-2" name="metode_pembayaran">
            <option value="">Semua</option> 
            <option value="otomatis">Otomatis</option>
            <option value="manual">Manual</option>
          </select>
        <?php echo form_close(); ?> 
          <table class="table table-hover" id="data_table" >
            <thead>
              <tr>
                <th>No</th>
                <th>Shop ID</th>
                <th>Tanggal</th>
                <th>User</th>
                <th>Harga Total</th>
                <th>Status Pembayaran</th>
                <th>Metode Pembayaran</th>
                <th>Pengiriman</th>
                <th>Option</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php echo "<pre>";
print_r ($this->db->get('master_sale')->result());
echo "</pre>"; ?>
<?php echo form_hidden('csrf_cadangan', $this->security->get_csrf_hash()); ?>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-flash-1.6.1/b-html5-1.6.1/b-print-1.6.1/datatables.min.js"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.js')?>"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.date.js')?>"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.time.js')?>"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/legacy.js')?>"></script>
<script src="<?=base_url('assets/libs/moment/moment.js')?>"></script>
<script src="<?=base_url('assets/libs/daterangepicker/daterangepicker.js')?>"></script>
<script>
  $('.pickadate').pickadate({
    format: 'yyyy-mm-dd',
    selectYears: 8,
    max: [<?=date('Y')?>, <?=date('m')-1?>, <?=date('d')?>]
  });
  $('.pickadate-datelimits').pickadate({
    max: [<?=date('Y')?>, <?=date('m')?>, <?=date('d')?>]
  });
</script>

<script type="text/javascript">
  var status_shop = 'proses';
  var table;
  $(document).ready(function() { 
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true,  
        "orderMulti": true,
        "order" : [[2, 'desc']],
        "ajax": {
            "url": "<?php echo base_url('admintable/data_sale')?>",
            "type": "GET",
            "data": function(data){
              data.shop_status  = status_shop;
              data.mindate      = $('#min').val();
              data.maxdate      = $('#max').val();
              data.metode_pembayaran      = $('#metode_pembayaran').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 0, 7 ], 
            "orderable": false, 
            "searchable": false,
        }],
        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table').DataTable().ajax.reload();  
            }
          },{
            "extend": 'print',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction
          },
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );
    $('.change_status').click(function(event) {
      status_shop = $(this).data('status');
      $('#data_table').DataTable().ajax.reload();  
    });

    $('#min, #max, #metode_pembayaran').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>

