					<!--begin::Content-->
					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<!--begin::Toolbar-->
						<div class="toolbar" id="kt_toolbar">
							<!--begin::Container-->
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<!--begin::Page title-->
								<div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<!--begin::Title-->
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">داشبورد
									<!--begin::Separator-->
									<span class="h-20px border-1 border-gray-200 border-start ms-3 mx-2 me-1"></span>
									<!--end::Separator-->
									</h1>
									<!--end::Title-->
								</div>
								<!--end::Page title-->								
							</div>
							<!--end::Container-->
						</div>
						<!--end::Toolbar-->
						<!--begin::Post-->
						<div class="post d-flex flex-column-fluid" id="kt_post">
							<!--begin::Container-->
							<div id="kt_content_container" class="container-xxl">
								<!--begin::Row-->
								<div class="row gy-5 gy-xl-8 mb-5">									
									<!--begin::Col-->
									<div class="col-xl-4">
										<!--begin::List Widget 2-->
										<div class="card card-xl-stretch mb-xl-8">
											<!--begin::Header-->
											<div class="card-header border-0">
												<h3 class="card-title fw-bolder text-dark">ثبت نام جدید</h3>
											</div>
											<!--end::Header-->
											<!--begin::Body-->
											<div class="card-body pt-2">
												<!--begin::Item-->
												<?php 
													if(!empty($this->visitors))
													{
														foreach($this->visitors as $visitor)
														{
														?>
															<div class="d-flex align-items-center mb-7">
																<!--begin::Avatar-->
																<div class="symbol symbol-50px me-5">
																	<?php 
																		$avatar = Auth::avatar($visitor->mobile);
																		if(!empty($avatar->pic1) and file_exists("upload/{$avatar->pic1}"))
																		{
																			?>														
																				<img src="<?php echo URL."upload/{$avatar->pic1}"?>">
																			<?php 
																		} else {
																		?>
																		<span class="fa fa-user fa-3x"></span>																			
																	<?php } ?>
																</div>
																<!--end::Avatar-->
																<!--begin::Text-->
																<div class="flex-grow-1">
																	<a href="#" class="text-dark fw-bolder text-hover-primary fs-6"><?php echo "{$visitor->first_name} {$visitor->last_name}"; ?></a>
																	<span class="text-muted d-block fw-bold"><?php echo Auth::event($visitor->eventId);?></span>
																	<span class="text-muted fw-bold d-block"><?php echo time2str($visitor->timestamp);?></span>
																</div>
																<!--end::Text-->
															</div>
															<!--end::Item-->			
														<?php
														}
													}
												?>											
											</div>
											<!--end::Body-->
										</div>
										<!--end::List Widget 2-->
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-xl-4">
										<!--begin::List Widget 6-->
										<div class="card card-xl-stretch mb-xl-8">
											<!--begin::Header-->
											<div class="card-header border-0">
												<h3 class="card-title fw-bolder text-dark">پشتیبانی</h3>
											</div>
											<!--end::Header-->
											<!--begin::Body-->
											<div class="card-body pt-0">
												<?php 
													if(!empty($this->tickets))
													{
														$color = array(0=>'warning', 1=>'success', 2=>'danger');
														foreach($this->tickets as $ticket)
														{
														?>
															<!--begin::Item-->
															<div class="d-flex align-items-center bg-light-<?php echo $color[$ticket->status]; ?> rounded p-5 mb-7">
																<!--begin::Icon-->
																<span class="svg-icon svg-icon-<?php echo $color[$ticket->status]; ?> me-5">
																	<span class="svg-icon svg-icon-1">
																		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
																			<path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
																			<path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
																		</svg>
																	</span>
																	<!--end::Svg Icon-->
																</span>
																<!--end::Icon-->
																<!--begin::Title-->
																<div class="flex-grow-1 me-2">
																	<a href="<?php echo URL;?>client/ticket/view/<?php echo $ticket->uuid;?>" class="fw-bolder text-gray-800 text-hover-primary fs-6"><?php echo $ticket->fullname;?></a>
																	<span class="text-muted fw-bold d-block"><?php echo time2str($ticket->timestamp);?></span>
																</div>
																<!--end::Title-->
																<!--begin::Lable-->
																<span class="fw-bolder text-<?php echo $color[$ticket->status]; ?> py-1"><?php echo Auth::status($ticket->status,'ticket');?></span>
																<!--end::Lable-->
															</div>
															<!--end::Item-->
														<?php
														}
													}
												?>
											</div>
											<!--end::Body-->
										</div>
										<!--end::List Widget 6-->
									</div>
									<!--begin::Col-->
									<!--begin::Col-->
									<div class="col-xl-4">
										<!--begin::List Widget 5-->
										<div class="card card-xl-stretch mb-xl-8">
											<!--begin::Header-->
											<div class="card-header align-items-center border-0 mt-4">
												<h3 class="card-title align-items-start flex-column">
													<span class="fw-bolder mb-2 text-dark">آخرین ورود</span>
												</h3>
											</div>
											<!--end::Header-->
											<!--begin::Body-->
											<div class="card-body pt-5">
												<!--begin::Timeline-->
												<div class="timeline-label">
													<?php 
													if(!empty($this->logins))
													{
														$color = array('client'=>'danger','admin'=>'success','user'=>'primary');
														foreach($this->logins as $login)
														{
														?>
															<!--begin::Item-->
															<div class="timeline-item">
																<!--begin::Label-->
																<div class="timeline-label fw-bolder text-gray-800 fs-7"><?php  echo jdate('m/d',$login->user_last_login_timestamp).'<br>'.jdate('H:i',$login->user_last_login_timestamp);?></div>
																<!--end::Label-->
																<!--begin::Badge-->
																<div class="timeline-badge">
																	<i class="fa fa-genderless text-<?php echo $color[$login->user_type]; ?> fs-1"></i>
																</div>
																<!--end::Badge-->
																<!--begin::Text-->
																<div class="fw-mormal timeline-content text-<?php echo $color[$login->user_type]; ?> ps-3"><?php echo $login->user_fullname;?></div>
																<!--end::Text-->
															</div>
															<!--end::Item-->
														<?php
														}
													}
													?>
												</div>
												<!--end::Timeline-->
											</div>
											<!--end: Card Body-->
										</div>
										<!--end: List Widget 5-->
									</div>
									<!--end::Col-->
								</div>
								<div class="row gy-5 g-xl-8 mb-5">	
									<?php 
											$field = array('gender'=>'جنسیت','age'=>'سن','degree'=>'تحصیلات','fieldStudy'=>'رشته تحصیلی','favorite'=>'علاقمندی شما','reasonVisit'=>'دلیل مراجعه به ایونت','job'=>'شغل','partsVisit'=>'از کدام قسمت ها بازدید میکنید؟','friendship'=>'طریقه آشنایی با ایونت؟','province'=>'استان');
											foreach($field as $key=>$value)
											{
												$var = Auth::variables(0,$key);
												if(!empty($var))
												{
													$sql = "SELECT COUNT(*) as total FROM visitor WHERE $key >0";
													$param = array();
													$result = Auth::get($sql,$param);
													$total = (isset($result->total) and !empty($result->total))?$result->total:0;
													
													$col = 'col-xl-6';
													if(count($var)<=10){$col = 'col-xl-6';}
													else {$col = 'col-xl-12';}
													?>
														
													<div class="<?php echo $col;?> mb-xl-8">	
														<!--begin::Mixed Widget 7-->
														<div class="card card-xl-stretch">
															<!--begin::Body-->
															<div class="card-body p-0">
																<!--begin::Stats-->
																<div class="flex-grow-1 card-p pb-0">
																	<div class="d-flex flex-stack flex-wrap">
																		<div class="me-2">
																			<div class="fs-7 fw-bold"><?php echo $value;?></div>
																		</div>
																		<div class="fw-bolder fs-3 badge badge-danger"><?php echo $total;?></div>
																	</div>
																</div>
																<!--end::Stats-->
																<!--begin::Chart-->
																<div style="direction:ltr;text-align:left;" id="chart-<?php echo $key;?>" class="chart-<?php echo $key;?> card-rounded-bottom" data-kt-chart-color="primary" style="height: 150px"></div>
																<!--end::Chart-->
															</div>
															<!--end::Body-->
														</div>
													</div>
													<?php
												}
											}
										?>									
									<!--end::Col-->		
								</div>
								<!--end::Row-->	
							</div>
							<!--end::Container-->
						</div>
						<!--end::Post-->
					</div>
					<!--end::Content-->
