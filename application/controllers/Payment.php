<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment extends CI_Controller {

	public $sandbox_CID_bni = '16003';
	public $sandbox_secret_bni = 'db07e1e477f4f54035783b55ae6ceb51';

	// Production
	public $cid_bni = '58596';
	public $secret_bni = '0f2c9e6a5b267fc07d59f50bd8810dc1';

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
		$client_id = $this->cid_bni;
		$secret_key = $this->secret_bni;
		$data = file_get_contents('php://input');

		$data_json = json_decode($data, true);

		if (!$data_json) {
			// handling orang iseng
			echo '{"status":"000","message":"Permision Denied :D"}';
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
					echo '{"status":"000","message":"waktu server tidak sesuai NTP atau secret key salah."}';
				}
				else {
					// insert data asli ke db
					$data_aslixx = array(
						'bni_trx_id' => $data_asli['trx_id'],
						'bni_virtual_account' => $data_asli['virtual_account'],
						'bni_customer_name' => $data_asli['customer_name'],
						'bni_trx_amount' => $data_asli['trx_amount'],
						'bni_payment_amount' => $data_asli['payment_amount'],
						'bni_cumulative_payment_amount' => $data_asli['cumulative_payment_amount'],
						'bni_payment_ntb' => $data_asli['payment_ntb'],
						'bni_datetime_payment' => $data_asli['datetime_payment']
					); 

					$this->db->where('sale_orderid', $data_asli['trx_id']);
					$sale = $this->db->get('master_sale')->row();

					$object_update_sale['sale_datetrf'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
					$object_update_sale['sale_price'] = $data_asli['payment_amount'];

					// Ubah Kurir Kalau Pakai IWS Jadi Pakai JNE, buat resi sekalian kalau dikirim
					$this->db->where('sale_id', $sale->sale_id);
					$this->db->update('master_sale', $object_update_sale);

					$this->load->model('adminmodel');
					$this->adminmodel->konfirmasi_pembelian($sale->sale_id, 'sukses', 'callback');

					// send notif pembayaran berhasil ke member
					$data_user = userdata(['secure_id' => $sale->sale_secureid]);
					if ($data_user->secure_token != ''){
						$this->load->model('androidmodel');
						$this->androidmodel->sendPushNotification($token, 'Pembayaran '.$data_asli['trx_id'].' Berhasil', 'false', 'VA');	
					}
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