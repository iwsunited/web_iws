<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatmodel extends CI_Model {

	public $variable;
	public $url = 'https://iws-web-2179b-default-rtdb.firebaseio.com/chat/';

	public function __construct()
	{
		parent::__construct();
		
	}

	public function user_post_firebase($value='')
	{
		$chat = [
      'date'        => date('Y-m-d H:i:s'),
      'from'				=> 'user',
      'text' 				=> post('text')
    ]; 
 		$url = $this->url.secureid().'-'.post('tiket_id').'.json';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($chat));
 
    $result = curl_exec($ch);    
    curl_close($ch);

    return true;
	}

	public function check_new_message($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$this->db->where('chat_tiketid', post('detail_id'));
  		$get = $this->db->get('master_chat');
			$return['count'] = $get->num_rows();
		}
	
		return $return;
	}

	public function open_tiket($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Tiket Terbentuk';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('topik', 'Topik', 'trim|required');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		if ($return['status']){
			$no_tiket = option('tiket_no');
			option_update('tiket_no', $no_tiket+1);

			$insert['tiket_topik'] = post('topik');
			$insert['tiket_judul'] = post('judul');
			$insert['tiket_no'] = 'GA-'.$no_tiket;
			$insert['tiket_status'] = 'open';
			$insert['tiket_userid'] = secureid();
			$this->db->insert('master_tiket', $insert);
			$return['type'] = 'success';
			$nomer = $this->db->insert_id();
			$return['id'] = $this->db->insert_id();
			$username = userdata()->secure_username;
			$text = 'User '.$username.' Membuat tiket baru dengan judul : "'.post('judul').'"';
			$this->smsmodel->send_wa(option('wa_server'),'User *'.$username.'* Membuat tiket baru, LINK : '.base_url('adminpage/tiketadmin?todo=show_detail&detail_id='.$nomer));
			makeNotif($text,'1','2','adminpage/tiketadmin'); // Notif Ke admin
			$this->androidmodel->sendPushNotif($text);
			$this->androidmodel->sendPushWeb('token_admin', $text);
			
		}
	
		return $return;
	}

	public function cek_member($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Member tidak ditemukan';
	
		$this->db->where('secure_username', 'IWS'.post('member'));
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$cek = $this->db->get('master_secure');

		if ($cek->num_rows() == 0){
			$return['status'] = false;
		}

		if ($return['status']){
			$member = $cek->row();

			$return['nama'] = $member->member_nama;
			$return['id'] = $member->secure_id;
			$return['type'] = 'success';
			$return['message'] = '';
		}
	
		return $return;
	}

	public function makeTiket($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Tiket Terbentuk';
	
		$this->form_validation->set_rules('topik', 'Topik', 'trim|required');

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		if ($return['status']){
			$no_tiket = option('tiket_no');
			option_update('tiket_no', $no_tiket+1);

			$insert['tiket_topik'] = post('topik');
			$insert['tiket_judul'] = post('judul');
			$insert['tiket_no'] = 'GA-'.$no_tiket;
			$insert['tiket_status'] = 'open';
			$insert['tiket_userid'] = post('id');
			$insert['tiket_creator'] = userid(); // ID admin
			$this->db->insert('master_tiket', $insert);
			$return['type'] = 'success';
			$nomer = $this->db->insert_id();
			$return['id'] = $this->db->insert_id();
			$theMember = userdata(['secure_id' => post('id')]);
			$text = 'Hallo, '.$theMember->member_nama.' - '.$theMember->secure_username.' Admin Membuat tiket baru dengan judul : "'.post('judul').'", LINK : '.base_url('page/tiket?todo=show_detail&detail_id='.$nomer);
			$this->smsmodel->send_wa($theMember->member_wa, $text);
			$return['message'] = 'Tiket Terbentuk : ';
		}
	
		return $return;
	}

	public function send_message($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$return['type'] = 'success';
			$object['chat_from'] = ($this->session->userdata('type') == 'member')? 'member' : $this->session->userdata('member_id');
			$object['chat_tiketid'] = post('tiket_id');
			$object['chat_text'] = post('message');
			$this->db->insert('master_chat', $object);
		}
	
		return $return;
	}

	public function close($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$update['tiket_status'] = 'close';
			$update['tiket_close_date'] = date('Y-m-d H:i:s');
			$this->db->where('tiket_id', post('tiket_id'));
			$this->db->update('master_tiket', $update);
			$return['type'] = 'success';
			$return['message'] = 'Tiket Closed, Terima Kasih';
		}
	
		return $return;
	}

}

/* End of file  */
/* Location: ./application/models/ */
