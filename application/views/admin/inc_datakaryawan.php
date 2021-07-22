<div class="row">
  <div class="col-lg-12">
    <section class="card">
      <header class="card-header">

        <h3 class="card-title">Semua Event</h3>
        <p class="card-subtitle"></p>
      </header>

      <div class="card-body table-responsive">
        <div class="row mb-2">
          <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
            <p class="card-text">
              <label>Filter Status : </label>
              <select name="filter_status" id="filter_status" class="form-control" required="required">
                <option value="">Semua</option>
                <option value="active">Aktif</option>
                <option value="blokir">terblokir</option>
                <option value="resign">Resign</option>
              </select>
            </p>    
          </div>
        </div>

        <hr>
        <table class="table table-hover" id='data_table' data-url="<?=base_url('admintable/get_karyawan')?>">
          <thead>
            <tr>
              <th>No</th>
              <th colspan="2">Status</th>
              <th>Hak Akses</th>
              <th>Nama</th>
              <th>Username</th>
              <th>Created</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>
<script type="text/javascript">
  var table;
  var status = '';
  $(document).ready(function() {
    //datatables

    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true,
        "orderMulti": false, 
        "order": [[5, 'desc']], 
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.status      	= $('#filter_status').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 6 ], 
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
          },
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#filter_status').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );
  });
  
</script>