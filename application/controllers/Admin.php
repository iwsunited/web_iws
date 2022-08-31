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

	public function check_rekening($value='')
	{
		$data['status'] = false;
		$data['type'] = 'error';

		$this->db->join('master_bank', 'bank_id = member_bank', 'left');
		$user = userdata(['secure_id' => post('id')]);

		$norek = preg_replace('/(\s|-)+/', '', $user->member_no_rekening);
		if ($user->member_bank == ''){
			$data['status'] = false;
			$data['message'] = 'Bank Kosong';
		}else{
			if ($user->member_bank == '3'){ // BNI
				$ret = $this->bni->cek_nomer_sama('return',$norek);
			}else{
				$ret = $this->bni->cek_nomer_lain('return',$norek,$user->bank_kode);
			}
			if ($ret->responseCode == '0001'){
				$nama = ($user->member_bank == '3')? $ret->customerName : $ret->destinationAccountName; 
				$data['status'] = true;
				$data['type'] = 'success';
				$data['message'] = 'Nomer Rekening : '.$norek."\n".'<br> Atas Nama : '.$nama;
				$se['secure_bank_check'] = 'ok';
			}else{
				$data['message'] = 'Nomer Rekening Salah';
				// $up['member_bank'] = '';
				// $up['member_no_rekening'] = '';
				// $up['member_nama_rekening'] = '';
				// $this->db->where('member_id', $user->member_id);
				// $this->db->update('master_member', $up);
				$se['secure_bank_check'] = 'failed';
			}
			$this->db->where('secure_id', $user->secure_id);
			$this->db->update('master_secure', $se);
		}
		$this->output->set_content_type('application/json');
		echo json_encode( $data );
	}

}

/* End of file  */
/* Location: ./application/controllers/ */