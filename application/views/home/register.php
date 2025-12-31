					<div class="d-flex flex-center flex-column flex-column-fluid p-5 pb-lg-20">
						<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
								<a href="<?php echo URL;?>" class="mb-12" title="<?php echo Auth::setting('title'); ?>"><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="h-80px"></a>
						<?php }	?>
						<div class="w-lg-800px bg-body rounded p-5 p-lg-15 mx-auto">						
							<form method="post" enctype="multipart/form-data" class="form w-100">
								<div class="text-center mb-10">
									<h1 class="text-dark mb-3">ثبت نام رویداد</h1>
									<div class="text-gray-400 fw-bold fs-4"><?php echo $this->row->title;?></div>
									<div class="text-right my-10"><?php echo $this->renderFeedbackMessages(); ?></div>							
								</div>
								<div class="row p-6">											
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">نام <span class="text-danger">*</span></label>
										<input  type="text" 
												class="form-control form-control-solid"										
												name="firstName"
												autocomplete="off"
												value="<?php echo (isset($_POST['firstName']))?safe($_POST['firstName']):'';?>">                                                   													
									</div>
									
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">نام خانوادگی <span class="text-danger">*</span></label>
										<input  type="text" 
												class="form-control form-control-solid"
												name="lastName"
												autocomplete="off"
												value="<?php echo (isset($_POST['lastName']))?safe($_POST['lastName']):'';?>">
									</div>
									
									<?php if(!empty($this->row->fields) and strpos($this->row->fields,'nationalCode') !== false){?>
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">کد ملی <?php echo (!empty($this->row->params) and strpos($this->row->params,'nationalCode') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<input  type="text" 
												class="form-control form-control-solid"
												name="nationalCode"
												onkeyup="justNumber(this);"
												onblur="justNumber(this);"
												maxlength="10"
												autocomplete="off"
												value="<?php echo (isset($_POST['nationalCode']))?safe($_POST['nationalCode']):'';?>">
									</div>									
									<?php } ?>
									
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">شماره موبایل <span class="text-danger">*</span></label>
										<input  type="text" 
												class="form-control form-control-solid"
												name="mobile"
												onkeyup="justNumber(this);"
												onblur="justNumber(this);"
												maxlength="11"
												autocomplete="off"											
												value="<?php echo (isset($_POST['mobile']))?safe($_POST['mobile']):'';?>">                               													
									</div>
									
									<?php if(!empty($this->row->fields) and strpos($this->row->fields,'companyName') !== false){?>
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">شرکت <?php echo (!empty($this->row->params) and strpos($this->row->params,'companyName') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<input  type="text" 
												class="form-control form-control-solid"
												name="companyName"												
												maxlength="64"
												autocomplete="off"
												value="<?php echo (isset($_POST['companyName']))?safe($_POST['companyName']):'';?>">
									</div>
									<?php } ?>
									
									<?php if(!empty($this->row->fields) and strpos($this->row->fields,'province') !== false){?>
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">استان <?php echo (!empty($this->row->params) and strpos($this->row->params,'province') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<select name="province" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['province']) && empty($_POST['province'])){echo 'selected';}?>></option>
											<?php 
												$province = Auth::variables(0,'province',1);
												if(!empty($province))
												{
													foreach($province as $row)
													{
														?>
															<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['province']) && $_POST['province']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
														<?php																	
													}
												}																	
											?>
										</select>
									</div>
									<?php } ?>
									
									<?php if(!empty($this->row->fields) and strpos($this->row->fields,'city') !== false){?>
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">شهر <?php echo (!empty($this->row->params) and strpos($this->row->params,'city') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<select name="city" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['city']) && empty($_POST['city'])){echo 'selected';}?>></option>
											<?php 
												if(!empty($_POST['province']))
												{
													$city = Auth::variables($_POST['province'],'city',1);
													if(!empty($city))
													{
														foreach($city as $row)
														{
															?>
																<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['city']) && $_POST['city']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
															<?php																	
														}
													}	
												}																
											?>
										</select>
										<script>$(document).ready(function(){
										$('select[name="province"]').change(function(){$.ajax({type:"get",data:{province:$(this).val()},url:"<?php echo URL; ?>cronjob/city",success:function(data){$('select[name="city"]').html(data);}});});});</script>										
									</div>
									<?php } ?>
									
									<?php if(!empty($this->row->fields) and strpos($this->row->fields,'job') !== false){?>
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">شغل / سمت <?php echo (!empty($this->row->params) and strpos($this->row->params,'job') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<select name="job" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['job']) && empty($_POST['job'])){echo 'selected';}?>></option>
											<?php 
												$job = Auth::variables(0,'job',1);
												if(!empty($job))
												{
													foreach($job as $row)
													{
														?>
															<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['job']) && $_POST['job']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
														<?php																	
													}
												}																																
											?>
										</select>													
									</div>
									<?php } ?>
									
									<?php if(!empty($this->row->fields) and strpos($this->row->fields,'gender') !== false){?>
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">جنسیت <?php echo (!empty($this->row->params) and strpos($this->row->params,'gender') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<select name="gender" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['gender']) && empty($_POST['gender'])){echo 'selected';}?>></option>
											<?php 
												$gender = Auth::variables(0,'gender',1);
												if(!empty($gender))
												{
													foreach($gender as $row)
													{
														?>
															<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['gender']) && $_POST['gender']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
														<?php																	
													}
												}																																
											?>
										</select>													
									</div>
									<?php } ?>
									
								</div>	
								
								<?php if(!empty($this->row->fields) and strpos($this->row->fields,'image') !== false){?>
								<div class="row p-6 mb-3">
							    	<div class="form-row-title">
										<label class="form-label fs-6 fw-bolder text-dark d-block">تصویر شما <?php echo (!empty($this->row->params) and strpos($this->row->params,'image') !== false)?'<span class="text-danger">*</span>':''; ?></label>
										<label class="form-label fs-6 text-dark d-block">مخاطب محترم لطفا عکس از چهره خود بدون کلاه و عینک و کاملا از روبرو و واضح گرفته شود.</label>
										<label class="form-label fs-6 text-dark d-block">لطفا عکس بروز باشد و عکس قدیمی بارگزاری نگردد.</label>
										<label class="form-label fs-6 text-dark d-block">پسوند های مجاز: jpg, jpeg, png</label>
										<label class="form-label fs-6 text-dark d-block">حجم مجاز: 2 مگابایت</label>
									</div>
									<div class="col-md-6 col-12 mb-2">
										<div class="form-row mt-2">
											<div>
												<input name="file" type="file">
												
											</div>										
										</div>													
									</div>
									<div class="col-md-6 col-12 mb-2">
										<div class="form-row mt-2">
											<div class="custom-file">
												<button id="start-camera" class="btn btn-danger"><i class="mdi mdi-camera"></i> روشن کردن دوربین</button>
												<button id="click-photo" class="btn btn-danger" style="display:none;"><i class="mdi mdi-camera"></i> از خود عکس بگیرید</button>
											</div>
										</div>	
									</div>	
									<div class="col-md-6 col-sm-6 mb-2">
										<div class="form-row mt-2" align="center">
											<?php echo (isset($_POST['webcam']) and !empty($_POST['webcam']))?'<img id="preview" src="'.$_POST['webcam'].'" style="max-width:100%;max-height:100%;" />':'';?>
											<canvas id="canvas" width="185px" height="250px" style="display:none;max-width:100%;"></canvas>
											<textarea name="webcam" id="dataurl" style="display:none;"><?php echo (isset($_POST['webcam']) and !empty($_POST['webcam']))?$_POST['webcam']:'';?></textarea>														
										</div>																			
									</div>
									<div class="col-md-6 col-sm-6 mb-2">
										<div class="form-row mt-2">
											<video id="video" width="100%" height="250px" autoplay="" style="display:none;">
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
											canvas.getContext('2d').drawImage(video, 0, 0, (canvas.width/canvas.height)*300, canvas.height);
											let image_data_url = canvas.toDataURL('image/png');															
											dataurl.innerText = image_data_url;
											canvas.style.display = 'block';	
										});
									</script>	
								</div>
								<?php } ?>
								
								<div class="row p-6 my-3">
									<?php if(!empty($this->row->price)){?>
									<div class="dt-sl">
										<div class="form-row mt-3">
											<div class="form-check form-check-custom form-check-solid mt-2">
												<input type="checkbox"  name="accept" value="ok" class="form-check-input" id="accept" <?php echo (isset($_POST['accept']))?'checked':''; ?>>
												<label class="form-check-label" for="accept"> مبلغ <strong><?php echo numberFormat($this->row->price)."تومان"?></strong> را هم اکنون پرداخت میکنم.</label>
											</div>
										</div> 
									</div> 
									<?php } ?>
									<div class="dt-sl">
										<div class="form-row mt-3">
											<div class="form-check form-check-custom form-check-solid mt-2">
												<input type="checkbox"  name="rule" value="ok" class="form-check-input"id="rule" <?php echo (isset($_POST['rule']))?'checked':''; ?>>
												<label class="form-check-label" for="rule">قوانین و مقررات و شرایط ثبت نام را مطالعه کرده و پذیرفتم.</label>
											</div>
										</div> 
									</div>
								</div>
								<div class="dt-sl py-5">
									<div class="form-row mt-5 px-3">
										<input type="hidden" name="token" value="<?php echo token();?>">
										<button class="btn btn-danger mb-3"
												type="submit"
												name="submit"
												value="submit">
												<i class="fa fa-plus"></i>
												ثبت نام در رویداد
										</button>
										<a href="<?php echo URL; ?>" class="btn btn-danger mb-3">
												<i class="fa fa-home"></i>
												بازگشت به سایت
										</a>
									</div>
								 </div>								
							</form>						
						</div>
					</div>