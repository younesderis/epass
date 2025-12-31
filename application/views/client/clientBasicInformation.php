 					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">اطلاعات اولیه</h1>
									<span class="h-20px border-gray-300 border-start mx-4"></span>
								</div>
							</div>
						</div>
						<div class="post d-flex flex-column-fluid">
							<div class="container-xxl">								
								<div class="card">
									
									<form class="form mb-5" method="post" enctype="multipart/form-data">
										<div class="card-body px-lg-17">										
											<?php echo $this->renderFeedbackMessages(); ?>
										
											<div class="row mb-5">                                          
												<div class="col-md-8 mb-5 text-center">
													<div class="alert d-flex flex-center flex-column py-5 px-10 px-lg-20">
														<?php if(!empty($this->row->pic1) and file_exists("upload/{$this->row->pic1}")){?><img src="<?php echo URL."upload/{$this->row->pic1}"?>" class="rounded-circle border border-dark" width="150px" height="150px"><?php } ?>
														<div class="text-center">											
															<div class="m-9 text-dark">
																<?php if(!empty($this->row)){?><h1 class="py-3">تاریخ ثبت نام: <strong><?php echo jdate('Y/m/d H:i',$this->row->timestamp); ?></strong></h1><?php } ?>
																<?php if(!empty($this->row->mobile)){?><h2 class="py-3">میزان اعتبار: <strong><?php echo numberFormat(Auth::credit($this->row->mobile));?></strong></h2><?php } ?>
																<?php if(!empty($this->status)){?><h2 class="py-3">وضعیت ثبت نام: <strong><?php echo $this->status;?></strong></h2><?php } ?>
															</div>										
														</div>																
													</div>													
												</div>	
												<div class="col-md-4 mb-5 text-center">
													<?php if(!empty($this->row)){?><div class="card-body p-lg-5"><div class="col-md-12 text-center"><div class="notice border-secondary border border-dashed p-3"><img src="<?php echo URL; ?>libraries/barcode.php?s=qrh&d=<?php echo $this->row->id;?>"><br/><?php echo $this->row->id;?></div></div></div><?php } ?>
												</div>	
											</div>	
											
											<div class="row mb-5">
												<div class="col-md-12 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شناسه کارت <span class="text-danger">*</span></label>
													<input 
														type="text"
														name="cardId"
														class="form-control form-control-solid"
														value="<?php echo (isset($_POST['cardId']))?safe($_POST['cardId']):'';?>"  >
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شماره موبایل <span class="text-danger">*</span></label>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="mobile"
														id="mobile"
														onkeyup="justNumber(this);"
														onblur="justNumber(this);"
														maxlength="11"
														autocomplete="off"
														autofocus
														value="<?php echo (isset($_POST['mobile']))?safe($_POST['mobile']):'';?>">
													<script>
														$(document).ready(function(){
															$("#mobile").keyup(function(){
																var val = $(this).val();
																var regex = /^\d{10,11}$/;
																if(val.match(regex)){
																	$.ajax({
																		type:"post",
																		data:{mobile:$('input[name="mobile"]').val(),func:'user'},
																		url:"<?php echo URL; ?>client/search",
																		dataType: "json",
																		success:function(data){
																			$('input[name="nationalCode"]').val(data.nationalCode);
																			$('input[name="firstName"]').val(data.firstName);
																			$('input[name="lastName"]').val(data.lastName);
																		}
																	});
																}
															});
														});
													</script>
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">کد ملی</label>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="nationalCode"
														onkeyup="justNumber(this);"
														onblur="justNumber(this);"
														maxlength="10"
														autocomplete="off"
														value="<?php echo (isset($_POST['nationalCode']))?safe($_POST['nationalCode']):'';?>">
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام <span class="text-danger">*</span></label>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="firstName"
														autocomplete="off"
														value="<?php echo (isset($_POST['firstName']))?safe($_POST['firstName']):'';?>">
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام خانوادگی <span class="text-danger">*</span></label>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="lastName"
														autocomplete="off"
														value="<?php echo (isset($_POST['lastName']))?safe($_POST['lastName']):'';?>">
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نوع بازدید کننده</label>
													<div class="notice border-secondary border border-dashed p-6">
														<div class="mb-5">
															<div class="form-check form-check-custom form-check-solid me-2">
																<input class="form-check-input" type="radio" value="general" name="visitor_type" <?php if(isset($_POST['visitor_type']) and $_POST['visitor_type']=='general'){echo 'checked';}elseif(!isset($_POST['visitor_type'])){echo 'checked';}?> />
																<label class="form-check-label" for="flexRadioChecked">عادی</label>
															</div>	
														</div>	
														<div class="mb-5">
															<div class="form-check form-check-custom form-check-solid me-2">
																<input class="form-check-input" type="radio" value="vip" name="visitor_type" <?php if(isset($_POST['visitor_type']) and $_POST['visitor_type']=='vip'){echo 'checked';}?> />
																<label class="form-check-label" for="flexRadioChecked">VIP</label>
															</div>	
														</div>
														<div class="mb-5">
															<div class="form-check form-check-custom form-check-solid me-2">
																<input class="form-check-input" type="radio" value="cip" name="visitor_type" <?php if(isset($_POST['visitor_type']) and $_POST['visitor_type']=='cip'){echo 'checked';}?> />
																<label class="form-check-label" for="flexRadioChecked">CIP</label>
															</div>	
														</div>
														<div class="mb-5">
															<div class="form-check form-check-custom form-check-solid me-2">
																<input class="form-check-input" type="radio" value="staff" name="visitor_type" <?php if(isset($_POST['visitor_type']) and $_POST['visitor_type']=='staff'){echo 'checked';}?> />
																<label class="form-check-label" for="flexRadioChecked">کارمند</label>
															</div>	
														</div>
														<div class="mb-5">
															<div class="form-check form-check-custom form-check-solid me-2">
																<input class="form-check-input" type="radio" value="agent" name="visitor_type" <?php if(isset($_POST['visitor_type']) and $_POST['visitor_type']=='agent'){echo 'checked';}?> />
																<label class="form-check-label" for="flexRadioChecked">عوامل</label>
															</div>	
														</div>
														<div class="mb-5">
															<div class="form-check form-check-custom form-check-solid me-2">
																<input class="form-check-input" type="radio" value="foreign" name="visitor_type" <?php if(isset($_POST['visitor_type']) and $_POST['visitor_type']=='foreign'){echo 'checked';}?> />
																<label class="form-check-label" for="flexRadioChecked">خارجی</label>
															</div>	
														</div>
													</div>
												</div>
											</div>
										</div>					
										<div class="card-body px-lg-17">	
											<div class="row">
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<div>
														<input name="file" type="file">
													</div>										
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<button id="start-camera" class="btn btn-danger"><i class="fa fa-camera"></i> روشن کردن دوربین</button>
													<button id="click-photo" class="btn btn-secondary" style="display:none;"><i class="fa fa-camera"></i> از خود عکس بگیرید</button>
												</div>	
											</div>
											<div class="row mb-5">
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<div class="form-row mt-2">
														<?php echo (isset($_POST['webcam']) and !empty($_POST['webcam']))?'<img id="preview" src="'.$_POST['webcam'].'" style="max-width:100%;max-height:100%;" />':'';?>
														<canvas id="canvas" width="350px" height="250px" style="display:none;max-width:100%;"></canvas>
														<textarea name="webcam" id="dataurl" style="display:none;"><?php echo (isset($_POST['webcam']) and !empty($_POST['webcam']))?$_POST['webcam']:'';?></textarea>														
													</div>																		
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container">
													<div class="form-row mt-2">
														<video id="video" width="100%" height="250px" autoplay="" style="display:none;">
													</div>																			
												</div>	
											</div>	
											<script>
												let camera_button = document.querySelector("#start-camera");
												let video = document.querySelector("#video");
												let click_button = document.querySelector("#click-photo");
												let canvas = document.querySelector("#canvas");
												let dataurl = document.querySelector("#dataurl");
																			
												camera_button.addEventListener('click', async function(e){
												e.preventDefault();	
												if(document.querySelector("#preview")){document.querySelector("#preview").remove();}														
												let stream = null;
												try{stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });}catch(error){alert(error.message);return;}
													video.srcObject = stream;
													video.style.display = 'block';
													camera_button.style.display = 'none';
													click_button.style.display = 'block';
												});
												click_button.addEventListener('click', function(e){
													e.preventDefault();	
													canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
													let image_data_url = canvas.toDataURL('image/png');															
													dataurl.innerText = image_data_url;
													canvas.style.display = 'block';	
												});
											</script>	
										</div>												
										<div class="card-footer px-17">					
											<input type="hidden" name="token" value="<?php echo token();?>">
											<button type="submit" name="submit" value="submit" class="btn btn-danger">
												<span class="indicator-label"><i class="fa fa-save"></i> ذخیره</span>
											</button>
											<a href="<?php echo URL; ?>client/basicInformation" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i> بازگشت
											</a>
										</div>			
									</form>
								</div>
							</div>
						</div>
					</div>