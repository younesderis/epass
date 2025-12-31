<!DOCTYPE html>
<html lang="fa" direction="rtl" dir="rtl" style="direction: rtl">
	<!--begin::Head-->
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<meta name="theme-color" content="#f7858d">
		<meta name="msapplication-navbutton-color" content="#f7858d">
		<meta name="apple-mobile-web-app-status-bar-style" content="#f7858d">
		<title><?php echo Auth::setting('title'); ?></title>
		<meta name="description" content="<?php echo Auth::setting('title'); ?>">
		<meta name="keywords" content="<?php echo Auth::setting('title'); ?>">
		<link rel="icon" type="image/png" href="<?php if(!empty(Auth::setting('favicon')) and file_exists("upload/".Auth::setting('favicon'))) echo URL."upload/".Auth::setting('favicon');?>" />
		<link rel="stylesheet" href="<?php echo URL; ?>public/persianDatepicker/css/persianDatepicker-default.css">	
		<link rel="stylesheet" href="<?php echo URL; ?>public/timer/style.css">			
		<link href="<?php echo URL; ?>public/assets/plugins/custom/datatables/datatables.bundle.rtl.css" rel="stylesheet" type="text/css" />
		<link href="<?php echo URL; ?>public/assets/plugins/global/plugins.bundle.rtl.css" rel="stylesheet" type="text/css" />
		<link href="<?php echo URL; ?>public/assets/css/style.bundle.rtl.css" rel="stylesheet" type="text/css" />
		<script src="<?php echo URL; ?>public/assets/js/jquery-3.4.1.min.js"></script>
		<script src="<?php echo URL;?>public/persianDatepicker/js/persianDatepicker.min.js"></script>
	</head>
	<body id="kt_body" class="bg-dark">
		<div class="d-flex flex-column flex-root">
			<div class="d-flex flex-column flex-column-fluid bgi-position-y-bottom position-x-center bgi-no-repeat bgi-size-contain bgi-attachment-fixed">
				<div class="d-flex flex-center flex-column flex-column-fluid pb-lg-20">
					