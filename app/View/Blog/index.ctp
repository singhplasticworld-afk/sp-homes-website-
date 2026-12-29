<section>
   <div class="about-us-page">
      <img src="<?php echo SITE_URL .'files/'.$this->General->GetConfigValue('config_about_banner_image'); ?>" alt="" class="w-100">
      <div class="page-title">
         <div>
            <h1>Blogs</h1>
            <p><?php echo $this->General->GetConfigValue('config_about_banner_content'); ?></p>
         </div>
      </div>
   </div>
</section>

<section class="bg-light blogslider-section">
  	<div class="container">
  		<div class="row">
  		    
  		    <?php if(isset($popular_blog) && !empty($popular_blog)) { ?>
  			<div class="col-lg-6 col-md-6">
				<div id="blogSlider" class="owl-carousel owl-theme">
				    
				    <?php foreach($popular_blog as $pkey => $pvalue) { ?>
				    <div class="item">
				    	<div class="blog-box">
				    		<img src="<?php echo SITE_URL .'files/'.$pvalue['Blog']['blog_image']; ?>" alt="<?php echo $pvalue['Blog']['title']; ?>">
				    		
				    		<?php 
                                $date = '';
                                if($pvalue['Blog']['blog_date'] != '0000-00-00')
                                {
                                    $date = date('d M,Y',strtotime($pvalue['Blog']['blog_date']));
                            ?>
				    		<span>Date : <?php echo $date; ?></span>
				    		<?php } ?>
				    		
				    		<h5><?php echo $pvalue['Blog']['title']; ?></h5>
				    		<p><?php echo substr($pvalue['Blog']['short_detail'],0,130); ?></p>
				    		<a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$pvalue['Blog']['seo_keyword'])); ?>">Read More</a>
				    	</div>
				    </div>
				    <?php } ?>
			    </div>
  			</div>
  			<?php } ?>
  			
  			<?php if(isset($recent_blog) && !empty($recent_blog)) { ?>
  			<div class="col-lg-6 col-md-6">
  			    
  			    <?php foreach($recent_blog as $rkey => $rvalue) { ?>
		    	<div class="blogBox">
		    		<img src="<?php echo SITE_URL .'files/'.$rvalue['Blog']['blog_image']; ?>" alt="<?php echo $rvalue['Blog']['title']; ?>">
		    		
		    		<?php 
                        $date = '';
                        if($rvalue['Blog']['blog_date'] != '0000-00-00')
                        {
                            $date = date('d M,Y',strtotime($rvalue['Blog']['blog_date']));
                    ?>
		    		<span>Date : <?php echo $date; ?></span>
		    		<?php } ?>
		    		
		    		<h5><?php echo $rvalue['Blog']['title']; ?></h5>
		    		<p><?php echo substr($rvalue['Blog']['short_detail'],0,130); ?></p>
		    		<a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$rvalue['Blog']['seo_keyword'])); ?>">Read More</a>
		    	</div>
		    	<?php } ?>
		    	
  			</div>
  			<?php } ?>
  			
  		</div>
  	</div>
</section>


<?php if(isset($all_blog) && !empty($all_blog)) { ?>  
<section class="blogslider-section">
  <div class="container blogsection">
      
      <?php foreach($all_blog as $akey => $avalue) { ?>
	<div class="row mt-3">
		<div class="col-md-3">
			<img src="<?php echo SITE_URL .'files/'.$avalue['Blog']['blog_image']; ?>" alt="<?php echo $avalue['Blog']['title']; ?>" class="w-100">
		</div>
		<div class="col-md-9">
		    
		    <?php 
                $date = '';
                if($avalue['Blog']['blog_date'] != '0000-00-00')
                {
                    $date = date('d M,Y',strtotime($avalue['Blog']['blog_date']));
            ?>
			<span>Date: <?php echo $date; ?></span>
			<?php } ?>
			
    		<h5><?php echo $avalue['Blog']['title']; ?></h5>
    		<p><?php echo substr($avalue['Blog']['short_detail'],0,130); ?></p>
    		<a href="<?php echo Router::url(array('controller' => 'Blog', 'action' => 'blog_detail',$avalue['Blog']['seo_keyword'])); ?>">Read More</a>
		</div>
	</div>
	<?php } ?>
	
  </div>
</section>
<?php } ?>
 