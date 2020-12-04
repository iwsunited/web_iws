<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-settings"></i> PIN TERSEDIA</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Pin</a></li>
            <li class="breadcrumb-item active" aria-current="page">PIN Tersedia</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
  
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <?php if ( $this->accessmodel->CheckHakAccess('insert')): ?>

    <div class="card">
      <div class="card-body">
        <h3 class="card-title">BUAT PIN BARU</h3>

        <?php echo form_open('', array('id' => 'GenerateForm'), null); ?>
        <div class="row">
          <div class="col-md-4 col-lg-4">
            <input type="hidden" name="generate_leader" id="inputGenerate_leader" value="no">
            <select name="generate_jenis" id="inputgenerate_jenis" class="form-control" required="required">
              <option value="Perusahaan">Perusahaan</option>
              <option value="Stockis">Stokis</option>
            </select>
          </div>
          <div class="col-md-2 col-lg-2">
            <input type="text" name="jumlah_generate" id="input" class="form-control" required="required" placeholder="Jumlah" required>
          </div>
          <div class="col-md-2 col-lg-2">
            <select class="form-control" id="select_paket" name="select_paket" required="required">
              <?php 
                $get_paket = $this->db->get('master_paket');
                foreach ($get_paket->result() as $data_paket) {
                  echo '<option value="'.$data_paket->paket_id.'">'.$data_paket->paket_nama.'</option>';
                }
              ?>
              
            </select>
          </div>
          <div class="col-md-2 col-lg-2">
            <select class="form-control" id="select_produk" name="select_produk" required="required">
              
              <?php 
                $this->db->where('produk_bonus', 'pinserial');
                foreach ($this->db->get('master_produk')->result() as $data) {
                 echo '<option value="'.$data->produk_id.'">'.$data->produk_name.'</option>';
                }
              ?>
            </select>
          </div>
          <div class="col-md-2 col-lg-2">
            <button type="button" id="submitGenerate" class="btn btn-info">GENERATE</button>
          </div>
        </div>
      </form>
      <script type="text/javascript">
      $("#submitGenerate").click(function(){
        var formData = $('#GenerateForm').serialize();
        $('body').loading();
        $.ajax({
          url: "<?php echo site_url('admindata/generate_pin') ?>" ,
          data: formData + "&submit=true",
          type: "post",
        })
        .done(function( data ) {
          $('input[name=csrf_iws]').val( data.csrf_data );
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type
          }).then(function(){
            if (data.status) {location.reload();}
          })
        })
        .always(function(){
          $('body').loading('stop');
          
        });
      });
      </script>
      <hr>
      <?php endif ?>
      <?php echo $this->session->flashdata('send_message'); ?>
  
      <h4>Filter Pin</h4>
      <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
        <div class="form-group">
          Jenis Paket : &nbsp; <select name="filter_paket" class="form-control" id="filter_paket">
            <option value="all" selected="">Semua</option>
            <?php 
              foreach ($get_paket->result() as $data_paket) {
                $selected = (get('filter_paket') == $data_paket->paket_id)? 'selected' : '';
                echo '<option '.$selected.' value="'.$data_paket->paket_id.'">'.$data_paket->paket_nama.'</option>';
              }
            ?>
          </select> 
        </div>
        &nbsp; 
        <div class="form-group">
          Jenis Pin : &nbsp; <select name="filter_pin" class="form-control" id="filter_pin">
            <option value="all">Semua</option>
            <option <?=(get('filter_pin') == 'Perusahaan')? 'selected' : '' ?> value="Perusahaan">Perusahaan</option>
            <option <?=(get('filter_pin') == 'Stockis')? 'selected' : '' ?> value="Stockis">Stockis</option>
          </select> 
        </div>
      <?php echo form_close(); ?>
      
      <div class="table-responsive ">
        <table class="table table-hover" id='data_table' data-url="<?=base_url('admintable/all_pin')?>">
          <thead>
            <tr> 
              <th width="5%">No</th>
              <th width="10%">JENIS PAKET</th>
              <th width="10%">PIN</th>
              <th width="20%">NOMOR SERI</th>
              <th width="15%">JENIS PIN</th>
              <th width="15%">TGL DIBUAT</th>
              <th width="10%">KIRIM PIN</th>
            </tr>
          </thead>
        </table>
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
        "order": [[5, 'desc']], 
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.filter_pin      = $('#filter_pin').val();
              data.filter_paket    = $('#filter_paket').val();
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
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },
          {
            "extend": 'excel',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },{
            "extend": 'copy',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },{
            "extend": 'pdf',
            "className": 'btn btn-primary float-right ml-1 hidden-phone',
            "exportOptions": {
              "columns": [ 0, 1, 2, 3, 4, 5 ]
            }
          },
          <?php if ($this->accessmodel->CheckHakAccess('insert')){ ?>
            {
              "text": '<i class="fa fa-plus"> Add',
              "className": 'btn btn-success float-right ml-1',
              "action": function ( e, dt, node, config ) {
                  $('body').loading();
                  $.ajax({
                    url: '<?=base_url('admindata/create_page/')?>',
                    type: 'get',
                    dataType: 'json',
                    data: {for: 'event'},
                  })
                  .done(function(data) {
                    $('#data_table').DataTable().ajax.reload();
                  })
                  .always(function() {
                    $('body').loading('stop');
                  });  
              }
            }
          <?php } ?>
        ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#filter_pin, #filter_paket').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>