<section>
	<div class="position-relative">
		<img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_video_banner_image'); ?>" alt="Videos" style="width: 100%">
		<div class="about-sec-text d-flex">
			
			<div class="about-head-white-bg"> 
				<h4>Videos</h4>
				<p><a href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>">Home</a> | Video</p>
			<div class="about-comp-text">
				<p><?php echo $this->General->GetConfigValue('config_video_banner_content'); ?></p>
			</div>
			</div>
		</div>
	</div>
</section>

<?php if(isset($video) && !empty($video)) { ?>
<section class="about-us-sec">
	<div class="container">
		<div class="row align-items-center">
		    
		    <?php foreach($video as $key => $value) { ?>
            <div class="col-md-6 p-3">
                <div class="video-frame">
                    <iframe src="<?php echo $value['Video']['link']; ?>" frameborder="0" scrolling="no" seamless="" allowfullscreen></iframe>
                    <h4><?php echo $value['Video']['title']; ?></h4>
                </div>
          </div>
          <?php } ?>
            
		</div>
	</div>
</section>
<?php  } ?>