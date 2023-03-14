<?php 
	$get = $this->db->get_where('master_ktp', ['ktp_id' => get('id')])->row();
?>

<style type="text/css">
	.zoom {
	  transition: transform .2s; /* Animation */
	  margin: 0 auto;
	}

	.zoom:hover {
		margin: 0 auto;
		display: table;
	  transform: scale(2); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
	  z-index: 9999;
	  position: relative;
	}
</style>

<?php $user = userdata(['secure_id' => $get->ktp_secureid]); ?>

<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
		<label>KTP</label> <br>
		<img id="blah" src="<?=base_url('assets/uploads/ktp/'.$get->ktp_foto)?>" alt="Upload Here" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="200" accept="image/*" height="136" class="zoom"><br>
		<label>SwaFoto</label><br>
		<img id="blah" src="<?=base_url('assets/uploads/ktp/'.$get->ktp_swafoto)?>" alt="Upload Here" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="200" accept="image/*" height="136" class="zoom">
	</div>
</div>
<br><br>
<div class="row">
	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
  	<div class="form-group">
		  <label>NO. KTP Lama</label>
		  <input type="text" name="nomor_ktp" id="nomor_ktp" class="form-control" width="100%" value="<?=$user->member_ktp?>" required="">
		</div>
  	<div class="form-group">
		  <label>Nama Lama</label>
		  <input type="text" name="nama_ktp" id="nama_ktp" class="form-control" width="100%" value="<?=$user->member_nama?>" required="">
		</div>
	</div>
	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		<div class="form-group">
		  <label>NO. KTP</label>
		  <input type="text" name="nomor_ktp" id="nomor_ktp" class="form-control" width="100%" value="<?=$get->ktp_nomor?>" required="">
		</div>
  	<div class="form-group">
		  <label>Nama Sesuai KTP</label>
		  <input type="text" name="nama_ktp" id="nama_ktp" class="form-control" width="100%" value="<?=$get->ktp_nama?>" required="">
		</div>
	</div>
</div>

<?php 
	echo 'User ini <b>'.$this->db->get_where('master_ktp', ['ktp_secureid' => get('ktp_secureid')])->num_rows();
	echo '</b> Mengganti data KTP';
?>

<br>
<hr>
<?php if ($get->ktp_status == 'pending'){ ?>
<div class="row">
	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		<button type="button" class="btn btn-danger konfirmasi" data-status="F">KTP SALAH</button>		
	</div>
	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-right">
		<button type="button" class="btn btn-success konfirmasi" data-status="T">KTP BENAR</button>	
	</div>
</div>
<?php } ?>


<script type="text/javascript">
	$('.konfirmasi').click(function(event) {
		data = $(this).data('status');
		nomor = $('#nomor_ktp').val();
		nama = $('#nama_ktp').val();
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/konfirmasi_ktp') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: {id:'<?=get('id')?>', data, nomor, nama},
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