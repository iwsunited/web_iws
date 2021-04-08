
<div class="navigation">

	<?php if ($this->session->userdata('type') == 'member' ){ ?>
		<li class="nav-small-cap"><i class="mdi mdi-dots-horizontal"></i> <span class="hide-menu">MY VIRTUAL OFFICE</span></li> 
	<?php }else{ ?>
		<li class="nav-small-cap"><i class="mdi mdi-dots-horizontal"></i> <span class="hide-menu">ADMIN MENU</span></li>
	<?php } ?>
	
	<?php 
		$menus = $this->session->userdata('menu_id') ;
		set_active($menus);

		$active = ((get_active() == '') || (get_active() == 'index'))? 'active' : '';
		echo '
		<li class="sidebar-item '.$active.'"> 
			<a class="sidebar-link waves-effect waves-dark sidebar-link" href="'.base_url('').'"  aria-expanded="false">
				<i class="mdi mdi-home"></i><span class="hide-menu">Beranda</span>
			</a>
		</li>
		';

		$access_id = $this->session->userdata('hak_access');	
		

		$access_id = $this->session->userdata('hak_access');	
		$this->db->order_by('menu_order', 'asc');
		$this->db->join('master_menu', 'menu_id = amenu_menuid', 'left');
		$this->db->where('amenu_accessid', $access_id);
		$this->db->where('menu_headid', '0');
		$this->db->where('menu_view', 'true');
		$access_menu = $this->db->get('master_amenu');
		foreach ($access_menu->result() as $menu) {
			if ($menu->menu_link != '-'){
				if ($menu->amenu_read == 1){

					$active = (get_active() == $menu->menu_id)? 'active' : '';
					echo '
					<li class="sidebar-item '.$active.'"> 
						<a class="sidebar-link waves-effect waves-dark sidebar-link" href="'.base_url($menu->menu_link).'"  aria-expanded="false">
							<i class="mdi '.$menu->menu_icon.'"></i><span class="hide-menu">'.$menu->menu_name.'</span>
						</a>
					</li>
					';
				}
			}else{
				$this->db->join('master_menu', 'menu_id = amenu_menuid', 'left');
				$this->db->where('amenu_accessid', $access_id);
				$this->db->where('menu_headid', $menu->menu_id);
				$this->db->where('amenu_read', 1);
				$this->db->where('menu_view', 'true');

				$this->db->order_by('menu_order', 'asc');
				$cek_submenu = $this->db->get('master_amenu');
				if ($cek_submenu->num_rows() > 0){
					
					echo '
					<li class="sidebar-item ">
						<a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
							<i class="mdi  '.$menu->menu_icon.'"></i>
							<span class="hide-menu">'.$menu->menu_name.'</span></a>
							<ul aria-expanded="false" class="collapse  first-level">';
								foreach ($cek_submenu->result() as $submenu) {
									if ($submenu->amenu_read == 1){
										// untuk bonus old saja

										if (($submenu->menu_link == 'page/daily_bonus_old') && (secureid() >= 45670)){
										}else{
											$active = (get_active() == $submenu->menu_id)? 'active' : '';
											echo '<li class="sidebar-item '.$active.'"><a href="'.base_url($submenu->menu_link).'" class="sidebar-link"><i class="mdi '.$submenu->menu_icon.'"></i><span class="hide-menu"> '.$submenu->menu_name.' </span></a></li>';
										}
									}
								}
						echo '
							</ul>
						</li>
					';
				}
			}
			
		}

	?>
</div>

