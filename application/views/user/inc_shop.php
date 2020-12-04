<link rel="stylesheet" type="text/css" href="<?=base_url('assets/css/shop.css')?>">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/plugin/OwlCarousel/dist/assets/owl.carousel.min.css')?>">
<link rel="stylesheet" type="text/css" href="<?=base_url('assets/plugin/OwlCarousel/dist/assets/owl.theme.default.min.css')?>">
<script type="text/javascript" src="<?=base_url('assets/plugin/OwlCarousel/dist/owl.carousel.js')?>"></script>

<style type="text/css">
  h3.h3{text-align:center;margin:1em;text-transform:capitalize;font-size:1.7em;}

  /********************* Shopping Demo-2 **********************/
  .demo{padding:45px 0}
  .product-grid2{font-family:'Open Sans',sans-serif;position:relative}
  .product-grid2 .product-image2{overflow:hidden;position:relative}
  .product-grid2 .product-image2 a{display:block}
  .product-grid2 .product-image2 img{width:100%;height:300px}
  .product-image2 .pic-1{opacity:1;transition:all .5s}
  .product-grid2:hover .product-image2 .pic-1{opacity:1}
  .product-image2 .pic-2{width:100%;height:300px;opacity:0;position:absolute;top:0;left:0;transition:all .5s}
  .product-grid2:hover .product-image2 .pic-2{opacity:1;width:100%;height:300px}
  .product-grid2 .social{padding:0;margin:0;position:absolute;bottom:50px;right:25px;z-index:1}
  .product-grid2 .social li{margin:0 0 10px;display:block;transform:translateX(100px);transition:all .5s}
  .product-grid2:hover .social li{transform:translateX(0)}
  .product-grid2:hover .product-content {background: #f4f4f470}

  .product-grid2:hover .social li:nth-child(2){transition-delay:.15s}
  .product-grid2:hover .social li:nth-child(3){transition-delay:.25s}
  .product-grid2 .social li button{cursor:pointer;color:#505050;background-color:#fff;font-size:17px;line-height:45px;text-align:center;height:45px;width:45px;border-radius:50%;display:block;transition:all .3s ease 0s}
  .product-grid2 .social li button:hover{color:#fff;background-color:#3498db;box-shadow:0 0 10px rgba(0,0,0,.5)}
  .product-grid2 .social li button:after,.product-grid2 .social li button:before{content:attr(data-tip);color:#fff;background-color:#000;font-size:12px;line-height:22px;border-radius:3px;padding:0 5px;white-space:nowrap;opacity:0;transform:translateX(-50%);position:absolute;left:50%;top:-30px}
  .product-grid2 .social li button:after{content:'';height:15px;width:15px;border-radius:0;transform:translateX(-50%) rotate(45deg);top:-22px;z-index:-1}
  .product-grid2 .social li button:hover:after,.product-grid2 .social li button:hover:before{opacity:1}
  .product-grid2 .add-to-cart{color:#fff;background-color:#404040;font-size:15px;text-align:center;width:100%;padding:10px 0;display:block;position:absolute;left:0;bottom:-100%;transition:all .3s}
  .product-grid2 .add-to-cart:hover{background-color:#3498db;text-decoration:none}
  .product-grid2:hover .add-to-cart{bottom:0}
  .product-grid2 .product-new-label{background-color:#3498db;color:#fff;font-size:17px;padding:5px 10px;position:absolute;right:0;top:0;transition:all .3s}
  .product-grid2:hover .product-new-label{opacity:0}
  .product-grid2 .product-content{padding:20px 10px;text-align:center}
  .product-grid2 .title{font-size:17px;margin:0 0 7px}
  .product-grid2 .title a{color:#303030}
  .product-grid2 .title a:hover{color:#3498db}
  .product-grid2 .price{color:#303030;font-size:15px}
  @media screen and (max-width:990px){
    .product-grid2{margin-bottom:30px}
    .product-grid2 .social{display: none;}
  }
  .owl-dots{
    margin-top: -30px !important;
    left: 10px !important;
    z-index: 10 !important;
    position: absolute !important;
  }

  .left-navigation{
    min-height: 100%;
    width: 100%;
    margin: 10px;
  }
  .list h5{
     background: #f4f4f470;
  }
  .list {
    color: #999 !important;
    list-style: none;
    padding-left: 0px;
  }
  .list::first-line {
      color: #465157 !important;
  }
  .list> li, h5 {
      padding: 10px;
  }
  .list>li:hover {
    background-color: rgba(255, 255, 255, 0.2);
    border-left: 5px solid #ebebeb;
    color: #000 !important;
    font-weight: bolder;
    padding-left: 10px;
  }
  .promo_banner{
    width: 75px !important;
    height: 35px !important;
    position: absolute;
    top: 0;
    opacity: 1 !important;
    left: 0;
    z-index: 1;
    pointer-events: none;
  }
</style>

<div class="row pt-3 mb-3" style="background: #ebebeb">
  <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2"></div>
  <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
    <div class="row">
      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
        <div class="row">
          <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
            <i class="mdi mdi-ferry" style="font-size: 38px"></i>
          </div>
          <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">
            <div class="info-box-content">
              <h4>SHIPPING</h4>
              <p>Tersedia Pengiriman Paket Sesuai dengan Alamat Anda.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
        <div class="row">
          <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
            <i class="mdi mdi-currency-usd" style="font-size: 38px"></i>
          </div>
          <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">
            <div class="info-box-content">
              <h4>ORIGINAL PRODUCT</h4>
              <p>Produk Akan Di kirim Sesuai dengan Produk yang Anda Beli.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
        <div class="row">
          <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
            <i class="mdi mdi-phone" style="font-size: 38px"></i>
          </div>
          <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10">
            <div class="info-box-content">
              <h4>ONLINE AND OFFLINE SUPPORT</h4>
              <p>Kami Akan Selalu Mensupport Anda</p>
            </div>
          </div>
        </div>
      </div>
     </div>
   </div> 
  <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2"></div>
</div>

<div class="row">
  <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
    <div class="card">
      <div class="card-header">
        <h4>IWS SHOP</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <form method="get" class="col-sm-12" name="form-search">
            <div class="input-group">
              <input type="hidden" name="cat" value="<?=get('cat')?>">
              <input type="text" class="form-control" name="q" value="<?=get('q')?>" placeholder="Cari Produk">
              <span class="input-group-btn">
                <button class="btn btn-default" type="submit"><span class="mdi mdi-magnify"></span></button>
              </span>
            </div>
          </form> 

          <div class="left-navigation">
            <hr>
          <h3>Kategori</h3>
            <?php 
              $get_cat = $this->db->get_where('tb_produkcat', ['produkcat_sub' => 0]);
              foreach ($get_cat->result() as $category) {
                $url = '?cat=';
                if ($category->produkcat_id != '1'){
                  $url .= $category->produkcat_id.'';
                }
            ?>
                <ul class="list">
                  <h5><strong><a style="color: #465157" href="<?=$url?>"><?=$category->produkcat_nama?></a></strong>
                  </h5>
                  <?php 
                    $get_sub_cat = $this->db->get_where('tb_produkcat', ['produkcat_sub' => $category->produkcat_id]);
                    foreach ($get_sub_cat->result() as $subcategory) {
                  ?>
                      <li><a style="color: #333" href="?cat=<?=$subcategory->produkcat_id?>"><?=$subcategory->produkcat_nama?><label class="float-right">
                      <?php echo '(';
                      $this->db->join('tb_promo', 'promo_produkid = produk_id', 'left');
                      $this->db->join('tb_produkcategory', 'produkcategory_produk = produk_id', 'left');
                      $this->db->where('produk_sell', 'Y');
                      if ($subcategory->produkcat_nama == 'PROMO'){
                        $this->db->where('DATE(promo_end) >= ', date('Y-m-d'));
                      }
                      $this->db->where('produkcategory_category', $subcategory->produkcat_id);
                      echo $this->db->get('tb_produk')->num_rows().')'; ?>
                    </label></a></li>
                  <?php } ?>
                </ul>
              <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
    <div class="card">
      <div class="card-body">
        <!-- SLIDE -->
        <div class="mb-3 owl-carousel owl-carousel-lazy owl-theme owl-theme-light hidden-phone">
          <?php 
            $get_slide = $this->db->get_where('tb_slide', ['slide_position' => 'produk', 'slide_show' => 'Y']);
            foreach ($get_slide->result() as $slide) {
              echo '<div><img src="'.base_url('assets/uploads/slide/'.$slide->slide_image).'"></div>';  
            }
          ?>
        </div>

        <?php 
          $this->db->where('produk_sell', 'Y');
          $total_semua_produk = $this->db->get('tb_produk')->num_rows();

          $this->db->join('tb_promo', 'promo_produkid = produk_id', 'left');
          if (get('cat')){
            $this->db->join('tb_produkcategory', 'produkcategory_produk = produk_id', 'left');
            $this->db->where('produkcategory_category', get('cat'));
            if (get('cat') == '8'){
              $this->db->where('DATE(promo_end) >= ', date('Y-m-d'));
            }
          }
          if (get('q')){
            $this->db->like('produk_nama', get('q'), 'BOTH');
          }
          $this->db->where('produk_sell', 'Y');
          $getDB = $this->db->get('tb_produk');
          $total_produk = $getDB->num_rows();
        ?>
        <div class="row p-2 text-right" style="background: #dbe0ef; margin: -12px 1px 10px 1px">
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            Total <b class="text-danger"><?=$total_produk?></b> dari <b><?=$total_semua_produk?></b> produk kami
          </div>
        </div>
        <div class="row">
          <?php 
            foreach ($getDB->result() as $produk) {
            $title = ''; 
            $banner = false;

            $jumlah = $produk->produk_stok;
            $cek_taken = $this->db->get_where('tb_take', ['take_produk' => $produk->produk_id]);
            if ($cek_taken->num_rows() > 0){
              $jumlah -= $cek_taken->num_rows();
            }
            // if ($produk->promo_promo == 'BUY1GET1'){ 
            //   $get_pin = $this->db->get_where('tb_pin', ['generate_produkid' => '1']);
            //   if ($get_pin->num_rows() < $produk->promo_limit){
            //     $banner = true;
            //     $title = 'Promo Mulai '.date('d-F-Y', strtotime($produk->promo_start)).' hingga '.date('d-F-Y', strtotime($produk->promo_end));
            //   }
            // }
          ?>
          <div class="col-md-4 col-sm-6">
            <div class="product-grid2">
              <div class="product-image2">
                <a href="javascript:void(0)" title="<?=$title?>" style="cursor: default;">
                  <?php if ($banner){?>
                    <img class="promo_banner" alt="Trending" src="<?=base_url('assets/img/buy1get1.png')?>">
                  <?php } ?>
                  <img class="pic-1" src="<?=base_url('assets/uploads/produk/'.$produk->produk_image)?>">
                  <?php 
                    $subimage = 'img-default.png';
                    if ($produk->produk_subimage != ''){
                      $sub = explode(',', $produk->produk_subimage);
                      $subimage = (isset($sub[0]))? $sub[0] : $produk->produk_subimage; 
                    }
                  ?>
                  <img class="pic-2" src="<?=base_url('assets/uploads/produk/'.$subimage)?>">
                </a>
                <ul class="social">
                  <!-- <li><button type="button" data-tip="Lihat Detail"><i class="fa fa-eye"></i></button></li> -->
                  <!-- <?php // if ($jumlah > 1){ ?>
                    <li><button type="button" data-tip="Masukkan Keranjang" onclick="buyItem('<?=$produk->produk_id?>')"><i class="fa fa-shopping-cart"></i></button></li>
                  <?php // }else{ ?>
                    <li><button type="button" data-tip="Stok Kosong" style="cursor: not-allowed;" ><i class="fa fa-shopping-cart"></i></button></li>
                  <?php // } ?> -->
                </ul>
                <?php if ($jumlah > 1){ ?>
                  <button type="button" style="cursor: pointer;" class="add-to-cart" onclick="buyItem('<?=$produk->produk_id?>')">Masukkan Keranjang</button>
                <?php }else{ ?>
                  <button type="button" class="add-to-cart" style="cursor: not-allowed;" >Stok Kosong</button>
                <?php } ?>
              </div>
              <div class="product-content">
                <h3 class="title"><a href="#"><?=$produk->produk_nama?></a></h3>
                <span class="price"><?=uang($produk->produk_harga)?></span>
              </div>
            </div>
          </div>
        <?php } ?>

        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  function buyItem(produkId) {
    $('body').loading();
    $.ajax({
      url: '<?=base_url('user/apis/usermodel/buyItem')?>',
      type: 'get',
      dataType: 'json',
      data: {produkId},
    })
    .done(function(data) {
      Swal.fire({
        position: 'top-end',
        type: data.type,
        icon: data.type,
        title: data.message,
        showConfirmButton: false,
        timer: 1500
      }).then(function(){
        $(".shopping_cart").load(" .shopping_cart > *");
      })
    })
    .always(function() {
      $('body').loading('stop');
    });
    
  }

  var owl = $('.owl-carousel');
  owl.owlCarousel({
      items:1,
      loop:true,
      margin:10,
      animateOut: 'fadeOut',
      autoplay:true,
      autoplayTimeout:5000,
      autoplayHoverPause:true
  });

    $('label.tree-toggler').click(function () {
        $(this).parent().children('ul.tree').toggle(300);
    });

</script>