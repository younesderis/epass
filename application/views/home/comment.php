                    <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12 ">
                        <div class="row">
                            <div class="col-12">
                                <div class="px-3 px-res-0">
                                    <div
                                        class="section-title text-sm-title title-wide mb-1 no-after-title-wide dt-sl mb-2 px-res-1">
                                        <h2>ثبت نظر</h2>
                                    </div>
                                    <div class="form-ui additional-info dt-sl dt-sn pt-4 shadow">
                                        <div class="message-box">
											<div class="col-md-12 col-12 mb-2"><?php echo $this->renderFeedbackMessages(); ?></div>
										</div>										
										<form method="post" enctype="multipart/form-data">
                                            <div class="row">                                                
												<div class="col-12 mb-3">
													<div class="form-row-title">
                                                        <h3>رضایتمندی شما از بازدید</h3>
                                                    </div>
													<div class="form-row">	
														<select name="rate" class="input-ui pr-2">
															<?php 
																$rate = array(1=>'1', 2=>'2', 3=>'3', 4=>'4', 5=>'5');
																foreach($rate as $key=>$value)
																{
																	?>
																		<option value="<?php echo $key; ?>" <?php if(isset($_POST['rate']) and $_POST['rate'] == $key){echo 'selected';}?>><?php echo $value; ?></option>
																	<?php																	
																}																
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-12 mb-3">
													<div class="form-row-title">
                                                        <h3>توضیحات</h3>
                                                    </div>
													<div class="form-row">	
														 <textarea 
															class="input-ui pl-2"
															name="description"><?php echo (isset($_POST['description']))?safe($_POST['description']):'';?></textarea>  
													</div>	
												</div>
											</div>
                                            <div class="dt-sl">
                                                <div class="form-row mt-5 justify-content-end">
                                                    <input type="hidden" name="token" value="<?php echo token();?>">
													<button class="btn-primary-cm btn-with-icon ml-2"
															type="submit"
															name="submit"
															value="submit">
                                                        <i class="mdi mdi-plus"></i>
                                                      ثبت نظر
                                                    </button>
													<a href="<?php echo URL; ?>home/event" class="btn-primary-cm bg-secondary btn-with-icon">
														<i class="mdi mdi-arrow-right"></i>
														بازگشت
													</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
									<?php if(!empty($this->comment)){?>
									<div class="comments-area dt-sl my-3">
										<ol class="comment-list">
											<?php foreach($this->comment as $row){ ?>
												<!-- #comment-## -->
												<li>
													<div class="comment-body mt-3">
														<div class="row">
															<div class="col-12 comment-content">
																<div class="comment-author">
																	<?php if(isset($row->timestamp)) echo jdate('Y/m/d H:i',$row->timestamp);?>
																</div>

																<p><?php echo $row->description;?></p>
																<?php 
																	if(!empty($row->rate))
																	{
																		$rate = @($row->rate/5)*100;
																		$background = 'bg-danger';
																		if($row->rate==1){$background = 'bg-danger';}
																		if($row->rate==2){$background = 'bg-warning';}
																		if($row->rate==3){$background = 'bg-brand';}
																		if($row->rate==4){$background = 'bg-info';}
																		if($row->rate==5){$background = 'bg-success';}
																		echo '	<div class="text-center">
																					<div class="progress">
																						<div class="progress-bar '.$background.'" role="progressbar" style="width: '.$rate.'%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
																					</div>
																				</div>
																				<span class="size-20px">'.$row->rate.'</span>
																			</div>';
																	}																			
																?>																
															</div>
														</div>
													</div>
												</li>
												<!-- #comment-## -->
											<?php } ?>
										</ol>
									</div>
									<?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    