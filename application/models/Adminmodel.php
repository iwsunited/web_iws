<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Adminmodel extends CI_Model {

	public $variable;

	public function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('type') != 'admin') {
			redirect('main/empatkosongempat','refresh');
		}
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
		$this->db->insert_batch('master_amenu', $dataInsert);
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
		$this->db->insert_batch('master_amenu', $insertDewe);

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

	public function konfirmasi_pembelian($value='')
	{
		$return['status'] = true;
		$return['type'] = 'error';
		$return['message'] = '';
		$return['csrf_data'] = $this->security->get_csrf_hash();
	
		if ($return['status']){
			$object['sale_status'] = post('status_pembelian');
			$this->db->where('sale_id', post('sale_id'));
			$this->db->update('master_sale', $object);

			$this->db->where('sale_id', post('sale_id'));
			$this->db->join('master_secure', 'secure_id = sale_secureid', 'left');
			$this->db->join('master_member', 'member_id = secure_member_id', 'left');
			$user = $this->db->get('master_sale')->row();

			$get_bv = 0;
			foreach (json_decode($user->sale_datapembelian) as $item) {
				$get_bv += $item->bv;
			}
			//echo $get_bv;
			if (post('status_pembelian') == 'sukses'){
				// check apabila member baru
				if ($user->secure_serial == 'no_serial'){
					$this->aktifkan_member($user, $get_bv);
				}
				// kirim bv
				$this->bvmodel->insertBv($get_bv, $user->secure_id);
				// kirim bonus sponsor dan pasangan
				$this->bonusmodel->add_bonus($user);
			}

			$return['type'] = 'success';
			$return['message'] = 'Status Berubah';
		}
	
		return $return;
	}

	public function aktifkan_member($user, $bv)
	{

		$pin_tanpa_iws = explode('IWS', $user->secure_username)[1];
		$this->db->where('pin_id', $pin_tanpa_iws);
		$get_serial = $this->db->get('master_pin')->row()->pin_serial;

		$update_pin['pin_status'] = 'aktif';
		$update_pin['pin_jenis'] = 'Perusahaan';
		$this->db->where('pin_id', $pin_tanpa_iws);
		$this->db->update('master_pin', $update_pin);
		
		if ($bv < 2000){
			$paket = 0;
		}else if ($bv < 4000){
			$paket = 1;
		}else if ($bv < 5000){
			$paket = 2;
		}else{
			$paket = 3;
		}
		$update_secure['secure_serial'] = $get_serial;
		$update_secure['secure_access'] = '2';
		$update_secure['secure_paket'] = $paket;
		$this->db->where('secure_id', $user->secure_id);
		$this->db->update('master_secure', $update_secure);
	}

}

/* End of file  */
/* Location: ./application/models/ */