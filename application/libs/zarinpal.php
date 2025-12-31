<?php
class Zarinpal extends Controller
{
    function __construct(){parent::__construct();}
	
	public function request($amount,$url,$description='',$mobile='',$email='')
	{
		try{
			$MerchantID = (!empty(Auth::setting('zarinpal_merchant_id')))?Auth::setting('zarinpal_merchant_id'):'';					
			$Amount = $amount; //Amount will be based on Toman  - Required
			$Description = $description;  // Required
			$Email = $email; // Optional
			$Mobile = $mobile; // Optional
			$CallbackURL = $url;  // Required				
			$client = new SoapClient('https://'.ZARINPALMETHOD.'.zarinpal.com/pg/services/WebGate/wsdl', array('encoding' => 'UTF-8')); 
			
			$result = $client->PaymentRequest(
				array(
					'MerchantID'=> $MerchantID,
					'Amount'=> $Amount,
					'Description' => $Description,
					'Email'=>$Email,
					'Mobile'=>$Mobile,
					'CallbackURL'=> $CallbackURL
				)
			);
			
			if($result->Status == 100)
			{
				header('Location: https://'.ZARINPALMETHOD.'.zarinpal.com/pg/StartPay/'.$result->Authority);
				exit();
			}else{
				$_SESSION["feedback_negative"][] = $this->error($result->Status) ;
				return false;
			}
		}catch(Exception $e){

			$_SESSION["feedback_negative"][] = $e->getMessage();
			return false;
		}		
	}
	public function verify($amount)
	{
		
		try{
			$MerchantID = (!empty(Auth::setting('zarinpal_merchant_id')))?Auth::setting('zarinpal_merchant_id'):'';		
			
			$Amount = $amount;//Amount will be based on Toman
			$Authority = $_GET['Authority'];
			if($_GET['Status'] == 'OK'){
				$client = new SoapClient('https://'.ZARINPALMETHOD.'.zarinpal.com/pg/services/WebGate/wsdl', array('encoding' => 'UTF-8')); 
				$result = $client->PaymentVerification(
					array(
						'MerchantID'	 => $MerchantID,
						'Authority' 	 => $Authority,
						'Amount'	 => $Amount
					)
				);
				if($result->Status == 100){				
					return $result->RefID;
				}else{
					$_SESSION["feedback_negative"][] = $this->error($result->Status) ;
					return false;
				}
			}else{
				$_SESSION["feedback_negative"][] = 'لغو درخواست توسط خریدار.' ;
				return false;
			}
		}catch(Exception $e){

			$_SESSION["feedback_negative"][] = $e->getMessage();
			return false;
		}	
	}
	
	public function error($error_num)
	{
		switch($error_num){
			case '-1':return 'اطلاعات ارسال شده نامعتبر است.';break;
			case '-2':return 'ای پی و یا مرچند کد پذیرنده صحیح نیست.' ;break;
			case '-3':return 'مبلغ از کف تعریف شده کمتر است';break;
			case '-4':return 'سطح تایید پذیرنده پایین تر از سطح نقره ای است.';break;
			case '-11':return 'درخواست مورد نظر یافت نشد.';break;
			case '-21':return'هیچ نوع عملیات مالی برای این تراکنش یافت نشد.' ;break;
			case '-22':return 'تراکنش ناموفق می باشد.' ;break;
			case '-33':return 'رقم تراکنش با رقم پرداخت شده مطابقت ندارد.';break;
			case '-54':return 'درخواست مورد نظر آرشیو شده.';break;
			case '100':return 'عملیات با موفقیت انجام شد.';break;
			case '101':return 'عملیات پرداخت با موفقیت انجام شد ولی قبلا عملیات PaymentVerification بر روی این تراکنش انجام شده است.';break;
			default:return 'خطای نامشخص';break;
		}
	}
}