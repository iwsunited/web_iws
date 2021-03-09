<style type="text/css">
  .not-allowed{
    cursor: not-allowed !important;
  }
</style>
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-ticket"></i> TIKET PENGADUAN</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tiket</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<button style="display: none" id="button_add" data-toggle="modal" data-title="Open Tiket" data-href="<?=site_url('user/modal/tiket')?>" data-modalsize="modal-lg" data-target="#ajax-modal"><i class="fa fa-info"></i></button>
<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card" style="display: <?=(get('todo') == 'show_detail')? 'none' : ''?>">
      <div class="card-body">
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%" data-url="<?=base_url('usertable/get_tiket')?>">
            <thead>
              <tr> 
                <th width="10%">STATUS</th> 
                <th width="10%">NO</th> 
                <th width="20%">TANGGAL</th> 
                <th width="30%">TOPIK</th>
                <th width="30%">JUDUL</th>
                <th width="10%">OPSI</th> 
              </tr>
            </thead>
       	 	</table>
      	</div>
    	</div>
  	</div>

  	<div class="card" id="detail_chat" style="display: <?=(get('todo') == 'show_detail')? '' : 'none'?>">
      <?=$this->load->view('library/chat', [], true)?>
  	</div>
  </div>



<script type="text/javascript">
  // var table;
  // $(document).ready(function() {
  //   //datatables
  //   var selectedIds = '';
  //   table = $('#data_table').DataTable({ 
  //       "processing": true, 
  //       "serverSide": true, 
  //       "order": [[1, 'desc']], 
  //       "ajax": {
  //         "url": $('#data_table').data('url'),
  //         "type": "GET",
  //         "data": function(data){
  //             data.filter_status       = $('#filter_status').val();
  //         }
  //       },

  //       "bFilter": true,
  //       "dom": 'lBfrtip', //lBfrtip
  //       "buttons": [
  //         {
  //           "text": '<i class="fa fa-retweet" title="Reload"></i>',
  //           "className": 'btn btn-success float-right ml-1',
  //           "action": function ( e, dt, node, config ) {
  //             $('#data_table').DataTable().ajax.reload();  
  //           }
  //         }
  //       ],
            
  //   }); 

  //   table.buttons().container().appendTo( $('.placing', table.table().container() ) );

  //   });

  //   $('#filter_status').change(function(event) {
  //     $('#data_table').DataTable().ajax.reload();  
  //   });

  var table;
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "order": [[1, 'desc']], 
        "ajax": {
          "url": $('#data_table').data('url'),
          "type": "GET",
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
          },
          <?php 
            $this->db->where('tiket_status', 'open');
            $this->db->where('tiket_userid', secureid());
            $cek = $this->db->get('master_tiket')->num_rows();
            if ($cek == 0){
          ?>
          {
            "text": '<i class="fa fa-plus" title="Open Tiket"></i> Tiket Baru',
            "className": 'btn btn-warning float-right ml-1',
            "action": function ( e, dt, node, config ) {
                $('#button_add').click();
            }
          }
        <?php }else{ ?>
          {
            "text": '<i class="fa fa-plus" title="Open Tiket"></i> Tiket Baru',
            "className": 'btn btn-warning float-right ml-1 disabled not-allowed',
            "action": function ( e, dt, node, config ) {
                
            }
          },
        <?php } ?>
        ],
       
    } );

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    }); 
  </script>