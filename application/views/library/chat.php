<style type="text/css">
	.chat{
		border: 1px solid #ebebeb;
		padding: 10px;
		margin: 2px;
		width: 90%;
		display: block;
		float: left;
	}
	.date{
		text-align: right;
		font-size: 12px
	}
	.from_user{
		float: right;
		border-radius: 20px 5px 5px 20px;
	}
	.from_admin{
		border-radius: 5px 20px 20px 5px;
	}
	.mailbox-read-message{
		height: calc(100vh - 15rem);
		overflow: scroll;
	}
</style>
<div class="card-body">
  <div class="table-responsive ">
    <?php 
    	$get_detail = get('detail_id');
    	$tiket = [];
    	if (get('detail_id') != ''){
	    	$this->db->where('tiket_id', $get_detail);
	    	if ($this->session->userdata('type') == 'member'){
	    		$this->db->where('tiket_userid', secureid());
	    	}else{
	    		$this->db->join('master_secure', 'secure_id = tiket_userid', 'left');
	    		$this->db->join('master_member', 'secure_member_id = member_id', 'left');
	    	}
	    	$this->db->join('master_topik', 'topik_id = tiket_topik', 'left');
	    	$get_topik = $this->db->get('master_tiket');
	    	if ($get_topik->num_rows() == 0){
	    		redirect('page/tiket','301');
	    	}
	    	$tiket = $get_topik->row();
    ?>

    <div class="col-md-12">
      <div class="card card-primary card-outline" style="border: 1px solid #ebebeb">
        <div class="card-header">
        	<div class="row">
          	<div class="mr-2">
          		<a href="<?=base_url( ($this->session->userdata('type') != 'member')? 'adminpage/tiketadmin' : 'page/tiket' )?>" class="btn btn-primary mb-3"><i class="fas fa-chevron-left"></i></a>
          	</div>
          	<div class="col-11">
          		<h5 class="card-title"> <?=$tiket->tiket_judul?> 
          			<span style="float: right; font-size: 11px" class="text-muted">
          				<?=date('d F Y h:i A', strtotime($tiket->tiket_created))?>
          				<?php 
		            		if ($this->session->userdata('type') == 'admin'){
		            			echo '<br><a target="_blank" href="'.base_url('adminpage/member_all?pin='.$tiket->secure_username).'">('.$tiket->secure_username.')</a> '. $tiket->member_nama;
		            			echo '<br>0'.$tiket->member_telf.' - '.$tiket->secure_serial;
		            		}
		            	 ?>
          			</span>
          		</h5>
           		<h5><?=$tiket->topik_name?></h5>
          	</div>
          </div>
          
        </div>
        <!-- /.card-header -->
        <div class="card-body p-0">
          <!-- /.mailbox-controls -->
          <div class="mailbox-read-message" id="isi_chat">
          	<?php 
          		$this->db->where('chat_tiketid', get('detail_id'));
          		$this->db->join('master_karyawan', 'karyawan_id = chat_from', 'left');
          		$get = $this->db->get('master_chat');
          		foreach ($get->result() as $data) {
          		?>
		          	<div class="chat <?=($data->chat_from != 'member')? 'from_admin' : 'from_user'?>">
		          		<?php if ($this->session->userdata('type') != 'member'){ ?>
		            	<?=($data->chat_from != 'member')? '<span class="text-muted">'.$data->karyawan_nama.' : </span><br>' : '' ?><?php } ?><?='<p style="font-family:sans-serif;font-size: 1em;word-wrap: break-word">'.$data->chat_text.'</p>'?>
		            	<div class="date text-muted"><?=date('d F Y H:i:s A', strtotime($data->chat_created))?></div>
		            </div>
	          <?php } ?>
          </div>
          <!-- /.mailbox-read-message -->
        </div>

        <div class="card-footer">
        	<?php 
        		if ($tiket->tiket_status == 'open'){
        	?>
		      <?= form_open('', ['id' => 'form_chat', 'class' => 'form-inline']); ?>
          	<div class="form-group" style="width: 100%">
			        <div class="input-group" style="width: 100%">
		        		<input type="hidden" name="tiket_id" value="<?=get('detail_id')?>">
			        	<textarea name="message" required="" id="message" style="border-radius: 10px 0 0 10px; resize: none;" class="form-control p-3"></textarea>
								<button type="submit" class="input-group-text"  style="border-radius: 0 10px 10px 0" id="submit">Kirim!</button>
		        	</div>
		      	</div>
					<?=form_close(); }?>
          <div class="float-left mt-2">
          	<?php if ($tiket->tiket_status == 'open'){ if ($this->session->userdata('type') != 'member'){ ?>
	            <button type="button" class="btn btn-default close_tiket"><i class="fa fa-lock"></i> Close Tiket</button>
	          <?php }}else{ ?>
	          	<?='Tiket Close : '.date('d F Y H:i:s A', strtotime($tiket->tiket_close_date))?>
	          <?php } ?>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
	</div>
</div>
<script type="text/javascript">
	function scrollToBottom () {
		$("#isi_chat").animate({ scrollTop: $(document).height() }, 200);
	}
	
	<?php if (get('detail_id') != ''){ ?>
		window.onload=function () {
			scrollToBottom();
			setInterval(check_new_message, 2000);
		}
		function check_new_message() {
			$.ajax({
			  url: '<?=base_url('chatdata/check_new_message') ?>',
			  type: 'post',
			  dataType: 'json',
			  data: {detail_id:<?=get('detail_id')?>}
			})
			.done(function( data ) {
				var numItems = $('.chat').length;
				if (data.count > numItems){
			  	reload_message();
			  }
			})
		}
		$('.close_tiket').click(function(event) {
			event.preventDefault();
			Swal.fire({
	      title: 'Close Tiket ?',
	      text: "",
	      icon: 'warning',
	      showCancelButton: true,
	      confirmButtonColor: '#3085d6',
	      cancelButtonColor: '#d33',
	      confirmButtonText: 'Ya',
	      cancelButtonText: 'Tidak'
	    }).then((result) => {
	      if (result.value) {
	      	$('body').loading();
	        $.ajax({
					  url: '<?=base_url('chatdata/close') ?>',
					  type: 'post',
					  dataType: 'json',
					  data: {tiket_id:<?=get('detail_id')?>},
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
	      }
	    })
		});
		const ele = document.getElementById('message');
		ele.addEventListener('keydown', function(e) {
	    const keyCode = e.which || e.keyCode;
	    if (keyCode === 13 && !e.shiftKey) {
	      e.preventDefault();
	      $('#submit').click();
	    }
		});
	<?php } ?>

	

	function reload_message() {
		$('#isi_chat').loading();
		$('#isi_chat').load(" #isi_chat > *");
		scrollToBottom();
		$('#isi_chat').loading('stop');
	}

	$('#form_chat').submit(function(event) {
		event.preventDefault();
		$('#isi_chat').loading();
		$.ajax({
		  url: '<?=base_url('chatdata/send_message') ?>',
		  type: 'post',
		  dataType: 'json',
		  data: $('#form_chat').serialize(),
		})
		.done(function( data ) {
		  if (data.status) {
	    	reload_message();
	    	$('#form_chat').trigger("reset");
	    	$('#isi_chat').loading('stop');
	    }
		})
	});


	
</script>
