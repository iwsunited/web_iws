

<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi mdi-basket"></i> PEMBELIAN</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pembelian</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
  
<div class="row" style="height: 100vh">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('usertable/get_pembelian')?>">
            <thead>
              <tr> 
                <th width="20%">Tanggal Pembelian</th> 
                <th width="10%">Status</th> 
                <th width="20%">Order ID</th>
                <th width="20%">Nominal</th>
                <th width="20%">No. Faktur</th>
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
  var status = 'sukses';
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "order": [[2, 'desc']], 
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.status      = status;
            }
        },
        "columnDefs": [{ 
            "targets": [ 3,5 ], 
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
          }
        ],
            
    }); 

    });
  </script>