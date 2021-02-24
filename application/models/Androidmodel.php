<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Androidmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

  public function sendPushNotif($pesan='Isi Pesan')
  {
    $pesans = (get('pesan') != '')? get('pesan') : $pesan;
    $this->db->where('karyawan_id', '2');
    $karyawan = $this->db->get('master_karyawan')->row();
    $token = $karyawan->karyawan_token;
    $this->sendPushNotification($token, $pesans);
  }

	function sendPushNotification($fcm_token = null, $message = 'Isi Pesan', $title = 'IWS UNITED', $id = null,$action = null) {  
     
    $url = "https://fcm.googleapis.com/fcm/send";  
    $server_key = " AAAATYc0lpo:APA91bFMyWBwHQeUyCIStE4ogx5bmcWzCuPRZHABRiqIb5fO8bXuQkq_AGVh2iSLSg-l0JM2sbdTCGIBwOcrfP79jWub3j9OP2qo3ofjTtmB_7-8B9KwlmtEXix1hsQHclocENoWfNVj";          
    $header = [
        'authorization: key='.$server_key,
        'content-type: application/json'
    ];    
    $data_id = random_int(10000, 99999);
 
  //data" yang dikirim di hp ada disini
    $notification = [
        'title' => $title,
        'body' => $message,
        'id_notification' => $data_id
    ];
 
    $fcmNotification = [
        'to'        => $fcm_token,
        'notification' => $notification
    ];
 
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
 
    $result = curl_exec($ch);    
    curl_close($ch);

    return true;
  
}

}

/* End of file  */
/* Location: ./application/models/ */