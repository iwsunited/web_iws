<?php

class User extends CI_Controller
{
	
	public function __construct()
	{
		parent::__construct();
	}

	public function getmodel($model='',$function='',$datas='')
	{
		$this->load->model($model);
		$data 	= $this->$model->$function($datas);
		$this->output->set_content_type('application/json');
		echo json_encode( $data );
	}

	public function send_push($token='', $nomer='', $jenis='')
	{
		$this->load->model('androidmodel');
		$data = $this->androidmodel->sendPushNotification($token, 'Pembayaran '.$nomer.' Berhasil', 'false', $jenis);
		$this->output->set_content_type('application/json');
		echo json_encode( $data );
	}

	public function modal( $filename = 'null', $data = '' )
	{

		if ( file_exists('application/views/library/modal/'.$filename.'.php') ) {
			
			echo $this->load->view( 'library/modal/'.$filename , ($data == '')? array() : $data , TRUE);

		}

	} 

	public function agree($value='')
	{

		$object['secure_webversion'] = get('new_version');
		$this->db->where('secure_id', secureid());
		$this->db->update('master_secure', $object);
	
	}

	// function main( $filename = 'index' )
	// {
	// 	if ($filename == 'register'){
	// 		$this->load->view('app_registeroutsite', '');
	// 	}else{
	// 		if ( file_exists('application/views/inc_'.$filename.'.php') ) {
	// 			$this->data['pageTitle']	= 'Title';
	// 			if ( isset($_POST['submit_login']) ) {
					
	// 				$username = $this->input->post('user_id');
	// 				$password = $this->input->post('user_password');
	// 				$this->data['login_status'] = $this->usermodel->do_login($username, $password);

	// 			} 
	// 			if ( $this->session->userdata('logged_in') == TRUE ) {
	// 				$cekmenu = $this->db->get_where('tb_menu', ['menu_identity' => $filename]);
	// 				$menu = 0;
	// 				if ($cekmenu->num_rows() > 0){
	// 					$menu = $cekmenu->row()->menu_id;
	// 				}
	// 				$this->session->set_userdata(['menu_id' => $menu]);
	// 				if ($this->CheckAccessReturn()){
	// 					$this->data['content'] = $this->load->view('inc_'.$filename.'', $this->data, true);
	// 					$this->data['sidebar'] = $this->load->view('library/module-sidebar', $this->data, true);
	// 					$this->load->view('app_index', $this->data);
	// 				}else{
	// 					$this->data['content'] = $this->load->view('inc_index', $this->data, true);
	// 					$this->load->view('app_index', $this->data);
	// 				}
					

	// 			} else {

	// 				$this->data['captcha']	= '';
	// 				$this->load->view('app_login', $this->data);

	// 			}

	// 		} else {
				
	// 			show_404();

	// 		}
	// 	}

	// }

}