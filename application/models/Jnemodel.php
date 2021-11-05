<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Jnemodel extends CI_Model {

	public $username = 'IWS';
	public $api_key = '50dc73091f886a66046a9e86c7cde56e';
	public $FROM = 'KDR10000';
	public $BRANCH = 'KDR000';
	public $URL = 'http://apiv2.jne.co.id:10101/tracing/api/';

	public function __construct()
	{
		parent::__construct();
		
	}

	function post2($endpoint='', $params='') {
    $curl = curl_init();
    $header[] = "Content-Type: application/x-www-form-urlencoded";
    $query = http_build_query($params);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
    curl_setopt($curl, CURLOPT_URL, $this->URL . "/" . $endpoint);
    curl_setopt($curl, CURLOPT_POST, TRUE);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $query);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    $request = curl_exec($curl);
    echo "<pre>";
    print_r ($request);
    echo "</pre>";
    $return = ($request === FALSE) ? curl_error($curl) : $request;
    curl_close($curl);

    return json_decode($return);
  }

  public function post($endpoint='', $params='')
  {
    $ch = curl_init();
    $header[] = "Content-Type: application/x-www-form-urlencoded";
    $query = http_build_query($params);
    curl_setopt($ch, CURLOPT_URL, $this->URL.'/'.$endpoint);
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
    curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $return = curl_exec($ch);
    curl_close($ch);

    return json_decode($return);
  }

  public function getCode($subdis='')
  {
    $this->db->join('master_city', 'subdistrict_cityid = city_id', 'left');
    $this->db->where('subdistrict_id', $subdis);
    $get = $this->db->get('master_subdistrict')->row();
    return $get->city_jnecode;
  }


  public function cek_ongkir($kode='MXG10000', $berat = '1')
  {
    $tujuan = $this->getCode($kode);
  	$params['username'] = $this->username;
  	$params['api_key'] = $this->api_key;
  	$params['from'] = $this->FROM;
  	$params['thru'] = $tujuan;
  	$params['weight'] = ($berat/1000);
  	$out = $this->post('pricedev', $params);
  	foreach ($out->price as $data) {
  		if (($data->service_display == 'OKE') || ($data->service_display == 'REG')|| ($data->service_display == 'YES')){
  			$output[$data->service_display] = $data;
  		}
  	}
  	return json_encode($output);
  }

  public function lacak($resi = '')
  {
  	$params['username'] = $this->username;
  	$params['api_key'] = $this->api_key;
  	$output = $this->post('list/v1/cnote/'.$resi, $params);
  	return $output;
    
  }

  public function get_destination($kode='')
  {
  	$exp = explode('-',$kode);
  	$this->db->where('city_id', $exp[0]);
  	$get = $this->db->get('master_city')->row();
  	$destination['code'] = $get->city_jnecode;
  	$destination['name'] = $get->city_name;
  	$destination['zip'] = $get->city_postalcode;
  	return $destination;
  }

  public function create_resi($sale_id = '1')
  {
  	$this->db->where('sale_id', $sale_id);
  	$sale = $this->db->get('master_sale')->row();
  	$weight = 0;
  	$qty = 0;
  	foreach (json_decode($sale->sale_datapembelian) as $items => $data_item){
			$weight += $data_item->weight * $data_item->qty;
			$qty += $data_item->qty;
			if (isset($data_item->promo)){
        if ($data_item->promo == 'BUY1GET1'){
        	$weight += $data_item->weight * $data_item->qty;
        	$qty += $data_item->qty;
        }
      }
		}
		$weight = $weight / 1000;
		$sale_datamember = json_decode($sale->sale_datamember);
		$sale_datapengiriman = json_decode($sale->sale_datapengiriman);
    if ($sale->sale_realkurir != ''){
      if (strtolower(json_decode($sale->sale_realkurir)->kirim_kurir) == 'jne'){
        $sale_datapengiriman = json_decode($sale->sale_realkurir);
      }
    }
  	$destination = $this->get_destination($sale_datamember->member_kota);

  	$params['username'] = $this->username;
  	$params['api_key'] = $this->api_key;
  	$params['OLSHOP_BRANCH'] = $this->BRANCH;
  	$params['OLSHOP_CUST'] = '10931300';
  	$params['OLSHOP_ORDERID'] = explode('shop-',$sale->sale_orderid)[1];
  	$params['OLSHOP_SHIPPER_NAME'] = 'IWS UNITED';
  	$params['OLSHOP_SHIPPER_ADDR1'] = 'JALAN TAMBANGAN NO.11';
  	$params['OLSHOP_SHIPPER_ADDR2'] = 'IWS UNITED';
  	$params['OLSHOP_SHIPPER_CITY'] = 'KEDIRI';
  	$params['OLSHOP_SHIPPER_ZIP'] = '64171';
  	$params['OLSHOP_SHIPPER_PHONE'] = '08334096660';
  	$params['OLSHOP_RECEIVER_NAME'] = $sale_datamember->member_name;
  	$params['OLSHOP_RECEIVER_ADDR1'] = str_replace(array("\n", "\r"), '', $sale_datamember->member_alamat);
    $params['OLSHOP_RECEIVER_ADDR2'] = str_replace(array("\n", "\r"), '', $sale->sale_notes);
  	$params['OLSHOP_RECEIVER_CITY'] = $destination['name'];
  	$params['OLSHOP_RECEIVER_ZIP'] = $destination['zip'];
  	$params['OLSHOP_RECEIVER_PHONE'] = '0'.$sale_datamember->member_telf;
  	$params['OLSHOP_QTY'] = '2';
    $params['OLSHOP_INST'] = 'TEST';
  	$params['OLSHOP_WEIGHT'] = $weight;
  	$params['OLSHOP_GOODSDESC'] = 'IWS UNITED';
  	$params['OLSHOP_GOODSVALUE'] = $sale->sale_price;
  	$params['OLSHOP_GOODSTYPE'] = '1';
  	$params['OLSHOP_INS_FLAG'] = 'N';
  	$params['OLSHOP_ORIG'] = $this->FROM;
  	$params['OLSHOP_DEST'] = $destination['code'];
  	$params['OLSHOP_SERVICE'] = $sale_datapengiriman->kirim_service;
  	$params['OLSHOP_COD_FLAG'] = 'N';
  	$params['OLSHOP_COD_AMOUNT'] = '0';
  	$out = $this->post('generatecnote', $params);
    $resi['status_resi'] = false;
    $resi['resi_data'] = $out;
    $resi['resi_payload'] = $params;
    if (isset($out->detail)){
      foreach ($out->detail as $output){
        if (isset($output->cnote_no)){
          $resi['status_resi'] = true;
          $resi['sale_resi'] = $output->cnote_no;
          $resi['sale_statuskurir'] = 'on_transit';
        }else{
          $resi['status_resi'] = false;
        }
      }
    }

  	return json_encode($resi);
  }

  public function create_resi22($sale_id = '1')
  {
    $this->db->where('sale_id', $sale_id);
    $sale = $this->db->get('master_sale')->row();
    $weight = 0;
    $qty = 0;
    foreach (json_decode($sale->sale_datapembelian) as $items => $data_item){
      $weight += $data_item->weight * $data_item->qty;
      $qty += $data_item->qty;
      if (isset($data_item->promo)){
        if ($data_item->promo == 'BUY1GET1'){
          $weight += $data_item->weight * $data_item->qty;
          $qty += $data_item->qty;
        }
      }
    }
    $weight = $weight / 1000;
    $sale_datamember = json_decode($sale->sale_datamember);
    $sale_datapengiriman = json_decode($sale->sale_datapengiriman);
    if ($sale->sale_realkurir != ''){
      if (strtolower(json_decode($sale->sale_realkurir)->kirim_kurir) == 'jne'){
        $sale_datapengiriman = json_decode($sale->sale_realkurir);
      }
    }
    $destination = $this->get_destination($sale_datamember->member_kota);

    $params['username'] = $this->username;
    $params['api_key'] = $this->api_key;
    $params['OLSHOP_BRANCH'] = $this->BRANCH;
    $params['OLSHOP_CUST'] = '10931300';
    $params['OLSHOP_ORDERID'] = explode('shop-',$sale->sale_orderid)[1];
    $params['OLSHOP_SHIPPER_NAME'] = 'IWS UNITED';
    $params['OLSHOP_SHIPPER_ADDR1'] = 'JALAN TAMBANGAN NO.11';
    $params['OLSHOP_SHIPPER_ADDR2'] = 'IWS UNITED';
    $params['OLSHOP_SHIPPER_CITY'] = 'KEDIRI';
    $params['OLSHOP_SHIPPER_ZIP'] = '64171';
    $params['OLSHOP_SHIPPER_PHONE'] = '08334096660';
    $params['OLSHOP_RECEIVER_NAME'] = $sale_datamember->member_name;
    $params['OLSHOP_RECEIVER_ADDR1'] = str_replace(array("\n", "\r"), '', $sale_datamember->member_alamat);
    $params['OLSHOP_RECEIVER_ADDR2'] = str_replace(array("\n", "\r"), '', $sale->sale_notes);
    $params['OLSHOP_RECEIVER_CITY'] = $destination['name'];
    $params['OLSHOP_RECEIVER_ZIP'] = $destination['zip'];
    $params['OLSHOP_RECEIVER_PHONE'] = '0'.$sale_datamember->member_telf;
    $params['OLSHOP_QTY'] = '2';
    $params['OLSHOP_INST'] = 'TEST';
    $params['OLSHOP_WEIGHT'] = $weight;
    $params['OLSHOP_GOODSDESC'] = 'IWS UNITED';
    $params['OLSHOP_GOODSVALUE'] = $sale->sale_price;
    $params['OLSHOP_GOODSTYPE'] = '1';
    $params['OLSHOP_INS_FLAG'] = 'N';
    $params['OLSHOP_ORIG'] = $this->FROM;
    $params['OLSHOP_DEST'] = $destination['code'];
    $params['OLSHOP_SERVICE'] = $sale_datapengiriman->kirim_service;
    $params['OLSHOP_COD_FLAG'] = 'N';
    $params['OLSHOP_COD_AMOUNT'] = '0';
    $out = $this->post('generatecnote', $params);
    $resi['status_resi'] = false;
    $resi['resi_data'] = $out;
    $resi['resi_payload'] = $params;
    if (isset($out->detail)){
      foreach ($out->detail as $output){
        if (isset($output->cnote_no)){
          $resi['status_resi'] = true;
          $resi['sale_resi'] = $output->cnote_no;
          $resi['sale_statuskurir'] = 'on_transit';
        }else{
          $resi['status_resi'] = false;
        }
      }
    }

    echo "<pre>";
    print_r ($params);
    echo "</pre>";
    echo "<pre>";
    print_r ($out);
    echo "</pre>";
  }

}

/* End of file  */
/* Location: ./application/models/ */