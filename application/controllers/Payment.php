<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment extends CI_Controller {

	public $CID_bni = '16003';
	public $secret_bni = 'db07e1e477f4f54035783b55ae6ceb51';

	public function __construct()
	{
		parent::__construct();
	}

	public function apis($model='',$function='')
	{

		$this->load->model( $model );

		$data 	= $this->$model->$function();
		$this->output->set_content_type('application/json');
		echo json_encode( $data );
	}

	
	

}

/* End of file Payment.php */
/* Location: ./application/controllers/Payment.php */
