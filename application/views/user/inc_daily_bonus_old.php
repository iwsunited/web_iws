  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
  <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">

  <div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-credit-card"></i> BONUS HARIAN LAMA</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Bonus</a></li>
              <li class="breadcrumb-item active" aria-current="page">Bonus Harian Lama</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
    
  <div class="row" style="height: 100vh">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <div class="card">
          <div class="card-body">
          Filter Tanggal 
          <?php echo form_open('', array('class' => 'form-inline mb-2'), null); ?> 
              <div class="form-group">
                <input type="text" name="dari_tanggal" id="min" value="<?php echo date('Y-m-d', strtotime('-7 day', strtotime('2021-02-14'))) ?>" class="form-control pickadate" placeholder="Dari tanggal" >
              </div>&nbsp;<i class="mdi mdi-minus"></i>&nbsp;
              <div class="form-group">
                <input type="text" name="sampai_tanggal" id="max" value="<?php echo date('Y-m-d', strtotime('2021-02-14')) ?>" class="form-control pickadate pickadate-datelimits" placeholder="Sampai tanggal" >
              </div>
          <?= form_close(); ?>
          <div class="table-responsive ">
            <table id="data_table" class="display" style="width:100%">
              <thead>
                <tr> 
                  <th width="2%">NO.</th> 
                  <th width="15%">NAMA BONUS</th> 
                  <th width="25%">TANGGAL DIDAPAT </th>
                  <th width="24%">JUMLAH</th> 
                </tr>
              </thead>
              <tfoot>
                <?php 
                  $userid = secureid();
                  $bonus_terbentuk  = $this->bonusmodel->bonus_terbentuk( $userid );
                  $bonus_ditransfer = $this->bonusmodel->nominal_bonus_transfer($userid, 1);
                  $bonus_pending    = $this->bonusmodel->bonus_pending();
                ?>
                <tr>
                  <th colspan="3" style="border-top:1px solid #000;" class="text-right">BONUS TERBENTUK</th>
                  <th colspan="1" style="border-top:1px solid #000;"><?php echo uang($bonus_terbentuk) ;?></th>
                </tr>
                <tr>
                  <th colspan="3" class="text-right">BONUS DITRANSFER</th>
                  <th colspan="1">
                    <span style="color:green;"><?php echo uang($bonus_ditransfer) ;?></span>
                  </th>
                </tr>
                <tr>
                  <th colspan="3" style="border-bottom:1px solid #000;" class="text-right">BONUS BELUM DITRANSFER</th>
                  <th colspan="1" style="border-bottom:1px solid #000;">
                    <span style="color:orange;"><?php echo uang( $bonus_pending->jumlah_pending ) ;?></span>
                  </th>
                </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
    </div>
  </div>
  

  <script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.js')?>"></script>
  <script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.date.js')?>"></script>
  <script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.time.js')?>"></script>
  <script src="<?=base_url('assets/libs/pickadate/lib/compressed/legacy.js')?>"></script>
  <script src="<?=base_url('assets/libs/moment/moment.js')?>"></script>
  <script src="<?=base_url('assets/libs/daterangepicker/daterangepicker.js')?>"></script>
  <script>
    $('.pickadate').pickadate({
      format: 'yyyy-mm-dd',
      selectYears: 8,
      max: [2021, 1, 14]
    });
    $('.pickadate-datelimits').pickadate({
      max: [2021, 1, 14]
    });
  </script>


  <script type="text/javascript">

    var table;
    $(document).ready(function() {
      //datatables
      table = $('#data_table').DataTable({ 
          "processing": true, 
          "serverSide": true, 
          "order": [[2, 'desc']], 
          "orderMulti": false,
          "ajax": {
              "url": "<?php echo base_url('usertable/get_bonus_harian_old')?>",
              "type": "GET",
              "data": function(data){
                data.mindate = $('#min').val();
                data.maxdate = $('#max').val();
              }
          },
          "columnDefs": [{ 
              "targets": [ 0 ], 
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
            }
          ],
            
    });

    table.buttons().container().appendTo( $('.placing', table.table().container() ) );

    $('#min, #max').change( function() {
        $('#data_table').DataTable().ajax.reload();  
    } );

    });
  </script>