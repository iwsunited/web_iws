<link rel="stylesheet" href="<?=base_url('assets/')?>owlcarousel/owl.carousel.min.css">
<link rel="stylesheet" href="<?=base_url('assets/')?>owlcarousel/owl.theme.green.min.css">
<script src="<?=base_url('assets/')?>owlcarousel/owl.carousel.min.js"></script>

<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 banner">
		
	</div>
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 shop_item">
		<div class="row">
			
			<?php 
				$this->db->where('produkrsp_status', 'T');
				$produk = $this->db->get('master_produkrsp');
				foreach ($produk->result() as $list) {
					?>
						<div class="owl-carousel owl-theme owl-loaded col-3 card p-2">
					    <div class="owl-stage-outer">
				        <div class="owl-stage">
									<?php 
							  		$gambar = json_decode($list->produkrsp_img);
							  		$i = 0;
							  		foreach ($gambar as $list_gambar) {
							  	?>
									  <div class="owl-item">
									  	<img src="<?=base_url('assets/uploads/produk/'.$list_gambar)?>" class="d-block w-100" alt="...">
									  </div>
									<?php } ?>
								</div>
							</div>
							<div>
								<hr>
								<h3 class="text-center"><?=$list->produkrsp_name?></h3>
								<h6 class="text-center"><?=$list->produkrsp_detail?></h6>
							</div>
						</div>
					<?php
				}
			?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
	  $('.owl-carousel').owlCarousel({
		    loop:true,
		    margin:10,
		    stagePadding: 25,
		    autoplay: true,
		    dots: false,
		    nav: false,
		    items:1,
		})
	});
</script>