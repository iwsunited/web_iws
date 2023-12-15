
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
          <div class="row">
            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
            Filter Tanggal  
            <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
              <div class="form-group">
                <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
              </div>
              <i class="mdi mdi-minus"></i>
              <div class="form-group">
                  <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
              </div>
            <?php echo form_close(); ?> 
            </div>
            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 text-right">
              <button class="btn btn-danger antrian" style="display:none">ANTRIKAN BONUS KEMARIN</button>
            </div>
          </div>
        </div>
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/get_rekap_bonus')?>">
            <thead>
              <tr> 
                <th width="5%">NO</th>
                <th width="5%">TANGGAL</th>
                <th width="10%">NAMA BANK</th>
                <th width="10%">TOTAL TERKIRIM</th>
                <th width="10%">TOTAL ARSIP</th>
                <th width="10%">TOTAL PENDING</th> 
                <th width="10%">TOTAL ANTRI</th>
              </tr>
            </thead>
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
                <th width="10%">TOTAL ANTRI</th>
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
              data.maxdate      = $('#max').val();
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
              data.maxdate      = $('#max').val();
            }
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

    $('#min, #max').change( function() {
      $('#data_table').DataTable().ajax.reload();  
      $('#data_table2').DataTable().ajax.reload();  
    });

    $('.antrian').click(function(event) {
      event.preventDefault();
      $('body').loading();
      $.ajax({
        url: '<?=base_url('admin/postdata/bonusmodel/antrikan_bonus_kemarin') ?>',
        type: 'post',
        dataType: 'json',
        data: {value:''},
      })
      .done(function( data ) {
        console.log(data);
      })
      .always(function(){
        $('body').loading('stop');
        console.log('DONE');
      });
    });

    });
  </script>