<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function postdata($model='',$function='')
	{
		$this->load->model($model);
		$data 	= $this->$model->$function();
		$this->output->set_content_type('application/json');
		echo json_encode( $data );
	}

	public function modal( $filename = 'null' )
	{
		$data = '';
		if ($this->input->get('create_pengambilan') == true){
			$this->load->model('adminmodel');
			$data = $this->adminmodel->create_bastp(get('id'), get('mode_ambil'));
		}

		if ( file_exists('application/views/admin/modal/modal_'.$filename.'.php') ) {
			
			echo $this->load->view( 'admin/modal/modal_'.$filename , ($data == '')? array() : $data , TRUE);

		}else{
			redirect('main/empatkosongempat','refresh');
		}

	}

}

/* End of file  */
/* Location: ./application/controllers/ */