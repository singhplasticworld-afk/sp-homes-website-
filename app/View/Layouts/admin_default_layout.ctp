<!DOCTYPE html>
<!-- 
Template Name: Metronic - Responsive Admin Dashboard Template build with Twitter Bootstrap 3.2.0
Version: 3.1.3
Author: KeenThemes
Website: http://www.keenthemes.com/
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Like: www.facebook.com/keenthemes
Purchase: http://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
<meta charset="utf-8"/>
<title><?php echo $this->General->GetConfigValue('config_company_name');?> | Admin Dashboard</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<meta content="" name="description"/>
<meta content="" name="author"/>

<?php echo $this->element('admin_assets/admin_header_global_assets'); ?>


<?php 
// echo $this->General->AnalitycsCode();
?>


<link rel="shortcut icon" href="<?php echo FILES_URL.$this->General->GetConfigValue('config_fav_icon');?>"/>

</head>
<body class="page-header-fixed page-quick-sidebar-over-content">

 <script type="text/javascript">
        var JS_SITEURL = "<?php echo SITE_URL; ?>";
        var REQUEST_URL = "<?php echo ADMIN_URL; ?>";	  
</script>

<?php echo $this->element('admin_header/admin_top_header'); ?>

<!-- BEGIN CONTAINER -->
<div class="page-container">

<?php echo $this->element('admin_sidebar/admin_sidebar'); ?>

<!-- BEGIN CONTENT -->
	<div class="page-content-wrapper">
		<div class="page-content">

			 <?php echo $this->fetch('content'); ?>

		</div>
	</div>
	<!-- END CONTENT -->



	</div>
<!-- END CONTAINER -->



<!-- BEGIN FOOTER -->
<?php echo $this->element('admin_footer/admin_footer'); ?>
<!-- END FOOTER -->

<?php echo $this->element('admin_footer_assets/admin_footer_assets'); ?>


<?php echo $this->element('admin_pagelevel_js_css/admin_picker'); ?>




</body>
<!-- END BODY -->
</html>





