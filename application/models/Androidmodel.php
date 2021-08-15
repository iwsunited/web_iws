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
    // $this->db->where('karyawan_id', '2');
    // $karyawan = $this->db->get('master_karyawan')->row();
    // $token = 'esJX84t7TyO3QWsI_ehAVZ:APA91bGr3cXCLg3DAYU_SIW47bIk-erItdA9tD9tvl7tFfHFD05NLh7p9JFnBs6rM_N5CiN-R0kwrK2P646awm6-j4VtjJf5mjzPXOIK8NBcKVqwb6M4kYa01G_8J4yQF4YxlDE2NmjX';
    $token = 'dogjGQI3SkaCpfGrXFiqp4:APA91bGNyCgp0UQqKKIxEZBH4GxdvzXg248_MrwzYV8peM1tiuFu_G_RELnKGiK5uW4qAIwwG-ovSGmfSB0eUNgd5PtWeaJNVYIdj7-_orp30ZtJ7ajnKpkep9LEorqfJekNyoAwkQTV';
    $this->sendPushNotification($token, $pesans);
    echo 'suk';
  }

	function sendPushNotification($fcm_token = null, $message = 'Isi Pesan', $is_admin = 'false', $jenis_pesan = '') {  
     
    $url = "https://fcm.googleapis.com/fcm/send";   
    $server_key = 'AAAACx1MOzk:APA91bF3D_A2FBjngFVaIJs9TbUVSPXie-ibM5z0daGXjkACsctOcylaexUiTLl4eehMaa8KPOrmKdWdsqUnBFgfdhcB1wxFD0yZJjpLdBmGU6ZfJzE0SL-u8JjQACLK3xR3V__EbZz4';     
    $header = [
        'authorization: key='.$server_key,
        'content-type: application/json'
    ];    
    $data_id = random_int(10000, 99999);
 
    //data" yang dikirim di hp ada disini
    $notification = [
        'title' => 'IWS UNITED',
        'body' => $message,
        'id_notification' => $data_id,
        'jenis' => $jenis_pesan
    ];
 
    if ($is_admin == 'admin'){
      $fcm_token = '';
      $this->db->where('karyawan_token !=', '');
      $karyawan = $this->db->get('master_karyawan');
      foreach ($karyawan->result() as $data) {
        $fcmNotification = [
          "notification" => [
              "title" => 'IWS UNITED',
              "body" => $message,
              "click_action" => "FLUTTER_NOTIFICATION_CLICK"
          ],
          'to'        => $data->karyawan_token,
          'data' => $notification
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
      }
    }else{

      $fcmNotification = [
          "notification" => [
              "title" => 'IWS UNITED',
              "body" => $message,
              "click_action" => "FLUTTER_NOTIFICATION_CLICK"
          ],
          'to'        => $fcm_token,
          'data' => $notification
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

    }

    return $result;
  
  }

  function sendPushWeb($fcm_token = null, $message = 'Isi Pesan', $is_admin = 'false') {  
     
    $url = "https://fcm.googleapis.com/fcm/send";  
    $server_key = " AAAATYc0lpo:APA91bFMyWBwHQeUyCIStE4ogx5bmcWzCuPRZHABRiqIb5fO8bXuQkq_AGVh2iSLSg-l0JM2sbdTCGIBwOcrfP79jWub3j9OP2qo3ofjTtmB_7-8B9KwlmtEXix1hsQHclocENoWfNVj";          
    $header = [
      'authorization: key='.$server_key,
      'content-type: application/json'
    ];    
    $data_id = random_int(10000, 99999);
    
    //data" yang dikirim di hp ada disini
    $notification = [
      'title' => 'IWS UNITED',
      'body' => $message,
      'id_notification' => $data_id
    ];
 
    if ($is_admin == 'admin'){
      $fcm_token = '';
      $this->db->where('karyawan_tokenweb !=', '');
      $karyawan = $this->db->get('master_karyawan');
      foreach ($karyawan->result() as $data) {
        $fcmNotification = [
          'to'        => $data->karyawan_tokenweb,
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
      }
    }else{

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

    }
   
    

    // echo json_encode($result);
    return true;
  }

}

/* End of file  */
/* Location: ./application/models/ */