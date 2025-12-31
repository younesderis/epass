	<?php				
		if(!empty($this->slides))
		{
			?>
				<section class="w3l-main-slider position-relative ltr">
					<div class="companies20-content">
						<div class="owl-one owl-carousel owl-theme">
							<?php
								foreach($this->slides as $row)
								{
									if(!empty($row->pic1) and file_exists('upload/'.$row->pic1))
									{
										?>
											<div class="item">
												<li>
													<div class="slider-info" style="background:url(<?php echo URL.'upload/'.$row->pic1;?>) no-repeat center; background-size: cover;">
														<div class="banner-info">
															<div class="container">
																<div class="text-center">
																	<?php if(!empty($row->url)){?><a href="<?php if(!empty($row->url))echo urldecode($row->url);?>" title="<?php echo  $row->title; ?>" target="<?php echo $row->target ;?>" class="blog_post_title"><?php echo  $row->title; ?></a><?php } ?>
																</div>
															</div>
														</div>
													</div>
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
				<section class="w3l-blog">
					<div class="row no-gutters">
						<?php			
							foreach($this->events as $row)
							{
								?>
									<div class="col-lg-12 position-relative" style="background:url(<?php echo URL.'upload/'.$row->pic1;?>) no-repeat center; background-size: cover;">
										<div class="member-login-content text-center" style="min-height:400px">
											<div>
												<h3 class="my-3"><?php echo $row->title; ?></h3>
												<div class="text-center">
													<?php echo (isset($row->description) and !empty($row->description))?htmlspecialchars_decode($row->description):null;?>
													
												</div>
												<a href="<?php echo URL.'home/view/register/'.$row->id; ?>" class="btn btn-light theme-button my-2"><?php if($row->active ==1){echo 'ثبت نام در رویداد';}else{echo 'پایان زمان ثبت نام';} ?></a>
												<a href="<?php echo URL.'home/view/event/'.$row->id; ?>" class="btn btn-light theme-button my-2">جزییات رویداد</a>
											</div>
										</div>
									</div>									
								<?php
							}
						
						?>
					</div>
				</section>
			<?php
		}
	?>	
	
	<?php				
		if(!empty($this->events))
		{
			?>
				<section class="w3l-latest-posts pt-lg-5 pt-0 pb-5">
					<div class="pb-lg-3">
						<div class="row">
							<?php			
								foreach($this->events as $row)
								{
									?>
										<div class="col-lg-4">
											<div class="blog-article-post height-full bg-color-three d-flex flex-wrap align-content-between">
												<?php if(!empty($row->pic1) and file_exists('upload/'.$row->pic1)){?><img src="<?php echo URL;?>upload/<?php echo $row->pic1;?>" alt="<?php echo $row->title; ?>" title="<?php echo $row->title; ?>" class="img-fluid" /><?php } ?>
												<div class="post-content">															  
													<h3 class="blog_post_title my-2"><?php echo $row->title; ?></h3>															  
													<?php echo (isset($row->description) and !empty($row->description))?htmlspecialchars_decode($row->description):null;?>
												</div>
												<a href="<?php echo URL.'home/view/register/'.$row->id; ?>" class="btn btn-light theme-button my-2"><?php if($row->active ==1){echo 'ثبت نام در رویداد';}else{echo 'پایان زمان ثبت نام';} ?></a>
												<a href="<?php echo URL.'home/view/event/'.$row->id; ?>" class="btn btn-light theme-button my-2">جزییات رویداد</a>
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