<?php
	$shop = $this->db->get_where('master_sale', ['sale_id' => get('id')])->row();
?>
<br>

<?php echo form_open('', array('enctype' => 'multipart/form-data', 'id' => 'konfirm_bayar'), null); ?>
  <input type="hidden" name="sale_id" value="<?=get('id')?>">
	<div class="row">
	  <div class="form-group col-4">
	    <label for="rekening" >Nomer Rekening Anda</label>
	    <div class="input-group">
	      <input type="number" name="rekening" value="<?=($shop->sale_rekening != '')? $shop->sale_rekening : ''?>" id="rekening" required class="form-control">
	    </div>
	  </div>
    <style type="text/css">
      input::-webkit-outer-spin-button,
      input::-webkit-inner-spin-button {
          /* display: none; <- Crashes Chrome on hover */
          -webkit-appearance: none;
          margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
      }

      input[type=number] {
          -moz-appearance:textfield; /* Firefox */
      }
    </style>
    <div class="form-group col-4">
      <label for="hp_sponsor" >Nomer HP Sponsor / Leader Anda</label>
      <div class="input-group">
        <span class="input-group-text" id="basic-addon1">+62</span>
        <input type="number" name="hp_sponsor" minlength="8" id="hp_sponsor" value="<?php $ltrim1 = ltrim($shop->sale_nomerhp, '0'); $ltrim2 = ltrim($ltrim1, '+62'); echo $ltrim2?>" required class="form-control">
      </div>

      <script type="text/javascript">
        $('#hp_sponsor').keyup(function(event) {
          if ($(this).val() != ''){
            $(this).val(parseInt($(this).val(), 10));
          }
        });
      </script>
    </div>
	  <div class="form-group col-4">
	    <label for="tanggal" >Tanggal Transfer</label>
	    <div class="input-group">
	      <span class="input-group-text" id="basic-addon1"><i class="mdi mdi-calendar"></i></span>
	      <input type="text" name="tanggal" value="<?=($shop->sale_datetrf != '')? date('Y-m-d', strtotime($shop->sale_datetrf)) : ''?>" id="tanggal" required class="form-control datepicker" data-format='yy-mm-dd'>
	    </div>
	  </div>
	</div>
  <div class="form-group text-center">
    <label for="tanggal" >Foto Bukti Pembayaran</label> 
    <div class="img-container">
      <img id="blah" src="<?=base_url('assets/uploads/confirm/'.$shop->sale_image)?>" alt="Upload Here" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="136" height="136" onClick="$('#upload_file').click()">
    </div>
    <p style="font-size: 10px">Klik untuk mengubah foto</p>
    <input type="file" name="userfile" id="upload_file" class="" onchange="readURL(this);" style="display: none">
  </div>
  <input type="hidden" name="shop_id" value="<?=get('id')?>">

  <button type="submit" id="submit_btn" class="btn btn-success float-right">SIMPAN</button>
<?php echo form_close(); ?>

<script type="text/javascript">
  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
          $('#blah').attr('src', e.target.result);
      };

      reader.readAsDataURL(input.files[0]);
    }
  }

  $( ".datepicker" ).datepicker({
      changeMonth: true,
      changeYear: true,
      dateFormat: $('.datepicker').data('format')
    });

  $('#konfirm_bayar').on('submit',(function(e) {
    e.preventDefault();
    $('#submit_btn').prop('disabled', true);
    var formData = new FormData(this);
    $('body').loading();
    $.ajax({
      type:'POST',
      url: '<?=base_url('shopdata/user_confirm')?>',
      data:formData,
      cache:false,
      dataType: 'json',
      contentType: false,
      processData: false
    })
    .done(function(data) {
      $('input[name=csrf_iws]').val( data.csrf_data );
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type
      }).then(function(){
        if (data.status){location.href='<?=base_url('page/shop_history?type=3')?>';}
      });
      $('#submit_btn').prop('disabled', false);
    })
    .always(function(){
      $('body').loading('stop');
    });
  }));
</script>