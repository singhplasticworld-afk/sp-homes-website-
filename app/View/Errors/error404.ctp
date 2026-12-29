<section class="error404_wrap_section">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-xl-8 col-lg-8 col-md-10 col-sm-10 col-12">
            <div class="error-box">
               <div class="error-inside-box">
                  <div class="error-box-img">
					<div class="error404-title">
						<h2 class="">404</h2>
						<h3>PAGE NOT BE FOUND</h3>
					</div>
					<div class="error404_text">
						<p>Sorry, but the page you are looking for was either not found or does not exist. Try refreshing the page or click the button below to go back to Homepage.</p>
					</div>
                  </div>
                  <!--<p>Page can not be found</p>-->
                  <!--<div class="error-box-p">
                     <p>Error code: 404</p>
                     </div>-->
                  <!--<button class="refresh-button">Refresh</button>-->
                  <a href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>" class="refresh-button backto-home-btn">Back to Home</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>