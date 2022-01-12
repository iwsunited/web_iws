<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Pinmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	} 				

	/* 
		$this->load->model('pinmodel');
		$this->pinmodel->createPinSerial($sent_to,$jumlah_pin,$model_perush_or_stokis,$kirimNotif_true_false,$nomer_order,$jenis_ID_paket,$ID_produk,$shop_orderid,$manual_manual_payment);
	*/
	//       1     ,  2   ,       3        ,      4     ,      5     ,      6     ,    7     ,      8         ,    9
	// ID PENERIMA, JUMLAH, MODEL PEMBUATAN, KIRIM NOTIF, NOMER ORDER, JENIS PAKET, ID PRODUK, NOMER PEMBELIAN, BUILD BY
	public function createPinSerial($id='', $jumlah = '1', $mode = 'Perusahaan', $sendNotif = 'false', $order = '0', $paket = '2',$produkid = '', $nomer_pembelian = '', $buildBy='manual_payment')
	{
		for ($i=1; $i <= $jumlah; $i++) { 
			$pin_serial = strtoupper('IWS'.random_string('alnum', 10));
			$data_pin = [
				'pin_serial' 		=> $pin_serial,
				'pin_status' 		=> 'pasif', 
				'pin_paket' 		=> $paket, 
				'pin_jenis' 		=> $mode,  
				'pin_created' 	=> date('Y-m-d H:i:s'),
				'pin_orderid' 	=> $order,
				'pin_sentto' 		=> $id,
				'pin_memberid' 	=> $id, // penentu ini milik siapa
				'pin_shopid' 		=> $nomer_pembelian,
				'pin_produkid' 	=> $produkid,
				'pin_buildby' 	=> $buildBy,
			];

			$this->db->insert('master_pin', $data_pin);

			if ($sendNotif == 'true'){
				$this->db->order_by('pin_id', 'desc');
				$this->db->limit(1);
				$this->db->where('pin_serial', $pin_serial);
				$get_lastPin = $this->db->get('master_pin')->row();
			
				sendNotifMessage($id, 'PIN & Serial' , 'Sistem telah mengirimkan PIN dan Serial Number untuk aktivasi, untuk detail di bawah:<br>
					NOMOR PIN : IWS'.$get_lastPin->pin_id.'<br>
					SERIAL : '.strtoupper( $pin_serial ).'', $get_lastPin->pin_id, 'pin');
			}
		
		}
		
	}

}

/* End of file  */
/* Location: ./application/models/ */