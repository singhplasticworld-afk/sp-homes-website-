<script src="<?php echo FRONTASSETS; ?>js/jquery.min.js"></script>
<script src="<?php echo FRONTASSETS; ?>js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.js"></script>
<script src="<?php echo FRONTASSETS; ?>js/wow.min.js"></script>
<script src="<?php echo FRONTASSETS; ?>js/owl.carousel.min.js"></script>
<script src="<?php echo FRONTASSETS; ?>js/wow-custom.js"></script>
<script src="<?php echo FRONTASSETS; ?>js/fancybox.min.js"></script>
<script src="<?php echo FRONTASSETS; ?>js/jquery.magnific-popup.min.js"></script>
<script>
$('#about-slider').owlCarousel({
    loop:true,
    margin:0,
    nav:true,
    /*navText: ["<img src='images/prev.svg'>","<img src='images/next.svg'>"],*/
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
})
</script>
<script>
$('#products-slider').owlCarousel({
    loop:true,
    margin:20,
    nav:true,
    autoplay:true,
    autoplayTimeout: 5000,
    smartSpeed:1000,
    /*navText: ["<img src='images/prev.svg'>","<img src='images/next.svg'>"],*/
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        768:{
            items:3
        },
        1000:{
            items:4
        },
        1300:{
            items:5
        }
    }
})
</script>
<script>
$('#testimonial-slider').owlCarousel({
    loop:true,
    margin:0,
    center:true,
    nav:true,
    /*navText: ["<img src='images/prev.svg'>","<img src='images/next.svg'>"],*/
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
})
</script>
<script>
$('#video-slider').owlCarousel({
    loop:true,
    margin:20,
    center:true,
    nav:true,
    /*navText: ["<img src='images/prev.svg'>","<img src='images/next.svg'>"],*/
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
})
</script>
<script>
$('#blog-slider').owlCarousel({
    loop:true,
    margin:20,
    center:true,
    nav:true,
    /*navText: ["<img src='images/prev.svg'>","<img src='images/next.svg'>"],*/
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:3
        }
    }
})
</script>
<script>
//Sticky Header JS
$(window).scroll(function() {    

var scroll = $(window).scrollTop();


  if(scroll >= 100) {
      $("header").addClass("sticky");
      
  } else {
      $("header").removeClass("sticky");
      
  }
});  
</script>
<script>
$('#blogSlider').owlCarousel({
    loop:true,
    margin:10,
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
})
</script>


<script>
    $(document).ready(function(){
        $(".menu-toggle").click(function(){
            $(".sub-menu").slideToggle("slow");
        });
    });
</script>



<!-- <script>
//Sticky Header JS
$(window).scroll(function() {    

var scroll = $(window).scrollTop();


if(scroll >= 500) {
$("header").addClass("sticky");  
$("header").removeClass("stickey-remove");   
}
else if(scroll >= 100 && scroll <=300)
{	  
$("header").removeClass("sticky");
$("header").addClass("stickey-remove");
}
else if(scroll < 100){
$("header").removeClass("sticky");
$("header").removeClass("stickey-remove");   
}
});  
</script> -->