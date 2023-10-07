<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Adminmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		// if ($this->session->userdata('type') != 'admin') {
		// 	redirect('main/empatkosongempat','refresh');
		// }
		$this->load->model('paymentsmodel');
	}

	public function kirim_ulang_wa($value='')
	{
		$this->whatsapp->send(get('nomer'),get('pesan'),get('code'));
		return true;
	}

	public function save_galery($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		
		$up['galery_status'] = post('status');
		$up['galery_name'] = post('nama');
		$up['galery_desc'] = post('desc');
		$this->db->where('galery_id', post('id'));
		$this->db->update('master_galery', $up);

		if ($return['status']){
			$get = $this->db->get_where('master_galery', ['galery_id' => post('id')])->row();
			makeNotif('Admin mengubah status menjadi '.humanize(post('status')).' pada foto Anda.', $get->galery_by, 'admin', 'page/galery');
			$return['type'] = 'success';
			$return['message'] = 'Tersimpan';
		}
	
		return $return;
	}

	public function dapatsertifikat($value='')
	{
		$this->db->where('basic_id', get('id'));
		$ok = $this->db->get('office_basic')->row();

		$object['basic_sertifikat'] = ($ok->basic_sertifikat == 'F')? 'T' : 'F';
		$this->db->where('basic_id', get('id'));
		$this->db->update('office_basic', $object);
		return true;
	}

	public function cek_omzet($tanggal_omsets='')
	{
		$tanggal_omset = ($tanggal_omsets == '')? date('Y-m-d') : $tanggal_omsets;
		$this->db->where('sale_status', 'sukses');
    $this->db->where('DATE(sale_date)', date('Y-m-d', strtotime($tanggal_omset)));
    $this->db->where('sale_type !=', 'Repeat Order');
    $this->db->where('date(sale_date)', date('Y-m-d'));
    $data = $this->db->get('master_sale');
    $omset = 0;
    foreach ($data->result() as $oms) {
      if ($oms->sale_type == 'Upgrade'){
        $omset += $oms->sale_price/2;  
      }else{
        $omset += $oms->sale_price;
      }
    }

    return $omset;
	}

	public function report_all_bonus($value='')
	{
		$pilihan = post('pilihan');

		$tanggal1 = post('date_start');
		$tanggal2 = post('date_end');
		$bulan = post('bulan');
		$tahun1 = post('tahun1');
		$tahun2 = post('tahun2');
		$omset = 0;
		$all_bonus = 0;
		$bonus_pasangan = 0;
		$bonus_sponsor = 0;
		$bonus_generasi = 0;
		$bonus_titik = 0;
		$ongkir = 0;
		$diambil = 0;
		$dikirim = 0;
		$rincian_terkirim = 0;
		$rincian_arsip = 0;
		$rincian_pending = 0;
		$rincian_pindahan = 0;
		$rincian_rsp = 0;
		$produk_ep1 = 0;
		$produk_ep2 = 0;
		$produk_combo = 0;
		$bonus_rsp = 0;
		$bonus_pindahan = 0;
		$produk_skincare = 0;
		$produk_ep1_icleanner = 0;
		$produk_ep2_icleanner = 0;
		$produk_1icleanner = 0;
		$produk_2icleanner = 0;
		$produk_serum = 0;
		$produk_lain = 0;

		$produk_fwad = 0;
		$produk_sgmwad = 0;
		$produk_mwfwad = 0;
		$produk_spncad = 0;
		$produk_ncad = 0;
		$produk_ncmwad = 0;

		$the_prod_is = [];
		if ($pilihan == 'tanggal'){
			$this->db->where('DATE(bonus_date) >=', date('Y-m-d', strtotime($tanggal1)));
			$this->db->where('DATE(bonus_date) <=', date('Y-m-d', strtotime($tanggal2)));
		}else if ($pilihan == 'bulan'){
			$this->db->where('MONTH(bonus_date)', $bulan);
			$this->db->where('YEAR(bonus_date)', $tahun1);
		}else if ($pilihan == 'tahun'){
			$this->db->where('YEAR(bonus_date)', $tahun2);
		}
		foreach($this->db->get('master_bonus')->result() as $data){
			if (strtolower($data->bonus_name) == 'pasangan'){
				$bonus_pasangan += $data->bonus_amount;
			}else if (strtolower($data->bonus_name) == 'sponsor'){
				$bonus_sponsor += $data->bonus_amount;
			}else if(strtolower($data->bonus_name) == 'generasi'){
				$bonus_generasi += $data->bonus_amount;
			}else if(strtolower($data->bonus_name) == 'titik'){
				$bonus_titik += $data->bonus_amount;
			}else if(strtolower($data->bonus_name) == 'rsp'){
				$bonus_rsp += $data->bonus_amount;
			}else if(strtolower($data->bonus_name) == 'pindahan'){
				$bonus_pindahan += $data->bonus_amount;
			}

			if (strtolower($data->bonus_status) == 'terkirim'){
				$rincian_terkirim += $data->bonus_amount;
			}else if (strtolower($data->bonus_status) == 'pending'){
				$rincian_pending += $data->bonus_amount;
			}else if (strtolower($data->bonus_status) == 'antri'){
				$rincian_pending += $data->bonus_amount;
			}else if (strtolower($data->bonus_status) == 'arsip'){
				$rincian_arsip += $data->bonus_amount;
			}
		}

		if ($pilihan == 'tanggal'){
			$this->db->where('DATE(bonustemp_created) >=', date('Y-m-d', strtotime($tanggal1)));
			$this->db->where('DATE(bonustemp_created) <=', date('Y-m-d', strtotime($tanggal2)));
		}else if ($pilihan == 'bulan'){
			$this->db->where('MONTH(bonustemp_created)', $bulan);
			$this->db->where('YEAR(bonustemp_created)', $tahun1);
		}else if ($pilihan == 'tahun'){
			$this->db->where('YEAR(bonustemp_created)', $tahun2);
		}	
		foreach($this->db->get('master_bonustemp')->result() as $datax){
			$bonus_pasangan += $datax->bonustemp_amount;
			$rincian_pending += $datax->bonustemp_amount;
		}
		
		$all_bonus = $bonus_sponsor + $bonus_pasangan + $bonus_generasi +$bonus_titik + $bonus_rsp
+ $bonus_pindahan;

		if ($pilihan == 'tanggal'){
			$this->db->where('DATE(sale_date) >=', date('Y-m-d', strtotime($tanggal1)));
			$this->db->where('DATE(sale_date) <=', date('Y-m-d', strtotime($tanggal2)));
		}else if ($pilihan == 'bulan'){
			$this->db->where('YEAR(sale_date)', $tahun1);
			$this->db->where('MONTH(sale_date)', $bulan);
		}else if ($pilihan == 'tahun'){
			$this->db->where('YEAR(sale_date)', $tahun2);
		}
		$this->db->where('sale_status', 'sukses');
		$this->db->where('sale_type !=', 'RSP');
		
		foreach($this->db->get('master_sale')->result() as $data){
			$omset += $data->sale_price;
			$ongkir += $data->sale_ongkir;
			if ($data->sale_pengiriman == 'ambil'){
				$diambil += 1; 
			}else{
				$dikirim += 1;
			}
			foreach(json_decode($data->sale_datapembelian) as $produk){
				if ($produk->name == 'Energy Pendant 2'){
					$produk_ep2 += $produk->qty; 
				}else if ($produk->name == 'Energy Pendant 1'){
					$produk_ep1 += $produk->qty; 
				}else if ($produk->name == 'Combo EP1 + EP2'){ 
				 $produk_combo += $produk->qty; 
				}else if ($produk->name == 'Set Energy Pendant'){ 
				 $produk_combo += $produk->qty; 
				}else if ($produk->name == 'Set Energy Pendant + Upgrade Membership'){ 
				 $produk_combo += $produk->qty; 
				}else if ($produk->name == 'Serum Gold'){ 
				 $produk_serum += $produk->qty; 
				}else if ($produk->name == 'Skincare Premium Series'){ 
				 $produk_skincare += $produk->qty; 
				}else if ($produk->name == 'Energy Pendant + 3 Box Additive'){ 
				 $produk_ep1_icleanner += $produk->qty; 
				}else if ($produk->name == 'Energy Pendant 2 + 3 Box Additive'){ 
				 $produk_ep2_icleanner += $produk->qty; 
				}else if ($produk->name == '1 Paket I-Cleaner Additive'){ 
				 $produk_1icleanner += $produk->qty; 
				}else if ($produk->name == '2 Paket I-Cleaner Additive'){ 
				 $produk_2icleanner += $produk->qty; 
				}else if ($produk->name == '3 Facial Wash + 2 Box Additive'){ 
				 $produk_fwad += $produk->qty; 
				}else if ($produk->name == 'Gold Serum + Micellar Water + 2 Box Additive'){ 
				 $produk_sgmwad += $produk->qty; 
				}else if ($produk->name == 'Micellar Water + Facial Wash + 3 Box Additive'){ 
				 $produk_mwfwad += $produk->qty; 
				}else if ($produk->name == 'Sun Protection & Foundation + Night Cream + 2 Box Additive'){ 
				 $produk_spncad += $produk->qty; 
				}else if ($produk->name == '2 Night Cream + 2 Box Additive'){ 
				 $produk_ncad += $produk->qty; 
				}else if ($produk->name == 'Night Cream + Micellar Water + 3 Box Additive'){ 
				 $produk_ncmwad += $produk->qty; 

				}else if ($produk->name == '[PROMO] Energy Pendant 1 + Energy Pendant 2'){ 
				 // tidak dihitung
				}else{
					$produk_lain += $produk->qty; 
					$the_prod_is[] = $produk->name; 
				}
				
			}	

		}
		$return['total_omset'] = angka($omset);
		$return['total_bonus'] = angka($all_bonus);
		$return['total_sisa'] = angka($omset - $all_bonus);
		$return['ongkir'] = angka($ongkir);
		$return['rincian_terkirim'] = angka($rincian_terkirim);
		$return['rincian_pending'] = angka($rincian_pending);
		$return['rincian_arsip'] = angka($rincian_arsip);
		$return['bonus_pindahan'] = angka($bonus_rsp);
		$return['bonus_rsp'] = angka($bonus_pindahan);
		$return['bonus_sponsor'] = angka($bonus_sponsor);
		$return['bonus_pasangan'] = angka($bonus_pasangan);
		$return['produk_ep1'] = $produk_ep1;
		$return['produk_ep2'] = $produk_ep2;
		$return['produk_combo'] = $produk_combo;
		$return['produk_skincare'] = $produk_skincare;
		$return['produk_ep1_icleanner'] = $produk_ep1_icleanner;
		$return['produk_ep2_icleanner'] = $produk_ep2_icleanner;
		$return['produk_1icleanner'] = $produk_1icleanner;
		$return['produk_2icleanner'] = $produk_2icleanner;
		$return['produk_serum'] = $produk_serum;
		$return['produk_lain'] = $produk_lain;
		$return['produk_fwad'] = $produk_fwad;
		$return['produk_sgmwad'] = $produk_sgmwad;
		$return['produk_mwfwad'] = $produk_mwfwad;
		$return['produk_spncad'] = $produk_spncad;
		$return['produk_ncad'] = $produk_ncad;
		$return['produk_ncmwad'] = $produk_ncmwad;
		$return['diambil'] = $diambil;
		$return['dikirim'] = $dikirim;
		$return['the_prod_is'] = $the_prod_is;
		$view_bonus_sponsor = $omset * 16/100;
		$view_bonus_pasangan = $omset * 29.25/100;
		$view_bonus_generasi = $omset * 4.6/100;
		$view_bonus_titik = $omset * 8.4/100;
		$return['bonus_sponsor_real'] = angka($view_bonus_sponsor);
		$return['bonus_pasangan_real'] = angka($view_bonus_pasangan);
		$return['bonus_generasi_real'] = angka($view_bonus_generasi);
		$return['bonus_titik_real'] = angka($view_bonus_titik);
		$return['bonus_generasi'] = angka($bonus_generasi);
		$return['bonus_titik'] = angka($bonus_titik);
		$return['bonus_over'] = angka(($view_bonus_sponsor+$view_bonus_pasangan+$view_bonus_generasi+$view_bonus_titik)-($bonus_sponsor+$bonus_pasangan+$bonus_generasi+$bonus_titik));

		return $return;
	}

	public function status_view_notif()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$this->db->where('notif_id', get('id'));
			$status = (get('view') == 'unread')? 'done' : 'unread';
			$object['notif_statusadmin'] = $status;
			$this->db->update('master_notif', $object);
			$return['type'] = 'success';
			$return['message'] = '';
		}
	
		return $return;
	}

	public function antrikan_bonus_lama($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$total_bonus = 0;

		foreach (get('selectedIds') as $key => $value) {
			$explode1 = explode('<input value="', $value);
			$dataID = explode('" type="hidden">', $explode1[1]);
			if ($dataID[0] == 'disable'){
				$return['status'] = false;
				$return['message'] = 'Bonus tidak dapat dipindahkan karena terdapat bonus yang sudah berstatus TRANSFER';
			}
		}

		if ($return['status']){
			if (get('selectedIds')){
				foreach (get('selectedIds') as $key => $value) {
					$explode1 = explode('<input value="', $value);
					$dataID = explode('" type="hidden">', $explode1[1]);
					$this->db->where('bonus_id', $dataID[0]);
					$this->db->select('tb_bonus.id as id, bonus_id, tb_bonus.no as no, cash');
					$this->db->join('tb_bonus', 'bonus_id = tb_bonus.no', 'left');
					$the_get = $this->db->get('tb_saldo')->row();
					$total_bonus += $the_get->cash; 
					$member = $the_get->id;

					// ubah status menjadi terkirim untuk bonus yg terselect
					$object_uup['status'] = '1';
					$object_uup['type'] = 'data_transfer';
					$this->db->where('bonus_id', $dataID[0]);
					$this->db->update('tb_saldo', $object_uup);

					$array_bonus[] = $the_get->bonus_id;
				}
				$object_iis['bonus_notes'] = json_encode($array_bonus);
				$object_iis['bonus_name'] = 'PINDAHAN';
				$object_iis['bonus_amount'] = $total_bonus;
				$object_iis['bonus_status'] = 'antri';
				$object_iis['bonus_secureid'] = $member;
				$this->db->insert('master_bonus', $object_iis);


				$this->db->where('saldo_secureid', $member);
				$saldo = $this->db->get('master_saldo');
				if ($saldo->num_rows() != 0){
					$data_saldo = $saldo->row();
					$update['saldo_masuk'] = $total_bonus+$data_saldo->saldo_masuk;
					$this->db->where('saldo_secureid', $member);
					$this->db->update('master_saldo', $update);
				}else{
					$insert['saldo_secureid'] = $member;
					$insert['saldo_masuk'] = $total_bonus;
					$this->db->insert('master_saldo', $insert);
				}
				
				$return['type'] = 'success';
				$return['message'] = 'Bonus Dipindahkan ke Antrian hari ini';
			}
			
		}
		return $return;
	}

	public function read_notif($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		if ($return['status']){
			if (get('selectedIds')){
				foreach (get('selectedIds') as $key => $value) {
					$explode1 = explode('<input value="', $value);
					$dataID = explode('" type="hidden">', $explode1[1]);
					$object['notif_statusadmin'] = get('mode');
					$this->db->where('notif_id', $dataID[0]);
					$this->db->update('master_notif', $object);
				}
			}else{
				$object['notif_statusadmin'] = (get('view') == 'done')? 'unread' : 'done';
				$this->db->where('notif_id', get('id'));
				$this->db->update('master_notif', $object);
			}
			$return['type'] = 'success';
			$return['message'] = $object['notif_statusadmin'];
		}
		return $return;
	}

	public function blacklist($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			
			$updt['secure_access'] = (post('mode') == 'black') ? '99' : '2';

			$this->db->where('secure_id', post('id'));
			$this->db->update('master_secure', $updt);

			$return['type'] = 'success';
			$return['message'] = 'Sukses';
		}
	
		return $return;
	}

	public function blokir($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			
			$updt['secure_status'] = (post('mode') == 'black') ? 'pasif' : 'aktif';
			$this->db->where('secure_id', post('id'));
			$this->db->update('master_secure', $updt);

			$this->db->select('secure_id, secure_member_id');
			$this->db->where('secure_id', post('id'));
			$get_member = $this->db->get('master_secure')->row();
			if (post('mode') == 'black'){
				$upd['member_nama_rekening'] = (post('mode') == 'black') ? 'Pending by admin' : '';
				$upd['member_no_rekening'] = (post('mode') == 'black') ? 'Pending by admin' : '';
				$upd['member_bank'] = '0';
				$this->db->where('member_id', $get_member->secure_member_id);
				$this->db->update('master_member', $upd);
			}

			$return['type'] = 'success';
			$return['message'] = 'Sukses';
		}
	
		return $return;
	}

	public function add_stok()
	{
		$jumlah_sekarang = 0;
		$message = '';
		$status = true;
		if ($this->input->get('jumlah') < 1){
			$status = false;
			$message = 'Jumlah harus lebih dari 0';
		}

		$get = $this->db->get_where('master_produk', ['produk_id' => $this->input->get('id_produk')]);
		if ($get->num_rows() == 0){
			$status = false;
			$message = 'Produk Tidak Ditemukan';	
		}else{
			$jumlah_sekarang = $get->row()->produk_stock;
		}

		if ($status){
			$insert_add['produkadd_idproduk'] = $this->input->get('id_produk');
			$insert_add['produkadd_qty'] = $this->input->get('jumlah');
			$insert_add['produkadd_by'] = secureid();
			$insert_add['produkadd_date'] = date('Y-m-d H:i:s');
			$insert_add['produkadd_kwitansi'] = ''.random_int(0, 9999);

			$this->db->insert('master_produkadd', $insert_add);

			$this->db->where('produk_id', $this->input->get('id_produk'));
			$this->db->update('master_produk', ['produk_stock' => ($this->input->get('jumlah') + $jumlah_sekarang)]);
			$message  = $insert_add;
			// iwslog('insert', 'Menambahkan '.$this->input->get('jumlah').' pcs stok baru untuk produk "'.$get->row()->produk_nama.'"');
		}

		$return['status'] = $status;
		$return['message'] = $message;
		return $return;
	}

	public function update_status()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$table = get('table');
			$this->db->where($table.'_id', get('id'));
			$status = (get('status') == 'T')? 'F' : 'T';
			$object[$table.'_status'] = $status;
			$this->db->update('master_'.$table, $object);
			$return['type'] = 'success';
			$return['message'] = 'Success';
		}
	
		return $return;
	}

	public function hapus_data()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		
		$tabel = post('from');
	
		if ($return['status']){
			$this->db->where($tabel.'_id', post('id'));
			$this->db->delete('master_'.$tabel);
			$return['type'] = 'success';
			$return['message'] = 'Terhapus';
		}
	
		return $return;
	}

	public function edit_hak_access()
	{
		$return['status'] = true;
		$return['type'] = 'success';
		$return['message'] = 'Success';
		
		if (post('mode') != 'insert'){
			$this->db->where('amenu_accessid', post('id'));
			$this->db->delete('master_amenu');
			$this->db->where('access_id', post('id'));
			$object['access_name'] = post('access_name');
			$this->db->update('master_access', $object);
		}

		$accessprefix = array();
		foreach ($this->input->post() as $post => $id_status) {
			$explode_post = explode('|', $post);
			if ($explode_post[0] < 10000){
				$nomer = $explode_post[0];
				$id_access	= (isset($explode_post[1]))? $explode_post[1] : '';
				
				if ($id_access != ''){
					if ($id_access == 'view'){
						$accessprefix[$nomer]['amenu_read'] = '1';
					}else if ($id_access == 'edit'){
						$accessprefix[$nomer]['amenu_update'] = '1';
					}else if ($id_access == 'insert'){
						$accessprefix[$nomer]['amenu_create'] = '1';
					}else if ($id_access == 'delete'){
						$accessprefix[$nomer]['amenu_delete'] = '1';
					}
					$accessprefix[$nomer]['amenu_menuid'] = $nomer;
					$accessprefix[$nomer]['amenu_accessid'] = post('id');
				}					
			}
		}
		
		$no = 0;
		foreach ($accessprefix as $key => $value) {
			$dataInsert[$no]['amenu_menuid'] 	= $value['amenu_menuid'];
			$dataInsert[$no]['amenu_accessid'] = $value['amenu_accessid'];
			$dataInsert[$no]['amenu_read'] 		= (isset($value['amenu_read']) ? $value['amenu_read'] : '0' );
			$dataInsert[$no]['amenu_update'] 	= (isset($value['amenu_update'])?  $value['amenu_update'] : '0' );
			$dataInsert[$no]['amenu_create'] 	= (isset($value['amenu_create'])?  $value['amenu_create'] : '0' );
			$dataInsert[$no]['amenu_delete'] 	= (isset($value['amenu_delete'])?  $value['amenu_delete'] : '0' );
			$no++;

		}
		if (!empty($dataInsert)){
			$this->db->insert_batch('master_amenu', $dataInsert);
		}
		$top_menu = $this->db->get_where('master_menu', ['menu_headid' => '0']);
		$nomer_top = 0;
		foreach ($top_menu->result() as $data_top) {
			$cek = $this->db->get_where('master_menu', ['menu_headid' => $data_top->menu_id]);
			if ($cek->num_rows() > 0){
				$insertDewe[$nomer_top]['amenu_menuid'] 	= $data_top->menu_id;
				$insertDewe[$nomer_top]['amenu_accessid'] = post('id');
				$insertDewe[$nomer_top]['amenu_read'] 		= '1';
				$nomer_top++;
			}
		}
		if (!empty($insertDewe)){
			$this->db->insert_batch('master_amenu', $insertDewe);
		}

		return $return;
	}

	public function insert_hak_akses()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$object['access_name'] = get('access_name');
			$this->db->insert('master_access', $object);
			
			$return['type'] = 'success';
			$return['message'] = 'Tersimpan';
		}
	
		return $return;
	}

	public function generate_pin(){
		$return['status']		= TRUE; 
		$return['heading'] 		= 'PIN';
		$return['message'] 		= '';
		$return['type'] 			= 'error';

		$this->form_validation->set_rules('jumlah_generate', 'Jumlah', 'required|numeric');
		if ( $this->form_validation->run() == TRUE ) {
			$this->load->model('pinmodel');
			$this->pinmodel->createPinSerial('1',post('jumlah_generate'),post('generate_jenis'),'false','',post('select_paket'),post('select_produk'),'','manual');

			$return['message'] 	= 'PIN baru berhasil dibuat !';
			$return['type'] 	 	= 'success';

		} else {

			$return['message'] 	= validation_errors(' ',' <br>');
			$return['status']		= false;
		}

		return $return;
	}

	public function konfirmasi_pembelian_skincare($get_orderid='', $get_status = '', $from = '')
	{
		$this->load->model('officemodel');
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		if ($from != 'callback'){
			$total_bayar = post('total_bayar');
			if (post('status_pembelian') == ''){
				$return['message'] = 'Silahkan Pilih Status Pembayaran';
				$return['status'] = false;
			}

			if ((post('status_pembelian') == 'paid') && (post('total_bayar') == '')){
				$return['message'] = 'Masukkan Jumlah Total Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
			if ((post('status_pembelian') == 'paid') && (post('tgl_trf') == '')){
				$return['message'] = 'Masukkan Tanggal Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
		}

		$admin_id = ($from == 'callback')? '1' : $this->session->userdata('member_id');
		$status = ($get_status != '')? $get_status : post('status_pembelian');
	
		if ($return['status']){
			$order_id = ($get_orderid != '')? $get_orderid : post('order_id');

			$this->db->where('order_id', $order_id);
			$cek_statusnya = $this->db->get('sc_order');

			if ($cek_statusnya->row()->order_status == 'paid'){
				$object['order_status'] = $status;
				$object['order_totalbayar'] = post('total_bayar');
				$object['order_tglbayar'] = post('tgl_trf');
				$object['order_admin'] = $admin_id;

				$this->db->where('order_id', $order_id);
				$this->db->update('sc_order', $object);

				$return['type'] = 'success';
				$return['message'] = 'Pembelian Skincare Sukses, segera lakukan pengiriman';
			}else{
				$return['type'] = 'success';
				$return['message'] = 'Pembelian telah di konfirmasi sukses sebelumnya';
			}
		}

		return $return;
	}

	public function konfirmasi_bayar_regis($formregis_id='', $get_status = '', $from = '')
	{
		$this->load->model('officemodel');
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		if ($from != 'callback'){
			$total_bayar = post('total_bayar');
			if (post('status_pembelian') == ''){
				$return['message'] = 'Silahkan Pilih Status Pembayaran';
				$return['status'] = false;
			}

			if ((post('status_pembelian') == 'success') && (post('total_bayar') == '')){
				$return['message'] = 'Masukkan Jumlah Total Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
			if ((post('status_pembelian') == 'success') && (post('tgl_trf') == '')){
				$return['message'] = 'Masukkan Tanggal Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
		}

		$admin_id = ($from == 'callback')? '1' : $this->session->userdata('member_id');
		$status = ($get_status != '')? $get_status : post('status_pembelian');
	
		if ($return['status']){
			$this->db->where('formregis_secureid', $formregis_id);
			$cek_statusnya = $this->db->get('master_formregis');

			if ($cek_statusnya->row()->formregis_status == 'success'){
				$object['secure_access'] = '3'; // member_belum Beli Produk, tapi sudah bayar registrasi
				$object['secure_registered'] = 'T'; 
				$this->db->where('secure_id', $formregis_id);
				$this->db->update('master_secure', $object); //disini

				$this->session->set_userdata(['hak_access' => '3']);

				$insert['bv_amount'] = '1';
				$insert['bv_userid'] = $formregis_id;
				$this->db->insert('master_bv', $insert);

				$return['type'] = 'success';
				$return['message'] = 'Pembayaran registrasi Sukses';
			}else{
				$return['type'] = 'success';
				$return['message'] = 'Pembelian telah di konfirmasi sebelumnya';
			}
		}

		return $return;
	}

	public function konfirmasi_pembelian($get_saleid='', $get_status = '', $from = '')
	{
		$this->load->model('officemodel');
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$total_bayar = '';

		if ($from != 'callback'){
			$total_bayar = post('total_bayar');
			if (post('status_pembelian') == ''){
				$return['message'] = 'Silahkan Pilih Status Pembayaran';
				$return['status'] = false;
			}

			if ((post('status_pembelian') == 'sukses') && (post('total_bayar') == '')){
				$return['message'] = 'Masukkan Jumlah Total Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
			if ((post('status_pembelian') == 'sukses') && (post('tgl_trf') == '')){
				$return['message'] = 'Masukkan Tanggal Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
		}

		$admin_id = ($from == 'callback')? '1' : $this->session->userdata('member_id');
		$status = ($get_status != '')? $get_status : post('status_pembelian');
	
		if ($return['status']){

			$sale_id = ($get_saleid != '')? $get_saleid : post('sale_id');

			$this->db->where('sale_id', $sale_id);
			$cek_statusnya = $this->db->get('master_sale');

			if ($cek_statusnya->row()->sale_status != 'sukses'){
				$object['sale_status'] = $status;
				$object['sale_adminid'] = $admin_id;

				$this->db->where('sale_id', $sale_id);
				$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
				$this->db->join('master_member', 'member_id = secure_member_id', 'left');
				$user = $this->db->get('master_sale')->row();

				if ($total_bayar == ''){
					$total_bayar = $user->sale_price+$user->sale_ongkir+$user->sale_biayalain;;
				}
				$tgl_trf = (post('tgl_trf') == '')? $user->sale_datetrf : post('tgl_trf');
				if ($from == 'callback'){
					$tgl_trf = date('Y-m-d H:i:s');
				}

				if ($status == 'sukses'){
					$object['sale_datesuccess'] = date('Y-m-d H:i:s');
					$object['sale_faktur'] = option('no_faktur');
					$object['sale_totalbayar'] = $total_bayar;
					$object['sale_tanggalbayar'] = $tgl_trf;
					option_update('no_faktur', option('no_faktur') + 1);

					$token = $user->secure_tokenweb;
					$token2 = $user->secure_token;
					$text_wa = 'Selamat '.$user->member_nama.' dengan ID '.$user->secure_username.' Pembelian Anda telah dikonfirmasi Oleh Admin';
					$this->load->model('androidmodel');
					if ($token != ''){
						$this->androidmodel->sendPushWeb($token, $text_wa);	
					}
					if ($token2 != ''){
						$this->androidmodel->sendPushNotification($token2, $text_wa, 'false', 'VA');	
					}
					if ($user->member_wa != ''){
						// $this->smsmodel->send_wa($user->member_wa, $text_wa);
						$this->whatsapp->send($user->member_wa, $text_wa);
					}

					$get_bv = 0;
					$get_paket = '';
					$get_jml_join = 1;
					$is_upgrade = false;
					$total_amount = 0;

					foreach (json_decode($user->sale_datapembelian) as $item) {
						$get_bv += $item->bv * $item->qty;
						if (isset($item->paket)){
							$get_paket = $item->paket;
						}
						$total_amount += $item->price;
						if (isset($item->type)){
							$is_upgrade = ($item->type == 'upgrade')? true : false; 
						}
						$get_jml_join = 0;
						if ($user->sale_type == 'RSP'){
							$produk = $this->db->get_where('master_produkrsp', ['produkrsp_id' => $item->produkid])->row();
							$stok['produkrsp_stock'] = $produk->produkrsp_stock - $item->produkqty;
							$this->db->where('produkrsp_id', $item->produkid);
							$this->db->update('master_produkrsp', $stok);
							if ($stok['produkrsp_stock'] <= option('produk_min_stock')){
								$text_wa = 'Stock Produk RSP '.$item->name.' kurang dari '.option('produk_min_stock');
								// $this->smsmodel->send_wa(option('wa_server'), $text_wa);
								$token = 'token_admin';
								$this->androidmodel->sendPushNotif($text_wa,'admin');
								$this->androidmodel->sendPushWeb($token, $text_wa,'admin');
							}
						}else{
							$get_jml_join = $item->join_amount;
							// kurangi stok produk
							$produk = $this->db->get_where('master_produk', ['produk_id' => $item->id])->row();
							$stok['produk_stock'] = $produk->produk_stock - $item->qty;
							$this->db->where('produk_id', $item->id);
							$this->db->update('master_produk', $stok);
							if ($stok['produk_stock'] <= option('produk_min_stock')){
								$text_wa = 'Stock Produk '.$item->name.' kurang dari '.option('produk_min_stock');
								// $this->smsmodel->send_wa(option('wa_server'), $text_wa);
								$token = 'token_admin';
								$this->androidmodel->sendPushNotif($text_wa,'admin');
								$this->androidmodel->sendPushWeb($token, $text_wa,'admin');
							}
						}
					}
					// check apabila member baru
					if ($user->secure_serial == 'no_serial'){
						// aktifkan serial member
						$this->aktifkan_member($user, $get_paket);
						$bv_insert['bvjaringan_left'] = 0;
						$bv_insert['bvjaringan_right'] = 0;
						$bv_insert['bvjaringan_userid'] = $user->secure_id;
						$this->db->insert('master_bvjaringan', $bv_insert);

						if ($get_jml_join > 1){

							// buat member sebanyak join member
							// create PIN asdasd
							$secure_data['secure_password'] 	= $user->secure_password;
							$secure_data['secure_member_id'] 	= $user->secure_member_id;
							$secure_data['secure_status'] = 'aktif';
							$secure_data['secure_serial'] = 'no_serial';
							$secure_data['secure_paket'] = '0';
							$secure_data['secure_access'] = '2';
							$secure_data['secure_paket_old'] = '0';
							$secure_data['secure_last_login'] = date('Y-m-d H:i:s');
							if ($get_jml_join == 3){
								$insert_kaki['kaki_kiri'] = '0';
								$insert_kaki['kaki_kanan'] = '0';
								$insert_kaki['kaki_userid'] = $user->secure_id;
								$this->db->insert('master_kaki', $insert_kaki);
								$this->bvmodel->insertBv($get_paket,$get_bv, $user,'no');
								$this->register_2($user->secure_id, $secure_data, $get_bv, $get_paket);
								// add bonus cashback 
								// $this->bonusmodel->add_bonus_ro($user->secure_id, '300000','CASHBACK'); //Pakek model ini saja karena intinya sama
							}else if ($get_jml_join == 7){
								$insert_kaki['kaki_kiri'] = '0';
								$insert_kaki['kaki_kanan'] = '0';
								$insert_kaki['kaki_userid'] = $user->secure_id;
								$this->db->insert('master_kaki', $insert_kaki);
								$this->bvmodel->insertBv($get_paket,$get_bv, $user,'no');
								$this->register_6($user->secure_id, $secure_data, $get_bv, $get_paket);
								// add bonus cashback 
								// $this->bonusmodel->add_bonus_ro($user->secure_id, '1500000','CASHBACK'); //Pakek model ini saja karena intinya sama
							}
						}else{
							// khusus daftar 1 PIN
							$insert_kaki['kaki_kiri'] = '0';
							$insert_kaki['kaki_kanan'] = '0';
							$insert_kaki['kaki_userid'] = $user->secure_id;
							$this->db->insert('master_kaki', $insert_kaki);
							// Insert BV sekaligus Bonus Pasangan, dan Sponsor
							$this->bvmodel->insertBv($get_paket, $get_bv, $user,'no');
						}
						$object['sale_type'] = 'Aktivasi';

					}else{
						// cek apakah upgrade ke level gold
						if ($user->sale_type == 'RSP'){
							$this->penjualan_rsp($user->sale_id);
						}else{
							if ($is_upgrade){
								$object['sale_type'] = 'Upgrade';
								$this->bvmodel->insertBv($get_paket, $get_bv, $user,'no');
							}else{
								// Kirim RSP
								$this->bvmodel->bonusRO($user->secure_id, $total_amount);
								$object['sale_type'] = 'Repeat Order';
								// ubah master_sale kalau ini adalah Repeat Order
							}
						}
					}
						
				}else{
					$object['sale_datefailed'] = date('Y-m-d H:i:s');
					if ($user->member_wa != ''){
						// $this->smsmodel->send_wa($user->member_wa, 'Pembelian Anda Gagal, mohon cek kembali di virtual office Anda');
						$this->whatsapp->send($user->member_wa, 'Pembelian Anda Gagal, mohon cek kembali di virtual office Anda');
					}
				}
				$this->db->where('sale_id', $sale_id);
				$this->db->update('master_sale', $object);

				$return['type'] = 'success';
				$return['message'] = 'Status Berubah '.humanize($status);
			}else{
				$return['type'] = 'error';
				$return['message'] = 'Pembelian telah di konfirmasi sukses sebelumnya';
			}
		}
	
		return $return;
	}

	public function penjualan_rsp($sale_id='')
	{
		$this->load->model('rspmodel');
		$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
		$this->db->where('sale_id', $sale_id);
		$sale = $this->db->get('master_sale')->row();

		//cek Pembelian
		$cart = json_decode($sale->sale_datapembelian);
		foreach ($cart as $item) {
			//kirim cashback ke pembeli
			$amount = $item->qty * $item->cashback_rsp;
			if ($amount > 0){
				$this->isaldomodel->create_history($sale->secure_id,($amount*1000),'Cashback Pembelian RSP','in');
				$this->isaldomodel->upgrade_saldo($sale->secure_id, ($amount*1000),'plus');
			}

			//kirim cashback ke sponsor
			$amount2 = $item->qty * $item->cashback_spo;
			if ($amount2 > 0){
				$this->isaldomodel->create_history($sale->secure_sponsor,($amount2*1000),'Bonus Sponsor Pembelian RSP','in');
				$this->isaldomodel->upgrade_saldo($sale->secure_sponsor, ($amount2*1000),'plus');
			}
			//Kalau ada point, maka berikan point ke upline, sekaligus berikan member point untuk dapat reward sesuai kelas
			if ($item->point > 0){
				$this->rspmodel->add_point($sale->secure_id, $sale->secure_posisi, $item->point);
			}
		}

	}

	public function passed_sponsor($sponsor='', $pcc='')
	{
		$passed = false;
		$this->db->where('secure_id', $sponsor);
		$cek_sponsor_sudah_pass_or_not = $this->db->get('master_secure')->row();
		if ($cek_sponsor_sudah_pass_or_not->secure_passed == 'F'){
			$passed = true; //harusnya false kalau ingin kiri kanan passed, karena ubah plan jadi always passed

			$ins['passed_'.$pcc] = 'T';
			$ins['passed_'.$pcc.'date'] = date('Y-m-d H:i:s');

			$this->db->where('passed_secureid', $sponsor);
			$cek = $this->db->get('master_passed');
			if ($cek->num_rows() == 0){
				$ins['passed_secureid'] = $sponsor;
				$this->db->insert('master_passed', $ins);
			}else{
				// Kalau sudah ada IDnya
				$pass_pcc = $cek->row_array();
				if ($pass_pcc['passed_'.$pcc] == 'F'){
					$this->db->where('passed_secureid', $sponsor);
					$this->db->update('master_passed', $ins);

					// cek passed or not
					$this->db->where('passed_secureid', $sponsor);
					$cek2 = $this->db->get('master_passed')->row();
					if (($cek2->passed_left == 'T') && ($cek2->passed_right == 'T')){
						$passed = true;
					}
				}
			}


			if ($passed){
				$object['secure_passed'] = 'T';
				$this->db->where('secure_id', $sponsor);
				$this->db->update('master_secure', $object);
			}
		}

		return $passed;
	}

	public function konfirmasi_pembelian_xxxx($get_saleid='', $get_status = '', $from = '')
	{
		$this->load->model('officemodel');
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		if ($from != 'callback'){
			$total_bayar = post('total_bayar');
			if (post('status_pembelian') == ''){
				$return['message'] = 'Silahkan Pilih Status Pembayaran';
				$return['status'] = false;
			}

			if ((post('status_pembelian') == 'sukses') && (post('total_bayar') == '')){
				$return['message'] = 'Masukkan Jumlah Total Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
			if ((post('status_pembelian') == 'sukses') && (post('tgl_trf') == '')){
				$return['message'] = 'Masukkan Tanggal Pembayaran Member, Sesuai Bukti Transfer';
				$return['status'] = false;
			}
		}

		$admin_id = ($from == 'callback')? '1' : $this->session->userdata('member_id');
		$status = ($get_status != '')? $get_status : post('status_pembelian');
	
		if ($return['status']){

			$sale_id = ($get_saleid != '')? $get_saleid : post('sale_id');

			$this->db->where('sale_id', $sale_id);
			$cek_statusnya = $this->db->get('master_sale');

			if ($cek_statusnya->row()->sale_status != 'sukses'){
				// $objectz['sale_status'] = $status;
				// $this->db->where('sale_id', $sale_id);
				// $this->db->update('master_sale', $objectz);

				$object['sale_status'] = $status;
				$object['sale_adminid'] = $admin_id;

				$this->db->where('sale_id', $sale_id);
				$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
				$this->db->join('master_member', 'member_id = secure_member_id', 'left');
				$user = $this->db->get('master_sale')->row();

				if ($total_bayar == ''){
					$total_bayar = $user->sale_price+$user->sale_ongkir+$user->sale_biayalain;;
				}
				$tgl_trf = (post('tgl_trf') == '')? $user->sale_datetrf : post('tgl_trf');

				if ($status == 'sukses'){
					$object['sale_datesuccess'] = date('Y-m-d H:i:s');
					$object['sale_faktur'] = option('no_faktur');
					$object['sale_totalbayar'] = $total_bayar;
					$object['sale_tanggalbayar'] = $tgl_trf;
					option_update('no_faktur', option('no_faktur') + 1);

					$token = $user->secure_tokenweb;
					$token2 = $user->secure_token;
					$text_wa = 'Selamat '.$user->member_nama.' dengan ID '.$user->secure_username.' Pembelian Anda telah dikonfirmasi Oleh Admin';
					$this->load->model('androidmodel');
					if ($token != ''){
						$this->androidmodel->sendPushWeb($token, $text_wa);	
					}
					if ($token2 != ''){
						$this->androidmodel->sendPushNotification($token2, $text_wa, 'false', 'VA');	
					}
					if ($user->member_wa != ''){
						// $this->smsmodel->send_wa($user->member_wa, $text_wa);
						$this->whatsapp->send($user->member_wa, $text_wa);
					}

					$get_bv = 0;
					$get_jml_join = 1;
					$is_upgrade = false;
					$total_amount = 0;
					foreach (json_decode($user->sale_datapembelian) as $item) {
						$get_bv += $item->bv * $item->qty;
						$total_amount += $item->price;
						if (isset($item->type)){
							$is_upgrade = ($item->type == 'upgrade')? true : false; 
						}
						$get_jml_join = $item->join_amount;
						// kurangi stok produk
						$produk = $this->db->get_where('master_produk', ['produk_id' => $item->id])->row();
						$stok['produk_stock'] = $produk->produk_stock - $item->qty;
						$this->db->where('produk_id', $item->id);
						$this->db->update('master_produk', $stok);
						if ($stok['produk_stock'] <= option('produk_min_stock')){
							$text_wa = 'Stock Produk '.$item->name.' kurang dari '.option('produk_min_stock');
							// $this->smsmodel->send_wa(option('wa_server'), $text_wa);
							$this->whatsapp->send(option('wa_server'), $text_wa);
							$token = 'token_admin';
							$this->androidmodel->sendPushNotif($text_wa,'admin');
							$this->androidmodel->sendPushWeb($token, $text_wa,'admin');
						}
					}
					// check apabila member baru
					if ($user->secure_serial == 'no_serial'){
						// aktifkan serial member
						$this->aktifkan_member($user, $get_bv);
						$bv_insert['bvjaringan_left'] = 0;
						$bv_insert['bvjaringan_right'] = 0;
						$bv_insert['bvjaringan_userid'] = $user->secure_id;
						$this->db->insert('master_bvjaringan', $bv_insert);

						if ($get_jml_join > 1){

							// buat member sebanyak join member
							// create PIN asdasd
							$secure_data['secure_sponsor'] = $user->secure_id;
							$secure_data['secure_password'] 	= $user->secure_password;
							$secure_data['secure_member_id'] 	= $user->secure_member_id;
							$secure_data['secure_status'] = 'aktif';
							$secure_data['secure_serial'] = 'no_serial';
							$secure_data['secure_paket'] = '0';
							$secure_data['secure_paket_old'] = '0';
							$secure_data['secure_last_login'] = date('Y-m-d H:i:s');
							if ($get_jml_join == 3){
								$insert_kaki['kaki_kiri'] = '0';
								$insert_kaki['kaki_kanan'] = '0';
								$insert_kaki['kaki_userid'] = $user->secure_id;
								$this->db->insert('master_kaki', $insert_kaki);
								$this->bvmodel->insertBv($get_bv, $user,'no');
								$this->register_2($user->secure_id, $secure_data, $get_bv);
								// add bonus cashback 
								// $this->bonusmodel->add_bonus_ro($user->secure_id, '300000'); //Pakek model ini saja karena intinya sama
							}else if ($get_jml_join == 7){
								$insert_kaki['kaki_kiri'] = '0';
								$insert_kaki['kaki_kanan'] = '0';
								$insert_kaki['kaki_userid'] = $user->secure_id;
								$this->db->insert('master_kaki', $insert_kaki);
								$this->bvmodel->insertBv($get_bv, $user,'no');
								$this->register_6($user->secure_id, $secure_data, $get_bv);
								// add bonus cashback 
								// $this->bonusmodel->add_bonus_ro($user->secure_id, '1500000'); //Pakek model ini saja karena intinya sama
							}
						}else{
							// khusus daftar 1 PIN
							$insert_kaki['kaki_kiri'] = '0';
							$insert_kaki['kaki_kanan'] = '0';
							$insert_kaki['kaki_userid'] = $user->secure_id;
							$this->db->insert('master_kaki', $insert_kaki);
							// Insert BV sekaligus Bonus Pasangan, dan Sponsor
							$this->bvmodel->insertBv($get_bv, $user,'no');
						}
						$object['sale_type'] = 'Aktivasi';

					}else{
						// cek apakah upgrade ke level gold
						if ($user->sale_type == 'RSP'){
							$this->penjualan_rsp($user->sale_id);
						}else{
							if ($is_upgrade){
								$object['sale_type'] = 'Upgrade';
								$this->bvmodel->insertBv($get_bv, $user,'no');
							}else{
								// Kirim RSP
								$this->bvmodel->bonusRO($user->secure_id, $total_amount);
								$object['sale_type'] = 'Repeat Order';
								// ubah master_sale kalau ini adalah Repeat Order
							}
						}
					}

					// Create Jurnal Penjualan berdasarkan sale ID
					$this->officemodel->jurnalBKM($sale_id, $admin_id);
					if ($user->secure_token != ''){
						$this->androidmodel->sendPushNotification($token, 'Pembayaran Anda Berhasil', 'false', 'VA');	
					}
					if ($user->member_wa != ''){
						// $this->smsmodel->send_wa($user->member_wa, 'Pembayaran Anda Berhasil');
						// $this->whatsapp->send($user->member_wa, 'Pembayaran Anda Berhasil');
					}
						
				}else{
					$object['sale_datefailed'] = date('Y-m-d H:i:s');
					if ($user->member_wa != ''){
						// $this->smsmodel->send_wa($user->member_wa, 'Pembelian Anda Gagal, mohon cek kembali di virtual office Anda');
						$this->whatsapp->send($user->member_wa, 'Pembelian Anda Gagal, mohon cek kembali di virtual office Anda');
					}
				}
				$this->db->where('sale_id', $sale_id);
				$this->db->update('master_sale', $object);

				$return['type'] = 'success';
				$return['message'] = 'Status Berubah '.humanize($status);
			}else{
				$return['type'] = 'error';
				$return['message'] = 'Pembelian telah di konfirmasi sukses sebelumnya';
			}
		}
	
		return $return;
	}

	public function aktifkan_member($user, $paket)
	{

		$pin_tanpa_iws = explode('IWS', $user->secure_username)[1];
		$this->db->where('pin_id', $pin_tanpa_iws);
		$get_serial = $this->db->get('master_pin')->row()->pin_serial;

		$update_pin['pin_status'] = 'aktif';
		$update_pin['pin_jenis'] = 'Perusahaan';
		$this->db->where('pin_id', $pin_tanpa_iws);
		$this->db->update('master_pin', $update_pin);

		$this->passed_sponsor($user->secure_sponsor,$user->secure_pcc);

		$update_secure['secure_serial'] = $get_serial;
		$update_secure['secure_access'] = '2';
		$update_secure['secure_paket'] = $paket;
		$this->db->where('secure_id', $user->secure_id);
		$this->db->update('master_secure', $update_secure);
		makeNotif('INFO : Selamat User Anda Telah Aktif, berikut data nomer serial Anda<br> No Serial Anda : <b>'.$get_serial.'</b><br>Harap simpan nomer serial ini dengan baik.', $user->secure_id);
	}

	public function transfer_bonus($tanggal = '', $secureid= '', $mode ='', $nominal= '')
	{
		$this->load->model('officemodel');
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$tanggal = ($tanggal == '')? post('tgl') : $tanggal;
			$secureid = ($secureid == '')? post('user') : $secureid;
			$mode = ($mode == '')? post('mode') : $mode;
			$nominal = ($nominal == '')? post('nominal') : $nominal;
			
			$this->db->where('date(bonus_date)', date('Y-m-d', strtotime($tanggal)));
			$this->db->where('bonus_secureid', $secureid);
			$this->db->join('master_secure', 'secure_id = bonus_secureid', 'left');
			$this->db->join('master_member', 'member_id = secure_member_id', 'left');
			$this->db->join('master_bank', 'bank_id = member_bank', 'left');
			$this->db->where('bonus_secureid', $secureid);
			$get = $this->db->get('master_bonus');
			$nomer_wa = '';
			$pinmember = '';
			$kirim_wa = false;

			if ($mode == 'transferbni'){
				$data_trf_bni = $get->row();
				$nomer_wa = $data_trf_bni->member_wa;
				$pinmember = $data_trf_bni->secure_username;
				$kirim_wa = true;

				$pesan = $pinmember.' - Bonus Tgl : '.date('Y-m-d', strtotime($data_trf_bni->bonus_date));
				if (($data_trf_bni->member_no_rekening != '') && ($data_trf_bni->bank_kode != '') && ($data_trf_bni->bank_nama != '')){ // check kode bank, nama bank, dan nomer rekening
					if (($data_trf_bni->bank_id == 3) && ($data_trf_bni->bank_nama == 'BNI')){
						$cek = $this->bni->transfer_sesama($data_trf_bni->member_no_rekening, $nominal, $pesan, 'admin_operating', 'ret');

						if ($cek->responseCode == '0001'){
							$return['type'] = 'success';
							$return['message'] = 'Bonus Di Transfer Oleh BNI, Mohon Cek Mutasi Rekening!';
							// Ubah status semua bonus menjadi trf
							foreach ($get->result() as $ubah_status) {
								$this->bonusmodel->transfer($ubah_status->bonus_id,$ubah_status->bonus_secureid, $ubah_status->bonus_amount);
							}
							$nomer_wa = $data_trf_bni->member_wa;
							$pinmember = $data_trf_bni->secure_username;
							$kirim_wa = true;
						}else{
							$return['type'] = 'error';
							$return['status'] = false;
							$return['message'] = 'Bonus Gagal Transfer BNI, Mohon Cek Mutasi Rekening!';
							$kirim_wa = false;
						}
					}else{
						$cek = $this->bni->transfer_berbeda($data_trf_bni->member_no_rekening, $nominal, $data_trf_bni->bank_kode, 'admin_operating', 'ret');
						if ($cek->responseCode == '0001'){
							$return['type'] = 'success';
							$return['message'] = 'Bonus Di Transfer dari BNI ke '.$data_trf_bni->bank_nama.' Mohon Cek Mutasi Rekening!';
							// Ubah status semua bonus menjadi trf
							foreach ($get->result() as $ubah_status) {
								$this->bonusmodel->transfer($ubah_status->bonus_id,$ubah_status->bonus_secureid, $ubah_status->bonus_amount);
							}
							$nomer_wa = $data_trf_bni->member_wa; 
							$pinmember = $data_trf_bni->secure_username;
							$kirim_wa = true;
						}else{
							$kirim_wa = false;
							$return['type'] = 'error';
							$return['status'] = false;
							$return['message'] = 'Bonus Gagal Transfer, Mohon Cek Mutasi Rekening!';
						}
					}

					$jurnalbonus['username'] = $data_trf_bni->secure_username;
					$jurnalbonus['nominal'] = $nominal;
					$this->officemodel->jurnalBKKTotal(json_encode($jurnalbonus));
				}else{
					$return['type'] = 'error';
					$return['message'] = 'Transfer Gagal karena nomer rekening / kode bank tidak valid';
					$kirim_wa = false;
				}
			}else if ($mode == 'transferbca'){
				$this->load->model('bcamodel');
				$data_trf_bca = $get->row();
				$nomer_wa = $data_trf_bca->member_wa;
				$pinmember = $data_trf_bca->secure_username;
				$kirim_wa = true;

				$pesan = $pinmember;
				if (($data_trf_bca->member_no_rekening != '') && ($data_trf_bca->bank_kode != '') && ($data_trf_bca->bank_nama != '')){ // check kode bank, nama bank, dan nomer rekening
					if (($data_trf_bca->bank_id == 1) && ($data_trf_bca->bank_nama == 'BCA')){
						$payload = ['no_rekening' => $data_trf_bca->member_no_rekening, 'amount' => $nominal, 'pesan' => $pesan, 'secureid' => $data_trf_bca->secure_id];
						$cek = $this->bcamodel->do('transfer_sesama', $payload);

						if (json_decode($cek)->Status == 'Success'){
							$return['type'] = 'success';
							$return['message'] = 'Bonus Di Transfer Oleh BCA, Mohon Cek Mutasi Rekening!';
							// Ubah status semua bonus menjadi trf
							foreach ($get->result() as $ubah_status) {
								$this->bonusmodel->transfer($ubah_status->bonus_id,$ubah_status->bonus_secureid, $ubah_status->bonus_amount);
							}
							$nomer_wa = $data_trf_bca->member_wa;
							$pinmember = $data_trf_bca->secure_username;
							$kirim_wa = true;
						}else{
							$return['type'] = 'error';
							$return['message'] = 'Bonus Gagal Transfer, Mohon Cek Mutasi Rekening!';
							$kirim_wa = false;
						}
					}

					$jurnalbonus['username'] = $data_trf_bca->secure_username;
					$jurnalbonus['nominal'] = $nominal;
					$this->officemodel->jurnalBKKTotal(json_encode($jurnalbonus));
				}else{
					$return['type'] = 'error';
					$return['message'] = 'Transfer Gagal karena nomer rekening / kode bank tidak valid';
					$kirim_wa = false;
				}
			}else{
				$nominal = 0;
			}
			
			foreach ($get->result() as $data_trf) {
				if ($mode == 'terkirim'){
					if ($data_trf->bonus_status == 'antri'){
						$this->bonusmodel->transfer($data_trf->bonus_id,$data_trf->bonus_secureid, $data_trf->bonus_amount);
						$return['type'] = 'success';
						$return['message'] = 'Sukses Transfer';
						$nomer_wa = $data_trf->member_wa;
						$pinmember = $data_trf->secure_username;
						$kirim_wa = true;
						$nominal += $data_trf->bonus_amount;
					}else{
						$return['status'] = false;
						$return['type'] = 'success';
						$return['message'] = 'Transfer Gagal';
					}
				}else if($mode == 'antri'){
					$return['type'] = 'success';
					$return['message'] = 'Sukses Antrikan';
					$bonus_update['bonus_status'] = 'antri';

					$this->db->where('bonus_status', 'arsip');
					$this->db->where('bonus_id', $data_trf->bonus_id);
					$this->db->where('bonus_secureid', $data_trf->bonus_secureid);
					$this->db->update('master_bonus', $bonus_update);
				}else if($mode == 'arsip'){
					$return['type'] = 'success';
					$return['message'] = 'Bonus Di Arsipkan';
					$this->bonusmodel->arsipkan($data_trf->bonus_id,$data_trf->bonus_secureid);
				}else if ($mode == 'antriulang'){
					$return['type'] = 'success';
					$return['message'] = 'Sukses Antrikan';
					$bonus_update['bonus_status'] = 'antri';
					$this->db->where('bonus_status', 'terkirim');
					$this->db->where('bonus_id', $data_trf->bonus_id);
					$this->db->where('bonus_secureid', $data_trf->bonus_secureid);
					$this->db->update('master_bonus', $bonus_update);

					$this->db->where('saldo_secureid', $data_trf->bonus_secureid);
					$get_saldo_last = $this->db->get('master_saldo')->row();

					$this->db->where('saldo_secureid', $data_trf->bonus_secureid);
					$this->db->update('master_saldo', ['saldo_keluar' => $get_saldo_last->saldo_keluar - $data_trf->bonus_amount]);

				}
			}
			if ($mode == 'terkirim'){
				$jurnalbonus['username'] = $pinmember;
				$jurnalbonus['nominal'] = $nominal;
				$this->officemodel->jurnalBKKTotal(json_encode($jurnalbonus));
			}

			if ($kirim_wa){
				if ($nomer_wa != ''){
					$this->smsmodel->send_wa($nomer_wa, "Selamat ".$pinmember." bonus Anda sudah ditransfer sebesar : *".uang($nominal)."* silahkan cek mutasi pada rekening Anda");
				}
			}
		}
	
		return $return;
	}

	public function masiv_bonus()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		if ($return['status']){
			foreach (get('selectedIds') as $key => $value) {
				$explode1 = explode('<input value="', $value);
				$dataID = explode('" type="hidden">', $explode1[1]);
				$tanggal = explode('|', $dataID[0])[0];
				$secureid = explode('|', $dataID[0])[1];
				$nominal = explode('|', $dataID[0])[2];
				$mode = get('mode');

				$this->transfer_bonus($tanggal,$secureid,$mode,$nominal);
			}
			$return['type'] = 'success';
			$return['message'] = 'Semua Bonus Telah di '.$mode;
		}
	
		return $return;
	}

	public function masive_notif()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		// foreach (get('selectedIds') as $key => $value) {
		// 	$explode1 = explode('<input value="', $value);
		// 	$dataID = explode('" type="hidden">', $explode1[1]);
		// 	$tanggal = explode('|', $dataID[0])[0];
		// 	$secureid = explode('|', $dataID[0])[1];
			
		// 	$this->kirim_notif($secureid);
		// }
		$return['type'] = 'error';
		$return['message'] = 'Gagal Kirim Notif';
	
		return $return;
	}

	public function success_rekening($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$return['message'] = 'Sukses';
			$se['secure_bank_check'] = 'ok';
			$this->db->where('secure_id', post('id'));
			$this->db->update('master_secure', $se);
			$return['type'] = 'success';
		}
	
		return $return;
	}

	public function kirim_notif($id='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Gagal Kirim Notif';

		$secure_id = ($id == '')? get('secure_id') : $id;
		if ($secure_id != ''){
			$this->db->join('master_member', 'member_id = secure_member_id', 'left');
			$this->db->join('master_bank', 'bank_id = member_bank', 'left');
			$this->db->where('secure_id', $secure_id);
			$get = $this->db->get('master_secure');	
			$the_member = $get->row();
			$this->notifmodel->send($the_member->secure_tokenweb,$the_member->member_wa);

			$bonus['bonus_status'] = 'arsip';
			$bonus['bonus_notes'] = 'DIARSIPKAN '.date('Y-m-d H:i:s').', karena Rekening Salah';
			$this->db->where('bonus_secureid', $secure_id);
			$this->db->where('bonus_status !=', 'terkirim');
			$this->db->update('master_bonus', $bonus);

			$object['member_bank'] = '0';
			$object['member_no_rekening'] = '';
			$object['member_nama_rekening'] = '';
			$this->db->where('member_id', $the_member->secure_member_id);
			$this->db->update('master_member', $object);
			
			$return['type'] = 'success';
			$return['message'] = 'Notif Terkirim ';
		}
		return $return;
	}

	public function create_bastp($order_id = '12', $take_form='0000001', $mode = 'auto')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){

			$cek_pengambilan = $this->db->get_where('master_take', ['take_saleid' => $order_id]);
			if ($cek_pengambilan->num_rows() > 0){
				$data_peng = $cek_pengambilan->row();
				$return['type'] = 'success';
				$return['message'] = '';
				$return['no_pengambilan'] = $data_peng->take_no;
			}else{

				$this->db->where('sale_id', $order_id);
				$data_shop = $this->db->get('master_sale')->row();

				$no_urut = option('bastp') + 1;
				$key = 0;
				$ep = '';
				$take_form = userdata(['secure_id' => $data_shop->sale_secureid])->secure_username;
				$pin_user = $take_form;
				foreach (json_decode($data_shop->sale_datapembelian) as $value) {
					for ($i=1; $i <= $value->qty; $i++) { 
						if ($value->id == '1'){
							$ep = 'EP1-';
						}else if ($value->id == '2'){
							$ep = 'EP2-';
						}

						/*if (isset($value->promo)){
							if ($value->promo == 'MERDEKA'){
								$ep = ($value->id == 6)? 'EP1-' : 'EP2-';
								$ep_id = ($value->id == 6)? '1' : '2';
								$serial = $ep.date('my').'-'.option('no_urut_produk');
								option_update('no_urut_produk', option('no_urut_produk') + 1);
								$simpan[$key]['take_from'] = $take_form;
								$simpan[$key]['take_no'] = $no_urut;
								$simpan[$key]['take_for'] = $pin_user;
								$simpan[$key]['take_produk'] = $ep_id;
								$simpan[$key]['take_date'] = date('Y-m-d H:i:s');
								$simpan[$key]['take_serial'] = $serial;
								$simpan[$key]['take_admin'] = option('admin_pengambilan');
								$simpan[$key]['take_saleid'] = $order_id;
								$simpan[$key]['take_mode'] = $mode;
								if (get('mode_ambil') == 'ambil'){
									$simpan[$key]['take_status'] = 'Y';
								}
								$key++;
								
									$ep = 'EP2-';
									$ep_id = '2';
								
								$serial = $ep.date('my').'-'.option('no_urut_produk');
								option_update('no_urut_produk', option('no_urut_produk') + 1);
								$simpan[$key]['take_from'] = $take_form;
								$simpan[$key]['take_no'] = $no_urut;
								$simpan[$key]['take_for'] = $pin_user;
								$simpan[$key]['take_produk'] = $ep_id;
								$simpan[$key]['take_date'] = date('Y-m-d H:i:s');
								$simpan[$key]['take_serial'] = $serial;
								$simpan[$key]['take_admin'] = option('admin_pengambilan');
								$simpan[$key]['take_saleid'] = $order_id;
								$simpan[$key]['take_mode'] = $mode;
								if (get('mode_ambil') == 'ambil'){
									$simpan[$key]['take_status'] = 'Y';
								}
								$key++;
							}else{

								if ($value->promo == 'BUY1GET1'){
									$serial = $ep.date('my').'-'.option('no_urut_produk');
									option_update('no_urut_produk', option('no_urut_produk') + 1);
									$simpan[$key]['take_from'] = $take_form;
									$simpan[$key]['take_no'] = $no_urut;
									$simpan[$key]['take_for'] = $pin_user;
									$simpan[$key]['take_produk'] = $value->id;
									$simpan[$key]['take_date'] = date('Y-m-d H:i:s');
									$simpan[$key]['take_serial'] = $serial;
									$simpan[$key]['take_admin'] = option('admin_pengambilan');
									$simpan[$key]['take_saleid'] = $order_id;
									$simpan[$key]['take_mode'] = $mode;
								if (get('mode_ambil') == 'ambil'){
									$simpan[$key]['take_status'] = 'Y';
								}
									$key++;
								}

								// Sebelumnya disini
							}
						}*/

						$serial = $ep.date('my').'-'.option('no_urut_produk');
						option_update('no_urut_produk', option('no_urut_produk') + 1);
						$simpan[$key]['take_from'] = $take_form;
						$simpan[$key]['take_no'] = $no_urut;
						$simpan[$key]['take_for'] = $pin_user;
						$simpan[$key]['take_produk'] = $value->id;
						$simpan[$key]['take_date'] = date('Y-m-d H:i:s');
						$simpan[$key]['take_serial'] = $serial;
						$simpan[$key]['take_admin'] = option('admin_pengambilan');
						$simpan[$key]['take_saleid'] = $order_id;
						$simpan[$key]['take_mode'] = $mode;
						if (get('mode_ambil') == 'ambil'){
							$simpan[$key]['take_status'] = 'Y';
						} 
						$key++;
					}
					$key++;

				}
				//iwslog('insert', 'Menambahkan data pengambilan baru No BASTP-'.$no_urut.'');
				//add_message($data_shop->shop_userid, 'Packing Barang '.$data_shop->shop_orderid, 'Barang Sedang Dalam Tahap Packing, <a href="'.base_url('shop_history').'">Cek Disini</a>', $data_shop->shop_orderid, 'notif');
				$this->db->insert_batch('master_take', $simpan);
				option_update('bastp', $no_urut);
				$return['type'] = 'success';
				$return['message'] = '';
				$return['no_pengambilan'] = $no_urut;
			}
		}
	
		return $return;
	}

	public function input_resi()
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'asdasd';
		$return['csrf_data'] = $this->security->get_csrf_hash();
		$data = json_decode(file_get_contents('php://input'),1);
		
		if ($return['status']){
			$return['type'] = 'success';

			if (isset($data['sc'])){
				if ($data['sc'] == 'yes'){
					$this->db->where('order_id', $data['shopID']);
					$object['order_resi'] = $data['resi'];
					$object['order_status'] = 'proses';
					$this->db->update('sc_order', $object);
				}
			}else{
				$this->db->where('sale_id', $data['shopID']);
				$object['sale_resi'] = $data['resi'];
				$object['sale_statuskurir'] = 'on_transit';
				$object['sale_datekirim'] = date('Y-m-d H:i:s');
				$this->db->update('master_sale', $object);
			}
			$return['message'] = 'Resi Ditambahkan';
			//$data_sale = $this->db->get_where('master_sale', ['sale_id' => $sale_id])->row();
			//add_message($data_sale->sale_userid, 'Pengiriman Barang', 'Barang Anda sudah dalam perjalanan, silahkan melakukan tracking <a href="'.base_url('sale_history').'">Cek Disini</a>', $sale_id, 'notif');
		}
	
		return $return;


	}

	public function update_password_member($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('new_pass', 'Password Baru', 'required|trim|min_length[6]');
		$this->form_validation->set_rules('re_pass', 'Ulangi Password', 'required|trim|matches[new_pass]');
		if ( $this->form_validation->run() == FALSE ) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}
	
		if ($return['status']){
			$this->db->where('secure_id', post('userid'));
			$object['secure_password'] = md5(post('new_pass'));
			$this->db->update('master_secure', $object);
			$return['type'] = 'success';
			$return['message'] = 'Password Diubah';
		}
	
		return $return;
	}

	public function update_password($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('new_pass', 'Password Baru', 'required|trim|min_length[6]');
		$this->form_validation->set_rules('re_pass', 'Ulangi Password', 'required|trim|matches[new_pass]');
		if ( $this->form_validation->run() == FALSE ) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		$karyawan_id = $this->session->userdata('member_id');
		$get = $this->db->get_where('master_karyawan', ['karyawan_id' => $karyawan_id]);
		$old_pass = md5($this->input->post('old_pass'));
		if ($old_pass != $get->row()->karyawan_password){
			$return['status'] = false;
			$return['message'] = 'Password Lama Salah';
		}
	
		if ($return['status']){
			$this->db->where('karyawan_id', $karyawan_id);
			$object['karyawan_password'] = md5(post('new_pass'));
			$this->db->update('master_karyawan', $object);
			$return['type'] = 'success';
			$return['message'] = 'Password Diubah';
		}
	
		return $return;
	}

	public function ubah_email_member($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		$this->form_validation->set_rules('email', 'E-Mail', 'required|trim|valid_email');

		if ( $this->form_validation->run() == FALSE ) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}
	
		if ($return['status']){
			$this->db->where('member_id', post('userid'));
			$object['member_email'] = post('email');
			$this->db->update('master_member', $object);
			$return['type'] = 'success';
			$return['message'] = 'E-Mail Diubah';
		}
	
		return $return;
	}

	public function save_profile_member($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		if ($this->accessmodel->CheckHakAccess('edit', '28') == true){
			$this->form_validation->set_rules('kota_lahir', 'Kota Tempat Lahir', 'trim|required');
			$this->form_validation->set_rules('tgllahir', 'Tanggal Lahir', 'trim|required');
			$this->form_validation->set_rules('sex', 'Jenis Kelamin', 'trim|required');
			$this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required');
			$this->form_validation->set_rules('kota', 'Kota', 'trim|required');
			$this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|required');
			$this->form_validation->set_rules('kodepos', 'Kode Pos', 'trim|required');
			$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
			$this->form_validation->set_rules('tlf', 'No. Telf', 'trim|required');
			$this->form_validation->set_rules('wa', 'No. Whatsapp', 'trim|required');

			$this->form_validation->set_rules('member_nama_ibu', 'Nama Ibu', 'trim|required');
			$this->form_validation->set_rules('member_nama_ahli_waris', 'Nama Ahli Waris', 'trim|required');
			$this->form_validation->set_rules('member_hubungan_aw', 'Hubungan Ahli Waris', 'trim|required');	
		}

		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		if ($return['status']){
			$userdata = userdata(['secure_id' => post('user_id')]);
			$member_data['member_kelamin'] = post('sex');
			$member_data['member_telf'] = post('tlf');
			$member_data['member_wa'] = post('wa');
			$member_data['member_alamat'] = post('alamat');
			$member_data['member_provinsi'] = post('provinsi');
			$member_data['member_kota'] = post('kota');
			$member_data['member_kecamatan'] = post('kecamatan');
			$member_data['member_kodepost'] = post('kodepos');
			$member_data['member_tempatlahir'] = post('kota_lahir');
			$member_data['member_tanggallahir'] = date('Y-m-d', strtotime(post('tgllahir')));
			$member_data['member_npwp'] = post('npwp');
			$member_data['member_nama_ibu'] = post('member_nama_ibu');
			$member_data['member_nama_ahli_waris'] = post('member_nama_ahli_waris');
			$member_data['member_hubungan_aw'] = post('member_hubungan_aw');
			
			$perubahan['member'] = $member_data;
			$perubahan['member_old'] = $userdata;
			$this->historymodel->insert($perubahan);
			$this->db->where('member_id', post('user_id'));
			$this->db->update('master_member', $member_data);

			if ($userdata->secure_nickname != post('nickname')){
				$secure_data['secure_nickname'] = post('nickname');
				$perubahan2['nickname_old'] = $userdata->secure_nickname;
				$perubahan2['nickname'] = post('nickname');
				$this->historymodel->insert($perubahan2);
				
				$this->db->where('secure_id', post('secure_id'));
				$this->db->update('master_secure', $secure_data);
			}
			
			$return['type'] = 'success';
			$return['message'] = 'Update Sukses';
		}
	
		return $return;
	}

	public function ubah_rekening_member($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			if (post('rekening_status') != ''){
				$userdata = userdata(['member_id' => post('member_id')]);
				$ins_histori['rekening_confirmdate'] = date('Y-m-d H:i:s');
				$ins_histori['rekening_userid'] = post('member_id');
				$ins_histori['rekening_nomer'] = json_encode(['old' => $userdata->member_no_rekening, 'new' => post('nomer_rekening')]);
				$ins_histori['rekening_name'] = json_encode(['old' => $userdata->member_nama_rekening, 'new' => post('nama_rekening')]);
				$ins_histori['rekening_bank'] = json_encode(['old' => $userdata->member_bank, 'new' => post('bank_id')]);
				$this->db->insert('master_rekening_histori', $ins_histori);


				$object['member_bank'] = post('bank_id');
				$object['member_nama_rekening'] = post('nama_rekening');
				$object['member_no_rekening'] = post('nomer_rekening');
				$this->db->where('member_id', post('member_id'));
				$this->db->update('master_member', $object);
				$return['type'] = 'success';
				$return['message'] = 'Rekening Berubah';

				$updae['rekening_status'] = 'sukses';
				$this->db->where('rekening_id', post('id_rek'));
				$this->db->update('master_rekening', $updae);
				// antrikan bonus
				$this->bonusmodel->antrikan('ALL', post('secure_id'));

				makeNotif('Pembaruan Rekening Anda disetujui oleh Admin. Silahkan cek pada menu profil Anda. Terima Kasih', post('secure_id'));
			}else{
				$request_body = file_get_contents('php://input');
				$the = json_decode($request_body);
				$updae['rekening_status'] = 'failed';
				$updae['rekening_notes'] = $the->notes;
				$this->db->where('rekening_id', $the->id_rek);
				$this->db->update('master_rekening', $updae);
				$return['type'] = 'error';
				$return['message'] = 'Rekening Ditolak';
			}
		}
	
		return $return;
	}

	public function produk_cat($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		$this->form_validation->set_rules('produkcat_name', 'Nama Kategori', 'trim|required');
		$this->form_validation->set_rules('produkcat_desc', 'Deskripsi Kategori', 'trim');
		
		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}
	
		if ($return['status']){

			$dataaaa['produkcategory_name'] = post('produkcat_name');
			$dataaaa['produkcategory_desc'] = post('produkcat_desc');
			if (post('produkcat_id') != ''){
				$this->db->where('produkcategory_id', post('produkcat_id'));
				$this->db->update('master_produkcategory', $dataaaa);
				$content = 'Update';
			}else{
				$this->db->insert('master_produkcategory', $dataaaa);
				$content = 'Simpan';
			}

			$return['type'] = 'success';
			$return['message'] = 'Sukses '.$content.' Data';
		}
	
		return $return;
	}

	public function antrikan($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$update['bonus_status'] = 'antri';
			$this->db->where('bonus_status', 'arsip');
			$this->db->where('bonus_secureid', secureid());
			$this->db->update('master_bonus', $update);
			$return['type'] = 'success';
			$return['message'] = 'Sukses Antrikan Bonus';
		}
	
		return $return;
	}

	public function pindah_kurir()
	{
		$return['status'] = true;
		$return['type'] = 'success';
		$return['message'] = 'Sukses ganti kurir';
		$return['csrf_data'] = $this->security->get_csrf_hash();

		$obj['kirim_kurir'] = post('kurir');
		$obj['kirim_service'] = explode('-', post('service'))[0];

		$data['sale_datekirim'] = date('Y-m-d H:i:s');
		$data['sale_realkurir'] = json_encode($obj);
		$this->db->where('sale_id', post('shop_id'));
		$this->db->update('master_sale', $data);

		return $return;
	}

	public function send_money($value='')
	{
		$return['type'] = 'error';
		$return['status'] = true;
		$return['message'] = '';
		
		if (post('bank') == 'BRI'){
			$norek = '003301004228306';
		}else if (post('bank') == 'BNI'){
			$norek = '8005758596'; //1281460481 rekening Andreas
		}else if (post('bank') == 'BCA1'){
			$norek = '0333044444';
		}else if (post('bank') == 'BCA2'){
			$norek = '0331960160';
		}else if (post('bank') == 'BCA3'){
			$norek = '2980604830';
		}else if (post('bank') == 'BCA4'){
			$norek = '0190546306';
		}

		if (post('amount') < 9999){
			$return['status'] = false;
			$return['message'] = 'Amount harus lebih dari 10.000';
		}
	
		if ($return['status']){
			$this->load->model('bcamodel');
			if ((post('bank') == 'BCA1') || (post('bank') == 'BCA2') || (post('bank') == 'BCA3') || (post('bank') == 'BCA4')){
				$this->bcamodel->do('transfer_bisnis', ['amount' => post('amount'), 'pesan' => post('remark'),'no_rekening' => $norek]);
			}else{
				$this->bcamodel->do('transfer_bisnis_lain', ['amount' => post('amount'), 'pesan' => post('remark'),'no_rekening' => $norek, 'kode_bank' => post('bank')]);
			}
			$return['type'] = 'success';
			$return['message'] = 'Transfer Sukses';
		}
	
		return $return;
	}

	public function cek_va_dulu($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';

		$this->form_validation->set_rules('va', 'Nomer VA', 'trim|required|min_length[8]');
		
		if ($this->form_validation->run() == false) {
			$return['status'] = false;
			$return['message'] = validation_errors(' ',' <br>');
		}

		$this->load->model('bcamodel');
		$va = post('va');
		$ret = $this->bcamodel->do('check_va', [ 'nomer' => $va ]);
	
		if ($return['status']){
			$return['type'] = 'success';
			$return['message'] = '';
		}
	
		return $ret;
	}

	public function send_va($value='')
	{
		$return['type'] = 'error';
		$return['status'] = true;
		$return['message'] = '';

		if (post('amount') < 9999){
			$return['status'] = false;
			$return['message'] = 'Amount harus lebih dari 10.000';
		}
	
		if ($return['status']){
			$this->load->model('bcamodel');
			$this->bcamodel->do('transfer_va', ['amount' => post('amount'),'no_va' => post('va')]);
			$return['type'] = 'success';
			$return['message'] = 'Transfer Sukses';
		}
	
		return $return;
	}

	public function konfirmasi_ktp($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
	
		if ($return['status']){
			$get_ktp = $this->db->get_where('master_ktp', ['ktp_id' => post('id')])->row();

			$status = (post('data') == 'T')? 'success' : 'failed';
			$this->db->where('ktp_id', $get_ktp->ktp_id);
			$this->db->update('master_ktp', ['ktp_status' => $status]);
			$user = userdata(['secure_id' => $get_ktp->ktp_secureid]);

			$return['type'] = 'success';
			if (post('data') == 'T'){
				
				$this->db->where('member_id', $user->secure_member_id);
				$updted['member_ktp'] = post('nomor');
				$updted['member_nama']  = post('nama');
				$this->db->update('master_member', $updted);
				$return['message'] = 'KTP Telah di verifikasi';
			}else{
				$token = $user->secure_tokenweb;
				$token2 = $user->secure_token;
				$text_wa = 'Maaf KTP Anda tidak sesuai. Mohon upload ulang data KTP dan pastikan Anda memberikan data yang valid!';
				$this->load->model('androidmodel');
				if ($token != ''){
					$this->androidmodel->sendPushWeb($token, $text_wa);	
				}
				if ($token2 != ''){
					$this->androidmodel->sendPushNotification($token2, $text_wa, 'false', 'VA');	
				}
				if ($user->member_wa != ''){
					// $this->smsmodel->send_wa($user->member_wa, $text_wa);
					$this->whatsapp->send($user->member_wa, $text_wa);
				}
				$return['message'] = 'KTP Gagal di verifikasi.';
			}
		}
	
		return $return;
	}


	// Untuk register model baru
	public function register_2($secureid='', $secure_data='', $get_bv='', $get_paket='')
	{
		// create 2 pin dan serial dulu
		$pin_1 = $this->paymentsmodel->createPinOnly($secureid,$secureid,'1','system','no_serial_active');
		$pin_2 = $this->paymentsmodel->createPinOnly($secureid,$secureid,'2','system','no_serial_active');
		$secure_data['secure_upline'] = $secureid;
		$secure_data['secure_sponsor'] = $secureid;
		$secure_data['secure_posisi'] = 1;
		$secure_data['secure_jmlkiri'] = '0';
		$secure_data['secure_jmlkanan'] = '0';
		$secure_data['secure_username'] = 'IWS'.$pin_1;
		$secure_data['secure_pcc'] = 'left';
		$secure_data['secure_access'] = '2';
		$this->db->insert('master_secure', $secure_data);
		$lastId1 = $this->db->insert_id();

		$insert_kaki['kaki_kiri'] = '0';
		$insert_kaki['kaki_kanan'] = '0';
		$insert_kaki['kaki_userid'] = $lastId1;
		$this->db->insert('master_kaki', $insert_kaki);

		$last_user1 = $this->db->get_where('master_secure', ['secure_id' => $lastId1])->row();
		$this->aktifkan_member($last_user1, $get_paket);
		$bv_insert['bvjaringan_left'] = 0;
		$bv_insert['bvjaringan_right'] = 0;
		$bv_insert['bvjaringan_userid'] = $lastId1;
		$this->db->insert('master_bvjaringan', $bv_insert);
		$this->bvmodel->insertBv($get_paket, $get_bv, $last_user1,'no');

		$secure_data['secure_upline'] = $secureid;
		$secure_data['secure_sponsor'] = $secureid;
		$secure_data['secure_posisi'] = 2;
		$secure_data['secure_jmlkiri'] = '0';
		$secure_data['secure_jmlkanan'] = '0';
		$secure_data['secure_pcc'] = 'right';
		$secure_data['secure_access'] = '2';
		$secure_data['secure_username'] = 'IWS'.$pin_2;
		$this->db->insert('master_secure', $secure_data);
		$lastId2 = $this->db->insert_id();
		$insert_kaki['kaki_kiri'] = '0';
		$insert_kaki['kaki_kanan'] = '0';
		$insert_kaki['kaki_userid'] = $lastId2;
		$this->db->insert('master_kaki', $insert_kaki);
		$last_user2 = $this->db->get_where('master_secure', ['secure_id' => $lastId2])->row();
		$this->aktifkan_member($last_user2, $get_paket);
		$bv_insert['bvjaringan_left'] = 0;
		$bv_insert['bvjaringan_right'] = 0;
		$bv_insert['bvjaringan_userid'] = $lastId2;
		$this->db->insert('master_bvjaringan', $bv_insert);
		$this->bvmodel->insertBv($get_paket, $get_bv, $last_user2,'no');
	
		return true;
	}

	public function register_6($secureid='', $secure_data='', $get_bv='', $get_paket='')
	{

		$pin_1 = $this->paymentsmodel->createPinOnly($secureid,$secureid,'1','system','no_serial_active'); // anak kiri
		$secure_data['secure_upline'] = $secureid;
		$secure_data['secure_sponsor'] = $secureid;
		$secure_data['secure_posisi'] = 1;
		$secure_data['secure_jmlkiri'] = '1';
		$secure_data['secure_jmlkanan'] = '1';
		$secure_data['secure_pcc'] = 'left';
		$secure_data['secure_access'] = '2';
		$secure_data['secure_username'] = 'IWS'.$pin_1;
		$this->db->insert('master_secure', $secure_data);
		$id_upline1 = $this->db->insert_id();

		$insert_kaki['kaki_kiri'] = '0';
		$insert_kaki['kaki_kanan'] = '0';
		$insert_kaki['kaki_userid'] = $id_upline1;
		$this->db->insert('master_kaki', $insert_kaki);

		$last_user1 = $this->db->get_where('master_secure', ['secure_id' => $id_upline1])->row();
		$this->aktifkan_member($last_user1, $get_paket);
		$bv_insert['bvjaringan_left'] = 0;
		$bv_insert['bvjaringan_right'] = 0;
		$bv_insert['bvjaringan_userid'] = $id_upline1;
		$this->db->insert('master_bvjaringan', $bv_insert);
		$this->bvmodel->insertBv($get_paket, $get_bv, $last_user1,'no');

		$this->register_2($id_upline1, $secure_data, $get_bv);
		// 

		$pin_2 = $this->paymentsmodel->createPinOnly($secureid,$secureid,'2','system','no_serial_active'); // anak kanan
		$secure_data['secure_upline'] = $secureid;
		$secure_data['secure_sponsor'] = $secureid;
		$secure_data['secure_posisi'] = 2;
		$secure_data['secure_jmlkiri'] = '1';
		$secure_data['secure_jmlkanan'] = '1';
		$secure_data['secure_access'] = '2';
		$secure_data['secure_pcc'] = 'right';
		$secure_data['secure_username'] = 'IWS'.$pin_2;
		$this->db->insert('master_secure', $secure_data);
		$id_upline2 = $this->db->insert_id();

		$insert_kaki['kaki_kiri'] = '0';
		$insert_kaki['kaki_kanan'] = '0';
		$insert_kaki['kaki_userid'] = $id_upline2;
		$this->db->insert('master_kaki', $insert_kaki);


		$last_user2 = $this->db->get_where('master_secure', ['secure_id' => $id_upline2])->row();
		$this->aktifkan_member($last_user2, $get_paket);
		$bv_insert['bvjaringan_left'] = 0;
		$bv_insert['bvjaringan_right'] = 0;
		$bv_insert['bvjaringan_userid'] = $id_upline2;
		$this->db->insert('master_bvjaringan', $bv_insert);
		$this->bvmodel->insertBv($get_paket, $get_bv, $last_user2,'no');

		$this->register_2($id_upline2,$secure_data, $get_bv);
	
		return true;
	}

	public function save_reseller($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Reseller Berhasil di '.humanize(post('status'));
		
	
		if ($return['status']){
			$this->db->where('reseller_id', post('id'));
			$object['reseller_status'] = post('status');
			$this->db->update('sc_reseller', $object);
			$return['type'] = 'success';
			
		}
	
		return $return;
	}

	public function save_invite($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Gagal Menyimpan';
		
		if ($return['status']){
			$objects['undangan_status'] = post('status');
			$objects['undangan_for'] = post('pin');
			$objects['undangan_name'] = post('name');
			$this->db->where('undangan_id', post('id'));
			$this->db->update('master_undangan', $objects);

			$return['type'] = 'success';
			$return['message'] = 'Tersimpan';
		}
	
		return $return;
	}

	public function get_user($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'User Tidak Ditemukan';
		
		$this->db->join('master_member', 'member_id = secure_member_id', 'left');
		$this->db->where('secure_username', 'IWS'.post('iws'));
		$cek = $this->db->get('master_secure');

		if ($return['status']){
			$user = $cek->row();
			$return['name'] = $user->member_nama;
			$return['secureid'] = $user->secure_id;
			$return['type'] = 'success';
			$return['message'] = '';
		}
	
		return $return;
	}

	public function new_invite($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Gagal Menyimpan';
		
		if ($return['status']){
			$objects['undangan_theme'] = post('event');
			$objects['undangan_code'] = strtoupper('HYPNO'.(random_string('alnum', 6)));
			$objects['undangan_secure_id'] = post('secure_id');
			$objects['undangan_for'] = 'IWS'.post('pin');
			$objects['undangan_name'] = post('name');
			$this->db->insert('master_undangan', $objects);

			$return['type'] = 'success';
			$return['message'] = 'Tersimpan';
		}
	
		return $return;
	}

	public function aktifkan_member_vakum($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = 'Sukses';
	
		if ($return['status']){
			$vakum['vakum_status'] = 'sukses';
			$this->db->where('vakum_secureid', post('id'));
			$this->db->where('vakum_status', 'pending');
			$this->db->update('master_vakum', $vakum);

			$secure['secure_last_login'] = date('Y-m-d');
			$this->db->where('secure_id', post('id'));
			$this->db->update('master_secure', $secure);

			$return['type'] = 'success';
			$return['message'] = 'Sukses Aktifkan Member';
		}
	
		return $return;
	}


	// public function perhitunganpayout_lama($value='')
	// {
	// 	$this->db->order_by('bonustemp_id', 'desc');
  //   $get = $this->db->get('master_bonustemp');
  //   $histori = $get->result_array();
  //   $data_bonus = $get->result();

  //   // Get omset Hari Ini
  //   $tanggal_omset = $get->row()->bonustemp_created;
  //   $omset = $this->cek_omzet($tanggal_omset);

  //   if ($omset > 0){
  //     // Get index maksimum bonus pasangan;
  //     $indexxxxxxx = option('index_bonus');
  //     $indexnya = 51.25;
  //     if ($indexxxxxxx != ''){
  //       $indexnya = $indexxxxxxx; 
  //     }
  //     $indexbonus = ($indexnya/100 * $omset);
	// 		$return = 'Omset '.uang($omset)."<br>";
	// 		$return .= 'Index '.uang($indexbonus)."<br>";
  //     $total_bonus = 0;
  //     $sisa_bonus = 0;
  //     $penerima_bonus_200 = 0;
	// 		$penerima_bonus_400 = 0;
  //     foreach ($data_bonus as $bonustemp) {
  //       if ($bonustemp->bonustemp_type == 'P'){
  //         $total_bonus += $bonustemp->bonustemp_amount;
  //       }
  //       if ($bonustemp->bonustemp_amount == '200000'){
  //       	$penerima_bonus_200++;
  //       }else{
  //       	$penerima_bonus_400++;
  //       }
  //     }

  //     $return .= 'Jumlah Penerima 200.000 = '.$penerima_bonus_200."<br>";
  //     $return .= 'Jumlah Penerima 400.000 = '.$penerima_bonus_400."<br>";

  //     // Cek apakah bonus lebih dari perkiraan index bonus
  //     if ($total_bonus < $indexbonus){
  //       // Semua member mendapatkan bonus pasangan sesuai dengan amount awal
  //       $return .= 'Bonus Tetap sesuai 200.000 dan 400.000'."<br>";
  //       $return .= "Total Bonus = ".$total_bonus."<br>";
  //       $return .= "Total Payout = ".($total_bonus/100)."<br>";
  //     }else{
  //       $bonus200=0;
  //       $bonus400=0;
  //       $totalbonus200400 = 0;

  //       foreach ($data_bonus as $bonus) {
  //         if ($bonus->bonustemp_amount == '200000'){
  //           $bonus200++;
  //         }else{
  //           $bonus200=$bonus200+2;
  //         }
  //       }

  //       $nominal_bonus = floor($indexbonus/$bonus200);

  //       $totalharga = ceil($nominal_bonus);
  //       $minus_amiunt = substr($totalharga,-3);
  //       $amountbonus_200 = $nominal_bonus - $minus_amiunt;
        
  //       foreach ($data_bonus as $bonus) {
  //       	$sisa_bonus += $minus_amiunt;
  //         if ($bonus->bonustemp_amount == '200000'){
  //           // cek flashout member
  //           $this->db->where('DATE(bonus_date)', date('Y-m-d'));
  //           $this->db->where('bonus_secureid', $bonus->bonustemp_secureid);
  //           $this->db->where('bonus_name', 'PASANGAN');
  //           $this->db->select_sum('bonus_amount');
  //           $query  = $this->db->get('master_bonus')->row();

  //           $sisa_flashout  = 2000000 - $query->bonus_amount;

  //           if ($sisa_flashout >= $amountbonus_200){
  //             $totalbonus200400 += $amountbonus_200;
  //           }else{
  //             if ($sisa_flashout > 0){
  //               $totalbonus200400 += $sisa_flashout;
  //             }
  //           }
  //           // $penerima_bonus_200++;

  //         }else{
  //           $this->db->where('DATE(bonus_date)', date('Y-m-d'));
  //           $this->db->where('bonus_secureid', $bonus->bonustemp_secureid);
  //           $this->db->where('bonus_name', 'PASANGAN');
  //           $this->db->select_sum('bonus_amount');
  //           $query  = $this->db->get('master_bonus')->row();

  //           $sisa_flashout  = 4000000 - $query->bonus_amount;

  //           if ($sisa_flashout >= ($amountbonus_200*2)){
  //             $totalbonus200400 += ($amountbonus_200*2);
  //           }else{
  //             if ($sisa_flashout > 0){
  //               $totalbonus200400 += $sisa_flashout;
  //             }
  //           }
  //           // $penerima_bonus_400++;
  //         }
  //       }

        
  //       $return .= 'Nominal Bonus Payout 200.000 = '. uang($amountbonus_200)."<br>"; 
  //       $return .= 'Nominal Bonus Payout 400.000 = '. uang($amountbonus_200*2)."<br>";
  //       $return .= "Total Bonus = ".uang($totalbonus200400)."<br>";
        
  //     }

  //     $return .= 'Sisa Hasil Pembulatan : '.$sisa_bonus."<br>";
  //   }

  //   return $return;
	// }

	public function transfer_bkk($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		
		if ($return['status']){
			$upda['keuanganjurnalumum_status'] = strtolower(post('mybutton'));
			$this->db->where('keuanganjurnalumum_id', post('id'));
			$this->db->update('office_keuanganjurnalumum', $upda);
			$return['type'] = 'success';
			$return['message'] = 'Set Ke '. post('mybutton');	
		}
	
		return $return;
	}
}

/* End of file  */
/* Location: ./application/models/ */