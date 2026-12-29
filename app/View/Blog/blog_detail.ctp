<section>
   <div class="about-us-page">
      <img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_about_banner_image'); ?>" alt="" class="w-100">
      <div class="page-title">
         <div>
            <h1>Blog Details</h1>
            <p><?php echo $this->General->GetConfigValue('config_about_banner_content'); ?></p>
         </div>
      </div>
   </div>
</section>

<section>
  <div class="container">
  	<div class="row">
  		<div class="col-lg-9 side-blog">
  			<div class="blog-inner-title">
  			    <h4><?php echo $blog_detail['Blog']['title']; ?></h4>
	  			<?php echo $blog_detail['Blog']['short_detail']; ?>
  			</div>
  			<img src="<?php echo SITE_URL .'files/'.$blog_detail['Blog']['blog_image']; ?>" alt="<?php echo $blog_detail['Blog']['title']; ?>" class="w-100">
  			<?php echo $blog_detail['Blog']['detail']; ?>
  		</div>
  		
  		<div class="col-lg-3 blog-inner-title">
  		    
  		    <?php foreach($recent_blog as $key => $value) { ?>
  			<div class="row">
  				<div class="col-md-12">
  					<div class="side-blog">
  						<img src="<?php echo SITE_URL .'files/'.$value['Blog']['blog_image']; ?>" alt="<?php echo $value['Blog']['title']; ?>" class="w-100">
  						<div class="side-blog-text">
  							<h4><a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$value['Blog']['seo_keyword'])); ?>"><?php echo $value['Blog']['title']; ?></a></h4>
  						</div>
  					</div>
  				</div>
  			</div>
  			<?php } ?>
  			
  			<?php if(isset($allBlog) && !empty($allBlog)) { ?>
  			<div class="row">
  			    
  			    <?php foreach($allBlog as $abkey => $abvalue) { ?>
                <div class="col-md-12">
                    <div class="blog-box-sub">
                        <div class="d-flex">
                            <img src="<?php echo SITE_URL .'files/'.$abvalue['Blog']['blog_image']; ?>" alt="<?php echo $abvalue['Blog']['title']; ?>">
                            <div>
                                <h5><?php echo $abvalue['Blog']['title']; ?></h5>
                                <p><?php echo substr($abvalue['Blog']['short_detail'],0,50); ?></p>
                                <a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$abvalue['Blog']['seo_keyword'])); ?>">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
                
            </div>
            <?php } ?>
            
  		</div>
  	
  	</div>
  </div>
</section>