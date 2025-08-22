<script type="text/javascript">
  var amount = 0;
  $('.pilihan_amount').click(function(event) {
    $('.pilihan_amount').removeClass('active');
    amount = ($(this).data('id'));
    $('.payment_total_price').html(uang(amount*1000+1000));
    $('.card-view').show();
  });
  $('#ajax-modal').on('shown.bs.modal', function() {
    $(document).off('focusin.modal');
});
</script>
<style type="text/css">.pays:hover {background-color: #ddd;}</style>
  <?php 
    $mode_va = 'display:none';
    $no_va=''; 
    $topup_id=''; 
    $icon = '';
    $this->db->where('topup_userid', secureid());
    $this->db->where('topup_status', 'pending');
    $this->db->where('topup_limitdate >', date('Y-m-d H:i:s'));
    $this->db->join('master_payment', 'payment_id = topup_paymentid', 'left');
    $cek = $this->db->get('master_topup');
    if ($cek->num_rows() > 0){
      $datatopup = $cek->row();
      $amount = $datatopup->topup_amount;
      $icon = $datatopup->payment_icon;
      $topup_id=$datatopup->topup_trxid; 
      $no_va = json_decode($datatopup->payment_code)->no.''.$datatopup->topup_paymentdata;
      echo '<script type="text/javascript">$("#nav-show").addClass(\'show active\');$("#nav-show").show(); ;$("#nav-channel").hide();$(".card_pilihan").hide();$("#topup_id").val('.$datatopup->topup_trxid.');</script>';
    }
  ?>
<div class="card">
  <div class="card-body card_pilihan">
    <h5 class="card-title">Pilih Nominal</h5>
    <div class="row">
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 p-2">
        <button data-toggle="button" aria-pressed="false" onautocomplete="off" class="btn btn-rounded btn-toggle btn-success btn-block pilihan_amount" data-id="50">50.000</button>
      </div>
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 p-2">
        <button data-toggle="button" aria-pressed="false" onautocomplete="off" class="btn btn-rounded btn-toggle btn-success btn-block pilihan_amount" data-id="100">100.000</button>
      </div>
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 p-2">
        <button data-toggle="button" aria-pressed="false" onautocomplete="off" class="btn btn-rounded btn-toggle btn-success btn-block pilihan_amount" data-id="200">200.000</button>
      </div>
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 p-2">
        <button data-toggle="button" aria-pressed="false" onautocomplete="off" class="btn btn-rounded btn-toggle btn-success btn-block pilihan_amount" data-id="500">500.000</button>
      </div>
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 p-2">
        <button data-toggle="button" aria-pressed="false" onautocomplete="off" class="btn btn-rounded btn-toggle btn-success btn-block pilihan_amount" data-id="1000">1.000.000</button>
      </div>
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 p-2">
        <button data-toggle="button" aria-pressed="false" onautocomplete="off" class="btn btn-rounded btn-toggle btn-success btn-block pilihan_amount" data-id="2000">2.000.000</button>
      </div>
    </div>
  </div>
  
  <div class="card-body card-view" style="display:none">
    <div class="row bg-info ">
      <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
        <h3 class="text-white p-3">TOP UP i-Saldo IWS</h3>  
      </div>
      <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-right">
        <h3 class="text-white p-3 payment_total_price"></h3>  
      </div>
    </div>
    Silahkan Lakukan Pembayaran Menggunakan Pilihan Metode Pembayaran Dibawah Ini : </h6><hr>
    <div id="nav-channel" class="faded show" style="margin-top: 1px;">
      <div class="row">
        <?php 
          $this->db->where('payment_status', 'T');
          $this->db->where('payment_mode', 'o');
          $get = $this->db->get('master_payment');
          foreach ($get->result() as $data_payment) {
            if ($data_payment->payment_id != 10){
        ?>
        <style type="text/css">
          .payment{
            border : 1px solid #ebebeb;
          }
        </style>
        <div class="col-6">
          <div class="row pays" style="cursor:pointer;" onclick="click_payments('<?=$data_payment->payment_id?>')">
            <div class="col-md-3">
              <img class="img-fluid" src="<?=base_url('assets/uploads/payment/').$data_payment->payment_icon?>" /></div>
            <div class="col-md-9 p-2">
              <span class="text-actionable-bold"><?=$data_payment->payment_name?></span> <br><span class="text-actionable-caption"><?=$data_payment->payment_desc?></span></div>
          </div>
        </div>

        <script type="text/javascript">
          function cek_bayar2(){
            $.ajax({
              url: '<?=base_url('userdata/cek_status_bayar_topup') ?>',
              type: 'post',
              dataType: 'json',
              data: {trx_id : '<?=secureid()?>'},
            })
            .done(function( data ) {
              if (data.status) {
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

          function click_payments(payment) {
            $('body').loading();
            secureid = '<?=secureid()?>';
            username = '<?=userdata()->secure_username?>';
            $.ajax({
              url: '<?=base_url('paymentapi/choose_topup') ?>',
              type: 'post',
              dataType: 'json',
              data: {payment,secureid,amount,username},
            })
            .done(function( data ) {
              if (data.status){
                $('.image_bank').attr('src', data.bank);
                $('.date_limit').html(data.date_limit);
                $('.card-view').hide();
                $(".card_pilihan").hide();
                $('#nomer_va').val(data.nomer_va);
                $("#nav-show").addClass('show active');
                $("#nav-show").show();
                $("#nav-channel").hide();
                $('#topup_id').val(data.trx_id);
                theInterval = setInterval(cek_bayar2, 5000);
              }else{
                Swal.fire({
                  title: 'TOP UP i-Saldo',
                  icon: data.type,
                  html:data.message+
                    '<input type="text" value="'+data.nomer_va+'" class="form-control text-center p-2">',
                })
              }
            })
            .always(function(){
              $('body').loading('stop');
            });
          }
          
        </script>
      <?php }} ?>
      </div>
    </div>
  </div>
</div>
<style type="text/css">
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
</style>
<div class="tab-pane fade" style="display: none;" id="nav-show" role="tabpanel" aria-labelledby="nav-show-tab">
  <div class="row">
    <div class="col-12 text-center">
      <img class="img-fluid image_bank" src="<?=base_url('assets/uploads/payment/'.$icon)?>" /> 
    </div>
    <div class="col-12 mode_va">
      <h2 class="text-center payment_total_price"><?=uang($amount)?></h2>
      <div class="text-center m-3"> 
        <b><h4>Nomer Virtual Akun</h4></b> <br>
        <input type="text" id="nomer_va" class="nomer_va" value="<?=$no_va?>">
        <br>
        <span onclick="copy_text('nomer_va')" class="copy">COPY</span>
      </div>
    </div>
  </div>
  <input type="hidden" name="topup_id" id="topup_id">

  <div class="col-12 text-center mt-2">
    <a href="javascript:void(0)" id="back" class="text-blink p-1 m-2 text-white">Ubah Cara Pembayaran</a>
  </div>

  <div class="mode_va row row-1 mt-4">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center butx">
      <i>Klick Jika Anda Sudah Melakukan Transfer dengan Virtual Account</i> <br>
      <button class="btn btn-success" onclick="cek_bayar2()">CEK PEMBAYARAN</button>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center spix" style="display:none">
      <i class="fa fa-spinner fa-spin"></i> <br>
      System Sedang Cek Pembayaran Anda, Mohon menunggu.
    </div>
  </div>
</div>

<script type="text/javascript">
  $('#back').click(function(event) {
    topup_id = '<?=$topup_id?>';
    trx_id = $('#topup_id').val();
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
        $.ajax({
          url: '<?=base_url('paymentapi/change_method_topup') ?>',
          type: 'post',
          dataType: 'json',
          data: {topup_id,trx_id},
        })
        .done(function( data ) {
          if (data.status) {
            $('#nav-show').removeClass('show active');
            $('#nav-show').hide();
            $('#nav-channel').addClass('show active');
            $('.card-view').show();
            $(".card_pilihan").show();
            $("#nav-channel").show();
            $(".payment_total_price").html(data.amount);
            <?php $no_va = ''; ?>
            clearInterval(theInterval);
          }else{location.reload();}
        })
        .always(function(){
          $('body').loading('stop');
        });
        
      }
    })
  });
</script>