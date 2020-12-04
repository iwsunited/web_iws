<?php 
	$id = $this->input->get('id');
	$this->db->order_by('menu_order', 'asc');
	$this->db->where('menu_headid', '0');

	$get = $this->db->get('master_menu');

	$nama = '';
	if (isset($id)){
		$akses = $this->db->get_where('master_access', ['access_id' => $id])->row();
		$nama = $akses->access_name;
	}
	?>

	<?=form_open('', ['id' => 'accessPrior']); echo form_hidden('id', $id);?>
		
		<div class="row">
			<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
				<div class="form-group">
					<label for="">Nama Akses</label>
					<input type="text" value="<?=$nama?>" name="access_name" required="" class="form-control" placeholder="Nama Hak Akses">
				</div>
				<table class="table">
					<thead>
					<tr>
						<th>No</th>
						<th>Menu</th>
						<th>Lihat <i class="fa fa-eye"></i></th>
						<th>Insert <i class="fa fa-pencil-square-o"></i></th>
						<th>Edit <i class="fa fa-pencil"></i></th>
						<th>Delete <i class="fa fa-trash-o"></i></th>
					</tr>
					</thead>
					<tbody>
				<?php
					$no = 1;
					$id_button = 1;
					foreach ($get->result() as $menu) {
						$this->db->join('master_amenu', 'amenu_accessid = access_id', 'left');
						if (isset($id)){
							$this->db->where('access_id', $id);
						}
						$this->db->where('amenu_menuid', $menu->menu_id);
						$id_button = $menu->menu_id;
						$get_access = $this->db->get('master_access');

						if ($get_access->num_rows() > 0){
							$data_access = $get_access->row();
							$canView = ($data_access->amenu_read == 1)? 'checked' : '';
							$canInsert = ($data_access->amenu_create == 1)? 'checked' : '';
							$canDelete = ($data_access->amenu_delete == 1)? 'checked' : '';
							$canEdit = ($data_access->amenu_update == 1)? 'checked' : '';
						}else{
							$canView = '';
							$canInsert = '';
							$canDelete = '';
							$canEdit = '';
						}

						?>
							<tr>
								<td><?php echo ($menu->menu_headid == 0)? $no++ : ''; ?></td> 
								<td><?php echo ($menu->menu_headid != 0)? "&nbsp;<i class='fa fa-minus' />&nbsp;\t" : '' ?><?=$menu->menu_name?></td>
								<td>
									<?php if ($menu->menu_link != '-'){?>
										<input type="checkbox" class="theCheckbox" id="view-<?=$id_button?>" name="<?=$id_button?>|view" <?=$canView?> >
										<label for="view-<?=$id_button?>">view</label>
									<?php }?>
								</td>
								<td>
									<?php if ($menu->menu_link != '-'){?>
										<input type="checkbox" class="theCheckbox" id="insert-<?=$id_button?>" name="<?=$id_button?>|insert" <?=$canInsert?> >
										<label for="insert-<?=$id_button?>">insert</label>
									<?php }?>
								</td>
								<td>
									<?php if ($menu->menu_link != '-'){?>
										<input type="checkbox" class="theCheckbox" id="edit-<?=$id_button?>" name="<?=$id_button?>|edit" <?=$canEdit?> >
										<label for="edit-<?=$id_button?>">edit</label>
									<?php }?>
								</td>
								<td>
									<?php if ($menu->menu_link != '-'){?>
									<input type="checkbox" class="theCheckbox" id="delete-<?=$id_button?>" name="<?=$id_button?>|delete" <?=$canDelete?> >
									<label for="delete-<?=$id_button?>">delete</label>
									<?php }?>
								</td>
							</tr>
							<?php 
								$this->db->order_by('menu_order', 'asc');
								$this->db->where('menu_headid', $menu->menu_id);

								$get2 = $this->db->get('master_menu');

								if ($get2->num_rows() > 0){
									foreach ($get2->result() as $submenu) {
										if (isset($id)){
											$this->db->where('access_id', $id);
										}
										$this->db->join('master_amenu', 'amenu_accessid = access_id', 'left');
										$this->db->where('amenu_menuid', $submenu->menu_id);
										$get_access2 = $this->db->get('master_access');

										$id_button = $submenu->menu_id;
										if ($get_access2->num_rows() > 0){
											$data_access2 = $get_access2->row();
											$canView = ($data_access2->amenu_read == 1)? 'checked' : '';
											$canInsert = ($data_access2->amenu_create == 1)? 'checked' : '';
											$canDelete = ($data_access2->amenu_delete == 1)? 'checked' : '';
											$canEdit = ($data_access2->amenu_update == 1)? 'checked' : '';
										}else{
											$canView = '';
											$canInsert = '';
											$canDelete = '';
											$canEdit = '';
										}
										?>
										<tr>
											<td></td>
											<td><i class='fa fa-minus' /></i> <?=$submenu->menu_name?></td>
											<td>
												<?php if ($submenu->menu_link != '-'){?>
													<input type="checkbox" class="theCheckbox" id="view-<?=$id_button?>" name="<?=$id_button?>|view" <?=$canView?> >
													<label for="view-<?=$id_button?>">view</label>
												<?php } ?>
											</td>
											<td>
												<?php if ($submenu->menu_link != '-'){?>
													<input type="checkbox" class="theCheckbox" id="insert-<?=$id_button?>" name="<?=$id_button?>|insert" <?=$canInsert?> >
													<label for="insert-<?=$id_button?>">insert</label>
												<?php } ?>
											</td>
											<td>
												<?php if ($submenu->menu_link != '-'){?>
													<input type="checkbox" class="theCheckbox" id="edit-<?=$id_button?>" name="<?=$id_button?>|edit" <?=$canEdit?> >
													<label for="edit-<?=$id_button?>">edit</label>
												<?php } ?>
											</td>
											<td>
												<?php if ($submenu->menu_link != '-'){?>
													<input type="checkbox" class="theCheckbox" id="delete-<?=$id_button?>" name="<?=$id_button?>|delete" <?=$canDelete?> >
													<label for="delete-<?=$id_button?>">delete</label>
												<?php } ?>
											</td>
										</tr>
										<?php
									}
								}
							?>

						<?php
						$id_button++;
					}
				?>
				</tbody>	
				</table>
			</div>
		</div>
  	<div id="alert_modal_access"></div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-primary" >Simpan</button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Keluar</button>
  </div>
	</form>

	<script type="text/javascript">
		$('#accessPrior').submit(function(event){
			event.preventDefault(); 
			$('body').loading();
			mode = "<?=(isset($id))? 'update' : 'insert' ?>";
			$.ajax({
				url: '<?=site_url('main/CheckAccess/edit') ?>',
				type: 'get',
				dataType: 'json',
			})
			.done(function(data) {
				if (data === 1){
					$.ajax({
						url: '<?php echo site_url('admindata/edit_hak_access')?>',
						type: 'post',
						dataType: 'json',
						data: $('#accessPrior').serialize() + '&mode=' + mode,
					})
					.done(function(data) {
						Swal.fire({
					    title: data.heading,
					    html: data.message,
					    icon: data.type,
					    position: 'top-end',
					    showConfirmButton: false,
							timer: 1500
					  }).then(function(){
					    location.reload();
					  });
					})
					.always(function(data) {
			    	$('body').loading("stop");
			    });
				}else{
					alert('you dont have access to do that');
				}
			})
		});
		
		
	</script>

<style type="text/css">
	#accessPrior input[type="checkbox"] { display: none; }

	#accessPrior input[type="checkbox"] + label {
	  display: block;
	  position: relative;
	  padding-left: 35px;
	  margin-bottom: 20px;
	  font: 14px/20px 'Open Sans', Arial, sans-serif;
	  color: #000;
	  cursor: pointer;
	  -webkit-user-select: none;
	  -moz-user-select: none;
	  -ms-user-select: none;
	}

	#accessPrior input[type="checkbox"] + label:last-child { margin-bottom: 0; }

	#accessPrior input[type="checkbox"] + label:before {
	  content: '';
	  display: block;
	  width: 20px;
	  height: 20px;
	  border: 2px solid #333;
	  position: absolute;
	  left: 0;
	  top: 0;
	  opacity: .6;
	  -webkit-transition: all .12s, border-color .08s;
	  transition: all .12s, border-color .08s;
	}

	#accessPrior input[type="checkbox"]:checked + label:before {
	  width: 10px;
	  top: -5px;
	  left: 5px;
	  border-radius: 0;
	  opacity: 1;
	  border-top-color: transparent;
	  border-left-color: transparent;
	  -webkit-transform: rotate(45deg);
	  transform: rotate(45deg);
	}
</style>
	