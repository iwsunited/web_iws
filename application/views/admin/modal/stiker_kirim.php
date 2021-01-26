<?php 
	$this->db->where('shop_id', $shop_id);
	$shop = $this->db->get('tb_shop')->row();

	$this->db->where('take_no', $ambil_id);
	$take = $this->db->get('tb_take');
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
				<th><img style="width: 150px;" src="http://barcodes4.me/barcode/c128b/<?=$shop->shop_orderid?>.png?IsTextDrawn=1&TextSize=20&IsBorderDrawn=1&resolution=2">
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
							<td>: <?=$shop->shop_sh_name?></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>: +62<?=$shop->shop_sh_telf?> <br>: <?=$shop->shop_sh_alamat?> <br>: <?=$shop->shop_sh_kodepos?></td>
						</tr>
						<tr>
							<td>Email</td>
							<td>: <?=$shop->shop_sh_email?></td>
						</tr>
						<tr>
							<td>Kurir</td>
							<td>: <?=strtoupper($shop->shop_ongkir_by).' - '.$shop->shop_ongkir_mode?></td>
						</tr>
					</table>
				</td>
				<td>
					<table>
						<tr>
							<td>Pengirim</td>
							<td>: IWS UNITED</td>
						</tr>
						<tr>
							<td>Asal</td>
							<td>: Kediri</td>
						</tr>
						<tr>
							<td>Tujuan</td>
							<td>: <?=$this->ongkir->city($shop->shop_sh_provinsi,explode('-', $shop->shop_sh_kota)[0])->city_name?></td>
						</tr>
						<tr>
							<td>No Serial</td>
							<td><?php 
								foreach ($take->result() as $data) {
									echo ': '.$data->take_serial.'<br>';
								}
							?> </td>
						</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td colspan="2" style="padding: 5px">
					<hr>
					<h5>Notes Member : <?=$shop->shop_notes?> </h5>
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