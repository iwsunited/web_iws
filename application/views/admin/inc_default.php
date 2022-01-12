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
              <label>Filter Pesan : </label>
              <select name="filterstatus" id="filterstatus" class="form-control" required="required">
                <option value="">Semua</option>
                <option value="read">Terbaca</option>
                <option value="unread">Belum Terbaca</option>
              </select>
            </p>    
          </div>
        </div>

        <hr>
        <table class="table table-hover" id='data_table' data-url="<?=base_url('admintable/all_event')?>">
          <thead>
            <tr>
              <th>No</th>
              <th>Status</th>
              <th>Title</th>
              <th>Creator</th>
              <th>Created</th>
              <th>Updated</th>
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
          <?php if ($this->accessmodel->CheckHakAccess('insert')){ ?>
            {
              "text": '<i class="fa fa-plus"> Add',
              "className": 'btn btn-success float-right ml-1',
              "action": function ( e, dt, node, config ) {
                  $('body').loading();
                  $.ajax({
                    url: '<?=base_url('admindata/create_page/')?>',
                    type: 'get',
                    dataType: 'json',
                    data: {for: 'event'},
                  })
                  .done(function(data) {
                    $('#data_table').DataTable().ajax.reload(null, false);
                  })
                  .always(function() {
                    $('body').loading('stop');
                  });  
              }
            }
          <?php } ?>
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

  });
  
</script>