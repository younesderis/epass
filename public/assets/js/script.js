	function persianToEnglish(value) {
		var newValue="";
		for (var i=0;i<value.length;i++)
		{
			var ch=value.charCodeAt(i);
			if (ch>=1776 && ch<=1785) // For Persian digits.
			{
				var newChar=ch-1728;
				newValue=newValue+String.fromCharCode(newChar);
			}else if(ch>=1632 && ch<=1641) // For Arabic & Unix digits.
			{
				var newChar=ch-1584;
				newValue=newValue+String.fromCharCode(newChar);
			}else
			newValue=newValue+String.fromCharCode(ch);
		}
		return newValue;
	}
	function format(input)
	{
		value = persianToEnglish(input.value)
		var num=value.replace(/[^\d-]/g,'');
		if(num.length>3)
		num = num.replace(/\B(?=(?:\d{3})+(?!\d))/g, ',');
		input.value=num;
	}
	function justNumber(input)
	{
		value = persianToEnglish(input.value)
		var num=value.replace(/[^\d]/g,'');
		input.value=num;
	}
	function justInt(input)
	{
		value = persianToEnglish(input.value)
		var num=value.replace(/[^\d]/g,'');
		input.value=num;
	}
	function justNumberAlphabet(input)
	{
		value = persianToEnglish(input.value);
		var num=value.replace(/[^\da-zA-Z]/g,'');
		input.value=num;
	}
	function digit(input)
	{
		input.value = persianToEnglish(input.value);		
	}
	function farsi(input)
	{
		var p = /[^ا آ ئ ب پ ت ث ج چ ح خ د ذ ر ز ژ س ش ص ض ط ظ ع غ ف ق ک گ ل م ن و ه ی]+$/;
		var str = input.value;
		var j=0;
		for (var i=0;i<str.length;i++)
		{
			if(p.test(str.charAt(i))) j++;
		}
		if(j>0) 
		{
			input.value = '';
			swal('Please use only Persian letters.')
		}
	}
	function english(input)
	{
		var p = /[^a-z A-Z]+$/;
		var str = input.value;
		var j=0;
		for (var i=0;i<str.length;i++)
		{
			if(p.test(str.charAt(i))) j++;
		}
		if(j>0) 
		{
			input.value = '';
			swal('Please use only English letters.')
		}
	}
	
	function checkExtention(input){
		var filename = input.value;
		if($.trim(filename) !='')
		{
			var basename = filename.split('.').pop();
			var valid_extention = ['gif', 'jpg', 'jpeg', 'jpe','png','pdf','docx','doc','zip','rar'];
			var index = valid_extention.indexOf(basename);
			if($.trim(index) ==-1){
				swal('Invalid extention.');
				input.value='';
				return false;
			}else{
				return true;
			}
		}
		return false;
	}