<div class="card">
  <div class="card-body">
    <h3 class="text-blink text-white p-3">TOP UP i-Saldo IWS</h3>
    Silahkan Lakukan Pembayaran Menggunakan Pilihan Metode Pembayaran Dibawah Ini : </h6><hr>
    <div id="nav-channel" class="faded show" style="margin-top: 20px;">
      <?php 
        $this->db->where('payment_status', 'T');
        $this->db->where('payment_mode', 'o');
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

          function cek_bayar2(){
            $.ajax({
              url: '<?=base_url('userdata/cek_status_bayar') ?>',
              type: 'post',
              dataType: 'json',
              data: {trx_id : '<?=$userdata->secure_id?>'},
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
      <?php } ?>
    </div>
    
    <div class="tab-pane faded" id="nav-show" role="tabpanel" aria-labelledby="nav-show-tab">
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