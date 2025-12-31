<?php
class sep extends Controller
{
   function __construct(){parent::__construct();}
	
	public function request($amount,$url,$resNum='')
	{
		$mid = '';
		echo '<form method="POST" action="https://sep.shaparak.ir/Payment.aspx" enctype="application/x-www-form-urlencoded">       
        			<input type="hidden" name="Amount" value="'.$amount.'" />
        			<input type="hidden" name="ResNum" value="'.$resNum.'" />
        			<input type="hidden" name="MID" value="'.$mid.'" />
        			<input type="hidden" name="callbackURL" value="'.$url.'" />
		</form>';
		echo '<script>window.onload = function(){document.forms[0].submit();}</script>';		
	}
	public function verify($amount)
	{
		
		
	}
	
	public function error($error_num)
	{
		
	}
}