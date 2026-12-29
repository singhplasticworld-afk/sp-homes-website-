<div class="modal" id="inquiryModal">
    <div class="modal-dialog">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header text-center">
          <h4 class="modal-title text-center">Inquiry</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
          <!-- <form class="inquiry-form"> -->
            <?php echo $this->Form->create('Inquiry',array('url'=>array('controller'=> 'Inquiry','action' => 'index'),'class' => 'inquiry-form Contact_form','id' => "Contact_form")) ; ?>
            <div class="row">              
              <div class="col-sm-12 col-md-12 col-lg-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Painting Name" id ="PaintingName" readonly/>
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Your Name" name="data[Inquiry][name]" />
                </div>
              </div>
              <div class="col-sm-12 col-md-12 col-lg-12">
                <div class="form-group">
                  <input type="email" class="form-control" placeholder="Your Email" name="data[Inquiry][email]" />
                </div>
              </div>
              <div class="col-sm-12 col-md-12 col-lg-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Your Phone" name="data[Inquiry][phone]" />
                </div>
              </div>
              <div class="col-sm-12 col-md-12 col-lg-12">
                <div class="form-group">
                  <textarea class="form-control" placeholder="Message" name="data[Inquiry][message]"></textarea>
                </div>
              </div>
              <div class="col-xs-12 text-center">
                <!-- <button type="submit" class="btn btn-icon inquiry-btn"><i class="icomoon-letter"></i> Send </button> -->
                <i class="icomoon-letter"></i><input type="submit" name="submit" class="btn btn-icon inquiry-btn" value="Send">
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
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

  /* jQuery.validator.addMethod("lettersonly", function(value, element) {
    return this.optional(element) || /^[a-zA-Z ]*$/i.test(value);
    },*/
     $("#Contact_form").validate({
    ignore: "", //for multiple tabs 
    errorElement: 'label', //which element
    errorClass: 'error_message_yns', //Error class Name 
highlight: function(element, errorClass, validClass) {
      //$(element).parents("div.form-group").addClass("has-error");
      //$(element).parents("div.form-group").addClass("shake animated");
    },
    unhighlight: function(element, errorClass, validClass) {
      //$(element).parents("div.form-group").removeClass("has-error");
    },
   
        rules: {    
            "data[Inquiry][name]": {
                required : true,
                //lettersonly: true,
                minlength: 2
            },
            "data[Inquiry][email]": {
                required : true,
                email:true
            },
           "data[Inquiry][phone]": {
                required : true,
                digits: true,
                minlength:10,
                maxlength:10,
            },
            "data[Inquiry][message]": {
                required : true
            },
           
         
        },
        messages: {
           
            "data[Inquiry][name]": {
                required: "Please enter name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
               
            },
            "data[Inquiry][email]": {
                required: "Please enter email",
                email:"Please enter valid email address"
                
            },
            "data[Inquiry][phone]": {
                required: "Please enter Mobile Number",
                digits: "Please enter valid phone number",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter at least {0} character"),
                
            },
            "data[Inquiry][message]": {
                required: "Please enter message",
              
            },
        }
    });

</script>