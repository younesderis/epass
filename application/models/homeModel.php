<?php

class HomeModel
{
    public function __construct(Database $db)
    {
        $this->db = $db;
    }
		
	public function login()
    {
		$mobile = safe($_POST['mobile']);
		$mobile = english($mobile);
		$mobile = mobile($mobile);
		$password = safe(english($_POST['password']));
		$password = english($password);
		$captcha = safe($_POST['captcha']);
		$captcha = english($captcha);
		
		if($mobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
				
		if(empty($password))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور را وارد نمایید.';
			return false;
		} 
			
		if(strlen($password) < 6)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول رمز عبور باید 6 کاراکتر باشد.';
			return false;
		}
		
		if(!checkCaptcha($captcha))
		{
			$_SESSION["feedback_negative"][] = 'کد امنیتی اشتباه میباشد.';
			return false;
		}
		
		$sql = "SELECT 
						*
                FROM	admin
                WHERE	user_mobile = :user_mobile
				AND 	user_type = :user_type";
        $query = $this->db->prepare($sql);
        $query->execute(array(':user_mobile' => $mobile,':user_type'=>'user'));
        
        if ($query->rowCount() != 1)
		{
            $curl = curl_init();
			curl_setopt($curl, CURLOPT_URL,'https://6234.devdep.ir/api/user');
			curl_setopt($curl, CURLOPT_POST, 1);
			curl_setopt($curl, CURLOPT_TIMEOUT, 100);
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($curl, CURLOPT_FAILONERROR, true);
			curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:43.0) Gecko/20100101 Firefox/43.0');
			curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
			curl_setopt($curl, CURLOPT_POSTFIELDS ,array('mobile'=>$mobile));
								
			$response = curl_exec($curl);

			curl_close($curl);		
			
			if(!empty($response))
			{
				$response = json_decode($response);
				if(isset($response->code) and $response->code==1)
				{
					$result = $response->result;
					$sql = "INSERT INTO admin SET
							 user_name = :user_name
							,user_password_hash = :user_password_hash
							,user_creation_timestamp = :user_creation_timestamp
							,user_last_login_timestamp = :user_last_login_timestamp
							,user_activation_hash = :user_activation_hash
							,user_ip = :user_ip
							,user_block = :user_block
							,user_mobile = :user_mobile	
							,user_type = :user_type
							,user_access = :user_access
							,user_fullname = :user_fullname";

					$query = $this->db->prepare($sql);

					$query->execute(array(
							 ':user_name'=>$result->user_name
							,':user_password_hash'=>$result->user_password_hash
							,':user_creation_timestamp'=>$result->user_creation_timestamp
							,':user_last_login_timestamp'=>$result->user_last_login_timestamp
							,':user_activation_hash'=>$result->user_activation_hash
							,':user_ip'=>$result->user_ip
							,':user_block'=>$result->user_block
							,':user_mobile'=>$result->user_mobile
							,':user_type'=>$result->user_type
							,':user_access'=>$result->user_access
							,':user_fullname'=>$result->user_fullname
					));
					
					if($query->rowCount() != 1)
					{	
						$_SESSION["feedback_negative"][] = 'شماره موبایل موجود نمی باشد.';
						return false;
					}
					
					$sql = "SELECT 
									*
							FROM	admin
							WHERE	user_mobile = :user_mobile
							AND 	user_type = :user_type";
					$query = $this->db->prepare($sql);
					$query->execute(array(':user_mobile' => $mobile,':user_type'=>'user'));
					$result = $query->fetch();
					
				}else{			
					$_SESSION["feedback_negative"][] = 'شماره موبایل موجود نمی باشد.';
					return false;
				}
			}else{			
				$_SESSION["feedback_negative"][] = 'شماره موبایل موجود نمی باشد.';
				return false;
			}
        }else{
		
			$result = $query->fetch();
		}
		
		if ($result->user_block ==0)
		{
            $_SESSION["feedback_negative"][] = 'حساب کاربری مسدود میباشد.';
			return false;
        } 
		
		if ($result->user_failed_logins >= 10)
		{
			$_SESSION["feedback_negative"][] = 'بدلیل ورود 10 بار رمز عبور اشتباه حساب کاربری مسدود شد.';
			return false;
        }
		
		if(hash('md5',$password) == $result->user_password_hash)
		{
            Session::set('userLoggedIn', true);
            Session::set('userId', encrypted($result->user_id,KEY));
			Session::set('oAuth', hash('md5',"{$result->user_id}:{$result->user_password_hash}"));
			if(isset($_POST['remember'])) 
			{
				$random_token_string = hash('sha256', mt_rand());
                $sql = "UPDATE admin SET user_rememberme_token = :user_rememberme_token WHERE user_id = :user_id";
                $sth = $this->db->prepare($sql);
                $sth->execute(array(':user_rememberme_token' => $random_token_string, ':user_id' => $result->user_id));
                $cookie_string_first_part = $result->user_id . ':' . $random_token_string;
                $cookie_string_hash = hash('sha256', $cookie_string_first_part);
                $cookie_string = $cookie_string_first_part . ':' . $cookie_string_hash;
				setcookie('rememberme', $cookie_string, time() + COOKIE_RUNTIME, "/", COOKIE_DOMAIN);
            }
			
		    if ($result->user_failed_logins > 0)
			{
                $sql = "UPDATE 
							admin 
						SET 
							 user_failed_logins = 0
							,user_last_failed_login = NULL
                        WHERE 
							user_id = :user_id 
						AND 
							user_failed_logins != 0";
                $query = $this->db->prepare($sql);
                $query->execute(array(':user_id' => $result->user_id));
            }

            $sql = "UPDATE 
						admin 
					SET 
						 user_last_login_timestamp = :user_last_login_timestamp
						,user_ip = :user_ip
					WHERE 
						user_id = :user_id";
            $query = $this->db->prepare($sql);
            $query->execute(array(
				 ':user_id' => $result->user_id
				,':user_last_login_timestamp' => time()
				,':user_ip'=> ip()
			));

            return true;

        } else {
            $sql = "UPDATE 
						admin
                    SET 
						 user_failed_logins = user_failed_logins+1
						,user_last_failed_login = :user_last_failed_login
						,user_ip = :user_ip
                    WHERE 
						user_mobile = :user_mobile
					AND user_type = :user_type";
            $query = $this->db->prepare($sql);
            $query->execute(array(
				 ':user_mobile' => $mobile
				,':user_type' => 'user'
				,':user_last_failed_login' => time()
				,':user_ip'=>ip()
			));
            
			$_SESSION["feedback_negative"][] = 'رمز عبور اشتباه میباشد.';
			return false;
        }		
	}
	
	public function updatePassword()
    {
        if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId = decrypted($_SESSION['userId'],KEY);
		$oldPassword = (!empty($_POST['oldPassword']))? safe($_POST['oldPassword']): null;
		$oldPassword = english($oldPassword);
		$newPassword = (!empty($_POST['newPassword']))? safe($_POST['newPassword']): null;
		$newPassword = english($newPassword);
		$reNewPassword = (!empty($_POST['reNewPassword']))? safe($_POST['reNewPassword']): null;
		$reNewPassword = english($reNewPassword);	
		
		if(empty($oldPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور قدیم را وارد نمایید.';
			return false;
		}
		
		if(empty($newPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور جدید را وراد نمایید.';
			return false;
		}
		
		if(strlen($newPassword) < 6)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول رمز عبور جدید باید 6 کاراکتر باشد.';
			return false;
		}
		
		if(!preg_match("/[0-9]+/", $newPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور باید حداقل شامل یک عدد باشد';
			return false;
		}
			
		if(!preg_match("/[a-z]+/", $newPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور باید حداقل شامل یک حرف کوچک باشد';
			return false;
		}
			
		if(!preg_match("/[A-Z]+/", $newPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور باید حداقل شامل یک حرف بزرگ باشد.';
			return false;
		}
		
		if($newPassword !== $reNewPassword)
		{
			$_SESSION["feedback_negative"][] ='رمزهای عبور جدید مطابقت ندارند.';
			return false;
		} 
		
		$sql = "SELECT * FROM admin WHERE user_id = :user_id AND user_type = :user_type";
        $query = $this->db->prepare($sql);
        $query->execute(array(':user_id' => $userId,':user_type'=>'user'));
        
		if ($query->rowCount()==0)
		{
            $_SESSION["feedback_negative"][] = 'اطلاعات کاربری یافت نشد.';
			return false;
        }
		
		$result = $query->fetch();
		
		$oldPasswordHash = hash('md5',$oldPassword);
		if($result->user_password_hash !== $oldPasswordHash)
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور قدیم اشتباه میباشد.';
			return false;
		}
		
		$newPasswordHash = hash('md5',$newPassword);		
		if($newPasswordHash == $oldPasswordHash)
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور جدید نباید مشابه رمز عبور قدیم باشد.';
			return false;
		}
				
		$user_id = decrypted($_SESSION['userId'],KEY);
		$userIP = ip();
		
		$sql = "UPDATE admin SET 
					 user_ip = :user_ip
					,user_creation_timestamp = :user_creation_timestamp
					,user_failed_logins = :user_failed_logins
					,user_last_failed_login = :user_last_failed_login
					,user_password_hash = :user_password_hash
				WHERE user_id = :user_id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_id'=> $user_id
				,':user_creation_timestamp'=>time()
				,':user_ip'=>$userIP
				,':user_failed_logins'=>0
				,':user_last_failed_login'=>null
				,':user_password_hash'=>$newPasswordHash
		));
		
		if($query->rowCount() == 1) 
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			Session::set('oAuth', hash('md5',"{$result->user_id}:{$newPasswordHash}"));
			return true;
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}  
	}
	
	public function account()
    {
       
		$userMobile = safe($_POST['mobile']);
		$userMobile = english($userMobile);
		$userMobile = mobile($userMobile);
		$userFullname = $userMobile;				
		$userBlock = 1;
		$userName = $userMobile;
		$userPassword = safe($_POST['password']);
		$userPassword = english($userPassword);
		$userPasswordHash = hash('md5',$userPassword);	
		$userActivationHash = UUID();
		$userCreationTimestamp = time();
		$userLastLoginTimestamp = $userCreationTimestamp;
		$userAccess = null;
		$userIP = ip();	
		$user_type = 'user';
		$captcha = safe($_POST['captcha']);
		$captcha = english($captcha);
		
		if($userMobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		/*$query = $this->db->prepare("SELECT * FROM visitor WHERE mobile = :mobile");
		$query->execute(array(':mobile' => $userMobile));
		if($query->rowCount() ==0)
		{
			$_SESSION["feedback_negative"][] = 'بدلیل اینکه شما قبلا با این شماره موبایل در هیچ رویدادی ثبت نام نکردید امکان ساخت حساب کاربری برایتان مقدور نمیباشد.';
			return false;
		}*/

		$query = $this->db->prepare("SELECT * FROM admin WHERE user_mobile = :user_mobile  AND user_type = :user_type");
		$query->execute(array(':user_mobile' => $userMobile, ':user_type'=>'user'));
		if($query->rowCount() >= 1)
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل موجود میباشد.';
			return false;
		}
			
		if(empty($userPassword) OR empty($userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور را وارد نمایید.';
			return false;
		} 
			
		if(strlen($userPassword) < 6)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول رمز عبور باید 6 کاراکتر باشد.';
			return false;
		}
			
		if(!preg_match("/[0-9]+/", $userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور باید حداقل شامل یک عدد باشد';
			return false;
		}
			
		if(!preg_match("/[a-z]+/", $userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور باید حداقل شامل یک حرف کوچک باشد';
			return false;
		}
			
		if(!preg_match("/[A-Z]+/", $userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور باید حداقل شامل یک حرف بزرگ باشد.';
			return false;
		}
		
		if(!checkCaptcha($captcha))
		{
			$_SESSION["feedback_negative"][] = 'کد امنیتی اشتباه میباشد.';
			return false;
		}
		
		$sql = "INSERT INTO admin SET
					 user_name = :user_name
					,user_password_hash = :user_password_hash
					,user_creation_timestamp = :user_creation_timestamp
					,user_last_login_timestamp = :user_last_login_timestamp
					,user_activation_hash = :user_activation_hash
					,user_ip = :user_ip
					,user_block = :user_block
					,user_mobile = :user_mobile						
					,user_type = :user_type
					,user_access = :user_access
					,user_fullname = :user_fullname";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_name'=>$userName
				,':user_password_hash'=>$userPasswordHash
				,':user_creation_timestamp'=>$userCreationTimestamp
				,':user_last_login_timestamp'=>$userLastLoginTimestamp
				,':user_activation_hash'=>$userActivationHash
				,':user_ip'=>$userIP
				,':user_block'=>$userBlock
				,':user_mobile'=>$userMobile					
				,':user_type'=>$user_type
				,':user_access'=>$userAccess
				,':user_fullname'=>$userFullname
		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			Session::set('userLoggedIn', true);
			Session::set('userId', encrypted($id,KEY));
			Session::set('oAuth', hash('md5',"{$id}:{$userPasswordHash}"));
			return $id;	
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}	
	
	public function forget()
    {
        $userMobile = safe($_POST['mobile']);
		$userMobile = english($userMobile);	
		$userMobile = mobile($userMobile);				
		$user_type = 'user';
		$captcha = safe($_POST['captcha']);
		$captcha = english($captcha);
		
		if($userMobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		if(!checkCaptcha($captcha))
		{
			$_SESSION["feedback_negative"][] = 'کد امنیتی اشتباه میباشد.';
			return false;
		}
		
		$query = $this->db->prepare("SELECT * FROM admin WHERE user_mobile = :user_mobile  AND user_type = :user_type");
		$query->execute(array(':user_mobile' => $userMobile, ':user_type'=>'user'));
		if($query->rowCount() == 0)
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل موجود نمیباشد';
			return false;
		}
		
		$row = $query->fetch();		
		return $row->user_id;	
	}
	
	public function newVisitor($eventId)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$row = Auth::get("SELECT * FROM event WHERE id = :id AND status = 1 AND active = 1 AND trash = 0",array(':id'=>$eventId));
		
			
		$cardId = null;
		$firstName = (isset($_POST['firstName']))?safe($_POST['firstName']):null;
		$lastName = (isset($_POST['lastName']))?safe($_POST['lastName']):null;
		$nationalCode = (isset($_POST['nationalCode']))?safe($_POST['nationalCode']):null;
		//$mobile = Auth::_get_('user_mobile',decrypted($_SESSION['userId'],KEY));
		$mobile = (isset($_POST['mobile']))?safe($_POST['mobile']):null;
		$mobile = english($mobile);	
		$mobile = mobile($mobile);		
		$visitorType = 'general';
		$timestamp = time();
		$pwd = strRand(5);
		$pic1 = null;
		$uuid = UUID();	
		$eventId = $eventId;
		$credit = (!empty(Auth::setting('credit')))?safe(Auth::setting('credit')):0;
		$method = 'online';
		$webcam = (isset($_POST['webcam']))?$_POST['webcam']:null;
		
		$province = (isset($_POST['province']))?safe($_POST['province']):0;
		$city = (isset($_POST['city']))?safe($_POST['city']):0;
		$job = (isset($_POST['job']))?safe($_POST['job']):0;
		$gender = (isset($_POST['gender']))?safe($_POST['gender']):0;
		$companyName = (isset($_POST['companyName']))?safe($_POST['companyName']):null;
		
		$way = null;
		if(!empty($webcam))
		{
			if(strpos($webcam,'data:image/png;base64,') === false)
			{
				$_SESSION["feedback_negative"][] = 'در ثبت تصویر خطایی رخ داده است. لطفا مجددا تلاش کنید.';
				return false;
			}
			
			list($type, $webcam) = explode(';', $webcam);
			list(, $webcam)      = explode(',', $webcam);
			$webcam = base64_decode($webcam);
			$way = 'webcam';
			$pic1 = UUID().'.png';
		}
		
		$sql = "SELECT id FROM visitor WHERE mobile = :mobile AND eventId = :eventId AND (card_id IS NULL OR card_id='')";
		$param = array(':mobile'=>$mobile,':eventId'=>$eventId);
		$result = Auth::get($sql,$param);
		if(!empty($result))
		{
			$_SESSION["feedback_negative"][] = 'امکان ثبت نام مجدد در این رویداد برای شما مقدور نمیباشد.';
			return false;
		}

		if(!len($firstName,3)) 
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول نام باید 3 کاراکتر باشد.';
			return false;
		}
		
		if(!len($lastName,3)) 
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول نام خانوادگی باید 3 کاراکتر باشد.';
			return false;
		}
		
		if(!empty($row->fields) and strpos($row->fields,'nationalCode') !== false)
		{	
			if(!empty($row->params) and strpos($row->params,'nationalCode') !== false)
			{
				if(!nationalCode($nationalCode)) 
				{
					$_SESSION["feedback_negative"][] = 'کد ملی نامعتبر میباشد.';
					return false;
				}
			}else{
				if(!empty($nationalCode) and !nationalCode($nationalCode)) 
				{
					$_SESSION["feedback_negative"][] = 'کد ملی نامعتبر میباشد.';
					return false;
				}
			}				
		}
		
		if(empty($mobile)) 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل را وارد نمایید.';
			return false;
		}
		
		if(!empty($mobile) and !$mobile) 
		{
			
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;						
		}
		
		if(!empty($row->fields) and strpos($row->fields,'province') !== false)
		{	
			if(!empty($row->params) and strpos($row->params,'province') !== false)
			{
				
				if(isset($_POST['province']) and empty($province)) 
				{
					$_SESSION["feedback_negative"][] = 'استان را انتخاب نمایید.';
					return false;
				}
			}
		}
		
		if(!empty($row->fields) and strpos($row->fields,'city') !== false)
		{	
			if(!empty($row->params) and strpos($row->params,'city') !== false)
			{
				
				if(isset($_POST['city']) and empty($city)) 
				{
					$_SESSION["feedback_negative"][] = 'شهر را انتخاب نمایید.';
					return false;
				}
			}
		}
		
		if(!empty($row->fields) and strpos($row->fields,'companyName') !== false)
		{	
			if(!empty($row->params) and strpos($row->params,'companyName') !== false)
			{				
				if(!len($companyName,3)) 
				{
					$_SESSION["feedback_negative"][] = 'حداقل طول نام شرکت باید 3 کاراکتر باشد.';
					return false;
				}
			}
		}
		
		if(!empty($row->fields) and strpos($row->fields,'job') !== false)
		{	
			if(!empty($row->params) and strpos($row->params,'job') !== false)
			{
				
				if(empty($job)) 
				{
					$_SESSION["feedback_negative"][] = 'شغل / سمت را انتخاب نمایید.';
					return false;
				}
			}
		}
		
		if(!empty($row->fields) and strpos($row->fields,'gender') !== false)
		{	
			if(!empty($row->params) and strpos($row->params,'gender') !== false)
			{
				
				if(empty($gender)) 
				{
					$_SESSION["feedback_negative"][] = 'جنسیت را انتخاب نمایید.';
					return false;
				}
			}
		}
		
		if(!empty($row->fields) and strpos($row->fields,'image') !== false)
		{
			if(!empty($row->params) and strpos($row->params,'image') !== false)
			{
				if(empty($webcam) and empty($_FILES['file']['name']))
				{
					$_SESSION["feedback_negative"][] = 'لطفا عکس خود را بارگزاری نمایید.';
					return false;
				}
			}
			
			if(empty($way) and !empty($_FILES['file']))
			{
				$pic1 = attach(
					 array('jpg','png','jpeg')
					,2*1048*1024
					,$_FILES['file']
					,array(
						 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
						,'extention'=>'پسوند مجاز نمیباشد.'
						,'size'=>'حجم تصویر مجاز 2مگابایت میباشد.'
					)
				);	
				
				if($pic1 === false) return false;
			}
		}
		
		if(!(isset($_POST['rule']) and  $_POST['rule'] =='ok'))
		{
			$_SESSION["feedback_negative"][] = 'قوانین و مقررات و شرایط ثبت نام را مطالعه کرده و تایید نمایید.';
			return false;
		}
		
		$sql = "INSERT INTO visitor SET
					 card_id = :card_id 
					,first_name = :first_name
					,last_name = :last_name 
					,mobile = :mobile 
					,national_code = :national_code	
					,visitor_type = :visitor_type	
					,pic1 = :pic1
					,timestamp = :timestamp
					,pwd = :pwd
					,uuid = :uuid
					,eventId = :eventId
					,method = :method
					,province = :province
					,city = :city					
					,job = :job
					,gender = :gender
					,companyName = :companyName";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':card_id'=>$cardId
				,':first_name'=>$firstName
				,':last_name'=>$lastName
				,':mobile'=>$mobile
				,':national_code'=>$nationalCode
				,':visitor_type'=>$visitorType
				,':pic1'=>$pic1	
				,':timestamp'=>$timestamp
				,':pwd'=>$pwd
				,':uuid'=>$uuid
				,':eventId'=>$eventId
				,':method'=>$method
				,':province'=>$province
				,':city'=>$city
				,':job'=>$job
				,':gender'=>$gender
				,':companyName'=>$companyName
		));
		
		if($query->rowCount() == 1)
		{
			$visitorId = $this->db->lastInsertId();	
			Auth::setActivity(0,$visitorId,0,0,$credit);
			
			if(!empty($pic1) and empty($way))
			{
				move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}");
			}
			
			if(!empty($pic1) and !empty($way) and $way == 'webcam')
			{
				file_put_contents("upload/{$pic1}",$webcam);
			}
			
			$_SESSION["feedback_positive"][] = 'ثبت نام با موفقیت انجام شد.';
			return $visitorId;							
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function invoice($param)
    {
       	$userId = 0;
		$amount = (isset($param['amount']))?(int)safe($param['amount']):0;	
		$amount = english($amount);		
		$mobile = safe($param['mobile']);	
		$mobile = english($mobile);	
		$mobile = mobile($mobile);				
		$timestamp = time();
		$description = $param['description'];
		$payment_id = '';
		$uuid = UUID();	
		$status = (isset($param['status']))?$param['status']:0;	
		$params = '';
		
		$result = Auth::get("SELECT user_id FROM admin WHERE user_mobile = :user_mobile AND user_type = :user_type",array(':user_mobile'=>$mobile,':user_type'=>'user'));
		$userId = (!empty($result) and !empty($result->user_id))?$result->user_id:0;
		
		$sql = "INSERT INTO financial SET
					 user_id = :user_id 
					,amount = :amount
					,description = :description 
					,timestamp = :timestamp 
					,payment_id = :payment_id	
					,status = :status	
					,mobile = :mobile
					,uuid = :uuid
					,params = :params";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_id'=>$userId
				,':amount'=>$amount
				,':description'=>$description
				,':timestamp'=>$timestamp
				,':payment_id'=>$payment_id
				,':status'=>$status
				,':mobile'=>$mobile
				,':uuid'=>$uuid
				,':params'=>$params
		));
		
		if($query->rowCount() == 1)
		{
			return $uuid;							
		}else{
			return false;
		}		
	}
	public function financial()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId = decrypted($_SESSION['userId'],KEY);
		$amount = (isset($_POST['amount']))?safe($_POST['amount']):0;	
		$amount = english($amount);		
		$mobile = Auth::_get_('user_mobile',$userId);	
		$mobile = english($mobile);	
		$mobile = mobile($mobile);			
		$timestamp = time();
		$description = 'افزایش اعتبار';
		$payment_id = '';
		$uuid = UUID();	
		$status = 0;
		$params = '';

		if($amount>50000000 or $amount<100) 
		{
			$_SESSION["feedback_negative"][] = 'حداقل مبلغ می بایست 100تومان و حداکثر مبلغ 50 میلیون تومان باشد.';
			return false;
		}
		
		if($mobile == false) 
		{
			
			$_SESSION["feedback_negative"][] = 'خطا در بازیابی اطلاعات کاربر';
			return false;						
		}
		
		$sql = "INSERT INTO financial SET
					 user_id = :user_id 
					,amount = :amount
					,description = :description 
					,timestamp = :timestamp 
					,payment_id = :payment_id	
					,status = :status	
					,mobile = :mobile
					,uuid = :uuid
					,params = :params";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_id'=>$userId
				,':amount'=>$amount
				,':description'=>$description
				,':timestamp'=>$timestamp
				,':payment_id'=>$payment_id
				,':status'=>$status
				,':mobile'=>$mobile
				,':uuid'=>$uuid
				,':params'=>$params
		));
		
		if($query->rowCount() == 1)
		{
			return $uuid;							
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}

	public function getVisitors()
    {
		$per_page = PAGGING;
		$cols=array();
		$params=array();
		$_sql='';
		$where='';
		$limit="LIMIT 0 , {$per_page}";
		$page=1;
		$start=0;
		if(isset($_POST['page'])){$page=$_POST['page'];}
		if(isset($_POST['per_page']))
		{
			$per_page= $_POST['per_page'];
			$start = $per_page*($page-1);
			$limit="LIMIT $start , $per_page";
		}
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='card_id LIKE :card_id';
			$params[':card_id']= '%'.english(safe($_POST['cardId'])).'%';
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile = :mobile';
			$params[':mobile']= english(safe($_POST['mobile']));
		}
				
		$col = 'timestamp';
		
		if((isset($_POST['ofDate']) and !empty($_POST['ofDate'])) && (isset($_POST['toDate']) and !empty($_POST['toDate'])))
		{
			$cols[]='('.$col.' BETWEEN :of AND :to)';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['ofDate']) and !empty($_POST['ofDate'])){
			
			$cols[]= $col.' >= :of ';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['toDate']) and !empty($_POST['toDate'])){
			
			$cols[]= $col.' <= :to';
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
		}
		
		$cols[]= "mobile LIKE :mobile";
		$params[':mobile']= Auth::_get_('user_mobile',decrypted($_SESSION['userId'],KEY));
						
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM visitor
				$where $_sql 
				ORDER BY id DESC $limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	
	public function getTotalVisitors()
    {
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='card_id LIKE :card_id';
			$params[':card_id']= '%'.english(safe($_POST['cardId'])).'%';
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile = :mobile';
			$params[':mobile']= english(safe($_POST['mobile']));
		}
				
		$col = 'timestamp';
		
		if((isset($_POST['ofDate']) and !empty($_POST['ofDate'])) && (isset($_POST['toDate']) and !empty($_POST['toDate'])))
		{
			$cols[]='('.$col.' BETWEEN :of AND :to)';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['ofDate']) and !empty($_POST['ofDate'])){
			
			$cols[]= $col.' >= :of ';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['toDate']) and !empty($_POST['toDate'])){
			
			$cols[]= $col.' <= :to';
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
		}
				
		$cols[]= "mobile LIKE :mobile";
		$params[':mobile']= Auth::_get_('user_mobile',decrypted($_SESSION['userId'],KEY));	
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM visitor
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	
	public function invoiceRows()
    {
		$per_page = PAGGING;
		$cols=array();
		$params=array();
		$_sql='';
		$where='';
		$limit="LIMIT 0 , {$per_page}";
		$page=1;
		$start=0;
		if(isset($_POST['page'])){$page=$_POST['page'];}
		if(isset($_POST['per_page']))
		{
			$per_page= $_POST['per_page'];
			$start = $per_page*($page-1);
			$limit="LIMIT $start , $per_page";
		}
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id = :id';
			$params[':id']= safe($_POST['id']);
		}
		
		if(isset($_POST['paymentId']) and !empty($_POST['paymentId']))
		{ 
			$cols[]='payment_id LIKE :payment_id';
			$params[':payment_id']= '%'.safe($_POST['paymentId']).'%';
		}
		
		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
				
		$col = 'timestamp';
		
		if((isset($_POST['ofDate']) and !empty($_POST['ofDate'])) && (isset($_POST['toDate']) and !empty($_POST['toDate'])))
		{
			$cols[]='('.$col.' BETWEEN :of AND :to)';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['ofDate']) and !empty($_POST['ofDate'])){
			
			$cols[]= $col.' >= :of ';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['toDate']) and !empty($_POST['toDate'])){
			
			$cols[]= $col.' <= :to';
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
		}
		
		$cols[]= "mobile LIKE :mobile";
		$params[':mobile']= Auth::_get_('user_mobile',decrypted($_SESSION['userId'],KEY));
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM financial
				$where $_sql 
				ORDER BY id DESC $limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	
	public function invoiceTotalRows()
    {
		$cols=array();
		$params=array();
		$_sql='';
		$where='';	
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id = :id';
			$params[':id']= safe($_POST['id']);
		}
		
		if(isset($_POST['paymentId']) and !empty($_POST['paymentId']))
		{ 
			$cols[]='payment_id LIKE :payment_id';
			$params[':payment_id']= '%'.safe($_POST['paymentId']).'%';
		}
		
		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
				
		$col = 'timestamp';
		
		if((isset($_POST['ofDate']) and !empty($_POST['ofDate'])) && (isset($_POST['toDate']) and !empty($_POST['toDate'])))
		{
			$cols[]='('.$col.' BETWEEN :of AND :to)';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['ofDate']) and !empty($_POST['ofDate'])){
			
			$cols[]= $col.' >= :of ';
			$params[':of']= jmkt($_POST['ofDate'],true,true,true,false,false,false);
				
		}elseif(isset($_POST['toDate']) and !empty($_POST['toDate'])){
			
			$cols[]= $col.' <= :to';
			$params[':to']= jmkt($_POST['toDate'],true,true,true,false,false,false);
		}
		
		$cols[]= "mobile LIKE :mobile";
		$params[':mobile']= Auth::_get_('user_mobile',decrypted($_SESSION['userId'],KEY));
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM financial
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	public function comment($id)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$visitorId = $id;
		$userId = decrypted($_SESSION['userId'],KEY);
		$mobile = Auth::_get_('user_mobile',$userId);	
		$mobile = english($mobile);	
		$mobile = mobile($mobile);	
		$rate = (isset($_POST['rate']))?safe($_POST['rate']):0;			
		$description = (isset($_POST['description']))?safe($_POST['description']):null;
		$ip = ip();
		$timestamp = time();
		$root = 0;
		$status = 0;
		
		$sql = "SELECT id FROM comment WHERE mobile = :mobile AND visitor_id = :visitor_id";
		$param = array(':mobile'=>$mobile,':visitor_id'=>$visitorId);
		$result = Auth::get($sql,$param);
		if(!empty($result))
		{
			$_SESSION["feedback_negative"][] = 'شما قبلا برای این رویداد نظر خود را ثبت نمودید. امکان ثبت مجدد نظر مقدور نمی باشد.';
			return false;
		}
		
		$sql = "INSERT INTO comment SET
					 user_id = :user_id 
					,visitor_id = :visitor_id
					,timestamp = :timestamp
					,ip = :ip 					
					,rate = :rate
					,description = :description
					,root = :root
					,mobile = :mobile
					,status = :status";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_id'=>$userId
				,':visitor_id'=>$visitorId
				,':timestamp'=>$timestamp	
				,':ip'=>$ip		
				,':rate'=>$rate	
				,':description'=>$description	
				,':root'=>$root	
				,':mobile'=>$mobile	
				,':status'=>$status
		));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'نظر شما با موفقیت ثبت شد.';
			return true;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function ticket($root=0,$department=0,$priority=0,$title=null,$status=0)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$uid  = decrypted($_SESSION['userId'],KEY);
		
		$title = (isset($_POST['title']))?safe($_POST['title']):$title;
		
		$department = (isset($_POST['department']))?safe($_POST['department']):$department;
					
		$priority = (isset($_POST['priority']))?safe($_POST['priority']):$priority;
		
		$description = (isset($_POST['description']))?safe($_POST['description']):null;		
		
		$timestamp = time();

		$timestampResponse = time();	
		
		$ip = ip();
		
		$uuid = UUID();	

		$root = (!empty($root))?$root:0;
		
		$status = (isset($status) and !empty($status))?$status:0;	
		
		if(!len($title,3)) 
		{
			$_SESSION["feedback_negative"][] = 'عنوان باید حداقل 3 کاراکتر باشد.';
			return false;
		}
		
		/*if(!len($description,10)) 
		{
			$_SESSION["feedback_negative"][] = 'توضیحات باید حداقل 10 کاراکتر باشد.';
			return false;
		}*/
		
		$attach = attach(
			 array('jpg', 'jpeg', 'jpe','png','pdf','docx','doc','zip','txt','rar')
			,2048*1024
			,$_FILES['file']
			,array(
				 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
		);	
		
		if($attach === false) return false;
		
		$sql = "INSERT INTO ticket SET
					 department = :department
					,ip = :ip 
					,timestamp = :timestamp 
					,title = :title	
					,description = :description	
					,root = :root
					,uid = :uid
					,priority = :priority
					,uuid = :uuid
					,status = :status
					,attach = :attach
					,timestamp_response = :timestamp_response";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':department'=>$department
				,':ip'=>$ip
				,':timestamp'=>$timestamp
				,':title'=>$title
				,':description'=>$description
				,':root'=>$root
				,':uid'=>$uid
				,':priority'=>$priority
				,':uuid'=>$uuid
				,':status'=>$status
				,':attach'=>$attach
				,':timestamp_response'=>$timestampResponse

		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			
			if(!empty($root))
			{
				$sql = "UPDATE ticket SET timestamp_response = :timestamp_response, status = :status WHERE id = :id OR root = :root";		
				$query = $this->db->prepare($sql);
				$query->execute(array(':timestamp_response'=>$timestampResponse,':status'=>$status,':id'=>$root,':root'=>$root));
			}
			
			if(!empty($attach))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$attach}"))
				{
					$sql = "DELETE FROM ticket WHERE id = :id";		
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$id));
					
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری، لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	public function getTickets()
    {
		$uid  = decrypted($_SESSION['userId'],KEY);
		$sql = "SELECT 
					*
				FROM ticket
				WHERE root = :root
				AND uid = :uid
				ORDER BY timestamp_response DESC, id DESC";
        $query = $this->db->prepare($sql);
        $query->execute(array(':root'=>0,':uid'=>$uid));
		return $query->fetchAll();
    }
	public function getTicketsDetail($id=0)
    {
		$sql = "SELECT 
					*
				FROM ticket
				WHERE root = :root
				OR id = :id
				ORDER BY id DESC";
        $query = $this->db->prepare($sql);
        $query->execute(array(':root'=>$id,':id'=>$id));
		return $query->fetchAll();
    }
	
	public function pic1($id)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$result = Auth::get("SELECT * FROM visitor WHERE id = :id",array(':id'=>$id));				
		if(empty($result)) 
		{
			return false;
		}
		
		$pic1 = upload(
			 array('jpg','png','jpeg')
			,2*1048*1024
			,$_FILES['file']
			,array(
				 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم تصویر مجاز 2مگابایت میباشد.'
			)
			,UUID()
		);	
		
		if($pic1 === false) return false;		
				
		if(!empty($pic1))
		{
			if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}"))
			{
				$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
				return false;
			}
			
			$sql = "UPDATE visitor SET pic1 = :pic1 WHERE id = :id";		
			$query = $this->db->prepare($sql);
			$query->execute(array(':id'=>$id,':pic1'=>$pic1));
			
			if($query->rowCount() == 0)
			{
				unlink("upload/{$pic1}");
				$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
				return false;	
			}
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		}
	}
	
	public function vote($visitorId,$formId,$eventId)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
				
		$userId  = decrypted($_SESSION['userId'],KEY);		
		$timestamp = time();
		$ip	= ip();
		$uuid = UUID();
		$mobile = Auth::get("SELECT mobile FROM visitor WHERE id = :id",array(':id'=>$visitorId));
		$mobile = $mobile->mobile;
		unset($_POST['token']);
		unset($_POST['id']);
		unset($_POST['submit']);
		
		$success = true;
		if(!empty($_POST))
		{
			$fields = Auth::get("SELECT validation,field_type,id FROM form_field WHERE root = 0 AND status = 1 AND form_id = :form_id ORDER BY sort_order DESC, id ASC",array(':form_id'=>$formId),true);
			foreach($fields as $field)
			{
				$row = Auth::get("SELECT validation,field_type,id FROM form_field WHERE id = :id",array(':id'=>$field->id));
				$validation = (!empty($row->validation) and is_array(json_decode($row->validation,true)))?json_decode($row->validation,true):null;
			
				if(isset($_POST[$field->id]))
				{
					if(!empty($validation) and in_array('require',$validation) and empty($_POST[$field->id]) and in_array($row->field_type,array('text','date','textarea')))
					{
						$_SESSION["feedback_negative"][] = Auth::field($field->id).' را وارد نمایید ';			
						return false;
					}
					
					if(!empty($validation) and in_array('mobile',$validation) and !empty($_POST[$field->id]) and !mobile($_POST[$field->id]) and in_array($row->field_type,array('text')))
					{
						$_SESSION["feedback_negative"][] = Auth::field($field->id).' نامعتبر می باشد ';			
						return false;
					}
					
					if(!empty($validation) and in_array('email',$validation) and !empty($_POST[$field->id]) and !email($_POST[$field->id]) and in_array($row->field_type,array('text')))
					{
						$_SESSION["feedback_negative"][] = Auth::field($field->id).' نامعتبر می باشد ';			
						return false;
					}
					
					if(!empty($validation) and in_array('nationalcode',$validation) and !empty($_POST[$field->id]) and !nationalCode($_POST[$field->id]) and in_array($row->field_type,array('text')))
					{
						$_SESSION["feedback_negative"][] = Auth::field($field->id).' نامعتبر می باشد ';			
						return false;
					}
					
				}elseif(!empty($validation) and in_array('require',$validation) and in_array($row->field_type,array('select','radio','checkbox')))
				{
					$_SESSION["feedback_negative"][] = Auth::field($field->id).' را انتخاب نمایید ';			
					return false;
				}
				
			}
			
			foreach($_POST as $key=>$value)
			{
				if(is_array($value))
				{
					foreach($value as $_key=>$_value)
					{
						$sql = "INSERT INTO form_data SET
									 form_id = :form_id		
									,field_id = :field_id 
									,data_value = :data_value 
									,timestamp = :timestamp	
									,visitor_id = :visitor_id	
									,event_id = :event_id
									,ip = :ip					
									,uuid = :uuid
									,mobile = :mobile";
							
						$query = $this->db->prepare($sql);
						$query->execute(array(
								 ':form_id'=>$formId	
								,':field_id'=>$key 
								,':data_value'=>$_value
								,':timestamp'=>$timestamp
								,':visitor_id'=>$visitorId
								,':event_id'=>$eventId
								,':ip'=>$ip					
								,':uuid'=>$uuid	
								,':mobile'=>$mobile
						));
					}
				}else{
					$sql = "INSERT INTO form_data SET
								 form_id = :form_id		
								,field_id = :field_id 
								,data_value = :data_value 
								,timestamp = :timestamp	
								,visitor_id = :visitor_id	
								,event_id = :event_id
								,ip = :ip					
								,uuid = :uuid
								,mobile = :mobile";
						
					$query = $this->db->prepare($sql);
					$query->execute(array(
							 ':form_id'=>$formId	
							,':field_id'=>$key 
							,':data_value'=>$value
							,':timestamp'=>$timestamp
							,':visitor_id'=>$visitorId
							,':event_id'=>$eventId
							,':ip'=>$ip					
							,':uuid'=>$uuid	
							,':mobile'=>$mobile
					));
				}
				
				if($query->rowCount() == 0) 
				{
					$success = false;
					$sql = "DELETE FROM form_data WHERE uuid = :uuid AND visitor_id = :visitor_id";					
					$query = $this->db->prepare($sql);
					$query->execute(array(':uuid'=>$uuid,':visitor_id'=>$visitorId));
				}
			}
		}
		
		if($success)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return $visitorId;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
    public function chat($param)
    {
       			
		$uid  = $param['uid'];		
		$timestamp = $param['timestamp'];
		$ip	= $param['ip'];
		$uuid = $param['uuid'];
		$mobile = $param['mobile'];
		$data = $param['data'];
		$faq = $param['faq'];
		$faqType = $param['faqType'];
		$agent = $param['agent'];	
		$param = isset($param['param'])?$param['param']:'';
		$sql = "INSERT INTO chat SET
					 uid  = :uid 		
					,mobile = :mobile 
					,timestamp = :timestamp	
					,ip = :ip	
					,data = :data
					,faq = :faq					
					,faq_type = :faq_type
					,agent = :agent	
					,param = :param
					,uuid = :uuid";
						
		$query = $this->db->prepare($sql);
		$query->execute(array(
			 ':uid'=>$uid	
			,':mobile'=>$mobile 
			,':timestamp'=>$timestamp
			,':ip'=>$ip
			,':data'=>$data
			,':faq'=>$faq					
			,':faq_type'=>$faqType	
			,':agent'=>$agent	
			,':param'=>$param	
			,':uuid'=>$uuid
		));
						
		if($query->rowCount() ==1) 
		{
			return true;
		}	
		
		return false;
		
	}
}
?>