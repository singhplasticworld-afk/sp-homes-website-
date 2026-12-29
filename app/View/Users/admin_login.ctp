<!-- BEGIN LOGIN FORM -->
<?php echo $this->Form->create('User', array('class' => 'login-form', 'autocomplete' => 'off')); ?>
		
      
	    <?php echo $this->Session->flash(); ?>
        <?php echo $this->Session->flash('auth'); ?>

		<h3 class="form-title">Login to your account</h3>
		<div class="alert alert-danger display-hide">
			<button class="close" data-close="alert"></button>
			<span>
			Enter any username and password. </span>
		</div>
		<div class="form-group">
			<!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
			<label class="control-label visible-ie8 visible-ie9">Username</label>
			<div class="input-icon">
				<i class="fa fa-user"></i>



				  <?php echo $this->Form->input('user_name', array('type' => 'text', 'label' => FALSE_VALUE,
                'div' => FALSE_VALUE, 'placeholder' => 'Login with Username, E-mail or Mobile No', 'class' => 'form-control placeholder-no-fix
                tooltips',
                'data-container' => 'body', 'data-placement' => 'right', 'data-html' => 'true',
                'data-original-title' => 'Enter User Name', 'autocomplete' => 'off', 'value'=> (isset($_COOKIE[COOKIES_NAME."user_name"])?$_COOKIE[COOKIES_NAME."user_name"]:''), 'id' => 'user_name')); ?>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label visible-ie8 visible-ie9">Password</label>
			<div class="input-icon">
				<i class="fa fa-lock"></i>
				  <?php echo $this->Form->input('password', array('type' => 'password', 'label' => FALSE_VALUE,
                'div' => FALSE_VALUE, 'placeholder' => 'Password', 'class' => 'form-control placeholder-no-fix
                tooltips','value'=>(isset($_COOKIE[COOKIES_NAME."password"])?$_COOKIE[COOKIES_NAME."password"]:''),
                'data-container' => 'body', 'data-placement' => 'right', 'data-html' => 'true',
                'data-original-title' => 'Enter Password', 'autocomplete' => 'off')); ?>
			</div>
		</div>

<label class="rememberme check mt-checkbox mt-checkbox-outline">
                        <input type="checkbox" name="data[User][remember_me]" value="1" <?php if(isset($_COOKIE["user_name"])) { ?> checked <?php } ?>>Remember
                        <span></span>
                    </label>
<div class="form-actions">
                   <button type="submit" class="btn green uppercase">Login</button>
                    
                    <!-- <a href="<?php 
                     echo Router::url(array('controller' => 'Users', 'action' => 'forgot_password', 'admin' => true, 'plugin' => false));
                     ?>" id="forget-password" class="forget-password">Forgot Password?</a> -->
                </div>
		
	


	
	</form>
	<!-- END LOGIN FORM -->
	
	<!-- BEGIN REGISTRATION FORM -->
	
	<!-- END REGISTRATION FORM -->


