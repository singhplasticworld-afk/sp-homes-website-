<div class="shiptag">
    <div class="container">

        <?php echo $this->Session->flash(); ?>


        <div class="row">

            <div class="col-md-12 col-sm-12">
                <div class="pull-left m_title">

                    <ul class="breadcrumb">
                        <li><a href="<?php echo SITE_URL; ?>"><i class="fa fa-home"></i></a></li>
                        <li><a href="#">Forget Password</a></li>
                    </ul>
                </div>

                <div class="clearfix"></div>

                <div class="inner_content_wrapper pro-desc-page">
                    <div class="contentwall">
                        <div class="row login-page">

                            <div class="col-md-6 col-sm-12">
                                <div class="s-title-w">
                                    <div class="shopping-title forget-title">Forget Your Password ? </div>

                                </div>
                                <div class="forget-block">
                                    <p class="forget-line">Please enter your e-mail address so we can send you a new password</p>
                                    <?php echo $this->Form->create('User', array('class' => 'cslogin', 'id' => 'forget-pwd')); ?>
                                        <div class="fieldset" style="width:100%">
                                            <div class="form_content clearfix">
                                                <p class="text">
                                                    <label for="email">Email address  <span class="str">*</span></label>
                                                    <span>
                                                        <?php echo $this->Form->input('email_id', array('type' => 'text',
                                                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'account_input')); ?>
                                                    </span>
                                                </p>

                                                <p class="submit pull-left">
                                                    <a href="#"><button class="buynow_btn buttonbtn loginbtn" type="submit">Submit</button></a>
                                                </p>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div></div></div>
