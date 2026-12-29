<div class="page-bar">
    <ul class="page-breadcrumb">
         <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="<?php echo Router::url(array('controller' => 'OurPartner', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Our Partner</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="javascript:void(0);">Add</a> </li>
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
                <div class="caption"> <i class="fa fa-user"></i>Edit Our Partner</div>
                <div class="tools">
                    <a href="javascript:;" class="collapse"> </a>
                </div>
            </div>
            <div class="portlet-body form">
                <!-- BEGIN FORM-->
                <?php echo $this->Form->create('OurPartner', array('class' => 'form-horizontal OurPartnerFormClass', 'type' => "file", 'id' => 'EditForm')); ?>
                <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                <div class="form-body">

                    <div class="tabbable-line">
                        <div class="tab-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Title <span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Image<span class="required">*</span></label>
                                        <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['OurPartner']['thumb1']) ? $this->request->data['OurPartner']['thumb1'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                            <?php echo $this->Form->input("image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1')) ?>
                                            <!--<br><strong><small>Upload image of 1067(W)px X 1600(H)px size</small></strong>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Sort Order<span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('sort_order', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Status<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php
                                            echo $this->Form->input('status', array('options' => array($this->General->Status()), 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE));
                                            ?>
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
                            <a href="<?php echo Router::url(array('controller' => 'OurPartner', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>" class="btn default">Back</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php echo $this->Form->end(); ?>
            <!-- END FORM-->
        </div>
        <!-- END VALIDATION STATES-->
    </div>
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
$(".OurPartnerFormClass").validate({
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
        "data[OurPartner][title]": {
            required : true,
            minlength: 2,
        },
        "data[OurPartner][image]": {
            required : true,
        },
        "data[OurPartner][sort_order]": {
            required : true,
        },
        "data[OurPartner][status]": {
            required : true
        },
    },
    messages: {
        "data[OurPartner][title]": {
            required: "Please write title",
            minlength: jQuery.validator.format("Please enter at least {0} character"),
        },
        "data[OurPartner][image]": {
            required: "Please select image", 
        },
        "data[OurPartner][sort_order]": {
            required: "Please enter sort order", 
        },
        "data[OurPartner][status]": {
            required: "Please select status",
        },
    }
});
</script>
<script src="<?php echo SITE_URL;?>js/pagelevel/productOurPartner.js" type="text/javascript"></script>
<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">