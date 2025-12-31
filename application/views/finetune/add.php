					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">فاین تیون</h1>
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
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">شماره موبایل</label>
                                                    <input  type="text"
															class="form-control form-control-solid pr-2"
															onkeyup="justNumber(this);"
															maxlength="11"
															name="mobile"
															value="<?php if(isset($_POST['mobile'])) echo $_POST['mobile'];?>">
                                                </div>	
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">عنوان</label>
                                                    <input  type="text"
															class="form-control form-control-solid pr-2"
															name="title"
															value="<?php if(isset($_POST['title'])) echo $_POST['title'];?>">
                                                </div>	
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">کلید اشتراک گذاری</label>
                                                    <input  type="text"
															class="form-control form-control-solid pr-2"
															onkeyup="justNumberAlphabet(this);"
															name="shareKey"
															maxlength="256"
															value="<?php if(isset($_POST['shareKey'])){echo $_POST['shareKey'];}else{echo UUID();}?>">
                                                </div>	
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">قسمت</label>
													<select name="agent" class="form-select pr-2">
														<?php 
															$agent = array('avatar'=>'آواتار','chatbot'=>'چت بات');
															foreach($agent as $key=>$value)
															{
																?>
																	<option value="<?php echo $key; ?>" <?php if(isset($_POST['agent']) && $_POST['agent']== $key){echo 'selected';}?>><?php echo $value; ?></option>
																<?php																	
															}																
														?>
													</select>																		
												</div>	
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
													<label class="fs-5 m-2">وضعیت</label>
                                                    <select name="status" class="form-select pr-2">
															<?php 
																$status = array(1=>'فعال', 0=>'غیرفعال');
																foreach($status as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['status']) and $_POST['status'] == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
													<label class="fs-5 m-2">هزینه</label>
                                                    <select name="cost" class="form-select pr-2">
															<?php 
																$cost = array(0=>'کیف پول کاربر کسر شود', 1=>'کیف پول صاحب مدل کسر شود');
																foreach($cost as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['cost']) and $_POST['cost'] == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-12 mb-3">
                                                   <div class="form-row mt-2">
                                                        <div class="notice border-secondary border border-dashed p-6">
                                                            <div>
                                                                <input type="file" name="file">
                                                            </div>															
														</div>										
													</div>
													
                                                </div>
                                         	</div>
										</div>
                                        <div class="card-footer px-17">	
                                            <input type="hidden" name="token" value="<?php echo token();?>">
											<button class="btn btn-danger ml-2"
													type="submit"
													name="submit"
													value="submit">
                                                    <i class="fa fa-save"></i>
                                                        ذخیره
                                            </button>
											<a href="<?php echo URL; ?>client/finetune" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i>
												بازگشت
											</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>            