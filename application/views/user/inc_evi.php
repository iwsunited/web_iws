<link rel="stylesheet" href="<?=base_url('assets/')?>owlcarousel/owl.carousel.min.css">
<link rel="stylesheet" href="<?=base_url('assets/')?>owlcarousel/owl.theme.green.min.css">
<link href="<?=base_url('assets/')?>libs/magnific-popup/dist/magnific-popup.css" rel="stylesheet">
<style type="text/css">
	.hoper{
		filter:gray;
		-webkit-filter:grayscale(80%);
		-moz-filter:grayscale(80%);
		filter:grayscale(80%);
		pointer-events: none;
		opacity: 0.5;
		cursor: not-allowed;
	}
	.hoper:hover{
		filter:none;
		-webkit-filter:grayscale(0%);
		-moz-filter:grayscale(0%);
		filter:grayscale(0%);
	}
</style>
<script src="<?=base_url('assets/')?>owlcarousel/owl.carousel.min.js"></script>
<?php $userdata = userdata(); $myevi = $this->evimodel->getSaldo($userdata->secure_id);?>
<div class="page-breadcrumb">
    <div class="row">
      <div class="col-6 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-alpha-e-box fa-2x"></i> EVI REDEEM</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">e-Vi Redeem</li>
            </ol>
          </nav>
        </div>
      </div>
      <div class="col-6 align-self-center text-right">
      	<h4 class="page-title"><i class="mdi mdi-alpha-e-box"></i> My e-Vi</h4>
      	<h4 class="page-title"><?=angka($myevi)?></h4>
      </div>
    </div>
  </div>

<div class="row pt-1">
    <div class="col-12 mb-3 p-1 owl-carousel owl-carousel-lazy owl-theme owl-theme-light" style="border:10px solid #fff">
      <?php 
        $get_slide = $this->db->get_where('master_slide', ['slide_position' => 'produk', 'slide_show' => 'Y']);
        foreach ($get_slide->result() as $slide) {
          echo '<div><img src="'.base_url('assets/uploads/slide/'.$slide->slide_image).'"></div>';  
        }
      ?>
    </div>
	</div>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 shop_item">
		<div class="row el-element-overlay">
			<?php 
				$this->db->where('produkevi_status', 'T');
				$produk = $this->db->get('master_produkevi');
				foreach ($produk->result() as $list) {
					$dis = ($myevi >= $list->produkevi_price)? '' : 'hoper';
					$this->db->where('redeem_userid', userid());
					$this->db->where('redeem_produkid', $list->produkevi_id);
					$this->db->where('redeem_status', 'pending');
					$cek = $this->db->get('master_redeem');
					$dis = ($cek->num_rows() > 0)? 'hoper' : '';
					?>
						<div class="col-lg-3 col-md-6 owl-carousel owl-theme owl-loaded <?=$dis?>">
							<div class="card" style="border-radius: 10px;">
								<div class="el-card-item">
									<div class="owl-stage-outer el-overlay-1">
						        <div class="owl-stage" style="cursor:grab;">
											<?php 
									  		$gambar = json_decode($list->produkevi_image);
									  		$i = 0;
									  		foreach ($gambar as $list_gambar) {
									  	?>
											  <div class="owl-item" style="min-height: 250px; vertical-align: middle;">
											  	<img style="" src="<?=base_url('assets/uploads/produk/'.$list_gambar)?>" class="d-block w-100" alt="...">
											  	<div class="el-overlay">
													<ul class="list-style-none el-info">
														<li class="el-item"><a class="btn default btn-outline image-popup-vertical-fit el-link" href="<?=base_url('assets/uploads/produk/'.$list_gambar)?>"><i class="icon-magnifier"></i></a></li>
														<li class="el-item"><a class="btn default btn-outline el-link" href="<?=base_url('page/evi_detail/?id='.$list->produkevi_id)?>"><i class="icon-link"></i></a></li>
													</ul>
												</div>
											  </div>

											<?php } ?>
										</div>
									</div>
									<div class="d-flex no-block align-items-center">
										<div class="ml-3 mt-3">
											<a href="<?=base_url('page/evi_detail/?id='.$list->produkevi_id)?>">
												<h4 class="mb-0" style="text-decoration:underline;"><?=$list->produkevi_name?></h4>
											</a><br>
											<span class="text-muted"><?=$list->produkevi_desc?></span><br><br>
											<h4 class="text-success">Harga : <?=angka($list->produkevi_price)?><i class="mdi mdi-alpha-e-box text-muted" style="font-size:19px;line-height: 10px;"></i></h4>
										</div>
									</div>
									<div style="display: flex; align-items: center; justify-content: center;width: 100%; padding-right:10px;padding-top:20px">
										<?php if ($dis != 'hoper'){ ?>
											<button class="btn btn-outline-primary redeem" data-id="<?=$list->produkevi_id?>">REDEEM</button>
										<?php }else{ ?>
											<button class="btn btn-outline-primary redem" data-id="">PENDING</button>
										<?php } ?>
										</div>
								</div>
							</div>
						</div>
					<?php
				}
			?>
		</div>
	</div>
</div>

<script src="<?=base_url('assets')?>/libs/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
<script src="<?=base_url('assets')?>/libs/magnific-popup/meg.init.js"></script>

<script type="text/javascript">
	$(document).ready(function(){
	  $('.owl-carousel').owlCarousel({
	    loop:true,
	    margin:10,
	    stagePadding: 0,
	    autoplay: true,
	    dots: false,
	    nav: false,
	    items:1,
		});
	});
</script>