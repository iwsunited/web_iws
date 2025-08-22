
<?php
	$this->db->join('master_themeundangan', 'themeundangan_id = undangan_theme', 'left');
	$this->db->where('undangan_code', $code);
	$cek = $this->db->get('master_undangan');
	if ($cek->num_rows() == 0){
		redirect('empatkosongempat', 301);
	}else{
		$undangan = $cek->row();
	}

	use setasign\Fpdi\Fpdi;
	use setasign\Fpdi\PdfReader;

	require_once ('fpdf/fpdf.php');
	require_once ('fpdf/autoload.php');

	$pdf = new Fpdi();
	$pdf->SetTitle('Undangan Training : '.$undangan->undangan_name);
	$pageCount = $pdf->setSourceFile("assets/uploads/others/".$undangan->themeundangan_file);

	$setting_font = json_decode($undangan->themeundangan_font)->font;
	$setting_style = json_decode($undangan->themeundangan_font)->style;
	$setting_size = json_decode($undangan->themeundangan_font)->size;
	$setting_color = json_decode($undangan->themeundangan_font)->color;
	$setting_x = $undangan->themeundangan_x;
	$setting_y = $undangan->themeundangan_y;


	for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
    $tplIdx = $pdf->importPage($pageNo);
    $pdf->AddPage();
    $pdf->useTemplate($tplIdx, 0, 0, $undangan->themeundangan_setting);
    if ($pageNo == 1){
    	$pdf->SetFont($setting_font,$setting_style,$setting_size);
			$pdf->SetTextColor($setting_color->R, $setting_color->G, $setting_color->B);
			$pdf->SetXY($setting_x, $setting_y);
			$pdf->Write(0, humanize($undangan->undangan_name));


			$pdf->SetFont($setting_font,$setting_style,$setting_size);
			$pdf->link($setting_x+30, $setting_y+90, 70, 10, base_url('undangan/pay/'.$code));


    }
	}
	
	$pdf->Output();

?>