<!-- Subscribe Section -->
<section class="subscribe_main_sec">
    <div class="container">
        <div class="subscribe_box_sec">
            <div class="row">
                <div class="col-md-5">
                    <div class="subscribe_text">
                        <h4>subscribe us</h4>
                        <p class="pink"><?php echo $this->General->GetConfigValue('config_subscribe_headline'); ?></p>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="subscribe_box">
                        <form action="#">
                            <input type="email" id="subscribe_email" name="data[Subscriber][email]" placeholder="Enter Your Email Address">
                            <input type="button" value="Subscribe Us" id="subscribe">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Subscribe Section -->