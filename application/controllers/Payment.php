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
					//  $data_asli = array(
					// 	'trx_id' => $data_json['data']['trx_id'], // silakan gunakan parameter berikut sebagai acuan nomor tagihan
					// 	'virtual_account' => '',
					// 	'customer_name' => '',
					// 	'trx_amount' => '',
					// 	'payment_amount' => '',
					// 	'cumulative_payment_amount' => '',
					// 	'payment_ntb' => '',
					// 	'datetime_payment' => '',
					// 	'datetime_payment_iso8601' => '',
					// ); 

					 $contoh = ['data' => json_encode($data_asli)];

					$this->db->insert('master_callback_bni', $contoh);
					echo '{"status":"000"}';
					exit;
				}
			}
		}
	}
	

}

/* End of file Payment.php */
/* Location: ./application/controllers/Payment.php */