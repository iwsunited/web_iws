
<style type="text/css">
  .back{
    margin: -8px !important;
  }
  .payment{
    cursor: pointer;
    margin-top: -0.6rem;
  }
  .paymentDisalowed{
    cursor: not-allowed;
    margin-top: -0.6rem;
    opacity: 0.6;
    background: antiquewhite;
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
</style>

<?php
  $mode_bayar_bni = '';
  $mode_bayar_bca = '';
  $mode_manual = 'display : none';
  $this->db->join('master_payment', 'payment_id = sale_payment', 'left');
  $sale = $this->db->get_where('master_sale', ['sale_id' => get('id')])->row();

  $shopRSP = false;
  foreach (json_decode($sale->sale_datapembelian) as $key) {
    if ($key->type == 'rsp'){
      $shopRSP = true;
    } 
  } 
  if ($sale->sale_payment != ''){
    $show_chanel = ($sale->sale_payment == '')? 'show active' : '';
    $show_pay = ($sale->sale_payment != '')? 'show active' : '';
    $mode_va = ($sale->payment_mode != 'o')? 'display : none' : '';
    
    if ($sale->payment_id != '10'){
      $mode_pin = 'display : none';
      $mode_va = '';
    }else{
      $mode_pin = '';
      $mode_va = 'display : none';
      $mode_manual = 'display : none';
    }

    $mode_bayar_bni = ($sale->sale_payment == 1)? 'display : block' : 'display: none';
    $mode_bayar_bca = ($sale->sale_payment == 2)? 'display : block' : 'display: none';
    
    $mode_manual = ($sale->payment_mode == 'o')? 'display : none' : '';
    $konfirmasi = ($mode_manual != '')? 'display : none' : '';

    $harganya = $sale->sale_price;
    $ongkirnya = $sale->sale_ongkir;
    if ($sale->sale_discount != 0){
      $this->db->where('voucher_code', $sale->sale_voucher);
      $this->db->where('voucher_status', 'T');
      $voucher = $this->db->get('master_voucher')->row();
      if ($voucher->voucher_type == 'free_ongkir'){
        $hasil_ongkirx = $ongkirnya - $sale->sale_discount;
        $ongkirnya = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
      }else if ($voucher->voucher_type == 'minus_sale'){
        $harganya = $harganya - $sale->sale_discount;
      }
    }
    $userdata = userdata();
    if ($userdata->secure_registered == 'F'){
      $harganya += 100000;
    }
    $uang = uang($harganya+$ongkirnya+$sale->sale_biayalain);
    $kode_va = json_decode($sale->payment_code)->no;
    $no_va = $kode_va.''.sprintf("%08d", $sale->sale_id);
    
    $no = json_decode($sale->payment_code)->no;
    $nama = json_decode($sale->payment_code)->nama;
    if ($sale->sale_method == 'otomatis'){
      ?>
        <script type="text/javascript">
          function cek_bayar(){
            $.ajax({
              url: '<?=base_url('userdata/cek_status_bayar') ?>',
              type: 'post',
              dataType: 'json',
              data: {trx_id : '<?=$sale->sale_orderid?>'},
            })
            .done(function( data ) {
              if (data.status) {
                clearInterval(theInterval);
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
        <script>theInterval = setInterval(cek_bayar, 5000);</script>
      <?php
    }
  }else{
    $show_chanel = 'show active';
    $show_pay = '';
    $mode_va = '';
    $mode_pin = '';
    $mode_manual = '';
    $konfirmasi = 'display : none';
    $uang = '';
    $no_va = '';
    $no = '';
    $nama = '';
  }
?>
<div class="back">
  <section id="tabs" class="data_payment">
    <div class="row">
      <div class="col-md-12">
        <nav style="display: none; opacity: 0">
          <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
            <a data-id="1" class="nav-item nav-link type active" id="nav-channel-tab" data-toggle="tab" href="#nav-channel" role="tab" aria-controls="nav-channel" aria-selected="false"></a>
            <a data-id="2" class="nav-item nav-link type" id="nav-show-tab" data-toggle="tab" href="#nav-show" role="tab" aria-controls="nav-show" aria-selected="false"></a>
          </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
          <div class="tab-pane fade <?=$show_chanel?>" id="nav-channel" role="tabpanel" aria-labelledby="nav-channel-tab">
            <div class="row">
              <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="border-right: 1px solid #ebebeb">
              <span class="header-title">Automatic Payment </span><br>
              <span class="desc-title">Pembayaran akan dicek secara otomatis oleh system</span><br><br>
                <?php 
                  $this->db->where('payment_status', 'T');
                  $this->db->order_by('payment_id', 'desc');
                  $this->db->where('payment_mode', 'o');
                  $het = $this->db->get('master_payment');
                  if ($het->num_rows() == 0){ echo '<br><br><center>Belum Tersedia</center>'; }
                  foreach ($het->result() as $data) {
                    $tampil = true;
                    $disable = '';
                    if ($data->payment_id == 10){ //i-Saldo
                      if (!$shopRSP){
                        $tampil = false;
                      }else{
                        //cek saldo member
                        $ci =& get_instance();
                        if ($ci->isaldomodel->getSaldo(secureid()) <= $sale->sale_price){
                          $disable = '<a href="'.base_url('page/isaldo').'">Top Up</a>';
                        }
                      }
                    }
                    if ($tampil){
                ?>
                  <?php if ($disable != ''){ ?>
                    <div class="paymentDisalowed">
                  <?php }else{ ?>
                    <div class="payment" data-id='<?=$data->payment_id?>'>
                  <?php } ?>
                    <div class="row row-1">
                      <div class="col-3">
                        <img class="img-fluid" src="<?=base_url('assets/uploads/payment/').$data->payment_icon?>" />
                      </div>
                      <div class="col-9 "> 
                        <span class="text-actionable-bold"><?=$data->payment_name?></span> <br>
                        <span class="text-actionable-caption"><?=$data->payment_desc?></span>
                      </div>
                      <div class="col-12 text-right">
                        <?=$disable?>
                      </div>
                    </div>
                  </div>
                <?php }} ?>
                <div class="row row-1" style="cursor:not-allowed;background-color:#ebebeb">
                  <div class="col-3">
                    <img class="img-fluid" src="<?=base_url('assets/uploads/payment/BCA.png')?>" />
                  </div>
                  <div class="col-9">
                    <span class="text-actionable-bold">BCA (DALAM TAHAP PERBAIKAN)</span> <br><span class="text-actionable-caption">Bayar dengan BCA Virtual Account<br>(Note : Dapat dibayar menggunakan Bank Lain)</span></div>
                </div>
              </div>
              <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                <span class="header-title">Manual Payment </span><br>
                <span class="desc-title">Anda harus melakukan konfirmasi pembayaran</span><br><br>
                <?php 
                  $this->db->where('payment_status', 'T');
                  $this->db->where('payment_mode', 'm');
                  $het = $this->db->get('master_payment');
                  foreach ($het->result() as $data) {
                ?>
                  <div class="payment" data-id='<?=$data->payment_id?>'>
                    <div class="row row-1">
                      <div class="col-3">
                        <img class="img-fluid" src="<?=base_url('assets/uploads/payment/').$data->payment_icon?>" />
                      </div>
                      <div class="col-9 "> 
                        <span class="text-actionable-bold"><?=$data->payment_name?></span> <br>
                        <span class="text-actionable-caption"><?=$data->payment_desc?></span>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>



          <div class="tab-pane fade <?=$show_pay?>" id="nav-show" role="tabpanel" aria-labelledby="nav-show-tab">
            <div class="row row-1" >
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <div class="row order-id">
                  <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                    Order ID : 
                  </div>
                  <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
                    <span class="order_id_text"><?=$sale->sale_orderid?></span>
                  </div>
                </div>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-12 text-center">
                <img class="img-fluid image_bank" src="<?=base_url('assets/uploads/payment/'.$sale->payment_icon)?>" /> 
              </div>
              
              <div class="col-12 mode_va" style="<?=$mode_va?>">
                <div class="text-center"> 
                  <b><h4>Nomer Virtual Akun</h4></b> <br>
                  <input type="text" id="nomer_va" class="nomer_va" value="<?=$no_va?>">
                  <br>
                  <span onclick="copy_text('nomer_va')" class="copy">COPY</span>
                </div>
              </div>

              <div class="col-12 mode_pin" style="<?=$mode_pin?>">
                <div class="text-center"> 
                  <b><h4>Kode PIN</h4></b> <br>
                  <input type="text" id="pinUser" style="-webkit-text-security:disc" class="nomer_va" minlength="6" maxlength="6">
                  <input type="hidden" value="<?=$sale->sale_id?>" id="kode_sale">
                  <br>
                  <span onclick="validate('pinUser')" class="btn btn-success mt-1">BAYAR</span>
                </div>
              </div>

              <div class="col-12 mode_manual" style="<?=$mode_manual?>">
                <div class="text-center">Nomer Rekening : <span class="nomer_rekening"><?=$no?></span></div>
                <div class="text-center">Atas Nama : <span class="atas_nama"><?=$nama?></span></div>
              </div>

              <div class="col-12 text-center">
                <br>
                Total Pembayaran <br>
                <span class="text-right text-price" id="payment_total_price"><?=$uang?></span>
              </div>
              <div class="col-12 text-center mt-2">
                Silahkan lakukan pembayaran sebelum jam<br>
                <span class="date_limit"><?=date('H:i', strtotime($sale->sale_datelimit));?></span>
              </div>
              <div class="col-12 text-center">
                <a href="javascript:void(0)" id="back" class="text-blink">Ubah Cara Pembayaran</a>
              </div>
            </div>

            <div class="mode_va row row-1" style="<?=$mode_va?>">
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center butx">
                <i>Klick Jika Anda Sudah Melakukan Transfer dengan Virtual Account</i> <br><br>
                <button class="btn btn-success" id="kliktunggu">CEK PEMBAYARAN</button>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center spix" style="display:none">
                <i class="fa fa-spinner fa-spin"></i> <br>
                System Sedang Cek Pembayaran Anda, Mohon menunggu.
              </div>
            </div>

            <div class="mode_manual row row-1" style="<?=$konfirmasi?>">
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <label>Konfirmasi Pembayaran</label>
                <?=$this->load->view('library/modal/confirm_payment', $data, true); ?>
              </div>
            </div>
            <div class="mode_va row row-1">
              <div class="mode_va_bni row row-1" style="<?=$mode_bayar_bni?>">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                  <label>Tata Cara Pembayaran</label>
                  <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                      <div class="tab text-center">
                        <button class="tablinks active" onclick="openTabs(event, 'atm')">ATM BNI</button>
                        <button class="tablinks" onclick="openTabs(event, 'mobile')">BNI Mobile</button>
                        <button class="tablinks" onclick="openTabs(event, 'lain')">Cara Lain</button>
                      </div>
                      <div id="atm" class="tabcontent active text-center" style="display: block">
                        <img class="img-fluid" src="<?=base_url('assets/uploads/payment/BNI_ATM.png')?>" />
                      </div>
                      <div id="mobile" class="tabcontent text-center">
                        <img class="img-fluid" src="<?=base_url('assets/uploads/payment/BNI_mobile.png')?>" />
                      </div>
                      <div id="lain" class="tabcontent text-center">
                        <img class="img-fluid" src="<?=base_url('assets/uploads/payment/BNI_lain.png')?>" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mode_va_bca row row-1" style="<?=$mode_bayar_bca?>">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                  <label>Tata Cara Pembayaran BCA</label>
                  <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                      <div class="tab text-center">
                        <button class="tablinks active" onclick="openTabs(event, 'atmbca')">ATM BCA</button>
                        <button class="tablinks" onclick="openTabs(event, 'mobilebca')">BCA Mobile</button>
                        <button class="tablinks" onclick="openTabs(event, 'klikbca')">KlikBCA Individual</button>
                        <button class="tablinks" onclick="openTabs(event, 'bisnis')">KlikBCA Bisnis</button>
                      </div>
                      <div id="atmbca" class="tabcontent active text-center" style="display: block">
                        <ul class="list-style-none">
                          <li>1. Masukkan kartu ATM BCA & PIN</li>
                          <li>2. Pilih transaksi lainnya</li>
                          <li>3. Pilih transfer</li>
                          <li>4. Pilih rekening BCA Virtual Account</li>
                          <li>5. Masukkan nomor BCA Virtual Account</li>
                          <li>6. Masukkan jumlah yang ingin dibayarkan</li>
                          <li>7. Validasi pembayaran anda</li>
                          <li>8. Pembayaran selesai</li>
                        </ul>
                      </div>
                      <div id="mobilebca" class="tabcontent text-center">
                        <ul class="list-style-none">
                          <li>1. Lakukan Log in pada aplikasi BCA Mobile</li>
                          <li>2. Pilih m-BCA</li>
                          <li>3. Masukkan kode akses m-BCA</li>
                          <li>4. Pilih m-Transfer</li>
                          <li>5. Pilih BCA Virtual Account</li>
                          <li>6. Masukkan nomor BCA Virtual Account</li>
                          <li>7. Masukkan PIN m-BCA</li>
                          <li>8. Pembayaran selesai</li>
                        </ul>
                      </div>
                      <div id="klikbca" class="tabcontent text-center">
                        <ul class="list-style-none">
                          <li>1. Lakukan Log In pada aplikasi KlikBCA Individual</li>
                          <li>2. Masukkan User ID dan PIN</li>
                          <li>3. Pilih transfer dana</li>
                          <li>4. Pilih transfer ke BCA Virtual Account</li>
                          <li>5. Masukkan nomor BCA Virtual Account</li>
                          <li>6. Masukkan jumlah yang ingin dibayarkan</li>
                          <li>7. Validasi pembayaran</li>
                          <li>8. Pembayaran selesai</li>
                        </ul>
                      </div>
                      <div id="bisnis" class="tabcontent text-center">
                        <ul class="list-style-none">
                          <li>1. Lakukan Log In pada aplikasi KlikBCA Bisnis</li>
                          <li>2. Pilih Transfer Dana > Daftar Transfer > Tambah</li>
                          <li>3. Masukkan nomor BCA Virtual Account kemudian kirim</li>
                          <li>4. Pilih transfer dana ke Rekening Virtual Account</li>
                          <li>5. Pilih rekening sumber dana dan rekening BCA Virtual Account Tujuan</li>
                          <li>6. Masukkan jumlah yang ingin dibayarkan</li>
                          <li>7. Validasi pembayaran</li>
                          <li>8. Pilih transfer dana > Otorisasi transaksi</li>
                          <li>9. Pilih transaksi yang ingin diotorisasi</li>
                          <li>10. Pembayaran selesai</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script type="text/javascript">
  $('#kliktunggu').click(function(event) {
    $('.spix').show();
    $('.butx').hide();
  });
  $('.type').click(function(event) {
    data = $(this).data('id');
    window.history.replaceState(null, null, "?type="+data);
  });

  function validate(vall) {
    inputpin = $('#'+vall).val();
    saleid = '<?=$sale->sale_id?>';
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('isaldodata/pay') ?>',
      type: 'post',
      dataType: 'json',
      data: {saleid,inputpin},
    })
    .done(function( data ) {
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type
      }).then(function(){
        if (data.status) {location.reload();}
      })
    })
    .always(function(){
      $('body').loading('stop');
    });
  }

  function openTabs(evt, cityName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
      tabcontent[i].style.display = "none";
    }
          
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
      tablinks[i].className = tablinks[i].className.replace("active", "");
    }

    document.getElementById(cityName).style.display = "block";
    evt.currentTarget.className += " active";
  }

  $('#back').click(function(event) {
    orderid = '<?=$sale->sale_orderid?>';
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
          url: '<?=base_url('paymentapi/change_method') ?>',
          type: 'post',
          dataType: 'json',
          data: {orderid},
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
  
  function cek_bayar2(){
    $.ajax({
      url: '<?=base_url('userdata/cek_status_bayar') ?>',
      type: 'post',
      dataType: 'json',
      data: {trx_id : '<?=$sale->sale_orderid?>'},
    })
    .done(function( data ) {
      if (data.status) {
        clearInterval(theInterval);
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

  function click_payment(payment) {
    $('body').loading();
    orderid = '<?=$sale->sale_orderid?>';
    $.ajax({
      url: '<?=base_url('paymentapi/choose') ?>',
      type: 'post',
      dataType: 'json',
      data: {payment,orderid},
    })
    .done(function( data ) {
      if (data.status){
        $('#payment_total_price').html(data.price);
        $('.image_bank').attr('src', data.bank);
        $('.date_limit').html(data.date_limit);
        if ((data.mode == 'mode_va')){
          if (payment == 1){
            $('.mode_va_bni').show();
            $('.mode_va_bca').hide();
            $('.mode_pin').hide();
          }else{
            $('.mode_va_bca').show();
            $('.mode_va_bni').hide();
            $('.mode_pin').hide();
          }
          $('.mode_va').show();
          $('.mode_manual').hide();
          $('#nomer_va').val(data.nomer_va);
          theInterval = setInterval(cek_bayar2, 5000);
        }else if (data.mode == 'mode_pin'){
          if (payment == 10){
            $('.mode_pin').show();
            $('#kode_sale').val(data.kode_sale);
            $('.mode_va').hide();
            $('.mode_va_bni').hide();
            $('.mode_va_bca').hide();
          }
        }else{
          $('.mode_va').hide();
          $('.mode_pin').hide();
          $('.mode_manual').show();
          $('.nomer_rekening').html(data.nomer_rekening);
          $('.atas_nama').html(data.atas_nama);
        }
        $('#nav-show').addClass('show active');
        $('#nav-channel').removeClass('show active');
        $('.nav-show').loading();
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

  $("#payment_modal").on("hide.bs.modal", function(e) {
    location.reload();
  })

  $('.payment').click(function(event) {
    event.preventDefault();
    click_payment($(this).data('id'));
  });
</script>