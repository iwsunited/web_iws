<?php 
	$this->db->where('produkrsp_id', get('id'));
	$cek_produk = $this->db->get('master_produkrsp');
	if ($cek_produk->num_rows() == 0){
		redirect('', 'refresh');
	}else{
		$produk = $cek_produk->row();
	}

?>
<link href="<?=base_url('assets/')?>libs/magnific-popup/dist/magnific-popup.css" rel="stylesheet">
<style type="text/css">
	.preview {
  display: -webkit-box;
  display: -webkit-flex;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-orient: vertical;
  -webkit-box-direction: normal;
  -webkit-flex-direction: column;
      -ms-flex-direction: column;
          flex-direction: column; }
  @media screen and (max-width: 996px) {
    .preview {
      margin-bottom: 20px; } }

.preview-pic {
  -webkit-box-flex: 1;
  -webkit-flex-grow: 1;
      -ms-flex-positive: 1;
          flex-grow: 1; }

.preview-thumbnail.nav-tabs {
  border: none;
  margin-top: 15px; }
  .preview-thumbnail.nav-tabs li {
    width: 18%;
    margin-right: 2.5%; }
    .preview-thumbnail.nav-tabs li img {
      max-width: 100%;
      display: block; }
    .preview-thumbnail.nav-tabs li a {
      padding: 0;
      margin: 0; }
    .preview-thumbnail.nav-tabs li:last-of-type {
      margin-right: 0; }

.tab-content {
  overflow: hidden; }
  .tab-content img {
    width: 100%;
    -webkit-animation-name: opacity;
            animation-name: opacity;
    -webkit-animation-duration: .3s;
            animation-duration: .3s; }
.cards{
	display: none;
}
</style>

<div class="container-fluid">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-body">
					<h3 class="card-title"><?=$produk->produkrsp_name?></h3>
					<div class="row">
						<div class="col-lg-3 col-md-3 col-sm-6">
							<div class="white-box text-center"> 
								<div class="preview col-md-12 img-responsive">
									<div class="preview-pic tab-content el-overlay-1">
										<?php 
								  		$gambar = json_decode($produk->produkrsp_img);
								  		$i = 0;
								  		foreach ($gambar as $list_gambar) {
								  	?>
										  <div class="el-overlay tab-pane <?=($i==0)?'active':''?>" id="pic-<?=$i?>"><img src="<?=base_url('assets/uploads/produk/'.$list_gambar)?>" />
										  	<ul class="list-style-none el-info" style="position: absolute;top: 35%;left: 45%;opacity: 0.8;">
													<li class="el-item"><a class="btn default btn-outline image-popup-vertical-fit el-link" href="<?=base_url('assets/uploads/produk/'.$list_gambar)?>"><i class="mdi mdi-magnify-plus display-6"></i></a></li>
												</ul>
										  </div>
										<?php $i++;} ?>
									</div>
									<ul class="preview-thumbnail nav nav-tabs">
										<?php 
								  		$gambar = json_decode($produk->produkrsp_img);
								  		$i = 0;
								  		foreach ($gambar as $list_gambar) {
								  	?>
										  <li style="cursor:pointer;" class="<?=($i==0)?'active':''?>"><a data-target="#pic-<?=$i?>" data-toggle="tab"><img src="<?=base_url('assets/uploads/produk/'.$list_gambar)?>" /></a></li>
										<?php $i++;} ?>
									</ul>
									
								</div>
							</div>
						</div>
						<div class="col-lg-9 col-md-9 col-sm-6">
							<h4 class="box-title mt-1">Product description</h4>
							<p><?=$produk->produkrsp_detail?></p>
							<?=form_open('', ['id' => 'pembelian','class' => 'form-inline']);?>
								<select name="qty" id="qty" class="form-control" required>
									<option selected disabled>PILIH JUMLAH PEMBELIAN</option>
									<?php foreach( json_decode($produk->produkrsp_price) as $qty){ ?>
										<option value="<?=$qty->qty?>"><?=$qty->name?> - <?=uang($qty->price)?></option>
									<?php } ?>
								</select>
								<button type="submit" id="but" disabled class="btn btn-primary btn-rounded ml-2"> Tambah Ke Keranjang </button>
							<?=form_close() ?>

							<script type="text/javascript">
								$('#qty').change(function(event) {
									if ($(this).val() > 0){
										$('#but').prop('disabled',false);
										let x = document.getElementsByClassName("show");
										if(x.length > 0) { x[0].classList.remove("show"); }
										$('#collapse'+$(this).val()).addClass('show');
									}
								});
							</script>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 mt-2">
							<h3 class="box-title mt-5">General Info : </h3>
							<div id="accordion">
								<?php 
									$i = 0;
									foreach( json_decode($produk->produkrsp_price) as $pricedetail){
										$bonusdetail = json_decode($produk->produkrsp_bonus)[$i];
										$nomer = $pricedetail->qty;
								?>
								<div class="card">
									<div class="card-header">
										<a class="card-link text-dark" data-toggle="collapse" href="#collapse<?=$nomer?>">
											<span class="float-right"><i class="fa fa-arrow-down"></i></span>
											<h6>Pembelian <?=$pricedetail->name?></h6>
										</a>
									</div>
									<div id="collapse<?=$nomer?>" class="collapse" data-parent="#accordion">
										<div class="card-body">
											<div class="table-responsive">
												<table class="table">
													<tbody>
														<tr>
															<td width="390">Brand</td>
															<td> IWS United </td>
														</tr>
														<tr>
															<td width="390">Discount</td>
															<td> <?=angka($pricedetail->discount).'%'?> </td>
														</tr>
														<tr>
															<td width="390">Harga</td>
															<td> <?php 
																if ($pricedetail->discount != '0'){
																	echo '<span class="text-muted" style="text-decoration: line-through;">'.uang($pricedetail->price + ($pricedetail->price*$pricedetail->discount/100)).'</span><br>';
															 	echo '<b>'.uang($pricedetail->price).'</b>';
															 	}else{
															 		echo uang($pricedetail->price);
															 	} ?></td>
														</tr>
														<tr>
															<td width="390">Cashback <?=angka($bonusdetail->cashback).'%'?></td>
															<td> <?=rsp($bonusdetail->rsp)?> </td>
														</tr>
														<tr>
															<td width="390">Bonus Sponsor </td>
															<td> <?=rsp($bonusdetail->sponsor)?> </td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							<?php $i++;} ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$('#pembelian').submit(function(event) {
		event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('rspdata/add_item')?>',
      type: 'get',
      dataType: 'json',
      data: $('#pembelian').serialize()+'&id='+<?=$produk->produkrsp_id?>,
    })
    .done(function(data) {
      Swal.fire({
        position: 'top-end',
        type: data.type,
        icon: data.type,
        title: data.message,
        showConfirmButton: false,
        timer: 5000
      }).then(function(){
        $('#isine_shop').load(" #isine_shop > *");
        $(".shopping_cart").load(" .shopping_cart > *");
      })
    })
    .always(function() {
      $('body').loading('stop');
    });
  });
</script>

<script src="<?=base_url('assets')?>/libs/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
<script src="<?=base_url('assets')?>/libs/magnific-popup/meg.init.js"></script>