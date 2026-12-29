<?php echo $this->Session->flash(); ?>
<div class="page-bar">
    <ul class="page-breadcrumb">
        <li>
            <i class="fa fa-home"></i>
            <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard','admin' => true, 'plugin' => false)); ?>">Home</a>
            <i class="fa fa-angle-right"></i>
        </li>
        <li>
            <a href="javascript:;">Setting</a>
          
        </li>
        
    </ul>
</div>
<!-- END PAGE HEADER-->


<!-- BEGIN PAGE CONTENT-->
<div class="row">
<div class="col-md-12">
<!-- BEGIN VALIDATION STATES-->
<div class="portlet">
<div class="portlet-title">
    <div class="caption">
        
  <i class="icon-settings"></i><b>Setup </b>Configuration

    </div>
    <div class="tools">
        <a href="javascript:;" class="collapse"> </a>
    </div>
</div>



<div class="portlet-body form">
<!-- BEGIN FORM-->



<?php echo $this->Form->create('Setting', array('class' => 'form-horizontal SettingFormClass', 'type' => "file", 'id' => 'EditForm')); ?>
<div class="form-body">

<div class="tabbable-line">
<ul class="nav nav-tabs ">
    <li class="active">
        <a href="#general" data-toggle="tab">
            General </a>
    </li>
    <li>
        <a href="#home_headlines" data-toggle="tab">
            Home Page Content
        </a>
    </li>
    <li>
        <a href="#banner" data-toggle="tab">
            Banner
        </a>
    </li>
    <li>
        <a href="#image" data-toggle="tab">
            Image </a>
    </li>
    <li>
        <a href="#seo" data-toggle="tab">
            SEO</a>
    </li>
    <li>
        <a href="#contact_detail" data-toggle="tab">
            Contact Us</a>
    </li>
    <li>
        <a href="#footer" data-toggle="tab">
            Footer</a>
    </li>
</ul>
<div class="tab-content">

<div class="tab-pane active" id="general">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Name<span class="required">*</span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_name', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'required'=>true,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_name'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Email<span class="required">*</span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_email', array('type' => 'text','label' => FALSE_VALUE, 'required'=>true, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_email'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Whatsapp Contact No.<span class="required">*</span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_whatsapp_contact_no', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'required'=>true,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_whatsapp_contact_no'))); ?>
                </div>
            </div>
        </div>
    </div>

    <!--<div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Contact No. <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_contact_no', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'required'=>true,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_contact_no'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Address <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_address', array('type' => 'textarea','rows' => 2,'label' => FALSE_VALUE, 'required'=>true, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_address'))); ?>
                </div>
            </div>
        </div>
    </div>-->
    <!--<div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Inquiry Email</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_inquiry_email', array('type' => 'text','label' => FALSE_VALUE, 'required'=>true, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_inquiry_email'))); ?>
                </div>
            </div>
        </div>
    </div>-->
</div>

<div class="tab-pane" id="home_headlines">
    <h4>Brochure</h4>
    <div class="row">
        
        <?php
            $ext = pathinfo($this->request->data['Setting']['thumb15'], PATHINFO_EXTENSION);
            if($ext == 'pdf') 
            {
              $pdf_img = PDF_IMAGE_PATH; 
    
            }
            else
            {
              $pdf_img = NO_IMAGE;
            }
        ?>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Brochure</label>
                <div class="col-md-9"><a href="" id="thumb-image15" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo $pdf_img; ?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_download_brochure", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image15','value' => $this->General->GetConfigValue('config_download_brochure'))) ?>
                </div>
            </div>
        </div>
    </div>
    <h4>Become a franchise Dealer</h4>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Title</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_dealer_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_dealer_title'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Headline</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_dealer_headline', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_dealer_headline'))); ?>
                </div>
            </div>
        </div>
    </div>
    <h4>Blogs</h4>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Title</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_blog_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_blog_title'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Headline</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_blog_headline', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_blog_headline'))); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tab-pane" id="banner">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">About Banner</label>
                <div class="col-md-9"><a href="" id="thumb-image5" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb5']) ? $this->request->data['Setting']['thumb5'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_about_banner_image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image5','value' => $this->General->GetConfigValue('config_about_banner_image'))) ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">About Banner Content </label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_about_banner_content', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'required'=>true,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_about_banner_content'))); ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product Banner</label>
                <div class="col-md-9"><a href="" id="thumb-image12" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb12']) ? $this->request->data['Setting']['thumb12'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_product_banner_image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image12','value' => $this->General->GetConfigValue('config_product_banner_image'))) ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product Banner Content </label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_product_banner_content', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'required'=>true,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_product_banner_content'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Contact Us Banner</label>
                <div class="col-md-9"><a href="" id="thumb-image14" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb14']) ? $this->request->data['Setting']['thumb14'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_contact_banner", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image14','value' => $this->General->GetConfigValue('config_contact_banner'))) ?>
                </div>
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Contact Us Banner Content </label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_contact_banner_content', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'required'=>true,'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_contact_banner_content'))); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tab-pane" id="image">
    <div class="row">
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Admin Logo</label>
                <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb1']) ? $this->request->data['Setting']['thumb1'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_logo", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1','value' => $this->General->GetConfigValue('config_logo'))) ?>
                </div>
            </div>
         </div> 
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Front Logo</label>
                <div class="col-md-9"><a href="" id="thumb-image3" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb3']) ? $this->request->data['Setting']['thumb3'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_front_logo", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image3','value' => $this->General->GetConfigValue('config_front_logo'))) ?>
                </div>
            </div>
         </div> 
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Fav Icon</label>
                <div class="col-md-9"><a href="" id="thumb-image2" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb2']) ? $this->request->data['Setting']['thumb2'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_fav_icon", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image2','value' => $this->General->GetConfigValue('config_fav_icon'))) ?>
                </div>
            </div>
         </div>
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Footer Logo</label>
                <div class="col-md-9"><a href="" id="thumb-image4" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb4']) ? $this->request->data['Setting']['thumb4'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                    <?php echo $this->Form->input("config_footer_logo", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image4','value' => $this->General->GetConfigValue('config_footer_logo'))) ?>
                </div>
            </div>
         </div>
    </div>
</div>

<div class="tab-pane" id="seo">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Title</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_meta_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_meta_title'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Keyword</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_meta_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_meta_keyword'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Description</label>
                <div class="col-md-9">
                <?php echo $this->Form->input('config_meta_description', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_meta_description'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">SEO Keyword</label>
                <div class="col-md-9">
                <?php echo $this->Form->input('config_seo_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_seo_keyword'))); ?>
                </div>
            </div>
        </div>
    </div>
    
    <hr><h3>About Us</h3><hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Title</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_about_meta_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_about_meta_title'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Keyword</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_about_meta_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_about_meta_keyword'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Description</label>
                <div class="col-md-9">
                <?php echo $this->Form->input('config_about_meta_description', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_about_meta_description'))); ?>
                </div>
            </div>
        </div>
    </div>

    <hr><h3>Products</h3><hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Title</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_product_meta_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_product_meta_title'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Keyword</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_product_meta_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_product_meta_keyword'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Description</label>
                <div class="col-md-9">
                <?php echo $this->Form->input('config_product_meta_description', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_product_meta_description'))); ?>
                </div>
            </div>
        </div>
    </div>
    
    
    <hr><h3>Contact Us</h3><hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Title</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_contact_meta_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_contact_meta_title'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Keyword</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_contact_meta_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_contact_meta_keyword'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Meta Description</label>
                <div class="col-md-9">
                <?php echo $this->Form->input('config_contact_meta_description', array('type' => 'textarea','rows' =>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_contact_meta_description'))); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tab-pane" id="contact_detail">
    <div class="row">
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Map Link</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_map_link', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_map_link'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Office Address</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_postal_aaddress', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_postal_aaddress'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Contact Number</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_contact_number', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_contact_number'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Email Address</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_email_address', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_email_address'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Website</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_website', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_website'))); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tab-pane" id="footer">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Footer Content</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_footer_content', array('type' => 'textarea','rows'=>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_footer_content'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Address</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_footer_address', array('type' => 'textarea','rows'=>3,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_footer_address'))); ?>
                    <!--<strong>Note : Put &lt; br &gt; tag for next line</strong>-->
                </div>
            </div>
        </div>
    </div>
    <div class="row"> 
        <!--<div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Phone Number</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_footer_phone_number', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_footer_phone_number'))); ?>
                </div>
            </div>
        </div>-->
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Mobile Number</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_footer_mobile_number', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_footer_mobile_number'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row"> 
         <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Email</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_footer_email', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_footer_email'))); ?>
                </div>
            </div>
        </div>
    </div>

    <hr><h4>Social Link</h4><hr>
    <div class="row" >
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Facebook Link </label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_facebook', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_facebook'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Instagram Link</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_instagram', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_instagram'))); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Twitter Link</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_twitter', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_twitter'))); ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">LinkedIn Link</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_linkedin', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_linkedin'))); ?>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
</div>

</div>

<div class="form-actions">
    <div class="row">
        <div class="col-md-offset-3 col-md-9 custom_margin">
            <button type="submit" class="btn default">Submit</button>
           <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard','admin' => true, 'plugin' => false)); ?>" class="btn default">Back</a> 
        </div>
    </div>
</div>
</div>

<?php echo $this->Form->end(); ?>
<!-- END FORM-->
</div>
<!-- END VALIDATION STATES-->
</div>




<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/ckeditor/ckeditor.js"></script>  
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>

<style type="text/css">
  .error_message_yns{
    color: red;
  }

</style>
<script>
     $(".SettingFormClass").validate({
   // ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
    highlight: function (element, errorClass, validClass) { //only set color on this element
        return false;  // ensure this function stops
    },
   
        rules: {
            "data[Setting][config_company_name]": {
                required : true,
               
                
            },
              "data[Setting][config_company_email]": {
                required : true,
               
                
            },
            "data[Setting][config_company_address]": {
                required : true,
               
                
            },
            "data[Setting][config_company_contact_no]": {
                required : true,
                 /*minlength:10,
                 maxlength:10*/
            },
            
        },
        messages: {
            "data[Setting][config_company_name]": {
                required: "Please enter company name",
               
              
            },
            "data[Setting][config_company_email]": {
                required: "Please enter email id",
               
              
            },
            "data[Setting][config_company_address]": {
                required : "Please enter company address",
               
                
            },
            "data[Setting][config_company_contact_no]": {
                required: "Please enter contact number",
                  minlength: jQuery.validator.format("Please enter valid 10 digit contact number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit contact number")
              
            },
           
           
            
            
        }
    });


</script>





<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>