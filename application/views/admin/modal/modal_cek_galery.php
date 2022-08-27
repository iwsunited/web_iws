<?php echo form_open('',['id' => 'upload_galery']); ?>
<?php 
	$this->db->where('galery_id', get('id'));
	$get = $this->db->get('master_galery')->row();
	echo form_hidden('id', get('id'));
?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
		<div class="img-container">
      <img src="<?=base_url('assets/uploads/galery/'. $get->galery_image)?>" style="padding: 3px; border: 1px solid #ebebeb;" width="450" height="auto">
    </div>
	</div>

	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="form-group col-12">
      <label for="nama">Nama Foto</label>
      <div class="input-group">
        <input type="text" name="nama" max="64" value="<?=$get->galery_name?>" id="nama" required class="form-control">
      </div>
    </div>
    <div class="form-group col-12">
      <label for="desc">Deskripsi Singkat</label>
      <div class="input-group">
        <textarea name="desc" class="form-control" id="desc"><?=$get->galery_desc?></textarea>
      </div>
    </div>
    <div class="form-group col-12">
      <label for="status">Status</label>
      <div class="input-group">
        <select name="status" id="status" class="form-control" required="required">
	        <option <?=($get->galery_status == 'publish')? 'selected' : '';?> value="publish">Publish</option>
	        <option <?=($get->galery_status == 'new')? 'selected' : '';?> value="new">Baru</option>
	        <option <?=($get->galery_status == 'gagal')? 'selected' : '';?> value="gagal">Gagal Approved</option>
	        <option <?=($get->galery_status == 'delete')? 'selected' : '';?> value="delete">Hapus</option>
	      </select>
      </div>
    </div>
	</div>
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
		<button class="btn btn-success" id="submit_btn">Simpan</button>
	</div>
</div>
<?=form_close();?>
<script type="text/javascript">
	$('#upload_galery').on('submit',(function(e) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('admindata/save_galery') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#upload_galery').serialize(),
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
  }));
</script>