
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">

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
          Filter Tanggal 
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
            <div class="form-group">
              <input type="text" name="dari_tanggal" id="min" value="<?php echo date('Y-m-d', strtotime('-1 day')) ?>" class="form-control pickadate" placeholder="Dari tanggal" >
            </div>&nbsp;<i class="mdi mdi-minus"></i>&nbsp;
            <div class="form-group">
              <input type="text" name="sampai_tanggal" id="max" value="<?php echo date('Y-m-d') ?>" class="form-control pickadate pickadate-datelimits" placeholder="Sampai tanggal" >
            </div>
          <?= form_close(); ?>
          
          
          
          <div class="table-responsive ">
            <table id="data_table_notif" class="display" style="width:100%" data-url="<?=base_url('usertable/get_notifikasi')?>">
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
  var table;
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table_notif').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "order": [[2, 'desc']], 
        "columnDefs": [ {
            "orderable": false,
            "className": 'select-checkbox',
            "targets":   0
        } ],
        "select": {
            "style":    'form-control',
            "selector": 'td:first-child'
        },
        "ajax": {
            "url": $('#data_table_notif').data('url'),
            "type": "GET",
            "data": function(data){
              data.mindate = $('#min').val();
              data.maxdate = $('#max').val();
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
                url: '<?=base_url('userdata/read_notif')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds,mode:'done'},
              })
              .done(function(data) {
                $('#data_table_notif').DataTable().ajax.reload(null, false);
              })
            }
          },{ 
            "extend": 'selected',
            "text": 'Tandai Belum Dibaca',
            "className": 'btn btn-success float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $.ajax({
                url: '<?=base_url('userdata/read_notif')?>',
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
            }
          }
        ],
            
    }); 

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#min, #max').change( function() {
        $('#data_table_notif').DataTable().ajax.reload();  
    } );

    });
  </script>