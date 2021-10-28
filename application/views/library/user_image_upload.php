<style type="text/css">
	.img-container {
	  position: relative;
	  width: 136px;
	  max-width: 136px;
	}

	.img-container img {
	  width: 136px;
	  height: 136px;
	}

	.img-container i {
	  position: absolute;
	  top: 1%;
	  left: 99%;
	  transform: translate(-50%, -50%);
	  -ms-transform: translate(-50%, -50%);
	  font-size: 24px;
	  cursor: pointer;
	  text-align: center;
	}

	.img-container .i:hover {
	  background-color: black;
	}
</style>
<?php $userdata = userdata(['secure_id' => $foto_user]) ?>

<?php echo form_open('administrator/update_profile_photo', array('enctype' => 'multipart/form-data', 'id' => 'imageUploadForm'), null); ?>
	<input type="hidden" name="userid" id="userid" value="<?=$userdata->member_id?>" >
	<br>
	<center class="m-t-30"> 
		<div class="img-container">
			<img id="blah" src="<?=base_url('assets/uploads/user/' .$userdata->member_foto)?>" alt="your image" class="text-center" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="136" height="136" onClick="$('#upload_file').click()">
			<?php 
				$ava = $userdata->member_foto;  
				if (($ava == 'user_man.png') || ($ava == 'user_girl.png')){ 
					echo '<i class="mdi mdi-image-filter-center-focus-weak"></i>';
				}else{
					echo '<i class="mdi mdi-close-circle text-danger to_default"></i>';
				} 
			?>
		</div>
		<p style="font-size: 10px">Klik untuk mengubah foto</p>
	<br>
	<input type="file" name="userfile" id="upload_file" class="" onchange="readURL(this);" style="display: none"><br>
	<button type="submit" class="btn btn-success">SIMPAN</button>
	</center>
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

	$('.to_default').click(function(event) {
    $('body').loading();
		$.ajax({
			url: '<?=base_url('userdata/save_image_upload')?>',
			type: 'get',
			dataType: 'json',
			data: {userfile: 'bringDefault', userid : $('#userid').val()},
		})
		.done(function(data) {
			$('input[name=csrf_iws]').val( data.csrf_data );
			Swal.fire({
	      title: data.heading,
	      html: data.message,
	      icon: data.type
	    }).then(function(){
	      if (data.status){}
	    });
    })
    .always(function(){
      $('body').loading('stop');
    });
	});

	$('#imageUploadForm').on('submit',(function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $('body').loading();
    $.ajax({
      type:'POST',
      url: '<?=base_url('userdata/save_image_upload')?>',
      data:formData,
      dataType: 'json',
      cache:false,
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
	      if (data.status){}
	    });
    })
    .always(function(){
      $('body').loading('stop');
    });
	}));
</script>