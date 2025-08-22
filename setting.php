<?php 
define('APP_NAME', 'IWS UNITED');
define('APP_CURNAME', 'INDONESIA WIJAYA SEJAHTERA GLOBAL ASIA');
define('APP_PTNAME', 'PT. Indonesia Wijaya Sejahtera Global Asia');

define('CNF_APPNAME','IWS United');
define('CNF_APPDESC','INDONESIA WIJAYA SEJAHTERA GLOBAL ASIA');
define('CNF_GROUP','3');
define('CNF_ACTIVATION','Confirmation');
define('CNF_REGIST','true');
define('CNF_FRONT','true');
define('CNF_THEME','Xtreme Admin');
define('CNF_THEMELINK','https://demos.wrappixel.com/premium-admin-templates/bootstrap/xtreme-bootstrap/package/html/ltr/pages-profile.html');
define('CNF_MULTILANG','1');
define('CNF_PT_NAME', 'PT. INDONESIA WIJAYA SEJAHTERA GLOBAL ASIA');
define('CNF_ADDRESS', 'Nambangan, Ngadiluwih, Kediri');
define('CNF_PHONE', '(+62) 81-334096660');
define('CNF_PHONE2', '(+62) 354-4740699');
define('CNF_EMAIL', 'indo.wijaya.adm@gmail.com');
define('CNF_YOUTUBE', 'https://www.youtube.com/channel/UCa6j2aSFK71Sdi4eJ7ekhgw');
define('CNF_FACEBOOK', 'https://www.facebook.com/IWS-United-333716957502588/');
define('CNF_KODE_TELP', '+62');


//Raja Ongkir
define('CNF_APIRAJAONGKIR', '470bea2030759c6b6b9014fa7354fba0');


// Midtrans
define('MIDTRANS_MERCHANT_ID' , 'G477670297');
define('MIDTRANS_PRODUCTIONS' , false);
define('ADMIN_PENGAMBILAN','8');

define('NAMA_BONUS_RO','REPEAT ORDER');
define('NAMA_BONUS_MATCHING_RO','MATCHING REPEAT ORDER');
define('NAMA_BONUS_SPONSOR_RO','SPONSOR REPEAT ORDER');

if (MIDTRANS_PRODUCTIONS == false){
	define('MIDTRANS_SNAP', 'https://app.sandbox.midtrans.com/snap/snap.js');
	define('MIDTRANS_CLIENT_KEY' , 'SB-Mid-client-ceiGWt219qDZxKFX');
	define('MIDTRANS_SERVER_KEY' , 'SB-Mid-server-4vcpu810eeV0aS46XgECv9GZ');
}else{
	define('MIDTRANS_SNAP', 'https://app.midtrans.com/snap/snap.js');
	define('MIDTRANS_CLIENT_KEY' , 'Mid-client-6FZ-El1C4tyvQVVM');
	define('MIDTRANS_SERVER_KEY' , 'Mid-server-CvP3PX6JCcGEqvnec0CdqIl7');
}

define('BCA_PRODUCTIONS' , false);

if (BCA_PRODUCTIONS == false){
	define('BCA_URL_inquiry', 'https://devapi.klikbca.com:8443');
	define('BCA_ClientID_inquiry', '320a67c9-9fe9-4a45-ae48-e1414d27f711');
	define('BCA_ClientSecret_inquiry', '1749e028-dd0b-4f89-baa9-b6c2ea356821');
	define('BCA_URL', 'https://devapi.klikbca.com:9443');
	define('BCA_ClientID', '1d68d593-b8ca-4e21-94e5-126959bb1bd4');
	define('BCA_ClientSecret', '5de575f0-1863-4f3f-bc8a-af591d710999');
	define('BCA_ChannelId', '95231');
	define('BCA_Corp', 'UATCORP001');
	define('BCA_Prefix', '13769');
}else{
	define('BCA_URL', 'https://devapi.klikbca.com');
	define('BCA_ClientID', '3ed3a742-b3bc-42f2-969c-fa1b8eb1ba62');
	define('BCA_ClientSecret', 'c5b93ad6-dd5a-453d-8b4e-a07c0299dbdb');
	define('BCA_ChannelId', '95231');
	define('BCA_Corp', 'UATCORP001');
	define('BCA_Prefix', '13769');

	// API Key       : b77cbfce-6f49-4ee5-a18d-859ce06011ef
	// API Secret    : edc9d02f-19b1-4425-a852-7abdc37fb643
	// Client ID     : 3ed3a742-b3bc-42f2-969c-fa1b8eb1ba62
	// Client Secret : c5b93ad6-dd5a-453d-8b4e-a07c0299dbdb
}


/*
API KEY 			: f6b98c69-e2a8-4d76-a67a-adc37cbf8ae6
API SECRET 		: 1856243d-d72c-480b-a426-fb3db36ea655

OAuth
ClientID 			: 7ea6bed2-0be2-409e-adfb-f344d60f9017
ClientSecret 	:	a8fcb295-7d44-4981-890c-c9c87c4480f7
*/

?>