<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Ongkirmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		 
	}

	public function loadcity()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){

			$return['type'] = 'success';
			$view = '<select name="kota" data-provinsi="'.get('provinsi').'" class="form-control text-uppercase" id="kota">';
				$view .= '<option value="" selected="" disabled="">PILIH</option>';
				$this->db->where('city_provinceid', get('provinsi'));
				$get_city = $this->db->get('master_city');
				foreach ($get_city->result() as $city) {
					$view .= '<option value="'.$city->city_id.'-'.$city->city_postalcode.'">'.$city->city_type.' '.$city->city_name.'</option>';
      	}
      	$view .= '</select>';

      	$view .= "
      		<script>
	      		$('#kota').change(function(event) {
	      			str = $(this).val();
	      			provinsi = $(this).data('provinsi');
	      			res = str.split('-');
					    var xxhtml = '<select class=\"form-control\"><option> - </option>;</select>';
		    			$('#select_kecamatan').html(xxhtml);
					    $('#select_kurir').html(xxhtml);
		    			$('#select_service').html(xxhtml);
		    			$('#hasil_ongkir').val('');
					  	$('#nominal_uang').html('');
	        		$.ajax({
	        			url: '".base_url('ongkirmodel/getkecamatan')."',
	        			type: 'get',
	        			dataType: 'json',
	        			data: {city: res[0],provinsi},
	        		})
	        		.done(function(data) {
	        			$('#select_kecamatan').html(data.view);
	        		});
	        		
	        	});
		    	</script>
		    	<script src='".base_url('assets/libs/select2/select2.min.js')."'></script> 
					<script type='text/javascript'>
						var ss = $('.select2').select2({
					    tags: false,
						});
					</script>
      	";
			$return['view'] = $view;
		}
	
		return $return;
	}

	public function loadcity2()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){

			$return['type'] = 'success';
			$view = '<select name="kota" data-provinsi="'.get('provinsi').'" class="form-control text-uppercase" id="kota2">';
				$view .= '<option value="" selected="" disabled="">PILIH</option>';
				$this->db->where('city_provinceid', get('provinsi'));
				$get_city = $this->db->get('master_city');
				foreach ($get_city->result() as $city) {
					$view .= '<option value="'.$city->city_id.'-'.$city->city_postalcode.'">'.$city->city_type.' '.$city->city_name.'</option>';
      	}
      	$view .= '</select>';

      	$view .= "
      		<script>
	      		$('#kota2').change(function(event) {
	      			str = $(this).val();
	      			provinsi = $(this).data('provinsi');
	      			res = str.split('-');
					    var xxhtml = '<select class=\"form-control\"><option> - </option>;</select>';
		    			$('#select_kecamatan2').html(xxhtml);
					    $('#select_kurir2').html(xxhtml);
		    			$('#select_service2').html(xxhtml);
		    			$('#hasil_ongkir').val('');
					  	$('#nominal_uang').html('');
	        		$.ajax({
	        			url: '".base_url('ongkirmodel/getkecamatan2')."',
	        			type: 'get',
	        			dataType: 'json',
	        			data: {city: res[0],provinsi},
	        		})
	        		.done(function(data) {
	        			$('#select_kecamatan2').html(data.view);
	        		});
	        		
	        	});
		    	</script>
		    	<script src='".base_url('assets/libs/select2/select2.min.js')."'></script> 
					<script type='text/javascript'>
						var ss = $('.select2').select2({
					    tags: false,
						});
					</script>
      	";
			$return['view'] = $view;
		}
	
		return $return;
	}

	public function getkecamatan()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';
			$provinsi = get('provinsi');
			$view = '<select name="kecamatan" data-provinsi="'.$provinsi.'" class="form-control text-uppercase" id="kecamatan">';
				$view .= '<option value="" selected="" disabled="">PILIH</option>';
				foreach ($this->ongkir->subdistrict(get('city')) as $subdistrict) {
					$view .= '<option value="'.$subdistrict->subdistrict_id.'">'.$subdistrict->subdistrict_name.'</option>';
      	}
      	$view .= '</select>';

      	$view .= "
      		<script>
	      		$('#kecamatan').change(function(event) {
	      			kecamatan = $(this).val();
	      			provinsi = $(this).data('provinsi');
					    var xxhtml = '<select class=form-control ><option> - </option>;</select>';
					    $('#select_kurir').html(xxhtml);
		    			$('#select_service').html(xxhtml);
		    			$('#hasil_ongkir').val('');
					  	$('#nominal_uang').html('');
	        		$.ajax({
	        			url: '".base_url('ongkirmodel/getkurir')."',
	        			type: 'get',
	        			dataType: 'json',
	        			data: {kecamatan,provinsi},
	        		})
	        		.done(function(data) {
	        			$('#select_kurir').html(data.view);
	        		});
	        		
	        	});
		    	</script>
      	";
			$return['view'] = $view;
			$return['post'] = '';
		}
	
		return $return;
	}

	public function getkecamatan2()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';
			$provinsi = get('provinsi');
			$view = '<select name="kecamatan" data-provinsi="'.$provinsi.'" class="form-control text-uppercase" id="kecamatan2">';
				$view .= '<option value="" selected="" disabled="">PILIH</option>';
				foreach ($this->ongkir->subdistrict(get('city')) as $subdistrict) {
					echo "<pre>";
					print_r ($subdistrict);
					echo "</pre>";
					$view .= '<option value="'.$subdistrict->subdistrict_id.'">'.$subdistrict->subdistrict_name.'</option>';
      	}
      	$view .= '</select>';

      	$view .= "
      		<script>
	      		$('#kecamatan2').change(function(event) {
	      			kecamatan = $(this).val();
	      			provinsi = $(this).data('provinsi');
					    var xxhtml = '<select class=form-control ><option> - </option>;</select>';
					    $('#select_kurir2').html(xxhtml);
		    			$('#select_service2').html(xxhtml);
		    			$('#hasil_ongkir').val('');
					  	$('#nominal_uang').html('');
	        		$.ajax({
	        			url: '".base_url('ongkirmodel/getkurir2')."',
	        			type: 'get',
	        			dataType: 'json',
	        			data: {kecamatan,provinsi},
	        		})
	        		.done(function(data) {
	        			$('#select_kurir2').html(data.view);
	        		});
	        		
	        	});
		    	</script>
      	";
			$return['view'] = $view;
			$return['post'] = '';
		}
	
		return $return;
	}

	public function getkurir()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';

			$weight = 0;
			// $thekurir = 'jne:ide:pos'; 
			$thekurir = 'jne:pos'; 

			foreach ($this->cart->contents() as $items){
				$weight += $items['weight'] * $items['qty'];
				if (isset($items['promo'])){
          if ($items['promo'] == 'BUY1GET1'){
          	$weight += $items['weight'] * $items['qty'];
          }
        }
        // cek apakah beli skincare / lain
        if ($items['shipping'] == 'jne'){
        	// $thekurir = 'jne:ide';
        	$thekurir = 'jne';
        }
			}
			$kecamatan = (get('kecamatan'))? get('kecamatan') : userdata()->member_kecamatan;
			$provinsi = get('provinsi');
			
			$view = '<select name="kurir" data-weight="'.$weight.'" data-provinsi="'.$provinsi.'" data-kecamatan="'.$kecamatan.'" class="form-control text-uppercase" id="kurir">';
			$view .= '<option value="" selected="" disabled="">PILIH</option>';
			
			
			//foreach ($array_kurir as $key => $value) {
			$cek_kurir = $this->ongkir->cost($kecamatan, $weight, $thekurir);
			if ($cek_kurir->rajaongkir->status->code == 200){	
				if ($cek_kurir->rajaongkir->results){
					$view .= '<option value="iws">IWS Express</option>';
					foreach ($cek_kurir->rajaongkir->results as $key) {
						$kurir = ($key->code == 'J&T')? 'jnt' : $key->code;
						$namakurir = ($key->code == 'ide')? 'IDExpress' : $key->code;
						$view .= '<option value="'.$kurir.'">'.$namakurir.'</option>';
					}
				}
			}
			//}
			$view .= '</select>';
	      
			$view .= "
				<script>
					$('#kurir').change(function(event) {
        		str = $(this).data('kecamatan');
        		provinsi = $(this).data('provinsi');
        		kurir = $(this).val();
        		weight = $(this).data('weight');
        		var xxhtml = '<select class=form-control><option> - </option>;</select>';
        		$('#hasil_ongkir').val('');
					  $('#nominal_uang').html('');
		    		$('#select_service').html(xxhtml);
        		$.ajax({
        			url: '".base_url('ongkirmodel/getservice')."',
        			type: 'get',
        			dataType: 'json',
        			data: {kurir, tujuan : str, weight,provinsi},
        		})
        		.done(function(data) {
        			$('#select_service').html(data.view);
        		});
        		
        	});
				</script>
			";
			$return['view'] = $view;
		}
	
		return $return;
	}

	public function getkurir2()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';

			$weight = 0;
			// $thekurir = 'jne:ide:pos'; 
			$thekurir = 'jne:pos'; 

			foreach ($this->cart->contents() as $items){
				$weight += $items['weight'] * $items['qty'];
				if (isset($items['promo'])){
          if ($items['promo'] == 'BUY1GET1'){
          	$weight += $items['weight'] * $items['qty'];
          }
        }
        // cek apakah beli skincare / lain
        if ($items['shipping'] == 'jne'){
        	// $thekurir = 'jne:ide';
        	$thekurir = 'jne';
        }
			}
			$kecamatan = (get('kecamatan'))? get('kecamatan') : userdata()->member_kecamatan;
			$provinsi = get('provinsi');
			
			$view = '<select name="kurir" data-weight="'.$weight.'" data-provinsi="'.$provinsi.'" data-kecamatan="'.$kecamatan.'" class="form-control text-uppercase" id="kurir2">';
			$view .= '<option value="" selected="" disabled="">PILIH</option>';
			
			
			//foreach ($array_kurir as $key => $value) {
			$cek_kurir = $this->ongkir->cost($kecamatan, $weight, $thekurir);
			if ($cek_kurir->rajaongkir->status->code == 200){	
				if ($cek_kurir->rajaongkir->results){
					$view .= '<option value="iws">IWS Express</option>';
					foreach ($cek_kurir->rajaongkir->results as $key) {
						$kurir = ($key->code == 'J&T')? 'jnt' : $key->code;
						$namakurir = ($key->code == 'ide')? 'IDExpress' : $key->code;
						$view .= '<option value="'.$kurir.'">'.$namakurir.'</option>';
					}
				}
			}
			//}
			$view .= '</select>';
	      
			$view .= "
				<script>
					$('#kurir2').change(function(event) {
        		str = $(this).data('kecamatan');
        		provinsi = $(this).data('provinsi');
        		kurir = $(this).val();
        		weight = $(this).data('weight');
        		var xxhtml = '<select class=form-control><option> - </option>;</select>';
        		$('#hasil_ongkir').val('');
					  $('#nominal_uang').html('');
		    		$('#select_service2').html(xxhtml);
        		$.ajax({
        			url: '".base_url('ongkirmodel/getservice2')."',
        			type: 'get',
        			dataType: 'json',
        			data: {kurir, tujuan : str, weight,provinsi},
        		})
        		.done(function(data) {
        			$('#select_service2').html(data.view);
        		});
        		
        	});
				</script>
			";
			$return['view'] = $view;
		}
	
		return $return;
	}

	public function getservice()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';

			$weight = get('weight');

			$view = '';
			$view .= '<select name="service" class="form-control text-uppercase" required="" id="service">';
			$view .= '<option value="" selected="" disabled="">PILIH</option>';
			if (get('kurir') == 'iws'){
				$this->db->where('expedisi_provinsi', get('provinsi'));
				$get_exp = $this->db->get('master_expedisi')->row();
				$ongkos = ceil($get_exp->expedisi_cost*get('weight')/1000);
				if ($ongkos < 6000){
					$ongkos = 6000;
				}
				$view .= '<option value="EXPRESS-'.$ongkos.'">'.$get_exp->expedisi_day.' Hari Kerja - '.uang($ongkos).'</option>';
			}else if (get('kurir') == 'jne'){ 
				$get_exp = $this->jnemodel->cek_ongkir(get('tujuan'), $weight);
				foreach (json_decode($get_exp) as $servis){
					if ($servis->service_display != 'OKE'){
						$view .= '<option value="'.$servis->service_display.'-'.$servis->price.'">'.$servis->etd_from.'-'.$servis->etd_thru.' Hari Kerja - '.uang($servis->price).'</option>';
					}
				}
			}else{
				foreach ($this->ongkir->cost(get('tujuan'), $weight, get('kurir'))->rajaongkir->results[0]->costs as $cost) {
					$hari = ($cost->cost[0]->etd)? $cost->cost[0]->etd : '3-5 ';
					$view .= '<option value="'.$cost->service.'-'.$cost->cost[0]->value.'">'.$hari.' Hari Kerja - '.uang($cost->cost[0]->value).'</option>';
      	}
      }
      	$view .= '</select>';

      	$view .= "
      		<script>
	      		$('#service').change(function(event) {
	      			str = $(this).val();
	      			res = str.split('-');
	      			$('#hasil_ongkir').val(res[1]);
	      			var xxhtml = uang($('#hasil_ongkir').val()*1);
					    $('#ongkirnya').show();
					    $('#nominal_uang').html(xxhtml);
			    	});
		    	</script>
      	";
      }

		$return['view'] = $view;
	
		return $return;
	}

	public function getservice2()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';

			$weight = get('weight');

			$view = '';
			$view .= '<select name="service" class="form-control text-uppercase" required="" id="service2">';
			$view .= '<option value="" selected="" disabled="">PILIH</option>';
			if (get('kurir') == 'iws'){
				$this->db->where('expedisi_provinsi', get('provinsi'));
				$get_exp = $this->db->get('master_expedisi')->row();
				$ongkos = ceil($get_exp->expedisi_cost*get('weight')/1000);
				if ($ongkos < 6000){
					$ongkos = 6000;
				}
				$view .= '<option value="EXPRESS-'.$ongkos.'">'.$get_exp->expedisi_day.' Hari Kerja - '.uang($ongkos).'</option>';
			}else if (get('kurir') == 'jne'){ 
				$get_exp = $this->jnemodel->cek_ongkir(get('tujuan'), $weight);
				foreach (json_decode($get_exp) as $servis){
					if ($servis->service_display != 'OKE'){
						$view .= '<option value="'.$servis->service_display.'-'.$servis->price.'">'.$servis->etd_from.'-'.$servis->etd_thru.' Hari Kerja - '.uang($servis->price).'</option>';
					}
				}
			}else{
				foreach ($this->ongkir->cost(get('tujuan'), $weight, get('kurir'))->rajaongkir->results[0]->costs as $cost) {
					$hari = ($cost->cost[0]->etd)? $cost->cost[0]->etd : '3-5 ';
					$view .= '<option value="'.$cost->service.'-'.$cost->cost[0]->value.'">'.$hari.' Hari Kerja - '.uang($cost->cost[0]->value).'</option>';
      	}
      }
      	$view .= '</select>';

      	$view .= "
      		<script>
	      		$('#service2').change(function(event) {
	      			str = $(this).val();
	      			res = str.split('-');
	      			$('#hasil_ongkir').val(res[1]);
	      			var xxhtml = uang($('#hasil_ongkir').val()*1);
					    $('#ongkirnya').show();
					    $('#nominal_uang').html(xxhtml);
			    	});
		    	</script>
      	";
      }

		$return['view'] = $view;
	
		return $return;
	}

	public function getcity($provinsi='')
	{
		$this->db->where('city_provinceid', get('id'));
		$get_kota = $this->db->get('master_city');
		$kotas = [];
		$no = 0;
		foreach ($get_kota->result() as $kota) {
			$kotas[$no]['value'] = $kota->city_id;
			$kotas[$no]['text'] = $kota->city_type.' '.$kota->city_name;
			$no++;
		}
		return $kotas;
	}

	public function getdistrict($kota='')
	{
		$this->db->where('subdistrict_cityid', get('id'));
		$get_kota = $this->db->get('master_subdistrict');
		$kotas = [];
		$no = 0;
		foreach ($get_kota->result() as $kota) {
			$kotas[$no]['value'] = $kota->subdistrict_id;
			$kotas[$no]['text'] = $kota->subdistrict_name;
			$no++;
		}
		return $kotas;
	}

}

/* End of file  */
/* Location: ./application/models/ */
