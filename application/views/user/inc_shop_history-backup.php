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
                                /*if ($data_sukses->sale_statuskurir == 'on_transit'){
                                  $status_view = 'Transit';
                                }else if ($data_sukses->sale_statuskurir == 'sukses'){
                                  $status_view = 'Sukses';
                                }else if (($data_sukses->sale_statuskurir == 'cetak') || ($data_sukses->sale_statuskurir == 'resi')){
                                  $status_view = 'Proses Kirim';
                                }else{
                                  $status_view = 'Sukses';
                                }*/
                                ?>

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
        $unpaid['status'] = 'Belum Bayar';
      }
    }else if ($data->sale_status == 'proses'){
      if (count($proses) != 10){
        $proses[$no] = $data;
        $proses['status'] = 'Proses';
      }
    }else if ($data->sale_status == 'sukses'){
      if ($data->sale_statuskurir == 'on_transit'){
        if (count($kirim) != 10){
          $kirim[$no] = $data;
          $kirim['status'] = 'Transit';
        }
      }else if ($data->sale_statuskurir == 'sukses'){
        if (count($sukses) != 10){
          $sukses[$no] = $data;
          $sukses['status'] = 'Sukses';
        }
      }else if (($data->sale_statuskurir == 'cetak') || ($data->sale_statuskurir == 'resi')){
        if (count($proses) != 10){
          $proses[$no] = $data;
          $proses['status'] = 'Proses Kirim';
        }
      }else{
        if (count($sukses) != 10){
          $sukses[$no] = $data;
          $sukses['status'] = 'Sukses';
        }
      }
    }else{
      if (count($batal) != 10){
        $batal[$no] = $data;
        $batal['status'] = 'Batal';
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
                  <!-- <a data-id="1" class="nav-item nav-link type <?=((get('type') == '1') || (get('type') == '') )? 'active' : ''?>" id="nav-all-tab" data-toggle="tab" href="#nav-all" role="tab" aria-controls="nav-all" aria-selected="true">Semua</a> -->
                  <a data-id="2" class="nav-item nav-link type <?=((get('type') == '2') || (get('type') == '') )? 'active' : ''?>" id="nav-unpaid-tab" data-toggle="tab" href="#nav-unpaid" role="tab" aria-controls="nav-unpaid" aria-selected="false">Belum Bayar <span class="text-danger"><?=(count($unpaid) != 0)? '('.count($unpaid).')' : '' ?></span></a>
                  <a data-id="3" class="nav-item nav-link type <?=(get('type') == '3')? 'active' : ''?>" id="nav-proses-tab" data-toggle="tab" href="#nav-proses" role="tab" aria-controls="nav-proses" aria-selected="false">Diproses <span class="text-danger"><?=(count($proses) != 0)? '('.count($proses).')' : '' ?></span></a>
                  <a data-id="4" class="nav-item nav-link type <?=(get('type') == '4')? 'active' : ''?>" id="nav-kirim-tab" data-toggle="tab" href="#nav-kirim" role="tab" aria-controls="nav-kirim" aria-selected="false">kirim <span class="text-danger"><?=(count($kirim) != 0)? '('.count($kirim).')' : '' ?></span></a>
                  <a data-id="5" class="nav-item nav-link type <?=(get('type') == '5')? 'active' : ''?>" id="nav-sukses-tab" data-toggle="tab" href="#nav-sukses" role="tab" aria-controls="nav-sukses" aria-selected="false">Selesai</a>
                  <a data-id="6" class="nav-item nav-link type <?=(get('type') == '6')? 'active' : ''?>" id="nav-batal-tab" data-toggle="tab" href="#nav-batal" role="tab" aria-controls="nav-batal" aria-selected="false">Dibatalkan</a>
                </div>
              </nav>
              <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade <?=((get('type') == '1') || (get('type')  == '') )? 'show active' : ''?>" id="nav-all" role="tabpanel" aria-labelledby="nav-all-tab">
                  <?php 
                    foreach ($all as $data_all) :
                  ?>
                      <div class="card bg-light">
                        <div class="card-body" style="border-bottom: 1px solid #ebebeb">
                          <div class="row mb-2" style="border-bottom: 1px solid #ebebeb">
                            <div class="col-sm-6">
                              <h6 class="card-title"><?=strtoupper($data_all->sale_orderid)?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                              <span class="text-danger"><?=strtoupper(humanize($data_all->sale_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_all->sale_datapembelian) as $item) {
                              $produk_image = $item->options->image;
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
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
                              <?php if ($data_all->sale_status == 'belum_bayar'){ ?>
                                Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px"><?=uang($data_all->sale_price + $data_all->sale_biayalain + $data_all->sale_ongkir - $data_all->sale_discount)?></span>
                              <?php }else{ ?>
                                Total : <span class="text-danger" style="font-size: 25px"><?=uang($data_all->sale_price + $data_all->sale_biayalain + $data_all->sale_ongkir - $data_all->sale_discount)?></span>
                              <?php } ?>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <?php if ($data_all->sale_status == 'belum_bayar'){ ?>
                              <button type="button" class="btn btn-primary " data-toggle="modal" data-title="Lakukan Pembayaran" data-href="<?=base_url('user/modal/modal_pembayaran?id='.$data_all->sale_id)?>" class="btn btn-sm btn-info ml-1" data-target="#ajax-modal" data-id="<?=$data_all->sale_id?>">Bayar Sekarang</button>
                              <button type="button" class="btn btn-dark detail" data-id="<?=$data_all->sale_id?>">Lihat Rincian</button>
                              <button type="button" class="btn btn-danger batal" data-id="<?=$data_all->sale_id?>">Batalkan Pesanan</button>
                              <button type="button" class="btn btn-warning ubah" data-id="<?=$data_all->sale_id?>">Ubah Cara Pembayaran</button>
                            <?php }else if ($data_all->sale_status == 'proses'){ ?>
                              <button type="button" class="btn btn-dark detail" data-id="<?=$data_all->sale_id?>">Lihat Rincian</button>
                            <?php }else if ($data_all->sale_status == 'kirim'){ ?>
                              <button type="button" class="btn btn-primary " data-toggle="modal" data-title="Lacak Pengiriman" data-href="<?=base_url('user/modal/modal_lacak?id='.$data_all->sale_id)?>" class="btn btn-sm btn-info ml-1" data-target="#ajax-modal" data-id="<?=$data_all->sale_id?>">Lacak Kiriman</button>
                              <button type="button" class="btn btn-dark detail" data-id="<?=$data_all->sale_id?>">Lihat Rincian</button>
                              <button type="button" class="btn btn-success terima" data-id="<?=$data_all->sale_id?>">Konfirmasi Terima</button>
                            <?php }else{ ?>
                              <!-- <button type="button" class="btn btn-primary beli" data-id="<?=$data_all->sale_id?>">Beli Lagi</button> -->
                              <button type="button" class="btn btn-dark detail" data-id="<?=$data_all->sale_id?>">Lihat Rincian</button>
                            <?php } ?>
                          </div>
                        </div>
                      </div>
                  <?php endforeach; ?>
                </div>
                <div class="tab-pane fade <?=(get('type') == '2')? 'show active' : ''?>" id="nav-unpaid" role="tabpanel" aria-labelledby="nav-unpaid-tab">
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
                              $produk_image = $item->options->image;
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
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
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px"><?=uang($data_unpaid->sale_price + $data_unpaid->sale_biayalain + $data_unpaid->sale_ongkir - $data_unpaid->sale_discount)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <button type="button" class="btn btn-primary " data-toggle="modal" data-title="Lakukan Pembayaran" data-href="<?=base_url('user/modal/modal_pembayaran?id='.$data_unpaid->sale_id)?>" class="btn btn-sm btn-info ml-1" data-target="#ajax-modal" data-id="<?=$data_unpaid->sale_id?>">Bayar Sekarang</button>
                            <button type="button" class="btn btn-dark detail" data-id="<?=$data_unpaid->sale_id?>">Lihat Rincian</button>
                            <button type="button" class="btn btn-danger batal" data-id="<?=$data_unpaid->sale_id?>">Batalkan Pesanan</button>
                            <button type="button" class="btn btn-warning ubah" data-id="<?=$data_unpaid->sale_id?>">Ubah Cara Pembayaran</button>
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
                                <?=strtoupper(humanize('Proses'))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_proses->sale_datapembelian) as $item) {
                              $produk_image = $item->options->image;
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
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
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px"><?=uang($data_proses->sale_price + $data_proses->sale_biayalain + $data_proses->sale_ongkir - $data_proses->sale_discount)?></span>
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
                              <span class="text-danger"><?=strtoupper(humanize($data_kirim->sale_status))?></span>
                            </div>
                          </div>
                          <?php 
                            foreach (json_decode($data_kirim->sale_datapembelian) as $item) {
                              $produk_image = $item->options->image;
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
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
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px"><?=uang($data_kirim->sale_price + $data_kirim->sale_biayalain + $data_kirim->sale_ongkir - $data_kirim->sale_discount)?></span>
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
                              $produk_image = $item->options->image;
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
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
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px"><?=uang($data_sukses->sale_price + $data_sukses->sale_biayalain + $data_sukses->sale_ongkir - $data_sukses->sale_discount)?></span>
                            </div>
                          </div>
                        </div>
                        <div class="row m-2">
                          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-right">
                            <!-- <button type="button" class="btn btn-primary beli" data-id="<?=$data_sukses->sale_id?>">Beli Lagi</button> -->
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
                              $produk_image = $item->options->image;
                          ?>
                          <div class="row mb-1">
                            <div class="col-sm-1 col-md-1 col-lg-1">
                              <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top img-thumbnail" style="width: 80px;" alt="">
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
                              Jumlah Harus Dibayar : <span class="text-danger" style="font-size: 25px"><?=uang($data_batal->sale_price + $data_batal->sale_biayalain + $data_batal->sale_ongkir - $data_batal->sale_discount)?></span>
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
        ?>
        <div class="row">
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            <a href="javascript:void(0)" class="back_button"><i class="fa fa-chevron-left"></i> Kembali</a>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-right">
            No. Pesanan <?=$data_detail->sale_orderid?>
          </div>
        </div>

        <hr class="border-doted">
        <div class="col-lg-12">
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
        <hr class="border-doted">

        <h4>Data Pembelian </h4>
        <?php 
          foreach (json_decode($data_detail->sale_datapembelian) as $item) {
            $produk_image = $item->options->image;
        ?>
        <div class="row mb-1">
          <div class="col-sm-2 col-md-2 col-lg-2">
            <img src="<?=base_url('assets/uploads/produk/'.$produk_image)?>" class="card-img-top" alt="">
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

        <?php 
          $sale_price = $data_detail->sale_price;
          $sale_ongkir = $data_detail->sale_ongkir;
          $sale_discount = $data_detail->sale_discount;
          $sale_biayalain = $data_detail->sale_biayalain;
        ?>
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
            <?=uang($sale_discount)?>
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
            <?=uang($sale_price + $sale_ongkir + $sale_biayalain -  $sale_discount )?>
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
      confirmButtonText: 'Tidak!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (!result.value) {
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