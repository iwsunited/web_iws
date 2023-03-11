<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="card p-3"> 
			<div class="card-block">
				<h4 class="card-title"><i class="mdi mdi-lock"></i> Ganti Password</h4><hr>

				<?php echo $this->session->flashdata('password_message'); ?>
				
				<?php echo form_open('', ['id' => 'save_password']); ?> 
				<input type="hidden" name="karyawan_id" value="<?=$this->session->userdata('member_id')?>">
					<div class="form-group">
						<label>Password Lama :</label>
						<input type="password" autocomplete="on" name="old_pass" class="form-control" required="required">
					</div>
					<div class="form-group">
						<label>Password Baru :</label>
						<input type="password" autocomplete="on" name="new_pass" id="new_pass" class="form-control" required="required">
					</div>
					<div class="form-group">
						<label>Ulangi Password :</label>
						<input type="password" autocomplete="on" name="re_pass" id="re_pass" class="form-control" required="required">
					</div>
					<button type="submit" name="update_pass" value="true" class="btn btn-success btn-block">SIMPAN</button>
				<?php echo form_close(); ?>
				<script type="text/javascript">
					$('#save_password').submit(function(event) {
						event.preventDefault();
						if ($('#new_pass').val() != $('#re_pass').val()){
							Swal.fire({
		            title: "PASSWORD",
			          html: 'Password baru tidak sama',
			          icon: 'error'
		          })
						}else{
							$.ajax({
								url: '<?=base_url('admindata/update_password')?>',
								type: 'post',
								dataType: 'json',
								data: $('#save_password').serialize(),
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
		          });
						}
					});
				</script>
			</div>
		</div>
	</div>
</div>
