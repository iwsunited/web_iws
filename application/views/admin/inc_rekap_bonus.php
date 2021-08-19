
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-file-document"></i> REKAP BONUS</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Bonus</a></li>
              <li class="breadcrumb-item active" aria-current="page">Rekap Bonus</li>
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
            <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
          </div>
        <?= form_close(); ?>
        
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/get_rekap_bonus')?>">
            <thead>
              <tr> 
                <th width="5%">NO</th>
                <th width="10%">NAMA BANK</th>
                <th width="10%">TOTAL TERKIRIM</th>
                <th width="10%">TOTAL ARSIP</th>
                <th width="10%">TOTAL PENDING</th> 
                <th width="10%">TOTAL ANTRI</th>
              </tr>
            </thead>
            <tfoot>
            	<tr><td colspan="5"></td><td class="text-right">Tanggal : <label id="mindate"><?php echo date('Y-m-d') ?></label></td></tr>
            </tfoot>
       	 	</table>
      	</div>
    	</div>
      <div class="card-body">
        <hr>
        <h2>Antrian Dari Tanggal Sebelumnya</h2> <br>
        <div class="table-responsive">
          <table id="data_table2" class="display" style="width:100%" data-url="<?=base_url('admintable/get_rekap_bonus_antri')?>">
            <thead>
              <tr> 
                <th width="5%">NO</th>
                <th width="10%">TANGGAL</th>
                <th width="10%">NAMA BANK</th>
                <th width="10%">TOTAL ARSIP</th>
              </tr>
            </thead>
            <tfoot>
              <tr>
                <tr><td colspan="3"></td><td class="text-left">Total : <label id="total_rekap"></label></td></tr>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
  	</div>
  </div>
</div>

<script type="text/javascript">
  var table;
  var status = 'antri';
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "order": [[1, 'desc']], 
        "columnDefs": [ 
          {
            "targets": [ 0 ], 
            "orderable": false, 
            "searchable": false,
          } ],
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.mindate      = $('#min').val();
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
            "action" : newexportaction, footer: true
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },
        ],
            
    }); 

    table2 = $('#data_table2').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "order": [[1, 'desc']], 
        "ajax": {
            "url": $('#data_table2').data('url'),
            "type": "GET",
            "data": function(data){
              data.mindate      = $('#min').val();
            }
        },
        "footerCallback": function ( row, data, start, end, display ) {
          var api = this.api(), data;
          var json = table2.ajax.json();
          console.log(json.data.total);
        },
        "columnDefs": [ 
          {
            "targets": [ 0 ], 
            "orderable": false, 
            "searchable": false,
          } ],
        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "extend": 'print',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "action" : newexportaction, footer: true
          },
        ],
            
    }); 

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );
    table2.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#min').change( function() {
        $('#data_table').DataTable().ajax.reload();  
        $('#data_table2').DataTable().ajax.reload();  
    } );

    });
  </script>