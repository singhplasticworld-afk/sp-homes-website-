<section class="thank_you_wrap_section">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-xl-7 col-lg-7 col-md-8 col-sm-10 col-12">
            <div class="thank-box">
               <div class="error-inside-box">
                  <div class="thank-box-title">
                     <h1>Thank you</h1>
                     <h3><?php echo $html; ?></h3>
                  </div>
                  <a href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>" class="refresh-button-thank thank-btn">Back to Home</a>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>