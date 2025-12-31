					</div>
                </div>
            </main>
			<div class="offcanvas offcanvas-end offcanvas-aside <?php echo (isset($_POST['submit']) and $_POST['submit'] =='history')?'show':'';?>" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvas-more" style="visibility: visible;" aria-modal="true" role="dialog">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4 my-4 py-lg-7 border-bottom">
                    <a class="icon icon-lg text-danger" href="#" data-bs-dismiss="offcanvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </a>                
				</div>
                <!-- Offcanvas Header -->				
		
                <!-- Offcanvas Body -->
                <div class="offcanvas-body hide-scrollbar">
                    <div class="text-center py-3">
                        <div class="row gy-6">                           
                            <div class="col-12">
                                <div class="icon icon-lg mx-auto text-white">
                                    <!-- https://feathericons.dev/?search=clock&iconset=feather -->
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
									  <circle cx="12" cy="12" r="10" />
									  <polyline points="12 6 12 12 16 14" />
									</svg>
                                </div>
                            </div>
							<div class="col-12">                       
								<p class="mb-6 text-white">تاریخچه گفتگو</p>
								<form method="post" id="form" class="text-right">
									<div class="form-floating mb-6">
										<input type="text" name="ofDate" class="form-control text-right" value="<?php echo (isset($_POST['ofDate'])?$_POST['ofDate']:''); ?>" placeholder="از تاریخ" data-jdp data-jdp-max-date = "<?php echo jdate('Y/m/d',time());?>" id="ofDate" autocomplete="off" >
										<label>از تاریخ</label>
									</div>
									<div class="form-floating mb-6">
										<input type="text" name="toDate" class="form-control text-right" value="<?php echo (isset($_POST['toDate'])?$_POST['toDate']:''); ?>" placeholder="تا تاریخ" data-jdp data-jdp-max-date = "<?php echo jdate('Y/m/d',time());?>" id="toDate" autocomplete="off" >
										<label>تا تاریخ</label>
									</div>
									<button type="submit" name="submit" value="history" class="btn btn-block btn-sm btn-danger w-100">
										جستجو
										<!-- https://feathericons.dev/?search=search&iconset=feather -->
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
										  <circle cx="11" cy="11" r="8" />
										  <line x1="21" x2="16.65" y1="21" y2="16.65" />
										</svg>
									</button>
									<a href="javascript::;return false;" onclick="window.print();" class="btn btn-block btn-sm btn-danger w-100 mt-5">
										دانلود صفحه
										<!-- https://feathericons.dev/?search=download&iconset=feather -->
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
										  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
										  <polyline points="7 10 12 15 17 10" />
										  <line x1="12" x2="12" y1="15" y2="3" />
										</svg>
									</a>
								</form>
                            </div>
                        </div>
                    </div>
                    <!-- Avatar -->           
                </div>
                <!-- Offcanvas Body -->
            </div>
        </div>
        <!-- Layout -->
		<script type="text/javascript">
			jalaliDatepicker.startWatch({
				minDate: "attr",
				maxDate: "attr",
				minTime: "attr",
				maxTime: "attr",
				hideAfterChange: false,
				autoHide: true,
				showTodayBtn: true,
				showEmptyBtn: true,
				topSpace: 10,
				bottomSpace: 30,
				zIndex:10000,
				dayRendering(opt,input){
					return {
						isHollyDay:opt.day==1
					}
				}
			});		
		</script>
		<!-- Scripts -->
		<script src="<?php echo URL;?>public/chat/assets/js/vendor.js"></script>
        <script src="<?php echo URL;?>public/chat/assets/js/template.js"></script>	
        
    </body>
</html>