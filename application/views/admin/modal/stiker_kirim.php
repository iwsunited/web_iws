<?php 
	$this->db->where('sale_id', $sale_id);
	$shop = $this->db->get('master_sale')->row();
	$this->db->where('take_no', $ambil_id);
	$take = $this->db->get('master_take');
	$datamember = json_decode($shop->sale_datamember);
	$datasecure = $this->db->get_where('master_secure',['secure_id' => $shop->sale_secureid])->row();
	$datapengiriman = json_decode($shop->sale_datapengiriman);
?>

<style type="text/css">	
	#stiker table {
		font-size: 13px !important;
	}
	table tr td:first-child{
		font-weight: bold;
	}

	table tr{
		vertical-align: top;
	}
</style>
	<div id="stiker">
		<table style="border : 10px double #ebebeb; width: 500px; padding: 10px">
			<tr valign="middle">
				<th><img width="200px" src="<?=base_url('assets/img/logo.png')?>"></th>
				<th><img style="width: 150px;" src="https://mobiledemand-barcode.azurewebsites.net/barcode/image?content=<?=$shop->sale_orderid?>&size=60&symbology=CODE_128&format=png&text=true">
				</th>
			</tr>
			<tr>
				<td colspan="2"><hr></td>
			</tr>
			<tr valign="top">
				<td>
					<table>
						<tr>
							<td>Penerima</td>
							<td>: <?=$datamember->member_name?></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>: +62<?=$datamember->member_telf?> <br>: <?=$datamember->member_alamat?> <br>: <?=$datamember->member_pos?></td>
						</tr>
						<tr>
							<td>Email</td>
							<td>: <?=$datamember->member_email?></td>
						</tr>
						<tr>
							<td>Kurir</td>
							<td>: <?=strtoupper($datapengiriman->kirim_kurir).' - '.$datapengiriman->kirim_service?></td>
						</tr>
					</table>
				</td>
				<td>
					<table>
						<tr>
							<td>Pengirim</td>
							<td>: <?=$datasecure->secure_username?></td>
						</tr>
						<tr>
							<td>Asal</td>
							<td>: Kediri</td>
						</tr>
						<tr>
							<td>Tujuan</td>
							<td>: <?=$this->lokasimodel->provinsi($datamember->member_provinsi)->provinsi_nama.' - '.$this->lokasimodel->kota($datamember->member_kota)->city_name?></td>
						</tr>
						<tr>
							<td>No Serial</td>
							<td><?php 
								foreach ($take->result() as $data) {
									echo ': '.$data->take_serial.'<br>';
								}
							?> </td>
						</tr>
						<tr>
							<td>No Resi</td>
							<td>: <b><?=$shop->sale_resi;?></b></td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="padding: 5px">
					<hr>
					<h5>Notes Member : <?=$shop->sale_notes?> </h5>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="padding: 5px">
					<hr>
					<h5>Note : Setelah produk diterima harap dicek, lalu lakukan konfirmasi penerimaan produk pada virtual office anda. Terima kasih telah berbelanja di IWS SHOP </h5>
				</td>
			</tr>
		</table>
	</div>