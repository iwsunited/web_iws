<div id="section-to-print">
	<!-- <button class="btn btn-success hidden_button" id="cetak_dong">CETAK</button> -->
	<?php 
		$sale_id = get('id');
		$cetak = true;
		$notis = false;
		$resi = '';
		// update ke cetak resi
		$this->db->where('sale_id', get('id'));
		$object['sale_statuskurir'] = 'resi';
		if (get('mode_ambil') != 'ambil'){
			$this->db->where('sale_id', $sale_id);
			$sale = $this->db->get('master_sale')->row();
			if ((strtolower(json_decode($sale->sale_datapengiriman)->kirim_kurir) == 'jne')){
				$JNE = json_decode($this->jnemodel->create_resi($sale_id));
				if ($JNE->status_resi){
					$cetak = true;
					$object['sale_resi'] = $JNE->sale_resi;
          $object['sale_statuskurir'] = 'on_transit';
          $resi = $JNE->sale_resi;
        }else{
					// $cetak = false;
					// BY PASSS
	        $object['sale_statuskurir'] = 'resi';
					$cetak = true;
					$notis = true;
				}
			}else if ($sale->sale_realkurir != ''){
				if (strtolower(json_decode($sale->sale_realkurir)->kirim_kurir) == 'jne'){
					$JNE = json_decode($this->jnemodel->create_resi($sale_id));
					if ($JNE->status_resi){
						$cetak = true;
						$object['sale_resi'] = $JNE->sale_resi;
	          $object['sale_statuskurir'] = 'on_transit';
	          $resi = $JNE->sale_resi;
					}else{
						// $cetak = false;
						// BY PASSS
	          $object['sale_statuskurir'] = 'resi';
						$cetak = true;
						$notis = true;
					}
				}
			}else{
				$object['sale_statuskurir'] = 'resi';
				$notis = true;
			}
		}else{
			$object['sale_statuskurir'] = 'sukses';

			// update member sudah dapat produk
			$this->db->where('sale_id', get('id'));
			$sale = $this->db->get('master_sale')->row();
			if ($sale->sale_type == 'Aktivasi'){
				foreach (json_decode($sale->sale_datapembelian) as $items) {
					$oke['secure_produk'] = $items->id;
					$this->db->where('secure_member_id', $sale->sale_secureid);
					$this->db->update('master_secure', $oke);
				}
			}
		}
		if ($notis){
			echo 'Mohon Masukkan Resi secara manual, karena Resi tidak terbentuk secara otomatis oleh SYSTEM';
		}
		?>

		<div id="section-to-print">
		<?php
	if ($cetak){
		$this->db->where('sale_id', get('id'));
		$this->db->update('master_sale', $object);
	if (get('mode_ambil') != 'ambil'){ 
		$this->load->view('admin/modal/stiker_kirim', ['sale_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
		echo '<br><br>';
		$this->load->view('admin/modal/stiker_kirim', ['sale_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
	} ?>
	<div style="page-break-before:always;">
		<?php
			$this->load->view('admin/modal/surat_jalan', ['id_pengambilan' => $no_pengambilan, 'hidden_button' => 'true'], FALSE);
			$this->load->view('admin/modal/pengambilan', ['id_pengambilan' => $no_pengambilan, 'hidden_button' => 'true'], FALSE);
		?>
	</div>
	<div style="page-break-before:always;">
		<?php
			$this->load->view('admin/modal/surat_jalan', ['id_pengambilan' => $no_pengambilan, 'hidden_button' => 'true'], FALSE);
			$this->load->view('admin/modal/pengambilan', ['id_pengambilan' => $no_pengambilan, 'hidden_button' => 'true'], FALSE);
		?>
	</div>			
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {
		printElem('section-to-print', 'Cetak Pengambilan');	

		location.reload();
	});
</script>
<?php }else{ 
	$array_text = ['MAAF ANDA KURANG BERUNTUNG','GAGAL MENDAPATKAN NOMER RESI', 'SEMANGAT QAQA', 'GANBATEEEEE', 'KAMU BISAAA YUKKKK...', 'COBA LAGIIIII...','MUNGKIN KAMU LELAHH'];
		echo $array_text[rand(0,6)];
		echo ', KLICK CETAK LAGI!';} ?>