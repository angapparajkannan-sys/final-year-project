<?php
define('APP_NAME', 'On Duty Request & Approval System');
// Change this line:
// define('BASE_URL', '/od-request-system');

// To this:
define('BASE_URL', '/OD-Application/od-request-system');// change if folder differs

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'od_request_system');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('Asia/Kolkata');

ini_set('display_errors', '0');
error_reporting(E_ALL);