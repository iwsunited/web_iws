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
    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/plugin/OwlCarousel/dist/assets/owl.carousel.min.css')?>">
    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/plugin/OwlCarousel/dist/assets/owl.theme.default.min.css')?>">
    
    <link href="<?=base_url()?>assets/plugin/sweet-alert/sweetalert.css" rel="stylesheet">
    
    <script async="async" data-cfasync="false" src="//pl22193993.toprevenuegate.com/34dbe0277f2bffd6c4cb95263690d9e6/invoke.js"></script>
    <script src="<?=base_url('assets/plugin/jquery/jquery.min.js')?>"></script> 
    <script src="<?=base_url()?>assets/js/jquery-ui.js"></script>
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
    <script src="<?=base_url('assets/plugin/jquery-loading/jquery.loading.js')?>"></script> 
    <script src="<?=base_url('assets/plugin/bootstrap/js/bootstrap.min.js')?>"></script>

    <?php
      $array_css  = array();
      $array_js   = array();

      $array_css[]  = 'assets/css/login-page2.css?v=11';

      foreach ($array_css as $css) {
        echo '<link rel="stylesheet" href="'.base_url($css).'">';
      }

    ?>
    
  </head>
  <body>
    <div class="main-wrapper">
      <div class="row auth-wrapper gx-0">
        <div class="col-lg-3 bg-success auth-box-2 on-sidebar">
          <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="row justify-content-center text-center">
              <div class="col-md-12">
                <div id="slider" class="carousel slide" data-ride="carousel">
                  <div class="carousel-inner" role="listbox">
                    <ol class="carousel-indicators">
                      <?php 
                        $count_slide = $this->db->get_where('master_slide', ['slide_show' => 'Y', 'slide_position' => 'login'])->num_rows();
                        for ($i=0; $i < $count_slide; $i++) { 
                          $active = ($i == 0)? 'active' : '';
                          echo '<li data-target="#slider" data-slide-to="'.$i.'" class="'.$active.'"></li>';
                        }
                      ?>
                    </ol>
                    <?php 
                      $this->db->order_by('slide_order', 'asc');
                      $get_slide = $this->db->get_where('master_slide', ['slide_position' => 'login', 'slide_show' => 'Y']);
                      $no = 1;
                      foreach ($get_slide->result() as $data_slide) {
                        $active = ($no == 1)? 'active' : '';
                        echo '
                          <div class="carousel-item '.$active.'">
                            <img class="img-fluid" src="'.base_url('assets/uploads/slide/'.$data_slide->slide_image).'" alt="Loading...">
                            <div class="carousel-caption d-none d-md-block">
                              <h3 class="text-white">'.$data_slide->slide_title.'</h3>
                            </div>
                          </div>
                        ';
                        $no++;
                      } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
          <div class="row justify-content-center w-100 mt-4 mt-lg-0">
            <div class="col-lg-12">
              <?php if ($this->input->get('forget') == 'true'){ ?>
                <div class="card">
                  <div class="card-body">
                    <div class="logo">
                      <h3>Recover Password</h3>
                      <p class="text-muted fs-4">
                        Enter your ID and instructions will be sent to you!
                      </p>
                    </div>
                    <div class="mt-4 pt-4">
                      <!-- Form -->
                      <?php echo form_open('', ['id' => 'formForget']); ?>
                        <!-- email -->
                        <div class="mb-4 pb-2">
                          <div class="form-floating">
                            <input class="form-control form-input-bg" name="username" type="text" required="" placeholder="PIN / Username">
                            <label for="tb-email">PIN / Username</label>
                          </div>
                        </div>
                        <div class="d-flex align-items-stretch button-group">
                          <button type="submit" class="btn btn-info btn-lg px-4">Submit</button>
                          <a href="<?=base_url()?>" id="to-login" class="btn btn-lg btn-light-secondary text-secondary font-medium">Cancel</a>
                        </div>
                      <?php echo form_close(); ?>
                    </div>
                  </div>
                </div>
              <?php }else if ($this->input->get('forget') == 'done'){ ?>
                <div class="card">
                  <div class="card-body">
                    <div class="logo">
                      <h3>Recover Password</h3>
                      <p class="text-muted fs-4">
                        Enter your Email and instructions will be sent to you!
                      </p>
                    </div>
                    <div class="mt-4 pt-4">
                      <!-- Form -->
                      <?php echo form_open('', ['id' => 'formReset']); ?>
                        <!-- email -->
                        <div class="mb-4 pb-2">
                          <div class="form-floating">
                            <input class="form-control form-input-bg text-uppercase" name="kodepin" type="text" required="" placeholder="KODE PIN DARI WHATSAPP">
                            <label for="tb-email">KODE PIN</label>
                          </div>
                        </div>
                        <div class="mb-4 pb-2">
                          <div class="form-floating">
                            <input class="form-control form-input-bg text-uppercase" name="username" type="text" required="" placeholder="PIN (IWSXXXXXXX)">
                            <label for="tb-email">PIN / Username</label>
                          </div>
                        </div>
                        <div class="mb-4 pb-2">
                          <div class="form-floating">
                            <input class="form-control form-input-bg" name="password" type="password" required="" placeholder="Password">
                            <label for="tb-email">Password</label>
                          </div>
                        </div>
                        <div class="mb-4 pb-2">
                          <div class="form-floating">
                            <input class="form-control form-input-bg" name="repassword" type="password" required="" placeholder="Password">
                            <label for="tb-email">Ulangi Password</label>
                          </div>
                        </div>
                        <div class="d-flex align-items-stretch button-group">
                          <button type="submit" class="btn btn-info btn-lg px-4">Ubah Password</button>
                        </div>
                      <?php echo form_close(); ?>
                    </div>
                  </div>
                </div>
              <?php }else if ($this->input->get('reactivasi') == 'true'){ ?>
                <div class="card">
                  <div class="card-body">
                    <h2>Aktivasi Ulang Akun IWS</h2>
                    <form class="form-horizontal mt-4 pt-4 needs-validation" id="formReActivasi" novalidate="" method="POST">
                      <div class="form-floating mb-3">
                        <input type="text" name="pin" class="form-control text-uppercase form-input-bg" id="tb-pin" placeholder="PIN" required="">
                        <label for="tb-pin">ID. Member</label>
                      </div>
                      <div class="form-floating mb-3">
                        <input type="text" name="serial" class="form-control text-uppercase form-input-bg" id="text-password" required="" placeholder="Nomor Serial">
                        <label for="text-password">Serial</label>
                      </div>
                      <div class="form-floating mb-3">
                        <input type="date" name="tanggal" class="form-control form-input-bg" id="text-tgllhr"  required=""  placeholder="Tanggal Lahir">
                        <label for="text-tgllhr">Tanggal Lahir</label>
                      </div>
                      <div class="form-floating mb-3">
                        <input type="text" name="ibu_kandung" class="form-control text-uppercase form-input-bg" id="text-namaibu"  required="" placeholder="Nama Gadis Ibu Kandung">
                        <label for="text-namaibu">Nama Ibu Kandung</label>
                      </div>
                      <div class="d-flex align-items-stretch button-group mt-4 pt-2">
                        <button type="submit" class="btn btn-info btn-lg px-4">VERIFIKASI ULANG</button>
                      </div>
                    </form>
                  </div>
                </div>  
              <?php }else if ($this->input->get('vakum')){ ?>
                <div class="card">
                  <div class="card-body">
                    <h2>Aktivasi Ulang Akun IWS</h2>
                    <form class="form-horizontal mt-4 pt-4 needs-validation" id="formReActivasi" novalidate="" method="POST">
                      <div class="form-floating mb-3">
                        <input type="text" name="pin" class="form-control text-uppercase form-input-bg" id="tb-pin" value="<?=$this->input->get('vakum')?>" required="">
                        <label for="tb-pin">ID. Member</label>
                      </div>
                      <div class="form-floating mb-3">
                        <input type="text" name="serial" class="form-control text-uppercase form-input-bg" id="text-password" required="" placeholder="Nomor Serial">
                        <label for="text-password">Serial</label>
                      </div>
                      <div class="form-floating mb-3">
                        <input type="date" name="serial" class="form-control form-input-bg" id="text-tgllhr"  required=""  placeholder="Tanggal Lahir">
                        <label for="text-tgllhr">Tanggal Lahir</label>
                      </div>
                      <div class="div-notice" style="font-size:12px" onClick="showmodalaktivasi2()" style="cursor:pointer;">
                        <b>Pemberitahuan Penting</b> <br>
                        Anda akan dikenakan tarif sebesar <?=uang(option('biaya_vakum'))?> untuk aktivasi ulang akun tersebut, Anda dapat langsung menghubungi nomer Official Resmi PT di : 08133 409 6660 dengan melampirkan Foto bukti pembayaran aktifasi ulang. Terima Kasih
                      </div>
                      <div class="d-flex align-items-stretch button-group mt-4 pt-2">
                        <button type="submit" class="btn btn-info btn-lg px-4">VERIFIKASI ULANG</button>
                      </div>
                    </form>
                  </div>
                </div>  
              <?php }else{ ?>
                <div class="card">
                  <div class="card-body">
                    <h3>Selamat Datang di IWS United</h3>
                    <form class="form-horizontal mt-4 pt-4 needs-validation" id="formLogin" novalidate="" method="POST">
                      <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control form-input-bg" value="<?=get('user')?>" id="tb-email" placeholder="IWSXXXXXXX" required="">
                        <label for="tb-email">ID. Member</label>
                        <div class="invalid-feedback">ID Member is required</div>
                      </div>

                      <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control form-input-bg" id="text-password" placeholder="PASSWORD" required="">
                        <label for="text-password">Password</label>
                        <div class="invalid-feedback">Password is required</div>
                      </div>

                      <div class="d-flex align-items-center mb-3">
                        <div class="ms-auto">
                          <a href="<?=base_url('?forget=true')?>" id="to-recover" class="fw-bold">Lupa Password?</a>
                        </div>
                      </div>
                      <div class="d-flex align-items-stretch button-group mt-4 pt-2">
                        <button type="submit" class="btn btn-info btn-lg px-4">Masuk</button>
                      </div>
                      <div class="d-flex align-items-right text-right pull-right">
                        <a href="https://iwsunited.co.id" class="">Kembali Ke Halaman Utama</a>
                      </div>
                    </form>
                  </div>
                </div>  
              <?php } ?>
            </div>
          </div>
        </div>
        <div class="col-lg-3 bg-faded auth-box-2 on-sidebar" style="border-left: 1px solid #ebebeb;">
          <h3>Latest News</h3><hr>
          <div class="" style="max-height:80vh; overflow: auto;">
            <div id="container-34dbe0277f2bffd6c4cb95263690d9e6"></div>
            <div class="row text-center">
              <?php 
                $this->db->limit(4);
                $this->db->order_by('blog_id', 'desc');
                $getBlog = $this->db->get('tb_blogs');
                foreach($getBlog->result() as $blog){
                 
              ?>
              <div class="col-md-7 col-lg-12 col-xl-9">
                <div class="row">
                  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card text-secondary">
                      <a href="https://iwsunited.co.id/blogs/<?=$blog->blog_id?>" target="_blank">
                        <div class="card-body">
                          <h5 class="card-title"><?php echo $blog->blog_title?></h5>
                          <img src="<?php echo base_url('assets/uploads/blogs/').$blog->blog_image?>" class="card-img-top" alt="...">
                          <p class="card-text"><small class="text-muted"><?php echo date('d-m-Y', strtotime($blog->blog_created))?></small></p>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
      <!-- -------------------------------------------------------------- -->
      <!-- Login box.scss -->
      <!-- -------------------------------------------------------------- -->
    </div>
  </body>
  <script type="text/javascript" src="<?=base_url('assets/plugin/OwlCarousel/dist/owl.carousel.js')?>"></script>
  <script type="text/javascript">
      function viewPass(vari,vari2 = '') {
        var x = document.getElementById(vari);
        if (vari2 !== ''){
          var y = document.getElementById(vari2);
        }
        if (x.type === "password") {
          x.type = "text";
          if (vari2 !== ''){ y.type = "text"; }
          $('.viewPass').addClass('fa-eye-slash');
        } else {
          x.type = "password";
          if (vari2 !== ''){ y.type = "password"; }
          $('.viewPass').removeClass('fa-eye-slash');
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

      var owl = $('.owl-carousel');
      owl.owlCarousel({
          items:1,
          loop:true,
          margin:10,
          animateOut: 'fadeOut',
          autoplay:true,
          autoplayTimeout:5000,
          autoplayHoverPause:false
      });
    </script>
</html>