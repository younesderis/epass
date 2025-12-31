<?php

class variableModel
{
    public function __construct(Database $db)
    {
        $this->db = $db;
    }
	
    public function rows()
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
		if(isset($_POST['title']) && !empty($_POST['title']))
		{ 
			$cols[]='title LIKE :title';
			$params[':title']=  '%'.$_POST['title'].'%';
		}
		
		if(isset($_POST['status']) && $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		if(isset($_POST['category']) && $_POST['category'] != 'all')
		{ 
			$cols[]='category = :category';
			$params[':category']= $_POST['category'];
		}
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 *
				FROM variable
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
		if(isset($_POST['title']) && !empty($_POST['title']))
		{ 
			$cols[]='title LIKE :title';
			$params[':title']=  '%'.$_POST['title'].'%';
		}
		
		if(isset($_POST['status']) && $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		if(isset($_POST['category']) && $_POST['category'] != 'all')
		{ 
			$cols[]='category = :category';
			$params[':category']= $_POST['category'];
		}
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 id
				FROM variable
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
	
	public function add()
    {
        if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$title = safe($_POST['title']);
		$category = safe($_POST['category']);
			 
		$status = 0;
		if(!empty($_POST['status'])) $status = safe($_POST['status']);			
		
		$root = 0;
		if(!empty($_POST['root'])) $root = safe($_POST['root']);	
		
		$timestamp = time();
			
		if (empty($title) or !isset($title)){
			$_SESSION["feedback_negative"][] = 'عنوان را وارد نمایید.';
			return false;
		}		
			
		$sql = "INSERT INTO variable SET
					title = :title
					,category = :category 					
					,status = :status
					,timestamp = :timestamp
					,root = :root";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				':title'=>$title
				,':category'=>$category 
				,':status'=>$status
				,':timestamp'=>$timestamp		
				,':root'=>$root	
		));
		if($query->rowCount() == 1) {
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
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
		
		$title = safe($_POST['title']);
		$category = safe($_POST['category']);
			 
		$status = 0;
		if(!empty($_POST['status'])) $status = safe($_POST['status']);
		
		$root = 0;
		if(!empty($_POST['root'])) $root = safe($_POST['root']);
		
		$timestamp = time();
		
		if (empty($title) or !isset($title))
		{
			$_SESSION["feedback_negative"][] = 'عنوان را وارد نمایید.';
			return false;
		}		
			
		$sql = "UPDATE variable SET
					title = :title
					,category = :category 						
					,status = :status
					,timestamp = :timestamp
					,root = :root
				WHERE id = :id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				':title'=>$title
				,':category'=>$category						
				,':status'=>$status
				,':timestamp'=>$timestamp
				,':root'=>$root
				,':id'=>$id				
		));
		if ($query->rowCount() == 1) {
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;	
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}
	}

	public function trash($id)
    {
        $sql = "DELETE FROM variable WHERE id = $id";
		$query = $this->db->prepare($sql);
		$query->execute();
		
		if($query->rowCount() >= 1) {
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		} else {
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
		}
		return false;		
    }
}
?>