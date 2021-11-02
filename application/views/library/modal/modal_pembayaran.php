
<style type="text/css">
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
    text-decoration: underline;
    font-family: monospace;
    border: none;
    outline: none;
    background-color: transparent;
    border-color: transparent;
    text-align: center;
  }
  .copy{
    cursor: pointer;
    font-weight: 700;
    font-family: sans-serif;
    font-size: smaller;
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
  $this->db->join('master_payment', 'payment_id = sale_payment', 'left');
  $sale = $this->db->get_where('master_sale', ['sale_id' => get('id')])->row();
  if ($sale->sale_payment != ''){
    $show_chanel = ($sale->sale_payment == '')? 'show active' : '';
    $show_pay = ($sale->sale_payment != '')? 'show active' : '';
    $mode_va = ($sale->payment_mode != 'o')? 'display : none' : '';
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

    $uang = uang($harganya+$ongkirnya+$sale->sale_biayalain);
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
    $mode_manual = '';
    $konfirmasi = 'display : none';
    $uang = '';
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
                  $this->db->where('payment_mode', 'o');
                  $het = $this->db->get('master_payment');
                  if ($het->num_rows() == 0){ echo '<br><br><center>Belum Tersedia</center>'; }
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
                  Nomer Virtual Akun <br>
                  <input type="text" id="nomer_va" class="nomer_va" value="<?=$no.explode('IWS',userdata()->secure_username)[1]?>">
                </div>
                <div class="text-center" style="<?=$mode_va?>">
                  <span onclick="copy_text('nomer_va')" class="copy">COPY</span>
                </div>
              </div>

              <div class="col-12 mode_manual" style="<?=$mode_manual?>">
                <div class="text-center">Nomer Rekening : <span class="nomer_rekening"><?=$no?></span></div>
                <div class="text-center">Atas Nama : <span class="atas_nama"><?=$nama?></span></div>
              </div>

              <div class="col-12 text-center">
                Total Pembayaran <br>
                <span class="text-right text-price" id="payment_total_price"><?=$uang?></span>
              </div>
              <div class="col-12 text-center mt-2">
                Silahkan lakukan pembayaran sebelum jam<br>
                <span class="date_limit"><?=date('H:i:s', strtotime($sale->sale_datelimit));?></span>
              </div>
              <div class="col-12 text-center">
                <a href="javascript:void(0)" id="back" class="text-muted">Ubah Cara Pembayaran</a>
              </div>
            </div>

            <div class="mode_va row row-1" style="<?=$mode_va?>">
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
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
            <div class="mode_va row row-1" style="<?=$mode_va?>">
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
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script type="text/javascript">
  $('.type').click(function(event) {
    data = $(this).data('id');
    window.history.replaceState(null, null, "?type="+data);
  });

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
        if (data.mode == 'mode_va'){
          $('.mode_va').show();
          $('.mode_manual').hide();
          $('#nomer_va').val(data.nomer_va);
          theInterval = setInterval(cek_bayar2, 5000);
        }else{
          $('.mode_va').hide();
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
      $('.nav-show').loading('stop');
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