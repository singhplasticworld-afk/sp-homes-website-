<section>
	<div class="container">
		<div class="thank-box">
			<div class="error-inside-box">
				<div class="thank-box-title">
					<img src="<?php echo FRONTASSETS; ?>images/thankyou.svg" alt="Thank You">
					<h1>Thank you</h1>
					<h3><?php echo $html; ?></h3>
				</div>
                <a href="<?php echo Router::url(array('controller' => 'Home', 'action' => 'index')); ?>" class="refresh-button-thank">Back to Home</a>
			</div>
		</div>
	</div>
</section>