
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-calendar-check"></i> LAPORAN BONUS TERKIRIM</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Laporan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Bonus Terkirim</li>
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
          Filter Tanggal 
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
          <div class="form-group">
            <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
          </div>
          <i class="mdi mdi-minus"></i>
          <div class="form-group">
              <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
          </div>
        <?php echo form_close(); ?> 
          <table class="table table-hover" id="data_table" >
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal Terbentuk</th>
                <th>Tanggal Dikirim</th>
                <th>PIN</th>
                <th>Nama Member</th>
                <th>Bank</th>
                <th>Nama Rekening</th>
                <th>No Rekening</th>
                <th>Bonus</th>
                <th>Jumlah Transfer</th>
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
  var table;
  $(document).ready(function() { 
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true,  
        "orderMulti": false,
        "order" : [[0, 'desc']],
        "ajax": {
            "url": "<?php echo base_url('admintable/report_bonus_terbayar')?>",
            "type": "GET",
            "data": function(data){
              data.mindate      = $('#min').val();
              data.maxdate      = $('#max').val();
              data.status      = 'terkirim';
            }
        },
        "columnDefs": [{ 
            "targets": [ 0,1,2,3,4,5,6,7,8,9 ], 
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

    $('#min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>

