<?php echo form_open('', array('enctype' => 'multipart/form-data', 'id' => 'upload_galery'), null); ?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
		<div class="img-container">
      <img id="blah" src="<?=base_url('assets/uploads/galery/default.png')?>" alt="Upload Here" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="136" height="136" onClick="$('#upload_file').click()">
    </div>
    <p style="font-size: 10px"></p>
    <input type="file" name="userfile" id="upload_file" class="" onchange="readURL(this);" style="display: none">
		UPLOAD GAMBAR
	</div>

	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="form-group col-12">
      <label for="nama">Nama Foto</label>
      <div class="input-group">
        <input type="text" name="nama" max="64" id="nama" required class="form-control">
      </div>
    </div>
    <div class="form-group col-12">
      <label for="desc">Deskripsi Singkat</label>
      <div class="input-group">
        <textarea name="desc" class="form-control" id="desc"></textarea>
      </div>
    </div>

    <p style="font-size:9px"><i class="text-danger fa fa-asterisk" style="font-size:7px"></i> Dengan ini saya menyatakan bahwa setiap gambar yang saya kirimkan akan menjadi hak milik <?=CNF_PT_NAME?> dan dapat digunakan degan ataupun tanpa persetujuan saya di kemudian hari nanti.</p>
	</div>
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
		<button class="btn btn-success" id="submit_btn">Simpan</button>
	</div>
</div>
<?=form_close();?>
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

  $('#upload_galery').on('submit',(function(e) {
    e.preventDefault();
    $('#submit_btn').prop('disabled', true);
    var formData = new FormData(this);
    $('body').loading();
    $.ajax({
      type:'POST',
      url: '<?=base_url('userdata/upload_galery')?>',
      data:formData,
      cache:false,
      dataType: 'json',
      contentType: false,
      processData: false
    })
    .done(function(data) {
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type
      }).then(function(){
      	$('#submit_btn').prop('disabled', false);
      	if (data.status){
        	location.reload();}
      });
    })
    .always(function(){
      $('body').loading('stop');
    });
  }));
</script>