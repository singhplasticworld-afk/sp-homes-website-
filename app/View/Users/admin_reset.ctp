<?php echo $this->Form->create('User', array('class' => 'login-form', 'autocomplete' => 'off')); ?>
    <h3>Reset Password ?</h3>
<?php echo $this->Session->flash(); ?>


    <div class="form-group">
        <div class="input-icon">
            <i class="fa fa-lock"></i>
            <?php echo $this->Form->input('password', array('type' => 'password',
            'label' => FALSE_VALUE,
            'div' => FALSE_VALUE, 'data-required' => '1', 'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off', 'placeholder' => 'Password')); ?>
        </div>
    </div>

    <div class="form-group">
        <div class="input-icon">
            <i class="fa fa-lock"></i>
            <?php echo $this->Form->input('confirm_password', array('type' => 'password',
            'label' => FALSE_VALUE,
            'div' => FALSE_VALUE, 'data-required' => '1', 'class' => 'form-control placeholder-no-fix',
            'autocomplete' => 'off', 'placeholder' => 'Confirm Password')); ?>
        </div>
    </div>

    <div class="form-actions">
        <button type="button" class="btn" onclick="window.location.href='<?php echo Router::url(array
        ('controller' => 'Users', 'action' => 'login')) ?>'">
            <i class="m-icon-swapleft"></i> Back </button>
        <button type="submit" class="btn green-haze pull-right">
            Submit <i class="m-icon-swapright m-icon-white"></i>
        </button>
    </div>
</form>
<!-- END FORGOT PASSWORD FORM -->
