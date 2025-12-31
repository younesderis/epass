					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">اسلاید</h1>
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
												<div class="col-md-12 col-12 mb-3">
													<label class="fs-5 m-2">عنوان</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															name="title"
															autocomplete="off"
															value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
												</div>	
												<div class="col-md-12 col-12 mb-3">
													<label class="fs-5 m-2">لینک</label>
													<input  type="text" 
															class="form-control form-control-solid text-left"
															name="url"																
															autocomplete="off"
															value="<?php echo (isset($_POST['url']))?safe($_POST['url']):null;?>">
                                                </div>
												<div class="col-md-4 col-12 mb-3">
													<label class="fs-5 m-2">اولویت</label>
													<input  type="text" 
															class="form-control form-control-solid pr-2"
															onkeyup="justNumber(this)"
															name="sort_order"
															autocomplete="off"
															value="<?php echo (isset($_POST['sort_order']))?safe($_POST['sort_order']):0;?>">
                                                </div>
												<div class="col-md-4 col-12 mb-3">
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
												<div class="col-md-4 col-12 mb-3">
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
												<div class="col-md-12 mb-3">
                                                   <div class="form-row mt-2">
                                                        <div class="notice border-secondary border border-dashed p-6">
                                                            <div>
                                                                <input type="file" name="file">
                                                            </div>															
														</div>
														<?php if(!empty($this->row->pic1) and file_exists("upload/{$this->row->pic1}")){?>
															<div class="notice border-secondary border border-dashed p-6 text-center">
																<img src="<?php echo URL."upload/{$this->row->pic1}"?>" class="img-fluid">
															</div>	
														<?php }	?>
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
											<a href="<?php echo URL; ?>client/slide" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i>
												بازگشت
											</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>            