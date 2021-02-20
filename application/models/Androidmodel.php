<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Androidmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	function sendPushNotification($fcm_token = null, $message = 'Isi Pesan', $title = 'IWS UNITED', $id = null,$action = null) {  
     
    $url = "https://fcm.googleapis.com/fcm/send";  
    $server_key = "AAAACx1MOzk:APA91bF3D_A2FBjngFVaIJs9TbUVSPXie-ibM5z0daGXjkACsctOcylaexUiTLl4eehMaa8KPOrmKdWdsqUnBFgfdhcB1wxFD0yZJjpLdBmGU6ZfJzE0SL-u8JjQACLK3xR3V__EbZz4";          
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
 
    echo "<pre>";
    print_r ($notification);
    echo "</pre>";
    echo "<pre>";
  print_r (json_decode($result));
  echo "</pre>";
  
}

}

/* End of file  */
/* Location: ./application/models/ */