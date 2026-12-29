        <!-- BEGIN PAGE HEADER-->
        <h3 class="page-title">
            <b>Profile </b> Master
        </h3>
        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <i class="fa fa-home"></i>
                    <a href="index.html">Home</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Dashboard</a>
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

        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN VALIDATION STATES-->
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-building"></i>Edit Profile
                        </div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->

                        <?php echo $this->Form->create('User', array('class' => 'form-horizontal UserFormClass', 'id' => 'EditForm')); ?>
                        <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">First Name <span class="required">
                                                * </span>
                                        </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('firstname', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Last Name <span class="required">
                                                * </span>
                                        </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('lastname', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Email Address <span class="required">
                                                * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('email', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Mobile No <span class="required">
                                                * </span></label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('mobile', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE,'required'=>true, 'class' => 'form-control only_numbers','maxlength'=>'10')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Password</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('password', array('type' => 'password',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'Placeholder' => 'Left empty if you don\'t want to change')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>


          
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-2 col-md-offset-action-btn col-md-12 custom_margin">
                                    <button type="submit" class="btn green">Save</button>
                                    <a href="<?php echo Router::url(array('controller' => 'User', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>" class="btn default"">Back</a>
                                </div>
                            </div>
                        </div>
                        </form>
                        <!-- END FORM-->
                    </div>
                    <!-- END VALIDATION STATES-->
                </div>
 


<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>

<style type="text/css">
  .error_message_yns{
    color: red;
  }

</style>
<script>
     $(".UserFormClass").validate({
    ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
    highlight: function (element, errorClass, validClass) { //only set color on this element
        return false;  // ensure this function stops
    },
   
        rules: {
            "data[User][firstname]": {
                required : true,
                minlength: 2,
                
            },
            "data[User][lastname]": {
                required : true,
                minlength: 2,
                
            },
            "data[User][email]": {
                required : true,
                email: true,
            },
             "data[User][mobile]": {
                required : true,
                minlength : 10,
                maxlength : 10,
            },
        },
        messages: {
            "data[User][firstname]": {
                required: "Please enter first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                
            },
            "data[User][lastname]": {
                required: "Please enter last name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                
            },
            "data[User][email]": {
                required: "Please enter email id",
                email: "Please enter vallid email id",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                
            },
            "data[User][mobile]": {
                required: "Please enter mobile number",
                minlength: jQuery.validator.format("Please enter {0} digit mobile number"),
                maxlength: jQuery.validator.format("Please enter {0} digit mobile number"),

              
            },
              "data[State][country_id]": {
                required: "Please select country",
              
            },
           
            
            
        }
    });


</script>