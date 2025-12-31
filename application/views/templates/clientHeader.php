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
		<link href="<?php echo URL; ?>public/assets/plugins/custom/datatables/datatables.dark.bundle.rtl.css" rel="stylesheet" type="text/css" />
		<link href="<?php echo URL; ?>public/assets/plugins/global/plugins.dark.bundle.rtl.css" rel="stylesheet" type="text/css" />
		<link href="<?php echo URL; ?>public/assets/css/style.dark.bundle.rtl.css" rel="stylesheet" type="text/css" />
		<script src="<?php echo URL; ?>public/assets/js/jquery-3.4.1.min.js"></script>
		<script src="<?php echo URL;?>public/persianDatepicker/js/persianDatepicker.min.js"></script>
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed" style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">
		<!--begin::Main-->
		<!--begin::Root-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Page-->
			<div class="page d-flex flex-row flex-column-fluid">
				<!--begin::Aside-->
				<div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
					<!--begin::Brand-->
					<div class="aside-logo flex-column-auto" id="kt_aside_logo">
						<!--begin::Logo-->						
						<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
							<a href="<?php echo URL;?>"  title="<?php echo Auth::setting('title'); ?>"><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="h-70px logo"></a>
						<?php }	?>
						<!--end::Logo-->
						<!--begin::Aside toggler-->
						<div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="aside-minimize">
							<!--begin::Svg Icon | path: icons/duotune/arrows/arr079.svg-->
							<span class="svg-icon svg-icon-1 rotate-180">
								<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
									<path opacity="0.5" d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z" fill="currentColor" />
									<path d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z" fill="currentColor" />
								</svg>
							</span>
							<!--end::Svg Icon-->
						</div>
						<!--end::Aside toggler-->
					</div>
					<!--end::Brand-->
					<!--begin::Aside menu-->
					<div class="aside-menu flex-column-fluid">
						<!--begin::Aside Menu-->
						<div class="hover-scroll-overlay-y my-5 my-lg-5" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
							<!--begin::Menu-->
							<div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">
									<?php if(!empty(Auth::_get_('voip',decrypted($_SESSION['userId'],KEY)))){?>
									<div class="menu-item">
										<a class="menu-link" href="<?php echo Auth::_get_('voip',decrypted($_SESSION['userId'],KEY));?>" target="_new">
											<span class="menu-icon">
												<span class="fa fa-phone"></span>
											</span>
											<span class="menu-title">تماس با ما</span>
										</a>
									</div>
									<?php } ?>
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/dashboard') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/dashboard">
											<span class="menu-icon">
												<span class="fa fa-yin-yang"></span>
											</span>
											<span class="menu-title">داشبورد</span>
										</a>
									</div>
									
									<?php if(Auth::permit('basicInformation')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/basicInformation') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/basicInformation">
											<span class="menu-icon">
												<span class="fa fa-user"></span>
											</span>
											<span class="menu-title">اطلاعات اولیه</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('additionalInformation')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/additionalInformation') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/additionalInformation">
											<span class="menu-icon">
												<span class="fa fa-user-plus"></span>
												
											</span>
											<span class="menu-title">اطلاعات تکمیلی</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('photography')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/photography') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/photography">
											<span class="menu-icon">
												<span class="fa fa-camera"></span>
											</span>
											<span class="menu-title">عکاسی</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('tracking')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/tracking') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/tracking">
											<span class="menu-icon">
												<span class="fa fa-fingerprint"></span>
											</span>
											<span class="menu-title">ثبت تردد</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('checking')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/checking') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/checking">
											<span class="menu-icon">
												<span class="fa fa-check"></span>
											</span>
											<span class="menu-title">چکینگ</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('game')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/game') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/game">
											<span class="menu-icon">
												<span class="fa fa-stopwatch"></span>
											</span>
											<span class="menu-title">مسابقه</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('vote')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/vote') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/vote">
											<span class="menu-icon">
												<span class="fa fa-vote-yea"></span>
											</span>
											<span class="menu-title">نظرسنجی</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('credit')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/credit') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/credit">
											<span class="menu-icon">
												<span class="fa fa-coins"></span>
											</span>
											<span class="menu-title">برداشت از اعتبار</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('report')){?>
									<div data-kt-menu-trigger="click" class="menu-item <?php if(strpos($_GET['url'],'client/report/visitor') !== false or strpos($_GET['url'],'client/report/vote') !== false){?>show<?php } ?> menu-accordion">
										<span class="menu-link">
											<span class="menu-icon">
												<span class="fa fa-file-excel"></span>
											</span>
											<span class="menu-title">گزارش گیری</span>
											<span class="menu-arrow"></span>
										</span>
										<div class="menu-sub menu-sub-accordion menu-active-bg">
											<div class="menu-item">
												<a class="menu-link <?php if(strpos($_GET['url'],'client/report/visitor') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/report/visitor">
													<span class="menu-bullet">
														<span class="bullet bullet-dot"></span>
													</span>
													<span class="menu-title">بازدید کنندگان</span>
												</a>
											</div>
											<div class="menu-item">
												<a class="menu-link <?php if(strpos($_GET['url'],'client/report/vote') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/report/vote">
													<span class="menu-bullet">
														<span class="bullet bullet-dot"></span>
													</span>
													<span class="menu-title">نظرسنجی</span>
												</a>
											</div>																			
										</div>
									</div>
									<?php } ?>							
									
									<?php if(Auth::permit('invoice')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/invoice') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/invoice">
											<span class="menu-icon">
												<span class="fa fa-wallet"></span>
											</span>
											<span class="menu-title">صورتحساب</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('ticket')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/ticket') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/ticket">
											<span class="menu-icon">
												<span class="fa fa-comments"></span>
											</span>
											<span class="menu-title">پشتیبانی</span>
										</a>
									</div>
									<?php } ?>							
									<div class="menu-item">
										<div class="menu-content pt-8 pb-2">
											<span class="menu-section text-muted text-uppercase fs-8 ls-1">امکانات</span>
										</div>
									</div>
																		
									<?php if(Auth::permit('register')){?>
										<div data-kt-menu-trigger="click" class="menu-item <?php if(strpos($_GET['url'],'client/register') !== false or strpos($_GET['url'],'client/account/user') !== false){?>show<?php } ?> menu-accordion">
											<span class="menu-link">
												<span class="menu-icon">
													<span class="fa fa-users"></span>
												</span>
												<span class="menu-title">حساب کاربری</span>
												<span class="menu-arrow"></span>
											</span>
											<div class="menu-sub menu-sub-accordion menu-active-bg">
												<div class="menu-item">
													<a class="menu-link <?php if(strpos($_GET['url'],'client/register') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/register">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">مدیران / اپراتورها</span>
													</a>
												</div>
												<div class="menu-item">
													<a class="menu-link <?php if(strpos($_GET['url'],'client/account/user') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/account/user">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">کاربران</span>
													</a>
												</div>											
											</div>										
										</div>									
									<?php } ?>
									
									<?php if(Auth::permit('form')){?>
									<div data-kt-menu-trigger="click" class="menu-item <?php if(strpos($_GET['url'],'client/form') !== false or strpos($_GET['url'],'client/fieldset') !== false or strpos($_GET['url'],'client/field/') !== false){?>show<?php } ?> menu-accordion">
										<span class="menu-link">
											<span class="menu-icon">
												<span class="fa fa-file"></span>
											</span>
											<span class="menu-title">فرم ساز</span>
											<span class="menu-arrow"></span>
										</span>
										<div class="menu-sub menu-sub-accordion menu-active-bg">
											<div class="menu-item">
												<a class="menu-link <?php if(strpos($_GET['url'],'client/form') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/form">
													<span class="menu-bullet">
														<span class="bullet bullet-dot"></span>
													</span>
													<span class="menu-title">فرم</span>
												</a>
											</div>
											<div class="menu-item">
												<a class="menu-link <?php if(strpos($_GET['url'],'client/fieldset') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/fieldset">
													<span class="menu-bullet">
														<span class="bullet bullet-dot"></span>
													</span>
													<span class="menu-title">فیلدست</span>
												</a>
											</div>
											<div class="menu-item">
												<a class="menu-link <?php if(strpos($_GET['url'],'client/field/') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/field/">
													<span class="menu-bullet">
														<span class="bullet bullet-dot"></span>
													</span>
													<span class="menu-title">فیلد</span>
												</a>
											</div>										
										</div>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('event')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/event') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/event">
											<span class="menu-icon">
												<span class="fa fa-calendar"></span>
											</span>
											<span class="menu-title">رویداد</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('menu')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/menu') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/menu">
											<span class="menu-icon">
												<span class="fa fa-bars"></span>
											</span>
											<span class="menu-title">منو</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('page')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/page') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/page">
											<span class="menu-icon">
												<span class="fa fa-folder"></span>
											</span>
											<span class="menu-title">صفحات</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('slide')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/slide') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/slide">
											<span class="menu-icon">													
												<span class="fa fa-desktop"></span>
											</span>
											<span class="menu-title">اسلاید</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('sms')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/sms') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/sms">
											<span class="menu-icon">
												<span class="fa fa-sms"></span>
											</span>
											<span class="menu-title">پیامک</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('setting')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/setting') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/setting">
											<span class="menu-icon">
												<span class="fa fa-user-cog"></span>
											</span>
											<span class="menu-title">تنظیمات</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('variable')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/variable') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/variable">
											<span class="menu-icon">
												<span class="fa fa-code"></span>
											</span>
											<span class="menu-title">متغیر</span>
										</a>
									</div>
									<?php } ?>
									
									<?php if(Auth::permit('finetune')){?>	
									<div class="menu-item">
										<a class="menu-link <?php if(strpos($_GET['url'],'client/finetune') !== false){?>active<?php } ?>" href="<?php echo URL;?>client/finetune">
											<span class="menu-icon">
												<span class="fa fa-code"></span>
											</span>
											<span class="menu-title">فاین تیون</span>
										</a>
									</div>
									<?php } ?>
									
							</div>
							<!--end::Menu-->
						</div>
						<!--end::Aside Menu-->
					</div>
					<!--end::Aside menu-->	
					<div class="aside-footer flex-column-auto pt-5 pb-7 px-5" id="kt_aside_footer">
						<a href="javascript::;" class="btn btn-custom btn-primary w-100" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click" title="" data-bs-original-title="رویداد جاری">
							<span class="btn-label"><?php echo  Auth::event(Auth::_get_('currentEvent'));?></span>
							
						</a>
					</div>
				</div>
				<!--end::Aside-->
				<!--begin::Wrapper-->
				<div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
					<!--begin::Header-->
					<div id="kt_header" style="" class="header align-items-stretch">
						<!--begin::Container-->
						<div class="container-fluid d-flex align-items-stretch justify-content-between">
							
							<!--begin::Aside mobile toggle-->
							<div class="d-flex align-items-center d-lg-none ms-n2 me-2" title="Show aside menu">
								<div class="btn btn-icon btn-active-light-primary w-30px h-30px w-md-40px h-md-40px" id="kt_aside_mobile_toggle">
									<!--begin::Svg Icon | path: icons/duotune/abstract/abs015.svg-->
									<span class="svg-icon svg-icon-1">
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
											<path d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z" fill="currentColor" />
											<path opacity="0.3" d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20Z" fill="currentColor" />
										</svg>
									</span>
									<!--end::Svg Icon-->
								</div>
							</div>
							<!--end::Aside mobile toggle-->
							<!--begin::Mobile logo-->
							<div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
								<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
									<a href="<?php echo URL;?>"  title="<?php echo Auth::setting('title'); ?>" class="d-lg-none"><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="h-50px"></a>
								<?php }	?>
							</div>
							<!--end::Mobile logo-->
							
							<!--begin::User menu-->
									<div class="d-flex align-items-center ms-1 ms-lg-3" id="kt_header_user_menu_toggle">
										<!--begin::Menu wrapper-->
										<div class="cursor-pointer symbol symbol-30px symbol-md-40px" data-kt-menu-trigger="click" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
											<span class="svg-icon svg-icon-1">
												<span class="fa fa-power-off fa-3x"></span>
											</span>
										</div>
										<!--begin::User account menu-->
										<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px" data-kt-menu="true">
											<!--begin::Menu item-->
											<div class="menu-item px-3">
												<div class="menu-content d-flex align-items-center px-3">													
													<!--begin::Username-->
													<div class="d-flex flex-column">
														<div class="fw-bolder d-flex align-items-center fs-5"><?php echo Auth::_get_('user_fullname',decrypted($_SESSION['userId'],KEY));?>
														<span class="badge badge-light-success fw-bolder fs-8 px-2 py-1 ms-2"><?php echo ip();?></span></div>														
													</div>
													<!--end::Username-->
												</div>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu separator-->
											<div class="separator my-2"></div>
											<!--end::Menu separator-->
											<!--begin::Menu item-->
											<div class="menu-item px-5">
												<a href="<?php echo URL;?>client/logout" class="menu-link"><span class="fa fa-sign-out-alt px-3"></span> خروج</a>
											</div>
											<!--end::Menu item-->
										</div>
									</div>									
								<!--end::User menu-->
						</div>
						<!--end::Container-->
					</div>
					<!--end::Header-->
					
					