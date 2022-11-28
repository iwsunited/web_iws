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
	input::-webkit-outer-spin-button,
	input::-webkit-inner-spin-button {
	    /* display: none; <- Crashes Chrome on hover */
	    -webkit-appearance: none;
	    margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
	}

	input[type=number] {
	    -moz-appearance:textfield; /* Firefox */
	}

	.img-container .i:hover {
	  background-color: black;
	}
</style>

<?php echo form_open('userdata/ubah_rekening', array('enctype' => 'multipart/form-data', 'id' => 'ubah_rekening'), null); 
	$ava = 'white.png';
?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
		<center class="m-t-30"> 
			<div class="img-container">
				<img id="blah2" src="<?=base_url('assets/uploads/user/rekening/'.$ava)?>" alt="your image" class="text-center" style="padding: 3px; border: 1px solid #ebebeb; cursor: pointer;" width="136" height="136" onClick="$('#upload_files').click()">
			</div>
			<p style="font-size: 10px">Upload Buku/Mutasi Rekening</p>
		</center>
	
		<br>
		<div class="form-group">
			<label>Nama Pada Rekening :</label>
			<input type="text" name="nama_rekening" class="form-control" required="">
		</div>
		<script type="text/javascript">
			function isNumberKey(evt){
		    var charCode = (evt.which) ? evt.which : evt.keyCode;
		    if (charCode > 31 && (charCode < 48 || charCode > 57))
		        return false;
		    return true;
			}
		</script>
		<div class="form-group">
			<label>Nomer Rekening :</label>
			<input type="number" name="nomer_rekening" onblur="this.value=this.value.replace(/[^\d]/,'')" onkeypress="return isNumberKey(event)" class="form-control" required="">
		</div>

		<div class="form-group">
			<label>Jenis Bank :</label>
			<select name="bank_id" class="form-control" required="">
				<option value="-"> - </option>
				<?php 
					$get_bank = $this->db->get('master_bank');
					foreach ($get_bank->result() as $data_bank) {
						echo '<option value="'.$data_bank->bank_id.'">'.$data_bank->bank_nama.'</option>';
					}
				?>
			</select>
		</div>
	<?=form_hidden('userid', get('userid'));?>
	</div>
	<input type="file" name="userfile" id="upload_files" class="" onchange="readURL(this);" style="display: none"><br>
	<button type="submit" class="btn btn-success">SIMPAN</button>
	<div class="row" style="font-size: 12px">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 p-3">
			<b>Info : </b> 
			<ol>
				<li>Perubahan data rekening akan berdampak pada semua akun Anda yang terkoneksi</li> 
				<li>Nama Pemilik Rekening harus disesuaikan dengan Nama sesuai KTP</li>
				<li>Tim Validasi kami membutuhkan Maksimal 2*24 Jam untuk melakukan pengecekan data</li>
			</ol>
		</div>
	</div>
	
</div>
<?php echo form_close(); ?>

<script type="text/javascript">

	function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
          $('#blah2').attr('src', e.target.result);
      };

      reader.readAsDataURL(input.files[0]);
    }
	}

	$('#ubah_rekening').on('submit',(function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $('body').loading();
    $.ajax({
      type:'POST',
      url: '<?=base_url('userdata/ubah_rekening')?>',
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
	      if (data.status){location.reload();}
	    });
    })
    .always(function(){
      $('body').loading('stop');
    });
	}));
</script>