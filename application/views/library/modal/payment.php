<style type="text/css">
	.back{
		margin: -8px !important;
	}
	.payment{
		padding: 5px;
		margin: 1px;
		background-color: #f2f2f2;
		width: 100%;
		cursor: pointer;
	}
	.text-actionable-bold{
		font-weight: 700;
    font-size: 1em;
    color: #666666;
    margin: 0;
    line-height: 1;
	}
	.text-actionable-caption{
		font-weight: 400;
    font-size: 0.8em;
    color: #666666;
    margin: 0;
    line-height: 1;
	}
	.text-price{
		font-size: 20px;
    font-weight: bold;
    color: yellowgreen;
	}
</style>
<div class="back">
	<section id="tabs" class="project-tab">
	  <div class="row">
	    <div class="col-md-12">
	      <nav style="display: none; opacity: 0">
	        <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
	          <a data-id="1" class="nav-item nav-link type active" id="nav-channel-tab" data-toggle="tab" href="#nav-channel" role="tab" aria-controls="nav-channel" aria-selected="false"></a>
	          <a data-id="2" class="nav-item nav-link type" id="nav-show-tab" data-toggle="tab" href="#nav-show" role="tab" aria-controls="nav-show" aria-selected="false"></a>
	        </div>
	      </nav>
	      <div class="tab-content" id="nav-tabContent">
	        <div class="tab-pane fade show active" id="nav-channel" role="tabpanel" aria-labelledby="nav-channel-tab">
	        	<?php 
	        		$this->db->where('payment_status', 'T');
	        		$het = $this->db->get('master_payment');
	        		foreach ($het->result() as $data) {
	        	?>
		          <div class="payment" data-id='<?=$data->payment_id?>'>
		          	<nav class="navbar navbar-expand-lg">
	                <img src="<?=base_url('assets/uploads/payment/').$data->payment_icon?>" width='50px' style="margin-right: 15px">
	                <div class="collapse navbar-collapse">
	                  <ul class="navbar-nav mr-auto">
	                    <li class="nav-item active">
	                      <div class="list-title text-actionable-bold"><?=$data->payment_name?></div>
												<div class="list-caption text-actionable-caption"><?=$data->payment_desc?></div>
	                    </li> 
	                  </ul>
	                </div>
	            	</nav>
		        	</div>
		        <?php } ?>
		      </div>
	        <div class="tab-pane fade" id="nav-show" role="tabpanel" aria-labelledby="nav-show-tab">
	        	<div class="card" style="width: 100%">
	        		<span class="text-actionable-bold">Total</span>
	        		<span class="text-right text-price" id="payment_total_price"></span>
	        		<hr>
	        	</div>
	        	<button type="button" class="btn btn-info btn-sm" id="kembali"> Kembali</button>
	        </div>
	      </div>
	    </div>
	  </div>
	</section>
</div>

<script type="text/javascript">
	$('.type').click(function(event) {
    data = $(this).data('id');
    window.history.replaceState(null, null, "?type="+data);
  });
  $('.payment').click(function(event) {
  	$('#nav-show').addClass('show active');
  	$('#nav-channel').removeClass('show active');
  	event.preventDefault();
  	$('.nav-show').loading();
  	payment = $(this).data('id');
  	price = ($('#total_belanja').val()*1) + ($('#hasil_ongkir').val()*1) + ($('#hasil_voucher').val()*1);
  	$.ajax({
  	  url: '<?=base_url('paymentapi/choose') ?>',
  	  type: 'post',
  	  dataType: 'json',
  	  data: {payment,price},
  	})
  	.done(function( data ) {
  	  $('#payment_total_price').html(data.price);
  	})
  	.always(function(){
  	  $('.nav-show').loading('stop');
  	});
  });
  $('#kembali').click(function(event) {
  	$('#nav-show').removeClass('show active');
  	$('#nav-channel').addClass('show active');
  });
</script>

