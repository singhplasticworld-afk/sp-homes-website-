<link rel="stylesheet" type="text/css" href="<?php echo ASSETS_URL;?>global/plugins/jquery-nestable/jquery.nestable.css"/>

         <div class="page-bar">
            <ul class="page-breadcrumb">
                <li>
                    <i class="fa fa-home"></i>
                    <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard', 'admin' => true, 'plugin' => false)); ?>">Home</a>
                    <i class="fa fa-angle-right"></i>
                </li>
                <li>
                    <a href="javascript:void(0);">Menu</a>
                </li>
            </ul>
        </div>
        <!-- END PAGE HEADER-->
        <!-- BEGIN PAGE CONTENT-->
        <?php echo $this->Session->flash(); ?>
        <br/>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12">
                <!-- BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-building"></i>Manage Menu
                        </div>
                        <div class="tools">
                            <a href="javascript:;" class="collapse">
                            </a>
                        </div>
                    </div>

                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <?php
                        echo $this->Form->create('Menu' , array('url' => array('controller' => 'Menu', 'novalidate' => 'novalidate', 'action' => 'index'
                            ) , 'class' => 'form-horizontal',
                            )
                        );
                        ?>
                        <div class="form-body">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label col-md-3">Menu Name <span class="required"> * </span></label>
                                                <div class="col-md-9">
                                                    <?php echo $this->Form->input('menu_name', array('type' => 'text',
                                                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                                </div>
                                            </div>

                                            <?php
                                            $MenuTypeArr = array(
                                                '' => '--- Select Content Type ---',
                                                '0' => 'Content Pages',
                                                '1' => 'External Link',
                                                //'2' => 'Category',
                                            );
                                            ?>

                                            <div class="form-group">
                                                <label class="control-label col-md-3">Content Type<span class="required"> * </span> </label>
                                                <div class="col-md-9">
                                                    <?php
                                                    echo $this->Form->input('content_type', array('options' => $MenuTypeArr, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                        'div' => FALSE_VALUE, 'id' => 'MenuType'));
                                                    ?>
                                                </div>
                                            </div>

                                            <div class="form-group content_link" style="display: none;">
                                                <label class="control-label col-md-3">Content Link<span class="required"> * </span> </label>
                                                <div class="col-md-9">
                                                    <?php
                                                    echo $this->Form->input('content_link', array('options' => $Content_Link,  'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                        'div' => FALSE_VALUE, 'id' => 'content_link','required' => 'required'));
                                                    ?>
                                                </div>
                                            </div>

                                            <div class="form-group external_link" style="display: none;">
                                                <label class="control-label col-md-3">Content Target<span class="required"> * </span> </label>
                                                <div class="col-md-9">
                                                    <?php
                                                    echo $this->Form->input('content_target', array('class' => 'form-control', 'label' => FALSE_VALUE,
                                                        'div' => FALSE_VALUE, 'id' => 'content_target'));
                                                    ?>
                                                </div>
                                            </div>

                                            <div class="form-group external_target" style="display: none;">
                                                <label class="control-label col-md-3">Link Target<span class="required"> * </span> </label>
                                                <div class="col-md-9">
                                                    <?php
                                                    echo $this->Form->input('link_target', array('options' => array('_Blank'=>'_Blank', '_Self' => '_Self'), 'default' => '1', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                        'div' => FALSE_VALUE, 'id' => 'link_target'));
                                                    ?>
                                                </div>
                                            </div>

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
                                        <div class="col-md-6">
                                            <div id="menusort">
                                                <?php $this->General->getSortMenuList(); ?>
                                            </div>
                                            <div class="sholder push-right"><a id="serialize" class="wojo positive right labeled icon button"><i class="icon ok sign"></i>Save Menu Position</a></div>
                                        </div>
                                    </div>

                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9 custom_margin">
                                    <button type="submit" class="btn default">Submit</button>
                                    <button type="button" class="btn default">Cancel</button>
                                </div>
                            </div>
                        </div>
                     <?php echo $this->Form->end(); ?>
                    </div>

                </div>
                <!-- END SAMPLE TABLE PORTLET-->

            </div>
        </div>

<!-- END CONTENT -->
<style>
    #sortable { list-style-type: none; margin: 0; padding: 0; width: 60%; }
    #sortable li { margin: 0 3px 3px 3px; padding: 0.4em; padding-left: 1.5em; font-size: 1.4em; height: 18px; }
    #sortable li span { position: absolute; margin-left: -1.3em; }
</style>




