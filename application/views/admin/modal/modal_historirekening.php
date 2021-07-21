<?php 
	$userdata = userdata(['secure_id' => get('id')]);
?>
Nama Member : <?=$userdata->member_nama?> <br>
PIN : <?=$userdata->secure_username?> <br>
<table id="data_table" class="display" style="width:100%;" border="1">
  <thead>
    <tr style="text-align: center;"> 
      <th width="5%" rowspan="2">NO.</th>
      <th width="5%" rowspan="2">STATUS</th>
      <th width="10%" rowspan="2">TANGGAL</th>
      <th colspan="3">DATA LAMA</th>
      <th colspan="3">DATA BARU</th>
    </tr>
    <tr style="text-align: center;">
    	<th width="15%">BANK</th>
      <th width="15%">NAMA</th> 
      <th width="15%">NOMER</th>
      <th width="15%">BANK</th>
      <th width="15%">NAMA</th> 
      <th width="15%">NOMER</th>
    </tr>
  </thead>

  <?php 
  	$this->db->where('rekening_status != ', 'validasi');
  	$this->db->order_by('rekening_id', 'desc');
  	$this->db->join('master_bank', 'bank_id = rekening_bank', 'left');
  	$this->db->where('rekening_userid', get('id'));
  	$data = $this->db->get('master_rekening');
  	$no = 1;
  	foreach ($data->result() as $rek) {
  		$bank_old = '';
  		if (($rek->rekening_bank_old != '') || ($rek->rekening_bank_old > 0)){
  			$bank_old = $this->db->get_where('master_bank', ['bank_id' => $rek->rekening_bank_old])->row()->bank_nama;
  		}
  		echo '<tr>';
  		echo '<td>'.$no++.'</td>';
  		echo '<td>'.$rek->rekening_status.'</td>';
  		echo '<td>'.date('d F Y', strtotime($rek->rekening_created)).'</td>';
  		echo '<td>'.$bank_old.'</td>';
  		echo '<td>'.$rek->rekening_name_old.'</td>';
  		echo '<td>'.$rek->rekening_nomer_old.'</td>';
  		echo '<td>'.$rek->bank_nama.'</td>';
  		echo '<td>'.$rek->rekening_name.'</td>';
  		echo '<td>'.$rek->rekening_nomer.'</td>';
  		echo '</tr>';
  	}
  ?>
</table>