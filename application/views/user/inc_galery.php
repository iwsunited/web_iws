<link href="<?=base_url()?>assets/libs/magnific-popup/dist/magnific-popup.css" rel="stylesheet">
<style type="text/css">
	.img-galery{
		width:  100% !important;
    height: 265px !important;
    border-radius: 10px !important;
    object-fit: cover;
	}
	/*.el-overlay-1:hover{
		border-radius: 10px !important;
	}*/
</style>
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-image"></i> GALERY</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Galery</li>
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
				<div class="row m-t-40">
			    <div class="col-md-12 text-right">
		        <h4 class="card-title">
		        	<button class="btn btn-success" type="button" 
			          data-toggle="modal" 
			          data-modalsize="modal-md" 
			          data-title="Tambahkan Ke Album Foto" 
			          data-href="<?=base_url('usermodal/add_galery')?>" 
			          data-target="#ajax-modal">Tambahkan Foto</button>
			        <button class="btn btn-info" type="button" 
			          data-toggle="modal"  
			          data-title="List Upload Foto" 
			          data-href="<?=base_url('usermodal/upload_galery')?>" 
			          data-target="#ajax-modal">List Upload</button> 
			      </h4>
		      </div>
				</div>
				<div class="row el-element-overlay">
					<?php 
						$allcount = $this->db->get_where('master_galery', ['galery_status' => 'publish'])->num_rows();
						$rowperpage = 12;
						$this->db->order_by('galery_id', 'desc');
						$this->db->join('master_secure', 'secure_id = galery_by', 'left');
						$this->db->join('master_member', 'secure_member_id = member_id', 'left');
						$this->db->where('galery_status', 'publish');
						$this->db->limit($rowperpage);
						$ga = $this->db->get('master_galery')->result();
						foreach ($ga as $gambar) {
							$nama = ($gambar->secure_id == '1')? 'TIM IWS' : $gambar->member_nama;
					?>
						<div class="col-lg-3 col-md-6 post">
					    <div class="card">
				        <div class="el-card-item">
			            <div class="el-card-avatar el-overlay-1">
		                <a class="image-popup-vertical-fit" href="<?=base_url('assets/uploads/galery/').$gambar->galery_image?>"> <img class="img-responsive rounded img-galery" src="<?=base_url('assets/uploads/galery/').$gambar->galery_image?>" alt=""/></a>
			            </div>
			            <div class="el-card-content">
		                <h4 class="m-b-0"><?=$nama?></h4> <span class="text-muted"><?=$gambar->galery_name?></span>
			            </div>
				        </div>
					    </div>
					  </div>
				  <?php } ?>
				</div>
				<input type="hidden" id="row" value="0">
        <input type="hidden" id="all" value="<?php echo $allcount; ?>">
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 text-center">
						<button class="btn btn-primary loadmore">Load More</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$('.loadmore').click(function(event) {
		var row = Number($('#row').val());
    var allcount = Number($('#all').val());
    var rowperpage = 12;
    row = row + rowperpage;
		event.preventDefault();
		if(row <= allcount){
      $("#row").val(row);
			$('body').loading();
			$.ajax({
			  url: '<?=base_url('userdata/load_galery') ?>',
			  type: 'post',
			  dataType: 'json',
			  data: {row},
			  beforeSend:function(){
          $(".loadmore").text("Loading...");
        },
			})
			.done(function( data ) {
			  setTimeout(function() {
          $(".post:last").after(data).show().fadeIn("slow");
          var rowno = row + rowperpage;
          if(rowno >= allcount){
            $('.loadmore').hide();
          }else{
            $(".loadmore").text("Load More");
          }
          $('body').loading('stop');
	      }, 1000);
			})
		}else{
			$('.loadmore').hide();
		}
	});
</script>

<script src="<?=base_url()?>assets/libs/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
<script src="<?=base_url()?>assets/libs/magnific-popup/meg.init.js"></script>