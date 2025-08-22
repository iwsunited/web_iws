<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-airballoon-outline"></i> MANAGEMENT EVENT</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Event</a></li>
            <li class="breadcrumb-item active" aria-current="page">Daftar Undangan</li>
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
          <select name="event" id="event" class="form-control" style="max-width:200px">
          	<?php 
          		$cek = $this->db->get('master_themeundangan');
          		foreach ($cek->result() as $theme) {
          			echo '<option selected value="'.$theme->themeundangan_id.'">'.$theme->themeundangan_title.'</option>';
          		}
          	?>
          </select>
        </div><i class="mdi mdi-dots-vertical"></i>
        <div class="form-group">
          <input type="text" name="pin" id="pin" value="<?=get('pin')?>" class="form-control" placeholder="By PIN">
        </div>
        <i class="mdi mdi-dots-vertical"></i>
        <div class="form-group">
            <input type="text" name="nama" id="nama" value="" class="form-control" placeholder="By Nama" >
        </div>
      <?php echo form_close(); ?> 
      <button 
          type="button" 
          data-toggle="modal" 
          data-title="Edit Hak Akses"
          data-modalSize="modal-md" 
          data-href="<?=base_url('adminmodal/tambah_undangan')?>" 
          id="addBtn" style="display:none" 
          data-target="#ajax-modal">
          <i class="fa fa-edit"></i>
        </button>
      <div class="table-responsive ">
        <table id="data_table" class="display" style="width:100%">
          <thead>
            <tr> 
              <th width="5%">NO.</th>
              <th width="15%">STATUS</th>
              <th width="10%">PIN</th>
              <th width="15%">Nama</th>
              <th width="15%">Telf</th>
              <th width="15%">INFO</th>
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
            "targets": [ 0 ], 
            "orderable": false, 
            "searchable": false,
        }],
        "order": [[4, 'desc']], 
        "ordering" : true,
        "ajax": {
            "url": '<?php echo base_url('admintable/list_undangan')?>',
            "type": "GET",
            "data": function(data){
              data.pin       = $('#pin').val();
              data.nama      = $('#nama').val();
              data.event      = $('#event').val();
            }
        },
        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-plus" title="tambah"> Tambah Peserta</i>',
            "className": 'btn btn-warning float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#addBtn').click();
            }
          },{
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

    $('#pin, #nama').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>