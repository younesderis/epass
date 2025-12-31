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
									<div class="card-body px-lg-17">										
										<div class="row mb-5">
											    <div class="col-md-12">
													<div class="dt-sl py-3 my-3">
														<?php echo $this->renderFeedBackMessages();?>
														<div class="dt-sl dt-sn pt-4">                                           
															<form method="post">
																<div class="row">
																	<div class="col-md-3 mb-3">
																		<div class="form-row">
																			<select name="per_page" class="form-select pr-2">
																				<option value="10" <?php if(isset($_POST['per_page']) && $_POST['per_page'] == '10'){echo 'selected';}?>>10</option>
																				<option value="25" <?php if(isset($_POST['per_page']) && $_POST['per_page'] == '25'){echo 'selected';}?>>25</option>
																				<option value="50" <?php if(isset($_POST['per_page']) && $_POST['per_page'] == '50'){echo 'selected';}?>>50</option>
																				<option value="100" <?php if(isset($_POST['per_page']) && $_POST['per_page'] == '100'){echo 'selected';}?>>100</option>
																			</select>
																		</div>
																	</div>
																	<div class="col-md-9 mb-3">
																	   <div class="form-row">
																			<input 	type="text" 
																					name="cardId"
																					class="form-control form-control-solid pr-2"
																					placeholder="شناسه کارت"
																					value="<?php if(isset($_POST['cardId'])) echo $_POST['cardId'];?>"
																					onkeyup="justNumberAlphabet(this);"
																					maxlength="10"
																					autofocus
																					autocomplete="off" >
																		</div>
																	</div>	
																	<div class="col-md-6 mb-3">
																		<div class="form-row">	
																			<select name="eventId" class="form-select pr-2">
																				<option value="all" <?php if(isset($_POST['eventId']) && $_POST['eventId'] == 'all'){echo 'selected';}?>>همه رویدادها</option>
																				<?php 
																					$event = $this->event;
																					if(!empty($event))
																					{
																						foreach($event as $row)
																						{
																							?>
																								<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['eventId']) && $_POST['eventId']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																							<?php																	
																						}	
																					}																
																				?>
																			</select>
																		</div>	
																	</div>	
																	<div class="col-md-6 mb-3">
																		<div class="form-row">	
																			<select name="formId" class="form-select pr-2">
																				<option value="all" <?php if(isset($_POST['formId']) && $_POST['formId'] == 'all'){echo 'selected';}?>>همه فرم ها</option>
																				<?php 
																					$form = $this->form;
																					if(!empty($form))
																					{
																						foreach($form as $row)
																						{
																							?>
																								<option value="<?php echo $row->id; ?>" <?php if(isset($_POST['formId']) && $_POST['formId']== $row->id){echo 'selected';}?>><?php echo $row->title; ?></option>
																							<?php																	
																						}	
																					}																
																				?>
																			</select>
																		</div>	
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-4 mb-3">
																		<div class="form-row">
																			<input 	type="text"
																					name="firstName"
																					class="form-control form-control-solid pr-2"
																					placeholder="نام"
																					value="<?php if(isset($_POST['firstName'])) echo $_POST['firstName'];?>"																
																					autocomplete="off">
																		</div>
																	</div>
																	<div class="col-md-4 mb-3">
																		<div class="form-row">
																			<input 	type="text"
																					name="lastName"
																					class="form-control form-control-solid pr-2"
																					placeholder="نام خانوادگی"
																					value="<?php if(isset($_POST['lastName'])) echo $_POST['lastName'];?>"																
																					autocomplete="off">
																		</div>
																	</div>
																	<div class="col-md-4 mb-3">
																		<div class="form-row">
																			<input 	type="text"
																					name="mobile"
																					class="form-control form-control-solid pr-2"
																					placeholder="شماره موبایل"
																					value="<?php if(isset($_POST['mobile'])) echo $_POST['mobile'];?>"
																					onkeyup="justNumber(this);"
																					autocomplete="off">
																		</div>
																	</div>
																	 <div class="col-md-6 mb-3">
																		<div class="form-row">
																			<input 	type="text"
																					name="ofDate"
																					class="form-control form-control-solid pr-2"
																					placeholder="از تاریخ"
																					value="<?php if(isset($_POST['ofDate'])) echo $_POST['ofDate'];?>"
																					id="ofDate"
																					onkeyup="digit(this);" 																
																					autocomplete="off">
																			<script type="text/javascript">$("#ofDate").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>		
																		</div>
																	</div>
																	 <div class="col-md-6 mb-3">
																		<div class="form-row">
																			<input 	type="text"
																					name="toDate"
																					class="form-control form-control-solid pr-2"
																					placeholder="تا تاریخ"
																					value="<?php if(isset($_POST['toDate'])) echo $_POST['toDate'];?>"
																					id="toDate"
																					onkeyup="digit(this);"
																					autocomplete="off">
																			<script type="text/javascript">$("#toDate").persianDatepicker({formatDate: "YYYY/0M/0D",cellWidth:32,cellHeight:32,fontSize:18});</script>	
																		</div>
																	</div>
																</div>
																<div class="dt-sl">
																	<div class="form-row mt-3 justify-content-end">
																		<button type="submit" name="submit" class="btn btn-danger ml-2">
																			<i class="fa fa-search"></i> جستجو
																		</button>	
																		
																		<button type="submit" name="submit" value="excel" class="btn btn-danger ml-2">
																			<i class="fa fa-download"></i> اکسل
																		</button>	
																		
																	</div>
																</div>
															</form>
														</div>
													</div>
													<div class="dt-sl">
														<form method="post" id="form">
															<?php
																if(!empty($this->rows))
																{
																	?>
																		<div class="table-responsive">
																			<table class="table table-striped border gy-7 gs-7">
																				<thead>
																					<tr>
																						<th>#</th>	
																						<th>شماره موبایل</th>	
																						<th>فرم</th>
																						<th>رویداد</th>
																						<th>تاریخ ثبت</th>																	
																						<th></th>
																					</tr>
																				</thead>
																				<tbody>
																					<?php 
																						$j=0;
																						$k=0;
																						$page=1;
																						$per_page=10;
																						if(isset($_POST['per_page'])){$per_page=$_POST['per_page'];}
																						if(isset($_POST['page'])){$page=$_POST['page'];}
																						foreach($this->rows as $row)
																						{
																							$j++;
																							$k=($page-1)*$per_page+$j;
																							$info = Auth::info($row->mobile);
																							?>
																								<tr>
																									<td width="30px"><?php echo $k;?></td>
																									<td><?php echo $row->mobile;?><br><?php echo (!empty($info->first_name))?$info->first_name:'';?> <?php echo (!empty($info->last_name))?$info->last_name:'';?></td>
																									<td><?php echo Auth::form($row->form_id);?></td>
																									<td><?php echo Auth::event($row->event_id);?></td>
																									<td><?php echo (!empty($row->timestamp))?jdate('Y/m/d',$row->timestamp):''?></td>
																									<td class="text-end">
																										<a href="#" class="btn btn-sm btn-light btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">عملیات
																											<span class="svg-icon svg-icon-5 m-0">
																												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
																													<path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
																												</svg>
																											</span>
																										</a>
																										<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">
																											<div class="menu-item px-3">
																												<a href="<?php echo URL;?>client/report/vote/preview/<?php echo $row->uuid;?>" class="menu-link px-3">مشاهده</a>
																											</div>
																											<div class="menu-item px-3">
																												<a href="#" class="menu-link px-3" onclick="javascript:;return false;" data-bs-toggle="modal" data-bs-target="#trash<?php echo $row->uuid;?>">حذف</a>
																											</div>
																											
																										</div>
																									</td>																									
																								</tr>
																								<div class="modal fade" id="trash<?php echo $row->uuid;?>" tabindex="-1" role="dialog" aria-hidden="true">
																									<div class="modal-dialog" role="document">
																										<div class="modal-content">
																											<div class="modal-header">
																												<h5 class="modal-title mb-3">آیا مطمئنید که میخواهید حذف نمایید؟</h5>
																											</div>
																											<div class="modal-body">
																												<p></p>
																											</div>
																											<div class="modal-footer">
																												<button type="button" class="btn btn-danger ml-2" data-bs-dismiss="modal"><i class="fa fa-times-circle"></i> خیر</button>
																												<a  href="<?php echo URL;?>client/report/vote/trash/<?php echo $row->uuid;?>" class="btn btn-danger ml-2"><i class="fa fa-check-circle"></i> بله</a>
																											</div>
																										</div>
																									</div>
																								</div>
																							<?php
																						} 
																					?>
																				</tbody>
																			</table>
																		</div>																								
																	<?php							
																}
															?>
														</form>
													</div>	
												   <?php 
														if(!empty($this->rows))
														{
															$per_page= PAGGING;
															if(isset($_POST['per_page'])){$per_page=$_POST['per_page'];}
															if(isset($this->total) && $this->total > $per_page)
															{
																$pages=ceil($this->total/$per_page);
																?>
																	<div class="form-ui additional-info dt-sl dt-sn pt-4">
																		<form method="post" id="form-pagging">
																			 <div class="form-row">
																				<div class="col-md-2 col-xs-6">
																					<select name="page" class="form-select pr-2">
																						<?php for($i=1;$i<=$pages;$i++)
																						{
																							?>
																								<option value="<?php echo $i;?>" <?php if(isset($_POST['page']) and $_POST['page']==$i){echo 'selected';} ?>><?php echo $i;?></option>
																							<?php
																						}
																						?>
																					</select>
																					<input type="hidden" name="per_page" value="<?php if(isset($_POST['per_page'])){echo $_POST['per_page'];}else{echo $per_page;}?>">
																					<input type="hidden" name="cardId" value="<?php if(isset($_POST['cardId'])){echo $_POST['cardId'];}?>">
																					<input type="hidden" name="formId" value="<?php if(isset($_POST['formId'])){echo $_POST['formId'];}else{echo 'all';}?>">
																					<input type="hidden" name="eventId" value="<?php if(isset($_POST['eventId'])){echo $_POST['eventId'];}else{echo 'all';}?>">
																					<input type="hidden" name="firstName" value="<?php if(isset($_POST['firstName'])){echo $_POST['firstName'];}?>">
																					<input type="hidden" name="lastName" value="<?php if(isset($_POST['lastName'])){echo $_POST['lastName'];}?>">
																					<input type="hidden" name="mobile" value="<?php if(isset($_POST['mobile'])){echo $_POST['mobile'];}?>">
																					<input type="hidden" name="ofDate" value="<?php if(isset($_POST['ofDate'])){echo $_POST['ofDate'];}?>">
																					<input type="hidden" name="toDate" value="<?php if(isset($_POST['toDate'])){echo $_POST['toDate'];}?>">
																				</div>															
																			</div>
																		</form>
																		<script>$(document).ready(function(){$('select[name="page"]').change(function(){$('#form-pagging').submit();});});</script>		
																	</div>
																<?php
															}
														}
													?>	
												</div>                        
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>