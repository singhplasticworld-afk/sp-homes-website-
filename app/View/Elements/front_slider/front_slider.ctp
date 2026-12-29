<?php 
    $home_slider = $this->General->GetHomeSlider(); 
    if(isset($home_slider) && !empty($home_slider)) {
?>
<section class="hero_main_sec center slider">
    <?php $no= 1; foreach($home_slider as $hskey => $hsvalue) { ?>
    <div>
        <img class="img-fluid" src="<?php echo SITE_URL .'files/'.$hsvalue['Slider']['image']; ?>" alt="<?php echo $hsvalue['Slider']['title']; ?>" />
        <div class="slide_text">
            <p><?php echo $hsvalue['Slider']['headline']; ?></p>
            <h2>
                <?php 
                    $slider_title = explode(",",$hsvalue['Slider']['title']); 
                    if(count($slider_title) > 1) {
                        echo $slider_title[0].' <span>'.$slider_title[1].'</span>'; 
                    } else {
                         echo $hsvalue['Slider']['title'];
                    }
                ?>
            </h2>
            <div class="list">
                <?php echo $hsvalue['Slider']['content']; ?>
            </div>
            <a href="javascript:void(0);"><img src="<?php echo FRONTASSETS; ?>images/arrow.png" alt="" /> View Details</a>
            <p class="note"><?php echo $hsvalue['Slider']['short_detail']; ?></p>
        </div>

        <?php if(isset($hsvalue['SliderImage']) && !empty($hsvalue['SliderImage'])) { ?>
        <div class="slide_ply">
            <div id="carousel-thumb<?php echo $no; ?>" class="carousel slide" data-interval="false">
                <div class="carousel-inner" role="listbox">
                    <?php foreach ($hsvalue['SliderImage'] as $sikey => $sivalue) { 
                            if($sikey == 0)
                            {
                                $active = "active";
                            } else {
                                $active = "";
                            }
                    ?>
                    <div class="carousel-item <?php echo $active; ?>">
                        <img src="<?php echo SITE_URL .'files/'.$sivalue['slider_image']; ?>" alt="<?php echo $hsvalue['Slider']['title']; ?>">
                    </div>
                    <?php } ?>
                </div>
                <ol class="carousel-indicators">
                    <?php foreach ($hsvalue['SliderImage'] as $sikey => $sivalue) { 
                            if($sikey == 0)
                            {
                                $active = "active";
                            } else {
                                $active = "";
                            }
                    ?>
                    <li data-target="#carousel-thumb<?php echo $no; ?>" data-slide-to="<?php echo $sikey; ?>" class="<?php echo $active; ?>"> <img src="<?php echo SITE_URL .'files/'.$sivalue['slider_image']; ?>"></li>
                    <?php } ?>
                </ol>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php $no++; } ?>
    
</section>
<?php } ?>