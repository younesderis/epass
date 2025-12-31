						<?php
						$uid  = Auth::userId();		
						$mobile = Auth::_get_('user_mobile',$uid);
						$mobile = mobile($mobile);				
						
						$avatar = Auth::avatar($mobile);
						if(!empty($avatar->pic1) and file_exists("upload/{$avatar->pic1}"))
							$avatar = '<a href="#" class="avatar avatar-responsive"><img src="'.URL.'upload/'.$avatar->pic1.'" class="avatar-img"></a>';
						else $avatar = '<a href="#" class="avatar avatar-responsive"><img src="'.URL.'source/OIG3.png" class="avatar-img"></a>';
						?>
						<!-- Chat: Content -->
                        <div class="chat-body hide-scrollbar flex-1 h-100 px-5 fixed-panel">
                            <div class="chat-body-inner">
                                <div class="py-6 py-lg-12 chat-area">                                   
									<?php 
										if(isset($this->history) and !empty($this->history))
										{
											echo $this->history;
										} ?>
                                </div>
                            </div>
                        </div>
                        <!-- Chat: Content -->
						<!-- Chat: Footer -->
                        <div class="chat-footer position-absolute bottom-0 start-0">                           

                            <!-- Chat: Form -->
                            <form class="chat-form rounded-pill bg-dark" method="post" id="chatbot-form">
                                <div class="row align-items-center gx-0">
                                    <div class="col-auto">
                                        <button class="btn btn-icon btn-danger rounded-circle mx-5" id="chatbot-form-btn-voice">										
											<!-- https://feathericons.dev/?search=mic&iconset=feather -->
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
											  <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z" />
											  <path d="M19 10v2a7 7 0 0 1-14 0v-2" />
											  <line x1="12" x2="12" y1="19" y2="23" />
											  <line x1="8" x2="16" y1="23" y2="23" />
											</svg>
                                        </button>
                                    </div>

                                    <div class="col">
                                        <div class="input-group">
                                            <textarea class="form-control rtl" placeholder="<?php echo (!empty(Auth::setting('ai_chatbot_description')))?Auth::setting('ai_chatbot_description'):'';?>" name="messageText" id="messageText" autofocus rows="1" data-autosize="true"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-auto">
                                        <button class="btn btn-icon btn-danger rounded-circle mx-5" id="chatbot-form-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                                        </button>
                                    </div>
                                </div>
								<input type="hidden" name="uuid" id="uuid" value="<?php echo UUID(); ?>" />
                            </form>
                            <!-- Chat: Form -->
                        </div>
                        <!-- Chat: Footer -->
						<script>
							$(function() {
								window.SpeechRecognition =	  window.SpeechRecognition || window.webkitSpeechRecognition;
								const recognition = new SpeechRecognition();
								recognition.lang = "fa-IR";
								recognition.interimResults = true;
										
								$('#chatbot-form-btn').click(function(e) {
									e.preventDefault();
									$('#chatbot-form').submit();
								});
								
								$('#messageText').keypress(function (e) {
									if (e.which == 13) {
										e.preventDefault();
										$('#chatbot-form').submit();
									}
								});
								
								$('#chatbot-form-btn-voice').click(function(e) {
									e.preventDefault();			
											
									try {
										
										recognition.start();
										//recognition.addEventListener("end", recognition.start);
										$('#chatbot-form-btn-voice').removeClass('btn-danger').addClass('btn-success');	
									
										recognition.addEventListener("result", e => {
										  
										  let transcript = Array.from(e.results)
											.map(result => {
											  return result[0];
											})
											.map(result => {
											  return result.transcript;
											})
											.join(" ");
											
											if (transcript.includes("انگلیسی تایپ کن") && e.results[0].isFinal) {
												recognition.stop();
												recognition.lang = "en-US";
												transcript = "";												
											}
											
											if (transcript.includes("Type in Persian") && e.results[0].isFinal) {
												recognition.stop();
												recognition.lang = "fa-IR";
												transcript = "";												
											}
											  
											$('#messageText').val(transcript);  
											
											transcript = "";
											
										  console.log(transcript);
										});
										
										setTimeout(function () {
											recognition.stop();
											transcript = "";
											$('#chatbot-form-btn-voice').removeClass('btn-success').addClass('btn-danger');
											if ($('#messageText').val()) {
												$('#chatbot-form-btn').click();												
											}
										}, 10000); 
									} catch (error) {
										console.log(error);
									}
								});

								
								$('#chatbot-form').submit(function(e) {
									e.preventDefault();
									var message = $('#messageText').val();
									var uuid = $('#uuid').val();
									$('#messageText').val('');
									$txt = '<div class="message message-out">'+
									'<?php echo $avatar; ?>'+
										'<div class="message-inner">'+
											'<div class="message-body">'+
												'<div class="message-content">'+
													'<div class="message-text rtl">'+
														'<p>'+message+'</p>'+
													'</div>'+
												'</div>'+
											'</div>'+

											'<div class="message-footer">'+
												'<span class="extra-small text-muted"><?php echo jdate('H:i',time()); ?></span>'+
											'</div>'+
										'</div>'+
									'</div>';
									$(".chat-area").append($txt);
									
									$.ajax({
										type: "POST",
										url: "<?php echo URL.$_GET['url'];?>",
										data: {data:message,uuid:uuid},
										dataType: 'text',
										success: function(response) {
											var answer = response;
											$('#messageText').val('');
											$(".chat-area").append(answer);
											$(".fixed-panel").stop().animate({ scrollTop: $(".fixed-panel")[0].scrollHeight}, 1000);
										},
										error: function(error) {
											console.log(error);
										}
									});
								});
							});
							</script>