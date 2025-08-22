
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-account-star"></i> USER RESELLER</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Reseller</a></li>
              <li class="breadcrumb-item active" aria-current="page">Semua User</li>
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
          Filter Status 
          <div class="form-group">
          	<button type="button" class="change_status btn btn-info btn-sm" data-status="pending">Pending</button>
	          <button type="button" class="change_status btn btn-success btn-sm" data-status="aktif">Aktif</button>
	          <button type="button" class="change_status btn btn-warning btn-sm" data-status="pasif">Tidak Aktif</button>
	          <button type="button" class="change_status btn btn-primary btn-sm" data-status="">Semua</button>
          </div>
          
          
          <div class="table-responsive ">
            <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/resellerList')?>">
              <thead>
                <tr> 
                  <th width="5%">No</th>
                  <th width="10%">Status</th>
                  <th width="10%">PIN</th>
                  <th width="20%">NAMA MEMBER</th>
                  <th width="15%">TANGGAL</th>
                  <th width="15%">TANGGAL BERAKHIR</th>
                  <th width="20%">SPONSOR</th>
                  <th width="20%">OPSI</th> 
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
  var status = 'pending';
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "order": [[0, 'desc']], 
        "columnDefs": [ 
          {
            "targets": [ 7 ], 
            "orderable": false, 
            "searchable": false,
          } ],
        "select": {
            "style":    'form-control',
            "selector": 'td:first-child'
        },
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.status  			= status;
            }
        },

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
      status = $(this).data('status');
      $('#data_table').DataTable().ajax.reload();  
    });

    });
  </script>