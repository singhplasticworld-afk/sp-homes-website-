<!-- BEGIN SIDEBAR -->
<div class="page-sidebar-wrapper">
	<!-- DOC: Set data-auto-scroll="false" to disable the sidebar from auto scrolling/focusing -->
	<!-- DOC: Change data-auto-speed="200" to adjust the sub menu slide up/down speed -->
	<div class="page-sidebar navbar-collapse collapse">
		<!-- BEGIN SIDEBAR MENU -->
		<ul class="page-sidebar-menu" data-auto-scroll="true" data-slide-speed="200">
			<!-- DOC: To remove the sidebar toggler from the sidebar you just need to completely remove the below "sidebar-toggler-wrapper" LI element -->
			<li class="sidebar-toggler-wrapper">
			<!-- BEGIN SIDEBAR TOGGLER BUTTON -->
				<div class="sidebar-toggler"></div>
				<!-- END SIDEBAR TOGGLER BUTTON -->
			</li>
			<!-- DOC: To remove the search box from the sidebar you just need to completely remove the below "sidebar-search-wrapper" LI element -->
			<li class="sidebar-search-wrapper">
				<form class="sidebar-search " action="extra_search.html" method="POST">
				</form>
				<!-- END RESPONSIVE QUICK SEARCH FORM -->
			</li>
	<li class="<?php if($this->params['action'] == 'admin_dashboard') { echo "start active open"; } ?>">
		<a href="javascript:;">
			<i class="fa fa-dashboard"></i>
			<span class="title">Dashboard</span>
			<span class="selected"></span>
			<span class="arrow <?php if($this->params['action'] == 'admin_dashboard') { echo " open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
			<li class="<?php if($this->params['action'] == 'admin_dashboard' && $this->params['controller'] == 'Users') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard','admin' => true, 'plugin' => false)); ?>">
				<i class="fa fa-dashboard"></i>
				Default Dashboard</a>
			</li>
		</ul>
	</li>

	<?php $HOMEPAGE_SETUP_CONTROLLER = array('Slider','Video','Testimonial','BathHouseWare'); ?>
	<li class="<?php if(in_array($this->params['controller'], $HOMEPAGE_SETUP_CONTROLLER)) { echo "start active open"; } ?>">		
		<a href="javascript:;">
		<i class="fa fa-file-image-o"></i>
		<span class="title">Home Page</span>
		<span class="arrow <?php if($this->params['action'] == 'admin_index' && $this->params['controller'] == $HOMEPAGE_SETUP_CONTROLLER) { echo "open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
			<li class="<?php if($this->params['action'] == 'admin_index' && $this->params['controller'] == 'Slider') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'Slider', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="fa fa-file-image-o"></i>
				Slider</a>
			</li>
			<li class="<?php if($this->params['action'] == 'admin_index' && $this->params['controller'] == 'Video') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'Video', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="fa fa-file-image-o"></i>
				Company Product Video</a>
			</li>
			<li class="<?php if($this->params['action'] == 'admin_index' && $this->params['controller'] == 'BathHouseWare') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'BathHouseWare', 'action' => 'edit/1','admin' => true, 'plugin' => false)); ?>">
				<i class="fa fa-file-image-o"></i>
				HouseWare Combo</a>
			</li>
			<li class="<?php if($this->params['action'] == 'admin_index' && $this->params['controller'] == 'Testimonial') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'Testimonial', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="fa fa-file-image-o"></i>
				Testimonial</a>
			</li>
		</ul>
	</li>

	<?php $ABOUT_SECTION_CONTROLLER = array('About','AboutData');   ?>
    <li class="<?php if(in_array($this->params['controller'], $ABOUT_SECTION_CONTROLLER)) { echo "start active open"; } ?>">
        <a href="javascript:;">
            <i class="fa fa-empire" aria-hidden="true"></i>
            <span class="title">About Page</span>
            <span class="arrow <?php if(in_array($this->params['controller'], $ABOUT_SECTION_CONTROLLER)) { echo " open"; } ?>"></span>
        </a>
        <ul class="sub-menu">
            <li class="<?php if($this->params['controller'] == 'About') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'About', 'action' => 'edit/1', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    About</a>
            </li>
            <li class="<?php if($this->params['controller'] == 'AboutData') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'AboutData', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    About Data</a>
            </li>
        </ul>
    </li>
    
    <?php $DEALER_SECTION_CONTROLLER = array('OurPartner');   ?>
    <li class="<?php if(in_array($this->params['controller'], $DEALER_SECTION_CONTROLLER)) { echo "start active open"; } ?>">
        <a href="javascript:;">
            <i class="fa fa-empire" aria-hidden="true"></i>
            <span class="title">Dealer Page</span>
            <span class="arrow <?php if(in_array($this->params['controller'], $DEALER_SECTION_CONTROLLER)) { echo " open"; } ?>"></span>
        </a>
        <ul class="sub-menu">
            <li class="<?php if($this->params['controller'] == 'OurPartner') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'OurPartner', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    Our Partner</a>
            </li>
        </ul>
    </li>
    
    <?php $PRODUCT_SECTION_CONTROLLER = array('Product','ProductImage','ProductInquiry');   ?>
    <li class="<?php if(in_array($this->params['controller'], $PRODUCT_SECTION_CONTROLLER)) { echo "start active open"; } ?>">
        <a href="javascript:;">
            <i class="fa fa-empire" aria-hidden="true"></i>
            <span class="title">Product Page</span>
            <span class="arrow <?php if(in_array($this->params['controller'], $PRODUCT_SECTION_CONTROLLER)) { echo " open"; } ?>"></span>
        </a>
        <ul class="sub-menu">
            <!--<li class="<?php if($this->params['controller'] == 'Category') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'Category', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    Category</a>
            </li>-->
            <li class="<?php if($this->params['controller'] == 'Product') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    Product</a>
            </li>
            <li class="<?php if($this->params['controller'] == 'ProductImage') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'ProductImage', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    Product Image</a>
            </li>
            <li class="<?php if($this->params['controller'] == 'ProductInquiry') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'ProductInquiry', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    Product Inquiry</a>
            </li>
        </ul>
    </li>
    
    <?php $BLOG_SECTION_CONTROLLER = array('Blog');   ?>
    <li class="<?php if(in_array($this->params['controller'], $BLOG_SECTION_CONTROLLER)) { echo "start active open"; } ?>">
        <a href="javascript:;">
            <i class="fa fa-empire" aria-hidden="true"></i>
            <span class="title">Blog Page</span>
            <span class="arrow <?php if(in_array($this->params['controller'], $BLOG_SECTION_CONTROLLER)) { echo " open"; } ?>"></span>
        </a>
        <ul class="sub-menu">
            <li class="<?php if($this->params['controller'] == 'Blog') { echo "active"; } ?>">
                <a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                    <i class="fa fa-empire"></i>
                    Blog</a>
            </li>
        </ul>
    </li>
    
    
	<?php $CONTACT_SETUP_CONTROLLER = array('ContactUs'); ?>
	<li class="<?php if(in_array($this->params['controller'], $CONTACT_SETUP_CONTROLLER)) { echo "start active open"; } ?>">
		<a href="javascript:;">
		<i class="icon-users"></i>
		<span class="title">Contact Us</span>
		<span class="arrow <?php if($this->params['controller'] == 'ContactUs') { echo "open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
		    <li class="<?php if($this->params['controller'] == 'ContactUs') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'ContactUs', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="icon-users"></i>
				    Contact Enquiry</a>
			</li>
		</ul>
	</li>
	
	<?php $DEALER_FORM_SETUP_CONTROLLER = array('DealerForm'); ?>
	<li class="<?php if(in_array($this->params['controller'], $DEALER_FORM_SETUP_CONTROLLER)) { echo "start active open"; } ?>">
		<a href="javascript:;">
		<i class="icon-users"></i>
		<span class="title">Dealer Form</span>
		<span class="arrow <?php if($this->params['controller'] == 'DealerForm') { echo "open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
		    <li class="<?php if($this->params['controller'] == 'DealerForm') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'DealerForm', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="icon-users"></i>
				    Dealer Form Enquiry</a>
			</li>
		</ul>
	</li>
	
	<?php $INQUIRY_FORM_SETUP_CONTROLLER = array('Inquiry'); ?>
	<!--<li class="<?php if(in_array($this->params['controller'], $INQUIRY_FORM_SETUP_CONTROLLER)) { echo "start active open"; } ?>">
		<a href="javascript:;">
		<i class="icon-users"></i>
		<span class="title">Inquiry Form</span>
		<span class="arrow <?php if($this->params['controller'] == 'Inquiry') { echo "open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
		    <li class="<?php if($this->params['controller'] == 'Inquiry') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'Inquiry', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="icon-users"></i>
				    Inquiry Form</a>
			</li>
		</ul>
	</li>-->
	
	<?php $INFORMATION_SETUP_CONTROLLER = array('InformationPage'); ?>
	<!--<li class="<?php if(in_array($this->params['controller'], $INFORMATION_SETUP_CONTROLLER)) { echo "start active open"; } ?>">
		<a href="javascript:;">
		<i class="icon-users"></i>
		<span class="title">Information Pages</span>
		<span class="arrow <?php if($this->params['controller'] == 'InformationPage') { echo "open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
		    <li class="<?php if($this->params['controller'] == 'InformationPage') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'InformationPage', 'action' => 'index','admin' => true, 'plugin' => false)); ?>">
				<i class="icon-users"></i>
				   Information Pages</a>
			</li>
		</ul>
	</li>-->

	<?php 
        $MASTER_SETUP_ACTION = array('admin_index','admin_edit',);
        $MASTER_SETUP_CONTROLLER = array('Setting');
    ?>
	<li class="<?php if(in_array($this->params['controller'], $MASTER_SETUP_CONTROLLER)) { echo "start active open"; } ?>">
		<a href="javascript:;">
		<i class="icon-wrench"></i>
		<span class="title">Configuration</span>
		<span class="arrow <?php if($this->params['action'] == 'admin_edit' && $this->params['controller'] == 'Setting') { echo "open"; } ?>"></span>
		</a>
		<ul class="sub-menu">
			<li class="<?php if($this->params['action'] == 'admin_edit' && $this->params['controller'] == 'Setting') { echo "active"; } ?>">
				<a href="<?php echo Router::url(array('controller' => 'Setting', 'action' => 'edit', 'config','admin' => true, 'plugin' => false)); ?>">
				<i class="icon-settings"></i>
				System Setup</a>
			</li>
		</ul>
	</li>


    	<?php $CMS_SECTION_CONTROLLER = array('FooterBlock','Menu');   ?>
        <!-- <li class="<?php if(in_array($this->params['controller'], $CMS_SECTION_CONTROLLER)) { echo "start active open"; } ?>">
            <a href="javascript:;">
                <i class="fa fa-external-link" aria-hidden="true"></i>
                <span class="title">CMS</span>
                <span class="arrow <?php if(in_array($this->params['controller'], $CMS_SECTION_CONTROLLER)) { echo " open"; } ?>"></span>
            </a>
            <ul class="sub-menu">
                <li class="<?php if($this->params['controller'] == 'FooterBlock') { echo "active"; } ?>">
                    <a href="<?php echo Router::url(array('controller' => 'FooterBlock', 'action' => 'edit/1', 'admin' => true, 'plugin' => false)); ?>">
                        <i class="fa fa-external-link"></i>
                        Footer Block</a>
                </li>
               <li class="<?php if($this->params['controller'] == 'Menu') { echo "active"; } ?>">
                    <a href="<?php echo Router::url(array('controller' => 'Menu', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                        <i class="fa fa-external-link"></i>
                        Menu</a>
                </li> 
            </ul>
        </li> -->		
	</ul>
	<!-- END SIDEBAR MENU -->
</div>
</div>
<!-- END SIDEBAR -->
