<!-- BEGIN CONTENT -->

<div class="page-content-wrapper">
<div class="page-content">

<!-- BEGIN PAGE HEADER-->
<h3 class="page-title"> <b>System </b> Configuration</h3>
<div class="page-bar">
    <ul class="page-breadcrumb">
        <li> <i class="fa fa-home"></i> <a href="<?php echo Router::url(array('controller' => 'Users', 'action' => 'dashboard','admin' => true, 'plugin' => false)); ?>">Home</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="<?php echo Router::url(array('controller' => 'Setting', 'action' => 'add', 'admin' => true, 'plugin' => false)); ?>">Setting</a> <i class="fa fa-angle-right"></i> </li>
        <li> <a href="javascript:void(0);">Add</a> </li>
    </ul>
    <div class="page-toolbar">
        <div class="btn-group pull-right">
            <button type="button" class="btn btn-fit-height grey-salt dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-delay="1000" data-close-others="true">
                Options <i class="fa fa-angle-down"></i>
            </button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>
                    <a href="<?php echo Router::url(array('controller' => 'Setting', 'action' => 'add', 'admin' => true, 'plugin' => false)); ?>">Back</a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- END PAGE HEADER-->
<!-- BEGIN PAGE CONTENT-->
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN VALIDATION STATES-->
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption"> <i class="fa fa-user"></i>Edit Setting</div>
                <div class="tools">
                    <a href="javascript:;" class="collapse"> </a>
                </div>
            </div>
            <div class="portlet-body form">
                <!-- BEGIN FORM-->
                <?php echo $this->Form->create('Setting', array('class' => 'form-horizontal', 'type' => "file", 'id' => 'EditForm')); ?>
                <div class="form-body">

                    <div class="tabbable-line">
                        <ul class="nav nav-tabs ">
                            <li class="active">
                                <a href="#general" data-toggle="tab">
                                    General </a>
                            </li>
                            <li>
                                <a href="#local" data-toggle="tab">
                                    Local </a>
                            </li>
                            <li>
                                <a href="#option" data-toggle="tab">
                                    Option </a>
                            </li>
                            <li>
                                <a href="#image" data-toggle="tab">
                                    Image </a>
                            </li>
                            <li>
                                <a href="#smtp" data-toggle="tab">
                                    Mail Configuration </a>
                            </li>
                        </ul>
                        <div class="tab-content">

                        <div class="tab-pane active" id="general">


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">SEO URLs</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_seo_url]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_seo_url]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Max Upload File Size <span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_max_upload_file_size', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Maintenance Mode</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_maintenance_mode]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_maintenance_mode]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Date Format</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_date_format', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Contact No Format</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_contact_no_format', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Mobile No Format</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_mobile_no_format', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Display Errors</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_display_error]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_display_error]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Log Errors</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_log_error]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_log_error]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Additional Email Alert</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_additional_emails', array('type' => 'textarea',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane" id="local">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Country <span class="required"> * </span> </label>
                                            <div class="col-md-9">
                                                <?php
                                                echo $this->Form->input('config_country_id', array('options' => $countries, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                    'div' => FALSE_VALUE));
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">State <span class="required"> * </span> </label>
                                            <div class="col-md-9">
                                                <?php
                                                echo $this->Form->input('config_state_id', array('options' => $states, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                    'div' => FALSE_VALUE));
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Currency Code</label>
                                            <div class="col-md-9">
                                                <?php echo $this->Form->input('config_currency_code', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Currency Symbol</label>
                                            <div class="col-md-9">
                                                <?php echo $this->Form->input('config_currency_symbol', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>



                            </div>

                        <div class="tab-pane" id="option">


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Default Items List Per Page (Catalog)<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_default_item_list_per_page_catalog', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Default Items List Per Page (Admin)<span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_default_item_list_per_page_admin', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Allow Reviews</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_allow_review]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_allow_review]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Allow Guest Reviews</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_allow_guest_review]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_allow_guest_review]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Invoice Prefix</label>
                                        <div class="col-md-9">

                                                <?php echo $this->Form->input('config_invoice_prefix', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">New Account Alert Email</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_new_account_alert_email]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_new_account_alert_email]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Processing Order Status</label>
                                        <div class="col-md-9">
                                            <?php
                                            echo $this->Form->input('config_processing_order_status', array('options' => $order_status, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Completed Order Status</label>
                                        <div class="col-md-9">
                                            <?php
                                            echo $this->Form->input('config_completed_order_status', array('options' => $order_status, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">New Order Alert Email</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_new_order_alert_email]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_new_order_alert_email]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Display Stock</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_display_stock]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_display_stock]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Out Of Stock Warning</label>
                                        <div class="col-md-9 tooltips">
                                            <div class="radio-list">
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_out_of_stock_warning]" value="1" checked/>
                                                    Yes </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="data[Setting][config_out_of_stock_warning]" value="0" />
                                                    No </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Return Order Status</label>
                                        <div class="col-md-9">
                                            <?php
                                            echo $this->Form->input('config_return_order_status', array('options' => $order_status, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>


                            </div>


                        </div>

                        <div class="tab-pane" id="image">
                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Category Image Size</label>
                                            <div class="col-md-9">
                                                <div class="col-md-4">
                                                <?php echo $this->Form->input('config_cat_img_size_height', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                                </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                                                <div class="col-md-4">
                                                    <?php echo $this->Form->input('config_cat_img_size_width', array('type' => 'text',
                                                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Category Thumb Image Size</label>
                                            <div class="col-md-9">
                                                <div class="col-md-4">
                                                    <?php echo $this->Form->input('config_cat_thumb_img_size_height', array('type' => 'text',
                                                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                                </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                                                <div class="col-md-4">
                                                    <?php echo $this->Form->input('config_cat_thumb_img_size_width', array('type' => 'text',
                                                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Category List Image Size</label>
                                        <div class="col-md-9">
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_cat_list_img_size_height', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_cat_list_img_size_width', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Product Image Size</label>
                                        <div class="col-md-9">
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_product_img_size_height', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_product_img_size_width', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Product Thumb Image Size</label>
                                        <div class="col-md-9">
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_product_thumb_img_size_height', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_product_thumb_img_size_width', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Product List Image Size</label>
                                        <div class="col-md-9">
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_product_list_img_size_height', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                                            <div class="col-md-4">
                                                <?php echo $this->Form->input('config_product_list_img_size_width', array('type' => 'text',
                                                    'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            </div>

                    <?php
                        $protocol = array(
                            '1' => 'Mail',
                            '2' => 'SMTP',
                        );

                    ?>

                        <div class="tab-pane" id="smtp">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Mail Protocol <span class="required"> * </span> </label>
                                        <div class="col-md-9">
                                            <?php
                                            echo $this->Form->input('config_mail_protocol', array('options' => $protocol, 'default' => '', 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                                                'div' => FALSE_VALUE));
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">SMTP Hostname</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_SMTP_hostname', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">SMTP Username</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_SMTP_username', array('type' => 'text',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">SMTP Password</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_SMTP_password', array('type' => 'password',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">Additional Emails Alerts</label>
                                        <div class="col-md-9">
                                            <?php echo $this->Form->input('config_additional_email', array('type' => 'textarea',
                                                'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control')); ?>
                                        </div>
                                    </div>
                                </div>


                            </div>



                        </div>
                        </div>
                    </div>

                </div>

                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-3 col-md-9 custom_margin">
                            <button type="submit" class="btn green">Submit</button>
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
</div>
<!-- END PAGE CONTENT-->
</div>
<!-- END CONTENT -->



<script src="<?php echo SITE_URL;?>js/pagelevel/catalog.js" type="text/javascript"></script>