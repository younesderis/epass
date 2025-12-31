				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::Root-->		
		<!--end::Main-->			
		<!--begin::Scrolltop-->
		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<!--begin::Svg Icon | path: icons/duotune/arrows/arr066.svg-->
			<span class="svg-icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
					<path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
				</svg>
			</span>
			<!--end::Svg Icon-->
		</div>
		<!--end::Scrolltop-->		
		<!--begin::Javascript-->
		<!--begin::Global Javascript Bundle(used by all pages)-->
		
		<script src="<?php echo URL; ?>public/assets/plugins/global/plugins.bundle.js"></script>
		<script src="<?php echo URL; ?>public/assets/js/scripts.bundle.js"></script>
		<script src="<?php echo URL; ?>public/ckeditor5/ckeditor.js"></script>
		<script src="<?php echo URL; ?>public/tinymce/tinymce.min.js"></script>		
						
		<script>tinymce.init({selector: ".tinymce",width: "100%",height: 500,language : "fa_IR",convert_urls:false,relative_urls:false,remove_script_host:false,plugins: ["advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker","searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media filemanager nonbreaking","save table contextmenu directionality emoticons template paste textcolor"],content_css: "<?php echo URL;?>public/assets/css/fonts.css",toolbar: "insertfile undo redo | styleselect fontselect fontsizeselect forecolor backcolor bullist numlist emoticons print preview  fullpage | bold italic underline strikethrough superscript subscript | table | link image media filemanager | alignleft aligncenter alignright alignjustify outdent indent | ltr rtl", font_formats:"IRANSans=IRANSansWeb;"});</script>
		
		<script>
			ClassicEditor.create( document.querySelector( '.editor' ), {toolbar: {items: ['heading', '|', 'fontfamily', 'fontsize', '|', 'alignment', '|', 'fontColor', 'fontBackgroundColor', '|' , 'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript', '|', 'link', '|', 'outdent', 'indent', '|', 'bulletedList', 'numberedList', 'todoList', '|', 'code', 'codeBlock', '|','insertTable', '|', 'blockQuote', '|', 'undo', 'redo'],shouldNotGroupWhenFull: true}} ).then( editor => {window.editor = editor;} ).catch( err => {console.error( err.stack );} );
			ClassicEditor.create( document.querySelector( '.editor1' ), {toolbar: {items: ['heading', '|', 'fontfamily', 'fontsize', '|', 'alignment', '|', 'fontColor', 'fontBackgroundColor', '|' , 'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript', '|', 'link', '|', 'outdent', 'indent', '|', 'bulletedList', 'numberedList', 'todoList', '|', 'code', 'codeBlock', '|','insertTable', '|', 'blockQuote', '|', 'undo', 'redo'],shouldNotGroupWhenFull: true}} ).then( editor => {window.editor = editor;} ).catch( err => {console.error( err.stack );} );
			ClassicEditor.create( document.querySelector( '.editor2' ), {toolbar: {items: ['heading', '|', 'fontfamily', 'fontsize', '|', 'alignment', '|', 'fontColor', 'fontBackgroundColor', '|' , 'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript', '|', 'link', '|', 'outdent', 'indent', '|', 'bulletedList', 'numberedList', 'todoList', '|', 'code', 'codeBlock', '|','insertTable', '|', 'blockQuote', '|', 'undo', 'redo'],shouldNotGroupWhenFull: true}} ).then( editor => {window.editor = editor;} ).catch( err => {console.error( err.stack );} );
			ClassicEditor.create( document.querySelector( '.editor3' ), {toolbar: {items: ['heading', '|', 'fontfamily', 'fontsize', '|', 'alignment', '|', 'fontColor', 'fontBackgroundColor', '|' , 'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript', '|', 'link', '|', 'outdent', 'indent', '|', 'bulletedList', 'numberedList', 'todoList', '|', 'code', 'codeBlock', '|','insertTable', '|', 'blockQuote', '|', 'undo', 'redo'],shouldNotGroupWhenFull: true}} ).then( editor => {window.editor = editor;} ).catch( err => {console.error( err.stack );} );
			ClassicEditor.create( document.querySelector( '.editor4' ), {toolbar: {items: ['heading', '|', 'fontfamily', 'fontsize', '|', 'alignment', '|', 'fontColor', 'fontBackgroundColor', '|' , 'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript', '|', 'link', '|', 'outdent', 'indent', '|', 'bulletedList', 'numberedList', 'todoList', '|', 'code', 'codeBlock', '|','insertTable', '|', 'blockQuote', '|', 'undo', 'redo'],shouldNotGroupWhenFull: true}} ).then( editor => {window.editor = editor;} ).catch( err => {console.error( err.stack );} );
			ClassicEditor.create( document.querySelector( '.editor5' ), {toolbar: {items: ['heading', '|', 'fontfamily', 'fontsize', '|', 'alignment', '|', 'fontColor', 'fontBackgroundColor', '|' , 'bold', 'italic'],shouldNotGroupWhenFull: true}} ).then( editor => {window.editor = editor;} ).catch( err => {console.error( err.stack );} );
			
			<?php 
				$field = array('gender'=>'جنسیت','age'=>'سن','degree'=>'تحصیلات','fieldStudy'=>'رشته تحصیلی','favorite'=>'علاقمندی شما','reasonVisit'=>'دلیل مراجعه به ایونت','job'=>'شغل','partsVisit'=>'از کدام قسمت ها بازدید میکنید؟','friendship'=>'طریقه آشنایی با ایونت؟','province'=>'استان');
				foreach($field as $key=>$value)
				{
					$var = Auth::variables(0,$key);
					if(!empty($var))
					{
						$sql = "SELECT COUNT(*) as total FROM visitor WHERE $key >0";
						$param = array();
						$result = Auth::get($sql,$param);
						$total = (isset($result->total) and !empty($result->total))?$result->total:0;
						$labels = array();
						$datasets = array();
						foreach($var as $row)
						{
							$sql = "SELECT COUNT(id) as total FROM visitor WHERE $key = :$key";
							$param = array(":$key"=>$row->id);
							$result = Auth::get($sql,$param);
							$_total = (isset($result->total) and !empty($result->total))?$result->total:0;
							$percent = (!empty($total) and !empty($_total))?@round($_total/$total,3)*100:0;
							$labels[] = "'".$row->title."'";
							$datasets[] = $percent;
						}
						?>														
							var chart<?php echo $key;?> = function() { 	
								var element = document.getElementById('chart-<?php echo $key;?>');
								var height = parseInt(KTUtil.css(element, 'height'));
								var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
								var borderColor = KTUtil.getCssVariableValue('--bs-gray-900');

								var baseColor = KTUtil.getCssVariableValue('--bs-active-dark');
								var baseLightColor = KTUtil.getCssVariableValue('--bs-active-dark');
								var secondaryColor = KTUtil.getCssVariableValue('--bs-info');

								data = [<?php echo implode(',',$datasets);?>];
								categories = [<?php echo implode(',',$labels);?>];
								if (!element) {
									return;
								}

								var options = {
									series: [{
										name: '',
										data: data
									}],
									chart: {
										fontFamily: 'IRANSansWeb',
										type: 'bar',
										
										toolbar: {
											show: false
										}
									},
									plotOptions: {
										bar: {
											horizontal: true,
											columnWidth: ['30%'],
											endingShape: 'rounded'
										},
									},
									legend: {
										show: false
									},
									dataLabels: {
										enabled: false
									},
									stroke: {
										show: true,
										width: 2,
										colors: ['transparent']
									},
									xaxis: {
										categories: categories,
										axisBorder: {
											show: false,
										},
										axisTicks: {
											show: false
										},
										labels: {
											style: {
												colors: labelColor,
												fontSize: '16px'
											}
										}
									},
									yaxis: {
										 max: 100,
										labels: {
											style: {
												colors: labelColor,
												fontSize: '10px'
											}
										}
									},
									fill: {
										opacity: 1
									},
									states: {
										normal: {
											filter: {
												type: 'none',
												value: 0
											}
										},
										hover: {
											filter: {
												type: 'none',
												value: 0
											}
										},
										active: {
											allowMultipleDataPointsSelection: false,
											filter: {
												type: 'none',
												value: 0
											}
										}
									},
									tooltip: {
										style: {
											fontSize: '12px'
										},
										y: {
											formatter: function (val) {
												return val+'%'
											}
										}
									},
									colors: [baseColor, secondaryColor],
									grid: {
										borderColor: borderColor,
										strokeDashArray: 4,
										yaxis: {
											lines: {
												show: true
											}
										}
									}
								};


								var chart = new ApexCharts(element, options);
								chart.render();
							};						 
						
							chart<?php echo $key;?>();   
											
						<?php
					}
				}
			?>				
		</script>
		<script src="<?php echo URL; ?>public/assets/js/script.js"></script>		
		<!--end::Page Custom Javascript-->
		<!--end::Javascript-->
	</body>
	<!--end::Body-->
</html>