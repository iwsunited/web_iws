<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-account-network"></i> PERTUMBUHAN JARINGAN</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Jaringan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pertumbuhan Jaringan</li>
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

          <h3>Pertumbuhan Jaringan Hari Ini</h3>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th><?=date('d/m/Y')?></th>
                  <th>Kiri</th>
                  <th>Kanan</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  // Get Total Today

                  if($this->session->userdata('type') != 'admin'){
                    $this->db->where('growth_userid', userid());
                  }else{
                    $this->db->where('growth_userid', '1');
                  }
                  $this->db->where('date(growth_date)', date('Y-m-d'));
                  $this->db->select('SUM(growth_left) as hari_kiri, SUM(growth_right) as hari_kanan');
                  $get_grow = $this->db->get('master_growth')->row();
                  // Get Total This Month
                  if($this->session->userdata('type') != 'admin'){
                    $this->db->where('growth_userid', userid());
                  }else{
                    $this->db->where('growth_userid', '1');
                  }
                  $this->db->where('month(growth_date)', date('m'));
                  $this->db->where('YEAR(growth_date)', date('Y'));

                  $this->db->select('SUM(growth_left) as total_kiri, SUM(growth_right) as total_kanan');
                  $get_grow2 = $this->db->get('master_growth')->row();


                  $hari_kiri    = $get_grow->hari_kiri; 
                  $hari_kanan   = $get_grow->hari_kanan;
                  $total_kiri   = $get_grow2->total_kiri;
                  $total_kanan  = $get_grow2->total_kanan;
                ?>
                <tr>
                  <td>Hari Ini</td>
                  <td><?=$hari_kiri?></td>
                  <td><?=$hari_kanan?></td>
                </tr>
                <tr>
                  <td>Total Bulan Ini</td>
                  <td><?=$total_kiri?></td>
                  <td><?=$total_kanan?></td>
                </tr>
              </tbody>
            </table>
          </div> 
          <hr>
          <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
              <h3>Filter :</h3>
              <?php 
                $bulan = (get('bulan') != '')? get('bulan') : date('m');
                $tahun = (get('tahun') != '')? get('tahun') : date('Y');
              ?>
              <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
                <div class="form-group">
                  <select name="bulan" class="form-control" id="bulan">
                    <option value="1" <?=($bulan == 1)? 'selected' : '' ?>>Januari</option>
                    <option value="2" <?=($bulan == 2)? 'selected' : '' ?>>Febuari</option>
                    <option value="3" <?=($bulan == 3)? 'selected' : '' ?>>Maret</option>
                    <option value="4" <?=($bulan == 4)? 'selected' : '' ?>>April</option>
                    <option value="5" <?=($bulan == 5)? 'selected' : '' ?>>Mei</option>
                    <option value="6" <?=($bulan == 6)? 'selected' : '' ?>>Juni</option>
                    <option value="7" <?=($bulan == 7)? 'selected' : '' ?>>Juli</option>
                    <option value="8" <?=($bulan == 8)? 'selected' : '' ?>>Agustus</option>
                    <option value="9" <?=($bulan == 9)? 'selected' : '' ?>>September</option>
                    <option value="10" <?=($bulan == 10)? 'selected' : '' ?>>Oktober</option>
                    <option value="11" <?=($bulan == 11)? 'selected' : '' ?>>November</option>
                    <option value="12" <?=($bulan == 12)? 'selected' : '' ?>>Desember</option>
                  </select>
                </div>
                <i class="mdi mdi-minus"></i>
                <div class="form-group">
                  <select name="tahun" class="form-control" id="tahun">
                    <?php for ($thn=2019; $thn <= date('Y'); $thn++) {
                      $selected = ($tahun == $thn)? 'selected' : ''; 
                      echo '<option value="'.$thn.'" '.$selected.'>'.$thn.'</option>';
                    } ?>
                    
                  </select>
                </div>
              <?php echo form_close(); ?> 
            </div>
          </div>
          <hr>
          <div class="table-responsive ">
            <table id="data_table" class="display" style="width:100%">
              <thead>
                <tr> 
                  <th>TANGGAL</th>  
                  <th width="30%">JARINGAN KIRI</th>
                  <th width="30%">JARINGAN KANAN</th> 
                </tr>
              </thead>
              <tbody>
                <?php

                  if($this->session->userdata('type') != 'admin'){
                    $this->db->where('growth_userid', secureid());
                  }else{
                    $this->db->where('growth_userid', '1'); 
                  }
                  $this->db->group_by('day(growth_date)');
                  $this->db->where('MONTH(growth_date)', $bulan);
                  $this->db->where('YEAR(growth_date)', $tahun);
                  $getNG = $this->db->get('master_growth');
                  $total_kiri = 0;
                  $total_kanan = 0;
                  foreach ($getNG->result() as $data) {
                    $this->db->where('date(growth_date)', date('Y-m-d', strtotime($data->growth_date)));
                    $this->db->where('growth_left', '1');
                    $this->db->where('growth_userid', $data->growth_userid);
                    
                    $jumlah_kiri = $this->db->get('master_growth')->num_rows();

                    $this->db->where('date(growth_date)', date('Y-m-d', strtotime($data->growth_date)));
                    $this->db->where('growth_right', '1');
                    $this->db->where('growth_userid', $data->growth_userid);
                    
                    $jumlah_kanan = $this->db->get('master_growth')->num_rows();
                ?>
                  <tr>
                    <td><?=date('d', strtotime($data->growth_date))?></td> 
                    <td><?php $total_kiri += $jumlah_kiri; echo $jumlah_kiri; ?></td>
                    <td><?php $total_kanan += $jumlah_kanan; echo $jumlah_kanan; ?></td>
                  </tr>
                <?php } ?>
              </tbody>
              <tfoot>
                <tr>
                  <th>TOTAL</th>
                  <th><?=$total_kiri?></th>
                  <th><?=$total_kanan?></th>
                </tr>
              </tfoot>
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
          "processing": false, 
          "serverSide": false, 
          "order": [[0, 'desc']], 
          "orderMulti": true,
          "lengthMenu": [[30, 10, -1], [30, 10, "All"]],
          "bFilter": true,
          <?php if($this->session->userdata('type') == 'admin'){ ?>
            "dom": 'lBfrtip', //lBfrtip
          <?php }else{ ?>
            "dom": 'lfrtip', //lBfrtip
          <?php } ?>
          "buttons": [
            {
              "extend": 'print',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },
            {
              "extend": 'excel',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },{
              "extend": 'copy',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },{
              "extend": 'pdf',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            }
          ],
              
      });

      table.buttons().container().appendTo( $('.placing', table.table().container() ) );
      
      $('#bulan, #tahun').change( function() {
          location.replace('?bulan='+$('#bulan').val()+'&tahun='+$('#tahun').val());
      } );

    });
  </script>