<?php 
	$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
  $this->db->join('master_payment', 'payment_id = undangan_payment', 'left');
  $invite = $this->db->get_where('master_undangan', ['undangan_id' => get('id')])->row();
?>
<?=form_open('', ['id' => 'invitation']); echo form_hidden('id', get('id'));?>
<div class="row">
	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
		<embed src="<?=base_url('undangan/'.$invite->undangan_code)?>" style="height: 60vh; width:100%"></embed>		
	</div>
	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
		<div class="form-group">
			<label>PIN</label>
			<input type="text" class="form-control" name="pin" value="<?=$invite->undangan_for?>">
		</div>
		<div class="form-group">
			<label>Nama</label>
			<input type="text" class="form-control" name="name" value="<?=$invite->undangan_name?>">
		</div>
		<div class="form-group">
			<label>Status</label>
      <select name="status" id="status" class="form-control">
      	<option <?=($invite->undangan_status == 'unpaid')? 'selected' : ''?> value="unpaid">Belum Bayar</option>
      	<option <?=($invite->undangan_status == 'paid')? 'selected' : ''?> value="paid">Terbayar</option>
      	<option <?=($invite->undangan_status == 'skip')? 'selected' : ''?> value="skip">Tidak Ikut Acara</option>
      </select>
    </div>
		<div class="input-group">
			<input class="form-control" type="text" id="link" value="<?=base_url('undangan/'.$invite->undangan_code)?>">
			<button type="button" onclick="copy_text('link')" class="input-group-text btn-success" style="cursor: pointer;" id="basic-addon1"><i class="fa fa-copy"></i></button>
			</div>

    <input type="submit" name="ok" value="SIMPAN" class="btn btn-success">
	</div>
</div>
<?=form_close()?>

<script type="text/javascript">
	$('#invitation').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/save_invite') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#invitation').serialize(),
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
