
  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-network"></i> JARINGAN</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
              <li class="breadcrumb-item active" aria-current="page">Jaringan</li>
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
          <div class="table-responsive ">
            Filter  
            <?php echo form_open('', array('method' => 'get','class' => 'form-inline mb-2', 'id' => 'form_cari'), null); ?> 
              <div class="form-group">
                <input type="text" name="pin" id="pin" value="<?=get('pin')?>" class="form-control" placeholder="By PIN">
              </div>
            <?php echo form_close(); ?>
            <table id="data_table" class="display" style="width:100%">
              <thead>
                <tr> 
                  <th width="10%">ID</th>
                  <th width="15%">NAMA</th> 
                  <th width="12%">KOTA</th> 
                  <th width="12%">HP</th>
                  <th width="8%">BV LEFT</th> 
                  <th width="8%">BV RIGHT</th> 
                  <th width="10%">UPLINE ID</th> 
                  <th width="5%">L/R</th> 
                  <th width="20%">JOIN DATE</th> 
                </tr>
              </thead>
              <tbody>
                <?php 
                  $jaringan = $this->jaringanmodel->get_upline_keatas_mode_tabel(get('pin'));
                  if ($jaringan){
                    foreach ($jaringan as $view) {
                      $upline = 'PERUSAHAAN';
                      $posisi = ($view->secure_posisi == '1')? 'L' : 'R';
                      if ($view->secure_upline != '0'){$upline = userdata(['secure_id'=>$view->secure_upline])->secure_username;}
                      echo '<tr>';
                        echo '<td>'.$view->secure_username.'</td>';
                        echo '<td>'.humanize($view->member_nama).'</td>';
                        echo '<td>'.$view->city_name.'</td>';
                        echo '<td>'.'+62'.$view->member_telf.'</td>';
                        echo '<td>'.angka($view->bvjaringan_left).' BV'.'</td>';
                        echo '<td>'.angka($view->bvjaringan_right).' BV'.'</td>';
                        echo '<td>'.$upline.'</td>';
                        echo '<td>'.$posisi.'</td>';
                        echo '<td>'.date('d F Y H:i:s', strtotime($view->secure_created)).'</td>';
                      echo '</tr>';
                    }
                  }
                  ?>
              </tbody>              
            </table>

          </div>
        </div>
      </div>
    </div>
  </div>
<script type="text/javascript">
  // $('#form_cari').submit(function(event) {
  //   event.preventDefault();
  //   window.history.replaceState(null, null, "?pin="+ $('#pin').val());
  //   // $('#data_table').DataTable().ajax.reload();
  // });
  var table;
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": false, 
        "orderMulti": false,
        "order" : [[8, 'desc']], 
        "columnDefs": [ 
        ],
        // "ajax": {
        //     "url": "<?php echo base_url('admintable/get_jaringan')?>",
        //     "type": "GET",
        //     "data": function(data){
        //       data.pin      = $('#pin').val();
        //     }
        // },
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

    $('#pin').change( function() {
        $('#form_cari').submit();  
    } );

    });
  </script>
