<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment extends CI_Controller {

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

	public function Callback_BNI($value='')
	{
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = '16003';
		$secret_key = 'db07e1e477f4f54035783b55ae6ceb51';
		$data = file_get_contents('php://input');

		$data_json = json_decode($data, true);

		if (!$data_json) {
			// handling orang iseng
			echo '{"status":"999","message":"jangan iseng :D"}';
		}
		else {
			if ($data_json['client_id'] === $client_id) {
				$data_asli = BniEnc::decrypt(
					$data_json['data'],
					$client_id,
					$secret_key
				);

				if (!$data_asli) {
					// handling jika waktu server salah/tdk sesuai atau secret key salah
					echo '{"status":"999","message":"waktu server tidak sesuai NTP atau secret key salah."}';
				}
				else {
					// insert data asli ke db
					$decode_json = json_decode($data_asli);
					 $data_aslixx = array(
						'bni_trx_id' => $decode_json->trx_id,
						'bni_virtual_account' => $decode_json->virtual_account,
						'bni_customer_name' => $decode_json->customer_name,
						'bni_trx_amount' => $decode_json->trx_amount,
						'bni_payment_amount' => $decode_json->payment_amount,
						'bni_cumulative_payment_amount' => $decode_json->cumulative_payment_amount,
						'bni_payment_ntb' => $decode_json->payment_ntb,
						'bni_datetime_payment' => $decode_json->datetime_payment
					); 

					$this->db->insert('master_callback_bni', $data_aslixx);
					echo '{"status":"000"}';
					exit;
				}
			}
		}
	}
	

}

/* End of file Payment.php */
/* Location: ./application/controllers/Payment.php */