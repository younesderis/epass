    
					
					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">عکاسی</h1>
									<span class="h-20px border-gray-300 border-start mx-4"></span>
									<ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">										
										<li class="breadcrumb-item">دفعات مراجعه</li>
										<li class="breadcrumb-item"><span class="bullet bg-gray-300 w-5px h-2px"></span></li>
										<li class="breadcrumb-item"><?php echo Auth::trying($this->row->id);?></li>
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
											<?php if(!empty($this->row->pic1) and file_exists("upload/{$this->row->pic1}")){?>
												<div class="row mb-5">                                          
													<div class="col-12 mb-5 text-center">
														<img src="<?php echo URL."upload/{$this->row->pic1}"?>" class="rounded-circle border border-dark" width="150px" height="150px">
													</div>	
												</div>	
											<?php }	?>
											<div class="row mb-5">
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شناسه کارت</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->card_id))?$this->row->card_id:'';?>"
															disabled >
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->first_name))?$this->row->first_name:'';?>"
															disabled >
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام خانوادگی</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->last_name))?$this->row->last_name:'';?>"
															disabled >
                                                </div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">کد ملی</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->national_code))?$this->row->national_code:'';?>"
															disabled >
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شماره موبایل</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->mobile))?$this->row->mobile:'';?>"
															disabled >
												</div>
												<?php $visitorType = Auth::var('visitorType');?>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">بازدید کننده</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($visitorType[$this->row->visitor_type]))?$visitorType[$this->row->visitor_type]:'';?>"
															disabled >
                                                </div>
												<div class="col-md-12 fv-row fv-plugins-icon-container">
													<div class="notice border-secondary border border-dashed p-6 my-5">
														<input type="file" name="file">
													</div>	
                                                </div>
												<?php if(!empty($this->row->pic2) and file_exists("upload/{$this->row->pic2}")){?>
													<div class="col-md-12 text-center">
														<div class="notice border-secondary border border-dashed p-6">
															<img src="<?php echo URL."upload/{$this->row->pic2}"?>" class="img-fluid">
														</div>
													</div>													
												<?php }	?>	
											</div>
										</div>				
																				
										<div class="card-footer px-17">					
											<input type="hidden" name="token" value="<?php echo token();?>">
											<input type="hidden" name="id" value="<?php echo $this->row->id;?>">
											<button type="submit" name="submit" value="submit" class="btn btn-danger">
												<span class="indicator-label"><i class="fa fa-save"></i> ذخیره</span>
											</button>
											<a href="<?php echo URL; ?>client/photography" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i> بازگشت
											</a>
										</div>			
									</form>
								</div>
							</div>
						</div>
					</div>
                    