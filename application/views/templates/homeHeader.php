<!doctype html>
<html lang="fa" data-theme="dark">
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#f7858d">
    <meta name="msapplication-navbutton-color" content="#f7858d">
    <meta name="apple-mobile-web-app-status-bar-style" content="#f7858d">
	<title><?php echo Auth::setting('title'); ?></title>
	<meta name="description" content="<?php echo Auth::setting('title'); ?>">
	<meta name="keywords" content="<?php echo Auth::setting('title'); ?>">
	<link rel="icon" type="image/png" href="<?php if(!empty(Auth::setting('favicon')) and file_exists("upload/".Auth::setting('favicon'))) echo URL."upload/".Auth::setting('favicon');?>" />
	<link rel="stylesheet" href="<?php echo URL; ?>public/theme/assets/css/style.css">
	<script src="<?php echo URL; ?>public/theme/assets/js/jquery-1.9.1.min.js"></script> 
	<script>$(document).ready(function() {$('.owl-one').css({"display":"block"});});</script>
</head>

<body class="text-justify">
<!--header-->
<header id="site-header">
	<div>
		<nav class="navbar navbar-expand-lg navbar-dark stroke px-5">
			<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
				<a href="<?php echo URL;?>"  title="<?php echo Auth::setting('title'); ?>" class="navbar-brand" ><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="img-fluid"></a>
			<?php }	?>				
			
			<button class="navbar-toggler  collapsed bg-gradient" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon fa icon-expand fa-bars"></span>
				<span class="navbar-toggler-icon fa icon-close fa-times"></span>
				</span>
			</button>

			<div class="collapse navbar-collapse" id="navbarTogglerDemo02">
				<?php
					if(!empty($this->menu))
					{
						echo '<ul class="navbar-nav mx-auto">';
						foreach($this->menu as $row)
						{
							echo '<li class="nav-item"><a class="nav-link" href="'.((isset($row->url) and !empty($row->url))?$row->url:URL).'" target="'.$row->target.'">'.$row->title.'</a></li>';			
						}
						echo '</ul>';								
					}
				?>				
				<div class="search-right">					
					<a href="#domain" class="domain" data-toggle="modal" data-target="#DomainModal">
						<div class="hamburger1">
							<div></div>
							<div></div>
							<div></div>
						</div>
					</a>					
				</div>
			</div>			
		</nav>
	</div>
</header>
<!--/header-->

<!-- Domain Modal -->
<div class="modal right fade" id="DomainModal" tabindex="-1" role="dialog" aria-labelledby="DomainModalLabel2">
	<div class="modal-dialog" role="document">
		<div class="modal-content right-toggle-bg">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<div class="modal-body">
				<div class="modal__content">
					<?php if(!empty(Auth::setting('logo')) and file_exists("upload/".Auth::setting('logo'))){?>		
						<h2 class="logo">
							<a href="<?php echo URL;?>"  title="<?php echo Auth::setting('title'); ?>"><img src="<?php echo URL."upload/".Auth::setting('logo');?>" title="<?php echo Auth::setting('title'); ?>" alt="<?php echo Auth::setting('title'); ?>" class="img-fluid"></a>
						</h2>
					<?php }	?>							
					<div class="widget-menu-items mt-sm-5 mt-4">
						<nav class="navbar p-0">
						<?php
							if(!empty($this->menu))
							{
								echo '<ul class="navbar-nav">';
								foreach($this->menu as $row)
								{
									echo '<li class="nav-item"><a class="nav-link" href="'.((isset($row->url) and !empty($row->url))?$row->url:URL).'" target="'.$row->target.'">'.$row->title.'</a></li>';			
								}
								echo '</ul>';								
							}
						?>
						</nav>
					</div>
					
					<div class="widget-social-icons mt-sm-5 mt-4">
						<h5 class="widget-title">ما را دنبال کنید</h5>
						<?php
							if(!empty($this->menu4))
							{
								echo '<ul class="icon-rounded">';
								foreach($this->menu4 as $row)
								{
									echo '<li><a class="social-link" href="'.((isset($row->url) and !empty($row->url))?$row->url:URL).'" target="'.$row->target.'"><i class="'.$row->icon.'"></i></a></li>';			
								}
								echo '</ul>';								
							}
						?>	
						
					</div>
				</div>
			</div>
		</div>
		<!-- //modal-content -->
	</div>
	<!-- //modal-dialog -->
</div>