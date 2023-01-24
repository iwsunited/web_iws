<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive ">
          <table id="data_table2" class="display" style="width:100%">
            <thead>
              <tr> 
                <th width="5%">NO</th>
                <th width="10%">ID</th>
                <th width="15%">NAMA</th> 
                <th width="8%">BV LEFT</th> 
                <th width="8%">BV RIGHT</th> 
                <th width="10%">UPLINE ID</th> 
                <th width="5%">L/R</th> 
                <th width="20%">JOIN DATE</th> 
                <th width="10%">LEVEL</th> 
              </tr>
            </thead>
            <tbody>
              <?php 
                $jaringan = $this->jaringanmodel->get_downline(get('pin'));
                echo "<pre>";
                print_r ($this->db->query('CONNECTION_ID')->result_array());
                echo "</pre>";
                if ($jaringan){
                  $no = 1;
                  foreach ($jaringan as $d => $view) {
                    $posisi = ($view['posisi'] == '1')? 'L' : 'R';
                    echo '<tr>';
                      echo '<td>'.$no.'</td>';
                      echo '<td>'.$view['pin_member'].'</td>';
                      echo '<td>'.humanize($view['nama_member']).'</td>';
                      echo '<td>'.angka($view['bv_left']).' BV'.'</td>';
                      echo '<td>'.angka($view['bv_right']).' BV'.'</td>';
                      echo '<td>'.$view['PIN_upline'].'</td>';
                      echo '<td>'.$posisi.'</td>';
                      echo '<td>'.date('d F Y H:i:s', strtotime($view['tanggal_join'])).'</td>';
                      echo '<td>'.$view['level'].'</td>';
                    echo '</tr>';
                    $no++;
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
  var table;
  $(document).ready(function() {
    //datatables
    var selectedIds = '';
    table = $('#data_table2').DataTable({ 
        "processing": true, 
        "serverSide": false, 
        "orderMulti": false,
        "aLengthMenu": [
            [25, 50, 100, 200, -1],
            [25, 50, 100, 200, "All"]
        ],
        "iDisplayLength": 100,
        "order" : [[0, 'asc']], 
        "columnDefs": [ 
          { "type": "date", "targets": 7  },
          { "orderable": false, "targets": [3,4]  },
        ],
        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table2').DataTable().ajax.reload(); 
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

    $('#pin').change( function() {
        $('#form_cari').submit();  
    } );

    });
  </script>