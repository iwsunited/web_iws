<?php 
	if (get('sc') == true){
		$this->db->where('order_id', get('id'));
		$sale = $this->db->get('sc_order')->row();
		$kurir_pilihan_member = json_decode($sale->sale_kurir);
	}else{
		$this->db->where('sale_id', get('id'));
		$sale = $this->db->get('master_sale')->row();
		$kurir_pilihan_member = json_decode($sale->sale_datapengiriman);
	}

	if (strtolower($kurir_pilihan_member->kirim_kurir) == 'iws'){
?>
	<?=form_open('', ['id' =>'ganti_kurir'], ['shop_id' => get('id')]);?>

	<div class="row">
  	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
  		<div class="form-group">
        <label for="kurir" >Pilih Kurir :</label>
        <div class="input-group" id="select_kurir">
        	<?php 
        		$weight = 0;
        		// $thekurir = 'jne:pos:ide';
        		$thekurir = 'jne:pos';
						foreach (json_decode($sale->sale_datapembelian) as $items){
							$weight += $items->weight * $items->qty;
							if (isset($items->promo)){
			          if ($items->promo == 'BUY1GET1'){
			          	$weight += $items->weight * $items->qty;
			          }
			        }
			        if ($items->shipping == 'jne'){
			        	$thekurir = 'jne';
			        }
						} 
						$cek_isi_dataMember = json_decode($sale->sale_datamember);
						if (isset($cek_isi_dataMember->member_kecamatan)){
							$kecamatan = $cek_isi_dataMember->member_kecamatan; 	
							$provinsi = $cek_isi_dataMember->member_provinsi; 		
						}else{
							$kecamatan = '2523'; 	// Kediri Kota
							$provinsi = '11'; 		// Jawa Timur
						}
        	?>
        	<select name="kurir" data-weight="<?=$weight?>" data-kecamatan="<?=$kecamatan ?>" class="form-control text-uppercase" id="kurir" data-provinsi="<?=$provinsi?>" required>
        		<option value="" selected="" disabled="">PILIH</option>
	      		<?php 

	      			$cek_kurir = $this->ongkir->cost($kecamatan, $weight, $thekurir);
							if ($cek_kurir->rajaongkir->status->code == 200){	
								if ($cek_kurir->rajaongkir->results){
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
  	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
  		<div class="form-group">
        <label for="service" >Pilih Service : (Harga Tidak Sesuai)</label>
        <div class="input-group" id="select_service">
        	<select name="service" class="form-control text-uppercase" id="service">
	      		<option value="" disabled="" selected=""> - </option>
	      	</select>
        </div>
      </div>
  	</div>
  </div>
  <div class="text-right">
  	<button class="btn btn-success" type="submit">Simpan</button>
  </div>
  <?=form_close();?>
  
<?php } ?>

<script type="text/javascript">
	$('#ganti_kurir').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('admindata/pindah_kurir') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#ganti_kurir').serialize(),
		})
		.done(function( data ) {
		  Swal.fire({
		    title: data.heading,
		    html: data.message,
		    icon: data.type
		  }).then(function(){
		    if (data.status) {
		    	$('#data_table').DataTable().ajax.reload(null, false);
		    	$('#ajax-modal').modal('hide');
		  	}
		  })
		})
		.always(function(){
		  $('body').loading('stop');
		});
	});
</script>