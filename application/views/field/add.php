					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">فیلد</h1>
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
												<div class="col-md-12 mb-2">
													<label class="fs-5 m-2">عنوان</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="title"
															autocomplete="off"
															value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
                                                </div>
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">فرم</label>
													<select class="form-select pr-2" name="form_id">
															<option value="0" <?php if(isset($_POST['form_id']) && $_POST['form_id']== 0){echo 'selected';}?>>هیچکدام</option>
															<?php
																$form = Auth::get('SELECT id,title FROM form WHERE status = 1',null,true);																
																if(!empty($form))
																{
																	foreach($form as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['form_id']) and $_POST['form_id'] == $row->id) echo 'selected';?>><?php echo $row->title; ?></option>
																		<?php
																	}
																}
															?>																			
													</select>
												</div>	
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">فیلدست</label>
													<select class="form-select pr-2" name="fieldset_id">
															<option value="0" <?php if(isset($_POST['fieldset_id']) && $_POST['fieldset_id']== 0){echo 'selected';}?>>هیچکدام</option>
															<?php
																$fieldset =  Auth::get('SELECT id,title FROM form_fieldset WHERE status = 1',null,true);																	
																if(!empty($fieldset))
																{
																	foreach($fieldset as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['fieldset_id']) and $_POST['fieldset_id'] == $row->id) echo 'selected';?>><?php echo $row->title; ?></option>
																		<?php
																	}
																}
															?>																			
													</select>
												</div>
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">والد</label>
													<select class="form-select pr-2" name="root">
															<option value="0" <?php if(isset($_POST['fieldset_id']) && $_POST['fieldset_id']== 0){echo 'selected';}?>>هیچکدام</option>
															<?php
																$root =  Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = 0 AND field_type IN('select','radio','checkbox')",null,true);																	
																if(!empty($root))
																{
																	foreach($root as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['root']) and $_POST['root'] == $row->id) echo 'selected';?>><?php echo $row->title; ?></option>
																		<?php
																	}
																}
															?>																			
													</select>
												</div>	
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">نوع</label>
													<select class="form-select pr-2" name="field_type">
															<?php
																$fieldType = Auth::var('fieldType');																
																if(!empty($fieldType))
																{
																	foreach($fieldType as $key=>$val)
																	{
																		?>
																			<option value="<?php echo $key; ?>" <?php if(isset($_POST['field_type']) and $_POST['field_type'] == $key) echo 'selected';?>><?php echo $val; ?></option>
																		<?php
																	}
																}
															?>																			
													</select>
												</div>	
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">اولویت</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															onkeyup="justNumber(this)"
															name="sort_order"
															autocomplete="off"
															value="<?php echo (isset($_POST['sort_order']))?safe($_POST['sort_order']):0;?>">
                                                </div>
												<div class="col-md-4 mb-3">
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
												<div class="col-md-12 mb-3">
													<label class="fs-5 m-2">توضیحات</label>
                                                    <textarea 
															class="form-control form-control-solid pl-2 editor"
															name="description"
															rows="5"><?php echo (isset($_POST['description']))?$_POST['description']:'';?></textarea>  
												</div>	
												<div class="col-md-12 mb-3">
													<label class="fs-5 m-2">اعتبارسنجی</label>
													<?php 
														$options = Auth::var('validation');
														if(!empty($options))
														{
															foreach($options as $key=>$value)
															{
																?>
																	<div class="form-row mt-2">
																		<div class="form-check form-check-custom form-check-solid">
																			<input type="checkbox" name="validation[]" value="<?php echo $key; ?>" class="form-check-input" id="<?php echo $key; ?>" <?php echo (isset($_POST['validation']) and in_array($key,$_POST['validation']))?'checked':''; ?>>
																			<label class="form-check-label" for="<?php echo $key; ?>"><?php echo $value; ?></label>
																		</div>
																	</div>
																<?php																	
															}
														}																						
													?>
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
											<a href="<?php echo URL; ?>client/field/" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i>
												بازگشت
											</a>                                                
										</div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>            
                    