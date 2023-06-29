<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style type="text/css">
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
</style>
<?php 
  $this->db->order_by('pinauth_id', 'desc');
  $this->db->where('pinauth_status', 'active');
  $this->db->where('pinauth_userid', secureid());
  $cek_pin = $this->db->get('master_pinauth');
  if ($cek_pin->num_rows() == 0){
    ?>
      <script type="text/javascript">
        swal.fire({
          showClass: {
            popup: 'animate__animated animate__fadeInDown'
          },
          allowOutsideClick: false,
          title: 'Setting PIN Autentikasi',
          confirmButtonText: 'SIMPAN',
          html:
            '<input id="pin1" type="number" style="-webkit-text-security:disc" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="6" class="m-1 swal2-input" placeholder="PIN">' +
            '<input id="pin2" type="number" style="-webkit-text-security:disc" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="6" class="m-1 swal2-input" placeholder="Ulangi PIN">',
          preConfirm: function () {
            ok = true;
            if ($('#pin1').val() != $('#pin2').val()){
              Swal.showValidationMessage(`PIN tidak sama`);
              ok = false;
            }
            if ($('#pin1').val().length < 6){
              Swal.showValidationMessage(`Minimal `+$('#pin1').val().length+` Karakter`); 
              ok = false; 
            }

            if (ok){
              return new Promise(function (resolve) {
                resolve([
                  $('#pin1').val(),
                  $('#pin2').val()
                ])
              })
            }
          },
          onOpen: function () {
            $('#pin1').focus()
          }
        }).then(function (result) {
          event.preventDefault();
          $.ajax({
            url: '<?=base_url('isaldodata/setting_pin') ?>',
            type: 'post',
            dataType: 'json',
            data: result,
          })
          .done(function( data ) {
            Swal.fire({
              title: data.heading,
              html: data.message,
              icon: data.type,
              hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
              },
              allowOutsideClick: false,
            });
          })
        });
      </script>
    <?php
  }
?>

<?php $userdata = userdata(); $ci =& get_instance(); $ci->load->model('perhitunganmodel'); ?>
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body card-reload" >
    <h4 class="card-title text-white" style="width: 50%">i-Saldo</h4>
    <div class="row m-t-30 m-b-20 reload-div" id="reload-div"> 
      <div class="col-sm-12 col-lg-12">
        <div class="row"> 
          <div class="col-sm-12 col-md-4">
	          <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-dots-hexagon text-white display-6"></i>
              </div>
              <div>
                <h3 class="text-white mb-0">
                	<?=uang($ci->perhitunganmodel->view_bonus('TITIK', $userdata->secure_id));?></h2>
                </h3>
                <span class="text-white op-5">Bonus Titik</span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-4">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-dots-triangle text-white display-6"></i>
              </div>
              <div>
                <h3 class="text-white mb-0"><?=uang($ci->perhitunganmodel->view_bonus('GENERASI', $userdata->secure_id));?></h3>
                <span class="text-white op-5">Bonus Generasi</span>
              </div>
            </div>
          </div> 
          <div class="col-sm-12 col-md-4">
            <div class="info d-flex align-items-center">
              <div class="mr-2">
                <i class="mdi mdi-alpha-i text-white display-6 "></i>
              </div>
              <div>
                <h3 class="text-white mb-0"><?=uang($ci->isaldomodel->getSaldo($userdata->secure_id));?></h3>
                <span class="text-white op-5">Saldo IWS Anda</span>
              </div>
            </div>
          </div>  
        </div>
      </div>
    </div>
  </div>
</div>

<br>

<div class="row small-spacing">
  <div class="col-md-12 col-xs-12" >
    <div class="card">
      <div class="card-header gredient-info-bg text-white">
        <div class="row">
          <div class="col-sm-6">
            <div>
              <h4 class="card-title">Withdraw i-Saldo</h4>
              <h7 class="text-light">
                Notes : <br><ol>
                <li>Minimum Withdraw adalah 200.000</li>
                <li>Dan withdraw hanya bisa di kelipatan Rp. 10.000 saja, misal (<?=uang(210000)?>,<?=uang(220000)?> / <?=uang(380000)?> Dst.)</li>
                <li>Masukkan Nomor Serial Anda sebagai authentikasi Penarikan Uang</li>
                <li>Withdraw akan di transfer pada jam kerja IWS Yaitu Senin-Sabtu 08.00 - 16.00</li>
                <li>Apabila Anda withdraw di luar jam kerja maka akan diproses di hari berikutnya.</li>
                <li>Terdapat potongan biaya layanan sebesar Rp.1.000 untuk setiap withdraw</li>
                <li>Apabila Anda menggunakan bank selain mitra kami (BCA, BNI, atau BRI) maka akan dikenakan biaya layanan transfer sesuai bank yaitu Rp. 6.500</li>
              </ol>
              </h7>
            </div>
          </div>
          <div class="col-sm-6">
            <div>
              <h4 class="card-title">Top-Up i-Saldo</h4>
              <h7 class="text-light">
                Notes : <br><ol>
                <li>Minimum Top-Up adalah Rp. 10.000</li>
                <li>Terdapat biaya layanan Rp.1.000 setiap kali Anda melakukan Top Up</li>
                <li>Layanan Top Up tersedia 24 Jam, termasuk hari besar maupun hari libur</li>
                <li>Untuk info lebih lanjut dapat menghubungi kami melalui layanan <a href="<?=base_url('page/tiket')?>">Tiket</a></li>
              </ol>
              </h7>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            <?=form_open('', ['id'=>'FormWithdraw']);?>
            <?=form_hidden('userid', secureid());?>
            <?=form_hidden('for', 'WITHDRAWL');?>
              <div class="form-group">
                <label>Nominal Withdrawl :</label>
                <input type="number" class="form-control" min="200000" name="amount" required="required" >
              </div>
              <div class="form-group">
                <label>PIN Authentikasi :</label>
                <input id="pin1" name="pin" type="number" style="-webkit-text-security:disc" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="6" class="form-control" placeholder="PIN">
                <div class="text-right m-1"><a href="#" id="resetPIN">Reset PIN ?</a></div>
              </div>
              <input type="submit" class="btn btn-success" value="PROSES" name="proses">
            <?=form_close();?>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 mt-2" style="border-left: 1px solid #ebebeb">
            Top Up i-Saldo<br><br>
            <button type="button" data-toggle="modal" data-title="Top Up Saldo" data-href="<?=base_url('user/modal/topup')?>" data-target="#ajax-modal" class="btn btn-info btn-rounded">Top Up</button> <br>
            <span class="text-danger">* Baca syarat dan ketentuan di atas</span>
          </div>
        </div>
      </div>

    </div>
    <div class="card">
      <div class="card-body">
        <legend>History i-Saldo</legend><hr>
        Filter Tanggal 
          <?=form_open('', array('class' => 'form-inline mb-2'), null); ?> 
            <div class="form-group">
              <input type="date" name="dari_tanggal" id="min" value="<?php echo date('Y-m-d', strtotime('-7 day')) ?>" class="form-control" placeholder="Dari tanggal" >
            </div>&nbsp;<i class="mdi mdi-minus"></i>&nbsp;
            <div class="form-group">
              <input type="date" name="sampai_tanggal" id="max" value="<?php echo date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
            </div>
          <?= form_close(); ?>
        <div class="table-responsive ">
          <table id="data_table" class="display" style="width:100%">
            <thead>
              <tr> 
                <th width="2%">NO.</th> 
                <th width="25%">TANGGAL</th>
                <th width="10%">STATUS</th> 
                <th width="15%">TUJUAN</th> 
                <th width="28%">JUMLAH</th> 
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

  var table;
  $(document).ready(function() {
    //datatables
    table = $('#data_table').DataTable({ 
        "processing": true, 
        "serverSide": true, 
        "order": [[2, 'desc']], 
        "orderMulti": false,
        "ajax": {
            "url": "<?php echo base_url('usertable/get_isaldo')?>",
            "type": "GET",
            "data": function(data){
              data.mindate = $('#min').val();
              data.maxdate = $('#max').val();
            }
        },
        "columnDefs": [{ 
            "targets": [ 0 ], 
            "orderable": false, 
            "searchable": false,
        }],

        "bFilter": true,
        "dom": 'lBfrtip', //lBfrtip
        "buttons": [
          {
            "text": '<i class="fa fa-retweet" title="Reload"></i>',
            "className": 'btn btn-success float-right ml-1',
            "action": function ( e, dt, node, config ) {
              $('#data_table').DataTable().ajax.reload();  
            }
          }
        ],
          
  });

  table.buttons().container().appendTo( $('.placing', table.table().container() ) );

  $('#min, #max').change( function() {
      $('#data_table').DataTable().ajax.reload();  
  } );

  });
</script>

<script type="text/javascript">
  $('#FormWithdraw').submit(function(event) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('isaldodata/withdrawl') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#FormWithdraw').serialize(),
    })
    .done(function( data ) {
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type
      }).then(function(){
        if (data.status) {location.reload();}
      })
    })
    .always(function(){
      $('body').loading('stop');
    });
  });

  $('#resetPIN').click(function(event) {
    swal.fire({
    showClass: {
      popup: 'animate__animated animate__fadeInDown'
    },
    title: 'Reset PIN Autentikasi',
    confirmButtonText: 'RESET',
    html:
      '<input id="pin" type="number" style="-webkit-text-security:disc" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="6" class="m-1 swal2-input" placeholder="PIN Lama Anda">',
    preConfirm: function () {
      ok = true;
      if (($('#pin').val().length < 6)){
        Swal.showValidationMessage(`Minimal 6 Karakter`); 
        ok = false; 
      }

      if (ok){
        return new Promise(function (resolve) {
          resolve([
            $('#pin').val(),
          ])
        })
      }
    },
    onOpen: function () {
      $('#pin').focus()
    }
  }).then(function (result) {
    event.preventDefault();
    $.ajax({
      url: '<?=base_url('isaldodata/reset_pin') ?>',
      type: 'post',
      dataType: 'json',
      data: result,
    })
    .done(function( data ) {
      Swal.fire({
        title: data.heading,
        html: data.message,
        icon: data.type,
        hideClass: {
          popup: 'animate__animated animate__fadeOutUp'
        },
        allowOutsideClick: false,
      }).then(function(){
        if (data.status){location.reload();}
      });
    })
  });
  });
</script>
