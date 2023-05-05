<?php 
	
	$list = $this->db->get_where('master_secure',['secure_sponsor' => get('id')]);
	$left = [];
	$right = [];
	$l = 0;
	$r = 0;
	foreach ($list->result() as $data){
		if ($data->secure_pcc == 'left'){
			$left[$l]['nama'] = $data->secure_username;
			$left[$l]['date'] = $data->secure_created;
			$l++;
		}else if ($data->secure_pcc == 'right'){
			$right[$r]['nama'] = $data->secure_username;
			$right[$r]['date'] = $data->secure_created;
			$r++;
		}
	}
?>
<div class="card border-primary">
  <div class="card-header">List Sponsor</div>
  <div class="card-body">
  	<div class="row">
  		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
  			<div class="table-responsive">
		    	<table class="table table-sm">
		    	  <caption>List of left users</caption>
		    	  <thead class="thead-dark text-center">
		    	    <tr>
		    	      <th scope="col">ID</th>
		    	      <th scope="col">Tanggal</th>
		    	    </tr>
		    	  </thead>
		    	  <tbody>
		    	    <?php foreach ($left as $kiri) {?>
		    	    <tr>
		    	      <th scope="col"><?=$kiri['nama']?></th>
		    	      <th scope="col"><?=$kiri['date']?></th>
		    	    </tr>
		    	  	<?php } ?>
		    	  </tbody>
		    	</table>
		    </div>
  		</div>
  		<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
  			<div class="table-responsive">
		    	<table class="table table-sm">
		    	  <caption>List of Right users</caption>
		    	  <thead class="thead-dark text-center">
		    	    <tr>
		    	      <th scope="col">ID</th>
		    	      <th scope="col">Tanggal</th>
		    	    </tr>
		    	  </thead>
		    	  <tbody>
		    	    <?php foreach ($right as $kanan) {?>
		    	    <tr>
		    	      <th scope="col"><?=$kanan['nama']?></th>
		    	      <th scope="col"><?=$kanan['date']?></th>
		    	    </tr>
		    	  	<?php } ?>
		    	  </tbody>
		    	</table>
		    </div>
  		</div>
  	</div>
  </div>
</div>