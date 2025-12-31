					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">حساب کاربری</h1>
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
														<?php echo $this->renderFeedBackMessages();?>														
													<div class="dt-sl">
														<div class="row">
															<div class="col-12 py-3">
																<a  href="<?php echo URL;?>client/register/new" class="btn btn-danger ml-2"><i class="fa fa-plus"></i>  حساب کاربری جدید</a>
															</div>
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
																						<th>نام نام خانوادگی</th>
																						<th>نام کاربری</th>
																						<th>آخرین ورود</th>
																						<th>بروزرسانی</th>
																						<th>وضعیت</th>	
																						<th>نوع حساب کاربری</th>
																						<th>پیامک</th>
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
																						$status = array(0=>'غیرفعال', 1=>'فعال');
																						$type = array('admin'=>'مدیر', 'client'=>'اپراتور', 'user'=>'بازدید کننده');
																						$sms = array(0=>'غیرفعال', 1=>'قالب 1', 2=>'قالب 2', 3=>'قالب 3');
																						foreach($this->rows as $row)
																						{
																							$j++;
																							$k=($page-1)*$per_page+$j;	
																							?>
																								<tr>
																									<td width="30px"><?php echo $k;?></td>
																									<td><?php echo $row->user_fullname; ?></td>
																									<td><?php echo $row->user_name;?></td>
																									<td><?php if(isset($row->user_last_login_timestamp)) echo jdate('Y/m/d',$row->user_last_login_timestamp).'<br>'.jdate('H:i:s',$row->user_last_login_timestamp);?></td>
																									<td><?php if(isset($row->user_creation_timestamp)) echo jdate('Y/m/d',$row->user_creation_timestamp).'<br>'.jdate('H:i:s',$row->user_creation_timestamp);?></td>
																									<td><?php if(isset($status[$row->user_block])) echo $status[$row->user_block]; ?></td>	
																									<td><?php if(isset($type[$row->user_type])) echo $type[$row->user_type]; ?></td>
																									<td><?php if(isset($sms[$row->sms])) echo $sms[$row->sms]; ?></td>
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
																												<a href="<?php echo URL;?>client/register/edit/<?php echo md5($row->user_id);?>" class="menu-link px-3">ویرایش</a>
																											</div>
																											<div class="menu-item px-3">
																												<a href="<?php echo URL;?>client/register/password/<?php echo md5($row->user_id);?>" class="menu-link px-3">تغییر رمز عبور</a>
																											</div>
																											<div class="menu-item px-3">
																												<a href="#" class="menu-link px-3" onclick="javascript:;return false;" data-bs-toggle="modal" data-bs-target="#trash<?php echo md5($row->user_id);?>">حذف</a>
																											</div>
																											
																										</div>
																									</td>																									
																								</tr>
																								<div class="modal fade" id="trash<?php echo md5($row->user_id);?>" tabindex="-1" role="dialog" aria-hidden="true">
																									<div class="modal-dialog" role="document">
																										<div class="modal-content">
																											<div class="modal-header">
																												<h5 class="modal-title mb-3">آیا مطمئنید که میخواهید این حساب کاربری را حذف نمایید؟</h5>
																											</div>
																											<div class="modal-footer">
																												<button type="button" class="btn btn-danger ml-2" data-bs-dismiss="modal"><i class="fa fa-times-circle"></i> خیر</button>
																												<a  href="<?php echo URL;?>client/register/trash/<?php echo md5($row->user_id);?>" class="btn btn-danger ml-2"><i class="fa fa-check-circle"></i> بله</a>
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
																					<input type="hidden" name="destinationMobile" value="<?php if(isset($_POST['destinationMobile'])){echo $_POST['destinationMobile'];}?>">
																					<input type="hidden" name="visitorType" value="<?php if(isset($_POST['visitorType'])){echo $_POST['visitorType'];}else{echo 'all';}?>">
																					<input type="hidden" name="firstName" value="<?php if(isset($_POST['firstName'])){echo $_POST['firstName'];}?>">
																					<input type="hidden" name="lastName" value="<?php if(isset($_POST['lastName'])){echo $_POST['lastName'];}?>">
																					<input type="hidden" name="mobile" value="<?php if(isset($_POST['mobile'])){echo $_POST['mobile'];}?>">
																					<input type="hidden" name="ofDate" value="<?php if(isset($_POST['ofDate'])){echo $_POST['ofDate'];}?>">
																					<input type="hidden" name="toDate" value="<?php if(isset($_POST['toDate'])){echo $_POST['toDate'];}?>">
																				</div>															
																			</div>
																		</form>
																	</div>
																	<script>$(document).ready(function(){$('select[name="page"]').change(function(){$('#form-pagging').submit();});});</script>		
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
									