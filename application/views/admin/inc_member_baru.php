<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-account-multiple"></i> MANAGEMENT MEMBER BARU</h4>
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

<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
      Pencarian 
        <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
        <div class="form-group">
          <input type="date" name="dari_tanggal" id="min" value="<?= date('Y-m-d', strtotime('-1 day')) ?>" class="form-control" placeholder="Dari tanggal" >
        </div>
        <i class="mdi mdi-minus"></i>
        <div class="form-group">
            <input type="date" name="sampai_tanggal" id="max" value="<?= date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
        </div>
      <?php echo form_close(); ?> 

      <div class="table-responsive ">
        <table id="data_table" class="display" style="width:100%">
          <thead>
            <tr> 
              <th width="5%">NO.</th>
              <th width="10%">STATUS</th>
              <th width="15%">TANGGAL</th>
              <th width="10%">PIN</th>
              <th width="15%">Nama</th>
              <th width="15%">KOTA</th>
              <th width="5%">BANK</th>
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
  function kirim_notif(id) {
    event.preventDefault();
    Swal.fire({
      title: 'Kirim Notif ',
      text: "Yakin rekening Salah?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Kirim Notif!'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('admindata/kirim_notif')?>' ,
          data: {"secure_id":id},
          type: 'get',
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
  
  function check_rekening(id) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('admin/check_rekening') ?>',
      type: 'post',
      dataType: 'json',
      data: {"id" : id},
    })
    .done(function( data ) {
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type
      }).then(function(){
        $('#data_table').DataTable().ajax.reload(null, false);
      })
    })
    .always(function(){
      $('body').loading('stop');
    });
  }

  function rek_benar(id) {
    event.preventDefault();
    Swal.fire({
      title: 'Check Rekening ',
      text: "Yakin rekening benar?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Rekening Benar!'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('admindata/success_rekening') ?>',
          type: 'post',
          dataType: 'json',
          data: {"id" : id},
        })
        .done(function( data ) {
          $('#data_table').DataTable().ajax.reload(null, false);
        })
        .always(function(){
          $('body').loading('stop');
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
        "orderMulti": false,
        "columnDefs": [{ 
            "targets": [ 7 ], 
            "orderable": false, 
            "searchable": false,
        }],
        "order": [[5, 'desc']], 
        "ordering" : true,
        "ajax": {
            "url": '<?php echo base_url('admintable/member_baru')?>',
            "type": "GET",
            "data": function(data){
              data.mindate        = $('#min').val();
              data.maxdate        = $('#max').val();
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

    $('#min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload(null, false);  
    } );

  });
</script>