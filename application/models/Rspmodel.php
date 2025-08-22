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
        'point'					=> $cdet->point,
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

	public function add_point($secureid='', $posisi='1', $point='0')
	{
		// tambahkan point untuk diri sendiri sesuai tingkat reward
		// cek dia sudah ada claim belum
		$this->db->order_by('pointrewardclaim_id', 'desc');
		$this->db->where('pointrewardclaim_secureid', $secureid);
		$this->db->where('pointrewardclaim_status', 'ongoing');
		$cek = $this->db->get('master_pointrewardclaim');
		if ($cek->num_rows() == 0){
			$insertpointrewardclaim['pointrewardclaim_rewardlist'] = '1';
			$insertpointrewardclaim['pointrewardclaim_secureid'] = $secureid;
			$insertpointrewardclaim['pointrewardclaim_status'] = 'ongoing';
			$insertpointrewardclaim['pointrewardclaim_point'] = $point;
			$this->db->insert('master_pointrewardclaim', $insertpointrewardclaim);
		}else{
			$data_pointrewardclaim = $cek->row();
			$newpoint = $point + $data_pointrewardclaim->pointrewardclaim_point;
			$updatepointrewardclaim['pointrewardclaim_point'] = $newpoint;
			$this->db->where('pointrewardclaim_id', $data_pointrewardclaim->pointrewardclaim_id);
			$this->db->update('master_pointrewardclaim', $updatepointrewardclaim);
		}

		// berikan point ke upline yang sudah RO
		$this->load->model('jaringanmodel');
		$i=0;
		foreach($this->jaringanmodel->get_upline_keatas($secureid) as $jaringan){
			if ($secureid != $jaringan->secure_id){ //biar ID 1 tidak dapat point jaringan
				$this->db->order_by('pointrewardclaim_id', 'desc');
				$this->db->where('pointrewardclaim_secureid', $jaringan->secure_id);
				$cek_upline = $this->db->get('master_pointrewardclaim');
				if ($cek_upline->num_rows() > 0){
					if ($cek_upline->row()->pointrewardclaim_point > 0){
						$this->db->where('pointreward_secureid', $jaringan->secure_id);
						$cek_pointreward = $this->db->get('master_pointreward');

						//insert ke histori untuk jaga2 apabila tidak di insert oleh system
						$pcc = 'left';
						if ($posisi == '2' ){
							$pcc = 'right';
						}
						$insertpointrewardhistori['pointrewardhistori_secureid'] = $jaringan->secure_id;
						if ($posisi == '1'){
							$insertpointrewardhistori['pointrewardhistori_left'] = $point;
							$insertpointrewardhistori['pointrewardhistori_right'] = '0';
						}else if ($posisi == '2'){
							$insertpointrewardhistori['pointrewardhistori_left'] = '0';
							$insertpointrewardhistori['pointrewardhistori_right'] = $point;
						}
						$insertpointrewardhistori['pointrewardhistori_detail'] = 'DARI PEMBELIAN SECUREID '.$secureid;
						$this->db->insert('master_pointrewardhistori', $insertpointrewardhistori);
						if ($cek_pointreward->num_rows() == 0){
							// Untuk Data Baru
							$insertpointreward['pointreward_secureid'] = $jaringan->secure_id;
							if ($posisi == '1'){
								$insertpointreward['pointreward_left'] = $point;
								$insertpointreward['pointreward_right'] = '0';
							}else if ($posisi == '2'){
								$insertpointreward['pointreward_left'] = '0';
								$insertpointreward['pointreward_right'] = $point;
							}
							$this->db->insert('master_pointreward', $insertpointreward);
						}else{
							// Kalau sudah data reward sebelumnya
							$data_pointreward = $cek_pointreward->row_array();
							$pointbaru = 0;
							$pointbaru = $point + $data_pointreward['pointreward_'.$pcc];
							if ($posisi == '1'){
								$updatepointreward['pointreward_left'] = $pointbaru;
								$updatepointreward['pointreward_right'] = $data_pointreward['pointreward_right'];
							}else if ($posisi == '2'){
								$updatepointreward['pointreward_left'] = $data_pointreward['pointreward_left'];
								$updatepointreward['pointreward_right'] = $pointbaru;
							}
							$this->db->where('pointreward_secureid', $jaringan->secure_id);
							$this->db->update('master_pointreward', $updatepointreward);
						}

						// update posisi untuk menentukan posisi upline di list berikutnya
						$posisi = $jaringan->secure_posisi;
					}
				}
			}
			$i++;
		}

		$this->cek_reward_list();
	}

	public function cek_reward_list()
	{
		$this->db->join('master_rewardlist', 'rewardlist_id = pointrewardclaim_rewardlist', 'left');
		$this->db->join('master_pointreward', 'pointreward_secureid = pointrewardclaim_secureid', 'left');
		$this->db->where('pointrewardclaim_status', 'ongoing');
		$ok = $this->db->get('master_pointrewardclaim');
		
		foreach ($ok->result() as $data) {
			$term = $data->rewardlist_term;
			if (($data->pointreward_left >= $term ) && ($data->pointreward_right >= $term )){
				// Proses Reward Member
				$update['pointrewardclaim_status'] = 'proses';
				$this->db->where('pointrewardclaim_id', $data->pointrewardclaim_id);
				$this->db->update('master_pointrewardclaim', $update);

				// kosongkan kembali pointreward dan buat pointreward baru dengan jenjang selanjutnya
				$insertpointrewardclaim['pointrewardclaim_rewardlist'] = $data->pointrewardclaim_rewardlist+1;
				$insertpointrewardclaim['pointrewardclaim_secureid'] = $data->pointrewardclaim_secureid;
				$insertpointrewardclaim['pointrewardclaim_status'] = 'ongoing';
				$insertpointrewardclaim['pointrewardclaim_point'] = '0';
				$this->db->insert('master_pointrewardclaim', $insertpointrewardclaim);

				$ksongpoint['pointreward_left'] = $data->pointreward_left - $term;
				$ksongpoint['pointreward_right'] = $data->pointreward_right - $term;
				$this->db->where('pointreward_secureid', $data->pointrewardclaim_secureid);
				$this->db->update('master_pointreward', $ksongpoint);
			}
		}
	}

}

/* End of file  */
/* Location: ./application/models/ */