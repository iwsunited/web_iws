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
	$this->db->join('master_payment', 'sale_payment = payment_id', 'left');
	$sale = $this->db->get_where('master_sale', ['sale_id' => get('id')])->row();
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
      $theEncode = json_decode($sale->sale_datapembelian);
      foreach ($theEncode as $items): 
    ?>
      <tr>
        <td>
          <?php if ($items->options == TRUE):
            $img = $items->options->image?>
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
              $img = $items->options->image?>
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
    $sale_price = $sale->sale_price;
    $sale_ongkir = $sale->sale_ongkir;
    $sale_discount = $sale->sale_discount;
    $sale_biayalain = $sale->sale_biayalain;
  ?>
  <hr>
  <div class="row ">
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Sub Total Pembelian : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?=uang($sale_price)?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Pengiriman : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?=uang($sale_ongkir)?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Voucher : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?php
        echo '- '.uang($sale_discount);
        if ($sale_discount != 0){
          echo ' ('.$sale->sale_voucher.')';
        }
      ?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
      Biaya Lain-lain : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
      <?=uang($sale_biayalain)?>
    </div>
    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right" style="border-top: 1px solid #ebebeb">
      Total : 
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right text-danger" style="border-top: 1px solid #ebebeb; font-size: 20px">
    	<?php 
    	if ($sale->sale_discount != 0){
        $this->db->where('voucher_code', $sale->sale_voucher);
        $this->db->where('voucher_status', 'T');
        $voucher = $this->db->get('master_voucher')->row();
        if ($voucher->voucher_type == 'free_ongkir'){
          $hasil_ongkirx = $sale_ongkir - $sale->sale_discount;
          $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
        }else if ($voucher->voucher_type == 'minus_sale'){
          $sale_price = $sale_price - $sale->sale_discount;
        }
      }

      $uang = $sale_price+$sale_ongkir+$sale_biayalain;
    	?>
      <?=uang($uang )?>
    </div>
  </div>

	<div class="col-lg-12 envelope">
	  <div><h4>Alamat Pengiriman</h4> </div>
	  <p class="card-text">
	    <?php
	      if ($sale->sale_pengiriman == 'ambil'){
	        echo 'Dapat di ambil di Kantor Pusat kami <br> Dapat di ambil pada jam kantor kami di jam 9 Pagi hingga jam 6 Sore'; 
	      }else{
	        $data_member = json_decode($sale->sale_datamember);
	        echo $data_member->member_name;echo '<br>';
	        echo '(+62) '.$data_member->member_telf;echo '<br>';
	        $provinsi = $this->db->get_where('master_provinsi', ['provinsi_id' => $data_member->member_provinsi])->row()->provinsi_nama;
	        $city = $this->db->get_where('master_city', ['city_id' => $data_member->member_kota])->row()->city_name;
	        echo $data_member->member_alamat.', '.$provinsi.', '.$city.', '.$data_member->member_pos;
	      }
	    ?>
	  </p>
	</div>
	<?php 
		if (get('view') != 'bastp'){
	?>
	<div class="row">
		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
			<hr>
			<?php 
				if ($sale->sale_method == 'otomatis'){
			?>
				<div class="form-group col-6">
			    <label for="nomerVA" >Nomer Virtual Akun <?=$sale->payment_name?></label>
			    <div class="input-group">
			      <input type="text" name="nomerVA" value="<?=json_decode($sale->payment_code)->no.''.sprintf("%08d", $sale->sale_id)?>" id="nomerVA" class="form-control">
			    </div>
			  </div>
			<?php }else{ ?>
		  <div class="form-group text-center">
		    <label for="tanggal" >Foto Bukti Pembayaran</label> 
		    <div class="img-container">
		      <img id="blah" class="zoom" src="<?=base_url('assets/uploads/confirm/'.$sale->sale_image)?>" width="300px">
		    </div>
	  	</div>
		  <div class="form-group col-6">
		    <label for="rekening" >Nomer Rekening Pembayaran</label>
		    <div class="input-group">
		      <input type="text" name="rekening" value="<?=($sale->sale_rekening != '')? $sale->sale_rekening : ''?>" id="rekening" class="form-control">
		    </div>
		  </div>
		<?php } ?>
		  <div class="form-group col-6">
		    <label for="hp_sponsor" >Nomer HP Sponsor / Leader</label>
		    <div class="input-group">
		      <input type="text" name="hp_sponsor" value="<?=($sale->sale_nomerhp != '')? $sale->sale_nomerhp : ''?>" id="hp_sponsor" class="form-control">
		    </div>
		  </div>
		  <div class="form-group col-6">
		    <label for="tanggal" >Tanggal Transfer</label>
		    <div class="input-group">
		      <span class="input-group-text" id="basic-addon1"><i class="mdi mdi-calendar"></i></span>
		      <input type="date" name="tanggal" value="<?=($sale->sale_datetrf != '')? date('Y-m-d', strtotime($sale->sale_datetrf)) : ''?>" id="tanggal" class="form-control datepicker" data-format='yy-mm-dd'>
		    </div>
		  </div>
		</div>
	  <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">

			<?php echo form_open('', array('id' => 'konfirmasi_pembelian'), null); ?>
				<hr>
				<input type="hidden" name="sale_id" value="<?=get('id')?>">
				<div class="row">
					<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
						<label for="total_bayar">Total Transfer Member ?</label>
						<input type="text" id="total_bayar" value="<?=($sale->sale_totalbayar != '')? $sale->sale_totalbayar : ''?>" placeholder="Masukkan uang yang ditransfer member" name="total_bayar" class="form-control angkaOnly">		
					</div>
					<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
						<label for="tgl_trf">Tanggal Transfer Member</label>
						<input type="date" name="tgl_trf" id="tgl_trf" value="<?=($sale->sale_tanggalbayar != '')? date('Y-m-d', strtotime($sale->sale_tanggalbayar)) : ''?>" class="form-control datepicker" data-format='yy-mm-dd'>
					</div>
				</div>
				<br>
				<label for="status_pembelian">Ubah Status Pembelian</label> 
				<?php $disabled = (($sale->sale_status == 'sukses') || ($sale->sale_status == 'kirim'))? 'disabled="" readonly' : '';  
					$status_pembelian = ($sale->sale_pengiriman == 'kirim')? 'kirim' : 'sukses';
				?>
				<select <?=$disabled?> required id="status_pembelian" name="status_pembelian" class="form-control">
					<option selected="" disabled="">PILIH</option>
					<option <?=($sale->sale_status == 'sukses')? 'selected' : ''?> value="sukses">Pembelian Sukses</option>
					<option <?=($sale->sale_status == 'batal')? 'selected' : ''?> value="batal">Batalkan Pembelian</option>
				</select> <br>
				<b><h4>Note :</h4></b> 
				<ol>
					<li> Setelah Sukses Pembelian <span class="text-danger">Tidak dapat dibatalkan</span> </li>
					<li> Mohon cek nomer rekening pembayaran dan juga nominal pembayaran </li>
					<li> Apabila Pembeli menggunakan jasa kurir, <span class="text-danger">mohon check alamat pengiriman dengan cermat</span> </li>
					<li> Apabila terjadi perubahan dari menggunakan pengiriman menjadi ambil di kantor, <span class="text-danger">biaya tidak berubah</span> / <span class="text-danger">tidak ada pengembalian dana ongkir</span> </li>
					<li> Apabila terjadi perubahan dari ambil di kantor menjadi pengiriman ke Alamat rumah, maka <span class="text-danger">pembayaran harus dibatalkan</span>, dan member <span class="text-danger">harus melakukan pembelian ulang</span></li>
				</ol>
				<button type="submit" <?=$disabled?> id="btn_sub" class="btn btn-success float-right">SIMPAN</button>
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
		  url: '<?=base_url('admindata/konfirmasi_pembelian') ?>',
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
	$(".angkaOnly").keypress(function(data){
    if (data.which!=8 && data.which!=0 && (data.which<48 || data.which>57)) 
    {
        return false;
    }
  });
</script>
