<?php 
	$shop = $this->db->get_where('master_sale', ['sale_id' => get('id')])->row();

	$kurir = json_decode($shop->sale_datapengiriman);
?>

<h4>Kurir : <?=strtoupper($kurir->kirim_kurir)?> - <?=$kurir->kirim_service?></h4>
<h4>No Resi : <?=$shop->sale_resi?></h4> 
<?php 
	$lacak = $this->ongkir->lacak($shop->sale_resi,$kurir->kirim_kurir);
	
	if ($lacak->rajaongkir->status->code != 200){
		if ($kurir->kirim_kurir == 'jne'){
			echo '<h4 class="text-center">Maaf, pelacakan kurir JNE sedang dalam tahap perbaikan</h4>';

		}else{
			echo '<h4 class="text-center">';
			echo $lacak->rajaongkir->status->description;
			echo '</h4>';
		}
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
				foreach ($lacak->rajaongkir->result->manifest as $manifest) {
					?>
					<tr>
						<td><?=$no++?></td>
						<td><?=$manifest->manifest_description?></td>
						<td><?=$manifest->manifest_date.' '.$manifest->manifest_time?></td>
						<td><?=$manifest->city_name?></td>
					</tr>
					<?php
				}
			?>
		</tbody>
	</table>
</div>
<?php } ?>