<section>
  <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    
    <?php 
        foreach($slider as $key => $value) {  
            if($key == 0) 
            {
                $sactive = "active";
            } else {
                $sactive = "";
            }
    ?>
    <li data-target="#carouselExampleCaptions" data-slide-to="<?php echo $key; ?>" class="<?php echo $sactive; ?>"></li>
    <?php } ?>

  </ol>
  <!-- logo floating -->
  	<!-- <div class="logo-float-banner">
		<div class="logo-floating">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/flow.png" alt="flow">
		</div>
		<div class="logo-floating01">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/flow.png" alt="flow">
		</div>
		<div class="logo-floating04">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/flow.png" alt="flow">
		</div>
		
		<div class="logo-floating02">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/flow.png" alt="flow">
		</div>
		<div class="logo-floating03">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/flow.png" alt="flow">
		</div>
	</div> -->
	<!-- logo floating -->
  <div class="carousel-inner">
      
    <?php 
        foreach($slider as $key => $value) { 
        if($key == 0)
        {
            $active = "active";
        } else {
            $active = "";
        }
    ?>
    <div class="carousel-item <?php echo $active; ?>">
        
        <?php if($value['Slider']['option_select'] == "Video") { ?> 
          	<video autoplay muted loop id="myVideo">
    		  <source src="<?php echo SITE_URL .$value['Slider']['video']; ?>" type="video/mp4">
    		</video>
    	    <div class="carousel-caption">
    	      	<div>
    	        	<h5><?php echo $value['Slider']['title']; ?></h5>
    	        	<p><?php echo $value['Slider']['content']; ?></p>
    	        </div>
    	    </div>
	    <?php } else { ?>
            <img src="<?php echo SITE_URL .'files/'.$value['Slider']['image']; ?>" class="d-block w-100" alt="<?php echo $value['Slider']['title']; ?>">
            <div class="carousel-caption">
          	    <div>
    	            <h5><?php echo $value['Slider']['title']; ?></h5>
    	            <p><?php echo $value['Slider']['content']; ?></p>
                </div>
            </div>
	    <?php } ?>
	    
    </div>
    <?php } ?>
    
  </div>
  <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
</section>

<?php if(isset($video) && !empty($video)) { ?>
<section class="video-bg">
	<!-- <div class="logo-float-banner">
		<div class="logo-floating">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/toy-02.png" alt="flow">
		</div>
		<div class="logo-floating01">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/toy-03.png" alt="flow">
		</div>
		<div class="logo-floating03">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/toy-04.png" alt="flow">
		</div>
		
		<div class="logo-floating02">
				<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/toy-05.png" alt="flow">
		</div>
	</div> -->
 	<div class="container">
		<div id="video-slider" class="owl-carousel owl-theme">
		    
		    <?php foreach($video as $vkey => $vvalue) { ?>
		    <div class="item">
		    	<div class="row align-items-center">
					<div class="col-md-6 wow fadeInLeft">
						<h3><?php echo $vvalue['Video']['title']; ?></h3>
						<p><?php echo $vvalue['Video']['content']; ?></p>
					</div>
					<div class="col-md-6 wow fadeInRight">
						<iframe width="560" height="315" src="<?php echo $vvalue['Video']['link']; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
					</div>
				</div>
			</div>
			<?php } ?>
			
		</div>
	</div>
</section>
<?php } ?>

<section>
	<div class="about-section wow fadeInUp animated">
		<!-- logo floating -->
		<!-- <div class="logo-float">
			<div class="logo-floating">
					<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/fav.png" alt="fav">
			</div>
			<div class="logo-floating01">
					<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/fav.png" alt="fav">
			</div>
			
			<div class="logo-floating02">
					<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/fav.png" alt="fav">
			</div>
			<div class="logo-floating03">
					<img src="https://dev.nivida.in/SachinPlastic/assets/frontend/images/fav.png" alt="fav">
			</div>
		</div> -->
		<!-- logo floating -->
		<!-- <div class="container">
			<div class="row d-flex align-items-center">
				<div class="col-md-6 about-text">
					<h3><?php echo $about['About']['home_about_title']; ?></h3>
					<p><?php echo $about['About']['home_about_content']; ?></p>
					<a href="<?php echo Router::url(array('controller' => 'About', 'action' => 'index')); ?>">Read More
					<div class="box">
						<span></span>
						<span></span>
						<span></span>
						<span></span>
					</div>
					</a>
				</div>
				
				<?php if(isset($about_data) && !empty($about_data)) { ?>
				<div class="about-products col-md-6">
					<div id="about-slider" class="owl-carousel owl-theme">
					    
					    <?php foreach($about_data as $akey => $avalue) { ?>
					    <div class="item">
					    	<div class="position-relative">
						    	<img src="<?php echo SITE_URL .'files/'.$avalue['AboutData']['image']; ?>" alt="<?php echo $avalue['AboutData']['title']; ?>">
						    	<div class="about-product-text">
						    		<h4><?php echo $avalue['AboutData']['title']; ?></h4>
						    		<p><?php echo $avalue['AboutData']['content']; ?></p>
						    	</div>
					    	</div>
					    </div>
					    <?php } ?>
					    
					</div>
				</div>
				<?php } ?>
				
				
			</div>
		</div> -->
	</div>
</section>

<?php if(isset($product) && !empty($product)) { ?>
<section class="product-detail-sec">
	<div class="container">
		<div class="product-slider-heading">
			<h3>Our Popular Products</h3>
		</div>
	</div>
	<div id="products-slider" class="owl-carousel owl-theme">
	    
	    <?php foreach($product as $pkey => $pvalue) { ?>
	    <div class="item">
	    	<div class="product-detail-box">
	    		<img src="<?php echo SITE_URL .'files/'.$pvalue['Product']['product_image']; ?>" alt="<?php echo $pvalue['Product']['product_name']; ?>">
	    		<div class="product-detail-text">
	    			<div>
			    		<h5><?php echo $pvalue['Product']['product_name']; ?></h5>
			    		<p><?php echo substr($pvalue['Product']['product_short_detail'],0,100); ?></p>
			    		<a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'product_detail',$pvalue['Product']['seo_url'])); ?>">View Details</a>
		    		</div>
	    		</div>
	    	</div>
	    </div>
	    <?php } ?>
	    
	</div>
</section>
<?php } ?>


<section class="home-products-view-wrap-section">
   <div class="container">
      <div class="products-wrap-circle-box">
         <div class="sp_r-wrap">
            <div class="sp_r d-flex align-items-center justify-content-xxl-center justify-content-xl-center justify-content-md-center justify-content-sm-center justify-content-start px-xxl-0 px-xl-0 px-md-0 px-sm-0 px-4">
                <div class="sp_r-inner wow fadeInRight">
                    <img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/tubs-icon.png" />
                    <span><a href="">Tubs</a></span>
                </div>
            </div>
            <div class="sp_r  d-xxl-flex d-xl-flex d-md-flex d-sm-flex d-block align-items-center justify-content-xxl-between justify-content-xl-between justify-content-md-between justify-content-sm-between justify-content-start px-xxl-0 px-xl-0 px-md-0 px-sm-0 px-4">
               
                <div class="sp_r-inner  wow fadeInLeft mb-xxl-0 mb-xl-0 mb-md-0 mb-sm-0 mb-3">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/ghamelas.png" />
                    <span><a href="">Ghamelas</a></span>
                </div>
                <div class="sp_r-inner wow fadeInRight">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/bath-stools.png" />
                    <span><a href="">Bath Stools</a></span>
                </div>
            </div>
            <div class="sp_r d-xxl-flex d-xl-flex d-md-flex d-sm-flex d-block align-items-center justify-content-xxl-between justify-content-xl-between justify-content-md-between justify-content-sm-between justify-content-start px-xxl-0 px-xl-0 px-md-0 px-sm-0 px-4">
                <div class="sp_r-inner wow fadeInUp mb-xxl-0 mb-xl-0 mb-md-0 mb-sm-0 mb-3">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/mugs.png" />
                    <span><a href="">Mugs</a></span>
                </div>
                <div class="sp_r-inner wow fadeInUp">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/bathroom-ware.png" />
                    <span><a href="">Bathroom Ware</a></span>
                </div>
            </div>
            <div class="sp_r d-xxl-flex d-xl-flex d-md-flex d-sm-flex d-block align-items-center justify-content-xxl-between justify-content-xl-between justify-content-md-between justify-content-sm-between justify-content-start px-xxl-0 px-xl-0 px-md-0 px-sm-0 px-4">
                <div class="sp_r-inner wow fadeInLeft mb-xxl-0 mb-xl-0 mb-md-0 mb-sm-0 mb-3">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/buckets.png" />
                    <span><a href="">Bucket's</a></span>
                </div>
                <div class="sp_r-inner wow fadeInRight">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/garbage-buckets.png" />
                    <span><a href="">Garbage Buckets</a></span>
                </div>
            </div>
            <div class="sp_r d-xxl-flex d-xl-flex d-md-flex d-sm-flex d-block align-items-center justify-content-xxl-between justify-content-xl-between justify-content-md-between justify-content-sm-between justify-content-start px-xxl-0 px-xl-0 px-md-0 px-sm-0 px-4">
                <div class="sp_r-inner wow fadeInLeft mb-xxl-0 mb-xl-0 mb-md-0 mb-sm-0 mb-3">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/soap-tray.png" />
                    <span><a href="">Soap Tray</a></span>
                </div>
              
                <div class="sp_r-inner wow fadeInRight">
				<img class="img-fluid" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/supadi.png" />
                    <span><a href="">Dust Pen</a></span>
                </div>
            </div>
            <div class="sp_kg-center ">
                <img class="img-fluid wow fadeInUp" data-wow-delay="0.7s" data-wow-duration="1s" src="<?php echo SITE_URL; ?>assets/frontend/images/products-images-icon/sp-home-logo-01.png" />
            </div>
        </div>
      </div>
   </div>
</section>

<!-- <?php if(isset($bathHouseWare) && !empty($bathHouseWare)) { ?>
<section class="section-padding bath-bg">
 	<div class="row">
 		<div class="col-md-6"></div>
 		<div class="col-lg-6">
 			<div class="bacth-bg-text plastic-drum-text wow fadeInLeft">
				<h3><?php echo $bathHouseWare['BathHouseWare']['title']; ?></h3>
				<?php echo $bathHouseWare['BathHouseWare']['content']; ?>
				
				<a href="#">View in Detail
				<div class="box">
					<span></span>
					<span></span>
					<span></span>
					<span></span>
				</div>
				</a>
			</div>
 		</div>
	</div>
</section>
<?php } ?> -->


<section class="franchise-dealer">
	<div class="container">
		<div class="franchise-dealer-box">
			<div>
				<h3><?php echo $this->General->GetConfigValue('config_dealer_title'); ?></h3>
				<p><?php echo $this->General->GetConfigValue('config_dealer_headline'); ?></p>
			</div>
			<a href="<?php echo Router::url(array('controller' => 'DealerForm', 'action' => 'index')); ?>" type="button">Register Detail</a>
		</div>
	</div>
</section>

<!-- <div class="modal fade" id="dealerform" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
	    <div class="modal-content">
	        <div class="modal-header">
	            <h5 class="modal-title" id="exampleModalLabel">Dealer Form</h5>
	            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                <span aria-hidden="true">&times;</span>
	            </button>
	        </div>
	        <div class="modal-body">
		        <?php echo $this->Form->create('DealerForm',array('url'=>array('controller'=> 'DealerForm','action' => 'index'),'id' => "DealerFormValidation",'class' => 'custom-form')) ; ?>
		            <div class="row">
		        		<div class="col-md-6">
				          	<div class="form-group">
					            <input type="text" class="form-control" name="data[DealerForm][full_name]" placeholder="Dealer Name">
				          	</div>
			          	</div>
			          	<div class="col-md-6">
				          	<div class="form-group">
					            <input type="email" class="form-control" name="data[DealerForm][email]" placeholder="Enter email">
				          	</div>
			          	</div>
			          	<div class="col-md-6">
				          	<div class="form-group">
					            <input type="text" class="form-control" name="data[DealerForm][phone]" placeholder="Mobile Number">
				          	</div>
			          	</div>
			          	<div class="col-md-6">
				          	<div class="form-group">
					            <input type="text" class="form-control" name="data[DealerForm][address]" placeholder="Address">
				          	</div>
			          	</div>
			          	<div class="col-md-12">
				          	<div class="form-group">
					            <textarea type="text" class="form-control" name="data[DealerForm][message]" placeholder="Message"></textarea>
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
</div> -->

<?php if(isset($testimonial) && !empty($testimonial)) { ?>
<section class="section-padding wow fadeInLeft">
	<div class="ml-auto testimonial">
		<div id="testimonial-slider" class="owl-carousel owl-theme">
		    
		    <?php foreach($testimonial as $tkey => $tvalue) { ?>
		    <div class="item">
		    	<div class="testimonial-box">
		    		<div>
			    	<p><?php echo $tvalue['Testimonial']['testimonial_content']; ?></p>
			    	<span>- <?php echo $tvalue['Testimonial']['name']; ?></span>
			    	</div>
		    	</div>
			</div>
			<?php } ?>
			
		</div>
	</div>
</section>
<?php } ?>

<?php if(isset($blog) && !empty($blog)) { ?>
<section class="blog-bg">
	<div class="container">
		<div class="blog-text-bg-sec text-center">
			<h3><?php echo $this->General->GetConfigValue('config_blog_title'); ?></h3>
			<p"><?php echo $this->General->GetConfigValue('config_blog_headline'); ?></p>
		</div>
		<div class="row">
		    
		    <?php foreach($latest_blog as $lbkey => $lbvalue) { ?>
		    <div class="col-lg-4 col-md-6">
		    	<div class="blog-box">
		    		<img src="<?php echo SITE_URL .'files/'.$lbvalue['Blog']['blog_image']; ?>" alt="<?php echo $lbvalue['Blog']['title']; ?>">
		    		<h5><?php echo $lbvalue['Blog']['title']; ?></h5>
		    		<p><?php echo $lbvalue['Blog']['short_detail']; ?></p>
		    		<a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$lbvalue['Blog']['seo_keyword'])); ?>">Read More</a>
		    	</div>
		    </div>
		    <?php } ?>
		    
		    <div class="col-lg-4 col-md-6">
		    	<div class="row">
		    	    
		    	    <?php foreach($blog as $bkey => $bvalue) { ?>
		    		<div class="col-md-12">
		    			<div class="blog-box-sub">
				    		<div class="d-flex">
				    			<img src="<?php echo SITE_URL .'files/'.$bvalue['Blog']['blog_image']; ?>" alt="<?php echo $bvalue['Blog']['title']; ?>">
					    		<div>
						    		<h5><?php echo $bvalue['Blog']['title']; ?></h5>
						    		<p><?php echo substr($bvalue['Blog']['short_detail'],0,50); ?></p>
					    			<a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$bvalue['Blog']['seo_keyword'])); ?>">Read More</a>
					    		</div>
				    		</div>
				    	</div>
		    		</div>
		    		<?php } ?>
		    		
		    		<div class="col-md-12">
		    			<a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'index')); ?>" class="blog-view-all">View All</a>
		    		</div>
		    	</div>
		    </div>
		</div>
	</div>
</section>
<?php } ?>

<!--<section class="contact-form contact-form-bg">
	<div class="container">
		<h3>Get in Touch Now</h3>
	      <div class="wow fadeInLeft">
	        <div class="side-inquiry-form">
	        <?php echo $this->Form->create('GetInTouch',array('url'=>array('controller'=> 'GetInTouch','action' => 'index'),'id' => "GetInTouchForm",'class' => 'custom-form')) ; ?>
	        	<div class="row">
	        		<div class="col-md-6">
			          	<div class="form-group">
				            <input type="text" class="form-control" name=data[GetInTouch][full_name] aria-describedby="emailHelp" placeholder="Name">
			          	</div>
		          	</div>
		          	<div class="col-md-6">
			          	<div class="form-group">
				            <input type="email" class="form-control" name=data[GetInTouch][email] aria-describedby="email" placeholder="Enter email">
			          	</div>
		          	</div>
		          	<div class="col-md-6">
			          	<div class="form-group">
				            <input type="text" class="form-control" name=data[GetInTouch][phone] placeholder="Mobile Number">
			          	</div>
		          	</div>
		          	<div class="col-md-6">
			          	<div class="form-group">
				            <input type="text" class="form-control" name=data[GetInTouch][address] placeholder="Address">
			          	</div>
		          	</div>
		          	<div class="col-md-12">
			          	<div class="form-group">
				            <textarea type="text" class="form-control" name=data[GetInTouch][message] placeholder="Message"></textarea>
			          	</div>
		          	</div>
		          	<div class="col-md-12 text-center">
			          <input type="submit">
		          	</div>
		        </div>  
	        </form>
	        </div>
	      </div>
	</div>
</section>-->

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
$("#GetInTouchForm").validate({
    ignore: "", 
    errorElement: 'label', 
    errorClass: 'error_message_yns', 
    highlight: function(element, errorClass, validClass) {
    },
    unhighlight: function(element, errorClass, validClass) {
    },
   
        rules: {    
            "data[GetInTouch][full_name]": {
                required : true,
                minlength: 2,
            },
           "data[GetInTouch][email]": {
                required : true,
                email:true,
            },
            "data[GetInTouch][phone]": {
                required : true,
                digits: true,
                minlength:10,
                maxlength:10,
            }, 
            "data[GetInTouch][address]": {
                required : true,
                minlength: 2,
            },
            "data[GetInTouch][message]": {
                required : true,
                minlength: 2,
            },
        },
        messages: {
            "data[GetInTouch][full_name]": {
                required: "Enter Full Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[GetInTouch][email]": {
                required: "Enter Email",
                email:"Please enter valid email address"
               
            },
            "data[GetInTouch][phone]": {
                required: "Enter Phone Number",
                digits: "Enter valid Phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[GetInTouch][address]": {
                required: "Enter address",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[GetInTouch][message]": {
                required: "Enter message",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
        }
    });
</script>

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
        // Filter non-digits from input value.
        this.value = this.value.replace(/\D/g, '');
    }
});


$.validator.format
$("#DealerFormValidation").validate({
    ignore: "", 
    errorElement: 'label', 
    errorClass: 'error_message_yns', 
    highlight: function(element, errorClass, validClass) {
    },
    unhighlight: function(element, errorClass, validClass) {
    },
   
        rules: {    
            "data[DealerForm][full_name]": {
                required : true,
                minlength: 2,
            },
           "data[DealerForm][email]": {
                required : true,
                email:true,
            },
            "data[DealerForm][phone]": {
                required : true,
                digits: true,
                minlength:10,
                maxlength:10,
            }, 
            "data[DealerForm][address]": {
                required : true,
                minlength: 2,
            },
            "data[DealerForm][message]": {
                required : true,
                minlength: 2,
            },
        },
        messages: {
            "data[DealerForm][full_name]": {
                required: "Enter Full Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[DealerForm][email]": {
                required: "Enter Email",
                email:"Please enter valid email address"
               
            },
            "data[DealerForm][phone]": {
                required: "Enter Phone Number",
                digits: "Enter valid Phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[DealerForm][address]": {
                required: "Enter address",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[DealerForm][message]": {
                required: "Enter message",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
        }
    });
</script>
