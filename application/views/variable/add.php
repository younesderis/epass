                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">متغیر</h1>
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
													<label class="fs-5 m-2">عنوان</label>
													<input  type="text" 
															class="form-control form-control-solidpr-2"
															name="title"
															autocomplete="off"
															value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
                                                </div>	
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">گروه</label>
													<select name="category" class="form-select pr-2">
															<?php 
																$category = Auth::var('variable');
																foreach($category as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['category']) && $_POST['category']== $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
													</select>
												</div>	
												<div class="col-md-4 mb-3">
													<label class="fs-5 m-2">سرگروه</label>
													<select name="root" class="form-select pr-2">
															<option value="0" <?php if(isset($_POST['root']) && $_POST['root']== 0){echo 'selected';}?>>بدون سرگروه</option>
															<?php 
																$root = Auth::variables(0,'province');
																if(!empty($root))
																{
																	foreach($root as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['root']) && $_POST['root']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																	
															?>
													</select>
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
											<a href="<?php echo URL; ?>client/variable" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i>
												بازگشت
											</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>
                    
                    