<link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.css')?>">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.date.css')?>">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/libs/pickadate/lib/themes/default.time.css')?>">

<link href="<?=base_url('assets/')?>libs/select2/select2.min.css" rel="stylesheet" type="text/css" >

<?php 
	$view_profile 	= FALSE;
	

	//$disabled = ($this->accessmodel->UserCheck('edit_profil')->accessprefix_edit == 0)? 'disabled readonly' : false;
	$disabled = ($this->accessmodel->CheckHakAccess('edit') == false)? 'disabled readonly' : false;


	if( $this->input->post('validate_pin') ){
		//cek pin seng dowo
		$this->db->where('secure_id', $this->session->userdata('secure_id'));
		$this->db->where('secure_serial', $this->input->post('serial'));
		$query 	= $this->db->get('master_secure');
		if ( $query->num_rows() == 1 ) {
			$view_profile 	= TRUE;
		} else {
			$view_profile 	= FALSE;
			$this->session->set_flashdata('validate_message', alert('error', 'PIN yang Anda masukkan salah !') );
		}
	} else {
		if ($this->session->userdata('type') == 'member'){
			if (userdata()->secure_serial == 'no_serial'){
				$view_profile 	= TRUE;
			}else{
				$view_profile 	= FALSE;
			}
		}else if ($this->accessmodel->CheckHakAccess('edit')){ 
			$view_profile 	= TRUE;
		}else {
			$view_profile 	= FALSE;
		}
	}
	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	$user = userdata();
	
?>

	<div class="page-breadcrumb">
    <div class="row">
      <div class="col-5 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-account"></i> EDIT PROFIL</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit Profil</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

<?php if ( $view_profile == TRUE ):?>
  <div class="row">
  	<div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
	    <div class="card">
	      <div class="card-body">
					<?php echo form_open('', array( 'class' => 'form-horizontal', 'id' => 'bigForm' ), null); ?>

						<input type="hidden" name="user_id" value="<?php echo $user->member_id ?>">

						<div class="row">
							<div class="col-md-12 col-lg-12">
								<h4 class="card-title">Keanggotaan</h4><hr>
								<div class="row">
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
											<label>Nomor PIN / ID :</label>
											<input type="text" class="form-control text-uppercase" value="<?=($user->secure_username)?>" required="required" readonly disabled>
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
											<label>Nomor Serial :</label>
											<input type="text" class="form-control text-uppercase" value="<?=($user->secure_serial == 'no_serial')? 'LAKUKAN PEMBELIAN PODUK' : $user->secure_serial?>" required="required" readonly disabled>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6 col-lg-6">
		              	<div class="form-group">
											<label>Nama Sesuai KTP :</label>
											<input type="text" name="<?=($disabled == false)? 'nama' : 'name'?>" id="nama-lengkap" class="form-control" value="<?=$user->member_nama?>" required="required" <?=$disabled?> >
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
											<label>Nama Panggilan :</label>
											<input type="text" name="nickname" id="nama-panggilan" class="form-control" value="<?=$user->secure_nickname?>" required="required">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6 col-lg-6">
		              	<div class="form-group">
											<label>Nomor KTP :</label>
											<input type="text" name="<?=($disabled == false)? 'ktp' : 'noktp'?>"  class="form-control text-uppercase" <?=$disabled?> value="<?=$user->member_ktp?>" required="required">
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
		              	<div class="form-group">
											<label>NPWP :</label>
											<input type="text" name="npwp"  class="form-control text-uppercase" value="<?=$user->member_npwp?>">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6 col-lg-6">
		              	<div class="form-group">
											<label>Tempat Lahir :</label>
											<input type="text" name="kota_lahir"  class="form-control text-uppercase" value="<?=$user->member_tempatlahir?>" required="required">
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
		              	<div class="form-group">
											<label>Tanggal Lahir :</label>
											<input type="text" name="tgllahir" class="form-control pickadate" data-format='yy-mm-dd' value="<?=(date('Y-m-d', strtotime($user->member_tanggallahir)) == '1970-01-01')? '' : date('Y-m-d', strtotime($user->member_tanggallahir)) ?>" required="required">		
										</div>
									</div>
								</div>
              	<div class="form-group">
									<label>Jenis Kelamin :</label>
									<div class="ml-3">
										<div class="custom-control custom-radio">
											<?php 
												$jkwow = ($user->member_kelamin == 2)? 'checked' : '';
												$jkman = ($user->member_kelamin == 1)? 'checked' : '';
											?>
	                    <input type="radio" id="customRadio1" name="sex" value="1" <?=$jkman?> class="custom-control-input">
	                    <label class="custom-control-label" for="customRadio1">Laki-laki</label>
	                  </div>
	                  <div class="custom-control custom-radio">
	                    <input type="radio" id="customRadio2" name="sex" value="2" <?=$jkwow?> class="custom-control-input">
	                    <label class="custom-control-label" for="customRadio2">Perempuan</label>
	                  </div>
                  </div>
								</div>

								<div class="row">
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
								      <label for="provinsi" >Provinsi :</label>
								      <div class="input-group">
								      	<select name="provinsi" class="form-control select2 text-uppercase" id="provinsi">
								      		<option value="" selected="" disabled="">PILIH</option>
								      		<?php 
								      			$get_provinsi = $this->db->get('master_provinsi');
								      			foreach ($get_provinsi->result() as $data_provinsi) {
								      				$selected = ($data_provinsi->provinsi_id == $user->member_provinsi)? 'selected' : '';
								      				echo '<option '.$selected.' value="'.$data_provinsi->provinsi_id.'">'.$data_provinsi->provinsi_nama.'</option>';
								      			}
								      		?>
								      	</select>
								      </div>
								    </div>

								    <script type="text/javascript">
								    	$('#provinsi').change(function(event) {
								    		$('#kota').html('<select class="form-control select2" name="kota"><option value=""> PILIH KOTA </option>;</select>');
								    		$('#kecamatan').html('<select class="form-control select2" name="kecamatan"><option value=""> PILIH KOTA </option>;</select>');
										    $.ajax({
										    	url: '<?=base_url('ongkirmodel/getcity')?>',
										    	type: 'get',
										    	dataType: 'json',
										    	data: {id: $(this).val()},
										    })
										    .done(function(data) {
										    	select = document.getElementById('kota');
										    	data.forEach( function(element, index) {
										    		var opt = document.createElement('option');
												    opt.value = element['value'];
												    opt.innerHTML = element['text'];
												    select.appendChild(opt);
										    	});
										    });

								    	});
								    </script>
									</div>
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
								      <label for="kota">Kota / Kabupaten :</label>
								      <div class="input-group" id="select_kota">
								      	<select name="kota" class="form-control select2" id="kota">
								      		<option value="" selected="" disabled="">-</option>
								      		<?php  
								      			$this->db->where('city_provinceid', $user->member_provinsi);
								      			$get_kota = $this->db->get('master_city');
								      			foreach ($get_kota->result() as $data_city) {
								      				$selected = ($data_city->city_id == $user->member_kota)? 'selected' : '';
								      				echo '<option '.$selected.' value="'.$data_city->city_id.'">'.$data_city->city_type.' '.$data_city->city_name.'</option>';
								      			} 
								      		?>
								      	</select>
								      </div>
								    </div>
									</div>
									<script type="text/javascript">
										$('#kota').change(function(event) {
							    		$('#kecamatan').html('<select class="form-control" name="kecamatan"><option value=""> PILIH KECAMATAN </option>;</select>');
									    $.ajax({
									    	url: '<?=base_url('ongkirmodel/getdistrict')?>',
									    	type: 'get',
									    	dataType: 'json',
									    	data: {id: $(this).val()},
									    })
									    .done(function(data) {
									    	select = document.getElementById('kecamatan');
									    	data.forEach( function(element, index) {
									    		var opt = document.createElement('option');
											    opt.value = element['value'];
											    opt.innerHTML = element['text'];
											    select.appendChild(opt);
									    	});
									    });
							    	});
									</script>
								</div>

								<div class="row">
						    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
						    		<div class="form-group">
								      <label for="kecamatan">Kecamatan :</label>
								      <div class="input-group" id="select_kecamatan">
								      	<select name="kecamatan" class="form-control select2" id="kecamatan">
								      		<option value=""> - </option>
								      		<?php  
								      			$this->db->where('subdistrict_cityid', $user->member_kota);
								      			$get_subdistrict = $this->db->get('master_subdistrict');
								      			foreach ($get_subdistrict->result() as $data_subdistrict) {
								      				$selected = ($data_subdistrict->subdistrict_id == $user->member_kecamatan)? 'selected' : '';
								      				echo '<option '.$selected.' value="'.$data_subdistrict->subdistrict_id.'">'.$data_subdistrict->subdistrict_name.'</option>';
								      			} 
								      		?>
								      	</select>
								      </div>
								    </div>
						    	</div>
						    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
						    		<div class="form-group">
								      <label for="kodepos" >Kode Pos :</label>
								      <div class="input-group">
								      	<input type="text" name="kodepos" value="<?=$user->member_kodepost?>" class="form-control text-uppercase">
								      </div>
								    </div>
						    	</div>
						    </div>
              	
						    <div class="form-group">
									<label>Alamat Lengkap :</label>
									<textarea type="text" name="alamat"  class="form-control text-uppercase" required="required"><?=$user->member_alamat?></textarea>
								</div>

              	<div class="row">
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
							        <label for="telp" >Nomor Telepon :</label>
							        <div class="input-group">
												<span class="input-group-text" id="basic-addon1">+62</span>
							        	<input type="text" name="tlf" data-name="<?=($disabled != false)? 'tlf' : 'telepon'?>" id="telp" value="<?php $ltrim1 = ltrim($user->member_telf, '0'); $ltrim2 = ltrim($ltrim1, '+62'); echo $ltrim2?>" required class="form-control">
							        </div>
							      </div>
									</div>
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
							        <label for="wa" >Nomor Whatsapp :</label>
							        <div class="input-group">
												<span class="input-group-text" id="basic-addon1">+62</span>
							        	<input type="text" name="wa" data-name="<?=($disabled != false)? 'wa' : 'whatsapp'?>" id="wa" value="<?php $ltrim1 = ltrim($user->member_wa, '0'); $ltrim2 = ltrim($ltrim1, '+62'); echo $ltrim2?>" required class="form-control">
							        </div>
							      </div>
									</div>
								</div>
								
							</div>
							<div class="col-md-12 col-lg-12">
								<div class="row">
									<div class="col-md-6 col-lg-6">
		              	<div class="form-group">
											<label>Nama Bank :</label>
											<select name="<?=($disabled == false)? 'namabank' : 'bank'?>" class="form-control" required="required" <?=$disabled?>>
												<option value="0">Tidak Punya Rekening</option>
												<?php 
													$get_bank  = $this->db->get('master_bank');
													foreach ($get_bank->result() as $bank) {
														$selected = ($user->member_bank == $bank->bank_id)? 'selected' : '';
														echo '<option '.$selected.' value="'.$bank->bank_id.'">'.$bank->bank_nama.'</option>';
													}
												?>
											</select>
										</div>
									</div>
									<div class="col-md-6 col-lg-6">
										<div class="form-group">
											<label>Nomor Rekening :</label>
											<input type="text" name="<?=($disabled == false)? 'norekening' : 'rek'?>"  class="form-control text-uppercase" required value="<?=$user->member_no_rekening?>" <?=$disabled?> >
											<?php if ($this->accessmodel->CheckHakAccess('edit') == false){ ?>
												<div class="text-right"><label><a data-toggle="modal" data-modalsize="modal-md" data-title="Edit Data Rekening" data-href="<?=site_url('user/modal/ubah_rekening')?>" class="" data-target="#ajax-modal" href="javascript:void(0)">Ubah Data Rekening ?</a></label></div>
											<?php } ?>
										</div>

									</div>
								</div>
								<br>
								<h4 class="card-title">Data Ahli Waris</h4><hr>
								<div class="form-group">
									<label>Nama Ibu Kandung :</label>
									<input type="text" name="member_nama_ibu"  class="form-control text-uppercase" value="<?=$user->member_nama_ibu?>" required="required">
								</div>

								<div class="form-group">
									<label>Nama Ahli Waris :</label>	
									<input type="text" name="member_nama_ahli_waris"  class="form-control text-uppercase" value="<?=$user->member_nama_ahli_waris?>" required="required">
								</div>

								<div class="form-group">
									<label>Hubungan Ahli Waris :</label>
									<input type="text" name="member_hubungan_aw"  class="form-control text-uppercase" value="<?=$user->member_hubungan_aw?>" required="required">
								</div>
								<?php if (($this->session->userdata('type') == 'admin')){ ?>
									<div class="form-group">
										<label>Paket :</label>
										<select name="jenis_paket" class="form-control">
											<?php 
												$get = $this->db->get('tb_jenis_daftar');
												foreach ($get->result() as $paket_data) {
													$selected = ($user->jenis_paket == $paket_data->jenis_id)? 'selected' : '';
													echo '<option '.$selected.' value="'.$paket_data->jenis_id.'">'.$paket_data->nama_jenis.'</option>';
												}
											?>
										</select>
									</div>

									<div class="form-group">
										<label>Sudah Ambil Produk :</label>
										<select name="status_produk" class="form-control">
											<option <?=($user->status_produk == 'Belum')? 'selected' : ''?> value="Belum">BELUM</option>
											<option <?=($user->status_produk == 'Sudah')? 'selected' : ''?> value="Sudah">SUDAH</option>
											<option <?=($user->status_produk == 'Proses')? 'selected' : ''?> value="Proses">Proses</option>
										</select>
									</div>
								<?php } ?>
							</div>
						</div> 

						<div class="row">
						 	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center" style="margin: 30px 0 30px 0;">
						 		<a href="<?php echo site_url() ?>" class="btn btn-warning"><i class="fa fa-history"></i> KEMBALI</a>
						 		<button type="submit" class="btn btn-success"><i class="fa fa-save"></i> SIMPAN</button>
						 	</div>
						</div> 

					<?php echo form_close(); ?>

					<script type="text/javascript">
						$('#bigForm').submit(function(event) {
							event.preventDefault();
							$.ajax({
								url: '<?=base_url('userdata/save_profile')?>',
								type: 'post',
								dataType: 'json',
								data: $('#bigForm').serialize(),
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
						});
					</script>

				</div>
			</div>
		</div>

		<div class="col-md-4 col-lg-4">
			<div class="card">
	      <div class="card-body">
					<?php 
						
					//if ( in_array($this->session->userdata('hak_access'), $allowd_userid) ):
						if ( $this->input->post('update_pass') ) {

							$this->form_validation->set_rules('new_pass', 'Password', 'trim|required|min_length[5]|max_length[12]');
							if ($this->form_validation->run() == TRUE) {
							
								$this->db->update('tb_anggota', array('password' => md5( $this->input->post('new_pass') )), array('id' => $this->input->post('user_id')) );
								$this->session->set_flashdata('password_message', alert('success', 'Password diperbaharui !'));

							} else {
							
								$this->session->set_flashdata('password_message', alert('error', validation_errors() ));

							}
						
						}

					?>

						<div class="card"> 
							<div class="card-block">
								<h4 class="card-title"><i class="mdi mdi-email"></i> Ganti E-Mail</h4>
								<p class="card-text">Email Harus Valid</p><hr>
								<div class="form-group">
									<label>E-Mail :</label>
									<div class="input-group mb-3">
                    <input type="email" class="form-control text-lowercase" id="inputEmail" placeholder="" aria-label="" value="<?=$user->member_email?>" required aria-describedby="basic-addon1">
                    <div class="input-group-prepend">
                      <button class="btn btn-info" type="button" id="validasi-inputEmail">Validasi!</button>
                    </div>
                	</div>
								</div>
								<div class="form-group">
									<label>Validasi : </label>
									<div class="input-group mb-3">
                    <input type="text" class="form-control text-lowercase" id="inputEmailPin" placeholder="" aria-label="" required aria-describedby="basic-addon1">
                    <div class="input-group-prepend">
                      <button class="btn btn-info" type="button" id="validasi-inputEmailPin">Check!</button>
                    </div>
                	</div>
								</div>
							</div>
						</div>

						<script type="text/javascript">
							jQuery(document).ready(function($) {
								if (localStorage.getItem('countdown-disabled') == false) {
									$('#validasi-inputEmail').html('Tunggu '+localStorage.getItem('countdown')+' detik');
									$('#validasi-inputEmail').attr("disabled", true);
									var seconds = localStorage.getItem('countdown');
						    	localStorage.setItem('countdown-disabled', false); 
									var countdown = setInterval(function() {
									    seconds--;
									    $('#validasi-inputEmail').html('Tunggu '+seconds+' detik');
									    if (seconds <= 0) {
									    	clearInterval(countdown);  
									    	$('#validasi-inputEmail').html( 'Kirim Ulang' ); 
									    	$('#validasi-inputEmail').attr("disabled", false);
									    };
									}, 1000);
								}
							});

							function startTimer($type){
								if ($type == 'stop'){
									clearInterval(); 
									$('#validasi-inputEmail').html( 'Validasi!' );
									localStorage.setItem('countdown', '0');
						    	localStorage.setItem('countdown-disabled', true);  
								}else{
									$('#validasi-inputEmail').html('Tunggu 60 detik');
									$('#validasi-inputEmail').attr("disabled", true);
									var seconds = 60;
									localStorage.setItem('countdown', seconds); 
									localStorage.setItem('countdown-disabled', false);  
									var countdown = setInterval(function() {
									    seconds--;
									    $('#validasi-inputEmail').html('Tunggu '+seconds+' detik');
									    if (seconds <= 0) {
									    	clearInterval(countdown);  
									    	$('#validasi-inputEmail').html( 'Kirim Ulang' ); 
									    	$('#validasi-inputEmail').attr("disabled", false);
									    };
									}, 1000);
								}
							}
							$('#validasi-inputEmail').click(function(event) {
								if ($('#inputEmail').val() != ''){
									$('#validasi-inputEmail').attr("disabled", true);
									$.ajax({
										url: '<?=base_url('user/apis/mainmodel/sendEmailActif')?>',
										type: 'get',
										dataType: 'json',
										data: {emailto: $('#inputEmail').val()},
									})
									.done(function(data) {
										if (data.status){
											startTimer();
										}else{
											startTimer('stop');
											$('#validasi-inputEmail').attr("disabled", false);
										}
										Swal.fire({
						          title: data.heading,
						          html: data.message,
						          icon: data.type
						        });
									})
								}else{
									Swal.fire({
			              position: 'top-end',
			              type: 'danger',
			              icon: 'warning',
			              title: 'Masukkan E-Mail',
			              showConfirmButton: false,
			              timer: 1500
			            });
								}
							});

							$('#validasi-inputEmailPin').click(function(event) {
								$.ajax({
									url: '<?=base_url('user/apis/usermodel/check_email')?>',
									type: 'get',
									dataType: 'json',
									data: {nover: $('#inputEmailPin').val()},
								})
								.done(function(data) {
									Swal.fire({
			              title: data.heading,
					          html: data.message,
					          icon: data.type
			            }).then(function(){
				            if (data.status){
											$('#submit_button').attr("disabled", false);
											$('#validasi-inputEmail').attr("disabled", true);
											$('#validasi-inputEmailPin').attr("disabled", true);
											startTimer('stop');
											$('#validasi-inputEmail').html( 'valid!' );
											localStorage.setItem('countdown', '0');
						    			localStorage.setItem('countdown-disabled', true);
					          }
				          });
				          });
								});
						</script>
		
						<div class="card"> 
							<div class="card-block">
								<h4 class="card-title"><i class="mdi mdi-lock"></i> Ganti Password</h4><hr>

								<?php echo $this->session->flashdata('password_message'); ?>
								
								<?php echo form_open('', ['id' => 'save_password']); ?> 
								<input type="hidden" name="userid" value="<?=$user->member_id?>">
									<?php if ($this->accessmodel->CheckHakAccess('edit') == false){
									 ?>
										<div class="form-group">
											<label>Password Lama :</label>
											<input type="password" name="old_pass" class="form-control" required="required">
										</div>
									<?php } ?>
									<div class="form-group">
										<label>Password Baru :</label>
										<input type="password" name="new_pass" id="new_pass" class="form-control" required="required">
									</div>
									<div class="form-group">
										<label>Ulangi Password :</label>
										<input type="password" name="re_pass" id="re_pass" class="form-control" required="required">
									</div>
									<button type="submit" name="update_pass" value="true" class="btn btn-success btn-block">SIMPAN</button>
								<?php echo form_close(); ?>
								<script type="text/javascript">
									$('#telp').keyup(function(event) {
										if ($(this).val() != ''){
											$(this).val(parseInt($(this).val(), 10));
										}
									});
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
												url: '<?=base_url('user/apis/usermodel/save_password')?>',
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

						<div class="card"> 
							<div class="card-block">
								<h4 class="card-title"><i class="mdi mdi-image"></i> Ganti Foto</h4><hr>
								<?php echo $this->load->view('library/user_image_upload', '', true); ?>
							</div>
						</div>

						<!-- <div class="card"> 
							<div class="card-block">
								<h4 class="card-title"><i class="fa fa-list-alt"></i> History Perubahan Data</h4><hr>
								<?php echo $this->load->view('library/user_history', '', true); ?>
							</div>
						</div> -->
				</div>
			</div>
		</div>
	</div>



<?php else: ?>

	
  <div class="row">
  	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4"></div>
  	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
	    <div class="card">
	      <div class="card-body  text-center">
					<h3 class="panel-title">PIN KEAMANAN</h3><hr>
					<?php echo $this->session->flashdata('validate_message'); ?>
					
					<?php echo form_open('', array('class' => 'form-horizontal', 'autocomplete' => 'off'), null); ?>	
						
						<div class="form-group">
							<input type="text" class="form-control text-center text-uppercase" name="serial" placeholder="Masukkan Serial lalu tekan ENTER" autocomplete="rutjfkde" autofocus autocorrect="off">
							<p class="text-warning" style="font-size: 10px">* masukkan serial lalu tekan Enter</p>
						</div>
						<div class="form-group">
							<button type="submit" style="display: none" name="validate_pin" value="true" class="btn btn-success">LANJUTKAN</button>
						</div>
					<?php echo form_close(); ?> 
						
				</div>
			</div>
		</div>
	</div>

<?php endif; ?>

<script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.js')?>"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.date.js')?>"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/picker.time.js')?>"></script>
<script src="<?=base_url('assets/libs/pickadate/lib/compressed/legacy.js')?>"></script>
<script src="<?=base_url('assets/libs/moment/moment.js')?>"></script>
<script src="<?=base_url('assets/libs/daterangepicker/daterangepicker.js')?>"></script>
<script src="<?=base_url('assets/')?>libs/select2/select2.min.js"></script> 
<script type="text/javascript">
	var ss = $(".select2").select2({
    tags: false,
	});
</script>
<script>
  $('.pickadate').pickadate({
    format: 'yyyy-mm-dd',
    selectYears: 100,
    max: [<?=date('Y')?>, <?=date('m')-1?>, <?=date('d')?>]
  });
</script>