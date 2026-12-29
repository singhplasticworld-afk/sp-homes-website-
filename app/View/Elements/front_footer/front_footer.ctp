<footer class="section-padding contact-section footer-wrap_section">
	<div class="container">
		<div class="row">
			<div class="col-xl-4 col-lg-4 col-md-3 col-sm-4 col-6">
				<h5>Quick Links</h5>
				<ul>
					<li><a href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>">Home</a></li>
					<li><a href="<?php echo Router::url(array('controller' => 'About', 'action' => 'index')); ?>">Company Profile</a></li>
					<li><a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'index')); ?>">Our Products</a></li>
					<li><a href="<?php echo Router::url(array('controller' => 'ContactUs', 'action' => 'index')); ?>">Contact Us</a></li>
				</ul>

				<!-- <div class="footer-social-icon">
					<ul>
						<li><img src=""></li>
						<li><img src=""></li>
						<li><img src=""></li>
						<li><img src=""></li>
					</ul>
				</div> -->
			</div>
			
			<?php 
	            $this->Product = ClassRegistry::init('Product');
	            $product_menu = $this->Product->find('all',array(
	                        'contain' => array(),
	                        'conditions'=> array('Product.status' => 1),
	                        'order' => 'Product.sort_order ASC',
	                        'fields' => array('product_name','seo_url'),
	                        //'limit' => 6,
	            ));
	            $this->set('product_menu',$product_menu);
            ?>
            <?php if(isset($product_menu) && !empty($product_menu)) { ?> 
			<div class="col-xl-4 col-lg-4 col-md-5 col-sm-8 col-6">
				<h5>Products Links</h5>
				<ul class="row">
				    
				    <?php foreach($product_menu as $pkey => $pvalue) { ?>
					<li class="col-md-6 col-sm-6 col-12">
					    <a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'product_detail',$pvalue['Product']['seo_url'])); ?>"><?php echo $pvalue['Product']['product_name']; ?></a>
					</li>
					<?php } ?>
					
				</ul>
			</div>
			<?php } ?>
			
			<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12 social-icon">
				<h5>Reach Us</h5>
				<ul>
					<li class="d-flex align-items-center"><img src="<?php echo FRONTASSETS; ?>images/mail.svg" alt="Email">
					    <a href="mailto:<?php echo $this->General->GetConfigValue('config_footer_email'); ?>"><?php echo $this->General->GetConfigValue('config_footer_email'); ?></a>
					</li>
					<li class="d-flex align-items-center"><img src="<?php echo FRONTASSETS; ?>images/call.svg" alt="Phone">
						<div>
						    <?php 
	                        	$head_ofc_num = $this->General->GetConfigValue('config_contact_number');
	                        	$ofc_num =  explode(",",$head_ofc_num);
	                        	foreach($ofc_num as $key => $value) {
	                        ?>
						    <a href="tel:<?php echo $value; ?>"><?php echo $value; ?></a>
						    <?php if($key < count($ofc_num) - 1) { ?> <?php } ?>
						    <?php } ?>
						</div>
					</li>
					<li class="d-flex align-items-center"><img src="<?php echo FRONTASSETS; ?>images/location.svg" alt="Address"><a href="javascript:void(0);"><?php echo $this->General->GetConfigValue('config_footer_address'); ?></a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="footer-last mt-auto py-3 text-left">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-10">
		  			<p>&copy; Copyright <?php echo date('Y'); ?> All Rights Reserved</p>
				</div>
				<div class="col-md-6 col-2">
				      <p class="designed-copyright">
				        <a href="https://www.nivida.in/" target="_blank" class="copylogo">
				         <img src="<?php echo FRONTASSETS; ?>images/copyright-img.png" class="img-copyright" alt="Nivida">
				        </a>
				      </p>
				</div>
			</div>   
		</div>
	</div>
</footer>