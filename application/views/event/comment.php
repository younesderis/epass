                    <div class="col-xl-9 col-lg-8 col-md-8 col-sm-12 ">
                        <div class="row">
                            <div class="col-12">
                                <div class="px-3 px-res-0">
                                    <div
                                        class="section-title text-sm-title title-wide mb-1 no-after-title-wide dt-sl mb-2 px-res-1">
                                        <h2>نظرات</h2>
										<a class="mr-3 text-left" href="<?php echo URL;?>client/event/comment/excel/<?php echo $this->eventId;?>"><i class="mdi mdi-download"></i> خروجی اکسل</a>
									</div>   
									<?php echo $this->renderFeedBackMessages();?>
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
                    