                    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">آمار</h1>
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
													<div class="dt-sl">
														<div class="row">
															<div class="col-12 py-3">
																<a  href="<?php echo URL;?>client/event/statistics/excel/<?php echo $this->eventId;?>" class="btn btn-danger ml-2"><i class="fa fa-download"></i> خروجی اکسل</a>
															</div>
														</div>
													</div>
													<div class="dt-sl py-3 my-3">
														<?php 
															$field = array('gender'=>'جنسیت','age'=>'سن','degree'=>'تحصیلات','fieldStudy'=>'رشته تحصیلی','favorite'=>'علاقمندی شما','reasonVisit'=>'دلیل مراجعه به ایونت','job'=>'شغل','partsVisit'=>'از کدام قسمت ها بازدید میکنید؟','friendship'=>'طریقه آشنایی با ایونت؟','province'=>'استان');
															foreach($field as $key=>$value)
															{
																$var = Auth::variables(0,$key);
																if(!empty($var))
																{
																	$sql = "SELECT COUNT(*) as total FROM visitor WHERE eventId = :eventId AND $key >0 GROUP BY eventId";
																	$param = array(':eventId'=>$this->eventId);
																	$result = Auth::get($sql,$param);
																	$total = (isset($result->total) and !empty($result->total))?$result->total:0;
																	
																	?>
																		<div class="dt-sl my-3">
																			<div class="table-responsive">
																				<table class="table table-striped border gy-7 gs-7">
																					<thead>
																						<tr>
																							<th><?php echo $value;?></th>																	
																							<th colspan="3"><?php echo $total; ?></th>
																						</tr>
																					</thead>
																					<thead>
																						<tr>
																							<th>عنوان</th>																	
																							<th>تعداد</th>
																							<th>درصد</th>	
																							<th></th>
																						</tr>
																					</thead>
																					<tbody>
																			
																						<?php
																							foreach($var as $row)
																							{
																								$sql = "SELECT COUNT(id) as total FROM visitor WHERE $key = :$key AND eventId = :eventId GROUP BY $key";
																								$param = array(':eventId'=>$this->eventId,":$key"=>$row->id);
																								$result = Auth::get($sql,$param);
																								$_total = (isset($result->total) and !empty($result->total))?$result->total:0;
																								$percent = (!empty($total) and !empty($_total))?@round($_total/$total,3)*100:0;
																								$background = 'bg-danger';
																								if($percent<=20){$background = 'bg-danger';}
																								elseif($percent<=40){$background = 'bg-warning';}
																								elseif($percent<=60){$background = 'bg-brand';}
																								elseif($percent<=80){$background = 'bg-info';}
																								elseif($percent<=100){$background = 'bg-success';}
																								?>
																									<tr>
																										<td><?php echo $row->title; ?></td>
																										<td><?php echo $_total; ?></td>
																										<td><?php echo $percent; ?>%</td>
																										<td>
																											<div class="progress">
																												<div class="progress-bar text-right <?php echo $background;?>" role="progressbar" style="width:<?php echo $percent;?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
																											</div>
																										</td>
																									</tr>																			
																								<?php																	
																							}
																						?>
																					</tbody>
																				</table>
																			</div>
																		</div>
																	<?php
																}
															}
														?>
													</div>													
                                                </div>										
											</div>
										</div>
                                        <div class="card-footer px-17">	                                          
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