					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">منو</h1>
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
												<div class="col-md-8 mb-2">
													<label class="fs-5 m-2">عنوان</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="title"
															autocomplete="off"
															value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
                                                </div>
												<div class="col-md-4 mb-2">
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
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">وضعیت پنجره</label>
													<select name="target" class="form-select pr-2">
															<?php 
																$target = array('_parent'=>'همان پنجره', '_new'=>'پنجره جدید');
																foreach($target as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['target']) and $_POST['target'] == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">نمایش</label>
                                                    <select name="position" class="form-select pr-2">
															<?php 
																$position = array('0'=>'هدر سایت', '1'=>'پنل بازدیدکنندگان',2=>'فوتر',3=>'شبکه های اجتماعی');
																foreach($position as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['position']) and $_POST['position'] == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>	
												<div class="col-md-12 mb-2">
													<label class="fs-5 m-2">لینک</label>
													<input  type="text" 
															class="form-control form-control-solid text-left"
															name="url"																
															autocomplete="off"
															value="<?php echo (isset($_POST['url']))?safe($_POST['url']):null;?>">
                                                </div>
												<div class="col-md-12 mb-2">
													<label class="fs-5 m-2">فونت آیکون</label>
													<input  type="text" 
															class="form-control form-control-solid text-left"
															name="icon"																
															autocomplete="off"
															value="<?php echo (isset($_POST['icon']))?safe($_POST['icon']):null;?>">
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
											<a href="<?php echo URL; ?>client/menu" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i>
												بازگشت
											</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>            
                    