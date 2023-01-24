<?php 
	$this->db->where('order_id', $order_id);
	$shop = $this->db->get('sc_order')->row();
	
	$datamember = json_decode($shop->order_address);
	$datasecure = $this->db->get_where('sc_user',['user_id' => $shop->order_user])->row();
	$datapengiriman = json_decode($shop->order_kurir);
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
				<th><img style="width: 150px;" src="https://mobiledemand-barcode.azurewebsites.net/barcode/image?content=<?=$shop->order_code?>&size=60&symbology=CODE_128&format=png&text=true">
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
							<td>: <?=$datamember->address_kota?></td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>: +62<?=$datamember->address_phone?> <br>: <?=$datamember->address_alamat?> <br>: <?=$datamember->address_kodepos?></td>
						</tr>
						<tr>
							<td>Email</td>
							<td>: <?=$datasecure->user_email?></td>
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
							<td>: <?=CNF_PT_NAME?></td>
						</tr>
						<tr>
							<td>Asal</td>
							<td>: Kediri</td>
						</tr>
						<tr>
							<td>Tujuan</td>
							<td>: <?=getAddress($datamember->address_kec,'subdistrict')?>, <?=getAddress($datamember->address_kota,'city')?>, <?=getAddress($datamember->address_provinsi, 'provinsi')?></td>
						</tr>
						<tr>
							<td>No Resi</td>
							<td>: <b><?=$shop->order_resi;?></b></td>
						</tr>
					</table>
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