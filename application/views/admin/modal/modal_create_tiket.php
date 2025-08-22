<?=form_open('', ['id' => 'makeTiket']);?>
<div class="row">
	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		<div class="form-group">
		  <label for="inputGroupSelect01">Member</label>
			<div class="input-group">
	      <span class="input-group-text" id="basic-addon1">IWS</span>
	      <input type="number" name="member" id="member" class="form-control text-center text-uppercase" placeholder="XXXXXXX" required="required">
	      <button class="input-group-text btn-success" style="cursor: pointer;" id="cari_btn">CARI</button>
	    </div>
	  </div>
	  <div class="form-group">
			<label id="nama"></label>
		</div>
    <div class="form-group">
			<label>Kategori / Topik :</label>
			<select class="form-control" disabled required="required" name="topik" id="topik">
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
			<input type="text" class="form-control" id='judul' disabled maxlength="100" name="judul" required="required" >
		</div>
		<input type="hidden" name="id" id="id">
		<button type="submit" class="btn btn-warning">Buat Tiket</button>
		<button type="button" data-dismiss="modal" class="btn btn-default">Batal</button>
	</div>
</div>

<script type="text/javascript">
	$('#cari_btn').click(function(event) {
		event.preventDefault();
		member = $('#member').val();
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('chatdata/cek_member') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: {member},
		})
		.done(function( data ) {
			if (data.status){
				$('#nama').html(data.nama);
				$('#id').val(data.id);
				$('#topik').prop('disabled', null);
				$('#judul').prop('disabled', null);
				$('#topik').focus();
			}else{
			  Swal.fire({
			    title: data.heading,
			    html: data.message,
			    icon: data.type
			  });
			}
		})
		.always(function(){
		  $('body').loading('stop');
		});
	});

	$('#makeTiket').submit(function(event) {
		event.preventDefault();
		$('body').loading();
		$.ajax({
		  url: '<?=base_url('chatdata/makeTiket') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#makeTiket').serialize(),
		})
		.done(function( data ) {
			if (data.status){
			  Swal.fire({
			    title: data.heading,
			    html: data.message,
			    icon: data.type
			  }).then(function(){
			    if (data.status) {
			    	location.href = 'tiketadmin?todo=show_detail&detail_id='+data.id;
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
