        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li> <i class="fa fa-home"></i> <a href="<?php 
                 echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false));
                 ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
                <li> <a href="javascript:;">Footer Area</a> </li>
              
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
                        <div class="caption"> <i class="icon-list"></i>Edit Footer Area</div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"> </a>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <?php echo $this->Form->create('FooterBlock', array('class' => 'form-horizontal FooterFormClass', 'id' => 'EditForm')); ?>
                        <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                        <div class="form-body">
                            <!-- <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Company Name <span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('company_name', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Company Phone No <span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('company_phone_no', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Company Email<span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('company_email', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Image Upload</label>
                                        <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['FooterBlock']['thumb3']) ? $this->request->data['FooterBlock']['thumb3'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
                                            <?php echo $this->Form->input("footer_logo", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1')) ?>                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Company Address<span class="required"> * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('company_address', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                
                            <!-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <?php echo $this->Form->input('footer_bottom', array('type' => 'textarea',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control ckeditor')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Status<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php
                                            $StatusArray=array('1'=>'Active','0'=>'Inactive');

                                            echo $this->Form->input('status', array('options' => array($StatusArray), 'default' => 1, 'class' => 'form-control select2me', 'label' => FALSE_VALUE,'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9 custom_margin">
                                    <button type="submit" class="btn default">Submit</button>
                                    <button type="reset" class="btn default" onclick="resetForm('EditForm'); return false;">Reset</button>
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
     $(".FooterFormClass").validate({
    ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
    highlight: function (element, errorClass, validClass) { //only set color on this element
        return false;  // ensure this function stops
    },
   
        rules: {
            "data[FooterBlock][footer]": {
                required : true,
            },
          
          
         
        },
        messages: {
            "data[FooterBlock][footer]": {
                required: "Please enter footer details",
                
            },
            
            
           
            
            
        }
    });

</script>

<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">