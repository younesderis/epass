<?php
class Client extends Controller
{
    var $mode = array('admin','client'); 
	public function __construct()
    {
        parent::__construct();		
	}
		
	function dashboard()
    {
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		
		$this->view->tickets = Auth::get("SELECT ticket.timestamp,ticket.title,admin.user_fullname as fullname,ticket.uuid,ticket.status FROM ticket LEFT JOIN admin ON(admin.user_id = ticket.uid) WHERE root = 0 GROUP BY ticket.id ORDER BY ticket.priority DESC,ticket.status ASC,ticket.id DESC LIMIT 4",array(),true);	
		$this->view->invoices = Auth::get("SELECT *	FROM financial ORDER BY id DESC LIMIT 5",array(),true);	
		$this->view->visitors = Auth::get("SELECT *	FROM visitor ORDER BY id DESC LIMIT 5",array(),true);	
		$this->view->logins = Auth::get("SELECT * FROM admin ORDER BY user_last_login_timestamp DESC LIMIT 7",array(),true);
		$this->view->votes = Auth::get("SELECT * FROM form_data GROUP BY visitor_id,form_id ORDER BY id DESC LIMIT 4",array(),true);


		if(Auth::mode() == 'admin') 
		{
			$this->view->render('client/clientDashboard',false,'client');	
			exit;
		}elseif(Auth::mode() == 'client')
		{
			$this->view->render('client/clientDashboard2',false,'client');	
			exit;
		}  
		
    }

	function login()
	{
		if(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode)) redirect(URL . 'client/dashboard');
		
		$model = $this->loadModel('client');
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'login')
		{
			$result = $model->login();
			if($result) 
			{
				redirect(URL . 'client/dashboard');				
			}
		}
				
		$this->view->render('client/login',false);		
	}
	
	function logout()
    {
       setcookie('rememberme', false, time() - COOKIE_RUNTIME, '/', COOKIE_DOMAIN);
       Session::destroy();
       redirect(URL . 'client/login');	  
    }	
	
	function account($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('register')){$this->view->render('client/403',false,'client');exit;}
		$model = $this->loadModel('client');		
		
		if(isset($params[2]) and $params[2] == 'user')
		{
			if(isset($params[3]) and $params[3] == 'new')
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->createNewAccount();
					if($result) 
					{
						unset($_POST);
					}
				}
				
				$this->view->render('client/account.user.new',false,'client');
				exit;
			}
			
			if(isset($params[3]) and $params[3] == 'password')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM admin WHERE md5(user_id) = :user_id";
				$param = array(':user_id'=>$id);
				$result = Auth::get($sql,$param);
				$this->view->row  = $result;	
				if($result != false)
				{
					if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
					{
						$result = $model->password($result->user_id);
						if($result) 
						{
							unset($_POST);
						}
					}				
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
					redirect(URL . 'client/account/user');
				}
				$this->view->redirect = URL.'client/account/user';
				$this->view->render('client/account.change.password',false,'client');
				exit;
			}
			
			if(isset($params[3]) and $params[3] == 'edit')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM admin WHERE md5(user_id) = :user_id";
				$param = array(':user_id'=>$id);
				$result = Auth::get($sql,$param);
				$this->view->row  = $result;	
				if($result != false)
				{
					if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
					{
						$result = $model->editAccount($result->user_id);
						if($result) 
						{
							unset($_POST);
						}
					}				
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
					redirect(URL . 'client/account/user');
				}				

				$this->view->render('client/account.user.edit',false,'client');
				exit;
			}
			
			if(isset($params[3]) and $params[3] == 'trash')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM admin WHERE md5(user_id) = :user_id";
				$param = array(':user_id'=>$id);
				$result = Auth::get($sql,$param);
				$this->view->row  = $result;	
				if($result != false)
				{
					$result = $model->trash($result->user_id);
					if($result) 
					{
						redirect(URL . "client/account/user");
					}								
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
					redirect(URL . 'client/account/user');
				}			
			}
			
			if(isset($_POST['submit']) and $_POST['submit'] == 'excel')
			{
				$result = $model->excelUser('user');
					
			}
			
			$this->view->rows = $model->getUsers();
			$this->view->total = $model->getTotalUsers();
			$this->view->render('client/account.user.list',false,'client');
			exit;
		}
		
		$this->view->render('client/403',false,'client');exit;
	}
	
	function register($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('register')){$this->view->render('client/403',false,'client');exit;}
		$model = $this->loadModel('client');
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->register();
				if($result) 
				{
					unset($_POST);
				}
			}
			
			$this->view->currentEvent = Auth::get("SELECT * FROM event WHERE status = 1 and trash = 0",array(),true);		
			$this->view->render('client/clientRegister',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'password')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM admin WHERE md5(user_id) = :user_id";
			$param = array(':user_id'=>$id);
			$result = Auth::get($sql,$param);
			$this->view->row  = $result;	
			if($result != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->password($result->user_id);
					if($result) 
					{
						unset($_POST);
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/register');
			}
			
			$this->view->render('client/clientChangePassword',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM admin WHERE md5(user_id) = :user_id";
			$param = array(':user_id'=>$id);
			$result = Auth::get($sql,$param);
			$this->view->row  = $result;	
			if($result != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($result->user_id);
					if($result) 
					{
						unset($_POST);
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/register');
			}
			
			$this->view->currentEvent = Auth::get("SELECT * FROM event WHERE status = 1 and trash = 0",array(),true);
			$this->view->render('client/clientEdit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM admin WHERE md5(user_id) = :user_id";
			$param = array(':user_id'=>$id);
			$result = Auth::get($sql,$param);
			$this->view->row  = $result;	
			if($result != false)
			{
				$result = $model->trash($result->user_id);
				if($result) 
				{
					redirect(URL . "client/register");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/register');
			}			
		}
		
		$this->view->rows = $model->getAdmins();
		$this->view->total = $model->getTotalAdmins();
		$this->view->render('client/clientList',false,'client');
		exit;		
	}
		
	function basicInformation($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('basicInformation')){$this->view->render('client/403',false,'client');exit;}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$mobile = mobile(safe($_POST['mobile']));
			$cardId = safe($_POST['cardId']);
			
			if(empty($mobile)) 
			{
				$_SESSION["feedback_negative"][] = ' لطفا شماره موبایل را وارد نمایید.';
				$this->view->render('client/clientSearch2',false,'client');
				exit();
			}		
			
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch2',false,'client');
				exit();	
			}			
			
			$result = Auth::get("SELECT * FROM visitor WHERE mobile= '$mobile' AND eventId = '$eventId' ORDER BY id DESC");
			$this->view->status = Auth::var('register')[0];
			if($result != false) 
			{
				$this->view->row = $result;					
				$_POST['mobile'] = (isset($result->mobile))?english(safe($result->mobile)):null;				
				$_POST['nationalCode'] = (isset($result->national_code))?safe($result->national_code):null;
				$_POST['firstName'] = (isset($result->first_name))?safe($result->first_name):null;
				$_POST['lastName'] = (isset($result->last_name))?safe($result->last_name):null;	
				$_POST['visitor_type'] = (isset($result->visitor_type))?safe($result->visitor_type):null;
				$_POST['cardId'] = (isset($result->card_id) and !empty($result->card_id))?safe($result->card_id):safe($_POST['cardId']);	
				$this->view->status = (empty($result->card_id))?Auth::var('register')[1]:Auth::var('register')[2];				
			}		
			
			$this->view->render('client/clientBasicInformation',false,'client');
			exit();	
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			
			$mobile = mobile($_POST['mobile']);
			$eventId = (!empty(Auth::_get_('currentEvent')))?Auth::_get_('currentEvent'):0;
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientBasicInformation',false,'client');
				exit();	
			}
			
			
			$sql = "SELECT * FROM visitor WHERE mobile = :mobile AND eventId = :eventId ORDER BY id DESC";
			$param = array(':mobile'=>$mobile,':eventId'=>$eventId);
			$row = Auth::get($sql,$param);
			
			$this->view->status = Auth::var('register')[0];
			if($row != false) 
			{
				$this->view->row = $row;			
				$this->view->status = (empty($row->card_id))?Auth::var('register')[1]:Auth::var('register')[2];				
			}		
			
			if(!empty($row))
			{
				$result = $model->updateVisitor($row->id);	
				if($result != false) 
				{
					$sql = "SELECT * FROM visitor WHERE id = :id";
					$param = array(':id'=>$result);
					$row = Auth::get($sql,$param);
					$this->view->row = $row;
					$this->view->status = Auth::var('register')[2];		
					
					if(Auth::_get_('sms') != 0)
					{
						if(!empty($row))
						{
							$visitorType = (isset($_POST['visitor_type']))?safe($_POST['visitor_type']):'foreign';	
							
							$firstName = $row->first_name;
							$lastName = $row->last_name;
							$mobile = $row->mobile;
							$pwd = $row->pwd;
							$url = 	URL.'v/'.md5($row->id);
							$_event = Auth::get("SELECT * FROM event WHERE id = :id AND status = 1",array(':id'=>$eventId));
							$event = $_event->title;
							
							$template = '';
							if(Auth::_get_('sms') ==1)	$template = Auth::setting('template1');	
							if(Auth::_get_('sms') ==2)	$template = Auth::setting('template2');		
							if(Auth::_get_('sms') ==3) $template = Auth::setting('template3');	
							
							if(!empty($template) and in_array($visitorType,array('general','vip','cip','staff','agent')))
							{
							
								$description = str_replace(array('{firstname}','{lastname}','{pwd}','{url}','{event}'),array($firstName,$lastName,$pwd,$url,$event),$template);
								$param = array('mobile'=>$mobile,'description'=>$description);
								$resultSms = Auth::sms($param);
								if($resultSms != false)
								{
									apiREST(URL."cronjob/sms/?id={$resultSms}");						
								}
							}
						}
					}								
				}
			}else{			
			
				$result = $model->newVisitor();
				if($result != false) 
				{
					$visitorType = (isset($_POST['visitor_type']))?safe($_POST['visitor_type']):'foreign';
					unset($_POST);
					$sql = "SELECT * FROM visitor WHERE id = :id";
					$param = array(':id'=>$result);
					$row = Auth::get($sql,$param);
					$this->view->row = $row;
					$this->view->status = Auth::var('register')[2];	
					
					if(Auth::_get_('sms') != 0)
					{
						if(!empty($row))
						{
							$firstName = $row->first_name;
							$lastName = $row->last_name;
							$mobile = $row->mobile;
							$pwd = $row->pwd;
							$url = 	URL.'v/'.md5($row->id);
							$_event = Auth::get("SELECT * FROM event WHERE id = :id AND status = 1",array(':id'=>$eventId));
							$event = $_event->title;
							
							$template = '';
							if(Auth::_get_('sms') ==1)	$template = Auth::setting('template1');	
							if(Auth::_get_('sms') ==2)	$template = Auth::setting('template2');	
							if(Auth::_get_('sms') ==3) 	$template = Auth::setting('template3');
							
							if(!empty($template) and in_array($visitorType,array('general','vip','cip','staff','agent')))
							{
								$description = str_replace(array('{firstname}','{lastname}','{pwd}','{url}','{event}'),array($firstName,$lastName,$pwd,$url,$event),$template);
								$param = array('mobile'=>$mobile,'description'=>$description);
								$resultSms = Auth::sms($param);
								if($resultSms != false)
								{
									apiREST(URL."cronjob/sms/?id={$resultSms}");						
								}
							}
						}
					}								
				}
			}
			
			$this->view->render('client/clientBasicInformation',false,'client');
			exit();
		}
		
		$this->view->render('client/clientSearch2',false,'client');
		exit();			
	}	
	
	function additionalInformation($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('additionalInformation')){$this->view->render('client/403',false,'client');exit;}	
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$cardId = safe($_POST['cardId']);
			if(empty($cardId)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch',false,'client');
				exit();	
			}
			
			$sql = "SELECT * FROM visitor WHERE (card_id = :card_id OR mobile = :card_id) AND eventId = :eventId";
			$param = array(':card_id'=>$cardId,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				$whatsapp = (isset($result->whatsapp))?safe($result->whatsapp):null;	
				$_POST['whatsapp'] = english($whatsapp);		
				$telegram = (isset($result->telegram))?safe($result->telegram):null;	
				$_POST['telegram'] = english($telegram);				
				$_POST['fathertName'] = (isset($result->fathertName))?safe($result->fathertName):null;
				$_POST['identityNo'] = (isset($result->identityNo))?safe($result->identityNo):null;
				$_POST['birthday'] = (isset($result->birthday))?safe($result->birthday):null;
				$_POST['placeBirthday'] = (isset($result->placeBirthday))?safe($result->placeBirthday):null;
				$_POST['phone'] = (isset($result->phone))?safe($result->phone):null;
				$_POST['email'] = (isset($result->email))?safe($result->email):null;
				$_POST['partner'] = (isset($result->partner))?safe($result->partner):null;
				$_POST['companyName'] = (isset($result->companyName))?safe($result->companyName):null;
				$_POST['companyNationalId'] = (isset($result->companyNationalId))?safe($result->companyNationalId):null;
				$_POST['introduce'] = (isset($result->introduce))?safe($result->introduce):null;
				$_POST['companyType'] = (isset($result->companyType))?safe($result->companyType):null;
				$_POST['saleOfficeArea'] = (isset($result->saleOfficeArea))?safe($result->saleOfficeArea):null;
				$_POST['shoppingCenterArea'] = (isset($result->shoppingCenterArea))?safe($result->shoppingCenterArea):null;
				$_POST['warehouseArea'] = (isset($result->warehouseArea))?safe($result->warehouseArea):null;
				$_POST['officeName'] = (isset($result->officeName))?safe($result->officeName):null;
				$_POST['officeOwner'] = (isset($result->officeOwner))?safe($result->officeOwner):null;
				$_POST['startRent'] = (isset($result->startRent))?safe($result->startRent):null;
				$_POST['endRent'] = (isset($result->endRent))?safe($result->endRent):null;
				$_POST['establishedYear'] = (isset($result->establishedYear))?safe($result->establishedYear):null;
				$_POST['officeAddress'] = (isset($result->officeAddress))?safe($result->officeAddress):null;
				$_POST['activityGroup'] = (isset($result->activityGroup))?json_decode($result->activityGroup,true):null;
				$_POST['machineGroup'] = (isset($result->machineGroup))?json_decode($result->machineGroup,true):null;
				$_POST['storeFacilities'] = (isset($result->storeFacilities))?json_decode($result->storeFacilities,true):null;
				$_POST['numberDistributionVehicles'] = (isset($result->numberDistributionVehicles))?safe($result->numberDistributionVehicles):null;
				$_POST['numberStaff'] = (isset($result->numberStaff))?safe($result->numberStaff):null;
				$_POST['numberMarketers'] = (isset($result->numberMarketers))?safe($result->numberMarketers):null;
				$_POST['numberSalesStaff'] = (isset($result->numberSalesStaff))?safe($result->numberSalesStaff):null;
				$_POST['numberFinancialStaff'] = (isset($result->numberFinancialStaff))?safe($result->numberFinancialStaff):null;
				$_POST['geographicalScopeActivity'] = (isset($result->geographicalScopeActivity))?safe($result->geographicalScopeActivity):null;
				$_POST['numberDistributionNetworkCustomers'] = (isset($result->numberDistributionNetworkCustomers))?safe($result->numberDistributionNetworkCustomers):null;
				$_POST['valueAvailableGoods'] = (isset($result->valueAvailableGoods))?safe($result->valueAvailableGoods):0;
				$_POST['amountPurchasedLastYear'] = (isset($result->amountPurchasedLastYear))?safe($result->amountPurchasedLastYear):0;
				$_POST['brandsAvailableDistributionSystem'] = (isset($result->brandsAvailableDistributionSystem))?safe($result->brandsAvailableDistributionSystem):null;
				$_POST['experienceSelling'] = (isset($result->experienceSelling))?safe($result->experienceSelling):null;
				$_POST['nameProductGroups'] = (isset($result->nameProductGroups))?safe($result->nameProductGroups):null;
				$_POST['sourceBuyingProducts'] = (isset($result->sourceBuyingProducts))?safe($result->sourceBuyingProducts):null;
				$_POST['salesMethod'] = (isset($result->salesMethod))?safe($result->salesMethod):null;
				$_POST['possibilityGuarantee'] = (isset($result->possibilityGuarantee))?safe($result->possibilityGuarantee):null;
				$_POST['valueGuarantee'] = (isset($result->valueGuarantee))?safe($result->valueGuarantee):null;
				$_POST['purposePlanObtainRepresentation'] = (isset($result->purposePlanObtainRepresentation))?safe($result->purposePlanObtainRepresentation):null;
				$_POST['estimatedMonthlyPurchases'] = (isset($result->estimatedMonthlyPurchases))?safe($result->estimatedMonthlyPurchases):0;
				$_POST['typeGuarantee'] = (isset($result->typeGuarantee))?json_decode($result->typeGuarantee,true):null;
				$_POST['documents'] = (isset($result->documents))?json_decode($result->documents,true):null;
				$_POST['gender'] = (isset($result->gender))?safe($result->gender):null;
				$_POST['country'] = (isset($result->country))?safe($result->country):null;
				$_POST['province'] = (isset($result->province))?safe($result->province):null;
				$_POST['city'] = (isset($result->city))?safe($result->city):null;
				$_POST['region'] = (isset($result->region))?safe($result->region):null;
				$_POST['district'] = (isset($result->district))?safe($result->district):null;
				$_POST['degree'] = (isset($result->degree))?safe($result->degree):null;
				$_POST['fieldStudy'] = (isset($result->fieldStudy))?safe($result->fieldStudy):null;
				$_POST['favorite'] = (isset($result->favorite))?safe($result->favorite):null;
				$_POST['reasonVisit'] = (isset($result->reasonVisit))?safe($result->reasonVisit):null;
				$_POST['job'] = (isset($result->job))?safe($result->job):null;
				$_POST['partsVisit'] = (isset($result->partsVisit))?safe($result->partsVisit):null;
				$_POST['friendship'] = (isset($result->friendship))?safe($result->friendship):null;
				$_POST['jobName'] = (isset($result->jobName))?safe($result->jobName):null;
				$_POST['jobAddress'] = (isset($result->jobAddress))?safe($result->jobAddress):null;
				$_POST['age'] = (isset($result->age))?safe($result->age):null;
				
				$this->view->render('client/clientAdditionalInformation',false,'client');
				exit();						
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			$visitorId = safe($_POST['id']);
			if(empty($visitorId)) 
			{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$sql = "SELECT * FROM visitor WHERE id = :id";
			$param = array(':id'=>$visitorId);
			$result = Auth::get($sql,$param);
			$this->view->row = $result;
			
			if($result != false) 
			{
				$result = $model->additionalInformation();
				if($result) 
				{
					$sql = "SELECT * FROM visitor WHERE id = :id";
					$param = array(':id'=>$visitorId);
					$result = Auth::get($sql,$param);
					$this->view->row = $result;						
				}
				
				$this->view->render('client/clientAdditionalInformation',false,'client');
				exit();				
			}else{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}				
		}
			
		$this->view->render('client/clientSearch',false,'client');
		exit();		
	}	
	
	function photography($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('photography')){$this->view->render('client/403',false,'client');exit;}	
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$cardId = safe($_POST['cardId']);
			if(empty($cardId)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch',false,'client');
				exit();	
			}
			$sql = "SELECT * FROM visitor WHERE (card_id = :card_id OR mobile = :card_id) AND eventId = :eventId";
			$param = array(':card_id'=>$cardId,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				$this->view->render('client/clientPhotography',false,'client');
				exit();						
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			$visitorId = safe($_POST['id']);
			if(empty($visitorId)) 
			{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$sql = "SELECT * FROM visitor WHERE id = :id";
			$param = array(':id'=>$visitorId);
			$result = Auth::get($sql,$param);
			$this->view->row = $result;
			
			if($result != false) 
			{
				$result = $model->photography();
				if($result) 
				{
					$sql = "SELECT * FROM visitor WHERE id = :id";
					$param = array(':id'=>$visitorId);
					$result = Auth::get($sql,$param);
					$this->view->row = $result;						
				}
				
				$this->view->render('client/clientPhotography',false,'client');
				exit();				
			}else{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}				
		}
			
		$this->view->render('client/clientSearch',false,'client');
		exit();	
	}	
		
    function checking($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('checking')){$this->view->render('client/403',false,'client');exit;}	
		
		$eventId = Auth::_get_('currentEvent');
		$this->view->total = Auth::get("SELECT COUNT(id) AS qty FROM visitor WHERE eventId = :eventId",array(':eventId'=>$eventId));	
		$this->view->passed = Auth::get("SELECT COUNT(DISTINCT visitor_id) AS qty FROM visitor_activity WHERE visitor_id IN(SELECT id FROM visitor WHERE eventId = :eventId) AND checked = 'checked'",array(':eventId'=>$eventId));	
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$id = safe($_POST['id']);
			unset($_POST['id']);
			
						
			
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientChecking',false,'client');
				exit();	
			}
			
			
			
			if(empty($id)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره بلیط را وارد نمایید.';
				$this->view->render('client/clientChecking',false,'client');
				exit();	
			}
			
			$sql = "SELECT * FROM visitor WHERE id = :id AND eventId = :eventId";
			$param = array(':id'=>$id,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				
				$userId  = decrypted($_SESSION['userId'],KEY);
				$visitorId = $result->id;
				$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;			
				$result = Auth::setActivity($userId,$visitorId,$score,0,0,'checked');
				if($result)
				{
					$visitorType = Auth::var('visitorType');
					$_SESSION["feedback_positive"][] = '<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> شماره بلیط: '.$this->view->row->id.'</p>'					
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> نام و نام خانوادگی: '.$this->view->row->first_name.' '.$this->view->row->last_name.'</p>'	
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> کد ملی: '.$this->view->row->national_code.'</p>'
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> شماره موبایل: '.$this->view->row->mobile.'</p>'
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> تاریخ ثبت نام: '.((!empty($this->view->row->timestamp))?jdate('Y/m/d H:i',$this->view->row->timestamp):'').'</p>'
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> بازدید کننده: '.((!empty($this->view->row->visitor_type) and !empty($visitorType[$this->view->row->visitor_type]))?$visitorType[$this->view->row->visitor_type]:'').'</p>';
														
			
				}else{
					$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';					
				}
			}else{
				$_SESSION["feedback_negative"][] = '<p style="font-size:18px"><i class="fa fa-user-times text-danger fa-3x"></i> اطلاعات یافت نشد.</p>';			
			}
		}	
		
		if(isset($params[2]) and $params[2] == 'qr')
		{
			$model = $this->loadModel('client');
			$id = $params[3];			
			
			if(empty($id)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره بلیط یافت نشد';
				$this->view->render('client/clientChecking',false,'client');
				exit();	
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientChecking',false,'client');
				exit();	
			}

			$sql = "SELECT * FROM visitor WHERE MD5(id) = :id AND eventId = :eventId";
			$param = array(':id'=>$id,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				
				$userId  = decrypted($_SESSION['userId'],KEY);
				$visitorId = $result->id;
				$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;			
				$result = Auth::setActivity($userId,$visitorId,$score,0,0,'checked');
				if($result)
				{
					$_SESSION["feedback_positive"][] = '<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> شماره بلیط: '.$this->view->row->id.'</p>'					
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> نام و نام خانوادگی: '.$this->view->row->first_name.' '.$this->view->row->last_name.'</p>'	
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> کد ملی: '.$this->view->row->national_code.'</p>'
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> شماره موبایل: '.$this->view->row->mobile.'</p>'
														.'<p style="font-size:18px"><i class="fa fa-check-circle text-success"></i> تاریخ ثبت نام: '.((!empty($this->view->row->timestamp))?jdate('Y/m/d H:i',$this->view->row->timestamp):'').'</p>';
														
				}else{
					$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';					
				}
			}else{
				$_SESSION["feedback_negative"][] = '<p style="font-size:18px"><i class="fa fa-user-times text-danger fa-3x"></i> اطلاعات یافت نشد.</p>';			
			}
		}
		
		$this->view->total = Auth::get("SELECT COUNT(id) AS qty FROM visitor WHERE eventId = :eventId",array(':eventId'=>$eventId));	
		$this->view->passed = Auth::get("SELECT COUNT(DISTINCT visitor_id) AS qty FROM visitor_activity WHERE visitor_id IN(SELECT id FROM visitor WHERE eventId = :eventId) AND checked = 'checked'",array(':eventId'=>$eventId));	
		
		$this->view->render('client/clientChecking',false,'client');
		exit();	
	}
	
	function tracking($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('tracking')){$this->view->render('client/403',false,'client');exit;}	
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$cardId = safe($_POST['cardId']);
			unset($_POST['cardId']);
			
			if(empty($cardId)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch',false,'client');
				exit();	
			}
			$sql = "SELECT * FROM visitor WHERE (card_id = :card_id OR mobile = :card_id) AND eventId = :eventId";
			$param = array(':card_id'=>$cardId,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				$this->view->render('client/clientTracking',false,'client');
				exit();	

				/*$userId  = decrypted($_SESSION['userId'],KEY);
				$visitorId = $result->id;
				$score = (!empty(Auth::_get_('score')))?Auth::_get_('score'):0;			
				$result = Auth::setActivity($userId,$visitorId,$score,0,0);
				if($result)
				{
					$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';					
				}else{
					$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';					
				}
				
				$this->view->render('client/clientSearch',false,'client');
				exit();	*/

			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			$visitorId = safe($_POST['id']);
			if(empty($visitorId)) 
			{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$sql = "SELECT * FROM visitor WHERE id = :id";
			$param = array(':id'=>$visitorId);
			$result = Auth::get($sql,$param);
			$this->view->row = $result;
			
			if($result != false) 
			{
				$result = $model->score();
				if($result) 
				{
					
					$sql = "SELECT * FROM visitor WHERE id = :id";
					$param = array(':id'=>$visitorId);
					$result = Auth::get($sql,$param);
					$this->view->row = $result;	
					
					if(Auth::_get_('sms') != 0)
					{
						$firstName = $result->first_name;
						$lastName = $result->last_name;
						$mobile = $result->mobile;	
						$mobile = english($mobile);		

						$template = '';
						
						if(Auth::_get_('sms') ==2)	$template = Auth::setting('template2');		
							
						if(!empty($template))
						{
							$description = str_replace(array('{firstname}','{lastname}','{pwd}'),array($firstName,$lastName,$pwd),$template);
							$param = array('mobile'=>$mobile,'description'=>$description);
							$resultSms = Auth::sms($param);
							if($resultSms != false)
							{
								apiREST(URL."cronjob/sms/?id={$resultSms}");						
							}
						}
					}
				}
				
				$this->view->render('client/clientTracking',false,'client');
				exit();				
			}else{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}				
		}
			
		$this->view->render('client/clientSearch',false,'client');
		exit();	
	}
	
	function credit($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('credit')){$this->view->render('client/403',false,'client');exit;}
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$cardId = safe($_POST['cardId']);
			if(empty($cardId)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch',false,'client');
				exit();	
			}
			$sql = "SELECT * FROM visitor WHERE (card_id = :card_id OR mobile = :card_id) AND eventId = :eventId";
			$param = array(':card_id'=>$cardId,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				$this->view->render('client/clientCredit',false,'client');
				exit();						
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			$visitorId = safe($_POST['id']);
			if(empty($visitorId)) 
			{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$sql = "SELECT * FROM visitor WHERE id = :id";
			$param = array(':id'=>$visitorId);
			$result = Auth::get($sql,$param);
			$this->view->row = $result;
			
			if($result != false) 
			{
				$credit = (isset($_POST['credit']))?safe($_POST['credit']):0;
				$credit = english($credit);	
				$_credit = (!empty(Auth::credit($result->mobile)))?Auth::credit($result->mobile):0;
				if($_credit <= 0 or $_credit<$credit)
				{

					$_SESSION["feedback_negative"][] = 'اعتبار کافی نمیباشد.';
					$this->view->render('client/clientCredit',false,'client');
					exit();
				}

				$result = $model->credit();
				if($result) 
				{
					
					$sql = "SELECT * FROM visitor WHERE id = :id";
					$param = array(':id'=>$visitorId);
					$result = Auth::get($sql,$param);
					$this->view->row = $result;	
				}
				
				$this->view->render('client/clientCredit',false,'client');
				exit();				
			}else{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}				
		}
			
		$this->view->render('client/clientSearch',false,'client');
		exit();	
	}

	function game($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('game')){$this->view->render('client/403',false,'client');exit;}
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$cardId = safe($_POST['cardId']);
			if(empty($cardId)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch',false,'client');
				exit();	
			}
			$sql = "SELECT * FROM visitor WHERE (card_id = :card_id OR mobile = :card_id) AND eventId = :eventId";
			$param = array(':card_id'=>$cardId,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$this->view->row = $result;
				$this->view->render('client/clientGame',false,'client');
				exit();						
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			$visitorId = safe($_POST['id']);
			if(empty($visitorId)) 
			{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$sql = "SELECT * FROM visitor WHERE id = :id";
			$param = array(':id'=>$visitorId);
			$result = Auth::get($sql,$param);
			$this->view->row = $result;
			
			if($result != false) 
			{
				$result = $model->score();		
				$this->view->render('client/clientGame',false,'client');
				exit();				
			}else{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}				
		}
			
		$this->view->render('client/clientSearch',false,'client');
		exit();	
	}
	
	function vote($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('vote')){$this->view->render('client/403',false,'client');exit;}
		if(isset($_POST['submit']) and $_POST['submit'] == 'search')
		{
			$model = $this->loadModel('client');
			$cardId = safe($_POST['cardId']);
			if(empty($cardId)) 
			{
				$_SESSION["feedback_negative"][] = 'لطفا شماره کارت را وارد نمایید.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$eventId = Auth::_get_('currentEvent');
			if(empty($eventId))
			{
				$_SESSION["feedback_negative"][] = 'رویداد جاری برای کاربر تنظیم نشده است.';
				$this->view->render('client/clientSearch',false,'client');
				exit();	
			}
			$sql = "SELECT * FROM visitor WHERE (card_id = :card_id OR mobile = :card_id) AND eventId = :eventId";
			$param = array(':card_id'=>$cardId,':eventId'=>$eventId);
			$result = Auth::get($sql,$param);			
			if($result != false) 
			{
				$form = Auth::get("SELECT survey FROM event WHERE id = :id",array(':id'=>Auth::_get_('currentEvent')));
				if(empty($form->survey))
				{
					$_SESSION["feedback_negative"][] = 'نظرسنجی در حال حاضر غیرفعال می باشد.';
					$this->view->render('client/clientSearch',false,'client');
					exit();
				}	
				$this->view->id = $form->survey;
				$this->view->row = $result;
				
				$data = Auth::get("SELECT field_id,data_value FROM form_data WHERE form_id = :form_id AND visitor_id = :visitor_id",array(':form_id'=>$form->survey, ':visitor_id'=>$result->id),true);
				if(!empty($data))
				{
					foreach($data as $row)
					{
						$field = Auth::get("SELECT field_type FROM form_field WHERE id = :id",array(':id'=>$row->field_id));
						if($field->field_type == 'checkbox')
						{
							$_POST[$row->field_id][] = $row->data_value;
						}else{
							$_POST[$row->field_id] = $row->data_value;
						}
					}
				}
				
				$this->view->render('client/clientVote',false,'client');
				exit();						
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
		}
		
		if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
		{
			$model = $this->loadModel('client');
			$visitorId = safe($_POST['id']);
			if(empty($visitorId)) 
			{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}
			
			$form = Auth::get("SELECT survey FROM event WHERE id = :id",array(':id'=>Auth::_get_('currentEvent')));
			if(empty($form->survey))
			{
				$_SESSION["feedback_negative"][] = 'نظرسنجی در حال حاضر غیرفعال می باشد.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}	
			$this->view->id = $form->survey;
				
			$sql = "SELECT * FROM visitor WHERE id = :id";
			$param = array(':id'=>$visitorId);
			$result = Auth::get($sql,$param);
			$this->view->row = $result;
			
			$data = Auth::get("SELECT id FROM form_data WHERE form_id = :form_id AND visitor_id = :visitor_id",array(':form_id'=>$form->survey, ':visitor_id'=>$visitorId));
			if(!empty($data))
			{
				$_SESSION["feedback_negative"][] = 'شما در این نظرسنجی شرکت کرده اید.';
				$this->view->render('client/clientVote',false,'client');
				exit();
			}
			
			if($result != false) 
			{
				$result = $model->vote($visitorId);		
				$this->view->render('client/clientVote',false,'client');
				exit();				
			}else{
				$_SESSION["feedback_negative"][] = 'خطای دریافت اطلاعات بازدید کننده.';
				$this->view->render('client/clientSearch',false,'client');
				exit();
			}				
		}
			
		$this->view->render('client/clientSearch',false,'client');
		exit();	
	}
	
	function report($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('report')){$this->view->render('client/403',false,'client');exit;}		
		$model = $this->loadModel('client');
			
		if(isset($params[2]) and $params[2] == 'visitor')
		{
			
			if(isset($_POST['submit']) and $_POST['submit']=='excel')
			{
				$model->excelVisitor();
			}
			
			if(isset($_POST['submit']) and $_POST['submit']=='excelpic')
			{
				$model->excelVisitorByPic();
			}
			
			if(isset($params[3]) and $params[3] == 'edit')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM visitor WHERE md5(id) = :id";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);
				$this->view->row  = $result;
				
				if($result != false)
				{
					if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
					{
						$result = $model->updateInformation($result->id);
						
						$sql = "SELECT * FROM visitor WHERE md5(id) = :id";
						$param = array(':id'=>$id);
						$result = Auth::get($sql,$param);
						
					}				
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
					redirect(URL . 'client/report/visitor');
				}
				
				$_POST['firstName'] = (isset($result->first_name))?safe($result->first_name):null;
				$_POST['lastName'] = (isset($result->last_name))?safe($result->last_name):null;
				$mobile = (isset($result->mobile))?safe($result->mobile):null;
				$_POST['mobile'] = english($mobile);
				$_POST['nationalCode'] = (isset($result->national_code))?safe($result->national_code):null;			
				$whatsapp = (isset($result->whatsapp))?safe($result->whatsapp):null;	
				$_POST['whatsapp'] = english($whatsapp);		
				$telegram = (isset($result->telegram))?safe($result->telegram):null;	
				$_POST['telegram'] = english($telegram);				
				$_POST['fathertName'] = (isset($result->fathertName))?safe($result->fathertName):null;
				$_POST['identityNo'] = (isset($result->identityNo))?safe($result->identityNo):null;
				$_POST['birthday'] = (isset($result->birthday))?safe($result->birthday):null;
				$_POST['placeBirthday'] = (isset($result->placeBirthday))?safe($result->placeBirthday):null;
				$_POST['phone'] = (isset($result->phone))?safe($result->phone):null;
				$_POST['email'] = (isset($result->email))?safe($result->email):null;
				$_POST['partner'] = (isset($result->partner))?safe($result->partner):null;
				$_POST['companyName'] = (isset($result->companyName))?safe($result->companyName):null;
				$_POST['companyNationalId'] = (isset($result->companyNationalId))?safe($result->companyNationalId):null;
				$_POST['introduce'] = (isset($result->introduce))?safe($result->introduce):null;
				$_POST['companyType'] = (isset($result->companyType))?safe($result->companyType):null;
				$_POST['saleOfficeArea'] = (isset($result->saleOfficeArea))?safe($result->saleOfficeArea):null;
				$_POST['shoppingCenterArea'] = (isset($result->shoppingCenterArea))?safe($result->shoppingCenterArea):null;
				$_POST['warehouseArea'] = (isset($result->warehouseArea))?safe($result->warehouseArea):null;
				$_POST['officeName'] = (isset($result->officeName))?safe($result->officeName):null;
				$_POST['officeOwner'] = (isset($result->officeOwner))?safe($result->officeOwner):null;
				$_POST['startRent'] = (isset($result->startRent))?safe($result->startRent):null;
				$_POST['endRent'] = (isset($result->endRent))?safe($result->endRent):null;
				$_POST['establishedYear'] = (isset($result->establishedYear))?safe($result->establishedYear):null;
				$_POST['officeAddress'] = (isset($result->officeAddress))?safe($result->officeAddress):null;
				$_POST['activityGroup'] = (isset($result->activityGroup))?json_decode($result->activityGroup,true):null;
				$_POST['machineGroup'] = (isset($result->machineGroup))?json_decode($result->machineGroup,true):null;
				$_POST['storeFacilities'] = (isset($result->storeFacilities))?json_decode($result->storeFacilities,true):null;
				$_POST['numberDistributionVehicles'] = (isset($result->numberDistributionVehicles))?safe($result->numberDistributionVehicles):null;
				$_POST['numberStaff'] = (isset($result->numberStaff))?safe($result->numberStaff):null;
				$_POST['numberMarketers'] = (isset($result->numberMarketers))?safe($result->numberMarketers):null;
				$_POST['numberSalesStaff'] = (isset($result->numberSalesStaff))?safe($result->numberSalesStaff):null;
				$_POST['numberFinancialStaff'] = (isset($result->numberFinancialStaff))?safe($result->numberFinancialStaff):null;
				$_POST['geographicalScopeActivity'] = (isset($result->geographicalScopeActivity))?safe($result->geographicalScopeActivity):null;
				$_POST['numberDistributionNetworkCustomers'] = (isset($result->numberDistributionNetworkCustomers))?safe($result->numberDistributionNetworkCustomers):null;
				$_POST['valueAvailableGoods'] = (isset($result->valueAvailableGoods))?safe($result->valueAvailableGoods):0;
				$_POST['amountPurchasedLastYear'] = (isset($result->amountPurchasedLastYear))?safe($result->amountPurchasedLastYear):0;
				$_POST['brandsAvailableDistributionSystem'] = (isset($result->brandsAvailableDistributionSystem))?safe($result->brandsAvailableDistributionSystem):null;
				$_POST['experienceSelling'] = (isset($result->experienceSelling))?safe($result->experienceSelling):null;
				$_POST['nameProductGroups'] = (isset($result->nameProductGroups))?safe($result->nameProductGroups):null;
				$_POST['sourceBuyingProducts'] = (isset($result->sourceBuyingProducts))?safe($result->sourceBuyingProducts):null;
				$_POST['salesMethod'] = (isset($result->salesMethod))?safe($result->salesMethod):null;
				$_POST['possibilityGuarantee'] = (isset($result->possibilityGuarantee))?safe($result->possibilityGuarantee):null;
				$_POST['valueGuarantee'] = (isset($result->valueGuarantee))?safe($result->valueGuarantee):null;
				$_POST['purposePlanObtainRepresentation'] = (isset($result->purposePlanObtainRepresentation))?safe($result->purposePlanObtainRepresentation):null;
				$_POST['estimatedMonthlyPurchases'] = (isset($result->estimatedMonthlyPurchases))?safe($result->estimatedMonthlyPurchases):0;
				$_POST['typeGuarantee'] = (isset($result->typeGuarantee))?json_decode($result->typeGuarantee,true):null;
				$_POST['documents'] = (isset($result->documents))?json_decode($result->documents,true):null;
				$_POST['gender'] = (isset($result->gender))?safe($result->gender):null;
				$_POST['country'] = (isset($result->country))?safe($result->country):null;
				$_POST['province'] = (isset($result->province))?safe($result->province):null;
				$_POST['city'] = (isset($result->city))?safe($result->city):null;
				$_POST['region'] = (isset($result->region))?safe($result->region):null;
				$_POST['district'] = (isset($result->district))?safe($result->district):null;
				$_POST['degree'] = (isset($result->degree))?safe($result->degree):null;
				$_POST['fieldStudy'] = (isset($result->fieldStudy))?safe($result->fieldStudy):null;
				$_POST['favorite'] = (isset($result->favorite))?safe($result->favorite):null;
				$_POST['reasonVisit'] = (isset($result->reasonVisit))?safe($result->reasonVisit):null;
				$_POST['job'] = (isset($result->job))?safe($result->job):null;
				$_POST['partsVisit'] = (isset($result->partsVisit))?safe($result->partsVisit):null;
				$_POST['friendship'] = (isset($result->friendship))?safe($result->friendship):null;
				$_POST['jobName'] = (isset($result->jobName))?safe($result->jobName):null;
				$_POST['jobAddress'] = (isset($result->jobAddress))?safe($result->jobAddress):null;
				$_POST['age'] = (isset($result->age))?safe($result->age):null;
				
				$this->view->render('client/clientUpdateInformation',false,'client');
				exit;
			}
			
			if(isset($params[3]) and $params[3] == 'profile')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM visitor WHERE md5(id) = :id";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);
				$this->view->row  = $result;
				
				if($result != false)
				{
					if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
					{
						$model->pic1($result->id);
					}
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
					redirect(URL . 'client/report/visitor');
				}				
				
				
				$this->view->render('client/profile',false,'client');
				exit();
			}
		
			if(isset($params[3]) and $params[3] == 'trash')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM visitor WHERE md5(id) = :id";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);
				if($result != false)
				{
					$sql = "DELETE FROM visitor WHERE id = :id";
					$param = array(':id'=>$result->id);
					$_result = Auth::set($sql,$param);
					if($_result)
					{
						if(!empty($result->pic1) and file_exists("upload/{$result->pic1}")){unlink("upload/{$result->pic1}");}
						if(!empty($result->pic2) and file_exists("upload/{$result->pic2}")){unlink("upload/{$result->pic2}");}
						
						$sql = "DELETE FROM visitor_activity WHERE visitor_id = :visitor_id ";
						$param = array(':visitor_id'=>$result->id);
						$__result = Auth::set($sql,$param);
					
						$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
						redirect(URL . 'client/report/visitor');
					}else{
						$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
					}					
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				}			
			}
			
			if(isset($params[3]) and $params[3] == 'credit')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM visitor WHERE md5(id) = :id";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);
				$this->view->row  = $result;
				
				if($result != false)
				{
					if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
					{
						$result = $model->updateCredit();					
					}				
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
					redirect(URL . 'client/report/visitor');
				}
				
				$this->view->render('client/clientUpdateCredit',false,'client');
				exit;
			}
			
			$this->view->rows = $model->getVisitors();
			$this->view->total = $model->getTotalVisitors();
			$this->view->client = $model->getClient();
			$this->view->event = $model->getEvents();
			$this->view->render('client/clientReport',false,'client');
			exit();	
		}
		
		if(isset($params[2]) and $params[2] == 'vote')
		{
			
			if(isset($_POST['submit']) and $_POST['submit']=='excel')
			{
				$model->excelVote();
			}
			
			if(isset($params[3]) and $params[3] == 'preview')
			{
				$uuid = safe($params[4]);
				
				$sql = "SELECT * FROM visitor WHERE id = (SELECT visitor_id FROM form_data WHERE uuid = :uuid GROUP BY visitor_id LIMIT 1)";
				$param = array(':uuid'=>$uuid);
				$result = Auth::get($sql,$param);		
				$this->view->row = $result;
				
				$data = Auth::get("SELECT field_id,data_value,form_id FROM form_data WHERE uuid = :uuid",array(':uuid'=>$uuid),true);
				if(!empty($data))
				{
					foreach($data as $row)
					{
						$this->view->id = $row->form_id; 
				
						$field = Auth::get("SELECT field_type FROM form_field WHERE id = :id",array(':id'=>$row->field_id));
						if($field->field_type == 'checkbox')
						{
							$_POST[$row->field_id][] = $row->data_value;
						}else{
							$_POST[$row->field_id] = $row->data_value;
						}
					}
				}
				
				$this->view->render('client/clientReportVotePreview',false,'client');
				exit();	
			}
			
			if(isset($params[3]) and $params[3] == 'trash')
			{
				$uuid = safe($params[4]);
				$result = Auth::get("SELECT id FROM form_data WHERE uuid = :uuid",array(':uuid'=>$uuid));
				if($result != false)
				{
					$_result = Auth::set("DELETE FROM form_data WHERE uuid = :uuid",array(':uuid'=>$uuid));
					if($_result)
					{
						$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
						redirect(URL . 'client/report/vote');
					}else{
						$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
					}					
				}else{
					$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				}			
			}
			
			$this->view->rows = $model->getVotes();
			$this->view->total = $model->getTotalVotes();	
			$this->view->event = $model->getEvents();
			$this->view->form = $model->getForms();
			$this->view->render('client/clientReportVote',false,'client');
			exit();	
		}
		
		redirect(URL . 'client/report/visitor');
		exit();	
	}
	
	function event($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('event')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('event');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('event/add',false,'client');
			exit;
		}
		
		
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/event');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/event');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['description'] = (isset($row->description))?safe($row->description):null;
			$_POST['detail'] = (isset($row->detail))?safe($row->detail):null;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['active'] = (isset($row->active) and !empty($row->active))?safe($row->active):0;
			$_POST['price'] = (isset($row->price) and !empty($row->price))?safe($row->price):0;
			$_POST['qty'] = (isset($row->qty) and !empty($row->qty))?safe($row->qty):0;
			$_POST['survey'] = (isset($row->survey))?safe($row->survey):null;
			$_POST['url'] = (isset($row->url))?safe($row->url):null;
			$this->view->row = $row;
			$this->view->render('event/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/event");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/event');
			}			
		}
		
		if(isset($params[2]) and $params[2] == 'comment')
		{
			if(isset($params[3]) and $params[3] == 'excel')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);			
				if($result != false)
				{
					$sql = "SELECT * FROM comment WHERE visitor_id IN(SELECT visitor_id FROM visitor WHERE eventId = :eventId GROUP BY visitor_id) ORDER BY id DESC";
					$param = array(':eventId'=>$id);
					$this->view->eventId = $id;
					$this->view->comment = Auth::get($sql,$param,true);
					$model->excelComment($id);
					$this->view->render('event/comment',false,'client');
					exit();				
				}	
			}else{	
				$id = safe($params[3]);
				$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);			
				if($result != false)
				{
					$sql = "SELECT * FROM comment WHERE visitor_id IN(SELECT visitor_id FROM visitor WHERE eventId = :eventId GROUP BY visitor_id) ORDER BY id DESC";
					$param = array(':eventId'=>$id);
					$this->view->comment = Auth::get($sql,$param,true);
					$this->view->eventId = $id;
					$this->view->render('event/comment',false,'client');
					exit();				
				}	
			}
		}
		
		if(isset($params[2]) and $params[2] == 'statistics')
		{
			if(isset($params[3]) and $params[3] == 'excel')
			{
				$id = safe($params[4]);
				$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);			
				if($result != false)
				{
					$this->view->eventId = $id;
					$model->excelStatistics($id);
					$this->view->render('event/statistics',false,'client');
					exit();				
				}	
			}else{			
				$id = safe($params[3]);
				$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
				$param = array(':id'=>$id);
				$result = Auth::get($sql,$param);			
				if($result != false)
				{
					$this->view->eventId = $id;
					$this->view->render('event/statistics',false,'client');
					exit();				
				}
			}			
		}
		
		if(isset($params[2]) and $params[2] == 'live')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM event WHERE id = :id and trash = 0";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$this->view->row = $result;
				$this->view->render('event/iframe',false,'client');
				exit;							
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/event');
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('event/index',false,'client');
		exit;		
	}
	
	function menu($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('menu')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('menu');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('menu/add',false,'client');
			exit;
		}
		
		
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM menu WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/menu');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/menu');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['url'] = (isset($row->url))?safe($row->url):null;
			$_POST['target'] = (isset($row->target) and !empty($row->target))?safe($row->target):'_parent';				
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['sort_order'] = (isset($row->sort_order) and !empty($row->sort_order))?safe($row->sort_order):0;			
			$_POST['icon'] = (isset($row->icon) and !empty($row->icon))?safe($row->icon):null;
			$_POST['position'] = (isset($row->position) and !empty($row->position))?safe($row->position):0;
			
			$this->view->render('menu/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM menu WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/menu");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/menu');
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('menu/index',false,'client');
		exit;		
	}
	
	function search()
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(isset($_POST['func']) and $_POST['func'] == 'user')
		{
			$mobile = safe($_POST['mobile']);
			$mobile = mobile($mobile);
			if($mobile !=false)
			{
				$sql = "SELECT card_id,first_name,last_name,mobile,national_code FROM visitor WHERE mobile LIKE :mobile ORDER BY id DESC";
				$param = array(':mobile'=>$mobile);
				$row = Auth::get($sql,$param);
			}
			
			echo jsonEncode(array(
				'mobile'=>(isset($row->mobile))?$row->mobile:''
				,'nationalCode'=>(isset($row->national_code))?$row->national_code:''
				,'firstName'=>(isset($row->first_name))?$row->first_name:''
				,'lastName'=>(isset($row->last_name))?$row->last_name:''
				,'cardId'=>(isset($row->card_id))?$row->card_id:''
				)
			);			
			exit;						
		}	
	}
	
	function setting()
    {
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('setting')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('client');	
		
		if(isset($_POST['submit']) && $_POST['submit'] =='param1')
		{
			$result = $model->setting1();
		}
		
		if(isset($_POST['submit']) && $_POST['submit'] =='param2')
		{
			$result = $model->setting2();
		}

		if(isset($_POST['submit']) && $_POST['submit'] =='param3')
		{
			$result = $model->setting1();
		}
		
		if(isset($_POST['submit']) && $_POST['submit'] =='param4')
		{
			$result = $model->setting3();
		}
		
		if(isset($_POST['submit']) && $_POST['submit'] =='chatbot')
		{
			$result = $model->chatbot();
		}
		
		if(isset($_POST['submit']) && $_POST['submit'] =='finetune')
		{
			$result = $model->finetune();
			if($result != false)
			{
				$post = jsonEncode(array('pdf_url'=>URL."upload/{$result}"));
						
				$curl = curl_init();
				curl_setopt($curl, CURLOPT_URL,'http://5.75.234.161:5000/process');
				curl_setopt($curl, CURLOPT_POST, 1);
				curl_setopt($curl, CURLOPT_TIMEOUT, 100);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
				curl_setopt($curl, CURLOPT_FAILONERROR, true);
				curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:43.0) Gecko/20100101 Firefox/43.0');
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
				curl_setopt($curl, CURLOPT_POSTFIELDS ,$post);
				curl_setopt($curl, CURLOPT_HTTPHEADER ,array('Content-Type: application/json'));
					
				$response = curl_exec($curl);			
								
				curl_close($curl);
					
				if(!empty($response))
				{
					//$response = json_decode($response);
					$_SESSION["feedback_positive"][] = $response;
				}
			}
		}
				
		if(isset($_POST['submit']) && $_POST['submit'] =='finetune_avatar')
		{
			$result = $model->finetuneAvatar();
			if($result != false)
			{
				$post = jsonEncode(array('pdf_url'=>URL."upload/{$result}"));
						
				$curl = curl_init();
				curl_setopt($curl, CURLOPT_URL,'https://23.88.121.213:5001/process');
				curl_setopt($curl, CURLOPT_POST, 1);
				curl_setopt($curl, CURLOPT_TIMEOUT, 100);
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
				curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
				curl_setopt($curl, CURLOPT_FAILONERROR, true);
				curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:43.0) Gecko/20100101 Firefox/43.0');
				curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
				curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
				curl_setopt($curl, CURLOPT_POSTFIELDS ,$post);
				curl_setopt($curl, CURLOPT_HTTPHEADER ,array('Content-Type: application/json'));
					
				$response = curl_exec($curl);			
								
				curl_close($curl);
					
				if(!empty($response))
				{
					//$response = json_decode($response);
					$_SESSION["feedback_positive"][] = $response;
				}
			}
		}
		
		$rows = $model->getSetting();
		if(!empty($rows))
		{
			foreach($rows as $row)
			{
				if(!is_object(json_decode($row->v))) $_POST[$row->k] = $row->v;
				if(is_object(json_decode($row->v))) $_POST[$row->k] = json_decode($row->v,true);
			}
		}
		
		$this->view->token = token();
		$this->view->render('client/clientSetting',false,'client');
		exit();
    }

	function page($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('page')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('page');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('page/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM page WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/page');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/page');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['description'] = (isset($row->description))?safe($row->description):null;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['publish'] = (isset($row->publish) and !empty($row->publish))?safe($row->publish):0;
			$this->view->row = $row;
			$this->view->render('page/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM page WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/page");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/page");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('page/index',false,'client');
		exit;		
	}
	
	function slide($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('slide')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('slide');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('slide/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM slide WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/slide');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/slide');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['url'] = (isset($row->url))?safe($row->url):null;
			$_POST['target'] = (isset($row->target) and !empty($row->target))?safe($row->target):'_parent';				
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['sort_order'] = (isset($row->sort_order) and !empty($row->sort_order))?safe($row->sort_order):0;			
			
			$this->view->row = $row;
			$this->view->render('slide/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM slide WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/slide");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/slide");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('slide/index',false,'client');
		exit;		
	}
	
	function invoice($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('invoice')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('invoice');
		
		if(isset($_POST['submit']) and $_POST['submit']=='excel')
		{
			$model->excel();
		}
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('invoice/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM financial WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/invoice');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/invoice');
			}
			
			$_POST['amount'] = (isset($row->amount))?safe($row->amount):null;
			$_POST['description'] = (isset($row->description))?safe($row->description):null;
			$_POST['paymentId'] = (isset($row->payment_id))?safe($row->payment_id):null;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['mobile'] = (isset($row->mobile))?safe($row->mobile):null;
			$this->view->render('invoice/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM financial WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/invoice");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/invoice");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('invoice/index',false,'client');
		exit;		
	}
	
	function sms($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('sms')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('sms');
		
		if(isset($params[2]) and $params[2] == 'resend')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM sms WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				apiREST(URL."cronjob/sms/?id={$id}");
				redirect(URL . "client/sms");
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/sms");
			}			
		}
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM sms WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/sms");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/sms");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('sms/index',false,'client');
		exit;		
	}
	
	function ticket($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('ticket')){$this->view->render('client/403',false,'client');exit;}
		$model = $this->loadModel('ticket');
		
		if(isset($params[2]) and $params[2] == 'view')
		{
			$uuid = $params[3];
			$sql = "SELECT * FROM ticket WHERE uuid = :uuid";
			$param = array(':uuid'=>$uuid);
			$result = Auth::get($sql,$param);
			if($result != false)
			{
				$this->view->row = $result;
				if(isset($_POST['submit']) and $_POST['submit'] == 'response')
				{
					$_result = $model->response($result->id,$result->department,$result->priority,$result->title,2);
					if($_result)
					{
						if(Auth::_get_('sms') != 0)
						{
							$mobile = Auth::_get_('user_mobile',$result->uid);								
								
							$description = Auth::setting('sms_ticket');
							$param = array('mobile'=>$mobile,'description'=>$description);
							$resultSms = Auth::sms($param);
							if($resultSms != false)
							{
								apiREST(URL."cronjob/sms/?id={$resultSms}");						
							}						
						}
						
						unset($_POST);redirect(URL."client/ticket/view/{$result->uuid}");
					}
					
				}
				$this->view->rows = $model->_getRow($result->id);				
				$this->view->render('ticket/view',false,'client');		
				exit;									
			}else{
				$_SESSION["feedback_negative"][] = 'تیکت یافت نشد.';
				redirect(URL."client/ticket");
			}					
		}
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$uuid = $params[3];
			$sql = "SELECT * FROM ticket WHERE uuid = :uuid";
			$param = array(':uuid'=>$uuid);
			$result = Auth::get($sql,$param);
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/ticket");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/ticket");
			}			
		}
		$this->view->rows = $model->getRows();
		$this->view->total = $model->getTotalRows();
		$this->view->render('ticket/index',false,'client');	
		
	}
	
	function variable($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('variable')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('variable');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('variable/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM variable WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/variable');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/variable');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['category'] = (isset($row->category))?safe($row->category):null;				
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['root'] = (isset($row->root) and !empty($row->root))?safe($row->root):0;
			$this->view->row = $row;
			$this->view->render('variable/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM variable WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/variable");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/variable");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('variable/index',false,'client');
		exit;		
	}
	
	function form($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('form')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('form');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('form/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/form');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/form');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['description'] = (isset($row->description))?$row->description:null;
			$this->view->row = $row;
			$this->view->render('form/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/form");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/variable");
			}			
		}
		
		if(isset($params[2]) and $params[2] == 'view')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$this->view->id = $id;
				$this->view->row = $result;
				$this->view->render('form/view',false,'client');
				exit;							
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/form");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('form/index',false,'client');
		exit;		
	}
	
	function fieldset($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('form')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('fieldset');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('fieldset/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form_fieldset WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/fieldset');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/fieldset');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['sort_order'] = (isset($row->sort_order))?safe($row->sort_order):0;
			$this->view->row = $row;
			$this->view->render('fieldset/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form_fieldset WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/fieldset");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/fieldset");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('fieldset/index',false,'client');
		exit;		
	}
	
	function field($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('form')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('field');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{
					unset($_POST);
				}
			}
			$this->view->render('field/add',false,'client');
			exit;
		}
				
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form_field WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($params[3]);
					if($result) 
					{
						redirect(URL . 'client/field');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/field');
			}
			
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['description'] = (isset($row->description))?$row->description:null;
			$_POST['form_id'] = (isset($row->form_id) and !empty($row->form_id))?safe($row->form_id):0;
			$_POST['fieldset_id'] = (isset($row->fieldset_id) and !empty($row->fieldset_id))?safe($row->fieldset_id):0;
			$_POST['field_type'] = (isset($row->field_type) and !empty($row->field_type))?safe($row->field_type):null;
			$_POST['root'] = (isset($row->root) and !empty($row->root))?safe($row->root):0;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['sort_order'] = (isset($row->sort_order))?safe($row->sort_order):0;
			$_POST['validation'] = (isset($row->validation))?json_decode($row->validation,true):null;
				
			$this->view->row = $row;
			
			$this->view->render('field/edit',false,'client');
			exit;
		}
		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM form_field WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/field");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/field");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('field/index',false,'client');
		exit;		
	}
	
	function finetune($params=array())
	{
		if(!(Auth::userIsLogin() and in_array(Auth::mode(),$this->mode))){redirect(URL . 'client/login');}
		if(!Auth::permit('finetune')){$this->view->render('client/403',false,'client');exit;}	
		$model = $this->loadModel('finetune');
		
		if(isset($params[2]) and $params[2] == 'new')
		{
			if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
			{
				$result = $model->add();
				if($result) 
				{					
					unset($_POST);
				}
			}
			$this->view->render('finetune/add',false,'client');
			exit;
		}
		if(isset($params[2]) and $params[2] == 'edit')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM finetune WHERE id = :id";
			$param = array(':id'=>$id);
			$row = Auth::get($sql,$param);
			
			if($row != false)
			{
				if(isset($_POST['submit']) and $_POST['submit'] == 'submit')
				{
					$result = $model->edit($row->id);
					if($result) 
					{
						redirect(URL . 'client/finetune');
					}
				}				
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . 'client/finetune');
			}
			$_POST['mobile'] = (isset($row->mobile))?safe($row->mobile):null;
			$_POST['title'] = (isset($row->title))?safe($row->title):null;
			$_POST['status'] = (isset($row->status) and !empty($row->status))?safe($row->status):0;
			$_POST['shareKey'] = (isset($row->share_key))?safe($row->share_key):UUID();
			$_POST['cost'] = (isset($row->cost) and !empty($row->cost))?safe($row->cost):0;
			$this->view->row = $row;
			$this->view->render('finetune/edit',false,'client');
			exit;
		}		
		if(isset($params[2]) and $params[2] == 'trash')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM finetune WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				$result = $model->trash($result->id);
				if($result) 
				{
					redirect(URL . "client/finetune");
				}								
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/finetune");
			}			
		}
		
		if(isset($params[2]) and $params[2] == 'statusbyfile')
		{
			$id = safe($params[3]);
			$sql = "SELECT * FROM finetune WHERE id = :id";
			$param = array(':id'=>$id);
			$result = Auth::get($sql,$param);			
			if($result != false)
			{
				//$url = ($result->agent =='chatbot')?'http://5.75.234.161:5000/fine-tune-status-by-file':'http://23.88.121.213:8000/fine-tune-status-by-file';
				$url = 'http://23.88.121.213:8000/fine-tune-status-by-file';
				if(isset($result->param) and !empty($result->param))
				{
    				$finetune = $result->param;
    				$finetune = @json_decode($finetune);
    				if(isset($finetune->file_id) and !empty($finetune->file_id))
    				{
    					$file_id = $finetune->file_id;
    					
						$post = jsonEncode(array('file_id'=>$file_id));
						
						$curl = curl_init();
						curl_setopt($curl, CURLOPT_URL,$url);
						curl_setopt($curl, CURLOPT_POST, 1);
						curl_setopt($curl, CURLOPT_TIMEOUT, 100);
						curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
						curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
						curl_setopt($curl, CURLOPT_FAILONERROR, true);
						curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:43.0) Gecko/20100101 Firefox/43.0');
						curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
						curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
						curl_setopt($curl, CURLOPT_POSTFIELDS ,$post);
						curl_setopt($curl, CURLOPT_HTTPHEADER ,array('Content-Type: application/json'));
								
						$response = curl_exec($curl);			
											
						curl_close($curl);
								
						if(!empty($response))
						{
							$sql = "UPDATE finetune SET param = :param WHERE id = :id";
							$query = $this->db->prepare($sql);
							$query->execute(array(':id'=>$id, ':param'=>$response));						
						}	
					} 
				}
									
			}else{
				$_SESSION["feedback_negative"][] = 'اطلاعات یافت نشد.';
				redirect(URL . "client/finetune");
			}			
		}
		
		$this->view->rows = $model->rows();
		$this->view->total = $model->total();
		$this->view->render('finetune/index',false,'client');
		exit;		
	}
}
?>