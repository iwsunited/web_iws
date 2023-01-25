<?php 
	$user = userdata(['secure_id' => get('id')]);
	$text_wa = "Halo *".$user->member_nama."* \n Anda Adalah Orang Terpilih,\n IWS Mengundang Anda Secara Ekslusif. \n \n Tahun baru, semangat baru!!!\n Masih dalam rangka resolusi di tahun 2023.\n \n Ingin Lebih Sukses di IWS ?\n Bagaimana caranya mengelola diri yang lebih baik?\n Yakinkan pada diri Anda !\n Semua itu akan diungkap dalam Training yang Luar Biasa.\n \n Bagi Anda yang terpilih WAJIB Untuk mengikuti Training ini. \n Buka Undangan Anda >> ".base_url('undangan/'.get('code'))." \n Selesaikan Administrasi Anda >> ".base_url('undangan/pay/'.get('code'))." \n \n Pelatihan ini bukan hanya akan melejitkan kemampuan dan potensi individu, tetapi juga tim kerja.";
?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="form-group">
			<label>Text</label>
			<textarea class="form-control" rows="10"><?=$text_wa?></textarea>
		</div>
		<div class="form-group">
			<label>Link TELP 0<?=get('tel')?> : </label>
			<label><a href="https://wa.me/62<?=get('tel')?>" target="_blank">Kirim Ke Nomer Telp</a></label>
		</div>
		<div class="form-group">
			<label>Link WA 0<?=get('wa')?> : </label>
			<label><a href="https://wa.me/62<?=get('wa')?>" target="_blank">Kirim Ke Nomer WA</a></label>
		</div>
	</div>
</div>