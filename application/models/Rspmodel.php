<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Rspmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		
	}

	public function add_item()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$produk = '';

		$userdata = userdata();

		// cek apakah ada pembelian barang rsp
		$isi_cart = $this->cart->contents();
	  foreach ($isi_cart as $key) {
	    if ($key['type'] != 'rsp'){
	      $return['status'] = false;
				$return['message'] = 'Anda tidak dapat melakukan pembelian ini. Mohon kosongkan keranjang belanja Anda terlebih dahulu. 1 Keranjang belanja untuk 1 Model pembelian';
	    } 
	  }

		if ($userdata->bv_amount < 1000){
			$return['status'] = false;
			$return['message'] = 'Silahkan lalukan aktivasi keanggotaan Anda dengan membeli produk aktivasi di shop';
		}

		$getProduk = $this->db->get_where('master_produkrsp', ['produkrsp_id' => get('id')]);
		if ($getProduk->num_rows() == 0){
			$return['status'] = false;
			$return['message'] = 'Produk Tidak ditemukan';
		}else{
			$produk = $getProduk->row();
			$getStock = $produk->produkrsp_stock;
	    
	    if ($getStock < get('qty')){
	    	$return['status'] = false;
				$return['message'] = 'Maaf Stock limit';
	    }
	    if ($produk->produkrsp_maxbuy != '0'){
				foreach ($this->cart->contents() as $items){
					if ($items['id'] == $produk->produkrsp_id.get('qty')){
						if ($items['qty'] >= $produk->produkrsp_maxbuy){
							$return['status'] = false;
							$return['message'] = 'Maximal pembelian hanya '.$produk->produkrsp_maxbuy;
						}
					}
				}
			}
		}

		if ($return['status']){
			$i=0;
			$pdet = array();
			$cdet = array();
			foreach(json_decode($produk->produkrsp_price) as $pricedetail){
				if ($pricedetail->qty == get('qty')){
					$pdet = $pricedetail;
					$cdet = json_decode($produk->produkrsp_bonus)[$i];
					break;
				}else{
					$i++;
				}
			}

			$image = json_decode($produk->produkrsp_img)[0];
			
			$data = array(
        'id'      			=> $produk->produkrsp_id.''.$pdet->qty,
        'produkid'      => $produk->produkrsp_id,
        'produkqty'     => $pdet->qty,
        'qty'     			=> 1,
        'price'   			=> $pdet->price,
        'rsp_price'			=> $pdet->rsp,
        'name'    			=> $produk->produkrsp_name.' - '.get('qty').' Pcs',
        'type'      		=> 'rsp',
        'options'				=> ['image' => $image],
        'diskon' 				=> $pdet->discount, 
        'weight' 				=> $pdet->weight,
        'cashback_per'	=> $cdet->cashback,
        'cashback_rsp'	=> $cdet->rsp,
        'cashback_spo'	=> $cdet->sponsor,
        'stock'					=> $produk->produkrsp_stock,
        'maxbuy'				=> '1',
        'bv'						=> $pdet->bv,
        'shipping'      => 'jne:pos',
			);

			$return['type'] = 'success';
			$return['message'] = 'Produk ditambahkan ke keranjang';
			$this->cart->insert($data);
		}

		return $return;
	}

	public function add_rsp($secureid='',$amount='')
	{
		$this->db->where('bv_userid', $secureid);
		$rsp = $this->db->get('master_bv')->row();

		$upd['bv_rsp'] = $rsp->bv_rsp + $amount;
		$this->db->where('bv_id', $rsp->bv_id);
		$this->db->update('master_bv', $upd);
	}

}

/* End of file  */
/* Location: ./application/models/ */