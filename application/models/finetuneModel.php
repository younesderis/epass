<?php
class finetuneModel
{
    public function __construct(Database $db)
    {
        $this->db = $db;
    }
	
	public function add()
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$mobile = (isset($_POST['mobile']))?mobile(english(safe($_POST['mobile']))):null;	
		$timestamp = time();
		$status = (isset($_POST['status']) and !empty($_POST['status']))?1:0;
		$param = '';
		$agent = (isset($_POST['agent']) and !empty($_POST['agent']))?$_POST['agent']:'avatar';
		$title = (isset($_POST['title']) and !empty($_POST['title']))?$_POST['title']:'';
		$shareKey = (isset($_POST['shareKey']) and !empty($_POST['shareKey']))?$_POST['shareKey']:UUID();
		$cost = (isset($_POST['cost']) and !empty($_POST['cost']))?1:0;
		
		//$url = ($agent =='chatbot')?'http://5.75.234.161:5000/process':'http://23.88.121.213:8000/process';
		$url = 'http://23.88.121.213:8000/process';
		if($mobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره خالی یا نامعتبر میباشد.';
			return false;
		}
		
		$name = upload(
			 array('pdf')
			,5*1048*1024
			,$_FILES['file']
			,array(
				 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
			,UUID()
		);	
		
		if($name === false) return false;
		
		$sql = "INSERT INTO finetune SET
					 mobile = :mobile 
					,name = :name					
					,timestamp = :timestamp
					,status = :status
					,param = :param
					,agent = :agent
					,share_key = :share_key
					,title = :title
					,cost = :cost";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':mobile'=>$mobile
				,':name'=>$name
				,':timestamp'=>$timestamp
				,':status'=>$status
				,':param'=>$param
				,':agent'=>$agent
				,':share_key'=>$shareKey
				,':title'=>$title
				,':cost'=>$cost
		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			if(!empty($name))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"finetune/{$name}"))
				{
					$sql = "DELETE FROM finetune WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$id));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}else{
					$post = jsonEncode(array('pdf_url'=>URL."finetune/{$name}"));
					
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
			
			$_SESSION["feedback_positive"][] = $response;			
			return true;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	public function edit($id)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$mobile = (isset($_POST['mobile']))?mobile(english(safe($_POST['mobile']))):null;	
		$timestamp = time();
		$status = (isset($_POST['status']) and !empty($_POST['status']))?1:0;
		$title = (isset($_POST['title']) and !empty($_POST['title']))?$_POST['title']:'';
		$shareKey = (isset($_POST['shareKey']) and !empty($_POST['shareKey']))?$_POST['shareKey']:UUID();
		$cost = (isset($_POST['cost']) and !empty($_POST['cost']))?1:0;
		
		if($mobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره خالی یا نامعتبر میباشد.';
			return false;
		}
				
		$sql = "UPDATE finetune SET
					 mobile = :mobile 
					,timestamp = :timestamp
					,status = :status
					,share_key = :share_key
					,title = :title
					,cost = :cost
				WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':mobile'=>$mobile
				,':timestamp'=>$timestamp
				,':status'=>$status
				,':share_key'=>$shareKey
				,':title'=>$title
				,':cost'=>$cost
				,':id'=>$id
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
	
	public function rows()
    {
        $cols=array();
		$params=array();
		$_sql='';
		$where='';
		$limit ='';	
		
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= $_POST['mobile'];
		}
		
		if(isset($_POST['status']) and $_POST['status'] != '100')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		if(isset($_POST['agent']) and $_POST['agent'] != '100')
		{ 
			$cols[]='agent = :agent';
			$params[':agent']= $_POST['agent'];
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
		
		$sql = "SELECT * FROM finetune $where $_sql ORDER BY id DESC $limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	
	public function total()
    {
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
			
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= $_POST['mobile'];
		}
		
		if(isset($_POST['status']) and $_POST['status'] != '100')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		if(isset($_POST['agent']) and $_POST['agent'] != '100')
		{ 
			$cols[]='agent = :agent';
			$params[':agent']= $_POST['agent'];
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
		
		$sql = "SELECT * FROM finetune $where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	
	public function trash($id)
    {
        $sql = "SELECT name FROM finetune WHERE id = :id";
		$query = $this->db->prepare($sql);
		$query->execute(array(':id'=>$id));
		$row = $query->fetch();
		if($query->rowCount() >= 1) 
		{
			$sql = "DELETE FROM finetune WHERE id = :id";
			$query = $this->db->prepare($sql);
			$query->execute(array(':id'=>$id));
			if($query->rowCount() >= 1) 
			{
				if(!empty($row->name)  && file_exists("finetune/{$row->name}")) unlink("finetune/{$row->name}");			
			}
			return true;			
		}		
		return false;		
    }	
	
}
?>