<!DOCTYPE html>
<html lang="en" class="js menu-active">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title><?php echo 'Member Area - ' .CNF_APPNAME; ?></title>
  <link rel="shortcut icon" href="<?=base_url('assets/img/logo-only.png')?>">

  <link rel="stylesheet" href="<?=base_url()?>assets/dist/css/style.min.css?v=3.5">
  <link rel="stylesheet" href="<?=base_url()?>assets/extra-libs/c3/c3.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/dist/css/bootstrap-spacing.css">
  
  <link rel="stylesheet" href="<?=base_url()?>assets/plugin/sweet-alert/sweetalert.css">
  <link rel="stylesheet" href="<?=base_url('assets/css/jquery-ui.css')?>">
  <link rel="stylesheet" href="<?=base_url('assets/css/jquery.dataTables.min.css')?>">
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
  <script src="<?=base_url('assets/js/select2.min.js')?>"></script>
  <script src="<?=base_url('assets')?>/plugin/autonumeric/autonumeric.js"></script>

  
  <style type="text/css">
    .background-tematik{
      background: url('<?=base_url('assets/img/backwebiws.png')?>') !important;
      background-color: #fbdfde !important;
      background-repeat: no-repeat !important;
      background-size: cover !important;
      background-position: right 1px top 1px !important;
    }
    @media (max-width: 767px) { /*Untuk HP*/
      .background-tematik{
        background: url('<?=base_url('assets/img/backwebiws-mobile.png')?>') !important;
        background-color: #fbdfde !important;
        background-repeat: no-repeat !important;
        background-size: contain !important;
        background-position: center !important;
      }
    }
    .background-opaciti{
      opacity: .95 !important;
    }
    #ui-datepicker-div{
      z-index: 9999 !important;
    }
    .loading-overlay {
      z-index: 9999 !important;
    }
    .material-switch > input[type="checkbox"] {
        display: none;   
    }

    .material-switch > label {
        cursor: pointer;
        height: 0px;
        position: relative; 
        width: 40px;  
    }

    .material-switch > label::before {
        background: rgb(0, 0, 0);
        box-shadow: inset 0px 0px 10px rgba(0, 0, 0, 0.5);
        border-radius: 8px;
        content: '';
        height: 16px;
        margin-top: -8px;
        position:absolute;
        opacity: 0.3;
        transition: all 0.4s ease-in-out;
        width: 40px;
    }
    .material-switch > label::after {
        background: rgb(255, 255, 255);
        border-radius: 16px;
        box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.3);
        content: '';
        height: 24px;
        left: -4px;
        margin-top: -8px;
        position: absolute;
        top: -4px;
        transition: all 0.3s ease-in-out;
        width: 24px;
    }
    .material-switch > input[type="checkbox"]:checked + label::before {
        background: inherit;
        opacity: 0.5;
    }
    .material-switch > input[type="checkbox"]:checked + label::after {
        background: inherit;
        left: 20px;
    }
    .message-unread{
      background-color: aliceblue !important;
    }

    .dataTables_wrapper .dataTables_processing{
      background-color: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.9) 25%, rgba(255, 255, 255, 0.9) 75%, rgba(255, 255, 255, 0) 100%) !important;
      top: 0% !important;
      left : 0% !important;
      height: 100% !important;
      margin-left : 1px !important;
      margin-top: 1px !important;
      padding-top: 50% !important;
    }
  </style>
  <?php 
    if ($this->session->userdata('type') != 'member'){
      $karyawan = $this->db->get_where('master_karyawan', ['karyawan_id' => $this->session->userdata('member_id')])->row();
      $userdata['secure_username'] = $karyawan->karyawan_nama;
      $userdata['member_nama'] = ' Admin';
      $userdata['member_tanggal_join'] = '';
      $userdata['secure_id'] = $karyawan->karyawan_id;
      $userdata = (object) $userdata;
    }else{
      $userdata = userdata();
    }

  ?>

</head>

<body id='body'>
  <script src="https://www.gstatic.com/firebasejs/8.2.8/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.2.8/firebase-messaging.js"></script>
    <script type="text/javascript">
        // TODO: Replace the following with your app's Firebase project configuration
        // For Firebase JavaScript SDK v7.20.0 and later, `measurementId` is an optional field
        var firebaseConfig = {
          apiKey: "AIzaSyA7B6XQmQ0HFXrpdjFvIA3XhK6_blzCvWo",
          authDomain: "iws-web-2179b.firebaseapp.com",
          projectId: "iws-web-2179b",
          storageBucket: "iws-web-2179b.appspot.com",
          messagingSenderId: "332980852378",
          appId: "1:332980852378:web:9d627468921f05cfc5b123",
          measurementId: "G-DR109CJQ2R"
        };

        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
    </script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-163321089-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-163321089-1');
    </script>

  <div class="preloader">
    <div class="lds-ripple">
      <div class="lds-pos"></div>
      <div class="lds-pos"></div>
    </div>
  </div>

  <style type="text/css">
    @media (max-width: 767px) {
      .only-phone{
        background-color: var(--WARNA_UTAMA);
        color:  white;
        display: block;
        z-index: 99998;
        left: 0px;
        position: fixed;
        top: 60%;
        margin-top: -50px;
        cursor: pointer;
        padding: 20px 10px 20px 10px;
        transition: .2s ease-in;
      }
      .hidethat{
        transition: .2s ease-in;
        left: 250px;
      }
    }
    @media (min-width: 768px) {
      .only-phone{
        display: none;
      }
    }
  </style>
  <div class="side_men d-block d-md-none">
    <i class="fa fa-chevron-right fa-chevron-left only-phone nav-toggler" id="togler-left"></i>
  </div>

  <div id="main-wrapper">
    <header class="topbar">
      <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
          <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class=" ti-menu ti-close"></i></a>
          <a class="navbar-brand" href="<?=base_url()?>">
            <b class="logo-icon">
              <img src="<?=base_url('assets/img/logo_new3.gif')?>" height="50px" alt="logo" class="dark-logo" />
              <img src="<?=base_url('assets/img/logo_new3.gif')?>" height="50px" alt="logo" class="light-logo" />
            </b>
            <span class="logo-text">
              <img src="<?=base_url('assets/img/logo-text.png')?>" height="50px" alt="logo" class="dark-logo" />
              <img src="<?=base_url('assets/img/logo-text.png')?>" height="50px" class="light-logo" alt="logo" />
            </span>
          </a>
          <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more"></i></a>
        </div>
        <div class="navbar-collapse collapse" id="navbarSupportedContent">
          <ul class="navbar-nav float-left mr-auto">
            <li class="nav-item d-none d-md-block"><a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a></li>
          </ul>
          <ul class="navbar-nav float-right">
            <li class="nav-item dropdown notifikasi">
              <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="mdi mdi-bell font-24"></i>
                <span class="badge badge-primary"><?=$this->notifmodel->count()?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right mailbox animated bounceInDown">
                <span class="with-arrow"><span class="bg-primary"></span></span>
                <ul class="list-style-none">
                  
                  <li>
                    <div class="message-center notifications">
                      <?php 
                      
                        $theid = $userdata->secure_id;
                        if ($this->session->userdata('type') != 'member'){
                          $this->db->where('notif_adminid', $theid);
                          $this->db->order_by('notif_statusadmin', 'asc');
                        }else{
                          $this->db->where('notif_secureid', $theid);
                          $this->db->order_by('notif_statusmember', 'asc');
                        }
                        $this->db->limit(10);
                        $this->db->order_by('notif_id', 'desc');
                        $get = $this->db->get('master_notif');
                        if ($get->num_rows() > 0){
                        foreach ($get->result() as $notif): 
                          if ($this->session->userdata('type') != 'member'){
                            $mes_status = ($notif->notif_statusadmin != 'done')? 'message-unread' : '';
                          }else{
                            $mes_status = ($notif->notif_statusmember != 'done')? 'message-unread' : '';
                          }
                          ?>
                        <a href="javascript:void(0)" type="button" 
                          data-toggle="modal" 
                          data-title="Lihat Detail" 
                          data-href="<?=base_url('user/modal/notifikasi?id='.$notif->notif_id)?>" 
                          data-target="#ajax-modal" class="message-item <?=$mes_status?>">
                          <div class="mail-contnet">
                            <h5 class="time"><?=$notif->notif_created;?></h5>
                            <span class="message-title"><?php $isi = (strlen($notif->notif_text) > 25 )? substr($notif->notif_text, 0, 25).'...' : $notif->notif_text; echo strip_tags($isi)?></span> 
                            
                          </div>
                        </a>
                      <?php endforeach; } ?>
                    </div>
                  </li>
                  <li>
                    <?php 
                      if ($this->session->userdata('type') != 'member'){
                        $link = 'adminpage/report_notifikasi';
                      }else{
                        $link = 'page/notifikasi';
                      }
                    ?>
                    <a class="nav-link text-center m-b-5" href="<?=base_url($link)?>"> <strong>Lihat Semua</strong> <i class="fa fa-angle-right"></i></a>
                  </li>
                </ul>
              </div>
            </li>
            <?php if ($this->session->userdata('type') == 'member'){ ?>
              <li class="nav-item dropdown shopping_cart">
                <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="mdi mdi-cart font-24"></i>
                  <span class="badge badge-primary" id="jumlah_cart"><?=$this->cart->total_items()?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right mailbox animated bounceInDown">
                  <span class="with-arrow"><span class="bg-primary"></span></span>
                  <ul class="list-style-none">
                    
                    <li>
                      <div class="message-center notifications">
                        <?php foreach ($this->cart->contents() as $items): ?>
                          <a href="javascript:void(0)" style="cursor: default;" class="message-item">
                            <span>
                              <?php if ($this->cart->has_options($items['rowid']) == TRUE):
                                $img = $this->cart->product_options($items['rowid'])['image']?>
                              <img class="img-responsive" style="max-width: 50px" src="<?php echo base_url('assets/uploads/produk/'.$img) ?>">
                            <?php  endif; ?>
                            </span>
                            <div class="mail-contnet">
                              <h5 class="message-title"><?=$items['name'];?></h5>
                              <span class="time">QTY : <?=$items['qty']?></span> 
                              <div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem('<?=$items['rowid']?>')"><i class="mdi mdi-delete"></i></button>
                              </div>
                            </div>
                          </a>
                        <?php endforeach; ?>
                      </div>
                    </li>
                    <li>
                      <a class="nav-link text-center m-b-5" href="<?=base_url('page/shopcart')?>"> <strong>Lihat Keranjang</strong> <i class="fa fa-angle-right"></i> <br>
                        Total : <?=uang($this->cart->total())?></a>

                    </li>
                  </ul>
                </div>
              </li>
            <?php } ?>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?=base_url('assets/img/logo-only.png')?>" alt="user" class="rounded-circle" width="31"></a>
              <div class="dropdown-menu dropdown-menu-right user-dd animated flipInY">
                <span class="with-arrow"><span class="bg-primary"></span></span>
                <div class="d-flex no-block align-items-center p-15 bg-utama text-white m-b-10">
                  <div class=""><img src="<?=base_url('assets/img/logo-only.png')?>" alt="user" class="img-circle" width="60"></div>
                  <div class="m-l-10 pt-2"> 
                    <h6 class="m-b-0"><?=$userdata->member_nama?></h6>
                    <p class=" m-b-0"><?=$userdata->secure_username?></p>
                  </div>
                </div>
                <?php if ($this->session->userdata('type') == 'member'): ?>
                  <a 
                    class="dropdown-item" 
                    href="javascript:void(0)" 
                    data-toggle="modal" 
                    data-title="PROFIL SAYA" 
                    data-href="<?=base_url('user/modal/user_profil')?>"
                    data-target="#ajax-modal"
                  ><i class="ti-user m-r-5 m-l-5"></i> My Profile</a>
                <?php endif; ?>
                <?php if($this->session->userdata('type') == 'member'){ ?>
                <a class="dropdown-item" href="<?=base_url('page/edit_profile')?>"><i class="ti-settings m-r-5 m-l-5"></i> Account Setting</a> 
              <?php }else{ ?>
                <a class="dropdown-item" href="<?=base_url('adminpage/edit_profile')?>"><i class="ti-settings m-r-5 m-l-5"></i> Account Setting</a>
              <?php } ?>
                <?php if($this->session->userdata('type') == 'member'){ ?>
                  <?php if ($this->session->userdata('member_before') != ''){ ?>
                    <a class="dropdown-item" href="<?=base_url('user/login_back_/back')?>"><i class="mdi mdi-account-switch m-r-5 m-l-5"></i> Kembali Ke User Utama</a>
                  <?php }else{ ?>
                    <!-- <a class="dropdown-item"
                      href="javascript:void(0)" 
                      data-toggle="modal" 
                      data-modalsize="modal-sm"
                      data-title="GANTI USER" 
                      data-href="<?=base_url('user/modal/account_switching')?>"
                      data-target="#ajax-modal">
                      <i class="mdi mdi-account-switch m-r-5 m-l-5"></i> Account Switching
                    </a> -->
                    <!-- <a class="dropdown-item" href="<?=base_url('set_account_switch')?>"><i class="mdi mdi-account-multiple-plus m-r-5 m-l-5"></i> Setting Account Switching</a> -->

                <?php }} ?>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item actLogout" href="javascript:void(0)"><i class="fa fa-power-off m-r-5 m-l-5"></i> Logout</a>
                <div class="dropdown-divider"></div>
              </div>
            </li>
            <li class="nav-item pt-2 text-right dropdown" style="font-size: 12px">
              <?=substr($userdata->member_nama, 0, 10)?><?php //(is_verified())? '<i class="mdi mdi-head-check text-success"></i>' : '' ?>
              <br>
              <?=$userdata->secure_username?>
              <br>
              <?=($userdata->member_tanggal_join == '')? '' : date('d F Y', strtotime($userdata->member_tanggal_join))?>
            </li>
          </ul>
        </div>
      </nav>
    </header>

    <aside class="left-sidebar">
      <div class="scroll-sidebar">
        <nav class="sidebar-nav">
          <ul id="sidebarnav">      
            <?php echo $this->load->view('library/navigation-main', array(), TRUE); ?>
            <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link actLogout" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-directions"></i><span class="hide-menu">Log Out</span></a></li>
          </ul>
        </nav>
      </div>
    </aside>
    
    <div class="page-wrapper">
      <div class="container-fluid"> <!-- background-tematik -->
        <div class="background-opaciti" style="margin-bottom:20px"> 
        <?php echo $content ?>
        <?php echo $footer ?> 
        </div>
      </div>

      <footer class="footer text-center text-white" style="z-index:3;position: fixed;bottom: 0px; width: 100%;box-shadow: 0 0 7px 1px #999">
        All Rights Reserved by <a style="color:red !important" href="<?=base_url()?>"><?=CNF_APPNAME?></a>. Designed and Developed by <a style="color:red !important" href="<?=base_url()?>"><?=CNF_APPNAME?></a>.
      </footer>
    </div>

    <div class="modal fade" id="change-password">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Ganti Password !</h4>
          </div>
          <div class="modal-body">

            <div id="change-password-message"></div>

            <?php echo form_open('', array('id' => 'change-password-form', 'class' => 'form-horizontal'), null); ?> 
              
              <label>Password Sekarang:</label>
              <input type="password" autocomplete="on" name="password_sekarang" class="form-control">
              
              
              <label>Password Baru:</label>
              <input type="password" autocomplete="on" name="new_password" class="form-control">
              
              
              <label>Ulangi Password:</label>
              <input type="password" autocomplete="on" name="confirmasi_password" class="form-control">
              
              <br>

              <div class="text-center"><button type="button" id="submit-change" class="btn btn-success btn-sm">Update</button></div>
            </form>
            <script type="text/javascript">
              $("#submit-change").click(function(){
                
                var form_data   = $('#change-password-form').serialize();

                  $.ajax({
                    url   : '<?=base_url('user/change_password')?>', 
                    data  : form_data + "&do_update=true&<?php echo $this->security->get_csrf_token_name(); ?>=<?php echo $this->security->get_csrf_hash(); ?>",
                    type  : 'post',
                    success: function(result){
                        $("#change-password-message").html(result);
                      }
                  });

              }); 
            </script>
          </div>
        </div>
      </div>
    </div>

    <div id="ajax-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" id="modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Modal Heading</h4>
            <button type="button" id='closeModal' class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
          <div class="modal-body">
            ...
          </div>
        </div> 
      </div> 
    </div>

    <div id="payment_modal" class="modal fade" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog" id="modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Pembayaran</h4>
            <button type="button" id='closeModal' class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
          <div class="modal-body">
            ...
          </div>
        </div> 
      </div> 
    </div>

    <div id="modal_voucher" style="margin: 5.75rem auto;" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false">
      <div class="modal-dialog" id="modal-size">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Voucher Saya</h4>
            <button type="button" id='closeModal' class="close" data-dismiss="modal" aria-hidden="true">×</button>
          </div>
          <div class="modal-body">
            ...
          </div>

        </div> 
      </div> 
    </div>

    <div class="modal fade" id="modal-ganti-foto">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h4 class="modal-title">Ganti Foto</h4>
          </div>
          <div class="modal-body text-center" style="padding: 50px 0">
            
            <?php echo form_open('user/update_profile_photo', array('class' => 'form-inline', 'enctype' => 'multipart/form-data'), null); ?>  

              <input type="hidden" name="userid" value="<?=$this->session->userdata('member_id');?>" >
            
              <div class="form-group">
                <input type="file" name="userfile" class="" placeholder="Input field">
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-success">Upload</button>
              </div>

            <?php echo form_close(); ?>

          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap tether Core JavaScript -->
  <script src="<?=base_url('assets/libs/popper.js/dist/umd/popper.min.js')?>"></script>
  <script src="<?=base_url('assets/libs/bootstrap/dist/js/bootstrap.min.js')?>"></script>
  <!-- apps -->
  <script src="<?=base_url('assets/plugin/clipboard/clipboard.min.js')?>"></script> 
  <script src="<?=base_url('assets/dist/js/app.min.js')?>"></script>
  <script src="<?=base_url('assets/dist/js/app.init.mini-sidebar.js')?>"></script>
  <script src="<?=base_url('assets/dist/js/app-style-switcher.js')?>"></script>
  <!-- slimscrollbar scrollbar JavaScript -->
  <script src="<?=base_url('assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js')?>"></script>
  <script src="<?=base_url('assets/extra-libs/sparkline/sparkline.js')?>"></script>
  <!--Wave Effects -->
  <script src="<?=base_url('assets/dist/js/waves.js')?>"></script>
  <!--Menu sidebar -->
  <script src="<?=base_url('assets/dist/js/sidebarmenu.js')?>"></script>
  <!--Custom JavaScript -->
  <script src="<?=base_url('assets/dist/js/custom.min.js?v=1')?>"></script>
  <!--This page JavaScript -->
  <!--c3 charts -->
  <script src="<?=base_url('assets/extra-libs/c3/d3.min.js')?>"></script>
  <script src="<?=base_url('assets/extra-libs/c3/c3.min.js')?>"></script>
  <!--chartjs -->
  <script src="<?=base_url('assets/libs/chart.js/dist/Chart.min.js')?>"></script>
  <script src="<?=base_url('assets/dist/js/pages/dashboards/dashboard1.js')?>"></script>



  <script type="text/javascript">
    function deleteItem(rowID) {
      Swal.fire({
        title: 'Hapus Item ',
        text: "Yakin menghapus item ini?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!'
      }).then((result) => {
        if (result.value) {
          $('body').loading();
          $.ajax({  
            url: '<?=base_url('shopdata/deleteItem')?>', 
            type: 'get',
            dataType: 'json',
            data: {rowID},
          })
          .done(function() {
            $(".shopping_cart").load(" .shopping_cart > *");
            $(".table-cart").load(" .table-cart > *");
          })
          .always(function() {
            $('body').loading('stop');
          })
        }
      }) 
    }
  </script>
  <script>
    $(".actLogout").click(function(event) {
      Swal.fire({
        title: 'Keluar dari Virtual Office Anda?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya !',
        cancelButtonText: 'Tidak'
      }).then((result) => {
        if (result.value) {
          window.location = "<?=base_url('main/logout')?>";
        }
      })
    });

    $(document).on('show.bs.modal', '.modal', function () {
      var zIndex = 1040 + (10 * $('.modal:visible').length);
      $(this).css('z-index', zIndex);
      setTimeout(function() {
          $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
      }, 0);
    });

    $(document).on('hidden.bs.modal', '.modal', function () {
      $('.modal:visible').length && $(document.body).addClass('modal-open');
    });

    $("#ajax-modal").on("show.bs.modal", function(e) {
      $('.modal-body').html('loading.....');
      var link = $(e.relatedTarget);
      var modalSize = (link.data('modalsize'))? link.data('modalsize') : 'modal-lg';
      $(this).find('#modal-size').removeClass('modal-lg');
      $(this).find('#modal-size').removeClass('modal-sm');
      $(this).find('#modal-size').removeClass('modal-md');
      $(this).find('#modal-size').addClass(modalSize);
      $(this).find(".modal-body").load(link.data("href"));
      $('h4.modal-title').text( link.data("title") );
    });

    $("#payment_modal").on("show.bs.modal", function(e) {
      $('.modal-body').html('loading.....');
      var link = $(e.relatedTarget);
      var modalSize = (link.data('modalsize'))? link.data('modalsize') : 'modal-lg';
      $(this).find('#modal-size').removeClass('modal-lg');
      $(this).find('#modal-size').removeClass('modal-sm');
      $(this).find('#modal-size').removeClass('modal-md');
      $(this).find('#modal-size').addClass(modalSize);
      $(this).find(".modal-body").load(link.data("href"));
      $('h4.modal-title').text( link.data("title") );
    });

    $("#modal_voucher").on("show.bs.modal", function(e) {
      $(this).find(".modal-body").html('loading.....');
      var link = $(e.relatedTarget);
      var modalSize = (link.data('modalsize'))? link.data('modalsize') : 'modal-md';
      $(this).find('#modal-size').removeClass('modal-lg');
      $(this).find('#modal-size').removeClass('modal-sm');
      $(this).find('#modal-size').removeClass('modal-md');
      $(this).find('#modal-size').addClass(modalSize);
      $(this).find(".modal-body").load(link.data("href"));
      $(this).find('h4.modal-title').text( link.data("title") );
    });

    
    $('.reload_page').click(function(event) {
      event.preventDefault();
      $(this).find('i').addClass('fa-spin');
        setTimeout(function(){ 
          location.reload();
          $(this).find('i').removeClass('fa-spin');
        }, 500);
    });

    $('#closeModal').click(function(event) {
      window.stop();
    });

    function printElem(divId, title) {
      var content = document.getElementById(divId).innerHTML;
      var mywindow = window.open('', title, 'height=600,width=800');

      mywindow.document.write('<html><head><title>'+title+'</title>');
      mywindow.document.write('<link rel="stylesheet" href="<?=base_url()?>assets/styles/style.min.css">');
      mywindow.document.write('<style>.hidden_button{display:none!important}</style>');
      mywindow.document.write('</head><body >');
      mywindow.document.write(content);
      mywindow.document.write('</body></html>');

      mywindow.document.close();
      mywindow.focus()
      mywindow.print();
    }

    function fnExcelReport(TableID)
    {
      var tab_text="<table border='2px'><tr bgcolor='#87AFC6'>";
      var textRange; var j=0;
      tab = document.getElementById(TableID); // id of table

      for(j = 0 ; j < tab.rows.length ; j++) 
      {     
          tab_text=tab_text+tab.rows[j].innerHTML+"</tr>";
          //tab_text=tab_text+"</tr>";
      }

      tab_text=tab_text+"</table>";
      tab_text= tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
      tab_text= tab_text.replace(/<img[^>]*>/gi,""); // remove if u want images in your table
      tab_text= tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

      var ua = window.navigator.userAgent;
      var msie = ua.indexOf("MSIE "); 

      if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
      {
          txtArea1.document.open("txt/html","replace");
          txtArea1.document.write(tab_text);
          txtArea1.document.close();
          txtArea1.focus(); 
          sa=txtArea1.document.execCommand("SaveAs",true,"Excell.xls");
      }else{                 //other browser not tested on IE 11
          sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));  
      }
      return sa;
    }

    function newexportaction(e, dt, button, config) {
      var self = this;
      var oldStart = dt.settings()[0]._iDisplayStart;
      dt.one('preXhr', function (e, s, data) {
        // Just this once, load all data from the server...
        data.start = 0;
        data.length = 2147483647; 
        dt.one('preDraw', function (e, settings) {
          // Call the original action function
          if (button[0].className.indexOf('buttons-copy') >= 0) {
              $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
          } else if (button[0].className.indexOf('buttons-excel') >= 0) {
              $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                  $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                  $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
          } else if (button[0].className.indexOf('buttons-csv') >= 0) {
              $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                  $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                  $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
          } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
              $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                  $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                  $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
          } else if (button[0].className.indexOf('buttons-print') >= 0) {
              $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
          }
          dt.one('preXhr', function (e, s, data) {
              settings._iDisplayStart = oldStart;
              data.start = oldStart;
          });
          setTimeout(dt.ajax.reload, 0);
          return false;
        });
      });
      // Requery the server with the new one-time export settings
      dt.ajax.reload();
    };

    
    
    function hidealert(data){
      $('#'+data).hide();
    }

    $( ".datepicker" ).datepicker({
      changeMonth: true,
      changeYear: true,
      dateFormat: $('.datepicker').data('format')
    });

    function uang(num) {
      return 'Rp. ' + num.toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
    }

    function angka(num) {
      num = num*1;
      return 'Rp. ' + num.toFixed(0).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
    }

    const messaging = firebase.messaging();
    messaging.usePublicVapidKey('BKxrrco-1dNiWiFgHs38Eo6yozo2gEOk9ifc-r1weCXQN1UlvNi1vSBBdmQk3PeKKK0G1wAfugOg7XEt7jVysIE');

    const tokenDivId = 'token_div';

    messaging.onMessage((payload) => {
      var notificationObj = new Notification('IWS UNITED', {
        icon: '<?=base_url('/assets/img/logo-only.png')?>',
        body: payload.notification.body,
      });
      const audio = new Audio('<?=base_url('assets/sound/notification.mp3')?>');
      audio.play();
      Swal.fire({
        position: 'top-end',
        icon: 'info',
        title: 'IWS Notification',
        text: payload.notification.body+'',
        showConfirmButton: false,
        timer: 5000
      });
    });

    jQuery(document).ready(function($) {
      requestPermission();
    });

    function requestPermission() {
      // console.log('Requesting permission...');
      Notification.requestPermission().then((permission) => {
        if (permission === 'granted') {
          console.log('Notification permission granted.');
          // TODO(developer): Retrieve a registration token for use with FCM.
          // In many cases once an app has been granted notification permission,
          // it should update its UI reflecting this.
          resetUI();
        } else {
          console.log('Unable to get permission to notify.');
        }
      });
    }

    function showToken(text = '', err = ''){
      console.log(text);
      if (err != ''){
        console.log(err);
      }
    }

    function resetUI() {
      // Get registration token. Initially this makes a network call, once retrieved
      // subsequent calls to getToken will return from cache.

      messaging.getToken({vapidKey: 'BKxrrco-1dNiWiFgHs38Eo6yozo2gEOk9ifc-r1weCXQN1UlvNi1vSBBdmQk3PeKKK0G1wAfugOg7XEt7jVysIE'}).then((currentToken) => {
        if (currentToken) {
          sendTokenToServer(currentToken);
          updateUIForPushEnabled(currentToken);

          $.ajax({
            url: '<?=base_url('userdata/save_token')?>',
            type: 'post',
            dataType: 'json',
            data: {currentToken},
          })
          .done(function() {
            console.log("success");
          })
          .fail(function() {
            console.log("error");
          })
          .always(function() {
            console.log("complete");
          });
          
        } else {
          // Show permission request.
          // console.log('No registration token available. Request permission to generate one.');
          // Show permission UI.
          // updateUIForPushPermissionRequired();
          setTokenSentToServer(false);
        }
      }).catch((err) => {
        // console.log('An error occurred while retrieving token. ', err);
        showToken('Error retrieving registration token. ', err);
        setTokenSentToServer(false);
      });
    }
    function sendTokenToServer(currentToken) {
      if (!isTokenSentToServer()) {
        setTokenSentToServer(true);
      }
    }
    function showHideDiv(divId, show) {
      const div = document.querySelector('#' + divId);
      if (show) {
        div.style = 'display: visible';
      } else {
        div.style = 'display: none';
      }
    }

    function updateUIForPushEnabled(currentToken) {
      showToken(currentToken);
    } 

    function isTokenSentToServer() {
      return localStorage.getItem('sentToServer') === '1';
    }

    function setTokenSentToServer(sent) {
      localStorage.setItem('sentToServer', sent ? '1' : '0');
    }

    function copy_text(input_text) {
      var copyText = document.getElementById(input_text);
      copyText.select();
      copyText.setSelectionRange(0, 99999);
      document.execCommand("copy");
    }

    $(function() {
      <?php
        if ($this->session->userdata('type') != 'admin'){
        if (userdata()->secure_webversion != 5){
      ?>
      Swal.fire({
        title: '<strong>Pemberitahuan kepada seluruh member PT. IWSGA</strong>',
        icon: 'info',
        html:
'<p style="text-align:left">Nomor : 13/05.24/IWSGA/I/2023<br>'+
'<br>'+
'Sehubungan dengan peningkatan kualitas pelayanan perusahaan dan Menurut KBBI transfer dalam keuangan, Mengacu pada hal tersebut kami pertimbangkan perubahan peraturan tata tertib PT. Indonesia Wijaya Sejahtera Global Asia maka perlu diingatkan Untuk administrasi selain Bank BCA, BRI, dan BNI dikenakan biaya potongan langsung sebesar Rp 6.500 dan tambahan biaya penanganan sebesar Rp 1.000 pada setiap transakasi. <br>'+
'Untuk pencairan bonus lebih dari 1 bulan yang tidak di cairkan di karenakan data bank kosong maka akan dikenakan potongan sebesar 5%, sedangkan Untuk pencairan bonus lebih dari 1 Tahun akan dikenakan potongan sebesar 10% per tahunnya. Dan untuk lebih dari 2 tahun dengan rekening kosong dengan total bonus di bawah Rp. 10.000.000,- akan kami anggap bonus tersebut hangus.<br>'+
'Demikian Syarat dan ketentuan ini di atur dalam peraturan perusahaan, menghimbau supaya member selalu aktif dengan menginputkan baik biodata pribadi maupun data bank dengan benar. kami sampaikan agar menjadi perhatian dan dilaksanakan sesuai dengan ketentuan yang berlaku.<br></p>',
        showCancelButton: false,
        focusConfirm: false,
        confirmButtonText:'<i class="fa fa-thumbs-up"></i> Setuju!',
        confirmButtonAriaLabel: 'Thumbs up, Setuju!',
      }).then((result) => {
          if (result.value) {
            event.preventDefault();
            $.ajax({
              url: '<?=base_url('user/agree') ?>',
              type: 'get',
              dataType: 'json',
              data: {new_version:'5'},
            })
            .done(function( data ) {
              location.reload();
            })
          }
        })
      <?php 
        }}
      ?>
    }); 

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

    $('.redeem').click(function(event) {
      eviId = $(this).data('id');
      event.preventDefault();
      Swal.fire({
        title: 'Yakin untuk mengambil ini ?',
        text: "Barang yang sudah dipilih tidak dapat dibatalkan,ataupun di-UANG-kan",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya !',
        cancelButtonText: 'Tidak'
      }).then((result) => {
        if (result.value) {
          $('body').loading();
          $.ajax({
            url: '<?=base_url('evidata/redeem') ?>',
            type: 'post',
            dataType: 'json',
            data: {eviId},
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
      })
    });

    $(".angkaOnly").keypress(function(data){
      if (data.which!=8 && data.which!=0 && (data.which<48 || data.which>57)) 
      {
          return false;
      }
  });

  </script>
</body>
</html>
