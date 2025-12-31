	<!DOCTYPE html>
	<html lang="fa">
		<head>
			<meta http-equiv = "content-language" content = "fa">
			<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
			<title><?php echo Auth::setting('title'); ?></title>
			<meta name="description" content="">
			<meta name="keywords" content="">
			<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
			<meta name="theme-color" content="#f7858d">
			<meta name="msapplication-navbutton-color" content="#f7858d">
			<meta name="apple-mobile-web-app-status-bar-style" content="#f7858d">
			<link rel="icon" type="image/png" href="<?php if(!empty(Auth::setting('favicon')) and file_exists("upload/".Auth::setting('favicon'))) echo URL."upload/".Auth::setting('favicon');?>" />
			<meta name="url" content="<?php echo URL;?>">
			<meta itemprop="url" content="<?php echo URL;?>">
			<link rel="canonical" href="<?php echo URL;?>">		
			<link rel="stylesheet" href="<?php echo URL; ?>public/panel/assets/css/vendor/bootstrap.min.css">
			<link rel="stylesheet" href="<?php echo URL; ?>public/panel/assets/css/main.css">
			<style>
				.div{width:57mm;text-align:center;margin:0px auto 0px auto;border:3px solid #000000;padding:5px;margin-top:20px;}
				@media print {
					.print {
						display:none;			
					}
					.div{width:57mm;text-align:left !important;margin:0px 0px 0px 0px;border:0px solid #dee2e6 !important;padding:0px;margin-top:0px !important;}
				}				
			</style>
		</head>
		<body>
			<?php 
				$row = Auth::event($this->row->eventId,'pic2');
				if(!empty($row) and file_exists("upload/{$row}")) $logo = $row;	else $logo = Auth::setting('logo');
			?>
		
			<div class="div">
				<table>
					<tr>
						<td colspan="2" align="center" style="width:57mm;vertical-align:top !important;borde:0px solid #dee2e6 !important;">	
							<img src="<?php echo URL."upload/{$logo}";?>" style="width:100%;max-height:15mm;">
						</td>
					</tr>
					<tr>
					
						<td align="center" style="width:57mm;vertical-align:top !important;border:0px solid #dee2e6 !important;">
							<img src="<?php echo URL; ?>libraries/barcode.php?s=code128&d=<?php echo $this->row->id;?>" style="width:70%;height:23mm;">
						</td>
					</tr>
					<tr>
						<td colspan="2" align="center" style="width:57mm;vertical-align:top !important;border:0px solid #dee2e6 !important;">	
							<h3 style="margin-top:10px;font-size:16px;"><?php echo "{$this->row->first_name} {$this->row->last_name}"; ?></h3>					
						</td>
					</tr>
				</table>
				<dl align="center" class="print">	
					<a href="javascript:;" onclick="window.print();" class="btn btn-danger mb-3 print btn-block">چاپ بلیط</a>
					<a href="<?php echo URL; if(isset($_GET['redirect']) and !empty($_GET['redirect'])) echo $_GET['redirect'];  ?>" class="btn btn-danger mb-3 print  btn-block">بازگشت به سایت</a>
				</dl>						
			</div>
		</body>
	</html>	