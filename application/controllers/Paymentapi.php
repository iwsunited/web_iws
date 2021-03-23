<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Paymentapi extends CI_Controller {

	public $url_bni = 'https://apibeta.bni-ecollection.com/';

	public function __construct()
	{
		parent::__construct();
	}

	public function choose($value='')
	{
		$this->db->order_by('sale_id', 'desc');
		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$sale = $this->db->get_where('master_sale', ['sale_orderid' => post('orderid')])->row();
		$date_limit = date('H:i:s', strtotime("+6 Hours"));

		$this->db->where('sale_orderid', post('orderid'));
		$this->db->update('master_sale', ['sale_datelimit' => $date_limit]);

		$this->db->where('payment_id', post('payment'));
		$payment = $this->db->get('master_payment')->row();

		$harga_total = $sale->sale_price+$sale->sale_ongkir+$sale->sale_biayalain-$sale->sale_discount;
		$data['price'] = uang($harga_total);
		$data['mode'] = ($payment->payment_mode == 'o')? 'mode_va' : 'mode_manual';
		$decode = json_decode($payment->payment_code);
		$data['nomer_va'] = $decode->no.explode('IWS',$sale->secure_username)[1];
		$data['nomer_rekening'] = $decode->no;
		$data['atas_nama'] = $decode->nama;
		$data['date_limit'] = $date_limit;
		$data['bank'] = base_url('assets/uploads/payment/'.$payment->payment_icon);

		$this->db->where('sale_orderid', post('orderid'));
		$object['sale_datelimit'] = date('Y-m-d H:i:s', strtotime("+6 Hours"));
		$object['sale_payment'] = post('payment');
		$object['sale_method'] = ($payment->payment_mode == 'o')? 'otomatis' : 'manual';
		$this->db->update('master_sale', $object);

		if (post('payment') == '1'){
			$this->BNI_CREATE_VA(explode('IWS',$sale->secure_username)[1], $sale->member_nama, $harga_total, post('orderid'));
		}

		echo json_encode($data);
	}

	public function BNI_CEK_VA($trx_id='shop-1838344142')
	{	
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = '16003';
		$secret_key = 'db07e1e477f4f54035783b55ae6ceb51';
		$url = $this->url_bni;

		$data_asli = array(
			'type' => 'inquirybilling',
			'client_id' => $client_id,
			'trx_id' => $trx_id, 
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			// handling jika gagal
			return false;
		}
		else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			return true;
		}

	}

	public function BNI_CREATE_VA($va,$name,$price, $orderid)
	{
		
		include_once APPPATH."/libraries/BniEnc.php";
		$client_id = '16003';
		$secret_key = 'db07e1e477f4f54035783b55ae6ceb51';
		$url = $this->url_bni;

		$data_asli = array(
			'type' => 'createbilling',
			'client_id' => $client_id,
			'trx_id' => $orderid, 
			'trx_amount' => $price,
			'billing_type' => 'c',
			'datetime_expired' => date('c', time() + 6 * 3600), // billing will be expired in 2 hours
			'virtual_account' => '988160030'.$va,
			'customer_name' => $name,
		);

		$hashed_string = BniEnc::encrypt(
			$data_asli,
			$client_id,
			$secret_key
		);

		$data = array(
			'client_id' => $client_id,
			'data' => $hashed_string,
		);

		$response = $this->BNI_CURL($url, json_encode($data));
		$response_json = json_decode($response, true);

		if ($response_json['status'] !== '000') {
			// handling jika gagal
			return false;
		}
		else {
			$data_response = BniEnc::decrypt($response_json['data'], $client_id, $secret_key);
			return true;
		}

	}

	function BNI_CURL($url, $post = '') {
		$usecookie = __DIR__ . "/cookie.txt";
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		// curl_setopt($ch, CURLOPT_NOBODY, true);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);

		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");

		if ($post)
		{
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		}

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		$rs = curl_exec($ch);

		if(empty($rs)){
			var_dump($rs, curl_error($ch));
			curl_close($ch);
			return false;
		}
		curl_close($ch);
		return $rs;
	}

}

/* End of file  */
/* Location: ./application/controllers/ */