<?php
	$id = $this->input->get('id');
	$produk = $this->db->get_where('master_produk', ['produk_id' => $id])->row();
?>
    <?php echo form_open('', array('id' => 'submit'));  ?>
    <input type="hidden" name="id" value="<?=$id?>">
		<div class="container-fliud">
			<div class="wrapper row">
				<div class="preview col-md-6 col-xs-12">
					<div class="preview-pic tab-content" style="max-height: 300px; border-top: 1px solid #ebebeb">
					  <?php
					  	$images = explode(',', $produk->produk_subimage);
					  	for ($i=0; $i < count($images); $i++) { 
					  		$active = ($i == 0)? 'active' : '';
					  		echo '
					  		<div class="tab-pane '.$active.'" id="pic-'.$i.'">
					  			<img class="pop" src="'.site_url('assets/uploads/produk/'.$images[$i]).'" />
					  		</div>';
					  	}
					  ?>
					</div>
					<ul class="preview-thumbnail nav nav-tabs">
						<?php 
						for ($i=0; $i < count($images); $i++) {
							echo '
							<li>
						  	<a data-target="#pic-'.$i.'" data-toggle="tab">
						  		<img src="'.site_url('assets/uploads/produk/'.$images[$i]).'" />
						  	</a>
						  </li>';
						}
						?>
					  
					</ul>
					<br>
          <div><h5>Tambah Gambar ?</h5><span><input type="file" name="file" accept="image/x-png,image/gif,image/jpg,image/jpeg"></span></div>
				</div>
				<div class="details col-md-6 ">
          <h5 class="product-title">Nama Produk:
            <span><input class="form-control" name="nama" required type="text" value="<?=$produk->produk_name?>"></span></h5>
					<h5 class="price">Deskripsi<span><textarea  name="deskripsi" class="form-control" style="height: 170px"><?=$produk->produk_desc?></textarea></span></h5>
					<h5 class="price">Harga: <span><input name="harga" required class="form-control" type="number" value="<?=$produk->produk_price?>"></span></h5>
					<h5 class="price">Berat Produk:
						<span><input class="form-control" name="berat" type="text" value="<?=$produk->produk_weight?>"></span>
					</h5>
					<h5 class="price">Nilai BV:
						<span><input class="form-control" name="dimensi" type="text" value="<?=$produk->produk_bv?>"></span>
					</h5>
				</div>
			</div>
		</div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-primary" >Simpan</button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Keluar</button>
  </div>
  <form>
  <script type="text/javascript">
  	$(function() {
			$('.pop').on('click', function() {
				$('.imagepreview').attr('src', $(this).attr('src')); 
			});		
		});

    $('#submit').submit(function(e){
      e.preventDefault();
      $.ajax({
          url: '<?php site_url('admindata/do_upload_product') ?>',
          type: 'post',
          dataType: 'json',
          data:new FormData(this),
          processData:false,
          contentType:false,
          cache:false,
          async:false,
        })
        success: function(data){
          
        }
      
    });
  </script>

  <style type="text/css">
  	img {
      max-width: 100%;
    }

    .preview {
      display: -webkit-box;
      display: -webkit-flex;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-orient: vertical;
      -webkit-box-direction: normal;
      -webkit-flex-direction: column;
      -ms-flex-direction: column;
      flex-direction: column;
    }

    @media screen and (max-width: 996px) {
      .preview {
        margin-bottom: 20px;
      }
    }

    .preview-pic {
      -webkit-box-flex: 1;
      -webkit-flex-grow: 1;
      -ms-flex-positive: 1;
      flex-grow: 1;
    }

    .preview-thumbnail.nav-tabs {
      border: none;
      margin-top: 15px;
    }

    .preview-thumbnail.nav-tabs li {
      width: 18%;
      margin-right: 2.5%;
    }

    .preview-thumbnail.nav-tabs li img {
      max-width: 100%;
      display: block;
      height: 80px;
    }

    .preview-thumbnail.nav-tabs li a {
      padding: 0;
      margin: 0;
    }

    .preview-thumbnail.nav-tabs li:last-of-type {
      margin-right: 0;
    }

    .preview .tab-content {
      overflow: hidden;
    }

    .preview .tab-content img {
      width: 100%;
      -webkit-animation-name: opacity;
      animation-name: opacity;
      -webkit-animation-duration: .3s;
      animation-duration: .3s;
    }

    @media screen and (min-width: 997px) {
      .wrapper {
        display: -webkit-box;
        display: -webkit-flex;
        display: -ms-flexbox;
        display: flex;
      }
    }

    .details {
      display: -webkit-box;
      display: -webkit-flex;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-orient: vertical;
      -webkit-box-direction: normal;
      -webkit-flex-direction: column;
      -ms-flex-direction: column;
      flex-direction: column;
    }

    .colors {
      -webkit-box-flex: 1;
      -webkit-flex-grow: 1;
      -ms-flex-positive: 1;
      flex-grow: 1;
    }

    .product-title, .price, .sizes, .colors {
      text-transform: UPPERCASE;
      font-weight: bold;
    }

    .checked, .price span {
      color: #ff9f1a;
    }

    .product-title, .rating, .product-description, .price, .vote, .sizes {
      margin-bottom: 15px;
    }

    .product-title {
      margin-top: 0;
    }

    .size {
      margin-right: 10px;
    }

    .size:first-of-type {
      margin-left: 40px;
    }

    .color {
      display: inline-block;
      vertical-align: middle;
      margin-right: 10px;
      height: 2em;
      width: 2em;
      border-radius: 2px;
    }

    .color:first-of-type {
      margin-left: 20px;
    }

    .add-to-cart, .like {
      background: #ff9f1a;
      padding: 1.2em 1.5em;
      border: none;
      text-transform: UPPERCASE;
      font-weight: bold;
      color: #fff;
      -webkit-transition: background .3s ease;
      transition: background .3s ease;
    }

    .add-to-cart:hover, .like:hover {
      background: #b36800;
      color: #fff;
    }

    .not-available {
      text-align: center;
      line-height: 2em;
    }

    .not-available:before {
      font-family: fontawesome;
      content: "\f00d";
      color: #fff;
    }

    .orange {
      background: #ff9f1a;
    }

    .green {
      background: #85ad00;
    }

    .blue {
      background: #0076ad;
    }

    .tooltip-inner {
      padding: 1.3em;
    }

    @-webkit-keyframes opacity {
      0% {
        opacity: 0;
        -webkit-transform: scale(1.2);
        transform: scale(1.2);
      }

      100% {
        opacity: 1;
        -webkit-transform: scale(1);
        transform: scale(1);
      }
    }

    @keyframes opacity {
      0% {
        opacity: 0;
        -webkit-transform: scale(1.2);
        transform: scale(1.2);
      }

      100% {
        opacity: 1;
        -webkit-transform: scale(1);
        transform: scale(1);
      }
    }

    @media (max-width:576px) {
      .preview-thumbnail.nav-tabs li img {
        height: 50px;
      }

      .preview-thumbnail.nav-tabs li {
        margin-right: 1.5%;
      }
    }
  </style>