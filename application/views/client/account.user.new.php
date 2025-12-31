                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">حساب کاربری</h1>
									<span class="h-20px border-gray-300 border-start mx-4"></span>
									<ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">										
										<li class="breadcrumb-item">کاربران</li>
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
                                            <div class="row mb-5">      
                                                <div class="col-md-6 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">نام و نام خانوادگی</label>
                                                    <input  type="text" 
															class="form-control form-control-solid pr-2"
															name="fullname"
															autofocus
															value="<?php echo (isset($_POST['fullname']))?safe($_POST['fullname']):'';?>">
                                                </div> 																							
                                                <div class="col-md-6 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">شماره موبایل</label>
                                                    <input  type="text"
															class="form-control form-control-solid pr-2"
															onkeyup="justNumber(this);"
															maxlength="11"
															name="mobile"
															value="<?php echo (isset($_POST['mobile']))?safe($_POST['mobile']):'';?>">
                                                </div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-3">
													<label  class="fs-5 m-2">نوع حساب کاربری</label>                                                   
													<select name="type" class="form-select pr-2" readonly>
															<?php 
																$type = array('user'=>'کاربران');
																foreach($type as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['type']) && $_POST['type']== $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-3">
													<label  class="fs-5 m-2">وضعیت</label>                                                   
													<select name="status" class="form-select pr-2">
															<?php 
																$status = array(1=>'فعال', 0=>'غیرفعال');
																foreach($status as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['status']) && $_POST['status']== $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>													
												</div>											
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">رمز عبور</label>
                                                    <input 	type="password"
															name="password"
															class="form-control form-control-solid pr-2"
															onkeyup="digit(this);"
															value="<?php echo (isset($_POST['password']))?safe($_POST['password']):'';?>"
															autocomplete="off">
                                                </div>
                                                <div class="col-md-6 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">تکرار رمز عبور</label>
                                                    <input 	type="password"
															name="rePassword"
															class="form-control form-control-solid pr-2"
															onkeyup="digit(this);"
															value="<?php echo (isset($_POST['rePassword']))?safe($_POST['rePassword']):'';?>"
															autocomplete="off">
                                                </div>	
                                            </div>
										</div>
										<div class="card-footer px-17">	
                                            <div class="form-row">
                                                <input type="hidden" name="token" value="<?php echo token();?>">
												<button class="btn btn-danger ml-2"
														type="submit"
														name="submit"
														value="submit">
                                                       <i class="fa fa-save"></i>
                                                    ذخیره
                                                </button>
                                                <a href="<?php echo URL; ?>client/account/user"  class="btn btn-danger"><i class="fa fa-arrow-right"></i> بازگشت</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>           
                    