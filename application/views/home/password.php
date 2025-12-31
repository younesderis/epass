                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">تغییر رمز عبور</h1>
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
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fs-6 fw-bolder text-dark">رمز عبور قدیم</label>
                                                    <input 	type="password" 
															name="oldPassword"
															class="form-control form-control-solid pr-2"
															value="<?php if(isset($_POST['oldPassword'])) echo $_POST['oldPassword'];?>"
															onkeyup="digit(this);"
															autofocus
															autocomplete="off" >
												</div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fs-6 fw-bolder text-dark">رمز عبور جدید</label>
                                                    <input 	type="password"
															name="newPassword"
															class="form-control form-control-solid pr-2"                                                               
															onkeyup="digit(this);"
															autocomplete="off">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                   <label class="form-label fs-6 fw-bolder text-dark">تکرار رمز عبور جدید</label>
                                                   <input 	type="password"
															name="reNewPassword"
															class="form-control form-control-solid pr-2"                                                               
															onkeyup="digit(this);"
															autocomplete="off">
                                                </div>
                                            </div>
										</div>
										<div class="card-footer px-17">	
                                            <input type="hidden" name="token" value="<?php echo token();?>">
											<button type="submit" name="submit" value="password" class="btn btn-danger ml-2">
												<i class="fa fa-lock"></i> تغییر رمز عبور
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>               
                    