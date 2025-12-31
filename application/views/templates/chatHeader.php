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
		<link 	rel="stylesheet" href="<?php echo URL; ?>public/JalaliDatePicker/dist/jalalidatepicker.min.css" >		
        <link class="css-lt" rel="stylesheet" href="<?php echo URL;?>public/chat/assets/css/template.bundle.css" media="(prefers-color-scheme: light)">
        <link class="css-dk" rel="stylesheet" href="<?php echo URL;?>public/chat/assets/css/template.dark.bundle.css" media="(prefers-color-scheme: dark)">
		<script type="text/javascript" src="<?php echo URL;?>public/chat/assets/js/jquery.min.js"></script>
        <script type="text/javascript" src="<?php echo URL; ?>public/JalaliDatePicker/dist/jalalidatepicker.min.js"></script>
        <!-- Theme mode -->
       
		<style>		
			@media print {
				.chat-header, .chat-form, .offcanvas {display:none;}
				html, body, .overflow-hidden{overflow:auto;height:auto;}
				.h-100{height:auto;}	
				.main{position:relative;}
				.chat-body{background:none;}				
			}	
		</style>
	</head>
	<body>
        <!-- Layout -->
        <div class="layout overflow-hidden">            
		    <!-- Chat -->
            <main class="main is-visible" data-dropzone-area="">
                <div class="container h-100 px-0">
                    <div class="d-flex border flex-column h-100 position-relative">
                        <!-- Chat: Header -->
                        <div class="chat-header border-bottom py-4 py-lg-7">
                            <div class="row align-items-center">
                                <!-- Content -->
                                <div class="col-12">
                                    <div class="row align-items-center text-xl-start">                                      
										<div class="col-4">
                                            <div class="row align-items-center gx-5 px-5">
                                                <div class="col-auto mx-6">
                                                    <div class="avatar-group">
														<?php if(!empty(Auth::setting('chatbot')) and file_exists("upload/".Auth::setting('chatbot'))){?>		
															<a href="<?php echo URL;?>" title="<?php echo Auth::setting('title'); ?>" class="avatar" data-bs-toggle="modal" data-bs-target="#modal-user-profile"><img src="<?php echo URL."upload/".Auth::setting('chatbot');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class=""></a>
														<?php }	?>
													</div>
                                                </div>												
                                            </div>
                                        </div>
										<!-- Title -->                                       
										<div class="col-4">
                                            <div class="row align-items-center text-center text-white  gx-5 px-5">
                                              <div class="col-12 overflow-hidden d-none d-xl-block">
                                                   	<?php 
														$aiChatbotHeaderDescription = Auth::setting('ai_chatbot_header_description');
														if(!empty($aiChatbotHeaderDescription)) echo $aiChatbotHeaderDescription;
													?>													
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Title -->
										<!-- Toolbar -->
                                        <div class="col-4">
                                            <div class="row align-items-center justify-content-end gx-6 px-5">                                               
												<div class="col-auto">
													<div class="dropdown">
														<a class="text-danger" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
															<div class="icon icon-lg">
																<!-- https://feathericons.dev/?search=align-justify&iconset=feather -->
																<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
																  <line x1="21" x2="3" y1="10" y2="10" />
																  <line x1="21" x2="3" y1="6" y2="6" />
																  <line x1="21" x2="3" y1="14" y2="14" />
																  <line x1="21" x2="3" y1="18" y2="18" />
																</svg>
															</div>
														</a>
														<ul class="dropdown-menu text-center">
															<li>
																<a class="dropdown-item" href="<?php echo URL;?>home/chat" target="_blank">چت جدید</a>
															</li>
															<li>
																<a class="dropdown-item" href="<?php echo URL;?>home/credit" target="_blank">افزایش اعتبار</a>
															</li>
															<li>
																<a class="dropdown-item" href="<?php echo URL;?>home/dashboard" target="_blank">پنل کاربری</a>
															</li>
															<li>
																<a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#offcanvas-more" aria-controls="offcanvas-more">تاریخچه گفتگو</a>
															</li>
															<li>
																<a class="dropdown-item" href="javascript::;" target="_blank" onclick="window.print();">دانلود صفحه</a>
															</li>
															<?php 
																$aiChatbotRule = Auth::setting('ai_chatbot_rule');
																echo ((isset($aiChatbotRule) and filter_var($aiChatbotRule,FILTER_VALIDATE_URL))?'<li><a class="dropdown-item" href="'.$aiChatbotRule.'" target="_blank">قوانین و مقررات</a></li>':'');
															?>
															<li>
																<a class="dropdown-item" href="<?php echo URL;?>home/logout">خروج</a>
															</li>
														</ul>
													</div>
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
					
					