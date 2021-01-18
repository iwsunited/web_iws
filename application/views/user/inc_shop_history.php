<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css">
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-wallet-travel"></i> HISTORY BELANJA</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">History Belanja</li>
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
        <div class="table-responsive table-cart">
          <table class="table datatable table-hover" id="example">
            <thead>
              <tr>
                <th>No</th>
                <th>No Order</th>
                <th>Tanggal</th>
                <th>Alamat Pengiriman</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>OPTION</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $no = 1;
                $this->db->order_by('shop_id', 'desc');
                $this->db->where('shop_userid', userid());
                $getDB = $this->db->get('tb_shop'); 
                foreach ($getDB->result() as $shop) {
              ?>
                <tr>
                  <td><?=$no++?></td>
                  <td><?=$shop->shop_orderid?></td> 
                  <td><?php echo date('d-m-Y H:i:s', strtotime($shop->shop_date)) ?></td> 
                  <td><?=$shop->shop_sh_alamat?></td> 
                  <?php 
                  $ongkir = $shop->shop_ongkir_harga-$shop->shop_voucher_value;
                  $ongkirnya = ($ongkir > 0)? $ongkir : 0; ?>
                  <td><?=uang($shop->shop_total + $ongkirnya).',00'?></td> 
                  <td class="text-uppercase text-center text-success">
                    <?php 
                    if ($shop->shop_shipping_status == 'success'){
                      echo $shop->shop_status;
                    }else{
                      if ($shop->shop_status == '-'){
                        echo 'PENDING';
                      }else if ($shop->shop_status == 'pending'){
                        echo 'MENUNGGU KONFIRMASI ADMIN';
                      }else{
                        if ($shop->shop_pengambilan == 'ambil'){
                          if ($shop->shop_shipping_status == '-'){
                            echo 'Silahkan Ambil Paket Anda';
                          }else if ($shop->shop_shipping_status == 'sudah_diambil'){
                            echo 'Menunggu Konfirmasi Anda';
                          }
                        }else{ ?>
                      <h6>{
                        <?php 
                          if ($shop->shop_shipping_status == 'cetak'){
                            echo 'Tahap Konfirmasi';
                          }else if ($shop->shop_shipping_status == 'resi'){
                            echo 'Proses Pengemasan Produk';
                          }else if ($shop->shop_shipping_status == 'pending'){
                            echo '<a class="text-primary m-2" style="cursor:pointer" data-toggle="modal" data-title="Tracking Pengiriman" data-href="'.base_url('user/modal/lacak_kiriman?resi='.$shop->shop_id).'" data-target="#ajax-modal">Lacak Kurir </a>';
                          }
                        ?>
                      }</h6>
                  <?php }}} ?>
                  </td>
                  <td class="text-center">
                    <?php if (($shop->shop_shipping_status == 'pending') || (($shop->shop_pengambilan == 'ambil')) && ($shop->shop_shipping_status == 'sudah_diambil')){ ?>
                        <button type="button" title="Konfirmasi Sudah Terima Produk" class="btn btn-sm btn-danger konfirmasi_produk" data-id="<?=$shop->shop_id?>"><i class="mdi mdi-package-variant-closed"></i></button>
                    <?php }else if ($shop->shop_shipping_status == 'success'){ ?>
                      <?php if ($shop->shop_feedback != ''){ ?>
                            <a class="btn btn-success btn-sm text-white" data-toggle="modal" data-title="Detail Barang" data-href="<?=site_url('user/modal/cart_detail?id='.$shop->shop_id)?>" data-target="#ajax-modal"><i class="mdi mdi-eye"></i></a>
                      <?php }else{ ?>
                        <a class="btn btn-primary btn-sm text-white" data-toggle="modal" data-title="Feedback Pembelian" data-href="<?=site_url('user/modal/feedback?id='.$shop->shop_id)?>" data-target="#ajax-modal"><i class="mdi mdi-thumbs-up-down"></i> </a>
                      <?php } ?>
                    <?php }else{ ?>
                      <a class="btn btn-warning btn-sm text-white" data-toggle="modal" data-title="Detail Barang" data-href="<?=site_url('user/modal/cart_detail?id='.$shop->shop_id)?>" data-target="#ajax-modal"><i class="mdi mdi-eye"></i></a>
                    <?php } 

                    if (($shop->shop_method == 'manual') && ($shop->shop_shipping_status != 'success') && ($shop->shop_status != 'success')){ ?>
                      <a class="btn btn-info btn-sm text-white" data-toggle="modal" data-title="Konfirmasi Pembayaran Barang" data-href="<?=site_url('user/modal/shop_confirm?id='.$shop->shop_id)?>" data-target="#ajax-modal"><i class="mdi mdi-credit-card"></i> </a>
                    <?php } ?>

                  </td>
                </tr>
              <?php
                }
              ?>
              
            </tbody>
          </table>
          <a class="nav-link text-center m-b-5" href="<?=base_url('shop')?>"> <strong>Belanja Lagi</strong> <i class="fa fa-angle-right"></i> </a>

        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.20/b-1.6.1/b-flash-1.6.1/b-html5-1.6.1/b-print-1.6.1/datatables.min.js"></script>

  <script type="text/javascript">

    $('.konfirmasi_produk').click(function(event) {
      event.preventDefault();
      id = $(this).data('id');
      Swal.fire({
      title: 'Apakah Anda Sudah Menerima Produk ?' ,
      text: '' ,
      inputAttributes: {
        autocapitalize: 'off',
      },
      showCancelButton: true,
      confirmButtonText: 'SUDAH',
      cancelButtonText: 'BELUM',
      preConfirm: (resi) => {
        return fetch(`<?=base_url('user/apis/usermodel/konfirmasi_terima_produk/')?>${id}`)
          .then(response => {
            if (!response.ok) {
              throw new Error(response.statusText)
            }
            return response.json()
          })
          .catch(error => {
            Swal.showValidationMessage(
              `Request failed: ${error}`
            )
          })
      },
      allowOutsideClick: () => !Swal.isLoading()
    }).then((results) => {
      if (results.value){
        Swal.fire({
          title: results.value.message,
        }).then(() => {
          if (results.value.status){
            location.reload();
          }
        });

      }
    })
    });


    var table;
    $(document).ready(function() {
      //datatables
      table = $('#example').DataTable({ 
          "processing": false, 
          "serverSide": false, 
          "order" : [0, 'asc'],
          "orderMulti": true,
          "columnDefs": [{ 
              "targets": [ 5 ], 
              "orderable": false, 
              "searchable": false,
          }],
          "bFilter": true,
          "dom": 'lfrtip', //lBfrtip
      });
    });
  </script>