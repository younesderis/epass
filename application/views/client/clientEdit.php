                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">اکانت کاربری</h1>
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
                                                <div class="col-md-4 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">نام و نام خانوادگی</label>                                                   
                                                    <input  type="text" 
															class="form-control form-control-solid pr-2"
															name="fullname"
															autofocus
															value="<?php echo Auth::_get_('user_fullname',$this->row->user_id);?>">
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">نام کاربری</label>
                                                    <input  type="text"
															class="form-control form-control-solid pr-2"
															onkeyup="justNumberAlphabet(this);"
															maxlength="11"
															name="username"
															value="<?php echo Auth::_get_('user_name',$this->row->user_id);?>">
                                                </div>													
                                                <div class="col-md-4 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">شماره موبایل</label>
                                                    <input  type="text"
															class="form-control form-control-solid pr-2"
															onkeyup="justNumber(this);"
															maxlength="11"
															name="mobile"
															value="<?php echo Auth::_get_('user_mobile',$this->row->user_id);?>">
                                                </div>
												
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-3">
													<label  class="fs-5 m-2">نوع حساب کاربری</label>
                                                    <select name="type" class="form-select pr-2">
															<?php 
																$type = array('admin'=>'مدیر', 'client'=>'اپراتور');
																foreach($type as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(Auth::_get_('user_type',$this->row->user_id)== $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-3">
													<label  class="fs-5 m-2">وضعیت</label>
                                                    <select name="status" class="form-select pr-2">
															<?php 
																$status = array(1=>'فعال', 0=>'غیرفعال');
																foreach($status as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(Auth::_get_('user_block',$this->row->user_id) == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-3">
													<label  class="fs-5 m-2">ارسال پیامک</label>
                                                    <select name="sms" class="form-select pr-2">
															<?php 
																$sms = array(0=>'غیرفعال', 1=>'قالب 1', 2=>'قالب 2', 3=>'قالب 3');
																foreach($sms as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(Auth::_get_('sms',$this->row->user_id)== $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-3">
                                                    <label  class="fs-5 m-2">VOIP</label>
                                                    <input  type="text" 
															class="form-control form-control-solid pr-2"
															name="voip"
															autofocus
															value="<?php echo Auth::_get_('voip',$this->row->user_id);?>">
                                                </div> 
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-2">
													<label  class="fs-5 m-2">مبلغ کسر اعتبار(تومان)</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="credit"
															onkeyup="format(this)"
															autocomplete="off"
															value="<?php echo numberFormat(Auth::_get_('credit',$this->row->user_id));?>">
                                                </div>
                                                <div class="col-md-6 fv-row fv-plugins-icon-container mb-2">
													<label  class="fs-5 m-2">مقدار افزایش امتیاز</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="score"
															onkeyup="format(this)"
															autocomplete="off"
															value="<?php echo numberFormat(Auth::_get_('score',$this->row->user_id));?>">
                                                </div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-2">
													<label  class="fs-5 m-2">رویداد جاری</label>
													<select name="currentEvent" class="form-select pr-2">
															<option value="0" <?php if(isset($_POST['currentEvent']) && $_POST['currentEvent']==0){echo 'selected';}?>></option>
															<?php 
																foreach($this->currentEvent as $row)
																{ 
																	?>
																		<option value="<?php echo $row->id; ?>" <?php if(Auth::_get_('currentEvent',$this->row->user_id)==$row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																	<?php 
																}
															?>
													</select>															
                                                </div>
											</div>		
											<div class="col-12 mb-3 notice border-secondary border border-dashed p-6">
												<div>
													<div class="form-row-title">
														<h3>مجوز دسترسی</h3>
													</div>
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox" name="permit[]" value="basicInformation" class="form-check-input" id="basicInformation" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and in_array('basicInformation',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="basicInformation">اطلاعات اولیه</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox" name="permit[]" value="additionalInformation" class="form-check-input" id="additionalInformation" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('additionalInformation',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="additionalInformation">اطلاعات تکمیلی</label>
														</div>
													</div>   
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="photography" class="form-check-input" id="photography" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('photography',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="photography">عکاسی</label>
														</div>
													</div>  
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="tracking" class="form-check-input" id="tracking" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('tracking',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="tracking">ثبت تردد</label>
														</div>
													</div>  
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="checking" class="form-check-input" id="checking" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('checking',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="checking">چکینگ</label>
														</div>
													</div>  
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="game" class="form-check-input" id="game" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('game',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="game">مسابقه</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="credit" class="form-check-input" id="credit" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('credit',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="credit">برداشت از اعتبار</label>
														</div>
													</div>  
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="report" class="form-check-input" id="report" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('report',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="report">گزارش گیری</label>
														</div>
													</div>  
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="register" class="form-check-input" id="register" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('register',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="register">حساب های کاربری</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="event" class="form-check-input" id="event" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('event',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="event">رویداد</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="menu" class="form-check-input" id="menu" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('menu',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="menu">منو</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="page" class="form-check-input" id="page" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('page',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="page">صفحات</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="slide" class="form-check-input" id="slide" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('slide',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="slide">اسلاید</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="invoice" class="form-check-input" id="invoice" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('invoice',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="invoice">صورتحساب</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="sms" class="form-check-input" id="sms" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('sms',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="sms">پیامک</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="ticket" class="form-check-input" id="ticket" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('ticket',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="ticket">پشتیبانی</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="setting" class="form-check-input" id="setting" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('setting',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="setting">تنظیمات</label>
														</div>
													</div>  
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="variable" class="form-check-input" id="variable" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('variable',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="variable">متغیر</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="form" class="form-check-input" id="form" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('form',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="form">فرم ساز</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="vote" class="form-check-input" id="vote" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('vote',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="vote">نظرسنجی</label>
														</div>
													</div> 
													<div class="form-row mt-2">
														<div class="form-row mt-2">
															<input type="checkbox"  name="permit[]" value="finetune" class="form-check-input" id="finetune" <?php echo (!empty(Auth::_get_('user_access',$this->row->user_id)) and  in_array('finetune',@json_decode(Auth::_get_('user_access',$this->row->user_id)),true))?'checked':''; ?>>
															<label class="form-check-label" for="finetune">فاین تیون</label>
														</div>
													</div>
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
                                                <a href="<?php echo URL; ?>client/register"  class="btn btn-danger"><i class="fa fa-arrow-right"></i> بازگشت</a>
                                            </div>
                                        </div>
									</form>                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    