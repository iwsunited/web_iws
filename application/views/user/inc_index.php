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
            <div class="round align-self-center round-info display-7"><i class="mdi mdi-alpha-r fa-2x"></i></div>
            <div class="ml-3 p-10 align-self-center">
              <h4 class="mb-0">Bonus RO </h4>
              <span>Bonus Repeat Order IWS</span>
            </div>
            <?php if ($ci->widgetmodel->getROPoint($userdata->secure_id, 'point') != 0){ ?>
              <div class="ml-auto align-self-center">
                <h2 class="font-medium mb-0"><?=uang($ci->widgetmodel->getROPoint($userdata->secure_id,'amount'))?></h2>
                <br><?=angka($ci->widgetmodel->getROPoint($userdata->secure_id, 'point'))?> Point 
                <?php if ($ci->widgetmodel->getActiveRO($userdata->secure_id) != 'Expired'){ ?>
                  (<span class="text-success"><?=$ci->widgetmodel->getExpRO($userdata->secure_id)?></span>)
                <?php }else{ ?>
                  (<span class="text-danger">EXPIRED</span>)
                <?php } ?>
              </div>
            <?php }else{ ?>
              <div class="ml-auto align-self-center">
                <h2 class="font-medium mb-0"><a href="<?=base_url('page/shop')?>">Aktivasi Sekarang</a></h2>
              </div>
            <?php } ?>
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
                              <div class="row pays" style="cursor:not-allowed;background-color:#ebebeb">
                                <div class="col-3">
                                  <img class="img-fluid" src="<?=base_url('assets/uploads/payment/BCA.png')?>" />
                                </div>
                                <div class="col-9 p-2">
                                  <span class="text-actionable-bold">BCA (DALAM TAHAP PERBAIKAN)</span> <br><span class="text-actionable-caption">Bayar dengan BCA Virtual Account<br>(Note : Dapat dibayar menggunakan Bank Lain)</span></div>
                              </div>
                              <div class="row pays" style="cursor:pointer;" onclick="bayar_nanti()">
                                <div class="col-3">
                                  <svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="80px" height="80px" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 70.46 70.22"
                                     xmlns:xlink="http://www.w3.org/1999/xlink"
                                     xmlns:xodm="http://www.corel.com/coreldraw/odm/2003">
                                     <defs>
                                      <font id="FontID0" horiz-adv-x="685" font-variant="normal" style="fill-rule:nonzero" font-style="normal" font-weight="700">
                                      <font-face 
                                        font-family="HelveticaNeueLT Pro 55 Roman">
                                        <font-face-src>
                                          <font-face-name name="HelveticaNeueLTPro-Bd"/>
                                        </font-face-src>
                                      </font-face>
                                       <missing-glyph><path d="M0 0z"/></missing-glyph>
                                       <glyph unicode="&amp;" horiz-adv-x="685" d="M522.203 0l174.066 0 -145.057 169.067c40.0165,51.0192 62.026,112.04 69.0262,176.068l-123.047 0c-4.00247,-29.0138 -11.0027,-58.0235 -26.0079,-85.0361l-92.0363 113.045c72.0281,39.0159 127.05,94.0375 127.05,178.069 0,112.045 -88.0338,171.069 -196.076,171.069 -96.0388,0 -186.074,-64.0272 -186.074,-163.064 0,-63.0266 29.0097,-105.04 68.0256,-152.061 -84.0314,-39.0159 -160.062,-107.041 -160.062,-207.079 0,-135.055 102.038,-214.083 231.089,-214.083 81.0336,0 144.056,29.0097 201.079,85.032l58.0235 -71.0274zm-133.053 166.066c-33.0122,-37.0146 -69.0262,-63.0266 -120.045,-63.0266 -53.0204,0 -102.038,42.0177 -102.038,94.0375 0,58.0235 49.018,97.0394 100.037,118.044l122.047 -149.055zm-7.00022 393.152c0,-52.0198 -33.0163,-77.0311 -73.0287,-102.042 -27.0126,33.0163 -56.0223,62.026 -56.0223,107.041 0,37.0146 29.0097,63.0266 64.0231,63.0266 35.0134,0 65.0278,-31.0109 65.0278,-68.0256z"/>
                                       <glyph unicode="G" horiz-adv-x="758" d="M600.97 0l99.9949 0 0 385.979 -299.985 0 0 -116.992 157.99 0c-8.99913,-99.9949 -66.9947,-153.993 -169.989,-153.993 -140.993,0 -193.99,119.995 -193.99,238.989 0,124.994 52.9972,244.985 193.99,244.985 74.9962,0 131.991,-39.9973 150.99,-119.992l149.992 0c-15.9996,162.992 -154.991,251.986 -300.982,251.986 -219.99,0 -350.983,-164.991 -350.983,-376.98 0,-205.989 130.993,-370.984 350.983,-370.984 68.9933,0 139.992,25.9998 195.989,97.9962l15.9996 -80.9956z"/>
                                       <glyph unicode="O" horiz-adv-x="777" d="M194.991 353.983c0,124.994 52.9972,244.985 193.99,244.985 140.99,0 193.987,-119.992 193.987,-244.985 0,-118.994 -52.9972,-238.989 -193.987,-238.989 -140.993,0 -193.99,119.995 -193.99,238.989zm-156.993 0c0,-205.989 130.993,-370.984 350.983,-370.984 219.987,0 350.98,164.994 350.98,370.984 0,211.989 -130.993,376.98 -350.98,376.98 -219.99,0 -350.983,-164.991 -350.983,-376.98z"/>
                                       <glyph unicode="P" horiz-adv-x="667" d="M226.086 592.23l122.051 0c72.024,0 138.052,-16.0058 138.052,-107.041 0,-91.0357 -66.0285,-107.041 -138.052,-107.041l-122.051 0 0 214.083zm-157.06 -592.23l157.06 0 0 256.101 165.065 0c179.07,0 247.095,113.041 247.095,229.088 0,116.043 -68.0256,229.088 -247.095,229.088l-322.125 0 0 -714.277z"/>
                                       <glyph unicode="a" horiz-adv-x="574" d="M190.072 358.139c5.00309,56.0223 39.0159,78.0318 94.0375,78.0318 50.0186,0 92.0363,-10.0062 92.0363,-70.0268 6.00371,-116.047 -342.133,10.0021 -344.135,-225.09 0,-106.041 77.0311,-155.059 176.068,-155.059 64.0272,0 129.051,17.0064 174.071,64.0231 1.00062,-17.0064 4.99899,-34.0128 10.0021,-50.0186l144.056 0c-13.0039,21.0089 -18.007,68.0256 -18.007,115.046l0 269.101c0,124.052 -124.048,147.058 -227.087,147.058 -116.047,0 -235.092,-41.013 -243.097,-173.066l142.055 0zm186.074 -158.061c0,-32.0116 -4.00247,-119.049 -115.046,-119.049 -46.0161,0 -87.0332,14.0086 -87.0332,66.0285 0,52.0198 40.0165,68.0256 84.0355,76.0305 44.0149,8.00084 94.0334,9.00146 118.044,30.0103l0 -53.0204z"/>
                                       <glyph unicode="e" horiz-adv-x="574" d="M171.065 314.12c3.00185,40.0165 26.012,110.043 118.048,110.043 69.0262,0 100.037,-38.0153 113.041,-110.043l-231.089 0zm373.148 -90.0351c11.0027,159.065 -75.0299,307.12 -251.098,307.12 -157.064,0 -264.106,-118.044 -264.106,-273.103 0,-160.062 101.042,-272.106 264.106,-272.106 117.044,0 202.076,51.0192 242.092,174.066l-125.048 0c-9.00146,-32.0116 -55.0217,-67.025 -112.045,-67.025 -80.0289,0 -123.047,40.0165 -127.05,131.048l373.148 0z"/>
                                       <glyph unicode="l" horiz-adv-x="258" d="M58.0235 0l142.055 0 0 714.277 -142.055 0 0 -714.277z"/>
                                       <glyph unicode="r" horiz-adv-x="389" d="M54.021 0l142.055 0 0 233.091c0,92.0363 35.0134,166.066 140.054,166.066 17.0064,0 38.0153,-2.00124 51.0192,-5.00309l0 132.053c-10.0021,2.99775 -20.0082,4.99899 -31.0109,4.99899 -71.0274,0 -138.052,-45.0155 -165.065,-110.043l-2.00124 0 0 96.0388 -135.051 0 0 -517.2z"/>
                                       <glyph unicode="t" horiz-adv-x="352" d="M234.091 672.259l-142.055 0 0 -155.059 -86.0326 0 0 -95.0382 86.0326 0 0 -305.119c0,-104.04 75.0299,-123.047 163.064,-123.047 28.0091,0 59.02,1.00062 83.0308,5.00309l0 111.044c-13.0039,-3.00185 -28.0091,-4.00247 -44.0149,-4.00247 -48.0214,0 -60.0247,12.0033 -60.0247,60.0247l0 256.097 104.04 0 0 95.0382 -104.04 0 0 155.059z"/>
                                       <glyph unicode="y" horiz-adv-x="519" d="M525.205 517.2l-147.058 0 -113.045 -354.137 -2.00124 0 -117.044 354.137 -152.061 0 182.071 -485.189c4.00247,-10.0021 6.00371,-21.0089 6.00371,-32.0116 0,-32.0116 -18.007,-61.0254 -55.0217,-65.0237 -28.0132,-1.00062 -56.0223,2.00124 -83.0308,4.99899l0 -117.044c29.0097,-3.00185 58.0194,-5.00309 87.0332,-5.00309 97.0353,0 147.054,34.0128 178.069,117.048l216.084 582.224z"/>
                                      </font>
                                      <style type="text/css">
                                       <![CDATA[
                                        @font-face { font-family:"HelveticaNeueLT Pro 55 Roman";font-variant:normal;font-style:normal;font-weight:bold;src:url("#FontID0") format(svg)}
                                        .str0 {stroke:#332C2B;stroke-width:0.08;stroke-miterlimit:22.9256}
                                        .fil0 {fill:none}
                                        .fil5 {fill:#FEFEFE}
                                        .fil3 {fill:#332C2B}
                                        .fil4 {fill:#332C2B}
                                        .fil1 {fill:#F08519}
                                        .fil2 {fill:#00A2E9}
                                        .fil6 {fill:#F08519;fill-rule:nonzero}
                                        .fil7 {fill:#00A2E9;fill-rule:nonzero}
                                        .fnt0 {font-weight:bold;font-size:9.63px;font-family:'HelveticaNeueLT Pro 55 Roman'}
                                        .fnt1 {font-weight:bold;font-size:11.48px;font-family:'HelveticaNeueLT Pro 55 Roman'}
                                       ]]>
                                      </style>
                                     </defs>
                                     <g id="Layer_x0020_1">
                                      <metadata id="CorelCorpID_0Corel-Layer"/>
                                      <rect class="fil0" x="0.19" width="70.22" height="70.22"/>
                                      <g id="_1787249077008">
                                       <polygon class="fil1 str0" points="54.02,49.52 62.01,57.52 54.02,65.51 51.31,62.81 56.6,57.52 51.31,52.22 "/>
                                       <polygon class="fil2 str0" points="62.41,49.52 70.41,57.52 62.41,65.51 59.7,62.81 64.99,57.52 59.7,52.22 "/>
                                      </g>
                                      <text x="-0.48" y="54.59"  class="fil3 fnt0">Paylater &amp;</text>
                                      <g id="_1787249075184">
                                       <g>
                                        <path class="fil4" d="M24.36 9.49l6.55 -3.51c-0.22,0.47 -0.38,1.19 -0.22,2.1l-4.24 2.27c-0.68,0.37 -0.94,1.23 -0.58,1.91l3.59 6.69 -1.94 0.09 -3.87 -7.22c-0.44,-0.83 -0.13,-1.88 0.71,-2.33zm7.62 -4.08l0.3 -0.16c-0.22,0.47 -0.15,1.07 0.01,1.98l-0.04 0.01c-0.26,-0.75 -0.26,-1.45 -0.27,-1.83zm1.43 -0.77l5.04 -2.7c0.84,-0.45 1.88,-0.13 2.33,0.7l7.54 14.07c0.24,0.45 0.26,0.96 0.09,1.41l-3.02 0.13 0.13 -0.07c0.68,-0.36 0.94,-1.22 0.58,-1.91l-6.18 -11.53c-0.37,-0.69 -1.23,-0.95 -1.91,-0.58l-4.23 2.27c-0.26,-0.76 -0.37,-1.4 -0.37,-1.79z"/>
                                        <path class="fil1" d="M33.48 6.86l4.38 -2.37c0.67,-0.36 1.52,-0.11 1.89,0.57l6 11.08c0.37,0.67 0.11,1.52 -0.56,1.89l-0.47 0.25 -0.2 0.01c-0.4,-0.66 -0.9,-1.41 -1.49,-2.18 -0.62,-0.8 -1.44,-1.3 -2.4,-1.69l-0.73 -5.44 0.63 -0.34 -0.57 -1.06 -3.1 1.67 0.58 1.07 0.98 -0.54 0.59 4.08c-1.26,-0.39 -2.65,-0.78 -4.05,-1.49 -1.36,-0.7 -2.27,-1.65 -2.86,-2.52l0 0c-2.08,-2.46 -0.39,-4.64 -0.39,-4.64 0,0 -0.34,2.89 2.28,4.86 0.46,0.34 0.93,0.61 1.39,0.82 -0.68,-0.52 -1.32,-1.1 -1.9,-1.79 -2.07,-2.46 -0.39,-4.64 -0.39,-4.64 0,0 -0.13,1.1 0.39,2.4z"/>
                                        <path class="fil2" d="M43.49 18.34c-0.54,-0.41 -1.2,-0.85 -1.98,-1.29 -2.95,-1.63 -6.3,-1.67 -8.66,-3.97 -1.75,-1.7 -1.89,-3.86 -1.85,-4.87l-4.22 2.29c-0.68,0.36 -0.93,1.21 -0.57,1.89l3.55 6.55 4.25 -0.19 -4.68 -4.04 -0.62 0.33 -0.58 -1.06 3.09 -1.67 0.58 1.06 -0.85 0.46 3.73 3.33 -0.48 -2.82c0.54,0.31 1.1,0.57 1.69,0.79l0.56 3.52 7.04 -0.31z"/>
                                       </g>
                                       <path class="fil4" d="M27.94 40.68c1.63,-0.12 3.04,1.11 3.16,2.73 0.11,1.63 -1.11,3.04 -2.73,3.16 -1.63,0.12 -3.04,-1.11 -3.16,-2.73 -0.12,-1.63 1.1,-3.04 2.73,-3.16zm0.06 0.85c1.16,-0.09 2.17,0.79 2.25,1.94 0.08,1.16 -0.79,2.17 -1.95,2.25 -1.15,0.09 -2.16,-0.78 -2.25,-1.94 -0.08,-1.16 0.79,-2.17 1.95,-2.25zm0.03 0.34c0.96,-0.07 1.8,0.66 1.87,1.63 0.07,0.97 -0.65,1.81 -1.62,1.88 -0.97,0.07 -1.81,-0.66 -1.88,-1.63 -0.07,-0.97 0.66,-1.81 1.63,-1.88z"/>
                                       <path class="fil4" d="M17.07 15.37c0.03,0.4 0.06,0.61 0.26,0.96 0.05,0.08 0.13,0.19 0.19,0.26 0.25,0.28 0.61,0.51 0.97,0.58l1.32 0.16c0.64,0.06 1.28,0.16 1.93,0.22l0.75 0.09c0.08,0.02 0.12,0.14 0.18,0.28 0.09,0.21 0.21,0.41 0.3,0.63 0.03,0.05 0.05,0.08 0.08,0.14l2.94 6.07c0.09,0.2 0.2,0.4 0.3,0.61l1.13 2.34c0.03,0.06 0.05,0.1 0.08,0.15 0.19,0.4 0.42,0.84 0.6,1.24l0.15 0.32c0.37,0.71 0.71,1.45 1.06,2.17l0.22 0.48c0.03,0.05 0.06,0.1 0.08,0.16 -0.03,0.04 -0.08,0.07 -0.12,0.11l-1.25 1.29c-0.34,0.4 -0.58,0.77 -0.84,1.22l-0.22 0.46c-0.09,0.22 -0.17,0.42 -0.22,0.67 -0.1,0.5 -0.11,1.03 0.01,1.53 0.14,0.59 0.31,1.05 0.71,1.51 0.17,0.18 0.36,0.37 0.57,0.5 0.11,0.07 0.22,0.14 0.34,0.2 0.3,0.15 0.63,0.24 0.98,0.32 0.3,0.06 0.6,0.07 0.92,0.09l0.48 0.01c0.12,-0.01 0.17,0.01 0.27,0 0.36,-0.01 0.67,-0.03 1.04,-0.06l0.01 0 16.18 -1.17c0.22,-0.01 0.47,-0.09 0.62,-0.18 0.17,-0.1 0.31,-0.19 0.46,-0.32 0.64,-0.6 0.75,-1.67 0.24,-2.37 -0.1,-0.14 -0.23,-0.3 -0.38,-0.4 -0.05,-0.03 -0.06,-0.05 -0.12,-0.08 -0.16,-0.11 -0.33,-0.19 -0.51,-0.24 -0.08,-0.02 -0.22,-0.05 -0.32,-0.06 -0.33,-0.04 -4.95,0.33 -5.39,0.36l-10.83 0.78c-0.26,0.02 -0.52,0.04 -0.78,0.06 -0.23,0.01 -0.5,0 -0.75,0.01 0.03,-0.17 0.6,-0.75 0.71,-0.89 0.3,-0.34 0.81,-0.75 1.16,-1.05 0.12,-0.11 0.23,-0.09 0.43,-0.14 0.14,-0.03 0.33,-0.07 0.49,-0.08l4.88 -0.88c1.46,-0.27 2.93,-0.52 4.39,-0.8l1.22 -0.21c0.1,-0.02 0.16,-0.03 0.25,-0.05 0.48,-0.09 0.98,-0.16 1.46,-0.26 0.49,-0.1 0.97,-0.18 1.46,-0.26 0.52,-0.09 0.86,-0.14 1.28,-0.43 0.33,-0.23 0.54,-0.58 0.67,-0.96 0.1,-0.3 0.14,-1.48 0.18,-1.89l0.14 -1.9c0.04,-0.3 0.05,-0.64 0.07,-0.96l0.26 -3.35c0.01,-0.19 0.02,-0.31 0.04,-0.48 0,-0.09 0.01,-0.15 0.01,-0.24 0,-0.36 0.1,-0.88 0.08,-1.22 -0.03,-0.39 -0.13,-0.77 -0.39,-1.08 -0.43,-0.52 -1,-0.75 -1.69,-0.69 -0.1,0 -0.2,0.01 -0.3,0.02 -0.12,0.01 -0.17,-0.01 -0.3,0l-0.6 0.03c-0.2,0 -0.41,0.03 -0.6,0.04l-0.61 0.02c-0.2,0.02 -0.41,0.04 -0.58,0.03 -0.19,-0.01 -0.43,0.04 -0.62,0.04 -0.18,0 -0.38,0.01 -0.59,0.03 -0.12,0.01 -0.16,-0.01 -0.28,0l-1.22 0.07c-0.13,0.01 -0.2,0 -0.3,0 -0.19,0 -0.41,0.03 -0.61,0.04 -0.49,0.04 -0.99,0.03 -1.49,0.07 -0.13,0.01 -0.18,0 -0.3,0.01l-1.5 0.09c-0.14,0.01 -0.18,-0.01 -0.3,0 -0.2,0.01 -0.44,0.04 -0.61,0.03 -0.18,-0.01 -0.42,0.03 -0.6,0.04l-0.6 0.02c-0.13,0.01 -0.18,0 -0.29,0l-0.62 0.05c-0.11,0.01 -0.17,-0.01 -0.3,0 -0.42,0.03 -0.8,0.04 -1.2,0.07 -0.4,0.03 -0.82,0.02 -1.21,0.05 -0.42,0.03 -0.78,0.04 -1.21,0.07l-0.88 0.04c-0.13,0.01 -0.2,0 -0.3,0 -0.42,0.02 -0.79,0.06 -1.21,0.07l-0.6 0.03c-0.1,0 -0.2,0.02 -0.3,0.01 -0.13,-0.01 -0.13,-0.03 -0.18,-0.14 -0.03,-0.08 -0.06,-0.14 -0.09,-0.21 -0.04,-0.07 -0.07,-0.13 -0.11,-0.21 -0.02,-0.04 -0.02,-0.07 -0.04,-0.11l-0.27 -0.53c-0.02,-0.04 -0.02,-0.06 -0.04,-0.1l-0.37 -0.75c-0.22,-0.5 -0.49,-1 -0.72,-1.5l-0.11 -0.21c-0.03,-0.07 -0.06,-0.14 -0.1,-0.21 -0.02,-0.05 -0.03,-0.05 -0.05,-0.1l-0.16 -0.33c-0.03,-0.07 -0.06,-0.14 -0.1,-0.2 -0.16,-0.26 -0.36,-0.47 -0.61,-0.63 -0.29,-0.19 -0.55,-0.24 -0.89,-0.28 -0.1,-0.02 -0.18,-0.03 -0.27,-0.04l-0.78 -0.09c-0.1,-0.02 -0.18,-0.02 -0.27,-0.03l-0.52 -0.06c-0.61,-0.08 -1.21,-0.13 -1.83,-0.22 -0.09,-0.01 -0.17,-0.02 -0.27,-0.03 -0.11,-0.01 -0.16,-0.02 -0.25,-0.03 -0.55,-0.07 -1.12,-0.15 -1.63,0.15 -0.35,0.21 -0.68,0.52 -0.82,0.91 -0.07,0.21 -0.15,0.43 -0.13,0.7z"/>
                                       <path class="fil4" d="M49.51 39.03c2.06,-0.15 3.86,1.4 4.01,3.47 0.15,2.06 -1.41,3.86 -3.47,4.01 -2.07,0.14 -3.86,-1.41 -4.01,-3.47 -0.15,-2.07 1.4,-3.86 3.47,-4.01zm0.08 1.07c1.47,-0.11 2.75,1 2.85,2.47 0.11,1.48 -1,2.76 -2.47,2.86 -1.47,0.11 -2.75,-1 -2.86,-2.47 -0.1,-1.47 1,-2.75 2.48,-2.86zm0.03 0.44c1.23,-0.09 2.29,0.84 2.38,2.06 0.09,1.23 -0.83,2.3 -2.06,2.39 -1.23,0.09 -2.3,-0.83 -2.39,-2.06 -0.09,-1.23 0.84,-2.3 2.07,-2.39z"/>
                                       <path class="fil5" d="M47.14 22.68l0.35 -1.76 -4.05 0.21 0.03 1.83 3.67 -0.28zm-18.72 -0.76l1.02 2.14 3.1 -0.24 -0.71 -2.08 -3.41 0.18zm1.59 3.34l1.66 3.48 2.44 -0.34 -1.15 -3.37 -2.95 0.23zm2.22 4.65l0.76 1.62 2.09 -0.3 -0.56 -1.64 -2.29 0.32zm4.1 1.14l2.33 -0.33 -0.36 -1.66 -2.53 0.35 0.56 1.64zm1.7 -3.21l-0.7 -3.15 -3.1 0.24 1.13 3.29 2.67 -0.38zm-0.98 -4.38l-0.43 -1.97 -3.51 0.18 0.71 2.05 3.23 -0.26zm2.85 7.08l2.46 -0.35 -0.03 -1.7 -2.8 0.4 0.37 1.65zm2.4 -3.3l-0.05 -2.94 -3.67 0.29 0.68 3.08 3.04 -0.43zm-0.07 -4.18l-0.03 -1.87 -4.33 0.23 0.43 1.95 3.93 -0.31zm1.36 6.95l2.15 -0.31 0.34 -1.74 -2.52 0.36 0.03 1.69zm2.75 -3.34l0.55 -2.73 -3.4 0.26 0.05 2.87 2.8 -0.4z"/>
                                      </g>
                                      <g id="_1787249075616">
                                       <path class="fil6" d="M22.57 59.46c-0.03,0.2 -0.12,0.37 -0.27,0.52 -0.16,0.14 -0.34,0.21 -0.53,0.22 -0.21,-0.01 -0.4,-0.08 -0.57,-0.22 -0.17,-0.13 -0.25,-0.31 -0.25,-0.52 0,-0.22 0.08,-0.4 0.24,-0.54 0.15,-0.13 0.35,-0.2 0.58,-0.2 0.21,0 0.39,0.07 0.54,0.21 0.15,0.14 0.23,0.32 0.26,0.53zm-0.15 1.43l-0.07 3.01c0,0.3 -0.01,1.12 -0.01,2.45l-1.67 -0.06 0.38 -5.47 1.37 0.07zm1.86 2.14l0 -0.94 4.04 0 0 0.94 -4.04 0z"/>
                                       <path class="fil7" d="M33.1 64.1c0.02,0.62 -0.17,1.15 -0.56,1.56 -0.43,0.46 -0.97,0.69 -1.62,0.69 -0.52,-0.01 -1.19,-0.29 -2.01,-0.87l0.71 -1.29c0.5,0.51 0.93,0.77 1.3,0.79 0.36,-0.02 0.55,-0.31 0.55,-0.88 -0.01,-0.21 -0.06,-0.4 -0.14,-0.57 -0.08,-0.17 -0.28,-0.35 -0.59,-0.56 -0.72,-0.3 -1.21,-0.65 -1.46,-1.07 -0.22,-0.35 -0.33,-0.76 -0.33,-1.24 0,-0.56 0.18,-1.02 0.54,-1.38 0.38,-0.37 0.86,-0.55 1.46,-0.55 0.52,0 0.95,0.19 1.3,0.57 0.23,0.25 0.48,0.67 0.75,1.26l-1.36 0.71c-0.11,-0.48 -0.21,-0.8 -0.3,-0.96 -0.1,-0.15 -0.22,-0.22 -0.39,-0.22 -0.25,0 -0.38,0.19 -0.38,0.57 0,0.24 0.06,0.42 0.17,0.56 0.09,0.1 0.25,0.21 0.48,0.34 0.72,0.36 1.22,0.76 1.49,1.22 0.26,0.41 0.39,0.85 0.39,1.32zm4.78 -1.37c0.01,0.35 -0.02,1.56 -0.1,3.62l-1.41 -0.05c0.15,-1.36 0.23,-2.53 0.23,-3.53 0,-0.31 -0.05,-0.56 -0.15,-0.75 -0.14,-0.2 -0.31,-0.29 -0.53,-0.29 -0.19,0 -0.37,0.05 -0.54,0.15l-0.14 2.7c-0.02,0.48 -0.04,1.07 -0.04,1.77l-1.45 -0.04c0.03,-0.3 0.07,-0.76 0.11,-1.37l0.25 -3.9c0.02,-0.41 0.05,-1.17 0.09,-2.3l1.34 0.09 -0.09 1.89c0.24,-0.09 0.47,-0.14 0.68,-0.14 0.48,0 0.89,0.17 1.25,0.52 0.32,0.4 0.49,0.95 0.5,1.63zm4.78 0.79c0,0.75 -0.18,1.37 -0.54,1.88 -0.45,0.63 -0.99,0.95 -1.61,0.95 -0.69,0 -1.23,-0.29 -1.61,-0.87 -0.34,-0.49 -0.51,-1.09 -0.51,-1.82 0,-0.87 0.17,-1.58 0.51,-2.12 0.41,-0.65 0.95,-0.97 1.61,-0.97 0.45,0 0.83,0.12 1.13,0.35 0.3,0.23 0.58,0.58 0.85,1.04l-0.15 0.07c0.21,0.57 0.32,1.06 0.32,1.49zm-1.31 0c0,-0.46 -0.13,-0.89 -0.36,-1.28l0.16 -0.06c-0.06,-0.1 -0.13,-0.18 -0.18,-0.25 -0.14,-0.15 -0.29,-0.22 -0.45,-0.22 -0.23,0 -0.43,0.18 -0.57,0.54 -0.16,0.38 -0.25,0.85 -0.25,1.41 0,0.35 0.06,0.67 0.18,0.96 0.16,0.39 0.39,0.59 0.69,0.59 0.27,0 0.47,-0.23 0.62,-0.68 0.12,-0.35 0.17,-0.69 0.16,-1.01zm5.98 -0.23c0,0.84 -0.19,1.52 -0.57,2.02 -0.37,0.48 -0.84,0.72 -1.4,0.72 -0.26,0.01 -0.52,-0.07 -0.76,-0.25 -0.02,0.29 -0.02,0.8 -0.02,1.51l-1.52 -0.05 0.35 -5.31c0.03,-0.6 0.05,-1.02 0.05,-1.24l1.26 0.06c0.22,-0.13 0.45,-0.19 0.68,-0.19 0.55,0 1.04,0.25 1.45,0.76 0.32,0.55 0.48,1.21 0.48,1.97zm-1.31 0c0,-0.4 -0.06,-0.76 -0.18,-1.1 -0.11,-0.33 -0.26,-0.49 -0.44,-0.49 -0.15,0 -0.28,0.05 -0.39,0.16 -0.12,0.12 -0.19,0.26 -0.24,0.41l-0.08 1.59c0.11,0.69 0.33,1.04 0.67,1.04 0.17,0 0.32,-0.13 0.45,-0.39 0.14,-0.36 0.21,-0.77 0.21,-1.22z"/>
                                      </g>
                                      <text x="-0.44" y="66.62"  class="fil3 fnt1">GO</text>
                                     </g>
                                  </svg>
                                </div>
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
