<link href="<?=base_url('assets/')?>libs/select2/select2.min.css" rel="stylesheet" type="text/css" >
<?php 
	// cek apakah pembayaran sudah done
	$this->db->where([
    'register_upline' => $upline,
    'register_posisi' => $posisi]
  );
  $cek = $this->db->get('master_register');
  $claimable = false;
  if ($cek->num_rows() > 0){
    $data = $cek->row();
    if ($data->register_secureid == $this->session->userdata('secure_id')){
      if ($data->register_statuspembayaran == 'success'){
        $show = true;
        $now = strtotime(date('Y-m-d H:i:s'));
        $end = strtotime($data->register_end) ;
        $diff = abs($end - $now); 
        $years = floor($diff / (365*60*60*24));  
        $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
        $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24)); 
        $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60));  
        $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
        $seconds = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minutes*60));
        $register_end =  $hours.' Jam '.$minutes.' Menit';
      }else{
        redirect(base_url('register/'.$upline.'/'.$posisi.'/'.$pcc),'refresh');
      }
    }else{
      redirect(base_url('networktree','refresh'));
    }
  }else{
    redirect(base_url('register/'.$upline.'/'.$posisi.'/'.$pcc),'refresh');
  }
  if ($show){
  	$this->db->where([
	    'pin_upline' => $upline,
	    'pin_posisi' => $posisi,
	    'pin_memberid' => $this->session->userdata('secure_id')
	  ]);
	  $this->db->order_by('pin_id', 'desc');
  	$data_pin = $this->db->get('master_pin')->row();
  	$data_user = userdata();
?>
 			<?php echo form_open('', array('id' => 'registerInside'), null); ?>	

   		<input type="hidden" name="upline"  value="<?php echo $upline ?>">
   		<input type="hidden" name="posisi"  value="<?php echo $posisi ?>">
   		<input type="hidden" name="pcc"  value="<?php echo $pcc ?>">

			<div class="row">
				<div class="col-md-6 col-lg-6">
					<legend>Keanggotaan</legend>
					<div class="form-group">
		        <label for="nomor-pin" >Nomor PIN / Username :</label>
		        <div class="input-group">
							<span class="input-group-text" id="basic-addon1">IWS</span>
							<input type="text" name="pin" value="<?=$data_pin->pin_id?>" id="nomor-pin" class="form-control text-uppercase" placeholder="X5XXXXX" required="required">
						</div>
		      </div>

					<legend>Biodata</legend>
					<div class="form-group">
		        <label for="nama">Nama Sesuai KTP :</label>
		        <div class="input-group">
		        	<input type="text" name="name" id="nama" value="ANDREAS SEPTIAN ADI" class="form-control text-uppercase" required>
		        </div>
		      </div>
					
					<div class="form-group">
		        <label for="ktp">No KTP :</label>
		        <div class="input-group">
		        	<input type="text" minlength="16" maxlength="16" value="1233423423423423" name="ktp" id="ktp" class="form-control text-uppercase" required >
		        </div>
		      </div> 

					<div class="form-group">
		        <label for="npwp">NPWP :</label>
		        <div class="input-group">
		        	<input type="text" name="npwp" id="npwp" value="834850745655000" class="form-control text-uppercase">
		        </div>
		      </div>

		      <div class="row">
		      	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
		      		<div class="form-group">
				        <label for="kota_lahir">Tempat Lahir :</label>
				        <div class="input-group">
				        	<input type="text" name="kota_lahir" value="MALANG" id="kota_lahir" class="form-control text-uppercase" required="">
				        </div>
				      </div>
		      	</div>
		      	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
		      		<div class="form-group">
				        <label for="tgl_lahir" >Tanggal Lahir :</label>
				        <div class="input-group row">
									<div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
										<select name="tgl_lahir" class="form-control select2" required="required">
											<?php
											for( $i=1; $i<=31; $i++ ){
												echo '<option value="'.$i.'" >'.$i.'</option>';
											}
											?>
										</select>
									</div>
									<div class="col-xs-5 col-sm-5 col-md-5 col-lg-5">
										<select name="bulan_lahir" class="form-control select2" required="required">
											<?php
											for( $i=1; $i<=12; $i++ ){
												echo '<option value="'.$i.'">'.date('F', strtotime( '2017-'.$i.'-01' )).'</option>';
											}
											?>
										</select>
									</div>
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<select name="tahun_lahir" class="form-control select2" required="required">
											<?php
											for( $i=date('Y'); $i>=1950; $i-- ){
												echo '<option value="'.$i.'">'.$i.'</option>';
											}
											?>
										</select>
									</div>	
				        </div>
				      </div>	
		      	</div>
		      </div>
		      <div class="form-group">
		      	<label for="tgl_lahir" >Jenis Kelamin :</label> 
						<div class="custom-control custom-radio">
		          <input type="radio" id="jenis_kelamin1" checked name="jk" value="1" class="custom-control-input">
		          <label class="custom-control-label" for="jenis_kelamin1">Laki-Laki</label>
		        </div>
		        <div class="custom-control custom-radio">
		          <input type="radio" id="jenis_kelamin2" name="jk" value="2" class="custom-control-input">
		          <label class="custom-control-label" for="jenis_kelamin2">Perempuan</label>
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
					      				echo '<option value="'.$data_provinsi->provinsi_id.'">'.$data_provinsi->provinsi_nama.'</option>';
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
					      				echo '<option value="'.$data_city->city_id.'">'.$data_city->city_type.' '.$data_city->city_name.'</option>';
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
					      				echo '<option value="'.$data_subdistrict->subdistrict_id.'">'.$data_subdistrict->subdistrict_name.'</option>';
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
					      	<input type="text" name="kodepos" value="65151" class="form-control text-uppercase">
					      </div>
					    </div>
			    	</div>
			    </div>


		      <div class="form-group">
						<label>Alamat Lengkap :</label>
						<input type="text" name="alamat" value="JL. RAYA DERMO 93" required="required" class="form-control text-uppercase">
					</div>
					<div class="form-group">
		        <label for="tlf" >No. Telfon :</label>
		        <div class="input-group">
							<span class="input-group-text" id="basic-addon1">+62</span>
		        	<input type="text" name="tlf" value="85157511818" id="tlf" required="" class="form-control">
		        </div>
		      </div>

		      <div class="form-group">
		        <label for="wa" >No. Whatsapp :</label>
		        <div class="input-group">
							<span class="input-group-text" id="basic-addon1">+62</span>
		        	<input type="text" name="wa" value="85157511818" id="wa" required="" class="form-control">
		        </div>
		      </div>

				</div>
				<div class="col-md-6 col-lg-6">

					<legend>Akun Validasi</legend>

					<div class="form-group">
		        <label for="email" >Email :</label>
		        <div class="input-group">
		        	<input type="email" name="email" value="ANDREASFLIC18@GMAIL.COM" id="email" required="" class="form-control text-uppercase">
		        </div>
		      </div>

					<legend>Akun Login</legend>
					
					<div class="form-group">
		        <label for="password" >Password :</label>
		        <div class="input-group">
		        	<span class="input-group-text"><i class="mdi mdi-key"></i></span>
		        	<input type="password" autocomplete="on" value="Samsung2123" name="password" id="password" required="" class="form-control">
		        	<span class="input-group-text show_pass"><i id="eye" class="mdi mdi-eye"></i></span>
		        </div>
		      </div>

		      <script type="text/javascript">
		      	$('#tlf').keyup(function(event) {
							if ($(this).val() != ''){
								$(this).val(parseInt($(this).val(), 10));
							}
						});
						$('#wa').keyup(function(event) {
							if ($(this).val() != ''){
								$(this).val(parseInt($(this).val(), 10));
							}
						});
		      	$('.show_pass').click(function(event) {
		      		if ($('#password').attr('type') == 'password'){
						  	$('#password').attr('type', 'text');
						  	$('#repassword').attr('type', 'text');
						  	$('#eye').removeClass('mdi-eye');
						  	$('#eye').addClass('mdi-eye-off');
						  }else{
						   	$('#password').attr('type', 'password'); 
						   	$('#repassword').attr('type', 'password'); 
						  	$('#eye').removeClass('mdi-eye-off');
						  	$('#eye').addClass('mdi-eye');
						   }
		      	});
		      </script>

		      <div class="form-group">
		        <label for="repassword" >Ulangi Password :</label>
		        <div class="input-group">
		        	<span class="input-group-text"><i class="mdi mdi-key"></i></span>
		        	<input type="password" autocomplete="on" value="Samsung2123" name="repassword" id="repassword" required="" class="form-control">
		        </div>
		      </div>
					
					<legend>Data Bank</legend>
					<div class="form-group">
		        <label for="namabank" >Nama Bank :</label>
		        <div class="input-group">
		        	<select name="namabank" id="namabank" class="form-control text-uppercase" required="required">
		        		<option value="0">Tidak Punya Rekening</option>
		        		<option value="1">BCA</option>
		        		<option value="2">BRI</option>
		        		<option value="3">BNI</option>
							</select>
		        </div>
		      </div>

		      <script type="text/javascript">
		      	$('#namabank').change(function(event) {
		      		console.log($('#namabank').val());
		      		if ($('#namabank').val() === '0'){
		      			$('#norekening').prop('disabled', true);
		      			$('#namarekening').prop('disabled', true);
		      		}else{
		      			$('#norekening').prop('disabled', false);
		      			$('#namarekening').prop('disabled', false);
		      		}
		      	});
		      </script>

					<div class="form-group">
		        <label for="norekening" >No Rekening :</label>
		        <div class="input-group">
		        	<input type="text" name="norekening" value="0190546306" disabled="" minlength="6" id="norekening" class="form-control text-uppercase">
		        </div>
		      </div>

					<div class="form-group">
		        <label for="namarekening">Nama Pada Rekening :</label>
		        <div class="input-group">
		        	<input type="text" name="namarekening" value="ANDREAS SEPTIAN ADI" disabled id="namarekening" class="form-control text-uppercase">
		        </div>
		      </div>

					<legend>Data Ahli Waris</legend>
					<div class="form-group">
		        <label for="waris_nama_ibu" >Nama Ibu Kandung :</label>
		        <div class="input-group">
		        	<input type="text" name="waris_nama_ibu" value="IDA" id="waris_nama_ibu" required="" class="form-control text-uppercase">
		        </div>
		      </div>

		      <div class="form-group">
		        <label for="waris_nama_ahli" >Nama Ahli Waris :</label>
		        <div class="input-group">
		        	<input type="text" name="waris_nama_ahli" value="ADI" id="waris_nama_ahli" required="" class="form-control text-uppercase">
		        </div>
		      </div>
					
					<div class="form-group">
		        <label for="waris_hubungan" >Hubungan Ahli Waris :</label>
		        <div class="input-group">
		        	<input type="text" name="waris_hubungan" value="OKE" id="waris_hubungan" required="" class="form-control text-uppercase">
		        </div>
		      </div>

		      <?php 
		      	/*
							<legend>Produk Pilihan</legend>

					      <div class="form-group">
					        <label for="produk" >Pilih Produk :</label>
					        <div class="input-group">
					        	<select name="produk" class="form-control" required="required">
											<?php
											$this->db->where('produk_active', '1');
												$qproduk = $this->db->get('tb_produk');
												foreach ($qproduk->result() as $produk) {
													echo '<option selected value='.$produk->produk_id.'>'.$produk->produk_nama.'</option>';
												}
											?>
										</select>
					        </div>
					      </div>
		      	*/
		      ?>
				</div>
			</div>

			<div id="SuccessMessageRegister"></div>

			<div class="row" style="margin: 30px 0 50px 0;">
				<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
					<button style="min-width: 200px;" type="button" onclick="munculnotif()" class="btn btn-danger"><i class="fa fa-times"></i> LANJUTKAN NANTI</button>
					<button style="min-width: 200px;" type="submit" id="SubmitRegister" value="true" class="btn btn-success"><i class="fa fa-check"></i> LANJUTKAN</button>
				</div>
			</div>

			<?php echo form_close(); ?>

			<script type="text/javascript">
				function munculnotif(argument) {
					Swal.fire({
	          title: 'PERINGATAN',
	          html: 'Waktu Register dan Pembelian hanya kurang <?=$register_end?>',
	          icon: 'warning'
	        }).then(function(){
	          window.location.href='<?=base_url('networktree')?>'
	        })
					
				}
		  	$('#registerInside').submit(function(event) {
		  		event.preventDefault();
		      $('body').loading();
		      $.ajax({
		        url: '<?php echo base_url('userdata/do_register') ?>',
		        type: 'post',
		        dataType: 'json',
		        data: $('#registerInside').serialize(),
		      })
		      .done(function( data ) {
		        $('input[name=csrf_iws]').val( data.csrf_data );
		        Swal.fire({
		          title: data.heading,
		          html: data.message,
		          icon: data.type
		        }).then(function(){
		          if (data.status) {window.location.href = '<?=base_url('main/logout/')?>'+data.username;}
		        })

		      })
		      .always(function(){
		        $('body').loading('stop');
		      });
		      
		  	});
		  </script>

<?php } ?>
<script src="<?=base_url('assets/')?>libs/select2/select2.min.js"></script> 
<script type="text/javascript">
	var ss = $(".select2").select2({
    tags: false,
	});
</script>