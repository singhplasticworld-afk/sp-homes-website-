var dataString = '';

function clearForm(form_id)
{
    $(form_id+ " .form-control").each(function() {
        $(this).val('');
    });
}

var image_row = 0;

function addImage() {
    html  = '<tr id="image-row' + image_row + '">';
    html += '  <td class="text-left"><a href="" id="thumb-image' + image_row + '"data-toggle="image" class="img-thumbnail"><img src="http://app.nivida.in/boss/files/no_image.png" alt="" title="" data-placeholder="http://app.nivida.in/boss/files/no_image.png" /><input type="hidden" name="product_image[' + image_row + '][image]" value="" id="input-image' + image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="product_image[' + image_row + '][sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row' + image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';

    $('#images tbody').append(html);

    image_row++;
}

var edit_image_row = 0;

function editImage(edit_image_row) {
    html  = '<tr id="image-row' + edit_image_row + '">';
    html += '  <td class="text-left"><a href="" id="thumb-image' + edit_image_row + '"data-toggle="image" class="img-thumbnail"><img src="http://app.nivida.in/boss/files/no_image.png" alt="" title="" data-placeholder="http://app.nivida.in/boss/files/no_image.png" /><input type="hidden" name="product_image[' + edit_image_row + '][image]" value="" id="input-image' + edit_image_row + '" /></td>';
    html += '  <td class="text-right"><input type="text" name="product_image[' + edit_image_row + '][sort_order]" value="" placeholder="Sort Order" class="form-control" /></td>';
    html += '  <td class="text-left"><button type="button" onclick="$(\'#image-row' + edit_image_row  + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
    html += '</tr>';
    $('#images tbody').append(html);
    edit_image_row++;
}

function option_image(option_image_row) {
    html  = '<tr id="image-row' + option_image_row + '">';
    html += '  <td class="text-left"><a href="" id="option-thumb-image' + option_image_row + '"data-toggle="image" class="img-thumbnail"><img src="http://app.nivida.in/boss/files/no_image.png" alt="" title="" data-placeholder="http://app.nivida.in/boss/files/no_image.png" /><input type="hidden" name="data[Product][option][upload_option_image][' + option_image_row + ']" value="" id="option-input-image' + option_image_row + '" /></td>';
    html += '</tr>';

    return html;
}

function remove_img(selector_id)
{
    console.log(selector_id);
    document.getElementById(selector_id).remove();
}

function insert_data(form_data, url, redirect_url, form_id, success, form_mode)
{
    dataString = form_data;
    $.ajax({
        type: "POST",
        url: JS_SITEURL+url,
        data: dataString,
        dataType: "html",
        success: function(data) {
            if(data == 1){
                success.show().fadeOut(4000);
                if(form_mode == 'add') {
                    clearForm(form_id);
                }
                return true;
            } else {
                return false;
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: form_id, iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI(form_id);
        }
    });
    //form.submit();
    // $(form).ajaxSubmit();
}

function changed_status(element, path)
{
    var $this = element, url = path
    var mode = $($this).attr('data-mode');
    $.ajax({
        type: "POST",
        url: url,
        data: 'mode='+mode,
        dataType: "html",
        success: function(result) {
            if(result == 1){
                if(mode == 0) {
                    $($this).removeClass('green').addClass('red');
                    $($this).attr('data-mode', '1');
                    $($this).attr('data-original-title', 'Click Here To Active');
                    $($this).text('Inactive');

                } else if(mode == 1) {
                    $($this).removeClass('red').addClass('green');
                    $($this).attr('data-mode', '0');
                    $($this).attr('data-original-title', 'Click Here To Inactive');
                    $($this).text('Active');
                }
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: $($this).parent().parent().parent().parent().parent(), iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI($($this).parent().parent().parent().parent().parent());
        }
    });
}

function pay_commision(element, path)
{
    var $this = element, url = path
    var mode = $($this).attr('data-mode');
    $.ajax({
        type: "POST",
        url: url,
        data: 'mode='+mode,
        dataType: "html",
        success: function(result) {
            if(result == 1){
                if(mode == 0) {
                    $($this).removeClass('greenc').addClass('redc');
                    $($this).attr('data-mode', '1');
                    $($this).attr('data-original-title', 'Click Here To Active');
                    $($this).text('Un-Paid');

                } else if(mode == 1) {
                    $($this).removeClass('red').addClass('greenc');
                    $($this).removeAttr('onclick');
                    $($this).attr('data-mode', '0');
                    $($this).text('Paid');
                }
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: $($this).parent().parent().parent().parent().parent(), iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI($($this).parent().parent().parent().parent().parent());
        }
    });
}

function changed_cash_flow_status(element, path)
{
    var $this = element, url = path
    var mode = $($this).attr('data-mode');
    var $next = $($this).parent().next().children('button');
    $.ajax({
        type: "POST",
        url: url,
        data: 'mode='+mode,
        dataType: "html",
        success: function(result) {
            if(result == 1){
                if(mode == 0) {
                    $($this).removeClass('green').addClass('red');
                    $($this).attr('data-mode', '1');
                    $($this).attr('data-original-title', 'Click Here To Confirm');
                    $($this).text('Not Confirmed');

                    $($next).removeClass('green').addClass('red');
                    $($next).text('Not Received');

                } else if(mode == 1) {
                    $($this).removeClass('red').addClass('green').addClass('disable_link');
                    $($this).removeAttr('data-mode', '0');
                    $($this).removeAttr('data-original-title');
                    $($this).text('Confirmed');
                    $($this).removeAttr('onclick');
                    $($next).removeClass('red').addClass('green').addClass('disable_link');
                    $($next).text('Received');
                }
            }
        },
        beforeSend: function(){
            Metronic.blockUI({target: $($this).parent().parent().parent().parent().parent(), iconOnly: true});
        },
        error : function (xhr, textStatus, errorThrown) {
            //other stuff
        },
        complete : function (){
            Metronic.unblockUI($($this).parent().parent().parent().parent().parent());
        }
    });
}

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#profile_image_preview').attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
        $('#profile_image_preview').show();
    }
}

function showConfirmDlg(message, url)
{
    var returnValue = window.showModalDialog("dialog.html",message,"dialogHeight:150px;dialogWidth:200px");

    if(returnValue == 'yes') {
        window.location.href = url;
    } else {
        return false;
    }
}

function yesnodialog(button1, button2, element){
    var btns = {};
    btns[button1] = function(){
        console.log(element);
        element.parent().parent().hide();
        var menu_id = element.attr('data-id');
        $.ajax({
            type: 'post',
            url: REQUEST_URL+"Menu/RemoveMenu",
            data: 'menu_id='+menu_id,
            cache: false,
            success: function (html) {
                $("#menusort").html(html);
            }
        });
        $(this).dialog("close");
    };
    btns[button2] = function(){
        // Do nothing
        $(this).dialog("close");
    };
    $("<div></div>").dialog({
        autoOpen: true,
        title: 'Condition',
        modal:true,
        buttons:btns
    });
}
$('.delete').on('click', function(){
    yesnodialog('Yes', 'No', $(this));
});


$("#photoupload").change(function(){
    readURL(this);
});

function loadList() {
    console.log("sd");
    $.ajax({
        type: 'post',
        url: REQUEST_URL+"Menu/LoadMenu",
        data: 'getmenus=1',
        cache: false,
        success: function (html) {
            $("#menusort").html(html);
        }
    });
}

$(document).ready(function(){


    jQuery.validator.addMethod("validEmail", function(value, element)
    {
        if(value == '')
            return true;
        var temp1;
        temp1 = true;
        var ind = value.indexOf('@');
        var str2=value.substr(ind+1);
        var str3=str2.substr(0,str2.indexOf('.'));
        if(str3.lastIndexOf('-')==(str3.length-1)||(str3.indexOf('-')!=str3.lastIndexOf('-')))
            return false;
        var str1=value.substr(0,ind);
        if((str1.lastIndexOf('_')==(str1.length-1))||(str1.lastIndexOf('.')==(str1.length-1))||(str1.lastIndexOf('-')==(str1.length-1)))
            return false;
        str = /(^[a-zA-Z0-9]+[\._-]{0,1})+([a-zA-Z0-9]+[_]{0,1})*@([a-zA-Z0-9]+[-]{0,1})+(\.[a-zA-Z0-9]+)*(\.[a-zA-Z]{2,3})$/;
        temp1 = str.test(value);
        return temp1;
    }, "Please enter valid email address");

    jQuery.validator.addMethod("alphanumeric", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
    });

    jQuery.validator.addMethod("pan_no_validate", function(value, element) {
        return this.optional(element) || /[a-zA-z]{5}\d{4}[a-zA-Z]{1}/.test(value);
    });

    jQuery.validator.addMethod("gst_no_validate", function(value, element) {
        var state_code = value.substr(0, 2);
        var selected_state_code = $("#GstFormStateId").find('option:selected').val();

        var state_code_array = selected_state_code.split('_');

        if(state_code != state_code_array[1])
        {

            return false;
        }

        var company_pan_no = value.substr(2, 10);
        var selected_company_pan_no = $("#GstFormCompanyPan").val();
        selected_company_pan_no = selected_company_pan_no.toUpperCase();
        company_pan_no = company_pan_no.toUpperCase();
        if(company_pan_no != selected_company_pan_no)
        {
            return false;
        }

        var after_pan_digit = value.substr(12, 1);
        var after_pan_reg = /[a-zA-Z1-9]{1}$/;
        if(after_pan_reg.test(after_pan_digit) == false)
        {

            return false;
        }

        var fourteen_digit = value.substr(13, 1);
        fourteen_digit = fourteen_digit.toUpperCase();
        if(fourteen_digit != "Z")
        {
            return false;
        }

        var fifteen_digit = value.substr(14, 1);
        var fifteen_digit_reg = /[a-zA-Z0-9]{1}$/;
        var fifteen_result = fifteen_digit_reg.test(fifteen_digit);

        if(fifteen_result == false)
        {
            return false;
        }

        return true;

    });

    var file_types = ['application/pdf','image/png','application/vnd.openxmlformats-officedocument.wordprocessingml.document','image/jpeg','application/msword'];
    var error_message = 'Invalid File Type Or File Size';

    jQuery.validator.addMethod("uploadFileType", function (val, element) {
        if(element.files.length != 0) {
            var type = element.files[0].type;
            var file_type = jQuery.inArray(type, file_types);

            if(file_type != -1) // checks the file more than 1 MB
            {
                error_message = '';
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }, error_message);

    jQuery.validator.addMethod("uploadFileSize", function (val, element) {
        if(element.files.length != 0) {
            var size = element.files[0].size;

            if(size <= 4194304) // checks the file more than 1 MB
            {
                error_message = '';
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }, error_message);

    $(".add_address_front #login_form").validate({
        rules: {
            "data[Address][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[Address][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[Address][email]": {
                required: true,
                email: true
            },
            "data[Address][mobile]": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[Address][address_1]": {
                required : true,
                minlength: 2
            },
            "data[Address][pincode]": {
                required: true,
                digits: true,
                minlength:6,
                maxlength:6
            },
            "data[Address][country_id]": {
                required : true
            },
            "data[Address][state_id]": {
                required : true
            },
            "data[Address][city_id]": {
                required : true
            },
            "data[Address][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#AddressCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[Address][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[Address][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[Address][email]": {
                required: "Please enter valid email address"
            },
            "data[Address][mobile]": {
                required: "Please enter mobile number",
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[Address][address_1]": {
                required: "Please enter address line 1",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            },
            "data[Address][pincode]": {
                required: "Please enter pincode number",
                digits: "Please enter valid pincode number",
                minlength: jQuery.validator.format("Please enter at least {0} digit pincode")
            },
            "data[Address][country_id]": {
                required: "Please select country"
            },
            "data[Address][state_id]": {
                required: "Please select state"
            },
            "data[Address][city_id]": {
                required: "Please select city"
            },
            "data[Address][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".register_form_wrapper #login_form").validate({
        rules: {
            "data[User][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[User][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[User][email_id]": {
                required: true,
                email: true
            },
            "data[User][role_id]": {
                required: true,
            },
            "data[User][phone_no]": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[User][password]": {
                required : true,
                minlength: 6,
                maxlength: 20
            }

        },
        messages: {
            "data[User][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][email_id]": {
                required: "Please enter valid email address",
            },
            "data[User][phone_no]": {
                required: "Please enter mobile number",
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[User][password]": {
                required: "Please enter password",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            },
            "data[User][role_id]": {
                required: "Please select user type"
            }
        }
    });


    $(".edit_profile").validate({
        rules: {
            "data[User][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[User][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[User][email_id]": {
                required: true,
                email: true
            },
            "data[User][phone_no]": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
        },
        messages: {
            "data[User][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][email_id]": {
                required: "Please enter valid email address",
            },
            "data[User][phone_no]": {
                required: "Please enter mobile number",
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            }
        }
    });


    $(".contact_form_wrapper #login_form").validate({
        rules: {
            "data[CorporateOffice][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[CorporateOffice][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[CorporateOffice][email]": {
                required: true,
                email: true
            },
            "data[CorporateOffice][contact_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[CorporateOffice][message]": {
                required : true,
                minlength: 10,
                maxlength: 500
            }
        },
        messages: {
            "data[CorporateOffice][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[CorporateOffice][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[CorporateOffice][email]": {
                required: "Please enter valid email address",
            },
            "data[CorporateOffice][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[CorporateOffice][message]": {
                required: "Please enter message",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".product_enquiry_wrapper #login_form").validate({
        rules: {
            "data[ProductEnquiry][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[ProductEnquiry][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[ProductEnquiry][email]": {
                required: true,
                email: true
            },
            "data[ProductEnquiry][contact_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[ProductEnquiry][product]": {
                required : true
            },
            "data[ProductEnquiry][comment]": {
                required : true,
                minlength: 10,
                maxlength: 500
            },
            "data[ProductEnquiry][state_id]": {
                required : true
            },
            "data[ProductEnquiry][city_id]": {
                required : true
            },
            "data[ProductEnquiry][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#ProductEnquiryCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[ProductEnquiry][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[ProductEnquiry][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[ProductEnquiry][email]": {
                required: "Please enter valid email address",
            },
            "data[ProductEnquiry][product]": {
                required: "Please enter product name",
            },
            "data[ProductEnquiry][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[ProductEnquiry][comment]": {
                required: "Please enter your query",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[ProductEnquiry][state_id]": {
                required: "Please select state"
            },
            "data[ProductEnquiry][city_id]": {
                required: "Please select city"
            },
            "data[ProductEnquiry][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".business_enquiry_wrapper #login_form").validate({
        rules: {
            "data[BusinessEnquiry][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[BusinessEnquiry][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[BusinessEnquiry][email]": {
                required: true,
                email: true
            },
            "data[BusinessEnquiry][contact_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[BusinessEnquiry][company_name]": {
                required : true
            },
            "data[BusinessEnquiry][enquiry]": {
                required : true,
                minlength: 10,
                maxlength: 500
            },
            "data[BusinessEnquiry][state_id]": {
                required : true
            },
            "data[BusinessEnquiry][city_id]": {
                required : true
            },
            "data[BusinessEnquiry][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#BusinessEnquiryCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[BusinessEnquiry][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[BusinessEnquiry][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[BusinessEnquiry][email]": {
                required: "Please enter valid email address",
            },
            "data[BusinessEnquiry][company_name]": {
                required: "Please enter company name",
            },
            "data[BusinessEnquiry][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[BusinessEnquiry][enquiry]": {
                required: "Please enter your enquiry details",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[BusinessEnquiry][state_id]": {
                required: "Please select state"
            },
            "data[BusinessEnquiry][city_id]": {
                required: "Please select city"
            },
            "data[BusinessEnquiry][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".product_registration_wrapper #login_form").validate({
        rules: {
            "data[ProductRegistration][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[ProductRegistration][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[ProductRegistration][email]": {
                required: true,
                email: true
            },
            "data[ProductRegistration][contact_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[ProductRegistration][product]": {
                required : true
            },
            "data[ProductRegistration][state_id]": {
                required : true
            },
            "data[ProductRegistration][city_id]": {
                required : true
            },
            "data[ProductRegistration][purchase_date]": {
                required : true
            },
            "data[ProductRegistration][upload_document]": {
                required : true,
                uploadFileSize:true,
                uploadFileType:true
            },
            "data[ProductRegistration][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#ProductRegistrationCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[ProductRegistration][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[ProductRegistration][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[ProductRegistration][email]": {
                required: "Please enter valid email address",
            },
            "data[ProductRegistration][product]": {
                required: "Please enter product name",
            },
            "data[ProductRegistration][purchase_date]": {
                required: "Please enter product purchase date",
                date: "Please enter valid product purchase date"
            },
            "data[ProductRegistration][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[ProductRegistration][state_id]": {
                required: "Please select state"
            },
            "data[ProductRegistration][city_id]": {
                required: "Please select city"
            },
            "data[ProductRegistration][upload_document]": {
                required: "Please upload invoice copy",
                uploadFileSize: 'Max File Size Allowed is 4 MB',
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'

            },
            "data[ProductRegistration][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".become_seller #login_form").validate({
        rules: {
            "data[User][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[User][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[User][email]": {
                required: true,
                email: true
            },
            "data[User][contact_no]": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[User][alternate_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[User][firm_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 50
            },
            "data[User][role_id]": {
                required : true
            },
            "data[User][state_id]": {
                required : true
            },
            "data[User][city_id]": {
                required : true
            },
            "data[User][contact_person]": {
                required : true
            },
            "data[User][address_1]": {
                required : true
            },
            "data[User][address_2]": {
                required : true
            },
            "data[User][pincode]": {
                required : true,
                digits: true,
                minlength:6,
                maxlength:6
            },
            "data[User][pan_no]": {
                required : false,
                minlength:10,
                maxlength:10
            },
            "data[User][service_tax_no]": {
                required : false
            },
            "data[User][vat_tin_no]": {
                required : false
            },
            "data[User][upload_pan]": {
                required : true,
                //uploadFileSize:true,
                uploadFileType:true
            },
            "data[User][upload_service_tax]": {
                required : true,
                //uploadFileSize:true,
                uploadFileType:true
            },
            "data[User][upload_vat_tin]": {
                required : false,
                //uploadFileSize:true,
                uploadFileType:true
            },
            "data[User][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#UserCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[User][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][firm_name]": {
                required: "Please enter firm name",
                alphanumeric: "Please enter valid firm name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[User][email]": {
                required: "Please enter valid email address",
            },
            "data[User][product]": {
                required: "Please enter product name",
            },
            "data[User][purchase_date]": {
                required: "Please enter product purchase date",
                date: "Please enter valid product purchase date"
            },
            "data[User][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[User][state_id]": {
                required: "Please select state"
            },
            "data[User][city_id]": {
                required: "Please select city"
            },
            "data[User][upload_pan]": {
                required: "Please upload PAN No. document",
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[User][upload_service_tax]": {
                required: "Please upload Service Tax No. document",
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[User][upload_vat_tin]": {
                required: "Please upload Vat Tin No. document",
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[User][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".gst_information #login_form").validate({
        rules: {
            "data[Vendor][tax_payer]": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
             "data[Vendor][bankname]": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
             "data[Vendor][bank_holder_name]": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
             "data[Vendor][ifsccode]": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
             "data[Vendor][bankbranch]": {
                required : true,
                minlength: 2,
                maxlength: 20
            },
            "data[Vendor][tax_payer_legal_name]": {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            "data[Vendor][email_id]": {
                required: true,
                email: true
            },
            "data[Vendor][contact_no]": {
                required: true,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[Vendor][address1]": {
                required : true
            },
            "data[Vendor][address2]": {
                required : true
            }            ,
            "data[Vendor][address3]": {
                required : true
            },
            "data[Vendor][area_id]": {
                required : false
            },
            "data[Vendor][city_id]": {
                required : true
            },
            "data[Vendor][state_id]": {
                required : true
            },
            "data[Vendor][pincode]": {
                required : true,
                digits: true,
                minlength:6,
                maxlength:6
            },
            "data[Vendor][company_pan]": {
                required : true,
                pan_no_validate:true,
                minlength:10,
                maxlength:10
            },
            "data[Vendor][gstin_uin]": {
                required : true,
                gst_no_validate:true,
            },
            "data[Vendor][arn_num]": {
                required : false,
                alphanumeric:true,
                minlength:15,
                maxlength:15
            },
            "data[Vendor][gst_type]": {
                required : true
            },
            "data[Vendor][gst_date_of_issue]": {
                required : true
            },
            "data[Vendor][type_of_business]": {
                required : true
            },
            "data[Vendor][type_of_supply]": {
                required : true
            },
            "data[Vendor][upload_gst_certificate]": {
                required : false,
                uploadFileType:true
            },
            "data[Vendor][upload_arn_certificate]": {
                required : false,
                //uploadFileSize:true,
                uploadFileType:true
            }
        },
        messages: {
            "data[Vendor][tax_payer]": {
                required: "Please enter Tax Payer",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
             "data[Vendor][bankname]": {
                required: "Please enter Bank Name",
                alphanumeric: "Please enter valid Bank Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
             "data[Vendor][bank_holder_name]": {
                required: "Please enter Account Holder Name",
                alphanumeric: "Please enter valid Account Holder Name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
             "data[Vendor][ifsccode]": {
                required: "Please enter IFSC CODE",
                alphanumeric: "Please enter valid IFSC CODE",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
             "data[Vendor][bankbranch]": {
                required: "Please enter Bank Branch",
                alphanumeric: "Please enter valid Bank Branch",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[Vendor][tax_payer_legal_name]": {
                required: "Please enter Tax Payer Legal Name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[Vendor][email_id]": {
                required: "Please enter valid email address"
            },
            "data[Vendor][company_pan]": {
                required: "Please enter Company Pan number",
                pan_no_validate: 'Please enter valid 10 Digit Company Pan number'
            },
            "data[Vendor][gstin_uin]": {
                required: "Please enter GSTIN/UIN number",
                gst_no_validate: 'Please enter valid GSTIN/UIN number'
            },
            "data[Vendor][arn_num]": {
                alphanumeric: 'Please enter valid 15 Digit ARN number'
            },
            "data[Vendor][contact_no]": {
                digits: "Please enter valid contact number",
                minlength: jQuery.validator.format("Please enter valid 10 digit contact number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit contact number")
            },
            "data[Vendor][state_id]": {
                required: "Please select state"
            },
            "data[Vendor][city_id]": {
                required: "Please enter city name"
            },
            "data[Vendor][upload_gst_certificate]": {
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[Vendor][upload_arn_certificate]": {
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            }
        }
    });

    $(".customer_complaint_wrapper #login_form").validate({
        rules: {
            "data[CustomerComplaint][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[CustomerComplaint][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[CustomerComplaint][email]": {
                required: true,
                email: true
            },
            "data[CustomerComplaint][contact_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[CustomerComplaint][product]": {
                required : true
            },
            "data[CustomerComplaint][state_id]": {
                required : true
            },
            "data[CustomerComplaint][city_id]": {
                required : true
            },
            "data[CustomerComplaint][purchase_date]": {
                required : true
            },
            "data[CustomerComplaint][upload_image]": {
                required : false,
                uploadFileSize:true,
                uploadFileType:true
            },
            "data[CustomerComplaint][upload_invoice]": {
                required : false,
                uploadFileSize:true,
                uploadFileType:true
            },
            "data[CustomerComplaint][reason]": {
                required : true,
                minlength: 10,
                maxlength: 500
            },
            "data[CustomerComplaint][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#CustomerComplaintCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[CustomerComplaint][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[CustomerComplaint][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[CustomerComplaint][email]": {
                required: "Please enter valid email address"
            },
            "data[Career][product]": {
                required: "Please enter product name"
            },
            "data[CustomerComplaint][purchase_date]": {
                required: "Please enter product purchase date",
                date: "Please enter valid product purchase date"
            },
            "data[CustomerComplaint][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[CustomerComplaint][state_id]": {
                required: "Please select state"
            },
            "data[CustomerComplaint][city_id]": {
                required: "Please select city"
            },
            "data[CustomerComplaint][upload_image]": {
                uploadFileSize: 'Max File Size Allowed is 4 MB',
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[CustomerComplaint][upload_invoice]": {
                uploadFileSize: 'Max File Size Allowed is 4 MB',
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[CustomerComplaint][reason]": {
                required: "Please enter your reason for complaint",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[CustomerComplaint][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".career_wrapper #login_form").validate({
        rules: {
            "data[Career][first_name]": {
                required : true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[Career][last_name]": {
                required: true,
                alphanumeric : true,
                minlength: 2,
                maxlength: 20
            },
            "data[Career][email]": {
                required: true,
                email: true
            },
            "data[Career][contact_no]": {
                required: false,
                digits: true,
                minlength:10,
                maxlength:10
            },
            "data[Career][state_id]": {
                required : true
            },
            "data[Career][city_id]": {
                required : true
            },
            "data[Career][upload_document]": {
                required : true,
                uploadFileSize:true,
                uploadFileType:true
            },
            "data[Career][vacancy_id]": {
                required : true,
            },
            "data[Career][other_city]": {
                required:{
                    depends: function(element) {
                        var other_city_id = $("#CareerCityId").find('option:selected').val();
                        if(other_city_id == -1)
                        {
                            return true;
                        } else {
                            return false;
                        }
                    }
                },
                minlength: 2,
                maxlength: 20
            }
        },
        messages: {
            "data[Career][first_name]": {
                required: "Please enter first name",
                alphanumeric: "Please enter valid first name",
                minlength: jQuery.validator.format("Please enter at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[Career][last_name]": {
                required: "Please enter last name",
                alphanumeric: "Please enter valid last name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            },
            "data[Career][email]": {
                required: "Please enter valid email address",
            },
            "data[Career][vacancy_id]": {
                required: "Please select job function",
            },
            "data[Career][contact_no]": {
                digits: "Please enter valid mobile number",
                minlength: jQuery.validator.format("Please enter valid 10 digit mobile number"),
                maxlength: jQuery.validator.format("Please enter valid 10 digit mobile number")
            },
            "data[Career][state_id]": {
                required: "Please select state"
            },
            "data[Career][city_id]": {
                required: "Please select city"
            },
            "data[Career][upload_document]": {
                required: "Please upload your resume",
                uploadFileSize: 'Max File Size Allowed is 4 MB',
                uploadFileType: 'Invalid File Type only Allowed File are (doc, jpg, png, pdf, docx)'
            },
            "data[Career][other_city]": {
                required: "Please enter other city name",
                minlength: jQuery.validator.format("Please enter  at least {0} character"),
                maxlength: jQuery.validator.format("Please enter less than {0} character")
            }
        }
    });

    $(".login_form_wrapper #login_form").validate({
        rules: {
            "data[User][user_name]": {
                required : true,
                minlength: 2
            },
            "data[User][password]": {
                required: true
            }
        },
        messages: {
            "data[User][user_name]": {
                required: "Please enter Email-ID or Mobile number",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            },
            "data[User][password]": {
                required: "Please enter password"
            }
        }
    });


    $(".change_pwd").validate({
        rules: {
            "data[User][old_password]": {
                required : true,
                minlength: 6
            },
            "data[User][password]": {
                required: true,
                minlength: 6
            },
            "data[User][confirm_password]": {
                required: true,
                equalTo: "#UserPassword",
                minlength: 6
            }
        },
        messages: {
            "data[User][old_password]": {
                required: "Please enter old password",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            },
            "data[User][password]": {
                required: "Please enter new password",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            },
            "data[User][confirm_password]": {
                required: "Please entere new password again",
                equalTo: "Both password Must be match!",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            }
        }
    });


    $(".reset-pwd").validate({
        rules: {
            "data[User][password]": {
                required : true,
                minlength: 6
            },
            "data[User][confirm_password]": {
                required: true,
                equalTo: "#UserPassword",
                minlength: 6
            }
        },
        messages: {
            "data[User][password]": {
                required: "Please enter new password",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            },
            "data[User][confirm_password]": {
                required: "Please enter new password again",
                equalTo: "Both password Must be match!",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            }
        }
    });

    $(".forget-pwd").validate({
        rules: {
            "data[User][email_id]": {
                required: true,
                email: true
            }
        },
        messages: {
            "data[User][email_id]": {
                required: "Please enter email address",
                email: "Please enter valid email address"
            }
        }
    });

    $(".order_enquiry").validate({
        rules: {
            "data[Order][enquiry]": {
                required : true,
                minlength: 10
            }
        },
        messages: {
            "data[Order][enquiry]": {
                required: "Please enter your query",
                minlength: jQuery.validator.format("Please enter at least {0} character")
            }
        }
    });

    $('.check_default_address').on('click', function(event) {
        event.preventDefault();
        var address_id = $(this).val();
        if(address_id != '')
        {
            $.ajax({
                type: "POST",
                url: REQUEST_URL+"Address/SetDefaultAddress",
                dataType: 'json',
                data:  {data : address_id},
                cache: false,
                beforeSend: function(){
                    Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
                },
                success: function (json) {
                    $("body").scrollTop(300);
                    if (json == 1) {
                        window.location.reload();
                    } else {
                        window.location.reload();
                    }
                },
                complete : function (){
                    Metronic.unblockUI($('body'));
                },
                error : function (xhr, textStatus, errorThrown) {
                    alert('Something went wrong please try again!');
                    //   window.location.reload();
                }
            });
        }
    });

    $('#apply_coupon_code').on('click', function(event) {
        event.preventDefault();
        var coupon_code = $('#promo_input').val();
        if(coupon_code != '')
        {
            $.ajax({
                type: "POST",
                url: REQUEST_URL+"Coupon/Check_Promo_Code",
                dataType: 'json',
                data:  {coupon_code : coupon_code},
                cache: false,
                beforeSend: function(){
                    Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
                },
                success: function (json) {
                    $("body").scrollTop(300);
                    if (json['status'] == true) {
                        window.location.reload();
                    } else {
                        window.location.reload();
                    }
                },
                complete : function (){
                    Metronic.unblockUI($('body'));
                },
                error : function (xhr, textStatus, errorThrown) {
                    //  alert('Something went wrong please try again!');
                    //   window.location.reload();
                }
            });
        }
    });

    $(".city_drop_down").on("change", function(event){
        var other_city_id = $(this).find('option:selected').val();
        if(other_city_id == -1)
        {
            $(".other_city_input").show();
        } else {
            $(".other_city_input").hide();
        }
    });

    $('.increase_qty').on('click', function() {
        var product_id = $(this).parent().attr('id').split('_').pop();
        var qty = $("#prodqty_"+product_id).val();
        var mrp = $("#prod_unit_mrp_price_"+product_id).val();
        var sp = $("#prod_unit_sp_price_"+product_id).val();
        if(qty > 0)
        {
            qty++;
            $("#prodqty_"+product_id).val(qty);
            $("#mrp_cost_"+product_id).text(mrp * qty);
            $("#save_cost_"+product_id).text((mrp - sp) * qty);
            $("#sp_cost_"+product_id).text(sp * qty);
        } else {
            $("#prodqty_"+product_id).val(1);
        }
        $("#total_"+product_id).val(sp * qty);
    });

    $('.decrease_qty').on('click', function() {
        var product_id = $(this).parent().attr('id').split('_').pop();
        var qty = $("#prodqty_"+product_id).val();
        var mrp = $("#prod_unit_mrp_price_"+product_id).val();
        var sp = $("#prod_unit_sp_price_"+product_id).val();
        if(qty > 1)
        {
            qty--;
            $("#prodqty_"+product_id).val(qty);
            $("#mrp_cost_"+product_id).text(mrp * qty);
            $("#save_cost_"+product_id).text((mrp - sp) * qty);
            $("#sp_cost_"+product_id).text(sp * qty);
        } else {
            $("#prodqty_"+product_id).val(1);
        }
        $("#total_"+product_id).val(sp * qty);
    });


    $('.only_qty').keyup(function(e)
    {
        if (/\D/g.test(this.value))
        {
            // Filter non-digits from input value.
            this.value = this.value.replace(/\D/g, '');
        } else {
            if(this.value > 0) {
                var product_id = $(this).attr('id').split('_').pop();
                var qty = $("#prodqty_"+product_id).val();
                var mrp = $("#prod_unit_mrp_price_"+product_id).val();
                var sp = $("#prod_unit_sp_price_"+product_id).val();
                $("#prodqty_"+product_id).val(qty);
                $("#mrp_cost_"+product_id).text(mrp * qty);
                $("#save_cost_"+product_id).text((mrp - sp) * qty);
                $("#sp_cost_"+product_id).text(sp * qty);
            } else {
                var product_id = $(this).attr('id').split('_').pop();
                var qty = 1;
                var mrp = $("#prod_unit_mrp_price_"+product_id).val();
                var sp = $("#prod_unit_sp_price_"+product_id).val();
                $("#prodqty_"+product_id).val(qty);
                $("#mrp_cost_"+product_id).text(mrp * qty);
                $("#save_cost_"+product_id).text((mrp - sp) * qty);
                $("#sp_cost_"+product_id).text(sp * qty);
            }
            $("#total_"+product_id).val(sp * qty);
        }
    });

    // Reset Function For All Elements
    $("button[type='reset']").on("click", function(event){
        event.preventDefault();
        var myForm = $(this).closest('form').get(0);
        myForm.reset();
        $("select", myForm).each(
            function () {
                $(this).select2('val',$(this).find('option:selected').val())
            }
        );
    });

    // content_link
    $("#MenuType").on("change", function(event){
        var option_type =  $(this).find('option:selected').val();
        if(option_type == 0)
        {
            $(".content_link").show();
            $(".external_link").hide();
            $(".external_target").hide();
        } else if(option_type == 1) {
            $(".external_link").show();
            $(".content_link").hide();
            $(".external_target").show();
        } else {
            $(".external_link").hide();
            $(".content_link").hide();
            $(".external_target").hide();
        }
    });

    $("button[name='domenu']").click(function () {
        $(".wojo.form").addClass("loading");
        var str = $('#wojo_form').serialize();
        $.ajax({
            type: "post",
            url: REQUEST_URL+"Menu/SortMenu",
            dataType: 'json',
            data: str,
            cache: false,
            success: function (json) {
                if (json.type == "success") {
                    $(".wojo.form").removeClass("loading");
                    $("#msgholder").html(json.message);
                    loadList();
                } else {
                    $(".wojo.form").removeClass("loading");
                    $("#msgholder").html(json.message);
                }
            }
        });
    });

    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(".add_to_wishlist").click(function () {
        var product_id = $(this).attr("id").split('_').pop();
        $.ajax({
            type: "post",
            url: REQUEST_URL+"Product/Wishlist",
            dataType: 'json',
            data: 'product_id='+product_id,
            cache: false,
            success: function (json) {
                if (json.status) {
                    $("#general_notification .alert").show();
                    $('body').scrollTop(100);
                    window.location.reload();
                } else {
                    window.location.reload();
                }
            },
            beforeSend: function(){
                Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
            },
            complete : function (){
                Metronic.unblockUI($('body'));

            },
            error : function (xhr, textStatus, errorThrown) {
                alert(xhr.responseText);
                window.location.reload();
            }
        });
    });

    $('.only_numbers').keyup(function(e)
    {
        if (/\D/g.test(this.value))
        {
            // Filter non-digits from input value.
            this.value = this.value.replace(/\D/g, '');
        }
    });

    $(".float_numbers").keyup(function() {
        var $this = $(this);
        $this.val($this.val().replace(/[^\d.]/g, ''));
    });

    $('.delete_btn').attr('disabled', 'disabled');

    $('.checkboxes').change(function () {
        var sList = false;
        var set = ".dataTable .checkboxes";
        var checked = $(this).is(":checked");
        $(set).each(function () {
            if(this.checked) {
                sList = true;
            }
        });

        if (checked) {
            $(this).attr("checked", true);
            $('.delete_btn').removeAttr('disabled');
        } else {
            $(this).attr("checked", false);
            if(sList == false) {
                $('.delete_btn').attr('disabled', 'disabled');
            }
        }
        $.uniform.update(set);
    });

    $(function() {
        $(".multiselect").multiselect();
    });

    $.fn.multiselect = function() {
        $(this).each(function() {
            var checkboxes = $(this).find(".select_fees");
            checkboxes.each(function() {
                var checkbox = $(this);
                // Highlight pre-selected checkboxes
                if (checkbox.prop("checked"))
                    checkbox.parent().addClass("multiselect-on");

                // Highlight checkboxes that the user selects
                checkbox.click(function() {
                    if (checkbox.prop("checked"))
                        checkbox.parent().addClass("multiselect-on");
                    else
                        checkbox.parent().removeClass("multiselect-on");
                });
            });
        });
    };

    $('#general_table .group-checkable').change(function () {
        var set = $(this).attr("data-set");
        var checked = $(this).is(":checked");
        $(set).each(function () {
            if (checked) {
                $(this).attr("checked", true);
                $('.delete_btn').removeAttr('disabled');
                // $(this).parents('tr').addClass("active");
            } else {
                $(this).attr("checked", false);
                $('.delete_btn').attr('disabled', 'disabled');
                // $(this).parents('tr').removeClass("active");
            }
        });
        $.uniform.update(set);
    });


    $('.status_changed').on('change', function() {
        var this_obj = $(this);
        var status_val = this_obj.val();
        var model = this_obj.attr('data-model');
        var current_id = this_obj.attr('data-id');

        $.ajax({
            type: "POST",
            url: REQUEST_URL+'Department/changed_status/'+current_id,
            data: 'model='+model+'&status='+status_val,
            dataType: "html",
            beforeSend: function(){
                Metronic.blockUI({target: $(this_obj).parents('.form-horizontal'), iconOnly: false});
            },
            success: function(result) {
                if(result == 1) {
                    window.location.reload();
                }
            },
            complete : function (){

                Metronic.unblockUI($(this_obj).parents('.form-horizontal'));
            },
            error : function (xhr, textStatus, errorThrown) {
                //other stuff
            }

        });
    });

    $('.approve_status_changed').on('change', function() {
        var this_obj = $(this);
        var status_val = this_obj.val();
        var model = this_obj.attr('data-model');
        var current_id = this_obj.attr('data-id');

        $.ajax({
            type: "POST",
            url: REQUEST_URL+'Department/changed_approve_status/'+current_id,
            data: 'model='+model+'&status='+status_val,
            dataType: "html",
            beforeSend: function(){
                Metronic.blockUI({target: $(this_obj).parents('.form-horizontal'), iconOnly: false});
            },
            success: function(result) {
                if(result == 1) {
                    window.location.reload();
                }
            },
            complete : function (){

                Metronic.unblockUI($(this_obj).parents('.form-horizontal'));
            },
            error : function (xhr, textStatus, errorThrown) {
                //other stuff
            }

        });
    });



    window.setTimeout(function() {
        $('.alert').hide('slow');
    }, 3000);


    $('.add_new_feature').on('click', function() {

        var feature_block = $('.hidefeaturesection').html();

        $(this).before(feature_block);

    });

    $('body').on('click', 'a.delete_feature_section', function() {
        $(this).parent().parent().remove();
    });

    $('.add_new_standard_specification').on('click', function() {

        var standard_specification_block = $('.hidestandardspecification').html();

        $(this).before(standard_specification_block);

    });

    $('body').on('click', 'a.delete_standard_specification', function() {
        $(this).parent().parent().remove();
    });

    $('.add_new_technical_specification').on('click', function() {

        var technical_specification_block = $('.hidetechnicalspecification').html();

        $(this).before(technical_specification_block);

    });

    $('body').on('click', 'a.delete_technical_specification', function() {
        $(this).parent().parent().remove();
    });

    var add_new_opt = 0;
    $('.add_new_option').on('click', function() {
        var option_block = $('.hideoption').html();
        $(this).before(option_block);
        var img_html = option_image(add_new_opt);
        $(this).prev().attr("id", "opt_block_"+add_new_opt);
        $("#opt_block_"+add_new_opt).find('.my_group').attr("id", "opt_img_"+add_new_opt);
        $("#opt_img_"+add_new_opt).html(img_html);
        add_new_opt++;
    });

    var add_new_opt_edit = 0;
    var second_click = 0;
    $('.add_new_option_edit').on('click', function() {
        // console.log(add_new_opt_edit);
        if(second_click == 0) {
            add_new_opt_edit = $('.add_option_block').attr("id");
            second_click++;
        }
        var option_block = $('.hideoption').html();
        $(this).before(option_block);
        var img_html = option_image(add_new_opt_edit);
        $(this).prev().attr("id", "opt_block_"+add_new_opt_edit);
        $("#opt_block_"+add_new_opt_edit).find('.my_group').attr("id", "opt_img_"+add_new_opt_edit);
        $("#opt_img_"+add_new_opt_edit).html(img_html);
        add_new_opt_edit++;
    });

    $('body').on('click', 'a.delete_option', function() {
        $(this).parent().parent().parent().parent().remove();
        // add_new_opt_edit--;
        //  add_new_opt--;
    });

    $('.add_new_image').on('click', function() {

        var image_block = $('.hideimage').html();

        $(this).before(image_block);

    });

    $('body').on('click', 'a.delete_image', function() {
        $(this).parent().parent().remove();
    });

    $('.gst_date').datepicker({
        dateFormat: "dd/mm/yy",
        changeMonth: true,
        changeYear: true,
        ignoreReadonly: true,
        maxDate: 'now'
    });





    $(".start_date").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).on('changeDate', function (selected) {
        var startDate = new Date(selected.date.valueOf());
        $('.end_date').datepicker('setStartDate', startDate);

    }).on('clearDate', function (selected) {
        $('.end_date').datepicker('setStartDate', null);

    });

    $(".end_date").datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true
    }).on('changeDate', function (selected) {
        var endDate = new Date(selected.date.valueOf());
        $('.start_date').datepicker('setEndDate', endDate);

    }).on('clearDate', function (selected) {
        $('.start_date').datepicker('setEndDate', null);

    });

    $("#OfferOfferType").change(function () {
        var offerTypeId = this.value;

        if(offerTypeId == 1)
        {
            $('.fixedsection').hide();
            $('.discountsection').hide();

            $('.productsection').show();
        }
        else if(offerTypeId == 2)
        {
            $('.productsection').hide();
            $('.discountsection').hide();

            $('.fixedsection').show();
        }
        else if(offerTypeId == 3)
        {
            $('.productsection').hide();
            $('.fixedsection').hide();

            $('.discountsection').show();
        }

    });


    $('button[data-event=\'showImageDialog\']').attr('data-toggle', 'image').removeAttr('data-event');

    $(document).delegate('button[data-toggle=\'image\']', 'click', function() {
        $('#modal-image').remove();

        $(this).parents('.note-editor').find('.note-editable').focus();

        $.ajax({
            url: JS_SITEURL+'FileManager/?index',
            dataType: 'html',
            beforeSend: function() {
                $('#button-image i').replaceWith('<i class="fa fa-circle-o-notch fa-spin"></i>');
                $('#button-image').prop('disabled', true);
            },
            complete: function() {
                $('#button-image i').replaceWith('<i class="fa fa-upload"></i>');
                $('#button-image').prop('disabled', false);
            },
            success: function(html) {
                $('body').append('<div id="modal-image" class="modal">' + html + '</div>');

                $('#modal-image').modal('show');
            }
        });
    });

    // Image Manager
    $(document).delegate('a[data-toggle=\'image\']', 'click', function(e) {
        e.preventDefault();

        var element = this;

        $(element).popover({
            html: true,
            placement: 'right',
            trigger: 'manual',
            content: function() {
                return '<button type="button" id="button-image" class="btn btn-primary"><i class="fa fa-pencil"></i></button> <button type="button" id="button-clear" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>';
            }
        });

        $(element).popover('toggle');

        $('#button-image').on('click', function() {
            $('#modal-image').remove();

            $.ajax({
                url: JS_SITEURL+'FileManager/?index' + '&target=' + $(element).parent().find('input').attr('id') + '&thumb=' + $(element).attr('id'),
                dataType: 'html',
                beforeSend: function() {
                    $('#button-image i').replaceWith('<i class="fa fa-circle-o-notch fa-spin"></i>');
                    $('#button-image').prop('disabled', true);
                },
                complete: function() {
                    $('#button-image i').replaceWith('<i class="fa fa-upload"></i>');
                    $('#button-image').prop('disabled', false);
                },
                success: function(html) {
                    $('body').append('<div id="modal-image" class="modal">' + html + '</div>');

                    $('#modal-image').modal('show');
                }
            });

            $(element).popover('hide');
        });

        $('#button-clear').on('click', function() {
            $(element).find('img').attr('src', $(element).find('img').attr('data-placeholder'));

            $(element).parent().find('input').attr('value', '');

            $(element).popover('hide');
        });
    });



    $(document).delegate('a[class=\'photo_gallery\']', 'click', function(e) {
        e.preventDefault();
    });

    $('#ProductEnquiryProduct').autocomplete({
        'source': function(request, response) {
            $.ajax({
                url: REQUEST_URL+'admin/Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
                dataType: 'json',
                success: function(json) {

                    response($.map(json, function(item) {
                        return {
                            value: item['name'],
                            label: item['name']
                        }
                    }));
                }
            });
        },
        'select': function(item) {
            $('#ProductEnquiryProduct').val(item['label']);
            $('#ProductEnquiryProductName').val(item['value']);
        }
    });

    $('#ProductRegistrationProduct').autocomplete({
        'source': function(request, response) {
            $.ajax({
                url: REQUEST_URL+'admin/Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
                dataType: 'json',
                success: function(json) {

                    response($.map(json, function(item) {
                        return {
                            value: item['name'],
                            label: item['name']
                        }
                    }));
                }
            });
        },
        'select': function(item) {
            $('#ProductRegistrationProduct').val(item['label']);
            $('#ProductRegistrationProductName').val(item['value']);
        }
    });

    $('#CustomerComplaintProduct').autocomplete({
        'source': function(request, response) {
            $.ajax({
                url: REQUEST_URL+'admin/Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
                dataType: 'json',
                success: function(json) {

                    response($.map(json, function(item) {
                        return {
                            value: item['name'],
                            label: item['name']
                        }
                    }));
                }
            });
        },
        'select': function(item) {
            $('#CustomerComplaintProduct').val(item['label']);
            $('#CustomerComplaintProductName').val(item['value']);
        }
    });


    $(".product_opt_select").on("change", function(event){
        var option_id = $(this).attr('id').split('_').pop();
        var option_value =  $(this).find('option:selected').val();
        var pro_code =  $(this).find('option:selected').attr('data-pcode');
        var product_id =  $(this).find('option:selected').attr('data-id');
        var mrp =  $(this).find('option:selected').attr('data-mrp');
        var sp =  $(this).find('option:selected').attr('data-sp');
        var qty = 1;
        var different_product = false;
        $('select[class="product_opt_select"]').each(function(index,item){
            var option_id = $(item).attr('id').split('_').pop();
            var pro_original = $("#optselect_"+option_id).find('option:selected').attr('data-pcode');

            if(pro_original != '')
            {
                mrp = $("#optselect_"+option_id).find('option:selected').attr('data-mrp');
                sp = $("#optselect_"+option_id).find('option:selected').attr('data-sp');
                $("#prod_unit_mrp_price_"+product_id).val(mrp);
                $("#prod_unit_sp_price_"+product_id).val(sp);
                different_product = true;
            }
            if(different_product != true) {
                $("#prod_unit_mrp_price_"+product_id).val(mrp);
                $("#prod_unit_sp_price_"+product_id).val(sp);
            }

            if(pro_original != REQUEST_QUERY) {
                if(pro_original != '') {
                    window.location.href = REQUEST_URL + 'product/'+ REQUEST_PARAMETER + '?product_code='+pro_original;
                } else {
                    window.location.href = REQUEST_URL + 'product/'+ REQUEST_PARAMETER;
                }
            }
        });

        $("#optselect_"+option_id).removeAttr('style');
        if(mrp != '') {
            qty = $("#prodqty_"+product_id).val();
            var total_mrp_price = ((qty * 1) * (mrp * 1));
            var total_selling_price = ((qty * 1) * (sp * 1));
            $("#total_"+product_id).val(total_selling_price);
            $("#mrp_cost_"+product_id).text(total_mrp_price);
            $("#sp_cost_"+product_id).text(total_selling_price);
            $("#unit_cost_"+product_id).text(sp);

        }

    });

    $('.Add_to_cart').on('click', function(event) {
        event.preventDefault();
        var product_id =  $(this).attr('id').split('_').pop();
        var product_option = [];
        var validate = true;
        var validate_item = {};
        var list_item = {};
        var different_product = false;
        var different_image = false;
        var pro_Option_id = '';
        var pro_Option_name = '';
        var pro_Option_value_id = '';
        var pro_Option_value_name = '';
        $('select[class="product_opt_select"]').each(function(index,item){

            var option_id = $(item).attr('id').split('_').pop();
            var option_value = $("#optselect_"+option_id).find('option:selected').val();
            var p_id = $("#optselect_"+option_id).find('option:selected').attr('data-child-id');
            var pro_cat_id = $("#optselect_"+option_id).attr('data-cat');
            var pro_label = $("#optselect_"+option_id).attr('data-label');
            var pro_name = $("#optselect_"+option_id).attr('data-name');
            var pro_code = $("#optselect_"+option_id).find('option:selected').attr('data-upcode');
            var pro_original = $("#optselect_"+option_id).find('option:selected').attr('data-pcode');
            var pro_mrp = $("#optselect_"+option_id).find('option:selected').attr('data-mrp');
            var pro_sellingprice = $("#optselect_"+option_id).find('option:selected').attr('data-sp');
            var pro_image = $("#optselect_"+option_id).attr('data-image');
            var pro_option_image = $("#optselect_"+option_id).find('option:selected').attr('data-child-image');

            if(option_value == 0) {
                validate_item[index] = 1;
                $("#optselect_"+option_id).css({border: "1px solid red"});
                $("body").animate({ scrollTop: 10 }, 600);
                return false;
            } else {
                validate_item[index] = 0;

                if(pro_option_image != '')
                {
                    pro_image = pro_option_image;
                    list_item ["pro_image"] = pro_image;
                    different_image = true;
                }
                if(different_image != true) {
                    list_item ["pro_image"] = pro_image;
                }
                if(pro_original != '')
                {
                    pro_code = pro_original;
                    list_item ["pro_code"] = pro_code;
                    list_item ["pro_mrp"] = pro_mrp;
                    list_item ["pro_sellingprice"] = pro_sellingprice;
                    different_product = true;
                }

                if(different_product != true) {
                    list_item ["pro_code"] = pro_code;
                    list_item ["pro_mrp"] = pro_mrp;
                    list_item ["pro_sellingprice"] = pro_sellingprice;
                }

                list_item ["pro_id"] = p_id;
                list_item ["pro_name"] = pro_name;
                list_item ["pro_label"] = pro_label;
                list_item ["pro_cat_id"] = pro_cat_id;
                list_item ["pro_total"] = $("#total_"+product_id).val();
                list_item ["pro_qty"] = $("#prodqty_"+product_id).val();
                list_item ["pro_url"] = $("#purl_"+product_id).val();

                if(pro_Option_id == '')
                {
                    pro_Option_id = $("#optselect_"+option_id).attr('data-opt-id');
                    list_item ["pro_Option_id"] = pro_Option_id;
                } else {
                    pro_Option_id = pro_Option_id +', '+ $("#optselect_"+option_id).attr('data-opt-id');
                    list_item ["pro_Option_id"] = pro_Option_id;
                }

                if(pro_Option_name == '')
                {
                    pro_Option_name = $("#optselect_"+option_id).attr('data-opt-value');
                    list_item ["pro_Option_name"] = pro_Option_name;
                } else {
                    pro_Option_name = pro_Option_name +', '+ $("#optselect_"+option_id).attr('data-opt-value');
                    list_item ["pro_Option_name"] = pro_Option_name;
                }

                if(pro_Option_value_id == '')
                {
                    pro_Option_value_id = option_value;
                    list_item ["pro_Option_value_id"] = pro_Option_value_id;
                } else {
                    pro_Option_value_id = pro_Option_value_id +', '+ option_value;
                    list_item ["pro_Option_value_id"] = pro_Option_value_id;
                }

                if(pro_Option_value_name == '')
                {
                    pro_Option_value_name = $("#optselect_"+option_id).find('option:selected').text();
                    list_item ["pro_Option_value_name"] = pro_Option_value_name;
                } else {
                    pro_Option_value_name = pro_Option_value_name +', '+ $("#optselect_"+option_id).find('option:selected').text();
                    list_item ["pro_Option_value_name"] = pro_Option_value_name;
                }

                $("#optselect_"+option_id).css({border: "1px solid red"});
                $("#optselect_"+option_id).removeAttr('style');

            }

        });


        $.each(validate_item, function(key,valueObj){
            if(valueObj != 0)
            {
                validate = false;
            }
        });
        if(validate == true)
        {
            product_option.push(list_item);
            var jsonString = JSON.stringify(product_option);

            $.ajax({
                type: "post",
                url: REQUEST_URL+"Product/Add_To_Cart",
                dataType: 'json',
                data:  {data : jsonString},
                cache: false,
                beforeSend: function(){
                    Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
                },
                success: function (json) {
                    if (json['Total_item'] > 0) {
                        var item_label = $(".item_label").text();
                        $(".top_cart").html("("+json['Total_item']+")<br>Cart");
                        $("#response_message").text(json['Message']+" "+item_label);
                        $("#response_message").show();
                        setTimeout(function() {
                            $("#response_message").hide('slow');
                            window.location.reload();
                        }, 2000);

                    } else {

                    }
                },
                complete : function (){
                    Metronic.unblockUI($('body'));
                },
                error : function (xhr, textStatus, errorThrown) {
                    alert('Something went wrong please try again!');
                    window.location.reload();
                }
            });

        }
    });

    $('.remove_item').on('click', function(event) {
        event.preventDefault();
        var item_index = $(this).attr('data-id');
        if(item_index != '')
        {
            $.ajax({
                type: "POST",
                url: REQUEST_URL+"Product/Delete_From_Cart",
                dataType: 'json',
                data:  {data : item_index},
                cache: false,
                beforeSend: function(){
                    Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
                },
                success: function (json) {
                    if (json) {
                        window.location.reload();
                    } else {

                    }
                },
                complete : function (){
                    Metronic.unblockUI($('body'));
                },
                error : function (xhr, textStatus, errorThrown) {
                    alert('Something went wrong please try again!');
                    // window.location.reload();
                }
            });
        }
    });

    $('.update_cart').on('click', function(event) {
        event.preventDefault();
        var product_index = $(this).attr('id').split('_').pop();
        var prod_qty = $("#prodqty_"+product_index).val();
        var key_list = {};
        var data_array = [];
        if(product_index != '' && prod_qty > 0)
        {
            key_list['product_index'] = product_index;
            key_list['pro_qty'] = prod_qty;
            data_array.push(key_list);
            var jsonString = JSON.stringify(data_array);
            $.ajax({
                type: "POST",
                url: REQUEST_URL+"Product/Update_Cart",
                dataType: 'json',
                data:  {data : jsonString},
                cache: false,
                beforeSend: function(){
                    Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
                },
                success: function (json) {
                    if (json) {
                        window.location.reload();
                    } else {

                    }
                },
                complete : function (){
                    Metronic.unblockUI($('body'));
                },
                error : function (xhr, textStatus, errorThrown) {
                    alert('Something went wrong please try again!');
                    // window.location.reload();
                }
            });
        }
    });


    $('#confirm_order').on('click', function(event) {
        event.preventDefault();
        var form = $("#checkout");
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: JS_SITEURL  + "Order/confirm_order",
            data: form.serialize(),
            cache: false,
            async:true,
            beforeSend: function(){
                Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
            },
            success: function( json ) {
                if(json) {
                    window.location.href=json['redirect'];
                } else {
                    alert('Something went wrong please try again!');
                    // window.location.reload();
                }
            },
            complete : function (){
                Metronic.unblockUI($('body'));
            },
            error : function (xhr, textStatus, errorThrown) {
                alert('Something went wrong please try again!');
                // window.location.reload();
            }
        });
        return true;

    });

    $('.changed_address').on('click', function(event) {
        event.preventDefault();
        var address_type = $(this).attr('data-name');
        $('.modal-body').attr('data-name', address_type);
    });


    $('.changed_adress_checkout').on('click', function(event) {
        event.preventDefault();
        var address_id = $(this).attr('data-id');
        var address_type = $('.modal-body').attr('data-name');
        var key_list = {};
        var data_array = [];
        key_list['address_id'] = address_id;
        key_list['address_type'] = address_type;
        data_array.push(key_list);
        var jsonString = JSON.stringify(data_array);
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: JS_SITEURL  + "Order/changed_address_checkout",
            data:  {data : jsonString},
            cache: false,
            async:true,
            beforeSend: function(){
                Metronic.blockUI({target: $('body'), iconOnly: false, baseZ: 659896546});
            },
            success: function( json ) {
                if(json) {
                    window.location.href=json['redirect'];
                } else {
                    alert('Something went wrong please try again!');
                    // window.location.reload();
                }
            },
            complete : function (){
                Metronic.unblockUI($('body'));
            },
            error : function (xhr, textStatus, errorThrown) {
                alert('Something went wrong please try again!');
                // window.location.reload();
            }
        });
        return true;

    });

    $('.uncheck_price').click(function() {
        if($(this).prop("checked") == true){
            $('.uncheck_price').not(this).prop('checked', false);
        }
    });

});


function resetForm(myFormId)
{
    var myForm = document.getElementById(myFormId);

    for (var i = 0; i < myForm.elements.length; i++)
    {
        if ('submit' != myForm.elements[i].type && 'reset' != myForm.elements[i].type)
        {
            myForm.elements[i].checked = false;
            myForm.elements[i].value = '';
            myForm.elements[i].selectedIndex = 0;
        }
    }
}

// Autocomplete */
(function($) {
    $.fn.autocomplete = function(option) {
        return this.each(function() {
            this.timer = null;
            this.items = new Array();

            $.extend(this, option);

            $(this).attr('autocomplete', 'off');

            // Focus
            $(this).on('focus', function() {
                this.request();
            });

            // Blur
            $(this).on('blur', function() {
                setTimeout(function(object) {
                    object.hide();
                }, 200, this);
            });

            // Keydown
            $(this).on('keydown', function(event) {
                switch(event.keyCode) {
                    case 27: // escape
                        this.hide();
                        break;
                    default:
                        this.request();
                        break;
                }
            });

            // Click
            this.click = function(event) {
                event.preventDefault();

                value = $(event.target).parent().attr('data-value');

                if (value && this.items[value]) {
                    this.select(this.items[value]);
                }
            }

            // Show
            this.show = function() {
                var pos = $(this).position();

                $(this).siblings('ul.dropdown-menu').css({
                    top: pos.top + $(this).outerHeight(),
                    left: pos.left
                });

                $(this).siblings('ul.dropdown-menu').show();
            }

            // Hide
            this.hide = function() {
                $(this).siblings('ul.dropdown-menu').hide();
            }

            // Request
            this.request = function() {
                clearTimeout(this.timer);

                this.timer = setTimeout(function(object) {
                    object.source($(object).val(), $.proxy(object.response, object));
                }, 200, this);
            }

            // Response
            this.response = function(json) {
                html = '';

                if (json.length) {
                    for (i = 0; i < json.length; i++) {
                        this.items[json[i]['value']] = json[i];
                    }

                    for (i = 0; i < json.length; i++) {
                        if (!json[i]['category']) {
                            html += '<li data-value="' + json[i]['value'] + '"><a href="#">' + json[i]['label'] + '</a></li>';
                        }
                    }

                    // Get all the ones with a categories
                    var category = new Array();

                    for (i = 0; i < json.length; i++) {
                        if (json[i]['category']) {
                            if (!category[json[i]['category']]) {
                                category[json[i]['category']] = new Array();
                                category[json[i]['category']]['name'] = json[i]['category'];
                                category[json[i]['category']]['item'] = new Array();
                            }

                            category[json[i]['category']]['item'].push(json[i]);
                        }
                    }

                    for (i in category) {
                        html += '<li class="dropdown-header">' + category[i]['name'] + '</li>';

                        for (j = 0; j < category[i]['item'].length; j++) {
                            html += '<li data-value="' + category[i]['item'][j]['value'] + '"><a href="#">&nbsp;&nbsp;&nbsp;' + category[i]['item'][j]['label'] + '</a></li>';
                        }
                    }
                }

                if (html) {
                    this.show();
                } else {
                    this.hide();
                }

                $(this).siblings('ul.dropdown-menu').html(html);
            };

            $(this).after('<ul class="dropdown-menu"></ul>');
            $(this).siblings('ul.dropdown-menu').delegate('a', 'click', $.proxy(this.click, this));

        });
    }
})(window.jQuery);

$('#CategoryPath').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Category/SearchCategory/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#CategoryPath').val(item['label']);
        $('#CategoryParentId').val(item['value']);
    }
});

$('#ProductPath').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Category/SearchCategory/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {

        $('input[name=\'path\']').val('');

        $('#product-category' + item['value']).remove();

        $('#product-category').html('<div id="product-category' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="data[Product][category_id]" value="' + item['value'] + '" /></div>');

    }
});

$('#product-category').delegate('.fa-minus-circle', 'click', function() {
    $(this).parent().remove();
});


$('#ProductName').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'admin/Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['name'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#ProductName').val(item['label']);
        $('#ProductProductName').val(item['value']);
    }
});


$('#ProductCode').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProductCode/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                json.unshift({
                    id: 0,
                    name: '--- None ---'
                });

                response($.map(json, function(item) {
                    return {
                        value: item['name'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#ProductCode').val(item['label']);
        $('#ProductProductCode').val(item['value']);
    }
});


$('#SchemeBuyProd').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('input[name=\'buy_prod\']').val('');

        $('#SchemeBuyProd').val(item['label']);

        $('#buy-product' + item['value']).remove();

        $('#buy-product').html('<div id="buy-product' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="data[Scheme][buy_prod_id]" value="' + item['value'] + '" /></div>');
    }
});


$('#SchemeGetProd').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('input[name=\'get_prod\']').val('');

        $('#SchemeGetProd').val(item['label']);

        $('#get-product' + item['value']).remove();

        $('#get-product').html('<div id="get-product' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="data[Scheme][get_prod_id]" value="' + item['value'] + '" /></div>');
    }
});


$('#OfferProduct').autocomplete({
    'source': function(request, response) {
        $.ajax({
            url: REQUEST_URL+'Product/SearchProduct/?filter_name=' +  encodeURIComponent(request),
            dataType: 'json',
            success: function(json) {
                response($.map(json, function(item) {
                    return {
                        value: item['id'],
                        label: item['name']
                    }
                }));
            }
        });
    },
    'select': function(item) {
        $('#OfferProduct').val(item['label']);
        $('#OfferOfferProduct').val(item['value']);
    }
});



function addFeatureSection(e)
{

    var feature_html = $('.hidefeaturesection').html();
    $(this).before(feature_html);
}