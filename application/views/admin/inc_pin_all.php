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

    <div class="card">
      <div class="card-body">
      <h4>Filter Pin</h4>
      <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
        <div class="form-group">
          Jenis Paket : &nbsp; <select name="filter_paket" class="form-control" id="filter_paket">
            <option value="all" selected="">Semua</option>
            <?php 
            $this->db->where('paket_active', 'T');
            $get_paket = $this->db->get('master_paket');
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
        "orderMulti": false,
        "order": [[5, 'desc']], 
        "ajax": {
            "url": $('#data_table').data('url'),
            "type": "GET",
            "data": function(data){
              data.filter_pin      = $('#filter_pin').val();
              data.filter_paket    = $('#filter_paket').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 6 ], 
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

    $('#filter_pin, #filter_paket').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

  });
</script>