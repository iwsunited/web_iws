<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-account-multiple"></i> MANAGEMENT MEMBER VAKUM</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Member</a></li>
            <li class="breadcrumb-item active" aria-current="page">Member Vakum</li>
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
        Filter 
        <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
        <div class="form-group">
          <select class="form-control" name="status" id="status">
            <option value="" selected="">Semua</option>
            <option value="pending">Pending</option>
            <option value="sukses">Sukses</option>
          </select>
        </div>
        <?php echo form_close(); ?> 

      <div class="table-responsive ">
        <table id="data_table" class="display" style="width:100%">
          <thead>
            <tr> 
              <th width="5%">NO.</th>
              <th width="15%">TANGGAL</th>
              <th width="10%">STATUS</th>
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
  function aktifkan_member(id) {
    event.preventDefault();
    Swal.fire({
      title: 'Aktifkan Member Vakum',
      text: "Yakin aktifkan member lagi?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Aktifkan!'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('admindata/aktifkan_member_vakum')?>',
          data: {id},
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
        "orderMulti": false,
        "columnDefs": [{ 
            "targets": [ 7 ], 
            "orderable": false, 
            "searchable": false,
        }],
        "order": [[1, 'desc']], 
        "ordering" : true,
        "ajax": {
            "url": '<?php echo base_url('admintable/member_vakum')?>',
            "type": "GET",
            "data": function(data){
              data.status        = $('#status').val();
            }
        },
        "bFilter": true,
        "dom": 'lBfrtip',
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

    $('#status').change( function() {
        $('#data_table').DataTable().ajax.reload(null, false);  
    } );

  });
</script>