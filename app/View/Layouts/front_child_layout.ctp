<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo (isset($meta_description) && !empty($meta_description))? $meta_description : 'Sachin Plastic | Home-page'; ?>" />
    <meta name="keywords" content="<?php echo (isset($meta_keyword) && !empty($meta_keyword))? $meta_keyword :'Sachin Plastic | Home-page'; ?>" />
    <title><?php echo (isset($meta_title) && !empty($meta_title)) ? $meta_title : 'Sachin Plastic | Home-page'; ?></title>
        
    <link rel="icon" href="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_fav_icon'); ?>" sizes="32x32" type="image/png">
    <link rel="icon" href="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_fav_icon'); ?>" sizes="16x16" type="image/png">
    
    <?php echo $this->element('front_assets/front_home_assets'); ?>
    <script type="text/javascript">
        var JS_SITEURL = "<?php echo SITE_URL; ?>";
        var REQUEST_URL = "<?php echo SITE_URL; ?>";
        var FRONTASSETS = "<?php echo FRONTASSETS; ?>";
    </script>
        
</head>
<body>
    <?php echo $this->element('front_menu/front_menu'); ?>
    
    <main class="main-content">
  	    <?php  echo $this->fetch('content'); ?>
        <?php echo $this->element('front_footer/front_footer'); ?>
    </main>

    <?php echo $this->element('front_footer/front_default_footer_assets'); ?>
</body>
</html>
