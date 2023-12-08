<style type="text/css">
  .pays:hover{
    background-color: #ebebeb;
  }
  .faded{
    display: none;
  }
  .show{
    display: block;
  }
  .back{
    margin: -8px !important;
  }
  .payment{
    cursor: pointer;
    margin-top: -0.6rem;
  }
  .text-actionable-bold{
    font-weight: 700;
    font-size: 1em;
    color: #666666;
    margin: 0;
    line-height: 1;
  }
  .text-actionable-caption{
    font-weight: 400;
    font-size: 0.8em;
    color: #666666;
    margin: 0;
    line-height: 1;
  }
  .text-price{
    font-size: 20px;
    font-weight: bold;
    color: yellowgreen;
  }
  .order-id{
    font-size: 0.7em;
  }
  .desc{
    background-color: #f9f9f9;
    margin: 0.01em;
    border: 1px solid green;
  }
  .row-1 {
    border: 1px solid rgba(0, 0, 0, 0.137);
    padding: 0.5rem;
    outline: none;
    width: 100%;
    min-width: unset;
    border-radius: 5px;
    background-color: rgba(221, 228, 236, 0.301);
    border-color: rgba(221, 228, 236, 0.459);
    margin: 2vh 0;
    overflow: hidden
  }
  .nomer_va{
    font-weight: bold;
    font-size: 1.5rem;
    font-family: monospace;
    border: 3px solid #ebebeb;
    background-color: transparent;
    text-align: center;
  }
  .copy{
    cursor: pointer;
    font-weight: 700;
    font-family: sans-serif;
    font-size: 15px;
  }
  .header-title{
    font-weight: bold;
    font-family: sans-serif;
  }
  .desc-title{
    font-size: 0.7rem;
    font-family: sans-serif;
    font-weight: 500;
  }
  .nomer_rekening, .atas_nama, .date_limit{
    font-weight: bold;
  }
  .date_limit{
    font-size: 20px;
  }
  #back:hover{
    text-decoration: underline;
  }
  .tab {overflow: hidden; border: 1px solid #ccc; background-color: #f1f1f1;}
  .tabcontent {display: none; padding: 6px 12px; border: 1px solid #ccc;border-top: none;}
  .tab button {background-color: inherit; border: none;outline: none; cursor: pointer; padding: 14px 16px; transition: 0.3s;}
  .tab button:hover {background-color: #ddd;}
  .tab .active {background-color: #ccc;}
  .tabcontent {display: none; padding: 6px 12px;}
  .corner-ribbon {
    position: relative;
  }
  .corner-ribbon__inner {
    left: 0px;
    position: absolute;
    top: 0px;
    height: 4rem;
    width: 4rem;
    overflow: hidden;
  }

  .corner-ribbon__ribbon {
    left: 1rem;
    position: absolute;
    top: 1rem;
    height: 1.5rem;
    width: 5.656rem;
    transform: translate(-38px, -8px) rotate(-45deg);
    background-color: #d1d5db;
    text-align: center;
  }
</style>
<?php
  $userdata = userdata();
  $mode_bayar_bni = '';
  $mode_bayar_bca = '';
  $this->db->join('master_payment', 'payment_id = formregis_payment', 'left');
  $userget = $this->db->get_where('master_formregis', ['formregis_secureid' => $userdata->secure_id]);
  $mode_va = '';
  if ($userget->num_rows() == 0){
    $show_chanel = 'show active';
    $show_pay = '';
    $uang = '';
    $no_va = '';
    $no = '';
    $nama = '';
    $formregis_secureid = '';
    $formregis_payment_icon = '';
    $formregis_formregis_datelimit = '';
  }else{
    $formregis = $userget->row();
    if ($formregis->formregis_payment == 0){
      $show_chanel = 'show active';
      $show_pay = '';
      $uang = '';
      $no_va = '';
      $no = '';
      $nama = '';
      $formregis_secureid = '';
      $formregis_payment_icon = '';
      $formregis_formregis_datelimit = '';
    }else{
      $show_chanel = ($formregis->formregis_payment == '')? 'show active' : '';
      $show_pay = ($formregis->formregis_payment != '')? 'show active' : '';

      $mode_bayar_bni = ($formregis->formregis_payment == 1)? 'display : block' : 'display: none';
      $mode_bayar_bca = ($formregis->formregis_payment == 2)? 'display : block' : 'display: none';
      
      $harganya = '100000';
      
      $uang = uang($harganya);
      $kode_va = json_decode($formregis->payment_code)->no;
      $no_va = $kode_va.'1'.sprintf("%07d", $formregis->formregis_secureid);
      
      $formregis_secureid = $formregis->formregis_secureid;
      $formregis_payment_icon = $formregis->payment_icon;
      $formregis_formregis_datelimit = $formregis->formregis_datelimit;

      $no = json_decode($formregis->payment_code)->no;
      $nama = json_decode($formregis->payment_code)->nama;
    }
  }
?>
<script type="text/javascript">
  function cek_bayar(){
    $.ajax({
      url: '<?=base_url('userdata/cek_status_bayar_regis') ?>',
      type: 'post',
      dataType: 'json',
      data: {trx_id : '<?=$formregis->formregis_secureid?>'},
    })
    .done(function( data ) {
      if (data.status) {
        // clearInterval(theInterval);
        $('body').loading();
        Swal.fire({
          title: 'Status Pembayaran',
          html: data.message,
          icon: data.type
        }).then(function(){
          location.reload();
        })
      }
    })
    .always(function(){
      $('body').loading('stop');
    });
  }
</script>
<?php $this->load->model('perhitunganmodel'); $ci =& get_instance(); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
  <div class="row background-opaciti">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="row">
        <div class="col-12" style="padding: 1.5rem; background-color: #99bfe6; ">
          <div class="row">
           <div class="col-md-12 col-lg-12" style="padding-left: 0.5rem; padding-top: 0.5rem">
             <div class="breaking-box">
               <div id="carouselbreaking" class="carousel slide" data-ride="carousel">
                 <!--breaking news-->
                 <div class="carousel-inner">
                    <?php 
                    $this->db->order_by('breaking_id', 'desc');
                  $get_breaking = $this->db->get_where('master_breaking', ['breaking_show' => 'Y']);
                  $no = 1;
                  foreach ($get_breaking->result_array() as $data_breaking) {
                    $active = ($no == 1)? 'active' : '';
                    $link = ($data_breaking['breaking_url'] != '')? $data_breaking['breaking_url'] : '#';
                    $target = ($data_breaking['breaking_url'] != '')? '_blank' : '';
                    echo '
                      <div class="carousel-item '.$active.'">
                         <a style="cursor:pointer" data-toggle="modal" data-title="Breaking news IWS" data-href="'.base_url('user/modal/modal_breaking?id='.$data_breaking['breaking_id']).'" data-target="#ajax-modal">
                            <span class="position-relative mx-2 badge badge-primary rounded-0" style="padding: 6px; margin-right: 10px; font-size:12px">
                               '.$data_breaking['breaking_badge'].'
                            </span>
                         </a>
                         <a class="text-white" data-toggle="modal" data-title="Breaking news IWS" style="cursor:pointer; font-size:13px" data-href="'.base_url('user/modal/modal_breaking?id='.$data_breaking['breaking_id']).'" data-target="#ajax-modal">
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
    <!-- Column -->
    <div class="col-sm-12 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-row">
            <div class="round align-self-center round-success display-7"><i class="ti-wallet"></i></div>
            <div class="ml-3 p-10 align-self-center">
              <h4 class="mb-0">Today Total Pair</h4>
              <span>Pasangan</span>
            </div>
            <div class="ml-auto align-self-center">
              <h2 class="font-medium mb-0"><?=$ci->perhitunganmodel->view_pasangan($userdata->secure_id)?> Pair</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="col-sm-12 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-row">
            <div class="round align-self-center round-danger display-7"><i class="ti-user"></i></div>
            <div class="ml-3 p-10 align-self-center">
              <h4 class="mb-0">Total Referral</h4>
              <span>Sponsor</span>
            </div>
            <div class="ml-auto align-self-center">
              <h2 class="font-medium mb-0"><?=$ci->perhitunganmodel->view_sponsor($userdata->secure_id)?> Member</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="col-sm-12 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-row">
            <div class="round align-self-center round-warning display-7"><a style="color:#fff" href="<?=base_url('page/isaldo')?>"><i class="mdi mdi-alpha-i fa-2x"></i></a></div>
            <div class="ml-3 p-10 align-self-center">
              <h4 class="mb-0"><a href="<?=base_url('page/isaldo')?>">i-Saldo</a></h4>
              <span>Saldo Bonus Generasi & Titik</span>
            </div>
            <div class="ml-auto align-self-center text-center"><a href="<?=base_url('page/isaldo')?>">
              <h2 class="font-medium mb-0"><?=uang($ci->isaldomodel->getSaldo($userdata->secure_id));?></h2></a>
              <br><span style="text-decoration: underline; cursor: pointer;" data-toggle="modal" data-title="Top Up Saldo" data-href="<?=base_url('user/modal/topup')?>" data-target="#ajax-modal" >Top Up</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="col-sm-12 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-row">
            <div class="round align-self-center round-info display-7"><i class="mdi mdi-alpha-e fa-2x"></i></div>
            <div class="ml-3 p-10 align-self-center">
              <h4 class="mb-0">e-Vi </h4>
              <span>Electronic Voucher IWS</span>
            </div>
            <div class="ml-auto align-self-center">
              <h2 class="font-medium mb-0"><?=angka($ci->evimodel->getSaldo($userdata->secure_id))?></h2>
              <br><a style="text-decoration: underline; cursor: pointer;" href="<?=base_url('page/evi')?>">Redeem</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Column -->
    <!-- Column -->
    <div class="col-sm-12 col-md-6" style="display:none">
      <div class="card">
        <div class="card-body">
          <div class="d-flex flex-row">
            <div class="round align-self-center round-info display-7"><?=medal($userdata->secure_medal)?></div>
            <div class="ml-3 p-10 align-self-center">
              <h4 class="mb-0">Tropy</h4>
              <span>Anda Sudah Mengikuti <?=$userdata->secure_medal?> Pelatihan</span>
            </div>
            <div class="ml-auto align-self-center">
              <h2 class="font-medium mb-0"></h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Column -->
  </div>

  <div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="margin-bottom: 1rem">
      <div class="card">
        <div class="card-body">
  
          <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
              <?php //if (!is_verified(secureid())){ 
                  //if ((verified_status() == '-') || (verified_status() == 'failed')){
                //<div class="text-center p-3 text-danger mb-1" style="background-color: #ebebeb;"><h4 class="">VERIFIKASI DATA KTP ANDA</h4> <a data-toggle="modal" data-modalsize="modal-md" data-title="Verifikasi KTP" data-href="<?=base_url('user/modal/verifikasi_ktp')" class="" data-target="#ajax-modal" href="javascript:void(0)">Disini</a></div>
              //}else if(verified_status() == 'pending'){
                //echo '<div class="text-center p-3 text-danger mb-1" style="background-color: #ebebeb;"><h4 class="">KTP ANDA DALAM TAHAP VERIFIKASI</h4></div>';
              //}} ?> 
            </div>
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
                        $this->db->order_by('slide_order', 'asc');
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
                    $col = ($userdata->member_stockis == 'Y')? 'col-xs-12 col-sm-4 col-md-2 col-lg-2' : 'col-xs-12 col-sm-3 col-md-3 col-lg-3';
                  ?>
                  <?php if ($userdata->secure_access != '101'){ ?>
                  <div class="row">
                    <div class="col mb-1">
                      <a href="<?=base_url('main/ilearn')?>" target="_blank"><img width="100%"  onmouseover="this.src='<?=base_url('assets/button/i-learn.png')?>';" onmouseout="this.src='<?=base_url('assets/button/i-learn2.png')?>';" src="<?=base_url('assets/button/i-learn2.png')?>"></a>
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
                          <?php /* <button data-toggle="modal" data-title="Order PIN" data-href="<?=base_url('user/modal/order_pin')?>" data-target="#ajax-modal" class="btn btn-default btn-block btn-md">Order PIN</button>  */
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
                          <button data-toggle="modal" data-title="Daftar Menjadi Stockis IWS" data-href="<?=base_url('user/modal/daftar_stockis')?>" data-target="#ajax-modal" class="btn btn-info btn-block btn-md">Stockis</button>
                        </div>
                      <?php } ?>
                    <?php } ?>
                  </div>
                <?php } ?>
                </div>  
                <div>
                  <!-- <hr>
                  <div class="card-header bg-transparent text-center font-weight-bold"><h5>Panduan</h5></div>
                  <center><hr style="width: 20%;margin-top: -10px;" class="text-blink"></center>
                  <div class="row">
                    <div class="col-md-3 mb-2">
                      <a href="<?=base_url('main/panduan/iBca')?>" target="_blank"><img width="100%"  onmouseover="this.src='<?=base_url('assets/button/i-bca.png')?>';" onmouseout="this.src='<?=base_url('assets/button/i-bca.png')?>';" src="<?=base_url('assets/button/i-bca.png')?>"></a>
                    </div> 
                  </div> -->
                  <div class="row mt-2">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                      <hr>
                      <?php if ($userdata->secure_access == '101'){ ?>
                      <div class="card">
                        <div class="card-body">
                          <h3 class="text-blink text-white p-3">Pembayaran Formulir Pendaftaran IWS United</h3>
                          <h6 style="font-weight: normal;">Batas akhir permbayaran Anda : <b><?=date('d-m-Y H:i:s', strtotime($userdata->secure_created."+24 Hours"));?> </b><br>
                          Silahkan Lakukan Pembayaran Menggunakan Pilihan Metode Pembayaran Dibawah Ini : </h6><hr>
                          <div id="nav-channel" class="faded <?=$show_chanel?>" style="margin-top: 20px;">
                            <?php 
                              $this->db->where('payment_status', 'T');
                              $this->db->where('payment_mode', 'o');
                              $this->db->where('payment_id !=', '10');
                              $get = $this->db->get('master_payment');

                              foreach ($get->result() as $data_payment) {
                            ?>
                            <style type="text/css">
                              .payment{
                                border : 1px solid #ebebeb;
                              }
                            </style>
                              <div class="row pays" style="cursor:pointer;" onclick="click_payments('<?=$data_payment->payment_id?>')">
                                <div class="col-3">
                                  <img class="img-fluid" src="<?=base_url('assets/uploads/payment/').$data_payment->payment_icon?>" /></div>
                                <div class="col-9 p-2">
                                  <span class="text-actionable-bold"><?=$data_payment->payment_name?></span> <br><span class="text-actionable-caption"><?=$data_payment->payment_desc?></span></div>
                              </div>

                              <script type="text/javascript">
                                function click_payments(payment) {
                                  $('body').loading();
                                  secureid = '<?=$userdata->secure_id?>';
                                  $.ajax({
                                    url: '<?=base_url('paymentapi/choose_regis') ?>',
                                    type: 'post',
                                    dataType: 'json',
                                    data: {payment,secureid},
                                  })
                                  .done(function( data ) {
                                    if (data.status){
                                      $('#payment_total_price').html(data.price);
                                      $('.image_bank').attr('src', data.bank);
                                      $('.date_limit').html(data.date_limit);
                                      if (data.mode == 'mode_va'){
                                        if (payment == 1){
                                          $('.mode_va_bni').show();
                                          $('.mode_va_bca').hide();
                                        }else{
                                          $('.mode_va_bca').show();
                                          $('.mode_va_bni').hide();
                                        }
                                        $('.mode_manual').hide();
                                        $('#nomer_va').val(data.nomer_va);
                                      }
                                      $('#nav-show').addClass('show active');
                                      $('#nav-channel').removeClass('show active');
                                      $('.nav-show').loading();
                                      $('.order_id_text').html(secureid);
                                    }else{
                                      Swal.fire({
                                        title: 'Pembelian',
                                        html: data.message,
                                        icon: data.type
                                      }).then(function(){
                                        location.reload();
                                      })
                                    }
                                  })
                                  .always(function(){
                                    $('body').loading('stop');
                                  });
                                }
                              </script>
                            <?php } ?>
                              <div class="row pays" style="cursor:pointer;" onclick="bayar_nanti()">
                                <div class="col-3">
                                  <img class="img-fluid" width="80px" src="<?=base_url('assets/uploads/payment/paylater.jpg')?>" /></div>
                                <div class="col-9 p-2">
                                  <span class="text-actionable-bold">Bayar Nanti</span> <br><span class="text-actionable-caption">Bayar Nanti dengan pembelian produk pertama</span></div>
                              </div>

                              <script type="text/javascript">
                                function bayar_nanti(argument) {
                                  event.preventDefault();
                                  $('body').loading();
                                  secureid = '<?=$userdata->secure_id?>';
                                  $.ajax({
                                    url: '<?=base_url('paymentapi/skip_pay') ?>',
                                    type: 'post',
                                    dataType: 'json',
                                    data: {secureid},
                                  })
                                  .done(function( data ) {
                                    Swal.fire({
                                      title: data.heading,
                                      html: data.message,
                                      icon: data.type
                                    }).then(function(){
                                      if (data.status) {window.location.href = '<?=base_url('page/shop')?>';}
                                    })
                                  })
                                  .always(function(){
                                    $('body').loading('stop');
                                  });
                                }
                              </script>
                          </div>
                          
                          <div class="tab-pane faded <?=$show_pay?>" id="nav-show" role="tabpanel" aria-labelledby="nav-show-tab">
                            <div class="row row-1" >
                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="row order-id">
                                  <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                                    Order ID : 
                                  </div>
                                  <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
                                    <span class="order_id_text"><?=$formregis_secureid?></span>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <hr>
                            <div class="row">
                              <div class="col-12 text-center">
                                <img class="img-fluid image_bank" src="<?=base_url('assets/uploads/payment/'.$formregis_payment_icon)?>" /> 
                              </div>
                              
                              <div class="col-12 mode_va" style="<?=$mode_va?>">
                                <div class="text-center"> 
                                  <b><h4>Nomer Virtual Akun</h4></b> <br>
                                  <input type="text" id="nomer_va" class="nomer_va" value="<?=$no_va?>">
                                  <br>
                                  <span onclick="copy_text('nomer_va')" class="copy">COPY</span>
                                </div>
                              </div>

                              <div class="col-12 text-center">
                                <br>
                                Total Pembayaran <br>
                                <span class="text-right text-price" id="payment_total_price"><?=$uang?></span>
                              </div>
                              <div class="col-12 text-center mt-2">
                                Silahkan lakukan pembayaran sebelum jam<br>
                                <span class="date_limit"><?=date('d-m-Y H:i', strtotime($formregis_formregis_datelimit));?></span>
                              </div>
                              <div class="col-12 text-center">
                                <a href="javascript:void(0)" id="back" class="text-blink text-white p-1">Ubah Cara Pembayaran</a>
                                <script type="text/javascript">
                                  $('#back').click(function(event) {
                                    secureid = '<?=$userdata->secure_id?>';
                                    Swal.fire({
                                      title: '<strong>Ubah Cara Pembayaran ?</strong>',
                                      icon: 'question',
                                      html: '',
                                      showCloseButton: true,
                                      showCancelButton: true,
                                      focusConfirm: true,
                                      confirmButtonText: 'Ya!',
                                      cancelButtonText: 'Tidak'
                                    }).then((result) => {
                                      if (result.value) {
                                        event.preventDefault();
                                        $('body').loading();
                                        $.ajax({
                                          url: '<?=base_url('paymentapi/change_method_regis') ?>',
                                          type: 'post',
                                          dataType: 'json',
                                          data: {secureid},
                                        })
                                        .done(function( data ) {
                                          if (data.status) {$('#nav-show').removeClass('show active');
                                        $('#nav-channel').addClass('show active');}else{location.reload();}
                                        })
                                        .always(function(){
                                          $('body').loading('stop');
                                          clearInterval(theInterval);
                                        });
                                        
                                      }
                                    })
                                  });
                                </script>
                              </div>
                            </div>

                            <div class="mode_va row row-1" style="<?=$mode_va?>">
                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center butx">
                                <i>Klick Jika Anda Sudah Melakukan Transfer dengan Virtual Account</i> <br><br>
                                <button class="btn btn-success" onclick="cek_bayar()">CEK PEMBAYARAN</button>
                              </div>
                              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center spix" style="display:none">
                                <i class="fa fa-spinner fa-spin"></i> <br>
                                System Sedang Cek Pembayaran Anda, Mohon menunggu.
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <?php } ?>

                      <div class="card">
                        <div class="card-header bg-transparent text-center font-weight-bold"><h5>Bilik Informasi</h5></div>
                        <center><hr style="width: 20%;margin-top: -10px;" class="text-blink"></center>
                        <div class="card-body"> 
                          <?php 
                            $this->db->order_by('bilik_id', 'desc');
                            $this->db->where('bilik_for', 'user');
                            foreach($this->db->get('master_bilik')->result() as $bilik){
                          ?>
                          <h6 class="card-title"><?=$bilik->bilik_title?></h6>
                          <p class="card-text"><?=$bilik->bilik_text?></p>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
            </div>
            <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
              <?php if ($userdata->secure_access != '101'){ ?>
                <div class="card">
                  <div class="card-body">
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
              <?php } ?>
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
