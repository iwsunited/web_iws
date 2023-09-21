<link rel="stylesheet" href="<?=base_url('assets/')?>owlcarousel/owl.carousel.min.css">
<link rel="stylesheet" href="<?=base_url('assets/')?>owlcarousel/owl.theme.green.min.css">
<link href="<?=base_url('assets/')?>libs/magnific-popup/dist/magnific-popup.css" rel="stylesheet">

<script src="<?=base_url('assets/')?>owlcarousel/owl.carousel.min.js"></script>
<?php $userdata = userdata(); ?>
<div class="page-breadcrumb">
    <div class="row">
      <div class="col-6 align-self-center">
        <h4 class="page-title"><i class="mdi mdi-rug"></i> RSP SHOP</h4>
        <div class="d-flex align-items-center">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
              <li class="breadcrumb-item"><a href="<?=base_url('')?>">Shop</a></li>
              <li class="breadcrumb-item active" aria-current="page">RSP Shop</li>
            </ol>
          </nav>
        </div>
      </div>
      <div class="col-6 align-self-center text-right" style="display:none">
      	<h4 class="page-title"> i-Saldo</h4>
      	<h4 class="page-title"><?=uang($this->isaldomodel->getSaldo(userid()))?></h4>
      </div>
    </div>
  </div>

<div class="row pt-1">
    <div class="col-12 mb-3 p-1 owl-carousel owl-carousel-lazy owl-theme owl-theme-light" style="border:10px solid #fff">
      <?php 
      	$this->db->order_by('slide_order', 'asc');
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
				$this->db->where('produkrsp_status', 'T');
				$produk = $this->db->get('master_produkrsp');
				foreach ($produk->result() as $list) {
					?>
						<div class="col-lg-3 col-md-6 owl-carousel owl-theme owl-loaded">
							<div class="card" style="border-radius:30px">
								<div class="el-card-item">
									<div class="owl-stage-outer el-overlay-1">
						        <div class="owl-stage" style="cursor:grab;">
											<?php 
									  		$gambar = json_decode($list->produkrsp_img);
									  		$i = 0;
									  		foreach ($gambar as $list_gambar) {
									  	?>
											  <div class="owl-item">
											  	<img src="<?=base_url('assets/uploads/produk/'.$list_gambar)?>" class="d-block w-100" alt="...">
											  	<div class="el-overlay">
													<ul class="list-style-none el-info">
														<li class="el-item"><a class="btn default btn-outline image-popup-vertical-fit el-link" href="<?=base_url('assets/uploads/produk/'.$list_gambar)?>"><i class="icon-magnifier"></i></a></li>
														<li class="el-item"><a class="btn default btn-outline el-link" href="<?=base_url('page/shoprsp_detail/?id='.$list->produkrsp_id)?>"><i class="icon-link"></i></a></li>
													</ul>
												</div>
											  </div>

											<?php } ?>
										</div>
										
									</div>
									<div class="d-flex no-block align-items-center">
										<?php 
											$count = count(json_decode($list->produkrsp_price));
											$Firstprice = json_decode($list->produkrsp_price)[0]->price;
									  	$Lastprice = json_decode($list->produkrsp_price)[$count-1]->price;
										?>
										<a href="<?=base_url('page/shoprsp_detail/?id='.$list->produkrsp_id)?>">
											<div class="ml-3 mt-3">
												<h4 class="mb-0"><?=$list->produkrsp_name?></h4>
												<span class="text-muted"><?=$list->produkrsp_tagline?></span><br>
												<span class="text-danger"><?=uang($Firstprice).' - '.uang($Lastprice)?></span>
											</div>
										</a>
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
		})
	});
</script>