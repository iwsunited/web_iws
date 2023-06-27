<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-account-multiple"></i> MANAGEMENT MEMBER</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Member</a></li>
            <li class="breadcrumb-item active" aria-current="page">Semua Member</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
  #data_table tbody tr td .btn{
    width: 35px !important;
    margin: 2px;
  }
</style>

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
        </div><i class="mdi mdi-dots-vertical"></i>
        <div class="form-group">
          <select id="aktif" class="form-control">
            <option value="">Default</option>
            <option value="1">Tidak Aktif Lebih dari 1 Th</option>
            <option value="2">Tidak Aktif Lebih dari 2 Th</option>
          </select>
        </div>
        <i class="mdi mdi-dots-vertical"></i>
        <div class="form-group">
          <select id="passed" class="form-control">
            <option value="">Semua Bonus</option>
            <option value="T">Lolos Bonus Generasi dan Titik</option>
            <option value="F">Tidak Lolos Bonus Generasi dan Titik</option>
          </select>
        </div>
      <?php echo form_close(); ?> 

      <div class="table-responsive ">
        <table id="data_table" class="display" style="width:100%">
          <thead>
            <tr> 
              <th width="5%">NO.</th>
              <th width="7%">PIN</th>
              <th width="10%">Nama</th>
              <th width="10%">SPONSOR</th>
              <th width="5%">BV</th>
              <th width="5%">i-Saldo</th>
              <th width="5%">RSP</th>
              <th width="5%">KIRI</th>
              <th width="5%">KANAN</th>
              <th width="15%">TANGGAL JOIN</th>
              <th width="15%">LAST ONLINE</th>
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

  $(document).ready(function() {
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "orderMulti": false,
        "columnDefs": [{ 
            "targets": [ 4,5,6,10 ], 
            "orderable": false, 
            "searchable": false,
        }],
        // SUdah pernah buat sorting untuk RSP dan BV tapi selalu error
        "order": [[1, 'desc']], 
        "ordering" : true,
        "ajax": {
            "url": '<?php echo base_url('admintable/userlist')?>',
            "type": "GET",
            "data": function(data){
              data.filter_pin       = $('#pin').val();
              data.filter_nama      = $('#nama').val();
              data.filter_aktif      = $('#aktif').val();
              data.filter_passed      = $('#passed').val();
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

    $('#pin, #nama, #aktif, #passed').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>