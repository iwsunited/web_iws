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
<?php 
  if($this->session->userdata('type') != 'admin'){
    $the_id = secureid();
  }else{
    if (get('user') != ''){
      $the_id = get('user');
    }else{
      $the_id = '1';
    }
  }
?>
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
                  $this->db->where('bvhistori_userid', $the_id);
                  $this->db->where('date(bvhistori_date)', date('Y-m-d'));
                  $this->db->where('bvhistori_left !=', '0');
                  $this->db->select('SUM(bvhistori_left) as bv_left, COUNT(bvhistori_left) as jml_bvhistori_left');
                  $get_growbv = $this->db->get('master_bvhistori')->row();

                  $this->db->where('bvhistori_userid', $the_id);
                  $this->db->where('date(bvhistori_date)', date('Y-m-d'));
                  $this->db->where('bvhistori_right !=', '0');
                  $this->db->select('SUM(bvhistori_right) as bv_right, COUNT(bvhistori_right) as jml_bvhistori_right');
                  $get_growbv2 = $this->db->get('master_bvhistori')->row();
                  
                ?>
                <tr>
                  <td>Hari Ini</td>
                  <td><?=angka($get_growbv->jml_bvhistori_left).' : '.angka($get_growbv->bv_left).' BV'?></td>
                  <td><?=angka($get_growbv2->jml_bvhistori_right).' : '.angka($get_growbv2->bv_right).' BV'?></td>
                </tr>
                <tr>
                  <?php 
                    $kaki_kiri = 0;
                    $kaki_knan = 0;
                    $this->db->where('kaki_userid', secureid());
                    $getKaki = $this->db->get('master_kaki');
                    if ($getKaki->num_rows() > 0){
                      $datakaki = $getKaki->row();
                      $kaki_kiri = $datakaki->kaki_kiri;
                      $kaki_knan = $datakaki->kaki_kanan;
                    }
                  ?>
                  <td>Sisa BV</td>
                  <td><?=angka($kaki_kiri).' BV'?></td>
                  <td><?=angka($kaki_knan).' BV'?></td>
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

                  $this->db->where('bvhistori_userid', $the_id); 
                  $this->db->group_by('day(bvhistori_date)');
                  $this->db->where('MONTH(bvhistori_date)', $bulan);
                  $this->db->where('YEAR(bvhistori_date)', $tahun);
                  $getNG = $this->db->get('master_bvhistori');
                  $total_kiri = 0;
                  $total_kanan = 0;
                  $total_bvkiri = 0;
                  $total_bvkanan = 0;
                  foreach ($getNG->result() as $data) {
                    $this->db->where('bvhistori_userid', $data->bvhistori_userid);
                    $this->db->where('date(bvhistori_date)', date('Y-m-d', strtotime($data->bvhistori_date)));
                    $this->db->where('bvhistori_left !=', '0');
                    $this->db->select('SUM(bvhistori_left) as totalbv_left, COUNT(bvhistori_left) as jml_bvhistori_left');
                    $the_bv = $this->db->get('master_bvhistori')->row(); 

                    $this->db->where('bvhistori_userid', $data->bvhistori_userid);
                    $this->db->where('date(bvhistori_date)', date('Y-m-d', strtotime($data->bvhistori_date)));
                    $this->db->where('bvhistori_right !=', '0');
                    $this->db->select('SUM(bvhistori_right) as totalbv_right ,COUNT(bvhistori_right) as jml_bvhistori_right');
                    $the_bv2 = $this->db->get('master_bvhistori')->row(); 

                    $total_kiri += $the_bv->jml_bvhistori_left;
                    $total_kanan += $the_bv2->jml_bvhistori_right;
                    $total_bvkiri += $the_bv->totalbv_left;
                    $total_bvkanan += $the_bv2->totalbv_right;
                ?>
                  <tr>
                    <td><?=date('d', strtotime($data->bvhistori_date))?></td> 
                    <td><?=angka($the_bv->jml_bvhistori_left).' : '.angka($the_bv->totalbv_left).' BV'; ?></td>
                    <td><?=angka($the_bv2->jml_bvhistori_right).' : '.angka($the_bv2->totalbv_right).' BV'; ?></td>
                  </tr>
                <?php } ?>
              </tbody>
              <tfoot>
                <tr>
                  <th>TOTAL</th>
                  <th><?=angka($total_kiri).' : '.angka($total_bvkiri).' BV'?></th>
                  <th><?=angka($total_kanan).' : '.angka($total_bvkanan).' BV'?></th>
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
          "orderMulti": false,
          "lengthMenu": [[31, 10, -1], [31, 10, "All"]],
          "bFilter": true,
          <?php if($this->session->userdata('type') == 'admin'){ ?>
            "dom": 'Brt', //lBfrtip
          <?php }else{ ?>
            "dom": 'rt', //lBfrtip
          <?php } ?>
          "buttons": [
            {
              "extend": 'print',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },
            {
              "extend": 'excel',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },{
              "extend": 'copy',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
              "exportOptions": {
                "columns": [ 0, 1, 2, 3 ]
              }
            },{
              "extend": 'pdf',
              "className": 'btn btn-primary float-right ml-1 hidden-phone',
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