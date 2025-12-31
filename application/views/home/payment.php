		
	<div class="col-12">
        <div class="row">
            <div class="col-12">
                <div class="profile-navbar">
                   <a href="<?php echo URL;?>home/invoice" class="profile-navbar-btn-back">بازگشت</a>
                    <h4>شماره فاکتور <span class="font-en"><?php echo $this->row->id; ?></span>
                    <span><?php echo (isset($this->row->timestamp) and !empty($this->row->timestamp))?jdate('Y/m/d H:i:s',$this->row->timestamp):''; ?></span></h4>
                </div>
            </div>
            <div class="col-12 mb-4">
                <div class="dt-sl dt-sn">
                    <div class="row">                        
                        <?php echo $this->renderFeedbackMessages(); ?>
                    </div>
                </div>
            </div>
            <div class="col-12 mb-4">
                <div class="dt-sl dt-sn">
                    <div class="row table-draught px-3">                        
                        <div class="col-md-6 col-sm-12">
                            <span class="title">شماره تماس:</span>
                            <span class="value"><?php echo $this->row->mobile; ?></span>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <span class="title">شناسه پرداخت:</span>
                            <span class="value"><?php echo $this->row->payment_id; ?></span>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <span class="title">وضعیت پرداخت:</span>
                            <span class="value"><?php echo Auth::status($this->row->status); ?> <?php echo (empty($this->row->status))?' <a href="'.URL.'home/payment/request/'.$this->row->uuid.'" class="border-bottom-dt">مجددا پرداخت کنید</a>':'' ?></span>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <span class="title">مبلغ پرداخت:</span>
                            <span class="value"><?php echo numberFormat($this->row->amount); ?> تومان</span>
                        </div>
                        <div class="col-12">
                            <span class="title">توضیحات:</span>
                            <span class="value"> <?php echo (isset($this->row->description))?$this->row->description:'';?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>     