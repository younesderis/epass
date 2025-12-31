<!DOCTYPE html>
<html lang="fa" >
	<!--begin::Head-->
	<head>
		<meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1, shrink-to-fit=no, viewport-fit=cover">
        <meta name="color-scheme" content="light dark">
		<title><?php echo Auth::setting('title'); ?></title>
		<meta name="description" content="<?php echo Auth::setting('title'); ?>">
		<meta name="keywords" content="<?php echo Auth::setting('title'); ?>">
		<link rel="icon" type="image/png" href="<?php if(!empty(Auth::setting('favicon')) and file_exists("upload/".Auth::setting('favicon'))) echo URL."upload/".Auth::setting('favicon');?>" />
		<!-- Template CSS -->
		<link class="css-lt" rel="stylesheet" href="<?php echo URL;?>public/chat/assets/css/template.bundle.avatar.css" >
    </head>
	<body>
        <!-- Layout -->
        <div class="layout overflow-hidden">            
		    <!-- Chat -->
            <main class="main is-visible">
                <div class="h-100 px-0">
                    <div class="d-flex flex-column h-100 position-relative">                  
					