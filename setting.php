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

?>