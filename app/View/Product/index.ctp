<section>
  <div class="about-us-page">
    <img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_product_banner_image'); ?>" alt="Products" class="w-100">
    <div class="page-title">
      <div>
        <h1>Products</h1>
        <p><?php echo $this->General->GetConfigValue('config_product_banner_content'); ?></p>
      </div>
    </div>
  </div>
</section>
    
<section class="about-us-page-padding">
<?php 
    foreach($product as $pkey => $pvalue) { 
    if($pkey % 2 != 0)
    {
?>
<section class="product-page-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-7  wow fadeInLeft animated">
        <h2><?php echo $pvalue['Product']['product_name']; ?></h2>
        <p><?php echo $pvalue['Product']['product_short_detail']; ?></p>
        <div class="about-text product-detail-link">
          <a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'product_detail',$pvalue['Product']['seo_url'])); ?>">View Details</a>
        </div>
      </div>
      <div class="col-md-5 wow fadeInRight animated">
        <img src="<?php echo SITE_URL .'files/'.$pvalue['Product']['product_image']; ?>" alt="<?php echo $pvalue['Product']['product_name']; ?>" class="w-100">
      </div>
    </div>
  </div>
</section>

<?php }  else { ?>

<section class="product-page-padding">
  <div class="container">
    <div class="row">
        <div class="col-md-5 wow fadeInRight animated">
            <img src="<?php echo SITE_URL .'files/'.$pvalue['Product']['product_image']; ?>" alt="<?php echo $pvalue['Product']['product_name']; ?>" class="w-100">
        </div>
        <div class="col-md-7  wow fadeInLeft animated">
            <h2><?php echo $pvalue['Product']['product_name']; ?></h2>
            <p><?php echo $pvalue['Product']['product_short_detail']; ?></p>
            <div class="about-text product-detail-link">
                <a href="<?php echo Router::url(array('controller' => 'Product', 'action' => 'product_detail',$pvalue['Product']['seo_url'])); ?>">View Details</a>
            </div>
        </div>
    </div>
  </div>
</section>

<?php } ?>
<?php } ?>
</section>
