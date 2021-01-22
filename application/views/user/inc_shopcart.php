
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-cart"></i> BELANJA</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Belanja</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <a class="btn btn-success text-white m-2" data-toggle="modal" data-title="Pengiriman" style="float: right;" data-href="<?=site_url('user/modal/user_checkout')?>" data-target="#ajax-modal"><i class="mdi mdi-shopping"></i> Lakukan Pembayaran</a>
        <div class="table-responsive table-cart">

          <table class="table table-hover">
            <thead>
              <tr>
                <th>IMG</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>QTY</th>
                <th>OPTION</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($this->cart->contents() as $items): ?>
                <tr>
                  <td>
                    <?php if ($this->cart->has_options($items['rowid']) == TRUE):
                      $img = $this->cart->product_options($items['rowid'])['image']?>
                    <img class="img-responsive" style="max-width: 50px" src="<?php echo base_url('assets/uploads/produk/'.$img) ?>">
                  <?php  endif; ?>
                  </td>
                  <?php if ($items['diskon']){ ?>
                    <td><h5 class="message-title"><?=$items['name'];?></h5> Discount : <?=$items['diskon'].'%'?></td>
                    <td><span style="text-decoration: line-through; font-style: italic;"><?=uang($items['price']*$items['qty']+($items['price']*$items['qty']*$items['diskon']/100))?></span><br><?=uang($items['price']*$items['qty'])?></td>
                  <?php }else{ ?>
                    <td><h5 class="message-title"><?=$items['name'];?></h5></td>
                    <td><?=uang($items['price']*$items['qty'])?></td>
                  <?php } ?>
                  <td>
                    <div class="row">
                      <div class="col-6">
                        <?=$items['qty']?>
                      </div>
                      <?php if($items['maxbuy'] != 1){ ?>
                        <div class="col-6">
                          <i class="mdi mdi-plus font-20" onclick="changeQty('plus', '<?=$items['rowid']?>')" data-id="<?=$items['rowid']?>" style="cursor: pointer;"></i>
                          <i class="mdi mdi-minus font-20" onclick="changeQty('minus', '<?=$items['rowid']?>')" data-id="<?=$items['rowid']?>" style="cursor: pointer;"></i>
                        </div>
                      <?php } ?>
                    </div>
                  </td>
                  <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem('<?=$items['rowid']?>')"><i class="mdi mdi-delete"></i></button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <a class="nav-link text-center m-b-5" href="<?=base_url('page/shop')?>"> <strong>Lanjutkan Belanja</strong> <i class="fa fa-angle-right"></i> </a>

          <p class="text-center">
            <input type="checkbox" checked="" disabled="" >
            Dengan ini saya menyatakan untuk setuju dengan 
            <a  
              href="javascript:void(0)" 
              data-toggle="modal" 
              data-modalsize="modal-lg"
              data-title="TERM AND CONDITION REFUND POLICY" 
              data-href="<?=site_url('user/modal/tcrefund')?>"
              data-target="#ajax-modal"
            >Term and Condition Refund Policy</a> IWS UNITED dan juga 

            <a href="<?=base_url('kode_etik')?>" target="_blank">Kode Etik IWS United</a>
          </p>
          <script type="text/javascript">
            function changeQty(option, rowID){
              $('body').loading();
              $.ajax({
                url: '<?=base_url('shopdata/change_item')?>',
                type: 'get',
                dataType: 'json',
                data: {option, rowID},
              })
              .done(function(data) {
                if (data.status == false){
                  Swal.fire({
                    position: 'top-end',
                    type: 'warning',
                    icon: 'warning',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 1500
                  });
                }
                $(".shopping_cart").load(" .shopping_cart > *");
                $(".table-cart").load(" .table-cart > *");
              })
              .always(function(){
                $('body').loading('stop');
              })
            }

            function deleteItem(rowID) {
              Swal.fire({
                title: 'Hapus Item ',
                text: "Yakin menghapus item ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
              }).then((result) => {
                if (result.value) {
                  $('body').loading();
                  $.ajax({  
                    url: '<?=base_url('shopdata/deleteItem')?>', 
                    type: 'get',
                    dataType: 'json',
                    data: {rowID},
                  })
                  .done(function() {
                    $(".table-cart").load(" .table-cart > *");
                    $(".shopping_cart").load(" .shopping_cart > *");
                  })
                  .always(function() {
                    $('body').loading('stop');
                  })
                }
              }) 
            }
          </script>

        </div>
      </div>
    </div>
  </div>
</div>