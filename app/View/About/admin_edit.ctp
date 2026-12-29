        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
                <li> <a href="javascript:void(0);">About</a> </li>
              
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
                        <div class="caption"> <i class="icon-list"></i>Edit About</div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"> </a>
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <?php echo $this->Form->create('About', array('class' => 'form-horizontal FooterFormClass', 'id' => 'EditForm')); ?>
                        <?php echo $this->Form->input("id", array('type' => 'hidden', 'label' => false, 'div' => false)) ?>
                        <div class="form-body">
                            <h4><b>Home About Section</b></h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Home About Title</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('home_about_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Home About Content</label>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <?php echo $this->Form->input('home_about_content', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control ckeditor')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <!--<div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Home About Image</label>
                                        <div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['About']['thumb1']) ? $this->request->data['About']['thumb1'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE; ?>"/></a>
                                            <?php echo $this->Form->input("home_about_image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1')) ?>                                         
                                        </div>
                                    </div>
                                </div>
                            </div>-->
                            
                            <h4><b>About Page Section</b></h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">About Title</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('about_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">About Image</label>
                                        <div class="col-md-9"><a href="" id="thumb-image2" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['About']['thumb2']) ? $this->request->data['About']['thumb2'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE; ?>"/></a>
                                            <?php echo $this->Form->input("about_image", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image2')) ?>
                                            <br><strong><small>Upload image of 1000(W)px X 667(H)px size</small></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>About Detail</label>
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <?php echo $this->Form->input('about_detail', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control ckeditor')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <h4><b>Vision & Mission</b></h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Vision Title</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('vision_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Vision Content</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('vision_content', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Mission Title</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('mission_title', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Mission Content</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('mission_content', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                       
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9 custom_margin">
                                    <button type="submit" class="btn default">Submit</button>
                                    <!--<button type="reset" class="btn default" onclick="resetForm('EditForm'); return false;">Reset</button>-->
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
<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_URL; ?>css/animatedshake.css">