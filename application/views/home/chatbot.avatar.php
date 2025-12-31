						<!-- Chat: Content -->
                        <div class="chat-body hide-scrollbar flex-1 h-100 px-5 fixed-panel">
                            <div class="chat-body-inner">
                                <div class="py-6 py-lg-12 chat-area" style="height: 100vh;">                                   
									<?php 
										if(isset($this->history) and !empty($this->history))
										{
											echo $this->history;
										}
									?>
								</div>
                            </div>
                        </div>
                        <!-- Chat: Content -->		
						