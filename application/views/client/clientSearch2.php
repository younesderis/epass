					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">جستجو</h1>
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
												<div class="col-md-12 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شماره موبایل <span class="text-danger">*</span></label>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="mobile"
														onkeyup="justNumber(this);"
														autocomplete="off"
														maxlength="11"
														autofocus																
														value="<?php echo (isset($_POST['mobile']))?safe($_POST['mobile']):'';?>">
												</div>
											</div>
											<div class="row mb-5">
												<div class="col-md-12 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شناسه کارت</label>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="cardId"
														onkeyup="justNumberAlphabet(this);"
														autocomplete="off"
														maxlength="11"
														autofocus																
														value="<?php echo (isset($_POST['cardId']))?safe($_POST['cardId']):'';?>">
												</div>
											</div>
										</div>											
										<div class="card-footer px-17">					
											<input type="hidden" name="token" value="<?php echo token();?>">
											<button type="submit" name="submit" value="search" class="btn btn-danger">
												<span class="indicator-label"><i class="fa fa-search"></i> جستجو</span>
											</button>											
										</div>			
									</form>
								</div>
							</div>
						</div>
					</div>