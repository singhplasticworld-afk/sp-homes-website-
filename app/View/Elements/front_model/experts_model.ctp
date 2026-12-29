  <div class="fixed-right">
      <ul>
      <li>





        <a target="_Blank" href="http://www.facebook.com/sharer.php?u=<?php echo SITE_URL; ?>" class="facebook fa-icon"><i class="fa fa-facebook"></i></a>
        <a href="https://twitter.com/share?url=<?php echo SITE_URL; ?>" class="twitter fa-icon"><i class="fa fa-twitter"></i></a>
        <a href="https://plus.google.com/share?url=<?php echo SITE_URL; ?>" class="googleplus fa-icon"><i class="fa fa-google-plus"></i></a>
        <a href="http://www.linkedin.com/shareArticle?mini=true&url=<?php  echo SITE_URL; ?>" class="linkedin fa-icon"><i class="fa fa-linkedin"></i></a>
        
                  </li>
      <li><a href="#" data-toggle="modal" data-target="#myModal"><img src="<?php echo FRONTASSETS;?>images/ask-an-expert.png"></a></li>

    <div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

 

<?php echo $this->Form->create('Expert',array('url' => array('controller' => 'Expert', 'action' => 'index') , 'class' => 'ExpertFormClass')
        );
        ?>
    
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title text-center">Ask an Expert</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
                      
             <?php echo $this->Form->input('name', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'placeholder'=>'Enter Full Name *','class' => 'form-control')); ?>   


                      <!--   <input type="text" class="" id="exampleInputEmail1" placeholder="Enter Full Name"/> -->
                       
              
         </div>
       <div class="form-group">
                      
                        <?php echo $this->Form->input('email', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'placeholder'=>'Email *','class' => 'form-control')); ?>                


                       <!--  <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter email"/> -->
             
              
         </div>
       <div class="form-group">
  
          <?php echo $this->Form->input('phone', array('type' => 'text','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'placeholder'=>'Enter Phone Number *','class' => 'form-control only_numbers')); ?>   

              <!-- <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Phone Number"/> -->
             
              
         </div>
       <div class="form-group">
             
         <?php echo $this->Form->input('message', array('type' => 'textarea','label' => FALSE_VALUE, 'div' => FALSE_VALUE, 'placeholder'=>'Enter Message *','class' => 'form-control')); ?>  

             <!-- <textarea class="form-control">Enter Message</textarea> -->
              
         </div>
       <div class="form-group text-right">
       <button type="submit" class="btn btn-default submit-btn">Submit</button>
       </div>
        </div>
        
      </div>
      <?php echo $this->Form->end(); ?>


    </div>
  </div>

  </ul>
</div>




    <script src="<?php echo ASSETS_URL;?>global/plugins/jquery-1.11.0.min.js" type="text/javascript"></script>
 <script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/jquery.validate.js"></script>
<script src="<?php echo ASSETS_URL; ?>global/plugins/jquery-validation/js/additional-methods.min.js"></script>

<style type="text/css">
  .error_message_yns{
    color: red;
  }

</style>

<script type="text/javascript">
    
   $('.only_numbers').keyup(function(e)
    {
        if (/\D/g.test(this.value))
        {
            // Filter non-digits from input value.
            this.value = this.value.replace(/\D/g, '');
        }
    });


$.validator.format
     $(".ExpertFormClass").validate({
    ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
highlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").addClass("has-error");
      $(element).parents("div.form-group").addClass("shake animated");
    },
    unhighlight: function(element, errorClass, validClass) {
      $(element).parents("div.form-group").removeClass("has-error");
    },
   
        rules: {
            
            "data[Expert][name]": {
                required : true,
                minlength: 2,
               
                
            },
            "data[Expert][email]": {
                required : true,
                email:true,
            },
            "data[Expert][phone]": {
                required : true,
            },
          
           
            "data[Expert][message]": {
                required : true
            },
           
         
        },
        messages: {
           
            "data[Expert][name]": {
                required: "Please enter name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[Expert][email]": {
                required: "Please enter email",
                email:"Please enter valid email address"
                
            },
        "data[Expert][phone]": {
                required: "Please enter mobile",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                
            },
            
            "data[Expert][message]": {
                required: "Please enter address",
              
            },
           
            
           
            
            
        }
    });

</script>