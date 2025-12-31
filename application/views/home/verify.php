				<div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">
					
					<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
							<a href="<?php echo URL;?>" class="mb-12" title="<?php echo Auth::setting('title'); ?>"><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="h-80px"></a>
					<?php }	?>
					
					<div class="w-lg-500px bg-body rounded shadow-sm p-10 p-lg-15 mx-auto">
						<form class="form w-100" method="post">
							<div class="text-center mb-10">
								<h1 class="text-dark mb-3">تایید شماره موبایل</h1>
								<div class="text-right my-10"><?php echo $this->renderFeedbackMessages(); ?></div>							
							</div>
							<div class="fv-row mb-10">
								<label class="form-label fs-6 fw-bolder text-dark">کد تایید</label>								
								<input type="text" 
										   name="verify" 
										   id="verify" 
										   class="form-control form-control-lg form-control-solid" 
										   onkeyup="justNumber(this);" 
										   maxlength="5" 
										   autocomplete="off"
										   autofocus>
							</div>					
							
							<div class="text-center">
								<button type="submit" name="submit"	value="verify" class="btn btn-lg btn-danger w-100 mb-5">
									<span class="indicator-label">تایید کد</span>
								</button>
								<a  href="<?php echo (isset($_GET['url']) and !empty($_GET['url']))?URL.$_GET['url']:'javascript::;';?>" class="btn btn-color-gray-400 btn-active-color-danger p-0 fw-bolder">دریافت مجدد کد تایید</a>
							</div>
						</form>
					</div>
				</div>