$(document).ready(function(){

       $('.only_numbers').keyup(function(e)
    {
        if (/\D/g.test(this.value))
        {
            // Filter non-digits from input value.
            this.value = this.value.replace(/\D/g, '');
        }
    });

jQuery.validator.addMethod("pan_no_validate", function(value, element) {
        return this.optional(element) || /[a-zA-z]{5}\d{4}[a-zA-Z]{1}/.test(value);
    });

    $("#career_form_id").validate({
        rules: {
            "firstname": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
             "lastname": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
               "mobile": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "position": {
                required : true,
                minlength: 2,
                maxlength: 50
            },
            "dob": {
                required : true,
                
            },
             "pan": {
                required : true,
                pan_no_validate:true,
                minlength:10,
                maxlength:10
            },
              "email": {
                required: true,
                email: true
            },
             "company_phone": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "state": {
                required : true
            },
             "city": {
                required : true,
               
            },
             "address": {
                required : true,
                minlength: 2,
                maxlength: 5000
            },
              "pincode": {
                required: true,
                digits: true,
                minlength:6,
                maxlength:6
            },
        },
        messages: {
            "firstname": {
                required: "Please enter firstname",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
             "lastname": {
                required: "Please enter lastname",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "mobile": {
                digits: "Please enter valid phone number",
                minlength: jQuery.validator.format("Please enter valid 10 digit contact number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit contact number")
            },
             "position": {
                required: "Please enter company/firm name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "dob": {
               required: "Please enter Date Of Birth"
            },
             "pan": {
                required: "Please enter company pan number",
                pan_no_validate: 'Please enter valid 10 digit company pan number'
            },
             "email": {
                required: "Please enter valid email address"
            },
             "company_phone": {
                digits: "Please enter valid phone number",
                minlength: jQuery.validator.format("Please enter valid 10 digit contact number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit contact number")
            },
               "state": {
                required: "Please Enter state"
            },
              "district": {
                required: "Please Enter District",
                
            },
            "pincode": {
                digits: "Please enter valid Pincode",
                minlength: jQuery.validator.format("Please enter valid 6 digit pincode number"),
                maxlength: jQuery.validator.format("Please enter valid 6 digit pincode number")
            },
            
            
        }
    });






});