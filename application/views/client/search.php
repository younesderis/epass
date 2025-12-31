                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-12">
                                <div class="px-3 px-res-0">
                                    <div
                                        class="section-title text-sm-title title-wide mb-1 no-after-title-wide dt-sl mb-2 px-res-1">
                                        <h2>دریافت تصویر</h2>
                                    </div>
                                    <div class="form-ui additional-info dt-sl dt-sn pt-4 shadow">
                                        <div class="message-box">
											<div class="col-md-12 col-12 mb-2"><?php echo $this->renderFeedbackMessages(); ?></div>
										</div>
										<form method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <div class="form-row-title">
                                                        <h3>شماره موبایل</h3>
                                                    </div>
                                                    <div class="form-row">
                                                        <input  type="text" 
																class="input-ui pr-2"
																name="mobile"
																onkeyup="justNumber(this);"
																maxlength="11"
																autocomplete="off"
																autofocus																
																value="<?php echo (isset($_POST['mobile']))?safe($_POST['mobile']):'';?>">
                                                    </div>
                                                </div>
												<div class="col-12 mb-2">
                                                    <div class="form-row-title">
                                                        <h3>کد رهگیری</h3>
                                                    </div>
                                                    <div class="form-row">
                                                        <input  type="text" 
																class="input-ui pr-2"
																name="pwd"
																onkeyup="justNumber(this);"
																maxlength="5"
																autocomplete="off"
																value="<?php echo (isset($_POST['pwd']))?safe($_POST['pwd']):'';?>">
                                                    </div>
                                                </div>
											</div>
                                            <div class="dt-sl">
                                                <div class="form-row mt-3 justify-content-end">
                                                    <input type="hidden" name="token" value="<?php echo token();?>">
													<button class="btn-primary-cm btn-with-icon ml-2"
															type="submit"
															name="submit"
															value="search">
                                                        <i class="far fa-search search-icon"></i>
                                                       جستجو
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
									<?php if(!empty($this->row->pic2) and file_exists("upload/{$this->row->pic2}")){?>
										<div class="text-center dt-sl dt-sn mt-3">
											<img src="<?php echo URL."upload/{$this->row->pic2}"?>" class="img-fluid">
										 </div>	
									<?php }	?>	
                                </div>
                            </div>
                        </div>
                    </div>
                    