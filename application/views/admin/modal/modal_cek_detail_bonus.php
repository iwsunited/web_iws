<?php 
	$this->db->where('bonus_id', get('data'));
	$get = $this->db->get('master_bonus')->row();

?>
<table class="table table-inverse">
	<thead>
		<tr>
			<th>No</th>
			<th>Nama</th>
			<th>Tanggal</th>
			<th>Nominal</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			$total = 0;
			$no = 1;
			foreach (json_decode($get->bonus_affiliate) as $key => $value) {
				$get2 = $this->db->get_where('tb_bonus', ['no' => $value])->row();
				$total +=$get2->cash; 
		?>
			<tr>
				<td><?=$no++?></td>
				<td><?=$get2->nama?></td>
				<td><?=date('d F Y', strtotime($get2->tgl))?></td>
				<td><?=uang($get2->cash)?></td>
			</tr>
	<?php } ?>
	</tbody>
	<tfoot>
		<tr>
			<td colspan="3" class="text-right">Total</td>
			<td><?=uang($total)?></td>
		</tr>
	</tfoot>
</table>