<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['page'] 										= 'main';
$route['page/(:any)'] 							= 'main/index/$1/page';
$route['adminpage/(:any)'] 					= 'main/index/$1/adminpage';
$route['adminpage/(:any)/(:any)'] 					= 'main/index/$1/adminpage/$2';
$route['networktree'] 							= 'main/networktree';
$route['networktest'] 							= 'main/networktest';
$route['networktest/(:any)'] 				= 'main/networktest/$1';
$route['networktree/(:any)']				= 'main/networktree/$1';
$route['register/(:any)/(:any)']		= 'main/register/$1/$2';
$route['userdata/(:any)']				 		= 'user/getmodel/usermodel/$1';
$route['shopdata/(:any)']				 		= 'user/getmodel/shopmodel/$1';
$route['ongkirmodel/(:any)']				= 'user/getmodel/ongkirmodel/$1';
$route['chatdata/(:any)']				 		= 'user/getmodel/chatmodel/$1';
$route['admindata/(:any)']				 	= 'admin/postdata/adminmodel/$1';
$route['kode_etik']									= 'main/index/kode_etik/page';
$route['perhitungan']								= 'admin/postdata/perhitunganmodel/running';
$route['withdraw_rsp']								= 'admin/postdata/perhitunganmodel/withdraw_rsp';
$route['cek_upline/(:any)']					= 'user/getmodel/jaringanmodel/get_upline_keatas/$1';

$route['paymentdata/(:any)'] 				= 'payment/apis/paymentsmodel/$1';
$route['adminmodal/(:any)'] 					= 'admin/modal/$1';

$route['default_controller'] = 'main';
$route['404_override'] = 'main/empatkosongempat';
$route['translate_uri_dashes'] = FALSE;
