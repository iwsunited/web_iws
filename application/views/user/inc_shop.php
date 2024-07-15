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
  .product-grid2 .product-image2 img{width:100%;height:auto}
  .product-grid2 .social{padding:0;margin:0;position:absolute;bottom:50px;right:25px;z-index:1}
  .product-grid2 .social li{margin:0 0 10px;display:block;transform:translateX(100px);transition:all .5s}
  .product-grid2:hover .social li{transform:translateX(0)}
  .product-grid2:hover .product-content {background: #f4f4f470}

  .product-grid2:hover .social li:nth-child(2){transition-delay:.15s}
  .product-grid2:hover .social li:nth-child(3){transition-delay:.25s}
  .product-grid2 .social li button{cursor:pointer;color:#505050;background-color:#fff;font-size:17px;line-height:45px;text-align:center;height:45px;width:45px;border-radius:50%;display:block;transition:all .3s ease 0s}
  .product-grid2 .social li button:hover{color:#fff;background-color:#3498db;box-shadow:0 0 10px rgba(0,0,0,.5)}
  .product-grid2 .social li button:after,.product-grid2 .social li button:before{content:attr(data-tip);color:#fff;background-color:#000;font-size:12px;line-height:22px;border-radius:3px;padding:0 5px;white-space:nowrap;opacity:0;transform:translateX(-50%);position:absolute;left:50%;top:-30px}
  .product-grid2 .social li button:after{content:'';height:15px;width:15px;border-radius:0;transform:translateX(50%) rotate(45deg);top:-22px;z-index:-1}
  .product-grid2 .social li button:hover:after,.product-grid2 .social li button:hover:before{opacity:1}
  .product-grid2 .add-to-cart{color:#fff;background-color:#404040;font-size:15px;text-align:center;width:100%;padding:10px 0;display:block;position:absolute;left:0;bottom:-100%;transition:all .3s}
  .product-grid2 .add-to-cart:hover{background-color:var(--primary);text-decoration:none}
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
  .lists h5{
     background: #f4f4f470;
  }
  .lists {
    color: #999 !important;
    list-style: none;
    padding-left: 0px;
  }
  .lists::first-line {
      color: #465157 !important;
  }
  .lists> li, .lists> h5 {
      padding: 10px;
  }
  .lists>li:hover {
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
  .discount{
    text-decoration: line-through;
  }
  .sub-title{
    font-size: 10px;
  }
</style>

<div class="row pt-1 ">
  <!-- SLIDE -->
    <div class="col-12 mb-3 owl-carousel owl-carousel-lazy owl-theme owl-theme-light">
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
              $userdata = userdata();
              $get_cat = $this->db->get('master_produkcategory');
              foreach ($get_cat->result() as $category) {
                $url = '?cat=';
                if ($category->produkcategory_id != '1'){
                  $url .= $category->produkcategory_id.'';
                }
                if ($this->session->userdata('type') == 'member'){
                  if ($userdata->secure_serial == 'no_serial'){
                    $this->db->where('produk_type', 'join');
                  }else{
                    // if ($userdata->bv_amount < 2000){
                    //   $this->db->where('produk_type !=', 'join');
                    // }else{
                    //   $this->db->where('produk_type', 'ro');
                    // }
                    if ($userdata->bv_amount < 2000){
                      $this->db->where('produk_type !=', 'join');
                      $this->db->where('produk_bv <=', '1000');
                    }else if ($userdata->bv_amount < 4000){
                      $this->db->where('produk_type !=', 'join');
                      $this->db->where('produk_bv !=', '1000');
                    }else{
                      $this->db->where('produk_type', 'ro');
                    }
                  }
                }
                $this->db->like('produk_cat', $category->produkcategory_id, 'right');
                $this->db->where('produk_stock >', '0');
                $this->db->where('produk_status', 'T');
                if ($category->produkcategory_id == '2'){
                  $this->db->join('master_promo', 'promo_produkid = produk_id', 'left');
                  $this->db->where('DATE(promo_end) >= ', date('Y-m-d'));
                }
                $getDB = $this->db->get('master_produk');
                $total_produk = $getDB->num_rows();
                $displayCat = true;
                if (($category->produkcategory_name == 'PROMO') && ($total_produk == 0)){
                  $displayCat = false;
                }

                if ($displayCat){
            ?>
              <ul class="lists" style="margin-bottom: -6px;">
                <h5>
                  <a style="color: #465157" href="<?=$url?>"><?=$category->produkcategory_name?> 
                  <label class="float-right" style="font-size: 12px">[<?=$total_produk?>]</label>
                  </a>
                </h5>
              </ul>
            <?php }} ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
    <div class="card">
      <div class="card-body">
 
        <?php 
          if ($this->session->userdata('type') == 'member'){
            if ($userdata->secure_serial == 'no_serial'){
              $this->db->where('produk_type', 'join');
            }else{
              if ($userdata->bv_amount < 2000){
                $this->db->where('produk_type !=', 'join');
              }else{
                $this->db->where('produk_type', 'ro');
              }
            }
          } 
          $this->db->where('produk_stock >', '0');
          $this->db->where('produk_status', 'T');

          $total_semua_produk = $this->db->get('master_produk')->num_rows();

          
          if ($this->session->userdata('type') == 'member'){
            if ($userdata->secure_serial == 'no_serial'){
              $this->db->where('produk_type', 'join');
            }else{
              if ($userdata->bv_amount < 2000){
                $this->db->order_by('produk_type', 'desc');
                $this->db->where('produk_type !=', 'join');
                $this->db->where('produk_bv <=', '1000');
              }else if ($userdata->bv_amount < 4000){
                $this->db->order_by('produk_type', 'desc');
                $this->db->where('produk_type !=', 'join');
                $this->db->where('produk_bv !=', '1000');
              }else{
                $this->db->where('produk_type', 'ro');
              }
            }
          }
          $this->db->join('master_promo', 'promo_produkid = produk_id', 'left');
          if (get('cat')){
            $this->db->join('master_produkcategory', 'FIND_IN_SET(produkcategory_id,produk_cat) != 0', 'left');
            $this->db->where('produkcategory_id', get('cat'));
            if (get('cat') == '2'){
              $this->db->where('DATE(promo_end) >= ', date('Y-m-d'));
            }
          }
          if (get('q')){
            $this->db->like('produk_name', get('q'), 'BOTH');
          }
          
          
          $this->db->where('produk_stock >', '0');
          $this->db->where('produk_status', 'T');
          $getDB = $this->db->get('master_produk');
          $total_produk = $getDB->num_rows();
        ?>
        <div class="row p-2 " style="background: #dbe0ef; margin: -12px 1px 10px 1px">
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-left">
            <a href="<?=base_url('page/shopcart')?>" ><i class="fa fa-shopping-cart"></i> Checkout</a>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-right">
            Total <b class="text-danger"><?=$total_produk?></b> dari <b><?=$total_semua_produk?></b> produk
          </div>
        </div>
        <div class="row" id="isine_shop">
          <?php 
            foreach ($getDB->result() as $produk) {
            $title = ''; 
            $banner = false;
            if (($produk->promo_start <= date('Y-m-d H:i:s')) && ($produk->promo_end >= date('Y-m-d H:i:s'))){
              $banner = ($produk->promo_promo == 'buy1get1')? true : false;
            }
            $jumlah = $produk->produk_stock;

            $gambar = base_url('assets/uploads/produk/img-default.png');
            if (file_exists('assets/uploads/produk/'.$produk->produk_image)){
              $gambar = base_url('assets/uploads/produk/'.$produk->produk_image);
            }
            $boleh_beli = true;
            if ($produk->produk_join_amount != 1){ //61466
              $this->db->where('secure_upline', $userdata->secure_id);
              $cek_downline = $this->db->get('master_secure');
              if ($cek_downline->num_rows() > 0){
                $boleh_beli = false;
              }
            }
            $bepe = '';
            $pion = '';
            if ($produk->produk_bv != 0){
              $bepe = 'BV '.bv_number($produk->produk_bv);
            }else{
              $bepe = $produk->produk_point.' POINT';
            }
            if ($boleh_beli == true){
          ?>
          <div class="col-md-4 col-sm-6">
            <div class="product-grid2">
              <div class="product-image2">
                <a href="javascript:void(0)" title="<?=$title?>" style="cursor: default;">
                  <?php if ($banner){?>
                    <img class="promo_banner" alt="Trending" src="<?=base_url('assets/img/buy1get1.png')?>">
                  <?php } ?>
                  <img class="pic-1" src="<?=$gambar?>">
                </a>
                <?php if ($jumlah > 0){ ?>
                  <button type="button" style="cursor: pointer;" class="add-to-cart btn" onclick="buyItem('<?=$produk->produk_id?>')">Masukkan Keranjang</button>
                <?php }else{ ?>
                  <button type="button" class="add-to-cart" style="cursor: not-allowed;" >Stok Kosong</button>
                <?php } ?>
              </div>
              <div class="product-content">
                <h3 class="title"><a href="#"><?=$produk->produk_name?></a></h3>
                <?php if ($produk->produk_discount > 0){ ?>
                <span class="discount"><?=uang($produk->produk_price + ($produk->produk_price *$produk->produk_discount /100))?></span>
                <?php } ?>
                <span class="price"><?=uang($produk->produk_price)?></span> <br>
                <span class="sub-title text-danger"><?=$bepe.''.$pion?></span>
              </div>
            </div>
          </div>
        <?php }} ?>

        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  function buyItem(produkId) {
    $('body').loading();
    $.ajax({
      url: '<?=base_url('shopdata/buyItem')?>',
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
        timer: 5000
      }).then(function(){
        $('#isine_shop').load(" #isine_shop > *");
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