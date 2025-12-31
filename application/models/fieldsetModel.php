<?php

class FieldsetModel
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
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 *
				FROM form_fieldset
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
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 id
				FROM form_fieldset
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
		
		$sort_order = 0;
		if(!empty($_POST['sort_order'])) $sort_order = safe($_POST['sort_order']);
		
		$status = 0;
		if(!empty($_POST['status'])) $status = safe($_POST['status']);			
		
		$timestamp = time();
			
		if (empty($title) or !isset($title)){
			$_SESSION["feedback_negative"][] = 'عنوان را وارد نمایید.';
			return false;
		}		
			
		$sql = "INSERT INTO form_fieldset SET
					 title = :title
					,status = :status
					,timestamp = :timestamp
					,sort_order = :sort_order";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':status'=>$status
				,':timestamp'=>$timestamp		
				,':sort_order'=>$sort_order	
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
		
		$sort_order = 0;
		if(!empty($_POST['sort_order'])) $sort_order = safe($_POST['sort_order']);
			 
		$status = 0;
		if(!empty($_POST['status'])) $status = safe($_POST['status']);
		
		$timestamp = time();
		
		if (empty($title) or !isset($title))
		{
			$_SESSION["feedback_negative"][] = 'عنوان را وارد نمایید.';
			return false;
		}		
			
		$sql = "UPDATE form_fieldset SET
					 title = :title
					,status = :status
					,timestamp = :timestamp
					,sort_order = :sort_order
				WHERE id = :id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':status'=>$status
				,':timestamp'=>$timestamp
				,':sort_order'=>$sort_order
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
        $sql = "DELETE FROM form_fieldset WHERE id = $id";
		$query = $this->db->prepare($sql);
		$query->execute();
		
		if($query->rowCount() >= 1) {
			
			$sql = "UPDATE form_field SET fieldset_id = 0  WHERE fieldset_id = $id";
			$query = $this->db->prepare($sql);
			$query->execute();
			
			$_SESSION["feedback_positive"][] = 'عملیات با موفقیت انجام شد.';
			return true;
		} else {
			$_SESSION["feedback_negative"][] = 'خطا در انجام عملیات لطفا دوباره تلاش کنید.';
		}
		return false;		
    }
}
?>