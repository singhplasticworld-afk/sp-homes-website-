<!-- BEGIN CONTENT -->

<div class="page-content-wrapper">
<div class="page-content">

<!-- BEGIN PAGE HEADER-->
<h3 class="page-title"> <b>System </b> Configuration</h3>
<div class="page-bar">
    <ul class="page-breadcrumb">
        <li> <i class="fa fa-home"></i> <a href="javascript:void(0);">Home</a> <i class="fa fa-angle-right"></i> </li>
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
                    <a href="<?php echo Router::url(array('controller' => 'Setting', 'action' => 'edit', 'config', 'admin' => true, 'plugin' => false)); ?>">Back</a>
                </li>
            </ul>
        </div>
    </div>
</div>

<?php echo $this->Session->flash(); ?>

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
                <label class="control-label col-md-3">Company Name <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_name', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_name'))); ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Contact No. <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_contact_no', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_contact_no'))); ?>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Email <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_email'))); ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Google Map Link <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_map', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_map'))); ?>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">SEO URLs</label>
                <div class="col-md-9 tooltips">
                    <div class="radio-list">
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_seo_url]" value="1" <?php if($this->General->GetConfigValue('config_seo_url') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_seo_url]" value="0" <?php if($this->General->GetConfigValue('config_seo_url') == 0){ echo 'checked'; } else { echo ''; } ?> />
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
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_max_upload_file_size'))); ?>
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
                            <input type="radio" name="data[Setting][config_maintenance_mode]" value="1" <?php if($this->General->GetConfigValue('config_maintenance_mode') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_maintenance_mode]" value="0" <?php if($this->General->GetConfigValue('config_maintenance_mode') == 0){ echo 'checked'; } else { echo ''; } ?>/>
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
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_date_format'))); ?>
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
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_contact_no_format'))); ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Mobile No Format</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_mobile_no_format', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_mobile_no_format'))); ?>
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
                            <input type="radio" name="data[Setting][config_display_error]" value="1" <?php if($this->General->GetConfigValue('config_display_error') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_display_error]" value="0" <?php if($this->General->GetConfigValue('config_display_error') == 0){ echo 'checked'; } else { echo ''; } ?>/>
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
                            <input type="radio" name="data[Setting][config_log_error]" value="1" <?php if($this->General->GetConfigValue('config_log_error') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_log_error]" value="0" <?php if($this->General->GetConfigValue('config_log_error') == 0){ echo 'checked'; } else { echo ''; } ?>/>
                            No </label>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Order & New Registration Email Alert</label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_additional_emails', array('type' => 'textarea',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_additional_emails'))); ?>
                    <small>Any additional emails you want to receive the alert email, in addition to the main website email. (comma separated). <br /> (e.g. example@example.com,demo@example.com)</small>
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Company Address <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_company_address', array('type' => 'textarea',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_company_address'))); ?>
                </div>
            </div>
        </div>

    </div>


    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Corporate Office Email Alert<span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_corporate_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_corporate_email'))); ?>
                    <small>(e.g. example@example.com,demo@example.com)</small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product Enquiry Email Alert<span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_prod_enq_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_prod_enq_email'))); ?>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Business Enquiry Email Alert<span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_business_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_business_email'))); ?>
                    <small>(e.g. example@example.com,demo@example.com)</small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product Registration Email Alert<span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_prod_register_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_prod_register_email'))); ?>
                </div>
            </div>
        </div>

    </div>


    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Customer Complaint Email Alert<span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_customer_complaint_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_customer_complaint_email'))); ?>
                    <small>(e.g. example@example.com,demo@example.com)</small>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Career Email Alert<span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_career_email', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_career_email'))); ?>
                </div>
            </div>
        </div>


    </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label col-md-3">App Flash Message Text<span class="required"> * </span></label>
                    <div class="col-md-9">
                        <?php echo $this->Form->input('config_flash_msg', array('type' => 'textarea',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_flash_msg'))); ?>
                    </div>
                </div>
            </div>
			<div class="col-md-6">
                <div class="form-group">
                    <label class="control-label col-md-3">TADA Report Email Alert<span class="required"> * </span></label>
                    <div class="col-md-9">
                        <?php echo $this->Form->input('config_tada_emails', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_tada_emails'))); ?>
                        <small>(e.g. example@example.com,demo@example.com)</small>
                    </div>
                </div>
            </div>
        </div>  


    <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label col-md-3">Delivery Charge<span class="required"> * </span></label>
                    <div class="col-md-9">
                        <?php echo $this->Form->input('config_delivery_charge', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers','maxlength'=>5, 'value' => $this->General->GetConfigValue('config_delivery_charge'))); ?>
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
                    echo $this->Form->input('config_country_id', array('options' => $countries, 'default' => $this->General->GetConfigValue('config_country_id'), 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
                    echo $this->Form->input('config_state_id', array('options' => $states, 'default' => $this->General->GetConfigValue('config_state_id'), 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
                        'div' => FALSE_VALUE));
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Currency Code <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_currency_code', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_currency_code'))); ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Currency Symbol <span class="required"> * </span></label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_currency_symbol', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_currency_symbol'))); ?>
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
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_default_item_list_per_page_catalog'))); ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Default Items List Per Page (Admin)<span class="required"> * </span> </label>
                <div class="col-md-9">
                    <?php echo $this->Form->input('config_default_item_list_per_page_admin', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_default_item_list_per_page_admin'))); ?>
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
                            <input type="radio" name="data[Setting][config_allow_review]" value="1" <?php if($this->General->GetConfigValue('config_allow_review') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_allow_review]" value="0" <?php if($this->General->GetConfigValue('config_allow_review') == 0){ echo 'checked'; } else { echo ''; } ?>/>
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
                            <input type="radio" name="data[Setting][config_allow_guest_review]" value="1" <?php if($this->General->GetConfigValue('config_allow_guest_review') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_allow_guest_review]" value="0" <?php if($this->General->GetConfigValue('config_allow_guest_review') == 0){ echo 'checked'; } else { echo ''; } ?>/>
                            No </label>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Invoice Prefix <span class="required"> * </span></label>
                <div class="col-md-9">

                    <?php echo $this->Form->input('config_invoice_prefix', array('type' => 'text',
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_invoice_prefix'))); ?>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">New Account Alert Email</label>
                <div class="col-md-9 tooltips">
                    <div class="radio-list">
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_new_account_alert_email]" value="1" <?php if($this->General->GetConfigValue('config_new_account_alert_email') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_new_account_alert_email]" value="0" <?php if($this->General->GetConfigValue('config_new_account_alert_email') == 0){ echo 'checked'; } else { echo ''; } ?>/>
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
                    echo $this->Form->input('config_processing_order_status', array('options' => $order_status, 'default' => $this->General->GetConfigValue('config_processing_order_status'), 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
                    echo $this->Form->input('config_completed_order_status', array('options' => $order_status, 'default' => $this->General->GetConfigValue('config_completed_order_status'), 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
                            <input type="radio" name="data[Setting][config_new_order_alert_email]" value="1" <?php if($this->General->GetConfigValue('config_new_order_alert_email') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_new_order_alert_email]" value="0" <?php if($this->General->GetConfigValue('config_new_order_alert_email') == 0){ echo 'checked'; } else { echo ''; } ?>/>
                            No </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Display Stock <span class="required"> * </span></label>
                <div class="col-md-9 tooltips">
                    <div class="radio-list">
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_display_stock]" value="1" <?php if($this->General->GetConfigValue('config_display_stock') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_display_stock]" value="0" <?php if($this->General->GetConfigValue('config_display_stock') == 0){ echo 'checked'; } else { echo ''; } ?>/>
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
                            <input type="radio" name="data[Setting][config_out_of_stock_warning]" value="1" <?php if($this->General->GetConfigValue('config_out_of_stock_warning') == 1){ echo 'checked'; } else { echo ''; } ?>/>
                            Yes </label>
                        <label class="radio-inline">
                            <input type="radio" name="data[Setting][config_out_of_stock_warning]" value="0" <?php if($this->General->GetConfigValue('config_out_of_stock_warning') == 0){ echo 'checked'; } else { echo ''; } ?>/>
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
                    echo $this->Form->input('config_return_order_status', array('options' => $order_status, 'default' => $this->General->GetConfigValue('config_return_order_status'), 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
				<label class="control-label col-md-3">Logo</label>
				<div class="col-md-9"><a href="" id="thumb-image1" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb1']) ? $this->request->data['Setting']['thumb1'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
					<?php echo $this->Form->input("config_logo", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image1','value' => $this->General->GetConfigValue('config_logo'))) ?>
				</div>
          </div>
		 </div> 

		 <div class="col-md-6">
			<div class="form-group">
				<label class="control-label col-md-3">Fav Icon</label>
				<div class="col-md-9"><a href="" id="thumb-image2" data-toggle="image" class="img-thumbnail"><img width="100" height="100" src="<?php echo isset($this->request->data['Setting']['thumb2']) ? $this->request->data['Setting']['thumb2'] : '';?>" alt="" title="" data-placeholder="<?php echo NO_IMAGE;?>"/></a>
					<?php echo $this->Form->input("config_fav_icon", array('type' => 'hidden', 'label' => false, 'div' => false, 'id' => 'input-image2','value' => $this->General->GetConfigValue('config_fav_icon'))) ?>
				</div>
          </div>
		 </div> 

     

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Category Image Size <span class="required"> * </span></label>
                <div class="col-md-9">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_cat_img_size_height', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers','value' => $this->General->GetConfigValue('config_cat_img_size_height'))); ?>
                    </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_cat_img_size_width', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_cat_img_size_width'))); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Category Thumb Image Size <span class="required"> * </span></label>
                <div class="col-md-9">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_cat_thumb_img_size_height', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_cat_thumb_img_size_height'))); ?>
                    </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_cat_thumb_img_size_width', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_cat_thumb_img_size_height'))); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Category List Image Size <span class="required"> * </span></label>
                <div class="col-md-9">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_cat_list_img_size_height', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_cat_thumb_img_size_height'))); ?>
                    </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_cat_list_img_size_width', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_cat_list_img_size_width'))); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product Image Size <span class="required"> * </span></label>
                <div class="col-md-9">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_product_img_size_height', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_product_img_size_height'))); ?>
                    </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_product_img_size_width', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_product_img_size_width'))); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product Thumb Image Size <span class="required"> * </span></label>
                <div class="col-md-9">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_product_thumb_img_size_height', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_product_thumb_img_size_height'))); ?>
                    </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_product_thumb_img_size_width', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_product_thumb_img_size_width'))); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label col-md-3">Product List Image Size <span class="required"> * </span></label>
                <div class="col-md-9">
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_product_list_img_size_height', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_product_list_img_size_height'))); ?>
                    </div> <div style="font-size: 18px;width: 3%;display: block;float: left;"> x </div>
                    <div class="col-md-4 col-sm-4 col-xs-4">
                        <?php echo $this->Form->input('config_product_list_img_size_width', array('type' => 'text',
                            'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control only_numbers', 'value' => $this->General->GetConfigValue('config_product_list_img_size_width'))); ?>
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
                    echo $this->Form->input('config_mail_protocol', array('options' => $protocol, 'default' => $this->General->GetConfigValue('config_mail_protocol'), 'class' => 'form-control select2me', 'label' => FALSE_VALUE,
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
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_SMTP_hostname'))); ?>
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
                        'label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'class' => 'form-control', 'value' => $this->General->GetConfigValue('config_SMTP_username'))); ?>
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