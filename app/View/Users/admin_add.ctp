    <div class="page-bar">
      <ul class="page-breadcrumb">
        <li> <i class="fa fa-home"></i>  <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">User</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="javascript:void(0);">Add</a> </li>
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
                                <i class="fa fa-users"></i><b>User </b> Master
                            </div>
                              <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>
                       
                        </div>

          <div class="portlet-body form">
          <!-- BEGIN FORM-->
              <?php echo $this->Form->create('User', array('class' => 'form-horizontal UserFormClass')); ?>
            <div class="form-body">
              <div class="row">
                 

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">First Name <span class="required"> * </span></label>
                            <div class="col-md-9">
                             <?php echo $this->Form->input('firstname', array('type' => 'text',
                                  'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                            </div>
                        </div>
                    </div>


                  <div class="col-md-6">
                      <div class="form-group">
                          <label class="control-label col-md-3">Last Name <span class="required"> * </span> </label>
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
                    <label class="control-label col-md-3">Email </label>
                    <div class="col-md-9">
                        <?php echo $this->Form->input('email', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                    </div>
                  </div>
                </div>

                         <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label col-md-3">Phone No. <span class="required"> * </span></label>
                    <div class="col-md-9">
                        <?php echo $this->Form->input('mobile', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers')); ?>
                    </div>
                  </div>
                </div>

         
              </div>




<div class="row">
     <div class="col-md-6">
                  <div class="form-group">
                      <label class="control-label col-md-3">Password<span class="required"> * </span> </label>
                      <div class="col-md-9">
                           <?php echo $this->Form->input('password', array('type' => 'password','id'=>'password_id',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                      </div>
                  </div>
              </div>

    <div class="col-md-6">
                  <div class="form-group">
                      <label class="control-label col-md-3">Confirm Password<span class="required"> * </span> </label>
                      <div class="col-md-9">
                           <?php echo $this->Form->input('co_password', array('type' => 'password',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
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
                          echo $this->Form->input('status', array('options' => array($this->General->Status()), 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
                  <button type="reset" class="btn default">Reset</button>
                </div>
              </div>
            </div>
			</div>
			
          </form>
          <!-- END FORM--> 
        </div>
        <!-- END VALIDATION STATES--> 
      </div>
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
    errorElement: 'p', //which element
    errorClass: 'error_message_yns', //Error class Name 
    // highlight: function (element, errorClass, validClass) { //only set color on this element
    //     return false;  // ensure this function stops
    // },

highlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").addClass("has-error");
      $(element).parents("div.form-group").addClass("shake animated");
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").removeClass("has-error");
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
                email: true,
               
            },
            "data[User][mobile]": {
                required : true,
                minlength: 10,
                maxlength: 10,
            },
            "data[User][password]": {
                required : true,
                minlength: 6,
                
            },
             "data[User][co_password]": {
                equalTo : "#password_id" //input element id
                
            },

             "data[User][status]": {
                required : true
            },
        },
        messages: {
            "data[User][firstname]": {
                required: "Please enter firstname",
               
                minlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
             "data[User][lastname]": {
                required: "Please enter lastname",
               
                minlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[User][email]": {
                email: "Please enter valid email address",
              
            },
            "data[User][mobile]": {
                required: "Please enter phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
              
            },
             "data[User][password]": {
                required: "Please enter password",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
              
              
            },
            "data[User][co_password]": {
                equalTo: "Please enter match password",
              
              
            },
              "data[User][status]": {
                required: "Please select status",
              
            },
           
            
            
        },


    });


</script>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">