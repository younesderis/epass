     						<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
								<div class="toolbar" id="kt_toolbar">
									<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
										<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
											<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">نظرسنجی</h1>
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
												       
														<?php $description = Auth::get("SELECT description FROM form WHERE  id = :id",array(':id'=>$this->id));	echo (!empty($description->description))?htmlspecialchars_decode($description->description):null;?>
														                             
														<?php
															$form = Auth::get("SELECT survey FROM event WHERE  id = :id",array(':id'=>Auth::setting('currentEvent')));
															
															$fieldset = Auth::get("SELECT id,title FROM form_fieldset WHERE status = 1 AND id IN (SELECT fieldset_id FROM form_field WHERE form_id = :form_id AND status = 1 AND root = 0 GROUP BY fieldset_id) ORDER BY sort_order DESC",array(':form_id'=>$this->id),true);
															if(!empty($fieldset))
															{
																foreach($fieldset as $row)
																{
																	echo '<div class="section-title text-sm-title title-wide mb-1 no-after-title-wide dt-sl mb-2 px-res-1"><h2>'.$row->title.'</h2></div>';
																	$field = Auth::get("SELECT id,title,field_type,description,validation FROM form_field WHERE status = 1 AND root = 0 AND form_id = :form_id AND fieldset_id = :fieldset_id ORDER BY sort_order DESC",array(':form_id'=>$this->id,':fieldset_id'=>$row->id),true);
																	if(!empty($field))
																	{
																		foreach($field as $row)
																		{
																			$validation = (!empty($row->validation) and is_array(json_decode($row->validation,true)))?json_decode($row->validation,true):array();
																			if($row->field_type =='text')
																			{
																				?>
																					<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																						<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																						<input  type="text" 
																								class="form-control form-control-solid"
																								<?php echo (in_array('mobile',$validation))?'onkeyup="justNumber(this)"':'';?>
																								<?php echo (in_array('mobile',$validation))?'maxlength="11"':'';?>
																								<?php echo (in_array('nationalcode',$validation))?'onkeyup="justNumber(this)"':'';?>
																								<?php echo (in_array('nationalcode',$validation))?'maxlength="10"':'';?>
																								name="<?php echo $row->id; ?>"
																								autocomplete="off"
																								value="<?php echo (isset($_POST[$row->id]))?safe($_POST[$row->id]):'';?>">
																								<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																					</div>
																				<?php
																			}
																			if($row->field_type =='date')
																			{
																				?>
																					<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																						<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																						<input  type="text" 
																								class="form-control form-control-solid"
																								name="<?php echo $row->id; ?>"
																								id="date<?php echo $row->id; ?>"
																								autocomplete="off"
																								value="<?php echo (isset($_POST[$row->id]))?safe($_POST[$row->id]):'';?>">
																								<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																					</div>
																					<script type="text/javascript">$("#date<?php echo $row->id; ?>").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>		
															
																				<?php
																			}
																			if($row->field_type =='textarea')
																			{
																				?>
																					<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																						<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																						<textarea class="form-control form-control-solid" name="<?php echo $row->id; ?>"><?php echo (isset($_POST[$row->id]))?safe($_POST[$row->id]):'';?></textarea> 
																						<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>	
																					</div>	
																				<?php
																			}
																			
																			if($row->field_type =='select')
																			{
																				?>
																					<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																						<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																						<select name="<?php echo $row->id; ?>" class="form-select">
																							<?php 
																								$options = Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = :root ORDER BY sort_order DESC",array(':root'=>$row->id),true);
																								if(!empty($options))
																								{
																									foreach($options as $option)
																									{
																										?>
																											<option value="<?php echo $option->id; ?>" <?php if(isset($_POST[$row->id]) and $_POST[$row->id] == $option->id){echo 'selected';}?>><?php echo $option->title; ?></option>
																										<?php																	
																									}	
																								}																						
																							?>
																						</select>
																						<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																					</div>	
																				<?php
																			}
																			
																			if($row->field_type =='checkbox')
																			{
																				?>
																					<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																						<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																												
																						<?php 
																							$options = Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = :root ORDER BY sort_order DESC",array(':root'=>$row->id),true);
																							if(!empty($options))
																							{
																								foreach($options as $option)
																								{
																									?>
																										<div class="form-check form-check-custom form-check-solid">
																											<div class="mt-2">
																												<input class="form-check-input" type="checkbox" name="<?php echo $row->id; ?>[]" value="<?php echo $option->id; ?>" class="custom-control-input" id="<?php echo $option->id; ?>" <?php echo (isset($_POST[$row->id]) and in_array($option->id,$_POST[$row->id]))?'checked':''; ?>>
																												<label class="form-check-label" for="<?php echo $option->id; ?>"><?php echo $option->title; ?></label>
																											</div>
																										</div>
																									<?php																	
																								}
																								echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':'';
																							}
																						?>
																					</div>	
																				<?php
																			}
																			
																			if($row->field_type =='radio')
																			{
																				?>
																					<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																						<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																						<?php 
																							$options = Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = :root ORDER BY sort_order DESC",array(':root'=>$row->id),true);
																							if(!empty($options))
																							{
																								foreach($options as $option)
																								{
																									?>
																										<div class="form-check form-check-custom form-check-solid">
																											<div class="mt-2">
																												<input class="form-check-input" type="radio" name="<?php echo $row->id; ?>" value="<?php echo $option->id; ?>" class="custom-control-input" id="<?php echo $option->id; ?>" <?php echo (isset($_POST[$row->id]) and $_POST[$row->id] == $option->id)?'checked':''; ?>>
																												<label class="form-check-label" for="<?php echo $option->id; ?>"><?php echo $option->title; ?></label>
																											</div>
																										</div>
																									<?php																	
																								}
																								echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':'';
																							}																						
																						?>
																					</div>	
																				<?php
																			}
																		}
																	}
																}
															}
															
															$field = Auth::get("SELECT id,title,field_type,description,validation FROM form_field WHERE status = 1 AND root = 0 AND form_id = :form_id AND fieldset_id = 0 ORDER BY sort_order DESC",array(':form_id'=>$this->id),true);
															if(!empty($field))
															{
																foreach($field as $row)
																{
																	$validation = (!empty($row->validation) and is_array(json_decode($row->validation,true)))?json_decode($row->validation,true):array();
																	if($row->field_type =='text')
																	{
																		?>
																			<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																				<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																				<input  type="text" 
																						class="form-control form-control-solid"
																						<?php echo (in_array('mobile',$validation))?'onkeyup="justNumber(this)"':'';?>
																						<?php echo (in_array('mobile',$validation))?'maxlength="11"':'';?>
																						<?php echo (in_array('nationalcode',$validation))?'onkeyup="justNumber(this)"':'';?>
																						<?php echo (in_array('nationalcode',$validation))?'maxlength="10"':'';?>
																						name="<?php echo $row->id; ?>"
																						autocomplete="off"
																						value="<?php echo (isset($_POST[$row->id]))?safe($_POST[$row->id]):'';?>">
																						<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																			</div>
																		<?php
																	}
																	if($row->field_type =='date')
																	{
																		?>
																			<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																				<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																				<input  type="text" 
																						class="form-control form-control-solid"
																						name="<?php echo $row->id; ?>"
																						id="date<?php echo $row->id; ?>"
																						autocomplete="off"
																						value="<?php echo (isset($_POST[$row->id]))?safe($_POST[$row->id]):'';?>">
																						<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																			</div>
																			<script type="text/javascript">$("#date<?php echo $row->id; ?>").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>		
																		<?php
																	}
																	if($row->field_type =='textarea')
																	{
																		?>
																			<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																				<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																				<textarea class="form-control form-control-solid" name="<?php echo $row->id; ?>"><?php echo (isset($_POST[$row->id]))?safe($_POST[$row->id]):'';?></textarea>  
																				<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																			</div>	
																		<?php
																	}
																			
																	if($row->field_type =='select')
																	{
																		?>
																			<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																				<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																				<select name="<?php echo $row->id; ?>" class="form-select">
																					<?php 
																						$options = Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = :root ORDER BY sort_order DESC",array(':root'=>$row->id),true);
																						if(!empty($options))
																						{
																							foreach($options as $option)
																							{
																								?>
																									<option value="<?php echo $option->id; ?>" <?php if(isset($_POST[$row->id]) and $_POST[$row->id] == $option->id){echo 'selected';}?>><?php echo $option->title; ?></option>
																								<?php																	
																							}	
																						}																						
																					?>
																				</select>
																				<?php echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':''; ?>
																			</div>	
																		<?php
																	}
																			
																	if($row->field_type =='checkbox')
																	{
																		?>
																			<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																				<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																				<?php 
																					$options = Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = :root ORDER BY sort_order DESC",array(':root'=>$row->id),true);
																					if(!empty($options))
																					{
																						foreach($options as $option)
																						{
																							?>
																								<div class="form-check form-check-custom form-check-solid">
																									<div class="mt-2">
																										<input class="form-check-input" type="checkbox" name="<?php echo $row->id; ?>[]" value="<?php echo $option->id; ?>" class="custom-control-input" id="<?php echo $option->id; ?>" <?php echo (isset($_POST[$row->id]) and in_array($option->id,$_POST[$row->id]))?'checked':''; ?>>
																										<label class="form-check-label" for="<?php echo $option->id; ?>"><?php echo $option->title; ?></label>
																									</div>
																								</div>
																							<?php																	
																						}
																						echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':'';
																					}																						
																				?>
																			</div>	
																		<?php
																	}
																			
																	if($row->field_type =='radio')
																	{
																		?>
																			<div class="col-md-12 fv-row fv-plugins-icon-container m-5">
																				<label class="fs-5 m-2"><?php echo $row->title; ?> <?php echo (in_array('require',$validation))?'<span class="text-danger">*</span>':'';?></label>
																				<?php 
																					$options = Auth::get("SELECT id,title FROM form_field WHERE status = 1 AND root = :root ORDER BY sort_order DESC",array(':root'=>$row->id),true);
																					if(!empty($options))
																					{
																						foreach($options as $option)
																						{
																							?>
																								<div class="form-check form-check-custom form-check-solid">
																									<div class="mt-2">
																										<input class="form-check-input" type="radio" name="<?php echo $row->id; ?>" value="<?php echo $option->id; ?>" class="custom-control-input" id="<?php echo $option->id; ?>" <?php echo (isset($_POST[$row->id]) and $_POST[$row->id] == $option->id)?'checked':''; ?>>
																										<label class="form-check-label" for="<?php echo $option->id; ?>"><?php echo $option->title; ?></label>
																									</div>
																								</div>
																							<?php																	
																						}
																						echo (!empty($row->description))?'<span class="pt-3 size-11px">'.$row->description.'</span>':'';
																					}																						
																				?>
																			</div>	
																		<?php
																	}
																}
															}
														?>
													
													</div>
												</div>
												<div class="card-footer px-17">					
													<input type="hidden" name="token" value="<?php echo token();?>">
													<input type="hidden" name="id" value="<?php echo $this->row->id;?>">
													<button type="submit" name="submit" value="submit" class="btn btn-danger">
														<span class="indicator-label"><i class="fa fa-save"></i> ذخیره</span>
													</button>
													<a href="<?php echo URL; ?>home/event" class="btn btn-danger">
														<i class="fa fa-arrow-right"></i> بازگشت
													</a>
												</div>											  
											</form>
										</div>
									</div>
								</div>
							</div>    
                    