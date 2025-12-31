<?php

class FieldModel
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
		
		if(isset($_POST['form_id']) && $_POST['form_id'] != 'all')
		{ 
			$cols[]='form_id = :form_id';
			$params[':form_id']= $_POST['form_id'];
		}
		
		if(isset($_POST['fieldset_id']) && $_POST['fieldset_id'] != 'all')
		{ 
			$cols[]='fieldset_id = :fieldset_id';
			$params[':fieldset_id']= $_POST['fieldset_id'];
		}
		
		if(isset($_POST['status']) && $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
		}
		
		$cols[]='root = 0';
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 *
				FROM form_field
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
		
		if(isset($_POST['form_id']) && $_POST['form_id'] != 'all')
		{ 
			$cols[]='form_id = :form_id';
			$params[':form_id']= $_POST['form_id'];
		}
		
		if(isset($_POST['fieldset_id']) && $_POST['fieldset_id'] != 'all')
		{ 
			$cols[]='fieldset_id = :fieldset_id';
			$params[':fieldset_id']= $_POST['fieldset_id'];
		}
		
		$cols[]='root = 0';
		
		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}
		if(count($cols) !=0){$where ='WHERE';}
		
		$sql = "SELECT 
					 id
				FROM form_field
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
		$description = $_POST['description'];
		
		$form_id = 0;
		if(!empty($_POST['form_id'])) $form_id = safe($_POST['form_id']);
		
		$fieldset_id = 0;
		if(!empty($_POST['fieldset_id'])) $fieldset_id = safe($_POST['fieldset_id']);
		
		$field_type = null;
		if(!empty($_POST['field_type'])) $field_type = safe($_POST['field_type']);
		
		$sort_order = 0;
		if(!empty($_POST['sort_order'])) $sort_order = safe($_POST['sort_order']);
		
		$root = 0;
		if(!empty($_POST['root'])) $root = safe($_POST['root']);
		
		$status = 0;
		if(!empty($_POST['status'])) $status = safe($_POST['status']);			
		
		$validation = (isset($_POST['validation']))?jsonEncode($_POST['validation']):null;
		
		$timestamp = time();
			
		if (empty($title) or !isset($title)){
			$_SESSION["feedback_negative"][] = 'عنوان را وارد نمایید.';
			return false;
		}		
			
		$sql = "INSERT INTO form_field SET
					 title = :title
					,form_id = :form_id
					,fieldset_id = :fieldset_id
					,field_type = :field_type
					,description = :description
					,root = :root
					,status = :status
					,timestamp = :timestamp
					,sort_order = :sort_order
					,validation = :validation";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':form_id'=>$form_id
				,':fieldset_id'=>$fieldset_id
				,':field_type'=>$field_type
				,':description'=>$description
				,':root'=>$root
				,':status'=>$status
				,':timestamp'=>$timestamp		
				,':sort_order'=>$sort_order	
				,':validation'=>$validation	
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
		$description = $_POST['description'];
		
		$form_id = 0;
		if(!empty($_POST['form_id'])) $form_id = safe($_POST['form_id']);
		
		$fieldset_id = 0;
		if(!empty($_POST['fieldset_id'])) $fieldset_id = safe($_POST['fieldset_id']);
		
		$field_type = null;
		if(!empty($_POST['field_type'])) $field_type = safe($_POST['field_type']);
		
		$sort_order = 0;
		if(!empty($_POST['sort_order'])) $sort_order = safe($_POST['sort_order']);
		
		$root = 0;
		if(!empty($_POST['root'])) $root = safe($_POST['root']);
		
		$status = 0;
		if(!empty($_POST['status'])) $status = safe($_POST['status']);			
		
		$validation = (isset($_POST['validation']))?jsonEncode($_POST['validation']):null;
		
		$timestamp = time();
			
		if (empty($title) or !isset($title)){
			$_SESSION["feedback_negative"][] = 'عنوان را وارد نمایید.';
			return false;
		}	
			
		$sql = "UPDATE form_field SET
					 title = :title
					,form_id = :form_id
					,fieldset_id = :fieldset_id
					,field_type = :field_type
					,description = :description
					,root = :root
					,status = :status
					,timestamp = :timestamp
					,sort_order = :sort_order
					,validation = :validation
				WHERE id = :id";
		$query = $this->db->prepare($sql);
		$query->execute(array(
				':title'=>$title
				,':form_id'=>$form_id
				,':fieldset_id'=>$fieldset_id
				,':field_type'=>$field_type
				,':description'=>$description
				,':root'=>$root
				,':status'=>$status
				,':timestamp'=>$timestamp		
				,':sort_order'=>$sort_order	
				,':validation'=>$validation	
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
        $sql = "DELETE FROM form_field WHERE id = $id OR root = $id";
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