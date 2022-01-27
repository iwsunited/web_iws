<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-credit-card"></i> PERUBAHAN REKENING</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Member</a></li>
            <li class="breadcrumb-item active" aria-current="page">Perubahan Rekening</li>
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
            <input type="text" name="pin" id="pin" value="" class="form-control" placeholder="By PIN">
        </div>
        <i class="mdi mdi-dots-vertical"></i>
        <div class="form-group">
            <input type="text" name="nama" id="nama" value="" class="form-control" placeholder="By Nama" >
        </div>
        <select id="status" class="form-control ml-2" name="status">
            <option value="">Semua</option> 
            <option value="validasi" selected="">Validasi</option>
            <option value="sukses">Success</option>
            <option value="failed">Ditolak</option>
          </select>
      <?php echo form_close(); ?> 

      <div class="table-responsive ">
        <table id="data_table" class="display" style="width:100%">
          <thead>
            <tr> 
              <th width="5%">NO.</th>
              <th width="5%">STATUS</th>
              <th width="10%">TANGGAL</th>
              <th width="10%">MEMBER</th>
              <th width="15%">BANK</th>
              <th width="15%">NAMA REKENING</th> 
              <th width="15%">NOMER REKENING</th>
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
        "order": [[2, 'desc']], 
        "ajax": {
            "url": '<?php echo base_url('admintable/user_rekening')?>',
            "type": "GET",
            "data": function(data){
              data.filter_pin       = $('#pin').val();
              data.filter_nama      = $('#nama').val();
              data.status           = $('#status').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 4,5,6, 7 ], 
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

    $('#pin, #nama, #status').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>