					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<div class="toolbar" id="kt_toolbar">
							<div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
								<div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
									<h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">رویدادهای من</h1>
									<span class="h-20px border-gray-300 border-start mx-4"></span>	
									<ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">										
										<li class="breadcrumb-item"><?php echo $this->row->title; ?></li>
									</ul>
								</div>
							</div>
						</div>
						<div class="post d-flex flex-column-fluid">											
							<iframe  src="<?php echo $this->row->url;?>" width="100%" height="auto"></iframe>							
						</div>
					</div> 
                    
		
	