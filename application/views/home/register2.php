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
								
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">استان <span class="text-danger">*</span></label>
										<select name="province" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['province']) && empty($_POST['province'])){echo 'selected';}?>></option>
											<?php 
												$province = Auth::variables(0,'province');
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
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">شهر <span class="text-danger">*</span></label>
										<select name="city" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['city']) && empty($_POST['city'])){echo 'selected';}?>></option>
											<?php 
												if(!empty($_POST['province']))
												{
													$city = Auth::variables($_POST['province'],'city');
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
									<div class="fv-row mb-10">
										<label class="form-label fs-6 fw-bolder text-dark">شغل <span class="text-danger">*</span></label>
										<select name="job" class="form-select form-control form-control-solid pr-2">
											<option value="" <?php if(isset($_POST['job']) && empty($_POST['job'])){echo 'selected';}?>></option>
											<?php 
												$job = Auth::variables(0,'job');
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
								</div>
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