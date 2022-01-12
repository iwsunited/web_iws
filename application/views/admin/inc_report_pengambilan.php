
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-file-presentation-box"></i> REPORT PENGAMBILAN PRODUK</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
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
          <table class="table table-hover" id="data_table" >
            <thead>
              <tr>
                <th width="5%">No</th>
                <th width="10%">BASTP</th>
                <th width="5%">PIN</th>
                <th width="15%">Member</th>
                <th width="10%">Tanggal Ambil</th>
                <th width="5%">Jumlah</th>
                <th width="5%">Serial Produk</th>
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
  var status_kurir = 'sukses';
  var table;
  $(document).ready(function() { 
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true,  
        "orderMulti": false,
        "order" : [[2, 'desc']],
        "ajax": {
            "url": "<?php echo base_url('admintable/report_pengambilan')?>",
            "type": "GET",
            "data": function(data){
              data.status_kurir  = status_kurir;
              data.mindate      = $('#min').val();
              data.maxdate      = $('#max').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 0, 5 ], 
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

