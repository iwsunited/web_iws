<style type="text/css">
	.zoom {
	  transition: transform .2s; /* Animation */
	  margin: 0 auto;
	}

	.zoom:hover {
		margin: 0 auto;
		display: table;
	  transform: scale(2); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
	  z-index: 9999;
	  position: relative;
	}

	.envelope {
    padding: 1em;
    border: 1em solid transparent;
    background: linear-gradient(white, white)
                padding-box,
                repeating-linear-gradient(-45deg,
                #f69ec4 0, #f69ec4 12.5%,
                transparent 0, transparent 25%,
                #7eb4e2 0, #7eb4e2 37.5%,
                transparent 0, transparent 50%)
                0 / 5em 5em;
}
</style>
<?php
	$order = $this->db->get_where('sc_order', ['order_id' => get('id')])->row();
?>
Data Pembelian
<table class="table table-hover">
  <thead>
    <tr>
      <th>IMG</th>
      <th>Nama</th>
      <th>Harga</th>
      <th>QTY</th>
    </tr>
  </thead>
  <tbody>
    <?php 
      $totalQty = 0;
      $theEncode = json_decode($order->order_cart);
      foreach ($theEncode as $items): 
    ?>
      <tr>
        <td>
          <?php if ($items->options == TRUE):
            $img = $items->options->produk_image?>
          <img class="img-responsive" style="max-width: 50px" src="<?php echo base_url('assets/uploads/produk/'.$img) ?>">
        <?php  endif; $totalQty += $items->qty ?>
        </td>
        <td><h5 class="message-title"><?=$items->name;?></h5></td>
        <td><?=uang($items->price*$items->qty)?></td>
        <td><?=$items->qty?></td>
      </tr>
      <?php if (isset($items->promo)) { if ($items->promo == 'BUY1GET1'){ 
        ?>
        <tr>
          <td>
            <?php if ($items->options == TRUE):
              $img = $items->options->produk_image?>
            <img class="img-responsive" style="max-width: 50px" src="<?php echo base_url('assets/uploads/produk/'.$img) ?>">
          <?php  endif; $totalQty += $items->qty ?>
          </td>
          <td><h5 class="message-title"><?=$items->name;?></h5></td>
          <td><i>GRATIS</i></td>
          <td><?=$items->qty; $totalQty+1?></td>
        </tr>
      <?php }} ?>
    <?php endforeach; ?>
  </tbody>
</table>
<?php 
    $order_price = $order->order_totalproduk;
    $order_ongkir = $order->order_ongkir;
    $order_discount = $order->order_discount;
  ?>
  <hr>
  <div class="row ">
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Sub Total Pembelian : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?=uang($order_price)?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Pengiriman : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?=uang($order_ongkir)?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Voucher : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?php
        echo '- '.uang($order_discount);
        if ($order_discount != 0){
          echo ' ('.$order->order_voucher.')';
        }
      ?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right" style="border-top: 1px solid #ebebeb">
      Total : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right text-danger" style="border-top: 1px solid #ebebeb; font-size: 20px">
    	<?php 
    	if ($order->order_discount != 0){
        $this->db->where('voucher_code', $order->order_voucher);
        $this->db->where('voucher_status', 'T');
        $voucher = $this->db->get('master_voucher')->row();
        if ($voucher->voucher_type == 'free_ongkir'){
          $hasil_ongkirx = $order_ongkir - $order->order_discount;
          $order_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
        }else if ($voucher->voucher_type == 'minus_order'){
          $order_price = $order_price - $order->order_discount;
        }
      }

      $uang = $order_price+$order_ongkir-$order_discount;
    	?>
      <?=uang($uang )?>
    </div>
  </div>

	<div class="col-lg-12 envelope">
	  <div><h4>Alamat Pengiriman</h4> </div>
	  <p class="card-text">
	    <?php
	      $data_member = json_decode($order->order_address);
	    ?>
      Nama Penerima : <?=$data_member->address_penerima?><br>
      Alamat : <?=$data_member->address_alamat?>, <?=getAddress($data_member->address_kec,'subdistrict')?> <?=getAddress($data_member->address_kota,'city')?>, <?=getAddress($data_member->address_provinsi, 'provinsi')?> <?=$data_member->address_kodepos?><br> Telepon: +62<?=$data_member->address_phone?>
	  </p>
	</div>
	<?php 
		if (get('view') != 'bastp'){
	?>
	<div class="row">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
		  <div class="form-group text-center">
		    <label for="tanggal" >Foto Bukti Pembayaran</label> 
		    <div class="img-container">
		      <img id="blah" class="zoom" src="<?=sc_url('assets/uploads/confirm/'.$order->order_buktibayar)?>" width="300px">
		    </div>
	  	</div>
		  <div class="form-group col-6">
		    <label for="rekening" >Nomer Rekening Pembayaran</label>
		    <div class="input-group">
		      <input type="text" name="rekening" value="<?=($order->order_rekening != '')? $order->order_rekening : ''?>" id="rekening" required class="form-control">
		    </div>
		  </div>
		  <div class="form-group col-6">
		    <label for="tanggal" >Tanggal Transfer</label>
		    <div class="input-group">
		      <span class="input-group-text" id="basic-addon1"><i class="mdi mdi-calendar"></i></span>
		      <input type="date" name="tanggal" value="<?=($order->order_paymentdate != '')? date('Y-m-d', strtotime($order->order_paymentdate)) : ''?>" id="tanggal" required class="form-control datepicker" data-format='yy-mm-dd'>
		    </div>
		  </div>
		</div>
	  <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">

			<?php echo form_open('', array('id' => 'konfirmasi_pembelian'), null); ?>
				<hr>
				<input type="hidden" name="order_id" value="<?=get('id')?>">
				<div class="row">
					<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
						<label for="total_bayar">Total Transfer Member ?</label>
						<input type="text" id="total_bayar" value="<?=($order->order_totalbayar != '')? $order->order_totalbayar : ''?>" placeholder="Masukkan uang yang ditransfer member" name="total_bayar" class="form-control">		
					</div>
					<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
						<label for="tgl_trf">Tanggal Transfer Member</label>
						<input type="date" name="tgl_trf" id="tgl_trf" value="<?=($order->order_tglbayar != '')? date('Y-m-d', strtotime($order->order_tglbayar)) : ''?>" class="form-control datepicker" data-format='yy-mm-dd'>
					</div>
				</div>
				<br>
				<label for="status_pembelian">Ubah Status Pembelian</label> 
				
				<select required id="status_pembelian" name="status_pembelian" class="form-control">
					<option selected="" disabled="">PILIH</option>
					<option <?=($order->order_status == 'cetak')? 'selected' : ''?> value="cetak">Pembelian Sukses</option>
					<option <?=($order->order_status == 'cancel')? 'selected' : ''?> value="cancel">Batalkan Pembelian</option>
				</select> <br>
				<b><h4>Note :</h4></b> 
				<ol>
					<li> Setelah Sukses Pembelian <span class="text-danger">Tidak dapat dibatalkan</span> </li>
					<li> Mohon cek nomer rekening pembayaran dan juga nominal pembayaran </li>
					<li> Apabila Pembeli menggunakan jasa kurir, <span class="text-danger">mohon check alamat pengiriman dengan cermat</span> </li>
					<li> Apabila terjadi perubahan dari menggunakan pengiriman menjadi ambil di kantor, <span class="text-danger">biaya tidak berubah</span> / <span class="text-danger">tidak ada pengembalian dana ongkir</span> </li>
					<li> Apabila terjadi perubahan dari ambil di kantor menjadi pengiriman ke Alamat rumah, maka <span class="text-danger">pembayaran harus dibatalkan</span>, dan member <span class="text-danger">harus melakukan pembelian ulang</span></li>
				</ol>
				<button type="submit" id="btn_sub" class="btn btn-success float-right">SIMPAN</button>
			<?php echo form_close(); ?>
		</div>
	</div>
<?php } ?>

<script type="text/javascript">
	$('#konfirmasi_pembelian').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		document.getElementById("btn_sub").disabled = true;
		$.ajax({
		  url: '<?=base_url('admindata/konfirmasi_pembelian_skincare') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#konfirmasi_pembelian').serialize(),
		})
		.done(function( data ) {
		  Swal.fire({
		    title: data.heading,
		    html: data.message,
		    icon: data.type
		  }).then(function(){
		    if (data.status) {location.reload();}
		  })
		})
		.always(function(){
			document.getElementById("btn_sub").disabled = false;
		  $('body').loading('stop');
		});
	});
</script>
