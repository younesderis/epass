<?php
require_once LIBRARIES_PATH.'soap/nusoap.php';
class mellat extends Controller
{
    function __construct()
    {
            parent::__construct();
			$this->client = new nusoap_client('https://bpm.shaparak.ir/pgwchannel/services/pgw?wsdl');
			$this->namespaces='http://interfaces.core.sw.bps.com/';
			$this->terminalId = (!empty(Auth::setting('mellat_terminal_id')))?Auth::setting('mellat_terminal_id'):'';	
			$this->userName = (!empty(Auth::setting('mellat_username')))?Auth::setting('mellat_username'):'';	
			$this->userPassword = (!empty(Auth::setting('mellat_password')))?Auth::setting('mellat_password'):'';
			$this->localDate = date('Ymd');
			$this->localTime = date('His');		
    }
	public function request($amount=0,$callBackUrl='',$additionalData='')
	{
		$additionalData= '';
		$payerId = '0';
		$orderId = strRand(12);
		$err = $this->client->getError();
		if($err)
		{
			$_SESSION["feedback_negative"][] = $err;
			return false;				
		}
		$parameters = array(
			'terminalId' => $this->terminalId,
			'userName' => $this->userName,
			'userPassword' => $this->userPassword,
			'orderId' => $orderId,
			'amount' =>$amount*10,
			'localDate' => $this->localDate,
			'localTime' => $this->localTime,
			'additionalData' => $additionalData,
			'callBackUrl' => $callBackUrl,
			'payerId' => $payerId);
		
		$result = $this->client->call('bpPayRequest', $parameters,$this->namespaces);
		if($this->client->fault)
		{
			$_SESSION["feedback_negative"][] ='در حال حاضر امکان پرداخت آنلاین وجود ندارد';			
			return false;			
		}
		$err = $this->client->getError();
		if($err)
		{
			$_SESSION["feedback_negative"][] = $err ;
			return false;					
		} 	
		$res = explode (',',$result);
		$ResCode = $res[0];
		if($ResCode == "0")
		{
			$saleReferenceId=$res[1];
			echo 'در حال اتصال به درگاه بانکی...
				<script>
					var form = document.createElement("form");
					form.setAttribute("method", "POST");
					form.setAttribute("action", "https://bpm.shaparak.ir/pgwchannel/startpay.mellat");
					form.setAttribute("target", "_self");
					form.setAttribute("target", "_self");
					var hiddenField = document.createElement("input");              
					hiddenField.setAttribute("name", "RefId");
					hiddenField.setAttribute("value", "'.$saleReferenceId.'");
					form.appendChild(hiddenField);
					document.body.appendChild(form);         
					form.submit();
					document.body.removeChild(form);
				</script>';
			exit;
		}else{
			$errorReport = $this->showError($ResCode);
			$_SESSION["feedback_negative"][] = $errorReport .':'.$ResCode ;
			return false;
		}
		return false;		
	}

	public function verify()
	{
		
		$orderId = strRand(12);
		$saleOrderId = $_POST['SaleOrderId'];
		$saleReferenceId = $_POST['SaleReferenceId'];
		
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
				
		}
		$parameters = array(
			'terminalId' => $this->terminalId,
			'userName' => $this->userName,
			'userPassword' => $this->userPassword,
			'orderId' => $orderId,
			'saleOrderId' => $saleOrderId,
			'saleReferenceId' => $saleReferenceId);
		
		$result = $this->client->call('bpVerifyRequest', $parameters,$this->namespaces);
		if ($this->client->fault) {
			$_SESSION["feedback_negative"][] ='خطا در تایید تراکنش خرید.';
			return false;
			
		}
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
					
		}
		$res = explode (',',$result);
		$ResCode = $res[0];
		if ($ResCode == "0") {
			return $saleReferenceId;
		}
			
		return false;
	}
	public function settle()
	{
		
		$orderId = strRand(12);
		$saleOrderId = $_POST['SaleOrderId'];
		$saleReferenceId = $_POST['SaleReferenceId'];
		
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
				
		}
		$parameters = array(
			'terminalId' => $this->terminalId,
			'userName' => $this->userName,
			'userPassword' => $this->userPassword,
			'orderId' => $orderId,
			'saleOrderId' => $saleOrderId,
			'saleReferenceId' => $saleReferenceId);
		
		$result = $this->client->call('bpSettleRequest', $parameters,$this->namespaces);
		if ($this->client->fault) {
			$_SESSION["feedback_negative"][] ='خطا در درخواست واریز وجه.';
			return false;
			
		}
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
					
		}
		$res = explode (',',$result);
		$ResCode = $res[0];
		if ($ResCode == "0") {
			return true;
		}
		
		return false;
	}
	
	public function inquery()
	{
	
		$orderId = strRand(12);
		$saleOrderId = $_POST['SaleOrderId'];
		$saleReferenceId = $_POST['SaleReferenceId'];
		
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
				
		}
		$parameters = array(
			'terminalId' => $this->terminalId,
			'userName' => $this->userName,
			'userPassword' => $this->userPassword,
			'orderId' => $orderId,
			'saleOrderId' => $saleOrderId,
			'saleReferenceId' => $saleReferenceId);
		
			
		$result = $this->client->call('bpInquiryRequest', $parameters,$this->namespaces);
		if ($this->client->fault) {
			$_SESSION["feedback_negative"][] ='خطا در درخواست استعلام وجه.';
			return false;
			
		}
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
					
		}
		$res = explode (',',$result);
		$ResCode = $res[0];
		if ($ResCode == "0") {
			return true;
		}
		return false;
	}
	
	public function reversal()
	{
		
		$orderId = strRand(12);
		$saleOrderId = $_POST['SaleOrderId'];
		$saleReferenceId = $_POST['SaleReferenceId'];
		
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
				
		}
		$parameters = array(
			'terminalId' => $this->terminalId,
			'userName' => $this->userName,
			'userPassword' => $this->userPassword,
			'orderId' => $orderId,
			'saleOrderId' => $saleOrderId,
			'saleReferenceId' => $saleReferenceId);
			
		$result = $this->client->call('bpReversalRequest', $parameters,$this->namespaces);
		if ($this->client->fault) {
			$_SESSION["feedback_negative"][] ='خطا در درخواست بازگشت وجه.';
			return false;
			
		}
		$err = $this->client->getError();
		if ($err) {
			$_SESSION["feedback_negative"][] = $err ;
			return false;
					
		}
		$res = explode (',',$result);
		$ResCode = $res[0];
		if ($ResCode == "0") {
			return true;
		}
		
		return false;
	}
	
	public function showError($error_num)
	{
		switch($error_num){
			//خطاهای بانک
			case '':return 'سرور بانک دچار مشکل می باشد.';
			case '41':return 'شماره درخواست تکراری است.';
			case '43':return 'عملیات قبلا انجام شده است.';
			case '17':return 'لغو عملیات پرداخت توسط کاربر صورت گرفته است.';
			case '415':return 'زمان شما برای انجام عملیات پرداخت به پایان رسیده است.';
			case '417':return 'شناسه پرداخت کننده نامعتبر است.';
			
			//
			case '11':return 'شماره كارت نامعتبر است.';
			case '12':return 'موجودي كافي نيست.';
			case '13':return 'رمز نادرست است.';
			case '14':return 'تعداد دفعات وارد كردن رمز بيش از حد مجاز است.';
			case '15':return 'كارت نامعتبر است.';
			case '16':return 'دفعات برداشت وجه بيش از حد مجاز است.';
			case '18':return 'تاريخ انقضاي كارت گذشته است.';
			case '19':return 'مبلغ برداشت وجه بيش از حد مجاز است.';
			case '111':return 'صادر كننده كارت نامعتبر است.';
			case '112':return 'خطاي سوييچ صادر كننده كارت.';
			case '113':return 'پاسخي از صادر كننده كارت دريافت نشد.';
			case '114':return 'دارنده كارت مجاز به انجام اين تراكنش نيست.';
			case '21':return 'پذيرنده نامعتبر است.';
			case '23':return 'خطاي امنيتي رخ داده است.';
			case '24':return 'اطلاعات كاربري پذيرنده نامعتبر است.';
			case '25':return 'مبلغ نامعتبر است.';
			case '31':return 'پاسخ نامعتبر است.';
			case '32':return 'فرمت اطلاعات وارد شده صحيح نمي باشد.';
			case '33':return 'حساب نامعتبر است.';
			case '34':return 'خطاي سيستمي.';
			case '35':return 'تاريخ نامعتبر است.';
			case '42':return 'خریدی با این شماره درخواست یافت نشد.';
			case '44':return 'کسر پول از حساب مشتری صورت نگرفته است.';
			case '45':return 'واریز پول قبلا انجام شده است.';
			case '46':return 'واریز پول به حساب پذیرنده انجام نشده است.';
			case '47':return 'واریز پول به حساب پذیرنده انجام نشده است.';
			case '48':return 'پول مشتری به حساب او بازگشت داده شده است.';
			case '49':return 'تراکنش استرداد وجه دلخواه یافت نشد.';
			case '412':return 'شناسه قبض نادرست است.';
			case '413':return 'شناسه پرداخت نادرست است.';
			case '414':return 'سازمان صادر كننده قبض نامعتبر است.';
			case '416':return 'در ثبت اطلاعات پرداخت شما در بانک ملت خطایی رخ داده است.';
			case '418':return 'در تعریف اطلاعات شما نزد بانک ملت خطایی پدید آمده است.';
			case '419':return 'تعداد دفعات ورود اطلاعات از حد مجاز گذشته است.';
			case '421':return 'IP نامعتبر است.';
			case '51':return 'تراکنش تکراری است.';
			case '54':return 'تراکنش مرجع موجود نیست.';
			case '55':return 'تراکنش نامعتبر است.';
			case '61':return 'خطا در واریز وجه.';


			//خطاهای کد
			case '1000':return '';	
			case '1001':return 'در ذخیره اطلاعات بانک ملت خطایی رخ داده است.';	
			case '1002':return 'در اتصال به بانک ملت خطایی رخ داده است.';	
			case '1003':return 'ورودی کمتر از مقدار مجاز می باشد.';	
			case '1004':return 'تراکنش صورت نگرفته است.';	
			case '1005':return 'تراکنش مورد نظر مربوط به این سرور نمی باشد.';	
			case '1006':return 'پرداخت شما با مشکل مواجه شد و پرداخت شما برگشت داده شد.';
			case '1007':return 'پرداخت شما با مشکل مواجه شد و اما عملیات برگشت پول با مشکل مواجه شد.';
			case '1008':return 'متاسفانه بانک پرداخت شما را تایید نکرد.';
			case '1009':return 'متاسفانه اطلاعات پرداخت شما در سیستم وجود ندارد یا سیستم قادر به بازیابی آن نمی باشد.';
			
			default:return 'شماره خطای اعلام شده توسط بانک: '.$error_num;
		}
	}
}
