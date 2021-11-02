<?php 
	$shop = $this->db->get_where('master_sale', ['sale_id' => get('id')])->row();

	$track = null;
	$traking_jne = false;
	$traking_lain = false;
	$status = false;
	$desc = '';
	$pilihan_kurir = '';
	$kurir = json_decode($shop->sale_datapengiriman);
	if ($shop->sale_realkurir != ''){
		if (json_decode($shop->sale_realkurir)->kirim_kurir == 'jne'){
			$traking_jne = true;
		}else{
			$traking_lain = true;
			$pilihan_kurir = json_decode($shop->sale_realkurir)->kirim_kurir;
		}
	}else{
		if ($kurir->kirim_kurir == 'jne'){
			$traking_jne = true;
		}else{
			$traking_lain = true;
			$pilihan_kurir = $kurir->kirim_kurir;
		}
	}
	if ($traking_jne){
		$lacak = $this->jnemodel->lacak($shop->sale_resi);
		$desc = 'Invalid waybill. Resi yang Anda masukkan salah atau belum terdaftar.';
		$status = (isset($lacak->cnote->cnote_no))? true : false;
		if ($status){
			$track = array_reverse($lacak->history, true);
		}
	}
	if ($traking_lain){
		$lacak = $this->ongkir->lacak($shop->sale_resi,$pilihan_kurir);
		$desc = $lacak->rajaongkir->status->description;
		$status = ($lacak->rajaongkir->status->code == 200)? true :false;
		if ($status){
			$manifests = array_reverse($lacak->rajaongkir->result->manifest, true);
		}
	}
?>

<h4>Kurir : <?=strtoupper($kurir->kirim_kurir)?> - <?=$kurir->kirim_service?></h4>
<h4>No Resi : <?=$shop->sale_resi?></h4> 
<?php 
	
	if (!$status){
		echo '<h4 class="text-center">';
		echo $desc;
		echo '</h4>';
	}else{
?>
<div class="table-responsive">
	<table class="table table-hover">
		<thead>
			<tr>
				<th>No</th>
				<th>Status</th>
				<th>Tanggal</th>
				<th>Kota</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$no = 1;
				if (is_null($track)){
					foreach ($manifests as $manifest) {
						?>
						<tr>
							<td><?=$no++?></td>
							<td><?=$manifest->manifest_description?></td>
							<td><?=$manifest->manifest_date.' '.$manifest->manifest_time?></td>
							<td><?=$manifest->city_name?></td>
						</tr>
						<?php
					}
				}else{
					foreach ($track as $manifest) {
						?>
						<tr>
							<td><?=$no++?></td>
							<td><?=$manifest->desc?></td>
							<td><?=$manifest->date?></td>
							<td><?=$manifest->code?></td>
						</tr>
						<?php
					}
				}
			?>
		</tbody>
	</table>
</div>
<?php } ?>