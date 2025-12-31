<?php

class ticketModel
{
    public function __construct(Database $db)
    {
        $this->db = $db;
    }
	
    public function getRows()
    {
        $cols=array();
		$params=array();
		$_sql='';
		$where='';
		$limit='LIMIT 0 , 10';
		$page=1;
		$start=0;
		if(isset($_POST['page'])){$page=$_POST['page'];}
		if(isset($_POST['per_page']))
		{
			$per_page= $_POST['per_page'];
			$start = $per_page*($page-1);
			$limit="LIMIT $start , $per_page";
		}
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='admin.user_mobile LIKE :mobile';
			$params[':mobile']=  '%'.$_POST['mobile'].'%';
		}
		if(isset($_POST['status']) and $_POST['status'] !='all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		if(!empty($_POST['department']))
		{ 
			$cols[]='department = :department';
			$params[':department']= $_POST['department'];
		}
		if(isset($_POST['priority']) and $_POST['priority'] !='all')
		{ 
			$cols[]='priority = :priority';
			$params[':priority']= $_POST['priority'];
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
		
		$cols[]='root = 0';
			
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 ticket.id
					,ticket.timestamp_response
					,ticket.department
					,ticket.ip
					,ticket.timestamp
					,ticket.title
					,ticket.description
					,ticket.priority
					,ticket.status
					,ticket.attach
					,(SELECT COUNT(t.id) FROM ticket t WHERE t.root = ticket.id) as response
					,admin.user_fullname as fullname
					,admin.user_mobile as mobile			
					,ticket.uuid 
				FROM ticket
				LEFT JOIN admin ON(admin.user_id = ticket.uid)
				$where $_sql 	
				GROUP BY ticket.id
				ORDER BY ticket.priority DESC,ticket.status ASC,ticket.id DESC			
				$limit";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->fetchAll();
    }
	 public function getTotalRows()
    {
        $cols=array();
		$params=array();
		$_sql='';
		$where='';
		
		if(isset($_POST['mobile']) && !empty($_POST['mobile']))
		{ 
			$cols[]='admin.user_mobile LIKE :mobile';
			$params[':mobile']=  '%'.$_POST['mobile'].'%';
		}
		if(isset($_POST['status']) and $_POST['status'] !='all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		if(!empty($_POST['department']))
		{ 
			$cols[]='department = :department';
			$params[':department']= $_POST['department'];
		}
		if(isset($_POST['priority']) and $_POST['priority'] !='all')
		{ 
			$cols[]='priority = :priority';
			$params[':priority']= $_POST['priority'];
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
		
		$cols[]='root = 0';
			
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 ticket.id
				FROM ticket
				LEFT JOIN admin ON(admin.user_id = ticket.uid)
				$where $_sql 	
				GROUP BY ticket.id";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	public function getRow($id)
    {
        $sql = "SELECT * FROM ticket WHERE id = :id";
        $query = $this->db->prepare($sql);
        $query->execute(array(':id'=>$id));
		return $query->fetch();
    }	
	public function _getRow($id)
    {
		$root = $this->getRow($id)->root;	
		if($root == 0)
	    {
		    $sql = "SELECT * FROM ticket WHERE id = :id OR root = :root ORDER BY id DESC";
			$query = $this->db->prepare($sql);
			$query->execute(array(':id'=>$id,':root'=>$id));
			return $query->fetchAll();
		}else{
			$sql = "SELECT * FROM ticket WHERE id = :id OR root = :root ORDER BY id DESC";
			$query = $this->db->prepare($sql);
			$query->execute(array(':id'=>$root,':root'=>$root));
			return $query->fetchAll();
		}
    }
	public function __getRow($id)
    {
        $sql = "SELECT * FROM ticket WHERE root = :root";
        $query = $this->db->prepare($sql);
        $query->execute(array(':root'=>$id));
		return $query->rowCount();
    }	
	public function response($root,$department,$priority,$title,$status)
    {
        if(isset($_POST['token']) && checkToken($_POST['token']))
		{
			$uid  = decrypted($_SESSION['userId'],KEY);
			$description = (isset($_POST['description']))?safe($_POST['description']):null;		
			
			/*if(!len($description,3)) 
			{
				$_SESSION["feedback_negative"][] = 'توضیحات باید حداقل 3 کاراکتر باشد.';
				return false;
			}*/
			
			$timestamp = time();

			$timestampResponse = time();	
			
			$ip = ip();
			
			$uuid = UUID();	
			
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
		
			if ($query->rowCount() == 1) {
				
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
		}else{
			$_SESSION["feedback_negative"][] = 'کد امنیتی اشتباه میباشد، لطفا دوباره تلاش کنید.';
		}
		return false;	
	}	
	
	public function notification()
    {
        
	}
	
	public function trash($id)
    {
        $sql = "SELECT attach FROM ticket WHERE id IN ($id) OR root IN ($id)";
		$query = $this->db->prepare($sql);
		$query->execute();
		$rows = $query->fetchAll();
		
		$sql = "DELETE FROM ticket WHERE id IN ($id) OR root IN ($id)";
		$query = $this->db->prepare($sql);
		$query->execute();
		
		if($query->rowCount() >= 1)
		{
			foreach($rows as $row){if(!empty($row->attach)  && file_exists("upload/{$row->attach}")) unlink("upload/{$row->attach}");}
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		} else {
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
		}
		return false;		
    }
}
?>