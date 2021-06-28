<?php
	$id_ambil = (isset($id_pengambilan))? $id_pengambilan : $this->input->get('id');
	$hidden = '';
	if (isset($hidden_button)){
		$hidden = 'display:none;';
	}
	$this->db->where('take_no', $id_ambil);
	$get_new = $this->db->get('master_take');
	// $useradmin = ($get_new->row()->take_admin)?
	// 	karyawandata(['karyawan_id' => $get_new->row()->take_admin])->karyawan_nama :
	// 	karyawandata()->karyawan_nama;

	$karyawan = karyawandata(['karyawan_id' => $this->session->userdata('member_id')])->karyawan_nama;
	$useradmin = ($karyawan == 'Luki')? 'Hendro Prastiyo' : $karyawan;
	
	$userdata_pengambil = userdata(['secure_username' => $get_new->row()->take_from]);
?>
<div class="btn-group pull-right">
	<button type="button" class="btn btn-success" style="<?=$hidden?>" onclick="printElem('printElem', 'Cetak Surat Jalan')"><i class="fa fa-print"></i> Print</button>
</div>
<div id="printElem">
	<center><h2>SURAT JALAN</h2></center>
	<br> <br>

	PENGAMBILAN : NO-BASTP-<?=bastp($id_ambil)?> <br>
	<br>

	<table class="table" id='extra' border="1" cellpadding="0" cellspacing="0" width="100%">
	<thead>
		<tr style="font-weight: bold; font-size: 14px">
			<td width="10%" style="text-align: center;">NO</td>
			<td width="70%" style="text-align: center;">NAMA BARANG</td>
			<td width="20%" style="text-align: center;">JUMLAH</td>
		</tr>
	</thead>
	<tbody>
		<?php 
			$this->db->where('take_no', $id_ambil);
			$this->db->group_by('take_produk');
			$this->db->select('COUNT(take_produk) as jumlah, produk_name', FALSE);
			$this->db->join('master_produk', 'produk_id = take_produk', 'left');
			$get = $this->db->get('master_take');
			$no = 1;	
			foreach ($get->result() as $take) {
				echo '<tr style="font-size: 12px">';
					echo '<td style="text-align:center">'.$no++.'</td>';
					echo '<td style="padding-left:5px">'.$take->produk_name.'</td>';
					echo '<td style="padding-left:5px">'.$take->jumlah.'</td>';
				echo '</tr>';
			}
		?>
		<tr></tr>
	</tbody>	
	</table>
	<p>
		Barang yang sudah diterima tidak dapat dikembalikan.<br>
		Barang yang telah diterima / diperiksa tidak dapat dikembalikan kecuali jika ada perjanjian, <br>
		sebelumnya dan di cantumkan secara tertulis pada tanda penerimaan ini.<br>
		Keterangan Perjanjian : <br><br>
		_______________________________________________________________________________________________<br>
		_______________________________________________________________________________________________<br>
		_______________________________________________________________________________________________<br>
		_______________________________________________________________________________________________<br>
		<br>

		<table width="100%">
			<tr style="text-align: center">
				<td><br>Mengetahui, <br><br><br><br><br></td>
				<td>Kediri, <?php echo date('d-m-Y') ?><br>Telah diserahkan kepada, <br><br><br><br><br></td>
			</tr>
			<tr>
				<td colspan="2"></td>
			</tr>
			<tr style="text-align: center">
				<td><hr width="120px"><?=$useradmin?></td>
				<td><hr width="120px"><?=$userdata_pengambil->member_nama?></td>
			</tr>
		</table>
	</p>
</div>

