<?php 
	$foto = 'default_ktp.jpg';
	$swa = 'default_selfi.jpg';
?>

<form id="konfirm_ktp" enctype='multipart/form-data'>
  <input type="hidden" name="userid" class="form-control" value="<?=get('userid')?>">
  <div class="form-group">
    <label>NO. KTP</label>
    <input type="text" name="nomor_ktp" class="form-control" width="100%" required="">
  </div>
  <div class="form-group">
    <label>Nama Sesuai KTP</label>
    <input type="text" name="nama_ktp" class="form-control" width="100%" required="">
  </div>
	<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
			<div class="form-group text-center"><center>
		    <label for="tanggal" >Foto KTP Anda</label> 
		    <div class="img-containers">
		      <img id="blah3" src="<?=base_url('assets/uploads/ktp/'.$foto)?>" alt="Upload Here" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="300px" accept="image/*" height="186" onClick="$('#upload_file3').click()">
		    </div>
		    <p style="font-size: 10px">Klik untuk mengubah foto</p>
		    <input type="file" name="ktp" id="upload_file3" class="" onchange="readURL(this);" style="display: none">
      </center>
		  </div>
		</div>
	</div>

	<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
			<div class="form-group text-center"><center>
		    <label for="tanggal" >Swafoto dengan KTP</label> 
		    <div class="img-containers">
		      <img id="blah2" src="<?=base_url('assets/uploads/ktp/'.$swa)?>" alt="Upload Here" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="300px" accept="image/*" height="186" onClick="$('#upload_file2').click()">
		    </div>
		    <p style="font-size: 10px">Klik untuk mengubah foto</p>
		    <input type="file" name="swafoto" id="upload_file2" class="" onchange="readURL2(this);" style="display: none"></center>
		  </div>
		</div>
	</div>
	<input type="submit" class="btn btn-success float-right" id="submit_btn" value="SIMPAN" name="save">
</form>

<script type="text/javascript">
	function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
          $('#blah3').attr('src', e.target.result);
      };

      reader.readAsDataURL(input.files[0]);
    }
  }
  function readURL2(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
          $('#blah2').attr('src', e.target.result);
      };

      reader.readAsDataURL(input.files[0]);
    }
  }

  $('#konfirm_ktp').on('submit',(function(e) {
    e.preventDefault();
    // $('#submit_btn').prop('disabled', true);
    var formData = new FormData(this);
    // $('body').loading();
    $.ajax({
      type:'POST',
      url: '<?=base_url('userdata/save_ktp')?>',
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
        if (data.status){location.reload();}
      });
      // $('#submit_btn').prop('disabled', false);
    })
    .always(function(){
      // $('body').loading('stop');
    });
  }));
</script>