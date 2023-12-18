<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	function is_connected($value='')
	{
	    $connected = @fsockopen("google.com", 80); 
	    if ($connected){
	        $is_conn = true; //action when connected
	        fclose($connected);
	    }else{
	        $is_conn = false; //action in connection failure
	    }
	    return $is_conn;
	}

	function set_title($title) {
	    $ci =& get_instance();
	    $ci->header_title = $title;
	}

	function set_active($title = 'index') {
	    $ci =& get_instance();
	    $ci->active_link = $title;
	}

	function get_active() {
	    $ci =& get_instance();
	    return $ci->active_link;
	}

	function set_before($title) {
	    $ci =& get_instance();
	    $ci->before_title = $title;
	}


	function medal($value='')
	{
		if ($value == '1'){
			return '<i class="ti-star"></i>';
		}else if ($value == '2'){
			return '<i class="ti-medall"></i>';
		}else if ($value == '3'){
			return '<i class="ti-cup"></i>';
		}else {
			return '<i class="ti-crown"></i>';  
		}
	}

	function getAddress($value='', $by = 'subdistrict')
	{
		$ci =& get_instance();
		$get = $ci->db->get_where('master_'.$by, [$by.'_id' => $value])->row_array();
		$ret = ($by == 'city')? $get[$by.'_type'] : '';
		$name = ($by == 'provinsi')? $get[$by.'_nama'] : $get[$by.'_name'];
		$ret .= ' '. $name;
		return $ret;
	}
	
	function reseller_type($typs = '1'){
		if ($typs == '1'){$model='Gold';}else if($typs == '2'){$model='Silver';}else{$model='Stockis';}
		return $model;
	}

	function get_before() {
	    $ci =& get_instance();
	    $ret = '';
	    if (isset($ci->before_title)){
	    	$ret = $ci->before_title;
	    }
	    return $ret;
	}

	function get_title() {
	    $ci =& get_instance();
	    return $ci->header_title;
	}

	function the_counter($api='')
	{
		$ci =& get_instance();

		$ci->db->where('YEAR(counter_month)', date('Y'));
		$ci->db->where('MONTH(counter_month)', date('m'));
		$ci->db->where('counter_api', $api);
		$cek = $ci->db->get('master_counter');
		
		if ($cek->num_rows() > 0){
			$counter = $cek->row()->counter_count+1;
			$ci->db->where('counter_api', $api);
			$ci->db->where('YEAR(counter_month)', date('Y'));
			$ci->db->where('MONTH(counter_month)', date('m'));
			$update['counter_count'] = $counter;
			$update['counter_month'] = date('Y-m-d');
			$ci->db->update('master_counter', $update);
		}else{
			$counter = 1;
			$inse['counter_api'] = $api;
			$inse['counter_count'] = $counter;
			$inse['counter_month'] = date('Y-m-d');
			$ci->db->insert('master_counter', $inse);
		}
	}

	function random_code($length='10')
	{
		$characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
	}


	function userid()
	{
		$CI =& get_instance();
		return $CI->session->userdata('member_id');
	}

	function secureid()
	{
		$CI =& get_instance();
		return $CI->session->userdata('secure_id');
	}

	function userdata( $where_data = null )
	{
		$CI =& get_instance();

		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :

				$CI->db->where( $key , $value);

			endforeach;
		else:

			$CI->db->where('secure_id', secureid() );

		endif;
		$CI->db->join('master_secure', 'secure_member_id = member_id', 'left');
		$CI->db->join('master_bv', 'bv_userid = secure_id', 'left');
		$get 	= $CI->db->get('master_member');
		if ( $get->num_rows() == 1 ) {
			
			return $get->row();
			
		} else if ( $get->num_rows() > 1 ) {

			return $get->row();

		}
	}

	function karyawandata( $where_data = null )
	{
		$CI =& get_instance();

		if ( $where_data != null ):
			foreach ($where_data as $key => $value) :

				$CI->db->where( $key , $value);

			endforeach;
		else:

			$CI->db->where('karyawan_id', userid() );

		endif;
		$get 	= $CI->db->get('master_karyawan');
		if ( $get->num_rows() == 1 ) {
			
			return $get->row();
			
		} else if ( $get->num_rows() > 1 ) {

			return $get->row();

		}
	}

	if ( ! function_exists('option'))
	{

		function option($option_name ='null')
		{
			$CI 	=& get_instance();
			$get 	= $CI->db->get_where('master_options', array('option_name' => $option_name) );
			if ( $get->num_rows() == 1 ) {
				return $get->row()->option_value;
			}
		}
	}

	if ( ! function_exists('option_update'))
	{

		function option_update($option_name ='null', $update = '')
		{
			$CI 	=& get_instance();
			$get 	= $CI->db->get_where('master_options', array('option_name' => $option_name) );
			if ( $get->num_rows() == 1 ) {
				$CI->db->where('option_name', $option_name);
				$CI->db->update('master_options', ['option_value' => $update]);
			}
		}

	}

	function bastp($nomer){
		$jumlah = strlen($nomer);
		$return = '';
		for ($i=$jumlah; $i < 6; $i++) { 
			$return .= '0';
		}
		return $return .= $nomer;
	}

	if ( ! function_exists( 'post' ) ) {

		function post( $key = null )
		{
			$return     = null;
			if( $key != null ){

				$CI =& get_instance();
				$return     = $CI->input->post( $key );

			}

			return $return;

		}
	}

	if ( ! function_exists( 'get' ) ) {

		function get( $key = null )
		{
			$return     = null;
			if( $key != null ){

				$CI =& get_instance();
				$return     = $CI->input->get( $key );

			}

			return $return;

		}
	}

	if ( ! function_exists( 'uang' ) ) {

		function uang( $uang = null, $delimeter = '' )
		{
			$delimeter = ($delimeter == '')? 'Rp. ' : '';
			return $delimeter.number_format($uang,0,',','.');

		}
	}

	if (! function_exists('bv_number')){
		function bv_number($n, $precision = 3) {
	    if ($n < 10000) {
	    	$n_format = number_format($n,0,',','.');
	    }else if ($n < 1000000) {
        // Anything less than a million
        $n_format = number_format($n/1000,0,',','.').' Rb';
	    } else if ($n < 1000000000) {
        // Anything less than a billion
        $n_format = number_format($n / 1000000, $precision, ',','.') . ' Jt';
	    } else {
        // At least a billion
        $n_format = number_format($n / 1000000000, $precision, ',','.') . ' Mil';
	    }

	    return $n_format;
	  }
	}


	if ( ! function_exists( 'angka' ) ) {

		function angka( $nominal = null )
		{
			return number_format($nominal,0,',','.');

		}
	}

	if ( ! function_exists( 'rsp' ) ) {

		function rsp( $nominal = null )
		{
			return number_format($nominal,2,',','.').' RSP';

		}
	}

	if ( ! function_exists( 'makeNotif' ) ) {
		function makeNotif($text='',$to = '1', $from = 'admin', $url='')
	  {
	  	$field = ($from == 'admin')? 'notif_secureid' : 'notif_adminid';
	  	$CI =& get_instance();
	  	$obje['notif_text'] = $text;
	  	$obje[$field] = $to;
	  	$obje['notif_url'] = $url;
	  	$CI->db->insert('master_notif', $obje);
	  }
	}

	if ( ! function_exists( 'alert' ) ) {
		function alert($task, $message)
	  {
	    if ($task == 'error') {
	      $alert = '<div class="alert alert-danger msg"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-exclamation-circle"></i> ' . $message . ' </div>';
	    } elseif ($task == 'success') {
	      $alert = '<div class="alert alert-success msg"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-check-circle"></i> ' . $message . ' </div>';
	    } elseif ($task == 'warning') {
	      $alert = '<div class="alert alert-warning msg"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-exclamation-triangle"></i> ' . $message . ' </div>';
	    } else {
	      $alert = '<div class="alert alert-info msg"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info"></i> ' . $message . ' </div>';
	    }
	    return $alert;
	  }
	}
	
	if ( ! function_exists( 'newID' ) ) {
		function newID($pin_number = '')
	  {
	    return 'IWS' . $pin_number;
	  }
	}

	if ( ! function_exists( 'sendNotifMessage' ) ) {
		function sendNotifMessage($to='', $title='' , $message = '', $pin='', $mode='')
		{
			$CI 	=& get_instance();
			$object = array(
				'message_from'      => 1,
				'message_to'        => $to,
				'message_pin'       => $pin,
				'message_judul'     => $title,
				'message_text'      => $message,
				'message_mode'      => $mode);
			$CI->db->insert('master_message', $object);
		}
	}

	if ( ! function_exists( 'verified_status' ) ) {
		function verified_status($id='')
		{
			$CI 	=& get_instance();
			$user = ($id == '')? secureid() : $id;
			$ret = false;
			$get = $CI->db->get_where('master_ktp', ['ktp_secureid' => $user]);

			if ($get->num_rows() == 0){
				$ret = '-';
			}else{
				$gets = $get->row();
				$ret = $gets->ktp_status;
			}
			return $ret;
		}
	}

	function sc_url($value='')
	{
		return 'https://skincare.iwsunited.net/'.$value;
	}

	if( ! function_exists('relative_time'))
	{
	    function relative_time($datetime)
	    {
	        $CI =& get_instance();
	        $CI->lang->load('date');

	        if(!is_numeric($datetime))
	        {
	            $val = explode(" ",$datetime);
	           $date = explode("-",$val[0]);
	           $time = explode(":",$val[1]);
	           $datetime = mktime($time[0],$time[1],$time[2],$date[1],$date[2],$date[0]);
	        }

	        $difference = time() - $datetime;
	        $periods = array("second", "minute", "hour", "day", "week", "month", "year", "decade");
	        $lengths = array("60","60","24","7","4.35","12","10");

	        if ($difference >= 0) 
	        { 
	            $ending = $CI->lang->line('date_ago');
	        } 
	        else 
	        { 
	            $difference = -$difference;
	            $ending = $CI->lang->line('date_to_go');
	        }
	        for($j = 0; $difference >= $lengths[$j]; $j++)
	        {
	            $difference /= $lengths[$j];
	        } 
	        $difference = round($difference);

	        if($difference != 1) 
	        { 
	            $period = strtolower($CI->lang->line('date_'.$periods[$j].'s'));
	        } else {
	            $period = strtolower($CI->lang->line('date_'.$periods[$j]));
	        }

	        return "$difference $period $ending";
	    }


	} 
	