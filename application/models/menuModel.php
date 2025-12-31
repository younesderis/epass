<?php

class MenuModel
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
		$url = (isset($_POST['url']) and !empty($_POST['url']))?safe($_POST['url']):null;
		$target = (isset($_POST['target']) and !empty($_POST['target']))?safe($_POST['target']):'_parent';
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$sort_order = (isset($_POST['sort_order']) and !empty($_POST['sort_order']))?safe($_POST['sort_order']):0;
		$position = (isset($_POST['position']) and !empty($_POST['position']))?safe($_POST['position']):0;
		$icon = (isset($_POST['icon']) and !empty($_POST['icon']))?safe($_POST['icon']):null;
		$timestamp = time();
		
		
		if(!len($title,3)) 
		{
			$_SESSION["feedback_negative"][] = 'عنوان حداقل باید 3 کاراکتر باشد.';
			return false;
		}
		
		$sql = "INSERT INTO menu SET
					 title = :title 
					,url = :url
					,target = :target
					,timestamp = :timestamp 
					,status = :status 
					,sort_order = :sort_order
					,position = :position
					,icon = :icon";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':url'=>$url
				,':target'=>$target
				,':timestamp'=>$timestamp
				,':status'=>$status
				,':sort_order'=>$sort_order		
				,':position'=>$position	
				,':icon'=>$icon		
		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			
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
		$url = (isset($_POST['url']) and !empty($_POST['url']))?safe($_POST['url']):null;
		$target = (isset($_POST['target']) and !empty($_POST['target']))?safe($_POST['target']):'_parent';
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$sort_order = (isset($_POST['sort_order']) and !empty($_POST['sort_order']))?safe($_POST['sort_order']):0;
		$timestamp = time();
		$position = (isset($_POST['position']) and !empty($_POST['position']))?safe($_POST['position']):0;
		$icon = (isset($_POST['icon']) and !empty($_POST['icon']))?safe($_POST['icon']):null;
		if(!len($title,3)) 
		{
			$_SESSION["feedback_negative"][] = 'عنوان حداقل باید 3 کاراکتر باشد.';
			return false;
		}
		
		$sql = "UPDATE menu SET
					 title = :title 
					,url = :url
					,target = :target
					,timestamp = :timestamp 
					,status = :status 
					,sort_order = :sort_order
					,position = :position
					,icon = :icon
				WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':url'=>$url
				,':target'=>$target
				,':timestamp'=>$timestamp
				,':status'=>$status
				,':sort_order'=>$sort_order	
				,':position'=>$position	
				,':icon'=>$icon	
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
		
				
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM menu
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
						
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					*
				FROM menu
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
		
	public function trash($id = 0)
    {
        $sql = "DELETE FROM menu WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(':id'=>$id));
		
		if($query->rowCount() == 1)
		{
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;	
		}else{
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
			return false;
		}		
	}		
	
}
?>