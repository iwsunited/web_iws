<link href="<?=base_url()?>assets/libs/magnific-popup/dist/magnific-popup.css" rel="stylesheet">
<div class="row el-element-overlay">
	<?php 
		$this->db->order_by('galery_id', 'desc');
		$this->db->where('galery_status !=', 'delete');
		$this->db->where('galery_by', secureid());
		$ga = $this->db->get('master_galery')->result();
		foreach ($ga as $gambar) {
			$butt = '<li class="el-item"><a class="btn btn-danger danger btn-outline el-link hapusga" data-id="'.$gambar->galery_id.'" href="javascript:void(0);"><i class="icon-trash"></i></a></li>';
			if ($gambar->galery_status == 'new'){
				$status = 'Belum diverifikasi';
			}else if ($gambar->galery_status == 'gagal'){
				$status = 'Gagal verifikasi';
			}else if ($gambar->galery_status == 'publish'){
				$status = 'Lolos verifikasi';
				$butt = '';
			}
	?>
		<div class="col-lg-4 col-md-6 post" id="<?=$gambar->galery_id?>">
	    <div class="card">
        <div class="el-card-item">
          <div class="el-card-avatar el-overlay-1">
            <a class="image-popup-vertical-fit" href="<?=base_url('assets/uploads/galery/').$gambar->galery_image?>"> <img class="img-responsive rounded img-galery" src="<?=base_url('assets/uploads/galery/').$gambar->galery_image?>" alt=""/></a>
            <div class="el-overlay">
              <ul class="list-style-none el-info">
                <li class="el-item"><a class="btn default btn-outline image-popup-vertical-fit el-link" href="<?=base_url('assets/uploads/galery/').$gambar->galery_image?>"><i class="icon-magnifier"></i></a></li>
                <?=$butt?>
              </ul>
	          </div>
          </div>
          <div class="el-card-content">
            <h4 class="m-b-0">Status : <?=$status?></h4><span class="text-muted"><?=$gambar->galery_name?></span>
          </div>
        </div>
	    </div>
	  </div>
  <?php } ?>
</div>

<script type="text/javascript">
	$('.hapusga').click(function(event) {
		event.preventDefault();
		$('body').loading();
		id = $(this).data('id');
		$.ajax({
		  url: '<?=base_url('userdata/hapus_galery') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: {id},
		})
		.done(function( data ) {
		  Swal.fire({
		    title: data.heading,
		    html: data.message,
		    icon: data.type
		  }).then(function(){
		    if (data.status) {$("#"+id).hide();}
		  })
		})
		.always(function(){
		  $('body').loading('stop');
		});
	});
</script>

<script src="<?=base_url()?>assets/libs/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
<script src="<?=base_url()?>assets/libs/magnific-popup/meg.init.js"></script>