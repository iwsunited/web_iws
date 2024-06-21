<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-briefcase-upload"></i> OMSET</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Report</a></li>
            <li class="breadcrumb-item active" aria-current="page">Omset</li>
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
        Filter Tanggal
        
        <div class="row">
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            <?php echo form_open('', array('class' => 'form-inline mb-2', 'id' => 'form_bonus'), null); ?>
            <table class="tables" style="width:100%">
              <tbody>
                <tr>
                  <td><div class="form-group"><input id="tanggal" type="radio" value="tanggal" name="pilihan" checked> <label for="tanggal" class="ml-2">Tanggal</label></div></td>
                  <td>
                    <input type="date" name="date_start" value="<?php echo date('Y-m-d') ?>" class="form-control" placeholder="Dari tanggal" >
                  </td>
                  <td>
                    <input type="date" name="date_end" value="<?php echo date('Y-m-d') ?>" class="form-control" placeholder="Sampai tanggal" >
                  </td>
                </tr>
                <tr>
                  <td><div class="form-group"><input id="bulan" type="radio" value="bulan" name="pilihan"> <label for="bulan" class="ml-2">Bulan</label></div></td>
                  <td colspan="2">
                    <select name="bulan" class="form-control">
                      <?php 
                      for ($i=1; $i <= 12; $i++) { 
                        $selectedM = (date('m') == $i)? 'selected' : '';
                        echo '<option '.$selectedM.'>'.$i.'</option>'; 
                      }
                      ?>
                    </select>
                    <select name="tahun1" class="form-control">
                      <?php 
                        for ($i=2021; $i <= date('Y'); $i++) { 
                          echo '<option selected value="'.$i.'">'.$i.'</option>';  
                        }
                      ?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td><div class="form-group"><input id="tahun" type="radio" value="tahun" name="pilihan"> <label for="tahun" class="ml-2">Tahun</label></div></td>
                  <td colspan="2">
                    <select name="tahun2" class="form-control">
                      <?php 
                        for ($i=2021; $i <= date('Y'); $i++) { 
                          echo '<option selected value="'.$i.'">'.$i.'</option>';  
                        }
                      ?>
                    </select>
                  </td>
                </tr>
              </tbody>
            </table>
            <input type="submit" name="" class="btn btn-success" value="GET">
            <?=form_close();?>
          </div>
        </div>
        <hr>
        <div class="row" >
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            <?php //if ($this->session->userdata('member_id') > 2){ ?>
            Total Omset : Rp.<span id="total_omset"></span><br><br>
            Total Bonus : Rp.<span id="total_bonus"></span><br><br>
            Rincian : <br>
            &nbsp;&nbsp;&nbsp;Terkirim : Rp.<span id="rincian_terkirim"></span><br>
            &nbsp;&nbsp;&nbsp;Arsip : Rp.<span id="rincian_arsip"></span><br>
            &nbsp;&nbsp;&nbsp;Pending/Antri : Rp.<span id="rincian_pending"></span><br>
            &nbsp;&nbsp;&nbsp;Pindahan : Rp.<span id="bonus_pindahan"></span><br>
            &nbsp;&nbsp;&nbsp;Rsp : Rp.<span id="bonus_rsp"></span><br>
            <hr>
            Total Sisa : Rp.<span id="total_sisa"></span><br><br>
            <?php //}else{ ?>
              <!-- <span id="payout_data"></span> -->
            <?php //} ?>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Energi Pendant 1 <br>
                Qty : <span id="produk_ep1"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Energi Pendant 2 <br>
                Qty : <span id="produk_ep2"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Combo EP 1 dan 3 Box Additive <br>
                Qty : <span id="produk_ep1_icleanner"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Combo EP 2 dan 3 Box Additive <br>
                Qty : <span id="produk_ep2_icleanner"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                1 Paket I-Cleaner Additive  <br>
                Qty : <span id="produk_1icleanner"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                2 Paket I-Cleaner Additive  <br>
                Qty : <span id="produk_2icleanner"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Combo Energy Pendant 1 + Energy Pendant 2 <br>
                Qty : <span id="produk_combo"></span>
              </div>

              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                3 Facial Wash + 2 Box Additive <br>
                Qty : <span id="produk_fwad"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Gold Serum + Micellar Water + 2 Box Additive <br>
                Qty : <span id="produk_sgmwad"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Micellar Water + Facial Wash + 3 Box Additive <br>
                Qty : <span id="produk_mwfwad"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Sun Protection & Foundation + Night Cream + 2 Box Additive <br>
                Qty : <span id="produk_spncad"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                2 Night Cream + 2 Box Additive <br>
                Qty : <span id="produk_ncad"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Night Cream + Micellar Water + 3 Box Additive <br>
                Qty : <span id="produk_ncmwad"></span>
              </div>

              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Skincare Premium Series <br>
                Qty : <span id="produk_skincare"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Serum Gold <br>
                Qty : <span id="produk_serum"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Apparel <br>
                Qty : <span id="produk_lain"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Diambil <br>
                Qty : <span id="diambil"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Dikirim <br>
                Qty : <span id="dikirim"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Total Ongkir <br>
                Rp. <span id="ongkir"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"><hr></div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Sponsor <br>
                Rp. <span id="bonus_sponsor"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Pasangan <br>
                Rp. <span id="bonus_pasangan"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Generasi<br>
                Rp. <span id="bonus_generasi"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Titik<br>
                Rp. <span id="bonus_titik"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"><hr></div>
              
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Sponsor 16%<br>
                Rp. <span id="bonus_sponsor_real"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Pasangan 29.25%<br>
                Rp. <span id="bonus_pasangan_real"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Generasi 4.60%<br>
                Rp. <span id="bonus_generasi_real"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Titik 8.40%<br>
                Rp. <span id="bonus_titik_real"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"><hr></div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Carry Forward<br>
                Rp. <span id="bonus_over"></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $('#form_bonus').submit(function(event) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('admindata/report_all_bonus') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#form_bonus').serialize(),
    })
    .done(function( data ) {
      console.log(data);
      $('#total_omset').html(data.total_omset);
      $('#total_bonus').html(data.total_bonus);
      $('#total_sisa').html(data.total_sisa);
      $('#rincian_terkirim').html(data.rincian_terkirim);
      $('#rincian_arsip').html(data.rincian_arsip);
      $('#bonus_pindahan').html(data.bonus_pindahan);
      $('#bonus_rsp').html(data.bonus_rsp);
      $('#rincian_rsp').html(data.rincian_rsp);
      $('#payout_data').html(data.payout);
      $('#produk_ep1').html(data.produk_ep1);
      $('#produk_ep2').html(data.produk_ep2);
      $('#produk_combo').html(data.produk_combo);
      $('#produk_skincare').html(data.produk_skincare);
      $('#produk_serum').html(data.produk_serum);
      
      $('#produk_fwad').html(data.produk_fwad);
      $('#produk_sgmwad').html(data.produk_sgmwad);
      $('#produk_mwfwad').html(data.produk_mwfwad);
      $('#produk_spncad').html(data.produk_spncad);
      $('#produk_ncad').html(data.produk_ncad);
      $('#produk_ncmwad').html(data.produk_ncmwad);
      
      $('#produk_lain').html(data.produk_lain);
      $('#produk_ep1_icleanner').html(data.produk_ep1_icleanner);
      $('#produk_ep2_icleanner').html(data.produk_ep2_icleanner);
      $('#produk_1icleanner').html(data.produk_1icleanner);
      $('#produk_2icleanner').html(data.produk_2icleanner);
      $('#bonus_sponsor').html(data.bonus_sponsor);
      $('#bonus_pasangan').html(data.bonus_pasangan);
      $('#ongkir').html(data.ongkir);
      $('#bonus_sponsor_real').html(data.bonus_sponsor_real);
      // $('#bonus_pasangan_real').html(data.payout_pasangan);
      $('#bonus_generasi_real').html(data.bonus_generasi_real);
      $('#bonus_generasi').html(data.bonus_generasi);
      $('#bonus_titik_real').html(data.bonus_titik_real);
      $('#bonus_titik').html(data.bonus_titik);
      $('#bonus_pasangan_real').html(data.bonus_pasangan_real);
		$('#bonus_generasi_real').html(data.bonus_generasi_real);
		$('#bonus_titik_real').html(data.bonus_titik_real);
      $('#bonus_over').html(data.bonus_over);
      $('#diambil').html(data.diambil);
      $('#dikirim').html(data.dikirim);
      console.log(data.the_prod_is);
    })
    .always(function(){
      $('body').loading('stop');
    });
  });
</script>
