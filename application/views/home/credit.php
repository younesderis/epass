                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">افزایش اعتبار</h1>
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
												<div class="col-12 mb-2 mt-5 text-center">
													<div class="form-row ">
														<input 	type="text"
																name="amount"
																class="form-control form-control-solid p-5 text-center" 																	
																placeholder="مبلغ دلخواه شما به تومان"
																autofocus
																style="font-size:50px"
															 	onkeyup="format(this);">
													</div>
												</div>
												<div class="col-12 mb-2 mt-5 text-center">
													<div>
														<span style="font-size:50px"><?php echo numberFormat(Auth::credit(Auth::_get_('user_mobile',decrypted($_SESSION['userId'],KEY))));?></span>
													</div>															
												</div>
											</div>
										</div>
                                        <div class="card-footer px-17">	
                                            <input type="hidden" name="token" value="<?php echo token();?>">
											<button class="btn btn-danger"
													type="submit"
													name="submit"
													value="submit">
                                                    <i class="fa fa-plus"></i>
                                                    پرداخت آنلاین 
                                            </button>											                                           
                                        </div>
                                    </form>
                                </div>										
                            </div>
                        </div>
                    </div>               
                    