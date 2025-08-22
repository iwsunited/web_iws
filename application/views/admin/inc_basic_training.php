<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-book"></i> BASIC TRAINING</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Basic Training</li>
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
        <label>Status</label>
        <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 

        <select class="form-control" name="status" id="status">
          <option value="">All</option>
          <option value="T">Dapat</option>    
          <option value="F">Tidak</option>    
        </select>
        <?=form_close();?>
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%">
            <thead>
              <tr> 
                <th width="5%">NO.</th>
                <th width="10%">ID IWS</th>
                <th width="10%">Nama Member</th>
                <th width="10%">Tanggal Masuk</th>
                <th width="5%">Opsi</th>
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
            "url": '<?php echo base_url('admintable/basic_training')?>',
            "type": "GET",
            "data": function(data){
              data.filter_pin       = $('#pin').val();
              data.filter_nama      = $('#nama').val();
              data.filter_status      = $('#status').val();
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
          }
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#pin, #nama, #status').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>