<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-login"></i>TOPUP i-SALDO</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">i-Saldo</a></li>
            <li class="breadcrumb-item active" aria-current="page">TOP UP Saldo</li>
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
          <?=form_open('', array('class' => 'form-inline mb-2'), null); ?> 
            <div class="form-group">
              <select class="form-control" name="status" id="status">
                <option value="" selected="">Semua</option>
                <option value="pending" >Pending</option>
                <option value="success">Sukses</option>
                <option value="failed">Gagal</option>
              </select>
            </div>
          <?= form_close(); ?>
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%">
            <thead>
              <tr> 
                <th width="2%">NO.</th> 
                <th width="25%">TANGGAL</th>
                <th width="10%">STATUS</th> 
                <th width="25%">USERS</th> 
                <th width="28%">JUMLAH</th> 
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
        "order": [[2, 'desc']], 
        "orderMulti": false,
        "ajax": {
            "url": "<?php echo base_url('admintable/get_topup')?>",
            "type": "GET",
            "data": function(data){
              data.status = $('#status').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 0 ], 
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

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#status').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>