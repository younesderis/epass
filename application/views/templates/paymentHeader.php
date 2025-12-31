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
		<link rel="stylesheet" href="<?php echo URL; ?>public/panel/assets/css/vendor/font-awesome.min.css">
		<link rel="stylesheet" href="<?php echo URL; ?>public/panel/assets/css/vendor/materialdesignicons.min.css">
		<link rel="stylesheet" href="<?php echo URL; ?>public/panel/assets/css/main.css">
	</head>
	<body>
		<div class="wrapper">
			<main class="main-content dt-sl mt-4 mb-3">
				<div class="container main-container">
					<div class="row">
						<div class="col-12 mx-auto">							