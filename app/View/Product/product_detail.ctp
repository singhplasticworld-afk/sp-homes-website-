<section>
  <div class="about-us-page">
    <img src="<?php echo SITE_URL .'files/'.$productDetail['Product']['banner_image']; ?>" alt="<?php echo $productDetail['Product']['product_name']; ?>" class="w-100">
    <div class="page-title">
      <div>
        <h1><?php echo $productDetail['Product']['product_name']; ?></h1>
        
        <?php if(isset($productDetail['Product']['banner_content']) && !empty($productDetail['Product']['banner_content'])) { ?>
        <p><?php echo $productDetail['Product']['banner_content']; ?></p>
        <?php } ?>
        
      </div>
    </div>
  </div>
</section>

<section class="about-us-page-padding">
<div class="container">
    <div class="row">
        <div class="col-md-5">
    		<div class="side-left-img-sub">
    			<div class="side-menu-img-widget">
        			<div class="sticky-heding">
	        			<div class="sticky">
		        			<h4>Color Option</h4>
				            <ul class="nav nav-tabs product-color-tab" id="myTab" role="tablist">
				                
				                <?php 
				                    foreach($productDetail['ProductImage'] as $pckey => $pcvalue) { 
				                    if($pckey == 0)
				                    {
				                        $active_clr_tab = "active";
				                        $aria = "true";
				                    } else {
				                        $active_clr_tab = "";
				                        $aria = "false";
				                    }
				                ?>
				                <li class="nav-item" role="presentation">
				                  <a class="nav-link <?php echo $active_clr_tab; ?>" id="<?php echo $pcvalue['seo_keyword']; ?>-tab" data-toggle="tab" href="#<?php echo $pcvalue['seo_keyword']; ?>" role="tab" aria-controls="<?php echo $pcvalue['seo_keyword']; ?>" aria-selected="<?php echo $aria; ?>">
				                    <div style="width: 20px; height: 20px; background-color: <?= $pcvalue['color_code'] ?>; border-radius: 30px"></div>
				                  </a>
				                </li>
				                <?php } ?>
				                
				            </ul>
			                <div class="tab-content" id="myTabContent">
			                    <?php foreach($productDetail['ProductImage'] as $pikey => $pivalue) { 
                                        if($pikey == 0)
                                        {
                                            $active = "show active";
                                        } else {
                                            $active = "";
                                        }
                                ?>
				                <div class="tab-pane fade <?php echo $active; ?>" id="<?php echo $pivalue['seo_keyword']; ?>" role="tabpanel" aria-labelledby="<?php echo $pivalue['seo_keyword']; ?>-tab">
				                    <img src="<?php echo SITE_URL .'files/'.$pivalue['image']; ?>" alt="" class="w-100">
				                </div>
				                <?php } ?>
			                </div>
		        		</div>
	        		</div>
        		</div>
    		</div>        		
        </div>
        
        <?php if(isset($productDetail['ProductDetail']) && !empty($productDetail['ProductDetail'])) { ?>
        <div class="col-md-7">
			<div class="side-menu-img-widget">
				<h4 class="text-left mb-2">Product Details</h4>
                <div class="table-responsive">
    		        <table>
    		            <tbody>
    		              <tr>
    		                <th>Code</th>
    		                <th>Name</th>
    		                <th>Size(in LTR)</th>
    		                <th class="product-table">MRP</th>
    		                <th>Color</th>
    		              </tr>
    		              <?php foreach($productDetail['ProductDetail'] as $pdkey => $pdvalue) { ?>
    		              <tr>
    		                <td><?php echo $pdvalue['code']; ?></td>
    		                <td class="product-color"><?php echo $pdvalue['name']; ?></td>
    		                <td><?php echo $pdvalue['size']; ?></td>
    		                <td class="product-table"><?php echo $pdvalue['mrp']; ?></td>
    		                <td class="d-flex">
    		                  <span style="width: 15px; height: 15px; background-color: #4280B7; margin: 5px"></span>
    		                  <span style="width: 15px; height: 15px; background-color: #F05919; margin: 5px"></span>
    		                  <span style="width: 15px; height: 15px; background-color: #C5CFD5; margin: 5px"></span>
    		                  <span style="width: 15px; height: 15px; background-color: #D22648; margin: 5px"></span>
    		                  <span style="width: 15px; height: 15px; background-color: #BABABA; margin: 5px"></span>
    		                </td>
    		              </tr>
    		              <?php } ?>
    		            </tbody>
    		        </table>
		        </div>
			</div>
        </div>
        <?php } ?>
        
    </div>
    <div class="row">
        <div class="col-md-12">
        	<div class="p-description">
                <h4 class="mb-2">Product Description</h4>
                <!--<h2 class="text-left"><?php echo $productDetail['Product']['product_name']; ?></h2>-->
                <p><?php echo $productDetail['Product']['product_short_detail']; ?></p>
        	</div>

        </div>
    </div> 
    <div class="row">
        <div class="col-md-6 plastic-drum-text wow fadeInRight">
            <?php echo $productDetail['Product']['product_detail']; ?>
        </div>
        <div class="col-md-6 wow fadeInLeft">
            <div class="side-inquiry-form">
            <h4>Inquiry Form</h4>
            <?php echo $this->Form->create('ProductInquiry',array('url'=>array('controller'=> 'ProductInquiry','action' => 'index'),'id' => "ProductInquiryForm",'class' => 'custom-form')) ; ?>
            <input type="hidden" name="data[ProductInquiry][product_name]" value="<?php echo $productDetail['Product']['product_name']; ?>" >
            <div class="form-group">
              <input type="text" class="form-control" name="data[ProductInquiry][name]" aria-describedby="emailHelp" placeholder="Name">
            </div>
            <div class="form-group">
              <input type="email" class="form-control" name="data[ProductInquiry][email]" aria-describedby="emailHelp" placeholder="Enter email">
            </div>
            <div class="form-group">
              <input type="text" name="data[ProductInquiry][phone]" class="form-control" placeholder="Mobile Number">
            </div>
            <div class="form-group">
              <input type="text" name="data[ProductInquiry][address]"  class="form-control" placeholder="Address">
            </div>
            <div class="form-group">
              <textarea type="text" name="data[ProductInquiry][message]" class="form-control" placeholder="Message"></textarea>
            </div>
            <button type="submit" >Submit</button>
          </form>
          </div>
        </div>  
    </div>
    <div class="wow fadeInUp">
        <h4>Place Your Order Now!</h4>
        <ul>
          <p>We are one of the eminent Houseware Products or Plastic Tubs Exporters and Suppliers in India. If you are interested and want to place bulk orders for reselling purpose or more, contact us. We can meet your bulk demands as promised.</p>
        </ul>
    </div>
</div>
</section> 

<?php if(isset($all_product) && !empty($all_product)) { ?>
<section class="product-detail-sec">
	<div class="container-fluid">
		<div class="product-slider-heading">
			<h3>Similar Products</h3>
		</div>
    	<div id="products-slider" class="owl-carousel owl-theme">
    	    
    	    <?php foreach($all_product as $apkey => $apvalue) { ?>
    	    <div class="item">
    	    	<div class="product-detail-box">
    	    		<img src="<?php echo SITE_URL .'files/'.$apvalue['Product']['product_image']; ?>" alt="<?php echo $apvalue['Product']['product_name']; ?>">
    	    		<div class="product-detail-text">
    	    			<div>
    			    		<h5><?php echo $apvalue['Product']['product_name']; ?></h5>
    			    		<p><?php echo substr($apvalue['Product']['product_short_detail'],0,50); ?></p>
    			    		<a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'product_detail',$apvalue['Product']['seo_url'])); ?>">View Details</a>
    		    		</div>
    	    		</div>
    	    	</div>
    	    </div>
    	    <?php } ?>
    	    
    	</div>
	</div>
</section>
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
     $("#ProductInquiryForm").validate({
    ignore: "", 
    errorElement: 'label', 
    errorClass: 'error_message_yns', 
    highlight: function(element, errorClass, validClass) {
    },
    unhighlight: function(element, errorClass, validClass) {
    },
   
        rules: {    
            "data[ProductInquiry][name]": {
                required : true,
                minlength: 2,
            },
           "data[ProductInquiry][email]": {
                required : true,
                email:true,
            },
            "data[ProductInquiry][phone]": {
                required : true,
                digits: true,
                minlength:10,
                maxlength:10,
            }, 
            "data[ProductInquiry][address]": {
                required : true,
                minlength: 2,
            },
            "data[ProductInquiry][message]": {
                required : true,
                minlength: 2,
            },
        },
        messages: {
            "data[ProductInquiry][name]": {
                required: "Enter Full Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[ProductInquiry][email]": {
                required: "Enter Email",
                email:"Please enter valid email address"
               
            },
            "data[ProductInquiry][phone]": {
                required: "Enter Phone Number",
                digits: "Enter valid Phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[ProductInquiry][address]": {
                required: "Enter Address",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[ProductInquiry][message]": {
                required: "Enter message",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
        }
    });

</script>