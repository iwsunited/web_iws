<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-wallet"></i> BUKU KAS KELUAR</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Keuangan</a></li>
            <li class="breadcrumb-item active" aria-current="page">BKK</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
      Pencarian 
        <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
        <div class="form-group">
          <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d', strtotime('-1 day')) ?>" class="form-control" placeholder="Dari tanggal" >
        </div>
        <i class="mdi mdi-minus"></i>
        <div class="form-group">
            <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
        </div>
      <?php echo form_close(); ?> 

      <div class="table-responsive ">
        <table id="data_table" class="display" style="width:100%">
          <thead>
            <tr> 
              <th width="10%">NO.</th>
              <th width="5%">STATUS</th>
              <th width="10%">TANGGAL</th>
              <th width="15%">KETERANGAN</th>
              <th width="15%">NOMINAL</th>
              <th width="5%">OPSI</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
</div>

<script type="text/javascript">
  var table;

  $(document).ready(function() {
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "columnDefs": [{ 
            "targets": [ 0,5 ], 
            "orderable": false, 
            "searchable": false,
        }],
        "order": [[2, 'desc']], 
        "ordering" : true,
        "ajax": {
            "url": '<?php echo base_url('admintable/jurnalumum')?>',
            "type": "GET",
            "data": function(data){
              data.mindate        = $('#min').val();
              data.maxdate        = $('#max').val();
            }
        },
        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-retweet reloadDataTable" title="Reload"></i>',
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

    $('#min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload(null, false);  
    } );

  });
</script>