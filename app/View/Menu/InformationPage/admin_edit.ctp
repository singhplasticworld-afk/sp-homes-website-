  <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <i class="fa fa-home"></i>
                    <a href="<?php echo Router::url(array('controller' => 'InformationPage', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Home</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="<?php echo Router::url(array('controller' => 'InformationPage', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Information Page</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="javascript:void(0);">Edit</a>
                </li>
            </ul>
       
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <?php echo $this->Session->flash(); ?>
        <?php echo $this->Session->flash('auth'); ?>
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-building"></i>Edit Information Page
                        </div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <?php echo $this->Form->create('InformationPage', array('class' => 'form-horizontal InformationPageFormClass')); ?>
                        <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Title <span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('title', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Sort Order </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('sort_order', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-12">
                                    <div class="form-group">
 Description  <span class="required"> * </span> 
                                        <div class="col-md-12 tooltips">
                                            <?php echo $this->Form->input('description', array('type' => 'textarea',
                                                'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE, 'data-required' => '1', 'class' => 'ckeditor form-control', 'data-error-container' => '#editor2_error')); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Meta Title  </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('meta_title', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Meta Description  </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('meta_description', array('type' => 'textarea',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>


                            </div>



                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Meta Keyword </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('meta_keyword', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">SEO Keyword <span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('seo_keyword', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Image</label>
                                        <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['InformationPage']['thumb1']) ? $this->request->data['InformationPage']['thumb1'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                            <?php echo $this->Form->input("image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1')) ?>
                                            <small><b>Image Dimensions 755px(W) X 405px(H)</b></small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Status<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php

                                            $StatusArray=array('1'=>'Active','2'=>'Inactive');

                                            echo $this->Form->input('status', array('options' => array($StatusArray), 'default' => 1, 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-offset-action-btn col-md-12 custom_margin">
                                    <button type="submit" class="btn default">Save</button>
                                    <a href="<?php 
                   echo Router::url(array('controller' => 'InformationPage', 'action' => 'index', 'admin' => true, 'plugin' => false));
                   ?>" class="btn default">Back</a>
                                </div>
                            </div>
                        </div>
                         <?php echo $this->Form->end(); ?>
                        <!-- END FORM-->
                    </div>
                    <!-- END VALIDATION STATES-->
                </div>
            </div>
        </div>
        <!-- END PAGE CONTENT-->


<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/ckeditor/ckeditor.js"></script>


<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>

<style type="text/css">
  .error_message_yns{
    color: red;
  }

</style>
<script>
     $(".InformationPageFormClass").validate({
    ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
highlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").addClass("has-error");
      $(element).parents("div.form-group").addClass("shake animated");
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").removeClass("has-error");
    },
   
        rules: {
            "data[InformationPage][title]": {
                required : true,
            },
            "data[InformationPage][description]": {
                required : true,
                minlength: 2,
                
            },
            "data[Category][path]": {
                required : true,
                
            },
            "data[InformationPage][seo_keyword]": {
                required : true,
                minlength: 2,
              
            },
            "data[Product][status]": {
                required : true
            },
         
        },
        messages: {
            "data[InformationPage][title]": {
                required: "Please enter title",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[InformationPage][description]": {
                required: "Please enter description ",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[InformationPage][seo_keyword]": {
                required: "Please enter seo url",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[Product][status]": {
                required: "Please select status",
              
            },
            
           
            
            
        }
    });

</script>

<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">