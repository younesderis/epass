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
        <script type="text/javascript" src="<?php echo URL;?>public/chat/assets/js/jquery.min.js"></script>
        <!-- Theme mode -->
       <style>		
			@media print {
				.chat-header, .chat-form, .offcanvas {display:none;}
				html, body, .overflow-hidden{overflow:auto;height:auto;}
				.h-100{height:auto;}	
				.main{position:relative;}
			}	
		</style>
	</head>
	<body>
        <!-- Layout -->
        <div class="layout overflow-hidden">            
		    <!-- Chat -->
            <main class="main is-visible">
                <div class="h-100 px-0">
                    <div class="d-flex flex-column h-100 position-relative">
                        <!-- Chat: Header -->
                        <div class="chat-header position-fixed" style="right:0;margin-top:30px">
                            <div class="row align-items-center">
                                <!-- Content -->
                                <div class="col-12">
                                    <div class="row align-items-center text-xl-start">                                    
										
										<!-- Toolbar -->
                                        <div class="col-12">
                                            <div class="row align-items-center justify-content-end gx-6 px-5">                                               
												<div class="col-auto">
													<a class="text-danger" href="<?php echo URL;?>home/logout">خروج</a>
												</div>												
                                            </div>
                                        </div>										
                                        <!-- Toolbar -->
                                    </div>
                                </div>
                                <!-- Content -->                               
                            </div>
                        </div>
                        <!-- Chat: Header -->					
					
					