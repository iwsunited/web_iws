<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	public function init_bca($value='')
	{
		require 'assets/bcaphar/bca-api-sdk-php.phar';

		$builder = new \Bca\Api\Sdk\BusinessBanking\BusinessBankingApiConfigBuilder();
		$builder->baseApiUri('https://devapi.klikbca.com:9443/');
		$builder->baseOAuth2Uri('https://devapi.klikbca.com:9443/');

		$builder->clientId('e305a76a-78d3-4f92-b734-c23ae58c97d8');
		$builder->clientSecret('04031743-9645-4bc7-84e5-c8943618c2c8');
		$builder->apiKey('a16c5bb4-49d1-4a12-9194-db3df367d893');
		$builder->apiSecret('2ad77de8-7f0e-4379-bce5-71d70529a611');
		// $builder->clientId('3ed3a742-b3bc-42f2-969c-fa1b8eb1ba62'); //Production
		// $builder->clientSecret('c5b93ad6-dd5a-453d-8b4e-a07c0299dbdb'); //Production
		// $builder->apiKey('b77cbfce-6f49-4ee5-a18d-859ce06011ef'); //Production
		// $builder->apiSecret('edc9d02f-19b1-4425-a852-7abdc37fb643'); //Production
		$builder->origin('login.iwsunited.net');
		$builder->corporateID('UATCORP001');
		// $builder->corporateID('IBSINWISEA'); // Production

		$config = $builder->build();

		$businessBankingApi = new \Bca\Api\Sdk\BusinessBanking\BusinessBankingApi($config);
		return $businessBankingApi;
	}

	public function get_mutasi($value='')
	{
		$businessBankingApi = $this->init_bca();
		$params = new \Bca\Api\Sdk\BusinessBanking\Models\Requests\StatementParams();
		$params->setStartDate('2016-01-29');
		$params->setEndDate('2016-01-30');

		$response = $businessBankingApi->getStatement('0613005827', $params);
		echo "<pre>";
		print_r ($response);
		echo "</pre>";
	}

	public function get_balance($value='')
	{
		
		$businessBankingApi = $this->init_bca();
		$response = $businessBankingApi->getBalance(['0613005827','111111']);
		  foreach ($response->getAccountDetailDataSuccess() as $data) {
			  $data->getAccountNumber();
			  $data->getCurrency();
			  $data->getBalance();
			  $data->getAvailableBalance();
			  $data->getFloatAmount();
			  $data->getHoldAmount();
			  $data->getPlafon();
			}
			foreach ($response->getAccountDetailDataFailed() as $data) {
			  $data->getEnglish();
			  $data->getIndonesian();
			  $data->getAccountNumber();
			}

		// try {
		//   $response = $businessBankingApi->getBalance(['0333816706']);
		//   foreach ($response->getAccountDetailDataSuccess() as $data) {
		// 	  $data->getAccountNumber();
		// 	  $data->getCurrency();
		// 	  $data->getBalance();
		// 	  $data->getAvailableBalance();
		// 	  $data->getFloatAmount();
		// 	  $data->getHoldAmount();
		// 	  $data->getPlafon();
		// 	}
		// 	foreach ($response->getAccountDetailDataFailed() as $data) {
		// 	  $data->getEnglish();
		// 	  $data->getIndonesian();
		// 	  $data->getAccountNumber();
		// 	}
		// } catch (\Bca\Api\Sdk\Common\Exceptions\ApiRequestException $e) {
		//   // the API response with non 2xx http status code
		//   echo $e->getBody()->getErrorCode();
		//   echo $e->getBody()->getErrorMessage()->getEnglish();
		//   echo $e->getBody()->getErrorMessage()->getIndonesian();
		// } catch (\Bca\Api\Sdk\Common\Exceptions\OAuth2Exception $e) {
		//   // error during access token request
		//   echo 'Error Token<br>';
		//   echo $e->getMessage();
		// } catch (\Bca\Api\Sdk\Common\Exceptions\HttpRequestException $e) {
		//   // problem with http connection
		//   echo 'Error Internet<br>';
		//   echo $e->getMessage();
		// } catch (\Bca\Api\Sdk\Common\Exceptions\JsonParsingException $e) {
		//   // error when parsing payload to json
		//   echo 'Error payload<br>';
		//   echo $e->getMessage();
		// } catch (\Exception $e) {
		//   echo "<pre>";
		//   print_r ($e);
		//   echo "</pre>";
		// }
	}

	public function create_token()
	{
		require 'bca-api-sdk-php.phar';

		$url = "https://api.klikbca.com:9443/api/oauth/token";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$headers = array(
		   "Authorization: Basic ZTMwNWE3NmEtNzhkMy00ZjkyLWI3MzQtYzIzYWU1OGM5N2Q4OjA0MDMxNzQzLTk2NDUtNGJjNy04NGU1LWM4OTQzNjE4YzJjOA==",
		   "Content-Type: application/x-www-form-urlencoded",
		);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

		$data = "grant_type=client_credentials";

		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$return = curl_exec($curl);
		curl_close($curl);

		return json_decode($return)->access_token;
	}

	public function cek_resi($shop_id='10338')
	{
		$this->load->model('jnemodel');
		$ok = $this->jnemodel->create_resi22($shop_id);
	}

	public function makeSignature($method='',$post='',$token='',$URL='/banking/corporates/transfers')
	{
		$timestamp = date('c');
		
		$hash = hash('sha256', $post);

		
		$StringToSign = $method.":".$URL.":".$token.":".$hash.":".$timestamp;
		

		$Secret = '2ad77de8-7f0e-4379-bce5-71d70529a611';
		$signature = hash_hmac('sha256', $StringToSign, $Secret);
	
		$return['timestamp'] = $timestamp;
		$return['signature'] = $signature;
		return $return;
		
	}

	public function cek_iws()
	{
		$token = $this->create_token();
		$url = "https://devapi.klikbca.com:9443/banking/corporates/transfers";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_URL, $url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		$data = [
		  "CorporateID"=> "UATCORP001",
		  "SourceAccountNumber"=> "0613005827",
		  "TransactionID"=> "00000003",
		  "TransactionDate"=> "2021-10-08",
		  "ReferenceID"=> "12345/PO/2021",
		  "CurrencyCode"=> "IDR",
		  "Amount"=> "10000.00",
		  "BeneficiaryAccountNumber"=> "0611111231",
		  "Remark1"=> "TransferTest",
		  "Remark2"=> "OnlineTransfer"
		];

		$sign = $this->makeSignature('POST',json_encode($data),$token);

		$headers = [
		   "Authorization"=> "Bearer ".$token,
		   "Content-Type"=> "application/json",
		   "X-BCA-Timestamp"=> $sign['timestamp'],
		   "X-BCA-Signature"=> $sign['signature'],
		   "X-BCA-Key" => "a16c5bb4-49d1-4a12-9194-db3df367d893",
		];
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		//for debug only!
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

		$return = curl_exec($curl);
		curl_close($curl);

		$OPTION['token'] = $token;
		$OPTION['timestamp'] = $sign['timestamp'];
		$OPTION['signature'] = $sign['signature'];
		$OPTION['data'] = $data;
		$OPTION['hash'] = hash('sha256', json_encode($data));
		

		echo "<pre>";
		print_r ($return);
		echo "</pre>";
		echo "<pre>";
		print_r ($OPTION);
		echo "</pre>";
	}

	public function cek_saldo($mode = 'saldobni')
	{
		$this->load->library('bni');
		
		return $this->bni->get_balance();
		
	}

	public function cek_rekening($mode='sesama', $norek = '', $kode = '')
	{
		$this->load->library('bni');
		if ($mode == 'sesama'){
			return $this->bni->cek_nomer_sama('echo', $norek);
		}else{
			return $this->bni->cek_nomer_lain('echo', $norek, $kode);
		}
	}

	
	public function get_token_bni($value='')
	{

		$header[] = "Content-Type: application/x-www-form-urlencoded";
		$header[] = "Authorization: Basic NzBlMGIxYTctY2RkMC00NzYxLThiNzQtMWFmNTEzZWU5NDhiOjE4NWI4NDc3LWUwMWMtNGMwNS05NzM4LTViMTk2ZDEyY2M5ZQ==";
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://apidev.bni.co.id:8067/api/oauth/token');
		curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_VERBOSE, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, true);
		curl_setopt($ch, CURLOPT_AUTOREFERER, true);
		curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
		curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36");
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$rs = curl_exec($ch);
		curl_close($ch);

		echo "<pre>";
		print_r (json_decode($rs)->access_token);
		echo "</pre>";
		
	}

	public function asdasd($value='')
	{

		$header[] = 'Content-Type: application/json';
		$header[] = "Authorization: Bearer OPeAH0HgAr2OqFixw19W0j4AFhXX";
		$header[] = "BRI-Signature: KoGSJm/zY06t8Ijt55h7S03Dy+44SggD46eLjx1vMCg=";
		$header[] = "BRI-Timestamp: 2021-03-24T04:06:50.140Z";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";

		$payloads['institutionCode'] = 'J104408';
		$payloads['brivaNo'] = '77777';
		$payloads['custCode'] = '2234';
		$payloads['nama'] = 'rose';
		$payloads['amount'] = '10000';
		$payloads['keterangan'] = 'sadsadasdsaasas';
		$payloads['expiredDate'] = '2019-05-20 09:57:26';

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://sandbox.partner.api.bri.co.id/v1/briva/status/j104408/77777/222999800');
		curl_setopt($ch, CURLOPT_HEADER, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_TIMEOUT,30);
		// curl_setopt($ch, CURLOPT_POST, 1);
		// curl_setopt($ch, CURLOPT_POSTFIELDS, $payloads);
		$results = json_decode(curl_exec($ch), true);
		curl_close($ch);

		echo "<pre>";
		print_r ($results);
		echo "</pre>";
		
	}































	

	public function update_phone($value='')
	{ 

		$this->db->like('member_telf', '+62', 'after');
		$get = $this->db->get('master_member');
		foreach ($get->result() as $data) {
			echo $data->member_id.' - '.explode('+62', $data->member_telf)[1];
			echo '<br>';
			$update['member_telf'] = explode('+62', $data->member_telf)[1];
			$this->db->where('member_id', $data->member_id);
			$this->db->update('master_member', $update);
		}
	}

	public function update_wa($value='')
	{ 

		$this->db->like('member_wa', '+62', 'after');
		$get = $this->db->get('master_member');
		foreach ($get->result() as $data) {
			echo $data->member_id.' - '.explode('+62', $data->member_wa)[1];
			echo '<br>';
			$update['member_wa'] = explode('+62', $data->member_wa)[1];
			$this->db->where('member_id', $data->member_id);
			$this->db->update('master_member', $update);
		}
	}

	public function coba_web($value='')
	{
		$token = 'dpflyQeSQasdasasdkzKJrmIqwOaXD:APA91bFo0ZEnFInsNrRA1ex7UtQfgsYN1uo4bOoysqNKw9eT5KAqIaScVnTPvxRy0XM0TDRFAYvG1m9Mcm2qBy8Rs_D20vOZ4GgxBmzx-CaxdNX9XvNgraY71h1R0DWtarXsw2dLehf1';
    // $this->sendPushNotification($token, $pesans);
		$this->androidmodel->sendPushWeb($token,"Ini Pesan ".random_int(10000, 99999));
	}

	
	public function test_email($value='')
	{
		$userdata = userdata(['secure_id' => '1']);
		$data_email['content'] = 'confirm';
		$data_email['additional']['confirm_image'] = '$image';
		$data_email['additional']['confirm_pin'] = $userdata->secure_username;
		$data_email['additional']['confirm_nama'] = $userdata->member_nama;
		$data_email['additional']['confirm_shopid'] = '123123123';
		$data_email['additional']['confirm_rekening'] = '123123123';
		$data_email['additional']['confirm_total'] = '10';
		$this->mainmodel->kirimEmail('andreasflic18@gmail.com', 'KONFIRMASI PEMBAYARAN', $this->load->view('app_email', $data_email, TRUE));
		echo $this->load->view('app_email', $data_email, TRUE);
	}

	public function FunctionName($member_baru='2')
	{
		$this->db->order_by('bvjaringan_userid', 'asc');
		$sec = $this->db->get('master_bvjaringan');
		$no = 0;
		foreach ($sec->result() as $data) {
			$kaki_kiri = 0;
			$kaki_kanan = 0;
			if ($data->bvjaringan_left != $data->bvjaringan_right){
				if ($data->bvjaringan_left > $data->bvjaringan_right){
					$kaki_kiri = ($data->bvjaringan_left - $data->bvjaringan_right);
				}else{
					$kaki_kanan = ($data->bvjaringan_right - $data->bvjaringan_left);
				}
			}
			$kaki['kaki_userid'] = $data->bvjaringan_userid;
			$kaki['kaki_kiri'] = $kaki_kiri;
			$kaki['kaki_kanan'] = $kaki_kanan;
			$this->db->insert('master_kaki', $kaki);
		}
	}

	public function aktifkan_member($member_baru='7')
	{
		$this->db->where('secure_id', $member_baru);
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$user = $this->db->get('master_secure')->row();
		$this->bvmodel->insertBv('4000', $member_baru);
		// $this->bonusmodel->add_bonus($user);
	}


	public function fixkaki($memberid='', $nilai_bv='')
	{
		// ini_set('memory_limit', '1024M');
		
		foreach ($anggota->result() as $data) {
			$upd['bvjaringan_userid'] = $data->secure_id;
			$upd['bvjaringan_left'] = $data->secure_jmlkiri*2000;
			$upd['bvjaringan_right'] = $data->secure_jmlkanan*2000;
			$this->db->insert('master_bvjaringan', $upd);
		}
		// echo '';
	}

	public function cek_member($value='')
	{
		$this->db->where('secure_id', secureid());
		$secure_ = $this->db->get('master_secure')->row();

		$this->db->limit(1);
		$this->db->order_by('register_id', 'desc');
		$this->db->where('register_upline', $secure_->secure_upline);
		$this->db->where('register_posisi', $secure_->secure_posisi);
		$cek_regis = $this->db->get('master_register');
		if ($cek_regis->num_rows() > 0){
			// Member Baru
			$data_regis = $cek_regis->row();
			$upd['register_end'] = date('Y-m-d H:i:s', strtotime('+12 Hours'));
			$this->db->where('register_id', $data_regis->register_id);
			$this->db->update('master_register', $upd);
		}
	}

	public function isi_bvs($value='')
	{
		// $member = $this->db->get('master_secure');
		// foreach ($member->result() as $data) {
		// 	$object['kiri'] = 0;
		// 	$object['kanan'] = 0;
		// 	$object['userid'] = $data->secure_id;
		// 	$this->db->insert('bv', $object);
		// }
		$this->db->order_by('secure_id', 'desc');
		$member = $this->db->get('master_secure', 1, 0)->result();
		echo "<pre>";
		print_r ($member);
		echo "</pre>";
	}
	// 45728
	// 45729
	// 45731
	// 45723
	public function test_script($userid='45728')
	{
		// $this->db->where('secure_id', $userid);
		// $this->db->order_by('secure_id', 'desc');
		// $member = $this->db->get('master_secure');
		// $no = 0;
		// $noo = 0;
		// foreach ($member->result() as $data) {
			$get = $this->db->query('
				SELECT
					`secure_id`,
					`secure_username`,
					`secure_upline`,
					`secure_posisi`,
					`secure_jmlkiri`,
					`secure_jmlkanan`
				FROM
					(
						SELECT
							*
						FROM
							master_secure
						ORDER BY
							`secure_id`,
							`secure_upline`
					) tb_users_sorted,
					(SELECT @pv := '.$userid.') initialisation
				WHERE
					find_in_set(`secure_id`, @pv) > 0
				AND @pv := concat(@pv, ",", `secure_upline`)
				ORDER BY secure_id DESC
			');
			// echo "<pre>";
			// print_r ($get->result());
			// echo "</pre>";
			$no = 1;
			$noo = 1;
			foreach ($get->result() as $data) {
				$claim_posisi[$no]['id'] = $data->secure_id;
				$claim_posisi[$no]['posisi'] = $data->secure_posisi;
				
				$this->db->where('bvjaringan_userid', $data->secure_id);
				$data_bv = $this->db->get('master_bvjaringan')->row();
				if ($data->secure_id != $userid){
					$posisi_sebelumnya = $claim_posisi[$no-1]['posisi'];
					if ($posisi_sebelumnya == 1){
						$bv[$noo]['bvjaringan_left'] = $data_bv->bvjaringan_left + 2000;
						$bv[$noo]['bvjaringan_right'] = $data_bv->bvjaringan_right;
					}else{
						$bv[$noo]['bvjaringan_right'] = $data_bv->bvjaringan_right + 2000;
						$bv[$noo]['bvjaringan_left'] = $data_bv->bvjaringan_left;
					}
					$bv[$noo]['bvjaringan_userid'] = $data->secure_id;
				}
				
				$noo++;
				$no++;
			}
			echo "<pre>";
			print_r ($bv);
			echo "</pre>";
			// $this->db->update_batch('master_bvjaringan', $bv, 'bvjaringan_userid');
		
		// echo "<pre>";
		// print_r ($bv);
		// echo "</pre>";
		// //if (count($bv) > 0){
		// 	$this->db->update_batch('bv', $bv, 'userid');
		// //}

		
	}



	public function fix_kaki_ke_atasasdasd($min='2', $max = '1000')
	{
		
		
		$get = $this->db->query('
			SELECT
				`secure_id`,
				`secure_username`,
				`secure_upline`,
				`secure_posisi`,
				`secure_jmlkiri`,
				`secure_jmlkanan`
			FROM(SELECT	* FROM master_secure 
			ORDER BY `secure_id`,`secure_upline`) tb_users_sorted, (SELECT @pv := "49457") initialisation WHERE find_in_set(`secure_id`, @pv) > 0
			AND @pv := concat(@pv, ",", `secure_upline`) ORDER BY secure_id DESC
		');

		$no = 0;
		$datax = [];
		foreach ($get->result() as $data) {
			$jml = 0;
			if ($data->secure_upline != 0){
				$datax[$no]['secure_id'] = $data->secure_upline;
				$ini = $this->db->get_where('master_secure', ['secure_id' => $data->secure_upline])->row();
				if ($data->secure_posisi == 1){
					$jml = $ini->secure_jmlkiri - 1;
					$datax[$no]['secure_jmlkiri'] = $jml;
				}else{
					$jml = $ini->secure_jmlkanan - 1;
					$datax[$no]['secure_jmlkanan'] = $jml;
				}
				$no++;
			}
		}

		// $this->db->update_batch('master_secure', $datax, 'secure_id');

		echo "<pre>";
		print_r ($datax);
		echo "</pre>";
	
	}

	public function isi_bv($value='')
	{
		// $sec = $this->db->get('master_secure');
		// $no = 0;
		// foreach ($sec->result() as $data) {
		// 	$upd[$no]['bvjaringan_left'] = $data->secure_jmlkiri * 2000;
		// 	$upd[$no]['bvjaringan_right'] = $data->secure_jmlkanan * 2000;
		// 	$upd[$no]['bvjaringan_userid'] = $data->secure_id;
		// 	$no++;
		// }
		// $this->db->insert_batch('master_bvjaringan', $upd);
	}

	public function pecah_bonus($value='')
	{
		$text = 'SPONSOR, PASANGAN, SPONSOR, PASANGAN, SPONSOR, PASANGAN, PASANGAN, SPONSOR, PASANGAN, PASANGAN';
		$exp = explode(', ', $text);
		echo "<pre>";
		print_r ($exp);
		echo "</pre>";
		foreach (array_count_values($exp) as $key => $value) {
			echo $key.' - '.$value;
		}
	}

	public function cek_jaringan($member_baru='11')
	{
		//45689
		$this->db->select('secure_id,secure_username,secure_upline,secure_posisi');
		$this->db->where('secure_id', $member_baru);
		$get_member = $this->db->get('master_secure')->row();
		$data_jaringan[] = $get_member;
		$upline = $get_member->secure_upline;
		for ($i=$get_member->secure_id; $i > 0; $i--) { 
			if ($upline != 0){
				$this->db->select('secure_id,secure_username,secure_upline,secure_posisi');
				$this->db->where('secure_id', $upline);
				$get_upline = $this->db->get('master_secure')->row();
				$data_jaringan[] = $get_upline;
				$upline = $get_upline->secure_upline;
			}
		}
		echo "<pre>";
		print_r ($data_jaringan);
		echo "</pre>";
	} 

	public function jaringan($value='11')
	{
		echo "<pre>";
		print_r ($this->jaringanmodel->get_upline_keatas($value));
		echo "</pre>";

	}

	

	public function update_secure($value='')
	{
		$this->db->where('secure_member_id >', '45040');
		$tab = $this->db->get('master_secure');
		foreach ($tab->result() as $data) {
			$this->db->where('secure_member_id', $data->secure_member_id);
			$update['secure_id'] = $data->secure_member_id;
			$this->db->update('master_secure',$update);
		}
		// echo "<pre>";
		// print_r ($cek->result());
		// echo "</pre>";
	}

	public function tes($length='')
	{
		$explode 	= explode('IWS', $length) ;
		echo count($explode);

		// $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  //   $charactersLength = strlen($characters);
  //   $randomString = '';
  //   for ($i = 0; $i < $length; $i++) {
  //       $randomString .= $characters[rand(0, $charactersLength - 1)];
  //   }
  //   echo $randomString;
	}

	// public function update_masteranggota($value='')
	// {
	// 	$this->db->where('id <= ', '45038');
	// 	$member = $this->db->get('tb_anggota');
	// 	foreach ($member->result() as $data) {
	// 		$update['secure_jmlkiri'] 	= $data->jmlkiri;
	// 		$update['secure_jmlkanan'] 	= $data->jmlkanan;
	// 		$update['secure_serial'] 		= $data->actifasi_user;
	// 		$update['secure_password'] 	= $data->password;
	// 		$this->db->update('master_secure', $update);
	// 	}
	// }

	// public function insert_anggota($value='')
	// {
	// 	$this->db->where('id >', '45038');
	// 	$memberx = $this->db->get('tb_anggota');
		
	// 	foreach ($memberx->result() as $data) {
	// 		$secure['secure_member_id'] = $data->id;
	// 		$secure['secure_username'] 	= 'IWS'.$data->pin;
	// 		$secure['secure_password'] 	= $data->password;
	// 		$secure['secure_serial'] 		= strtoupper($data->actifasi_user);
	// 		$secure['secure_sponsor'] 	= $data->generasi_dari;
	// 		$secure['secure_upline'] 		= $data->idreferensi;
	// 		$secure['secure_posisi'] 		= $data->posisi;
	// 		$secure['secure_jmlkiri'] 	= $data->jmlkiri;
	// 		$secure['secure_jmlkanan'] 	= $data->jmlkanan;
	// 		$secure['secure_paket'] 		= $data->jenis_paket;

			

	// 		$member['member_nama'] 						= $data->nama;
	// 		$member['member_id'] 							= $data->id;
	// 		$member['member_email'] 					= $data->email;
	// 		$member['member_kelamin'] 				= $data->jk;
	// 		$member['member_telf'] 						= '+62'.$data->tlf;
	// 		$member['member_wa'] 							= '+62'.$data->tlf;
	// 		$member['member_alamat'] 					= $data->alamat;
	// 		$member['member_provinsi'] 				= $data->provinsi;
	// 		$member['member_kota'] 						= $data->kota;
	// 		$member['member_kecamatan'] 			= '';
	// 		$member['member_kodepost'] 				= $data->kodepos;
	// 		$member['member_tempatlahir'] 		= $data->kota_lahir;
	// 		$member['member_tanggallahir'] 		= date('Y-m-d', strtotime($data->tgllahir));
	// 		$member['member_nama_rekening'] 	= $data->namarekening;
	// 		$member['member_no_rekening'] 		= $data->norekening;
	// 		$member['member_bank'] 						= $data->namabank;
	// 		$member['member_ktp'] 						= $data->ktp;
	// 		$member['member_npwp'] 						= $data->npwp;
	// 		$member['member_nama_ibu'] 				= $data->waris_nama_ibu;
	// 		$member['member_nama_ahli_waris'] = $data->waris_nama_ahli;
	// 		$member['member_hubungan_aw'] 		= $data->waris_hubungan;
	// 		$member['member_tanggal_join'] 		= date('Y-m-d H:i:s', strtotime($data->date_join));
	// 		$member['member_foto'] 						= $data->avatar;
			
			

	// 		$bv['bv_userid'] = $data->id;
	// 		$bv['bv_amount'] = '2000';
			
	// 		// $this->db->insert('master_member', $member);
	// 		// $this->db->insert('master_secure', $secure);
	// 		// $this->db->insert('master_bv', $bv);
	// 	}
	// }

	// public function update_serial($value='')
	// {
	// 	$get = $this->db->get('master_secure');
	// 	foreach ($get->result() as $data) {
	// 		$this->db->where('secure_member_id', $data->secure_member_id);
	// 		$secure['secure_serial'] 		= strtoupper($data->secure_serial);
	// 		$this->db->update('master_secure', $secure);
	// 	}
	// }

	// public function cek_bank($value='')
	// {
	// 	$this->db->where('member_provinsi', 'JAKARTA TIMUR');
	// 	$this->db->select('distinct(member_provinsi)');
	// 	$get = $this->db->get('master_member');
		
	// 	foreach ($get->result() as $data) {
	// 		$this->db->where('member_provinsi', 'JAKARTA TIMUR');
	// 		// $this->db->or_where('member_provinsi', 'Jateng');
	// 		$object['member_provinsi'] = '6';
	// 		$this->db->update('master_member', $object);
	// 	}
	// 	echo "<pre>";
	// 	print_r ($get->result());
	// 	echo "</pre>";
	// }

	// Tinggal ubah Provinsi dan kota
	// ubah juga BANK
}
