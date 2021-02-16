<div id="section-to-print">
	<!-- <button class="btn btn-success hidden_button" id="cetak_dong">CETAK</button> -->
	<?php 
		$sale_id = get('id');


		// update ke cetak resi
		$this->db->where('sale_id', get('id'));
		if (get('mode_ambil') != 'ambil'){
			$object['sale_statuskurir'] = 'resi';
		}else{
			$object['sale_statuskurir'] = 'sukses';
		}
		$this->db->update('master_sale', $object);

			// $no_pengambilan didapat dari controller
		
	?>
	
	<?php
		$this->load->view('admin/modal/surat_jalan', ['id_pengambilan' => $no_pengambilan, 'hidden_button' => 'true'], FALSE);
	?>
	<div style="page-break-before:always;">
	<?php
		$this->load->view('admin/modal/pengambilan', ['id_pengambilan' => $no_pengambilan, 'hidden_button' => 'true'], FALSE);
	?>
	</div>
	<?php if (get('mode_ambil') != 'ambil'){ ?>
	<!-- <div style="page-break-before:always;"> -->
		<?php
			// $this->load->view('admin/modal/stiker_kirim', ['sale_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
		
		?>
			<br>
			<br>
		<?php
			//$this->load->view('admin/modal/stiker_kirim', ['sale_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
		?>
		<br>
		<br>
		<?php
			//$this->load->view('admin/modal/stiker_kirim', ['sale_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
		?>
	<!-- </div> -->
	<?php } ?>
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {
		printElem('section-to-print', 'Cetak Pengambilan');	

		location.reload();
	});
</script>




