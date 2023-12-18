<!DOCTYPE html>
<html>
  <head lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo CNF_APPNAME.   ' - '  .CNF_APPDESC; ?></title>
    <link rel="shortcut icon" href="<?=base_url('assets/img/logo-only.png')?>">
    <link href="<?=base_url('assets/plugin/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet" id="bootstrap-css">
    <style type="text/css">
      @import "assets/dist/css/icons/font-awesome/css/fontawesome-all.css?v=";
    </style>
    <link href="<?=base_url()?>assets/plugin/sweet-alert/sweetalert.css" rel="stylesheet">
    <script src="<?=base_url('assets/plugin/jquery/jquery.min.js')?>"></script> 
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-749772120"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'AW-749772120');
    </script>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2207333246917114"
     crossorigin="anonymous"></script>
    <script src="<?=base_url('assets/plugin/sweet-alert/sweetalert.min.js')?>"></script>
    <script src="<?=base_url()?>assets/js/jquery-ui.js"></script>
    <script src="<?=base_url('assets/plugin/jquery-loading/jquery.loading.js')?>"></script> 
    <script src="<?=base_url('assets/plugin/bootstrap/js/bootstrap.min.js')?>"></script>

    <?php
      $array_css  = array();
      $array_js   = array();

      $array_css[]  = 'assets/css/login-page.css?v=1.7';

      foreach ($array_css as $css) {
        echo '<link rel="stylesheet" href="'.base_url($css).'">';
      }

    ?>
    <link rel="stylesheet" href="<?=base_url('assets/css/swiper.min.css')?>">
    <script src="<?=base_url('assets/js/swiper.min.js')?>"></script>
    <style type="text/css">
      @media (min-width: 992px){
        .dk-lg-block {
            display: flex !important;
        }
      }
      @media (min-width: 768px){
        .dk-md-block {
            display: flex !important;
        }
      }
      .form-group {
          margin-bottom: 0.2rem;
      }
    </style>
  </head>
  <body>
    <section class="login-block">
      <div class="container-login" style="max-width: 90%">
        <div class="row">
          <div class="col-md-4 banner-sec col-sm-12 d-none d-lg-block">
            <div class="swiper-container">
              <div class="swiper-wrapper">
                <?php 
                  $this->db->order_by('slide_order', 'asc');
                  $get_slide = $this->db->get_where('master_slide', ['slide_position' => 'login', 'slide_show' => 'Y']);
                  foreach ($get_slide->result() as $data_slide) {
                ?>
                <div class="swiper-slide">
                  <div class="swiper-zoom-container">
                    <img style="border-radius: 9px 0 0 9px;" title="<?php echo $data_slide->slide_title ?>" src="<?php echo base_url('assets/uploads/slide/').$data_slide->slide_image ?>" width="100%">
                  </div>
                </div>
                <?php } ?>
              </div>
              <div class="swiper-button-prev"></div>
              <div class="swiper-button-next"></div>
            </div>
          </div>
          <div class="col-md-8 login-sec col-sm-12">
            <div class="row">
              <div class="col-lg-1"></div>
              <?php if (get('register') == 'true'){ ?>
                <div class="col-lg-9">
                  <h2 class="text-center">Daftar Member Baru</h2>
                  <p style="font-size: 11px">Jika anda belum memiliki ID, silahkan melanjutkan proses pendaftaran. isi biodata sesuai dengan tanda pengenal Anda, dan lakukan pembayaran.</p>
                    <?php echo form_open('', ['id' => 'form_beliPin']); ?>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Nama</label>
                        <input type="text" name="nama" required class="form-control text-uppercase" placeholder="">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">E-Mail</label>
                        <input type="email" name="email" required class="form-control" placeholder="Masukkan E-Mail yang valid">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">No. Telf</label>
                        <div class="input-group">
                          <span class="input-group-text" id="basic-addon1">+62</span>
                          <input type="text" name="tlf" id="telp" required class="form-control">
                        </div>
                      </div>
                      <script type="text/javascript">
                        $('#telp').keyup(function(event) {
                          if ($(this).val() != ''){
                            $(this).val(parseInt($(this).val(), 10));
                          }
                        });
                      </script>
                      <div class="form-check pl-0">
                        <a class="btn btn-success" href="<?=base_url('register')?>">Sudah Punya Pin?</a>
                        <button type="submit" class="btn btn-login float-right">Lanjutkan</button>
                        <a href="<?=base_url('')?>" class="btn btn-warning float-right mr-1">Kembali</a>
                      </div>
                      
                    <?php echo form_close(); ?>
                </div> 
              <?php }else{ ?>
                <div class="col-lg-9">
                  <?php if ($this->input->get('forget') == 'true'){ ?>
                    <?php echo form_open('', ['id' => 'formForget']); ?>
                      <h2 class="text-center">Lupa Password</h2>
                      <div class="form-group">
                        <label for="exampleInputEmail1">PIN / Username</label>
                        <input type="text" name="username" class="text-uppercase form-control" placeholder="contoh: IWS0000001">
                      </div>
                      <div class="form-check">
                        <button type="submit" class="btn btn-login float-right">Kirim</button>
                      </div>
                      <a class="btn btn-default" href="<?=base_url()?>">Login ulang ?</a>

                    <?php echo form_close(); ?>
                  <?php }else if ($this->input->get('forget') == 'done'){ ?>
                    <?php echo form_open('', ['id' => 'formReset']); ?>
                      <h2 class="text-center">Reset Password</h2>
                      <div class="form-group">
                        <label for="exampleInputEmail1">KODE PIN</label>
                        <input type="text" name="kodepin" class="form-control" placeholder="PIN dari Whatsapp">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">PIN / Username</label>
                        <input type="text" name="username" class="form-control text-uppercase" placeholder="IWSXXXXXXX">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1" class="text-uppercase">Password Baru</label>
                        <div class="input-group">
                          <input type="password" autocomplete="on" name="password" class="form-control" required="" id="password" placeholder="Password" aria-label="Recipient's username" aria-describedby="basic-addon2">
                          <div class="input-group-append">
                            <button class="btn btn-outline-primary" onclick="viewPass('password', 'repassword')" type="button"><i class="mdi mdi-eye viewPass"></i></button>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1" class="text-uppercase">Ulangi Password</label>
                        <div class="input-group">
                          <input type="password" autocomplete="on" name="repassword" class="form-control" required="" id="repassword" placeholder="Password" aria-label="Recipient's username" aria-describedby="basic-addon2">
                        </div>
                      </div>
                      <div class="form-check">
                        <button type="submit" class="btn btn-login float-right">RESET PASSWORD</button>
                      </div>
                    <?php echo form_close(); ?>
                  <?php }else if ($this->input->get('reactivasi') == 'true'){ ?>
                    <?php echo form_open('', ['id' => 'formReActivasi']); ?>
                      <h2 class="text-center">Activasi Ulang Member</h2>
                      <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">PIN</label>
                            <input type="text" required="" name="pin" class="form-control text-uppercase" placeholder="IWSXXXXXXX">
                          </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                          <div class="form-group">
                            <label for="exampleInputPassword1">Serial</label>
                            <input type="text" required="" name="serial" class="form-control text-uppercase" placeholder="IWSXXXXXXXXXX">
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">Tanggal Lahir</label>
                        <input type="date" required="" name="tanggal" style="background-color:#fff" class="form-control" placeholder="">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">Nama Ibu Kandung</label>
                        <input type="text" required="" name="ibu_kandung" class="form-control text-uppercase" placeholder="">
                      </div>
                      <div class="div-notice" onClick="showmodalaktivasi()" style="cursor:pointer;">
                        <b>Pemberitahuan Penting</b> <br>
                        Apabila anda mengalami kesulitan dalam melakukan aktivasi ulang akun, Anda dapat langsung menghubungi nomer Official Resmi PT di : 08133 409 6660 dengan melampirkan Foto KTP, ID IWS dan Nama Ibu sebagai pelengkap. Terima Kasih
                      </div>
                      <div class="form-check mt-2">
                        <button type="submit" class="btn btn-login float-right">VERIFIKASI ULANG</button>
                      </div>
                    <?php echo form_close(); ?>
                  <?php }else if ($this->input->get('vakum')){ ?>
                    <?php echo form_open('', ['id' => 'formVakum']); ?>
                      <h2 class="text-center">Aktivasi Ulang Member</h2>
                      <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                          <div class="form-group">
                            <label for="exampleInputEmail1">PIN</label>
                            <input type="text" value="<?=$this->input->get('vakum')?>" required="" name="pin" class="form-control text-uppercase" placeholder="IWSXXXXXXX">
                          </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                          <div class="form-group">
                            <label for="exampleInputPassword1">Serial</label>
                            <input type="text" required="" name="serial" class="form-control text-uppercase" placeholder="IWSXXXXXXXXXX">
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">Tanggal Lahir</label>
                        <input type="date" required="" name="tanggal" style="background-color:#fff" class="form-control" placeholder="">
                      </div>
                      <div class="div-notice" style="font-size:12px" onClick="showmodalaktivasi2()" style="cursor:pointer;">
                        <b>Pemberitahuan Penting</b> <br>
                        Anda akan dikenakan tarif sebesar <?=uang(option('biaya_vakum'))?> untuk aktivasi ulang akun tersebut, Anda dapat langsung menghubungi nomer Official Resmi PT di : 08133 409 6660 dengan melampirkan Foto bukti pembayaran aktifasi ulang. Terima Kasih
                      </div>
                      <div class="form-check mt-2">
                        <button type="submit" class="btn btn-login float-right">VERIFIKASI ULANG</button>
                      </div>
                    <?php echo form_close(); ?>
                  <?php }else{ ?>
                    <?php echo form_open('', ['id' => 'formLogin']); ?>
                      
                      <p>Selamat Datang di IWS United</p>
                      <div class="form-group">
                        <label for="exampleInputEmail1" class="text-uppercase">ID. Member</label>
                        <input type="text" name="username" value="<?=get('user')?>" required="" class="form-control text-uppercase" placeholder="IWSXXXXXXX">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1" class="text-uppercase">Sandi</label>
                        <div class="input-group">
                          <input type="password" autocomplete="on" name="password" class="form-control" required="" id="pass" placeholder="Password" aria-label="Recipient's username" aria-describedby="basic-addon2">
                          <div class="input-group-append">
                            <button class="btn btn-outline-primary" onclick="viewPass('pass')" type="button"><i class="mdi mdi-eye viewPass"></i></button>
                          </div>
                        </div>
                      </div>

                      <div class="form-check pl-0">
                        <label class="form-check-label">
                        <a class="btn btn-default pl-0" href="?forget=true">Lupa Password ?</a>
                        </label>
                        <button type="submit" class="btn btn-login float-right">Masuk</button>
                      </div>
                      <br>
                      <div class="div-notice" onclick="showmodallogin()" style="cursor:pointer;">
                        <b>Pemberitahuan Penting</b> <br>
Anda memasuki situs web berpengaman. Setiap akses tanpa otorisasi, modifikasi atau merusak terhadap konten situs web ini adalah kejahatan serius dan tindakan semacam itu atau upaya Anda untuk melakukannya akan menyebabkan diambilnya tindakan hukum dan tuntutan terhadap Anda. Tindakan hukum tersebut termasuk tuntutan kriminal dan tindakan untuk penggantian kerugian dan kerusakan akibat aktifitas ilegal tersebut
                      </div>
                    <?php echo form_close(); ?>
                  <?php } ?>
                </div> 
              <?php } ?>
              <div class="d-none dk-md-block dk-lg-block" style="bottom: 20px; position: absolute; width: 100%; display: flex;flex-wrap: wrap;">
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-center">
                  <img height="40px" src="<?=base_url('assets/img/logo.png')?>">
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-center">
                  <!-- <img height="40px" src="<?php //echo base_url('assets/img/ojk-logos-tok.png')?>"> -->
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-center">
                  <img height="40px" src="<?=base_url('assets/img/ap2li-logo.png')?>">
                </div>
              </div>  
            </div>
          </div>
        </div>
      </div>
    </section>

    <div id="modal_aktivasi" style="margin: 5.75rem auto;" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false">
      <div class="modal-dialog modal-md" id="modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Pemberitahuan Penting</h4>
            <button type="button" id='closeModal' class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
          <div class="modal-body">
            Apabila anda mengalami kesulitan dalam melakukan aktivasi ulang akun, Anda dapat langsung menghubungi nomer Official Resmi PT di : 08133 409 6660 dengan melampirkan Foto KTP, ID IWS dan Nama Ibu sebagai pelengkap. Terima Kasih
          </div>

        </div> 
      </div> 
    </div>

    <div id="modal_aktivasi2" style="margin: 5.75rem auto;" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false">
      <div class="modal-dialog modal-md" id="modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Pemberitahuan Penting</h4>
            <button type="button" id='closeModal' class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
          <div class="modal-body">
            Anda akan dikenakan tarif sebesar <?=uang(option('biaya_vakum'))?> untuk aktivasi ulang akun tersebut, Anda dapat langsung menghubungi nomer Official Resmi PT di : 08133 409 6660 dengan melampirkan Foto bukti pembayaran aktifasi ulang. Terima Kasih
          </div>

        </div> 
      </div> 
    </div>

    <div id="modal_login" style="margin: 5.75rem auto;" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false">
      <div class="modal-dialog modal-md" id="modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Pemberitahuan Penting</h4>
            <button type="button" id='closeModal' class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
          <div class="modal-body">
            Anda memasuki situs web berpengaman. Setiap akses tanpa otorisasi, modifikasi atau merusak terhadap konten situs web ini adalah kejahatan serius dan tindakan semacam itu atau upaya Anda untuk melakukannya akan menyebabkan diambilnya tindakan hukum dan tuntutan terhadap Anda. Tindakan hukum tersebut termasuk tuntutan kriminal dan tindakan untuk penggantian kerugian dan kerusakan akibat aktifitas ilegal tersebut
          </div>

        </div> 
      </div> 
    </div>

    <script type="text/javascript">
      function viewPass(vari,vari2 = '') {
        var x = document.getElementById(vari);
        if (vari2 !== ''){
          var y = document.getElementById(vari2);
        }
        if (x.type === "password") {
          x.type = "text";
          if (vari2 !== ''){ y.type = "text"; }
          $('.viewPass').addClass('mdi-eye-off');
        } else {
          x.type = "password";
          if (vari2 !== ''){ y.type = "password"; }
          $('.viewPass').removeClass('mdi-eye-off');
        }
      }
      function showmodalaktivasi() {
        $('#modal_aktivasi').modal('show');
      }
      function showmodalaktivasi2() {
        $('#modal_aktivasi2').modal('show');
      }
      function showmodallogin() {
        $('#modal_login').modal('show');
      }
   
      $('#form_beliPin').submit(function(event) {
        event.preventDefault();
        $('body').loading();
        $.ajax({
          url: '<?php echo base_url('apps/postdata/usermodel/do_belipin') ?>',
          type: 'post',
          dataType: 'json',
          data: $('#form_beliPin').serialize(),
        })
        .done(function( data ) {
          $('input[name=csrf_iws]').val( data.csrf_data );
          if (data.status == false) {
            Swal.fire({
              title: data.heading,
              html: data.message,
              icon: data.type
            })
          }else{
            function pembayaran(result_data, status){
              $.ajax({
                url: '<?=base_url('paymentdata/handling')?>',
                type: 'get',
                dataType: 'json',
                data: {result_data, status},
              })
              .done(function(dataPembayaran) {
                $('input[name=csrf_iws]').val( dataPembayaran.csrf_data );
                Swal.fire({
                  title: dataPembayaran.heading,
                  html: dataPembayaran.message,
                  icon: dataPembayaran.type
                }).then(function(){
                  location.reload();
                });
              })
            }
            snap.pay(data.snap, {
              onSuccess: function(result){
                pembayaran(result, 'success');
              },
              onPending: function(result){
                pembayaran(result, 'pending');
              },
              onError: function(result){
                pembayaran(result, 'failed');
              }
            });
            
          }

        })
        .always(function(){
          $('body').loading('stop');
        });

      });

      $('#formForget').submit(function(event) {
        event.preventDefault();
        $('body').loading();
        $.ajax({
          url: '<?php echo base_url('userdata/do_forget') ?>',
          type: 'post',
          dataType: 'json',
          data: $('#formForget').serialize(),
        })
        .done(function( data ) {
          $('input[name=csrf_iws]').val( data.csrf_data );
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type
          }).then(function(){
            if (data.status) {window.location.href = '<?=base_url('?forget=done')?>';}
          })

        })
        .always(function(){
          $('body').loading('stop');
        });

      });

      $('#formReActivasi').submit(function(event) {
        event.preventDefault();
        $('body').loading();
        $.ajax({
          url: '<?php echo base_url('userdata/do_reactivasi') ?>',
          type: 'post',
          dataType: 'json',
          data: $('#formReActivasi').serialize(),
        })
        .done(function( data ) {
          $('input[name=csrf_iws]').val( data.csrf_data );
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type
          }).then(function(){
            if (data.status) {window.location.href = '<?=base_url('')?>';}
          })

        })
        .always(function(){
          $('body').loading('stop');
        });

      });

      $('#formVakum').submit(function(event) {
        event.preventDefault();
        $('body').loading();
        $.ajax({
          url: '<?php echo base_url('userdata/do_vakum') ?>',
          type: 'post',
          dataType: 'json',
          data: $('#formVakum').serialize(),
        })
        .done(function( data ) {
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type
          }).then(function(){
            if (data.status) {window.location.href = '<?=base_url('')?>';}
          })

        })
        .always(function(){
          $('body').loading('stop');
        });

      });

      $('#formReset').submit(function(event) {
        event.preventDefault();
        $('body').loading();
        $.ajax({
          url: '<?php echo base_url('userdata/do_reset') ?>',
          type: 'post',
          dataType: 'json',
          data: $('#formReset').serialize(),
        })
        .done(function( data ) {
          $('input[name=csrf_iws]').val( data.csrf_data );
          Swal.fire({
            title: data.heading,
            html: data.message,
            icon: data.type
          }).then(function(){
            if (data.status) {window.location.href = '<?=base_url()?>';}
          })

        })
        .always(function(){
          $('body').loading('stop');
        });

      });

      $('#formLogin').submit(function(event) {
        event.preventDefault();
        $('body').loading();
        $.ajax({
          url: '<?=base_url('userdata/do_login') ?>',
          type: 'post',
          dataType: 'json',
          data: $('#formLogin').serialize(),
        })
        .done(function( data ) {
          $('input[name=csrf_iws]').val( data.csrf_data );
          if (data.status == false){
            if (data.button == 'AKTIVASI'){
              Swal.fire({
                title: data.heading,
                html: data.message,  
                icon: data.type,
                showCloseButton: true, 
                showCancelButton: true,
                confirmButtonText: 'Lakukan Aktivasi Ulang',
              }).then((result) =>{
                if (result.value) {
                  window.location.href = '<?=base_url('?reactivasi=true')?>';
                }
              })
            }else if (data.button == 'VAKUM'){
              Swal.fire({
                title: data.heading,
                html: data.message,  
                icon: data.type,
                showCloseButton: true, 
                showCancelButton: true,
                confirmButtonText: 'Lakukan Aktivasi Ulang',
              }).then((result) =>{
                window.location.href = '<?=base_url('?vakum=')?>'+data.redirect;
              })
            }else{
              Swal.fire({
                title: data.heading,
                html: data.message,  
                icon: data.type
              }).then(function(){
                if (data.status) {
                  location.reload();
                }
              })
            }
          }else{
            Swal.fire({
              position: 'top-end',
              icon: 'success',
              title: data.message,
              showConfirmButton: false,
              timer: 1500
            });
            if (data.redirect != ''){
              window.location.href = '<?=base_url('page/index')?>';
            }else{
              location.reload();
            }
          }

        })
        .always(function(){
          $('body').loading('stop');
        });

      });
    
    var swiper = new Swiper('.swiper-container', {
      speed: 400,
      effect : 'fade',
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      grabCursor: true,
      loop: true,
      pagination: {
        el: '.swiper-pagination',
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });
    </script>
  </body>
</html>