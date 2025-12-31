<?php

class Api extends Controller

{

   

    function __construct()

    {

            parent::__construct();

	}



    public function v1()

	{

		header('Content-Type: text/html; charset=utf-8');				

		

		$token = isset($_GET['token'])?$_GET['token']:null;

		$mobile = isset($_GET['mobile'])?mobile($_GET['mobile']):null;

		if(empty($token))

		{

			echo json_encode(array('code'=>0,'message'=>'توکن موجود نمیباشد.'),JSON_UNESCAPED_UNICODE);

			exit();

		}

			

		$tokenApi = Auth::setting('token_api');			

				

		if($token !== $tokenApi)

		{

			echo json_encode(array('code'=>0,'message'=>'توکن نامعتبر میباشد.'),JSON_UNESCAPED_UNICODE);

			exit();

		}	

		

		if($mobile == false)

		{

			echo json_encode(array('code'=>0,'message'=>'شماره موبایل نامعتبر میباشد.'),JSON_UNESCAPED_UNICODE);

			exit();	

		}		

				

		$row = Auth::get("SELECT * FROM visitor WHERE mobile = :mobile ORDER BY id DESC",array(':mobile'=>$mobile));

		if(empty($row))

		{

			echo json_encode(array('code'=>0,'message'=>'شماره موبایل یافت نشد.'),JSON_UNESCAPED_UNICODE);

			exit();

		}

		

		echo json_encode(array('code'=>1,'molile'=>$row->mobile,'first_name'=>$row->first_name,'last_name'=>$row->last_name,'card_id'=>$row->card_id),JSON_UNESCAPED_UNICODE);

		exit();			

	}	

	

    public function visitor()

	{

		error_reporting(0);		

		header('Content-Type: text/html; charset=utf-8');				

		

		$token = isset($_REQUEST['token'])?$_REQUEST['token']:null;

		if(empty($token))

		{

			echo 'توکن موجود نمیباشد.';

			exit();

		}

			

		$tokenApi = Auth::setting('token_api');			

				

		if($token !== $tokenApi)

		{

			echo 'توکن نامعتبر میباشد.';

			exit();

		}	

		

		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';

		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';

		$cols=array();

		$params=array();

		$_sql='';

		$where='';		

		

		

		$col = 'timestamp';

		

		if((isset($_REQUEST['ofDate']) and !empty($_REQUEST['ofDate'])) && (isset($_REQUEST['toDate']) and !empty($_REQUEST['toDate'])))

		{

			$cols[]='('.$col.' BETWEEN :of AND :to)';

			$params[':of']= jmkt($_REQUEST['ofDate'],true,true,true,false,false,false);

			$params[':to']= jmkt($_REQUEST['toDate'],true,true,true,false,false,false);

				

		}elseif(isset($_REQUEST['ofDate']) and !empty($_REQUEST['ofDate'])){

			

			$cols[]= $col.' >= :of ';

			$params[':of']= jmkt($_REQUEST['ofDate'],true,true,true,false,false,false);

				

		}elseif(isset($_REQUEST['toDate']) and !empty($_REQUEST['toDate'])){

			

			$cols[]= $col.' <= :to';

			$params[':to']= jmkt($_REQUEST['toDate'],true,true,true,false,false,false);

		}

		

		$cols[]='pic1 IS NOT NULL';			

		

		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}

		if(count($cols) !=0){$where ='WHERE';}

		

		$sql = "SELECT mobile,pic1,first_name,last_name FROM visitor $where $_sql GROUP BY eventId,mobile ORDER By id DESC";

        $query = $this->db->prepare($sql);

        $query->execute($params);

		$rows = $query->fetchAll();

		

		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';

		$SheetIndex = 0;

		$objPHPExcel = new PHPExcel();

		$objPHPExcel->setActiveSheetIndex($SheetIndex);

		

		$objPHPExcel->getActiveSheet()

			->setCellValue("A1", 'نام')

			->setCellValue("B1", 'نام خانوادگی')

			->setCellValue("C1", 'شماره موبایل')

			->setCellValue("D1", 'تصویر');

					

		$i=1;

		foreach($rows as $row)

		{

			$i++;

			$objPHPExcel->getActiveSheet()

				->setCellValue("A$i", $row->first_name)	

				->setCellValue("B$i", $row->last_name)

				->setCellValue("C$i", $row->mobile);				

				

			if(!empty($row->pic1) and file_exists("upload/{$row->pic1}"))

			{

				$objPHPExcel->getActiveSheet()->getRowDimension($i)->setRowHeight(500);			

				$objDrawing = new PHPExcel_Worksheet_Drawing();

				$objDrawing->setName("$row->first_name$i");

				$objDrawing->setDescription("$row->last_name$i");

				$objDrawing->setPath("upload/{$row->pic1}");

				$objDrawing->setWidthAndHeight(500,500);				

				$objDrawing->setCoordinates("D$i");

				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

				unset($objDrawing);

			}

		}

		

		/*foreach (range('A', $objPHPExcel->getActiveSheet()->getHighestDataColumn()) as $col) {

			$objPHPExcel->getActiveSheet()

					->getColumnDimension($col)

					->setAutoSize(true);

		} */

	

		$objPHPExcel->getActiveSheet()->setTitle()->setRightToLeft(true);

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

		$objWriter->save('api/'.$FileName);

		$objPHPExcel->disconnectWorksheets();

		unset($objPHPExcel);

		redirect(URL.'api/'.$FileName);	

		exit();

	}

	

	public function visitor2()

	{

		error_reporting(0);		

		header('Content-Type: text/html; charset=utf-8');				

		

		$token = isset($_REQUEST['token'])?$_REQUEST['token']:null;

		if(empty($token))

		{

			echo 'توکن موجود نمیباشد.';

			exit();

		}

			

		$tokenApi = Auth::setting('token_api');			

				

		if($token !== $tokenApi)

		{

			echo 'توکن نامعتبر میباشد.';

			exit();

		}	

		

		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel.php';

		require_once LIBRARIES_PATH.'PHPExcel/PHPExcel/IOFactory.php';

		$cols=array();

		$params=array();

		$_sql='';

		$where='';		

		

		

		$col = 'timestamp';

		

		if((isset($_REQUEST['ofDate']) and !empty($_REQUEST['ofDate'])) && (isset($_REQUEST['toDate']) and !empty($_REQUEST['toDate'])))

		{

			$cols[]='('.$col.' BETWEEN :of AND :to)';

			$params[':of']= jmkt($_REQUEST['ofDate'],true,true,true,false,false,false);

			$params[':to']= jmkt($_REQUEST['toDate'],true,true,true,false,false,false);

				

		}elseif(isset($_REQUEST['ofDate']) and !empty($_REQUEST['ofDate'])){

			

			$cols[]= $col.' >= :of ';

			$params[':of']= jmkt($_REQUEST['ofDate'],true,true,true,false,false,false);

				

		}elseif(isset($_REQUEST['toDate']) and !empty($_REQUEST['toDate'])){

			

			$cols[]= $col.' <= :to';

			$params[':to']= jmkt($_REQUEST['toDate'],true,true,true,false,false,false);

		}

		

		if(count($cols) !=0){$_sql =implode(' AND ', $cols);}

		if(count($cols) !=0){$where ='WHERE';}

		

		$sql = "SELECT DISTINCT mobile FROM visitor $where $_sql";

        $query = $this->db->prepare($sql);

        $query->execute($params);

		$rows = $query->fetchAll();

		

		$FileName=jdate('Y.m.d.H.i.s',time()).'.xlsx';

		$SheetIndex = 0;

		$objPHPExcel = new PHPExcel();

		$objPHPExcel->setActiveSheetIndex($SheetIndex);

		

		$objPHPExcel->getActiveSheet()

			->setCellValue("A1", 'شماره موبایل')

			->setCellValue("B1", 'تصویر');

					

		$i=1;

		foreach($rows as $row)

		{

			$avatar = Auth::avatar($row->mobile);	

			if(!empty($avatar->pic1) and file_exists("upload/{$avatar->pic1}"))

			{

				$i++;

				$objPHPExcel->getActiveSheet()

					->setCellValue("A$i", $row->mobile);				

				

				

				$objPHPExcel->getActiveSheet()->getRowDimension($i)->setRowHeight(200);			

				$objDrawing = new PHPExcel_Worksheet_Drawing();

				$objDrawing->setName("$row->mobile$i");

				$objDrawing->setDescription("$row->mobile$i");

				$objDrawing->setPath("upload/{$avatar->pic1}");

				/*$objDrawing->setResizeProportional(true);*/

				$objDrawing->setWidthAndHeight(200,200);

				$objDrawing->setCoordinates("B$i");

				$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

				unset($objDrawing);

			}

		}

		

		foreach (range('A', $objPHPExcel->getActiveSheet()->getHighestDataColumn()) as $col) {

			$objPHPExcel->getActiveSheet()

					->getColumnDimension($col)

					->setAutoSize(true);

		} 

	

		$objPHPExcel->getActiveSheet()->setTitle()->setRightToLeft(true);

		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

		$objWriter->save('api/'.$FileName);

		$objPHPExcel->disconnectWorksheets();

		unset($objPHPExcel);

		redirect(URL.'api/'.$FileName);	

		exit();

	}

	

	function chat()

	{

		header('Access-Control-Allow-Origin: *');

		header('Access-Control-Allow-Headers: *');	

		header('Content-Type: application/json');

		

		$post = file_get_contents('php://input');

		$token = (isset($_GET['token']) and !empty($_GET['token']))? safe($_GET['token']):false;

		

		if(empty($post))

		{

			echo jsonEncode(array('msg'=>'هیچ مقداری یافت نشد.','status'=>'NOK'));

			exit;

		}

		

		if($token == false)

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$ex = explode(':',$token);

		$token = $ex[0];

		$shareKey = (isset($ex[1]) and !empty($ex[1]))?$ex[1]:null;

		

		$row = Auth::get("SELECT * FROM token WHERE uuid = :uuid",array(':uuid'=>$token));	

		

		if(empty($row))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		if(empty($row->uid))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$json = json_decode($post);

		$data = (isset($json->message))?$json->message:'';

								

		$uid  = $row->uid;		

		$timestamp = time();

		$ip	= ip();

		$uuid = UUID();

		$mobile = Auth::_get_('user_mobile',$uid);

		$mobile = mobile($mobile);

		$faq = 'q';

		$faqType = 'chat';		

		$agent = 'avatar';

		$header = array('Content-Type: application/json');

		$description = "چت آواتار $data";	

		

		if(!empty($shareKey))

		{

			$finetune = Auth::get("SELECT * FROM finetune WHERE share_key = :share_key AND agent = :agent AND status = 1",array(':share_key'=>$shareKey,':agent'=>'avatar'));

		}else{

			$finetune = Auth::get("SELECT * FROM finetune WHERE mobile = :mobile AND agent = :agent AND status = 1 ORDER BY id DESC",array(':mobile'=>$mobile,':agent'=>'avatar'));

		}

		

		if(!empty($finetune))

		{

			if(isset($finetune->param) and !empty($finetune->param))

			{

    		    $_finetune = $finetune->param;

    			$_finetune = @json_decode($_finetune);

    			if(isset($_finetune->fine_tuned_model_id) and !empty($_finetune->fine_tuned_model_id))

    			{

    				$model_id = $_finetune->fine_tuned_model_id;

    				$post = jsonEncode(array('message'=>$data,'model_id'=>$model_id));

    			} 

			}

		}	

		

		$model = $this->loadModel('home');

		$result = $model->chat(array('uid'=>$uid, 'timestamp'=>$timestamp, 'ip'=>$ip, 'uuid'=>$uuid, 'mobile'=>$mobile, 'data'=>$data, 'faq'=>$faq, 'faqType'=>$faqType, 'agent'=>$agent, 'param'=>$post));

		if($result)

		{

			$aiCost = Auth::setting('ai_token_cost');

			if($aiCost >= 0)

			{

				$credit = Auth::credit((isset($finetune->cost) and $finetune->cost ==1)?$finetune->mobile:$mobile);

								

				if($credit < $aiCost)

				{

					if((isset($finetune->cost) and $finetune->cost ==0))

					{

						echo jsonEncode(array('msg'=>'اعتبار کیف پول شما کافی نمی باشد.','status'=>'NOK'));

					}else{

						echo jsonEncode(array('msg'=>'اعتبار استفاده از خدمات آواتار به پایان رسیده است..','status'=>'NOK'));

					}

					exit;	

				}

					

				$invoice = $model->invoice(array('mobile'=>(isset($finetune->cost) and $finetune->cost ==1)?$finetune->mobile:$mobile, 'amount'=>$aiCost*-1, 'status'=>1, 'description'=>$description));

				if($invoice == false)

				{

					echo jsonEncode(array('msg'=>'بدلیل بروز خطای سیستمی قادر به ارائه سرویس نمی باشیم. لطفا مجددا تلاش کنید.','status'=>'NOK'));

					exit;				

				}

				

				$timestamp = time();

				$faq = 'r';

				try

				{

					$curl = curl_init();

					curl_setopt($curl, CURLOPT_URL,"https://novaavatr-backend.devdep.ir/chat");/*http://23.88.121.213:8000/chat*/

					curl_setopt($curl, CURLOPT_POST, 1);

					curl_setopt($curl, CURLOPT_TIMEOUT, 100);

					curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

					curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);

					curl_setopt($curl, CURLOPT_FAILONERROR, true);

					curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:43.0) Gecko/20100101 Firefox/43.0');

					curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

					curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

					curl_setopt($curl, CURLOPT_POSTFIELDS ,$post);

					curl_setopt($curl, CURLOPT_HTTPHEADER ,$header);

					

					$response = curl_exec($curl);

					

					curl_close($curl);

					

					echo $response;

					

					if(!empty($response))

					{

						$row = json_decode($response);

						$row = $row->messages;

						$row = $row[0];

						$row = $row->text;

						if(empty($row)){$model->invoice(array('mobile'=>(isset($finetune->cost) and $finetune->cost ==1)?$finetune->mobile:$mobile, 'amount'=>$aiCost, 'status'=>1, 'description'=>'بازگشت وجه'));}

						$result = $model->chat(array('uid'=>$uid, 'timestamp'=>$timestamp, 'ip'=>$ip, 'uuid'=>$uuid, 'mobile'=>$mobile, 'data'=>$row, 'faq'=>$faq, 'faqType'=>$faqType, 'agent'=>$agent));

					}else

					{

					    $model->invoice(array('mobile'=>(isset($finetune->cost) and $finetune->cost ==1)?$finetune->mobile:$mobile, 'amount'=>$aiCost, 'status'=>1, 'description'=>'بازگشت وجه'));

					}

								

				}catch(Exception $ex){

					echo jsonEncode(array('msg'=>$ex->getError(),'status'=>'NOK'));

					exit;					

				}

			}

		}

				

	}

	

	function capture()

	{

		header('Access-Control-Allow-Origin: *');

		header('Access-Control-Allow-Headers: *');	

		header('Content-Type: application/json');

		

		$post = file_get_contents('php://input');

		$token = (isset($_GET['token']) and !empty($_GET['token']) and alphaNumeric($_GET['token']))? safe($_GET['token']):false;

		

		if(empty($post))

		{

			echo jsonEncode(array('msg'=>'هیچ مقداری یافت نشد.','status'=>'NOK'));

			exit;

		}

		

		if($token == false)

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$row = Auth::get("SELECT * FROM token WHERE uuid = :uuid",array(':uuid'=>$token));	

		

		if(empty($row))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		if(empty($row->uid))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$json = json_decode($post);

		$data = (isset($json->message))?$json->message:'';

								

		$uid  = $row->uid;		

		$timestamp = time();

		$ip	= ip();

		$uuid = UUID();

		$mobile = Auth::_get_('user_mobile',$uid);

		$mobile = mobile($mobile);

		$faq = 'q';

		$faqType = 'capture';		

		$agent = 'avatar';

		

		$image_parts = explode(";base64,",$data);

			

		if(empty($image_parts))

		{

			echo jsonEncode(array('msg'=>'خطا در عکس برداری','status'=>'NOK'));

			exit;

		}

			

		$image_type_aux = explode("image/", $image_parts[0]);

		

		if(empty($image_type_aux))

		{

			echo jsonEncode(array('msg'=>'خطا در عکس برداری','status'=>'NOK'));

			exit;

		}

		

		$image_type = $image_type_aux[1];

		$image_base64 = base64_decode($image_parts[1]); 

		$file = uniqid().date("H_i_s").'.jpg';			

		//file_put_contents("tmp/$file" , $image_base64);

		$header = array('Content-Type: multipart/form-data');

		$curlFile = new CurlFile($data, mime_content_type($file), basename($file));

		$post = ['file'=>$curlFile];

		$description = "چت آواتار - عکس برداری";		

		

		$model = $this->loadModel('home');

		$result = $model->chat(array('uid'=>$uid, 'timestamp'=>$timestamp, 'ip'=>$ip, 'uuid'=>$uuid, 'mobile'=>$mobile, 'data'=>$data, 'faq'=>$faq, 'faqType'=>$faqType, 'agent'=>$agent));

		if($result)

		{

			$aiCost = Auth::setting('ai_token_cost');

			if($aiCost >= 0)

			{

				$credit = Auth::credit($mobile);

				

				if($credit < $aiCost)

				{

					echo jsonEncode(array('msg'=>'اعتبار کیف پول شما کافی نمی باشد.','status'=>'NOK'));

					exit;

				}

					

				$invoice = $model->invoice(array('mobile'=>$mobile, 'amount'=>$aiCost*-1, 'status'=>1, 'description'=>$description));

				if($invoice == false)

				{

					echo jsonEncode(array('msg'=>'بدلیل بروز خطای سیستمی قادر به ارائه سرویس نمی باشیم. لطفا مجددا تلاش کنید.','status'=>'NOK'));

					exit;				

				}

				

				$timestamp = time();

				$faq = 'r';

				try

				{

					$curl = curl_init();

					curl_setopt($curl, CURLOPT_URL,"https://novaavatr-backend.devdep.ir/capture");

					curl_setopt($curl, CURLOPT_POST, 1);

					curl_setopt($curl, CURLOPT_TIMEOUT, 100);

					curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

					curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);

					curl_setopt($curl, CURLOPT_FAILONERROR, true);

					curl_setopt($curl, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:43.0) Gecko/20100101 Firefox/43.0');

					curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

					curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

					curl_setopt($curl, CURLOPT_POSTFIELDS ,$post);

					curl_setopt($curl, CURLOPT_HTTPHEADER ,$header);

					

					$response = curl_exec($curl);

					

					curl_close($curl);

					

					echo $response;

					

					if(!empty($response))

					{

						$row = json_decode($response);

						$row = $row->choices;

						$row = $row[0];

						$row = $row->message;

						$row = $row->content;

						$result = $model->chat(array('uid'=>$uid, 'timestamp'=>$timestamp, 'ip'=>$ip, 'uuid'=>$uuid, 'mobile'=>$mobile, 'data'=>$row, 'faq'=>$faq, 'faqType'=>$faqType, 'agent'=>$agent));

					}

								

				}catch(Exception $ex){

					echo jsonEncode(array('msg'=>$ex->getError(),'status'=>'NOK'));

					exit;					

				}

			}

		}

		exit;

		

	}

	

	function setRequestCapture()

	{

		header('Access-Control-Allow-Origin: *');

		header('Access-Control-Allow-Headers: *');	

		header('Content-Type: application/json');

		

		$post = file_get_contents('php://input');

		$token = (isset($_GET['token']) and !empty($_GET['token']))? safe($_GET['token']):false;

		

		if(empty($post))

		{

			echo jsonEncode(array('msg'=>'هیچ مقداری یافت نشد.','status'=>'NOK'));

			exit;

		}

		

		if($token == false)

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$ex = explode(':',$token);

		$token = $ex[0];

		$shareKey = (isset($ex[1]) and !empty($ex[1]))?$ex[1]:null;

		if(!empty($shareKey))

		{

			$finetune = Auth::get("SELECT * FROM finetune WHERE share_key = :share_key AND agent = :agent AND status = 1",array(':share_key'=>$shareKey,':agent'=>'avatar'));

		}

		

		$row = Auth::get("SELECT * FROM token WHERE uuid = :uuid",array(':uuid'=>$token));	

		

		if(empty($row))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		if(empty($row->uid))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$json = json_decode($post);

		$data = (isset($json->message))?$json->message:'';

								

		$uid  = $row->uid;		

		$timestamp = time();

		$ip	= ip();

		$uuid = UUID();

		$mobile = Auth::_get_('user_mobile',$uid);

		$mobile = mobile($mobile);

		$faq = 'q';

		$faqType = 'capture';		

		$agent = 'avatar';

						

		$model = $this->loadModel('home');

		$result = $model->chat(array('uid'=>$uid, 'timestamp'=>$timestamp, 'ip'=>$ip, 'uuid'=>$uuid, 'mobile'=>$mobile, 'data'=>'ارسال تصویر', 'faq'=>$faq, 'faqType'=>$faqType, 'agent'=>$agent));

		if($result)

		{

			$aiCost = Auth::setting('ai_token_cost');

			if($aiCost >= 0)

			{

				$invoice = $model->invoice(array('mobile'=>(isset($finetune->cost) and $finetune->cost ==1)?$finetune->mobile:$mobile, 'amount'=>$aiCost*-1, 'status'=>1, 'description'=>"چت آواتار - ارسال عکس"));		

				$timestamp = time();

				$faq = 'r';

				$result = $model->chat(array('uid'=>$uid, 'timestamp'=>$timestamp, 'ip'=>$ip, 'uuid'=>$uuid, 'mobile'=>$mobile, 'data'=>$data, 'faq'=>$faq, 'faqType'=>$faqType, 'agent'=>$agent));

			}

		}

		exit;

		

	}



	function checkAccount()

	{

		header('Access-Control-Allow-Origin: *');

		header('Access-Control-Allow-Headers: *');	

		header('Content-Type: application/json');

		

		$token = (isset($_GET['token']) and !empty($_GET['token']))? safe($_GET['token']):false;

		

		if($token == false)

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		$ex = explode(':',$token);

		$token = $ex[0];

		$shareKey = (isset($ex[1]) and !empty($ex[1]))?$ex[1]:null;

		

		$row = Auth::get("SELECT * FROM token WHERE uuid = :uuid",array(':uuid'=>$token));	

		

		if(empty($row))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

		

		if(empty($row->uid))

		{

			echo jsonEncode(array('msg'=>'توکن نامعتبر میباشد، لطفا صفحه را مجددا بارگزاری نمایید.','status'=>'NOK'));

			exit;

		}

										

		$uid  = $row->uid;

		$mobile = Auth::_get_('user_mobile',$uid);

		$mobile = mobile($mobile);

		

		if(!empty($shareKey))

		{

			$finetune = Auth::get("SELECT * FROM finetune WHERE share_key = :share_key AND agent = :agent AND status = 1",array(':share_key'=>$shareKey,':agent'=>'avatar'));

		}

		

		

		$aiCost = Auth::setting('ai_token_cost');

		if($aiCost >= 0)

		{

			$credit = Auth::credit((isset($finetune->cost) and $finetune->cost ==1)?$finetune->mobile:$mobile);

				

			if($credit < $aiCost)

			{

				if(isset($finetune->cost) and $finetune->cost ==0)

				{

					echo jsonEncode(array('msg'=>'اعتبار کیف پول شما کافی نمی باشد.','status'=>'NOK'));

				}else{

					echo jsonEncode(array('msg'=>'اعتبار استفاده از خدمات آواتار به پایان رسیده است..','status'=>'NOK'));

				}

				exit;

			}				

		}



		echo jsonEncode(array('msg'=>'توکن مورد تایید می باشد','status'=>'OK'));

		exit;	

	}

	

	public function user()

	{



		header('Content-Type: text/html; charset=utf-8');	



		$mobile = safe($_POST['mobile']);

		$mobile = english($mobile);

		$mobile = mobile($mobile);

			

		$row = Auth::get("SELECT * FROM admin WHERE user_mobile = :user_mobile AND user_type = 'user'",array(':user_mobile'=>$mobile));



		if(empty($row))

		{

			echo json_encode(array('code'=>0),JSON_UNESCAPED_UNICODE);

			exit();

		}	

		

		echo json_encode(array('code'=>1,'result'=>$row),JSON_UNESCAPED_UNICODE);

		exit();	

	}	

}	

?>