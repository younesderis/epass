<?php
		function encrypted($data='',$key='')
		{
			$encryption_key = base64_decode($key);
			// Generate an initialization vector
			$iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
			// Encrypt the data using AES 256 encryption in CBC mode using our encryption key and initialization vector.
			$encrypted = openssl_encrypt($data, 'aes-256-cbc', $encryption_key, 0, $iv);
			// The $iv is just as important as the key for decrypting, so save it with our encrypted data using a unique separator (::)
			return base64_encode($encrypted . '::' . $iv);
			
		}
		
		function decrypted($encrypted,$key)
		{
			// Remove the base64 encoding from our key
			$encryption_key = base64_decode($key);
			// To decrypt, split the encrypted data from our IV - our unique separator used was "::"
			list($encrypted_data, $iv) = explode('::', base64_decode($encrypted), 2);
			return openssl_decrypt($encrypted_data, 'aes-256-cbc', $encryption_key, 0, $iv);
			
		}
		
		function captcha()
		{
			if(isset($_SESSION['captcha'])) Session::delete('captcha');
			$token = substr(md5(uniqid(rand(), TRUE)),0,5);
			Session::set('captcha', strtolower($token));
			return $token;
		}
		function checkCaptcha()
		{
			if (isset($_POST["captcha"]) AND isset($_SESSION['captcha']) AND (strtolower($_POST["captcha"]) == $_SESSION['captcha'])) {
				return true;
			}
			return false;
		}
		function token(){
			if(isset($_SESSION['captcha'])) unset($_SESSION['token']);
			$token = md5(uniqid(rand(), TRUE));
			$_SESSION['token'] = strtolower($token);
			return $token;
		}
		function checkToken($token){
			if(isset($_SESSION['token']) AND  strtolower($token) == $_SESSION['token'])
			{
				return true;
			}else{
				return true;
			}
		}	
		function utf8StrLen($str) {
			return mb_strlen($str, 'UTF-8');
		}
			
		function year($year)
		{
			return jmktime(0,0,0,0,0,$year,-1);
		}	
		
		
		if(!function_exists('mime_content_type')) {

			function mime_content_type($filename) {

				$mime_types = array(

					'txt' => 'text/plain',
					'sql' => 'text/plain',
					'htm' => 'text/html',
					'html' => 'text/html',
					'php' => 'text/html',
					'css' => 'text/css',
					'js' => 'application/javascript',
					'json' => 'application/json',
					'xml' => 'application/xml',
					'swf' => 'application/x-shockwave-flash',
					'flv' => 'video/x-flv',

					// images
					'png' => 'image/png',
					'jpe' => 'image/jpeg',
					'jpeg' => 'image/jpeg',
					'jpg' => 'image/jpeg',
					'gif' => 'image/gif',
					'bmp' => 'image/bmp',
					'ico' => 'image/vnd.microsoft.icon',
					'tiff' => 'image/tiff',
					'tif' => 'image/tiff',
					'svg' => 'image/svg+xml',
					'svgz' => 'image/svg+xml',

					// archives
					'zip' => 'application/zip',
					'gzip' => 'application/zip',
					'rar' => 'application/x-rar-compressed',
					'exe' => 'application/x-msdownload',
					'msi' => 'application/x-msdownload',
					'cab' => 'application/vnd.ms-cab-compressed',

					// audio/video
					'mp3' => 'audio/mpeg',
					'qt' => 'video/quicktime',
					'mov' => 'video/quicktime',

					// adobe
					'pdf' => 'application/pdf',
					'psd' => 'image/vnd.adobe.photoshop',
					'ai' => 'application/postscript',
					'eps' => 'application/postscript',
					'ps' => 'application/postscript',

					// ms office
					'doc' => 'application/msword',
					'dot' => 'application/msword',

					'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
					'dotx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
					'docm' => 'application/vnd.ms-word.document.macroEnabled.12',
					'dotm' => 'application/vnd.ms-word.template.macroEnabled.12',

					'xls' => 'application/vnd.ms-excel',
					'xlt' => 'application/vnd.ms-excel',
					'xla' => 'application/vnd.ms-excel',
					'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
					'xltx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
					'xlsm' => 'application/vnd.ms-excel.sheet.macroEnabled.12',
					'xltm' => 'application/vnd.ms-excel.template.macroEnabled.12',
					'xlam' => 'application/vnd.ms-excel.addin.macroEnabled.12',
					'xlsb' => 'application/vnd.ms-excel.sheet.binary.macroEnabled.12',

					'ppt' => 'application/vnd.ms-powerpoint',
					'pot' => 'application/vnd.ms-powerpoint',
					'pps' => 'application/vnd.ms-powerpoint',
					'ppa' => 'application/vnd.ms-powerpoint',

					'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
					'potx' => 'application/vnd.openxmlformats-officedocument.presentationml.template',
					'ppsx' => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
					'ppam' => 'application/vnd.ms-powerpoint.addin.macroEnabled.12',
					'pptm' => 'application/vnd.ms-powerpoint.presentation.macroEnabled.12',
					'potm' => 'application/vnd.ms-powerpoint.template.macroEnabled.12',
					'ppsm' => 'application/vnd.ms-powerpoint.slideshow.macroEnabled.12',

					'mdb' => 'application/vnd.ms-access',

					// open office
					'odt' => 'application/vnd.oasis.opendocument.text',
					'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
				);
				$explode = explode('.',$filename);
				$ext = strtolower(array_pop($explode));
				if(array_key_exists($ext, $mime_types)) {
					return $mime_types[$ext];
				}elseif(function_exists('finfo_open')) {
					$finfo = finfo_open(FILEINFO_MIME);
					$mimetype = finfo_file($finfo, $filename);
					finfo_close($finfo);
					return $mimetype;
				}else {
					return 'application/octet-stream';
				}
			}
		}
		
		function apiREST($url,$headers = array(), $method = 'GET')
		{
			$curl = curl_init($url);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);		
			curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
			
			try
			{
				$result = curl_exec($curl);
				curl_close($curl);
				return $result;						
			}catch(Exception $ex)
			{
				return $ex->errorMessage();
			}
			return false;
		}
		
		function attach($valid_extension,$valid_size,$file,$error)
		{
						
			$file_name=$file["name"];
			$file_type=$file["type"];
			$file_tmp_name=$file["tmp_name"];
			$file_size=$file["size"];
			
			if(empty($file_name)) return null;
					
			$explode=explode('.',$file_name);
			$extention = strtolower(end($explode));
					
			if(!empty($file_name) and !empty($valid_extension) and !in_array($extention,$valid_extension)){
				
				$_SESSION["feedback_negative"][] = $error['extention'];
				return false;
			}
			
			if(!empty($file_name) && $file_size>$valid_size){
				$_SESSION["feedback_negative"][] = $error['size'];
				return false;
			}			
			
			$random_number      = UUID();
			$new_file_name 		= "$random_number.$extention"; 		
			return $new_file_name;
		}
		
		function upload($valid_extension,$valid_size,$file,$error,$name)
		{
						
			$file_name=$file["name"];
			$file_type=$file["type"];
			$file_tmp_name=$file["tmp_name"];
			$file_size=$file["size"];
			
					
			$explode=explode('.',$file_name);
			$extention = strtolower(end($explode));
			
			if(empty($file_name)){
				
				$_SESSION["feedback_negative"][] = $error['empty'];
				return false;
			}
			if(!empty($file_name) and !empty($valid_extension) and !in_array($extention,$valid_extension)){
				
				$_SESSION["feedback_negative"][] =$error['extention'];
				return false;
			}
			
			if(!empty($file_name) && $file_size>$valid_size){
				$_SESSION["feedback_negative"][] =$error['size'];
				return false;
			}			
			
			$new_file_name 		= "$name.$extention"; 		
			return $new_file_name;
		}	
		
		function get_millis()
		{
		  list($usec, $sec) = explode(' ', microtime());
		  return (int) ((int) $sec * 1000 + ((float) $usec * 1000));
		}
		
		function formatBytes($size, $precision = 2)
		{
			$base = log($size, 1024);
			$suffixes = array('', 'KB', 'MB', 'GB', 'TB');   

			return round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];
		}	
		
		function numberFormat($price)
		{
			if(empty($price)) return 0;
		
			return number_format($price);
		}
		
		function ta_persian_num($string)
		{
		  //arrays of persian and latin numbers
		  $persian_num = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
		  $latin_num = range(0, 9);
		   
		  $string = str_replace($latin_num, $persian_num, $string);
		   
		  return $string;
		}
		
		function ta_latin_num($string)
		{
		  //arrays of persian and latin numbers
		  $persian_num = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
		  $latin_num = range(0, 9);
		   
		  $string = str_replace($persian_num, $latin_num, $string);
		   
		  return $string;
		}
		
		function time2str($ts) 
		{
			$diff = time() - $ts;
			if($diff == 0) {
				return 'هم اکنون';
			} elseif($diff > 0) {
				$day_diff = floor($diff / 86400);
				if($day_diff == 0) {
					if($diff < 60) return 'لحظاتی پیش';
					if($diff < 120) return '1 دقیقه پیش';
					if($diff < 3600) return floor($diff / 60) . ' دقیقه قبل';
					if($diff < 7200) return '1 ساعت قبل';
					if($diff < 86400) return floor($diff / 3600) . ' ساعت قبل';
				}
				if($day_diff == 1) { return 'دیروز'; }
				if($day_diff < 7) { return $day_diff . ' روز قبل'; }
				if($day_diff < 31) { return ceil($day_diff / 7) . ' هفته قبل'; }
				if($day_diff < 60) { return 'ماه قبل'; }
				return jdate('F Y', $ts);
			} else {
				$diff = abs($diff);
				$day_diff = floor($diff / 86400);
				if($day_diff == 0) {
					if($diff < 120) { return 'در یک دقیقه'; }
					if($diff < 3600) { return 'در ' . floor($diff / 60) . ' دقیقه'; }
					if($diff < 7200) { return 'در یک ساعت'; }
					if($diff < 86400) { return 'در ' . floor($diff / 3600) . ' ساعت'; }
				}
				if($day_diff == 1) { return 'فردا'; }
				if($day_diff < 4) { return date('l', $ts); }
				if($day_diff < 7 + (7 - date('w'))) { return 'هفته آینده'; }
				if(ceil($day_diff / 7) < 4) { return 'در ' . ceil($day_diff / 7) . ' هفته'; }
				if(date('n', $ts) == date('n') + 1) { return 'ماه آینده'; }
				return jdate('F Y', $ts);
			}
		}
	
		function ip()
		{
			
			$client  = (isset($_SERVER['HTTP_CLIENT_IP']))?$_SERVER['HTTP_CLIENT_IP']:null;

			$forward = (isset($_SERVER['HTTP_X_FORWARDED_FOR']))?$_SERVER['HTTP_X_FORWARDED_FOR']:null;

			$remote  = (isset($_SERVER['REMOTE_ADDR']))?$_SERVER['REMOTE_ADDR']:null;

			if(filter_var($client, FILTER_VALIDATE_IP)) { $ip = $client; }

			elseif(filter_var($forward, FILTER_VALIDATE_IP)) { $ip = $forward; } else { $ip = $remote; }

			return $ip;

		}
		
		function safe($text=null)
		{

			//$text = strip_tags($text);
			
			$text = str_replace(array(','),'',$text);
			
			$text = trim($text);			

			return $text;

		}
		
		function lower($text=null)
		{

			return strtolower($text);	

		}
		
		function upper($text=null)
		{

			return strtoupper($text);	

		}
		
		function english($number=null)
		{

			if(empty($number)) return $number;
			
			$number = str_replace("۰", "0", $number);

			$number = str_replace("۱", "1", $number);

			$number = str_replace("۲", "2", $number);

			$number = str_replace("۳", "3", $number);

			$number = str_replace("۴", "4", $number);

			$number = str_replace("۵", "5", $number);

			$number = str_replace("۶", "6", $number);

			$number = str_replace("۷", "7", $number);

			$number = str_replace("۸", "8", $number);

			$number = str_replace("۹", "9", $number);

			return $number;
		}
		
		function email($email=null)
		{

			return (filter_var($email, FILTER_VALIDATE_EMAIL)) ? true : false;
		}

		function mobile($mobile=null,$prefix=0)
		{

			if(empty($mobile) or !preg_match('/^[0-9]+$/',$mobile)) return false;

			$mobile = english($mobile);
			
			$mobile = (substr($mobile, 0, 3) === "+98") ? substr($mobile, 3) : $mobile;

			$mobile = (substr($mobile, 0, 4) === "0098") ? substr($mobile, 4) : $mobile;
			
			$mobile = (preg_match("/^09[0-9]{9}$/", $mobile)) ? substr($mobile, 1) : $mobile;

			$mobile = str_replace(" ", "", $mobile);

			$mobile = str_replace("-", "", $mobile);

			$mobile = str_replace("/", "", $mobile);

			$mobile = $mobile * 1;

			$mobile = "{$prefix}{$mobile}";

			if (is_numeric($mobile))
			{

				if(preg_match("/^{$prefix}9[0-9]{9}$/", $mobile))
				{

					return $mobile;

				}else{
					
					return false;
					
				}				

			} else {

				return false;

			}

		}

		function nationalCode($code=null)
		{

			if (strlen($code) == 10 and preg_match('/^[0-9]{10}$/',$code))
			{

				if ($code == '1111111111' ||

				   $code == '0000000000' ||

				   $code == '2222222222' ||

				   $code == '3333333333' ||

				   $code == '4444444444' ||

				   $code == '5555555555' ||

				   $code == '6666666666' ||

				   $code == '7777777777' ||

				   $code == '8888888888' ||

				   $code == '9999999999' ||

				   $code == '1234567890' ||

				   $code == '0123456789'

				   )

				{

				   return false;

				}

				$c = substr($code,9,1);

				$n = substr($code,0,1) * 10 +

					substr($code,1,1) * 9 +

					substr($code,2,1) * 8 +

					substr($code,3,1) * 7 +

					substr($code,4,1) * 6 +

					substr($code,5,1) * 5 +

					substr($code,6,1) * 4 +

					substr($code,7,1) * 3 +

					substr($code,8,1) * 2;

				$r = $n - (int)($n / 11) * 11;

				if (($r == 0 && $r == $c) || ($r == 1 && $c == 1) || ($r > 1 && $c == 11 - $r))
				{

				   return true;

				} else {                

				   return false;

				}

			} else {

			   return false;       

			}
		}

		function postalCode($code=null)
		{

			if (strlen($code) == 10 and preg_match('/^[0-9]{10}$/',$code))
			{
				$notValidCode = array("1111111111", "2222222222", "3333333333", "4444444444", "5555555555", "6666666666", "7777777777", "8888888888", "9999999999", "0000000000", "1234567890", "0123456789");

				if (strlen($code) == 10 && !in_array($code, $notValidCode) && strpos($code, '0') === false && strpos("{$code}", "2") === false)
				{

					if (is_numeric($code))
					{

						return true;

					} else {

						return false;

					}

				} else {

					return false;

				}
			}
			
			return false;
		}
		
		function jsonEncode($array=null,$header=false)
		{
			ob_start();
			
			if($header) header('Content-Type: application/json');
			
			if(!is_array($array)) $array = array($array);
			
			return json_encode($array, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			
			ob_end_flush();
			
		}
		
		function redirect($url)
		{
			ob_start();
			header("location: {$url}");
			ob_end_flush();
			exit;
			
		}
		
		function len($var,$len)
		{

			if(empty($var)) return false;
			
			if (function_exists("mb_strlen"))
			{

				$varLen = mb_strlen($var);

			} else {

				$varLen = strlen($var);

			}
			
			return (isset($varLen) && $varLen >= $len) ? true : false;

		}
		
		function birthdate($birthdate=null)
		{

			if(preg_match('/([12]\d{3})\/(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])/',$birthdate)) return true;
			
			return false;

		}
			
		function UUID()
		{
			$id = microtime() . uniqid() . time(). uniqid();
			
			$id = md5($id);
			
			return strtoupper(md5(sprintf('%08s-%04s-%04s-%04s-%012s', substr($id, 0, 8), substr($id, 8, 4), substr($id, 12, 4), substr(16, 4), substr($id, 20))));
		}
	
		function strRand($length=null) 
		{
		   $letters = '12345678914725836974185296398745632126589746315896875463215987456321456987411258963547854632989874512356478965471235478';
		   
		   return substr(str_shuffle($letters),0,$length);
		}
	
		function jmkt($date,$year=false,$month=false,$day=false,$hours=false,$min=false,$sec=false)
		{
			if(empty($date)) return 0;
			
			$year	= (int)	($year==true)?substr($date,0,4):0;
			
			$month	= (int)	($month==true)?substr($date,5,2):0;
			
			$day	= (int)	($day==true)?substr($date,8,2):0;
			
			$hours	= (int)	($hours==true)?substr($date,11,2):0;
			
			$min	= (int)	($min==true)?substr($date,14,2):0;
			
			$sec	= (int)	($sec==true)?substr($date,17,2):0;			
					
			if(version_compare(PHP_VERSION, '7.0.0') >= 0) {return jmktime($hours,$min,$sec,$month,$day,$year);}else{return jmktime($hours,$min,$sec,$month,$day,$year,-1);}
		}
		
		function age($date)
		{
			if(!birthdate($date)) return 0;
			
			$timestamp = jmkt($date,true,true,true,false,false,false);
			
			$timestamp = date('Y-m-d',$timestamp);
			
			return (date('Y') - date('Y',strtotime($timestamp)));
		}
		
		function iban($iban=null)
		{
			$iban 	= (string) preg_replace('/\D/','',$iban);
			
			$strlen = strlen($iban);
					
			if($strlen != 22) return false;
			
			$iban =  "IR{$iban}";
			
			return $iban;			
			
		}
		
		function cardNo($card = '', $irCard = true)
		{
			$card 	= (string) preg_replace('/\D/','',$card);
			
			$strlen = strlen($card);

			if($irCard == true && $strlen !=16)
			{
				return false;
			}

			if($irCard != true && ($strlen<13 or $strlen>19))
			{
				return false;
			}

			if(!in_array($card[0],[2,4,5,6,9]))
			{
				return false;
			}
		   
			for($i=0; $i<$strlen; $i++)
			{
				$res[$i] = $card[$i];

				if(($strlen%2)==($i%2))
				{
					$res[$i] *= 2;

					if($res[$i]>9)
					{
						$res[$i] -= 9;
					}
				}
			}

			return array_sum($res)%10==0 ? $card : false;    
		}
				
		function cardExpire($date = null)
		{

			if(preg_match('/(0[0-9]|1[0-9])\/(0[1-9]|[12]\d|3[01])/',$date)) return true;
			
			return false;

		}
		
		function justNumber($param = null)
		{

			if(preg_match('/[0-9]+/',$param)) return true;
			
			return false;

		}
		
		function alphaNumeric($param = null)
		{

			if(preg_match('/[a-zA-Z0-9]+/',$param)) return true;
			
			return false;

		}
		
		function render($template, $find, $replace)
		{
			$html = '';
			
			$arrContextOptions = array(
				"ssl" => array (
					"verify_peer" 		=> false,
					"verify_peer_name" 	=> false,
				),
			); 
			
			$html = file_get_contents("template/{$template}", false, stream_context_create($arrContextOptions));
			
			$html = str_replace($find, $replace, $html);
			
			return 	$html;
		}	
		
		