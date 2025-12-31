                   <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">مسابقه</h1>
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
											<div class="row pt-4">                                          
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-2">
													<div class="form-row-title">
														<label class="fs-5 m-2">شناسه کارت</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																value="<?php echo (isset($this->row->card_id))?$this->row->card_id:'';?>"
																disabled >
                                                    </div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-2">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																value="<?php echo (isset($this->row->first_name))?$this->row->first_name:'';?>"
																disabled >
                                                    </div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-2">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام خانوادگی</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																value="<?php echo (isset($this->row->last_name))?$this->row->last_name:'';?>"
																disabled >
                                                    </div>															
												</div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-2">
													<div class="form-row-title">
														<label class="fs-5 m-2">کد ملی</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																value="<?php echo (isset($this->row->national_code))?$this->row->national_code:'';?>"
																disabled >
                                                    </div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-2">
													<div class="form-row-title">
														<label class="fs-5 m-2">شماره موبایل</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																value="<?php echo (isset($this->row->mobile))?$this->row->mobile:'';?>"
																disabled >
                                                    </div>															
												</div>
												<?php $visitorType = Auth::var('visitorType');?>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-2">
													<div class="form-row-title">
														<label class="fs-5 m-2">بازدید کننده</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																value="<?php echo (isset($visitorType[$this->row->visitor_type]))?$visitorType[$this->row->visitor_type]:'';?>"
																disabled >
                                                    </div>															
												</div>
                                            </div>
											<div class="row mt-4 pt-4">
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">جنسیت <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="gender" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['gender']) && empty($_POST['gender'])){echo 'selected';}?>></option>
															<?php 
																$gender = Auth::variables(0,'gender');
																if(!empty($gender))
																{
																	foreach($gender as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['gender']) && $_POST['gender']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																	
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">کشور <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="country" class="form-select pr-2">
															<?php 
																$country = Auth::variables(0,'country');
																if(!empty($country))
																{
																	foreach($country as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['country']) && $_POST['country']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																	
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">استان <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="province" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['province']) && empty($_POST['province'])){echo 'selected';}?>></option>
															<?php 
																$province = Auth::variables(0,'province');
																if(!empty($province))
																{
																	foreach($province as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['province']) && $_POST['province']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																	
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">شهر <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="city" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['city']) && empty($_POST['city'])){echo 'selected';}?>></option>
															<?php 
																if(!empty($_POST['province']))
																{
																	$city = Auth::variables($_POST['province'],'city');
																	if(!empty($city))
																	{
																		foreach($city as $row)
																		{
																			?>
																				<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['city']) && $_POST['city']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																			<?php																	
																		}
																	}	
																}																
															?>
														</select>
														<script>$(document).ready(function(){
															$('select[name="province"]').change(function(){$.ajax({type:"get",data:{province:$(this).val()},url:"<?php echo URL; ?>cronjob/city",success:function(data){$('select[name="city"]').html(data);}});});});</script>										
													</div>	
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">منطقه <span class="text-danger">*</span></label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="region"
																onkeyup="justNumber(this);"
																maxlength="2"
																value="<?php echo (isset($_POST['region']))?safe($_POST['region']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">محله <span class="text-danger">*</span></label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="district"
																autocomplete="off"																
																value="<?php echo (isset($_POST['district']))?safe($_POST['district']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">سن <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="age" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['age']) && empty($_POST['age'])){echo 'selected';}?>></option>
															<?php 
																$age = Auth::variables(0,'age');
																if(!empty($age))
																{
																	foreach($age as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['age']) && $_POST['age']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																	
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">تحصیلات <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="degree" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['degree']) && empty($_POST['degree'])){echo 'selected';}?>></option>
															<?php 
																$degree = Auth::variables(0,'degree');
																if(!empty($degree))
																{
																	foreach($degree as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['degree']) && $_POST['degree']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																																
															?>
														</select>
													</div>	
												</div>	
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">رشته تحصیلی <span class="text-danger">*</span></label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="fieldStudy"																
																value="<?php echo (isset($_POST['fieldStudy']))?safe($_POST['fieldStudy']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">علاقمندی شما <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="favorite" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['favorite']) && empty($_POST['favorite'])){echo 'selected';}?>></option>
															<?php 
																$favorite = Auth::variables(0,'favorite');
																if(!empty($favorite))
																{
																	foreach($favorite as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['favorite']) && $_POST['favorite']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																																
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">دلیل مراجعه به ایونت <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="reasonVisit" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['reasonVisit']) && empty($_POST['reasonVisit'])){echo 'selected';}?>></option>
															<?php 
																$reasonVisit = Auth::variables(0,'reasonVisit');
																if(!empty($reasonVisit))
																{
																	foreach($reasonVisit as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['reasonVisit']) && $_POST['reasonVisit']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																																
															?>
														</select>
													</div>	
												</div>												
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">شغل <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="job" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['job']) && empty($_POST['job'])){echo 'selected';}?>></option>
															<?php 
																$job = Auth::variables(0,'job');
																if(!empty($job))
																{
																	foreach($job as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['job']) && $_POST['job']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																																
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">از کدام قسمت ها بازدید میکنید؟ <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="partsVisit" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['partsVisit']) && empty($_POST['partsVisit'])){echo 'selected';}?>></option>
															<?php 
																$partsVisit = Auth::variables(0,'partsVisit');
																if(!empty($partsVisit))
																{
																	foreach($partsVisit as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['partsVisit']) && $_POST['partsVisit']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																																
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 mb-3">
													<div class="form-row-title">
                                                        <label class="fs-5 m-2">طریقه آشنایی با ایونت؟ <span class="text-danger">*</span></h3>
                                                    </div>
													<div class="form-row">	
														<select name="friendship" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['friendship']) && empty($_POST['friendship'])){echo 'selected';}?>></option>
															<?php 
																$friendship = Auth::variables(0,'friendship');
																if(!empty($friendship))
																{
																	foreach($friendship as $row)
																	{
																		?>
																			<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['friendship']) && $_POST['friendship']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																		<?php																	
																	}
																}																																
															?>
														</select>
													</div>	
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام کسب و کار شما <span class="text-danger">*</span></label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="jobName"
																autocomplete="off"																	
																value="<?php echo (isset($_POST['jobName']))?safe($_POST['jobName']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">آدرس محل کار <span class="text-danger">*</span></label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="jobAddress"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['jobAddress']))?safe($_POST['jobAddress']):'';?>">
                                                    </div>															
												</div>
											</div>											
											<div class="row mt-4 pt-4 shadow">
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">شماره واتساپ</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="whatsapp"
																onkeyup="justNumber(this);"
																maxlength="14"
																autocomplete="off"	
																value="<?php echo (isset($_POST['whatsapp']))?safe($_POST['whatsapp']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">شماره تلگرام</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="telegram"
																onkeyup="justNumber(this);"
																maxlength="14"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['telegram']))?safe($_POST['telegram']):'';?>">
                                                    </div>															
												</div>												
											   <div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام پدر</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="fathertName"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['fathertName']))?safe($_POST['fathertName']):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تاریخ تولد <span class="text-danger">*</span></label>
														<input  type="text" 
																name="birthday"																
																class="form-control form-control-solid pr-2"
																id="birthday"
																autocomplete="off"																
																value="<?php echo (isset($_POST['birthday']))?safe($_POST['birthday']):'';?>"
																onkeyup="digit(this);">
														<script type="text/javascript">$("#birthday").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>	
                                                    </div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">شماره شناسنامه</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="identityNo"
																autocomplete="off"	
																value="<?php echo (isset($_POST['identityNo']))?safe($_POST['identityNo']):'';?>">
                                                    </div>															
												</div>	
												
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">محل تولد</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="placeBirthday"
																autocomplete="off"	
																value="<?php echo (isset($_POST['placeBirthday']))?safe($_POST['placeBirthday']):'';?>">
                                                    </div>															
												</div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تلفن ثابت</label>
														<input 	type="text" 
																class="form-control form-control-solid pr-2"
																name="phone"
																onkeyup="justNumber(this);"
																maxlength="11"		
																autocomplete="off"	
																value="<?php echo (isset($_POST['phone']))?safe($_POST['phone']):'';?>">
                                                    </div>															
												</div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">ایمیل</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="email"
																onkeyup="digit(this);"
																autocomplete="off"	
																value="<?php echo (isset($_POST['email']))?safe($_POST['email']):'';?>">
                                                    </div>															
												</div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">مباشر/شریک</h3>
													</div>
													<div class="form-row mt-2">
														<select name="partner" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['partner']) && empty($_POST['partner'])){echo 'selected';}?>></option>
															<option value="دارد" <?php if(isset($_POST['partner']) && $_POST['partner'] == 'دارد'){echo 'selected';}?>>دارد</option>
															<option value="ندارد" <?php if(isset($_POST['partner']) && $_POST['partner'] == 'ندارد'){echo 'selected';}?>>ندارد</option>
														</select>
                                                    </div>											
												</div>												
                                            </div>
											<div class="row mt-4 pt-4 shadow">
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام شرکت</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="companyName"
																autocomplete="off"	
																value="<?php echo (isset($_POST['companyName']))?safe($_POST['companyName']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">شناسه ملی</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="companyNationalId"
																onkeyup="justNumber(this);"
																autocomplete="off"	
																value="<?php echo (isset($_POST['companyNationalId']))?safe($_POST['companyNationalId']):'';?>">
                                                    </div>															
												</div>												
											    <div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">نحوه آشنایی</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="introduce"
																autocomplete="off"	
																value="<?php echo (isset($_POST['introduce']))?safe($_POST['introduce']):'';?>">
													</div>															
												</div>	
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">نوع شرکت</h3>
													</div>
													<div class="form-row mt-2">
														<select name="companyType" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['companyType']) && empty($_POST['companyType'])){echo 'selected';}?>></option>
															<option value="سهامی_خاص" <?php if(isset($_POST['companyType']) && $_POST['companyType'] == 'سهامی_خاص'){echo 'selected';}?>>سهامی خاص</option>
															<option value="سهامی_عام" <?php if(isset($_POST['companyType']) && $_POST['companyType'] == 'سهامی_عام'){echo 'selected';}?>>سهامی عام</option>
															<option value="مسئولیت_محدود" <?php if(isset($_POST['companyType']) && $_POST['companyType'] == 'مسئولیت_محدود'){echo 'selected';}?>>مسئولیت محدود</option>
															<option value="تضامنی" <?php if(isset($_POST['companyType']) && $_POST['companyType'] == 'تضامنی'){echo 'selected';}?>>تضامنی</option>
															<option value="تعاونی" <?php if(isset($_POST['companyType']) && $_POST['companyType'] == 'تعاونی'){echo 'selected';}?>>تعاونی</option>
														</select>
													</div>											
												</div>												
                                            </div>	
											<div class="row mt-4 pt-4 shadow">
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">مساحت دفتر فروش</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="saleOfficeArea"
																onkeyup="justNumber(this);"
																autocomplete="off"	
																value="<?php echo (isset($_POST['saleOfficeArea']))?safe($_POST['saleOfficeArea']):'';?>">
                                                    </div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">مساحت فروشگاه</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="shoppingCenterArea"
																onkeyup="justNumber(this);"
																autocomplete="off"	
																value="<?php echo (isset($_POST['shoppingCenterArea']))?safe($_POST['shoppingCenterArea']):'';?>">
                                                    </div>															
												</div>												
											    <div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">مساحت انبار</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="warehouseArea"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['warehouseArea']))?safe($_POST['warehouseArea']):'';?>">
													</div>															
												</div>	
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام دفتر فروش/فروشگاه/انبار</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="officeName"
																autocomplete="off"	
																value="<?php echo (isset($_POST['officeName']))?safe($_POST['officeName']):'';?>">
													</div>															
												</div>	
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">مالکیت فروش/فروشگاه/انبار</h3>
													</div>
													<div class="form-row mt-2">
														<select name="officeOwner" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['officeOwner']) && empty($_POST['officeOwner'])){echo 'selected';}?>></option>
															<option value="سرقفلی" <?php if(isset($_POST['officeOwner']) && $_POST['officeOwner'] == 'سرقفلی'){echo 'selected';}?>>سرقفلی</option>
															<option value="مالکیت" <?php if(isset($_POST['officeOwner']) && $_POST['officeOwner'] == 'مالکیت'){echo 'selected';}?>>مالکیت</option>
															<option value="استیجاری" <?php if(isset($_POST['officeOwner']) && $_POST['officeOwner'] == 'استیجاری'){echo 'selected';}?>>استیجاری</option>
														</select>
													</div>											
												</div>	
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تاریخ شروع اجاره</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="startRent"
																id="startRent"
																onkeyup="digit(this);"
																autocomplete="off"	
																value="<?php echo (isset($_POST['startRent']))?safe($_POST['startRent']):'';?>">
														<script type="text/javascript">$("#startRent").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>	
                                                    </div>															
												</div>	
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تاریخ پایان اجاره</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="endRent"
																id="endRent"
																onkeyup="digit(this);"
																autocomplete="off"	
																value="<?php echo (isset($_POST['endRent']))?safe($_POST['endRent']):'';?>">
														<script type="text/javascript">$("#endRent").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>	
                                                    </div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">سال تاسیس فروشگاه/دفتر فروش</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="establishedYear"	
																onkeyup="justNumber(this);"
																maxlength="4"
																autocomplete="off"	
																value="<?php echo (isset($_POST['establishedYear']))?safe($_POST['establishedYear']):'';?>">
													</div>															
												</div>
												<div class="col-md-8 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">آدرس</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="officeAddress"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['officeAddress']))?safe($_POST['officeAddress']):'';?>">
													</div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">گروه فعالیت</h3>
													</div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="activityGroup[]" value="سبک" class="form-check-input" id="activityGroup1" <?php echo (!empty($_POST['activityGroup']) and in_array('سبک',$_POST['activityGroup']))?'checked':'';?>>
                                                            <label class="form-check-label" for="activityGroup1">
                                                               سبک 
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="activityGroup[]" value="سنگین" class="form-check-input" id="activityGroup2" <?php echo (!empty($_POST['activityGroup']) and in_array('سنگین',$_POST['activityGroup']))?'checked':'';?>>
                                                            <label class="form-check-label" for="activityGroup2">
                                                               سنگین
                                                            </label>
                                                        </div>
                                                    </div>
													 <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="activityGroup[]" value="کشاورزی" class="form-check-input" id="activityGroup3" <?php echo (!empty($_POST['activityGroup']) and in_array('کشاورزی',$_POST['activityGroup']))?'checked':'';?>>
                                                            <label class="form-check-label" for="activityGroup3">
                                                               کشاورزی
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">نوع خودرو</h3>
													</div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="machineGroup[]" value="سایپا" class="form-check-input" id="machineGroup1" <?php echo (!empty($_POST['machineGroup']) and in_array('سایپا',$_POST['machineGroup']))?'checked':'';?>>
                                                            <label class="form-check-label" for="machineGroup1">
                                                               سایپا 
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="machineGroup[]" value="ایران_خودرو" class="form-check-input" id="machineGroup2" <?php echo (!empty($_POST['machineGroup']) and in_array('ایران_خودرو',$_POST['machineGroup']))?'checked':'';?>>
                                                            <label class="form-check-label" for="machineGroup2">
                                                               ایران خودرو
                                                            </label>
                                                        </div>
                                                    </div>
													 <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="machineGroup[]" value="سایر"  class="form-check-input" id="machineGroup3" <?php echo (!empty($_POST['machineGroup']) and in_array('سایر',$_POST['machineGroup']))?'checked':'';?>>
                                                            <label class="form-check-label" for="machineGroup3">
                                                               سایر
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">امکانات فروشگاه</h3>
													</div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="storeFacilities[]" value="سیستم_حسابداری" class="form-check-input" id="storeFacilities1" <?php echo (!empty($_POST['storeFacilities']) and in_array('سیستم_حسابداری',$_POST['storeFacilities']))?'checked':'';?>>
                                                            <label class="form-check-label" for="storeFacilities1">
                                                               سیستم حسابداری 
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="storeFacilities[]" value="سیستم_کنترل_موجودی"  class="form-check-input" id="storeFacilities2" <?php echo (!empty($_POST['storeFacilities']) and in_array('سیستم_کنترل_موجودی',$_POST['storeFacilities']))?'checked':'';?>>
                                                            <label class="form-check-label" for="storeFacilities2">
                                                              سیستم کنترل موجودی
                                                            </label>
                                                        </div>
                                                    </div>
													 <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="storeFacilities[]" value="سایر" class="form-check-input" id="storeFacilities3" <?php echo (!empty($_POST['storeFacilities']) and in_array('سایر',$_POST['storeFacilities']))?'checked':'';?>>
                                                            <label class="form-check-label" for="storeFacilities3">
                                                               سایر
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تعداد خودرو توزیع</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="numberDistributionVehicles"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['numberDistributionVehicles']))?safe($_POST['numberDistributionVehicles']):'';?>">
													</div>															
												</div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تعداد پرسنل</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="numberStaff"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['numberStaff']))?safe($_POST['numberStaff']):'';?>">
													</div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تعداد بازاریاب</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="numberMarketers"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['numberMarketers']))?safe($_POST['numberMarketers']):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تعداد کارکنان فروش</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="numberSalesStaff"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['numberSalesStaff']))?safe($_POST['numberSalesStaff']):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تعداد کارکنان مالی</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="numberFinancialStaff"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['numberFinancialStaff']))?safe($_POST['numberFinancialStaff']):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">محدوده جغرافیایی فعالیت(توزیع محصولات)</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="geographicalScopeActivity"
																autocomplete="off"	
																value="<?php echo (isset($_POST['geographicalScopeActivity']))?safe($_POST['geographicalScopeActivity']):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تعداد مشتریان شبکه توزیع</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="numberDistributionNetworkCustomers"
																onkeyup="justNumber(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['numberDistributionNetworkCustomers']))?safe($_POST['numberDistributionNetworkCustomers']):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">ارزش ریالی کالای موجود(تخمینی)</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="valueAvailableGoods"
																onkeyup="format(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['valueAvailableGoods']))?numberFormat(safe($_POST['valueAvailableGoods'])):'';?>">
													</div>															
												</div>
												<div class="col-md-6 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">میزان ریالی کل خرید سال گذشته</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="amountPurchasedLastYear"
																onkeyup="format(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['amountPurchasedLastYear']))?numberFormat(safe($_POST['amountPurchasedLastYear'])):'';?>">
													</div>															
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">برندهای موجود در سیستم توزیع</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="brandsAvailableDistributionSystem"
																autocomplete="off"	
																value="<?php echo (isset($_POST['brandsAvailableDistributionSystem']))?safe($_POST['brandsAvailableDistributionSystem']):'';?>">
													</div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">تجربه فروش محصولات شرکت</h3>
													</div>
													<div class="form-row mt-2">
														<select name="experienceSelling" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['experienceSelling']) && empty($_POST['experienceSelling'])){echo 'selected';}?>></option>
															<option value="دارد" <?php if(isset($_POST['experienceSelling']) && $_POST['experienceSelling'] == 'دارد'){echo 'selected';}?>>دارد</option>
															<option value="ندارد" <?php if(isset($_POST['experienceSelling']) && $_POST['experienceSelling'] == 'ندارد'){echo 'selected';}?>>ندارد</option>
														</select>
                                                    </div>											
												</div>
												<div class="col-md-8 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">نام گروه های کالا</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="nameProductGroups"
																autocomplete="off"	
																value="<?php echo (isset($_POST['nameProductGroups']))?safe($_POST['nameProductGroups']):'';?>">
													</div>															
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">منبع خرید محصولات شرکت</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="sourceBuyingProducts"
																autocomplete="off"	
																value="<?php echo (isset($_POST['sourceBuyingProducts']))?safe($_POST['sourceBuyingProducts']):'';?>">
													</div>															
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">نحوه فروش</h3>
													</div>
													<div class="form-row mt-2">
														<select name="salesMethod" class="form-select pr-2">
															<option value="" <?php if(isset($_POST['salesMethod']) && empty($_POST['salesMethod'])){echo 'selected';}?>></option>
															<option value="کلی" <?php if(isset($_POST['salesMethod']) && $_POST['salesMethod'] == 'کلی'){echo 'selected';}?>>کلی</option>
															<option value="جزئی" <?php if(isset($_POST['salesMethod']) && $_POST['salesMethod'] == 'جزئی'){echo 'selected';}?>>جزئی</option>
															<option value="هردو" <?php if(isset($_POST['salesMethod']) && $_POST['salesMethod'] == 'هردو'){echo 'selected';}?>>هردو</option>
														</select>
                                                    </div>											
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">امکان ارائه تضامن</h3>
													</div>
													<div class="form-row mt-2">
														<select name="possibilityGuarantee" class="form-control form-control-solid pr-2">
															<option value="" <?php if(isset($_POST['possibilityGuarantee']) && empty($_POST['possibilityGuarantee'])){echo 'selected';}?>></option>
															<option value="دارد" <?php if(isset($_POST['possibilityGuarantee']) && $_POST['possibilityGuarantee'] == 'دارد'){echo 'selected';}?>>دارد</option>
															<option value="ندارد" <?php if(isset($_POST['possibilityGuarantee']) && $_POST['possibilityGuarantee'] == 'ندارد'){echo 'selected';}?>>ندارد</option>
														</select>
                                                    </div>											
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">ارزش ریالی حدودی تضامن</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="valueGuarantee"
																onkeyup="format(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['valueGuarantee']))?numberFormat(safe($_POST['valueGuarantee'])):'';?>">
													</div>															
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">هدف و برنامه جهت اخذ نمایندگی</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="purposePlanObtainRepresentation"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['purposePlanObtainRepresentation']))?safe($_POST['purposePlanObtainRepresentation']):'';?>">
													</div>															
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-4">
													<div class="form-row-title">
														<label class="fs-5 m-2">تخمین خرید ریالی ماهیانه از محصولات شرکت(در صورت اخذ نمایندگی)</label>
														<input  type="text" 
																class="form-control form-control-solid pr-2"
																name="estimatedMonthlyPurchases"
																onkeyup="format(this);"	
																autocomplete="off"	
																value="<?php echo (isset($_POST['estimatedMonthlyPurchases']))?numberFormat(safe($_POST['estimatedMonthlyPurchases'])):'';?>">
													</div>															
												</div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">نوع تضامن</h3>
													</div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="typeGuarantee[]" value="وثیقه_ملکی" class="form-check-input" id="typeGuarantee1" <?php echo (!empty($_POST['typeGuarantee']) and in_array('وثیقه_ملکی',$_POST['typeGuarantee']))?'checked':'';?>>
                                                            <label class="form-check-label" for="typeGuarantee1">
                                                              وثیقه ملکی
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="typeGuarantee[]" value="ضمانت_نامه_بانکی" class="form-check-input" id="typeGuarantee2" <?php echo (!empty($_POST['typeGuarantee']) and in_array('ضمانت_نامه_بانکی',$_POST['typeGuarantee']))?'checked':'';?>>
                                                            <label class="form-check-label" for="typeGuarantee2">
                                                              ضمانت نامه بانکی
                                                            </label>
                                                        </div>
                                                    </div>													
                                                </div>
												<div class="col-md-12 fv-row fv-plugins-icon-container mb-4">
                                                    <div class="form-row-title">
														<label class="fs-5 m-2">مدارک شاهد جهت صفحه گذاری</h3>
													</div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="documents[]" value="معرفی_نامه_اتحادیه" class="form-check-input" id="documents1" <?php echo (!empty($_POST['documents']) and in_array('معرفی_نامه_اتحادیه',$_POST['documents']))?'checked':'';?>>
                                                            <label class="form-check-label" for="documents1">
                                                              معرفی نامه اتحادیه
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="documents[]" value="پروانه_کسب" class="form-check-input" id="documents2" <?php echo (!empty($_POST['documents']) and in_array('پروانه_کسب',$_POST['documents']))?'checked':'';?>>
                                                            <label class="form-check-label" for="documents2">
                                                              پروانه کسب
                                                            </label>
                                                        </div>
                                                    </div>
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="documents[]" value="گواهی_عدم_سوء_پیشینه" class="form-check-input" id="documents3" <?php echo (!empty($_POST['documents']) and in_array('گواهی_عدم_سوء_پیشینه',$_POST['documents']))?'checked':'';?>>
                                                            <label class="form-check-label" for="documents3">
                                                             گواهی عدم سوء پیشینه
                                                            </label>
                                                        </div>
                                                    </div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="documents[]" value="آگهی_تاسیس" class="form-check-input" id="documents4" <?php echo (!empty($_POST['documents']) and in_array('آگهی_تاسیس',$_POST['documents']))?'checked':'';?>>
                                                            <label class="form-check-label" for="documents4">
                                                              آگهی تاسیس
                                                            </label>
                                                        </div>
                                                    </div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="documents[]" value="روزنامه_رسمی" class="form-check-input" id="documents5" <?php echo (!empty($_POST['documents']) and in_array('روزنامه_رسمی',$_POST['documents']))?'checked':'';?>>
                                                            <label class="form-check-label" for="documents5">
                                                              روزنامه رسمی
                                                            </label>
                                                        </div>
                                                    </div>	
													<div class="form-row mt-2">
                                                        <div class="form-check form-check-custom form-check-solid mt-2">
                                                            <input type="checkbox" name="documents[]" value="گواهی_ارزش_افزوده" class="form-check-input" id="documents6" <?php echo (!empty($_POST['documents']) and in_array('گواهی_ارزش_افزوده',$_POST['documents']))?'checked':'';?>>
                                                            <label class="form-check-label" for="documents6">
                                                              گواهی ارزش افزوده
                                                            </label>
                                                        </div>
                                                    </div>														
                                                </div>
                                            </div>
										</div>				
																				
										<div class="card-footer px-17">					
											<input type="hidden" name="token" value="<?php echo token();?>">
											<input type="hidden" name="id" value="<?php echo $this->row->id;?>">
											<button type="submit" name="submit" value="submit" class="btn btn-danger">
												<span class="indicator-label"><i class="fa fa-save"></i> ذخیره</span>
											</button>
											<a href="<?php echo URL; ?>client/additionalInformation" class="btn btn-danger">
												<i class="fa fa-arrow-right"></i> بازگشت
											</a>
										</div>			
									</form>
								</div>
							</div>
						</div>
					</div> 
				  
                    