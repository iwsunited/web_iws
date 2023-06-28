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
				// $data_asli = BniEnc::decrypt(
				// 	$data_json['data'],
				// 	$client_id,
				// 	$secret_key
				// );

				$data_asli = $data_json['data'];

				if (!$data_asli) {
					// handling jika waktu server salah/tdk sesuai atau secret key salah
					echo '{"status":"000","message":"waktu server tidak sesuai NTP atau secret key salah."}';
				}else{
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
					$nomer_pembayaran = substr($data_asli['virtual_account'], 8,9);
					if (substr($nomer_pembayaran, 0,1) == '9'){ //khusus skincare
						if (substr($nomer_pembayaran, 0,3) == '98'){ //khusus registrasi
							$nomerID = $data_asli['trx_id'];
							
							$this->db->where('topup_trxid', $nomerID);
							$topup = $this->db->get('master_topup')->row();

							$object_topup['topup_successdate'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
							$object_topup['topup_status'] = 'success';
							$this->db->where('topup_id', $topup->topup_id);
							$this->db->update('master_topup', $object_topup);

							$this->load->model('isaldomodel');
							$this->isaldomodel->upgrade_saldo($topup->topup_userid, $topup->topup_amount, 'plus');
						}else{
							$nomerID = $data_asli['trx_id'];
							$this->db->join('sc_user', 'user_id = order_user', 'left');
							$this->db->where('order_id', $nomerID);
							$ordern = $this->db->get('sc_order')->row();

							$object_updatesale['order_pamentdate'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
							$object_updatesale['order_tglbayar'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
							$object_updatesale['order_totalbayar'] =  date('Y-m-d H:i:s');
							$this->db->where('order_id', $ordern->order_id);
							$this->db->update('sc_order', $object_updatesale);

							$this->load->model('adminmodel');
							$this->adminmodel->konfirmasi_pembelian_skincare($ordern->order_id, 'paid', 'callback');
						}

					}else if (substr($nomer_pembayaran, 0,1) == '1'){ //khusus registrasi
						$nomerID = $data_asli['trx_id'];
						
						$this->db->where('formregis_secureid', $nomerID);
						$ordern = $this->db->get('master_formregis')->row();

						$object_updatesale['formregis_paydate'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
						$object_updatesale['formregis_totalbayar'] = $data_asli['trx_amount'];
						$object_updatesale['formregis_status'] = 'success';
						$this->db->where('formregis_id', $ordern->formregis_id);
						$this->db->update('master_formregis', $object_updatesale);

						$this->load->model('adminmodel');
						$this->adminmodel->konfirmasi_bayar_regis($ordern->formregis_secureid, 'success', 'callback');
					}else{
						$this->db->where('sale_orderid', $data_asli['trx_id']);
						$sale = $this->db->get('master_sale')->row();

						$object_update_sale['sale_datetrf'] = date('Y-m-d H:i:s', strtotime($data_asli['datetime_payment']));
						$object_update_sale['sale_totalbayar'] = $data_asli['payment_amount'];
						$object_update_sale['sale_tanggalbayar'] =  date('Y-m-d H:i:s');
						$this->db->where('sale_id', $sale->sale_id);
						$this->db->update('master_sale', $object_update_sale);

						$this->load->model('adminmodel');
						$this->adminmodel->konfirmasi_pembelian($sale->sale_id, 'sukses', 'callback');
						$this->send_wa($sale->sale_id, $sale->sale_secureid);
					}
					$this->db->insert('master_callback_bni', $data_aslixx);
					echo '{"status":"000"}';
					exit;
				}
			}
		}
	}

	public function send_wa($saleid='', $saleuser='')
	{
		$userdata = userdata(['secure_id' => $saleuser]);
		$this->db->join('master_payment', 'payment_id = sale_payment', 'left');
		$getShop = $this->db->get_where('master_sale', ['sale_id' => $saleid])->row();
		$wa_mess = "*KONFIRMASI PEMBELIAN* \n". $userdata->secure_username.', ';
		$wa_mess .= $userdata->member_nama.', ';
		$nama_kota = $userdata->member_kota;
		if ($userdata->member_kota > 0){
			$get_ko = $this->db->get_where('master_city', ['city_id' => $userdata->member_kota]);
			if ($get_ko->num_rows() > 0){
				$nama_kota = $get_ko->row()->city_name;
			}else{
				$nama_kota = 'kosong';
			}
		}
		$wa_mess .= $nama_kota.', ';
		$wa_mess .= 'wa.me/62'.$userdata->member_wa.', ';
		$wa_mess .= $getShop->sale_orderid.', ';
		$wa_mess .= date('d/m/Y', strtotime($userdata->member_tanggal_join)).', ';
		$barang_yang_dibeli = '';
		$nomer_barang = 0;
		foreach (json_decode($getShop->sale_datapembelian) as $barang) {
			$barang_yang_dibeli .= ($nomer_barang > 0)? ' | ' : '';
			$barang_yang_dibeli .= $barang->name.' Jml '.$barang->qty.' Pcs';
			$nomer_barang++;
		}
		$wa_mess .= $barang_yang_dibeli.', ';
		$wa_mess .= humanize($getShop->sale_method).' '.$getShop->payment_name.', ';
		$wa_mess .= humanize($getShop->sale_pengiriman);
		if ($getShop->sale_datapengiriman != ''){
			$kurir = json_decode($getShop->sale_datapengiriman);
    	$wa_mess .= ' '.strtoupper($kurir->kirim_kurir);
		}

		$this->smsmodel->send_wa(option('wa_server'), $wa_mess);
	}
	

}

/* End of file Payment.php */
/* Location: ./application/controllers/Payment.php */