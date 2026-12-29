<div class="page-bar">
    <ul class="page-breadcrumb">
         <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="<?php echo Router::url(array('controller' => 'Video', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Video</a> <i class="fa fa-angle-right"></i> </li>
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
                <div class="caption"> <i class="fa fa-user"></i>Edit Video</div>
                <div class="tools">
                    <a href="javascript:;" class="collapse"> </a>
                </div>
            </div>
            <div class="portlet-body form">
                <!-- BEGIN FORM-->
                <?php echo $this->Form->create('Video', array('class' => 'form-horizontal VideoFormClass', 'type' => "file", 'id' => 'EditForm')); ?>
                <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                <div class="form-body">
                    <div class="tabbable-line">
                        <div class="tab-content">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Title<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Content </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('content', array('type' => 'text','rows'=>2,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Link<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('link', array('type' => 'text','rows'=>2,'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            <br><b>Put only embed link</b>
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
                                            <?php echo $this->Form->input('status', array('options' => array($this->General->Status()), 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
                            <a href="<?php echo Router::url(array('controller' => 'Video', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>" class="btn default">Back</a>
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
$(".VideoFormClass").validate({
    ignore: "", 
    errorElement: 'label',
    errorClass: 'error_message_yns',
    highlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").addClass("has-error");
      $(element).parents("div.form-group").addClass("shake animated");
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").removeClass("has-error");
    },
   
    rules: {
        "data[Video][title]": {
            required : true,
        },
        "data[Video][sort_order]": {
            required : true,
        },
        "data[Video][link]": {
            required : true,
        },
        "data[Video][status]": {
            required : true
        },
    },
    messages: {
        "data[Video][title]": {
            required: "Enter title", 
        },
        "data[Video][sort_order]": {
            required: "Enter sort order", 
        },
        "data[Video][link]": {
            required: "Put only embed link",
        },
        "data[Video][status]": {
            required: "Select status",
        },
    }
    });
</script>
<script src="<?php echo SITE_URL;?>js/pagelevel/productcategory.js" type="text/javascript"></script>
<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">