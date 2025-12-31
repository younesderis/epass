<?php

class InvoiceModel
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
		
		$mobile = safe($_POST['mobile']);
		$mobile = english($mobile);
		$mobile = mobile($mobile);
		$amount = (isset($_POST['amount']) and !empty($_POST['amount']))?safe($_POST['amount']):0;
		$description = (isset($_POST['description']))?safe($_POST['description']):null;
		$paymentId = (isset($_POST['paymentId']))?safe($_POST['paymentId']):null;
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$uuid = UUID();
		$timestamp = time();
		$params = '';
		
		if($mobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		$sql = "SELECT user_id FROM admin WHERE user_mobile LIKE :user_mobile AND user_type = :user_type";
		$param = array(':user_mobile'=>$mobile,':user_type'=>'user');
		$row = Auth::get($sql,$param);				
		$userId = (!empty($row->user_id))?$row->user_id:0;
		
		if(empty($userId)) 
		{
			$_SESSION["feedback_negative"][] = 'هیچ حساب کاربری برای شماره موبایل یافت نشد.';
			return false;
		}
		
		$sql = "INSERT INTO financial SET
					 user_id = :user_id 
					,amount = :amount
					,description = :description 
					,timestamp = :timestamp
					,payment_id = :payment_id
					,status = :status
					,mobile = :mobile
					,uuid = :uuid
					,params = :params";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':user_id'=>$userId
				,':amount'=>$amount
				,':description'=>$description
				,':timestamp'=>$timestamp	
				,':payment_id'=>$paymentId		
				,':status'=>$status	
				,':mobile'=>$mobile	
				,':uuid'=>$uuid	
				,':params'=>$params	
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
	
	public function edit($id)
    {
       	if(!checkToken($_POST['token']))
		{
			$_SESSION["feedback_negative"][] = 'توکن نامعتبر میباشد لطفا مجددا تلاش کنید.';
			return false;
		}
		
		$mobile = safe($_POST['mobile']);
		$mobile = english($mobile);
		$mobile = mobile($mobile);
		$amount = (isset($_POST['amount']) and !empty($_POST['amount']))?safe($_POST['amount']):0;
		$description = (isset($_POST['description']))?safe($_POST['description']):null;
		$paymentId = (isset($_POST['paymentId']))?safe($_POST['paymentId']):null;
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
			
		if($mobile == false) 
		{
			$_SESSION["feedback_negative"][] = 'شماره موبایل نامعتبر میباشد.';
			return false;
		}
		
		$sql = "SELECT user_id FROM admin WHERE user_mobile LIKE :user_mobile AND user_type = :user_type";
		$param = array(':user_mobile'=>$mobile,':user_type'=>'user');
		$row = Auth::get($sql,$param);				
		$userId = (!empty($row->user_id))?$row->user_id:0;
		
		if(empty($userId)) 
		{
			$_SESSION["feedback_negative"][] = 'هیچ حساب کاربری برای شماره موبایل یافت نشد.';
			return false;
		}
		
		$sql = "UPDATE financial SET
					 amount = :amount
					,description = :description
					,payment_id = :payment_id
					,status = :status
					,mobile = :mobile
				WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':amount'=>$amount
				,':description'=>$description	
				,':payment_id'=>$paymentId		
				,':status'=>$status	
				,':mobile'=>$mobile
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
		
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';
		}
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id = :id';
			$params[':id']= safe($_POST['id']);
		}
		
		if(isset($_POST['paymentId']) and !empty($_POST['paymentId']))
		{ 
			$cols[]='payment_id LIKE :payment_id';
			$params[':payment_id']= '%'.safe($_POST['paymentId']).'%';
		}

		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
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
				FROM financial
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
		
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';
		}
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id = :id';
			$params[':id']= safe($_POST['id']);
		}
		
		if(isset($_POST['paymentId']) and !empty($_POST['paymentId']))
		{ 
			$cols[]='payment_id LIKE :payment_id';
			$params[':payment_id']= '%'.safe($_POST['paymentId']).'%';
		}
		
		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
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
				FROM financial
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
		
	public function trash($id = 0)
    {
		$sql = "DELETE FROM financial WHERE id = :id";		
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
	public function excel()
	{
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';
		$cols=array();
		$params=array();
		$_sql='';
		$where='';		
		
		if(isset($_POST['mobile']) and !empty($_POST['mobile']))
		{ 
			$cols[]='mobile LIKE :mobile';
			$params[':mobile']= '%'.$_POST['mobile'].'%';
		}
		
		if(isset($_POST['id']) and !empty($_POST['id']))
		{ 
			$cols[]='id = :id';
			$params[':id']= safe($_POST['id']);
		}
		
		if(isset($_POST['paymentId']) and !empty($_POST['paymentId']))
		{ 
			$cols[]='payment_id LIKE :payment_id';
			$params[':payment_id']= '%'.safe($_POST['paymentId']).'%';
		}
		
		if(isset($_POST['status']) and $_POST['status'] != 'all')
		{ 
			$cols[]='status = :status';
			$params[':status']= $_POST['status'];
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
		
		$sql = "SELECT * FROM financial $where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		$rows = $query->fetchAll();
		
		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';
		$SheetIndex = 0;
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex($SheetIndex);
		$objPHPExcel->getActiveSheet()
					->setCellValue("A1", 'شماره سند')
					->setCellValue("B1", 'شماره موبایل')
					->setCellValue("C1", 'شماره موبایل')
					->setCellValue("D1", 'مبلغ(تومان)')
					->setCellValue("E1", 'تاریخ')
					->setCellValue("F1", 'وضعیت')
					->setCellValue("G1", 'شرح');
					
		$i=1;
		foreach($rows as $row)
		{
			$i++;
			$objPHPExcel->getActiveSheet()
					->setCellValue("A$i", $row->id)
					->setCellValue("B$i", $row->mobile)
					->setCellValue("C$i", $row->payment_id)
					->setCellValue("D$i", numberFormat($row->amount))
					->setCellValue("E$i", ((isset($row->timestamp) and !empty($row->timestamp))?jdate('Y/m/d',$row->timestamp):''))
					->setCellValue("F$i", Auth::status($row->status))
					->setCellValue("G$i", $row->description);
					
		}
		$objPHPExcel->getActiveSheet()->setTitle()->setRightToLeft(true);
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('upload/'.$FileName);
		$objPHPExcel->disconnectWorksheets();
		unset($objPHPExcel);
		$_SESSION["feedback_positive"][] = '<a href="'.URL.'upload/'.$FileName.'" target="blank">'.$FileName.'</a>';
	}
}
?>