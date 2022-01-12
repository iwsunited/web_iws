<?php $data = $this->db->get_where('master_notif', ['notif_id' => get('id')])->row(); 
	
	if ($this->session->userdata('type') != 'member'){
		$update['notif_statusadmin'] = 'done';
	}else{
		$update['notif_statusmember'] = 'done';
	}
	$this->db->where('notif_id', get('id'));
	$this->db->update('master_notif', $update);

 ?>

<div class="card bg-light border-light" >
  <div class="card-header"><i class="fa fa-clock"></i> <?=date('d F Y - H:i:s', strtotime($data->notif_created))?></div>
  <div class="card-body text-dark">
    <p class="card-text"><?=$data->notif_text?></p>
  </div>
</div>

<script type="text/javascript">
	$(".notifikasi").load(" .notifikasi > *");
	$('#data_table_notif').DataTable().ajax.reload(null, false);
</script>