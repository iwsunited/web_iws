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

<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <div class="card spans">
      <div class="card-body">
        <div class="row" >
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 mt-2">
            Total Omset : Rp.<span id="total_omset"></span><br>
            Total Bonus Sponsor : Rp. <span id="total_bonus_sponsor"></span><br>
            Total Bonus Generasi : Rp. <span id="total_bonus_generasi"></span> | 4.60% Rp. <span id="generasi_real"></span><br>
            Total Bonus Titik : Rp. <span id="total_bonus_titik"></span> | 8.40% Rp. <span id="titik_real"></span><br>
            <br><hr>
            <h5>BONUS NORMAL</h5>
            
            Bonus Pasangan : Rp. <span>600.000 | 200.000 | 150.000 | 100.000</span><br>
            Total Bonus 600.000 : <span id="total_bonus600"></span><br>
            Total Bonus 200.000 : <span id="total_bonus200"></span><br>
            Total Bonus 150.000 : <span id="total_bonus150"></span><br>
            Total Bonus 100.000 : <span id="total_bonus100"></span><br>
            Total Bonus : Rp. <span id="total_bonus"></span><br>
            Total Sisa Normal : Rp.<span id="total_sisa"></span><br><br>

            <hr>
            <div class="row">
              <div class="col-4">Total Presentase Payout Pasangan : </div>
              <div class="col-8"><span id="total_persen"></span></div>

              <div class="col-4">Total Payout Bonus : </div>
              <div class="col-8"><span id="payout_fix"></span></div>
            </div>
          </div>
          <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6" style="border-left:1px solid #ebebeb">
            <?php echo form_open('', array('class' => 'form-horizontal', 'id' => 'form_payout'), null); ?>
              <div class="input-group">
                <span class="input-group-text" for="index600">Index Payout BV 4000</span>
                <input type="number" step="any" onchange="asd.click()" id="index600" name="index600" max="100" class="form-control text-right" placeholder="<?=option('persen_bonus_600')?>" value="<?=option('persen_bonus_600')?>" >
                <span class="input-group-text btn-success">%</span>
              </div>
              <div class="input-group">
                <span class="input-group-text" for="index200">Index Payout BV 2000</span>
                <input type="number" step="any" onchange="asd.click()" id="index200" name="index200" max="100" class="form-control text-right" placeholder="<?=option('persen_bonus_200')?>" value="<?=option('persen_bonus_200')?>" >
                <span class="input-group-text btn-success">%</span>
              </div>
              <div class="input-group">
                <span class="input-group-text" for="index150">Index Payout BV 1400 (bonus 150ewu)</span>
                <input type="number" step="any" onchange="asd.click()" id="index150" name="index150" max="100" class="form-control text-right" placeholder="<?=option('persen_bonus_150')?>" value="<?=option('persen_bonus_150')?>" >
                <span class="input-group-text btn-success">%</span>
              </div>
              <div class="input-group">
                <span class="input-group-text" for="index100">Index Payout BV 1000</span>
                <input type="number" step="any" onchange="asd.click()" id="index100" name="index100" max="100" class="form-control text-right" placeholder="<?=option('persen_bonus_100')?>" value="<?=option('persen_bonus_100')?>" >
                <span class="input-group-text btn-success">%</span>
              </div>
              
              <div class="text-right mt-2">
                <button type="reset" class="btn btn-warning" id="resett" style="cursor: pointer;">Default</button>
                <button type="submit" class="btn btn-default" id="gass" style="cursor: pointer;">CHECK</button>
              </div>
            <?=form_close()?>
            <hr>
            <h5>BONUS INDEX</h5>
            Bonus Pasangan : Rp. <span id="index_bonuspass">600.000 | 200.000 | 150.000 | 100.000</span><br>
            Total Bonus 600.000 : <span id="index_bonus600"></span><br>
            Total Bonus 200.000 : <span id="index_bonus200"></span><br>
            Total Bonus 150.000 : <span id="index_bonus150"></span><br>
            Total Bonus 100.000 : <span id="index_bonus100"></span><br>
            Total Bonus : Rp. <span id="index_bonus"></span><br>
            Total Sisa Index : Rp.<span id="index_sisa"></span><br><br>
            <hr>
            <div class="row">
              <div class="col-4">Total Presentase Payout Pasangan: </div>
              <div class="col-8"><span id="total_persen_index"></span></div>

              <div class="col-4">Total Payout Bonus: </div>
              <div class="col-8"><span id="payout_index"></span></div>
            </div>
            <div class="text-right">
              <button class="btn btn-warning" type="button" id="antrikan">ANTRIKAN</button>
              <button class="btn btn-danger" type="button" id="runnn">JALANKAN BONUS</button>
            </div>
          </div>
          <div class="col-12"><hr></div>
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

  $('#antrikan').click(function(event) {
    event.preventDefault();
    $('body').loading();
    $(this).hide();

    $.ajax({
      url: '<?=base_url('admin/postdata/bonusmodel/antrikan_bonus_button') ?>',
      type: 'post',
      dataType: 'json',
      data: {is_run:false},
    })
    .done(function( data ) {
      Swal.fire({
        title: 'Setting Payout',
        html: 'Bonus Sudah Diantrikan',
        icon: 'success'
      }).then(function(){
        if (data.status) {location.reload();}
      })
    })
    .always(function(){
      $('body').loading('stop');
    });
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

  $('#resett').click(function(event) {
    event.preventDefault();
    $('#index200').val('100');
    $('#index100').val('100');
    $('#gass').click();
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
  	$('#total_omset').html(data.total_omset);
    $('#total_bonus').html(data.total_bonus);
    $('#total_bonus600').html(data.total_bonus600);
    $('#total_bonus150').html(data.total_bonus150);
    $('#total_bonus200').html(data.total_bonus200);
    $('#total_bonus100').html(data.total_bonus100);
    $('#total_bonus_sponsor').html(data.total_bonus_sponsor);
    $('#total_bonus_generasi').html(data.total_bonus_generasi);
    $('#total_bonus_titik').html(data.total_bonus_titik);
    $('#total_sisa').html(data.total_sisa);
    $('#index_bonus600').html(data.index_bonus600);
    $('#index_bonus150').html(data.index_bonus150);
    $('#index_bonus200').html(data.index_bonus200);
    $('#index_bonus100').html(data.index_bonus100);
    $('#index_bonus').html(data.index_bonus);
    $('#index_bonuspass').html(data.index_bonuspass);
    $('#index_sisa').html(data.index_sisa);
    $('#generasi_real').html(data.generasi_real);
    $('#titik_real').html(data.titik_real);
    $('#total_persen').html(data.total_persen);
    $('#total_persen_index').html(data.total_persen_index);
    $('#payout_fix').html(data.payout_fix);
    $('#payout_index').html(data.payout_index);
  }
</script>
