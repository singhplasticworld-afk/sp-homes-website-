<div class="page-bar">
    <ul class="page-breadcrumb">
         <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>

        <li> <a href="<?php echo Router::url(array('controller' => 'ProductImage', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Product Images</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="javascript:void(0);">Add</a> </li>
    </ul>
   
</div>
<!-- END PAGE HEADER-->
<!-- BEGIN PAGE CONTENT-->

<?php echo $this->Session->flash(); ?>
<?php echo $this->Session->flash('auth'); ?>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/scripts/jscolor.js"></script>  
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="portlet">
            <div class="portlet-title">
                <div class="caption"> <i class="fa fa-user"></i>Add Product Image</div>
                <div class="tools">
                    <a href="javascript:;" class="collapse"> </a>
                </div>
            </div>
            <div class="portlet-body form">
                <!-- BEGIN FORM-->

                <?php echo $this->Form->create('ProductImage', array('class' => 'form-horizontal ProductImageFormClass', 'type' => "file", 'id' => 'EditForm')); ?>
                <div class="form-body">

                    <div class="tabbable-line">
                        <div class="tab-content">
                            <div class="row">
                               <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Keyword<span class="required">*</span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('seo_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Select Product<span class="required"> * </span></label>
                                        <div class="col-md-9">
                                        <?php echo $this->Form->input('product_id', array('type' => 'select','options'=>array($product),'default'=>0,'empty' => 'Please Select','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control','id'=>'CategoryId')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Select Colour<span class="required">*</span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('color_code', array('type' => 'text','label' => FALSE_VALUE,'data-jscolor' => "{position:'right'}",'id' => 'color-code', 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Image <span class="required">*</span></label>
                                        <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo NO_IMAGE;?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                            <?php echo $this->Form->input("image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1')) ?>
                                            <br><strong><small>Upload image of 362(W)px X 333(H)px size</small></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Display ProductImage in Home Page</label>
                                        <div class="col-md-9">
                                            <input name="data[ProductImage][show_home_page_pro]" value="1" type="checkbox">
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Sort Order<span class="required">*</span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('sort_order', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                   <div class="form-group">
                                        <label class="control-label col-md-3">Status<span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('status', array('options' => array($this->General->Status()), 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,'div' => FALSE_VALUE));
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
                            <a href="<?php echo Router::url(array('controller' => 'ProductImage', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>" class="btn default">Back</a>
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
$(".float_numbers").keyup(function() {
    var $this = $(this);
    $this.val($this.val().replace(/[^\d.]/g, ''));
});

$(".ProductImageFormClass").validate({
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
            "data[ProductImage][product_id]": {
                required : true,
            },
            "data[ProductImage][color_code]": {
                required : true,
            },
            "data[ProductImage][seo_keyword]": {
                required : true,
            },
            "data[ProductImage][image]": {
                required : true,
            },
            "data[ProductImage][sort_order]": {
                required : true,
            },
            "data[ProductImage][status]": {
                required : true
            },
        },
        messages: {
            "data[ProductImage][product_id]": {
                required: "Please select Product",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[ProductImage][color_code]": {
                required: "Please select Colour",
            },
            "data[ProductImage][seo_keyword]": {
                required: "Please enter seo keyword",
            },
            "data[ProductImage][image]": {
                required: "Please select image",
            },
            "data[ProductImage][sort_order]": {
                required: "Please enter Sort Order",
            },
            "data[ProductImage][status]": {
                required: "Please Select Status",
            },
        }
    });
</script>
<script src="<?php echo SITE_URL;?>js/pagelevel/productcategory.js" type="text/javascript"></script>
<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">