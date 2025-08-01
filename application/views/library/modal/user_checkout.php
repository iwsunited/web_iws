<?php 
	$total_belanja = $this->cart->total();
?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		Pengiriman : <br>
	<?php echo form_open('', ['id' => 'formShipping']); ?>

		<div class="row">
    	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
    		<div class="custom-control custom-radio">
	        <input type="radio" id="pengiriman1" required="" name="pengiriman" value="1" class="custom-control-input pilihan" data-id='kantor'>
	        <label class="custom-control-label" for="pengiriman1">Diambil Ke Kantor Pusat</label>
	      </div>
    	</div>
    	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
    		<div class="custom-control custom-radio">
	        <input type="radio" disabled  class="custom-control-input pilihan">
	        <label class="custom-control-label" for="pengiriman2">Pengiriman ke rumah masih dalam tahap perbaikan</label>
	      </div>
    		
    	</div>
    	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" style="display:none">
    		<?php 
					$userdata = userdata();
					$penerima = $userdata->member_nama;
					$alamat   = $userdata->member_alamat;
					$provinsi = $userdata->member_provinsi;
					$kota     = $userdata->member_kota;
					$kecamatan     = $userdata->member_kecamatan;
					$kodepos  = $userdata->member_kodepost;
					$email    = $userdata->member_email;
					$notes    = option('add_notes');
					if (count(explode('+62', $userdata->member_telf)) > 1){
						$telp = explode('+62', $userdata->member_telf)[1];
					}else{
						$telp = explode('+62', $userdata->member_telf)[0];
					}

					if (($kecamatan == '') || ($alamat == '') || ($provinsi == '') || ($kota == '') || ($kodepos == '') ){
						echo '<b><a href="'.base_url('page/edit_profile').'">Klik disini untuk melengkapi Alamat Anda di halaman profil.</a></b><br>Silahkan lengkapi alamat jika ingin dikirim langsung ke rumah Anda';
					}else{
			
		?>
    		<div class="custom-control custom-radio">
	        <input type="radio" id="pengiriman2" required="" name="pengiriman" value="2" class="custom-control-input pilihan" data-id='rumah'>
	        <label class="custom-control-label" for="pengiriman2">Dikirim Ke Rumah</label>
	      </div>
	    <?php } ?>
    	</div>
    	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4"  style="display:none">
    		<div class="custom-control custom-radio">
	        <input type="radio" id="pengiriman3" required="" name="pengiriman" value="3" class="custom-control-input pilihan" data-id='lain'>
	        <label class="custom-control-label" for="pengiriman3">Dikirim Ke Alamat Lain</label>
	      </div>
    	</div>
		</div>
		<hr>



		<script type="text/javascript">
			var model_kirim = 1;

			$('.pilihan').change(function(event) {
				if ($(this).data('id') == 'kantor'){
					$('#form_data_rumah').hide();
					$('#form_data_lain').hide();
					$('#ongkirnya').hide();
					$('.lainlain').hide();
					$('#deskripsi').val('<?=option('add_notes')?>');
					model_kirim = 1;
				}else if ($(this).data('id') == 'lain'){
					$('#form_data_rumah').hide();
					$('#form_data_lain').show();
					$('#ongkirnya').show();
					$('.lainlain').show();
					$('#deskripsi').val('');
					model_kirim = 1;
				}else{
					$('#form_data_rumah').show();
					$('#form_data_lain').hide();
					$('#ongkirnya').show();
					$('.lainlain').hide();
					$('#deskripsi').val('');
					model_kirim = 2;

	    		$('#kurir').html('<select class="form-control" ><option value=""> Loading </option>;</select>');
	    		$('#service').html('<select class="form-control" ><option value=""> - </option>;</select>');
			    $.ajax({
			    	url: '<?=base_url('ongkirmodel/getkurir')?>',
			    	type: 'get',
			    	dataType: 'json',
			    	data: {kecamatan: <?=$kecamatan?>, provinsi:<?=$provinsi?>},
			    })
			    .done(function(data) {
			    	$('#select_kurir').html(data.view);
			    });

				}
			});
		</script>

		Data Penerima :
		<div class="row" id='form_data_rumah' style="display: none">
			<div class="col-6">
				<div class="form-group">
		      <label for="penerima" >Nama Penerima :</label>
		      <div class="input-group">
		      	<input type="text" disabled value="<?=$penerima?>" class="form-control text-uppercase" >
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="alamat" >Alamat Penerima :</label>
		      <div class="input-group">
		      	<input type="text" disabled value="<?=$alamat?>" class="form-control text-uppercase" >
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="email" >E-Mail :</label>
		      <div class="input-group">
		      	<input type="email" disabled value="<?=$email?>" class="form-control text-uppercase">
		      </div>
		    </div>

		    <div class="form-group">
	        <label for="telp" >No. Telfon :</label>
	        <div class="input-group">
						<span class="input-group-text" id="basic-addon1">+62</span>
	        	<input type="number" disabled id="telp" value="<?=ltrim($telp, '0');?>" class="form-control">
	        </div>
	      </div>
		    
		  </div>
		  <div class="col-6">

		  	<div class="form-group">
		      <label for="provinsi" >Provinsi :</label>
		      <div class="input-group">
		      	<select disabled class="form-control text-uppercase">
		      		<option value="" selected="" disabled="">PILIH</option>
		      		<?php 
		      			$get_provinsi = $this->db->get('master_provinsi');
		      			foreach ($get_provinsi->result() as $data_provinsi) {
		      				$selected = ($data_provinsi->provinsi_id == $provinsi)? 'selected' : '';
		      				echo '<option '.$selected.' value="'.$data_provinsi->provinsi_id.'">'.$data_provinsi->provinsi_nama.'</option>';
		      			}
		      		?>
		      	</select>
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="kota">Kota / Kabupaten :</label>
		      <div class="input-group" id="select_kota">
		      	<select disabled class="form-control" >
		      		<option value="" selected="" disabled="">-</option>
		      		<?php  
		      			$this->db->where('city_provinceid', $provinsi);
		      			$get_kota = $this->db->get('master_city');
		      			foreach ($get_kota->result() as $data_city) {
		      				$selected = ($data_city->city_id == $kota)? 'selected' : '';
		      				echo '<option '.$selected.' value="'.$data_city->city_id.'">'.$data_city->city_type.' '.$data_city->city_name.'</option>';
		      			} 
		      		?>
		      	</select>
		      </div>
		    </div>
		    
		    <div class="row">
		    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		    		<div class="form-group">
				      <label for="kecamatan">Kecamatan :</label>
				      <div class="input-group" id="select_kecamatan">
				      	<select disabled class="form-control" >
				      		<option value=""> - </option>
				      		<?php  
				      			$this->db->where('subdistrict_cityid', $kota);
				      			$get_subdistrict = $this->db->get('master_subdistrict');
				      			foreach ($get_subdistrict->result() as $data_subdistrict) {
				      				$selected = ($data_subdistrict->subdistrict_id == $kecamatan)? 'selected' : '';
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
				      	<input type="text" id="kodepos" value="<?=$kodepos?>" class="form-control text-uppercase">
				      </div>
				    </div>
		    	</div>
		    </div>

	      <div class="row">
	      	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
	      		<div class="form-group">
			        <label for="kurir" >Pilih Kurir :</label>
			        <div class="input-group" id="select_kurir">
			        	<?php 
			        		$weight = 0;
			        		// $thekurir = 'jne:pos:ide';
			        		$thekurir = 'jne:pos';
									foreach ($this->cart->contents() as $items){
										$weight += $items['weight'] * $items['qty'];
										if (isset($items['promo'])){
						          if ($items['promo'] == 'BUY1GET1'){
						          	$weight += $items['weight'] * $items['qty'];
						          }
						        }
						        if ($items['shipping'] == 'jne'){
						        	// $thekurir = 'jne:ide';
						        	$thekurir = 'jne';
						        }
									}
			      			$kecamatan = (get('kecamatan'))? get('kecamatan') : userdata()->member_kecamatan;
			        	?>
			        	<select data-weight="<?php echo $weight ?>" data-kecamatan="<?=$kecamatan ?>" class="form-control text-uppercase" id="kurir" data-provinsi="<?=$provinsi?>">
			        		<option value="" selected="" disabled="">PILIH</option>
				      		<?php 

				      			$cek_kurir = $this->ongkir->cost($kecamatan, $weight, $thekurir);
										if ($cek_kurir->rajaongkir->status->code == 200){	
											if ($cek_kurir->rajaongkir->results){
												echo '<option value="iws">IWS Express</option>';
												foreach ($cek_kurir->rajaongkir->results as $key) {
													$kurir = ($key->code == 'J&T')? 'jnt' : $key->code;
													$namakurir = ($key->code == 'ide')? 'IDExpress' : $key->code;
													echo '<option value="'.$kurir.'">'.$namakurir.'</option>';
												}
											}
										}
				      		?>
				      	</select>
				      	<script type="text/javascript">
										$('#kurir').change(function(event) {
					        		tujuan = $(this).data('kecamatan');
					        		provinsi = $(this).data('provinsi');
					        		kurir = $(this).val();
					        		weight = $(this).data('weight');
					        		var xxhtml = '<select class=form-control><option style="font-style: italic;"> Loading </option>;</select>';
					        		$('#hasil_ongkir').val('');
										  $('#nominal_uang').html('');
							    		$('#select_service').html(xxhtml);
					        		$.ajax({
					        			url: '<?php echo base_url('ongkirmodel/getservice') ?>',
					        			type: 'get',
					        			dataType: 'json',
					        			data: {kurir, tujuan, weight,provinsi},
					        		})
					        		.done(function(data) {
					        			$('#select_service').html(data.view);
					        		});
					        		
					        	}); 
				      	</script>
			        </div>
			      </div>
	      	</div>
	      	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
	      		<div class="form-group">
			        <label for="service" >Pilih Service :</label>
			        <div class="input-group" id="select_service">
			        	<select class="form-control text-uppercase" id="service">
				      		<option value="" disabled="" selected=""> - </option>
				      	</select>
			        </div>
			      </div>
	      	</div>
	      </div>

		  </div>
		</div>

		Data Penerima Paket :
		<div class="row" id='form_data_lain' style="display: none">
			<div class="col-6">
				<div class="form-group">
		      <label for="penerima2" >Nama Penerima :</label>
		      <div class="input-group">
		      	<input type="text" name="penerima" id="penerima2" class="form-control text-uppercase" >
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="alamat2" >Alamat Penerima :</label>
		      <div class="input-group">
		      	<input type="text" name="alamat" id="alamat2" class="form-control text-uppercase" >
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="email2" >E-Mail :</label>
		      <div class="input-group">
		      	<input type="email" name="email" id="email2" class="form-control text-uppercase">
		      </div>
		    </div>

		    <div class="form-group">
	        <label for="telp2" >No. Telfon :</label>
	        <div class="input-group">
						<span class="input-group-text" id="basic-addon1">+62</span>
	        	<input type="number" name="telp" id="telp2" class="form-control">
	        </div>
	      </div>
		    
		  </div>
		  <div class="col-6">

		  	<div class="form-group">
		      <label for="provinsi2" >Provinsi :</label>
		      <div class="input-group">
		      	<select name="provinsi" class="form-control text-uppercase" id="provinsi2">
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
		    	$('#provinsi2').change(function(event) {
		    		$('#kota2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kecamatan2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kurir2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#service2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kodepos2').val('');
				    $.ajax({
				    	url: '<?=base_url('ongkirmodel/loadcity2')?>',
				    	type: 'get',
				    	dataType: 'json',
				    	data: {provinsi: $(this).val()},
				    })
				    .done(function(data) {
				    	$('#select_kota2').html(data.view);
				    });

		    	});
		    </script>

		    <div class="form-group">
		      <label for="kota2">Kota / Kabupaten :</label>
		      <div class="input-group" id="select_kota2">
		      	<select name="kota" id="kota2" class="form-control" >
		      		<option value="" selected="" disabled="">-</option>
		      		<?php  
		      			$this->db->where('city_provinceid', $provinsi);
		      			$get_kota = $this->db->get('master_city');
		      			foreach ($get_kota->result() as $data_city) {
		      				echo '<option value="'.$data_city->city_id.'">'.$data_city->city_type.' '.$data_city->city_name.'</option>';
		      			} 
		      		?>
		      	</select>
		      </div>
		    </div>

		    <script type="text/javascript">
		    	$('#kota2').change(function(event) {
		    		$('#kecamatan2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kurir2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#service2').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kodepos2').val('');
				    $.ajax({
				    	url: '<?=base_url('ongkirmodel/getkecamatan2')?>',
				    	type: 'get',
				    	dataType: 'json',
				    	data: {provinsi: $('#provinsi2').val(), city: $(this).val()},
				    })
				    .done(function(data) {
				    	$('#select_kecamatan2').html(data.view);
				    });

		    	});
		    </script>
		    
		    <div class="row">
		    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		    		<div class="form-group">
				      <label for="kecamatan2">Kecamatan :</label>
				      <div class="input-group" id="select_kecamatan2">
				      	<select name="kecamatan" id="kecamatan2" class="form-control" >
				      		<option value=""> - </option>
				      		<?php  
				      			$this->db->where('subdistrict_cityid', $kota);
				      			$get_subdistrict = $this->db->get('master_subdistrict');
				      			foreach ($get_subdistrict->result() as $data_subdistrict) {
				      				echo '<option value="'.$data_subdistrict->subdistrict_id.'">'.$data_subdistrict->subdistrict_name.'</option>';
				      			} 
				      		?>
				      	</select>
				      </div>
				    </div>
				    <script type="text/javascript">
				    	$('#kecamatan2').change(function(event) {
				    		$('#kurir2').html('<select class="form-control" ><option value=""> - </option>;</select>');
				    		$('#service2').html('<select class="form-control" ><option value=""> - </option>;</select>');
						    $.ajax({
						    	url: '<?=base_url('ongkirmodel/getkurir2')?>',
						    	type: 'get',
						    	dataType: 'json',
						    	data: {kecamatan: $(this).val(), provinsi:<?=$provinsi?>},
						    })
						    .done(function(data) {
						    	$('#select_kurir2').html(data.view);
						    });

				    	});
				    </script>
		    	</div>
		    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		    		<div class="form-group">
				      <label for="kodepos2" >Kode Pos :</label>
				      <div class="input-group">
				      	<input type="text" name="kodepos" id="kodepos2" class="form-control text-uppercase">
				      </div>
				    </div>
		    	</div>
		    </div>

	      <div class="row">
	      	<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
	      		<div class="form-group">
			        <label for="kurir2" >Pilih Kurir :</label>
			        <div class="input-group" id="select_kurir2">
			        	<?php 
			        		$weight = 0;
			        		// $thekurir = 'jne:pos:ide';
			        		$thekurir = 'jne:pos';
									foreach ($this->cart->contents() as $items){
										$weight += $items['weight'] * $items['qty'];
										if (isset($items['promo'])){
						          if ($items['promo'] == 'BUY1GET1'){
						          	$weight += $items['weight'] * $items['qty'];
						          }
						        }
						        if ($items['shipping'] == 'jne'){
						        	// $thekurir = 'jne:ide';
						        	$thekurir = 'jne';
						        }
									}
			      			$kecamatan = (get('kecamatan'))? get('kecamatan') : userdata()->member_kecamatan;
			        	?>
			        	<select name="kurir" data-weight="<?php echo $weight ?>" data-kecamatan="<?=$kecamatan ?>" class="form-control text-uppercase" id="kurir2" data-provinsi="<?=$provinsi?>">
			        		<option value="" selected="" disabled="">-</option>
				      	</select>
				      	<script type="text/javascript">
										$('#kurir').change(function(event) {
					        		tujuan = $(this).data('kecamatan');
					        		provinsi = $(this).data('provinsi');
					        		kurir = $(this).val();
					        		weight = $(this).data('weight');
					        		var xxhtml = '<select class=form-control><option style="font-style: italic;"> Loading </option>;</select>';
					        		$('#hasil_ongkir').val('');
										  $('#nominal_uang').html('');
							    		$('#select_service').html(xxhtml);
					        		$.ajax({
					        			url: '<?php echo base_url('ongkirmodel/getservice2') ?>',
					        			type: 'get',
					        			dataType: 'json',
					        			data: {kurir, tujuan, weight,provinsi},
					        		})
					        		.done(function(data) {
					        			$('#select_service2').html(data.view);
					        		});
					        		
					        	}); 
				      	</script>
			        </div>
			      </div>
	      	</div>
	      	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
	      		<div class="form-group">
			        <label for="service2" >Pilih Service :</label>
			        <div class="input-group" id="select_service2">
			        	<select name="service" class="form-control text-uppercase" id="service2">
				      		<option value="" disabled="" selected=""> - </option>
				      	</select>
			        </div>
			      </div>
	      	</div>
	      </div>

		  </div>
		</div>

		<div class="row" id='form_data_kantor' >
		  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		  	<div class="form-group">
		      <label for="deskripsi">Notes :</label>
		      <div class="input-group">
		      	<textarea placeholder="Masukkan Alamat Lengkap Rumah Anda Pada Form Yang Disediakan Diatas, Masukkan catatan disini apabila Anda ingin mengirimkan pada jam kerja atau ada tambahan catatan kepada Admin/Kurir Kami. Terima Kasih" class="form-control" id="deskripsi" name="deskripsi" <?=($this->cart->total_items() > 1)? 'required=""' : '' ?>><?=$notes?></textarea>
		      </div>
		    </div>
		  </div>
		</div>

		<hr>

		<div class="form-group">
      <label for="voucher" >Voucher</label>
      <div class="input-group">
      	<input type="text" name="voucher" id="voucher" placeholder="PUNYA KODE VOUCHER ?" class="form-control text-uppercase">
				<button class="btn btn-success input-group-text" style="cursor: pointer;" type="button" id="check_voucher">Check !</button>
      </div>
      <div class="row">
      	<div class="col-6 pull-left">
	      	<a class="text-muted text-success" data-toggle="modal" data-title="Voucher Saya" 
	          data-href="<?=base_url('user/modal/user_voucher')?>" href="javascript:void(0)" data-target="#modal_voucher">lihat voucher saya</a>
	      </div>
      	<div class="col-6 float-right text-right">
      		<span style="display: none" id="thevoucher">
      		<a href="javascript:void(0)" class="text-muted" id="hapus_code"><i class="fa fa-trash"></i> Hapus Kode Voucher</a></span>
      	</div>
	      
      </div>	
    </div>

    <script type="text/javascript">
    	$('#hapus_code').click(function(event) {
    		event.preventDefault();
    		$('#nominal_voucher').html('');
	    	$('#hasil_voucher').val('');
	    	$('#vourchernya').hide();
	    	$('#voucher').val('');
	    	$('#thevoucher').hide();
    	});
    	$('#check_voucher').click(function(event) {
    		event.preventDefault(); 
    		if ($('#voucher').val() != ''){
	    		$.ajax({
	    			url: '<?=base_url('shopdata/check_voucher')?>',
	    			type: 'get',
	    			dataType: 'json',
	    			data: {code: $('#voucher').val(),model_kirim},
	    		})
	    		.done(function(data) {
	    			if (data.status){
	  		    	$('#nominal_voucher').html(data.message);
	  		    	$('#hasil_voucher').val(data.value);
	  		    	$('#model_voucher').html(data.text);
	  		    	$('#vourchernya').show();
	  		    	$('#thevoucher').show();
	  		    }else{
	  		    	$('#nominal_voucher').html('');
	  		    	$('#hasil_voucher').val('');
	  		    	$('#model_voucher').html('');
	  		    	$('#vourchernya').hide();
	  		    	$('#thevoucher').hide();
	  		    }
	    		})
	    	}
    	});
    </script>

    <div class='lainlain' style="display:none">
    	Info Biaya Tambahan <hr>
    	<div class="info1 row">
    		<div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">
    			<b>Asuransi Pengiriman</b> <i class="fas fa-caret-right"></i> Rp. 6.500 <br>
    			Tambahan biaya untuk proteksi barang rusak
    		</div>
    		<div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
    			<div class="material-switch">
            <input id="asuransi" name="someSwitchOption001" type="checkbox"/>
            <label for="asuransi" class="label-success"></label>
          </div>
    		</div>
    	</div>
    	<div class="info2 row">
    		<div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">
    			<b>Donasi BubleWrap</b> <i class="fas fa-caret-right"></i> Rp. 5.000 <br>
    			Tambahan biaya untuk keamanan produk Anda
    		</div>
    		<div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
    			<div class="material-switch">
            <input id="bublewrap" name="someSwitchOption001" checked type="checkbox"/>
            <label for="bublewrap" class="label-success"></label>
          </div>
    		</div>
    	</div>
    	<div class="info2 row">
    		<div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">
    			<b>Biaya Penanganan</b> <i class="fas fa-caret-right"></i> Rp. 1.500 <br>
    			
    		</div>
    		<div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
    			<div class="material-switch">
            <input id="penanganan" name="someSwitchOption001" checked disabled type="checkbox"/>
            <label for="penanganan" class="label-success"></label>
          </div>
    		</div>
    	</div>
    	<script type="text/javascript">
    		$('#asuransi').change(function(event) {
    			asuransi = ($(this).is(':checked'))? 6500 : 0;
    			$('#input_asuransi').val(asuransi);
    			$('#nominal_asuransi').html(uang(asuransi*1));
    		});
    		$('#bublewrap').change(function(event) {
    			bublewrap = ($(this).is(':checked'))? 5000 : 0;
    			$('#input_bublewrap').val(bublewrap);
    			$('#nominal_bublewrap').html(uang(bublewrap*1));
    		});
    		$('#penanganan').change(function(event) {
    			penanganan = ($(this).is(':checked'))? 1500 : 0;
    			$('#input_penanganan').val(penanganan);
    			$('#nominal_penanganan').html(uang(penanganan*1));
    		});
    	</script>
    </div>

		<hr>
		Rincian Pembelian : <br>
		<?php 
	    if ($userdata->secure_registered == 'F'){
	      $total_belanja += 100000;
	    }
		?>
		<input type="hidden" name="" id="total_belanja" value="<?=$total_belanja?>">
		<h4>Sub Total  <span class="font-20 float-right"><?=uang($total_belanja).'.00';?></span></h4>
		
		<div class="lainlain" style="display:none;">
			<input type="hidden" id="input_asuransi" name="asuransi" value="0" style="display:none">
			<input type="hidden" id="input_bublewrap" name="bublewrap" value="5000" style="display:none">
			<input type="hidden" id="input_penanganan" name="penanganan" value="1500" style="display:none">
			<h4>Asuransi  <span class="font-20 float-right" id="nominal_asuransi">Rp. 0.00</span></h4>
			<h4>Proteksi Tambahan  <span class="font-20 float-right" id="nominal_bublewrap">Rp. 5.000.00</span></h4>
			<h4>Biaya Penanganan  <span class="font-20 float-right" id="nominal_penanganan">Rp. 1.500.00</span></h4>
		</div>

		<div id="ongkirnya" style="display: none">
			<input type="hidden" id="hasil_ongkir" name="hasil_ongkir" value="0" style="display:none">
			<h4>Ongkos kirim  <span class="font-20 float-right" id="nominal_uang"></span></h4>
		</div>
		<div id="vourchernya" style="display: none">
			<input type="hidden" id="hasil_voucher" name="hasil_voucher" value="0" style="display:none">
			<h4><span id="model_voucher"></span>  <span class="font-20 float-right" id="nominal_voucher"></span></h4>
		</div>
		<hr>
		<a style="display: none; opacity: 0" id="payment_modals" data-orderid="" data-modalsize="modal-md" data-toggle="modal" data-title="IWS Payment Channel" data-href="<?=base_url('user/modal/payment')?>" href="javascript:void(0)" data-target="#modal_voucher"></a>
		<button type="submit" class="btn btn-success"><i class="mdi mdi-credit-card"></i> Simpan dan Bayar</button>
		<?php echo form_close(); ?>
	</div>
</div>

<script type="text/javascript">
	$('#telp, #telp2').keyup(function(event) {
		if ($(this).val() != ''){
			$(this).val(parseInt($(this).val(), 10));
		}
	});

	$('#formShipping').submit(function(event) {
		event.preventDefault(); 

		Swal.fire({
      title: 'Lanjutkan ke proses Pembayaran ?',
      text: "",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya !',
      cancelButtonText: 'Tidak'
    }).then((result) => {
      if (result.value) {
      	$('body').loading();
        $.ajax({
					url: '<?=base_url('shopdata/checkout')?>',
					type: 'post',
					dataType: 'json',
					data: $('#formShipping').serialize(),
				})
				.done(function(data) {
					if (data.status){
						location.replace("<?=base_url('page/shop_history?type=2')?>");
			    }else{
			    	Swal.fire({
			        title: data.heading,
			        html: data.message,
			        icon: data.type
			      })
			    }
			    $('body').loading('stop');
				})
				.always(function() {
					$('body').loading('stop');
				});
      }
    })
	});


</script>
