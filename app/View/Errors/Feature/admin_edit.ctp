        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li> <i class="fa fa-home"></i> <a href="<?php 
                 echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false));
                 ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
                <li> <a href="javascript:;">Feature</a> </li>
              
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
                        <div class="caption"> <i class="icon-list"></i>Edit Feature</div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"> </a>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <?php echo $this->Form->create('Feature', array('class' => 'form-horizontal FooterFormClass', 'id' => 'EditForm')); ?>
                        <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                        <div class="form-body">
                
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <?php echo $this->Form->input('detail', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control ckeditor')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div> 

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Status<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php
                                            $StatusArray=array('1'=>'Active','0'=>'Inactive');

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
            "data[Feature][footer]": {
                required : true,
            },
          
          
         
        },
        messages: {
            "data[Feature][footer]": {
                required: "Please enter footer details",
                
            },
            
            
           
            
            
        }
    });

</script>