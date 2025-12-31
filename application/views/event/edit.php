					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">رویداد</h1>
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
												<div class="col-md-8 col-12 mb-2">
													<label  class="fs-5 m-2">عنوان</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="title"
															autocomplete="off"
															value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
                                                </div>
												<div class="col-md-4 col-12 mb-2">
													<label class="fs-5 m-2">مبلغ(تومان)</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="price"
															onkeyup="format(this)"
															autocomplete="off"
															value="<?php echo (isset($_POST['price']))?numberFormat(safe($_POST['price'])):0;?>">
                                                </div>
												<div class="col-md-6 mb-3">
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
												<div class="col-md-6 mb-3">
													<label class="fs-5 m-2">وضعیت ثبت نام</label>
                                                    <select name="active" class="form-select pr-2">
															<?php 
																$active = array(1=>'فعال', 0=>'غیرفعال');
																foreach($active as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['active']) and $_POST['active'] == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>																						                                          
												<div class="col-md-12 mb-3">
                                                   <div class="form-row mt-2">
                                                        <div class="notice border-secondary border border-dashed p-6">
                                                            <label class="fs-5 m-2">تصویر رویداد</label>
															<div>																
                                                                <input type="file" name="file">
                                                            </div>															
														</div>	
														<div class="notice border-secondary border border-dashed p-6">
                                                            <label class="fs-5 m-2">قالب چاپ</label>
															<div>																
                                                                <input type="file" name="file2">
                                                            </div>															
														</div>	
													</div>													
                                                </div>
												<div class="col-md-6 mb-3">
													<label class="fs-5 m-2">فرم</label>
													<select class="form-select pr-2" name="survey">
														<option value="0" <?php if(isset($_POST['survey']) && $_POST['survey']== 0){echo 'selected';}?>>هیچکدام</option>
														<?php
															$form = Auth::get('SELECT id,title FROM form WHERE status = 1',null,true);																
															if(!empty($form))
															{
																foreach($form as $row)
																{
																	?>
																		<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['survey']) and $_POST['survey'] == $row->id) echo 'selected';?>><?php echo $row->title; ?></option>
																	<?php
																}
															}
														?>																			
													</select>
												</div>	
												<div class="col-md-6 mb-2">
													<label class="fs-5 m-2">ظرفیت</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="qty"															
															autocomplete="off"
															value="<?php echo (isset($_POST['qty']))?safe($_POST['qty']):0;?>">
                                                </div>
												<div class="col-md-12 mb-2">
													<label class="fs-5 m-2">لینک</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="url"															
															autocomplete="off"
															value="<?php echo (isset($_POST['url']))?$_POST['url']:'';?>">
                                                </div>
												<div class="col-md-12 mb-3">
													<label class="fs-5 m-2">توضیحات</label>
                                                    <textarea 
															class="form-control form-control-solid pl-2 editor"
															name="description"
															rows="5"><?php echo (isset($_POST['description']))?safe($_POST['description']):'';?></textarea>  
												</div>	
												<div class="col-md-12 mb-3">
													<label class="fs-5 m-2">توضیحات تکمیلی</label>
                                                    <textarea 
															class="form-control form-control-solid pl-2 tinymce"
															name="detail"
															rows="5"><?php echo (isset($_POST['detail']))?safe($_POST['detail']):'';?></textarea>  
												</div>	
											</div>
												<div class="col-12 mb-3 notice border-secondary border border-dashed p-6">
												<div>
													<div class="form-row-title">
														<label class="fs-5 m-2">نمایش فیلد</label>
													</div>													
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="image" class="form-check-input" id="image" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'image') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="image">تصویر</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="nationalCode" class="form-check-input" id="nationalCode" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'nationalCode') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="nationalCode">کد ملی</label>
														</div>
													</div>														
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="province" class="form-check-input" id="province" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'province') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="province">استان</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="city" class="form-check-input" id="city" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'city') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="city">شهر</label>
														</div>
													</div>		
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="job" class="form-check-input" id="job" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'job') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="job">شغل</label>
														</div>
													</div>	
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="companyName" class="form-check-input" id="companyName" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'companyName') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="companyName">شرکت</label>
														</div>
													</div>	
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="fields[]" value="gender" class="form-check-input" id="gender" <?php echo (!empty($this->row->fields) and strpos($this->row->fields,'gender') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="gender">جنسیت</label>
														</div>
													</div>	
												</div>
                                            </div>
											<div class="col-12 mb-3 notice border-secondary border border-dashed p-6">
												<div>
													<div class="form-row-title">
														<label class="fs-5 m-2">فیلد اجباری</label>
													</div>													
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="image" class="form-check-input" id="image" <?php echo (!empty($this->row->params) and strpos($this->row->params,'image') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="image">تصویر</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="nationalCode" class="form-check-input" id="nationalCode" <?php echo (!empty($this->row->params) and strpos($this->row->params,'nationalCode') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="nationalCode">کد ملی</label>
														</div>
													</div>														
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="province" class="form-check-input" id="province" <?php echo (!empty($this->row->params) and strpos($this->row->params,'province') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="province">استان</label>
														</div>
													</div>
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="city" class="form-check-input" id="city" <?php echo (!empty($this->row->params) and strpos($this->row->params,'city') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="city">شهر</label>
														</div>
													</div>		
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="job" class="form-check-input" id="job" <?php echo (!empty($this->row->params) and strpos($this->row->params,'job') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="job">شغل</label>
														</div>
													</div>	
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="companyName" class="form-check-input" id="companyName" <?php echo (!empty($this->row->params) and strpos($this->row->params,'companyName') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="companyName">شرکت</label>
														</div>
													</div>	
													<div class="form-row mt-2">
														<div class="form-check form-check-custom form-check-solid mt-2">
															<input type="checkbox" name="params[]" value="gender" class="form-check-input" id="gender" <?php echo (!empty($this->row->params) and strpos($this->row->params,'gender') !== false)?'checked':''; ?>>
															<label class="form-check-label" for="gender">جنسیت</label>
														</div>
													</div>	
												</div>
                                            </div>
										</div>															
										<?php if(!empty($this->row->pic1) and file_exists("upload/{$this->row->pic1}")){?>
											<div class="card-body text-center">
												<img src="<?php echo URL."upload/{$this->row->pic1}"?>" class="img-fluid">
											</div>	
										<?php }	?>
										<?php if(!empty($this->row->pic2) and file_exists("upload/{$this->row->pic2}")){?>
											<div class="card-body text-center">
												<img src="<?php echo URL."upload/{$this->row->pic2}"?>" class="img-fluid">
											</div>	
										<?php }	?>
                                        <div class="card-footer px-17">	
                                            <input type="hidden" name="token" value="<?php echo token();?>">
											<button class="btn btn-danger ml-2"
													type="submit"
													name="submit"
													value="submit">
                                                    <i class="fa fa-save"></i>
                                                        ذخیره
                                            </button>
											<a href="<?php echo URL; ?>client/event" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i>
												بازگشت
											</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div> 
                    
