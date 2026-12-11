<?php
// Edit these values for your server (XAMPP defaults shown)
define('DB_HOST','localhost');
define('DB_NAME','hotel_staycation_db');
define('DB_USER','root');
define('DB_PASS','');
define('BASE_URL','/hotel_staycation'); // use '' if deployed at domain root
date_default_timezone_set('Asia/Manila');
ini_set('display_errors','1'); ini_set('log_errors','1'); ini_set('error_log',__DIR__.'/../logs/error.log');
