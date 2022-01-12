<?php 
	$this->db->join('master_bank', 'bank_id = member_bank', 'left');
	$userdata = userdata();
?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="card" style="border: 1px solid #ebebeb">
			<div class="card-body">
				<h3 class="card-title">Profil</h3>
				<div class="row">
					<div class="col-lg-10 col-sm-6">
						<p class="card-text">Info profil Anda yang Anda masukkan saat posting</p>
						<a href="<?=base_url('page/edit_profile')?>" class="btn btn-success btn-xs">Edit Profil</a>
						<br>
						<br>
						<label>Foto</label>: Foto membantu mempersonalisasi akun Anda
					</div>
					<div class="col-lg-2 col-sm-6 pull-right">
						<img src="<?=base_url('assets/uploads/user/' .$userdata->member_foto)?>" alt="your image" class="img-circle" style="border-radius:50%;padding: 3px; border: 1px solid #ebebeb; width:100px;height:100px">
					</div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Nama</label></div>
					<div class="col-9"><?=$userdata->member_nama?></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Tanggal Lahir</label></div>
					<div class="col-9"><?=date('d, F Y', strtotime($userdata->member_tanggallahir))?></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Jenis Kelamin</label></div>
					<div class="col-9"><?=($userdata->member_kelamin == 1)? 'Laki-laki' : 'Perempuan'?></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Sandi</label></div>
					<div class="col-9"><?php for ($i=0; $i < 6; $i++) { 
						echo '<i class="mdi mdi-close"></i>';
					} ?> ( <a href="<?=base_url('page/edit_profile')?>">Ubah Sandi )</a></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Login Terakhir</label></div>
					<div class="col-9"><?=date('d F Y H:i:s', strtotime($userdata->secure_last_login))?></div>
				</div>
			</div>
		</div>

		<div class="card" style="border: 1px solid #ebebeb">
			<div class="card-body">
				<h3 class="card-title">Info Kontak</h3><br>
				<div class="row">
					<div class="col-3"><label>E-Mail</label></div>
					<div class="col-9"><?=$userdata->member_email?></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Telfon</label></div>
					<div class="col-9"><?=$userdata->member_telf?></div>
				</div>
			</div>
		</div>

		<div class="card" style="border: 1px solid #ebebeb">
			<div class="card-body">
				<h3 class="card-title">Info Keuangan</h3><br>
				<div class="row">
					<div class="col-3"><label>Bank</label></div>
					<div class="col-9"><?=$userdata->bank_nama?></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>Nama Rekening</label></div>
					<div class="col-9"><?=$userdata->member_nama_rekening?></div>
				</div><hr>
				<div class="row">
					<div class="col-3"><label>No Rekening</label></div>
					<div class="col-9"><?=$userdata->member_no_rekening?></div>
				</div>
			</div>
		</div>
	</div>
</div>