<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Main extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		// Proses cek posisi pembelian
		$date = date('Y-m-d');
		$jam = date('H:i:s');
		
		if (($jam >= date('H:i:s', strtotime('23:45:00'))) || ($jam <= date('H:i:s', strtotime('24:15:00')))){
			$this->mainmodel->hapus_semua_penjualan_yang_belum_terbayar();
			$this->mainmodel->hapus_notif_serial();
			$this->mainmodel->hapus_bcahit();
			if ($this->session->userdata('type') == 'member'){
				$this->logout();
			}
		}
		if ($date != option('running_modul')){
			$this->bonusmodel->antrikan_bonus_kemarin(); 
			$this->mainmodel->checkPengirimanProduk();
			$this->mainmodel->clearTemporaryEvi();
			$this->mainmodel->checkRegisterJaringan();
			$this->mainmodel->checkFormRegister90Days();
			$this->mainmodel->cek_expired_user_ro();
			// Proses arsip bonus kemarin
			if ($_SERVER['HTTP_HOST'] != 'localhost'){
				//$this->cek_mutasi();
			}
			$this->bonusmodel->antrikan_bonus_kemarin();

			// $this->bonusmodel->antrikan_bonus_generasi_titik('GENERASI');
			// $this->bonusmodel->antrikan_bonus_generasi_titik('TITIK');
			option_update('running_modul', $date);
		}
	}

	public function callback_wa($value='')
	{
		return true;
	}

	public function cek_mutasi($value='')
	{
		$this->load->model('bcamodel');

		$rs1 = $this->bcamodel->do('cek_mutasi', ['rek' => '0333044444','start_date' => date('Y-m-d', strtotime('-1 day')),'end_date' => date('Y-m-d', strtotime('-1 day')) ]);
		$rs2 = $this->bcamodel->do('cek_mutasi', ['rek' => '0333816706','start_date' => date('Y-m-d', strtotime('-1 day')),'end_date' => date('Y-m-d', strtotime('-1 day')) ]);

		$no = 0;

		echo "<pre>";
		print_r ($rs2);
		echo "</pre>";
		$insert = true;
		$insert2 = true;

		if (json_decode($rs1)->ErrorCode == 'ESB-07-271'){
			$insert = false;
		}
		if (json_decode($rs2)->ErrorCode == 'ESB-07-271'){
			$insert2 = false;
		}

		if ($insert){
			foreach (json_decode($rs1)->Data as $data){
				$insertt[$no]['mutasi_bank'] = 'BCA444';
				$insertt[$no]['mutasi_amount'] = number_format($data->TransactionAmount, 0,'','');
				$insertt[$no]['mutasi_type'] = $data->TransactionType;
				$insertt[$no]['mutasi_jurnalid'] = '';
				$insertt[$no]['mutasi_desc'] = $data->Trailer;
				$insertt[$no]['mutasi_date'] = date('Y-m-d', strtotime('-1 day'));
				$no++;
			}
		}
		if ($insert2){
			foreach (json_decode($rs2)->Data as $data){
				$insertt[$no]['mutasi_bank'] = 'BCA706';
				$insertt[$no]['mutasi_amount'] = number_format($data->TransactionAmount, 0,'','');
				$insertt[$no]['mutasi_type'] = $data->TransactionType;
				$insertt[$no]['mutasi_jurnalid'] = '';
				$insertt[$no]['mutasi_desc'] = $data->Trailer;
				$insertt[$no]['mutasi_date'] = date('Y-m-d', strtotime('-1 day'));
				$no++;
			}
		}
		if (count($insertt) > 0){
			$this->db->insert_batch('master_mutasi', $insertt);
		}
	}

	public function JNE($function='', $param1 = '', $param2 = '')
	{
		$this->load->model('jnemodel');
		$data 	= $this->jnemodel->$function($param1,$param2);
		$this->output->set_content_type('application/json');
		echo "<pre>";
		print_r ($data);
		echo "</pre>";
		// Nanti diganti return agar bisa dibaca
	}

	function check_login($value='')
	{
		if ( $this->session->userdata('logged_in') == FALSE ) {
			$this->data['captcha']	= '';
			$this->load->view('app_login', $this->data);
		}else{
			return true;
		}
	}

	function ilearn($value='')
	{
			if ($this->check_login()){
				$this->data['captcha']	= '';
				$this->load->view('app_learn', $this->data);
			}
	}

	function panduan($value='')
	{
			if ($this->check_login()){
				$this->data['book']	= $value;
				$this->load->view('app_panduan', $this->data);
			}
	}

	public function basicx($value='')
	{
		if ( $this->session->userdata('login_basic') == TRUE ) {
			$this->load->view('app_basicsuccess', '');
		}else{
			$this->load->view('app_basic', '');
		}
	}

	function index( $filename = 'index', $pages = '', $userid='' )
	{
		
		$this->data['pageTitle']	= 'Title';
		if ($filename == 'register'){
			$this->load->view('app_registeroutsite', '');
		}else if($filename == 'undangan'){
			if ($pages == 'pay'){
				$this->data['pageTitle']	= 'PEMBAYARAN UNDANGAN';
				$this->load->view('app_payment', ['code' => $userid]);
			}else{
				$this->data['pageTitle']	= 'UNDANGAN';
				$this->load->view('app_undangan', ['code' => $pages]);
			}
		}else{
			
			if ( isset($_POST['submit_login']) ) {
				
				$this->data['login_status'] = $this->usermodel->do_login(post('user_id'), post('user_password'));

			} 
			if ( $this->session->userdata('logged_in') == TRUE ) {
				$page = ($pages == 'adminpage')? 'adminpage/' : 'page/' ;
				$prefix = ($pages == 'adminpage')? 'admin' : 'user' ;
				
				$filenames = ($filename == 'index')? '' : $filename ;
				$this->db->where('menu_link', $page.''.$filenames);
				$cekmenu = $this->db->get('master_menu');
				$include_uri = array('shopcart','edit_user','kode_etik','ilearn','shoprsp_detail','evi_detail');
				$menu = 0;

				if ($filename != 'index'){
					if (($cekmenu->num_rows() > 0) || in_array($filename, $include_uri)){
						$is_allowed = (in_array($filename, $include_uri))? 2 : 0;
						$subrow = $cekmenu->row();
						$menu = ($is_allowed == 2) ? $is_allowed : $subrow->menu_id;
						set_title(($is_allowed == 2) ? $filename : $subrow->menu_name);
						$this->data['pageTitle']	= ($is_allowed == 2) ? $filename : $subrow->menu_name;
						$this->session->set_userdata(['menu_id' => $menu]);

						if (($this->accessmodel->CheckHakAccess('view', $menu)) || ($is_allowed == 2)){
								$this->data['id_kiriman'] = $userid;
								$this->data['content'] = $this->load->view($prefix.'/inc_'.$filename, $this->data, true);
								
								$this->data['footer'] = $this->load->view('library/admin_footer', $this->data, true);
							
							$this->load->view('app_index', $this->data);
						}else{
							//echo 'here';
							$this->empatkosongempat();
						}
					}else{
						$this->empatkosongempat();
					}
				}else{
					// Khusus INDEX
					if ($this->session->userdata('type') != 'admin'){
						$this->data['content'] = $this->load->view('user/inc_index', $this->data, true);
						$this->data['footer'] = '';
					}else{
						$this->data['content'] = $this->load->view('admin/inc_index', $this->data, true);
						$this->data['footer'] = $this->load->view('library/admin_footer', $this->data, true);
					}
					$this->load->view('app_index', $this->data);
				}

			} else {

				$this->data['captcha']	= '';
				$this->load->view('app_login', $this->data);

			}

		}
		
	}

	public function register($upline='',$posisi='1',$pcc='')
	{
		$data['upline'] = $upline;
		$data['posisi'] = $posisi;
		$data['pcc'] = $pcc;
		if ($this->check_login()){
			$this->load->view('app_register', $data, FALSE);
		}
	}

	public function CheckAccess($mode='view', $menu = '')
	{
		echo $this->accessmodel->CheckHakAccess($mode, $menu);
	}

	function edit( $filename = 'index', $metode = 'edit' )
	{
		
		if (( $this->session->userdata('logged_in') == TRUE ) && ( $this->session->userdata('member_type') == 'admin' )) {
			$this->data['content'] = $this->load->view('admins/edit/'.$filename.'_'.$metode, [], true);
			$this->load->view('admins/adm_index', $this->data);

		}else{
			$this->empatkosongempat();
		}
		
	}

	public function logout($user=''){
	
		$this->session->sess_destroy();
		if ($user != ''){
			redirect('page/edit_profile?user='.$user, 301);
		}else{
			redirect('', 301);
		}
	}

	public function logout_basic($user=''){
	
		$this->session->sess_destroy();
		redirect('basic', 301);
		
	}


	public function empatkosongempat()
	{

		$this->load->view('errors/html/custom_404');

	}

	public function networktree( $userid = null )
	{

		//chek login sek
		if ( $this->session->userdata('logged_in') == TRUE ) {
			if ($this->session->userdata('type') != 'admin'){
				if ($this->accessmodel->CheckHakAccess('view', '5') == false){
					redirect('', 'refresh');
				}
			}
			$this->load->helper('text');

			if ( $userid == null ) {
				$this->data['userid'] = $this->session->userdata('secure_id');
			} else {
				$this->data['userid'] = $userid;
			}

			if( $this->data['userid'] < $this->session->userdata('secure_id') ){
				$this->session->set_flashdata('message', alert('error', "User Tidak Ditemukan "));
				redirect('main/networktree/'.$this->session->userdata('secure_id').'','refresh');
			}

			$this->db->order_by('secure_id', 'asc');
			$this->db->join('master_member', 'secure_member_id = member_id', 'left');
			$this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
			$this->db->join('master_bv', 'bv_userid = secure_id', 'left');
			$get_user_data = $this->db->get_where('master_secure', ['secure_id' => $this->data['userid']]);

			if( $get_user_data->num_rows() > 0 )
			{

				$userdata = $get_user_data->row();
				// $userpacket = $this->db->get_where('master_paket', array( 'paket_id' => $userdata->secure_paket ))->row();

				//cecking file user avatar
				if ( file_exists( 'assets/uploads/user/'.$userdata->member_foto ) ) {
					$user_avatar = $userdata->member_foto;
				} else {
					$user_avatar = 'user_man.png';
				}

				$this->data['main_user']['userid'] = $userdata->secure_id;
				$this->data['main_user']['pin'] 	= $userdata->secure_username;
				$this->data['main_user']['fullname'] = $userdata->member_nama;
				$this->data['main_user']['mybv'] = $userdata->bv_amount;
				$this->data['main_user']['leftoffset'] = $userdata->bvjaringan_left;
				$this->data['main_user']['rightoffset'] = $userdata->bvjaringan_right;
				$this->data['main_user']['member_paket'] = $userdata->secure_paket;
				// $this->data['main_user']['packet'] = $userpacket->paket_nama;
				// $this->data['main_user']['packet_color'] = $userpacket->paket_warna;
				$this->data['main_user']['result'] = '1';
				$this->data['non_responsive']		= TRUE;
				$this->data['main_user']['avatar'] = $user_avatar;
				$this->data['footer'] = '';
				$this->data['content'] = $this->load->view('library/lib_networktree', $this->data, true);
				$this->load->view('app_index', $this->data);

			} else{

				redirect('', 301);

			}

		} else {

			/*$this->data['captcha']	= $this->captcha();
			$this->load->view('app_login', $this->data);*/
			redirect('', 301);

		}

	}


	public function networktest( $userid = null )
	{

		//chek login sek
		if ( $this->session->userdata('logged_in') == TRUE ) {
			if ($this->session->userdata('type') != 'admin'){
				redirect('', 'refresh');
			}
			$this->load->helper('text');

			if ( $userid == null ) {
				$this->data['userid'] = $this->session->userdata('secure_id');
			} else {
				$this->data['userid'] = $userid;
			}

			if( $this->data['userid'] < $this->session->userdata('secure_id') ){
				$this->session->set_flashdata('message', alert('error', "User Tidak Ditemukan "));
				redirect('main/networktree/'.$this->session->userdata('secure_id').'','refresh');
			}

			$this->db->order_by('secure_id', 'asc');
			$this->db->join('master_member', 'secure_member_id = member_id', 'left');
			$this->db->join('master_bvjaringan', 'bvjaringan_userid = secure_id', 'left');
			$this->db->join('master_bv', 'bv_userid = secure_id', 'left');
			$get_user_data = $this->db->get_where('master_secure', ['secure_id' => $this->data['userid']]);

			if( $get_user_data->num_rows() > 0 )
			{

				$userdata = $get_user_data->row();
				// $userpacket = $this->db->get_where('master_paket', array( 'paket_id' => $userdata->secure_paket ))->row();

				//cecking file user avatar
				if ( file_exists( 'assets/uploads/user/'.$userdata->member_foto ) ) {
					$user_avatar = $userdata->member_foto;
				} else {
					$user_avatar = 'user_man.png';
				}

				$this->data['main_user']['userid'] = $userdata->secure_id;
				$this->data['main_user']['pin'] 	= $userdata->secure_username;
				$this->data['main_user']['fullname'] = $userdata->member_nama;
				$this->data['main_user']['mybv'] = $userdata->bv_amount;
				$this->data['main_user']['leftoffset'] = $userdata->bvjaringan_left;
				$this->data['main_user']['rightoffset'] = $userdata->bvjaringan_right;
				$this->data['main_user']['member_paket'] = $userdata->secure_paket;
				// $this->data['main_user']['packet'] = $userpacket->paket_nama;
				// $this->data['main_user']['packet_color'] = $userpacket->paket_warna;
				$this->data['main_user']['result'] = '1';
				$this->data['non_responsive']		= TRUE;
				$this->data['main_user']['avatar'] = $user_avatar;
				$this->data['footer'] = '';
				$this->data['content'] = $this->load->view('library/lib_networktree_test', $this->data, true);
				$this->load->view('app_index', $this->data);

			} else{

				redirect('', 301);

			}

		} else {

			/*$this->data['captcha']	= $this->captcha();
			$this->load->view('app_login', $this->data);*/
			redirect('', 301);

		}

	}

	
	public function modal( $filename = 'null', $data = '' )
	{

		if ( file_exists('application/views/library/modal/'.$filename.'.php') ) {
			
			echo $this->load->view( 'library/modal/'.$filename , ($data == '')? array() : $data , TRUE);

		}

	}

	public function adminmodal( $filename = 'null', $data = '' )
	{

		if ( file_exists('application/views/admin/library/modal/'.$filename.'.php') ) {
			
			echo $this->load->view( 'admins/library/modal/'.$filename , ($data == '')? array() : $data , TRUE);

		}

	}

}

/* End of file  */
/* Location: ./application/controllers/ */
