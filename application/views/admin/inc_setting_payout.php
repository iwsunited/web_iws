<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-graph"></i> Setting Payout</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Kelola Bonus</a></li>
            <li class="breadcrumb-item active" aria-current="page">Setting Payout</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<style type="text/css">
	.spans span{
		font-size: 15px;
		font-weight: bold;
	}
	.row{
		font-size: 12px;
	}
</style>

<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card spans">
      <div class="card-body">
        <div class="row" >
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">

            <?php echo form_open('', array('class' => 'form-inline', 'id' => 'form_payout'), null); ?>
	            
              <div class="input-group">
                <span class="input-group-text" id="basic-addon1">Add Pasangan</span>
                <input type="number" class="form-control" max="30" value="0" id="pass" name="pass">
                <button type="submit" class="input-group-text btn-success" id="pass2" style="cursor: pointer;">Tambahkan</button>
              </div>
              <div class="input-group">
	              <span class="input-group-text" id="basic-addon1">Index Payout</span>
	            	<input type="number" step="any" id="index" name="index" max="100" class="form-control" placeholder="<?php echo option('index_bonus') ?>" >
	            	<button type="submit" class="input-group-text btn-success" id="first" style="cursor: pointer;">CHECK</button>
	            </div>
	            <div class="input-group">
	              <span class="input-group-text" id="basic-addon1">Fixed Payout</span>
	            	<input type="number" class="form-control" max="200000" placeholder="200000" id="fixed" name="fixed">
	            	<button type="submit" class="input-group-text btn-success" id="second" style="cursor: pointer;">CHECK</button>
	            </div>
            <?=form_close()?>
            <hr>
            Total Omset : Rp.<span id="total_omset"></span><br>
            Total Bonus : Rp.<span id="total_bonus"></span><br>
            Total Sisa Normal : Rp.<span id="total_sisa"></span><br><br>
            <hr>
            Total Titik 8.40% : Rp.<span id="generasi_real"></span><br>
            Total Generasi 4.60% : Rp.<span id="titik_real"></span><br><br>
            <hr>
            Total Bonus Index: Rp.<span id="total_bonus_index"></span><br>
            Total Sisa Index : Rp.<span id="total_sisa_index"></span><br><br>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="border-left:1px solid #ebebeb; padding-left: 30px;">
            <div class="row">
            	<h4>Bonus Normal</h4>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Sponsor <br>
                Rp. <span id="bonus_sponsor"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Pasangan Terbentuk<br>
                <span id="bonus_pasangan_bentuk">...</span> Pasang
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Generasi<br>
                Rp. <span id="bonus_generasi"></span> - <span id="persen_generasi"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Titik<br>
                Rp. <span id="bonus_titik"></span> - <span id="persen_titik"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Simpanan Bonus Normal<br>
                Rp. <span id="simpanan_bonus"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"><hr></div>
              <h4>Bonus Index</h4>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Bonus Pasangan <b style="font-size:14px"><span id="index_payout"></span>%</b><br>
                <span id="bonus_pasangan">Rp. </span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Total Bonus Payout Pasangan<br>
                Rp. <span id="bonus_pasangan_all"></span>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                Simpanan Bonus Index<br>
                Rp. <span id="simpanan_bonus2"></span>
              </div>
            </div>
          </div>
          <div class="row">
          	<div class="col-3">Total Presentase Payout : </div>
          	<div class="col-9"><span id="total_persen"></span></div>
          	<div class="col-3"></div>
          	<div class="col-9">Sponsor + Generasi + Titik + Pasangan</div>
					</div>

          <button class="btn btn-danger" type="button" id="runnn">JALANKAN BONUS</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

  $('#runnn').click(function(event) {
    event.preventDefault();
    $('body').loading();
    $(this).hide();
    pass2 = $('#pass2').val();
    first = $('#first').val();
    second = $('#second').val();

    $.ajax({
      url: '<?=base_url('hitungdata/retriveAll') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#form_payout').serialize()+'&is_run=true',
    })
    .done(function( data ) {
      Swal.fire({
        title: 'Setting Payout',
        html: 'Bonus Sudah Terealasasikan',
        icon: 'success'
      }).then(function(){
        if (data.status) {location.reload();}
      })
    })
    .always(function(){
      $('body').loading('stop');
    });
  });

	$('#first').click(function(event) {
		$('#fixed').val('');
	});
	$('#second').click(function(event) {
		$('#index').val('');
	});
	jQuery(document).ready(function(e) {
    $.ajax({
      url: '<?=base_url('hitungdata/retriveAll') ?>',
      type: 'post',
      dataType: 'json',
      data: {},
    })
    .done(function( data ) {
      input_data(data);
    })
	});
  $('#form_payout').submit(function(event) {
    event.preventDefault();
    $('body').loading();
    $.ajax({
      url: '<?=base_url('hitungdata/retriveAll') ?>',
      type: 'post',
      dataType: 'json',
      data: $('#form_payout').serialize(),
    })
    .done(function( data ) {
      input_data(data)
    })
    .always(function(){
      $('body').loading('stop');
    });
  });

  function input_data(data) {
  	$('#index_payout').html(data.index_payout);
  	$('#total_omset').html(data.total_omset);
    $('#total_bonus').html(data.total_bonus);
    $('#total_sisa').html(data.total_sisa);
    $('#bonus_pasangan_bentuk').html(data.bonus_pasangan_bentuk);
    $('#bonus_sponsor').html(data.bonus_sponsor);
    $('#bonus_generasi').html(data.bonus_generasi);
    $('#bonus_titik').html(data.bonus_titik);
    $('#bonus_pasangan').html(angka(data.bonus_pasangan));
    $('#bonus_pasangan_all').html(data.bonus_pasangan_all);
    $('#simpanan_bonus').html(data.simpanan_bonus);
    $('#simpanan_bonus2').html(data.simpanan_bonus2);
    $('#total_sisa_index').html(data.total_sisa_index);
    $('#total_bonus_index').html(data.total_bonus_index);
    $('#persen_generasi').html(data.persen_generasi+'%');
    $('#persen_titik').html(data.persen_titik+'%');
    $('#generasi_real').html(data.generasi_real);
    $('#titik_real').html(data.titik_real);
    $('#total_persen').html(data.total_persen);
    $('#index').attr("placeholder", ""+data.index_payout);
    $('#fixed').attr("placeholder", ""+data.bonus_pasangan);
  }
</script>
