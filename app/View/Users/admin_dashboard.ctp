<div class="page-bar">
    <ul class="page-breadcrumb">
        <li>
            <i class="fa fa-home"></i>
            <a href="javascript:void(0);">Home</a>
          
        </li>
        
    </ul>

</div>
<!-- END PAGE HEADER-->
<!-- BEGIN DASHBOARD STATS -->

<?php echo $this->Session->flash(); ?>
<?php echo $this->Session->flash('auth'); ?>

<div class="row">
<div class="col-md-12">

  
 <div class="portlet">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-dashboard"></i><b>Dashboard </b> Reports & statistics
        </div>
        <div class="tools">
            <a href="javascript:;" class="collapse"></a>
        </div>
        <div class="actions">
            <div class="btn-group"></div>
        </div>
    </div>

    <div class="row widget-row">
        
        <div class="col-md-3">
            <!-- BEGIN WIDGET THUMB -->
            <a style="text-decoration: none;" href="<?php echo Router::url(array('controller' => 'ContactUs', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                    <h4 class="widget-thumb-heading">Contact Inquiry</h4>
                    <div class="widget-thumb-wrap">
                        <i class="widget-thumb-icon bg-red fa fa-users"></i>
                        <div class="widget-thumb-body">
                            <span class="widget-thumb-subtitle">Total</span>
                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $Contact; ?>"><?php echo $Contact; ?></span>
                        </div>
                    </div>
                </div>  
            </a>
            <!-- END WIDGET THUMB -->
        </div>
        
         <div class="col-md-3">
            <!-- BEGIN WIDGET THUMB -->
            <a style="text-decoration: none;" href="<?php echo Router::url(array('controller' => 'ProductInquiry', 'action' => 'index', 'admin' => true, 'plugin' => false)); ?>">
                <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 bordered">
                    <h4 class="widget-thumb-heading">Product Inquiry</h4>
                    <div class="widget-thumb-wrap">
                        <i class="widget-thumb-icon bg-red fa fa-users"></i>
                        <div class="widget-thumb-body">
                            <span class="widget-thumb-subtitle">Total</span>
                            <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $product_inquiry; ?>"><?php echo $product_inquiry; ?></span>
                        </div>
                    </div>
                </div>  
            </a>
        <!-- END WIDGET THUMB -->
        </div>
        
    </div>
</div>
</div>
</div>
<!-- END DASHBOARD STATS -->
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/counterup/jquery.waypoints.min.js"></script>
<script type="text/javascript" src="<?php echo ASSETS_URL;?>global/plugins/counterup/jquery.counterup.min.js"></script>
<script src="<?php echo ASSETS_URL;?>global/scripts/app.min.js" type="text/javascript"></script>
