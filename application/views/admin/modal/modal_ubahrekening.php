<?php 
	$this->db->join('master_secure', 'secure_id = rekening_userid', 'left');
	$this->db->join('master_member', 'member_id = secure_member_id', 'left');
	$data = $this->db->get_where('master_rekening', ['rekening_id' => get('id')])->row();
?>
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

<?php echo form_open('', array('id' => 'ubah_rekening'), null); 
	$ava = $data->rekening_image;
?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">
		<center class="m-t-30"> 
			<div class="img-container">
				<img id="blah" class="zoom" src="<?php echo base_url('assets/uploads/user/rekening/'.$ava) ?>" width="300px">
			</div>
			<p style="font-size: 10px">Buku Rekening Baru</p>
		</center>
	</div>
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<legend>Data Member</legend>
		<div class="form-group">
			<label>PIN :</label>
			<span><?=$data->secure_username?></span>
		</div> 
		<div class="form-group">
			<label>Nama Member :</label>
			<span><?=$data->member_nama?></span>
		</div>
	</div>
	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 ">
		<legend>Data Lama</legend>
		<div class="form-group">
			<label>Nama Pada Rekening :</label>
			<input type="text" disabled="" class="form-control" value="<?=$data->member_nama_rekening?>">
		</div>
		<div class="form-group">
			<label>Nomer Rekening :</label>
			<input type="text" disabled="" class="form-control" value="<?=$data->member_no_rekening?>">
		</div>

		<div class="form-group">
			<label>Jenis Bank :</label>
			<select class="form-control" disabled="">
				<option value="-"> - </option>
				<?php 
					$get_bank = $this->db->get('master_bank');
					foreach ($get_bank->result() as $data_bank) {
						$selected = ($data_bank->bank_id == $data->member_bank)? 'selected' : '';
						echo '<option '.$selected.' value="'.$data_bank->bank_id.'">'.$data_bank->bank_nama.'</option>';
					}
				?>
			</select>
		</div>
	
	</div>
	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 " style="border-left: 1px solid #ebebeb">
		<legend>Data Baru</legend>
		<div class="form-group">
			<label>Nama Pada Rekening :</label>
			<input type="text" name="nama_rekening" class="form-control" value="<?=$data->rekening_name?>">
		</div>
		<div class="form-group">
			<label>Nomer Rekening :</label>
			<input type="text" name="nomer_rekening" class="form-control" value="<?=$data->rekening_nomer?>">
			<input type="hidden" name="member_id" value="<?=$data->member_id?>">
			<input type="hidden" name="secure_id" value="<?=$data->secure_id?>">
			<input type="hidden" name="id_rek" value="<?=get('id')?>">
			<input type="hidden" name="rekening_status" value="suk">
		</div>

		<div class="form-group">
			<label>Jenis Bank :</label>
			<select name="bank_id" class="form-control">
				<option value="-"> - </option>
				<?php 
					$get_bank = $this->db->get('master_bank');
					foreach ($get_bank->result() as $data_bank) {
						$selected = ($data_bank->bank_id == $data->rekening_bank)? 'selected' : '';
						echo '<option '.$selected.' value="'.$data_bank->bank_id.'">'.$data_bank->bank_nama.'</option>';
					}
				?>
			</select>
		</div>
	
	</div>
	<input type="file" name="userfile" id="upload_files" class="" onchange="readURL(this);" style="display: none"><br>
	<?php if ($data->rekening_status != 'success'){ ?>
		<button type="submit" class="btn btn-success">SETUJU PERUBAHAN</button>
		<button type="button" class="btn btn-danger ml-1" data-dismiss="modal" id="taksetuju">TIDAK SETUJU</button>
	<?php }else{ ?>
		<button type="button" class="btn btn-danger ml-1" data-dismiss="modal">Close</button>
	<?php } ?>
	
	
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
	$('#taksetuju').click(function(event) {
		id_rek = "<?=get('id')?>";
    Swal.fire({
      title: 'Tolak Pengajuan?',
      input: 'text',
      text:  'Masukkan Alasan Anda',
      inputAttributes: {
        autocapitalize: 'off',
      },
      showCancelButton: true,
      confirmButtonText: 'SIMPAN',
      preConfirm: (notes) => {
        return fetch(`<?=base_url('admindata/ubah_rekening_member')?>`, {
          method: "POST",
          body: JSON.stringify({notes,rekening_status:'gagal',id_rek})
          
        })
          .then(response => {
            if (!response.ok) {
              throw new Error(response.statusText)
            }
            return response.json()
          })
          .catch(error => {
            Swal.showValidationMessage(
              `Request failed: ${error}`
            )
          })
      },
      allowOutsideClick: () => !Swal.isLoading()
    }).then((results) => {
      if (results.value){
        Swal.fire({
          title: results.value.message,
          icon: results.value.type
        }).then(() => {
          if (results.value.status){
            $('#data_table').DataTable().ajax.reload();
            $('#ajax-modal').modal('hide');
          }
        });

      }
    })
	});
	$('#ubah_rekening').on('submit',(function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    $('body').loading();
    $.ajax({
      url: '<?php echo base_url('admindata/ubah_rekening_member') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#ubah_rekening').serialize(),
	  })
		.done(function(data) {
			$('input[name=csrf_iws]').val( data.csrf_data );
			Swal.fire({
	      title: data.heading,
	      html: data.message,
	      icon: data.type
	    }).then(function(){
	      if (data.status){$('#data_table').DataTable().ajax.reload();}
	      $('#ajax-modal').modal('hide');
	    });
    })
    .always(function(){
      $('body').loading('stop');
    });
	}));
</script>