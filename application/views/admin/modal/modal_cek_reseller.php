<?=form_open('', ['id' => 'formReseller'], ['id' => get('id')]);?>
<?php 
	$this->db->join('sc_user', 'user_id = reseller_user', 'left');
	$user = $this->db->get_where('sc_reseller', ['reseller_id' => get('id')])->row();
?>
	<div class="row">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-center">
			<img src="<?=sc_url('assets/uploads/ktp/'.$user->reseller_ktpfoto)?>">
		</div>
    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-center">
      <img src="<?=sc_url('assets/uploads/ktp/'.$user->reseller_ktpswafoto)?>">
    </div>
  </div>
  <div class="row pt-3">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
			<div class="form-group">
        <label for="status" >Nama Reseller :</label>
        <div class="input-group" id="select_status">
        	<input type="text" class="form-control" value="<?=$user->user_name?>">
        </div>
      </div>
      <div class="form-group">
        <label for="status" >Nomer Telf :</label>
        <div class="input-group" id="select_status">
        	<input type="text" class="form-control" value="<?='+62'.$user->user_phone?>">
        	<div class="input-group-prepend">
				    <span class="input-group-text" id="basic-addon1" title="Direct WA"><a target="_blank" href="https://wa.me/62<?=$user->user_phone?>"><i class="mdi mdi-whatsapp"></i></a></span>
				  </div>
        </div>
      </div>
		</div>
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
      <div class="form-group">
        <label for="status" >Domisili Reseller :</label>
        <div class="input-group" id="select_status">
        	<input type="text" class="form-control" value="<?=getAddress($user->reseller_provinsi,'provinsi').' - '.getAddress($user->reseller_kota,'city')?>">
        </div>
      </div>
      <div class="form-group">
        <label for="status" >Alamat Reseller :</label>
        <div class="input-group" id="select_status">
          <input type="text" class="form-control" value="<?=$user->user_alamat?>">
        </div>
      </div>
		</div>
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="form-group">
        <label for="status" >Alasan Reseller :</label>
        <div class="input-group" id="select_status">
          <textarea class="form-control"><?=$user->reseller_alasan?></textarea>
        </div>
      </div>
    </div>
    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3"></div>
    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
      <div class="form-group">
        <label for="status" >Status Reseller :</label>
        <div class="input-group" id="select_status">
          <select name="status" class="form-control text-uppercase">
            <option disabled selected>PILIH</option>
            <option value="aktif"> Aktifkan </option>
            <option value="decline" > Pasifkan </option>
          </select>
        </div>
      </div>
    </div>
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="text-right">
        <button class="btn btn-success">SIMPAN</button>
      </div>
    </div>
	</div>
<?=form_close()?>

<script type="text/javascript">
  $('#formReseller').submit(function(event) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('admindata/save_reseller') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#formReseller').serialize(),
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
  });
</script>