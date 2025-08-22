<style type="text/css">
	td p {
		margin-bottom: 0px;
	}
</style>
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-cash-check"></i> WITHDRAWL RSP</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">RSP</a></li>
            <li class="breadcrumb-item active" aria-current="page">Withdrawl RSP</li>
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
	            <input type="text" name="pin" id="pin" value="<?=get('pin')?>" class="form-control" placeholder="By PIN">
	        </div>
	        <i class="mdi mdi-dots-vertical"></i>
	        <div class="form-group">
	            <input type="text" name="nama" id="nama" value="" class="form-control" placeholder="By Nama" >
	        </div>
	      <?php echo form_close(); ?> 
        
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/member_rsp_withdrawl')?>">
            <thead>
              <tr> 
                <th width="5%">No</th>
                <th width="10%">STATUS</th>
                <th>PIN</th>
                <th width="20%">NAMA MEMBER</th>
                <th width="15%">RSP</th> 
                <th width="15%">Rupiah</th> 
                <th width="15%">BANK</th> 
                <th width="20%">Tgl Request</th> 
                <th>OPSI</th> 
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
      "order": [[3, 'desc']], 
      "columnDefs": [ 
        {
          "targets": [ 0 ], 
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
            data.filter_pin       = $('#pin').val();
            data.filter_nama      = $('#nama').val();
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

  $('#pin, #nama').change( function() {
      $('#data_table').DataTable().ajax.reload();  
  } );

  });
</script>