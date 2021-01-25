<?php $data = $this->db->get('master_notif', ['notif_id' => get('id')])->row(); ?>

<div class="card bg-light border-light" >
  <div class="card-header"><i class="fa fa-clock"></i> <?=date('d F Y - H:i:s', strtotime($data->notif_created))?></div>
  <div class="card-body text-dark">
    <p class="card-text"><?=$data->notif_text?></p>
  </div>
</div>