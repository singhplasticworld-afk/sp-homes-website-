<div class="page-bar">
    <ul class="page-breadcrumb">
      <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> 
      </li>
        <li> <a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Products</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="javascript:void(0);">Edit</a> </li>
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
                <div class="caption"> <i class="fa fa-user"></i>Edit Product</div>
                <div class="tools">
                    <a href="javascript:;" class="collapse"> </a>
                </div>
            </div>
            <div class="portlet-body form">
            <script type="text/javascript" src="<?php echo ASSETS_URL;?>global/scripts/jscolor.js"></script> 
            <div class="hideoption2" style="display: none;">
                <div class="optionsection">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label ">Code</label>
                                    </div>
                                    <div class="col-md-9">
                                        <?php echo $this->Form->input('code', array('type' => 'text','name' => 'data[Product][ProductDetail][code][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label ">Name</label>
                                    </div>
                                    <div class="col-md-9">
                                        <?php echo $this->Form->input('name', array('type' => 'text','name' => 'data[Product][ProductDetail][name][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label ">Size</label>
                                    </div>
                                    <div class="col-md-9">
                                        <?php echo $this->Form->input('size', array('type' => 'text','name' => 'data[Product][ProductDetail][size][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label ">Mrp</label>
                                    </div>
                                    <div class="col-md-9">
                                        <?php echo $this->Form->input('mrp', array('type' => 'text','name' => 'data[Product][ProductDetail][mrp][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!--<div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label ">Color Code</label>
                                    </div>
                                    <div class="col-md-9">
                                        <button onclick="addHtml()">Click to generate HTML input</button>
                                       <?php echo $this->Form->input('color_code', array('name' => 'data[Product][ProductDetail][color_code][]','label' => FALSE_VALUE,'data-jscolor' => "{position:'right'}",'id' => 'out','class' => 'form-control','maxlength' => 500, 'type' => 'text')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>-->
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label ">Sort Order</label>
                                    </div>
                                    <div class="col-md-8">
                                        <?php echo $this->Form->input('detail_sort_order', array('type' => 'text','name' => 'data[Product][ProductDetail][detail_sort_order][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers')); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <a href="javascript:;" class="delete_option btn btn-icon-only">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group my_group"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- BEGIN FORM-->

            <?php echo $this->Form->create('Product', array('class' => 'form-horizontal ProductFormClass', 'type' => "file", 'id' => 'EditForm')); ?>
            <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
            <div class="form-body">

            <div class="tabbable-line">
            <ul class="nav nav-tabs ">
                <li class="active">
                    <a href="#general" data-toggle="tab">
                        General </a>
                </li>
                <li>
                    <a href="#seo" data-toggle="tab">
                        SEO </a>
                </li>
                <li>
                    <a href="#products" data-toggle="tab">
                        Product Detail </a>
                </li>
            </ul>
            <div class="tab-content">
            <div class="tab-pane active" id="general">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Product Name<span class="required">*</span></label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('product_name', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Product Main Image <span class="required">*</span></label>
                            <div class="col-md-9"><a href="" id="thumb-image66" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Product']['thumb66']) ? $this->request->data['Product']['thumb66'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                <?php echo $this->Form->input("product_image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image66')) ?>
                                <br><strong><small>Upload image of 362(W)px X 333(H)px size</small></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Banner Image <span class="required">*</span></label>
                            <div class="col-md-9"><a href="" id="thumb-image55" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Product']['thumb55']) ? $this->request->data['Product']['thumb55'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                <?php echo $this->Form->input("banner_image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image55')) ?>
                                <br><strong><small>Upload image of 1920(W)px X 515(H)px size</small></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Product Short Detail<span class="required">*</span></label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('product_short_detail', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Banner Content</label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('banner_content', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label>Detail</label>
                        <div class="form-group">
                            <div class="col-md-12">
                                <?php echo $this->Form->input('product_detail', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control ckeditor')); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Display Product in Home Page</label>
                            <div class="col-md-9">
                                <input name="data[Product][show_home_page_pro]" <?php if($this->request->data['Product']['show_home_page_pro'] == 1) { echo 'checked="checked"'; } ?> value="1" type="checkbox">
                            </div>
                        </div>
                    </div>
                    <!--<div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Display Popular Product</label>
                            <div class="col-md-9">
                                <input name="data[Product][display_popular_product]" <?php if($this->request->data['Product']['display_popular_product'] == 1) { echo 'checked="checked"'; } ?> value="1" type="checkbox">
                                <br><b>Only any two Popular products select</b>
                            </div>
                        </div>
                    </div>-->
                </div>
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
                            <label class="control-label col-md-3">Status <span class="required">*</span></label>
                            <div class="col-md-9">
                                <?php                               
                                echo $this->Form->input('status', array('options' => array($this->General->Status()), 'default' => $this->request->data['Product']['status'], 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                    'div' => FALSE_VALUE));
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="seo">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Seo Keyword <span class="required"> * </span></label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('seo_url', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Meta Tag Title <span class="required"> * </span></label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('meta_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Meta Tag Description</label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('meta_description', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Meta Tag Keywords</label>
                            <div class="col-md-9">
                                <?php echo $this->Form->input('meta_keyword', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="products">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label col-md-2" style="text-align: right; width: 12.5%;">Add Product Description: </label>
                            <?php 
                                $count_total_option = count($this->request->data['ProductDetail']);
                            ?>
                            <div class="col-md-9 add_option_block" id="<?php echo $count_total_option; ?>">

                                <?php
                                $count_total_option = count($this->request->data['ProductDetail']);
                                foreach($this->request->data['ProductDetail'] as $descriptionKey => $descriptionValue)
                                    {
                                ?>
                                <div class="opetionsection" id="opt_block_<?php echo $descriptionKey; ?>" >
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label class="control-label ">Code</label>
                                                    </div>                                                        
                                                    <div class="col-md-9">
                                                        <?php echo $this->Form->input('code', array('type' => 'text','name' => 'data[Product][ProductDetail][code][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control','value'=>$descriptionValue['code'])); ?>
                                                    </div>
                                                </div>                                                            
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label class="control-label ">Name</label>
                                                    </div>                                                        
                                                    <div class="col-md-9">
                                                        <?php echo $this->Form->input('name', array('type' => 'text','name' => 'data[Product][ProductDetail][name][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control','value'=>$descriptionValue['name'])); ?>
                                                    </div>
                                                </div>                                                            
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label class="control-label ">Size</label>
                                                    </div>                                                        
                                                    <div class="col-md-9">
                                                        <?php echo $this->Form->input('size', array('type' => 'text','name' => 'data[Product][ProductDetail][size][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control','value'=>$descriptionValue['size'])); ?>
                                                    </div>
                                                </div>                                                            
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label class="control-label ">MRP</label>
                                                    </div>                                                        
                                                    <div class="col-md-9">
                                                        <?php echo $this->Form->input('mrp', array('type' => 'text','name' => 'data[Product][ProductDetail][mrp][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control','value'=>$descriptionValue['mrp'])); ?>
                                                    </div>
                                                </div>                                                            
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <!--<div class="col-md-6">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label class="control-label col-md-3">Colour Code</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <button onclick="addHtml()">Click to generate HTML input</button>
                                                        <?php echo $this->Form->input('color_code', array('name' => 'data[Product][ProductDetail][color_code][]','label' => FALSE_VALUE,'data-jscolor' => "{position:'right'}",'id' => 'out','class' => 'form-control','maxlength' => 500, 'type' => 'text','value'=>$descriptionValue['color_code'])); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-3">Sort Order</label>
                                                <div class="col-md-8">
                                                    <?php echo $this->Form->input('detail_sort_order', array('type' => 'text','name' => 'data[Product][ProductDetail][detail_sort_order][]','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers','value'=>$descriptionValue['detail_sort_order'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-1">
                                            <div class="form-group">
                                                <a href="javascript:;" class="delete_option_detail btn btn-icon-only">
                                                    <i class="fa fa-times"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>

                                <a href="javascript:void(0);" class="add_new_option2 btn btn-icon-only default"><i class="fa fa-plus"></i></a>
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
                        <a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>" class="btn default">Back</a>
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
<script src="<?php echo ASSETS_URL;?>global/plugins/ckeditor/ckeditor.js"></script>  
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>
<script>
   /* function addHtml() {
        document.querySelector('#out').innerHTML += '<input data-jscolor="{}">'
        jscolor.install() 
    }*/
</script>
<script type="text/javascript">
    var add_new_opt2 = 0;
    $('.add_new_option2').on('click', function() {
        var option_block = $('.hideoption2').html();
        $(this).before(option_block);
        $(this).prev().attr("id", "opt_block_"+add_new_opt2);
        add_new_opt2++;
    });


    var add_new_opt_edit = 0;
    var second_click = 0;
    $('.add_new_option_edit').on('click', function() {
        if(second_click == 0) {
            add_new_opt_edit = $('.add_option_block').attr("id");
            second_click++;
        }
        var option_block = $('.hideoption').html();
        $(this).before(option_block);
        $(this).prev().attr("id", "opt_block_"+add_new_opt_edit);
        add_new_opt_edit++;
    });

    $('body').on('click', 'a.delete_option', function() {
        $(this).parent().parent().parent().remove();
    });

     $('body').on('click', 'a.delete_option_detail', function() {
       $(this).parent().parent().parent().parent().remove();
    });


</script>
<style type="text/css">
  .error_message_yns{
    color: red;
  }
</style>
<script>
     $(".ProductFormClass").validate({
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
           /*"data[Product][category_id]": {
                required : true,
            },*/
            "data[Product][product_name]": {
                required : true,
                minlength: 2,
            },
            "data[Product][banner_image]": {
                required : true,
            },
            "data[Product][product_image]": {
                required : true,
            },
            "data[Product][meta_title]": {
                required : true,
                minlength: 2,
            },
            "data[Product][seo_url]": {
                required : true,
                minlength: 2,
            },
            "data[Product][sort_order]": {
                required : true,
            },
            "data[Product][status]": {
                required : true
            },
        },
        messages: {
           /* "data[Product][category_id]": {
                required: "Please select category",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },*/
            "data[Product][product_name]": {
                required: "Please enter product name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[Product][banner_image]": {
                required: "Please select banner image",
            },
            "data[Product][product_image]": {
                required: "Please select image",
            },
            "data[Product][meta_title]": {
                required: "Please enter meta title",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[Product][seo_url]": {
                required: "Please enter seo url",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
            },
            "data[Product][sort_order]": {
                required: "Please enter Sort Order",
            },
            "data[Product][status]": {
                required: "Please Select Status",
            },
        }
    });
</script>
<script src="<?php echo SITE_URL;?>js/pagelevel/productcategory.js" type="text/javascript"></script>
<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">