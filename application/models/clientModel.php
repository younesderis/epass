<?php

class ClientModel
{
    public function __construct(Database $db)
    {
        $this->db = $db;
    }
		
	public function login()
    {
		$username = safe(strtolower($_POST['username']));
		$password = safe(english($_POST['password']));
		$password = english($password);		
		$captcha = safe($_POST['captcha']);
		$captcha = english($captcha);

		if(!alphaNumeric($username)) 
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری نامعتبر میباشد.';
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
                FROM admin
                WHERE user_name = :user_name 
				AND trash = 0
				AND user_type IN ('admin','client')";
        $query = $this->db->prepare($sql);
        $query->execute(array(':user_name' => $username));
        
        if ($query->rowCount() != 1)
		{
            $_SESSION["feedback_negative"][] = 'نام کاربری موجود نمی باشد.';
			return false;
        }
		
		$result = $query->fetch();
		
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
						user_name = :user_name";
            $query = $this->db->prepare($sql);
            $query->execute(array(
				 ':user_name' => $username				
				,':user_last_failed_login' => time()
				,':user_ip'=>ip()
			));
            
			$_SESSION["feedback_negative"][] = 'رمز عبور اشتباه میباشد.';
			return false;
        }		
	}	
	
	public function newVisitor()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId  = decrypted($_SESSION['userId'],KEY);
		$cardId = (isset($_POST['cardId']))?safe($_POST['cardId']):null;
		$firstName = (isset($_POST['firstName']))?safe($_POST['firstName']):null;
		$lastName = (isset($_POST['lastName']))?safe($_POST['lastName']):null;
		$nationalCode = safe($_POST['nationalCode']);
		$mobile = (isset($_POST['mobile']))?safe($_POST['mobile']):null;	
		$mobile = english($mobile);	
		$mobile = mobile($mobile);				
		$visitorType = (isset($_POST['visitor_type']))?safe($_POST['visitor_type']):null;
		$timestamp = time();
		$pwd = strRand(5);
		$uuid = UUID();	
		$eventId = (!empty(Auth::_get_('currentEvent')))?Auth::_get_('currentEvent'):0;
		$method = 'offline';
		$webcam = (isset($_POST['webcam']))?$_POST['webcam']:null;
		
		$way = null;
		if(!empty($webcam))
		{
			list($type, $webcam) = explode(';', $webcam);
			list(, $webcam)      = explode(',', $webcam);
			$webcam = base64_decode($webcam);
			$way = 'webcam';
			$pic1 = UUID().'.png';
		}
		
		if(empty($eventId)) 
		{
			$_SESSION["feedback_negative"][] = 'رویداد جاری تعریف نشده است.';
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
				
		if(!empty($nationalCode) and !nationalCode($nationalCode)) 
		{
			$_SESSION["feedback_negative"][] = 'کد ملی نامعتبر میباشد.';
			return false;
		}
		
		if(empty($visitorType)) 
		{
			$_SESSION["feedback_negative"][] = 'لطفا نوع  بازدید کننده را انتخاب نمایید.';
			return false;
		}
		
		if(empty($mobile) and $visitorType !=='foreign') 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل را وارد نمایید.';
			return false;
		}
		
		if(!empty($mobile) and $visitorType !=='foreign' ) 
		{
			$mobile = mobile($mobile);
			if($mobile == false) 
			{
				$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
				return false;
			}			
		}			
		
		if(empty($way))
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
		
		if(empty($cardId)) 
		{
			$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
			return false;
		}
		
		$eventId = Auth::_get_('currentEvent');
		$row = Auth::get("SELECT id FROM visitor WHERE mobile= '$mobile' AND eventId = '$eventId' ORDER BY id DESC");
		if(!empty($row))
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل قبلا در این رویداد ثبت نام کرده است.';
			return false;
		}	
		
		$row = Auth::get("SELECT card_id,mobile,first_name,last_name FROM visitor WHERE card_id = '$cardId' ORDER BY id DESC");
		if(!empty($row))
		{
			if($row->mobile != $mobile)
			{
				$_SESSION["feedback_negative"][] = 'مالک این کارت شماره موبایل دیگری می باشد.';
				$_SESSION["feedback_negative"][] = "{$row->first_name} {$row->last_name} {$row->mobile}";
				return false;
			}			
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
					,method = :method";
		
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
		));
		
		if($query->rowCount() == 1)
		{
			$visitorId = $this->db->lastInsertId();
			
			if(!empty($pic1) and empty($way))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}"))
				{
					$sql = "DELETE FROM visitor WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$visitorId));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			if(!empty($pic1) and !empty($way) and $way == 'webcam')
			{
				if(!file_put_contents("upload/{$pic1}",$webcam))
				{
					$sql = "DELETE FROM visitor WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$visitorId));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;
			$result = Auth::setActivity($userId,$visitorId,$score,0,0);
			
			if($result)
			{
				$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
				return $visitorId;
			}else{
				$sql = "DELETE FROM visitor WHERE id = :id";
				$query = $this->db->prepare($sql);
				$query->execute(array(':id'=>$visitorId));
				if(!empty($pic1) and file_exists("upload/{$pic1}")){unlink("upload/{$pic1}");}
				$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
				return false;	
			}				
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function updateVisitor($visitorId)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId  = decrypted($_SESSION['userId'],KEY);
		$cardId = (isset($_POST['cardId']))?safe($_POST['cardId']):null;
		$firstName = (isset($_POST['firstName']))?safe($_POST['firstName']):null;
		$lastName = (isset($_POST['lastName']))?safe($_POST['lastName']):null;
		$nationalCode = safe($_POST['nationalCode']);
		$mobile = (isset($_POST['mobile']))?safe($_POST['mobile']):null;	
		$mobile = english($mobile);	
		$mobile = mobile($mobile);				
		$visitorType = (isset($_POST['visitor_type']))?safe($_POST['visitor_type']):null;		
		$webcam = (isset($_POST['webcam']))?$_POST['webcam']:null;
		$row = Auth::get("SELECT pic1 FROM visitor WHERE id = '$visitorId' ORDER BY id DESC");
		$timestamp = time();
		$way = null;
		if(!empty($webcam))
		{
			list($type, $webcam) = explode(';', $webcam);
			list(, $webcam)      = explode(',', $webcam);
			$webcam = base64_decode($webcam);
			$way = 'webcam';
			$pic1 = UUID().'.png';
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
				
		if(!empty($nationalCode) and !nationalCode($nationalCode)) 
		{
			$_SESSION["feedback_negative"][] = 'کد ملی نامعتبر میباشد.';
			return false;
		}
		
		if(empty($visitorType)) 
		{
			$_SESSION["feedback_negative"][] = 'لطفا نوع  بازدید کننده را انتخاب نمایید.';
			return false;
		}
		
		if(empty($mobile) and $visitorType !=='foreign') 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل را وارد نمایید.';
			return false;
		}
		
		if(!empty($mobile) and $visitorType !=='foreign' ) 
		{
			$mobile = mobile($mobile);
			if($mobile == false) 
			{
				$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
				return false;
			}			
		}			
		
		if(empty($way) and empty($_FILES['file']['name']))
		{
			$pic1 = $row->pic1;
			
		}elseif(empty($way))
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
		
		if(empty($cardId)) 
		{
			$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
			return false;
		}
		
		$row = Auth::get("SELECT card_id,mobile,first_name,last_name FROM visitor WHERE card_id = '$cardId' ORDER BY id DESC");
		if(!empty($row))
		{
			if($row->mobile != $mobile)
			{
				$_SESSION["feedback_negative"][] = 'مالک این کارت شماره موبایل دیگری می باشد.';
				$_SESSION["feedback_negative"][] = "{$row->first_name} {$row->last_name} {$row->mobile}";
				return false;
			}
		}
				
		
		$sql = "UPDATE visitor SET
					 card_id = :card_id 
					,first_name = :first_name
					,last_name = :last_name 
					,national_code = :national_code	
					,visitor_type = :visitor_type	
					,pic1 = :pic1	
					,timestamp = :timestamp
				WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':card_id'=>$cardId
				,':first_name'=>$firstName
				,':last_name'=>$lastName
				,':national_code'=>$nationalCode
				,':visitor_type'=>$visitorType
				,':pic1'=>$pic1		
				,':timestamp'=>$timestamp
				,':id'=>$visitorId	
		));
		
		if($query->rowCount() == 1)
		{
			if(!empty($pic1) and !empty($_FILES['file']['name']) and empty($way))
			{
				move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}");
			}
			
			if(!empty($pic1) and !empty($way) and $way == 'webcam')
			{
				file_put_contents("upload/{$pic1}",$webcam);
			}
			
			$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;
			$result = Auth::setActivity($userId,$visitorId,$score,0,0);
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return $visitorId;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function additionalInformation()
	{
		$userId  = decrypted($_SESSION['userId'],KEY);
		$id = (isset($_POST['id']))?safe($_POST['id']):0;
		$whatsapp = (isset($_POST['whatsapp']))?safe($_POST['whatsapp']):null;	
		$whatsapp = english($whatsapp);		
		$telegram = (isset($_POST['telegram']))?safe($_POST['telegram']):null;	
		$telegram = english($telegram);				
		$fathertName = (isset($_POST['fathertName']))?safe($_POST['fathertName']):null;
		$identityNo = (isset($_POST['identityNo']))?safe($_POST['identityNo']):null;
		$birthday = (isset($_POST['birthday']))?safe($_POST['birthday']):null;
		$placeBirthday = (isset($_POST['placeBirthday']))?safe($_POST['placeBirthday']):null;
		$phone = (isset($_POST['phone']))?safe($_POST['phone']):null;
		$email = (isset($_POST['email']))?safe($_POST['email']):null;
		$partner = (isset($_POST['partner']))?safe($_POST['partner']):null;
		$companyName = (isset($_POST['companyName']))?safe($_POST['companyName']):null;
		$companyNationalId = (isset($_POST['companyNationalId']))?safe($_POST['companyNationalId']):null;
		$introduce = (isset($_POST['introduce']))?safe($_POST['introduce']):null;
		$companyType = (isset($_POST['companyType']))?safe($_POST['companyType']):null;
		$saleOfficeArea = (isset($_POST['saleOfficeArea']))?safe($_POST['saleOfficeArea']):null;
		$shoppingCenterArea = (isset($_POST['shoppingCenterArea']))?safe($_POST['shoppingCenterArea']):null;
		$warehouseArea = (isset($_POST['warehouseArea']))?safe($_POST['warehouseArea']):null;
		$officeName = (isset($_POST['officeName']))?safe($_POST['officeName']):null;
		$officeOwner = (isset($_POST['officeOwner']))?safe($_POST['officeOwner']):null;
		$startRent = (isset($_POST['startRent']))?safe($_POST['startRent']):null;
		$endRent = (isset($_POST['endRent']))?safe($_POST['endRent']):null;
		$establishedYear = (isset($_POST['establishedYear']))?safe($_POST['establishedYear']):null;
		$officeAddress = (isset($_POST['officeAddress']))?safe($_POST['officeAddress']):null;
		$activityGroup = (isset($_POST['activityGroup']))?jsonEncode($_POST['activityGroup']):null;
		$machineGroup = (isset($_POST['machineGroup']))?jsonEncode($_POST['machineGroup']):null;
		$storeFacilities = (isset($_POST['storeFacilities']))?jsonEncode($_POST['storeFacilities']):null;
		$numberDistributionVehicles = (isset($_POST['numberDistributionVehicles']))?safe($_POST['numberDistributionVehicles']):null;
		$numberStaff = (isset($_POST['numberStaff']))?safe($_POST['numberStaff']):null;
		$numberMarketers = (isset($_POST['numberMarketers']))?safe($_POST['numberMarketers']):null;
		$numberSalesStaff = (isset($_POST['numberSalesStaff']))?safe($_POST['numberSalesStaff']):null;
		$numberFinancialStaff = (isset($_POST['numberFinancialStaff']))?safe($_POST['numberFinancialStaff']):null;
		$geographicalScopeActivity = (isset($_POST['geographicalScopeActivity']))?safe($_POST['geographicalScopeActivity']):null;
		$numberDistributionNetworkCustomers = (isset($_POST['numberDistributionNetworkCustomers']))?safe($_POST['numberDistributionNetworkCustomers']):null;
		$valueAvailableGoods = (isset($_POST['valueAvailableGoods']))?safe($_POST['valueAvailableGoods']):null;
		$amountPurchasedLastYear = (isset($_POST['amountPurchasedLastYear']))?safe($_POST['amountPurchasedLastYear']):null;
		$brandsAvailableDistributionSystem = (isset($_POST['brandsAvailableDistributionSystem']))?safe($_POST['brandsAvailableDistributionSystem']):null;
		$experienceSelling = (isset($_POST['experienceSelling']))?safe($_POST['experienceSelling']):null;
		$nameProductGroups = (isset($_POST['nameProductGroups']))?safe($_POST['nameProductGroups']):null;
		$sourceBuyingProducts = (isset($_POST['sourceBuyingProducts']))?safe($_POST['sourceBuyingProducts']):null;
		$salesMethod = (isset($_POST['salesMethod']))?safe($_POST['salesMethod']):null;
		$possibilityGuarantee = (isset($_POST['possibilityGuarantee']))?safe($_POST['possibilityGuarantee']):null;
		$valueGuarantee = (isset($_POST['valueGuarantee']))?safe($_POST['valueGuarantee']):null;
		$purposePlanObtainRepresentation = (isset($_POST['purposePlanObtainRepresentation']))?safe($_POST['purposePlanObtainRepresentation']):null;
		$estimatedMonthlyPurchases = (isset($_POST['estimatedMonthlyPurchases']))?safe($_POST['estimatedMonthlyPurchases']):null;
		$typeGuarantee = (isset($_POST['typeGuarantee']))?jsonEncode($_POST['typeGuarantee']):null;
		$documents = (isset($_POST['documents']))?jsonEncode($_POST['documents']):null;
		$gender = (isset($_POST['gender']))?safe($_POST['gender']):null;
		$country = (isset($_POST['country']))?safe($_POST['country']):null;
		$province = (isset($_POST['province']))?safe($_POST['province']):null;
		$city = (isset($_POST['city']))?safe($_POST['city']):null;
		$region = (isset($_POST['region']))?safe($_POST['region']):null;
		$district = (isset($_POST['district']))?safe($_POST['district']):null;
		$degree = (isset($_POST['degree']))?safe($_POST['degree']):null;
		$fieldStudy = (isset($_POST['fieldStudy']))?safe($_POST['fieldStudy']):null;
		$favorite = (isset($_POST['favorite']))?safe($_POST['favorite']):null;
		$reasonVisit = (isset($_POST['reasonVisit']))?safe($_POST['reasonVisit']):null;
		$job = (isset($_POST['job']))?safe($_POST['job']):null;
		$partsVisit = (isset($_POST['partsVisit']))?safe($_POST['partsVisit']):null;
		$friendship = (isset($_POST['friendship']))?safe($_POST['friendship']):null;
		$jobName = (isset($_POST['jobName']))?safe($_POST['jobName']):null;
		$jobAddress = (isset($_POST['jobAddress']))?safe($_POST['jobAddress']):null;
		$age = (isset($_POST['age']))?safe($_POST['age']):null;
		
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$sql = "UPDATE visitor SET 
					 whatsapp = :whatsapp
					,telegram = :telegram
					,fathertName = :fathertName
					,identityNo = :identityNo
					,birthday = :birthday
					,placeBirthday = :placeBirthday
					,phone = :phone
					,email = :email
					,partner = :partner	
					,companyName = :companyName
					,companyNationalId = :companyNationalId
					,introduce = :introduce
					,companyType = :companyType
					,saleOfficeArea = :saleOfficeArea
					,shoppingCenterArea = :shoppingCenterArea
					,warehouseArea = :warehouseArea
					,officeName = :officeName
					,officeOwner = :officeOwner
					,startRent = :startRent
					,endRent = :endRent
					,establishedYear = :establishedYear
					,officeAddress = :officeAddress
					,activityGroup = :activityGroup
					,machineGroup = :machineGroup
					,storeFacilities = :storeFacilities
					,numberDistributionVehicles = :numberDistributionVehicles
					,numberStaff = :numberStaff
					,numberMarketers = :numberMarketers
					,numberSalesStaff = :numberSalesStaff
					,numberFinancialStaff = :numberFinancialStaff
					,geographicalScopeActivity = :geographicalScopeActivity
					,numberDistributionNetworkCustomers = :numberDistributionNetworkCustomers
					,valueAvailableGoods = :valueAvailableGoods
					,amountPurchasedLastYear = :amountPurchasedLastYear
					,brandsAvailableDistributionSystem = :brandsAvailableDistributionSystem
					,experienceSelling = :experienceSelling
					,nameProductGroups = :nameProductGroups
					,sourceBuyingProducts = :sourceBuyingProducts
					,salesMethod = :salesMethod
					,possibilityGuarantee = :possibilityGuarantee
					,valueGuarantee = :valueGuarantee
					,purposePlanObtainRepresentation = :purposePlanObtainRepresentation
					,estimatedMonthlyPurchases = :estimatedMonthlyPurchases
					,typeGuarantee = :typeGuarantee
					,documents = :documents
					,gender = :gender
					,country = :country
					,province = :province
					,city = :city
					,region = :region
					,district = :district
					,degree = :degree
					,fieldStudy = :fieldStudy
					,favorite = :favorite
					,reasonVisit = :reasonVisit
					,job = :job
					,partsVisit = :partsVisit
					,friendship = :friendship
					,jobName = :jobName
					,jobAddress = :jobAddress
					,age = :age
				WHERE id = :id";
		$query = $this->db->prepare($sql);
		$query->execute(
			array(
				 ':whatsapp'=>$whatsapp
				,':telegram'=>$telegram
				,':fathertName'=>$fathertName
				,':identityNo'=>$identityNo
				,':birthday'=>$birthday
				,':placeBirthday'=>$placeBirthday
				,':phone'=>$phone
				,':email'=>$email
				,':partner'=>$partner	
				,':companyName'=>$companyName
				,':companyNationalId'=>$companyNationalId
				,':introduce'=>$introduce
				,':companyType'=>$companyType
				,':saleOfficeArea'=>$saleOfficeArea
				,':shoppingCenterArea'=>$shoppingCenterArea
				,':warehouseArea'=>$warehouseArea
				,':officeName'=>$officeName
				,':officeOwner'=>$officeOwner
				,':startRent'=>$startRent
				,':endRent'=>$endRent
				,':establishedYear'=>$establishedYear
				,':officeAddress'=>$officeAddress
				,':activityGroup'=>$activityGroup
				,':machineGroup'=>$machineGroup
				,':storeFacilities'=>$storeFacilities
				,':numberDistributionVehicles'=>$numberDistributionVehicles
				,':numberStaff'=>$numberStaff
				,':numberMarketers'=>$numberMarketers
				,':numberSalesStaff'=>$numberSalesStaff
				,':numberFinancialStaff'=>$numberFinancialStaff
				,':geographicalScopeActivity'=>$geographicalScopeActivity
				,':numberDistributionNetworkCustomers'=>$numberDistributionNetworkCustomers
				,':valueAvailableGoods'=>$valueAvailableGoods
				,':amountPurchasedLastYear'=>$amountPurchasedLastYear
				,':brandsAvailableDistributionSystem'=>$brandsAvailableDistributionSystem
				,':experienceSelling'=>$experienceSelling
				,':nameProductGroups'=>$nameProductGroups
				,':sourceBuyingProducts'=>$sourceBuyingProducts
				,':salesMethod'=>$salesMethod
				,':possibilityGuarantee'=>$possibilityGuarantee
				,':valueGuarantee'=>$valueGuarantee
				,':purposePlanObtainRepresentation'=>$purposePlanObtainRepresentation
				,':estimatedMonthlyPurchases'=>$estimatedMonthlyPurchases
				,':typeGuarantee'=>$typeGuarantee
				,':documents'=>$documents
				,':gender'=>$gender
				,':country'=>$country
				,':province'=>$province
				,':city'=>$city
				,':region'=>$region
				,':district'=>$district
				,':degree'=>$degree
				,':fieldStudy'=>$fieldStudy
				,':favorite'=>$favorite
				,':reasonVisit'=>$reasonVisit
				,':job'=>$job	
				,':partsVisit'=>$partsVisit
				,':friendship'=>$friendship
				,':jobName'=>$jobName
				,':jobAddress'=>$jobAddress	
				,':age'=>$age
				,':id'=>$id				
			)
		);
			
		if($query->rowCount() == 1)
		{
			$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;
			$result = Auth::setActivity($userId,$id,$score,0,0);
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;		
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}	
		
	}
	
	public function updateInformation($id)
	{
		$firstName = (isset($_POST['firstName']))?safe($_POST['firstName']):null;
		$lastName = (isset($_POST['lastName']))?safe($_POST['lastName']):null;
		$nationalCode = safe($_POST['nationalCode']);
		$mobile = (isset($_POST['mobile']))?safe($_POST['mobile']):null;	
		$mobile = english($mobile);	
		$whatsapp = (isset($_POST['whatsapp']))?safe($_POST['whatsapp']):null;	
		$whatsapp = english($whatsapp);		
		$telegram = (isset($_POST['telegram']))?safe($_POST['telegram']):null;	
		$telegram = english($telegram);				
		$fathertName = (isset($_POST['fathertName']))?safe($_POST['fathertName']):null;
		$identityNo = (isset($_POST['identityNo']))?safe($_POST['identityNo']):null;
		$birthday = (isset($_POST['birthday']))?safe($_POST['birthday']):null;
		$placeBirthday = (isset($_POST['placeBirthday']))?safe($_POST['placeBirthday']):null;
		$phone = (isset($_POST['phone']))?safe($_POST['phone']):null;
		$email = (isset($_POST['email']))?safe($_POST['email']):null;
		$partner = (isset($_POST['partner']))?safe($_POST['partner']):null;
		$companyName = (isset($_POST['companyName']))?safe($_POST['companyName']):null;
		$companyNationalId = (isset($_POST['companyNationalId']))?safe($_POST['companyNationalId']):null;
		$introduce = (isset($_POST['introduce']))?safe($_POST['introduce']):null;
		$companyType = (isset($_POST['companyType']))?safe($_POST['companyType']):null;
		$saleOfficeArea = (isset($_POST['saleOfficeArea']))?safe($_POST['saleOfficeArea']):null;
		$shoppingCenterArea = (isset($_POST['shoppingCenterArea']))?safe($_POST['shoppingCenterArea']):null;
		$warehouseArea = (isset($_POST['warehouseArea']))?safe($_POST['warehouseArea']):null;
		$officeName = (isset($_POST['officeName']))?safe($_POST['officeName']):null;
		$officeOwner = (isset($_POST['officeOwner']))?safe($_POST['officeOwner']):null;
		$startRent = (isset($_POST['startRent']))?safe($_POST['startRent']):null;
		$endRent = (isset($_POST['endRent']))?safe($_POST['endRent']):null;
		$establishedYear = (isset($_POST['establishedYear']))?safe($_POST['establishedYear']):null;
		$officeAddress = (isset($_POST['officeAddress']))?safe($_POST['officeAddress']):null;
		$activityGroup = (isset($_POST['activityGroup']))?jsonEncode($_POST['activityGroup']):null;
		$machineGroup = (isset($_POST['machineGroup']))?jsonEncode($_POST['machineGroup']):null;
		$storeFacilities = (isset($_POST['storeFacilities']))?jsonEncode($_POST['storeFacilities']):null;
		$numberDistributionVehicles = (isset($_POST['numberDistributionVehicles']))?safe($_POST['numberDistributionVehicles']):null;
		$numberStaff = (isset($_POST['numberStaff']))?safe($_POST['numberStaff']):null;
		$numberMarketers = (isset($_POST['numberMarketers']))?safe($_POST['numberMarketers']):null;
		$numberSalesStaff = (isset($_POST['numberSalesStaff']))?safe($_POST['numberSalesStaff']):null;
		$numberFinancialStaff = (isset($_POST['numberFinancialStaff']))?safe($_POST['numberFinancialStaff']):null;
		$geographicalScopeActivity = (isset($_POST['geographicalScopeActivity']))?safe($_POST['geographicalScopeActivity']):null;
		$numberDistributionNetworkCustomers = (isset($_POST['numberDistributionNetworkCustomers']))?safe($_POST['numberDistributionNetworkCustomers']):null;
		$valueAvailableGoods = (isset($_POST['valueAvailableGoods']))?safe($_POST['valueAvailableGoods']):null;
		$amountPurchasedLastYear = (isset($_POST['amountPurchasedLastYear']))?safe($_POST['amountPurchasedLastYear']):null;
		$brandsAvailableDistributionSystem = (isset($_POST['brandsAvailableDistributionSystem']))?safe($_POST['brandsAvailableDistributionSystem']):null;
		$experienceSelling = (isset($_POST['experienceSelling']))?safe($_POST['experienceSelling']):null;
		$nameProductGroups = (isset($_POST['nameProductGroups']))?safe($_POST['nameProductGroups']):null;
		$sourceBuyingProducts = (isset($_POST['sourceBuyingProducts']))?safe($_POST['sourceBuyingProducts']):null;
		$salesMethod = (isset($_POST['salesMethod']))?safe($_POST['salesMethod']):null;
		$possibilityGuarantee = (isset($_POST['possibilityGuarantee']))?safe($_POST['possibilityGuarantee']):null;
		$valueGuarantee = (isset($_POST['valueGuarantee']))?safe($_POST['valueGuarantee']):null;
		$purposePlanObtainRepresentation = (isset($_POST['purposePlanObtainRepresentation']))?safe($_POST['purposePlanObtainRepresentation']):null;
		$estimatedMonthlyPurchases = (isset($_POST['estimatedMonthlyPurchases']))?safe($_POST['estimatedMonthlyPurchases']):null;
		$typeGuarantee = (isset($_POST['typeGuarantee']))?jsonEncode($_POST['typeGuarantee']):null;
		$documents = (isset($_POST['documents']))?jsonEncode($_POST['documents']):null;
		$gender = (isset($_POST['gender']))?safe($_POST['gender']):null;
		$country = (isset($_POST['country']))?safe($_POST['country']):null;
		$province = (isset($_POST['province']))?safe($_POST['province']):null;
		$city = (isset($_POST['city']))?safe($_POST['city']):null;
		$region = (isset($_POST['region']))?safe($_POST['region']):null;
		$district = (isset($_POST['district']))?safe($_POST['district']):null;
		$degree = (isset($_POST['degree']))?safe($_POST['degree']):null;
		$fieldStudy = (isset($_POST['fieldStudy']))?safe($_POST['fieldStudy']):null;
		$favorite = (isset($_POST['favorite']))?safe($_POST['favorite']):null;
		$reasonVisit = (isset($_POST['reasonVisit']))?safe($_POST['reasonVisit']):null;
		$job = (isset($_POST['job']))?safe($_POST['job']):null;
		$partsVisit = (isset($_POST['partsVisit']))?safe($_POST['partsVisit']):null;
		$friendship = (isset($_POST['friendship']))?safe($_POST['friendship']):null;
		$jobName = (isset($_POST['jobName']))?safe($_POST['jobName']):null;
		$jobAddress = (isset($_POST['jobAddress']))?safe($_POST['jobAddress']):null;
		$age = (isset($_POST['age']))?safe($_POST['age']):null;
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$sql = "UPDATE visitor SET 
					 first_name = :first_name
					,last_name = :last_name
					,mobile = :mobile
					,national_code = :national_code
					,whatsapp = :whatsapp
					,telegram = :telegram
					,fathertName = :fathertName
					,identityNo = :identityNo
					,birthday = :birthday
					,placeBirthday = :placeBirthday
					,phone = :phone
					,email = :email
					,partner = :partner	
					,companyName = :companyName
					,companyNationalId = :companyNationalId
					,introduce = :introduce
					,companyType = :companyType
					,saleOfficeArea = :saleOfficeArea
					,shoppingCenterArea = :shoppingCenterArea
					,warehouseArea = :warehouseArea
					,officeName = :officeName
					,officeOwner = :officeOwner
					,startRent = :startRent
					,endRent = :endRent
					,establishedYear = :establishedYear
					,officeAddress = :officeAddress
					,activityGroup = :activityGroup
					,machineGroup = :machineGroup
					,storeFacilities = :storeFacilities
					,numberDistributionVehicles = :numberDistributionVehicles
					,numberStaff = :numberStaff
					,numberMarketers = :numberMarketers
					,numberSalesStaff = :numberSalesStaff
					,numberFinancialStaff = :numberFinancialStaff
					,geographicalScopeActivity = :geographicalScopeActivity
					,numberDistributionNetworkCustomers = :numberDistributionNetworkCustomers
					,valueAvailableGoods = :valueAvailableGoods
					,amountPurchasedLastYear = :amountPurchasedLastYear
					,brandsAvailableDistributionSystem = :brandsAvailableDistributionSystem
					,experienceSelling = :experienceSelling
					,nameProductGroups = :nameProductGroups
					,sourceBuyingProducts = :sourceBuyingProducts
					,salesMethod = :salesMethod
					,possibilityGuarantee = :possibilityGuarantee
					,valueGuarantee = :valueGuarantee
					,purposePlanObtainRepresentation = :purposePlanObtainRepresentation
					,estimatedMonthlyPurchases = :estimatedMonthlyPurchases
					,typeGuarantee = :typeGuarantee
					,documents = :documents
					,gender = :gender
					,country = :country
					,province = :province
					,city = :city
					,region = :region
					,district = :district
					,degree = :degree
					,fieldStudy = :fieldStudy
					,favorite = :favorite
					,reasonVisit = :reasonVisit
					,job = :job
					,partsVisit = :partsVisit
					,friendship = :friendship
					,jobName = :jobName
					,jobAddress = :jobAddress
					,age = :age
				WHERE id = :id";
		$query = $this->db->prepare($sql);
		$query->execute(
			array(
				 ':first_name'=>$firstName
				,':last_name'=>$lastName
				,':mobile'=>$mobile
				,':national_code'=>$nationalCode
				,':whatsapp'=>$whatsapp
				,':telegram'=>$telegram
				,':fathertName'=>$fathertName
				,':identityNo'=>$identityNo
				,':birthday'=>$birthday
				,':placeBirthday'=>$placeBirthday
				,':phone'=>$phone
				,':email'=>$email
				,':partner'=>$partner	
				,':companyName'=>$companyName
				,':companyNationalId'=>$companyNationalId
				,':introduce'=>$introduce
				,':companyType'=>$companyType
				,':saleOfficeArea'=>$saleOfficeArea
				,':shoppingCenterArea'=>$shoppingCenterArea
				,':warehouseArea'=>$warehouseArea
				,':officeName'=>$officeName
				,':officeOwner'=>$officeOwner
				,':startRent'=>$startRent
				,':endRent'=>$endRent
				,':establishedYear'=>$establishedYear
				,':officeAddress'=>$officeAddress
				,':activityGroup'=>$activityGroup
				,':machineGroup'=>$machineGroup
				,':storeFacilities'=>$storeFacilities
				,':numberDistributionVehicles'=>$numberDistributionVehicles
				,':numberStaff'=>$numberStaff
				,':numberMarketers'=>$numberMarketers
				,':numberSalesStaff'=>$numberSalesStaff
				,':numberFinancialStaff'=>$numberFinancialStaff
				,':geographicalScopeActivity'=>$geographicalScopeActivity
				,':numberDistributionNetworkCustomers'=>$numberDistributionNetworkCustomers
				,':valueAvailableGoods'=>$valueAvailableGoods
				,':amountPurchasedLastYear'=>$amountPurchasedLastYear
				,':brandsAvailableDistributionSystem'=>$brandsAvailableDistributionSystem
				,':experienceSelling'=>$experienceSelling
				,':nameProductGroups'=>$nameProductGroups
				,':sourceBuyingProducts'=>$sourceBuyingProducts
				,':salesMethod'=>$salesMethod
				,':possibilityGuarantee'=>$possibilityGuarantee
				,':valueGuarantee'=>$valueGuarantee
				,':purposePlanObtainRepresentation'=>$purposePlanObtainRepresentation
				,':estimatedMonthlyPurchases'=>$estimatedMonthlyPurchases
				,':typeGuarantee'=>$typeGuarantee
				,':documents'=>$documents
				,':gender'=>$gender
				,':country'=>$country
				,':province'=>$province
				,':city'=>$city
				,':region'=>$region
				,':district'=>$district
				,':degree'=>$degree
				,':fieldStudy'=>$fieldStudy
				,':favorite'=>$favorite
				,':reasonVisit'=>$reasonVisit
				,':job'=>$job	
				,':partsVisit'=>$partsVisit
				,':friendship'=>$friendship
				,':jobName'=>$jobName
				,':jobAddress'=>$jobAddress	
				,':age'=>$age
				,':id'=>$id				
			)
		);
			
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;		
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}	
		
	}	
		
	public function photography()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId  = decrypted($_SESSION['userId'],KEY);
		$visitorId = (isset($_POST['id']))?safe($_POST['id']):null;
		
		$sql = "SELECT * FROM visitor WHERE id = :id";
		$param = array(':id'=>$visitorId);
		$result = Auth::get($sql,$param);				
		
		if(empty($result)) 
		{
			return false;
		}
		
		if(!empty($result->pic2) and file_exists("upload/{$result->pic2}"))
		{
			$sql = "UPDATE visitor SET pic2 = :pic2 WHERE id = :id";		
			$query = $this->db->prepare($sql);
			$query->execute(array(':id'=>$visitorId,':pic2'=>null));
			unlink("upload/{$result->pic2}");			
		}
		
		$pic2 = upload(
			 array()
			,3*1048*1024
			,$_FILES['file']
			,array(
				 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
			,UUID()
		);	
		
		if($pic2 === false) return false;		
		
		
		$sql = "UPDATE visitor SET pic2 = :pic2 WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(':id'=>$visitorId,':pic2'=>$pic2));
		
		if($query->rowCount() == 1)
		{
			if(!empty($pic2))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic2}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;
			$result = Auth::setActivity($userId,$visitorId,$score,0,0);
			if($result)
			{
				$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
				return true;
			}else{				
				$sql = "UPDATE visitor SET pic2 = :pic2 WHERE id = :id";		
				$query = $this->db->prepare($sql);
				$query->execute(array(':id'=>$visitorId,':pic2'=>''));
				if(!empty($pic2) and file_exists("upload/{$pic2}")){unlink("upload/{$pic2}");}
				$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
				return false;	
			}				
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function score()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId  = decrypted($_SESSION['userId'],KEY);
		$visitorId = (isset($_POST['id']))?safe($_POST['id']):null;
		$score = (isset($_POST['score']))?safe($_POST['score']):0;
		$score = english($score);
		$record = (isset($_POST['record']))?safe($_POST['record']):0;
		$record = english($record);	
		
		if(empty($visitorId)) 
		{
			return false;
		}
				
		
		$result = Auth::setActivity($userId,$visitorId,$score,$record,0);
		if($result)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		}else{				
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;	
		}	
			
	}

	public function credit()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId  = decrypted($_SESSION['userId'],KEY);
		$visitorId = (isset($_POST['id']))?safe($_POST['id']):null;
		$credit = (isset($_POST['credit']))?safe($_POST['credit']):0;
		$credit = english($credit);	
		$credit *=-1;
		
		if(empty($visitorId)) 
		{
			return false;
		}
				
		
		$result = Auth::setActivity($userId,$visitorId,0,0,$credit);
		if($result)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		}else{				
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;	
		}	
			
	}

	public function updateCredit()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$userId  = 0;
		$visitorId = (isset($_POST['id']))?safe($_POST['id']):null;
		$credit = (isset($_POST['credit']))?safe($_POST['credit']):0;
		$credit = english($credit);			
		
		if(empty($visitorId)) 
		{
			return false;
		}
		
		if(empty($credit))
		{
			$_SESSION["feedback_negative"][] = 'مبلغ را وارد نمایید.';
			return false;
		}
		
		$result = Auth::setActivity($userId,$visitorId,0,0,$credit);
		if($result)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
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
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id LIKE :id';
			$params[':id']= $_POST['id'];
		}
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='card_id LIKE :card_id';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='first_name LIKE :first_name';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) && !empty($_POST['lastName']))
		{ 
			$cols[]='last_name LIKE :last_name';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['visitorType']) && $_POST['visitorType'] !='all')
		{ 
			$cols[]='visitor_type = :visitor_type';
			$params[':visitor_type']= $_POST['visitorType'];
		}		
		
		if(isset($_POST['pic2']) && $_POST['pic2'] =='yes')
		{ 
			$cols[]='pic2 IS NOT NULL';			
		}
		
		if(isset($_POST['pic2']) && $_POST['pic2'] =='no')
		{ 
			$cols[]='pic2 IS NULL';			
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
		
		if(!empty($_POST['client']) AND $_POST['client'] !='all') 
		{
			$cols[]= "id IN (SELECT visitor_id FROM visitor_activity WHERE user_id = :client GROUP BY id)";
			$params[':client']= $_POST['client'];
		}
		
	
		if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='eventId = :eventId';
			$params[':eventId']= $_POST['eventId'];
		}
		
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
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id LIKE :id';
			$params[':id']= $_POST['id'];
		}
		
	    if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='card_id LIKE :card_id';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='first_name LIKE :first_name';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) && !empty($_POST['lastName']))
		{ 
			$cols[]='last_name LIKE :last_name';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['visitorType']) && $_POST['visitorType'] !='all')
		{ 
			$cols[]='visitor_type = :visitor_type';
			$params[':visitor_type']= $_POST['visitorType'];
		}		
		
		if(isset($_POST['pic2']) && $_POST['pic2'] =='yes')
		{ 
			$cols[]='pic2 IS NOT NULL';			
		}
		
		if(isset($_POST['pic2']) && $_POST['pic2'] =='no')
		{ 
			$cols[]='pic2 IS NULL';			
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
		
		if(!empty($_POST['client']) AND $_POST['client'] !='all') 
		{
			$cols[]= "id IN (SELECT visitor_id FROM visitor_activity WHERE user_id = :client GROUP BY id)";
			$params[':client']= $_POST['client'];
		}
		
	    if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='eventId = :eventId';
			$params[':eventId']= $_POST['eventId'];
		}
		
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
	
	public function register()
    {
        $userFullname = safe($_POST['fullname']);
		$userMobile = safe($_POST['mobile']);
		$userMobile = english($userMobile);
		$userMobile = mobile($userMobile);		
		$userBlock = (isset($_POST['status']) and !empty($_POST['status']))?$_POST['status']:0;
		$userName = safe(strtolower($_POST['username']));
		$userPassword = safe($_POST['password']);
		$userPassword = english($userPassword);
		$userPasswordHash = hash('md5',$userPassword);	
		$rePassword = (!empty($_POST['rePassword']))? safe($_POST['rePassword']): null;
		$rePassword = english($rePassword);
		$userActivationHash = 'YES';
		$userCreationTimestamp = time();
		$userLastLoginTimestamp = $userCreationTimestamp;
		$userIP = ip();	
		$userType = (isset($_POST['type']) and !empty($_POST['type']))?$_POST['type']:'client';
		$userAccess = (isset($_POST['permit']) and !empty($_POST['permit']))?jsonEncode($_POST['permit']):'';
		$trash = 0;
		$sms = (isset($_POST['sms']) and !empty($_POST['sms']))?$_POST['sms']:0;
		$credit = (!empty($_POST['credit']))? safe($_POST['credit']): 0;
		$score = (!empty($_POST['score']))? safe($_POST['score']): 0;
		$voip = safe($_POST['voip']);
		$currentEvent = (!empty($_POST['currentEvent']))? safe($_POST['currentEvent']): 0;
		if(!alphaNumeric($userName)) 
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری شامل ترکیبی از حروف یا اعداد باید باشد.';
			return false;
		}
		
		if(strlen($userName) < 4)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول نام کاربری باید 4 کاراکتر باشد.';
			return false;
		}
		
		if(strlen($userName) > 11)
		{
			$_SESSION["feedback_negative"][] = 'حداکثر طول نام کاربری باید 11 اراکتر باشد.';
			return false;
		}
		
		$query = $this->db->prepare("SELECT * FROM admin WHERE user_name = :user_name AND user_type = :user_type");
		$query->execute(array(':user_name' => $userName,':user_type' => $userType));
		if($query->rowCount() >= 1)
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری موجود میباشد.';
			return false;
		}
		
		if(!empty($_POST['mobile']) and $userMobile == false)  
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		
		if(empty($userPassword) OR empty($userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور را وارد نمایید.';
			return false;
		} 
			
		if(strlen($userPassword) < 6)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول رمزعبور باید 6 کاراکتر باشد.';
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
		
		if($userPassword !== $rePassword)
		{
			$_SESSION["feedback_negative"][] ='رمزهای عبور مطابقت ندارند.';
			return false;
		} 
		
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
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
					,user_fullname = :user_fullname
					,trash = :trash
					,sms = :sms
					,credit = :credit
					,score = :score
					,voip = :voip
					,currentEvent = :currentEvent";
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
				,':user_type'=>$userType
				,':user_access'=>$userAccess
				,':user_fullname'=>$userFullname
				,':trash'=>$trash
				,':sms'=>$sms
				,':credit'=>$credit
				,':score'=>$score
				,':voip'=>$voip
				,':currentEvent'=>$currentEvent
		));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
			
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}	
	
	public function createNewAccount()
    {
        $userFullname = safe($_POST['fullname']);
		$userMobile = safe($_POST['mobile']);
		$userMobile = english($userMobile);
		$userMobile = mobile($userMobile);		
		$userBlock = (isset($_POST['status']) and !empty($_POST['status']))?$_POST['status']:0;
		$userType = (isset($_POST['type']) and !empty($_POST['type']))?$_POST['type']:'client';
		$userName = ($userType=='user')?$userMobile:safe(strtolower($_POST['username']));
		$userPassword = safe($_POST['password']);
		$userPassword = english($userPassword);
		$userPasswordHash = hash('md5',$userPassword);	
		$rePassword = (!empty($_POST['rePassword']))? safe($_POST['rePassword']): null;
		$rePassword = english($rePassword);
		$userActivationHash = 'YES';
		$userCreationTimestamp = time();
		$userLastLoginTimestamp = $userCreationTimestamp;
		$userIP = ip();			
		$userAccess = (isset($_POST['permit']) and !empty($_POST['permit']))?jsonEncode($_POST['permit']):'';
		$trash = 0;
		$sms = 0;
		
		if(!empty($_POST['mobile']) and $userType !='user' and $userMobile == false)  
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}elseif($userType =='user' and $userMobile == false)
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		if($userType !='user' and !alphaNumeric($userName)) 
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری شامل ترکیبی از حروف یا اعداد باید باشد.';
			return false;
		}
		
		if($userType !='user' and strlen($userName) < 4)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول نام کاربری باید 4 کاراکتر باشد.';
			return false;
		}
		
		if($userType !='user' and strlen($userName) > 11)
		{
			$_SESSION["feedback_negative"][] = 'حداکثر طول نام کاربری باید 11 اراکتر باشد.';
			return false;
		}
		
		if($userType !='user')
		{
			$query = $this->db->prepare("SELECT * FROM admin WHERE user_name = :user_name AND user_type = :user_type");
			$query->execute(array(':user_name' => $userName,':user_type' => $userType));
			if($query->rowCount() >= 1)
			{
				$_SESSION["feedback_negative"][] = 'نام کاربری موجود میباشد.';
				return false;
			}
		}else{
			$query = $this->db->prepare("SELECT * FROM admin WHERE user_mobile = :user_mobile AND user_type = :user_type");
			$query->execute(array(':user_mobile' => $userMobile,':user_type' => $userType));
			if($query->rowCount() >= 1)
			{
				$_SESSION["feedback_negative"][] = 'شماره موبایل موجود میباشد.';
				return false;
			}
		}
		
		if(empty($userPassword) OR empty($userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور را وارد نمایید.';
			return false;
		} 
			
		if(strlen($userPassword) < 6)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول رمزعبور باید 6 کاراکتر باشد.';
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
		
		if($userPassword !== $rePassword)
		{
			$_SESSION["feedback_negative"][] ='رمزهای عبور مطابقت ندارند.';
			return false;
		} 
		
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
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
					,user_fullname = :user_fullname
					,trash = :trash
					,sms = :sms";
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
				,':user_type'=>$userType
				,':user_access'=>$userAccess
				,':user_fullname'=>$userFullname
				,':trash'=>$trash
				,':sms'=>$sms
		));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
			
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}	
		
	public function editAccount($id =0)
    {
        $userFullname = safe($_POST['fullname']);
		$userMobile = safe($_POST['mobile']);
		$userMobile = english($userMobile);
		$userMobile = mobile($userMobile);
		$userType = (isset($_POST['type']) and !empty($_POST['type']))?$_POST['type']:'client';
		$userName = ($userType=='user')?$userMobile:safe(strtolower($_POST['username']));		
		$userBlock = (isset($_POST['status']) and !empty($_POST['status']))?$_POST['status']:0;
		$userCreationTimestamp = time();
		$userLastLoginTimestamp = $userCreationTimestamp;
		$userIP = ip();		
		$sms = (isset($_POST['sms']) and !empty($_POST['sms']))?$_POST['sms']:0;
		$userAccess = (isset($_POST['permit']) and !empty($_POST['permit']))?jsonEncode($_POST['permit']):'';	
		
		

		if(!empty($_POST['mobile']) and $userType !='user' and $userMobile == false)  
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}elseif($userType =='user' and $userMobile == false)
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}		
		
		if($userType !='user' and !alphaNumeric($userName)) 
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری شامل ترکیبی از حروف یا اعداد باید باشد.';
			return false;
		}
		
		if($userType !='user' and strlen($userName) < 4)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول نام کاربری باید 4 کاراکتر باشد.';
			return false;
		}
		
		if($userType !='user' and strlen($userName) > 11)
		{
			$_SESSION["feedback_negative"][] = 'حداکثر طول نام کاربری باید 11 اراکتر باشد.';
			return false;
		}		
		
		if($userType !='user')
		{
			$query = $this->db->prepare("SELECT * FROM admin WHERE user_name = :user_name AND user_type = :user_type AND user_id != :user_id");
			$query->execute(array(':user_name' => $userName, ':user_type' => $userType,':user_id'=>$id));
			if($query->rowCount() >= 1)
			{
				$_SESSION["feedback_negative"][] = 'نام کاربری موجود میباشد.';
				return false;
			}
		}else{
			$query = $this->db->prepare("SELECT * FROM admin WHERE user_mobile = :user_mobile AND user_type = :user_type AND user_id != :user_id");
			$query->execute(array(':user_mobile' => $userMobile, ':user_type' => $userType,':user_id'=>$id));
			if($query->rowCount() >= 1)
			{
				$_SESSION["feedback_negative"][] = 'شماره موبایل موجود میباشد.';
				return false;
			}
		}
		
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$sql = "UPDATE admin SET
					 user_creation_timestamp = :user_creation_timestamp
					,user_ip = :user_ip
					,user_block = :user_block
					,user_name = :user_name
					,user_mobile = :user_mobile						
					,user_type = :user_type
					,user_fullname = :user_fullname
					,user_access = :user_access
					,sms = :sms
				WHERE user_id = :user_id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_creation_timestamp'=>$userCreationTimestamp
				,':user_ip'=>$userIP
				,':user_block'=>$userBlock
				,':user_name'=>$userName
				,':user_mobile'=>$userMobile					
				,':user_type'=>$userType
				,':user_fullname'=>$userFullname
				,':user_access'=>$userAccess
				,':sms'=>$sms
				,':user_id'=>$id		
		));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
			
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}	
	
	public function password($id =0)
    {
        $userPassword = safe($_POST['password']);
		$userPassword = english($userPassword);
		$userPasswordHash = hash('md5',$userPassword);	
		$rePassword = (!empty($_POST['rePassword']))? safe($_POST['rePassword']): null;
		$rePassword = english($rePassword);
		$userCreationTimestamp = time();
		$userIP = ip();	
		
		if(empty($userPassword) OR empty($userPassword))
		{
			$_SESSION["feedback_negative"][] = 'رمز عبور را وارد نمایید.';
			return false;
		} 
			
		if(strlen($userPassword) < 6)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول رمزعبور باید 6 کاراکتر باشد.';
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
		
		if($userPassword !== $rePassword)
		{
			$_SESSION["feedback_negative"][] ='رمزهای عبور مطابقت ندارند.';
			return false;
		} 
		
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$sql = "UPDATE admin SET
					 user_password_hash = :user_password_hash
					,user_creation_timestamp = :user_creation_timestamp
					,user_ip = :user_ip
				WHERE user_id = :user_id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_password_hash'=>$userPasswordHash
				,':user_creation_timestamp'=>$userCreationTimestamp
				,':user_ip'=>$userIP
				,':user_id'=>$id				
		));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
			
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}	
	
	public function edit($id =0)
    {
        $userFullname = safe($_POST['fullname']);
		$userName = safe(strtolower($_POST['username']));
		$userMobile = safe($_POST['mobile']);
		$userMobile = english($userMobile);
		$userMobile = mobile($userMobile);		
		$userBlock = (isset($_POST['status']) and !empty($_POST['status']))?$_POST['status']:0;
		$userCreationTimestamp = time();
		$userLastLoginTimestamp = $userCreationTimestamp;
		$userIP = ip();	
		$userType = (isset($_POST['type']) and !empty($_POST['type']))?$_POST['type']:'client';
		$sms = (isset($_POST['sms']) and !empty($_POST['sms']))?$_POST['sms']:0;
		$userAccess = (isset($_POST['permit']) and !empty($_POST['permit']))?jsonEncode($_POST['permit']):'';
		$credit = (!empty($_POST['credit']))? safe($_POST['credit']): 0;
		$score = (!empty($_POST['score']))? safe($_POST['score']): 0;
		$voip = safe($_POST['voip']);
		$currentEvent = (!empty($_POST['currentEvent']))? safe($_POST['currentEvent']): 0;
		if(!alphaNumeric($userName)) 
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری شامل ترکیبی از حروف یا اعداد باید باشد.';
			return false;
		}
		
		if(strlen($userName) < 4)
		{
			$_SESSION["feedback_negative"][] = 'حداقل طول نام کاربری باید 4 کاراکتر باشد.';
			return false;
		}
		
		if(strlen($userName) > 11)
		{
			$_SESSION["feedback_negative"][] = 'حداکثر طول نام کاربری باید 11 اراکتر باشد.';
			return false;
		}
		
		$query = $this->db->prepare("SELECT * FROM admin WHERE user_name = :user_name AND user_type = :user_type AND user_id != :user_id");
		$query->execute(array(':user_name' => $userName, ':user_type' => $userType,':user_id'=>$id));
		if($query->rowCount() >= 1)
		{
			$_SESSION["feedback_negative"][] = 'نام کاربری موجود میباشد.';
			return false;
		}
		
		if(!empty($_POST['mobile']) and $userMobile == false)  
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$sql = "UPDATE admin SET
					 user_creation_timestamp = :user_creation_timestamp
					,user_ip = :user_ip
					,user_block = :user_block
					,user_name = :user_name
					,user_mobile = :user_mobile						
					,user_type = :user_type
					,user_fullname = :user_fullname
					,user_access = :user_access
					,sms = :sms
					,credit = :credit
					,score = :score
					,voip = :voip
					,currentEvent = :currentEvent
				WHERE user_id = :user_id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_creation_timestamp'=>$userCreationTimestamp
				,':user_ip'=>$userIP
				,':user_block'=>$userBlock
				,':user_name'=>$userName
				,':user_mobile'=>$userMobile					
				,':user_type'=>$userType
				,':user_fullname'=>$userFullname
				,':user_access'=>$userAccess
				,':sms'=>$sms
				,':credit'=>$credit
				,':score'=>$score
				,':voip'=>$voip
				,':currentEvent'=>$currentEvent
				,':user_id'=>$id		
		));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
			
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}		
	
	public function getClient()
    {
		$sql = "SELECT user_id,user_fullname FROM admin WHERE user_type IN('client') AND trash=0 ORDER BY user_fullname ASC";
        $query = $this->db->prepare($sql);
        $query->execute();
		return $query->fetchAll();
    }
	
	public function getEvents()
    {
		$sql = "SELECT id, title FROM event WHERE trash=0";
        $query = $this->db->prepare($sql);
        $query->execute();
		return $query->fetchAll();
    }
	
	public function getForms()
    {
		$sql = "SELECT id, title FROM form";
        $query = $this->db->prepare($sql);
        $query->execute();
		return $query->fetchAll();
    }
	
	public function getAdmins()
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
		
		$cols[]='trash = 0';
		$cols[]="user_type IN('admin','client')";
			
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		
		$sql = "SELECT 
					*
				FROM admin
				$where $_sql 
				ORDER BY user_id DESC $limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	
	public function getTotalAdmins()
    {
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		$cols[]='trash = 0';
		$cols[]="user_type IN('admin','client')";
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM admin
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	
	
	
	public function getUsers()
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
			$per_page= (!empty($_POST['per_page']))?$_POST['per_page']:1;
			$start = $per_page*($page-1);
			$limit="LIMIT $start , $per_page";
		}
		
		if(isset($_POST['fullname']) and !empty($_POST['fullname']))
		{ 
			$cols[] = 'user_fullname LIKE :user_fullname';
			$params[':user_fullname']= "%".$_POST['fullname']."%";
		}
		
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[] = 'user_mobile LIKE :user_mobile';
			$params[':user_mobile']= "%".$_POST['mobile']."%";
		}
		
		if(isset($_POST['status']) and  $_POST['status'] !=100)
		{ 
			$cols[] ='user_block = :user_block';
			$params[':user_block'] = $_POST['status'];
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
			
		$cols[]='trash = 0';
		$cols[]="user_type IN('user')";
			
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		
		$sql = "SELECT 
					*
				FROM admin
				$where $_sql 
				ORDER BY user_id DESC $limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	
	public function getTotalUsers()
    {
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		if(isset($_POST['fullname']) and !empty($_POST['fullname']))
		{ 
			$cols[] = 'user_fullname LIKE :user_fullname';
			$params[':user_fullname']= "%".$_POST['fullname']."%";
		}
		
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[] = 'user_mobile LIKE :user_mobile';
			$params[':user_mobile']= "%".$_POST['mobile']."%";
		}
		
		if(isset($_POST['status']) and  $_POST['status'] !=100)
		{ 
			$cols[] ='user_block = :user_block';
			$params[':user_block'] = $_POST['status'];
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
		
		$cols[]='trash = 0';
		$cols[]="user_type IN('user')";
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM admin
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	
	public function trash($id = 0)
    {
        $sql = "UPDATE admin SET trash = 1, user_block = 0 WHERE user_id = :user_id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(':user_id'=>$id));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;	
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
		
	public function excelVisitor()
	{
		error_reporting(0);
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id LIKE :id';
			$params[':id']= $_POST['id'];
		}
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='card_id LIKE :card_id';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='first_name LIKE :first_name';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) && !empty($_POST['lastName']))
		{ 
			$cols[]='last_name LIKE :last_name';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['visitorType']) && $_POST['visitorType'] !='all')
		{ 
			$cols[]='visitor_type = :visitor_type';
			$params[':visitor_type']= $_POST['visitorType'];
		}		
		
		if(isset($_POST['pic2']) && $_POST['pic2'] =='yes')
		{ 
			$cols[]='pic2 IS NOT NULL';			
		}
		
		if(isset($_POST['pic2']) && $_POST['pic2'] =='no')
		{ 
			$cols[]='pic2 IS NULL';			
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
		
		if(!empty($_POST['client']) AND $_POST['client'] !='all') 
		{
			$cols[]= "id IN (SELECT visitor_id FROM visitor_activity WHERE user_id = :client GROUP BY id)";
			$params[':client']= $_POST['client'];
		}
		
		if(!empty($_POST['client']) AND Auth::mode() == 'client' AND $_POST['client'] !='all') 
		{
			$cols[]= "id IN (SELECT visitor_id FROM visitor_activity WHERE user_id = :user_id GROUP BY visitor_id)";
			$params[':user_id']= decrypted($_SESSION['userId'],KEY);
		}
		
		if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='eventId = :eventId';
			$params[':eventId']= $_POST['eventId'];
		}
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM visitor
				$where $_sql 
				ORDER BY id";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		$rows = $query->fetchAll();
		
		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';
		$SheetIndex = 0;
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex($SheetIndex);
		$objPHPExcel->getActiveSheet()
					->setCellValue("A1", 'شماره بلیط')
					->setCellValue("B1", 'شماره کارت')
					->setCellValue("C1", 'نام')
					->setCellValue("D1", 'نام خانوادگی')
					->setCellValue("E1", 'موبایل')
					->setCellValue("F1", 'کد ملی')
					->setCellValue("G1", 'تاریخ ثبت نام')
					->setCellValue("H1", 'تردد')
					->setCellValue("I1", 'شماره واتساپ')
					->setCellValue("J1", 'شماره تلگرام')
					->setCellValue("K1", 'نام پدر')
					->setCellValue("L1", 'شماره شناسنامه')
					->setCellValue("M1", 'تاریخ تولد')
					->setCellValue("N1", 'محل تولد')
					->setCellValue("O1", 'تلفن ثابت')
					->setCellValue("P1", 'ایمیل')
					->setCellValue("Q1", 'مباشر/شریک')
					->setCellValue("R1", 'نام شرکت')
					->setCellValue("S1", 'شناسه ملی')
					->setCellValue("T1", 'نحوه آشنایی')
					->setCellValue("U1", 'نوع شرکت')
					->setCellValue("V1", 'مساحت دفتر فروش')
					->setCellValue("W1", 'مساحت فروشگاه')
					->setCellValue("X1", 'مساحت انبار')
					->setCellValue("Y1", 'نام دفتر فروش/فروشگاه/انبار')
					->setCellValue("Z1", 'مالکیت فروش/فروشگاه/انبار')
					->setCellValue("AA1", 'تاریخ شروع اجاره')
					->setCellValue("AB1", 'تاریخ پایان اجاره')
					->setCellValue("AB1", 'سال تاسیس فروشگاه/دفتر فروش')
					->setCellValue("AC1", 'آدرس')
					->setCellValue("AD1", 'گروه فعالیت')
					->setCellValue("AE1", 'نوع خودرو')
					->setCellValue("AF1", 'امکانات فروشگاه')
					->setCellValue("AG1", 'تعداد خودرو توزیع')
					->setCellValue("AH1", 'تعداد پرسنل')
					->setCellValue("AI1", 'تعداد بازاریاب')
					->setCellValue("AJ1", 'تعداد کارکنان فروش')
					->setCellValue("AK1", 'تعداد کارکنان مالی')
					->setCellValue("AL1", 'محدوده جغرافیایی فعالیت(توزیع محصولات)')
					->setCellValue("AM1", 'تعداد مشتریان شبکه توزیع')
					->setCellValue("AN1", 'ارزش ریالی کالای موجود(تخمینی)')
					->setCellValue("AO1", 'میزان ریالی کل خرید سال گذشته')
					->setCellValue("AP1", 'برندهای موجود در سیستم توزیع')
					->setCellValue("AQ1", 'تجربه فروش محصولات شرکت')
					->setCellValue("AR1", 'نام گروه های کالا')
					->setCellValue("AS1", 'منبع خرید محصولات شرکت')
					->setCellValue("AT1", 'نحوه فروش')
					->setCellValue("AU1", 'امکان ارائه تضامن')
					->setCellValue("AV1", 'ارزش ریالی حدودی تضامن')
					->setCellValue("AW1", 'هدف و برنامه جهت اخذ نمایندگی')
					->setCellValue("AX1", 'تخمین خرید ریالی ماهیانه از محصولات شرکت(در صورت اخذ نمایندگی)')
					->setCellValue("AY1", 'نوع تضامن')
					->setCellValue("AZ1", 'مدارک شاهد جهت صفحه گذاری')
					->setCellValue("BA1", 'بازدید کننده')
					->setCellValue("BB1", 'کد رهگیری')
					->setCellValue("BC1", 'تصویر')
					->setCellValue("BD1", 'اعتبار')
					->setCellValue("BE1", 'جنسیت')
					->setCellValue("BF1", 'کشور')
					->setCellValue("BG1", 'استان')
					->setCellValue("BH1", 'شهر')
					->setCellValue("BI1", 'منطقه')
					->setCellValue("BJ1", 'محله')
					->setCellValue("BK1", 'سن')
					->setCellValue("BL1", 'تحصیلات')
					->setCellValue("BM1", 'رشته تحصیلی')
					->setCellValue("BN1", 'علاقمندی شما')
					->setCellValue("BO1", 'دلیل مراجعه به ایونت')
					->setCellValue("BP1", 'شغل')
					->setCellValue("BQ1", 'از کدام قسمت ها بازدید میکنید؟')
					->setCellValue("BR1", 'طریقه آشنایی با ایونت؟')
					->setCellValue("BS1", 'نام کسب و کار شما')
					->setCellValue("BT1", 'آدرس محل کار')
					->setCellValue("BU1", 'امتیاز');
					
		$i=1;
		$visitorType = Auth::var('visitorType');										
		foreach($rows as $row)
		{
			$_tracking = '';
			$tracking = Auth::activity($row->id,((!empty($_POST['client']) and $_POST['client'] !='all')?$_POST['client']:0)); 
			if(!empty($tracking))
			{
				foreach($tracking as $_row)
				{
					$_tracking .= Auth::_get_('user_fullname',$_row->user_id).' - '.jdate('m/d-H:i',$_row->timestamp)." \r\n ";
				}
			}
			
			$i++;
			$objPHPExcel->getActiveSheet()
					->setCellValue("A$i", $row->id)
					->setCellValue("B$i", $row->card_id)
					->setCellValue("C$i", $row->first_name)
					->setCellValue("D$i", $row->last_name)
					->setCellValue("E$i", $row->mobile)
					->setCellValue("F$i", $row->national_code)
					->setCellValue("G$i", ((isset($row->timestamp) and !empty($row->timestamp))?jdate('Y/m/d',$row->timestamp):''))
					->setCellValue("H$i", $_tracking)
					->setCellValue("I$i", $row->whatsapp)
					->setCellValue("J$i", $row->telegram)
					->setCellValue("K$i", $row->fathertName)
					->setCellValue("L$i", $row->identityNo)
					->setCellValue("M$i", $row->birthday)
					->setCellValue("N$i", $row->placeBirthday)
					->setCellValue("O$i", $row->phone)
					->setCellValue("P$i", $row->email)
					->setCellValue("Q$i", $row->partner)
					->setCellValue("R$i", $row->companyName)
					->setCellValue("S$i", $row->companyNationalId)
					->setCellValue("T$i", $row->introduce)
					->setCellValue("U$i", $row->companyType)
					->setCellValue("V$i", $row->saleOfficeArea)
					->setCellValue("W$i", $row->shoppingCenterArea)
					->setCellValue("X$i", $row->warehouseArea)
					->setCellValue("Y$i", $row->officeName)
					->setCellValue("Z$i", $row->officeOwner)
					->setCellValue("AA$i", $row->startRent)
					->setCellValue("AB$i", $row->endRent)
					->setCellValue("AB$i", $row->establishedYear)
					->setCellValue("AC$i", $row->officeAddress)
					->setCellValue("AD$i", (!empty($row->activityGroup))?implode(',',json_decode($row->activityGroup,true)):'')
					->setCellValue("AE$i", (!empty($row->machineGroup))?implode(',',json_decode($row->machineGroup,true)):'')
					->setCellValue("AF$i", (!empty($row->storeFacilities))?implode(',',json_decode($row->storeFacilities,true)):'')
					->setCellValue("AG$i", $row->numberDistributionVehicles)
					->setCellValue("AH$i", $row->numberStaff)
					->setCellValue("AI$i", $row->numberMarketers)
					->setCellValue("AJ$i", $row->numberSalesStaff)
					->setCellValue("AK$i", $row->numberFinancialStaff)
					->setCellValue("AL$i", $row->geographicalScopeActivity)
					->setCellValue("AM$i", $row->numberDistributionNetworkCustomers)
					->setCellValue("AN$i", numberFormat($row->valueAvailableGoods))
					->setCellValue("AO$i", numberFormat($row->amountPurchasedLastYear))
					->setCellValue("AP$i", $row->brandsAvailableDistributionSystem)
					->setCellValue("AQ$i", $row->experienceSelling)
					->setCellValue("AR$i", $row->nameProductGroups)
					->setCellValue("AS$i", $row->sourceBuyingProducts)
					->setCellValue("AT$i", $row->salesMethod)
					->setCellValue("AU$i", $row->possibilityGuarantee)
					->setCellValue("AV$i", numberFormat($row->valueGuarantee))
					->setCellValue("AW$i", $row->purposePlanObtainRepresentation)
					->setCellValue("AX$i", numberFormat($row->estimatedMonthlyPurchases))
					->setCellValue("AY$i", (!empty($row->typeGuarantee))?implode(',',json_decode($row->typeGuarantee,true)):'')
					->setCellValue("AZ$i", (!empty($row->documents))?implode(',',json_decode($row->documents,true)):'')
					->setCellValue("BA$i", (isset($visitorType[$row->visitor_type]))?$visitorType[$row->visitor_type]:'')
					->setCellValue("BB$i", $row->pwd)
					->setCellValue("BC$i", $row->pic2)
					->setCellValue("BD$i", numberFormat(Auth::credit($row->mobile)))
					->setCellValue("BE$i", (!empty($row->gender)?Auth::variable($row->gender):''))
					->setCellValue("BF$i", (!empty($row->country)?Auth::variable($row->country):''))
					->setCellValue("BG$i", (!empty($row->province)?Auth::variable($row->province):''))
					->setCellValue("BH$i", (!empty($row->city)?Auth::variable($row->city):''))
					->setCellValue("BI$i", $row->region)
					->setCellValue("BG$i", $row->district)
					->setCellValue("BK$i", (!empty($row->age)?Auth::variable($row->age):''))
					->setCellValue("BL$i", (!empty($row->degree)?Auth::variable($row->degree):''))
					->setCellValue("BM$i", (!empty($row->fieldStudy)?Auth::variable($row->fieldStudy):''))
					->setCellValue("BN$i", (!empty($row->favorite)?Auth::variable($row->favorite):''))
					->setCellValue("BO$i", (!empty($row->reasonVisit)?Auth::variable($row->reasonVisit):''))
					->setCellValue("BP$i", (!empty($row->job)?Auth::variable($row->job):''))
					->setCellValue("BQ$i", (!empty($row->partsVisit)?Auth::variable($row->partsVisit):''))
					->setCellValue("BR$i", (!empty($row->friendship)?Auth::variable($row->friendship):''))
					->setCellValue("BS$i", $row->jobName)
					->setCellValue("BT$i", $row->jobAddress)
					->setCellValue("BU$i", Auth::score($row->id));
		}
		$objPHPExcel->getActiveSheet()->setTitle()->setRightToLeft(true);
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('upload/'.$FileName);
		$objPHPExcel->disconnectWorksheets();
		unset($objPHPExcel);
		$_SESSION["feedback_positive"][] = '<a href="'.URL.'upload/'.$FileName.'" target="blank">'.$FileName.'</a>';
	}
	
	public function excelVisitorByPic()
	{
		error_reporting(0);
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id LIKE :id';
			$params[':id']= $_POST['id'];
		}
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='card_id LIKE :card_id';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='first_name LIKE :first_name';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) && !empty($_POST['lastName']))
		{ 
			$cols[]='last_name LIKE :last_name';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['visitorType']) && $_POST['visitorType'] !='all')
		{ 
			$cols[]='visitor_type = :visitor_type';
			$params[':visitor_type']= $_POST['visitorType'];
		}		
		
		if(isset($_POST['pic1']) && $_POST['pic1'] =='yes')
		{ 
			$cols[]='pic1 IS NOT NULL';			
		}
		
		if(isset($_POST['pic1']) && $_POST['pic1'] =='no')
		{ 
			$cols[]='pic1 IS NULL';			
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
		
		if(!empty($_POST['client']) AND $_POST['client'] !='all') 
		{
			$cols[]= "id IN (SELECT visitor_id FROM visitor_activity WHERE user_id = :client GROUP BY id)";
			$params[':client']= $_POST['client'];
		}
		
		if(!empty($_POST['client']) AND Auth::mode() == 'client' AND $_POST['client'] !='all') 
		{
			$cols[]= "id IN (SELECT visitor_id FROM visitor_activity WHERE user_id = :user_id GROUP BY visitor_id)";
			$params[':user_id']= decrypted($_SESSION['userId'],KEY);
		}
		
		if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='eventId = :eventId';
			$params[':eventId']= $_POST['eventId'];
		}
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM visitor
				$where $_sql 
				ORDER BY id";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		$rows = $query->fetchAll();
		
		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';
		$SheetIndex = 0;
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex($SheetIndex);
		$objPHPExcel->getActiveSheet()
			->setCellValue("A1", 'نام')
			->setCellValue("B1", 'نام خانوادگی')
			->setCellValue("C1", 'شماره موبایل')
			->setCellValue("D1", 'تصویر');
					
		$i=1;
		foreach($rows as $row)
		{
			$i++;
			$objPHPExcel->getActiveSheet()
				->setCellValue("A$i", $row->first_name)	
				->setCellValue("B$i", $row->last_name)
				->setCellValue("C$i", $row->mobile);				
				
			if(!empty($row->pic1) and file_exists("upload/{$row->pic1}"))
			{
				$objPHPExcel->getActiveSheet()->getRowDimension($i)->setRowHeight(500);			
				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setName("$row->first_name$i");
				$objDrawing->setDescription("$row->last_name$i");
				$objDrawing->setPath("upload/{$row->pic1}");
				$objDrawing->setWidthAndHeight(500,500);				
				$objDrawing->setCoordinates("D$i");
				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
				unset($objDrawing);
			}
		}
		
		$objPHPExcel->getActiveSheet()->setTitle()->setRightToLeft(true);
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('api/'.$FileName);
		$objPHPExcel->disconnectWorksheets();
		unset($objPHPExcel);
		$_SESSION["feedback_positive"][] = '<a href="'.URL.'api/'.$FileName.'" target="blank">'.$FileName.'</a>';
	}
	
	public function getSetting()
	{
		$sql = "SELECT * FROM setting";
		$query = $this->db->prepare($sql);
		$query->execute();
		return $query->fetchAll();
	}
		
	public function setting1()
    {
		if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}

		try
		{
			if(!empty($_POST))
			{
				foreach($_POST as $key=>$value)
				{
					$value = (!is_array($value))?safe($value):jsonEncode($value);
					if($key != 'submit' and $key != 'token')
					{
						$query = $this->db->prepare("SELECT * FROM setting WHERE k = :k");
						$query->execute(array(':k'=> $key));	
						if($query->rowCount()==1)
						{
							$query = $this->db->prepare("UPDATE setting SET v = :v WHERE k = :k");
							$query->execute(array(':k'=> $key, ':v'=>$value));
						}else{
							$query = $this->db->prepare("INSERT INTO setting SET k = :k,v = :v");
							$query->execute(array(':k'=> $key, ':v'=>$value));
						}		
					}					
				}
				
				$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
				return true;
			}				
				
		}catch(Exception $e)
		{
			$_SESSION["feedback_negative"][] = $e->getMessage();
			return false;
		}		
		return false;
	}
	
	public function setting2()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$oldLogo = Auth::setting('logo');		
		$logo = attach(
			 array()
			,3*1048*1024
			,$_FILES['file']
			,array(
				 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
		);	
		
		if($logo === false) return false;
		
		$query = $this->db->prepare("SELECT * FROM setting WHERE k = :k");
		$query->execute(array(':k'=> 'logo'));	
		if($query->rowCount()==1)
		{
			$query = $this->db->prepare("UPDATE setting SET v = :v WHERE k = :k");
			$query->execute(array(':k'=>'logo', ':v'=>$logo));
		}else{
			$query = $this->db->prepare("INSERT INTO setting SET k = :k,v = :v");
			$query->execute(array(':k'=> 'logo', ':v'=>$logo));
		}	
		
		if($query->rowCount() == 1)
		{
			if(!empty($logo))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$logo}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			if(!empty($oldLogo) and file_exists("upload/{$oldLogo}")){unlink("upload/{$oldLogo}");}					
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function setting3()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$oldLogo = Auth::setting('favicon');		
		$logo = attach(
			 array('png')
			,300*1024
			,$_FILES['file']
			,array(
				'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
		);	
		
		if($logo === false) return false;
		
		$query = $this->db->prepare("SELECT * FROM setting WHERE k = :k");
		$query->execute(array(':k'=> 'favicon'));	
		if($query->rowCount()==1)
		{
			$query = $this->db->prepare("UPDATE setting SET v = :v WHERE k = :k");
			$query->execute(array(':k'=>'favicon', ':v'=>$logo));
		}else{
			$query = $this->db->prepare("INSERT INTO setting SET k = :k,v = :v");
			$query->execute(array(':k'=> 'favicon', ':v'=>$logo));
		}	
		
		if($query->rowCount() == 1)
		{
			if(!empty($logo))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$logo}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			if(!empty($oldLogo) and file_exists("upload/{$oldLogo}")){unlink("upload/{$oldLogo}");}					
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function chatbot()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$oldLogo = Auth::setting('favicon');		
		$logo = attach(
			 array('png')
			,5*1024*1024
			,$_FILES['file']
			,array(
				'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
		);	
		
		if($logo === false) return false;
		
		$query = $this->db->prepare("SELECT * FROM setting WHERE k = :k");
		$query->execute(array(':k'=> 'chatbot'));	
		if($query->rowCount()==1)
		{
			$query = $this->db->prepare("UPDATE setting SET v = :v WHERE k = :k");
			$query->execute(array(':k'=>'chatbot', ':v'=>$logo));
		}else{
			$query = $this->db->prepare("INSERT INTO setting SET k = :k,v = :v");
			$query->execute(array(':k'=> 'chatbot', ':v'=>$logo));
		}	
		
		if($query->rowCount() == 1)
		{
			if(!empty($logo))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$logo}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			if(!empty($oldLogo) and file_exists("upload/{$oldLogo}")){unlink("upload/{$oldLogo}");}					
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function finetune()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$fileOld = Auth::setting('finetune');		
		$file = upload(
			 array('pdf')
			,9*1024*1024
			,$_FILES['file']
			,array(
				'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حداکثر حجم مجاز 9مگ میباشد.'
			)
			,UUID()
		);	
		
		if($file === false) return false;
		
		$query = $this->db->prepare("SELECT * FROM setting WHERE k = :k");
		$query->execute(array(':k'=> 'finetune'));	
		if($query->rowCount()==1)
		{
			$query = $this->db->prepare("UPDATE setting SET v = :v WHERE k = :k");
			$query->execute(array(':k'=>'finetune', ':v'=>$file));
		}else{
			$query = $this->db->prepare("INSERT INTO setting SET k = :k,v = :v");
			$query->execute(array(':k'=> 'finetune', ':v'=>$file));
		}	
		
		if($query->rowCount() == 1)
		{
			if(!empty($file))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$file}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری فایل لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			if(!empty($fileOld) and file_exists("upload/{$fileOld}")){unlink("upload/{$fileOld}");}					
			$_SESSION["feedback_positive"][] = 'عملیات بارگزاری و ارسال با موفقیت انجام شد.';
			return $file;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function finetuneAvatar()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$fileOld = Auth::setting('finetune_avatar');		
		$file = upload(
			 array('pdf')
			,9*1024*1024
			,$_FILES['file']
			,array(
				'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حداکثر حجم مجاز 9مگ میباشد.'
			)
			,UUID()
		);	
		
		if($file === false) return false;
		
		$query = $this->db->prepare("SELECT * FROM setting WHERE k = :k");
		$query->execute(array(':k'=> 'finetune_avatar'));	
		if($query->rowCount()==1)
		{
			$query = $this->db->prepare("UPDATE setting SET v = :v WHERE k = :k");
			$query->execute(array(':k'=>'finetune_avatar', ':v'=>$file));
		}else{
			$query = $this->db->prepare("INSERT INTO setting SET k = :k,v = :v");
			$query->execute(array(':k'=> 'finetune_avatar', ':v'=>$file));
		}	
		
		if($query->rowCount() == 1)
		{
			if(!empty($file))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$file}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری فایل لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			if(!empty($fileOld) and file_exists("upload/{$fileOld}")){unlink("upload/{$fileOld}");}					
			$_SESSION["feedback_positive"][] = 'عملیات بارگزاری و ارسال با موفقیت انجام شد.';
			return $file;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function vote($visitorId)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$form = Auth::get("SELECT survey FROM event WHERE id = :id",array(':id'=>Auth::_get_('currentEvent')));
		if(empty($form->survey))
		{
			$_SESSION["feedback_negative"][] = 'نظرسنجی فعال نمی باشد.';			
			return false;
		}	
		
		$userId  = decrypted($_SESSION['userId'],KEY);
		$formId = $form->survey;
		$eventId = Auth::_get_('currentEvent');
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
			$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;
			$result = Auth::setActivity($userId,$visitorId,$score,0,0);
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return $visitorId;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function getVotes()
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
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE card_id LIKE :card_id)';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE first_name LIKE :first_name)';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) and !empty($_POST['lastName']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE last_name LIKE :last_name)';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
	    if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['formId']) && $_POST['formId'] !='all')
		{ 
			$cols[]='form_id = :form_id';
			$params[':form_id']= $_POST['formId'];
		}
		
		if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='event_id = :event_id';
			$params[':event_id']= $_POST['eventId'];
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
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM form_data
				$where $_sql 
				GROUP BY visitor_id,form_id
				ORDER BY id DESC $limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	
	public function getTotalVotes()
    {
		$cols=array();
		$params=array();
		$_sql='';
		$where='';	
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE card_id LIKE :card_id)';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE first_name LIKE :first_name)';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) and !empty($_POST['lastName']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE last_name LIKE :last_name)';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
	    if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['formId']) && $_POST['formId'] !='all')
		{ 
			$cols[]='form_id = :form_id';
			$params[':form_id']= $_POST['formId'];
		}
		
		if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='event_id = :event_id';
			$params[':event_id']= $_POST['eventId'];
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
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM form_data
				$where $_sql
				GROUP BY visitor_id,form_id";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	
	public function excelVote()
	{
		error_reporting(0);
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		if(isset($_POST['cardId']) and !empty($_POST['cardId']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE card_id LIKE :card_id)';
			$params[':card_id']= '%'.$_POST['cardId'].'%';
		}
		
		if(isset($_POST['firstName']) and !empty($_POST['firstName']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE first_name LIKE :first_name)';
			$params[':first_name']= '%'.$_POST['firstName'].'%';
		}
		
		if(isset($_POST['lastName']) and !empty($_POST['lastName']))
		{ 
			$cols[]='visitor_id IN (SELECT id FROM visitor WHERE last_name LIKE :last_name)';
			$params[':last_name']= '%'.$_POST['lastName'].'%';
		}
		
	    if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';;
		}
		
		if(isset($_POST['formId']) && $_POST['formId'] =='all')
		{ 
			$_SESSION["feedback_negative"][] = 'لطفا فرم را انتخاب کنید.';
			return false;
		}
		
		if(isset($_POST['formId']) && $_POST['formId'] !='all')
		{ 
			$cols[]='form_id = :form_id';
			$params[':form_id']= $_POST['formId'];
		}
		
		if(isset($_POST['eventId']) && $_POST['eventId'] !='all')
		{ 
			$cols[]='event_id = :event_id';
			$params[':event_id']= $_POST['eventId'];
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
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';
		$SheetIndex = 0;
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex($SheetIndex);
		$objPHPExcel->getActiveSheet()
					->setCellValue("A1", 'نام')
					->setCellValue("B1", 'نام خانوادگی')
					->setCellValue("C1", 'موبایل')
					->setCellValue("D1", 'رویداد')
					->setCellValue("E1", 'تاریخ');
		$column = 'F';
		$row=1;
		
		$results = Auth::get("SELECT id,title,field_type,id FROM form_field WHERE form_id = :form_id AND root=0 ORDER BY sort_order DESC, id ASC",array(':form_id'=>$_POST['formId']),true);
		foreach($results as $result)
		{
			$objPHPExcel->getActiveSheet()->setCellValue($column.$row, $result->title);
			$column++;
		}			
		
		
		$_results = Auth::get("SELECT visitor_id,event_id,mobile,timestamp FROM form_data $where $_sql GROUP BY visitor_id",$params,true);
		
		$row = 2;
		if(!empty($_results))
		{
			foreach($_results as $_result)
			{
				$column = 'F';
				$info = Auth::info($_result->mobile);
				$objPHPExcel->getActiveSheet()
					->setCellValue("A$row", $info->first_name)
					->setCellValue("B$row", $info->last_name)
					->setCellValue("C$row", $_result->mobile)
					->setCellValue("D$row", Auth::event($_result->event_id))
					->setCellValue("E$row", ((isset($_result->timestamp) and !empty($_result->timestamp))?jdate('Y/m/d H:i',$_result->timestamp):''));
				
				foreach($results as $result)
				{
					$data = Auth::get("SELECT * FROM form_data WHERE form_id = :form_id AND visitor_id = :visitor_id AND field_id = :field_id",array(':form_id'=>$_POST['formId'],':visitor_id'=>$_result->visitor_id,':field_id'=>$result->id));
					if(in_array($result->field_type,array('select','radio','checkbox')))
					{
						$field = Auth::get("SELECT GROUP_CONCAT(title SEPARATOR ', ') AS title FROM form_field WHERE id IN (SELECT data_value FROM form_data WHERE form_id = :form_id AND visitor_id = :visitor_id AND field_id = :field_id)",array(':form_id'=>$_POST['formId'],':visitor_id'=>$_result->visitor_id,':field_id'=>$result->id));
										
						$objPHPExcel->getActiveSheet()->setCellValue($column.$row, $field->title);
					}else{
						$objPHPExcel->getActiveSheet()->setCellValue($column.$row, $data->data_value);
					}
					$column++;
				}
				
				$row++;
			}
		}
		
		$objPHPExcel->getActiveSheet()->setTitle()->setRightToLeft(true);
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('upload/'.$FileName);
		$objPHPExcel->disconnectWorksheets();
		unset($objPHPExcel);
		$_SESSION["feedback_positive"][] = '<a href="'.URL.'upload/'.$FileName.'" target="blank">'.$FileName.'</a>';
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
			,5*1048*1024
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
}
?>