	<section class="w3l-breadcrumb py-5">
		<div class="container">
			<div class="header-section">
				<h3><?php echo $this->row->title; ?></h3>
			</div>
		</div>
	</section>
	<div class="about py-5">
		<div class="container py-lg-3">
			<div class="row">
				<div class="col-lg-12 publication-about-grid">
					<?php echo (isset($this->row->detail) and !empty($this->row->detail))?htmlspecialchars_decode($this->row->detail):htmlspecialchars_decode($this->row->description);?>
				</div>			  
			</div>
		</div>
	</div>						
	   