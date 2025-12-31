				<div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">
					<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
							<a href="<?php echo URL;?>" class="mb-12" title="<?php echo Auth::setting('title'); ?>"><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="h-80px"></a>
					<?php }	?>
					<div class="w-lg-500px bg-body rounded shadow-sm p-10 p-lg-15 mx-auto">
						<form class="form w-100" method="post">
							<div class="text-center mb-10">
								<h1 class="text-dark mb-3">ورود به حساب کاربری</h1>
								<div class="text-right my-10"><?php echo $this->renderFeedbackMessages(); ?></div>							
							</div>
							<div class="fv-row mb-10">
								<label class="form-label fs-6 fw-bolder text-dark">شماره موبایل</label>								
								<input	type="text"
									name="mobile"
									class="form-control form-control-lg form-control-solid"
									onkeyup="justNumber(this);"
									maxlength="11"
									autofocus
									autocomplete="off"
									value="<?php echo (isset($_POST['mobile']))?safe($_POST['mobile']):'';?>">
							</div>
							<div class="fv-row mb-10">
								<label class="form-label fs-6 fw-bolder text-dark">رمز عبور</label>	
								<div style="position:relative;">
									<input 	type="password"
										name="password"
										id="password"
										class="form-control form-control-lg form-control-solid"								
										onkeyup="digit(this);"
										value="<?php echo (isset($_POST['password']))?safe($_POST['password']):'';?>">
									<i class="fa fa-eye fa-2x" style="position:absolute;left:0;margin:-35px 0 0 5px;cursor:pointer"  onclick="password();"></i>
								</div>	
								<script>function password(){var x = document.getElementById("password");if(x.type === "password"){x.type = "text";}else{x.type = "password";}}</script>
							</div>
							<div class="fv-row mb-10 fv-plugins-icon-container">
								<div class="d-flex flex-stack mb-2">
									<label class="form-label fw-bolder text-dark fs-6 mb-0">کد امنیتی</label>
									<img src="<?php echo URL;?>captcha/get" />
								</div>
								<input 	type="text"
										name="captcha"
										class="form-control form-control-lg form-control-solid"
										maxlength="5"								
										autofocus
										autocomplete="off"
										onkeyup="justNumberAlphabet(this);">								
							</div>
							<div class="text-center">
								<button type="submit" name="submit"	value="login" class="btn btn-lg btn-danger w-100 mb-5">
									<span class="indicator-label">وارد شوید</span>
								</button>
							</div>
						</form>
						<a href="<?php echo URL;?>home/account" class="text-muted py-2 d-block">ایجاد حساب کاربری</a>
						<a href="<?php echo URL;?>home/forget" class="text-muted py-2 d-block">فراموشی رمز عبور</a>
					</div>
				</div>