<?php
	session_start();
	date_default_timezone_set('Asia/Tehran');
	if(isset($_SERVER['HTTP_ACCEPT_ENCODING']) && substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')) ob_start('ob_gzhandler'); else ob_start();
	require_once 'application/config/config.php';
	require_once 'application/config/autoload.php';
	require_once 'libraries/jdf.php'; 
	require_once 'libraries/general.php'; 	
	$app = new Application();
	ob_end_flush();	
?>