
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-cart-outline"></i> KELOLA PENGIRIMAN RSP</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola RSP</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pengiriman RSP</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<!-- End #header-sec --> 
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
        <?php echo form_close(); ?>
        <div class="table-responsive">
          Status Pengiriman :  <br>
          <button type=" button" class="change_status btn btn-info btn-sm" data-status="cetak">Cetak BASTP</button>
          <button type=" button" class="change_status btn btn-danger btn-sm" data-status="resi">Masukkan Resi</button>
          <button type=" button" class="change_status btn btn-primary btn-sm" data-status="on_transit">Proses Kurir</button>
          <button type=" button" class="change_status btn btn-success btn-sm" data-status="sukses">Terkirim</button>
          <button type=" button" class="change_status btn btn-default btn-sm" data-status="">Semua</button>
          <br><br>
          <table class="table table-hover" id="data_table" >
            <thead>
              <tr>
                <th>No</th>
                <th>Status</th>
                <th>Shop ID</th>
                <th>Tanggal</th>
                <th>User</th>
                <th>Harga Total</th>
                <th>Produk</th>
                <th>Kurir</th>
                <th>Option</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>



<script type="text/javascript">
  function input_resi(shopID,orderID,ulangi=''){
    title_old = (ulangi != '')? ulangi : '';
    Swal.fire({
      title: (ulangi != '')? 'Update nomer resi?' : 'Masukkan nomer Resi' ,
      input: 'text',
      text:  orderID,
      inputValue: title_old,
      inputAttributes: {
        autocapitalize: 'off',
      },
      showCancelButton: true,
      confirmButtonText: 'SIMPAN',
      preConfirm: (resi) => {
        return fetch(`<?=base_url('admindata/input_resi')?>`, {
          method: "POST",
          body: JSON.stringify({shopID,resi})
          
        })
          .then(response => {
            if (!response.ok) {
              throw new Error(response.statusText)
            }
            return response.json()
          })
          .catch(error => {
            Swal.showValidationMessage(
              `Request failed: ${error}`
            )
          })
      },
      allowOutsideClick: () => !Swal.isLoading()
    }).then((results) => {
      if (results.value){
        Swal.fire({
          title: results.value.message,
        }).then(() => {
          if (results.value.status){
            $('#data_table').DataTable().ajax.reload(null, false);
          }
        });

      }
    })
  }
  var status_kurir = '<?=(get('type') != '')? get('type') : 'cetak' ?>';
  var table;
  $(document).ready(function() { 
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true,  
        "orderMulti": false,
        "order" : [[2, 'desc']],
        "ajax": {
            "url": "<?php echo base_url('admintable/sale_pengiriman')?>",
            "type": "GET",
            "data": function(data){
              data.status_kurir  = status_kurir;
              data.sale_type = 'RSP';
              data.pin      = $('#pin').val();
              data.nama      = $('#nama').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 0, 5, 6, 7, 8 ], 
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
    $('.change_status').click(function(event) {
      status_kurir = $(this).data('status');
      window.history.replaceState(null, null, "?type="+status_kurir);
      $('#data_table').DataTable().ajax.reload();  
    });

    $('#pin, #nama').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>

