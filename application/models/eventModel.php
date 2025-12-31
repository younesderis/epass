<?php

class EventModel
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
		$price = (isset($_POST['price']) and !empty($_POST['price']))?safe($_POST['price']):0;
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$active = (isset($_POST['active']) and !empty($_POST['active']))?safe($_POST['active']):0;
		$description = (isset($_POST['description']))?htmlspecialchars($_POST['description']):null;
		$detail = (isset($_POST['detail']))?htmlspecialchars($_POST['detail']):null;
		$survey = (isset($_POST['survey']))?safe($_POST['survey']):null;
		$url = (isset($_POST['url']))?safe($_POST['url']):null;
		$qty = (isset($_POST['qty']) and !empty($_POST['qty']))?safe($_POST['qty']):0;
		$params = (isset($_POST['params']) and !empty($_POST['params']))?jsonEncode($_POST['params']):null;
		$fields = (isset($_POST['fields']) and !empty($_POST['fields']))?jsonEncode($_POST['fields']):null;
		$timestamp = time();
		$trash = 0;
		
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
				 'empty'=>'مسیر بارگزاری تصویر رویداد را مشخص نمایید.'
				,'extention'=>'پسوند تصویر رویداد مجاز نمیباشد.'
				,'size'=>'حجم فایل تصویر رویداد مجاز نمیباشد.'
			)
		);	
		
		$pic2 = attach(
			 array('jpg','png','jpeg')
			,3*1048*1024
			,$_FILES['file2']
			,array(
				 'empty'=>'مسیر بارگزاری قالب چاپ را مشخص نمایید.'
				,'extention'=>'پسوند قالب چاپ مجاز نمیباشد.'
				,'size'=>'حجم فایل قالب چاپ مجاز نمیباشد.'
			)
		);	
		
		if($pic1 === false) return false;
		if($pic2 === false) return false;
		
		$sql = "INSERT INTO event SET
					 title = :title 
					,description = :description
					,detail = :detail
					,price = :price
					,status = :status 
					,active = :active 
					,pic1 = :pic1
					,timestamp = :timestamp
					,trash = :trash
					,survey = :survey
					,url = :url
					,qty = :qty
					,pic2 = :pic2
					,params = :params
					,fields = :fields";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':description'=>$description
				,':detail'=>$detail
				,':price'=>$price
				,':status'=>$status
				,':active'=>$active
				,':pic1'=>$pic1	
				,':timestamp'=>$timestamp
				,':trash'=>$trash
				,':survey'=>$survey
				,':url'=>$url
				,':qty'=>$qty
				,':pic2'=>$pic2	
				,':params'=>$params	
				,':fields'=>$fields	
		));
		
		if($query->rowCount() == 1)
		{
			$id = $this->db->lastInsertId();
			if(!empty($pic1))
			{
				if(!move_uploaded_file($_FILES['file']["tmp_name"],"upload/{$pic1}"))
				{
					$sql = "DELETE FROM event WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$id));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری تصویر رویداد لطفا دوباره تلاش کنید.';
					return false;
				}
			}
			if(!empty($pic2))
			{
				if(!move_uploaded_file($_FILES['file2']["tmp_name"],"upload/{$pic2}"))
				{
					$sql = "DELETE FROM event WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$id));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری قالب چاپ لطفا دوباره تلاش کنید.';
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
		$price = (isset($_POST['price']) and !empty($_POST['price']))?safe($_POST['price']):0;
		$status = (isset($_POST['status']) and !empty($_POST['status']))?safe($_POST['status']):0;
		$active = (isset($_POST['active']) and !empty($_POST['active']))?safe($_POST['active']):0;
		$description = (isset($_POST['description']))?htmlspecialchars($_POST['description']):null;
		$detail = (isset($_POST['detail']))?htmlspecialchars($_POST['detail']):null;
		$survey = (isset($_POST['survey']))?safe($_POST['survey']):null;
		$url = (isset($_POST['url']))?safe($_POST['url']):null;
		$qty = (isset($_POST['qty']) and !empty($_POST['qty']))?safe($_POST['qty']):0;
		$params = (isset($_POST['params']) and !empty($_POST['params']))?jsonEncode($_POST['params']):null;
		$fields = (isset($_POST['fields']) and !empty($_POST['fields']))?jsonEncode($_POST['fields']):null;
		$timestamp = time();		
		
		if(!len($title,3)) 
		{
			$_SESSION["feedback_negative"][] = 'عنوان حداقل باید 3 کاراکتر باشد.';
			return false;
		}
		
		$sql = "SELECT * FROM event WHERE id = :id";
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
					 'empty'=>'مسیر بارگزاری تصویر رویداد را مشخص نمایید.'
					,'extention'=>'پسوند تصویر رویداد مجاز نمیباشد.'
					,'size'=>'حجم فایل تصویر رویداد مجاز نمیباشد.'
				)
			);	
		}
		
		if(empty($_FILES['file2']['name']))
		{
			$pic2 = $row->pic2;
		}else{
			$pic2 = attach(
				 array('jpg','png','jpeg')
				,3*1048*1024
				,$_FILES['file2']
				,array(
					 'empty'=>'مسیر بارگزاری قالب چاپ را مشخص نمایید.'
					,'extention'=>'پسوند قالب چاپ مجاز نمیباشد.'
					,'size'=>'حجم فایل قالب چاپ مجاز نمیباشد.'
				)
			);	
		}
		
		$sql = "UPDATE event SET
					 title = :title 
					,description = :description
					,detail = :detail
					,price = :price
					,status = :status 
					,active = :active 
					,pic1 = :pic1
					,timestamp = :timestamp	
					,survey = :survey	
					,url = :url	
					,qty = :qty
					,pic2 = :pic2
					,params = :params
					,fields = :fields
				WHERE id = :id";
		
		$query = $this->db->prepare($sql);
		$query->execute(array(
				 ':title'=>$title
				,':description'=>$description
				,':detail'=>$detail
				,':price'=>$price
				,':status'=>$status
				,':active'=>$active
				,':pic1'=>$pic1	
				,':timestamp'=>$timestamp	
				,':survey'=>$survey
				,':url'=>$url
				,':qty'=>$qty
				,':pic2'=>$pic2	
				,':params'=>$params	
				,':fields'=>$fields	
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
			
			if(!empty($pic2) and !empty($_FILES['file2']['name']))
			{
				if(!move_uploaded_file($_FILES['file2']["tmp_name"],"upload/{$pic2}"))
				{
					$sql = "DELETE FROM event WHERE id = :id";
					$query = $this->db->prepare($sql);
					$query->execute(array(':id'=>$id));
					$_SESSION["feedback_negative"][] = 'خطا در بارگزاری قالب چاپ لطفا دوباره تلاش کنید.';
					return false;
				}
				if(!empty($row->pic2) and file_exists("upload/{$row->pic2}")){unlink("upload/{$row->pic2}");}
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
		
		if(isset($_POST['active']) and $_POST['active'] != 'all')
		{ 
			$cols[]='active = :active';
			$params[':active']= $_POST['active'];
		}
		
		$cols[]='trash = 0';
		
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
				FROM event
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
		
		if(isset($_POST['active']) and $_POST['active'] != 'all')
		{ 
			$cols[]='active = :active';
			$params[':active']= $_POST['active'];
		}
		
		$cols[]='trash = 0';
		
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
				FROM event
				$where $_sql";
        $query = $this->db->prepare($sql);
        $query->execute($params);
		return $query->rowCount();
    }
		
	public function trash($id = 0)
    {
        $sql = "UPDATE event SET trash = 1, status = 0 WHERE id = :id";
		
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
	public function excelStatistics($id)
	{
		error_reporting(0);
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';
		
		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';
		$field = array('gender'=>'جنسیت','age'=>'سن','degree'=>'تحصیلات','fieldStudy'=>'رشته تحصیلی','favorite'=>'علاقمندی شما','reasonVisit'=>'دلیل مراجعه به ایونت','job'=>'شغل','partsVisit'=>'از کدام قسمت ها بازدید میکنید؟','friendship'=>'طریقه آشنایی با ایونت؟','province'=>'استان');
		$objPHPExcel = new PHPExcel();
		$SheetIndex=0;
		
		foreach($field as $key=>$value)
		{
			$var = Auth::variables(0,$key);
			if(!empty($var))
			{
				$sql = "SELECT COUNT(*) as total FROM visitor WHERE eventId = :eventId AND $key >0 GROUP BY eventId";
				$param = array(':eventId'=>$id);
				$result = Auth::get($sql,$param);
				$total = (isset($result->total) and !empty($result->total))?$result->total:0;
				$objPHPExcel->setActiveSheetIndex($SheetIndex);
				$SheetIndex++;
				$objPHPExcel->createSheet();
				
				//$objPHPExcel->getActiveSheet()->setTitle($key)->setRightToLeft(true);				
				$objPHPExcel->getActiveSheet()
							->setCellValue("A1", 'عنوان')
							->setCellValue("B1", 'تعداد')
							->setCellValue("C1", 'درصد');
							
				$i=1;
				$visitorType = Auth::var('visitorType');										
				foreach($var as $row)
				{
					$sql = "SELECT COUNT(id) as total FROM visitor WHERE $key = :$key AND eventId = :eventId GROUP BY $key";
					$param = array(':eventId'=>$id,":$key"=>$row->id);
					$result = Auth::get($sql,$param);
					$_total = (isset($result->total) and !empty($result->total))?$result->total:0;
					$percent = (!empty($total) and !empty($_total))?@round($_total/$total,3)*100:0;
					
					$i++;
					$objPHPExcel->getActiveSheet()
							->setCellValue("A$i", $row->title)
							->setCellValue("B$i", $_total)
							->setCellValue("C$i", "{$percent}%");
				}
			}
		}
		
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$objWriter->save('upload/'.$FileName);
		$objPHPExcel->disconnectWorksheets();
		unset($objPHPExcel);
		$_SESSION["feedback_positive"][] = '<a href="'.URL.'upload/'.$FileName.'" target="blank">'.$FileName.'</a>';
	}
	
	public function excelComment($id)
	{
		error_reporting(0);
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';
		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';
		
		$sql = "SELECT * FROM comment WHERE visitor_id IN(SELECT visitor_id FROM visitor WHERE eventId = :eventId GROUP BY visitor_id) ORDER BY id DESC";
		$query = $this->db->prepare($sql);
        $query->execute(array(':eventId'=>$id));
		$rows = $query->fetchAll();
		
		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';
		$SheetIndex = 0;
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex($SheetIndex);
		$objPHPExcel->getActiveSheet()
					->setCellValue("A1", 'نام و نام خانوادگی')
					->setCellValue("B1", 'شماره همراه')
					->setCellValue("C1", 'تاریخ')
					->setCellValue("D1", 'امتیاز')
					->setCellValue("E1", 'متن');
					
		$i=1;
		foreach($rows as $row)
		{
			$i++;
			$objPHPExcel->getActiveSheet()
					->setCellValue("A$i", Auth::_get_('user_fullname',$row->user_id))
					->setCellValue("B$i", $row->mobile)
					->setCellValue("C$i", ((isset($row->timestamp) and !empty($row->timestamp))?jdate('Y/m/d H:i',$row->timestamp):''))
					->setCellValue("D$i", $row->rate)
					->setCellValue("E$i", $row->description);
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