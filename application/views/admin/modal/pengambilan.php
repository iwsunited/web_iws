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
<div class="row">
	<div class="btn-group pull-right">
		<button type="button" class="btn btn-success" style="<?=$hidden?>" onclick="printElem('printElem', 'Cetak Pengambilan')"><i class="fa fa-print"></i> Print</button>
		<button type="button" class="btn btn-success" style="<?=$hidden?>" onclick="fnExcelReport('tablePengambil', 'extra')"><i class="fa fa-file-excel-o"></i> Excel</button>
	</div>
	<div id="printElem" style="width: 100%">
		<table class="table" id='extra' style="border: none">
			<tr>
				<td style="border: none">No Pengambilan</td>
				<td style="border: none">: NO-BASTP-<?=bastp($id_ambil)?></td>

				<td style="border: none" width="40%">&nbsp;</td>
				<td style="border: none" width="10%">&nbsp;</td>
			</tr>
			<tr>
				<td style="border: none">Nama</td>
				<td style="border: none">: <?=$nama_pengambil = $userdata_pengambil->member_nama?></td>

				<td style="border: none" width="40%">&nbsp;</td>
				<td style="border: none" width="10%">&nbsp;</td>
			</tr>
			<tr>
				<td style="border: none">PIN Member</td>
				<td style="border: none">: <?=$userdata_pengambil->secure_username?></td>

				<td style="border: none" width="40%">&nbsp;</td>
				<td style="border: none" width="10%">&nbsp;</td>
			</tr>
			<tr>
				<td style="border: none">Tanggal Pengambilan</td>
				<td style="border: none">: <?=$get_new->row()->take_date?></td>

				<td style="border: none; text-align: right;">Jumlah Produk </td>
				<td style="border: none; text-align: right;">: <?php echo $get_new->num_rows() ?></td>
			</tr>
		</table>

		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
	    <table class="table" id='extra' border="1" cellpadding="0" style="margin-top: 3rem; width: 100%" cellspacing="0" width="100%">
	      <thead>
	        <tr style="font-size: 14px; font-weight: bold">
	          <th width="5%"  style="text-align: center">NO.</th>
	          <th width="10%" style="text-align: center">PIN</th>
	          <th width="25%" style="text-align: center">PRODUK</th>
	          <th width="25%" style="text-align: center">SERIAL PRODUK</th>
	          <th width="25%" style="text-align: center">TANGGAL POSTING</th>
	          
	        </tr>
	      </thead>
	      <tbody class="loadMore">
	      	<?php 
	      	$no = 1;
	      		$this->db->where('take_no', $id_ambil);
	      		$this->db->join('master_pin', 'take_for = pin_id', 'left');
	      		$this->db->join('master_secure', 'secure_username = take_for', 'left');
	      		$this->db->join('master_produk', 'produk_id = take_produk', 'left');
	      		$get = $this->db->get('master_take');

	      		foreach ($get->result() as $take) {
	      			?>
	      				<tr id="take<?=$take->take_id?>" style="font-size: 13px">
	      					<td style="text-align: center"><?= $no++ ?></td>
	      					<td style="padding-left: 5px;"><?= $take->take_for ?></td>
	      					<td style="padding-left: 5px;"><?= $take->produk_name ?></td>
	      					<td style="padding-left: 5px;"><?= $take->take_serial ?></td>
	      					<td style="padding-left: 5px;"><?= date('d F Y', strtotime($take->secure_created)) ?></td>
	      				</tr>
	      			<?php
	      		}
	      	?>
	      </tbody>
	    </table>
	    <div style="width: 100%">
	    	<p>
	    		Barang yang sudah diterima tidak dapat dikembalikan.<br>
	    		Barang yang telah diterima / diperiksa tidak dapat dikembalikan kecuali jika ada perjanjian, <br>
	    		sebelumnya dan di cantumkan secara tertulis pada tanda penerimaan ini.<br>
	    		Keterangan Perjanjian : <br>
	    		<hr><br>
	    		<hr><br>

	    		<table width="100%">
	    			<tr style="text-align: center">
	    				<td><br>Mengetahui, <br><br><br><br></td>
	    				<td>Kediri, <?php echo date('d-m-Y') ?><br>Telah diserahkan kepada, <br><br><br><br></td>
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
		</div>
	</div>
</div>

<div class="row">
	<div class="btn-group pull-right">
		<button type="button" class="btn btn-success" style="<?=$hidden?>" onclick="printElem('printElem', 'Cetak Pengambilan')"><i class="fa fa-print"></i> Print</button>
		<button type="button" class="btn btn-success" style="<?=$hidden?>" onclick="fnExcelReport('tablePengambil', 'extra')"><i class="fa fa-file-excel-o"></i> Excel</button>
	</div>
	<div id="printElem" style="width: 100%">
		<table class="table" id='extra' style="border: none">
			<tr>
				<td style="border: none">No Pengambilan</td>
				<td style="border: none">: NO-BASTP-<?=bastp($id_ambil)?></td>

				<td style="border: none" width="40%">&nbsp;</td>
				<td style="border: none" width="10%">&nbsp;</td>
			</tr>
			<tr>
				<td style="border: none">Nama</td>
				<td style="border: none">: <?=$nama_pengambil = $userdata_pengambil->member_nama?></td>

				<td style="border: none" width="40%">&nbsp;</td>
				<td style="border: none" width="10%">&nbsp;</td>
			</tr>
			<tr>
				<td style="border: none">PIN Member</td>
				<td style="border: none">: <?=$userdata_pengambil->secure_username?></td>

				<td style="border: none" width="40%">&nbsp;</td>
				<td style="border: none" width="10%">&nbsp;</td>
			</tr>
			<tr>
				<td style="border: none">Tanggal Pengambilan</td>
				<td style="border: none">: <?=$get_new->row()->take_date?></td>

				<td style="border: none; text-align: right;">Jumlah Produk </td>
				<td style="border: none; text-align: right;">: <?php echo $get_new->num_rows() ?></td>
			</tr>
		</table>

		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
	    <table class="table" id='extra' border="1" cellpadding="0" style="margin-top: 3rem; width: 100%" cellspacing="0" width="100%">
	      <thead>
	        <tr style="font-size: 14px; font-weight: bold">
	          <th width="5%"  style="text-align: center">NO.</th>
	          <th width="10%" style="text-align: center">PIN</th>
	          <th width="25%" style="text-align: center">PRODUK</th>
	          <th width="25%" style="text-align: center">SERIAL PRODUK</th>
	          <th width="25%" style="text-align: center">TANGGAL POSTING</th>
	          
	        </tr>
	      </thead>
	      <tbody class="loadMore">
	      	<?php 
	      	$no = 1;
	      		$this->db->where('take_no', $id_ambil);
	      		$this->db->join('master_pin', 'take_for = pin_id', 'left');
	      		$this->db->join('master_secure', 'secure_username = take_for', 'left');
	      		$this->db->join('master_produk', 'produk_id = take_produk', 'left');
	      		$get = $this->db->get('master_take');

	      		foreach ($get->result() as $take) {
	      			?>
	      				<tr id="take<?=$take->take_id?>" style="font-size: 13px">
	      					<td style="text-align: center"><?= $no++ ?></td>
	      					<td style="padding-left: 5px;"><?= $take->take_for ?></td>
	      					<td style="padding-left: 5px;"><?= $take->produk_name ?></td>
	      					<td style="padding-left: 5px;"><?= $take->take_serial ?></td>
	      					<td style="padding-left: 5px;"><?= date('d F Y', strtotime($take->secure_created)) ?></td>
	      				</tr>
	      			<?php
	      		}
	      	?>
	      </tbody>
	    </table>
	    <div style="width: 100%">
	    	<p>
	    		Barang yang sudah diterima tidak dapat dikembalikan.<br>
	    		Barang yang telah diterima / diperiksa tidak dapat dikembalikan kecuali jika ada perjanjian, <br>
	    		sebelumnya dan di cantumkan secara tertulis pada tanda penerimaan ini.<br>
	    		Keterangan Perjanjian : <br>
	    		<hr><br>
	    		<hr><br>

	    		<table width="100%">
	    			<tr style="text-align: center">
	    				<td><br>Mengetahui, <br><br><br><br></td>
	    				<td>Kediri, <?php echo date('d-m-Y') ?><br>Telah diserahkan kepada, <br><br><br><br></td>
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
		</div>
	</div>
</div>


<script type="text/javascript">
	$('.delete').click(function(event) {
		delID = $(this).data('id');
		$('body').loading();
		Swal.fire({
      title: 'Hapus Data',
      text: "Data akan dihapus dari server",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Hapus'
    }).then((result) => {
      if (result.value) {
    		$.ajax({
    			url: '<?=base_url('administrator/apis/adminmodel/delete_node_pengambilan')?>',
    			type: 'get',
    			dataType: 'json',
    			data: {delID},
    		})
    		.done(function() {
    			Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Data Terhapus',
            showConfirmButton: false,
            timer: 1500
          });
          $("#take"+delID).remove();
    		})
    		.always(function() {
    			$('body').loading('stop');
    		});
			}
		})
	});
</script>
