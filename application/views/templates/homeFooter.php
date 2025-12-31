		<section class="w3l-contact">	
			<div class="contant11-top-bg py-5">
				<div class="container py-lg-3">
					<div class="d-grid contact section-gap">
						<div class="contact-info-left d-grid">
							<div class="contact-info text-center">								
								<div class="contact-details">
									<span class="fa fa-map-marker icon mb-3" aria-hidden="true"></span>									
									<?php echo (!empty(Auth::setting('address')))?Auth::setting('address'):'';?>
								</div>
							</div>
							<div class="contact-info text-center">								
								<div class="contact-details">
									<span class="fa fa-phone icon mb-3" aria-hidden="true"></span>									
									<?php echo (!empty(Auth::setting('contactus')))?Auth::setting('contactus'):'';?>
								</div>
							</div>
							<div class="contact-info text-center">								
								<div class="contact-details">
									<span class="fa fa-envelope-open-o icon mb-3" aria-hidden="true"></span>									
									<?php echo (!empty(Auth::setting('email')))?Auth::setting('email'):'';?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<footer class="w3l-footer">
			<section class="footer-inner-main">
				<div class="footer-hny-grids py-5">
					<div class="container py-lg-4">
						<div class="text-txt">
							<div class="right-side">
								<div class="row">
									<div class="col-lg-12 footer-links">
										<div class="header-section text-center">											
											<?php echo (!empty(Auth::setting('aboutus')))?Auth::setting('aboutus'):'';?>
										</div>
										<div class="columns-2 mt-4">
											<?php
												if(!empty($this->menu4))
												{
													echo '<ul class="social text-center">';
													foreach($this->menu4 as $row)
													{
														echo '<li><a href="'.((isset($row->url) and !empty($row->url))?$row->url:URL).'" target="'.$row->target.'"><span class="'.$row->icon.'" aria-hidden="true"></span></a></li>';			
													}
													echo '</ul>';								
												}
											?>						
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			
				<div class="below-section">
					<div class="container">
						<div class="copyright-footer">
							<div class="columns">
								<p><?php echo (!empty(Auth::setting('copyright')))?Auth::setting('copyright'):'';?></p>
							</div>							
							<?php
								if(!empty($this->menu3))
								{
									echo '<ul class="columns text-lg-right">';
									foreach($this->menu3 as $row)
									{
										echo '<li><a href="'.((isset($row->url) and !empty($row->url))?$row->url:URL).'" target="'.$row->target.'">'.$row->title.'</a></li>';			
									}
									echo '</ul>';								
								}
							?>							
						</div>
					</div>
				</div>
			  <!-- copyright -->
			  <!-- move top -->
			  <button onclick="topFunction()" id="movetop" title=""><span class="fa fa-arrow-up" aria-hidden="true"></span></button>
			  <script>window.onscroll = function () {scrollFunction()};function scrollFunction() {if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {document.getElementById("movetop").style.display = "block";} else {document.getElementById("movetop").style.display = "none";}}function topFunction() {document.body.scrollTop = 0;document.documentElement.scrollTop = 0;}</script></section>
	    
	         	<!--
			=========================================
			======   Start Module          ==========
			=========================================
			-->

			<link rel="stylesheet" href="<?php echo URL; ?>chat/ui3/css/style.css">
			<link rel="stylesheet" href="<?php echo URL; ?>chat/ui3/css/ertebat.css">
			<link rel="stylesheet" href="<?php echo URL; ?>chat/theme/dist/css/font-awesome.min.css">
			<script src="<?php echo URL; ?>chat/theme/plugins/jQuery/jquery-2.2.3.min.js"></script>	
			<div class="imber-toggle noselect" style="background: rgb(42, 157, 143); left: 25px; bottom: 15px;">
				<div class="imber-toggle-logo"
					 style="background-image: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAJcAAACXCAYAAAAYn8l5AAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyVpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDcuMS1jMDAwIDc5Ljg5ZDYzYTAxLCAyMDIxLzEyLzEwLTE1OjIwOjIwICAgICAgICAiPiA8cmRmOlJERiB4bWxuczpyZGY9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkvMDIvMjItcmRmLXN5bnRheC1ucyMiPiA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtbG5zOnhtcE1NPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvbW0vIiB4bWxuczpzdFJlZj0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL3NUeXBlL1Jlc291cmNlUmVmIyIgeG1wOkNyZWF0b3JUb29sPSJBZG9iZSBQaG90b3Nob3AgMjIuNSAoV2luZG93cykiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6RkU2QjY5NEIzMUU4MTFFREE0OTlCREEzQzk5QUFDOTciIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6RkU2QjY5NEMzMUU4MTFFREE0OTlCREEzQzk5QUFDOTciPiA8eG1wTU06RGVyaXZlZEZyb20gc3RSZWY6aW5zdGFuY2VJRD0ieG1wLmlpZDpGRTZCNjk0OTMxRTgxMUVEQTQ5OUJEQTNDOTlBQUM5NyIgc3RSZWY6ZG9jdW1lbnRJRD0ieG1wLmRpZDpGRTZCNjk0QTMxRTgxMUVEQTQ5OUJEQTNDOTlBQUM5NyIvPiA8L3JkZjpEZXNjcmlwdGlvbj4gPC9yZGY6UkRGPiA8L3g6eG1wbWV0YT4gPD94cGFja2V0IGVuZD0iciI/PuxBqJ4AAAMtSURBVHja7N3bbtswEEXRjKr8/we3ABv0qSjqi2KTHA7XBvwSJDFFbh2OaImO1toHuhBfr/Pr9XPbDiAXenHoApAL5ALIBXKBXAC5QC6QCyAXyAVyAeQCuUAugFwgF8gFkAvkArkAcoFcIBdALpAL5ALIBXKhDEEu9KKRC6ZFkAsgF8gFcgHkArlALoBcIBdALpALS3ImasuOX0IU5CJV72MvKdlBLKldMbnabtPEg+Nv1Y4/S0Efm4l165gbud571u4m1TZpbSkin2CNXFJr9XqvVZQLm1yZnvqaVJILS4lFLmKRK1uhunBfDL2AOgefMTHovcqtdifu+9IFvaRKJlXvabElEKsRa256j6i5Rk2F5T+ru1hnTi8Ljs6DPuoAI1OnJkirFH1wTOqA3v+z5Gd1K6RV5aWIHeqv1Gm1i1xR8ARZ6gbLo/Og9lpvijed8dJKzbVtei2XViPkisRn/OpT/TInzLF4R1+RKAqItRRn4c7wsZDkGpJebqcml7Qil1oEGyaX9CLXkPQKwpFrVHFPMHK9dXoMgpGr1/RIsIljUTG5CJYkuKpOi/GkdOjHj13u52oEk1y9C/zvCjb7YdslF4qryxUvCvavVG3yiWFaXECwdufnj5JqVoqttlVB7DItxo3BihdSYsRgv9I+NVcSweLB38Wd3xshWCyYYuduWyjFhTrslkwhxZ7iM1ob3r4se6K+48GHdz48caVfXnnfYf2/8+Zv70iCWLjtliImDVLTdnL1qsO+O1CRqO3kSp4Ef0uW+R6xbCn2pz22Cv//ILULhXSGi5N7bZ+xhWeTXNenm6xipUwxyfX8QK20Z8O9FJtec33y6maaxcc6ezak3BP1F5e2neK7y+Umun2uhi1FYL0UI5cUKyWXJ6E3EUxy5aDkt+ceyTp2d7FKMUuuFe+sHCFWqe2gZq7Qx8fkFeTdlwqqT4s2bivcD2eijm2kIpeOxjJXiyAXQC6QC+QCyAVygVwAuUAukAsgF8gFcgHkArkAcoFcIBdALpAL5ALIBXKBXAC5QC6QCyAXyAVyAeQCuUAugFwgF8gFkAvkArkAcoFc2JnfAgwABdefTk5HT/oAAAAASUVORK5CYII=');">
				</div>
			</div>


			<div class="imber-attract-contacts noselect" style="left: 20px; bottom: 12px;">
				<div class="imber-attract-contacts-agents" style="float: right; padding-right: 11px;">
					<div class="imber-attract-contacts-agents-images">
						<img src="<?php echo URL; ?>chat/ui3/images/a1.png" alt="محمد امینی">
						<img src="<?php echo URL; ?>chat/ui3/images/a2.png" alt="رضا کریمی">
						<img src="<?php echo URL; ?>chat/ui3/images/a4.png" alt="فرناز جعفری">
					</div>
				</div>
				<div class="imber-attract-contacts-content" style="width: 53%; float: right;">
					<div style="font-size: 16px !important;">تماس تصویری رایگان</div>
					<span style="font-size: 12px !important; margin-top: 5px;">پاسخگویی آنلاین</span>
				</div>
			</div>


			<div class="imber-main-container imber_hide imber_animation_fade_down_out_animate noselect" style="left: 15px;">
				<div class="imber-container">
					<div class="sc-lmoMRL iqbrwR imber-main-header" color="#2a9d8f">
						<div class="imber-intro-main-full-height-block">

							<div class="imber-intro-header-content">
								<img class="noselect" src="<?php echo URL; ?>chat/ui3/images/video_call_9.png" alt=" logo" style="width: 40px!important; height: 40px!important;">
								<svg class="imber-svg-MuiSvgIcon-root imber-close-btn-for-responsive" focusable="false" viewBox="0 0 24 24" aria-hidden="true">
									<path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"></path>
								</svg>
								<p class="noselect" style="font-size: 20px!important;">تماس صوتی تصویری رایگان</p>
								<div class="noselect" style="font-weight: bold;">پاسخگویی به سوالات، انتقادات، پیشنهادات قبل و پس از خرید
								</div>
							</div>

							<div class="imber-intro-box call_is_established" style="display: none">

								<div class="imber-intro-box-header">
									<div class="h_3 noselect" style="background: red; font-weight: bold !important; border-radius: 5px; padding: 0 3px; color: #fff;">
										<span id="red_blinking_dot" style="margin-left: 0;"></span>
										<span class="call_duration_timer" style="font-family: Arial;">00:00</span>
										<span style="padding: 0 5px 0 5px; border-right: 1px solid #fff;">LIVE</span>
									</div>
								</div>

								<div class="imber-intro-box-rooms">
									<div class="imber-intro-box-start-room animate__animated animate__pulse" style="padding: 0px 8px 12px !important;">
										<div class="sc-kEjbxe jbJDWL">

											<div class="call-button-BAD" style="overflow: unset;">
												<div class="video_call_is_established" style="position: relative; top: 0; left: 0; width: 100%;">
													<video id="remote_video" autoplay playsinline controls
														   style="max-width: 650px; width: 100%; border-radius: 10px; box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;"></video>

													<div style="position: absolute; top: 5px; left: 5px; width: 25%;">
														<video id="self_video" autoplay muted playsinline
															   style="max-width: 650px; width: 100%; border-radius: 5px; border: 1px solid #aaa;"></video>
													</div>
												</div>

												<div class="voice_call_is_established" style="text-align: center">
													<img src="<?php echo URL; ?>chat/ui3/images/incoming_call_small.gif" style="width: 100px; max-width: 250px; display: none;"/>
													<video src="<?php echo URL; ?>chat/ui3/images/call_center_1.mp4" autoplay playsinline loop
			no											   style="width: 100%; max-width: 250px; display: inline-block;"/>
												</div>

												<div id="button_hangup" class="button_red button_radius">
													<span class="button_label" style="display: none">خاتمه ی تماس</span>
													<i class="fa fa-phone" style="margin-right: 5px; font-size: 26px; line-height: 40px; transform: rotate(135deg);"></i>
												</div>


											</div>

										</div>
									</div>
								</div>

							</div>

							<div class="imber-intro-box" style="display: none">
								<div class="imber-intro-box-header"><h3 class="noselect">برای ما پیامی بفرستید!</h3>
								</div>
								<div class="imber-intro-box-rooms">
									<div class="imber-intro-box-start-room animate__animated animate__pulse" style="padding: 0px 8px 12px !important;">
										<div class="sc-kEjbxe jbJDWL">
											<div class="sc-iqHYGH hSaKRS">
												<div class="sc-bqyKva ehfErK">
													<div class="sc-bdfBwQ cIKpxU">
														<div class="sc-gsTCUz cmPyTu image-0" size="30">
														</div>
														<div class="sc-gsTCUz jRIaGw image-1" size="30">
														</div>
														<div class="sc-gsTCUz fuaZcp image-2" size="30">
														</div>
													</div>
												</div>
												<div class="sc-crrsfI iDhzRL"><p>دپارتمان محصول 👋</p>
													<p>ثبت پیشنهاد محصول جدید ، بروزرسانی محصولات قبلی و...</p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="imber-intro-extra-boxes status_idle">
								<div class="imber-social-networks-box">

									<div class="imber-social-networks-box-header" id="dial_box">
										<div class="h_5" style="color: #7a7a7a !important; margin: 15px !important;">همین الان با ما تصویری رایگان بگیرید</div>
										<p style="display: none;">شماره موبایل تان را وارد نمایید</p>

										<div id="status_idle_image" style="text-align: center">
											<img src="<?php echo URL; ?>chat/ui3/images/video_call_small.gif" style="width: 100%; max-width: 250px; display: inline-block;"/>
										</div>

										<form name="user_info" id="user_info" style="display: none;">
											<input value="" type="text" name="mobile" id="mobile_input" autocomplete="off" maxlength="11"
												   onkeypress="return isNumberKey(event)" placeholder="شماره موبایل">
										</form>

										<div class="button_orange button_radius call_buttons button_voice_call" data-extension="1500"
											 style="/*background-color: #efa319;  */display: flex; justify-content: center; align-items: center;">
											<span class="button_label">واحد فروش</span>
											<i class="fa fa-phone" style="    margin-right: 5px; font-size: 18px; line-height: 40px;"></i>
										</div>

										<div class="button_green button_radius call_buttons button_voice_call" data-extension="1501"
											 style="display: flex; justify-content: center; align-items: center;">
											<span class="button_label">واحد پشتیبانی</span>
											<i class="fa fa-phone" style="    margin-right: 5px; font-size: 18px; line-height: 40px;"></i>
										</div>

										<div class="button_red button_radius call_buttons button_video_call" data-extension="1502"
											 style="/*background-color: #de3066; */display: flex; justify-content: center; align-items: center;">
											<span class="button_label">تماس صوتی تصویری</span>
											<i class="fa fa-video-camera" style="margin-right: 5px; font-size: 18px; line-height: 40px;"></i>
										</div>
										
                                        <div class="button_blue button_radius call_buttons"
											 style="display: flex; justify-content: center; align-items: center;">
											<span class="button_label"><a href="https://epass.devdep.ir/home/chat" target="_new" style="color:#fff;border:0px;">چت بات</a></span>
											<i class="fa fa-robots" style="margin-right: 5px; font-size: 18px; line-height: 40px;"></i>
										</div>
										
										<div class="status_in_progress_outgoing" style="text-align: center; display: none">
											<video src="<?php echo URL; ?>chat/ui3/images/call_center_8.mp4" autoplay playsinline loop
												   style="width: 100px; max-width: 250px; display: inline-block;"/>
										</div>

										<div class="button_red button_radius status_in_progress_outgoing" id="button_cancel_dialing" style="display: none;">
											<span class="button_label" style="display: none">انصراف و قطع تماس</span>
											<i class="fa fa-phone" style="margin-right: 5px; font-size: 26px; line-height: 40px; transform: rotate(135deg);"></i>

										</div>

									</div>

									<div class="imber-social-networks-box-content" style="display: none">
										<div id="there_is_no_online_user" style="display: none">در حال حاضر کارشناسان پاسخگو آنلاین نمی باشند.</div>

										<div class="imber-each-social-network">
											<span class="imber-social-network-name">Instagram</span>
											<a href="https://www.instagram.com/6234" target="_blank">
												<img src="ui3/images/insta.png" alt="instagram logo">
											</a>
										</div>
										<div class="imber-each-social-network">
											<span class="imber-social-network-name">Telegram</span>
											<a href="https://t.me/6234" target="_blank">
												<img src="ui3/images/telegram.png" alt="telegram logo">
											</a>
										</div>
										<div class="imber-each-social-network">
											<span class="imber-social-network-name">Aparat</span>
											<a href="https://www.aparat.com/6234" target="_blank">
												<img src="ui3/images/aparat.png" alt="aparat logo">
											</a>
										</div>
									</div>
								</div>
							</div>

							<div class="imber-intro-extra-boxes">
								<div class="imber-social-networks-box" style="border: none !important;">

									<div class="imber-social-networks-box-content">

										<div id="there_is_no_online_user" style="display: none">در حال حاضر کارشناسان پاسخگو آنلاین نمی باشند.</div>

										<div>گروه یکتای ایرانیان</div>

										<div class="imber-each-social-network">
											<span class="imber-social-network-name">Instagram</span>
											<a href="https://www.instagram.com/6234.ir" target="_blank">
												<img src="<?php echo URL; ?>chat/ui3/images/insta.png" alt="instagram logo">
											</a>
										</div>
										<div class="imber-each-social-network">
											<span class="imber-social-network-name">Telegram</span>
											<a href="https://t.me/bazarganise" target="_blank">
												<img src="<?php echo URL; ?>chat/ui3/images/telegram.png" alt="telegram logo">
											</a>
										</div>
										<div class="imber-each-social-network">
											<span class="imber-social-network-name">Aparat</span>
											<a href="https://www.aparat.com/yektanegargroup" target="_blank">
												<img src="<?php echo URL; ?>chat/ui3/images/aparat.png" alt="aparat logo">
											</a>
										</div>
									</div>


								</div>
							</div>

						</div>

						<div class="imber-header-for-rooms-container imber_hide">
							<div class="imber-rooms-header">
								<div class="imber-rooms-header">
									<div class="imber-rooms-header-content">
										<div>مکالمات شما
										</div>
									</div>
								</div>
							</div>
							<div class="imber-rooms-header-actions">
								<div class="imber-chat-header-action-close">
									<div class="imber-chat-header-action-close-content">
										<svg class="imber-svg-MuiSvgIcon-root" focusable="false" viewBox="0 0 24 24" aria-hidden="true">
											<path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"></path>
										</svg>
									</div>
								</div>
								<div class="imber-rooms-header-action-back">
									<div class="imber-rooms-header-action-back-content">
										<svg class="imber-svg-MuiSvgIcon-root" focusable="false" viewBox="0 0 24 24" aria-hidden="true">
											<path d="M11.67 3.87L9.9 2.1 0 12l9.9 9.9 1.77-1.77L3.54 12z"></path>
										</svg>
									</div>
								</div>
							</div>
						</div>

					</div>

					<div>
						<div class="imber-first-connect-status noselect animate__animated animate__fadeInUp  animate__fadeOutDown all_status_bars">
							<svg class="imber-svg-MuiSvgIcon-root" focusable="false" viewBox="0 0 24 24" aria-hidden="true">
								<path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"></path>
							</svg>
							در حال برقراری ارتباط مرورگر با سرور...
						</div>

						<div id="status_bar_warning" class="imber-disconnected-status noselect animate__animated animate__fadeInUp  animate__fadeOutDown all_status_bars">
							<svg class="imber-svg-MuiSvgIcon-root" focusable="false" viewBox="0 0 24 24" aria-hidden="true"><path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"></path></svg>
							<span id="status_bar_warning_message">در حال برقراری ارتباط با سرور...</span>
						</div>
					</div>

					<div id="status_bar_error" class="imber-disconnected-status noselect animate__animated animate__fadeInUp  animate__fadeOutDown all_status_bars"
						 style="background-color: red !important; font-weight: bold; color: #fff !important;">
						<svg class="imber-svg-MuiSvgIcon-root" focusable="false" viewBox="0 0 24 24" aria-hidden="true">
							<path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"></path>
						</svg>
						<span id="status_bar_error_message">
							خطا: به مرورگر اجازه ی دسترسی به دوربین و میکروفن را بدهید!
						</span>
					</div>

					<div id="status_bar_success" class="imber-connected-status noselect animate__animated animate__fadeInUp   animate__fadeOutDown all_status_bars">
						<svg class="imber-svg-MuiSvgIcon-root" focusable="false" viewBox="0 0 24 24" aria-hidden="true">
							<path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"></path>
						</svg>
						<span id="status_bar_error_success">
							ارتباط شما با موفقیت برقرار شد!
						</span>
					</div>
				</div>

			</div>
			


			<!--
			================================
			======   Config       ==========
			================================
			-->

			<script type="text/javascript">
				var SIPPHONE_CONFIG = {
					url: "https://6234group.com/webrtc",
				};
			</script>


			<!--
			=========================================
			======   Load assets           ==========
			=========================================
			-->

			<script src="<?php echo URL; ?>chat/js/libs/NoSleep.min.js"></script>
			<script src="<?php echo URL; ?>chat/js/libs/adapter.js"></script>
			<script src="<?php echo URL; ?>chat/js/jssip-3.10.1/jssip-3.10.1.min.js"></script>
			<script src="<?php echo URL; ?>chat/js/libs/crypto-js-v4.1.1.min.js"></script>

			<script src="<?php echo URL; ?>chat/js/sipphone.js?q=<?php echo time(); ?>"></script>
			<script src="<?php echo URL; ?>chat/js/ui3.js?q=<?php echo time(); ?>"></script>
	   	</footer>
		<script src="<?php echo URL; ?>public/theme/assets/js/jquery-1.9.1.min.js"></script> 
		<script src="<?php echo URL; ?>public/theme/assets/js/easyResponsiveTabs.js"></script>
		<script type="text/javascript">
			$(document).ready(function () {
			  $('#parentHorizontalTab').easyResponsiveTabs({
				type: 'default', //Types: default, vertical, accordion
				width: 'auto', //auto or any width like 600px
				fit: true, // 100% fit in a container
				tabidentify: 'hor_1', // The tab groups identifier
				activate: function (event) { // Callback function if tab is switched
				  var $tab = $(this);
				  var $info = $('#nested-tabInfo');
				  var $name = $('span', $info);
				  $name.text($tab.text());
				  $info.show();
				}
			  });
			});
		</script>
		<script src="<?php echo URL; ?>public/theme/assets/js/owl.carousel.js"></script>
	    <script>
			$(document).ready(function () {
			  $('.owl-one').owlCarousel({
				loop: true,
				margin: 0,
				nav: false,
				responsiveClass: true,
				autoplay: true,
				autoplayTimeout: 5000,
				autoplaySpeed: 1000,
				autoplayHoverPause: false,
				responsive: {
				  0: {
					items: 1,
					nav: false
				  },
				  480: {
					items: 1,
					nav: false
				  },
				  667: {
					items: 1,
					nav: true
				  },
				  1000: {
					items: 1,
					nav: true
				  }
				}
			  })
			})
		</script>
		<script>$(function () {$('.navbar-toggler').click(function () {$('body').toggleClass('noscroll');})});</script>
		<script src="<?php echo URL; ?>public/theme/assets/js/bootstrap.min.js"></script>
	</body>
</html>