<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">

  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="row">
        <div class="col-12" style="padding: 1.5rem; background-color: #343a40; ">
          <div class="row">
           <div class="col-md-12 col-lg-12" style="padding-left: 0.5rem; padding-top: 0.5rem">
             <div class="breaking-box">
               <div id="carouselbreaking" class="carousel slide" data-ride="carousel">
                 <!--breaking news-->
                 <div class="carousel-inner">
                    <?php 
                  $get_breaking = $this->db->get_where('master_breaking', ['breaking_show' => 'Y']);
                  $no = 1;
                  foreach ($get_breaking->result_array() as $data_breaking) {
                    $active = ($no == 1)? 'active' : '';
                    $link = ($data_breaking['breaking_url'] != '')? $data_breaking['breaking_url'] : '#';
                    $target = ($data_breaking['breaking_url'] != '')? '_blank' : '';
                    echo '
                      <div class="carousel-item '.$active.'">
                         <a style="cursor:pointer" data-toggle="modal" data-title="Breaking news IWS" data-href="'.site_url('user/modal/modal_breaking?id='.$data_breaking['breaking_id']).'" data-target="#ajax-modal">
                            <span class="position-relative mx-2 badge badge-primary rounded-0" style="padding: 6px; margin-right: 10px">
                               '.$data_breaking['breaking_badge'].'
                            </span>
                         </a>
                         <a class="text-white" data-toggle="modal" data-title="Breaking news IWS" style="cursor:pointer"data-href="'.site_url('user/modal/modal_breaking?id='.$data_breaking['breaking_id']).'" data-target="#ajax-modal">
                               '.$data_breaking['breaking_news'].'
                         </a>
                      </div>
                    ';
                    $no++;
                  }
                ?>
                 </div>
                 <!--end breaking news-->
                 
                 <!--navigation slider-->
                 <div class="navigation-box">
                   <!--nav left-->
                   <a class="carousel-control-prev text-white" href="#carouselbreaking" role="button" data-slide="prev">
                       <i class="fa fa-angle-left" aria-hidden="true"></i>
                       <span class="sr-only">Previous</span>
                   </a>
                   <!--nav right-->
                   <a class="carousel-control-next text-white" href="#carouselbreaking" role="button" data-slide="next">
                       <i class="fa fa-angle-right" aria-hidden="true"></i>
                       <span class="sr-only">Next</span>
                   </a>
                 </div>
                 <!--end navigation slider-->
               </div>
             </div>
           </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="margin-bottom: 1rem">
      <div class="card">
        <div class="card-body">
  
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8" style="margin-bottom: 1rem; border-right: 1px solid #ebebeb; ">
        <div class="row">
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div id="slider" class="carousel slide" data-ride="carousel">
              <ol class="carousel-indicators">
                <?php 
                  $count_slide = $this->db->get_where('master_slide', ['slide_show' => 'Y', 'slide_position' => 'home'])->num_rows();
                  for ($i=0; $i < $count_slide; $i++) { 
                    $active = ($i == 0)? 'active' : '';
                    echo '<li data-target="#slider" data-slide-to="'.$i.'" class="'.$active.'"></li>';
                  }
                ?>
              </ol>
              <div class="carousel-inner" role="listbox">
              <?php 
                $get_slide = $this->db->get_where('master_slide', ['slide_show' => 'Y', 'slide_position' => 'home']);
                $no = 1;
                foreach ($get_slide->result_array() as $data_slide) {
                  $active = ($no == 1)? 'active' : '';
                  echo '
                      <div class="carousel-item '.$active.'">
                        <img class="img-fluid" src="'.base_url('assets/uploads/slide/'.$data_slide['slide_image']).'" alt="Loading...">
                        <div class="carousel-caption d-none d-md-block">
                          <h3 class="text-white">'.$data_slide['slide_title'].'</h3>
                        </div>
                      </div>
                  ';
                  $no++;
                }
              ?>
              </div>
            </div>
          </div>
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mt-1 pt-1" id='content-menu'>
            <?php 
              $userdata = userdata();
              $col = ($userdata->member_stockis == 'Y')? 'col-xs-12 col-sm-4 col-md-2 col-lg-2' : 'col-xs-12 col-sm-3 col-md-3 col-lg-3';
            ?>
            <div class="row">
              <div class="col mb-1">
                <a href=""><img width="100%"  onmouseover="this.src='<?=base_url('assets/button/i-learn.png')?>';" onmouseout="this.src='<?=base_url('assets/button/i-learn2.png')?>';" src="<?=base_url('assets/button/i-learn2.png')?>"></a>
              </div>
              <div class="col mb-1">
                <a href="<?=base_url('page/shop')?>"><img width="100%"  onmouseover="this.src='<?=base_url('assets/button/i-shop.png')?>';" onmouseout="this.src='<?=base_url('assets/button/i-shop2.png')?>';" src="<?=base_url('assets/button/i-shop2.png')?>"></a>
              </div>
              <div class="col mb-1">
                <a href="<?=base_url('page/shop_history')?>"><img width="100%"  onmouseover="this.src='<?=base_url('assets/button/shophistory.png')?>';" onmouseout="this.src='<?=base_url('assets/button/shophistory2.png')?>';" src="<?=base_url('assets/button/shophistory2.png')?>"></a>
              </div>
              <?php 
                if (option('pembelian_stokis') == 'enabled'){
                  if ($userdata->member_stockis == 'Y'){
                ?>
                  <div class="col mb-1">
                    <button title="Close Selama Pandemi" disabled="" style="cursor: not-allowed;" class="btn btn-default btn-block btn-md">Order PIN</button>
                    <?php /* <button data-toggle="modal" data-title="Order PIN" data-href="<?=site_url('user/modal/order_pin')?>" data-target="#ajax-modal" class="btn btn-default btn-block btn-md">Order PIN</button>  */
                    ?>
                  </div>
                  <div class="col mb-1">
                    <a href="<?=base_url('transaksi_stockis')?>" class="btn btn-info btn-block btn-md">Transaksi</a>
                  </div>
                  <div class="col mb-1">
                    <a href="<?=base_url('manajemen_pin')?>" class="btn btn-danger btn-block btn-md">Manajemen PIN</a>
                  </div>
                <?php }else{ ?>
                  <div class="col mb-1">
                    <button data-toggle="modal" data-title="Daftar Menjadi Stockis IWS" data-href="<?=site_url('user/modal/daftar_stockis')?>" data-target="#ajax-modal" class="btn btn-info btn-block btn-md">Stockis</button>
                  </div>
                <?php } ?>
              <?php } ?>
            </div>
          </div>  
        </div>
        
      </div>
      <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
        <div class="card">
          <div class="card-body">
            <div class="row"> 
              <h3>Notifikasi</h3>
            </div>
            <div class="table-responsive">
              <table id="zero_config" class="table table-hover table-sm" style="margin-bottom: 20px">
                <thead>
                  <tr>
                    <th>No</th>
                    <th class="text-uppercase"><strong>Tanggal</strong></th>
                    <th class="text-uppercase"><strong>Judul</strong></th>
                    <th class="text-uppercase"><strong>Opsi</strong></th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $this->db->limit(25);
                    $this->db->order_by('notif_statusmember', 'asc');
                    $this->db->order_by('notif_id', 'desc');
                    $get_message = $this->db->get_where('master_notif', ['notif_secureid' => secureid()]); 
                    $no = 1;
                    foreach ($get_message->result() as $data_message) {
                      $text = (strlen($data_message->notif_text) > 80 )? substr($data_message->notif_text, 0, 80).'...' : $data_message->notif_text;
                      $warna = ($data_message->notif_statusmember == 'unread')? option('notif_read') : option('notif_unread');
                      echo '
                        <tr style="color:'.$warna.'">
                          <td>'.$no++.'</td>
                          <td style="font-size:12px">'.nice_date($data_message->notif_created, 'd-m-Y H:i:s').'</td>
                          <td style="font-size:12px">'.$text.'</td>
                          <td style="font-size:12px">
                            <button class="btn btn-sm btn-default" data-toggle="modal" data-title="Notifikasi" data-href="'.site_url('user/modal/notifikasi?id=').$data_message->notif_id.'" data-target="#ajax-modal"><i class="mdi mdi-magnify"></i></button>
                          </td>
                        </tr>
                      ';
                    }
                  ?>
                </tbody>
              </table>
            </div>
            <hr>
            <h3>Bonus Hari Ini</h3>
            <div class="table-responsive">
              <table id="zero_config2" class="table table-hover table-sm" style="margin-bottom: 20px">
                <thead>
                  <tr>
                    <th class="text-uppercase"><strong>Bonus</strong></th>
                    <th class="text-uppercase"><strong>Jumlah</strong></th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $this->db->where('bonus_date >=', date('Y-m-d'));
                    $this->db->order_by('bonus_id', 'desc');
                    $get_bonus = $this->db->get_where('master_bonus', ['bonus_secureid' => secureid()]); 
                    foreach ($get_bonus->result() as $data_bonus) {
                      echo '
                        <tr>
                          <td style="font-size:12px">'.$data_bonus->bonus_name.'</td>
                          <td style="font-size:12px">'.uang($data_bonus->bonus_amount).'</td>
                        </tr>
                      ';
                    }
                  ?>
                </tbody>
                <tfoot>
                  <tr>
                    <?php 

                    $this->db->select('SUM(bonus_amount) as total');
                    $getTotalBonus = $this->db->get_where('master_bonus', ['bonus_secureid' => secureid(), 'date(bonus_date) >=' => date('Y-m-d') ])->row(); ?>
                    <th colspan="2">Total Bonus : <?=uang($getTotalBonus->total)?></th>
                  </tr>
                </tfoot>
              </table>
            </div>
            <div class="clearfix" style="margin-bottom: 1rem;"><hr></div>
            <div class="row text-right">
              <a href="<?=base_url('page/daily_bonus')?>" class="btn btn-success btn-block">Semua Bonus</a>
              <a href="<?=base_url('page/statement_bank')?>" class="btn btn-warning btn-block">History Transfer</a>
            </div>
          </div>
        </div>
      </div>
        </div>
      </div>
  </div>
</div>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-flash-1.6.1/b-html5-1.6.1/b-print-1.6.1/datatables.min.js"></script>
<script type="text/javascript">
  var table;
  table = $('#zero_config').DataTable({ 
    "processing": true, 
    "dom" : "rtp",
    "pageLength" : 5,
  });
  table = $('#zero_config2').DataTable({ 
    "processing": true, 
    "dom" : "rtp",
    "pageLength" : 5,
  });

table.buttons().container().appendTo( $('.placing', table.table().container() ) );
</script>