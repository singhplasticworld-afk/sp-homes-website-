<section>
  <div class="about-us-page">
    <img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_about_banner_image'); ?>" alt="" class="w-100">
    <div class="page-title">
      <div>
        <h1>About Us</h1>
        <p><?php echo $this->General->GetConfigValue('config_about_banner_content'); ?></p>
      </div>
    </div>
  </div>
</section>

<section class="about-us-page-padding">
  <div class="container">
    <div class="about-page-sec-text">
      <div class="row">
        <div class="col-lg-7 wow fadeInRight">
          <h2><?php echo $about['About']['about_title']; ?></h2>
          <?php echo $about['About']['about_detail']; ?>
        </div>
        <div class="col-lg-5 wow fadeInLeft mt-3">
          <img src="<?php echo SITE_URL .'files/'.$about['About']['about_image']; ?>" alt="" class="w-100">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="about-us-page-padding">
  <div class="container">
    <div class="about-page-sec-text">
      <div class="row">
        <div class="col-lg-6 wow fadeInLeft">
            <h2><?php echo $about['About']['vision_title']; ?></h2>
            <p><?php echo $about['About']['vision_content']; ?></p>
        </div>
        <div class="col-lg-6 wow fadeInRight">
          <h2><?php echo $about['About']['mission_title']; ?></h2>
          <p><?php echo $about['About']['mission_content']; ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if(isset($about_data) && !empty($about_data)) { ?>
<section class="our-core-value">
    <div class="container">
        <div class="about-page-sec-text">
            <div class="row">
        
                <?php foreach($about_data as $key => $value) { ?>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp">
                  <div class="core-value-box">
                    <h4><?php echo $value['AboutData']['title']; ?></h4>
                    <p><?php echo $value['AboutData']['content']; ?></p>
                  </div>
                </div>
                <?php } ?>
        
            </div>
        </div>
    </div>
</section> 
<?php } ?>
