<header class="header-appear">
 <nav class="navbar navbar-expand-lg sp-header">
 	<a class="navbar-brand" href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>"><img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_front_logo'); ?>"></a>
	<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		<span class="navbar-toggler-icon"><img src="<?php echo FRONTASSETS; ?>images/menu.png" alt=""></span>
	</button>    
	<div class="collapse navbar-collapse ml-auto bg-color-scheme" id="navbarSupportedContent">
		<ul class="navbar-nav ml-auto">
			
			<?php 
				if($this->request->params['controller'] == 'Home') 
				{
					$home_active = "active";
				} else {
					$home_active = "";
				}
			?>
			<li class="nav-item <?php echo $home_active; ?>">
			<a class="nav-link" href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>">Home<span class="sr-only">(current)</span></a>
			</li>
			<?php 
				if($this->request->params['controller'] == 'About') 
				{
					$about_active = "active";
				} else {
					$about_active = "";
				}
			?>
			<li class="nav-item <?php echo $about_active; ?>">
			<a class="nav-link" href="<?php echo Router::url(array('controller' => 'About', 'action' => 'index')); ?>">About Us</a>
			</li>
			<li class="nav-item dropdown">
				
				<?php 
					if($this->request->params['controller'] == 'Product') 
					{
						$product_active = "active";
					} else {
						$product_active = "";
					}
				?>
				<a class="nav-link dropdown-toggle <?php echo $product_active; ?>" href="javascript:void(0);" id="navbarDropdownMenuLink">
					Houseware <span class="menu-toggle" href="#">+</span>
				</a>
				
				<?php 
					$this->Product = ClassRegistry::init('Product');
					$product_menu = $this->Product->find('all',array(
								'contain' => array(),
								'conditions'=> array('Product.status' => 1),
								'order' => 'Product.sort_order ASC',
								'fields' => array('product_name','seo_url'),
					));
					$this->set('product_menu',$product_menu);
				?>
				<div class="dropdown-menu sub-menu" aria-labelledby="navbarDropdownMenuLink">
					
					<?php 
						foreach($product_menu as $pkey => $pvalue) { 
						$pro_active = (isset($this->request->params['pass'][0]) && !empty($this->request->params['pass'][0]))?$this->request->params['pass'][0]:"";
						if($pro_active == $pvalue['Product']['seo_url'])
						{
							$product_submenu_active = "active";
						} else {
							$product_submenu_active = "";
						}
					?>
						<a class="dropdown-item <?php echo $product_submenu_active; ?>" href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'product_detail',$pvalue['Product']['seo_url'])); ?>"><?php echo $pvalue['Product']['product_name']; ?></a>
					<?php } ?>
					
				</div>
			</li>
			<?php 
				if($this->request->params['controller'] == 'Blog') 
				{
					$blog_active = "active";
				} else {
					$blog_active = "";
				}
			?>

			<li class="nav-item">
				<a class="nav-link" href="<?php echo Router::url(array('controller' => 'DealerForm', 'action' => 'index')); ?>">Dealer</a>
			</li>
			

			<li class="nav-item <?php echo $blog_active; ?>">
			<a class="nav-link" href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'index')); ?>">Blogs</a>
			</li>
			
			<?php 
				if($this->request->params['controller'] == 'Testimonial') 
				{
					$testimonial_active = "active";
				} else {
					$testimonial_active = "";
				}
			?>

			<li class="nav-item">
				<a class="nav-link" href="<?php echo Router::url(array('controller' => 'Gallery', 'action' => 'index')); ?>">Gallery</a>
			</li>

			<!-- <li class="nav-item <?php echo $testimonial_active; ?>">
			<a class="nav-link" href="<?php echo Router::url(array('controller' => 'Testimonial', 'action' => 'index')); ?>">Testimonial</a>
			</li> -->
			
			<!-- <?php 
				if($this->request->params['controller'] == 'Faq') 
				{
					$faq_active = "active";
				} else {
					$faq_active = "";
				}
			?>
			<li class="nav-item <?php echo $faq_active; ?>">
			<a class="nav-link" href="<?php echo Router::url(array('controller' => 'Faq', 'action' => 'index')); ?>">Faq</a>
			</li> -->
		
			<?php 
				if($this->request->params['controller'] == 'ContactUs') 
				{
					$contact_us_active = "active";
				} else {
					$contact_us_active = "";
				}
			?>


			<li class="nav-item <?php echo $contact_us_active; ?>">
			<a class="nav-link" href="<?php echo Router::url(array('controller' => 'ContactUs', 'action' => 'index')); ?>">Contact Us</a>
			</li>
			<!-- <li class="nav-item">
			<a class="nav-link green-share" href="#" type="button" data-toggle="modal" data-target="#InquiryexampleModal">Inquiry Now</a>
			</li> -->
		</ul>
	</div>

</nav>
</header>


<div class="modal fade" id="InquiryexampleModal" tabindex="-1" role="dialog" aria-labelledby="InquiryexampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="InquiryexampleModalLabel">Inquiry Now</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php echo $this->Form->create('Inquiry',array('url'=>array('controller'=> 'Inquiry','action' => 'index'),'id' => "InquiryFormValidation",'class' => 'custom-form')) ; ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name=data[Inquiry][full_name] placeholder="Name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="email" class="form-control" name=data[Inquiry][email] placeholder="Enter email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name=data[Inquiry][phone] placeholder="Mobile Number">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name=data[Inquiry][subject] placeholder="Subject">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea type="text" class="form-control" name=data[Inquiry][message] placeholder="Message"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="modal-footer">
                                <input type="submit">
                            </div>
                        </div>
                    </div>  
                </form>
            </div>
        </div>
    </div>
</div>

<!-- <div class="social-media-right">
	<ul class="desktop-responsive">
		<li class="facebook"><a href="<?php echo $this->General->GetConfigValue('config_facebook'); ?>" target="_blank">Facebok</a><img src="<?php echo FRONTASSETS; ?>images/fixed-facebook.svg" alt="fixed-facebook"></li>
		<li class="instagram"><a href="<?php echo $this->General->GetConfigValue('config_instagram'); ?>" target="_blank">Instagram</a><img src="<?php echo FRONTASSETS; ?>images/fixed-instagram.svg" alt="fixed-instagram"></li>
		<li class="linkedin"><a href="<?php echo $this->General->GetConfigValue('config_linkedin'); ?>" target="_blank">LinkedIn</a><img src="<?php echo FRONTASSETS; ?>images/fixed-linkedin.svg" alt="fixed-linkedin"></li>
		<li class="twitter"><a href="<?php echo $this->General->GetConfigValue('config_twitter'); ?>" target="_blank">Twitter</a><img src="<?php echo FRONTASSETS; ?>images/fixed-twitter.svg" alt="fixed-twitter"></li>
		<li class="whatsapp"><a href="https://api.whatsapp.com/send?phone=<?php echo $this->General->GetConfigValue('config_whatsapp_contact_no'); ?>&amp;text=Hi%20there%21" target="_blank">Whatsapp</a><img src="<?php echo FRONTASSETS; ?>images/fixed-whatsapp.svg" alt="whatsapp"></li>
		
	</ul>
	<ul class="mobile-responsive">
		<li class="facebook"><a href="<?php echo $this->General->GetConfigValue('config_facebook'); ?>" target="_blank"><img src="<?php echo FRONTASSETS; ?>images/fixed-facebook.svg" alt="fixed-facebook"></a></li>
		<li class="instagram"><a href="<?php echo $this->General->GetConfigValue('config_instagram'); ?>" target="_blank"><img src="<?php echo FRONTASSETS; ?>images/fixed-instagram.svg" alt="fixed-instagram"></a></li>
		<li class="linkedin"><a href="<?php echo $this->General->GetConfigValue('config_linkedin'); ?>" target="_blank"><img src="<?php echo FRONTASSETS; ?>images/fixed-linkedin.svg" alt="fixed-linkedin"></a></li>
		<li class="twitter"><a href="<?php echo $this->General->GetConfigValue('config_twitter'); ?>" target="_blank"><img src="<?php echo FRONTASSETS; ?>images/fixed-twitter.svg" alt="fixed-twitter"></a></li>
		<li class="whatsapp"><a href="https://api.whatsapp.com/send?phone=<?php echo $this->General->GetConfigValue('config_whatsapp_contact_no'); ?>&amp;text=Hi%20there%21" target="_blank"><img src="<?php echo FRONTASSETS; ?>images/fixed-whatsapp.svg" alt="whatsapp"></a></li>
		
	</ul>
</div> -->
<?php 
    $brochure = $this->General->GetConfigValue('config_download_brochure');
    if(isset($brochure) && !empty($brochure)) {
?>
<div class="download-brochure">
	<ul>
		<li><a href="<?php echo SITE_URL .'files/'.$brochure; ?>">Download Brochure</a></li>
	</ul>
</div>
<?php } else { ?>
<div class="download-brochure">
	<ul>
		<li><a href="javascript:void(0);" target="_blank">Download Brochure</a></li>
	</ul>
</div>
<?php } ?>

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
$("#InquiryFormValidation").validate({
    ignore: "", 
    errorElement: 'label', 
    errorClass: 'error_message_yns', 
    highlight: function(element, errorClass, validClass) {
    },
    unhighlight: function(element, errorClass, validClass) {
    },
   
        rules: {    
            "data[Inquiry][full_name]": {
                required : true,
                minlength: 2,
            },
           "data[Inquiry][email]": {
                required : true,
                email:true,
            },
            "data[Inquiry][phone]": {
                required : true,
                digits: true,
                minlength:10,
                maxlength:10,
            }, 
            "data[Inquiry][subject]": {
                required : true,
                minlength: 2,
            },
            "data[Inquiry][message]": {
                required : true,
                minlength: 2,
            },
        },
        messages: {
            "data[Inquiry][full_name]": {
                required: "Enter Full Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[Inquiry][email]": {
                required: "Enter Email",
                email:"Please enter valid email address"
               
            },
            "data[Inquiry][phone]": {
                required: "Enter Phone Number",
                digits: "Enter valid Phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[Inquiry][subject]": {
                required: "Enter subject",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[Inquiry][message]": {
                required: "Enter message",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
        }
    });
</script>

<script>
	accordionNav = $(function(){
	$('.menu-toggle').click(function(e) {
		e.preventDefault();
		var toggleButton = $(this);
		if (toggleButton.next().hasClass('active')) {
			toggleButton.next().removeClass('active');
			toggleButton.next().slideUp(400);
			toggleButton.removeClass('rotate');
		 } else {
			toggleButton.parent().parent().find('.nav-item .sub-menu').removeClass('active');
			toggleButton.parent().parent().find('.nav-item .sub-menu').slideUp(400);
			toggleButton.parent().parent().find('.menu-toggle').removeClass('rotate');
			toggleButton.next().toggleClass('active');
			toggleButton.next().slideToggle(400);
			toggleButton.toggleClass('rotate');
		}
	});
});
</script>