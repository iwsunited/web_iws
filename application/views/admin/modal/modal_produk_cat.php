<?php 
	$produkcat_name = ''; 
	$produkcat_desc = ''; 
	$produkcat_id = ''; 
	if (get('id') != ''){
		$produk_cat = $this->db->get_where('master_produkcategory', ['produkcategory_id' => get('id')])->row();
		$produkcat_name = $produk_cat->produkcategory_name; 
		$produkcat_desc = $produk_cat->produkcategory_desc; 
		$produkcat_id = $produk_cat->produkcategory_id; 
	}
?>
<?=form_open('',['id' => 'save'])?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
		<div class="form-group">
			<label>Nama Kategori :</label>
			<input type="text" class="form-control" name="produkcat_name" required="" value="<?=$produkcat_name?>">
			<input type="hidden" name="produkcat_id" value="<?=$produkcat_id?>">
		</div>
		<div class="form-group">
			<label>Deskripsi Kategori :</label>
			<textarea class="form-control" name="produkcat_desc"><?=$produkcat_desc?></textarea>
		</div>

		<button class="btn btn-success" type="submit" id="save_button">SIMPAN</button>	
		<button type="button" class="btn btn-danger ml-1" data-dismiss="modal">Close</button>
	</div>
</div>

<script type="text/javascript">
	$('#save').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/produk_cat') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#save').serialize(),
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