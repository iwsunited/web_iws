
<div class="page-breadcrumb">
  <div class="row">
    <div class="col-5 align-self-center">
      <h4 class="page-title"><i class="mdi mdi-briefcase-upload"></i> DATA JARINGAN</h4>
      <div class="d-flex align-items-center">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?=base_url('')?>">Jaringan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cek Jaringan</li>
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
	      Filter Member 
	      <?php echo form_open('', array('method' => 'get','class' => 'form-inline mb-2'), null); ?> 
	        <div class="form-group">
	          <input type="text" name="id" id="min" value="<?=get('id')?>" class="form-control" placeholder="IWSXXXXXXX">
	      <?= form_close(); ?>
	    </div>
      <div class="card-body text-center">
      	<center>
	      <div class="card bg-light border-light" style="max-width: 18rem;">
	        <div class="card-header">Header</div>
	        <div class="card-body text-primary">
	          <h5 class="card-title">Data Utama</h5>
	          <p class="card-text">
	          	<?php 
		          	if (get('id') != ''){
		          		$this->db->join('master_member', 'secure_member_id = member_id', 'left');
		          		$this->db->where('secure_username', get('id'));
		          		$head = $this->db->get('master_secure');
		          		$headdata = '';
		          		if ($head->num_rows() > 0){
		          			$headMember = $head->row();
		          			$headdata = $headMember->secure_id;
		          			echo 'NAMA : '.$headMember->member_nama.'<br>';
		          			echo 'UPLINE : '.$headMember->secure_upline.'<br>';
		          		}else{
		          			echo 'ID Tidak ditemukan';
		          			$headdata = '1';
		          		}
		          	}
		          ?>
	          </p>
	        </div>
	      </div>

	      <div class="table-responsive ">
	        <table class="display" style="width:100%">
	        	<?php 
	        		
	        		
        			$isiHead[] = $headdata;
	        		$get = $this->db->query('
								SELECT
									`secure_id`,
									`secure_username`,
									`secure_upline`,
									`secure_posisi`
								FROM(SELECT	* FROM master_secure 
								ORDER BY secure_id,secure_upline) tb_users_sorted, (SELECT @pv := '.$headdata.') initialisation WHERE find_in_set(`secure_upline`, @pv) > 0
								AND @pv := concat(@pv, ",", `secure_upline`) ORDER BY secure_upline DESC
							');

							foreach ($get->result() as $headMembers) {
								if ($headMembers->secure_posisi == '1'){
									$datakiri[] = $headMembers; 
									$datakiri[] = $this->jaringanmodel->percobaan($headMembers->secure_id);
								}else{
									$datakanan[] = $headMembers; 
									$datakanan[] = $this->jaringanmodel->percobaan($headMembers->secure_id);
								}
							}
		        		
	        	?>
	     	 	</table>
	    	</div>
	    </center>
	  	</div>
		</div>
	</div>
</div>

<div>
	     	 		<?php 
	     	 		echo "<pre>";
							print_r ($datakiri);
							echo "</pre>";
	     	 		 ?>
	     	 	</div>
	     	 	<br>
	     	 	<div>
	     	 		<?php echo "<pre>";
							print_r ($datakanan);
							echo "</pre>"; ?>
	     	 	</div>