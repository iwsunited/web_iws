<style type="text/css">
  .envelope {
    padding: 1em;
    border: 1em solid transparent;
    background: linear-gradient(white, white)
                padding-box,
                repeating-linear-gradient(-45deg,
                #f69ec4 0, #f69ec4 12.5%,
                transparent 0, transparent 25%,
                #7eb4e2 0, #7eb4e2 37.5%,
                transparent 0, transparent 50%)
                0 / 5em 5em;
}
</style>
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="fa fa-shopping-bag"></i> PESANAN SAYA</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pesanan Saya</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<?php 
  $this->db->order_by('sale_id', 'desc');
  $this->db->where('sale_secureid', secureid());
  $get_sale = $this->db->get('master_sale');
  $all = [];
  $unpaid = [];
  $proses = [];
  $kirim = [];
  $sukses = [];
  $batal = [];
  $no = 1;
  $status_view = '-';
  foreach ($get_sale->result() as $data) {
    $no = $data->sale_id;
    if (count($all) != 10){
      $all[$no] = $data;
    }
    if ($data->sale_status == 'belum_bayar'){
      if (count($unpaid) != 10){
        $unpaid[$no] = $data;
      }
    }else if ($data->sale_status == 'sukses'){
      if ($data->sale_statuskurir == 'on_transit'){
        if (count($kirim) != 10){
          $kirim[$no] = $data;
        }
      }else if (($data->sale_statuskurir == 'cetak') || ($data->sale_statuskurir == 'resi')){
        if (count($proses) != 10){
          $proses[$no] = $data;
        }
      }else{
        if (count($sukses) != 10){
          $sukses[$no] = $data;
        }
      }
    }else if ($data->sale_status == 'proses'){
      if (count($proses) != 10){
        $proses[$no] = $data;
      }
    }else{
      if (count($batal) != 10){
        $batal[$no] = $data;
      }
    }
  }
  $get_detail = $no;
?>
  
<div class="row data_pembelian" style="display: <?=(get('todo') == 'show_detail')? 'none' : ''?>">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <section id="tabs" class="project-tab">
          <div class="row">
            <div class="col-md-12">
              <nav>
                <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                  <a data-id="2" class="nav-item nav-link type <?=((get('type') == '2') || (get('type') == '') )? 'active' : ''?>" id="nav-unpaid-tab" data-toggle="tab" href="#nav-unpaid" role="tab" aria-controls="nav-unpaid" aria-selected="false">Belum Bayar <span class="text-danger"><?=(count($unpaid) != 0)? '('.count($unpaid).')' : '' ?></span></a>
                  <a data-id="3" class="nav-item nav-link type <?=(get('type') == '3')? 'active' : ''?>" id="nav-proses-tab" data-toggle="tab" href="#nav-proses" role="tab" aria-controls="nav-proses" aria-selected="false">Diproses <span class="text-danger"><?=(count($proses) != 0)? '('.count($proses).')' : '' ?></span></a>
                  <a data-id="4" class="nav-item nav-link type <?=(get('type') == '4')? 'active' : ''?>" id="nav-kirim-tab" data-toggle="tab" href="#nav-kirim" role="tab" aria-controls="nav-kirim" aria-selected="false">Kirim <span class="text-danger"><?=(count($kirim) != 0)? '('.count($kirim).')' : '' ?></span></a>
                  <a data-id="5" class="nav-item nav-link type <?=(get('type') == '5')? 'active' : ''?>" id="nav-sukses-tab" data-toggle="tab" href="#nav-sukses" role="tab" aria-controls="nav-sukses" aria-selected="false">Selesai</a>
                  <a data-id="6" class="nav-item nav-link type <?=(get('type') == '6')? 'active' : ''?>" id="nav-batal-tab" data-toggle="tab" href="#nav-batal" role="tab" aria-controls="nav-batal" aria-selected="false">Dibatalkan</a>
                </div>
              </nav>
              <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade <?=((get('type') == '') || (get('type') == '2'))? 'show active' : ''?>" id="nav-unpaid" role="tabpanel" aria-labelledby="nav-unpaid-tab">
                  <?php 
                    foreach ($unpaid as $data_unpaid) :
                  ?>
                      <div class="card bg-light">
                        <div class="card-body" style="border-bottom: 1px solid #ebebeb">
                          <div class="row mb-2" style="border-bottom: 1px solid #ebebeb">
                            <div class="col-sm-6">
                              <h6 class="card-title"><?=strtoupper($data_unpaid->sale_orderid)?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                              <span class="text-danger"><?=strtoupper(humanize($data_unpaid->sale_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_unpaid->sale_datapembelian) as $item) {
                              $produk_image = base_url('assets/uploads/produk/img-default.png');
                              if (file_exists('assets/uploads/produk/'.$item->options->image)){
                                $produk_image = base_url('assets/uploads/produk/'.$item->options->image);
                              }
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=$produk_image?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
                            </div>
                            <div class="col-sm-7 col-md-7 col-lg-7">
                              <label><?=$item->name?></label> <br>
                              <label>x <?=$item->qty?></label>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 text-right text-danger">
                              <label><?=uang($item->price)?></label> <br>
                              <label></label>
                            </div>
                          </div>
                          <?php } ?>
                          <div class="row mb-1">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px">
                                <?php 
                                  $ongkir_unpaid = $data_unpaid->sale_ongkir;
                                  $harga_unpaid = $data_unpaid->sale_price;
                                  if ($data_unpaid->sale_discount != 0){
                                    $this->db->where('voucher_code', $data_unpaid->sale_voucher);
                                    $this->db->where('voucher_status', 'T');
                                    $voucher = $this->db->get('master_voucher')->row();
                                    if ($voucher->voucher_type == 'free_ongkir'){
                                      $hasil_ongkirx = $ongkir_unpaid - $data_unpaid->sale_discount;
                                      $ongkir_unpaid = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
                                    }else if ($voucher->voucher_type == 'minus_sale'){
                                      $harga_unpaid = $harga_unpaid - $data_unpaid->sale_discount;
                                    }
                                  }
                                ?>
                                <?=uang($harga_unpaid + $data_unpaid->sale_biayalain + $ongkir_unpaid)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <button type="button" class="btn btn-primary " data-toggle="modal" data-title="Lakukan Pembayaran" data-href="<?=base_url('user/modal/modal_pembayaran?id='.$data_unpaid->sale_id)?>" class="btn btn-sm btn-info ml-1" data-target="#payment_modal" data-id="<?=$data_unpaid->sale_id?>">Bayar Sekarang</button>
                            <button type="button" class="btn btn-dark detail" data-id="<?=$data_unpaid->sale_id?>">Lihat Rincian</button>
                            <button type="button" class="btn btn-danger batal" data-id="<?=$data_unpaid->sale_id?>">Batalkan Pesanan</button>
                          </div>
                        </div>
                      </div>
                  <?php endforeach; ?>
                </div>
                <div class="tab-pane fade <?=(get('type') == '3')? 'show active' : ''?>" id="nav-proses" role="tabpanel" aria-labelledby="nav-proses-tab">
                  <?php 
                    foreach ($proses as $data_proses) :
                  ?>
                      <div class="card bg-light">
                        <div class="card-body" style="border-bottom: 1px solid #ebebeb">
                          <div class="row mb-2" style="border-bottom: 1px solid #ebebeb">
                            <div class="col-sm-6">
                              <h6 class="card-title"><?=strtoupper($data_proses->sale_orderid)?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                              <span class="text-danger">
                                <?php 
                                $default_status = $data_proses->sale_status;
                                  if (($data_proses->sale_status == 'sukses') && (($data_proses->sale_statuskurir == 'cetak') || ($data_proses->sale_statuskurir == 'resi'))){
                                    $default_status = 'Sedang Dikemas';
                                  }
                                ?>
                                <?=strtoupper(humanize($default_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_proses->sale_datapembelian) as $item) {
                              $produk_image = base_url('assets/uploads/produk/img-default.png');
                              if (file_exists('assets/uploads/produk/'.$item->options->image)){
                                $produk_image = base_url('assets/uploads/produk/'.$item->options->image);
                              }
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=$produk_image?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
                            </div>
                            <div class="col-sm-7 col-md-7 col-lg-7">
                              <label><?=$item->name?></label> <br>
                              <label>x <?=$item->qty?></label>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 text-right text-danger">
                              <label><?=uang($item->price)?></label> <br>
                              <label></label>
                            </div>
                          </div>
                          <?php } ?>
                          <div class="row mb-1">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px">
                                <?php 
                                  $ongkir_proses = $data_proses->sale_ongkir;
                                  $harga_proses = $data_proses->sale_price;
                                  if ($data_proses->sale_discount != 0){
                                    $this->db->where('voucher_code', $data_proses->sale_voucher);
                                    $this->db->where('voucher_status', 'T');
                                    $voucher = $this->db->get('master_voucher')->row();
                                    if ($voucher->voucher_type == 'free_ongkir'){
                                      $hasil_ongkirx = $ongkir_proses - $data_proses->sale_discount;
                                      $ongkir_proses = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
                                    }else if ($voucher->voucher_type == 'minus_sale'){
                                      $harga_proses = $harga_proses - $data_proses->sale_discount;
                                    }
                                  }
                                ?>
                                <?=uang($harga_proses + $data_proses->sale_biayalain + $ongkir_proses)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <button type="button" class="btn btn-dark detail" data-id="<?=$data_proses->sale_id?>">Lihat Rincian</button>
                          </div>
                        </div>
                      </div>
                  <?php endforeach; ?>
                </div>

                <div class="tab-pane fade <?=(get('type') == '4')? 'show active' : ''?>" id="nav-kirim" role="tabpanel" aria-labelledby="nav-kirim-tab">
                  <?php 
                    foreach ($kirim as $data_kirim) :
                  ?>
                      <div class="card bg-light">
                        <div class="card-body" style="border-bottom: 1px solid #ebebeb">
                          <div class="row mb-2" style="border-bottom: 1px solid #ebebeb">
                            <div class="col-sm-6">
                              <h6 class="card-title"><?=strtoupper($data_kirim->sale_orderid)?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                              <span class="text-danger">
                                <?php 
                                $default_status = $data_kirim->sale_status;
                                  if (($data_kirim->sale_status == 'sukses') && ($data_kirim->sale_statuskurir == 'on_transit')){
                                    $default_status = 'Kirim';
                                  }
                                ?>
                                <?=strtoupper(humanize($default_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_kirim->sale_datapembelian) as $item) {
                              $produk_image = base_url('assets/uploads/produk/img-default.png');
                              if (file_exists('assets/uploads/produk/'.$item->options->image)){
                                $produk_image = base_url('assets/uploads/produk/'.$item->options->image);
                              }
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=$produk_image?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
                            </div>
                            <div class="col-sm-7 col-md-7 col-lg-7">
                              <label><?=$item->name?></label> <br>
                              <label>x <?=$item->qty?></label>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 text-right text-danger">
                              <label><?=uang($item->price)?></label> <br>
                              <label></label>
                            </div>
                          </div>
                          <?php } ?>
                          <div class="row mb-1">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px">
                                <?php 
                                  $ongkir_kirim = $data_kirim->sale_ongkir;
                                  $harga_kirim = $data_kirim->sale_price;
                                  if ($data_kirim->sale_discount != 0){
                                    $this->db->where('voucher_code', $data_kirim->sale_voucher);
                                    $this->db->where('voucher_status', 'T');
                                    $voucher = $this->db->get('master_voucher')->row();
                                    if ($voucher->voucher_type == 'free_ongkir'){
                                      $hasil_ongkirx = $ongkir_kirim - $data_kirim->sale_discount;
                                      $ongkir_kirim = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
                                    }else if ($voucher->voucher_type == 'minus_sale'){
                                      $harga_kirim = $harga_kirim - $data_kirim->sale_discount;
                                    }
                                  }
                                ?>
                                <?=uang($harga_kirim + $data_kirim->sale_biayalain + $ongkir_kirim)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <button type="button" class="btn btn-primary " data-toggle="modal" data-title="Lacak Pengiriman" data-href="<?=base_url('user/modal/modal_lacak?id='.$data_kirim->sale_id)?>" class="btn btn-sm btn-info ml-1" data-target="#ajax-modal" data-id="<?=$data_kirim->sale_id?>">Lacak Kiriman</button>
                            <button type="button" class="btn btn-dark detail" data-id="<?=$data_kirim->sale_id?>">Lihat Rincian</button>
                            <button type="button" class="btn btn-success terima" data-id="<?=$data_kirim->sale_id?>">Konfirmasi Terima</button>
                          </div>
                        </div>
                      </div>
                  <?php endforeach; ?>
                </div>
                <div class="tab-pane fade <?=(get('type') == '5')? 'show active' : ''?>" id="nav-sukses" role="tabpanel" aria-labelledby="nav-sukses-tab">
                  <?php 
                    foreach ($sukses as $data_sukses) :
                  ?>
                      <div class="card bg-light">
                        <div class="card-body" style="border-bottom: 1px solid #ebebeb">
                          <div class="row mb-2" style="border-bottom: 1px solid #ebebeb">
                            <div class="col-sm-6">
                              <h6 class="card-title"><?=strtoupper($data_sukses->sale_orderid)?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                              <span class="text-danger">
                                <?=strtoupper(humanize($data_sukses->sale_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_sukses->sale_datapembelian) as $item) {
                              $produk_image = base_url('assets/uploads/produk/img-default.png');
                              if (file_exists('assets/uploads/produk/'.$item->options->image)){
                                $produk_image = base_url('assets/uploads/produk/'.$item->options->image);
                              }
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=$produk_image?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
                            </div>
                            <div class="col-sm-7 col-md-7 col-lg-7">
                              <label><?=$item->name?></label> <br>
                              <label>x <?=$item->qty?></label>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 text-right text-danger">
                              <label><?=uang($item->price)?></label> <br>
                              <label></label>
                            </div>
                          </div>
                          <?php } ?>
                          <div class="row mb-1">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px">
                                <?php 
                                  $ongkir_sukses = $data_sukses->sale_ongkir;
                                  $harga_sukses = $data_sukses->sale_price;
                                  if ($data_sukses->sale_discount != 0){
                                    $this->db->where('voucher_code', $data_sukses->sale_voucher);
                                    $this->db->where('voucher_status', 'T');
                                    $voucher = $this->db->get('master_voucher')->row();
                                    if ($voucher->voucher_type == 'free_ongkir'){
                                      $hasil_ongkirx = $ongkir_sukses - $data_sukses->sale_discount;
                                      $ongkir_sukses = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
                                    }else if ($voucher->voucher_type == 'minus_sale'){
                                      $harga_sukses = $harga_sukses - $data_sukses->sale_discount;
                                    }
                                  }
                                ?>
                                <?=uang($ongkir_sukses + $data_sukses->sale_biayalain + $harga_sukses)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <button type="button" class="btn btn-primary " data-toggle="modal" data-title="Lacak Pengiriman" data-href="<?=base_url('user/modal/modal_lacak?id='.$data_sukses->sale_id)?>" class="btn btn-sm btn-info ml-1" data-target="#ajax-modal" data-id="<?=$data_sukses->sale_id?>">Lacak Kiriman</button>
                            <button type="button" class="btn btn-dark detail" data-id="<?=$data_sukses->sale_id?>">Lihat Rincian</button>
                          </div>
                        </div>
                      </div>
                  <?php endforeach; ?>
                </div>
                <div class="tab-pane fade <?=(get('type') == '6')? 'show active' : ''?>" id="nav-batal" role="tabpanel" aria-labelledby="nav-batal-tab">
                  <?php 
                    foreach ($batal as $data_batal) :
                  ?>
                      <div class="card bg-light">
                        <div class="card-body" style="border-bottom: 1px solid #ebebeb">
                          <div class="row mb-2" style="border-bottom: 1px solid #ebebeb">
                            <div class="col-sm-6">
                              <h6 class="card-title"><?=strtoupper($data_batal->sale_orderid)?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                              <span class="text-danger"><?=strtoupper(humanize($data_batal->sale_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_batal->sale_datapembelian) as $item) {
                              $produk_image = base_url('assets/uploads/produk/img-default.png');
                              if (file_exists('assets/uploads/produk/'.$item->options->image)){
                                $produk_image = base_url('assets/uploads/produk/'.$item->options->image);
                              }
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=$produk_image?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
                            </div>
                            <div class="col-sm-7 col-md-7 col-lg-7">
                              <label><?=$item->name?></label> <br>
                              <label>x <?=$item->qty?></label>
                            </div>
                            <div class="col-sm-4 col-md-4 col-lg-4 text-right text-danger">
                              <label><?=uang($item->price)?></label> <br>
                              <label></label>
                            </div>
                          </div>
                          <?php } ?>
                          <div class="row mb-1">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px">
                                <?php
                                  $ongkir_batal = $data_batal->sale_ongkir;
                                  $harga_batal = $data_batal->sale_price;
                                  if ($data_batal->sale_discount != 0){
                                    $this->db->where('voucher_code', $data_batal->sale_voucher);
                                    $this->db->where('voucher_status', 'T');
                                    $voucher = $this->db->get('master_voucher')->row();
                                    if ($voucher->voucher_type == 'free_ongkir'){
                                      $hasil_ongkirx = $ongkir_batal - $data_batal->sale_discount;
                                      $ongkir_batal = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
                                    }else if ($voucher->voucher_type == 'minus_sale'){
                                      $harga_batal = $harga_batal - $data_batal->sale_discount;
                                    }
                                  }
                                ?>
                                <?=uang($ongkir_batal + $data_batal->sale_biayalain + $harga_batal)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <!-- <button type="button" class="btn btn-primary beli" data-id="<?=$data_batal->sale_id?>">Beli Lagi</button> -->
                            <button type="button" class="btn btn-dark detail" data-id="<?=$data_batal->sale_id?>">Lihat Rincian</button>
                          </div>
                        </div>
                      </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</div>

<div class="row detail_pembelian" style="display: <?=(get('todo') == 'show_detail')? '' : 'none'?>">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card">
      <div class="card-body">
        <?php 
          $get_detail = get('detail_id');
          $data_detail = $all[$get_detail];
          $sale_price = $data_detail->sale_price;
          $sale_ongkir = $data_detail->sale_ongkir;
          $sale_discount = $data_detail->sale_discount;
          $sale_biayalain = $data_detail->sale_biayalain;
        ?>
        <div class="row">
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            <a href="javascript:void(0)" class="back_button"><i class="fa fa-chevron-left"></i> Kembali</a>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-right">
            No. Pesanan <?=$data_detail->sale_orderid?>
          </div>
        </div>

        <div class="col-lg-12 envelope">
          <div><h4>Alamat Pengiriman</h4> </div>
          <p class="card-text">
            <?php
              if ($data_detail->sale_pengiriman == 'ambil'){
                echo 'Dapat di ambil di Kantor Pusat kami <br> Dapat di ambil pada jam kantor kami di jam 9 Pagi hingga jam 6 Sore'; 
              }else{
                $data_member = json_decode($data_detail->sale_datamember);
                echo $data_member->member_name;echo '<br>';
                echo '(+62) '.$data_member->member_telf;echo '<br>';
                $provinsi = $this->db->get_where('master_provinsi', ['provinsi_id' => $data_member->member_provinsi])->row()->provinsi_nama;
                $city = $this->db->get_where('master_city', ['city_id' => $data_member->member_kota])->row()->city_name;
                echo $data_member->member_alamat.', '.$provinsi.', '.$city.', '.$data_member->member_pos;
              }
            ?>
          </p>
        </div>

        <h4>Data Pembelian </h4>
        <?php 
          foreach (json_decode($data_detail->sale_datapembelian) as $item) {
            $produk_image = base_url('assets/uploads/produk/img-default.png');
            if (file_exists('assets/uploads/produk/'.$item->options->image)){
              $produk_image = base_url('assets/uploads/produk/'.$item->options->image);
            }
        ?>
        <div class="row mb-1">
          <div class="col-sm-2 col-md-2 col-lg-2">
            <img src="<?=$produk_image?>" class="card-img-top" alt="">
          </div>
          <div class="col-sm-7 col-md-7 col-lg-7">
            <label><?=$item->name?></label> <br>
            <label>x <?=$item->qty?></label>
          </div>
          <div class="col-sm-3 col-md-3 col-lg-3 text-right text-danger">
            <label><?=uang($item->price)?></label> <br>
            <label></label>
          </div>
        </div>
        <?php } ?>
        <hr>
        <div class="row">
          <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
            Sub Total Pembelian : 
          </div>
          <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
            <?=uang($sale_price)?>
          </div>
          <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
            Pengiriman : 
          </div>
          <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
            <?=uang($sale_ongkir)?>
          </div>
          <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
            Voucher : 
          </div>
          <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
            <?php
              echo '- '.uang($sale_discount);
              if ($sale_discount != 0){
                echo ' ('.$data_detail->sale_voucher.')';
              }
            ?>
          </div>
          <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right">
            Biaya Penanganan : 
          </div>
          <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right">
            <?=uang($sale_biayalain)?>
          </div>
          <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 text-right" style="border-top: 1px solid #ebebeb">
            Total : 
          </div>
          <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-right text-danger" style="border-top: 1px solid #ebebeb; font-size: 20px">
            <?php 
              // cek voucher
              if ($sale_discount != 0){
                $this->db->where('voucher_code', $data_detail->sale_voucher);
                $this->db->where('voucher_status', 'T');
                $voucher = $this->db->get('master_voucher')->row();
                if ($voucher->voucher_type == 'free_ongkir'){
                  $hasil_ongkirx = $sale_ongkir - $sale_discount;
                  $sale_ongkir = ($hasil_ongkirx < 1)? 0 : $hasil_ongkirx;
                }else if ($voucher->voucher_type == 'minus_sale'){
                  $sale_price = $sale_price - $sale_discount;
                }
              }
            ?>
            <?=uang($sale_price + $sale_ongkir + $sale_biayalain)?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  // ubah

  $('.type').click(function(event) {
    data = $(this).data('id');
    window.history.replaceState(null, null, "?type="+data);
  });

  $('.back_button').click(function(event) {
    history.go(-1);
  });

  $('.detail').click(function(event) {
    id_sale = $(this).data('id');
    location.href='?todo=show_detail&detail_id='+id_sale;
  });

  $('.terima').click(function(event) {
    sale_id = $(this).data('id');
    Swal.fire({
      title: '<strong>Konfirmasi Terima Barang</strong>',
      icon: 'info',
      html: 'Apakah Anda Sudah menerima Produk',
      showCloseButton: true,
      showCancelButton: true,
      focusConfirm: true,
      confirmButtonText:
        '<i class="fa fa-thumbs-up"></i> Sudah!',
      confirmButtonAriaLabel: 'Sudah diterima!',
      cancelButtonText:
        'Belum'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('shopdata/konfirm_terima')?>',
          type: 'post',
          dataType: 'json',
          data: {sale_id},
        })
        .done(function() {
          Swal.fire(
            'Produk Diterima!',
            'Terima Kasih.',
            'success'
          ).then(() => {
            location.href='<?=base_url('page/shop_history?type=5')?>';
          })
        })
        .always(function(){
          $('body').loading('stop');
        });
      }
    })
  });

  $('.batal').click(function(event) {
    sale_id = $(this).data('id');
    Swal.fire({
      title: '<strong>Batalkan Pesanan</strong>',
      icon: 'error',
      html: 'Apakah Anda yakin akan membatalkan pesanan',
      showCloseButton: true,
      showCancelButton: true,
      focusConfirm: true,
      confirmButtonText: 'Ya!',
      cancelButtonText: 'Tidak'
    }).then((result) => {
      if (result.value) {
        $('body').loading();
        $.ajax({
          url: '<?=base_url('shopdata/batal_beli')?>',
          type: 'post',
          dataType: 'json',
          data: {sale_id},
        })
        .done(function() {
          Swal.fire(
            'Pembatalan Berhasil!',
            'Terima Kasih.',
            'success'
          ).then(() => {
            location.href='<?=base_url('page/shop_history?type=6')?>';
          })
        })
        .always(function(){
          $('body').loading('stop');
        });
      }
    })
  });
</script>