<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-logout"></i>WITHDRAW i-SALDO</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">i-Saldo</a></li>
            <li class="breadcrumb-item active" aria-current="page">Withdrawl Saldo</li>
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
                <option value="">Semua</option>
                <option value="pending" selected="">Pending</option>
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
                <th width="15%">OPSI</th> 
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

  function trf_isaldo(id,userid) {
    event.preventDefault();
    status = 'success';
    Swal.fire({
      title: 'Transfer Sekarang ?',
      text: "Pastikan Uang sudah tertransfer sebelum klick tombol ini",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Transfer!'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('isaldodata/kirim_withdrawl')?>',
          data: {id,userid,status},
          type: 'post',
          dataType: 'json',
          success: function(data){
            Swal.fire({
              position: 'top-end',
              type: data.type,
              icon: data.type,
              title: data.message,
              showConfirmButton: false,
              timer: 1500
            }).then(function(){
              $('#data_table').DataTable().ajax.reload(null, false);
            })
            $('body').loading('stop');
          }
        }); 
      }
    }) 
  }

  function batalkan_isaldo(id,userid) {
    event.preventDefault();
    status = 'failed';
    Swal.fire({
      title: 'Batalkan Withdrawl ?',
      text: "Apakah anda akan membatalkan withdrawl member?",
      icon: 'error',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Ya, Batalkan!'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('isaldodata/kirim_withdrawl')?>',
          data: {id,userid,status},
          type: 'post',
          dataType: 'json',
          success: function(data){
            Swal.fire({
              position: 'top-end',
              type: data.type,
              icon: data.type,
              title: data.message,
              showConfirmButton: false,
              timer: 1500
            }).then(function(){
              $('#data_table').DataTable().ajax.reload(null, false);
            })
            $('body').loading('stop');
          }
        }); 
      }
    }) 
  }

  var table;
  $(document).ready(function() {
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "order": [[1, 'desc']], 
        "orderMulti": false,
        "ajax": {
            "url": "<?php echo base_url('admintable/get_isaldo')?>",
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