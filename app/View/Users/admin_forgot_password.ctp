<!-- BEGIN LOGIN FORM -->
<?php echo $this->Form->create('User', array('class' => 'login-form', 'autocomplete' => 'off')); ?>
        
      
        <?php echo $this->Session->flash(); ?>
        <?php echo $this->Session->flash('auth'); ?>

        <h3 class="form-title">Forgot Password</h3>
        <div class="alert alert-danger display-hide">
            <button class="close" data-close="alert"></button>
            <span>
            Enter your e-mail address below to reset your password. </span>
        </div>
        <div class="form-group">
            <!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
            <label class="control-label visible-ie8 visible-ie9">Username</label>
            <div class="input-icon">
                <i class="fa fa-user"></i>



                  <?php echo $this->Form->input('username', array('type' => 'email', 'label' => FALSE_VALUE,'required'=>'required',
                'div' => FALSE_VALUE, 'placeholder' => 'Enter Your Email Address', 'class' => 'form-control placeholder-no-fix
                tooltips',
                'data-container' => 'body', 'data-placement' => 'right', 'data-html' => 'true',
                'data-original-title' => 'Enter User Name', 'autocomplete' => 'off', 'value'=> '', 'id' => 'username')); ?>
            </div>
        </div>
      


<div class="form-actions">
<button type="submit" class="btn green uppercase">Submit</button>
                    <button type="submit" onclick="window.location.href='<?php echo Router::url(array
        ('controller' => 'Users', 'action' => 'login')) ?>'" class="btn default uppercase">Back</button>

                    
                </div>
        
    


    
    </form>
    <!-- END LOGIN FORM -->
    
    <!-- BEGIN REGISTRATION FORM -->
    
    <!-- END REGISTRATION FORM -->


