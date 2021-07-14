<style type="text/css">
  .text-big{
    font-size: 42px;
    color: #fff;
    font-weight: bold;
    padding: 0px 7px;
    border: 1px solid #ebebeb;
  }
</style>
<div class="card gredient-info-bg m-t-0 mb-0">
  <div class="card-body" >
    <h4 class="card-title text-white" style="width: 50%">KEUANGAN</h4>
    <h5 class="card-subtitle text-white op-5">Dashboard</h5>
    <div class="row m-t-30 m-b-20 reload-div"> 
      <div class="col-sm-12 col-lg-12">
        <div class="row"> 
          <div class="col-sm-12 col-md-3">
            <div class="info d-flex align-items-center" id="bni-reload">
              <div class="mr-2">
                <span class="text-big">BNI</span>
              </div>
              <?php 
                $this->db->order_by('keuangan_id', 'desc');
                $this->db->where('keuangan_bank', 'BNI');
                $get = $this->db->get('master_keuangan')->row();
              ?>
              <div>
                <h3 class="text-white mb-0" title="<?=uang($get->keuangan_saldo)?>">
                  <?php 
                    echo uang($get->keuangan_saldo);
                  ?>
                </h3>
                <span class="text-white op-5"><?php echo $get->keuangan_date;?></span> <br>
              </div>
            </div>
            <div class="row">
              <div class="col-8 text-left text-white">
                SISA API HIT : <?=uang(1000)?>
              </div>
              <div class="col-4 text-right">
                <button class="btn btn-reload bg-white" data-reload="bni-reload" style="float: right;"><i class="fa mdi mdi-reload"></i></button>
              </div>
            </div>
          </div> 
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
      <div class="card">
        <div class="card-body">
          
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $('.btn-reload').click(function(event) {
    var theCard = $(this).data('reload');
    $(this).find('i').addClass('fa-spin');
    $('#'+theCard).load(" #"+theCard+" > *");
    setTimeout((e) => {$(this).find('i').removeClass('fa-spin');}, 4000);
  });
</script>