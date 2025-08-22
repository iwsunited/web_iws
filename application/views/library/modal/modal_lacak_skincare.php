<style type="text/css">
	.skincre{
		font-size: 0.7rem;
	}
</style>
<?php 
	$shop = $this->db->get_where('sc_order', ['order_id' => get('id')])->row();

	$track = null;
	$traking_jne = false;
	$traking_lain = false;
	$status = false;
	$desc = '';
	$pilihan_kurir = '';
	$kurir = json_decode($shop->order_kurir);
	if ($shop->order_realkurir != ''){
		if (json_decode($shop->order_realkurir)->kirim_kurir == 'jne'){
			$traking_jne = true;
		}else{
			$traking_lain = true;
			$pilihan_kurir = json_decode($shop->order_realkurir)->kirim_kurir;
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
		$lacak = $this->jnemodel->lacak($shop->order_resi);
		$desc = 'Saat ini status tidak tersedia. Harap coba lagi nanti.';
		$status = (isset($lacak->cnote->cnote_no))? true : false;
		if ($status){
			$track = array_reverse($lacak->history, true);
		}
	}
	if ($traking_lain){
		$lacak = $this->ongkir->lacak($shop->order_resi,$pilihan_kurir);
		$desc = $lacak->rajaongkir->status->description;
		$status = ($lacak->rajaongkir->status->code == 200)? true :false;
		if ($status){
			$manifests = $lacak->rajaongkir->result->manifest;
		}
	}
?>

<h6>Kurir : <?=strtoupper($kurir->kirim_kurir)?> - <?=$kurir->kirim_service?></h6>
<h6>No Resi : <?=$shop->order_resi?></h6>
<?php 
	
	if (!$status){
		echo '<br><br><br><h5 class="text-center">';
		echo $desc;
		echo '</h5>';
	}else{
?>
<div class="table-responsive skincre">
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