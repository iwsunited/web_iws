<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-basket-fill"></i> KATEGORI PRODUK</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Produk</a></li>
            <li class="breadcrumb-item active" aria-current="page">Kategori Produk</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<button style="display: none" id="button_add" data-toggle="modal" data-title="Tambah Kategori" data-href="<?=base_url('adminmodal/produk_cat')?>" data-modalsize="modal-lg" data-target="#ajax-modal"><i class="fa fa-info"></i></button>
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
	      <div class="table-responsive ">
	        <table id="data_table" class="display" style="width:100%">
	          <thead>
	            <tr> 
	              <th width="5%">NO.</th>
	              <th width="10%">NAMA KATEGORI</th>
	              <th width="10%">DESKRIPSI</th>
	              <th width="5%">OPSI</th>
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
        "order": [[1, 'desc']], 
        "ajax": {
            "url": '<?php echo base_url('admintable/kategori_produk')?>',
            "type": "GET",
            "data": function(data){
              data.filter_pin       = $('#pin').val();
              data.filter_nama      = $('#nama').val();
              data.status           = $('#status').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 3 ], 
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
          },{
            "text": '<i class="fa fa-plus"> Add',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
                $('#button_add').click();
            }
          }
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#pin, #nama, #status').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>