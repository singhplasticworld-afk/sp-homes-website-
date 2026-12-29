<!-- BEGIN CONTENT -->

<div class="page-content-wrapper">
  <div class="page-content"> 
    
    <!-- BEGIN PAGE HEADER-->
    <h3 class="page-title"> <b>Menu </b> Configuration </h3>
    <div class="page-bar">
      <ul class="page-breadcrumb">
        <li> <i class="fa fa-home"></i> <a href="javascript:void(0);">Home</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="<?php echo Router::url(array('controller' => 'Menu', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">Menu</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="javascript:void(0);">Add</a> </li>
      </ul>
    </div>
    <!-- END PAGE HEADER--> 
    <!-- BEGIN PAGE CONTENT-->
    <div class="row">
      <div class="col-md-12"> 
        <!-- BEGIN VALIDATION STATES-->
        <div class="portlet box green">
          <div class="portlet-title">
            <div class="caption"> <i class="fa fa-user"></i>Add Menu</div>
            <div class="tools">
                <a href="javascript:;" class="collapse"> </a>
            </div>
          </div>
          <div class="portlet-body form">
          <!-- BEGIN FORM-->
              <?php echo $this->Form->create('Menu', array('class' => 'form-horizontal MenuFormClass')); ?>
            <div class="form-body">
              <div class="row">
                  <div class="col-md-6">
                      <div class="form-group">
                          <label class="control-label col-md-3">Title </label>
                          <div class="col-md-9">
                              <?php echo $this->Form->input('title', array('type' => 'text',
                                  'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                          </div>
                      </div>
                  </div>

                  <div class="col-md-6">
                      <div class="form-group">
                          <label class="control-label col-md-3">Slug </label>
                          <div class="col-md-9">
                              <?php echo $this->Form->input('slug', array('type' => 'text',
                                  'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                          </div>
                      </div>
                  </div>

            </div>
                <div class="row">

                    <?php

                    $typeArr = array(
                        'category' => 'Category',
                        'product' => 'Product',
                        'information' => 'Information Page',
                        'html' => 'Html',
                    );

                    ?>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3">Type<span class="required"> * </span> </label>
                            <div class="col-md-9">
                                <?php
                                echo $this->Form->input('type', array('options' => array($typeArr), 'default' => 1, 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                    'div' => FALSE_VALUE));
                                ?>
                            </div>
                        </div>
                    </div>



              <div class="col-md-6">
                  <div class="form-group">
                      <label class="control-label col-md-3">Menu Item<span class="required"> * </span> </label>
                      <div class="col-md-9">
                          <?php
                          echo $this->Form->input('item_id', array('options' => array('0'=>'Select'), 'default' => '', 'class' => 'form-control', 'label' => FALSE_VALUE,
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
                  <button type="submit" class="btn green">Submit</button>
                  <button type="button" class="btn default">Cancel</button>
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
  </div>
  <!-- END PAGE CONTENT--> 
</div>
<!-- END CONTENT -->

<?php
$this->Js->get('#MenuType')->event
    ('change',
        $this->Js->request
            (
                array(
                    'controller' => 'Menu',
                    'action' => 'GetItem',
                    'user' => false
                ),
                array(
                    'before' => "$('#item_id').attr('disabled', true);",
                    'update' => '#item_id',
                    'async' => true,
                    'method' => 'post',
                    'dataExpression' => true,
                    'complete' => "$('#item_id').attr('disabled', false);",
                    'data' => $this->Js->serializeForm
                            (
                                array
                                (
                                    'isForm' => false,
                                    'inline' => true
                                )
                            )
                )
            )
    );

?>











