							<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
								<div class="toolbar" id="kt_toolbar">
									<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
										<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
											<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">تنظیمات</h1>
											<span class="h-20px border-gray-300 border-start mx-4"></span>
										</div>
									</div>
								</div>
								<div class="post d-flex flex-column-fluid">
									<div class="container-xxl">								
										<div class="card mb-5">
											<form class="form mb-5" method="post" enctype="multipart/form-data">
												<div class="card-body px-lg-17">										
													<?php echo $this->renderFeedbackMessages(); ?>
													<div class="row mb-5"> 
														<div class="card border mb-5">
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">عنوان سامانه</label>
																<input  type="text" 
																		class="form-control form-control-solid pr-2 reset"
																		name="title"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
															</div>
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">اعتبار هدیه تومان</label>
																	<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="credit"
																		onkeyup="format(this)"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['credit']))?numberFormat(safe($_POST['credit'])):0;?>">
															</div>														
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">مرچنت آی دی زرین پال</label>
																<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="zarinpal_merchant_id"																
																		autocomplete="off"
																		value="<?php echo (isset($_POST['zarinpal_merchant_id']))?$_POST['zarinpal_merchant_id']:'';?>">
															</div>
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">توکن API</label>
																<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="token_api"	
																		onkeyup="justNumberAlphabet(this)"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['token_api']))?$_POST['token_api']:'';?>">
															</div>
														</div>
														<div class="row mb-5 notice border-secondary border border-dashed"> 
															<h3 class="border-bottom py-2">بانک ملت</h3>
															<div class="col-4 mb-2">
																<label class="fs-5 m-2">ترمینال</label>
																<input  type="text" 
																		class="form-control form-control-solid pr-2 reset"
																		name="mellat_terminal_id"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['mellat_terminal_id']))?safe($_POST['mellat_terminal_id']):'';?>">
															</div>
															<div class="col-4 mb-2">
																<label class="fs-5 m-2">نام کاربری</label>
																<input  type="text" 
																		class="form-control form-control-solid pr-2 reset"
																		name="mellat_username"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['mellat_username']))?safe($_POST['mellat_username']):''?>">
															</div>
															<div class="col-4 mb-2">
																<label class="fs-5 m-2">رمز</label>
																	<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="mellat_password"																
																		autocomplete="off"
																		value="<?php echo (isset($_POST['mellat_password']))?safe($_POST['mellat_password']):'';?>">
															</div>														
														</div>
														<div class="card border mb-5">
															<h2 class="p-3">چت بات</h2>
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">هزینه هر توکن AI تومان</label>
																	<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="ai_token_cost"
																		onkeyup="format(this)"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['ai_token_cost']))?numberFormat(safe($_POST['ai_token_cost'])):0;?>">
															</div>
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">توضیحات چت بات</label>
																	<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="ai_chatbot_description"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['ai_chatbot_description']))?safe($_POST['ai_chatbot_description']):'';?>">
															</div>
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">لینک قوانین و مقررات چت بات</label>
																	<input  type="text" 
																		class="form-control form-control-solid pr-2"
																		name="ai_chatbot_rule"
																		autocomplete="off"
																		value="<?php echo (isset($_POST['ai_chatbot_rule']))?safe($_POST['ai_chatbot_rule']):'';?>">
															</div>
															<div class="col-12 mb-2">
																<label class="fs-5 m-2">توضیحات هدر چت بات</label>
																<textarea  class="form-control form-control-solid pl-2 editor5"
																		name="ai_chatbot_header_description"><?php echo (isset($_POST['ai_chatbot_header_description']))?safe($_POST['ai_chatbot_header_description']):'';?></textarea>  
															</div>
														</div>
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">کپی رایت</label>
															 <textarea  class="form-control form-control-solid pl-2 editor"
																		name="copyright"
																		rows="5"><?php echo (isset($_POST['copyright']))?safe($_POST['copyright']):'';?></textarea>  
														</div>
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">درباره ما</label>
															 <textarea  class="form-control form-control-solid pl-2 editor1"
																		name="aboutus"
																		rows="5"><?php echo (isset($_POST['aboutus']))?safe($_POST['aboutus']):'';?></textarea>  
														</div>
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">آدرس</label>
															 <textarea  class="form-control form-control-solid pl-2 editor2"
																		name="address"
																		rows="5"><?php echo (isset($_POST['address']))?safe($_POST['address']):'';?></textarea>  
														</div>
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">تماس با ما</label>
															 <textarea  class="form-control form-control-solid pl-2 editor3"
																		name="contactus"
																		rows="5"><?php echo (isset($_POST['contactus']))?safe($_POST['contactus']):'';?></textarea>  
														</div>
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">ایمیل ها</label>
															 <textarea  class="form-control form-control-solid pl-2 editor4"
																		name="email"
																		rows="5"><?php echo (isset($_POST['email']))?safe($_POST['email']):'';?></textarea>  
														</div>														
													</div>
												</div>
												<div class="card-footer px-17">	
													<input type="hidden" name="token" value="<?php echo $this->token;?>">
													<button class="btn btn-danger ml-2"
															type="submit"
															name="submit"
															value="param1">
															<i class="fa fa-save"></i>
															ذخیره
													</button>													
												</div>
											</form>
										</div>


										<div class="card mb-5">
											<form class="form mb-5" method="post" enctype="multipart/form-data">
												<div class="card-body px-lg-17">										
													<div class="row mb-5">                                            												
														<div class="col-md-12 col-12 mb-2">
														   <label class="fs-5 m-2">لوگوی سامانه</label>
															<div class="notice border-secondary border border-dashed p-6">
																<input type="file" name="file">
															</div>								
														</div>
													</div>
													<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>
														<img src="<?php echo URL."upload/".Auth::setting('logo');?>" class="img-fluid">
													<?php }	?>	
												</div>
												<div class="card-footer px-17">	
													<input type="hidden" name="token" value="<?php echo $this->token;?>">
													<button class="btn btn-danger ml-2"
															type="submit"
															name="submit"
															value="param2">
															<i class="fa fa-save"></i>
															ذخیره
													</button>													
												</div>
											</form>
										</div>
									
										<div class="card mb-5">
											<form class="form mb-5" method="post" enctype="multipart/form-data">
												<div class="card-body px-lg-17">										
													<div class="row mb-5">                                             												
														<div class="col-md-12 col-12 mb-2">
														   <label class="fs-5 m-2">فاوآیکون سامانه</label>
															<div class="notice border-secondary border border-dashed p-6">
																	<input type="file" name="file">
															</div>													
														</div>
													</div>
													<?php if(!empty(Auth::setting('favicon')) and file_exists("upload/".Auth::setting('favicon'))){?>
														<img src="<?php echo URL."upload/".Auth::setting('favicon');?>" class="img-fluid">
													<?php }	?>	
												</div>
												<div class="card-footer px-17">	
													<input type="hidden" name="token" value="<?php echo $this->token;?>">
													<button class="btn btn-danger ml-2"
															type="submit"
															name="submit"
															value="param4">
															<i class="fa fa-save"></i>
															ذخیره
													</button>													
												</div>
											</form>
										</div>
										
										<div class="card mb-5">
											<form class="form mb-5" method="post" enctype="multipart/form-data">
												<div class="card-body px-lg-17">										
													<div class="row mb-5">                                            												
														<div class="col-md-12 col-12 mb-2">
														   <label class="fs-5 m-2">لوگوی چت بات</label>
															<div class="notice border-secondary border border-dashed p-6">
																<input type="file" name="file">
															</div>								
														</div>
													</div>
													<?php if(!empty(Auth::setting('chatbot')) and file_exists("upload/".Auth::setting('chatbot'))){?>
														<img src="<?php echo URL."upload/".Auth::setting('chatbot');?>" class="img-fluid">
													<?php }	?>	
												</div>
												<div class="card-footer px-17">	
													<input type="hidden" name="token" value="<?php echo $this->token;?>">
													<button class="btn btn-danger ml-2"
															type="submit"
															name="submit"
															value="chatbot">
															<i class="fa fa-save"></i>
															ذخیره
													</button>													
												</div>
											</form>
										</div>
										
										<div class="card mb-5">
											<form class="form mb-5" method="post" enctype="multipart/form-data">
												<div class="card-body px-lg-17">										
													<div class="row mb-5">                                            												
														<div class="col-md-12 col-12 mb-2">
														   <label class="fs-5 m-2">فاین تیون</label>
															<div class="notice border-secondary border border-dashed p-6">
																<input type="file" name="file">
															</div>								
														</div>
													</div>
													<?php if(!empty(Auth::setting('finetune')) and file_exists("upload/".Auth::setting('finetune'))){?>
														<a href="<?php echo URL."upload/".Auth::setting('finetune');?>" target="_blank"><?php echo Auth::setting('finetune');?></a>
													<?php }	?>	
												</div>
												<div class="card-footer px-17">	
													<input type="hidden" name="token" value="<?php echo $this->token;?>">
													<button class="btn btn-danger ml-2"
															type="submit"
															name="submit"
															value="finetune">
															<i class="fa fa-upload"></i>
															بارگزاری
													</button>													
												</div>
											</form>
										</div>
										
										
										<div class="card mb-5">
											<form class="form mb-5" method="post" enctype="multipart/form-data">
												<div class="card-body px-lg-17">										
													<div class="row mb-5">                                            													
														<div class="col-md-3 col-12 mb-2">
															<label class="fs-5 m-2">شماره فرستنده</label>
															<input  type="text" 
																	class="form-control form-control-solid pr-2"
																	name="sms_sender"	
																	onkeyup="justNumber(this);"
																	autocomplete="off"
																	value="<?php echo (isset($_POST['sms_sender']))?safe($_POST['sms_sender']):'';?>">
														</div>
														<div class="col-md-3  col-12 mb-2">
															<label class="fs-5 m-2">نام کاربری</label>
															<input  type="text" 
																	class="form-control form-control-solid pr-2"
																	name="sms_username"	
																	onkeyup="justAlphaNumeric(this);"																
																	autocomplete="off"
																	value="<?php echo (isset($_POST['sms_username']))?safe($_POST['sms_username']):'';?>">
														</div>
														<div class="col-md-3  col-12 mb-2">
															<label class="fs-5 m-2">رمز عبور</label>
															<input  type="text" 
																	class="form-control form-control-solid pr-2"
																	name="sms_pass"																
																	autocomplete="off"
																	value="<?php echo (isset($_POST['sms_pass']))?safe($_POST['sms_pass']):'';?>">
														</div>
														<div class="col-md-3  col-12 mb-2">
															<label class="fs-5 m-2">دامین</label>
															<input  type="text" 
																	class="form-control form-control-solid pr-2"
																	name="sms_domain"																
																	autocomplete="off"
																	value="<?php echo (isset($_POST['sms_domain']))?$_POST['sms_domain']:'';?>">
														</div>
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">قالب پیامک 1</label>
															<textarea 	class="form-control form-control-solid pl-2"
																		name="template1"><?php echo (isset($_POST['template1']))?safe($_POST['template1']):'';?></textarea>  
														</div>

														<div class="col-12 mb-2">
															<label class="fs-5 m-2">قالب پیامک 2</label>
															<textarea 	class="form-control form-control-solid pl-2"
																		name="template2"><?php echo (isset($_POST['template2']))?safe($_POST['template2']):'';?></textarea>  
														</div>

														<div class="col-12 mb-2">
															<label class="fs-5 m-2">قالب پیامک 3</label>
															<textarea 	class="form-control form-control-solid pl-2"
																		name="template3"><?php echo (isset($_POST['template3']))?safe($_POST['template3']):'';?></textarea>  
														</div>
												
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">قالب پیامک ارسال کد تایید</label>
															<textarea 	class="form-control form-control-solid pl-2"
																		name="sms_verify_code"><?php echo (isset($_POST['sms_verify_code']))?safe($_POST['sms_verify_code']):'';?></textarea>  
														</div>
														
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">قالب پیامک ارسال رمز عبور</label>
															<textarea 	class="form-control form-control-solid pl-2"
																		name="sms_password"><?php echo (isset($_POST['sms_password']))?safe($_POST['sms_password']):'';?></textarea>  
														</div>
														
														<div class="col-12 mb-2">
															<label class="fs-5 m-2">قالب پیامک پاسخ تیکت</label>
															<textarea 	class="form-control form-control-solid pl-2"
																		name="sms_ticket"><?php echo (isset($_POST['sms_ticket']))?safe($_POST['sms_ticket']):'';?></textarea>  
														</div>												
													</div>
												</div>
												<div class="card-footer px-17">	
                                                    <input type="hidden" name="token" value="<?php echo $this->token;?>">
													<button class="btn btn-danger ml-2"
															type="submit"
															name="submit"
															value="param3">
                                                        <i class="fa fa-save"></i>
                                                        ذخیره
                                                    </button>													
                                                </div>                                            
											</form>
										</div>
									</div>
								</div>  
							</div>