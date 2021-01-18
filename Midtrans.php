<?php
/** 
 * Check PHP version.
 */
if (version_compare(PHP_VERSION, '5.4', '<')) {
    throw new Exception('PHP version >= 5.4 required');
}

// Check PHP Curl & json decode capabilities.
if (!function_exists('curl_init') || !function_exists('curl_exec')) {
    throw new Exception('Midtrans needs the CURL PHP extension.');
}
if (!function_exists('json_decode')) {
    throw new Exception('Midtrans needs the JSON PHP extension.');
}

// Configurations
require_once dirname(__FILE__) . '/assets/midtrans/Config.php';

// Midtrans API Resources
require_once dirname(__FILE__) . '/assets/midtrans/Transaction.php';

// Plumbing
require_once dirname(__FILE__) . '/assets/midtrans/ApiRequestor.php';
require_once dirname(__FILE__) . '/assets/midtrans/SnapApiRequestor.php';
require_once dirname(__FILE__) . '/assets/midtrans/Notification.php';
require_once dirname(__FILE__) . '/assets/midtrans/CoreApi.php';
require_once dirname(__FILE__) . '/assets/midtrans/Snap.php';

// Sanitization
require_once dirname(__FILE__) . '/assets/midtrans/Sanitizer.php';