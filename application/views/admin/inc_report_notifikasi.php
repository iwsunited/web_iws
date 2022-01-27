
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-bell-ring"></i> NOTIFIKASI</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
              <li class="breadcrumb-item active" aria-current="page">Notifikasi</li>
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
          <div class="table-responsive ">
            Filter Status 
            <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
              <select id="status" class="form-control ml-2" name="status">
                <option value="">Semua</option> 
                <option value="done">Terbaca</option>
                <option value="unread" selected>Baru</option>
              </select>
            <?php echo form_close(); ?>
            <table id="data_table_notif" class="display" style="width:100%" data-url="<?=base_url('admintable/get_notifikasi')?>">
              <thead>
                <tr> 
                  <th width="5%">Select</th>
                  <th width="10%">STATUS</th> 
                  <th width="20%">TANGGAL</th> 
                  <th width="50%">ISI</th>
                  <th width="10%">OPSI</th> 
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
    status = 'unread';
    var selectedIds = '';
    table = $('#data_table_notif').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "aaSorting": [[2, 'desc']], 
        "columnDefs": [ 
          {
            "orderable": false,
            "className": 'select-checkbox',
            "targets":   0
          },
          {
            "targets": [ 3,4 ], 
            "orderable": false, 
            "searchable": false,
          }
        ],
        "select": {
            "style":    'form-control',
            "selector": 'td:first-child'
        },
        "ajax": {
            "url": $('#data_table_notif').data('url'),
            "type": "GET",
            "data": function(data){
              data.status = status;
            }
        },

        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          { 
            "extend": 'selectAll',
            "text": 'Tandai Semua',
            "className": 'btn btn-success float-left ml-1',
          },{ 
            "extend": 'selectNone',
             "text": 'Hilangkan Tanda',
            "className": 'btn btn-success float-left ml-1',
          },{ 
            "extend": 'selected',
            "text": 'Tandai Sudah Dibaca',
            "className": 'btn btn-success float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $.ajax({
                url: '<?=base_url('admindata/read_notif')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds,mode:'done'},
              })
              .done(function(data) {
                $('#data_table_notif').DataTable().ajax.reload(null, false);
                $('.notifikasi').load(' .notifikasi > *');
              })
            }
          },{ 
            "extend": 'selected',
            "text": 'Tandai Belum Dibaca',
            "className": 'btn btn-success float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $.ajax({
                url: '<?=base_url('admindata/read_notif')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds,mode:'unread'},
              })
              .done(function(data) {
                $('#data_table_notif').DataTable().ajax.reload(null, false);
              })
            }
          },{
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table_notif').DataTable().ajax.reload(); 
              $('.notifikasi').load(' .notifikasi > *'); 
            }
          }
        ],
            
    }); 

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#status').change( function() {
        status = $('#status').val();
        $('#data_table_notif').DataTable().ajax.reload();
    } );

    });
  </script>