<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>

  <style type="text/css">
    body {
      margin:0;
      color:#fff;
      background:url(https://hdqwalls.com/download/material-design-4k-2048x1152.jpg) fixed !important;
      
      background-size: cover;
      font:600 16px/18px 'Open Sans',sans-serif;

    }
    :after,:before{box-sizing:border-box}
    .clearfix:after,.clearfix:before{content:'';display:table}
    .clearfix:after{clear:both;display:block}
    a{color:inherit;text-decoration:none}

    .login-wrap{
      margin:auto;
      position:relative;
    }
    .login-html{
      width:100%;
      height:100%;
      position:absolute;
      padding:0px 70px 50px 70px;
    }
    @media only screen and (max-width: 1250px) {
      .login-html{
        width:100%;
        height:100%;
        position:absolute;
        padding:0px 20px 50px 20px;
      }
    }

    .login-html .sign-in-htm,
    .login-html .for-pwd-htm{
      top:0;
      left:0;
      right:0;
      bottom:0;
      position:absolute;
      -webkit-transform:rotateY(180deg);
              transform:rotateY(180deg);
      -webkit-backface-visibility:hidden;
              backface-visibility:hidden;
      -webkit-transition:all .4s linear;
      transition:all .4s linear;
    }
    .login-html .sign-in,
    .login-html .for-pwd,
    .login-form .group .check{
      display:none;
    }
    .login-html .tabs,
    .login-form .group .label,
    .login-form .group .button{
      text-transform:uppercase;
    }
    .login-html .tabs{
      font-size:22px;
      margin-right:15px;
      padding-bottom:5px;
      margin:0 15px 10px 0;
      display:inline-block;
    }
    .login-html .sign-in:checked + .tabs,
    .login-html .for-pwd:checked + .tabs{
      color:#fff;
    }
    .login-form{
      min-height:345px;
      position:relative;
      -webkit-perspective:1000px;
              perspective:1000px;
      -webkit-transform-style:preserve-3d;
              transform-style:preserve-3d;
    }
    .login-form .group{
      margin-bottom:15px;
    }
    .login-form .group .label,
    .login-form .group .input,
    .login-form .group .button{
      width:100%;
      color:#fff;
      display:block;
    }
    .login-form .group .input,
    .login-form .group .button{
      border:none;
      padding:15px 20px;
      border-radius:25px;
      background:rgba(255,255,255,.1);
    }
    .login-form .group input[data-type="password"]{
      text-security:circle;
      -webkit-text-security:circle;
    }
    .login-form .group .label{
      color:#aaa;
      font-size:12px;
    }
    .login-form .group .button{
      background:#1161ee;
    }
    .login-form .group label .icon{
      width:15px;
      height:15px;
      border-radius:2px;
      position:relative;
      display:inline-block;
      background:rgba(255,255,255,.1);
    }
    .login-form .group label .icon:before,
    .login-form .group label .icon:after{
      content:'';
      width:10px;
      height:2px;
      background:#fff;
      position:absolute;
      -webkit-transition:all .2s ease-in-out 0s;
      transition:all .2s ease-in-out 0s;
    }
    .login-form .group label .icon:before{
      left:3px;
      width:5px;
      bottom:6px;
      -webkit-transform:scale(0) rotate(0);
              transform:scale(0) rotate(0);
    }
    .login-form .group label .icon:after{
      top:6px;
      right:0;
      -webkit-transform:scale(0) rotate(0);
              transform:scale(0) rotate(0);
    }
    .login-form .group .check:checked + label{
      color:#fff;
    }
    .login-form .group .check:checked + label .icon{
      background:#1161ee;
    }
    .login-form .group .check:checked + label .icon:before{
      -webkit-transform:scale(1) rotate(45deg);
              transform:scale(1) rotate(45deg);
    }
    .login-form .group .check:checked + label .icon:after{
      -webkit-transform:scale(1) rotate(-45deg);
              transform:scale(1) rotate(-45deg);
    }
    .login-html .sign-in:checked + .tabs + .for-pwd + .tabs + .login-form .sign-in-htm{
      -webkit-transform:rotate(0);
              transform:rotate(0);
    }
    .login-html .for-pwd:checked + .tabs + .login-form .for-pwd-htm{
      -webkit-transform:rotate(0);
              transform:rotate(0);
    }

    .hr{
      height:2px;
      margin:60px 0 50px 0;
      background:rgba(255,255,255,.2);
    }
    .foot-lnk{
      text-align:center;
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
	    color: #fff;
	    margin: 0;
	    line-height: 1;
	  }
	  .text-actionable-caption{
	    font-weight: 400;
	    font-size: 0.8em;
	    color: #fff;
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

  <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
  <link href="<?=base_url()?>assets/plugin/sweet-alert/sweetalert.css" rel="stylesheet">
  <script src="<?=base_url('assets/plugin/jquery/jquery.min.js')?>"></script> 
  <script src="<?=base_url('assets/plugin/sweet-alert/sweetalert.min.js')?>"></script>
  <script src="<?=base_url()?>assets/js/jquery-ui.js"></script>
  <script src="<?=base_url('assets/plugin/jquery-loading/jquery.loading.js')?>"></script> 
  <script src="<?=base_url('assets/plugin/bootstrap/js/bootstrap.min.js')?>"></script>
</head>

<?php 
	$mode_bayar_bni = '';
  $mode_bayar_bca = '';
  $this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
  $this->db->join('master_payment', 'payment_id = undangan_payment', 'left');
  $invite = $this->db->get_where('master_undangan', ['undangan_code' => $code])->row();

  if ($invite->undangan_status != 'unpaid'){
    $show_success = false;
  }else{
    $show_success = true;
  }  
  if ($invite->undangan_payment != ''){
    $show_chanel = ($invite->undangan_payment == '')? 'show active' : '';
    $show_pay = ($invite->undangan_payment != '')? 'show active' : '';
    $mode_va = ($invite->undangan_paymentmode != 'o')? 'display : none' : '';

    $mode_bayar_bni = ($invite->undangan_payment == 1)? 'display : block' : 'display: none';
    $mode_bayar_bca = ($invite->undangan_payment == 2)? 'display : block' : 'display: none';
    
    $mode_manual = ($invite->undangan_paymentmode == 'o')? 'display : none' : '';
    $konfirmasi = ($mode_manual != '')? 'display : none' : '';

    $harganya = $invite->themeundangan_price;

    $uang = uang($harganya);
    $kode_va = json_decode($invite->payment_code)->no;
    $no_va = $kode_va.'8'.sprintf("%07d", $invite->undangan_id);
    
    $no = json_decode($invite->payment_code)->no;
    $nama = json_decode($invite->payment_code)->nama;
    if ($invite->undangan_paymentmode == 'o'){
      ?>
        <script type="text/javascript">
          function cek_bayar(){
            $.ajax({
              url: '<?=base_url('userdata/cek_status_bayar_undangan') ?>',
              type: 'post',
              dataType: 'json',
              data: {trx_id : '<?=$invite->undangan_code?>'},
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
    $no_va = '';
    $no = '';
    $nama = '';
  }

?>

<body>
  <div class="login-wrap text-white">
    <div class="login-html">
      <h4 for="tab-1" class="text-white text-center p-3 mt-5"><?=$invite->themeundangan_title?></h4>
      <?php if ($show_success){ ?>
        <div class="login-form">
          <?php echo form_open('', ['id' => 'payment_invite']); ?>
            <div class="sign-in-htmx row m-5">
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
  					              <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
  					              <span class="header-title">Automatic Payment </span><br>
  					              <span class="desc-title">Pembayaran akan dicek secara otomatis oleh system</span><br><br>
  					                <?php 
  					                  $this->db->where('payment_status', 'T');
  					                  $this->db->order_by('payment_id', 'desc');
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
  					                    <span class="order_id_text"><?=$invite->undangan_code?></span>
  					                  </div>
  					                </div>
  					              </div>
  					            </div>
  					            <hr>
  					            <div class="row">
  					              <div class="col-12 text-center">
  					                <img class="img-fluid image_bank" src="<?=base_url('assets/uploads/payment/'.$invite->payment_icon)?>" /> 
  					              </div>
  					              
  					              <div class="col-12 mode_va" style="<?=$mode_va?>">
  					                <div class="text-center"> 
  					                  <b><h4>Nomer Virtual Akun</h4></b> <br>
  					                  <input type="text" id="nomer_va" class="nomer_va" value="<?=$no_va?>">
  					                  <br>
  					                  <span onclick="copy_text('nomer_va')" class="copy">COPY</span>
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
  					              <div class="col-12 text-center mt-2" style="opacity: 0;">
  					                Silahkan lakukan pembayaran sebelum jam<br>
  					                <span class="date_limit"><?=date('H:i', strtotime($invite->themeundangan_limit));?></span>
  					              </div>
  					              <div class="col-12 text-center">
  					                <a href="javascript:void(0)" id="back" class="text-blink text-danger">Ubah Cara Pembayaran</a>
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

                        <div class="mode_manual row row-1" style="<?=$mode_manual?>">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center butx">
                            <i>SILAHKAN MENGHUBUNGI ADMIN UNTUK LAKUKAN KONFIRMASI PEMBAYARAN</i> <br><br>
                          </div>
                        </div>
  					          </div>
  					        </div>
  					      </div>
  					    </div>
  					  </section>

              <hr>
              <div class="hr"></div>
            </div>
          <?php echo form_close() ?>
        </div>
      <?php 
        }else{ 
          if ($invite->undangan_status == 'skip'){
            redirect('', 301);
          }else{
            $text = 'PEMBAYARAN DALAM PROSES';
          }
        ?>
        <br><br><br><br>
        <h2 for="tab-1" class="text-white text-center p-3"><?=$text?></h2>
        
      <?php } ?>
    </div>
  </div>
</body>
</html>

<script type="text/javascript">
  $('#kliktunggu').click(function(event) {
    $('.spix').show();
    $('.butx').hide();
  });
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
    code = '<?=$invite->undangan_code?>';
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
          url: '<?=base_url('paymentapi/change_method_invite') ?>',
          type: 'post',
          dataType: 'json',
          data: {code},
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
      url: '<?=base_url('userdata/cek_status_bayar_undangan') ?>',
      type: 'post',
      dataType: 'json',
      data: {trx_id : '<?=$invite->undangan_code?>'},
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
    code = '<?=$invite->undangan_code?>';
    $.ajax({
      url: '<?=base_url('paymentapi/choose_invite') ?>',
      type: 'post',
      dataType: 'json',
      data: {payment,code},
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
