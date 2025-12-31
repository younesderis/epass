                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">پشتیبانی</h1>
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
                                            <div class="row">       
												<div class="col-md-8 col-12 mb-3">
                                                    <label class="fs-5 m-2">موضوع</label>
                                                    <input  type="text" 
															class="form-control form-control-solid pr-2"
															name="title"
															autocomplete="off"
															autofocus
															required
															value="<?php echo (isset($_POST['title']))?safe($_POST['title']):'';?>">
                                                </div>
												<div class="col-md-4 col-12 mb-2">
													<label class="fs-5 m-2">اولویت</label>													
													<select class="form-select" name="priority" required>
														<?php
															$priority = Auth::priority();
															if(!empty($priority))
															{
																foreach($priority as $key=>$val)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['priority']) and $_POST['priority'] == $key) echo 'selected';?>><?php echo $val; ?></option>
																	<?php
																}
															}
														?>																			
													</select>											
												</div>											
												<div class="col-12 mb-3">
                                                    <label class="fs-5 m-2">توضیحات</label>
                                                    <textarea 	class="form-control form-control-solid pl-2"
																name="description" required><?php echo (isset($_POST['description']))?safe($_POST['description']):'';?></textarea>                                                          
                                                </div>
												<div class="col-md-12 mb-3">
                                                   <div class="form-row mt-2">
                                                        <div class="notice border-secondary border border-dashed p-6">
                                                            <div>
                                                                <input type="file" name="file">
                                                            </div>
															<ul class="py-2">
																<li>پسوند های مجاز: jpg, jpeg, jpe,png,pdf,docx,doc,zip,txt,rar</li>
																<li>حجم مجاز: 2مگابایت</li>
															</ul>
														</div>										
													</div>													
                                                </div>
                                            </div>
										</div>
                                        <div class="card-footer px-17">
                                            <div class="form-row mt-3">
                                                <input type="hidden" name="token" value="<?php echo token();?>">
												<button class="btn btn-danger"
														type="submit"
														name="submit"
														value="ticket">
                                                        <i class="fa fa-plus"></i>
                                                    ارسال تیکت
                                                </button>
											</div>
                                        </div>
                                    </form>
                                </div>
								<?php
									if(!empty($this->rows))
									{
										?>
											<div class="dt-sl pt-4">
												<div class="row">
													<?php foreach($this->rows as $row){?>														
														<div class="my-5">
															<div class="card card-bordered w-100">
																<div class="card-body">
																	<div class="w-100 d-flex flex-stack mb-8">
																		<div class="d-flex align-items-center f">
																			<div class="d-flex flex-column fw-bold fs-5 text-gray-600 text-dark">
																				<div class="d-flex align-items-center">
																					<a href="#" class="text-gray-800 fw-bolder text-hover-primary fs-5 me-3"><?php echo Auth::_get_('user_fullname',$row->uid);?></a>
																					<span class="m-0"></span>
																				</div>
																				<span class="text-muted fw-bold fs-6"><?php echo (!empty($row->timestamp_response))?time2str($row->timestamp_response):time2str($row->timestamp);?>  <?php echo Auth::status($row->status,'ticket');?></span>
																			</div>
																		</div>
																		<div class="m-0">
																			<?php if(!empty($row->attach) and file_exists("upload/{$row->attach}")){?><a href="<?php echo URL."upload/{$row->attach}"; ?>" class="btn btn-color-gray-400 btn-active-color-primary p-0 fw-bolder" target="_blank"><i class="mdi mdi-download"></i> دانلود کنید</a><?php }?>
																		</div>
																	</div>
																	<p class="fw-normal fs-5 text-gray-700 m-0">
																		<p><?php echo $row->title;?></p>
																		<a  href="<?php echo URL;?>home/ticket/view/<?php echo $row->uuid;?>" class="btn btn-link btn-color-muted btn-active-color-danger me-5 mb-2" >جزییات</a>
																	</p>
																</div>																
															</div>
														</div>														
													<?php } ?>
												</div>
											</div>											
										<?php									
									
									}
								?>
                            </div>
                        </div>
                    </div>
				</div>
                    