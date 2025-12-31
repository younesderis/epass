<?php
class Auth extends Database
{    
	
	public static function userIsLogin()
    {
        
		if(!isset($_SESSION['userLoggedIn'])) return false;
        if(!isset($_SESSION['userId']) or empty($_SESSION['userId'])) return false;
		$db = new Database();
		$sql = "SELECT user_id,user_password_hash,user_type FROM admin WHERE user_id = :user_id AND user_block = :user_block AND trash = :trash";
		$query = $db->prepare($sql);
		$query->execute(array(':user_id'=>decrypted($_SESSION['userId'],KEY),':user_block'=>1,':trash'=>0));
		if($query->rowCount()==0) return false;	
		$result = $query->fetch();
		$oAuth = hash('md5',"{$result->user_id}:{$result->user_password_hash}");
		if($oAuth !== $_SESSION['oAuth']) return false;
		return true;
    }
    public static function userId()
    {
       	if(Auth::userIsLogin()) return decrypted($_SESSION['userId'],KEY);
		else return 0;
	}
	public static function permit($txt)
    {
        $db = new Database();
		$sql = "SELECT user_access FROM admin WHERE user_id = :user_id";
		$query = $db->prepare($sql);
		$query->execute(array(':user_id'=>decrypted($_SESSION['userId'],KEY)));
		$permit = $query->fetch()->user_access;
		$permit = (!empty($permit))?@json_decode($permit,true):array();
        if(in_array($txt,$permit)) return true; else return false;
		
    }
	
	public static function _get_($column,$userId=0)
    {
        if(empty($userId))
		{
			if(Auth::userIsLogin()) $userId = decrypted($_SESSION['userId'],KEY);
		}
		
		$db = new Database();
		$sql = "SELECT {$column} FROM admin WHERE user_id = :user_id";
		$query = $db->prepare($sql);
		$query->execute(array(':user_id'=>$userId));
		$row = $query->fetch();
		if(!empty($row))
		{
			if(($column =='*' or empty($column)))  return $row; else return $row->$column;
		}

		return null;
    }
		
	public static function set($sql,$param=array())
	{
		$db = new Database();		
		$query = $db->prepare($sql);				
		$query->execute((array)$param);				
		if($query->rowCount()>=1) return true;		
		return false;			
	}
		
	public static function get($sql,$param=array(),$mode=false)
	{
		$db = new Database();		
		$query = $db->prepare($sql);				
		$query->execute((array)$param);				
		if($query->rowCount()>0) 
			if($mode==false) return $query->fetch();	
			if($mode==true) return $query->fetchAll();	
		return false;		
	}
	public static function mode()
    {
        $db = new Database();
		$sql = "SELECT user_type FROM admin WHERE user_id = :user_id";
		$query = $db->prepare($sql);
		$query->execute(array(':user_id'=>decrypted($_SESSION['userId'],KEY)));
		return $query->fetch()->user_type;
    }
	public static function score($id=0)
    {
        $db = new Database();
		$sql = "SELECT SUM(score) as score FROM visitor_activity WHERE visitor_id = :visitor_id";
		$query = $db->prepare($sql);
		$query->execute(array(':visitor_id'=>$id));
		return $query->fetch()->score;
    }
	public static function credit($mobile=0)
    {
        $db = new Database();
		$sql = "SELECT SUM(credit) as credit FROM visitor_activity WHERE visitor_id IN (SELECT id FROM visitor WHERE mobile = :mobile)";
		$query = $db->prepare($sql);
		$query->execute(array(':mobile'=>$mobile));
		$credit = $query->fetch()->credit;

		$sql = "SELECT SUM(amount) as amount FROM financial WHERE mobile = :mobile AND status = 1";
		$query = $db->prepare($sql);
		$query->execute(array(':mobile'=>$mobile));
		$amount = $query->fetch()->amount;	

		return $credit+$amount;
    }
	public static function setActivity($userId,$visitorId,$score=0,$record=0,$credit=0,$checked='')
    {
		$db = new Database();
		$timestamp = time();
		$ip = ip();
		
		$sql = "INSERT INTO visitor_activity SET user_id = :user_id, visitor_id = :visitor_id, timestamp = :timestamp, ip = :ip, score = :score, record = :record, credit = :credit, checked = :checked";
		$query = $db->prepare($sql);
		$query->execute(array(':user_id'=>$userId,':visitor_id'=>$visitorId,':timestamp'=>$timestamp,':ip'=>$ip,':score'=>$score,':record'=>$record,':credit'=>$credit, ':checked'=>$checked));
		if($query->rowCount() >= 1)
		{
			return true;	
		}else{
			return false;
		}		
    }
	public static function activity($id=0,$user_id = 0)
	{
		$db = new Database();
		if($user_id != 0)
		{
			$sql = "SELECT 
					*
				FROM visitor_activity
				WHERE visitor_id = :visitor_id
				AND user_id = :user_id";
			$query = $db->prepare($sql);
			$query->execute(array(':visitor_id'=>$id,':user_id'=>$user_id));			
		}elseif($user_id==0){

			$sql = "SELECT 
					*
				FROM visitor_activity
				WHERE visitor_id = :visitor_id
				AND user_id != 0";
			$query = $db->prepare($sql);
			$query->execute(array(':visitor_id'=>$id));
		}
		
		return $query->fetchAll();	
	}
	public static function sms($param)
	{
		$db = new Database();
		
		$mobile = $param['mobile'];		
		$timestamp = time();	
		$status = (isset($param['status']))?$param['status']:0;
		$description = (isset($param['description']))?$param['description']:null;	
		
		$sql = "INSERT INTO sms SET
					 mobile = :mobile					
					,timestamp = :timestamp
					,status = :status
					,description = :description";
		$query = $db->prepare($sql);
		$query->execute(array(
				 ':mobile' => $mobile				
				,':timestamp' => $timestamp
				,':status' => $status
				,':description' => $description));
		if($query->rowCount()==1) return $db->lastInsertId();
		return false;
	}	
	
	public static function setting($column)
    {
        $db = new Database();
		$sql = "SELECT v FROM setting WHERE k = '{$column}'";
		$query = $db->prepare($sql);
		$query->execute();
		if($query->rowCount()>=1) return $query->fetch()->v;
		return 0;
    }
	
	public static function avatar($mobile=0)
    {
        $db = new Database();
		$sql = "SELECT * FROM visitor WHERE mobile = '{$mobile}' AND (pic1 IS NOT NULL OR pic1 !='') ORDER BY id DESC";
		$query = $db->prepare($sql);
		$query->execute();
		if($query->rowCount()>=1) return $query->fetch();		
    }	
	
	public static function info($mobile=0)
    {
        $db = new Database();
		$sql = "SELECT * FROM visitor WHERE mobile = '{$mobile}' ORDER BY id DESC";
		$query = $db->prepare($sql);
		$query->execute();
		if($query->rowCount()>=1) return $query->fetch();		
    }

	public static  function status($status,$com=null)
	{
		if($com=='ticket' and $status==0) return 'درحال بررسی';
		if($com=='ticket' and $status==1) return 'پاسخ مشتری';
		if($com=='ticket' and $status==2) return 'پاسخ پشتیبان';
		
		if($status==1) return 'پرداخت شده';
		if($status==0) return 'پرداخت نشده';
		return '';
	}
	
	public static function var($type)
	{
		if($type=='visitorType') return array('general'=>'عادی','vip'=>'VIP','cip'=>'CIP','foreign'=>'خارجی','staff'=>'کارمند','agent'=>'عوامل');
		if($type=='ticket') return array(0=>'درحال بررسی', 1=>'پاسخ مشتری', 2=>'پاسخ پشتیبان');
		if($type=='variable') return array('gender'=>'جنسیت','degree'=>'تحصیلات','job'=>'شغل','reasonVisit'=>'دلیل مراجعه','partsVisit'=>'قسمت های مورد بازدید','friendship'=>'شیوه آشنایی','favorite'=>'علاقمندی','country'=>'کشور','province'=>'استان','city'=>'شهر','age'=>'سن');
		if($type=='fieldType') return array('text'=>'Text','date'=>'Date','radio'=>'Radio','checkbox'=>'Checkbox','select'=>'Select','textarea'=>'Textarea');
		if($type=='validation') return array('require'=>'اجباری','email'=>'ایمیل','mobile'=>'موبایل','nationalcode'=>'کد ملی');	
		if($type=='register') return array(0=>'<span class="text-success">جدید</span>',1=>'<span class="text-warning">در انتظار تکمیل و تایید</span>',2=>'<span class="text-success">تایید نهایی</span>');	
		return array();
	}
	
	public static function priority($index=null)
	{
		$priority = array(0=>'پایین',1=>'متوسط',2=>'بالا');
		
		if(isset($priority[$index])) return $priority[$index];
		return $priority;
	}	
	
public static function variables($root,$category,$status=0)
    {
		$db = new Database();
		if($status==0){$sql = "SELECT * FROM variable WHERE root = :root AND category = :category";}else{$sql = "SELECT * FROM variable WHERE root = :root AND category = :category AND status=1";}
        $query = $db->prepare($sql);
        $query->execute(array(':root'=>$root,':category'=>$category));
		return $query->fetchAll();
    }
	
	public static function variable($id)
    {
		$db = new Database();
		$sql = "SELECT title FROM variable WHERE id = :id";
        $query = $db->prepare($sql);
        $query->execute(array(':id'=>$id));
		if($query->rowCount()>=1)return $query->fetch()->title;
		return null;
    }
	
	public static function event($id,$column=null)
    {
		$db = new Database();
		$sql = "SELECT * FROM event WHERE id = :id";
        $query = $db->prepare($sql);
        $query->execute(array(':id'=>$id));
		if($query->rowCount()>=1) 
			if($column==null) return $query->fetch()->title;
			else return $query->fetch()->{$column};
		return null;
    }
	
	public static function survey($id)
    {
		$db = new Database();
		$sql = "SELECT survey FROM event WHERE id = :id";
        $query = $db->prepare($sql);
        $query->execute(array(':id'=>$id));
		if($query->rowCount()>=1)return $query->fetch()->survey;
		return null;
    }
	
	public static function trying($visitor_id)
    {
		$db = new Database();
		$sql = "SELECT * FROM visitor_activity WHERE visitor_id = :visitor_id AND user_id = :user_id";
        $query = $db->prepare($sql);
        $query->execute(array(':visitor_id'=>$visitor_id,':user_id'=> decrypted($_SESSION['userId'],KEY)));
		return $query->rowCount();		
    }
	
	public static function form($id)
    {
		$db = new Database();
		$sql = "SELECT title FROM form WHERE id = :id";
        $query = $db->prepare($sql);
        $query->execute(array(':id'=>$id));
		if($query->rowCount()>=1)return $query->fetch()->title;
		return null;
    }
	public static function fieldset($id)
    {
		$db = new Database();
		$sql = "SELECT title FROM form_fieldset WHERE id = :id";
        $query = $db->prepare($sql);
        $query->execute(array(':id'=>$id));
		if($query->rowCount()>=1)return $query->fetch()->title;
		return null;
    }
	public static function field($id)
    {
		$db = new Database();
		$sql = "SELECT title FROM form_field WHERE id = :id";
        $query = $db->prepare($sql);
        $query->execute(array(':id'=>$id));
		if($query->rowCount()>=1)return $query->fetch()->title;
		return null;
    }
}