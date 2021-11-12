<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mainmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function cek_produk($value='0',$value2='1000')
	{
		$this->db->where('member_id >', $value);
		$this->db->where('member_id <', $value2);
		$this->db->where('member_produk >','0');
		$this->db->select('member_id,member_produk');
		$get = $this->db->get('master_member');
		foreach ($get->result() as $data) {
			$object['secure_produk'] = $data->member_produk;
			$this->db->where('secure_member_id', $data->member_id);
			$this->db->update('master_secure', $object);
		}
	}

	public function checkPengirimanProduk()
	{
		$this->db->where('sale_pengiriman', 'kirim');
		$this->db->where('sale_statuskurir', 'on_transit');
		$cek = $this->db->get('master_sale');
		foreach ($cek->result() as $data) {
			if ($data->sale_datekirim != ''){
				echo $tgl = date('Y-m-d', strtotime('+7 Day', strtotime($data->sale_datekirim)));
				if ( $tgl < date('Y-m-d')  ){
					$upd['sale_statuskurir'] = 'sukses';
					$this->db->where('sale_id', $data->sale_id);
					$this->db->update('master_sale', $upd);
					if ($data->sale_type == 'Aktivasi'){
						foreach (json_decode($data->sale_datapembelian) as $item) {
							$update_member['secure_produk'] = $item->id;	
							$this->db->where('secure_id', $data->sale_secureid);
							$this->db->update('master_secure', $update_member);
						}
					}
				}
			}else{
				$tgl = date('Y-m-d', strtotime('+10 Day', strtotime($data->sale_datesuccess)));
				if ( $tgl < date('Y-m-d')  ){
					$upd['sale_statuskurir'] = 'sukses';
					$this->db->where('sale_id', $data->sale_id);
					$this->db->update('master_sale', $upd);
					if ($data->sale_type == 'Aktivasi'){
						foreach (json_decode($data->sale_datapembelian) as $item) {
							$update_member['secure_produk'] = $item->id;	
							$this->db->where('secure_id', $data->sale_secureid);
							$this->db->update('master_secure', $update_member);
						}
					}
				}
			}
		}
		
	}

	public function checkRegisterJaringan($value='')
	{
		$this->db->where('register_end <', date('Y-m-d H:i:s'));
		$cek = $this->db->get('master_register');
		if ($cek->num_rows() > 0){
			foreach ($cek->result() as $data) {
				// cek pin apakah sudah aktif
				$this->db->where('pin_upline', $data->register_upline);
				$this->db->where('pin_posisi', $data->register_posisi);
				$pins = $this->db->get('master_pin');
				if ($pins->num_rows() > 0){ 
					$pin = $pins->row();
					if ($pin->pin_status != 'aktif'){
						$insert_his['register_idpembayaran'] = $data->register_idpembayaran;
						$insert_his['register_statuspembayaran'] = $data->register_statuspembayaran;
						$insert_his['register_secureid'] = $data->register_secureid;
						$insert_his['register_upline'] = $data->register_upline;
						$insert_his['register_posisi'] = $data->register_posisi;
						$insert_his['register_price'] = $data->register_price;
						$insert_his['register_datepembayaran'] = $data->register_datepembayaran;
						$insert_his['register_va'] = $data->register_va;
						$insert_his['register_created'] = $data->register_created;
						$insert_his['register_end'] = $data->register_end;
						$insert_his['register_updated'] = $data->register_updated;
						$this->db->insert('master_register_histori', $insert_his);
						
						//Hapus data Register dan PIN
						$cek = $this->db->get_where('master_secure', ['secure_posisi' => $data->register_posisi, 'secure_upline' => $data->register_upline,'secure_serial' => 'no_serial']);
						if ($cek->num_rows > 0){
							$data_secure = $cek->row();
							$this->db->where('member_id', $data_secure->secure_member_id);
							$this->db->delete('master_member');

							$this->db->where('bv_userid', $data_secure->secure_member_id);
							$this->db->delete('master_bv');
						}
						$this->db->where(['secure_posisi' => $data->register_posisi, 'secure_upline' => $data->register_upline,'secure_serial' => 'no_serial']);
						$this->db->delete('master_secure');

						$this->db->where('pin_id', $pin->pin_id);
						
						$this->db->delete('master_pin');
						$this->db->where('register_id', $data->register_id);
						$this->db->delete('master_register');
					}
				}
			}
		}
	}

	function send_email($emailto='asd', $subject_email='Forget Password Code', $message='asd') {
    $config = [
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'protocol'  => 'smtp',
        'smtp_host' => 'smtp-relay.sendinblue.com',
        'smtp_user' => 'indo.wijaya.adm@gmail.com',  // Email gmail
        'smtp_pass'   => 'xWkOBqhFyEUS1z0s',  // Password gmail
        'smtp_crypto' => 'tls',
        'smtp_port'   => 587,
        'crlf'    => "\r\n",
        'newline' => "\r\n"
    ];

    $this->load->library('email', $config); 
    $this->email->from('indo.wijaya.adm@gmail.com', 'IWS UNITED');

    $this->email->to($emailto); 
    $this->email->subject(''.CNF_APPNAME.' - '.$subject_email); 
    
    $this->email->message($message);

		
		if ($this->email->send()) {
			return true;
		} else {
			return false;
		}
	
	}

}

/* End of file  */
/* Location: ./application/models/ */
