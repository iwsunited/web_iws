
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">

  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-briefcase-upload"></i> TRANSFER BONUS</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Bonus</a></li>
              <li class="breadcrumb-item active" aria-current="page">Transfer Bonus</li>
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
            </div>&nbsp;
            <div class="form-group">
            	<select class="form-control" name="filter_status" id="filter_status">
            		<option value="">Semua</option>
            		<option value="pending">Pending</option>
            		<option value="terkirim">Terkirim</option>
                <option value="arsip">Arsip</option>
                <option value="antri" selected="">Antrian</option>
            	</select>
            </div>&nbsp;

            <div class="form-group">
            	<select class="form-control" name="filter_bank" id="filter_bank">
            		<option value="" selected="">Semua</option>
            		<?php 
            			$admin = karyawandata()->karyawan_allowed_bank;
            			if ($admin!= 'ALL'){
	            			$data_admin = explode(',', $admin);
	            			$count = count($data_admin);
	            			for ($i=0; $i < $count; $i++) { 
	            				$this->db->where('bank_id', $data_admin[$i]);
		            			$get = $this->db->get('master_bank')->row();
		            			echo '<option value="'.$get->bank_id.'">'.$get->bank_nama.'</option>';
	            			}
	            		}else{
	            			$get = $this->db->get('master_bank');
	            			foreach ($get->result() as $data_bank) {
	            				echo '<option value="'.$data_bank->bank_id.'">'.$data_bank->bank_nama.'</option>';
	            			}
	            		}
            		?>
            	</select>
            </div>
          <?= form_close(); ?>
          
          
          
          <div class="table-responsive ">
            <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/get_bonus')?>">
              <thead>
                <tr> 
                  <th width="10%">Select</th>
                  <th width="10%">PIN</th>
                  <th width="10%">NAMA MEMBER</th>
                  <th width="15%">TANGGAL</th> 
                  <th width="15%">BONUS</th>
                  <th width="10%">NOMINAL</th>
                  <th width="10%">DATA BANK</th>
                  <th width="5%">STATUS</th> 
                  <th width="40%">OPSI</th> 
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
  var status = 'antri';
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table').DataTable({ 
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
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.mindate      = $('#min').val();
              data.maxdate      = $('#max').val();
              data.status      	= $('#filter_status').val();
              data.bank      		= $('#filter_bank').val();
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
            "text": 'Transfer Sekaligus',
            "className": 'btn btn-info float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $('body').loading();
              $.ajax({
                url: '<?=base_url('admindata/masiv_bonus')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds,mode:'terkirim'},
              })
              .done(function(data) {
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
              })
              .always(function() {
                $('body').loading('stop');
              });
            }
          },{ 
            "extend": 'selected',
            "text": 'Arsipkan Sekaligus',
            "className": 'btn btn-warning float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $('body').loading();
              $.ajax({
                url: '<?=base_url('admindata/masiv_bonus')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds,mode:'arsip'},
              })
              .done(function(data) {
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
              })
              .always(function() {
                $('body').loading('stop');
              });
            }
          },{ 
            "extend": 'selected',
            "text": 'Antrikan Sekaligus',
            "className": 'btn btn-primary float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $('body').loading();
              $.ajax({
                url: '<?=base_url('admindata/masiv_bonus')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds,mode:'antri'},
              })
              .done(function(data) {
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
              })
              .always(function() {
                $('body').loading('stop');
              });
            }
          },{ 
            "extend": 'selected',
            "text": 'Kirim Notif',
            "className": 'btn btn-danger float-left ml-1',
            action: function ( e, dt, button, config ) {
              selectedIds = dt.rows( { selected: true } ).data().pluck(0).toArray();
              $('body').loading();
              $.ajax({
                url: '<?=base_url('admindata/masive_notif')?>',
                type: 'get',
                dataType: 'json',
                data: {selectedIds},
              })
              .done(function(data) {
                Swal.fire({
                  position: 'top-end',
                  type: data.type,
                  icon: data.type,
                  title: data.message,
                  showConfirmButton: false,
                  timer: 1500
                }).then(function(){
                  $('#data_table').DataTable().ajax.reload(null, false);
                })
              })
              .always(function() {
                $('body').loading('stop');
              });
            }
          },{
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table').DataTable().ajax.reload();  
            }
          }
        ],
            
    }); 

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#min, #max, #filter_status ,#filter_bank').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

    });
  </script>