<div id="section-to-print">
	<?php 
		$order_id = get('id');
		$cetak = true;
		$notis = false;
		$resi = '';
		// update ke cetak resi
		$this->db->where('order_id', get('id'));
		$object['order_status'] = 'resi';

		$this->db->where('order_id', $order_id);
		$order = $this->db->get('sc_order')->row();
		if ((strtolower(json_decode($order->order_kurir)->kirim_kurir) == 'jne')){
			$JNE = json_decode($this->jnemodel->create_resi2($order_id));
			if ($JNE->status_resi){
				$cetak = true;
				$object['order_resi'] = $JNE->order_resi;
        $object['order_status'] = 'proses';
        $resi = $JNE->order_resi;
      }else{
				// $cetak = false;
				// BY PASSS
        $object['order_status'] = 'resi';
				$cetak = true;
				$notis = true;
			}
		}else if ($order->order_realkurir != ''){
			if (strtolower(json_decode($order->order_realkurir)->kirim_kurir) == 'jne'){
				$JNE = json_decode($this->jnemodel->create_resi2($order_id));
				if ($JNE->status_resi){
					$cetak = true;
					$object['order_resi'] = $JNE->order_resi;
          $object['order_status'] = 'proses';
          $resi = $JNE->order_resi;
				}else{
					// $cetak = false;
					// BY PASSS
          $object['order_status'] = 'resi';
					$cetak = true;
					$notis = true;
				}
			}
		}else{
			$object['order_status'] = 'resi';
			$notis = true;
		}
		

		if ($notis){
			echo 'Mohon Masukkan Resi secara manual, karena Resi tidak terbentuk secara otomatis oleh SYSTEM';
		}
		?>

		<div id="section-to-print">
		<?php
	if ($cetak){
		$this->db->where('order_id', get('id'));
		$this->db->update('sc_order', $object);
	if (get('mode_ambil') != 'ambil'){ 
		$this->load->view('admin/modal/stiker_kirim_sc', ['order_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
		echo '<br><br>';
		$this->load->view('admin/modal/stiker_kirim_sc', ['order_id' => get('id'), 'ambil_id' => $no_pengambilan], FALSE);
	} ?>		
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