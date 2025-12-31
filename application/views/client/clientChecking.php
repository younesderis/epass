					<script src="<?php echo URL; ?>public/assets/js/html5-qrcode.min.js"></script>
					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">جستجو</h1>
									<span class="h-20px border-gray-300 border-start mx-4"></span>
								</div>
							</div>
						</div>
						<div class="post d-flex flex-column-fluid">
							<div class="container-xxl">								
								<div class="card">
									<form class="form mb-5" method="post" enctype="multipart/form-data">
										<div class="card-body px-lg-17">
											<!--begin::Stats-->
											<div class="flex-grow-1 card-p pb-0">
												<div class="d-flex flex-stack flex-wrap">													
													<div class="fw-bolder fs-3 badge badge-danger">کل شرکت کنندگان: <?php echo numberFormat($this->total->qty);?> </div>
													<div class="fw-bolder fs-3 badge badge-success">کل شرکت کنندکان شمارش شده: <?php echo numberFormat($this->passed->qty);?> </div>
												</div>
											</div>
											<!--end::Stats-->
											
											<?php if(!empty($this->row->pic1) and file_exists("upload/{$this->row->pic1}")){?>
												<div class="row mb-5">                                          
													<div class="col-12 mb-5 text-center">
														<img src="<?php echo URL."upload/{$this->row->pic1}"?>" class="border border-dark" height="180px">
													</div>	
												</div>	
											<?php }	?>
											<?php echo $this->renderFeedbackMessages(); ?>										
											<div class="row mb-5">												
												<div class="col-md-12">
													<label class="fs-5 m-2">شماره بلیط</label>
													<label class="fs-5 m-2">
														<a href="javascript:;" id="start_reader" class="btn btn-sm btn-danger"><img width="30" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzNzEuNjQzIDM3MS42NDMiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDM3MS42NDMgMzcxLjY0MyIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+PHBhdGggZD0iTTEwNS4wODQgMzguMjcxaDE2My43Njh2MjBIMTA1LjA4NHoiLz48cGF0aCBkPSJNMzExLjU5NiAxOTAuMTg5Yy03LjQ0MS05LjM0Ny0xOC40MDMtMTYuMjA2LTMyLjc0My0yMC41MjJWMzBjMC0xNi41NDItMTMuNDU4LTMwLTMwLTMwSDEyNS4wODRjLTE2LjU0MiAwLTMwIDEzLjQ1OC0zMCAzMHYxMjAuMTQzaC04LjI5NmMtMTYuNTQyIDAtMzAgMTMuNDU4LTMwIDMwdjEuMzMzYTI5LjgwNCAyOS44MDQgMCAwIDAgNC42MDMgMTUuOTM5Yy03LjM0IDUuNDc0LTEyLjEwMyAxNC4yMjEtMTIuMTAzIDI0LjA2MXYxLjMzM2MwIDkuODQgNC43NjMgMTguNTg3IDEyLjEwMyAyNC4wNjJhMjkuODEgMjkuODEgMCAwIDAtNC42MDMgMTUuOTM4djEuMzMzYzAgMTYuNTQyIDEzLjQ1OCAzMCAzMCAzMGg4LjMyNGMuNDI3IDExLjYzMSA3LjUwMyAyMS41ODcgMTcuNTM0IDI2LjE3Ny45MzEgMTAuNTAzIDQuMDg0IDMwLjE4NyAxNC43NjggNDUuNTM3YTkuOTg4IDkuOTg4IDAgMCAwIDguMjE2IDQuMjg4IDkuOTU4IDkuOTU4IDAgMCAwIDUuNzA0LTEuNzkzYzQuNTMzLTMuMTU1IDUuNjUtOS4zODggMi40OTUtMTMuOTIxLTYuNzk4LTkuNzY3LTkuNjAyLTIyLjYwOC0xMC43Ni0zMS40aDgyLjY4NWMuMjcyLjQxNC41NDUuODE4LjgxNSAxLjIxIDMuMTQyIDQuNTQxIDkuMzcyIDUuNjc5IDEzLjkxMyAyLjUzNCA0LjU0Mi0zLjE0MiA1LjY3Ny05LjM3MSAyLjUzNS0xMy45MTMtMTEuOTE5LTE3LjIyOS04Ljc4Ny0zNS44ODQgOS41ODEtNTcuMDEyIDMuMDY3LTIuNjUyIDEyLjMwNy0xMS43MzIgMTEuMjE3LTI0LjAzMy0uODI4LTkuMzQzLTcuMTA5LTE3LjE5NC0xOC42NjktMjMuMzM3YTkuODU3IDkuODU3IDAgMCAwLTEuMDYxLS40ODZjLS40NjYtLjE4Mi0xMS40MDMtNC41NzktOS43NDEtMTUuNzA2IDEuMDA3LTYuNzM3IDE0Ljc2OC04LjI3MyAyMy43NjYtNy42NjYgMjMuMTU2IDEuNTY5IDM5LjY5OCA3LjgwMyA0Ny44MzYgMTguMDI2IDUuNzUyIDcuMjI1IDcuNjA3IDE2LjYyMyA1LjY3MyAyOC43MzMtLjQxMyAyLjU4NS0uODI0IDUuMjQxLTEuMjQ1IDcuOTU5LTUuNzU2IDM3LjE5NC0xMi45MTkgODMuNDgzLTQ5Ljg3IDExNC42NjEtNC4yMjEgMy41NjEtNC43NTYgOS44Ny0xLjE5NCAxNC4wOTJhOS45OCA5Ljk4IDAgMCAwIDcuNjQ4IDMuNTUxIDkuOTU1IDkuOTU1IDAgMCAwIDYuNDQ0LTIuMzU4YzQyLjY3Mi0zNi4wMDUgNTAuODAyLTg4LjUzMyA1Ni43MzctMTI2Ljg4OC40MTUtMi42ODQuODIxLTUuMzA5IDEuMjI5LTcuODYzIDIuODM0LTE3LjcyMS0uNDU1LTMyLjY0MS05Ljc3Mi00NC4zNDV6bS0yMzIuMzA4IDQyLjYyYy01LjUxNCAwLTEwLTQuNDg2LTEwLTEwdi0xLjMzM2MwLTUuNTE0IDQuNDg2LTEwIDEwLTEwaDE1djIxLjMzM2gtMTV6bS0yLjUtNTIuNjY2YzAtNS41MTQgNC40ODYtMTAgMTAtMTBoNy41djIxLjMzM2gtNy41Yy01LjUxNCAwLTEwLTQuNDg2LTEwLTEwdi0xLjMzM3ptMTcuNSA5My45OTloLTcuNWMtNS41MTQgMC0xMC00LjQ4Ni0xMC0xMHYtMS4zMzNjMC01LjUxNCA0LjQ4Ni0xMCAxMC0xMGg3LjV2MjEuMzMzem0zMC43OTYgMjguODg3Yy01LjUxNCAwLTEwLTQuNDg2LTEwLTEwdi04LjI3MWg5MS40NTdjLS44NTEgNi42NjgtLjQzNyAxMi43ODcuNzMxIDE4LjI3MWgtODIuMTg4em03OS40ODItMTEzLjY5OGMtMy4xMjQgMjAuOTA2IDEyLjQyNyAzMy4xODQgMjEuNjI1IDM3LjA0IDUuNDQxIDIuOTY4IDcuNTUxIDUuNjQ3IDcuNzAxIDcuMTg4LjIxIDIuMTUtMi41NTMgNS42ODQtNC40NzcgNy4yNTEtLjQ4Mi4zNzgtLjkyOS44LTEuMzM1IDEuMjYxLTYuOTg3IDcuOTM2LTExLjk4MiAxNS41Mi0xNS40MzIgMjIuNjg4aC05Ny41NjRWMzBjMC01LjUxNCA0LjQ4Ni0xMCAxMC0xMGgxMjMuNzY5YzUuNTE0IDAgMTAgNC40ODYgMTAgMTB2MTM1LjU3OWMtMy4wMzItLjM4MS02LjE1LS42OTQtOS4zODktLjkxNC0yNS4xNTktMS42OTQtNDIuMzcgNy43NDgtNDQuODk4IDI0LjY2NnoiLz48cGF0aCBkPSJNMTc5LjEyOSA4My4xNjdoLTI0LjA2YTUgNSAwIDAgMC01IDV2MjQuMDYxYTUgNSAwIDAgMCA1IDVoMjQuMDZhNSA1IDAgMCAwIDUtNVY4OC4xNjdhNSA1IDAgMCAwLTUtNXpNMTcyLjYyOSAxNDIuODZoLTEyLjU2VjEzMC44YTUgNSAwIDEgMC0xMCAwdjE3LjA2MWE1IDUgMCAwIDAgNSA1aDE3LjU2YTUgNSAwIDEgMCAwLTEwLjAwMXpNMjE2LjU2OCA4My4xNjdoLTI0LjA2YTUgNSAwIDAgMC01IDV2MjQuMDYxYTUgNSAwIDAgMCA1IDVoMjQuMDZhNSA1IDAgMCAwIDUtNVY4OC4xNjdhNSA1IDAgMCAwLTUtNXptLTUgMjQuMDYxaC0xNC4wNlY5My4xNjdoMTQuMDZ2MTQuMDYxek0yMTEuNjY5IDEyNS45MzZIMTk3LjQxYTUgNSAwIDAgMC01IDV2MTQuMjU3YTUgNSAwIDAgMCA1IDVoMTQuMjU5YTUgNSAwIDAgMCA1LTV2LTE0LjI1N2E1IDUgMCAwIDAtNS01eiIvPjwvc3ZnPg==" alt="Camera based scan"></a>				
														<a href="javascript:;" id="stop_reader" class="btn btn-sm btn-secondary" style="display:hidden;"><img width="30" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzNzEuNjQzIDM3MS42NDMiIHN0eWxlPSJlbmFibGUtYmFja2dyb3VuZDpuZXcgMCAwIDM3MS42NDMgMzcxLjY0MyIgeG1sOnNwYWNlPSJwcmVzZXJ2ZSI+PHBhdGggZD0iTTEwNS4wODQgMzguMjcxaDE2My43Njh2MjBIMTA1LjA4NHoiLz48cGF0aCBkPSJNMzExLjU5NiAxOTAuMTg5Yy03LjQ0MS05LjM0Ny0xOC40MDMtMTYuMjA2LTMyLjc0My0yMC41MjJWMzBjMC0xNi41NDItMTMuNDU4LTMwLTMwLTMwSDEyNS4wODRjLTE2LjU0MiAwLTMwIDEzLjQ1OC0zMCAzMHYxMjAuMTQzaC04LjI5NmMtMTYuNTQyIDAtMzAgMTMuNDU4LTMwIDMwdjEuMzMzYTI5LjgwNCAyOS44MDQgMCAwIDAgNC42MDMgMTUuOTM5Yy03LjM0IDUuNDc0LTEyLjEwMyAxNC4yMjEtMTIuMTAzIDI0LjA2MXYxLjMzM2MwIDkuODQgNC43NjMgMTguNTg3IDEyLjEwMyAyNC4wNjJhMjkuODEgMjkuODEgMCAwIDAtNC42MDMgMTUuOTM4djEuMzMzYzAgMTYuNTQyIDEzLjQ1OCAzMCAzMCAzMGg4LjMyNGMuNDI3IDExLjYzMSA3LjUwMyAyMS41ODcgMTcuNTM0IDI2LjE3Ny45MzEgMTAuNTAzIDQuMDg0IDMwLjE4NyAxNC43NjggNDUuNTM3YTkuOTg4IDkuOTg4IDAgMCAwIDguMjE2IDQuMjg4IDkuOTU4IDkuOTU4IDAgMCAwIDUuNzA0LTEuNzkzYzQuNTMzLTMuMTU1IDUuNjUtOS4zODggMi40OTUtMTMuOTIxLTYuNzk4LTkuNzY3LTkuNjAyLTIyLjYwOC0xMC43Ni0zMS40aDgyLjY4NWMuMjcyLjQxNC41NDUuODE4LjgxNSAxLjIxIDMuMTQyIDQuNTQxIDkuMzcyIDUuNjc5IDEzLjkxMyAyLjUzNCA0LjU0Mi0zLjE0MiA1LjY3Ny05LjM3MSAyLjUzNS0xMy45MTMtMTEuOTE5LTE3LjIyOS04Ljc4Ny0zNS44ODQgOS41ODEtNTcuMDEyIDMuMDY3LTIuNjUyIDEyLjMwNy0xMS43MzIgMTEuMjE3LTI0LjAzMy0uODI4LTkuMzQzLTcuMTA5LTE3LjE5NC0xOC42NjktMjMuMzM3YTkuODU3IDkuODU3IDAgMCAwLTEuMDYxLS40ODZjLS40NjYtLjE4Mi0xMS40MDMtNC41NzktOS43NDEtMTUuNzA2IDEuMDA3LTYuNzM3IDE0Ljc2OC04LjI3MyAyMy43NjYtNy42NjYgMjMuMTU2IDEuNTY5IDM5LjY5OCA3LjgwMyA0Ny44MzYgMTguMDI2IDUuNzUyIDcuMjI1IDcuNjA3IDE2LjYyMyA1LjY3MyAyOC43MzMtLjQxMyAyLjU4NS0uODI0IDUuMjQxLTEuMjQ1IDcuOTU5LTUuNzU2IDM3LjE5NC0xMi45MTkgODMuNDgzLTQ5Ljg3IDExNC42NjEtNC4yMjEgMy41NjEtNC43NTYgOS44Ny0xLjE5NCAxNC4wOTJhOS45OCA5Ljk4IDAgMCAwIDcuNjQ4IDMuNTUxIDkuOTU1IDkuOTU1IDAgMCAwIDYuNDQ0LTIuMzU4YzQyLjY3Mi0zNi4wMDUgNTAuODAyLTg4LjUzMyA1Ni43MzctMTI2Ljg4OC40MTUtMi42ODQuODIxLTUuMzA5IDEuMjI5LTcuODYzIDIuODM0LTE3LjcyMS0uNDU1LTMyLjY0MS05Ljc3Mi00NC4zNDV6bS0yMzIuMzA4IDQyLjYyYy01LjUxNCAwLTEwLTQuNDg2LTEwLTEwdi0xLjMzM2MwLTUuNTE0IDQuNDg2LTEwIDEwLTEwaDE1djIxLjMzM2gtMTV6bS0yLjUtNTIuNjY2YzAtNS41MTQgNC40ODYtMTAgMTAtMTBoNy41djIxLjMzM2gtNy41Yy01LjUxNCAwLTEwLTQuNDg2LTEwLTEwdi0xLjMzM3ptMTcuNSA5My45OTloLTcuNWMtNS41MTQgMC0xMC00LjQ4Ni0xMC0xMHYtMS4zMzNjMC01LjUxNCA0LjQ4Ni0xMCAxMC0xMGg3LjV2MjEuMzMzem0zMC43OTYgMjguODg3Yy01LjUxNCAwLTEwLTQuNDg2LTEwLTEwdi04LjI3MWg5MS40NTdjLS44NTEgNi42NjgtLjQzNyAxMi43ODcuNzMxIDE4LjI3MWgtODIuMTg4em03OS40ODItMTEzLjY5OGMtMy4xMjQgMjAuOTA2IDEyLjQyNyAzMy4xODQgMjEuNjI1IDM3LjA0IDUuNDQxIDIuOTY4IDcuNTUxIDUuNjQ3IDcuNzAxIDcuMTg4LjIxIDIuMTUtMi41NTMgNS42ODQtNC40NzcgNy4yNTEtLjQ4Mi4zNzgtLjkyOS44LTEuMzM1IDEuMjYxLTYuOTg3IDcuOTM2LTExLjk4MiAxNS41Mi0xNS40MzIgMjIuNjg4aC05Ny41NjRWMzBjMC01LjUxNCA0LjQ4Ni0xMCAxMC0xMGgxMjMuNzY5YzUuNTE0IDAgMTAgNC40ODYgMTAgMTB2MTM1LjU3OWMtMy4wMzItLjM4MS02LjE1LS42OTQtOS4zODktLjkxNC0yNS4xNTktMS42OTQtNDIuMzcgNy43NDgtNDQuODk4IDI0LjY2NnoiLz48cGF0aCBkPSJNMTc5LjEyOSA4My4xNjdoLTI0LjA2YTUgNSAwIDAgMC01IDV2MjQuMDYxYTUgNSAwIDAgMCA1IDVoMjQuMDZhNSA1IDAgMCAwIDUtNVY4OC4xNjdhNSA1IDAgMCAwLTUtNXpNMTcyLjYyOSAxNDIuODZoLTEyLjU2VjEzMC44YTUgNSAwIDEgMC0xMCAwdjE3LjA2MWE1IDUgMCAwIDAgNSA1aDE3LjU2YTUgNSAwIDEgMCAwLTEwLjAwMXpNMjE2LjU2OCA4My4xNjdoLTI0LjA2YTUgNSAwIDAgMC01IDV2MjQuMDYxYTUgNSAwIDAgMCA1IDVoMjQuMDZhNSA1IDAgMCAwIDUtNVY4OC4xNjdhNSA1IDAgMCAwLTUtNXptLTUgMjQuMDYxaC0xNC4wNlY5My4xNjdoMTQuMDZ2MTQuMDYxek0yMTEuNjY5IDEyNS45MzZIMTk3LjQxYTUgNSAwIDAgMC01IDV2MTQuMjU3YTUgNSAwIDAgMCA1IDVoMTQuMjU5YTUgNSAwIDAgMCA1LTV2LTE0LjI1N2E1IDUgMCAwIDAtNS01eiIvPjwvc3ZnPg==" alt="Camera based scan"></a>				
													</label>
													<div id="reader" style="width:100%;height:auto;"></div>
													<input 
														type="text"
														class="form-control form-control-solid"
														name="id"
														onkeyup="justNumberAlphabet(this);"
														autocomplete="off"														
														autofocus
														id="barcode_search"	
														placeholder="اسکن بارکد یا ورود شماره بلیط"
														value="<?php echo (isset($_POST['id']))?safe($_POST['id']):'';?>">
												</div>
											</div>
										</div>											
										<div class="card-footer px-17">					
											<input type="hidden" name="token" value="<?php echo token();?>">
											<button type="submit" id="submit" name="submit" value="search" class="btn btn-danger">
												<span class="indicator-label"><i class="fa fa-search"></i> جستجو</span>
											</button>											
										</div>			
									</form>
								</div>
							</div>
						</div>
						<div class="post d-flex flex-column-fluid">
							<div class="container-xxl">								
								<div class="card">	
										<?php 
											if(!empty($this->row->id))
											{
												$tracking = Auth::activity($this->row->id); 
												if(!empty($tracking))
												{
													?>
														<div class="card-header px-lg-17">
															<table class="table table-striped" cellpadding="5">
																<thead>
																	<tr>
																		<th>کاربر</th>	
																		<th>زمان</th>																							
																	</tr>
																</thead>
																<tbody>																										
																	<?php
																		foreach($tracking as $_row)
																		{
																			if(!empty($_row->user_id))
																			{
																				?>
																					<tr>
																						<td class="px-3"><?php echo Auth::_get_('user_fullname',$_row->user_id);?></td>
																						<td class="px-3"><?php echo jdate('H:i',$_row->timestamp)?></td>
																					</tr>
																				<?php
																			}
																		}
																	?>																											
																</tbody>
															</table>
														</div>
													<?php																	
												}
											}
										?>			
										
										<div class="card-body px-lg-17">										
											<?php echo $this->renderFeedbackMessages(); ?>
											
											<div class="row mb-5">
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شماره بلیط</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->id))?$this->row->id:'';?>"
															disabled >
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->first_name))?$this->row->first_name:'';?>"
															disabled >
                                                </div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">نام خانوادگی</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->last_name))?$this->row->last_name:'';?>"
															disabled >
                                                </div>	
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">کد ملی</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->national_code))?$this->row->national_code:'';?>"
															disabled >
												</div>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">شماره موبایل</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (isset($this->row->mobile))?$this->row->mobile:'';?>"
															disabled >
												</div>
												<?php $visitorType = Auth::var('visitorType');?>
												<div class="col-md-4 fv-row fv-plugins-icon-container">
													<label class="fs-5 m-2">بازدید کننده</label>
													<input  type="text" 
															class="form-control form-control-solid"
															value="<?php echo (!empty($this->row->visitor_type) and !empty($visitorType[$this->row->visitor_type]))?$visitorType[$this->row->visitor_type]:''; ?>"
                                                </div>												
											</div>
										</div>			
										
								</div>
							</div>
						</div>
					</div>
					<div class="modal fade" id="" tabindex="-1" role="dialog" aria-hidden="true">
																									<div class="modal-dialog" role="document">
																										<div class="modal-content">
																											<div class="modal-header">
																												<h5 class="modal-title mb-3">آیا مطمئنید که میخواهید حذف نمایید؟</h5>
																											</div>
																											<div class="modal-body">
																												<p></p>
																											</div>
																											<div class="modal-footer">
																												<button type="button" class="btn btn-danger ml-2" data-bs-dismiss="modal"><span class="fa fa-times-circle"></span> خیر</button>
																												<a  href="<?php echo URL;?>client/report/visitor/trash/<?php echo md5($row->id);?>" class="btn btn-danger ml-2"><span class="fa fa-check-circle"></span> بله</a>
																											</div>
																										</div>
																									</div>
																								</div>
					<script>					
						const qrReader = new Html5Qrcode("reader");
						const qrConstraints = {
							facingMode: "environment"
						};
						const qrConfig = {
						  fps: 10,
						  qrbox: {
							width: 200,
							height: 200
						  }
						};
						const qrOnSuccess = (decodedText, decodedResult) => {
						  //stopScanner(); // Stop the scanner
						  console.log(`Message: ${decodedText}, Result: ${JSON.stringify(decodedResult)}`);
						  $("#barcode_search").val(decodedText); // Set the value of the barcode field		
						  $("#submit").click(); // Submit form to backend
						};

						const startScanner = () => {
						  $("#reader").show();
						  $("#start_reader").hide();
						  $("#stop_reader").show();
						  qrReader.start(
							qrConstraints,
							qrConfig,
							qrOnSuccess,
						  ).catch(console.error);
						};

						const stopScanner = () => {
						  $("#reader").hide();	
						   $("#start_reader").show();
						  $("#stop_reader").hide();
						  qrReader.stop().catch(console.error);
						};
						
						startScanner();
						 
						// Start scanner on button click
						$(document).on("click", "#start_reader", function() {
						  startScanner();
						});

						// Stop scanner on button click
						$(document).on("click", "#stop_reader", function() {
						  stopScanner();
						});			
				</script>				