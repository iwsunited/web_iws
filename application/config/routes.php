<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['page'] 											= 'main';
$route['page/(:any)'] 							= 'main/index/$1/page';
$route['adminpage/(:any)'] 					= 'main/index/$1/adminpage';
$route['adminpage/(:any)/(:any)'] 	= 'main/index/$1/adminpage/$2';
$route['networktree'] 							= 'main/networktree';
$route['networktest'] 							= 'main/networktest';
$route['networktest/(:any)'] 				= 'main/networktest/$1';
$route['networktree/(:any)']				= 'main/networktree/$1';
$route['register/(:any)/(:any)/(:any)']		= 'main/register/$1/$2/$3';
$route['userdata/(:any)']				 		= 'user/getmodel/usermodel/$1';
$route['shopdata/(:any)']				 		= 'user/getmodel/shopmodel/$1';
$route['rspdata/(:any)']				 		= 'user/getmodel/rspmodel/$1';
$route['ongkirmodel/(:any)']				= 'user/getmodel/ongkirmodel/$1';
$route['chatdata/(:any)']				 		= 'user/getmodel/chatmodel/$1';
$route['admindata/(:any)']				 	= 'admin/postdata/adminmodel/$1';
$route['kode_etik']									= 'main/index/kode_etik/page';
$route['perhitungan_kok']						= 'admin/postdata/perhitunganmodel/running';
$route['hitungdata/(:any)']					= 'admin/postdata/perhitunganmodel/$1';
$route['persentase']								= 'admin/postdata/adminmodel/persen_index_bonus';
$route['cek_upline/(:any)']					= 'user/getmodel/jaringanmodel/get_upline_keatas/$1';
$route['isaldodata/(:any)']					= 'user/getmodel/isaldomodel/$1';
$route['evidata/(:any)']						= 'user/getmodel/evimodel/$1';
$route['snap/(:any)']								= 'aspi/index/$1';
$route['snap/(:any)/(:any)']				= 'aspi/index/$1/$2';

$route['paymentdata/(:any)'] 				= 'payment/apis/paymentsmodel/$1';
$route['adminmodal/(:any)'] 				= 'admin/modal/$1';
$route['usermodal/(:any)'] 					= 'user/modal/$1';

$route['undangan/(:any)'] 					= 'main/index/undangan/$1';
$route['undangan/pay/(:any)'] 			= 'main/index/undangan/pay/$1';

$route['openapi/v1.0/utilities/signature-auth'] 			= 'openapi/make_signature/';
$route['openapi/v1.0/utilities/verify_signature'] 			= 'openapi/verify/';
$route['openapi/v1.0/access-token/b2b'] 				= 'openapi/token/';
$route['openapi/v1.0/transfer-va/inquiry'] 			= 'openapi/inquiry/';
$route['openapi/v1.0/transfer-va/payment'] 			= 'openapi/pay_va/';
$route['openapi/v1.0/transfer-va/status'] 			= 'openapi/status/';

$route['bcatest/(:any)'] 			= 'bca/test/$1';

$route['default_controller'] = 'main';
$route['404_override'] = 'main/empatkosongempat';
$route['translate_uri_dashes'] = FALSE;
