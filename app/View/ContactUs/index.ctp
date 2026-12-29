<section>
    <div class="about-us-page">
        <img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_contact_banner'); ?>" alt="Contact Us" class="w-100">
        <div class="page-title">
            <div>
                <h1>Contact Us</h1>
                <p><?php echo $this->General->GetConfigValue('config_contact_banner_content'); ?></p>
            </div>
        </div>
    </div>
</section>
    
<section class="contact-sec">
    <div class="container">
  	    <div class="row">
		    <div class="row">
		        <div class="col-md-6 py-3">
		            <div class="contact-detail">
		                <div class="px-3">
  		                    <img src="<?php echo FRONTASSETS; ?>images/location.svg" alt="Address" style="height: 20px">
  		                    <h5>Address</h5>
  		                    <a href="javascript:void(0);"><?php echo $this->General->GetConfigValue('config_postal_aaddress'); ?></a>
		                </div>
		            </div>
		        </div>
		        <div class="col-md-6 py-3">
		            <div  class="contact-detail">
		                <div class="px-3">
  		                    <img src="<?php echo FRONTASSETS; ?>images/call.svg" alt="Phone Numbers" style="height: 20px">
  		                    <h5>Mobile Number</h5>
  		                    <?php 
                            	$head_ofc_num = $this->General->GetConfigValue('config_contact_number');
                            	$ofc_num =  explode(",",$head_ofc_num);
                            	foreach($ofc_num as $key => $value) {
                            ?>
  		                        <a href="tel:<?php echo $value; ?>"><?php echo $value; ?></a>
  		                    <?php if($key < count($ofc_num) - 1) { ?> , <?php } ?>
		                    <?php } ?>
		                </div>
		            </div>
		        </div>
    		    <div class="col-md-6 py-3">
    		        <div  class="contact-detail">
    		            <div class="px-3">
      		                <img src="<?php echo FRONTASSETS; ?>images/mail.svg" alt="Email" style="height: 20px">
      		                <h5>Email</h5>
      		                <!-- <a href="mailto:<?php// echo $this->General->GetConfigValue('config_email_address'); ?>"><?php// echo $this->General->GetConfigValue('config_email_address'); ?></a> -->
                            <?php 
                                $multi_email = explode(',', $this->General->GetConfigValue('config_email_address'));

                                foreach($multi_email as $key => $email_value)
                                {
                                    ?>
                                        <a href="mailto:<?php echo $email_value; ?>"><?php echo $email_value; ?></a><br>
                                    <?php
                                }
                            ?>
    		            </div>
    		        </div>
    		    </div>
		        <div class="col-md-6 py-3">
		            <div  class="contact-detail">
		                <div class="px-3">
  		                    <img src="<?php echo FRONTASSETS; ?>images/web.svg" alt="Website" style="height: 20px">
  		                    <h5>Website</h5>
  		                    <a href="<?php echo $this->General->GetConfigValue('config_website'); ?>"><?php echo $this->General->GetConfigValue('config_website'); ?></a>
		                </div>
		            </div>
		        </div>
		    </div>
  	</div>
  </div>
</section>
      
<section class="section-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-6 wow fadeInLeft">
          <div class="contact-form side-inquiry-form">
            <h4>Contact Us</h4>
            <?php echo $this->Form->create('ContactUs',array('url'=>array('controller'=> 'ContactUs','action' => 'index'),'id' => "ContactForm",'class' => 'custom-form')) ; ?>
              <div class="form-group">
                <input type="text" class="form-control" name="data[ContactUs][full_name]" aria-describedby="emailHelp" placeholder="Name">
              </div>
              <div class="form-group">
                <input type="email" class="form-control" name="data[ContactUs][email]" aria-describedby="emailHelp" placeholder="Enter email">
              </div>
              <div class="form-group">
                <input type="number" class="form-control" name="data[ContactUs][phone]" placeholder="Mobile Number">
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="data[ContactUs][address]" placeholder="Address">
              </div>
              <div class="form-group">
                <textarea type="text" class="form-control" name="data[ContactUs][message]" placeholder="Message"></textarea>
              </div>
              <input class="submit_btn" type="submit" value="Submit" >
            </form>
          </div>
      </div>
      <div class="col-md-6">
        <div class="mapouter">
    			<div class="gmap_canvas">
    				<iframe src="<?php echo $this->General->GetConfigValue('config_map_link'); ?>" width="600" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    			</div>
    		</div>
      </div>
    </div>
  </div>
</section>
<script src="<?php echo ASSETS_URL;?>global/plugins/jquery-1.11.0.min.js" type="text/javascript"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>

<style type="text/css">
  .error_message_yns{
    color: red;
  }

</style>

<script type="text/javascript">
    
   $('.only_numbers').keyup(function(e)
    {
        if (/\D/g.test(this.value))
        {
            this.value = this.value.replace(/\D/g, '');
        }
    });


$.validator.format
     $("#ContactForm").validate({
    ignore: "", 
    errorElement: 'label', 
    errorClass: 'error_message_yns', 
    highlight: function(element, errorClass, validClass) {
    },
    unhighlight: function(element, errorClass, validClass) {
    },
   
        rules: {    
            "data[ContactUs][full_name]": {
                required : true,
                minlength: 2,
            },
           "data[ContactUs][email]": {
                required : true,
                email:true,
            },
            "data[ContactUs][phone]": {
                required : true,
                digits: true,
                minlength:10,
                maxlength:10,
            }, 
            "data[ContactUs][address]": {
                required : true,
                minlength: 2,
            },
            "data[ContactUs][message]": {
                required : true,
                minlength: 2,
            },
        },
        messages: {
            "data[ContactUs][full_name]": {
                required: "Enter Full Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[ContactUs][email]": {
                required: "Enter Email",
                email:"Please enter valid email address"
               
            },
            "data[ContactUs][phone]": {
                required: "Enter Phone Number",
                digits: "Enter valid Phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[ContactUs][address]": {
                required: "Enter Address",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[ContactUs][message]": {
                required: "Enter message",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
        }
    });

</script>