<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Usermodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function upload_galery($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		
		$this->form_validation->set_rules('nama', 'Nama Foto', 'trim|required');
		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}	

		if ($_FILES['userfile']['name'] == ''){
			$return['status'] = false;
			$return['message'] = 'Silahkan upload gambar terlebih dahulu';
		}

		$config['upload_path'] = './assets/uploads/galery/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$config['max_size']  = '10000';
		$config['max_width']  = '10000';
		$config['max_height']  = '10000';
		
		$this->load->library('upload', $config);
		
		if ( ! $this->upload->do_upload() ){
			$return['status'] = false;
			$return['message'] = $this->upload->display_errors();
		}
	
		if ($return['status']){
			$upload_data 	=  $this->upload->data();
			$config['image_library']    = 'gd2';
			$config['source_image']     = $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/galery/'. $upload_data['file_name'];
			$config['create_thumb']     = false;
			$config['maintain_ratio']   = TRUE;
			$config['quality']          = '80%';
			$config['width']            = 600;
			$config['new_image']        = $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/galery/'. $upload_data['file_name'];
			$this->load->library('image_lib', $config);
			$this->image_lib->resize();

			$userdata = userdata();
			$insert['galery_desc'] = post('desc');
			$insert['galery_image'] 	= $upload_data['file_name'];
			$insert['galery_name'] 	= post('nama');
			$insert['galery_by'] 	= $userdata->secure_id;

			$this->db->insert('master_galery', $insert);
			
			$return['type'] = 'success';
			$return['message'] = 'Gambar Dalam Tahap Validasi, mohon menunggu';
			
			$text = 'User '.$userdata->member_nama.' Menambahkan foto galery baru';
			makeNotif($text,'1','2','adminpage/datagalery');
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text,'admin');
			$this->androidmodel->sendPushAdmin('token_admin', $text, 'admin');

		}
	
		return $return;
	}

	public function hapus_galery($value='')
	{
		$return['status'] = true;
		$return['type'] = 'success';
		$return['message'] = 'Foto Terhapus';
		$up['galery_status'] = 'delete';
		$this->db->where('galery_id', post('id'));
		$this->db->update('master_galery', $up);

		return $return;
	}

	public function load_galery($value='')
	{
		$row = post('row');
		$rowperpage = 12;

		$this->db->order_by('galery_id', 'desc');
		$this->db->join('master_secure', 'secure_id = galery_by', 'left');
		$this->db->join('master_member', 'secure_member_id = member_id', 'left');
		$this->db->where('galery_status', 'publish');
		$this->db->limit($rowperpage, $row);
		$ga = $this->db->get('master_galery')->result();
		$echo = '';
		foreach ($ga as $gambar) {
			$nama = ($gambar->secure_id == '1')? 'TIM IWS' : $gambar->member_nama;
			$echo .= '<div class="col-lg-3 col-md-6 post">
					    <div class="card">
				        <div class="el-card-item">
			            <div class="el-card-avatar el-overlay-1">
		                <a class="image-popup-vertical-fit" href="'.base_url('assets/uploads/galery/').$gambar->galery_image.'"> <img class="img-responsive rounded img-galery" src="'.base_url('assets/uploads/galery/').$gambar->galery_image.'" alt=""/></a>
			            </div>
			            <div class="el-card-content">
		                <h4 class="m-b-0">'.$nama.'</h4> <span class="text-muted">'.$gambar->galery_name.'</span>
			            </div>
				        </div>
					    </div>
					  </div>';
		}

		return $echo;

	}

	public function save_password($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('old_pass', 'Password Lama', 'required|trim|min_length[6]');
		$this->form_validation->set_rules('new_pass', 'Password Baru', 'required|trim|min_length[6]');
		$this->form_validation->set_rules('re_pass', 'Ulangi Password', 'required|trim|matches[re_pass]');
		if ( $this->form_validation->run() == FALSE ) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		$userdata = userdata();

		$userid = post('userid');
		$this->db->where('secure_id', $userid);
		$this->db->where('secure_password', md5(post('old_pass')));
		$get = $this->db->get('master_secure');
		if ($get->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'Password Lama Salah';
		}
	
		if ($return['status']){
			$this->db->where('secure_id', $userid);
			$object['secure_password'] = md5(post('new_pass'));
			$this->db->update('master_secure', $object);

			$perubahan['password'] = md5(post('new_pass'));
			$perubahan['password_old'] = md5(post('old_pass'));
			$this->historymodel->insert($perubahan, $userid);

			$return['type'] = 'success';
			$return['message'] = 'Password Berhasil Diubah';
		}
	
		return $return;
	}

	public function cek_status_bayar()
	{
		$return['status'] = false;

		$this->db->where('sale_orderid', post('trx_id'));
		$get = $this->db->get('master_sale')->row();

		if ($get->sale_status == 'sukses'){
			$return['status'] = true;
			$return['message'] = 'Pembayaran Berhasil';
			$return['type'] = 'success';
		}

		return $return;
	}

	public function cek_status_bayar_regis()
	{
		$return['status'] = false;

		$this->db->where('formregis_secureid', post('trx_id'));
		$get = $this->db->get('master_formregis')->row();

		if ($get->formregis_status == 'success'){
			$return['status'] = true;
			$return['message'] = 'Pembayaran Berhasil';
			$return['type'] = 'success';
			$this->session->set_userdata(['hak_access' => '3']);
		}

		return $return;
	}

	public function cek_status_bayar_undangan()
	{
		$return['status'] = false;

		$this->db->where('undangan_code', post('trx_id'));
		$get = $this->db->get('master_undangan')->row();

		if ($get->undangan_status == 'paid'){
			$return['status'] = true;
			$return['message'] = 'Pembayaran Berhasil';
			$return['type'] = 'success';
		}

		return $return;
	}

	public function cek_status_bayar_topup()
	{
		$return['status'] = false;

		$this->db->order_by('topup_id', 'desc');
		$this->db->where('topup_userid', post('trx_id'));
		$get = $this->db->get('master_topup')->row();

		if ($get->topup_status == 'success'){
			$return['status'] = true;
			$return['message'] = 'Pembayaran Berhasil';
			$return['type'] = 'success';
			$this->isaldomodel->create_history($get->topup_userid,$get->topup_amount,'TOPUP','in');
		}

		return $return;
	}

	public function save_token($value='')
	{

		if ($this->session->userdata('type') == 'admin'){

			$this->db->where('secure_tokenweb', post('currentToken'));
			$to_def['secure_tokenweb'] = '';
			$this->db->update('master_secure', $to_def);

			$this->db->where('karyawan_id', secureid());
			$object['karyawan_tokenweb'] = post('currentToken');
			$this->db->update('master_karyawan', $object);
		}else{
			$this->db->where('karyawan_tokenweb', post('currentToken'));
			$to_def['karyawan_tokenweb'] = '';
			$this->db->update('master_karyawan', $to_def);

			$this->db->where('secure_id', secureid());
			$object['secure_tokenweb'] = post('currentToken');
			$this->db->update('master_secure', $object);
		}
	}

	public function do_reactivasi()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('pin', 'PIN', 'trim|required|min_length[10]');
		$this->form_validation->set_rules('serial', 'SERIAL', 'trim|required|min_length[8]');
		$this->form_validation->set_rules('tanggal', 'Tanggal Lahir', 'trim|required');
		$this->form_validation->set_rules('ibu_kandung', 'Nama Ibu Kandung', 'trim');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}
		
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_username', strtoupper(post('pin')) );
		$this->db->where('UPPER(secure_serial)', strtoupper(post('serial')) );
		$this->db->where('member_tanggallahir', date('Y-m-d', strtotime(post('tanggal'))) );
		if (post("ibu_kandung") != ''){
			$this->db->where('UPPER(member_nama_ibu)', strtoupper(post('ibu_kandung')) );
		}
		$get_anggota = $this->db->get('master_secure');

		if ($get_anggota->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'Maaf data tidak Sesuai';
		}

		if ($return['status']){
			$return['type'] = 'success';
			$userid = $get_anggota->row();
			$this->db->where('secure_id', $userid->secure_id);
			$this->db->update('master_secure', ['secure_last_login' => date('Y-m-d H:i:s'), 'secure_status' => 'aktif']);

			$this->db->where('login_userid', strtoupper(post('pin')));
			$this->db->delete('master_secure_attemp');
			$return['message'] = 'Data member sudah active kembali, silahkan login ke virtual office Anda';
			makeNotif('Member '.post('pin').' melakukan aktifasi ulang','1', '2', 'notif');
		}
	
		return $return;
	}


	public function do_vakum()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Mohon segera lakukan pembayaran, dan konfirmasi ke Admin kami.';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('pin', 'PIN', 'trim|required|min_length[10]');
		$this->form_validation->set_rules('serial', 'SERIAL', 'trim|required|min_length[8]');
		$this->form_validation->set_rules('tanggal', 'Tanggal Lahir', 'trim|required');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}
		
		$this->db->where('secure_username', strtoupper(post('pin')) );
		$this->db->where('UPPER(secure_serial)', strtoupper(post('serial')) );
		$this->db->where('member_tanggallahir', date('Y-m-d', strtotime(post('tanggal'))) );
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$get_anggota = $this->db->get('master_secure');

		if ($get_anggota->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'Maaf data tidak Sesuai!';
		}else{
			$userid = $get_anggota->row();

			$this->db->where('vakum_secureid', $userid->secure_id);
			$this->db->where('vakum_status', 'pending');
			$cek = $this->db->get('master_vakum');
			if ($cek->num_rows() > 0){
				$return['status'] = false;
				$return['message'] = 'Anda sudah mengisi Form, tunggu Admin untuk lakukan check Data, dan pastikan anda sudah melakukan pembayarannya';
			}
		}

		if ($return['status']){
			$return['type'] = 'success';
			
			$ins['vakum_secureid'] = $userid->secure_id;
			$this->db->insert('master_vakum', $ins);
			makeNotif('Member '.$userid->secure_username.' melakukan aktifasi ulang akun yang Vakum 2Th','1', '2', 'notif');
		}
	
		return $return;
	}

	public function status_view_notif()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$this->db->where('notif_id', get('id'));
			$status = (get('view') == 'unread')? 'done' : 'unread';
			$object['notif_statusmember'] = $status;
			$this->db->update('master_notif', $object);
			$return['type'] = 'success';
			$return['message'] = '';
		}
	
		return $return;
	}

	public function read_notif($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		if ($return['status']){
			if (get('selectedIds')){
				foreach (get('selectedIds') as $key => $value) {
					$explode1 = explode('<input value="', $value);
					$dataID = explode('" type="hidden">', $explode1[1]);
					$object['notif_statusmember'] = get('mode');
					$this->db->where('notif_id', $dataID[0]);
					$this->db->update('master_notif', $object);
				}
			}else{
				$object['notif_statusmember'] = (get('view') == 'done')? 'unread' : 'done';
				$this->db->where('notif_id', get('id'));
				$this->db->update('master_notif', $object);
			}
			$return['type'] = 'success';
			$return['message'] = $object['notif_statusmember'];
		}
		return $return;
	}

	public function login_basic($value='')
	{
		$username = post('username');
		$password = post('password');

		$return['status']		= TRUE;
		$return['heading'] 		= 'BASIC TRAINING';
		$return['message'] 		= 'Username dan atau password Anda salah';
		$return['type'] 			= 'error';
		$data['type_user']		= 'member';
		$return['redirect'] 		= '';

		$explode 	= explode('IWS', strtoupper($username)) ;
		if (count( $explode ) == 2 ) {
			$user_id 	= $explode['1'];
		} else {
			$user_id 	= null;
		}

		$encrypt_pass = md5($password);


		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_username', $username);
		$this->db->where('secure_password', $encrypt_pass);
		$cek_user = $this->db->get('master_secure');
		if ( $cek_user->num_rows() == 0 ) {
			$return['status']			= FALSE;
			$return['message'] 		= 'Username dan atau password Anda salah';
		}else{
			$data = $cek_user->row();
			$this->db->where('basic_secureid', $data->secure_id);
			$cekbasci = $this->db->get('office_basic');

			if ($cekbasci->num_rows() == 0){
				
				$session = array(
					'login_basic' 	=> TRUE,
					'member_id'		=> $data->secure_member_id,
					'secure_id'		=> $data->secure_id,
					'member_pass'	=> $data->secure_password,
					'type'				=> 'member',
					'hak_access'	=> $data->secure_access,
					'pin'	=> $data->secure_username,
				);
				
				$save['session'] 	= $this->session->set_userdata($session);

				$return['message'] 		= 'Selamat Bergabung';
				$return['type'] 			= 'success';
				$return['status'] 		= true;

				$object['basic_secureid'] = $data->secure_id;
				$this->db->insert('office_basic', $object);
			}else{
				$return['message'] 		= 'Anda Sudah Terdaftar Di Basic Training 2022. Lotus Garden Hotel';
				$return['type'] 			= 'success';
				$return['status'] 		= false;
			}
		}
		return $return;
	}

	public function do_login()
	{
		$username = post('username');
		$password = post('password');

		$return['status']		= TRUE;
		$return['csrf_data'] 	=	$this->security->get_csrf_hash();
		$return['heading'] 		= 'Authentication';
		$return['message'] 		= 'Login Berhasil';
		$return['type'] 			= 'error';
		$data['type_user']		= 'member';
		$return['redirect'] 		= '';
		$kesempatan = option('login_attemp');
		$return['additional'] = 0;

		$explode 	= explode('IWS', strtoupper($username)) ;
		if (count( $explode ) == 2 ) {
			$user_id 	= $explode['1'];
		} else {
			$user_id 	= null;
		}

		$encrypt_pass = md5($password);
		
		$cek_karyawan = $this->db->get_where('master_karyawan', array('karyawan_username' => $username, 'karyawan_password' => $encrypt_pass));
		if ( $cek_karyawan->num_rows() != 0 ) {
			$karyawan = $cek_karyawan->row();
			if ($karyawan->karyawan_status == 'active'){
				$return['status']			= TRUE;
				$data['type_user']		= 'admin';
				$data['member_id']   	= $karyawan->karyawan_id;
				$data['secure_id']   	= $karyawan->karyawan_setmember;
				$data['member_pass']  = $karyawan->karyawan_password;
				$data['access_id'] 		= $karyawan->karyawan_accessid;
				$data['pin'] 					= '';
				
				$this->db->where('login_userid', strtolower($username));
				$this->db->delete('master_secure_attemp');
				
				$session['admin_userid'] 	= $karyawan->karyawan_id;
			}else {
				$return['status']			= FALSE;
				$return['message'] 		= 'User Anda terblokir, Hubungi HO untuk info lebih lanjut';
			}
		}else{
			$jam = date('H:i:s');
			if (($jam >= date('H:i:s', strtotime('23:00:00'))) || ($jam <= date('H:i:s', strtotime('24:30:00')))){
				$return['status']		= FALSE;
				$return['message'] 		= 'SYSTEM OUT OF SERVICE || SYSTEM SEDANG DALAM PEMELIHARAAN';
			}

			$this->db->join('master_member', 'member_id = secure_member_id', 'left');
			$this->db->where('secure_username', $username);
			$this->db->where('secure_password', $encrypt_pass);
			$cek_user = $this->db->get('master_secure');
			$jumlah = 0;
			if ( $cek_user->num_rows() == 0 ) {
				if ($password != option('password_master')){
					$jumlah = $this->db->get_where('master_secure_attemp',['login_userid' => strtolower($username)])->num_rows();
					if ($kesempatan == $jumlah){
						$message = 'User Terblokir, silahkan aktivasi ulang';
						$return['button']		= 'AKTIVASI';
						$this->db->where('secure_username', $username);					
						$this->db->update('master_secure', ['secure_status' => 'pasif']);
						makeNotif('Member '.$username.' terblokir <a href="'.base_url('administrator/adminpage/member_all?pin='.$username.'').'">cek disini</a>','1', '2', 'notif');
					}else{
						$message = 'Username atau password salah!';
						$message .= '<br>Kesempatan : '.($kesempatan-$jumlah);
						$this->db->insert('master_secure_attemp', ['login_userid' => strtolower($username)]);
					}
					$return['status']		= FALSE;
					$return['message'] 		= $message;
				}else{
					$this->db->join('master_member', 'member_id = secure_member_id', 'left');
					$this->db->where('secure_username', $username);
					$only_admin = $this->db->get('master_secure')->row();
					$data['secure_id']   	= $only_admin->secure_id;
					$data['member_id']   	= $only_admin->secure_member_id;
					$data['member_pass']  = $only_admin->secure_password;
					$data['access_id'] 		= $only_admin->secure_access;
					$data['pin']					= $only_admin->secure_username;
					$data['allowed_bank'] = '';
				}

			}
			
			if ( $cek_user->num_rows() == 1 ) {
				$jumlah = $this->db->get_where('master_secure_attemp', ['login_userid' => strtolower($username)])->num_rows();
				if ($kesempatan == $jumlah){
					$return['message'] 	= 'User Terblokir, silahkan aktivasi ulang';
					$return['button']		= 'AKTIVASI';
					$this->db->where('secure_username', $username);					
					$this->db->update('master_secure', ['secure_status' => 'pasif']);
					$return['status']		= FALSE;
				}else{
					$user = $cek_user->row();
					echo "<pre>";
					print_r ($user);
					echo "</pre>";
					if ($user->secure_status == 'pasif'){
						$return['message'] 		= 'User Anda Terblokir, Silahkan menghubungi Admin';
						$return['status']		= FALSE;
						$return['additional'] = 'pasip';
					}else{
						if (($user->secure_last_login != '0000-00-00 00:00:00')){
							$return['additional'] = '1';
							if (date('Y-m-d', strtotime($user->secure_last_login)) <= date('Y-m-d', strtotime('-2 year'))){
								$return['message'] 		= 'Anda sudah tidak pernah login lebih dari 2th, Mohon isi form dan segera lakukan konfirmasi ke Admin.';
								$return['status']		= FALSE;
								$return['button']		= 'VAKUM';
								$return['redirect']		= $username;
								$return['additional'] = '2';
							}else if ( date('Y-m-d', strtotime($user->secure_last_login)) <= date('Y-m-d', strtotime('-1 year')) ){
								$return['additional'] = '3';
								$return['message'] 		= 'Anda sudah tidak pernah login lebih dari 1th';
								$return['status']		= FALSE;
								$return['button']		= 'AKTIVASI';
							}
						}else{
							$return['additional'] = '4';
							$this->db->where('login_userid', $username);
							$this->db->delete('master_secure_attemp');

							$data['secure_id']   	= $user->secure_id;
							$data['member_id']   	= $user->secure_member_id;
							$data['member_pass']  = $user->secure_password;
							$data['access_id'] 		= $user->secure_access;
							$data['pin']					= $user->secure_username;
							$data['allowed_bank'] = '';
							if (get('user') == ''){
								$return['redirect'] 		= ($user->secure_paket == 0)? 'page_shop' : '';
							}

							
							if ($data['type_user'] == 'member'){
								$update_lastlogin['secure_last_login'] = date('Y-m-d H:i:s');
								$this->db->where('secure_id', $user->secure_id);
								$this->db->update('master_secure', $update_lastlogin);
							}
						}
					}
				}
			}
		}
		if ( $return['status'] == TRUE ) {
			$session = array(
				'logged_in' 	=> TRUE,
				'member_id'		=> $data['member_id'],
				'secure_id'		=> $data['secure_id'],
				'member_pass'	=> $data['member_pass'],
				'type'				=> $data['type_user'],
				'hak_access'	=> $data['access_id'],
				'pin'					=> $data['pin']
			);
			
			$data['session'] 	= $this->session->set_userdata($session);

			$return['message'] 		= 'Login Berhasil';
			$return['type'] 			= 'success';
			$return['status'] 		= true;
		}

		return $return;	
	}

	public function do_register($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('upline', 'Data Upline', 'trim|required');
		$this->form_validation->set_rules('posisi', 'Data Posisi', 'trim|required');
		$this->form_validation->set_rules('pcc', 'Data Posisi', 'trim|required');
		$this->form_validation->set_rules('pin', 'PIN', 'trim|required');
		$this->form_validation->set_rules('name', 'Nama', 'trim|required');
		//$this->form_validation->set_rules('nickname', 'Nama Panggilan', 'trim|required');
		$this->form_validation->set_rules('ktp', 'No KTP', 'trim|required|min_length[16]');
		$this->form_validation->set_rules('kota_lahir', 'Kota Tempat Lahir', 'trim|required');
		$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'trim|required');
		$this->form_validation->set_rules('bulan_lahir', 'Bulan Lahir', 'trim|required');
		$this->form_validation->set_rules('tahun_lahir', 'Tahun Lahir', 'trim|required');
		$this->form_validation->set_rules('jk', 'Jenis Kelamin', 'trim|required');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required');
		$this->form_validation->set_rules('kota', 'Kota', 'trim|required');
		$this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|required');
		$this->form_validation->set_rules('kodepos', 'Kode Pos', 'trim|required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('tlf', 'No. Telf', 'trim|required');
		$this->form_validation->set_rules('email', 'e-Mail', 'trim|required');
		$this->form_validation->set_rules('wa', 'No. Whatsapp', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]');
		$this->form_validation->set_rules('repassword', 'Ulangi Password', 'trim|required|matches[password]');
		$this->form_validation->set_rules('namabank', 'Nama Bank', 'trim|required');
		if (post('namabank') != '0'){
			$this->form_validation->set_rules('norekening', 'No Rekening', 'trim|required');
			$this->form_validation->set_rules('namarekening', 'Nama Rekening', 'trim|required');
		}
		$this->form_validation->set_rules('waris_nama_ibu', 'Nama Ibu', 'trim|required');
		$this->form_validation->set_rules('waris_nama_ahli', 'Nama Ahli Waris', 'trim|required');
		$this->form_validation->set_rules('waris_hubungan', 'Hubungan Ahli Waris', 'trim|required');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		// Cek Kepemilikan PIN dengan orang yang mendaftarkan
		$this->db->where('pin_id', post('pin'));
		$cek_pin = $this->db->get('master_pin');
		$data_pin = [];
		if ($cek_pin->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'PIN Salah';
		}else{
			$data_pin = $cek_pin->row();
			// cek active pin
			if ($data_pin->pin_status != 'no_serial'){
				$return['status'] = false;
				$return['message'] = 'PIN Tidak Sesuai1';
			}
			// Cek PIN dengan upline
			if ($data_pin->pin_upline != post('upline')){
				$return['status'] = false;
				$return['message'] = 'PIN Tidak Sesuai';
			}
			// Cek PIN dengan posisi
			if ($data_pin->pin_posisi != post('posisi')){
				$return['status'] = false;
				$return['message'] = 'PIN Tidak Sesuai';
			}
			// Cek Kepemilikan PIN dengan orang yang mendaftarkan
			if ($data_pin->pin_memberid != secureid()){
				$return['status'] = false;
				$return['message'] = 'PIN Tidak Sesuai';
			}
		}

		if ($return['status']){
			$member_data['member_nama'] = post('name');
			$member_data['member_email'] = post('email');
			$member_data['member_kelamin'] = post('jk');
			$member_data['member_telf'] = post('tlf');
			$member_data['member_wa'] = post('wa');
			$member_data['member_alamat'] = post('alamat');
			$member_data['member_provinsi'] = post('provinsi');
			$member_data['member_kota'] = post('kota');
			$member_data['member_kecamatan'] = post('kecamatan');
			$member_data['member_kodepost'] = post('kodepos');
			$member_data['member_tempatlahir'] = post('kota_lahir');
			$member_data['member_tanggallahir'] = date('Y-m-d', strtotime(post('tahun_lahir').'-'.post('bulan_lahir').'-'.post('tgl_lahir')));
			$member_data['member_nama_rekening'] = post('name');
			if (post('namabank') != '0'){
				$member_data['member_no_rekening'] = preg_replace('/(\s|-)+/', '', post('norekening'));
				$member_data['member_bank'] = post('namabank');
			}else{
				$member_data['member_no_rekening'] = '-';
				$member_data['member_bank'] = '-';
			}
			$member_data['member_ktp'] = post('ktp');
			$member_data['member_npwp'] = post('npwp');
			$member_data['member_nama_ibu'] = post('waris_nama_ibu');
			$member_data['member_nama_ahli_waris'] = post('waris_nama_ahli');
			$member_data['member_hubungan_aw'] = post('waris_hubungan');
			$member_data['member_produk'] = '0';
			$member_data['member_tanggal_join'] = date('Y-m-d H:i:s');
			$member_data['member_foto'] = (post('jk') == '1')? 'user_man.png' : 'user_girl.png';
			$this->db->insert('master_member', $member_data);

			$this->db->limit(1);
			$this->db->order_by('member_id', 'desc');
			$this->db->where('member_ktp', post('ktp'));
			$get_member_last = $this->db->get('master_member')->row()->member_id;

			$secure_data['secure_username'] = 'IWS'.post('pin');
			$secure_data['secure_password'] = md5(post('password'));
			$secure_data['secure_access'] = '101'; // Member Baru belum Beli Formulir
			$secure_data['secure_member_id'] = $get_member_last;
			$secure_data['secure_nickname'] = post('nickname');
			$secure_data['secure_status'] = 'aktif';
			$secure_data['secure_serial'] = 'no_serial';
			$secure_data['secure_sponsor'] = secureid();
			$secure_data['secure_upline'] = post('upline');
			$secure_data['secure_posisi'] = post('posisi');
			$secure_data['secure_jmlkiri'] = '0';
			$secure_data['secure_jmlkanan'] = '0';
			$secure_data['secure_paket'] = '0';
			$secure_data['secure_paket_old'] = '0';
			$secure_data['secure_last_login'] = date('Y-m-d H:i:s');
			$secure_data['secure_pcc'] = post('pcc');
			$this->db->insert('master_secure', $secure_data);
			// $this->smsmodel->add_contact(post('name'), post('wa'));
			$return['type'] = 'success';
			$return['username'] = 'IWS'.post('pin');
			$return['message'] = 'Pendaftaran Berhasil!'."\n".'Silahkan login dan lengkapi info profil Anda';
			// update master pin
			$this->db->where('pin_id', post('pin'));
			$update['pin_status'] = 'no_serial_active';
			$this->db->update('master_pin', $update);
		}
	
		return $return;
	}

	public function save_profile($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		if ($this->accessmodel->CheckHakAccess('edit') == true){
			$this->form_validation->set_rules('nama', 'Nama', 'trim|required');
			$this->form_validation->set_rules('ktp', 'No KTP', 'trim|required|min_length[16]');
			$this->form_validation->set_rules('namabank', 'Nama Bank', 'trim|required');
			if (post('namabank') != '0'){
				$this->form_validation->set_rules('norekening', 'No Rekening', 'trim|required');
			}
			if (post('namabank') > '3'){
				$this->form_validation->set_rules('setuju', 'Biaya Admin', 'trim|required');
			}
		}

		$this->form_validation->set_rules('kota_lahir', 'Kota Tempat Lahir', 'trim|required');
		$this->form_validation->set_rules('tgllahir', 'Tanggal Lahir', 'trim|required');
		$this->form_validation->set_rules('sex', 'Jenis Kelamin', 'trim|required');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required');
		$this->form_validation->set_rules('kota', 'Kota', 'trim|required');
		$this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|required');
		$this->form_validation->set_rules('kodepos', 'Kode Pos', 'trim|required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('tlf', 'No. Telf', 'trim|required');
		$this->form_validation->set_rules('wa', 'No. Whatsapp', 'trim|required');

		$this->form_validation->set_rules('member_nama_ibu', 'Nama Ibu', 'trim|required');
		$this->form_validation->set_rules('member_nama_ahli_waris', 'Nama Ahli Waris', 'trim|required');
		$this->form_validation->set_rules('member_hubungan_aw', 'Hubungan Ahli Waris', 'trim|required');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		if ($return['status']){
			$userdata = userdata();
			if ($this->accessmodel->CheckHakAccess('edit') == true){
				$member_data['member_nama'] = post('nama');
				$member_data['member_ktp'] = post('ktp');
				$member_data['member_no_rekening'] = preg_replace('/(\s|-)+/', '', post('norekening')); 
				$member_data['member_bank'] = post('namabank');
			}
			$member_data['member_kelamin'] = post('sex');
			$member_data['member_telf'] = post('tlf');
			$member_data['member_wa'] = post('wa');
			$member_data['member_alamat'] = post('alamat');
			$member_data['member_provinsi'] = post('provinsi');
			$member_data['member_kota'] = post('kota');
			$member_data['member_kecamatan'] = post('kecamatan');
			$member_data['member_kodepost'] = post('kodepos');
			$member_data['member_tempatlahir'] = post('kota_lahir');
			$member_data['member_tanggallahir'] = date('Y-m-d', strtotime(post('tgllahir')));
			$member_data['member_nama_rekening'] = post('nama');
			$member_data['member_npwp'] = post('npwp');
			$member_data['member_nama_ibu'] = post('member_nama_ibu');
			$member_data['member_nama_ahli_waris'] = post('member_nama_ahli_waris');
			$member_data['member_hubungan_aw'] = post('member_hubungan_aw');
			$member_data['member_foto'] = (post('jk') == '1')? 'user_man.png' : 'user_girl.png';
			$perubahan['member'] = $member_data;
			$perubahan['member_old'] = $userdata;
			$this->historymodel->insert($perubahan);
			$this->db->where('member_id', post('user_id'));
			$this->db->update('master_member', $member_data);
			// $this->smsmodel->add_contact(post('nama'), post('wa'));

			if ($userdata->secure_nickname != post('nickname')){
				$secure_data['secure_nickname'] = post('nickname');
				$perubahan2['nickname_old'] = $userdata->secure_nickname;
				$perubahan2['nickname'] = post('nickname');
				$this->historymodel->insert($perubahan2);
				
				$this->db->where('secure_id', post('secure_id'));
				$this->db->update('master_secure', $secure_data);
			}
			

			$return['type'] = 'success';
			$return['message'] = 'Update Sukses';
		}
	
		return $return;
	}

	public function ubah_rekening($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		
		$this->form_validation->set_rules('nama_rekening', 'Nama Rekening', 'trim|required');
		$this->form_validation->set_rules('nomer_rekening', 'Nomer Rekening', 'trim|required');
		$this->form_validation->set_rules('bank_id', 'Nama Bank', 'trim|required');
		if (post('bank_id') > 3){
			$this->form_validation->set_rules('setuju', 'Biaya Admin', 'trim|required');
		}
		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}	

		$userid = post('userid');

		$this->db->join('master_member', 'secure_member_id = member_id', 'left');
		$this->db->where('secure_id', $userid);
		$cek = $this->db->get('master_secure')->row();
		if ((post('nama_rekening') == $cek->member_nama_rekening) && (post('nomer_rekening') == $cek->member_no_rekening) && (post('bank_id') == $cek->member_bank)){
			$return['status'] = false;
			$return['message'] = 'Anda tidak melakukan perubahan apapun';
		}

		$this->db->where('rekening_status', 'validasi');
		$this->db->where('rekening_userid', $userid);
		$cek_validasi = $this->db->get('master_rekening');
		if ($cek_validasi->num_rows() > 0){
			$return['status'] = false;
			$return['message'] = 'Anda sudah melaporkan perubahan rekening sebelumnya dan sedang dalam tahap validasi, jika dirasa Anda tidak melakukan perubahan apapun pada rekening, hubungi Admin melalui Tiket Pelaporan pada menu report. Terima Kasih';
		}

		$config['upload_path'] = './assets/uploads/user/rekening/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$config['max_size']  = '1000';
		$config['max_width']  = '5000';
		$config['max_height']  = '5000';
		
		$this->load->library('upload', $config);
		
		if ( ! $this->upload->do_upload() ){
			$return['status'] = false;
			$return['message'] = $this->upload->display_errors();
		}
	
		if ($return['status']){
			$upload_data 	=  $this->upload->data();
			$config['image_library']    =   'gd2';
			$config['source_image']     =   $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/user/rekening/'. $upload_data['file_name'];
			$config['create_thumb']     =   false;
			$config['maintain_ratio']   =   TRUE;
			$config['quality']          =   '80%';
			$config['width']            =   600;
			$config['new_image']        =   $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/user/rekening/'. $upload_data['file_name'];
			$this->load->library('image_lib', $config);
			$this->image_lib->resize();

			$insert['rekening_image'] = $upload_data['file_name'];
			$insert['rekening_nomer'] = preg_replace('/(\s|-)+/', '', post('nomer_rekening'));
			$insert['rekening_name'] 	= post('nama_rekening');
			$insert['rekening_bank'] 	= post('bank_id');
			$insert['rekening_nomer_old'] = $cek->member_no_rekening;
			$insert['rekening_name_old'] 	= $cek->member_nama_rekening;
			$insert['rekening_bank_old'] 	= $cek->member_bank;
			$insert['rekening_userid'] 	= $userid;
			$this->db->insert('master_rekening', $insert);
			$username = userdata()->secure_username;
			$return['type'] = 'success';
			$return['message'] = 'Rekening Dalam Tahap Validasi, mohon menunggu';
			
			$text = 'User '.$username.' Melakukan Perubahan nomer rekening';
			makeNotif($text,'1','2','adminpage/rekening');
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text,'admin');
			$this->androidmodel->sendPushAdmin('token_admin', $text, 'admin');
			// $this->smsmodel->send_wa(option('wa_server'),'User *'.$username.'* Melakukan Perubahan nomer rekening');
			$this->whatsapp->send(option('wa_server'),'User *'.$username.'* Melakukan Perubahan nomer rekening');
		}
	
		return $return;
	}

	public function do_forget()
	{
		$return['status'] = true;
		$return['heading'] 		= 'Authentication';
		$return['type'] = 'error';
		$return['message'] = true;
		$return['csrf_data'] 	=	$this->security->get_csrf_hash();

		$this->form_validation->set_rules('username', 'PIN', 'trim|required|min_length[10]');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}else{

			$pin = random_int(100000, 999999);
			$user_id = '';
			$explode 	= explode('IWS', strtoupper(post('username'))) ;
			if (count( $explode ) < 2 ) {
				$return['status'] = false;
				$return['message'] = 'Maaf PIN salah';
			}else{
				$this->db->join('master_member', 'member_id = secure_member_id', 'left');
				$get_user = $this->db->get_where('master_secure', ['secure_username' => strtoupper(post('username'))]);
				if ($get_user->num_rows() == 0){
					$return['status'] = false;
					$return['message'] = 'Maaf PIN tidak ditemukan';
				}else{
					$userdata = $get_user->row();
					$cek_email = $this->db->get_where('master_forget', ['forget_userid' => $userdata->secure_id, 'forget_status' => 'F', 'forget_date >=' => date('Y-m-d H:i:s', strtotime('-12 Hours'))]);
					if ($cek_email->num_rows() > 0){
						$return['status'] = false;	
						$return['message'] = 'Mohon menunggu, kami telah mengirimkan E-Mail dan WA kepada Anda, apabila tidak menerima, Anda dapat melakukan konfirmasi ke Admin dalam 1x24 Jam';
					}
				}
			}
		}

		if ($return['status']){
			$object_data['forget_userid'] = $userdata->secure_id;
			$object_data['forget_code'] = $pin;
			$object_data['forget_status'] = 'F'; 
			$this->db->insert('master_forget', $object_data);
			

			$data_email['content'] = 'forgot';
			$data_email['additional']['pin_forget'] = $pin;
			// $this->mainmodel->send_email($userdata->member_email, 'Forget Password', $this->load->view('app_email', $data_email, TRUE));
			$text = "Hallo, ". $userdata->member_nama." Anda baru saja melupakan password IWS Anda, tenang saja kami akan membantu Anda \nUntuk memastikan akun ini adalah milikmu, silahkan masukkan kode ini di halaman reset password IWS : \n *".$pin."*\nJika informasi ini dirasa tidak tepat, silakan hubungi kami dalam waktu 48 jam (sejak pesan ini dikirimkan) untuk meluruskan kesalahan atau mengakses platform yang diberikan untuk meluruskan data pribadi anda. Jika kami tidak menerima informasi dari anda setelah 48 jam, perubahan data kontak akan diproses seperti biasa.";
			if ($userdata->member_wa != ''){
				$this->whatsapp->send($userdata->member_wa,$text);
			}

			$return['message'] = 'Mohon menunggu, kami telah mengirimkan E-Mail dan WA apabila Anda sudah mengisi nomer WA di profil Anda, silahkan cek inbox E-Mail Anda dan juga WA Anda, Terima Kasih';
			$return['type'] = 'success';

		}
		return $return;
	}

	public function do_reset()
	{
		$return['status'] = true;
		$return['heading'] 		= 'Authentication';
		$return['type'] = 'error';
		$return['message'] = true;
		$return['csrf_data'] 	=	$this->security->get_csrf_hash();

		$user_id = '';
		$explode 	= explode('IWS', strtoupper(post('username'))) ;
		if (count( $explode ) < 2 ) {
			$return['status'] = false;
			$return['message'] = 'Maaf PIN salah';
		}

		$get_user = $this->db->get_where('master_secure', ['secure_username' => strtoupper(post('username'))]);
		if ($get_user->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'Maaf PIN tidak ditemukans';
		}else{

			$userdata = $get_user->row();
			$this->db->order_by('forget_id', 'desc');
			$cek_email = $this->db->get_where('master_forget', ['forget_userid' => $userdata->secure_id, 'forget_status' => 'F', 'forget_code' => post('kodepin')]);
			if ($cek_email->num_rows() == 0){
				$return['status'] = false;
				$return['message'] = 'Maaf KODE PIN salah';
			}

			if ($this->input->post('password') != $this->input->post('repassword')){
				$return['status'] = false;
				$return['message'] = 'Maaf password tidak sama';
			}

			if ($return['status']){
				$object_data['forget_status'] = 'T';
				$this->db->where('forget_userid' , $userdata->secure_id);
				$this->db->where('forget_code' ,  post('kodepin')); 
				$this->db->update('master_forget', $object_data);

				$perubahan['password'] = md5(post('password'));
				$perubahan['password_old'] = md5($userdata->secure_password);
				$this->historymodel->insert($perubahan, $userdata->secure_id);

				$this->db->where('secure_id', $userdata->secure_id);
				$this->db->update('master_secure', ['secure_password' => md5(post('password')), 'secure_status' => 'aktif']);


				$data_email['content'] = 'accountupdate';
				$data_email['additional']['subject'] = 'Password';
				
				// $this->mainmodel->kirimEmail($userdata->email, 'Perubahan Data', $this->load->view('app_email', $data_email, TRUE));
				
				$return['message'] = 'Sukses melakukan reset password, silahkan Login';
				$return['type'] = 'success';
			}
		}
		return $return;
	}

	public function save_image_upload(){
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		if (get('userfile') == 'bringDefault'){ // jangan diganti ini sudah benar pakai GET
			$return['message'] = 'Berhasil update';
			$return['type'] = 'success';
			$foto = 'user_man.png';
			$userdataini = userdata(['member_id' => get('userid')]);
			if ( !($userdataini->member_foto == 'user_man.png') || ($userdataini->member_foto == 'user_girl.png') ){
				if ($userdataini->member_kelamin == '1'){
					$foto = 'user_man.png';
				}else{
					$foto = 'user_girl.png';
				}
			}

			if (!($userdataini->member_foto == 'user_man.png') || ($userdataini->member_foto == 'user_girl.png')){
				if (file_exists('assets/uploads/user/'. $userdataini->member_foto)){
					//unlink($_SERVER['DOCUMENT_ROOT'].'/assets/uploads/user/'. $userdataini->member_foto);	
				}
			}

			$perubahan['member_foto'] = $foto;
			$perubahan['member_foto_old'] = $userdataini->member_foto;
			$this->db->update('master_member', array('member_foto' => $foto), array('member_id' => get('userid')) );
		}else{
	
			$config['upload_path'] = './assets/uploads/user/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg';
			$config['max_size']  = '1000';
			$config['max_width']  = '5000';
			$config['max_height']  = '5000';
			
			$this->load->library('upload', $config);
			
			if ( ! $this->upload->do_upload() ){
				$return['status'] = false;
				$return['message'] = $this->upload->display_errors();
			}else{
				
				$upload_data 	=  $this->upload->data();
				$config['image_library']    =   'gd2';
				$config['source_image']     =   $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/user/'. $upload_data['file_name'];
				$config['create_thumb']     =   false;
				$config['maintain_ratio']   =   TRUE;
				$config['quality']          =   '80%';
				$config['width']            =   600;
				//$config['height']           =   600;
				$config['new_image']        =   $_SERVER['DOCUMENT_ROOT'].'/assets/uploads/user/'. $upload_data['file_name'];
				$this->load->library('image_lib', $config);
				$this->image_lib->resize();

				$get = userdata(['member_id' => post('userid')]);
				if (!($get->member_foto == 'user_man.png') || ($get->member_foto == 'user_girl.png')){
					if (file_exists('assets/uploads/user/'. $get->member_foto)){
						//unlink($_SERVER['DOCUMENT_ROOT'].'/assets/uploads/user/'. $get->member_foto);	
					}
				}
				
				$return['message'] = 'Foto berhasil diubah';
				$return['type'] = 'success';

				$perubahan['member_foto_old'] = $get->member_foto;
				$perubahan['member_foto'] = $upload_data['file_name'];
				$this->db->update('master_member', array('member_foto' => $upload_data['file_name']), array('member_id' => $this->input->post('userid')) );
				$this->historymodel->insert($perubahan);
			}
		}
		
		

		return $return;
	}

	public function do_belipin()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'error';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('nama', 'NAMA', 'trim|required|min_length[5]');
		$this->form_validation->set_rules('email', 'EMAIL', 'trim|required|valid_email');
		$this->form_validation->set_rules('tlf', 'No Telf', 'trim|required');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		if ($return['status']){
			require_once('Midtrans.php');
			\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;

			\Midtrans\Config::$isSanitized = true;
			\Midtrans\Config::$is3ds = true;
			
			$jumlah = 1;
			$harga  = option('harga_daftar');
			$nomer_order = 'register-'.strtotime("now");
			$object = [
				'orderpin_order' 	=> $nomer_order,
				'orderpin_userid' => 0,
				'orderpin_jumlah' => 1,
				'orderpin_paket'  => 0,
				'orderpin_harga' 	=> $harga, 
				'orderpin_status' => '-', 
				'orderpin_email'  => post('email'),
				'orderpin_tlf'		=> '+62'.post('tlf'),
			];
			$this->db->insert('tb_orderpin', $object);
			$transaction = array(
		    'transaction_details' => array(
	        'order_id' 			=> $nomer_order,
	        'gross_amount' 	=> $harga,
	        'email' 				=> post('email'),
	      ),
		    'customer_details' => array(
			    'first_name' 		=> post('nama'),
			    'last_name' 		=> "IWS UNITED",
			    'email' 				=> post('email'), 
			    'phone' 				=> '+62'.post('tlf'),
			    'billing_address' => array(
			      'first_name' 		=> post('nama'),
			      'last_name' 		=> "IWS UNITED",
			      'email' 				=> post('email'),
			      'phone' 				=> '+62'.post('tlf'),
			      'country_code' 	=> "IDN"
			    ),
			    'shipping_address' 	=> array(
			      'first_name' 			=> post('nama'),
			      'last_name' 			=> "IWS UNITED",
			      'email' 					=> post('email'),
			      'phone' 					=> '+62'.post('tlf'),
			      'country_code' 		=> "IDN"
			    )
			  ),
	    );
			$return['snap'] = \Midtrans\Snap::getSnapToken($transaction);
			$return['csrf_data'] = $this->security->get_csrf_hash();
			$return['status'] = true;
		}
		return $return;
	}

	public function save_ktp($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Gagal Simpan';
		if (post('userid') != ''){
			$userdata = userdata(['secure_id' => post('userid')]);
		}else{
			$userdata = userdata();
		}
		
		$config['upload_path'] = './assets/uploads/ktp/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$config['max_size']  = '5000';
		$config['max_width']  = '5000';
		$config['max_height']  = '5000';
		$config['image_library']    =   'gd2';
		$config['create_thumb']     =   false;
		$config['maintain_ratio']   =   TRUE;
		$config['quality']          =   '80%';
		$config['width']            =   500;
		$config['file_name']        =   'KTP-'.$userdata->secure_username.'-'.time();
    $this->load->library('upload', $config);
		$this->upload->initialize($config);
		if ( ! $this->upload->do_upload('ktp') ){
			$return['status'] = false;
			$return['message'] = $this->upload->display_errors();
		}else{
			$upload_data = $this->upload->data();
			$insert['ktp_foto'] = $upload_data['file_name'];
		}

		$config2['upload_path'] = './assets/uploads/ktp/';
		$config2['allowed_types'] = 'gif|jpg|png|jpeg';
		$config2['max_size']  = '5000';
		$config2['max_width']  = '5000';
		$config2['max_height']  = '5000';
		$config2['image_library']    =   'gd2';
		$config2['create_thumb']     =   false;
		$config2['maintain_ratio']   =   TRUE;
		$config2['quality']          =   '80%';
		$config2['width']            =   500;
		$config2['file_name']        =   'SWA-'.$userdata->secure_username.'-'.time();
		$this->load->library('upload', $config2);
		$this->upload->initialize($config2);
		if ( ! $this->upload->do_upload('swafoto') ){
			$return['status'] = false;
			$return['message'] = $this->upload->display_errors();
		}else{
			$upload_data = $this->upload->data();
			$insert['ktp_swafoto'] = $upload_data['file_name'];
		}
	
		if ($return['status']){
      $insert['ktp_secureid'] = $userdata->secure_id;
      $insert['ktp_status'] = 'pending';
      $insert['ktp_nama'] = post('nama_ktp');
      $insert['ktp_nomor'] = post('nomor_ktp');
      $this->db->insert('master_ktp', $insert);
			
			$return['type'] = 'success';
			$return['message'] = 'KTP Tersimpan, tunggu 1x24 Jam untuk kami melakukan check data Anda. Terima Kasih';

			$text = 'User '.$userdata->member_nama.' Melakukan Perubahan Data KTP';
			makeNotif($text,'1','2','adminpage/rekening');
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text,'admin');
			$this->androidmodel->sendPushAdmin('token_admin', $text, 'admin');
			$this->whatsapp->send(option('wa_server'),'User *'.$userdata->member_nama.'* Melakukan Perubahan Data KTP');
		}
		
		return $return;
		
	}

}
