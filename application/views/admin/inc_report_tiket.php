<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-ticket"></i> REPORT TIKET</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item" aria-current="page">Report</li>
            <li class="breadcrumb-item active" aria-current="page">Tiket</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
  
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card" style="display: <?=(get('todo') == 'show_detail')? 'none' : ''?>">
      <div class="card-body">
        <div class="row">
          <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
            Filter Status
            <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
                <div class="form-group">
                  <select class="form-control" name="status" id="status">
                    <option value="" selected="">Semua</option>
                    <option value="open">Open</option>
                    <option value="close">Close</option>
                  </select>
                </div>
                <div class="form-group">
                  <input type="date" name="dari_tanggal" id="min" class="form-control" placeholder="Dari tanggal" >
                </div>
                <i class="mdi mdi-minus"></i>
                <div class="form-group">
                    <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
                </div>
              <?= form_close(); ?>
            </div>
          </div>
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('admintable/get_rtiket')?>">
            <thead>
              <tr> 
                <th width="5%">STATUS</th> 
                <th width="10%">NO</th> 
                <th width="10%">TANGGAL</th> 
                <th width="10%">PIN</th> 
                <th width="20%">NAMA</th> 
                <th width="20%">TOPIK</th>
                <th width="30%">JUDUL</th>
                <th width="20%">HANDLE BY</th>
              </tr>
            </thead>
       	 	</table>
      	</div>
    	</div>
  	</div>

  	<div class="card" id="detail_chat" style="display: <?=(get('todo') == 'show_detail')? '' : 'none'?>">
      <?=$this->load->view('library/chat', [], true)?>
  	</div>
  </div>
</div>

<script type="text/javascript">
  var table;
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
              data.status       = $('#status').val();
              data.mindate      = $('#min').val();
              data.maxdate      = $('#max').val();
          }
        },
        "columnDefs": [{ 
            "targets": [ 4, 7 ], 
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
          },
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    });

    $('#min, #max, #status').change(function(event) {
      $('#data_table').DataTable().ajax.reload();  
    });
  </script>
