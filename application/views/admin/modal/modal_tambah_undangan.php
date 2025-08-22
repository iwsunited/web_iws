<?=form_open('', ['id' => 'invitation']); echo form_hidden('id', get('id'));?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="form-group">
			<label>Status</label>
      <select name="event" required id="event" class="form-control">
      	<option value="" selected disabled>PILIH EVENT</option>
      	<?php 
      		$cek = $this->db->get('master_themeundangan');
      		foreach ($cek->result() as $theme) {
      			echo '<option value="'.$theme->themeundangan_id.'">'.$theme->themeundangan_title.'</option>';
      		}
      	?>
      </select>
    </div>
		<div class="form-group">
			<label>PIN</label>
			<div class="input-group">
        <span class="input-group-text" id="basic-addon1">IWS</span>
        <input type="number" name="pin" id="search_user" class="form-control text-center text-uppercase" placeholder="XXXXXXX" required="required">
        <button type="button" class="input-group-text btn-success check_user" style="cursor: pointer;" id="basic-addon1">CARI</button>
      </div>
		</div>
		<div class="form-group">
			<label>Nama</label>
			<input type="text" class="form-control" id="name" name="name" placeholder="Nama Peserta">
			<input type="hidden" name="secure_id" id="secureid">
		</div>

    <input type="submit" name="ok" value="SIMPAN" class="btn btn-success">
	</div>
</div>
<?=form_close()?>

<script type="text/javascript">
	$('.check_user').click(function(event) {
		event.preventDefault();
		iws = $('#search_user').val();
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/get_user') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: {iws},
		})
		.done(function( data ) {
		  if (data.status){
		  	$('#name').val(data.name);
		  	$('#secureid').val(data.secureid);
		  }else{
			  Swal.fire({
			    title: data.heading,
			    html: data.message,
			    icon: data.type
			  })
			}
		})
		.always(function(){
		  $('body').loading('stop');
		});
	});

	$('#invitation').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/new_invite') ?>',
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