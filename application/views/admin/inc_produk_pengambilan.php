
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-cart-outline"></i> KELOLA PENGAMBILAN PRODUK</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Penjualan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pengambilan Produk</li>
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
          Filter Data: <br>
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
            <div class="form-group">
              <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
            </div>
            <i class="mdi mdi-minus"></i>
            <div class="form-group">
                <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
            </div>
            <div class="form-group">&nbsp;<i class="mdi mdi-minus"></i>&nbsp;
            <button type=" button" class="change_status btn btn-info btn-sm" data-status="cetak">Cetak BASTP</button>&nbsp;
            <button type=" button" class="change_status btn btn-success btn-sm" data-status="sukses">Sukses</button>
          </div>
          <?php echo form_close(); ?> 
          
          
          <br><br>
          <table class="table table-hover" id="data_table" >
            <thead>
              <tr>
                <th>No</th>
                <th>Status</th>
                <th>Shop ID</th>
                <th>Tanggal</th>
                <th>User</th>
                <th>Harga Total</th>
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



<script type="text/javascript">
  var status_kurir = '<?=(get('type') != '')? get('type') : 'cetak' ?>';
  var table;
  $(document).ready(function() { 
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true,  
        "orderMulti": false,
        "order" : [[2, 'desc']],
        "ajax": {
            "url": "<?php echo base_url('admintable/sale_pengambilan')?>",
            "type": "GET",
            "data": function(data){
              data.status_kurir  = status_kurir;
              data.mindate      = $('#min').val();
              data.maxdate      = $('#max').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 0, 5, 6 ], 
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
      status_kurir = $(this).data('status');
      window.history.replaceState(null, null, "?type="+status_kurir);
      $('#data_table').DataTable().ajax.reload();  
    });

    $('#min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>

