<!DOCTYPE html>
<html dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?php echo 'Member Area - ' .CNF_APPNAME; ?></title>
    <link rel="shortcut icon" href="<?=base_url('assets/img/logo-only.png')?>">
    <!-- Main Styles -->
    <link rel="stylesheet" href="<?=base_url()?>assets/dist/css/style.min.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/extra-libs/c3/c3.min.css">
    <link rel="stylesheet" href="<?=base_url()?>assets/dist/css/bootstrap-spacing.css">
    <!-- Sweet Alert -->
    <link href="<?=base_url()?>assets/plugin/sweet-alert/sweetalert.css" rel="stylesheet" >
    <script src="<?=base_url()?>assets/plugin/sweet-alert/sweetalert.min.js"></script>

    <script src="<?=base_url('assets/plugin/jquery/jquery.min.js')?>"></script> 
    <script src="<?=base_url('assets/plugin/jquery-loading/jquery.loading.js')?>"></script> 
    <!-- <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?=MIDTRANS_CLIENT_KEY?>"></script> -->
    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">
  </head>
  <body>
    <div class="main-wrapper"> 
      <div class="auth-wrapper d-flex no-block justify-content-center align-items-center" style="background:url(<?=base_url()?>/assets/img/auth-bg.jpg) no-repeat center center;">
        <div class="auth-box" style="max-width: 100%">
          <div>
            <div class="logo">
              <span class="db"><img src="<?=base_url('assets/img/logo.png')?>" alt="logo" /></span>
            </div>
            <!-- Form -->
            <div class="row">
              <div class="col-12">
                <?php if( $this->input->get('default') ): ?>

                <?php echo $this->load->view('library/form_register', array(), TRUE); ?>

                <?php else : ?>

                <?php echo $this->load->view('library/buku_kode_etik', array(), TRUE); ?>

                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Bootstrap tether Core JavaScript -->
    
    
    <script src="<?=base_url('assets/libs/popper.js/dist/umd/popper.min.js')?>"></script>
    <script src="<?=base_url('assets/libs/bootstrap/dist/js/bootstrap.min.js')?>"></script>
    <!-- apps -->
    <script src="<?=base_url('assets/dist/js/waves.js')?>"></script>

  </body>
</html>