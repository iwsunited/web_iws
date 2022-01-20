<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Import extends CI_Controller {

  public function index()
  {
    $data['title'] = 'Import Excel';
    $data['mutasi'] = $this->db->get('bni_excel')->result();
    $this->load->view('import/index', $data);
  }

  public function create()
  {
    $data['title'] = "Upload File Excel";
    $this->load->view('import/create', $data);
  }

  public function truncate()
  {
  	$this->db->truncate('bni_excel');
  	$data['title'] = "Upload File Excel";
  	$data['mutasi'] = $this->db->get('bni_excel')->result();
  	$this->load->view('import/index', $data);
  }

  public function formatuang($value='')
  {
  	$uang1 = str_replace(',', '', $value);
    $uang = str_replace('.00', '', $uang1);
    return $uang;
  }

  public function excel()
  {
    if(isset($_FILES["file"]["name"])){
        // upload
      $file_tmp = $_FILES['file']['tmp_name'];
      $file_name = $_FILES['file']['name'];
      $file_size =$_FILES['file']['size'];
      $file_type=$_FILES['file']['type'];
      // move_uploaded_file($file_tmp,"uploads/".$file_name); // simpan filenya di folder uploads
      
      $object = PHPExcel_IOFactory::load($file_tmp);

      foreach($object->getWorksheetIterator() as $worksheet){

        $highestRow = $worksheet->getHighestRow();
        $highestColumn = $worksheet->getHighestColumn();

        for($row=17; $row<=$highestRow; $row++){

          $post_date = $worksheet->getCellByColumnAndRow(7, $row)->getValue(); // H
          $branch = $worksheet->getCellByColumnAndRow(8, $row)->getValue(); // I
          $jurnal = $worksheet->getCellByColumnAndRow(11, $row)->getValue(); // L
          $desc = $worksheet->getCellByColumnAndRow(12, $row)->getValue(); // M
          $amount = $worksheet->getCellByColumnAndRow(21, $row)->getValue(); // V
          $d_c = $worksheet->getCellByColumnAndRow(23, $row)->getValue(); // X
          $balance = $worksheet->getCellByColumnAndRow(24, $row)->getValue(); // Y
          if ($jurnal != ''){
          	$date = DateTime::createFromFormat('d/m/Y H.i.s', $post_date);
          	
	          $data[] = array(
	          	'id' 					=> '',
	            'post_date'   => $date->format('Y-m-d H:i:s'),
	            'branch'      => $branch,
	            'jurnal'      => $jurnal,
	            'desc'        => $desc,
	            'amount'      => $this->formatuang($amount),
	            'd_c'         => ($d_c == 'D')? 'Debit' : 'Credit',
	            'balance'     => $this->formatuang($balance),
	          );
	        }

        } 
      }
      $this->db->insert_batch('bni_excel', $data);

      $message = array(
          'message'=>'<div class="alert alert-success">Import file excel berhasil disimpan di database</div>',
      );
      
      $this->session->set_flashdata($message);
      redirect('import');
    }else{
       $message = array(
          'message'=>'<div class="alert alert-danger">Import file gagal, coba lagi</div>',
      );
        
      $this->session->set_flashdata($message);
      redirect('import');
    }
  }

}

/* End of file Import.php */
/* Location: ./application/controllers/Import.php */