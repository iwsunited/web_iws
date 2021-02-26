<?php 
	$total_belanja = $this->cart->total();
?>
<div class="row">

	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		Pengiriman : <br>
	<?php echo form_open('', ['id' => 'formShipping']); ?>
		<div class="row">
    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
    		<div class="custom-control custom-radio">
	        <input type="radio" id="pengiriman1" required="" name="pengiriman" value="1" class="custom-control-input pilihan" data-id='kantor'>
	        <label class="custom-control-label" for="pengiriman1">Diambil Ke Kantor Pusat</label>
	      </div>
    	</div>
    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
    		<div class="custom-control custom-radio">
	        <input type="radio" id="pengiriman2" required="" name="pengiriman" value="2" class="custom-control-input pilihan" data-id='rumah'>
	        <label class="custom-control-label" for="pengiriman2">Pengiriman Berbeda</label>
	      </div>
    	</div>
		</div>
		<hr>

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
			
		?>

		<script type="text/javascript">
			var model_kirim = 1;

			$('.pilihan').change(function(event) {
				if ($(this).data('id') == 'kantor'){
					$('#form_data_rumah').hide();
					$('#ongkirnya').hide();
					$('#deskripsi').val('<?=option('add_notes')?>');
					model_kirim = 1;
				}else{
					$('#form_data_rumah').show();
					$('#ongkirnya').show();
					$('#deskripsi').val('');
					model_kirim = 2;
				}
			});
		</script>

		Data Penerima :
		<div class="row" id='form_data_rumah' style="display: none">
			<div class="col-6">
				<div class="form-group">
		      <label for="penerima" >Nama Penerima :</label>
		      <div class="input-group">
		      	<input type="text" name="penerima" id="penerima" value="<?=$penerima?>" class="form-control text-uppercase" >
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="alamat" >Alamat Penerima :</label>
		      <div class="input-group">
		      	<input type="text" name="alamat" id="alamat" value="<?=$alamat?>" class="form-control text-uppercase" >
		      </div>
		    </div>

		    <div class="form-group">
		      <label for="email" >E-Mail :</label>
		      <div class="input-group">
		      	<input type="email" name="email" id="email" value="<?=$email?>" class="form-control text-uppercase">
		      </div>
		    </div>

		    <div class="form-group">
	        <label for="telp" >No. Telfon :</label>
	        <div class="input-group">
						<span class="input-group-text" id="basic-addon1">+62</span>
	        	<input type="number" name="telp" id="telp" value="<?=ltrim($telp, '0');?>" class="form-control">
	        </div>
	      </div>
		    
		  </div>
		  <div class="col-6">

		  	<div class="form-group">
		      <label for="provinsi" >Provinsi :</label>
		      <div class="input-group">
		      	<select name="provinsi" class="form-control text-uppercase" id="provinsi">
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

		    <script type="text/javascript">
		    	$('#provinsi').change(function(event) {
		    		$('#kota').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kecamatan').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kurir').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#service').html('<select class="form-control" ><option value=""> - </option>;</select>');
				    $.ajax({
				    	url: '<?=base_url('ongkirmodel/loadcity')?>',
				    	type: 'get',
				    	dataType: 'json',
				    	data: {id: $(this).val()},
				    })
				    .done(function(data) {
				    	$('#select_kota').html(data.view);
				    });

		    	});
		    </script>

		    <div class="form-group">
		      <label for="kota">Kota / Kabupaten :</label>
		      <div class="input-group" id="select_kota">
		      	<select name="kota" id="kota" class="form-control" >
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

		    <script type="text/javascript">
		    	$('#kota').change(function(event) {
		    		$('#kecamatan').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#kurir').html('<select class="form-control" ><option value=""> - </option>;</select>');
		    		$('#service').html('<select class="form-control" ><option value=""> - </option>;</select>');
				    $.ajax({
				    	url: '<?=base_url('ongkirmodel/getkecamatan')?>',
				    	type: 'get',
				    	dataType: 'json',
				    	data: {id: $(this).val()},
				    })
				    .done(function(data) {
				    	$('#select_kecamatan').html(data.view);
				    });

		    	});
		    </script>
		    
		    <div class="row">
		    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		    		<div class="form-group">
				      <label for="kecamatan">Kecamatan :</label>
				      <div class="input-group" id="select_kecamatan">
				      	<select name="kecamatan" id="kecamatan" class="form-control" >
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
				    <script type="text/javascript">
				    	$('#kecamatan').change(function(event) {
				    		$('#kurir').html('<select class="form-control" ><option value=""> - </option>;</select>');
				    		$('#service').html('<select class="form-control" ><option value=""> - </option>;</select>');
						    $.ajax({
						    	url: '<?=base_url('ongkirmodel/getkurir')?>',
						    	type: 'get',
						    	dataType: 'json',
						    	data: {kecamatan: $(this).val()},
						    })
						    .done(function(data) {
						    	$('#select_kurir').html(data.view);
						    });

				    	});
				    </script>
		    	</div>
		    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		    		<div class="form-group">
				      <label for="kodepos" >Kode Pos :</label>
				      <div class="input-group">
				      	<input type="text" name="kodepos" value="<?=$kodepos?>" class="form-control text-uppercase">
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

									foreach ($this->cart->contents() as $items){
										$weight += $items['weight'] * $items['qty'];
										if (isset($items['promo'])){
						          if ($items['promo'] == 'BUY1GET1'){
						          	$weight += $items['weight'] * $items['qty'];
						          }
						        }
									}
			      			$kecamatan = (get('kecamatan'))? get('kecamatan') : userdata()->member_kecamatan;
			        	?>
			        	<select name="kurir" data-weight="<?php echo $weight ?>" data-kecamatan="<?php echo $kecamatan ?>" class="form-control text-uppercase" id="kurir">
			        		<option value="" selected="" disabled="">PILIH</option>
				      		<?php 
				      			$cek_kurir = $this->ongkir->cost($kecamatan, $weight, 'jne:jnt:pos');
										if ($cek_kurir->rajaongkir->status->code == 200){	
											if ($cek_kurir->rajaongkir->results){
												foreach ($cek_kurir->rajaongkir->results as $key) {
													$kurir = ($key->code == 'J&T')? 'jnt' : $key->code;
													echo '<option value="'.$kurir.'">'.$kurir.'</option>';
												}
											}
										}
				      		?>
				      	</select>
				      	<script type="text/javascript">
										$('#kurir').change(function(event) {
					        		tujuan = $(this).data('kecamatan');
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
					        			data: {kurir, tujuan, weight},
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
			        	<select name="service" class="form-control text-uppercase" id="service">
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
      	<div class="col-6 pull-left" style="opacity: 0">
	      	<a class="text-muted text-success" data-toggle="modal" data-title="Voucher Saya" 
	          data-href="<?=site_url('user/modal/voucher')?>" href="javascript:void(0)" data-target="#modal_voucher">lihat voucher saya</a>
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

		<hr>
		Rincian Pembelian : <br>
		<input type="hidden" name="" id="total_belanja" value="<?=uang($total_belanja).',00';?>">
		<h4>Sub Total  <span class="font-20 float-right"><?=uang($total_belanja).',00';?></span></h4>
		<div id="ongkirnya" style="display: none">
			<input type="hidden" id="hasil_ongkir" name="hasil_ongkir" value="0" style="display:none">
			<h4>Ongkos kirim  <span class="font-20 float-right" id="nominal_uang"></span></h4>
		</div>
		<div id="vourchernya" style="display: none">
			<input type="hidden" id="hasil_voucher" name="hasil_voucher" value="0" style="display:none">
			<h4><span id="model_voucher"></span>  <span class="font-20 float-right" id="nominal_voucher"></span></h4>
		</div>
		<hr>

		Metode Pembayaran : <br>
		<div class="row">
    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
    		<?php 
	  			if (option('payment_manual') == 'enable'){
	  		?>
	    		<div class="custom-control custom-radio">
		        <input type="radio" id="manual"  required="" name="metode" value="manual" class="custom-control-input metode_bayar">
		        <label class="custom-control-label" for="manual">Manual</label>
		      </div>
		   <?php }else{ ?>
		   		<div class="custom-control custom-radio">
		        <input type="radio" id="manual_pay" disabled="" required="" value="manual" class="custom-control-input metode_bayar">
		        <label class="custom-control-label" for="manual">Manual</label>
		      </div>
		   <?php } ?>
		   		<label><i>Metode pembayaran ini harus mengunggah bukti pembayaran yang sah. Nominal harus sesuai dengan jumlah order Anda.</i></label>
		   		<label id="manual_pay" class="text-danger" style="display: none"><i>Silahkan klik order lalu transfer uang ke <br> - BCA <br> - 0333816706 <br> - PT. Indonesia Wijaya Sejahtera </i><br></label>
    	</div>
    	<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
  		<?php 
  			if (option('payment_otomatis') == 'enable'){
  		?>
    	
    		<div class="custom-control custom-radio">
	        <input type="radio" id="otomatis" required="" name="metode" value="otomatis" class="custom-control-input metode_bayar">
	        <label class="custom-control-label" for="otomatis">Otomatis</label>
	      </div>
    <?php }else{ ?>
    		<div class="custom-control custom-radio">
	        <input type="radio" id="otomatic" disabled="" title="Disable During Holiday" required="" name="metods" value="otomatic" class="custom-control-input">
	        <label class="custom-control-label" for="otomatis">Otomatis</label>
	      </div>
    <?php } ?>
    <label><i>Metode pembayaran dengan konfirmasi otomatis system</i></label>
    		<label id="auto_pay" class="text-danger" style="display: none"><i>- BCA Online 24 Jam, selain BCA ikut jam kerja <br> - Mohon maaf saat untuk ini pembayaran otomatis belum tersedia, silahkan hubungi admin kami +621331254440 / indo.wijaya.adm@gmail.com</i></label>
		</div>
		<hr>

		<script type="text/javascript">
			$('#otomatis').change(function(event) {
				$('#auto_pay').show();
				$('#manual_pay').hide();
			});
			$('#manual').change(function(event) {
				$('#manual_pay').show();
				$('#auto_pay').hide();
			});
		</script>

		<input type="hidden" id="method" value="manual">
		<button type="submit" class="btn btn-success"><i class="mdi mdi-credit-card"></i> Simpan dan Bayar</button>
		<?php echo form_close(); ?>
	</div>
</div>

<script type="text/javascript">
	$('#telp').keyup(function(event) {
		if ($(this).val() != ''){
			$(this).val(parseInt($(this).val(), 10));
		}
	});

	$('.metode_bayar').change(function(event) {
		$('#method').val($(this).val());
	});

	$('#formShipping').submit(function(event) {
		event.preventDefault();
		if ($('#method').val() == 'manual'){

		$('body').loading();
			$.ajax({
				url: '<?=base_url('shopdata/manual_checkout')?>',
				type: 'post',
				dataType: 'json',
				data: $('#formShipping').serialize(),
			})
			.done(function(data) {
				$('input[name=csrf_iws]').val( data.csrf_data );
				if (data.status){
					Swal.fire({
		        title: 'Pembayaran',
		        html: data.message,
		        icon: data.type
		      }).then(function(){
		      	if (data.status){
		        	location.replace("<?=base_url('page/shop_history?type=2')?>");
		        }
		      });
		    }else{
		    	Swal.fire({
		        title: data.heading,
		        html: data.message,
		        icon: data.type
		      })
		    }
			})
			.fail(function() {
				console.log("error");
			})
			.always(function() {
				$('body').loading('stop');
			});
			
		}else{
			$('body').loading();
			$.ajax({
				url: '<?=base_url('shopdata/checkout')?>', 
				type: 'post',
				dataType: 'json',
				data: $('#formShipping').serialize(),
			})
			.done(function(data) {
				function pembayaran(result_data, status){
					$('body').loading('stop');
					destroyCart = 'true';
	  			$.ajax({
	  				url: '<?=base_url('paymentdata/handling')?>',
	  				type: 'get',
	  				dataType: 'json',
	  				data: {result_data, status, destroyCart},
	  			})
	  			.done(function(dataPembayaran) {
	  				$('input[name=csrf_iws]').val( dataPembayaran.csrf_data );
	  				Swal.fire({
			        title: dataPembayaran.heading,
			        html: dataPembayaran.message,
			        icon: dataPembayaran.type
			      }).then(function(){
			      	if (data.status){
				        location.replace("<?=base_url('page/shop_history?type=2')?>");
				      }
			      });
	  			})
	  			.always(function() {
						$('body').loading('stop');
					});
	  		}

	  		if (data.status){
					snap.pay(data.snap, {
			      onSuccess: function(result){
			        pembayaran(result, 'success');
			      },
			      onPending: function(result){
			        pembayaran(result, 'pending');
			      },
			      onError: function(result){
			        pembayaran(result, 'failed');
			      }
			    });
				}else{
					Swal.fire({
		        title: 'Pembayaran',
		        html: data.message,
		        icon: data.type
		      }).then(function(){
	        	location.replace("<?=base_url('shop')?>");
		      });
				}
				$('input[name=csrf_iws]').val( data.csrf_data );
				$('body').loading('stop');
			})
			.fail(function() {
				console.log('error');
				location.reload();
			})
			.always(function() {
				$('body').loading('stop');
			});
		}
	});

</script>