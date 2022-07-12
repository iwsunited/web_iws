<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Officemodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

  public function _curl($url='', $post='')
  {
    $header = ["Content-Type: application/x-www-form-urlencoded", "Authorization: Basic NGRiNzFkNTktNTI2Yi00YmEwLWE1YWItOGU0ZjRiNjdlM2Q2OjZhNmI2MGYwLWM2YjEtNGY5Zi1hMTc0LTcyNjc4YWE3YjdlMw=="];
    $ch = curl_init();
    // curl_setopt($ch, CURLOPT_URL, 'http://localhost/office/'.$url);
    curl_setopt($ch, CURLOPT_URL, 'https://office.iwsunited.net/'.$url);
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
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $return = curl_exec($ch);
    curl_close($ch);

    return json_decode($return);
  }

	public function jurnalBKM($idPembelian='',$mode='BKM', $admin_id = '1')
  {

    $this->db->join('master_payment', 'payment_id = sale_payment', 'left');
    $this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
    $this->db->join('master_member', 'member_id = secure_member_id', 'left');
    $sale = $this->db->get_where('master_sale', ['sale_id' => $idPembelian])->row();
    $payment = $sale->sale_payment;
    
    $id = '3';
    $kode = '101.2';
    $nama = 'KAS BESAR';

    $dataPost['adminID']      = $admin_id;
    $dataPost['cost_center']  = 'H1';
    $dataPost['type']         = $mode; // BKM / BKK
    $dataPost['tgl_trx']      = date('Y-m-d'); // tanggal di setujui admin;
    $dataPost['ket']          = 'Penjualan ID '.$sale->secure_username; //IWS member;
    $dataPost['diberikan_ke'] = $sale->member_nama; // diterima dari nama member;
    $dataPost['kodeatas']     = $id.'|'.$nama; // cek dulu member bayarnya lewat mana
    $dataPost['nominal']      = $sale->sale_totalbayar; //total Sale
    
    $no = 0;
    if ($mode == 'BKM'){
      $data_i[$no]['id'] = $id;
      $data_i[$no]['kode'] = $kode;
      $data_i[$no]['name'] = $nama;
      $data_i[$no]['ket'] = 'Kas';
      $data_i[$no]['debit'] = $sale->sale_totalbayar; // total sale;
      $data_i[$no]['kredit'] = 0;
      $no++;
    }
    foreach(json_decode($sale->sale_datapembelian) as $cart){
      $data_i[$no]['id'] = '90';
      $data_i[$no]['kode'] = '601';
      $data_i[$no]['name'] = 'PENJUALAN';
      $data_i[$no]['ket'] = $cart->name.''.(($cart->qty > 1)? ' - '.$cart->qty : '');
      $data_i[$no]['debit'] = 0;
      $data_i[$no]['kredit'] = $cart->price;
      $no++;
    }
    if ($sale->sale_pengiriman == 'kirim'){
      $kurir = json_decode($sale->sale_datapengiriman);
      $data_i[$no]['id'] = '100';
      $data_i[$no]['kode'] = '602.2';
      $data_i[$no]['name'] = 'Ongkos Kirim';
      $data_i[$no]['ket'] = $kurir->kirim_kurir.' - '.$kurir->kirim_service;
      $data_i[$no]['debit'] = 0;
      $data_i[$no]['kredit'] = $sale->sale_ongkir;
    }
    $dataPost['theTables'] = json_encode($data_i);
    // if ($_SERVER['HTTP_HOST'] != 'localhost'){
      $the = $this->_curl('admindata/keuangan/insertjurnalkasbank/', $dataPost);
    // }
    return $the;
  }

  public function jurnalBKK($bonus_sponsor='', $bonus_pasangan="", $bonus_ro='')
  {

    $id = '3';
    $kode = '101.2';
    $nama = 'KAS BESAR';
  
    $listuser = array();
    $total = 0;
    $no = 0;
    $admin_id = (userid() != '')? userid() : '1';
    if ($bonus_sponsor != ''){
      $sponsor = json_decode($bonus_sponsor);
      $listuser[] = $sponsor->username;
      $total += $sponsor->nominal;

      $dataPost['adminID']      = $admin_id;
      $dataPost['cost_center']  = 'H1';
      $dataPost['type']         = 'BKK';
      $dataPost['tgl_trx']      = date('Y-m-d');;
      $dataPost['ket']          = 'Potongan Penjualan ';
      $dataPost['diberikan_ke'] = implode(',', $listuser); // diterima dari nama member;
      $dataPost['kodeatas']     = $id.'|'.$nama; // cek dulu member bayarnya lewat mana
      $dataPost['nominal']      = $total; //total Sale
      
      $data_i[$no]['id'] = '24';
      $data_i[$no]['kode'] = '106.2';
      $data_i[$no]['name'] = 'POTONGAN PENJUALAN';
      $data_i[$no]['ket'] = 'SPONSOR '.$sponsor->username;
      $data_i[$no]['debit'] = $sponsor->nominal;
      $data_i[$no]['kredit'] = 0;
      $no++;
    }
    if ($bonus_pasangan != ''){
      foreach (json_decode($bonus_pasangan) as $data_user) {
        $listuser[] = $data_user->username;
        $total += $data_user->nominal;
      }
    }
    if ($bonus_pasangan != ''){
      foreach(json_decode($bonus_pasangan) as $pasangan){
        $data_i[$no]['id'] = '24';
        $data_i[$no]['kode'] = '106.2';
        $data_i[$no]['name'] = 'POTONGAN PENJUALAN';
        $data_i[$no]['ket'] = 'PASANGAN '.$pasangan->username;
        $data_i[$no]['debit'] = $pasangan->nominal; // Nominal bonus pasangan
        $data_i[$no]['kredit'] = 0;
        $no++;
      }
    }
    if ($bonus_ro != ''){
      $ro = json_decode($bonus_ro);
      $data_i[$no]['id'] = '24';
      $data_i[$no]['kode'] = '106.2';
      $data_i[$no]['name'] = 'POTONGAN PENJUALAN';
      $data_i[$no]['ket'] = 'REPEAT ORDER '.$ro->username;
      $data_i[$no]['debit'] = $ro->nominal; // Nominal bonus pasangan
      $data_i[$no]['kredit'] = 0;
      $no++; 
    }
    // Untuk BKK
    $data_i[$no]['id'] = $id;
    $data_i[$no]['kode'] = $kode;
    $data_i[$no]['name'] = $nama;
    $data_i[$no]['ket'] = 'Potongan Penjualan';
    $data_i[$no]['debit'] = 0;
    $data_i[$no]['kredit'] = $total; // ini ada isinya

    $dataPost['theTables'] = json_encode($data_i);
    // if ($_SERVER['HTTP_HOST'] != 'localhost'){
      $the = $this->_curl('admindata/keuangan/insertjurnalkasbank/', $dataPost);
    // }
    return true;
  }

  public function jurnalBKKTotal($total_bonus='')
  {
    $id = '3';
    $kode = '101.2';
    $nama = 'KAS BESAR';
  
    $listuser = array();
    $total = 0;

    $admin_id = (userid() != '')? userid() : '1';
    $bonus = json_decode($total_bonus);
    $listuser[] = $bonus->username;
    $total += $bonus->nominal;

    $dataPost['adminID']      = $admin_id;
    $dataPost['cost_center']  = 'H1';
    $dataPost['type']         = 'BKK';
    $dataPost['tgl_trx']      = date('Y-m-d');;
    $dataPost['ket']          = 'Potongan Penjualan';
    $dataPost['diberikan_ke'] = implode(',', $listuser); 
    $dataPost['kodeatas']     = $id.'|'.$nama; 
    $dataPost['nominal']      = $total; 
    
    $no = 0;
    if ($total_bonus != ''){
      $data_i[$no]['id'] = '24';
      $data_i[$no]['kode'] = '106.2';
      $data_i[$no]['name'] = 'POTONGAN PENJUALAN';
      $data_i[$no]['ket'] = 'TOTAL BONUS '.$bonus->username;
      $data_i[$no]['debit'] = $bonus->nominal;
      $data_i[$no]['kredit'] = 0;
      $no++;
    }
    // Untuk BKK
    $data_i[$no]['id'] = $id;
    $data_i[$no]['kode'] = $kode;
    $data_i[$no]['name'] = $nama;
    $data_i[$no]['ket'] = 'Potongan Penjualan';
    $data_i[$no]['debit'] = 0;
    $data_i[$no]['kredit'] = $total; // ini ada isinya

    $dataPost['theTables'] = json_encode($data_i);

    $dataPost['into_table']      = 'office_only';
    // if ($_SERVER['HTTP_HOST'] != 'localhost'){
      $the = $this->_curl('admindata/keuangan/insertjurnalkasbank/', $dataPost);
    // }
    return true;
  }

}

/* End of file  */
/* Location: ./application/models/ */