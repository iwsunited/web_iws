<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<?=form_open('', ['id' => 'open_tiket']); ?>
			<div class="form-group">
				<label>Kategori / Topik :</label>
				<select class="form-control" required="required" name="topik" id="topik">
					<option selected="" disabled="">PILIH</option>
					<?php 
						$this->db->where('topik_status', 'T');
						$topik = $this->db->get('master_topik');
						foreach ($topik->result() as $data) {
							echo "<option value='$data->topik_id'>$data->topik_name</option>";
						}
					?>
				</select>
			</div>
			<div class="form-group">
				<label>Judul:</label>
				<input type="text" class="form-control" maxlength="100" name="judul" required="required" >
			</div>

			<button type="submit" class="btn btn-warning">Buat Tiket</button>
			<button type="button" data-dismiss="modal" class="btn btn-default">Batal</button>
		<?=form_close()?>
	</div>
</div>


<script type="text/javascript">
	$('#open_tiket').submit(function(event) {
		
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('chatdata/open_tiket') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#open_tiket').serialize(),
		})
		.done(function( data ) {
			if (data.status){
			  Swal.fire({
			    title: data.heading,
			    html: data.message,
			    icon: data.type
			  }).then(function(){
			    if (data.status) {
			    	location.href = 'tiket?todo=show_detail&detail_id='+data.id;
			    }
			  })
			}else{
				Swal.fire({
			    title: data.heading,
			    html: data.message,
			    icon: data.type
			  })
			}
		})
		.always(function(){
		  $('body').loading('stop');
		});
	});
</script>