<?php 
	$this->db->join('master_secure as secure_asli', 'secure_asli.secure_id = reseller_user', 'left');
	$this->db->join('master_member as member_asli', 'member_asli.member_id = secure_asli.secure_member_id', 'left');
	$this->db->join('master_secure as sponsor', 'sponsor.secure_id = reseller_sponsor', 'left');
	$this->db->join('master_member as memspon', 'memspon.member_id = sponsor.secure_member_id', 'left');
	$this->db->select('*, sponsor.secure_username as sponsor_pin, memspon.member_nama as sponsor_nama,secure_asli.secure_username as secure_username, member_asli.member_nama as member_nama');
	$this->db->where('reseller_id', get('id'));
  $user = $this->db->get('master_reseller')->row();

?>
<?=form_open('', ['id' => 'formReseller'], ['id' => get('id')]);?>
  <div class="row pt-3">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
			<div class="form-group">
        <label for="nama" >Nama Reseller :</label>
        <div class="input-group" id="nama">
        	<input type="text" class="form-control" disabled value="<?=$user->member_nama?>">
        </div>
      </div>
      <div class="form-group">
        <label for="telp" >Nomer Telf :</label>
        <div class="input-group" id="telp">
        	<input type="text" class="form-control" disabled value="<?='+62'.$user->member_telf?>">
        </div>
      </div>
		</div>
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
      <div class="form-group">
        <label for="domisili" >Domisili Reseller :</label>
        <div class="input-group" id="domisili">
        	<input type="text" class="form-control" disabled value="<?=getAddress($user->member_provinsi,'provinsi').' - '.getAddress($user->member_kota,'city')?>">
        </div>
      </div>
      <div class="form-group">
        <label for="alamat" >Alamat Reseller :</label>
        <div class="input-group" id="alamat">
          <input type="text" class="form-control" disabled value="<?=$user->member_alamat?>">
        </div>
      </div>
		</div>
    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
      <div class="form-group">
        <label for="pin_sponsor" >PIN SPONSOR :</label>
        <div class="input-group" id="pin_sponsor">
        	<input type="text" class="form-control" disabled value="<?=$user->sponsor_pin?>">
        </div>
      </div>
		</div>
    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
    	<div class="form-group">
        <label for="sponsor" >Nama Sponsor :</label>
        <div class="input-group" id="sponsor">
          <input type="text" class="form-control" disabled value="<?=$user->sponsor_nama?>">
        </div>
      </div>
    </div>
    <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3"></div>
    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
      <div class="form-group">
        <label for="select_status" >Status Reseller :</label>
        <div class="input-group" id="select_status">
          <select name="status" class="form-control text-uppercase">
            <option <?=($user->reseller_status == 'pending')? 'selected' : ''?> value="pending">PILIH</option>
            <option <?=($user->reseller_status == 'aktif')? 'selected' : ''?> value="aktif">Aktifkan </option>
            <option <?=($user->reseller_status == 'pasif')? 'selected' : ''?> value="pasif">Pasifkan </option>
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