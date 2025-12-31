	<?php				
		if(!empty($this->slides))
		{
			?>
				<section class="w3l-main-slider position-relative ltr">
					<div class="companies20-content">
						<div class="owl-one owl-carousel owl-theme" style="display:none;">
							<?php
								foreach($this->slides as $row)
								{
									if(!empty($row->pic1) and file_exists('upload/'.$row->pic1))
									{
										?>
									    	<div class="item">
												<li>
													<?php if(!empty($row->url)){?><a href="<?php if(!empty($row->url))echo urldecode($row->url);?>" title="<?php echo  $row->title; ?>" target="<?php echo $row->target ;?>"><?php } ?><img src="<?php echo URL.'upload/'.$row->pic1;?>" height="400px" width="100%"><?php if(!empty($row->url)){?></a><?php } ?>														
												</li>
											</div>									
										<?php
									}
								}
							?>
						</div>
					</div>
				</section>					
			<?php
		}
	?>		
	
	<?php				
		if(!empty($this->events))
		{
			?>
				<section class="w3l-latest-posts pt-lg-3 pt-0 pb-3">
					<div class="p-lg-5">
						<div class="row">
							<?php			
								foreach($this->events as $row)
								{
									?>
										<div class="col-lg-6 mb-3">
											<div class="blog-article-post height-full bg-color-three flex-wrap align-content-between">
												<?php if(!empty($row->pic1) and file_exists('upload/'.$row->pic1)){?><img src="<?php echo URL;?>upload/<?php echo $row->pic1;?>" alt="<?php echo $row->title; ?>" title="<?php echo $row->title; ?>" style="width:100%;max-height:250px"/><?php } ?>
												<div class="clearfix post-content pt-3">															  
													<h2 class="blog_post_title my-2 text-right h4"><?php echo $row->title; ?></h2>															  
													<?php echo (isset($row->description) and !empty($row->description))?htmlspecialchars_decode($row->description):null;?>
													<?php if(!empty($row->price)){?>
														<p>مبلغ ثبت نام: <strong><?php echo numberFormat($row->price)."تومان"?></strong></p>														
													<?php } ?>
													<?php 
														if(!empty($row->qty))
														{
															$qty = Auth::get("SELECT COUNT(id) AS qty FROM visitor WHERE eventId = :eventId",array(':eventId'=>$row->id));
															$qty = $row->qty - $qty->qty;
															?>
																<p>ظرفیت باقیمانده: <strong><?php echo (($qty>=0)?numberFormat($qty):0)."نفر"?></strong></p>																
															<?php 
														} 
													?>
												</div>
												<div class="clearfix my-2">		
													<?php if($row->active ==1){?>
														<a href="<?php echo URL.'home/view/register/'.$row->id; ?>" class="btn btn-light theme-button m-2">ثبت نام در رویداد</a>
													<?php													
													}else{
													?>
														<a href="javascript:;alert('ثبت نام این رویداد به اتمام رسیده است. زمان اجرای بعدی متعاقبا اعلام می شود.');" class="btn btn-light theme-button m-2">پایان زمان ثبت نام</a>
													<?php
													} 
													?>													
													<a href="<?php echo URL.'home/view/event/'.$row->id; ?>" class="btn btn-light theme-button m-2">جزییات رویداد</a>
												</div>
											</div>
										</div>	
									<?php
								}
							?>
						</div>
					</div>
				</section>
			<?php
		}
	?>	
	
	<?php				
		if(!empty($this->posts))
		{
			?>
				<section class="w3l-authors">
					<div class="testimonials pb-5">
						<div class="container py-lg-3">
							<div class="row">
							<?php			
								foreach($this->posts as $row)
								{
									?>
										<div class="col-lg-6">
											<div class="slider-info">
												<?php if(!empty($row->pic1) and file_exists('upload/'.$row->pic1)){?>
												<div class="img-circle">
													<a href="<?php echo URL.'home/view/page/'.$row->id; ?>"><?php if(!empty($row->pic1) and file_exists('upload/'.$row->pic1)){?><img src="<?php echo URL;?>upload/<?php echo $row->pic1;?>" alt="<?php echo $row->title; ?>" title="<?php echo $row->title; ?>" class="img-fluid" /><?php } ?></a>
												</div>
												<?php } ?>
												<div class="message">													 
													<a class="author-book-title" href="<?php echo URL.'home/view/page/'.$row->id; ?>"><?php echo $row->title; ?></a>
												</div>
											</div>
										</div>
																	
									<?php
								}
							
							?>
							</div>
						</div>
					</div>
				</section>
			<?php
		}
	?>
	
	