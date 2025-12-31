<?php

class PageModel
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
		
		$title = (isset($_POST['title']))?safe($_POST['title']):null;
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$publish = (isset($_POST['publish']) and !empty($_POST['publish']))?safe($_POST['publish']):0;
		$description = (isset($_POST['description']))?htmlspecialchars($_POST['description']):null;
		$timestamp = time();
		
		if(!len($title,3)) 
		{
			$_SESSION["feedback_negative"][] = 'عنوان حداقل باید 3 کاراکتر باشد.';
			return false;
		}
		
				
		$pic1 = attach(
			 array('jpg','png','jpeg')
			,3*1048*1024
			,$_FILES['file']
			,array(
				 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
				,'extention'=>'پسوند مجاز نمیباشد.'
				,'size'=>'حجم فایل مجاز نمیباشد.'
			)
		);	
		
		if($pic1 === false) return false;
		
		$sql = "INSERT INTO page SET
					 title = :title 
					,description = :description
					,status = :status 
					,publish = :publish 
					,pic1 = :pic1
					,timestamp = :timestamp";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':description'=>$description
				,':status'=>$status
				,':publish'=>$publish
				,':pic1'=>$pic1	
				,':timestamp'=>$timestamp				
		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			if(!empty($pic1))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}"))
				{
					$sql = "DELETE FROM page WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$id));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return $id;
						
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
		
		$title = (isset($_POST['title']))?safe($_POST['title']):null;
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$publish = (isset($_POST['publish']) and !empty($_POST['publish']))?safe($_POST['publish']):0;
		$description = (isset($_POST['description']))?htmlspecialchars($_POST['description']):null;
		$timestamp = time();		
		
		if(!len($title,3)) 
		{
			$_SESSION["feedback_negative"][] = 'عنوان حداقل باید 3 کاراکتر باشد.';
			return false;
		}
		
		$sql = "SELECT * FROM page WHERE id = :id";
		$param = array(':id'=>$id);
		$row = Auth::get($sql,$param);
			
		
		if(empty($_FILES['file']['name']))
		{
			$pic1 = $row->pic1;
		}else{
			$pic1 = attach(
				 array('jpg','png','jpeg')
				,3*1048*1024
				,$_FILES['file']
				,array(
					 'empty'=>'مسیر بارگزاری را مشخص نمایید.'
					,'extention'=>'پسوند مجاز نمیباشد.'
					,'size'=>'حجم فایل مجاز نمیباشد.'
				)
			);	
		}
		
		$sql = "UPDATE page SET
					 title = :title 
					,description = :description
					,status = :status 
					,publish = :publish 
					,pic1 = :pic1
					,timestamp = :timestamp					
				WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':description'=>$description
				,':status'=>$status
				,':publish'=>$publish
				,':pic1'=>$pic1	
				,':timestamp'=>$timestamp				
				,':id'=>$id
		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			if(!empty($pic1) and !empty($_FILES['file']['name']))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}"))
				{
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر لطفا دوباره تلاش کنید.';
					return false;
				}
				
				if(!empty($row->pic1) and file_exists("upload/{$row->pic1}")){unlink("upload/{$row->pic1}");}
			}
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
						
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}
	
	
	public function rows()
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
		
		if(isset($_POST['title']) and !empty($_POST['title']))
		{ 
			$cols[]='title LIKE :title';
			$params[':title']= '%'.$_POST['title'].'%';
		}
		
		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		if(isset($_POST['publish']) and $_POST['publish'] != 'all')
		{ 
			$cols[]='publish = :publish';
			$params[':publish']= $_POST['publish'];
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
				FROM page
				$where $_sql 
				ORDER BY id DESC $limit";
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
		
		if(isset($_POST['title']) and !empty($_POST['title']))
		{ 
			$cols[]='title LIKE :title';
			$params[':title']= '%'.$_POST['title'].'%';
		}
		
		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		if(isset($_POST['publish']) and $_POST['publish'] != 'all')
		{ 
			$cols[]='publish = :publish';
			$params[':publish']= $_POST['publish'];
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
				FROM page
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
		
	public function trash($id = 0)
    {
        $sql = "SELECT pic1 FROM page WHERE id = :id";		
		$query = $this->db->prepare($sql);
		$query->execute(array(':id'=>$id));
		$row = $query->fetch();

		$sql = "DELETE FROM page WHERE id = :id";		
		$query = $this->db->prepare($sql);
		$query->execute(array(':id'=>$id));

		if($query->rowCount() == 1)
		{
			if(!empty($row->pic1) and file_exists("upload/{$row->pic1}")){unlink("upload/{$row->pic1}");}
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;	
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}		
	
}
?>