					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">مسابقه</h1>
									<span class="h-20px border-gray-300 border-start mx-4"></span>
									<ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">										
										<li class="breadcrumb-item">دفعات مراجعه</li>
										<li class="breadcrumb-item"><span class="bullet bg-gray-300 w-5px h-2px"></span></li>
										<li class="breadcrumb-item"><?php echo Auth::trying($this->row->id);?></li>
									</ul>
								</div>
							</div>
						</div>
						<div class="post d-flex flex-column-fluid">
							<div class="container-xxl">								
								<div class="card">
									<form class="form mb-5" method="post" enctype="multipart/form-data">
										<div class="card-body px-lg-17">										
											<?php echo $this->renderFeedbackMessages(); ?>
											<?php if(!empty($this->row->pic1) and file_exists("upload/{$this->row->pic1}")){?>
												<div class="row mb-5">                                          
													<div class="col-12 mb-5 text-center">
														<img src="<?php echo URL."upload/{$this->row->pic1}"?>" class="rounded-circle border border-dark" width="150px" height="150px">
													</div>	
												</div>	
											<?php }	?>
											<div class="row mb-5">
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شناسه کارت</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->card_id))?$this->row->card_id:'';?>"
															disabled >
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->first_name))?$this->row->first_name:'';?>"
															disabled >
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام خانوادگی</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->last_name))?$this->row->last_name:'';?>"
															disabled >
                                                </div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">کد ملی</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->national_code))?$this->row->national_code:'';?>"
															disabled >
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شماره موبایل</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->mobile))?$this->row->mobile:'';?>"
															disabled >
												</div>
												<?php $visitorType = Auth::var('visitorType');?>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">بازدید کننده</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($visitorType[$this->row->visitor_type]))?$visitorType[$this->row->visitor_type]:'';?>"
															disabled >
                                                </div>												
											</div>
											<div class="row mb-5">
												<div class="col-md-12">
													<div class="notice border-secondary border border-dashed p-6">
														<div class="text-center">
															<div class="timer">
																<div class="time">
																  <span id="minute">00</span>:<span id="second">00</span>
																</div>
																<svg width="300" height="300">
																  <circle id="circle1" cx="150" cy="150" r="100"></circle>
																  <circle id="circle2" cx="150" cy="150" r="100"></circle>
																</svg>
															</div>
															<button class="btn btn-white mb-2" id="button">START</button>
															<button class="btn btn-white mb-2" id="reset">RESET</button>													
														</div>														
													</div>
												</div>
											</div>
											<div class="row mb-5">
												<div class="col-md-12">
													<div class="notice border-secondary border border-dashed p-6">
														<div class="col-md-12 text-center">
															<div class="position-relative " data-kt-dialer="true" data-kt-dialer-min="-<?php echo (!empty(Auth::_get_('score')))?Auth::_get_('score'):0; ?>" data-kt-dialer-max="<?php echo (!empty(Auth::_get_('score')))?Auth::_get_('score'):0; ?>" data-kt-dialer-step="1" >
																<button type="button" class="btn btn-icon btn-active-color-gray-700 position-absolute translate-middle-y top-50 start-0" data-kt-dialer-control="decrease">
																	<span class="svg-icon svg-icon-1">
																		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
																			<rect opacity="0.3" x="2" y="2" width="20" height="20" rx="5" fill="currentColor"></rect>
																			<rect x="6.0104" y="10.9247" width="12" height="2" rx="1" fill="currentColor"></rect>
																		</svg>
																	</span>
																</button>
																<input type="text" class="form-control form-control-solid border-0 ps-12 text-center h1 p-5" style="font-size:60px" data-kt-dialer-control="input" name="score" value="<?php echo (!empty(Auth::_get_('score')))?Auth::_get_('score'):0; ?>" type="number" onkeyup="justNumber(this);">
																<button type="button" class="btn btn-icon btn-active-color-gray-700 position-absolute translate-middle-y top-50 end-0" data-kt-dialer-control="increase">
																	<span class="svg-icon svg-icon-1">
																		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
																			<rect opacity="0.3" x="2" y="2" width="20" height="20" rx="5" fill="currentColor"></rect>
																			<rect x="10.8891" y="17.8033" width="12" height="2" rx="1" transform="rotate(-90 10.8891 17.8033)" fill="currentColor"></rect>
																			<rect x="6.01041" y="10.9247" width="12" height="2" rx="1" fill="currentColor"></rect>
																		</svg>
																	</span>
																</button>
															</div>												
														</div>
														<div class="col-md-12 text-center">
															<span style="font-size:100px"><?php echo Auth::score($this->row->id);?></span>
														</div>
													</div>
												</div>
											</div>
										</div>				
																				
										<div class="card-footer px-17">					
											<input type="hidden" name="token" value="<?php echo token();?>">
											<input type="hidden" name="id" value="<?php echo $this->row->id;?>">
											<input type="hidden" name="record" id="record" value="0">
											<button type="submit" name="submit" value="submit" class="btn btn-danger">
												<span class="indicator-label"><i class="fa fa-save"></i> ذخیره</span>
											</button>
											<a href="<?php echo URL; ?>client/game" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i> بازگشت
											</a>
										</div>			
									</form>
								</div>
							</div>
						</div>
					</div>
                    
                    
                    <script>
						const circle = document.getElementById('circle2');
						const button = document.getElementById('button');
						const reset = document.getElementById('reset')
						const length = circle.getTotalLength();
						const minute = document.getElementById('minute');
						const second = document.getElementById('second');
						const record = document.getElementById('record');
														
						circle.style.strokeDasharray = length;
						circle.style.strokeDashoffset = length;

						let count = 0;
						let timer;
						let isPlaying = false;

						button.addEventListener('click', 
							function(event) {
							    event.preventDefault()
								isPlaying = !isPlaying;
								if(isPlaying){
									startTimer();
								}else{
									stopTimer();
								}
							}
						);

						reset.addEventListener('click',  
							function(event) {
								event.preventDefault()
								resetTimer()
							}
						);

						function startTimer(){
						    button.textContent = "STOP";
							timer = setInterval(function(){
								count++;
								minute.textContent = (Math.floor(count / 60) < 10 ? '0' : '') + Math.floor(count / 60) ;
								second.textContent = (count % 60 < 10 ? '0' : '') + count % 60 ;
								circle.style.strokeDashoffset = length - (count / 60) * length;
								record.value = count;
							},1000)
						}
														  
						function stopTimer(){
							console.log('stopTimer');
							clearInterval(timer);
							button.textContent = "START";
							record.value = count;
						}

						function resetTimer(){
							stopTimer();
							count = 0;
							record.value = count;
							minute.textContent = '00';
							second.textContent = '00'
							circle.style.strokeDashoffset = length;
							isPlaying = false;
						}
					</script>